<?php

use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Пользователи';

?>
<div class="admin-panel">
    <div class="admin-header">
        <div class="admin-user-info">
    </div>
    <div>
        <h2 class="section-title">Быстрый доступ</h2>
            <!-- Курсы -->
            <a href="<?= Url::to(['/course']) ?>">
                    <h6>Бани</h6>
            </a>
            <!-- Пользователи -->
            <a href="<?= Url::to(['/app']) ?>">
                    <h6>Заявки</h6>
            </a>
    </div>
</div>

<?php
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Создать пользователя', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

           // 'id',
            'full_name',
            'username',
            'email:email',
            'password',
            //'phone',
            //'admin',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, User $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
