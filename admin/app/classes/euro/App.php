<?php

declare(strict_types=1);

namespace euro;

use vakata\config\Config;
use vakata\random\Generator;
use webadmin\App as WebadminApp;

class App extends WebadminApp
{
    public static function init(): self
    {
        /** @psalm-suppress InvalidArgument */
        return new self(
            (require __DIR__ . '/../../../.env.php') ?? Config::parseEnvFile(__DIR__ . '/../../../.env')
        );
    }
    public function middlewares(): array
    {
        return [
            "MIDDLEWARE_LOGGER" => \webadmin\middleware\Logger::class,
            "MIDDLEWARE_CLIENTIP" => \base\middleware\ClientIP::class,
            "MIDDLEWARE_USER" => \webadmin\middleware\User::class,
            "MIDDLEWARE_FIXER" => \base\middleware\Fixer::class,
            "MIDDLEWARE_SESSION" => \base\middleware\Session::class,
            "MIDDLEWARE_USERDECORATOR" => \webadmin\middleware\UserDecorator::class,
            "MIDDLEWARE_PUSHNOTIFICATIONS" => \webadmin\middleware\PushNotifications::class,
            "MIDDLEWARE_HTTPS" => \base\middleware\HTTPS::class,
            "MIDDLEWARE_GZIP" => \base\middleware\Gzip::class,
            "MIDDLEWARE_OWASP" => \euro\middleware\OWASP::class,
            "MIDDLEWARE_CSP" => \base\middleware\CSP::class,
            "MIDDLEWARE_FP" => \base\middleware\FP::class,
            "MIDDLEWARE_PP" => \base\middleware\PP::class,
            "MIDDLEWARE_RATELIMIT" => \webadmin\middleware\Ratelimit::class,
            "MIDDLEWARE_IDS" => \base\middleware\IDS::class,
            "MIDDLEWARE_CSRF" => \webadmin\middleware\CSRF::class,
            "MIDDLEWARE_CORS" => \base\middleware\CORS::class,
            "MIDDLEWARE_INTL" => \base\middleware\Intl::class,
            "MIDDLEWARE_RESTORE" => \webadmin\middleware\Restore::class,
            "MIDDLEWARE_REGISTER" => \webadmin\middleware\Register::class,
            "MIDDLEWARE_BASIC" => \webadmin\middleware\Basic::class,
            "MIDDLEWARE_AUTH" => \webadmin\middleware\Auth::class,
            "MIDDLEWARE_TFA" => \webadmin\middleware\TFA::class,
            "MIDDLEWARE_MAINTENANCE" => \webadmin\middleware\Maintenance::class,
            "MIDDLEWARE_TRANSACTION" => \base\middleware\Transaction::class,
            "MIDDLEWARE_UPLOADS" => \webadmin\middleware\Uploads::class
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
                        'default-src'    => "'self'",
                        'script-src'     => ["'self'", "'nonce-" . $nonce . "'"],
                        'style-src'      => ["'self'", "'nonce-" . $nonce . "'"],
                        'img-src'        => ["'self'", "data:", "blob:", "https://*.openstreetmap.org"],
                        'font-src'       => ["'self'", "data:"],
                        'frame-src'      => ["'self'"],
                        'report-uri'     => $req->getUrl()->linkTo('csp-report', [], true),
                        'style-src-elem' => ["'self'", "'nonce-" . $nonce . "'"],
                        'style-src-attr' => ["'self'", "'nonce-" . $nonce . "'"]
                    ]);
            case \euro\middleware\OWASP::class:
                return new \euro\middleware\OWASP($this->url()->linkTo('xss-report', [], true));
            default:
                return parent::middleware($class);
        }
    }
}
