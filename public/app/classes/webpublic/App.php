<?php

declare(strict_types=1);

namespace webpublic;

use base\App as BaseApp;
use League\Plates\Engine;
use RuntimeException;
use schema\mappers\DIMapper;
use vakata\config\Config;
use vakata\files\File;
use vakata\http\Request;
use vakata\http\Response;
use vakata\jwt\JWT;
use vakata\session\handler\SessionCache;
use vakata\session\handler\SessionDatabase;
use vakata\session\handler\SessionFile;
use vakata\session\Session;
use webpublic\components\Site;
use webpublic\components\TemplateConfig;
use webpublic\components\WidgetConfig;
use webpublic\modules\galleries\data\GalleryEntity;
use webpublic\modules\news\data\NewsEntity;
use webpublic\modules\pages\data\UploadsMapper;
use webpublic\modules\TemplateInterface;
use webpublic\modules\WidgetInterface;

class App extends BaseApp
{
    public static function init(): self
    {
        /** @psalm-suppress InvalidArgument */
        return new self(
            (require __DIR__ . '/../../../.env.php') ?? Config::parseEnvFile(__DIR__ . '/../../../.env')
        );
    }

    public function defaults(): array
    {
        $dir = realpath(__DIR__ . '/../../../') ?: throw new \RuntimeException();
        return array_merge(
            parent::defaults(),
            [
                'SEARCH'                => true,
                'STATIC'                => true,
                'SESSION_AUTOSTART'     => false,
                'MIDDLEWARE_CACHE'      => false,
                'DB_CONFIG'             => false,
                'MIDDLEWARE_INTL'       => false,
                'STORAGE_INTL'          => $dir . '/storage/intl/public',
                'STORAGE_STATIC'        => $dir . '/storage/static'
            ]
        );
    }

    public function views(): Engine
    {
        if (!$this->container->has(Engine::class)) {
            $views = parent::views();
            $views->addFolder(
                'webpublic',
                realpath($this->config->getString('BASEDIR') . '/app/views/webpublic') ?: throw new \RuntimeException()
            );
            $ns = explode('\\', static::class)[0];
            if ($ns !== 'webpublic' && is_dir($this->config->getString('BASEDIR') . '/app/views/' . $ns)) {
                $views->addFolder(
                    $ns,
                    realpath($this->config->getString('BASEDIR') . '/app/views/' . $ns) ?: throw new \RuntimeException()
                );
            }
            $views->addData([
                'url' => $this->url(),
                'intl' => $this->intl(),
                'upload' => function (File $file, ?int $width = null, ?int $height = null): string {
                    return $this->url()->get(
                        $this->config()->getString('UPLOAD_URL') . '/' . $file->id() . '/' . $file->name(),
                        array_filter([ 'w' => $width, 'h' => $height ])
                    );
                }
            ]);
        }
        return $this->container->get(Engine::class);
    }

