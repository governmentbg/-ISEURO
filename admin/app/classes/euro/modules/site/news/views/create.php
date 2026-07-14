<?php
/**
 * @var string $cspNonce
 * @var \League\Plates\Template\Template $this
 */
?>
<?php require_once __DIR__ . '/../../../../../webadmin/modules/common/crud/views/create.php'; ?>
<script nonce="<?= $this->e($cspNonce) ?>">
    $('input[name=title]').trigger('input');
    var timeout = false,
        map = {'щ':'sht', 'Ж':'Zh', 'ц':'ts', 'ч':'ch', 'ш':'sh', 'ю':'yu', 'я':'ya', 'Щ':'Sht', 'ж':'zh', 'Ц':'Ts', 'Ч':'Ch', 'Ш':'Sh', 'Ю':'Yu', 'Я':'Ya', 'а':'a', 'б':'b', 'в':'v', 'г':'g', 'д':'d', 'е':'e', 'з':'z', 'и':'i', 'й':'y', 'к':'k', 'л':'l', 'м':'m', 'н':'n', 'о':'o', 'п':'p', 'р':'r', 'с':'s', 'т':'t', 'у':'u', 'ф':'f', 'х':'h', 'ъ':'a', 'ь':'y', 'А':'A', 'Б':'B', 'В':'V', 'Г':'G', 'Д':'D', 'Е':'E', 'З':'Z', 'И':'I', 'Й':'Y', 'К':'K', 'Л':'L', 'М':'M', 'Н':'N', 'О':'O', 'П':'P', 'Р':'R', 'С':'S', 'Т':'T', 'У':'U', 'Ф':'F', 'Х':'H', 'Ъ':'A', 'Ь':'Y'};
    $(document).on('keypress paste', 'input[name=title]', function () {
        var that = $(this);
        if (timeout) { clearTimeout(timeout); }
        timeout = setTimeout(function () {
            var string = that.val();
            for (var key in map) {
                string = string.replace(RegExp(key, 'g'), map[key]);
            }
            string = string.trim().substr(0, 80).replace(RegExp(' ', 'g'), '-').trim('-').replace(RegExp('/', 'g'), '-').replace(/[^a-z0-9]/gi, '-');
            $('input[name=slug]').val(string.toLowerCase().replace(/-+/g, '-'));
        }, 500);
    });
</script>