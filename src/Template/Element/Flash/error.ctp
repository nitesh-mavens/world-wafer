<?php
if (!isset($params['escape']) || $params['escape'] !== false) {
    $message = h($message);
}
?>
<!--div class="message error" onclick="this.classList.add('hidden');"><?= $message ?></div-->

<div class="wrapper wrapper-content animated fadeIn">
   
            <div class="col-lg-12">
                            <div class="alert alert-danger alert-dismissable">
                                <button aria-hidden="true" onclick="this.classList.add('hidden');" data-dismiss="alert" class="message error close" type="button">×</button>
                                <a class="alert-link" href="#"><?= $message ?></a>.
                            </div>
            </div>
</div>