    public function middleware(string $class): callable
    {
        switch ($class) {
            case \base\middleware\Cache::class:
                return new \base\middleware\Cache(
                    $this->cache(),
                    $this->config()->getInt('CACHE_RESPONSE_TTL'),
                    $this->config()->getInt('CACHE_RESPONSE_MAX_SIZE'),
                    function (Request $req): ?string {
                        $url = (string)$req->getUrl();
                        if (strpos($url, '/' . $this->config->getString('UPLOAD_URL') . '/')) {
                            return null;
                        }
                        return sha1($req->getMethod() . ' ' . $url);
                    }
                );
            default:
                return parent::middleware($class);
        }
    }
    public function sess(): Session
    {
        if ($this->container->has(Session::class)) {
            return $this->container->get(Session::class);
        }
        switch ($this->config->getString('STORAGE_SESSION')) {
            case 'DATABASE':
                $sess = new SessionDatabase($this->db());
                break;
            case 'CACHE':
                $sess = new SessionCache($this->cache(), $this->config->getString('APPNAME_CLEAN') . '_sess');
                break;
            case 'PHP':
                $sess = null;
                break;
            default:
                $dir = realpath($this->config->getString('STORAGE_SESSION')) ?:
                throw new \RuntimeException();
                $sess = new SessionFile($dir, 'sess_');
                break;
        }
        $sess = new Session(
            (
                $this->config->getBool('SESSION_AUTOSTART') &&
                !$this->config->getBool('CLI') &&
                !preg_match('(token|basic|bearer|oauth)i', $this->req()->getHeaderLine('Authorization'))
            ),
            $sess
        );
        $this->container->register($sess);
        return $sess;
    }
    public function middlewares(): array
    {
        return [
            "MIDDLEWARE_GZIP" => \base\middleware\Gzip::class,
            "MIDDLEWARE_CACHE" => \base\middleware\Cache::class,
            "MIDDLEWARE_MINIFY" => \base\middleware\Minify::class,
            "MIDDLEWARE_LOGGER" => \base\middleware\Logger::class,
            "MIDDLEWARE_CLIENTIP" => \base\middleware\ClientIP::class,
            "MIDDLEWARE_FIXER" => \base\middleware\Fixer::class,
            "MIDDLEWARE_SESSION" => \base\middleware\Session::class,
            "MIDDLEWARE_HTTPS" => \base\middleware\HTTPS::class,
            "MIDDLEWARE_OWASP" => \base\middleware\OWASP::class,
            "MIDDLEWARE_CSP" => \base\middleware\CSP::class,
            "MIDDLEWARE_FP" => \base\middleware\FP::class,
            "MIDDLEWARE_PP" => \base\middleware\PP::class,
            "MIDDLEWARE_IDS" => \base\middleware\IDS::class,
            "MIDDLEWARE_CORS" => \base\middleware\CORS::class,
            "MIDDLEWARE_INTL" => \base\middleware\Intl::class,
            "MIDDLEWARE_UPLOADS" => \base\middleware\Uploads::class,
            "MIDDLEWARE_TRANSACTION" => \base\middleware\Transaction::class
        ];
    }
    public function error(int $code): Response
    {
        return new Response($code, (string)$code);
    }
    public function template(TemplateConfig $config): TemplateInterface
    {
        $ns = array_unique([ explode('\\', static::class)[0], 'webpublic' ]);
        $nm = 'modules\\' . $config->module() . '\\templates\\' . ucfirst($config->name());
        foreach (array_unique($ns) as $n) {
            $cl = '\\' . $n . '\\' . $nm;
            if (class_exists($cl)) {
                $template = $this->di()->instance($cl, [ 'params' => $config->params() ]);
                if ($template instanceof TemplateInterface) {
                    return $template;
                }
            }
        }
        throw new RuntimeException('Template not found');
    }
    public function widget(WidgetConfig $config): WidgetInterface
    {
        $ns = array_unique([ explode('\\', static::class)[0], 'webpublic' ]);
        $nm = 'modules\\' . $config->module() . '\\widgets\\' . ucfirst($config->name());
        foreach (array_unique($ns) as $n) {
            $cl = '\\' . $n . '\\' . $nm;
            if (class_exists($cl)) {
                $widget = $this->di()->instance($cl, [ 'params' => $config->params() ]);
                if ($widget instanceof WidgetInterface) {
                    return $widget;
                }
            }
        }
        throw new RuntimeException('Widget not found');
    }
    protected function mappers(): void
    {
        $dbc = $this->db(true);
        $schema = $dbc->getSchema();

        $tables = [];
        $pivots = [];
        foreach ($schema->getTables() as $table) {
            $tables[] = $table->getName();
            foreach ($table->getRelations() as $relation) {
                $pivots[] = $relation->pivot?->getName();
            }
        }
        $tables = array_unique(array_filter($tables));
        $pivots = array_unique(array_filter($pivots));
        foreach ($tables as $table) {
            if (in_array($table, $pivots)) {
                continue;
            }
            /** @var class-string<\vakata\database\schema\Entity> */
            $clss = 'schema\\' .
                implode('', array_map('ucfirst', array_filter(explode('_', $table)))) . "Entity";
            $dbc->setMapper(
                $table,
                new DIMapper($this->di(), $dbc, $table, $clss),
                $clss
            );
        }
    }
    public function core(Request $req): Response
    {
        try {
            $preview = $req->getQuery('preview') !== null;
            $token = null;
            if ($preview) {
                try {
                    $token = JWT::fromString($req->getQuery('preview'), $this->config->getString('ENCRYPTIONKEY'));
                    if (
                        !$token->isValid() ||
                        !$token->isSigned() ||
                        !$token->verify($this->config->getString('SIGNATUREKEY'))
                    ) {
                        throw new RuntimeException();
                    }
                } catch (\Exception $e) {
                    throw new RuntimeException('Invalid preview token', 403);
                }
            }
            /* @phan-suppress-next-line PhanUnextractableAnnotation */
            /** @var array<string,mixed> */
            $sites = $this->cache()->getSet(
                'sites' . ($preview ? '.preview' : ''),
                function (): array {
                    return $this->di()->instance(Jobs::class)->sites();
                }
            );
            $match = null;
            $host = $req->getUrl()->getHost() ?: 'default';
            $path = trim($req->getUrl()->getPath(), '/');
            foreach (array_keys($sites) as $domain) {
                $temp = explode('/', $domain, 2);
                $sdomain = $temp[0];
                $sprefix = $temp[1] ?? null;
                if ($sdomain !== $host) {
                    continue;
                }
                if (
                    (!isset($sprefix) || strpos($path, $sprefix) === 0) &&
                    (!isset($match) || strlen($match) < strlen($domain))
                ) {
                    $match = $domain;
                }
            }
            if (!$match) {
                $match = 'default';
            }
            $site = new Site($sites[$match]);
            if (strpos($match, '/')) {
                $temp = explode('/', $match, 2);
                $this->url()->setBasePath($temp[1] ?? null);
            }
            $url = trim($this->url()->getRealPath(true), '/');
            if ($redirect = $site->getRedirect($url)) {
                $redirect = preg_match('(^(http|/))', $redirect) ?
                    $redirect :
                    $this->url()->get($redirect);
                return (new Response(303, null, ['Location' => $redirect ]));
            }
            $page = $site->getPageFromUrl($url);
            if (!$page) {
                throw new RuntimeException('Page not found', 404);
            }
            if (
                $token &&
                ($token->getClaim('id') !== $page->id() || $token->getClaim('lang') !== $page->language()->lang())
            ) {
                throw new RuntimeException('Invalid token', 403);
            }
            $this->di()->register($site);
            $this->di()->register($page);

            // make sure there is a schema
            $this->db(true);
            // register mappers
            $this->mappers();

            // setup translations
            $intl = $this->intl();
            $lang = $page->language()->code();
            $path = $this->config->getString('STORAGE_INTL') . '/';
            if (is_file($path . $lang . '.json.php')) {
                /** @psalm-suppress UnresolvableInclude */
                $lang = include $path . $lang . '.json.php';
                $intl->addArray($lang);
            } elseif (is_file($path . $lang . '.json')) {
                $intl->addFile($path . $lang . '.json');
            }

            $content = $preview && $token ?
                (string)$this->db()->val(
                    "SELECT content FROM tree_data WHERE id = ? AND lang = ? AND version = ?",
                    [ $page->id(), $page->language()->lang(), $token->getClaim('version') ]
                ) :
                (string)$this->db()->val(
                    "SELECT content FROM tree_data_pub WHERE id = ? AND lang = ?",
                    [ $page->id(), $page->language()->lang() ]
                );
            $content = json_decode($content, true) ?? [];
            $page->template()->addWidgets($content['widgets'] ?? []);
            $page->template()->addParams($content[(string)$page->template()->id()] ?? []);

            $template = $this->template($page->template());
            $widgets = [];
            foreach ($page->template()->zones() as $name) {
                $widgets[$name] = [];
                foreach ($page->template()->widgets($name) as $widget) {
                    $widgets[$name][] = $this->widget($widget);
                }
            }
            $res = $template->process($req, $page, $widgets);
            if ($preview || (int)$page->setting('nocache')) {
                $res->withAddedHeader('X-No-Cache', '1');
            }
            return $res;
        } catch (\Throwable $e) {
            $code = (int)($e->getCode() >= 400 && $e->getCode() < 600 ? $e->getCode() : 500);
            if ($code >= 500) {
                $this->logger()->addCritical($e->getMessage());
            }
            return $this->error($code);
        }
    }
}
