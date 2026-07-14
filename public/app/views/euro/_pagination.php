
<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \webpublic\components\Page $page
 * @var array<string,int> $pagination
 * @var ?array<mixed,mixed> $params
 */
?>
<?php if (!isset($params)) : ?>
    <?php $params = []; ?>
<?php endif; ?>
<div class="page-nav">
    <nav aria-label="Page navigation example">
        <ul class="page-nav__list pagination">
            <?php if ($pagination['current'] > 1) : ?>
                <li class="page-item">
                    <a class="page-link page-prev"
                        href="<?php
                                    echo $this->e(
                                        $url(
                                            $page->url(),
                                            array_merge($params, [ 'p' => $pagination['current'] - 1 ])
                                        )
                                    );
                                ?>"
                        aria-label="<?= $this->e($intl('pagination.prev')); ?>"> </a>
                </li>
            <?php endif; ?>
            <?php for ($i = $pagination['min']; $i <= $pagination['max']; $i++) : ?>
                <li class="page-item">
                    <a class="page-link<?= $i === $pagination['current'] ? ' page-active' : ''; ?>"
                        href="<?= $this->e($url($page->url(), array_merge($params, [ 'p' => $i ]))); ?>">
                        <?= $this->e((string) $i); ?>
                    </a>
                </li>
            <?php endfor; ?>
            <?php if ($pagination['current'] < $pagination['max']) : ?>
                <li class="page-item">
                    <a class="page-link page-next"
                        href="<?php
                                    echo $this->e(
                                        $url(
                                            $page->url(),
                                            array_merge($params, [ 'p' => $pagination['current'] + 1 ])
                                        )
                                    );
                                ?>"
                        aria-label="<?= $this->e($intl('pagination.next')); ?>"> </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>