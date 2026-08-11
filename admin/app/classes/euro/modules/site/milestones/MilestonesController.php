<?php

declare(strict_types=1);

namespace euro\modules\site\milestones;

use DateTime;
use vakata\http\Request as Request;
use vakata\http\Response as Response;
use League\Plates\Engine as Views;
use vakata\collection\Collection;
use vakata\html\Field;
use vakata\html\Form;
use vakata\html\HTML;
use vakata\html\Table;
use vakata\html\TableRow;
use vakata\intl\Intl;
use vakata\user\User;
use webadmin\modules\site\crud\CRUDController;

class MilestonesController extends CRUDController
{
    private MilestonesService $service;

    public static function permissions(): array
    {
        return [ 'milestones/publish', 'milestones/publish_own' ];
    }
    public static function widgets(): array
    {
        return [ 'milestones' ];
    }
    public function widget(string $name, array $data, array $context = []): Form
    {
        switch ($name) {
            case 'milestones':
                return (new Form())
                    ->addField(
                        new Field('text', ['name' => 'title'], ['label' => 'pages.templates.milestones.title'])
                    )
                    ->populate($data);
            default:
                return new Form();
        }
    }

    public function __construct(Request $request, Response $response, Views $views, MilestonesService $service, User $u)
    {
        if (!$u->site) {
            throw new \Exception('No site for user');
        }
        parent::__construct($request, $response, $views, $service);
        $this->service = $service;
    }

    /**
     * @param iterable<\vakata\database\schema\Entity> $entities
     * @return Table
     */
    protected function getTable(iterable $entities): Table
    {
        $table = parent::getTable($entities);
        $langs = $this->service->getLanguages();

        $table
            ->removeColumn('milestone')
            ->removeColumn('usr')
            ->removeColumn('_created')
            ->removeColumn('_updated')
            ->removeColumn('files')
            ->removeColumn('content')
            ->removeColumn('organization')
            ->removeColumn('org')
            ->removeColumn('site')
            ->getColumn('fordate')
                ->setMap(function (mixed $v) {
                    return new HTML(
                        '<i class="ui clock icon"></i> ' .
                        (($temp = DateTime::createFromFormat('Y-m-d', $v)) ?
                            $temp->format('d.m.Y') : ''
                        )
                    );
                });
        $table
            ->getColumn('hidden')
                ->setMap(function (mixed $v) {
                    return new HTML(
                        '<button
                            data-value="1"
                            data-field="hidden"
                            class="state-button ui mini basic icon button ' . ($v ? 'hide' : '') . '">
                                <i class="ui eye icon"></i></button>' .
                        '<button
                            data-value="0"
                            data-field="hidden"
                            class="state-button ui mini basic icon button ' . (!$v ? 'hide' : '') . '">
                                <i class="ui eye slash icon"></i></button>'
                    );
                });
        $table
            ->getColumn('lang')
                ->setMap(function (mixed $v) use ($langs) {
                    return $langs[$v] ?? '';
                });
        Collection::from($table->getRows())->each(function (TableRow $v) {
            if ($v->hasOperation('update')) {
                $v->removeOperation('read');
            }
        });
        return $table;
    }

    protected function getForm(): Form
    {
        $form = parent::getForm();
        $form
            ->removeField('milestone')
            ->removeField('usr');
        $form->getField('fordate')
            ->setType('date');
        $form->getField('content')
            ->setType('richtext');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $this->service->getLanguages());

        return $form;
    }
}
