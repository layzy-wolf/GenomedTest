<?php
namespace app\controllers;

use app\helpers\CurlHelper;
use Yii;
use app\models\Links;
use yii\helpers\VarDumper;
use yii\rest\Controller;

class RestController extends Controller {

    public function actionHandleUri() 
    {
        $request = \Yii::$app->request;
        $fields = $request->getBodyParams();

        if (!isset($fields["uri"])) {
            return $this->asJson([
                'error' => 'Missing "uri" parameter',
            ])->setStatusCode(400, 'Bad Request');
        }

        if (!filter_var($fields["uri"], FILTER_VALIDATE_URL)) {
            return $this->asJson([
                'error' => 'Invalid "uri" parameter: must be a valid URI',
            ])->setStatusCode(400, 'Bad Request');
        }

        $access = CurlHelper::checkExists($fields["uri"]);
        if (!$access) {
            return $this->asJson([
                'error' => 'Invalid "uri" parameter: must be accessable',
            ])->setStatusCode(400, 'Bad Request');
        }

        $link = Links::make($fields["uri"]);

        return $this->asJson([
            'link' => Yii::$app->params["appUri"] . "/link/{$link->hash}",
            'qr_data' => $link->qr_data,
        ])->setStatusCode(200, 'OK');
    }
}