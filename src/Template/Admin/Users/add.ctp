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
                    <h5><?= $this->Custom->getLangSettings('USER_CREATE_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($user, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    
                    <div class="row">
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label">
                        <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_FIRST',$langarray) ?><span class="star">*</span>
                            <?= $this->Custom->getLangSettings('USER_FIELD_FIRST', $textlangarray) ?>
                        </label>
                        <div class="col-lg-12"><?php echo $this->Form->control('first_name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_LAST',$langarray) ?><span class="star">*</span>

                        <?= $this->Custom->getLangSettings('USER_FIELD_LAST', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('last_name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_PHONE',$langarray) ?><span class="star">*</span>

                        <?= $this->Custom->getLangSettings('USER_FIELD_PHONE', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('phone', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_EMAIL',$langarray) ?><span class="star">*</span>

                        <?= $this->Custom->getLangSettings('USER_FIELD_EMAIL', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('email', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_PASSWORD',$langarray) ?><span class="star">*</span>

                        <?= $this->Custom->getLangSettings('USER_FIELD_PASSWORD', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('password', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_CONFIRM_PASSWORD',$langarray) ?><span class="star">*</span>


                        <?= $this->Custom->getLangSettings('USER_FIELD_CONFIRM_PASSWORD', $textlangarray) ?>

                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('confirm_password', ['required'=>'false','type' => 'password','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_USER_ROLE',$langarray) ?><span class="star">*</span>
                         <?= $this->Custom->getLangSettings('USER_FIELD_USER_ROLE', $textlangarray) ?>

                    </label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('user_role_id', ['required'=>true,'options' => $roles_Array, 'class' => 'chosen-select', 'label' => false, 'multiple'=>true]); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12 default_role_sec" style="display:none">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->getLangSettings('USER_FIELD_DEFAULT_USER_ROLE',$langarray) ?><span class="star">*</span>
                        <?= $this->Custom->getLangSettings('USER_FIELD_DEFAULT_USER_ROLE', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12 default_role">
                            </div>
                        </div>
                    </div>
<!--                    <div class="col-md-4 col-sm-12 col-xs-12 requester_div_main">
                    <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                            <?= $this->Custom->getLangSettings('USER_FIELD_VIEW_REQUESTER',$langarray) ?>
                           <?= $this->Custom->getLangSettings('USER_FIELD_VIEW_REQUESTER', $textlangarray) ?>
                        </label>
                        <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox"  name="order_view_requester" id="order_view_requester" value="1" class=""><span></span><?= $this->Custom->getLangSettings('USER_FIELD_VIEW_REQUESTER_ONLY',$langarray) ?></label></div></div>
                    </div>
                   </div>-->
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_SIVIEW',$langarray) ?>

                         <?= $this->Custom->getLangSettings('USER_FIELD_SIVIEW', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('siview_userid', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?><span class="star">*</span>


                        <?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit', ['required'=>'false','options'=>$bu_abbr,'class' => 'form-control select_business','default' => $buid, 'label' => false,'empty'=>'Please Select']); ?></div>
                        </div>
                    </div>
 
                    <div class="col-md-4 col-sm-6 col-xs-12 department_drop">
                        <div class="form-group height-label">
                            <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT',$langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT', $textlangarray) ?>
                            </label>
                            <div class="col-lg-12 department_drop1">
                                <?php echo $this->Form->control('department', ['required'=>'false','options'=>$department_array,'class' => 'form-control ', 'label' => false,'empty'=>'Please Select']); ?>
                            </div>                        
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12 business_unit_name">
                    <div class="form-group height-label "><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION_NAME',$langarray) ?>

                        <?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION_NAME', $textlangarray) ?>
                    </label>

                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit_name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12 department_name">
                    <div class="form-group height-label "><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT_NAME',$langarray) ?>
                    <span class="star">*</span>
                        <?= $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT_NAME', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('department_name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div> 
                    
                  <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID',$langarray) ?>

                        <?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('employee_id', ['type'=>'text','required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_DEPT_CODE',$langarray) ?>

                            <?= $this->Custom->getLangSettings('USER_FIELD_DEPT_CODE', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('dept_code', ['type'=>'text','required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>  -->
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_APPROVER',$langarray) ?>
                        <?= $this->Custom->getLangSettings('USER_FIELD_APPROVER', $textlangarray) ?>

                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('approver_manager', ['required'=>'false','options'=>$approver_manager,'class' => 'form-control ', 'label' => false,'empty'=>'Please Select']); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_ALTERNATE_EMAIL',$langarray) ?>

                        <?= $this->Custom->getLangSettings('USER_FIELD_ALTERNATE_EMAIL', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('alternate_email', ['required'=>'false','class' => 'form-control alternate_email', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                            <?= $this->Custom->getLangSettings('ALTERNATE_EMAIL_CHECKBOX', $langarray) ?>
                            <?= $this->Custom->getLangSettings('ALTERNATE_EMAIL_CHECKBOX', $textlangarray) ?>
                            </label>
                            <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $checkedemail ?> name="alternate_email_check" value = "" class="alternate_email_check"><span></span></label></div>
                            </div>
                        </div>
                    </div> -->

                    <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                            <?= $this->Custom->getLangSettings('SEND_EMAIL_ON', $langarray) ?><?= $this->Custom->getLangSettings('SEND_EMAIL_ON', $textlangarray) ?>
                            </label>
                            <div class="col-lg-12">
                               <?php echo $this->Form->control('send_email_on', ['class' => 'form-control', 'required'=> false, 'label' => false, 'options'=>array(0 => 'Primary', 1 => 'Alternate', 2 => 'Both')]); ?>
                                
                            </div>
                        </div>
                    </div> -->
                    <div class="col-md-4 col-sm-6 col-xs-12 custom-checkbox">
                        <div class="form-group height-label checkbox-height">
                            <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox"  name="request_id_permission" value="0" class=""><span></span><?= $this->Custom->getLangSettings('CAN_CHANGE_REQEST_ID',$langarray) ?></label></div></div>
                        </div>
                    </div>
                   
                    </div>
                   
                        
                        
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                    <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_USER_CANCEL_BUTTON',$langarray), array('controller' => 'users', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('ADD_USER_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('ADD_USER_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('ADD_USER_BUTTON', $helptextlangarray)]); ?>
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
      var data = $('.select_business').val();  
      
      if(data == '0'){          
            $(".department_name").show();
            $(".business_unit_name").show();
            $(".department_drop").hide();
        }else if(data != '0' && data != ''){            
            var dInput = data;
            $.ajax({
                type: "post",
                url: base_url + "admin/users/ajax-get-departments/" + "<?php echo $department; ?>",
                data: 'id=' + dInput,
                success: function (data) {
                    if(data != "")
                    {
                     
                      $(".business_unit_name").hide(); 
                      $(".department_drop").show();
                      $(".department_drop").html(data);
                      var department_id  = $('.department_id :selected').val();
                      if(department_id == '0'){
                           $(".department_name").show();
                      }else{
                          $(".department_name").hide();
                      }
                    }
                    else
                    {
                      $(".department_drop").hide();   
                    }

                }
            });
        }else{            
            $(".department_name").hide();
            $(".business_unit_name").hide();
            $(".department_drop").hide();
        }
        
      //$(".select_department").hide();
      //$(".department_name").hide();
      //$(".business_unit_name").hide();     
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
                              $(".department_drop1").html(data);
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
        
        $(document).on('change', '#department', function () {
            if($(this).val() != "" && ($(this).val() == 0))
            {
                $(".department_name").show();
            }
            else
            {
                 $(".department_name").hide();
            }
        });

        $(document).on('change', '#user-role-id', function () {
            if($(this).val() == 3)
            {
                $(".requester_div_main").hide();
                $("#order_view_requester").prop("checked", false);
            }
            else
            {
                 $(".requester_div_main").show();
                 $("#order_view_requester").prop("checked", false);

            }
        });

         $(document).on('change', '#user-role-id', function () {
            var oo = $(this).val();
            if(oo == ""){
                $(".default_role_sec").hide();
            }
            else{
            $.ajax({
                type: "post",
                url: base_url + "/admin/users/ajax-get-userroles",
                data: {id:oo},
               // data: 'id=' + oo,
                success: function (data) {
                    if(data != "")
                    {
                        $(".default_role_sec").show();
                        $(".default_role").html(data);
                    }

                }
            });  
        }
            //console.log(oo);
        });
        
    });
</script>
<script>
   $().ready(function() {
        jQuery.validator.addMethod("nameRegex", function(value, element) {    	       
            return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
        }, "Name must contain only letters & space");
		// validate signup form on keyup and submit
		$("#commentForm").validate({
        //    ignore: "#business-unit-name, #business-unit-id",
			rules: {
				first_name: {
                                    required: true,
                                    normalizer: function(value){
                                        return $.trim(value);
                                    }
                                },
				last_name: {
                                    required: true,
                                    normalizer: function(value){
                                        return $.trim(value);
                                    }
                                },
				business_unit: "required",
                "user_role_id[]": "required",
				email: {
                                    required: true,
                                    email: true,
                                    domain:true
				},
                alternate_email: {
                            email: true,
                            domain1:true
				},
                             	phone: {
                                    required: true,
                                    phoneno: false,
                                    normalizer: function(value){
                                        return $.trim(value);
                                    }
				},
                                business_unit_name: {
                                    required: true,
                                    nameRegex: true,
                                    normalizer: function(value){
                                        return $.trim(value);
                                    }
                                },
                                department_name: {
                                    required: true,
                                    nameRegex: true,
                                    normalizer: function(value){
                                        return $.trim(value);
                                    }
                                },
                                department: {
                                    required: function (element) {
                                        return ($(".department_id").val() == "");
                                    }
                                },
                                password: {
                                  required: true,
                                  minlength: 8
                                },
                                confirm_password: {
                                    required: true,
                                    minlength: 8,
                                    equalTo: "#password"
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
                alternate_email: {
                    //required: "Please enter a email address",
                    email: "Please enter a valid alternate email address",
					domain1: "Please enter alternate email under these domains('us.tel.com','tel.com','teqmavens.com')."
				},
				business_unit: "Please select a organization",
				business_unit_name: "Please enter a organization name", 
				department_name: "Please enter a department name", 
				department: "Please select a department name",
                "user_role_id[]": "Please select a user role",
				password: {
					required: "Please enter a password",
					minlength: "Your password must be at least 8 characters long"
				},
				confirm_password: {
					required: "Please enter a confirm password",
					minlength: "Your password must be at least 8 characters long",
					equalTo: "Please enter the same password as above"
				},
			},
            errorPlacement: function(error, element) {
                // Add the `help-block` class to the error element
                //error.addClass("help-block");

                if (element.prop("type") === "checkbox") {
                    //error.insertAfter(element.parent("label"));
                } else if (element.hasClass('chosen-select')) {
                    error.insertAfter(('.chosen-drop'))
                } else {
                    error.insertAfter(element);
                }
            }, 
		});
	});
    $(".alternate_email").keyup(function() {
    if (this.value == '') {
        $('.alternate_email_check').prop('checked',false);
    } 
    });
    $(document).on("click",".alternate_email_check",function(){
        var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
        var domainReg = /^[a-zA-Z0-9_.+-]+@(?:(?:[a-zA-Z0-9-]+\.)?[a-zA-Z]+\.)?(teqmavens|us.tel|tel)\.com$/;
        var check_value = $(this).is(':checked');
       var alternate_email = $('.alternate_email').val();
        if (check_value) {
            if($.trim(alternate_email) == "") {
                swal({
                text: "Please Add Alternate Email",
                icon: "info",
                //buttons: true,
                }).then(function(value){
                $('.alternate_email_check').prop('checked',false);
                });
            }
        else if(!emailReg.test(alternate_email)) {
            swal({
                text: "Please Enter Valid Alternate Email",
                icon: "info",
                //buttons: true,
            }).then(function(value){
                $('.alternate_email_check').prop('checked',false);
                });
        }
        else if(!domainReg.test(alternate_email)) {
            swal({
                text: "Please enter alternate email under these domains('us.tel.com','tel.com','teqmavens.com').",
                icon: "info",
                //buttons: true,
            }).then(function(value){
                $('.alternate_email_check').prop('checked',false);
                });
        }
        else {
            $(document).find("input[type=checkbox]").val('1');
        }
           
        }
    });
</script>
    
