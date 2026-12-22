<?php

use yii\db\Migration;

class m261222_120000_add_rbac_permissions extends Migration
{
    // Permissões que cada role recebe. O avaliador herda o colecionador e o admin herda o avaliador.
    private $permissoes = [
        'colecionador' => [
            'comprar' => 'Comprar artigos',
            'pedirAvaliacao' => 'Pedir avaliações',
        ],
        'avaliador' => [
            'acederBackoffice' => 'Entrar no back-office',
            'verArtigo' => 'Ver artigos',
            'criarArtigo' => 'Criar artigos',
            'editarArtigo' => 'Editar artigos',
            'apagarArtigo' => 'Apagar artigos',
            'verCategoria' => 'Ver categorias',
            'responderAvaliacao' => 'Responder a avaliações',
        ],
        'admin' => [
            'gerirCategoria' => 'Criar, editar e apagar categorias',
            'gerirAvaliacao' => 'Criar e apagar avaliações',
            'gerirEncomenda' => 'Gerir encomendas',
            'gerirUtilizador' => 'Gerir utilizadores',
        ],
    ];

    public function safeUp()
    {
        $auth = \Yii::$app->authManager;

        foreach ($this->permissoes as $nomeRole => $lista) {
            $role = $auth->getRole($nomeRole);
            foreach ($lista as $nome => $descricao) {
                $permissao = $auth->createPermission($nome);
                $permissao->description = $descricao;
                $auth->add($permissao);
                $auth->addChild($role, $permissao);
            }
        }
    }

    public function safeDown()
    {
        $auth = \Yii::$app->authManager;

        foreach ($this->permissoes as $lista) {
            foreach (array_keys($lista) as $nome) {
                $auth->remove($auth->getPermission($nome));
            }
        }
    }
}
