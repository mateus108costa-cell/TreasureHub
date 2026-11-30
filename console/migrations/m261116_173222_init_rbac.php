<?php

use yii\db\Migration;

class m261116_173222_init_rbac extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = \Yii::$app->authManager;
        $auth->removeAll();

        $colecionador = $auth->createRole('colecionador');
        $colecionador->description = 'Colecionador da plataforma';
        $auth->add($colecionador);

        $avaliador = $auth->createRole('avaliador');
        $avaliador->description = 'Avaliador de artigos e produtos';
        $auth->add($avaliador);

        $admin = $auth->createRole('admin');
        $admin->description = 'Administrador do sistema';
        $auth->add($admin);

        $auth->addChild($avaliador, $colecionador);
        $auth->addChild($admin, $avaliador);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $auth = \Yii::$app->authManager;
        $auth->removeAll();
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261116_173222_init_rbac cannot be reverted.\n";

        return false;
    }
    */
}
