<?php

declare(strict_types=1);

namespace euro;

use euro\modules\documents\data\DocumentEntity;
use euro\modules\events\data\EventEntity;
use euro\modules\galleries\data\GalleryEntity;
use euro\modules\milestones\data\MilestoneEntity;
use euro\modules\news\data\NewsEntity;
use euro\modules\questions\data\QuestionEntity;
use euro\modules\videos\data\VideoEntity;
use League\Plates\Engine;
use vakata\config\Config;
use vakata\random\Generator;
use webpublic\App as WebpublicApp;
use vakata\database\schema\Mapper;
use vakata\files\File;
use vakata\http\Response;

class App extends WebpublicApp
{
    public static function init(): self
    {
        /** @psalm-suppress InvalidArgument */
        return new self(
            (require __DIR__ . '/../../../.env.php') ?? Config::parseEnvFile(__DIR__ . '/../../../.env')
        );
    }
    protected function mappers(): void
    {
        $this->db(true)
            ->setMapper('news', new Mapper($this->db(), 'news', NewsEntity::class))
            ->setMapper('uploads', $this->di()->instance(\webpublic\modules\pages\data\UploadsMapper::class))
            ->setMapper('galleries', new Mapper($this->db(), 'galleries', GalleryEntity::class))
            ->setMapper('videos', new Mapper($this->db(), 'videos', VideoEntity::class))
            ->setMapper('milestones', new Mapper($this->db(), 'milestones', MilestoneEntity::class))
            ->setMapper('questions', new Mapper($this->db(), 'questions', QuestionEntity::class))
            ->setMapper('events', new Mapper($this->db(), 'events', EventEntity::class))
            ->setMapper('documents', new Mapper($this->db(), 'documents', DocumentEntity::class));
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
            "MIDDLEWARE_OWASP" => \euro\middleware\OWASP::class,
            "MIDDLEWARE_CSP" => \base\middleware\CSP::class,
            // "MIDDLEWARE_FP" => \base\middleware\FP::class,
            // "MIDDLEWARE_PP" => \base\middleware\PP::class,
            "MIDDLEWARE_IDS" => \base\middleware\IDS::class,
            "MIDDLEWARE_CORS" => \base\middleware\CORS::class,
            "MIDDLEWARE_INTL" => \base\middleware\Intl::class,
            "MIDDLEWARE_UPLOADS" => \base\middleware\Uploads::class,
            "MIDDLEWARE_TRANSACTION" => \base\middleware\Transaction::class
        ];
    }
    public function middleware(string $class): callable
    {
        switch ($class) {
            case \base\middleware\CSP::class:
                $req = $this->req();
                $nonce = $req->isAjax() && !$req->isCors() && $req->hasHeader('X-CSPNonce') ?
                    $req->getHeaderLine('X-CSPNonce') :
                    Generator::string();
                $this->views()->addData([ 'cspNonce' => $nonce ]);

                return new \base\middleware\CSP([
                    'default-src'    => ["'self'", "https://track.uslugi.io"],
                    'script-src'     => [
                        "'self'",
                        "'nonce-" . $nonce . "'",
                        "https://www.youtube.com",
                        "https://track.uslugi.io"
                    ],
                    'style-src'      => ["'self'", "'nonce-" . $nonce . "'"],
                    'img-src'        => [
                        "'self'",
                        "data:",
                        "blob:",
                        "https://img.youtube.com",
                        "https://*.openstreetmap.org",
                        "https://track.uslugi.io"
                    ],
                    'font-src'       => ["'self'", "data:"],
                    'frame-src'      => ["'self'", "https://www.youtube.com"],
                    // 'report-uri'     => $req->getUrl()->linkTo('csp-report', [], true),
                    'style-src-elem' => ["'self'", "'unsafe-inline'"],
                    'style-src-attr' => ["'self'", "'unsafe-inline'"],
                    'worker-src'     => ["blob:"]
                ]);
            case \euro\middleware\OWASP::class:
                return new \euro\middleware\OWASP($this->url()->linkTo('xss-report', [], true));
            default:
                return parent::middleware($class);
        }
    }
    public function views(): Engine
    {
        $views = parent::views();

        $views->addData([
            'formatByteSize' => function (int $bytes): string {
                if ($bytes == 0) {
                    return '0 kB';
                }
                if ($bytes >= 1073741824) {
                    $bytes = number_format($bytes / 1073741824, 2) . ' GB';
                } elseif ($bytes >= 1048576) {
                    $bytes = number_format($bytes / 1048576, 2) . ' MB';
                } elseif ($bytes >= 1024) {
                    $bytes = number_format($bytes / 1024, 2) . ' kB';
                } elseif ($bytes > 1) {
                    $bytes = $bytes . ' bytes';
                } elseif ($bytes == 1) {
                    $bytes = $bytes . ' byte';
                } else {
                    $bytes = '0 bytes';
                }
                return $bytes;
            },
            'fileUrl' => function (?File $file): ?string {
                return isset($file) ?
                    $this->config()->getString('UPLOAD_URL') . '/' . $file->id() . '/' . $file->name() :
                    null;
            },
            'CLI'   => $this->config()->getBool('CLI')
        ]);

        return $views;
    }
    public function error(int $code): Response
    {
        return new Response(
            $code,
            $this->views()
                ->render(
                    'euro::' . ($code >= 400 && $code < 500 ? '404' : '500')
                )
        );
    }
}
