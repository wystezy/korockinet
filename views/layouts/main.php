<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>

<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
    <?php
    NavBar::begin([
    'brandLabel' => Html::img('@web/assets/uploads/logo.png',[
        'style' => 'height: 40px; width: auto; margin-right: 10px; display: inline-block; vertical-align: middle;'
                    ]) . Yii::$app->name,
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top']
    ]);
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav'],
        'items' => [
            ['label' => 'Главная', 'url' => ['/site/index']],
            ['label' => 'Бани', 'url' => ['/site/about']],
            ['label' => 'Контакты', 'url' => ['/site/contact']],


            Yii::$app->user->isGuest
                ? ['label' => 'Вход', 'url' => ['/site/login']]
                : '<li class="nav-item">'
                    . Html::beginForm(['/site/logout'])
                    . Html::submitButton(
                        'Выход (' . Yii::$app->user->identity->username . ')',
                        ['class' => 'nav-link btn btn-link logout']
                    )
                    . Html::endForm()
                    . '</li>',

            Yii::$app->user->isGuest
                ? ''
                : (Yii::$app->user->identity->isAdmin() ? ['label' => 'Панель администратора', 'url' => ['/admin']] 
                : ['label' => 'Личный кабинет']), 
        ]
    ]);
    NavBar::end();
    ?>
</header>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">

        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="mt-auto">
    <div class="container">
        <div class="row py-4">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="footer-brand mb-3">
                    <?= Html::img('@web/assets/uploads/logo.png', [
                        'alt' => 'МирПара',
                        'class' => 'footer-logo',
                        'style' => 'height: 40px; width: auto; margin-right: 10px; display: inline-block; vertical-align: middle;'
                    ]) ?>
                    <h5 class="d-inline-block mb-0" style="vertical-align: middle;"><?= Yii::$app->name ?></h5>
                </div>
                <p class="footer-text mb-2">Информационная система для записи на онлайн курсы дополнительного профессионального образования.</p>

            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="footer-title mb-3">Контакты</h5>
                <div>
                    <span>г. Санкт-Петербург, Большой Сампсониевский проспект, 19Б</span>
                </div>
                <div >
                    <a href="tel:+79110121111">+7 (911) 012-11-11</a>
                </div>
                <div >
                    <a href="mailto:online@mirpara.ru">online@mirpara.ru</a>
                </div>

            </div>
            <div class="col-md-4">
                <h5 class="footer-title mb-3">Навигация</h5>
                <ul class="footer-links list-unstyled mb-3">
                    <li class="mb-2">
                        <a href="<?= Yii::$app->homeUrl ?>">Главная</a>
                    </li>
                    <li class="mb-2">
                        <a href="<?= \yii\helpers\Url::to(['/site/about']) ?>">Бани</a>
                    </li>
                    <li class="mb-0">
                        <a href="<?= \yii\helpers\Url::to(['/site/contact']) ?>">Контакты</a>
                    </li>
                </ul>

            </div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
