<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
use Cake\Core\Configure;
$imec_id = Configure::read('imec_id');
$imec_ids = implode(',', $imec_id);

$langarray = $this->Custom->newLangSettings($setlanguage);
$textlangarray = $this->Custom->newLangtextSettings($setlanguage);
$helptextlangarray = $this->Custom->newGetLangHelpTextSettings($setlanguage);


?>
<div class="wrapper-content-inner animated fadeInRight">

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('IMEC_SETTINGS_TITLE', $langarray) ?><small></small></h5>
                    
                </div>
                <div class="ibox-content">
                <?= $this->Form->create($order, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'imec_update_form']) ?>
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
                                
                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('WAFER_COUNT_VALUE_LABEL', $langarray) ?><span class="star">*</span>
                                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('wafer_count_value', [ 'type' => 'number', 'class' => 'form-control', 'value' => $imec_get->wafer_count_value, 'label' => false ]); ?></div>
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
            },
            messages: {
                cost_per_lot_turn: "Please add cost per lot turn.",
                wafer_count_value: "Please add wafer count.",
            },
        });

</script>
