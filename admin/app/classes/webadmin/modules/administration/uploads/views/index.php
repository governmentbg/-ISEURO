<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\http\Request $req
 * @var string $cspNonce
 * @var \vakata\http\Uri $url
 * @var callable (string): string $asset
 * @var \vakata\intl\Intl $intl
 * @var callable (string): mixed $config
 */
?>
<?php
$this->insert('crud::index', $this->data());
?>
<script nonce="<?= $this->e($cspNonce) ?>">
if (window.parent && window.parent !== window.self && window.location.href.indexOf('add') !== -1) {
    $('.row-operations').children('.plupload-container').show();
}
</script>