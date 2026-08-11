<?php
/**
 * @var \League\Plates\Template\Template $this
 */
?>
<?php
$this->layout(
    'euro::html',
    [
        'lang'      => 'bg',
        'title'     => 'Сървърна грешка'
    ]
);
?>
<main>
    <div class="container">
        <div class="page-content">
            <div class="error error--500">
                <div class="row">
                    <div class="col-md-6 col-lg-4 mx-auto">
                        <h1 class="error__title">Нещо се счупи</h1>
                        <p>Вината не е у Вас. Изглежда нещо не е наред с нашата система.
                            Няма място за притеснение – екипът ни работи, за да отстрани проблема възможно най-скоро.
                        </p>
                        <p>Моля, опитайте отново след няколко минути.</p>
                        <a href="/bg" class="btn u-btn">Към началната страница</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
