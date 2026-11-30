<?php
/* @var $this yii\web\View */
/* @var $content string */

use yii\bootstrap5\Breadcrumbs;
use common\widgets\Alert;
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <?php
                        if (isset($this->blocks['content-header'])) {
                            echo $this->blocks['content-header'];
                        } else {
                            if ($this->title !== null) {
                                echo \yii\helpers\Html::encode($this->title);
                            } else {
                                echo \yii\inflector::camel2words(
                                    \yii\inflector::id2camel($this->context->action->id)
                                );
                            }
                        }
                        ?>
                    </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <?php
                    echo Breadcrumbs::widget([
                        'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                        'options' => ['class' => 'breadcrumb float-sm-right']
                    ]);
                    ?>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <?= Alert::widget() ?>
            <?= $content ?>
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>