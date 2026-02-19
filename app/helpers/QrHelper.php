<?php
namespace app\helpers;

use Da\QrCode\Component\QrCodeComponent;
use Yii;

class QrHelper {

    public static function getComponent(): QrCodeComponent
    {
        return Yii::$app->get('qr');
    }
}