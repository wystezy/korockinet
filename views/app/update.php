<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\App $model */

$this->title = 'Обновить заявку: ' . $model->id;

?>
<div class="app-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
