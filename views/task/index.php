<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\data\ArrayDataProvider $dataProvider */

$this->title = 'Список задач';
$setStateUrl = Url::to(['task/set-state']);
?>

    <h1><?= Html::encode($this->title) ?></h1>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        'id',
        'title',
        [
            'attribute' => 'checked',
            'format' => 'raw',
            'value' => function ($model) {
                return Html::checkbox('checked', $model['checked'], [
                    'class' => 'task-checkbox',
                    'data-id' => $model['id'],
                ]);
            },
        ],
    ],
]); ?>

<?php
$js = <<<JS
$(document).on('change', '.task-checkbox', function() {
    var checkbox = $(this);
    var id = checkbox.data('id');
    var checked = checkbox.is(':checked') ? 1 : 0;
    $.post('$setStateUrl?id=' + id, {checked: checked})
        .fail(function() {
            alert('Ошибка при сохранении состояния');
            checkbox.prop('checked', !checked);
        });
});
JS;
$this->registerJs($js);
