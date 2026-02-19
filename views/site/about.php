<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Course[] $courses */
?>

<h1>Бани</h1>

<div class="row">
    <?php foreach ($courses as $course): ?>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <img src="<?= Yii::getAlias('@web/assets/uploads/images' . $course->id . '.jpg') ?>"
                    class="card-img-top"
                    alt="<?= Html::encode($course->name) ?>"
                    style="height:200px; object-fit:cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= Html::encode($course->name) ?></h5>
                    <div class="mt-auto">
                    <a href="<?= Url::to(['course/view', 'id' => $course->id]) ?>"
                    class="btn btn-primary w-100">Подробнее</a>
                    </div>
                </div>

            </div>
        </div>
    <?php endforeach; ?>
</div>
