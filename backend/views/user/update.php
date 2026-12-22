<?php

/** @var yii\web\View $this */
/** @var backend\models\UserForm $model */

$user = $model->getUser();

$this->title = 'Editar utilizador: ' . $user->getOldAttribute('username');
$this->params['breadcrumbs'][] = ['label' => 'Utilizadores', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $user->getOldAttribute('username'), 'url' => ['view', 'id' => $user->id]];
$this->params['breadcrumbs'][] = 'Editar';
?>
<div class="user-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
