<?php

declare(strict_types=1);

namespace webadmin\modules\site\translation;

use webadmin\Jobs;
use vakata\config\Config;
use vakata\database\DBInterface;

class TranslationService
{
    protected string $path;
    /**
     * @var array<string,string>
     */
    protected array $langs;
    protected Jobs $jobs;

    public function __construct(DBInterface $db, Config $config, Jobs $jobs)
    {
        $this->jobs = $jobs;
        $this->path = $config->get('STORAGE_INTL_PUBLIC');
        $this->langs = $db->rows("SELECT code, name FROM languages ORDER BY lang")->toArray('code', 'name');
    }

    /**
     * @return array<string,string>
     */
    public function getLanguages(): array
    {
        return $this->langs;
    }

    /**
     * @param string $lang
     * @return array<string,string>
     */
    public function getTranslations(string $lang): array
    {
        if (!isset($this->langs[$lang])) {
            throw new \RuntimeException('Invalid lang');
        }
        $file = $this->path . DIRECTORY_SEPARATOR . basename($lang) . '.json';
        if (!is_file($file) || !is_readable($file)) {
            return [];
        }
        try {
            $data = file_get_contents($file) ?: throw new \RuntimeException();
            $temp = json_decode($data, true);
            if (!is_array($temp)) {
                return [];
            }
            ksort($temp);
            return $temp;
        } catch (\Exception $e) {
            return [];
        }
    }
    /**
     * @param string $lang
     * @param array<string,string> $data
     * @return void
     */
    public function setTranslations(string $lang, array $data): void
    {
        if (!isset($this->langs[$lang])) {
            throw new \RuntimeException('Invalid lang');
        }
        ksort($data);
        if (
            !@file_put_contents(
                $this->path . DIRECTORY_SEPARATOR . basename($lang) . '.json',
                json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_FORCE_OBJECT)
            )
        ) {
            throw new \Exception('Could not store translations');
        }
        $this->jobs->cacheLangs();
    }
}
