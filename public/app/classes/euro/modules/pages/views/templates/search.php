<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var ?string $term
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var array<int,array<string,string>> $results
 * @var \vakata\http\Uri $url
 * @var \vakata\intl\Intl $intl
 * @var array{current:int,perPage:int,min:int,max:int} $pagination
 */
?>
<?php
$this->layout(
    'euro::html',
    [
        'lang'      => $page->language()->code(),
        'title'     => $page->title(),
        'current'   => rtrim($page->url(), '*'),
        'meta'      => $page->settings()
    ]
);
?>
<?php $this->insert('euro::_header', [ 'menu' => $page->menu(), 'page' => $page ]); ?>
<main>
    <div class="home-section image-banner-section">
        <div class="container">
            <div class="image-banner">
                <img src="<?= $this->e($url('assets/images/jpg/image-banner-' . ($page->language()->code()) . '.jpg')); ?>"
                    alt="EU">
            </div>
        </div>
    </div>
    <div class="container">
        <div class="page-header">
            <h1 class="page-header__title">
                <span><?= $this->e($intl('search.results')); ?>
                </span><?= $this->e($term ?? ''); ?>
            </h1>
        </div>
    </div>
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
    <div class="container">
        <section class="page-section">
            <h2 class="visually-hidden"><?= $this->e($intl('search.results')); ?></h2>
            <?php if (count($results)) : ?>
                <ul class="search-result__list">
                    <?php foreach ($results as $item) : ?>
                        <li>
                            <a class="search-result" href="<?= $this->e($url(ltrim($item['url'], '/'))); ?>">
                                <div class="row">
                                    <div class="col-sm-10 col-xl-11">
                                        <div class="search-result__content">
                                            <h3 class="news__title"><?= $this->e($item['title']); ?></h3>
                                            <p class="search-result__excerpt">
                                                <?= strip_tags($item['marked'], '<strong>'); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?= $this->insert(
                    'euro::_pagination',
                    [ 'pagination' => $pagination, 'page' => $page, 'params' => [ 'term' => $term ] ]
                ); ?>
            <?php endif; ?>
        </section>
    </div>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
</main>
<?php $this->insert('euro::_footer', [ 'page' => $page ]); ?>