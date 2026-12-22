<?php

namespace common\mosquitto;

class Publicador
{
    public static function publicar($canal, $dados)
    {
        try {
            $mqtt = new phpMQTT('127.0.0.1', 1883, 'treasurehub-' . uniqid());
            if ($mqtt->connect()) {
                $mqtt->publish($canal, json_encode($dados, JSON_UNESCAPED_UNICODE));
                $mqtt->close();
            }
        } catch (\Throwable $e) {
            \Yii::warning('Mosquitto indisponível: ' . $e->getMessage());
        }
    }
}