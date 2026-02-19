<?php

use app\models\Course;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\CourseSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Бани';

?>
<div class="admin-panel">
    <div class="admin-header">
        <div class="admin-user-info">
    </div>
    <div>
        <h2 class="section-title">Быстрый доступ</h2>
            <!-- Курсы -->
            <a href="<?= Url::to(['/app']) ?>">
                    <h6>Бани</h6>
            </a>
            <!-- Пользователи -->
            <a href="<?= Url::to(['/user']) ?>">
                    <h6>Пользователи</h6>
            </a>
    </div>
</div>

<?php
?>
<div class="course-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Создать баню', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'name',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Course $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
