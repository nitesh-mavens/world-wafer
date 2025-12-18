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
         'sr_no' => $this->Custom->getLangSettings('COMMON_SR_NO',$langarray),
         'sheet_name' => $this->Custom->getLangSettings('SHEET_NAME',$langarray),
         'uploaded_at' => $this->Custom->getLangSettings('UPLOADED_AT',$langarray),
         'actions' => $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray)
     ]
    );
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                <h5><?= $this->Custom->getLangSettings('IMPORT_HISTORY',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                    <?=$html;?>
                </div>
            </div>
        </div>
    </div>
</div>

