<?php

namespace backend\models;

use common\models\Imagem_artigo;
use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class UploadImagens extends Model
{
    /** @var UploadedFile[] */
    public $ficheiros;

    public function rules()
    {
        return [
            [['ficheiros'], 'file', 'extensions' => ['png', 'jpg', 'jpeg', 'webp'], 'maxFiles' => 5, 'maxSize' => 5 * 1024 * 1024],
        ];
    }

    public function attributeLabels()
    {
        return ['ficheiros' => 'Imagens'];
    }

    public function guardar($artigoId)
    {
        $pasta = Yii::getAlias('@frontend/web/uploads');
        FileHelper::createDirectory($pasta);
        $temCapa = Imagem_artigo::find()->where(['artigo_id' => $artigoId, 'foto_capa' => 1])->exists();

        foreach ($this->ficheiros as $ficheiro) {
            $nome = Yii::$app->security->generateRandomString(16) . '.' . strtolower($ficheiro->extension);
            if ($ficheiro->saveAs($pasta . '/' . $nome)) {
                $imagem = new Imagem_artigo();
                $imagem->artigo_id = $artigoId;
                $imagem->caminho_ficheiro = 'uploads/' . $nome;
                $imagem->foto_capa = $temCapa ? 0 : 1;
                $temCapa = $imagem->save() || $temCapa;
            }
        }
    }
}
