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
$this->insert('crud::index_actions', $this->data());
$this->insert('webadmin::field/file', [
    'field' => new vakata\html\Field(
        "file",
        ["name" => "temp"],
        ["picker" => false, "browse" => ["clss" => "ui green labeled icon button"]]
    )
]);
?>
<script nonce="<?= $this->e($cspNonce) ?>">
$('[name=temp]').on('changed.plupload', function (e, data) {
    window.location.href = "<?= $url('uploads/update/') ?>" + data.id;
});
if (window.parent && window.parent !== window.self) {
    $('.row-operations .plupload-container').hide();
}
</script>