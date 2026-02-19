<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\App $model */

$this->title = $model->id;

\yii\web\YiiAsset::register($this);
?>
<div class="app-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
          //  'id',
            'user_id',
            'course_id',
            'start',
            'count',
            'payment_optin',
            'feedback:ntext',
        ],
    ]) ?>

</div>
