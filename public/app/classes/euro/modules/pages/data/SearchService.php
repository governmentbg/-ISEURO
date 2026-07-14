<?php

declare(strict_types=1);

namespace euro\modules\pages\data;

use vakata\collection\Collection;
use vakata\database\DBException;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class SearchService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @param int $lang
     * @param int $page
     * @param int $perPage
     * @return array{results:array<int,array<string,string>>,count:int}
     * @throws DBException
     */
    public function list(int $lang, string $term, int $page = 1, int $perPage = 10): array
    {
        $results = $this->db->all(
            "SELECT
                url,
                title,
                ts_headline(
                    data,
                    websearch_to_tsquery(?),
                    'MaxFragments=0, StartSel=\"<strong>\", StopSel=</strong>'
                ) as marked
            FROM
                search_index
            WHERE
                lang = ? AND
                data @@ websearch_to_tsquery(?)
            LIMIT ?
            OFFSET ?",
            [ $term, $lang, $term, $perPage, ($page - 1) * $perPage ]
        );

        $count = $this->db->one(
            "SELECT
                COUNT(*)
            FROM
                search_index
            WHERE
                lang = ? AND
                data @@ websearch_to_tsquery(?)",
            [ $lang, $term ]
        );

        return [
            'results'   => $results,
            'count'     => $count
        ];
    }
}
