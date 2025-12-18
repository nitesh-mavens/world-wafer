<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Tool $tool
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?php $languageSetting  = $this->viewVars['lang_record']; ?>
                        <?= $this->Custom->getLangSettings('TOOL_CREATE_TITLE',$langarray) ?>
                        <small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($tool, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'commentForm']) ?>

                    <div class="row">
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">     
                                  <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE',$langarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('process_type_id', ['required' => false, 'options' => $processTypes, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select']); ?></div>
                            </div>

                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label" for="tool_owner">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER',$langarray) ?>
                               <span class="star">*</span></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('tool_owner', ['required' => false, 'class' => 'form-control', 'label' => false, 'id' => 'tool_owner']); ?></div>
                            </div>

                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?>
                                <span class="star">*</span></label>
                                <div class="col-lg-12 "><?php echo $this->Form->control('tool_name', ['required' => false, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER_EMAIL',$langarray) ?>
                                 <span class="star">*</span></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('tool_owner_email', ['required' => false, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_MANUFACTURER',$langarray) ?>
                                <span class="star">*</span></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('tool_manufacturer', ['required' => false, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?>
                                <span class="star">*</span></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('hex_id', ['required' => false, 'type' => 'text', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-4 organization_tool col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_ORGANIZATION',$langarray) ?>
                                <span class="star">*</span></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['required' => false, 'options' => $businessUnits, 'class' => 'form-control select_business', 'empty' => 'Please Select', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-4 department_tool col-sm-6 col-xs-12 select_department">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_DEPARTMENT',$langarray) ?>
                                 </label>
                                <div class="col-lg-12 department_drop"><?php echo $this->Form->control('department_id', ['required' => false, 'class' => 'form-control departments', 'empty' => 'Please Select', 'label' => false]); ?></div>
                            </div>

                        </div>
                        
                        
                       <div class="col-md-4 col-sm-6 col-xs-12 business_unit_name">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_ENTER_ORGANIZATION',$langarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('business_unit_name', ['required' => false, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                      <div class="col-md-4 col-sm-6 col-xs-12 department_name">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                  <?= $this->Custom->getLangSettings('TOOL_FIELD_ENTER_DEPARTMENT_NAME',$langarray) ?>
                               </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('department_name', ['required' => false, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_APPLICATION',$langarray) ?>
                                </label>

                                <div class="col-lg-12">

                                    <?php echo $this->Form->control('application', ['required' => false, 'class' => 'form-control m-b', 'label' => false]); ?>
                                </div>
                            </div>

                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_AREA',$langarray) ?>
                              </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('area', ['required' => false, 'options' => $tool_area, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSING_TIME',$langarray) ?>
                               <span class="star">*</span></label>
                                <div class="col-lg-12">


                                    <?php echo $this->Form->control('processing_time', ['placeholder' => 'Time estimation in minutes', 'type' => 'number', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_TYPE',$langarray) ?>
                                </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('tool_type', ['options' => array('BEOL', 'BOTH', 'FEOL'), 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                  <?= $this->Custom->getLangSettings('TOOL_FIELD_EQUIVALENT_TOOL_SELECTION',$langarray) ?>
                                 </label>


                                <div class="col-lg-12 no-pad">  
                                    <div class="col-lg-12 m-l-n chosen-select-main">
                                        <?php echo $this->Form->control('equivalent_tools', ['options' => $equi_tools, 'multiple' => 'multiple', 'class' => 'chosen-select', 'label' => false]); ?></div></div>

                            </div>

                        </div>

                        <div class="col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?>
                               <span class="star">*</span></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('cost', ['placeholder' => 'Please enter cost in number.', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_WAIT_TIME',$langarray) ?>
                               <span class="star">*</span></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wait_time', ['placeholder' => 'Time estimation in minutes', 'type' => 'number', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>
                        
                        
						
                            
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSES',$langarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('processes', ['type' => 'textarea', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_MEMO',$langarray) ?>
                               </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('Memo', ['type' => 'textarea', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>




                    </div>






                        <div class=" text-right m-t-sm">
                            <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL',$langarray), array('controller' => 'tools', 'action' => 'index'), array('class' => 'btn btn-white')); ?>
                            <?php echo $this->Form->button($this->Custom->getLangSettings('TOOL_CREATE_TITLE',$langarray), ['class' => 'btn btn-primary']); ?>
                        </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery-3.1.1.min.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';

</script>
<script>
    $(document).ready(function () {
      $(".select_department").hide();
      $(".department_name").hide();
      $(".business_unit_name").hide();     
        $(document).on('change', '.select_business', function () {
            if($(this).val() != "")
            {
                if($(this).val() == 0)
                {
                    $(".department_name").show();
                    $(".business_unit_name").show(); 
                    $(".select_department").hide();
  $(".organization_tool").addClass("col-md-4");
						      $(".department_tool").addClass("col-md-4");
                              $(".organization_tool").removeClass("col-md-2");
						      $(".department_tool").removeClass("col-md-2");
                }
                else
                {
                    var dInput = $(this).val();
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/users/ajax-get-departments",
                        data: 'id=' + dInput,
                        success: function (data) {
                            if(data != "")
                            {
                              $(".organization_tool").removeClass("col-md-4");
						      $(".department_tool").removeClass("col-md-4");
                              $(".organization_tool").addClass("col-md-2");
						      $(".department_tool").addClass("col-md-2");
                              $(".department_name").hide();
                              $(".business_unit_name").hide(); 
                              $(".department_drop").show();
                              $(".department_drop").html(data);
                              $(".select_department").show();    
                            }
                            else
                            {
                              $(".department_drop").hide();   
                              $(".select_department").hide();
  $(".organization_tool").addClass("col-md-4");
						      $(".department_tool").addClass("col-md-4");
                              $(".organization_tool").removeClass("col-md-2");
						      $(".department_tool").removeClass("col-md-2");
                            }

                        }
                    });  
                }
            }
            else
            {
    						  $(".organization_tool").addClass("col-md-4");
						      $(".department_tool").addClass("col-md-4");
                              $(".organization_tool").removeClass("col-md-2");
						      $(".department_tool").removeClass("col-md-2");
                $(".select_department").hide();
                $(".department_name").hide();
                $(".business_unit_name").hide(); 
            }
        });
    });
</script>

<script>
    $().ready(function () {

        // validate signup form on keyup and submit
        $("#commentForm").validate({
            rules: {
                process_type_id : "required",
                tool_owner: "required",
                tool_name: "required",
                hex_id: "required",
                tool_manufacturer: "required",
                business_unit_id: "required",
                equivalent_tools: "required",
                tool_owner_email: {
                    required: true,
                    email: true
                },
                processing_time: {
                    required: true,
                    number: true
                },
                wait_time: {
                    required: true,
                    number: true
                },
                cost: {
                    required: true,
                    number: true
                },
                business_unit_name: {
                              required: function (element) {
                                  return ($("#business-unit-name").val() == "");
                              }
                },
                department_name: {
                              required: function (element) {
                                  return ($("#department-name").val() == "");
                              }
                },
                department: {
                              required: function (element) {
                                  return ($(".department_id").val() == "");
                              }
                }
            },
            messages: {
                process_type_id: "Please select a process type",
                tool_owner: "Please enter a tool owner",
                tool_name: "Please enter a tool name",
                hex_id: "Please enter a hex id",
                tool_manufacturer: "Please enter a tool manufacturer",
                business_unit_id: "Please select a organization",
                business_unit_name: "Please enter a organization name", 
                department_name: "Please enter a department name", 
                department: "Please select a department name",
                equivalent_tools: "Please select a equivalent tools",
                tool_owner_email: "Please enter a valid email address",
                processing_time: "Please enter a valid number format",
                wait_time: "Please enter a valid number format",
                cost: "Please enter a valid number format"
            }
        });
    });
</script>
