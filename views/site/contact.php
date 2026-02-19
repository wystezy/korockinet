<?php


/** @var yii\web\View $this */

use yii\helpers\Html;

// Писать в самом верху файла .php (после namespace или use)
$this->registerCssFile('@web/css/custom-form-styles.css');
$this->title = 'Контакты';

?>

<div class="site-contact">

<div class="site-contact contact-section">

    <div class="row">
        <div class="col-md-6 mb-3">
            <h4>Наши контакты</h4>
            <p><strong>Адрес:</strong> г. Санкт-Петербург, Большой Сампсониевский проспект, 19Б</p>
            <p><strong>Телефон:</strong> +7 (911) 012-11-11</p>
            <p><strong>Email:</strong> <a href="mailto:info@mirpara.ru">online@mirpara.ru</a></p>
        </div>
        <div class="col-md-6 mb-3">
            <h4>Карта</h4>
            <div id="map" style="width: 100%; height: 400px;"></div>
        </div>
    </div>  
</div>

<script src="https://api-maps.yandex.ru/2.1/?apikey=&lang=ru_RU" type="text/javascript"></script>
<script type="text/javascript">
    ymaps.ready(function () {
        var myMap = new ymaps.Map('map', {
            center: [59.9642302, 30.3450986], // Координаты Санкт-Петербурга
            zoom: 15
        });

        var myPlacemark = new ymaps.Placemark([59.9642302, 30.3450986], {
            balloonContent: 'МирПара'
        }, {
            preset: 'islands#redDotIcon'
        });

        myMap.geoObjects.add(myPlacemark);
    });
</script>


