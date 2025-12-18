<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */

 $html = $this->Custom->import_log_grid(
     'process_parameter_values',
     [
         'controller'=>'ProcessParameterValues',
         'action' => 'viewImportHistory'
     ],
     [
         'sr_no' => $this->Custom->langSettings('COMMON_SR_NO',$setlanguage),
         'sheet_name' => $this->Custom->langSettings('SHEET_NAME',$setlanguage),
         'uploaded_at' => $this->Custom->langSettings('UPLOADED_AT',$setlanguage),
         'actions' => $this->Custom->langSettings('COMMON_ACTIONS',$setlanguage)
     ]
    );
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                <h5><?= $this->Custom->langSettings('IMPORT_HISTORY',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
                    <?=$html;?>
                </div>
            </div>
        </div>
    </div>
</div>

