<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessParameter $processParameter
 */
use Cake\Core\Configure;
$checked = ($processParameter->include_in_recipe == 1) ? "checked" : "";
$finite_checked = ($processParameter->finite_options == 1) ? "checked" : "";
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('PROCESS_PARAMS_EDIT_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($processParameter, ['class' => 'form-horizontal']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">
                    <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                            <?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?>
                                <span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $bu_abbr,'required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div> 
                    <?php } ?> 
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_TYPE',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('process_type_id', ['options' => $prcstype, 'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_KEYWORDS',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('keywords', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_NAME',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('parameter_name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label">Measurement Type</label>
                            <div class="col-lg-12"><?php echo $this->Form->control('measurement_type_id', ['options' => $measurementTypes, 'class' => 'form-control', 'label' => false,'empty'=>'Please Select']); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('status', ['options'=>array("0" => "Active","1" => "Inactive"),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_DESCRIPTION',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('description', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                   <div class="col-md-4 col-sm-6 col-xs-12 custom-checkbox">
                            <div class="form-group">
                            <?php /*?><label class="col-lg-12 control-label">
                                   <?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_INCLUDE_IN_RECIPE', $langarray) ?>
                                </label><?php */?>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $checked ?> name="include_in_recipe" id="witness-wafer"><span></span>Include In Recipe Name</label></div></div>
                            </div>
                            
                            
                            
                            <div class="form-group">
                           <?php /*?> <label class="col-lg-12 control-label">
                                   <?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_HAS_FINITE_SEARCH_OPTION', $langarray) ?>
                                </label><?php */?>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $finite_checked ?> name="finite_options" id="witness-wafer"><span></span>Has Finite Search Options</label></div></div>
                            </div>
                  
                    </div>
                    
                       
                    
                   

                    
                    </div>
                    
                    
                    
                         
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                              <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL',$langarray), array('controller' => 'process-parameters', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE',$langarray), ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>

<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
</script>


<script>
    $(document).ready(function () {     
        $(document).on('change', '#organization', function () {
                    var dInput = $(this).val();
                    $.ajax({
                        type: "post",
                        url: base_url + "admin/process-parameters/ajax-get-process-type",
                        data: 'id=' + dInput,
                        success: function (data) {
                            $("#process-type-id").html(data);
                        }
                    });  
            });
        });
</script>
