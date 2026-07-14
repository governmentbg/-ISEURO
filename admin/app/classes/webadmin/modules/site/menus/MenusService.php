<?php

declare(strict_types=1);

namespace webadmin\modules\site\menus;

use webadmin\modules\site\crud\CRUDService;
use vakata\database\DBInterface;
use vakata\intl\Intl;
use vakata\user\User;

class MenusService extends CRUDService
{
    private Intl $intl;

    public function __construct(DBInterface $db, User $user, Intl $intl)
    {
        parent::__construct($db, $user);
        $this->intl = $intl;
    }
    public function items(int $lang = 1): array
    {
        $nodes = $this->db->rows(
            "SELECT
                id,
                lvl,
                (
                    SELECT title FROM tree_data
                    WHERE id = tree_struct.id AND lang = ?
                    ORDER BY published DESC, version DESC LIMIT 1
                ) as name
             FROM tree_struct
             ORDER BY lft ASC",
            [ $lang ]
        )->toArray();
        $items = [];
        $items['text'] = $this->intl->get('menus.text');
        foreach ($nodes as $node) {
            $items[(int)$node['id']] = str_repeat(' ', (int)$node['lvl'] * 4) .
                $node['name'] . ' (' . $node['id'] . ')';
        }
        return $items;
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
}
