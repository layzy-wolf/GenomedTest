<?php

namespace app\controllers;

use app\log\Logger;
use Yii;
use yii\web\Controller;
use app\models\Links;
use yii\helpers\Url;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return parent::behaviors();
    }

    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionRedirect(string $hash)
    {
        /** @var Links $link */
        $link = Links::find()->where(["hash" => $hash])->one();

        if (!$link) {
            Yii::$app->log->getLogger()->log("User redirecting not found: {$hash}", Logger::LEVEL_INFO);

            return $this->render('linkNotFound');
        }

        $link->addCount();

        Yii::$app->log->getLogger()->log("User redirected successfully: [{$link->hash}]{$link->original_link}", Logger::LEVEL_INFO);

        return $this->redirect($link->original_link);
    }
}
