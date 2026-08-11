<?php

declare(strict_types=1);

namespace webadmin\modules\site\templates;

use webadmin\modules\site\crud\CRUDService;
use vakata\database\schema\Entity;

class TemplatesService extends CRUDService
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
        if (!isset($data['child_default']) || !$data['child_default']) {
            $data['child_default'] = null;
        }
        if (!isset($data['widgets']) || !$data['widgets']) {
            $data['widgets'] = null;
        }
        if (!isset($data['zones']) || !is_array($data['zones'])) {
            $data['zones'] = [];
        }
        $data['zones'][] = 'main';
        $data['zones'] = json_encode(array_unique($data['zones']));
        return parent::insert($data);
    }
    public function update(mixed $id, array $data = []): Entity
    {
        if (!isset($data['child_default']) || !$data['child_default']) {
            $data['child_default'] = null;
        }
        if (!isset($data['widgets']) || !$data['widgets']) {
            $data['widgets'] = null;
        }
        if (!isset($data['zones']) || !is_array($data['zones'])) {
            $data['zones'] = [];
        }
        $data['zones'][] = 'main';
        $data['zones'] = json_encode(array_unique($data['zones']));
        $this->db->query("UPDATE {$this->table} SET widgets = NULL WHERE template = ?", $id['template']);
        return parent::update($id, $data);
    }
    /**
     * @return array<int,string>
     */
    public function templates(): array
    {
        return $this->db->rows("SELECT template, name FROM {$this->table} ORDER BY name")->toArray('template', 'name');
    }
}
