<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessParameterValue $processParameterValue
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_EDIT_TITLE',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($processParameterValue, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <!--<input type="hidden" name="refer_url" value="<?= $refer_url; ?>">-->
                    <div class="row">
                    <?php /* if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                            <?= $this->Custom->langSettings('COMMON_ORGANIZATION',$setlanguage) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->langtextSettings('COMMON_ORGANIZATION', $setlanguage) ?>
                            </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $bu_abbr,'required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div> 
                    <?php } */ ?> 
                    <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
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
                    <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->langSettings('PROCESS_TYPE_FIELD_TYPE',$setlanguage) ?><span class="star">*</span>
                        <?= $this->Custom->langtextSettings('PROCESS_TYPE_FIELD_TYPE', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('ptype', ['options' => $ptype, 'class' => 'form-control', 'label' => false,'value'=>$ptypeselect,'empty' => 'Please Select']); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$setlanguage) ?><span class="star">*</span>
                        <?= $this->Custom->langtextSettings('PROCESS_PARAMS_VALUE_FIELD_NAME', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('process_parameter_id', ['options' => $processParameters, 'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$setlanguage) ?><span class="star">*</span>
                        <?= $this->Custom->langtextSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('parameter_value', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <?php $tabstatus = (!empty($measurement)) ? "block" : "none"; ?>
                   <div class="col-md-4 col-sm-6 col-xs-12 measurement_values" style="display:<?php echo $tabstatus; ?>">
                    <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE',$setlanguage) ?><span class="star">*</span>
                         <?= $this->Custom->langtextSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('measurement_unit', ['options' => $measurement, 'class' => 'form-control', 'label' => false,'empty' => 'Please Select']); ?></div>
                        </div>
                    </div>
<!--                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?>
                        <?= $this->Custom->langtextSettings('COMMON_STATUS', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('status', ['options'=>array("0" => "Active","1" => "Inactive"),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>-->
                    
                   
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_DESCRIPTION',$setlanguage) ?>
                        <?= $this->Custom->langtextSettings('PROCESS_PARAMS_VALUE_FIELD_DESCRIPTION', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('description', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    </div>
                    
                            <div class="text-right m-t-sm">
                                      <?php echo $this->Html->link($this->Custom->langSettings('EDIT_PROCESS_PARAMETER_UNIT_CANCEL_BUTTON',$setlanguage), ['action' => 'index','?' => $refer_url], array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('EDIT_PROCESS_PARAMETER_UNIT_CANCEL_BUTTON', $setlanguage)));?>
                                <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('UPDATE_PROCESS_PARAMETER_UNIT_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('UPDATE_PROCESS_PARAMETER_UNIT_BUTTON', $setlanguage)]); }?>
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
                        url: base_url + "admin/process-parameter-values/ajax-get-process-params",
                        data: 'id=' + dInput,
                        success: function (data) {
                            $("#process-parameter-id").html(data);
                        }
                    });  
            });
            $(document).on('change', '#site-id', function () {
                    var dInput = $(this).val();
                    $.ajax({
                        type: "post",
                        url: base_url + "admin/process-parameters/ajax-get-process-type",
                        data: 'id=' + dInput,
                        success: function (data) {
                            $("#ptype").html(data);
                            $("#ptype").prepend('<option value="" selected>Please Select</option>');
                            $("#process-parameter-id").html('<option value="" selected>Please Select</option>');
                        }
                    });  
            });
      $(document).on('change', '#ptype', function () {
                    var dInput = $(this).val();
                    $.ajax({
                        type: "post",
                        url: base_url + "admin/process-parameter-values/ajax-get-params-by-type",
                        data: 'id=' + dInput,
                        success: function (data) {
                            $("#process-parameter-id").html(data);
                        }
                    });  
            });
        $(document).on('change', '#process-parameter-id', function () {
                    var dInput = $(this).val();
                    $.ajax({
                        type: "post",
                        url: base_url + "admin/process-parameter-values/get-measurement-values",
                        data: 'id=' + dInput,
                        success: function (data) {
                            if(data != '')
                            {
                                $("#measurement-unit").html(data);
                                $(".measurement_values").show();
                            }
                            else
                            {
                                $(".measurement_values").hide(); 
                            }
                        }
                    });  
            });
        });
</script>
<script>
    $().ready(function () {

        // validate signup form on keyup and submit
        $("#commentForm").validate({
            rules: {
                ptype : "required",
                process_parameter_id: "required",
                parameter_value: {
                    required: true,
                    normalizer: function(value){
                        return $.trim(value);
                    }
                },
                measurement_unit:"required",
            },
            messages: {
                ptype: "Please select a process area",
                process_parameter_id: "Please select a process parameter",
                parameter_value: "Please enter a parameter unit",
                measurement_unit: "Please enter a measurement unit",
            }
        });
    });
</script>