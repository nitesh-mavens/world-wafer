<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
use Cake\Core\Configure;
$imec_id = Configure::read('imec_id');
$imec_ids = implode(',', $imec_id);
$textlangarray = $this->Custom->newgetLangSettings($langarray);
$helptextlangarray = $this->Custom->newgetLangSettings($langarray);


?>
<div class="wrapper-content-inner animated fadeInRight">

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('IMEC_SETTINGS_TITLE', $langarray) ?><small></small></h5>
                    <div class="ibox-tools">
                        <div class="btn-group ">
                        <?php  if($valsCount > 1):
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'imec-history',$imec_get->id,$imec_get_history],['target'=> '_blank' ,'escape'=>false , 'class' => 'history']); 
                            endif;
                        ?>
                        </div>
                    </div>
                </div>
                <div class="ibox-content">
                <?= $this->Form->create(null, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'imec_update_form']) ?>
                    <form method="get" class="form-horizontal">
                        <input type="hidden" name="site_id" id="site_id" value="<?= $imec_ids; ?>">

                        <div class="row"> 

                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group height-label">
                                    <label class="col-lg-12 control-label">
                                        <?= $this->Custom->getLangSettings('COST_PER_LOT_TURN_LABEL',$langarray) ?>
                                        <span class="star">*</span>
                                    </label>

                                    <div class="col-lg-12">
                                        <?php echo $this->Form->control('cost_per_lot_turn', ['type' => 'number', 'value' => $imec_get->cost_per_lot_turn, 'class' => 'form-control','label' => false ]); ?>
                                    </div>
                                </div>
                            </div>
                         
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1">
                                
                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('WAFER_COUNT_VALUE_LABEL', $langarray) ?> (€)<span class="star">*</span>
                                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('wafer_count_value', [ 'type' => 'number', 'class' => 'form-control', 'value' => $imec_get->wafer_count_value, 'label' => false ]); ?></div>
                                </div>
                            </div> 
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group height-label">
                                    <label class="col-lg-12 control-label">
                                        <?= $this->Custom->getLangSettings('IMEC_EVU_TIME',$langarray) ?>
                                        <span class="star">*</span>
                                    </label>

                                    <div class="col-lg-12">
                                        <?php echo $this->Form->control('evu_time', ['type' => 'number', 'value' => $imec_get->evu_time, 'id' => 'evu_time', 'class' => 'form-control','label' => false ]); ?>
                                    </div>
                                </div>
                            </div>
                         
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1">
                                
                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('IMEC_PROCESS_DURATION', $langarray) ?><span class="star">*</span>
                                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('process_duration_wafer', [ 'type' => 'number',  'id' => 'process_duration_wafer', 'class' => 'form-control', 'value' => $imec_get->process_duration_wafer, 'label' => false ]); ?></div>
                                </div>
                            </div> 
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1">
                                
                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('IMEC_COST_PER_LOTTURN_TEM', $langarray) ?><span class="star">*</span>
                                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('lot_turn_tem', [ 'type' => 'number',  'id' => 'lot_turn_tem', 'class' => 'form-control', 'value' => $imec_get->lot_turn_tem, 'label' => false ]); ?></div>
                                </div>
                            </div> 
                        </div>
                        <div class="row"> 
                            <div class="col-md-12 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <div class="col-sm-12 text-right">
                                        <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_IMEC_SETTINGS',$langarray), ['class' => 'btn btn-primary','title' => $this->Custom->getLangSettings('UPDATE_IMEC_SETTINGS', $helptextlangarray), 'type'=>'submit' ]); ?>
                                    </div>
                                </div> 
                            </div>            
                        </div>            
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->Html->script('jquery.validate.js') ?>

<script>
        $.validator.setDefaults({ ignore: '.ignore' });
        $("#imec_update_form").validate({
            rules: {
                cost_per_lot_turn: {
                    required: true,
                },
                wafer_count_value: {
                    required: true,
                },
                evu_time: {
                    required: true,
                },
                process_duration_wafer: {
                    required: true,
                },
            },
            messages: {
                cost_per_lot_turn: "Please add cost per lot turn.",
                wafer_count_value: "Please add wafer count.",
                evu_time: "Please add Evu Time.",
                process_duration_wafer: "Please add process duration wafer.",
            },
        });

</script>
