<?php

declare(strict_types=1);

namespace webadmin\modules\administration\uploads;

use DateTime;
use vakata\html\Button as Button;
use vakata\html\Field;
use vakata\html\Form;
use vakata\html\HTML;
use vakata\html\Table;
use vakata\html\TableColumn;
use vakata\html\TableRow;
use vakata\http\Request as Request;
use vakata\http\Response as Response;
use League\Plates\Engine as Views;
use webadmin\modules\common\crud\CRUDController;
use vakata\config\Config;
use vakata\files\FileStorageInterface;
use vakata\database\schema\Entity;
use vakata\intl\Intl;

class UploadsController extends CRUDController
{
    public static function permissions(): array
    {
        return [ 'uploads/master' ];
    }

    private UploadsService $service;
    private Intl $intl;
    private string $upload_url = 'upload';

    public function __construct(
        Request $request,
        Response $response,
        Views $views,
        UploadsService $service,
        Intl $intl,
        Config $config
    ) {
        parent::__construct($request, $response, $views, $service);
        $this->service = $service;
        $this->intl = $intl;
        if (!$views->getFolders()->exists('uploads')) {
            $views->addFolder('uploads', __DIR__ . '/views');
        }
        $this->upload_url = $config->get('UPLOAD_URL');
    }
    /**
     * @param iterable<\vakata\database\schema\Entity> $entities
     * @return Table
     */
    protected function getTable(iterable $entities): Table
    {
        $table = parent::getTable($entities);
        $table->getOperation('thumb')->show()->setClass('left floated purple icon button thumb-button');
        $table->removeOperation('import');
        $table->removeOperation('export');
        $table
            ->removeColumn('id')
            ->removeColumn('hash')
            ->removeColumn('location')
            ->removeColumn('data')
            ->removeColumn('settings')
            ->removeOperation('create');
        $table
            ->getColumn('name')
            ->setQuickFilter(null)
            ->setMap(function (string $v, Entity $row) {
                $i = preg_match('(\.(jpg|jpeg|png|bmp)$)i', $v);
                $u = $this->request->getUrl()->get($this->upload_url . '/' . $row->id . '/' . $v, [ 'w' => 280 ]);
                return new HTML('<div class="thumb">' .
                    ($i ?
                        '<img src="' . $u . '" />' :
                        ''
                    ) .
                '</div>' . $v);
            });
        $table
            ->getColumn('bytesize')
                ->addClass('right aligned')
                ->setMap(function (mixed $v) {
                    return $this->size((int)$v);
                });
        $table
            ->getColumn('uploaded')
                ->addClass('center aligned')
                ->setMap(function (mixed $v) {
                    return (($temp = DateTime::createFromFormat('Y-m-d H:i:s', $v)) ?
                        $temp->format('d.m.Y H:i:s') : '');
                });
        $collections = $this->service->getCollections();
        $table
            ->addColumn(
                (new TableColumn('collections.collection'))
                    ->setMap(function (mixed $k, Entity $row) use ($collections) {
                        $tags = [];
                        foreach ($row->collections as $collection) {
                            if (isset($collections[$collection->collection])) {
                                $tags[] = '<span class="ui horizontal label">' .
                                    $collections[$collection->collection] . '</span>';
                            }
                        }
                        return new HTML(implode('', $tags));
                    })
                    ->setSortable(false)
                    ->setFilter(
                        (new Form())
                            ->addField(new Field(
                                "multipleselect",
                                [ 'name' => 'collections.collection[]' ],
                                [ 'label' => $this->module . '.filters.collection', 'values' => $collections ]
                            ))
                    )
            );
        $table
            ->addColumn(
                (new TableColumn('users.usr'))
                    ->setSortable(false)
                    ->setMap(function (mixed $k, Entity $row) {
                        return ($row->users[0] ?? null)?->name ?? '-';
                    })
            );
        return $table;
    }
    protected function getRow(Entity $entity, mixed $id): TableRow
    {
        $v = parent::getRow($entity, $id);
        $operations = $v->getOperations();
        $operations['download'] = (new Button("download"))
            ->setLabel($this->module . '.operations.download')
            ->setIcon('download')
            ->setClass('skip blank mini purple icon button')
            ->setAttr('href', $this->module . '/download/' . $v->getAttr('id'));
        $temp = [
            'download' => $operations['download'],
            'update' => $operations['update']
        ];
        // if ($this->service->isMaster()) {//} && ($v->users[0] ?? null)?->usr === 1) {
        //     $temp['update'] = $operations['update'];
        //     //$temp['delete'] = $operations['delete'];
        // } else {
        //     $temp['read'] = $operations['read'];
        // }
        // $temp['collections'] = (new Button("collections"))
        //     ->setLabel($this->module . '.operations.collections')
        //     ->setIcon('tag')
        //     ->setClass('mini teal icon button')
        //     ->setAttr('href', $this->module . '/collections/' . $v->getAttr('id'));
        $v->setOperations($temp);
        return $v;
    }
    protected function size(int $bytes, int $decimals = 2): string
    {
        $size = array('B','kB','MB','GB','TB','PB','EB','ZB','YB');
        $factor = (int)floor((strlen((string)$bytes) - 1) / 3);
        return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)) . ' ' . ($size[$factor] ?? '');
    }

    protected function getForm(): Form
    {
        $form = parent::getForm();
        $form->removeField('id');
        $form->removeField('data');
        $form->removeField('location');
        $form->getField('settings')->setType('textarea');
        if ($this->service->isMaster()) {
            $form->setLayout([
                ['name'],
                ['bytesize', 'uploaded', 'hash'],
                ['settings']
            ]);
        } else {
            $form->removeField('settings');
            $form->setLayout([
                ['name'],
                ['bytesize', 'uploaded', 'hash']
            ]);
        }
        return $form;
    }

    protected function getUpdateForm(?Entity $entity = null, array $data = []): Form
    {
        $form = parent::getUpdateForm($entity, $data);
        if ($this->service->isMaster()) {
            $form->addField(
                new Field(
                    'file',
                    ['name' => 'temp'],
                    ['label' => 'uploads.newfile', 'picker' => false, 'multipart' => ['temp' => 1]]
                )
            );
            $form->addField(
                new Field(
                    'multipleselect',
                    ['name' => 'colls[]'],
                    [
                        'label' => 'uploads.collections',
                        'values' => $this->service->getCollections()
                    ]
                )
            );
            $form->setLayout([
                ['name'],
                ['bytesize', 'uploaded', 'hash'],
                ['settings'],
                ['temp'],
                ['colls[]']
            ]);
        } else {
            $form->removeField('settings');
            $form->disable();
            $form->addField(
                new Field(
                    'multipleselect',
                    ['name' => 'colls[]'],
                    [
                        'label' => 'uploads.collections',
                        'values' => $this->service->getCollections(true)
                    ]
                )
            );
            $form->setLayout([
                ['name'],
                ['bytesize', 'uploaded', 'hash'],
                ['colls[]']
            ]);
        }
        return $form->populate($entity);
    }

    protected function getReadForm(?Entity $entity = null): Form
    {
        $form = parent::getReadForm($entity);
        $form->removeField('temp');
        if ($this->service->isMaster()) {
            $form->setLayout([
                ['name'],
                ['bytesize', 'uploaded', 'hash'],
                ['settings'],
            ]);
        } else {
            $form->removeField('settings');
            $form->setLayout([
                ['name'],
                ['bytesize', 'uploaded', 'hash'],
            ]);
        }
        return $form;
    }

    public function getDownload(FileStorageInterface $files): Response
    {
        $file = $files->get($this->url->getSegment(2));
        $name = $file->name();
        return (new Response())
            ->withHeader(
                'Location',
                $this->url->get($this->upload_url . '/' . $this->url->getSegment(2) . '/' . $name)
            );
    }
    public function getCreate(): Response
    {
        throw new \Exception('Not allowed', 400);
    }
    public function postCreate(): Response
    {
        throw new \Exception('Not allowed', 400);
    }
    public function getFilters(): array
    {
        $filters = [
            [ 'search' => '?users.usr=' . $this->service->getUser(), 'name' => $this->intl->get('uploads.own')  ]
        ];
        foreach ($this->service->getCollections() as $k => $v) {
            $filters[] = [ 'search' => '?collections.collection=' . $k, 'name' => $v ];
        }
        return $filters;
    }
}
