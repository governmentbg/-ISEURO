<?php

declare(strict_types=1);

namespace webadmin\modules\administration\modules;

use RuntimeException;
use vakata\cache\CacheInterface;
use vakata\database\DBInterface;

class ModulesService
{
    protected DBInterface $db;
    protected CacheInterface $cache;

    public function __construct(DBInterface $db, CacheInterface $cache)
    {
        $this->db = $db;
        $this->cache = $cache;
    }
    protected function available(): array
    {
        $base = realpath(__DIR__ . '/../../../../') ?: throw new RuntimeException();
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(
                $base,
                \FilesystemIterator::KEY_AS_PATHNAME |
                \FilesystemIterator::CURRENT_AS_FILEINFO |
                \FilesystemIterator::SKIP_DOTS
            ),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        $temp = [];
        foreach ($files as $object) {
            if ($object->isFile()) {
                $clss = str_replace([$base, '.php', '/'], ['', '', '\\'], (string)$object->getRealPath());
                if (strpos($clss, '\\modules\\') !== false && class_exists($clss)) {
                    $temp[] = $clss;
                }
            }
        }
        return $temp;
    }
    public function getModules(): array
    {
        $temp = $this->available();
        $data = [];
        foreach ($this->db->rows("SELECT * FROM modules ORDER BY pos")->toArray() as $module) {
            if (!in_array($module['classname'], $temp)) {
                continue;
            }
            $data[] = $module;
        }
        return $data;
    }
    public function setModules(array $modules): void
    {
        $this->db->begin();
        $this->db->query("DELETE FROM modules");
        $temp = $this->available();
        foreach ($modules as $pos => $module) {
            if (!in_array($module['classname'], $temp)) {
                continue;
            }
            $this->db->query(
                "INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, icon, color, pos) VALUES (??)",
                [
                    $module['name'],
                    $module['loaded'],
                    $module['dashboard'],
                    $module['menu'],
                    $module['parent'],
                    $module['classname'],
                    $module['icon'],
                    $module['color'],
                    $pos
                ]
            );
        }
        $this->db->commit();
        $this->cache->set(
            'modules',
            $this->db->rows("SELECT * FROM modules WHERE loaded = 1 ORDER BY pos")
                ->toArray('name')
        );
    }
}
