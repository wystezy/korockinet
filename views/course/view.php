<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Course $model */

$this->title = $model->name;

\yii\web\YiiAsset::register($this);
?>
<div class="course-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="text-center mb-3">
        <?= Html::img(
            Yii::getAlias('@web/assets/uploads/images' . $model->id . '.jpg'),
            [
                'alt' => $model->name,
                'style' => 'width:70%; height:400px; object-fit:cover; border-radius:10px;'
            ]
        ); ?>
    </div>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'name',
        ],
    ]) ?>

</div>
