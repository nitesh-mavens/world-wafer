<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('USER_EDIT_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($user, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <div class="row">
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_FIRST',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('first_name', ['required'=>false,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_LAST',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('last_name', ['required'=>false,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_PHONE',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('phone', ['required'=>false,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_EMAIL',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('email', ['required'=>false,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_USER_ROLE',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('user_role_id', ['required'=>false,'options' => $userRoles, 'class' => 'form-control m-b', 'label' => false,'empty' => 'Please Select']); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_SIVIEW',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('siview_userid', ['required'=>false,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit', ['empty'=>'Please Select','required'=>false,'options'=>$bu_abbr,'class' => 'form-control select_business', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label select_department"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12 department_drop">  <?php echo $this->Form->control('department', ['required'=>false,'options'=>$department_array,'class' => 'form-control', 'label' => false,'empty'=>'Please Select']); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label business_unit_name"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION_NAME',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit_name', ['required'=>false,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label department_name"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT_NAME',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('department_name', ['required'=>false,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('status', ['required'=>false,'options'=>array("0" => "Unblocked","1" => "Blocked"),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>  
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('employee_id', ['type'=>'text','required'=>false,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                     <div class="col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_APPROVER',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('approver_manager', ['required'=>false,'options'=>$approver_manager,'class' => 'form-control ', 'label' => false,'empty'=>'Please Select']); ?></div>
                        </div>  
                    </div>
                    
                    </div>
                    
                    
                    
                        
                        
                        
                      
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                  <?php echo $this->Html->link('Cancel', array('controller' => 'users', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button('Update', ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<?= $this->Html->script('mask.js') ?>
<?= $this->Html->script('custom.js') ?>

<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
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
<script>
	$().ready(function() {

		// validate signup form on keyup and submit
		$("#commentForm").validate({
			rules: {
				first_name: "required",
				last_name: "required",
				business_unit: "required",
                                user_role_id: "required",
				email: {
					required: true,
					email: true,
                                        domain:true
				},
                             	phone: {
                                        required: true,
                                        phoneno: true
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
				first_name: "Please enter a first name",
				last_name: "Please enter a last name",
                                phone: {
					required: "Please enter a phone number",
					phoneno: "Please enter a valid phone number."
				},
				email: {
					required: "Please enter a email address",
					domain: "Please enter a email under these domains('us.tel.com','tel.com','teqmavens.com')."
				},
				business_unit: "Please select a organization",
				business_unit_name: "Please enter a organization name", 
				department_name: "Please enter a department name", 
				department: "Please select a department name",
                                user_role_id: "Please select a user role"
			}
		});
	});
</script>