<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Аренда велосипедов';
?>
<div class="site-index">

    <div class="jumbotron hero-banner text-center mb-5">
        <h1 class="display-4 text-white">Аренда электровелосипедов</h1>

        <p class="lead">Катитесь где хотите и на чем хотите</p>
        
        <p><a class="btn btn-lg btn-success" href="<?= Url::to(['/site/rent']) ?>">Арендовать</a></p>
    </div>

    <hr>

    <div class="body-content">

    <h2 class="text-center mb-4">Наши преимущества</h2>

            <div class="row">
               <div class="col-lg-4 mb-4">
               <div class="card h-100 shadow-sm">
               <div class="card-body">
               <h2 class="h2">Экологичность</h3>
               <p class="text-muted mb-0">Электровелосипеды – это экологически чистый вид транспорта, который помогает снизить выбросы углекислого газа и уменьшить загрязнение окружающей среды.</p>
            </div>
        </div>
    </div>
        <div class="col-lg-4 mb-4">
        <div class="card h-100 shadow-sm">
        <div class="card-body">
            <h2 class="h2">Удобство и мобильность</h3>
            <p class="text-muted mb-0">Электровелосипеды позволяют быстро и легко передвигаться по городу, избегая пробок и парковок.</p>
            </div>
        </div>
    </div>

        <div class="col-lg-4 mb-4">
        <div class="card h-100 shadow-sm">
        <div class="card-body">
            <h2 class="h2">Широкий выбор</h3>
            <p class="text-muted mb-0">На нашем сайте представлен широкий выбор моделей электровелосипедов, чтобы каждый клиент мог выбрать наиболее подходящий для себя вариант.</p>
            </div>
        </div>
        </div>
    </div>
        <hr>
        <h2 class="text-center mb-4">Каталог</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <?= Html::img('@web/images/velik.webp', [
                        'class' => 'card-img-top bike-card-img',
                        'alt' => 'Городской электровелосипед EcoCity Comfort',
                    ]) ?>
                    <div class="card-body d-flex flex-column">
                        <h4 class="card-title">EcoCity Comfort</h4>
                        <p class="card-text text-muted small">Лёгкий городской электровелосипед для прогулок по паркам и набережным.</p>
                        
                        <ul class="list-unstyled small mb-4">
                            <li><strong>Запас хода:</strong> до 45 км</li>
                            <li><strong>Макс. скорость:</strong> 25 км/ч</li>
                            <li><strong>Стоимость:</strong> 600 ₽ / час</li>
                        </ul>

                        <div class="mt-auto">
                            <a href="<?= Url::to(['/site/rent']) ?>" class="btn btn-primary w-100">Арендовать</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <?= Html::img('@web/images/velik.webp', [
                        'class' => 'card-img-top bike-card-img',
                        'alt' => 'Городской электровелосипед EcoCity Comfort',
                    ]) ?>
                    <div class="card-body d-flex flex-column">
                        <h4 class="card-title">EcoCity Comfort</h4>
                        <p class="card-text text-muted small">Лёгкий городской электровелосипед для прогулок по паркам и набережным.</p>
                        
                        <ul class="list-unstyled small mb-4">
                            <li><strong>Запас хода:</strong> до 45 км</li>
                            <li><strong>Макс. скорость:</strong> 25 км/ч</li>
                            <li><strong>Стоимость:</strong> 600 ₽ / час</li>
                        </ul>

                        <div class="mt-auto">
                            <a href="<?= Url::to(['/site/rent']) ?>" class="btn btn-primary w-100">Арендовать</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <?= Html::img('@web/images/velik.webp', [
                        'class' => 'card-img-top bike-card-img',
                        'alt' => 'Городской электровелосипед EcoCity Comfort',
                    ]) ?>
                    <div class="card-body d-flex flex-column">
                        <h4 class="card-title">EcoCity Comfort</h4>
                        <p class="card-text text-muted small">Лёгкий городской электровелосипед для прогулок по паркам и набережным.</p>
                        
                        <ul class="list-unstyled small mb-4">
                            <li><strong>Запас хода:</strong> до 45 км</li>
                            <li><strong>Макс. скорость:</strong> 25 км/ч</li>
                            <li><strong>Стоимость:</strong> 600 ₽ / час</li>
                        </ul>

                        <div class="mt-auto">
                            <a href="<?= Url::to(['/site/rent']) ?>" class="btn btn-primary w-100">Арендовать</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>