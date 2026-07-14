<?php
/**
 * @var \vakata\intl\Intl $intl
 * @var \webpublic\components\Page $page
 * @var \vakata\http\Uri $url
 * @var \League\Plates\Template\Template $this
 */
?>
<footer class="footer">
    <div class="container">
        <h2 class="visually-hidden"><?= $this->e($intl('footer.contacts.title')); ?></h2>
        <div class="row">
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="contact contact--mf">
                    <h3 class="contact__header"><?= $this->e($intl('footer.mf.title')); ?></h3>
                    <ul class="contact__data">
                        <li class="contact__data--address"><?= $this->e($intl('footer.mf.address')); ?></li>
                        <li class="contact__data--tel"><a href="tel:<?= $this->e($intl('footer.mf.phone.clean')); ?>"><?= $this->e($intl('footer.mf.phone')); ?></a></li>
                        <li class="contact__data--mail"><a href="mailto:<?= $this->e($intl('footer.mf.email')); ?>"><?= $this->e($intl('footer.mf.email')); ?></a></li>
                    </ul>
                    <a class="contact__web" href="https://minfin.bg" target="_blank" rel="noopener noreferrer"><?= $this->e($intl('footer.mf.website')); ?></a>
                </div>

                <div class="contact contact--bnb mt-4">
                    <h3 class="contact__header"><?= $this->e($intl('footer.bnb.title')); ?></h3>
                    <ul class="contact__data">
                        <li class="contact__data--address"><?= $this->e($intl('footer.bnb.address')); ?></li>
                        <li class="contact__data--tel"><a href="tel:<?= $this->e($intl('footer.bnb.phone.clean')); ?>"><?= $this->e($intl('footer.bnb.phone')); ?></a></li>
                    </ul>
                    <a class="contact__web" href="https://bnb.bg/" target="_blank" rel="noreferrer"><?= $this->e($intl('footer.bnb.website')); ?></a>
                </div>
            </div>
            <div class="col-lg-12 col-xl-6 mb-3">
                <h2 class="partners__title w-100 text-lg-center"><?= $this->e($intl('footer.askaquestion')); ?></h2>
                <div class="partners">
                    <div class="row">
                        <div class="col-12">
                            <a class="partners__link partners__link--kfn" href="https://www.fsc.bg/"><span class="visually-hidden"><?= $this->e($intl('footer.signal.kfn')); ?></span></a>
                        </div>
                        <div class="col-12">
                            <a class="partners__link partners__link--nap" href="https://nra.bg/"><span class="visually-hidden"><?= $this->e($intl('footer.signal.nap')); ?></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-xl-3">
                <div class="partners">
                    <h2 class="partners__title"><?= $this->e($intl('footer.signal.title')); ?></h2>
                    <div class="row">
                        <div class="col-12">
                            <a class="partners__link partners__link--kzp" href="https://www.kzp.bg/"><span class="visually-hidden"><?= $this->e($intl('footer.signal.kzp')); ?></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row my-3">
            <div class="copyrights col-md-auto">
                <p><?= $this->e($intl('footer.official')); ?></p>
                <p><?= $this->e(date('Y')); ?> © <?= $this->e($intl('footer.rights')); ?></p>
                <nav>
                    <a href="<?= $this->e($url($page->language()->code() . '/privacy-policy')); ?>">
                        <?= $this->e($intl('footer.gdpr')); ?>
                    </a>
                    <a href="<?= $this->e($url($page->language()->code() . '/accessibility')); ?>">
                        <?= $this->e($intl('footer.accessibility')); ?>
                    </a>
                    <a href="<?= $this->e($url($page->language()->code() . '/terms')); ?>">
                        <?= $this->e($intl('footer.term')); ?>
                    </a>
                    <a href="<?= $this->e($url($page->language()->code() . '/sitemap')); ?>">
                        <?= $this->e($intl('footer.sitemap')); ?>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</footer>
