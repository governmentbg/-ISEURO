<?php

declare(strict_types=1);

namespace euro\modules\banners\widgets;

use euro\modules\AbstractWidget;
use Exception;
use League\Plates\Engine;
use vakata\files\FileStorageInterface;

class Banners extends AbstractWidget
{
    /**
     * @param FileStorageInterface $files
     * @param Engine $views
     * @param array<string,mixed> $params
     * @return void
     */
    public function __construct(
        protected FileStorageInterface $files,
        protected Engine $views,
        protected array $params = []
    ) {
        parent::__construct($views, $params);
    }
    protected function registerViews(): void
    {
        if (!$this->views->getFolders()->exists('banners')) {
            $this->views->addFolder('banners', __DIR__ . '/../views');
        }
    }
    public function render(): string
    {
        $images =
            isset($this->params['images']) &&
            is_string($this->params['images']) ?
                json_decode($this->params['images'], true) :
                [];
        foreach ($images as $key => $item) {
            try {
                if (!isset($item['image']) || !(int) $item['image']) {
                    throw new Exception();
                }

                $image = $this->files->get((string) $item['image']);
                $images[$key]['image'] = 'upload/' . $image->id() . '/' . $image->name();
            } catch (\Throwable $e) {
                unset($images[$key]);
            }
            if (!isset($item['link']) || !strlen(trim($item['link']))) {
                $item['link'] = null;
            }
        }

        return $this->views->render(
            'banners::widgets/banners',
            [
                'title'     => isset($this->params['title']) && strlen(trim($this->params['title'])) ?
                    $this->params['title'] :
                    null,
                'images'    => $images,
                'light'     => (bool) ($this->params['light'] ?? false)
            ]
        );
    }
}
