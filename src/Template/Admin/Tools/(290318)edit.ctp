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
                        <?= $this->Custom->getLangSettings('TOOL_EDIT_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create($tool, ['type' => 'file','class' => 'form-horizontal','id'=>'commentForm']) ?>
                    
                    <div class="row">
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE',$langarray) ?>
                            </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('process_type_id', ['class' => 'form-control', 'label' => false, 'empty' => 'Please Select']); ?></div>
                        </div>
                    
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER',$langarray) ?>
                         <span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('tool_owner', ['class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                    
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?>
                          <span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('tool_name', ['class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                    
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                          <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER_EMAIL',$langarray) ?>
                           <span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('tool_owner_email', ['class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                    
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_MANUFACTURER',$langarray) ?>
                         <span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('tool_manufacturer', ['class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                    
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                          <?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?>
                          <span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('hex_id', ['type'=>'text','class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                    
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                         <?= $this->Custom->getLangSettings('TOOL_FIELD_ORGANIZATION',$langarray) ?>
                         <span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['options' => $businessUnits,'class' => 'form-control select_business', 'empty'=>'Please Select', 'label' => false,'required' => false]); ?></div>
                        </div>
                    
                    </div>
                <div class="col-md-4 col-sm-6 col-xs-12 select_department">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_DEPARTMENT',$langarray) ?>
                                </label>
                                <div class="col-lg-12 department_drop"><?php echo $this->Form->control('department_id', ['options' => $department,'required' => false, 'class' => 'form-control departments', 'empty' => 'Please Select', 'label' => false]); ?></div>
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
                    <div class="form-group height-label"><label class="col-lg-12 col-sm-3 control-label">
                         <?= $this->Custom->getLangSettings('TOOL_FIELD_AREA',$langarray) ?>
                         </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('area', ['options'=>$tool_area,'class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                    
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_TYPE',$langarray) ?>
                         </label>

                            <div class="col-lg-12"><?php echo $this->Form->control('tool_type', ['options'=>array('FEOL', 'BEOL', 'BOTH'),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->getLangSettings('TOOL_FIELD_APPLICATION',$langarray) ?>
                         </label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('application', ['class' => 'form-control m-b', 'label' => false,'required' => false]); ?>
                            </div>
                        </div>
                    
                    </div>
                        
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->getLangSettings('TOOL_FIELD_WAIT_TIME',$langarray) ?>
                            <span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('wait_time', ['placeholder'=>'Wait time estimation in minutes.','type'=>'number','class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                    
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->getLangSettings('TOOL_FIELD_EQUIVALENT_TOOL_SELECTION',$langarray) ?>
                          </label>

                            <div class="col-lg-12 no-pad">  
                            <div class=" chosen-select-main">
                              <?php echo $this->Form->control('equivalent_tools', ['options'=>$equi_tools,'multiple'=>'multiple','class' => 'chosen-select' , 'label' => false,'required' => false,'default' => $related_tools]); ?></div></div>
                           
                        </div>
                    
                    </div>
                   
                    <div class="col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                          <?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?>
                           <span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('cost', ['placeholder'=>'Please enter cost in number format.','class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                    
                    </div>
                    
                    <div class="col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSING_TIME',$langarray) ?>
                          <span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('processing_time', ['placeholder'=>'Processing time estimation in minutes.','type'=>'number','class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                    
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                           <?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?>
                            </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('status', ['options'=>array("0" => "Active","1" => "Inactive","3" => "Decommissioned","4" => "Unavailable"),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    
                    </div>
                    
                    <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->getLangSettings('TOOL_FIELD_MEMO',$langarray) ?>
                          </label>
                            <div class="col-lg-12 col-sm-9"><?php echo $this->Form->control('Memo', ['type'=>'textarea','class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                    
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                         <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSES',$langarray) ?>
                           </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('processes', ['type'=>'textarea','class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                    
                    </div>
                    
                    </div>
                 
   
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
               <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL',$langarray), array('controller' => 'tools', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE',$langarray), ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
                                   <?php echo $this->Form->hidden('prev_tool_image', ['value'=>$tool->tool_image]); ?>
                        <?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery-3.1.1.min.js') ?>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
   window.toolid = '<?= $tool->id; ?>';
</script>
<script>
    $(document).ready(function () {
      //$(".select_department").hide();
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
                            }

                        }
                    });  
                }
            }
            else
            {
                $(".select_department").hide();
                $(".department_name").hide();
                $(".business_unit_name").hide(); 
            }
        });
    });
</script>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
	$().ready(function() {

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

