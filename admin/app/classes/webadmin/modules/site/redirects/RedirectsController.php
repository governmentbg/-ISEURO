<?php

declare(strict_types=1);

namespace webadmin\modules\site\redirects;

use vakata\http\Request as Request;
use vakata\http\Response as Response;
use League\Plates\Engine as Views;
use vakata\html\HTML;
use vakata\html\Form;
use vakata\html\Table;
use vakata\html\TableRow;
use webadmin\modules\site\crud\CRUDController;
use vakata\collection\Collection;
use vakata\user\User;

class RedirectsController extends CRUDController
{
    public function __construct(Request $request, Response $response, Views $views, RedirectsService $service, User $u)
    {
        if (!$u->site) {
            throw new \Exception('No site for user');
        }
        parent::__construct($request, $response, $views, $service);
    }
    /**
     * @param iterable<\vakata\database\schema\Entity> $entities
     * @return Table
     */
    protected function getTable(iterable $entities): Table
    {
        $table = parent::getTable($entities);
        $table
            ->removeColumn('redirect')
            ->removeColumn('site')
            ->getColumn('rtype')
                ->setMap(function (mixed $v) {
                    $types = [
                        'none' => 'remove',
                        'temporary' => 'check circle outline',
                        'permanent' => 'check circle'
                    ];
                    return new HTML(
                        '<i class="ui ' . $types[$v] . ' icon"></i>'
                    );
                });
        Collection::from($table->getRows())->each(function (TableRow $v) {
            $v->removeOperation('read');
        });
        return $table;
    }

    protected function getForm(): Form
    {
        $form = parent::getForm();
        $form->removeField('redirect');
        $form->getField('rtype')
            ->setType('select')
            ->setOption('values', [
                'none' => 'none',
                'temporary' => 'temporary',
                'permanent' => 'permanent'
            ]);
        return $form;
    }
}
