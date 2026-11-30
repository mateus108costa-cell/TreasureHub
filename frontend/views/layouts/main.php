<?php
/** @var yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use frontend\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\helpers\Html;

// 1. Primeiro carregam os estilos base do template Aranoz
$this->registerCssFile('@web/loja/css/bootstrap.min.css');
$this->registerCssFile('@web/loja/css/style.css');

// 2. Depois regista-se o AppAsset (carrega o teu css/site.css por último para ter prioridade)
AppAsset::register($this);

$this->registerJsFile('@web/loja/js/jquery.min.js', ['depends' => [\yii\web\YiiAsset::class]]);
$this->registerJsFile('@web/loja/js/main.js', ['depends' => [\yii\web\YiiAsset::class]]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100" data-bs-theme="light">

<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>

<body class="d-flex flex-column h-100">
    <?php $this->beginBody() ?>

    <!-- 1. Navbar fixa da loja -->
    <?= $this->render('_navbar') ?>

    <main id="main" class="flex-grow-1" role="main">
        <div class="container-fluid p-0">
            <?php if (!empty($this->params['breadcrumbs'])): ?>
                <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
            <?php endif ?>
            <?= Alert::widget() ?>

            <!-- 2. O conteúdo dinâmico da página atual injeta-se aqui -->
            <?= $content ?>
        </div>
    </main>

    <!-- 3. Rodapé fixo da loja -->
    <?= $this->render('_footer') ?>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>