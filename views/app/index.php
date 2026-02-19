<?php
use app\models\App;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\AppSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Панель администратора';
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
            <a href="<?= Url::to(['/user']) ?>">
                    <h6>Пользователи</h6>
            </a>
    </div>
</div>

<?php
$this->title = 'Заявки';

?>
<div class="app-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Создать заявку', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'user_id',
            'course_id',
            'start',
            'count',
            //'payment_optin',
            //'feedback:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, App $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>


