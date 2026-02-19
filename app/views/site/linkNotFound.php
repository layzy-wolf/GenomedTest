<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
/** @var yii\web\View $this */

$this->title = 'My Yii Application';
?>
<script defer>
    $(document).ready(() => {
        $("#uri-form").submit((ev) => {
            ev.preventDefault();
            ev.stopPropagation();
        });
    });
</script>

<div class="site-index">
    <div class="d-flex flex-column justify-content-center g-3">
        <h1>Link Not Found!</h1>
        <a href="<?= Yii::$app->homeUrl ?>">Go Back</a>
    </div>
</div>
