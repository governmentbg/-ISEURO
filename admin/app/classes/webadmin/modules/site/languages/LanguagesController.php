<?php

declare(strict_types=1);

namespace webadmin\modules\site\languages;

use vakata\html\Form;
use vakata\html\Table;
use vakata\html\TableRow;
use vakata\collection\Collection;
use vakata\http\Request as Request;
use vakata\http\Response as Response;
use League\Plates\Engine as Views;
use webadmin\modules\site\crud\CRUDController;

class LanguagesController extends CRUDController
{
    public function __construct(Request $request, Response $response, Views $views, LanguagesService $service)
    {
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
            ->removeColumn('lang');
        Collection::from($table->getRows())->each(function (TableRow $v) {
            $operations = $v->getOperations();
            $operations = [
                'update' => $operations['update']
            ];
            $v->setOperations($operations);
        });
        return $table;
    }

    protected function getForm(): Form
    {
        $form = parent::getForm();
        $form
            ->removeField('lang');
        return $form;
    }
    public function getDelete(): Response
    {
        throw new \Exception('Not implemented', 404);
    }
    public function postDelete(): Response
    {
        throw new \Exception('Not implemented', 404);
    }
}
