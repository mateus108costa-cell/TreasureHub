<?php

use backend\models\UserForm;
use common\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Utilizadores';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <p>
        <?= Html::a('Criar utilizador', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'username',
            'email:email',
            [
                'attribute' => 'role',
                'label' => 'Role',
                'format' => 'raw',
                'filter' => UserForm::optsRole(),
                'value' => function ($model) {
                    $roles = Yii::$app->authManager->getRolesByUser($model->id);
                    $badges = array_map(function ($role) {
                        return Html::tag('span', Html::encode($role->name), ['class' => 'badge badge-primary']);
                    }, $roles);
                    return implode(' ', $badges);
                },
            ],
            [
                'attribute' => 'status',
                'label' => 'Estado',
                'filter' => UserForm::optsStatus(),
                'value' => function ($model) {
                    return UserForm::optsStatus()[$model->status] ?? $model->status;
                },
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, User $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
                'visibleButtons' => [
                    'delete' => function ($model) {
                        return $model->id != Yii::$app->user->id;
                    },
                ],
            ],
        ],
    ]); ?>

</div>
