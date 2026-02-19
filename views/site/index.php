<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap5;
/** @var yii\web\View $this */

$this->title = 'МирПара';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">МирПара</h1>

        <p class="lead">Информационная система для записи на онлайн курсы дополнительного профессионального образования.</p>
        <p class="lead">Чтобы записаться на курс необходимо зарегистрироваться.</p>

        <p><a class="btn btn-lg btn-success" href='user/create'>Регистрация</a></p>
    </div>
<?php
$slides = [
[
'file' => 'images1.jpg',
'title' => 'Русская баня',
'text' => 'Традиционный пар, берёзовые веники и уютная атмосфера для отдыха всей семьёй.'
],
[
'file' => 'images2.jpg',
'title' => 'Финская сауна',
'text' => 'Сухой жар, современный интерьер и идеальные условия для релакса.'
],
[
'file' => 'images3.jpg',
'title' => 'Турецкий хаммам',
'text' => 'Мягкий пар, мраморные лежаки и полноценное восстановление организма.'
],
];

$carouselItems = [];

foreach ($slides as $slide) {
$carouselItems[] = [
'content' => Html::img(
Yii::getAlias('@web/assets/uploads/' . $slide['file']),
[
'class' => 'd-block mx-auto product-carousel-image',
'alt' => $slide['title'],
]
),
'caption' => "

<h3>{$slide['title']}</h3>
<p>{$slide['text']}</p>

",
'options' => ['class' => 'text-center'],
];
}

echo \yii\bootstrap5\Carousel::widget([
'items' => $carouselItems,
'clientOptions' => ['interval' => 8000],
]);


?>
<style>
.carousel-caption {
    background: rgba(0,0,0,0.5);
    border-radius: 10px;
    padding: 15px;
}

.product-carousel-image {
    width: 95%;
    height: 600px;
    object-fit: cover;
}
</style>
