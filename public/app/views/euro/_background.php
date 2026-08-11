<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<int,\euro\modules\AbstractWidget> $widgets
 * @var string $title
 */
?>
<section class="home-section home-section--video medium">
    <div class="container">
        <?php $this->insert('euro::_tabs', [ 'widgets' => $widgets, 'title' => $title ]); ?>
    </div>
</section>