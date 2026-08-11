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
        'title'     => 'Страницата не е намерена'
    ]
);
?>
<main>
    <div class="container">
        <div class="page-content">
            <div class="error error--404">
                <div class="row">
                    <div class="col-md-6 col-lg-4 mx-auto">
                        <h1 class="error__title">Тази страница не съществува</h1>
                        <p>Ето някои най-срещани причини за това:</p>
                        <ul>
                            <li>Грешно въведен адрес</li>
                            <li>Грешка при копиране на адреса</li>
                            <li>Непълен адрес</li>
                            <li>Преместено съдържание</li>
                            <li>Изтрита страница</li>
                        </ul>
                        <a href="/bg" class="btn u-btn">Към началната страница</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
