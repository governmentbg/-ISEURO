<?php

declare(strict_types=1);

namespace webadmin\modules\site\redirects;

use webadmin\modules\site\crud\CRUDService;
use vakata\database\schema\Entity;

class RedirectsService extends CRUDService
{
    protected function processUrl(string $url): string
    {
        $url = parse_url($url, PHP_URL_PATH);
        if (!$url) {
            $url = '';
        }
        return trim($url, ' /');
    }
    public function insert(array $data = []): Entity
    {
        $data['url_from'] = $this->processUrl($data['url_from'] ?? '');
        $data['url_to'] = $data['url_to'] ?? '';
        return parent::insert($data);
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $data['url_from'] = $this->processUrl($data['url_from'] ?? '');
        $data['url_to'] = $data['url_to'] ?? '';
        return parent::update($id, $data);
    }
}
