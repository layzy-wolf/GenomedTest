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

            // Remove previous alert if it exists
            $("#bootstrap-alert").remove();

            const uriVal = $("#inputUri").val();
            if (!uriVal || !/^(https|http)?:\/\/[^\s$.?#].[^\s]*$/i.test(uriVal)) {
                const alertHtml = `
                    <div id="bootstrap-alert" class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                        Please enter a valid URI (it should start with http:// or https://)
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                // Insert alert after the form
                $("#uri-form").after(alertHtml);
                return;
            }

            $.ajax("/api/v1/handle-uri", {
                type: "POST",
                data: JSON.stringify({
                    uri: uriVal
                }),
                contentType: "application/json",
                dataType: "json",
            }).then((response) => {
                $("#uri-form").remove();

                const qrImg = `<img id="qr-image" src="${response.qr_data}" alt="QR Code" class="mb-3" style="display:block;max-width:250px;">`;
                const linkField = `
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="short-link" value="${response.link}" readonly>
                        <button class="btn btn-outline-secondary" type="button" id="copy-link-btn">Copy link</button>
                    </div>
                    <div id="copy-success" class="text-success" style="display:none;">Copied!</div>
                `;

                $("#qr-code").append(qrImg + linkField);

                $("#copy-link-btn").on("click", function() {
                    const linkInput = document.getElementById("short-link");
                    linkInput.select();
                    linkInput.setSelectionRange(0, 99999);

                    document.execCommand("copy");

                    $("#copy-success").fadeIn(200).delay(1000).fadeOut(200);
                });
            }).fail((xhr) => {
                const message = xhr.responseJSON?.error || "Something went wrong.";
                const alertHtml = `
                    <div id="bootstrap-alert" class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                $(".site-index").prepend(alertHtml);
            });
        });
    });
</script>

<div class="site-index">

    <form id="uri-form" class="row row-cols-lg-auto g-3 align-items-center mt-3 mb-3 w-100" action="<?= \yii\helpers\Url::to(['site/index']) ?>" method="get">
        <div class="col-auto mb-3 me-2 w-100" style="flex: 1">
            <input 
                type="text" 
                class="form-control" 
                id="inputUri" 
                name="uri" 
                placeholder="Enter URI"
                style="display: inline-block;"
            >
        </div>
        <div class="col-auto mb-3">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>

    <div class="d-flex align-items-center flex-column g-3" id="qr-code"></div>
</div>
