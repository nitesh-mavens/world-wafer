<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */

 $html = $this->Custom->import_log_grid(
     'measurement_type_value',
     [
         'controller'=>'MeasurementTypeValues',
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



<?= $this->Html->css('bootstrap-select.css') ?>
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
<?php /*


<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Sites'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="sites form large-9 medium-8 columns content">
    <?= $this->Form->create($site) ?>
    <fieldset>
        <legend><?= __('Add Site') ?></legend>
        <?php
            echo $this->Form->control('site_name');
            echo $this->Form->control('flag');
            echo $this->Form->control('currency');
            echo $this->Form->control('status');
            echo $this->Form->control('created_by');
            echo $this->Form->control('modified_by');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
*/ ?>

