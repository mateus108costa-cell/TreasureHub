<?php

namespace common\models;

/**
 * Tabela auth_assignment do RBAC: liga cada utilizador ao seu role.
 *
 * @property string $item_name
 * @property string $user_id
 */
class AuthAssignment extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'auth_assignment';
    }
}
