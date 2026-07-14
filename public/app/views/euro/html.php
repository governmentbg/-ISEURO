<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var string $lang
 * @var string $title
 * @var \vakata\http\Uri $url
 * @var array{type:string,title:string,description:string,locale:string,image:string} $meta
 * @var string $current
 * @var \vakata\intl\Intl $intl
 * @var callable $asset
 * @var bool $CLI
 */
?>
<!DOCTYPE html>
<html lang="<?= $this->e($lang ?? 'bg') ?>">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $this->e('evroto.bg :: ' . ($title ?? 'Page')); ?></title>

        <?php if (isset($meta)) : ?>
            <meta property="og:type" content="<?= $this->e($meta['type'] ?? 'website') ?>" />
            <meta property="og:title" content="<?= $this->e($title ?? $meta['title'] ?? 'Page') ?>" />
            <meta property="og:description" content="<?= $this->e($meta['description'] ?? '') ?>" />
            <meta property="og:locale"
                content="<?= $this->e($meta['locale'] ?? ($lang === 'bg' ? 'bg_BG' : 'en_US')) ?>" />
            <meta property="og:url" content="<?= $this->e($url(($current), [], true)) ?>" />
            <?php if (isset($meta['image'])) : ?>
                <meta property="og:image"
                    content="<?= $this->e($url($meta['image'], [], true)); ?>" />
            <?php else: ?>
                <meta property="og:image"
                    content="<?= $this->e($url('assets/images/png/evroto-og-' . $lang . '.png', [], true)); ?>" />
            <?php endif; ?>
        <?php endif ?>
        <link rel="icon" href="<?= $this->e($url('assets/icons/favicon.ico')); ?>" sizes="any" />
        <!-- 32×32 -->
        <link rel="icon" href="<?= $this->e($url('assets/icons/favicon.svg')); ?>" type="image/svg+xml" />
        <link rel="apple-touch-icon" href="<?= $this->e($url('assets/icons/apple-touch-icon.png')); ?>" />
        <link rel="manifest" href="<?= $this->e($url('assets/icons/manifest.webmanifest')); ?>"
            crossorigin="use-credentials" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/css/bootstrap.min.css')); ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/css/video-js.css')); ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/css/main.css')); ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/accessibility/accessibility.css')); ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/css/secondary.css')); ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/css/conference.css')); ?>" />
        <?php if (!$CLI) : ?>
            <script nonce="<?= $cspNonce; ?>">
                var _paq = window._paq = window._paq || [];
                _paq.push(['trackPageView']);
                _paq.push(['enableLinkTracking']);
                (function() {
                var u="//track.uslugi.io/";
                _paq.push(['setTrackerUrl', u+'matomo.php']);
                _paq.push(['setSiteId', '30']);
                var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
                g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
                })();
            </script>
        <?php endif; ?>
        <?= $this->section('head'); ?>
    </head>
    <body>
        <?= $this->section('content'); ?>
        <div class="chatbot">
            <button class="chatbot__toggle btn" aria-label="Chatbot"></button>
        </div>
        <div class="widget">
            <button id="widgetToggle" class="widget__toggle btn"
                aria-label="<?= $this->e($intl('calculator.title')); ?>" aria-controls="widgetCalc"
                aria-expanded="false"></button>
            <div id="widgetCalc" class="widget__calculator">
                <div class="calculator">
                    <small class="mx-3 px-2 ps-lg-3 mb-1"><?= $this->e($intl('calculator.exchange')); ?></small>
                    <div class="col-12 position-relative">
                        <label class="calculator__label" for="calcLev">
                            <?= $this->e($intl('calculator.bgn')); ?>
                        </label>
                        <input type="text" class="calculator__input form-control" id="widgetCalcLev" placeholder="0" />
                    </div>
                    <div class="col-12 position-relative">
                        <label class="calculator__label" for="calcEuro">
                            <?= $this->e($intl('calculator.euro')); ?>
                        </label>
                        <input type="text" class="calculator__input form-control" id="widgetCalcEuro" placeholder="0"/>
                    </div>
                    <h2 class="widget__title"><?= $this->e($intl('calculator.title')); ?></h2>
                </div>
            </div>
        </div>
        <script src="<?= $this->e($asset('assets/scripts/bootstrap.bundle.min.js')); ?>"></script>
        <script src="<?= $this->e($asset('assets/scripts/video.min.js')); ?>"></script>
        <script src="<?= $this->e($asset('assets/scripts/youtube.js')); ?>"></script>
        <script src="<?= $this->e($asset('assets/accessibility/accessibility.js')); ?>"></script>
        <script src="<?= $this->e($asset('assets/scripts/index.js')); ?>"></script>
    </body>
</html>
