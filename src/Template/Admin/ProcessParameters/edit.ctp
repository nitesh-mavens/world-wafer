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
                    <h5><?= $this->Custom->langSettings('PROCESS_PARAMS_EDIT_TITLE',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($processParameter, ['class' => 'form-horizontal','id' => 'prcessparam']) ?>

                    <form method="get" class="form-horizontal">
                    <!--<input type="hidden" name="refer_url" value="<?= $refer_url; ?>">-->
                    <div class="row">
                    <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                  <!--  <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                            <?= $this->Custom->langSettings('COMMON_ORGANIZATION',$setlanguage) ?>
                                <span class="star">*</span><?= $this->Custom->langtextSettings('COMMON_ORGANIZATION', $setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $bu_abbr,'required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div> -->
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                        <?= $this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->langtextSettings('SITE_NAME_FIELD_TYPE', $setlanguage) ?>
                            </label>
                          
                          <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','options' => $sites,'value'=> $selectedSites,'class' => 'form-control','id' => 'site-id', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <?php } ?> 
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('PROCESS_PARAMS_FIELD_TYPE',$setlanguage) ?><span class="star">*</span><?= $this->Custom->langtextSettings('PROCESS_PARAMS_FIELD_TYPE', $setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('process_type_id', ['options' => $prcstype, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select']); ?></div>
                        </div>
                    </div>
                    <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('PROCESS_PARAMS_FIELD_KEYWORDS',$setlanguage) ?><?= $this->Custom->langtextSettings('PROCESS_PARAMS_FIELD_KEYWORDS', $setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('keywords', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div> -->
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->langSettings('PROCESS_PARAMS_FIELD_NAME',$setlanguage) ?><span class="star">*</span>
<?= $this->Custom->langtextSettings('PROCESS_PARAMS_FIELD_NAME', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('parameter_name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label">Measurement Type</label>
                            <div class="col-lg-12"><?php echo $this->Form->control('measurement_type_id', ['options' => $measurementTypes, 'class' => 'form-control', 'label' => false,'empty'=>'Please Select']); ?></div>
                        </div>
                    </div>
<!--                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?>

                        <?= $this->Custom->langtextSettings('COMMON_STATUS', $setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('status', ['options'=>array("0" => "Active","1" => "Inactive"),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>-->
                    <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('PROCESS_PARAMS_FIELD_DESCRIPTION',$setlanguage) ?>
                        <?= $this->Custom->langtextSettings('PROCESS_PARAMS_FIELD_DESCRIPTION', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('description', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                   <div class="col-md-12 col-sm-12 col-xs-12 custom-checkbox">
                            <div class="form-group">
                            <?php /*?><label class="col-lg-12 control-label">
                                   <?= $this->Custom->langSettings('PROCESS_PARAMS_FIELD_INCLUDE_IN_RECIPE', $setlanguage) ?>
                                </label><?php */?>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $checked ?> name="include_in_recipe" id="witness-wafer"><span></span>Include In Recipe Name</label></div></div>
                            </div>
                            
                            
                            
                            <div class="form-group">
                           <?php /*?> <label class="col-lg-12 control-label">
                                   <?= $this->Custom->langSettings('PROCESS_PARAMS_FIELD_HAS_FINITE_SEARCH_OPTION', $setlanguage) ?>
                                </label><?php */?>
                             <!--   <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $finite_checked ?> name="finite_options" id="witness-wafer"><span></span>Has Finite Search Options</label></div></div> -->
                            </div>
                  
                    </div>
                    
                       
                    
                   

                    
                    </div>
                    
                    
                    
                         
                       
                            <div class="text-right m-t-sm">
                              <?php echo $this->Html->link($this->Custom->langSettings('EDIT_PROCESS_PARAMETER_CANCEL_BUTTON',$setlanguage),['action' => 'index','?' => $refer_url], array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('EDIT_PROCESS_PARAMETER_CANCEL_BUTTON', $setlanguage)));?>
                                <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('UPDATE_PROCESS_PARAMETER_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('UPDATE_PROCESS_PARAMETER_BUTTON', $setlanguage)]); } ?>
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
        
        jQuery.validator.addMethod("nameRegex", function(value, element) {    	       
            return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
        }, "Name must contain only letters & space");
		// validate signup form on keyup and submit
        $("#prcessparam").validate({
                rules: {
                    process_type_id : "required",
                        parameter_name: {
                            required: true,
                            normalizer: function(value){
                                return $.trim(value);
                            }
                        }
                },
                messages: {
                        process_type_id: "Please select a process area",
                        parameter_name: "Process parameter name must be required!",
                }
        });
        
     /*   $(document).on('change', '#organization', function () {
                    var dInput = $(this).val();
                    $.ajax({
                        type: "post",
                        url: base_url + "admin/process-parameters/ajax-get-process-type",
                        data: 'id=' + dInput,
                        success: function (data) {
                            $("#process-type-id").html(data);
                        }
                    });  
            }); */
            $(document).on('change', '#site-id', function () {
            var dInput = $(this).val();
            $.ajax({
                type: "post",
                url: base_url + "admin/process-parameters/ajax-get-process-type",
                data: 'id=' + dInput,
                success: function (data) {
                    $("#process-type-id").html(data);
                    $("#process-type-id").prepend("<option value = 'select' selected='selected'>Please Select</option>");
                }
            });  
        });
        });
</script>
