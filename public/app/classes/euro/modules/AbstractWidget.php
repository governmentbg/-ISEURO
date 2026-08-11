<?php

declare(strict_types=1);

namespace euro\modules;

use League\Plates\Engine;
use webpublic\modules\WidgetInterface;

abstract class AbstractWidget implements WidgetInterface
{
    /**
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(protected Engine $views, protected array $params = [])
    {
        $this->registerViews();
    }
    abstract protected function registerViews(): void;
    abstract public function render(): string;
    public function getIdentifier(): string
    {
        return (string) spl_object_id($this);
    }
    public function getTitle(): ?string
    {
        return $this->params['title'] ?? null;
    }
}
