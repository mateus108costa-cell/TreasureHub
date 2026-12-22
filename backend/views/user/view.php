<?php

use backend\models\UserForm;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\User $model */

$this->title = $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Utilizadores', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$roles = array_keys(Yii::$app->authManager->getRolesByUser($model->id));
?>
<div class="user-view">

    <p>
        <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php if ($model->id != Yii::$app->user->id): ?>
            <?= Html::a('Apagar', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Tem a certeza que quer apagar este utilizador?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'username',
            'email:email',
            ['label' => 'Role', 'value' => implode(', ', $roles)],
            ['label' => 'Estado', 'value' => UserForm::optsStatus()[$model->status] ?? $model->status],
            ['attribute' => 'created_at', 'label' => 'Criado em', 'format' => ['date', 'php:d/m/Y H:i']],
            ['attribute' => 'updated_at', 'label' => 'Atualizado em', 'format' => ['date', 'php:d/m/Y H:i']],
        ],
    ]) ?>

</div>
