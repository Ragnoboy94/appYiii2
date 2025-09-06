<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ArrayDataProvider;

class Task extends Model
{
    public $id;
    public $order;
    public $title;
    public $checked;

    public const CACHE_KEY = 'tasks';

    private const INIT_DATA = [
        ['id' => 4, 'order' => 2, 'title' => 'Сделать тестовое задание', 'checked' => false],
        ['id' => 2, 'order' => 1, 'title' => 'Написать документацию', 'checked' => true],
        ['id' => 1, 'order' => 3, 'title' => 'Отправить на проверку', 'checked' => false],
    ];

    public function rules()
    {
        return [
            [['id', 'order'], 'integer'],
            [['title'], 'string'],
            [['checked'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название задачи',
            'checked' => 'Выполнено',
        ];
    }

    private static function loadAll()
    {
        return Yii::$app->cache->getOrSet(self::CACHE_KEY, function () {
            return self::INIT_DATA;
        });
    }

    private static function saveAll($tasks)
    {
        Yii::$app->cache->set(self::CACHE_KEY, $tasks);
    }

    public static function search($params = [])
    {
        $tasks = self::loadAll();
        usort($tasks, fn($a, $b) => $a['order'] <=> $b['order']);
        return new ArrayDataProvider([
            'allModels' => $tasks,
            'pagination' => false,
        ]);
    }

    public static function findOne($id)
    {
        foreach (self::loadAll() as $task) {
            if ($task['id'] == $id) {
                $model = new self();
                $model->setAttributes($task, false);
                return $model;
            }
        }
        return null;
    }

    public function save($runValidation = true, $attributeNames = null)
    {
        if ($runValidation && !$this->validate($attributeNames)) {
            return false;
        }
        $tasks = self::loadAll();
        foreach ($tasks as &$task) {
            if ($task['id'] == $this->id) {
                $task = $this->attributes;
                break;
            }
        }
        self::saveAll($tasks);
        return true;
    }
}