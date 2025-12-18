<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */

use Cake\Core\Configure;

$checked = ($user->alternate_email_check == 1) ? "checked" : "";
$userrole_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('SIDEBAR_MENU_EDIT_PROFILE',$setlanguage) ?><small></small></h5>
                </div>                

                <div class="ibox-content">
                <div style="float: right;">                    
                <?php if(in_array($user['email'], Configure::read('view_only_permission')) && in_array($userrole_id, Configure::read('user_role_access'))){  if($view_only == 2){ echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" style="font-size: xx-large;" title="Edit Read Only Message"></i>'), ['action' => 'editMessage'],['escape'=>false]); } } ?>

                </div>
                    <?= $this->Form->create($user, ['type' => 'file','class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <div class="row">
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                            <label class="col-lg-12 control-label">     
                             <?= $this->Custom->langSettings('USER_FIELD_FIRST',$setlanguage) ?><span class="star">*</span>
                            </label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('first_name', ['required'=>false,'class' => 'form-control', 'label' => false]); ?>
                            </div>
                            </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                            <label class="col-lg-12 control-label">     
                             <?= $this->Custom->langSettings('USER_FIELD_LAST',$setlanguage) ?><span class="star">*</span>
                            </label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('last_name', ['required'=>false,'class' => 'form-control', 'label' => false]); ?>
                            </div>
                            </div>
                    </div>
                    
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                            <label class="col-lg-12 control-label">     
                             <?= $this->Custom->langSettings('USER_FIELD_PHONE',$setlanguage) ?><span class="star">*</span>
                            </label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('phone', ['required'=>false,'class' => 'form-control', 'label' => false]); ?>
                            </div>
                            </div>
                    </div>
                    <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label">
                        <label class="col-lg-12 control-label"><?= $this->Custom->langSettings('USER_FIELD_EMAIL',$setlanguage) ?><span class="star">*</span>

                        <?= $this->Custom->langtextSettings('USER_FIELD_EMAIL', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('email', ['required'=>false,'class' => 'form-control', 'label' => false,'disabled' => 'disabled']); ?></div>
                        </div>
                    </div> -->
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->langSettings('USER_FIELD_USER_ROLE',$setlanguage) ?><span class="star">*</span>
                        <?= $this->Custom->langtextSettings('USER_FIELD_USER_ROLE', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('user_role_id', ['required'=>'false','options' => $userRoles, 'class' => 'chosen-select','value' => $roleValues,'label' => false,'disabled' => 'disabled', 'multiple'=>true]); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12 default_role_sec">
                    <div class="form-group height-label"><label class="col-lg-12 control-label">
                        <?= $this->Custom->langSettings('USER_FIELD_DEFAULT_USER_ROLE',$setlanguage) ?><span class="star">*</span>
                        <?= $this->Custom->langtextSettings('USER_FIELD_DEFAULT_USER_ROLE', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12 default_role">
                                <?php echo $this->Form->control('default_user_role_id', ['required'=>'false','options' => $selecteduserRolesArray, 'class' => 'chosen-select', 'label' => false, 'value'=>$defaultRole]); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label">
                            <label class="col-lg-12 control-label"><?= $this->Custom->langSettings('USER_FIELD_ORGANIZATION',$setlanguage) ?><span class="star">*</span>
                                <?= $this->Custom->langtextSettings('USER_FIELD_ORGANIZATION', $setlanguage) ?>
                            </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit', ['required'=>'false','required'=>false,'options'=>$bu_abbr,'class' => 'form-control select_business', 'label' => false,'disabled' => 'disabled']); ?></div>
                        <input type = "hidden" name = "business_unit" value = "<?=$user->business_unit?>">
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label select_department">
                            <label class="col-lg-12 control-label"><?= $this->Custom->langSettings('USER_FIELD_DEPARTMENT',$setlanguage) ?><span class="star">*</span>
                                <?= $this->Custom->langtextSettings('USER_FIELD_DEPARTMENT', $setlanguage) ?>
                            </label>
                            <div class="col-lg-12 department_drop">  <?php echo $this->Form->control('department', ['required'=>'false','options'=>$department_array,'class' => 'form-control', 'label' => false,'empty'=>'Please Select','disabled' => 'disabled']); ?></div>
                            <input type = "hidden" name = "department" value = "<?=$user->department?>">
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('USER_FIELD_EMPLOYEE_ID',$setlanguage) ?>

                        <?= $this->Custom->langtextSettings('USER_FIELD_EMPLOYEE_ID', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('employee_id', ['type'=>'text','required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label">
                        <label class="col-lg-12 control-label">     
                        <?= $this->Custom->langSettings('USER_FIELD_SIVIEW',$setlanguage) ?>
                        </label>
                        <div class="col-lg-12">
                            <?php echo $this->Form->control('siview_userid', ['required'=>false,'class' => 'form-control', 'label' => false]); ?>
                        </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('USER_FIELD_APPROVER',$setlanguage) ?>


                         <?= $this->Custom->langtextSettings('USER_FIELD_APPROVER', $setlanguage) ?>
                     </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('approver_manager', ['required'=>'false','options'=>$approver_manager,'class' => 'form-control ', 'label' => false,'empty'=>'Please Select']); ?></div>
                        </div>  
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SEND_EMAIL_ON', $setlanguage) ?><?= $this->Custom->langtextSettings('SEND_EMAIL_ON', $setlanguage) ?></label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('send_email_on', ['class' => 'form-control send_email_on', 'required'=> false, 'label' => false, 'options'=>array(0 => 'Primary', 1 => 'Alternate', 2 => 'Both')]); ?>
                            </div>
                        </div>
                    </div>
                    <?php $show = ($user->send_email_on !== 0) ? "block":"none" ?>
                    <div class="col-md-4 col-sm-6 col-xs-12 alternate_email_sec" style="display:<?php echo $show; ?>">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('USER_FIELD_ALTERNATE_EMAIL',$setlanguage) ?>

                        <?= $this->Custom->langtextSettings('USER_FIELD_ALTERNATE_EMAIL', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('alternate_email', ['required'=>'false','class' => 'form-control alternate_email', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                            <?= $this->Custom->langSettings('ALTERNATE_EMAIL_CHECKBOX', $setlanguage) ?>
                            <?= $this->Custom->langtextSettings('ALTERNATE_EMAIL_CHECKBOX', $setlanguage) ?>
                            </label>
                            <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $checked ?> name="alternate_email_check" value = "" class="alternate_email_check"><span></span></label></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12 alternate_email_sec">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('USER_FIELD_ALTERNATE_EMAIL',$setlanguage) ?>

                        <?= $this->Custom->langtextSettings('USER_FIELD_ALTERNATE_EMAIL', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('alternate_email', ['required'=>'false','class' => 'form-control alternate_email', 'label' => false]); ?></div>
                        </div>
                    </div> -->
                    <div class="col-md-4 col-sm-6 col-xs-12" style="display:none;">
                        <div class="form-group height-label">
                            <label class="col-lg-12 control-label">     
                            <?= $this->Custom->langSettings('USER_FIELD_UPLOAD_PROFILE_PICTURE',$setlanguage) ?>
                            </label>
                            <div class="col-lg-12">
                                        <div class="file-up">
                                        <?php echo $this->Form->control('file', ['id' => 'get_image','type' => 'file', 'class' => 'form-control get_image', 'label' => false,'style' => 'display:none;']); ?>
                                       <span class="btn btn-default select_image">Select file</span> 
                                            <span class="image_name"></span>
                                        </div>  <img id="uploadingimg" src="#" width="100" alt="your image" style="display:none;"/>
                                     <?php
                                        if (!empty($user->profile_picture)) {
                                            $filename = $site_url . 'img/uploads/profile/' . $user->profile_picture;
                                            if(file_exists(WWW_ROOT . 'img/uploads/profile/' .$user->profile_picture)){
                                            echo '<img src="'.$filename.'" width="150" class="lastimg">';
                                            }
                                        }
                                        ?>
                            </div>
                        </div>
                    </div>  
                </div>
                 <div class="text-right m-t-sm">
                    <?php   //echo $this->Html->link($this->Custom->langSettings('EDIT_PROFILE_CANCEL_BUTTON',$setlanguage) , array('controller' => 'dashboard', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('EDIT_PROFILE_CANCEL_BUTTON', $setlanguage))); ?>
                    <?php   echo $this->Html->link($this->Custom->langSettings('EDIT_PROFILE_CANCEL_BUTTON',$setlanguage) , $this->request->referer(), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('EDIT_PROFILE_CANCEL_BUTTON', $setlanguage)));  ?>
                    <?php   echo $this->Form->button($this->Custom->langSettings('EDIT_PROFILE_UPDATE_BUTTON',$setlanguage) , ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('EDIT_PROFILE_UPDATE_BUTTON', $setlanguage)]); ?>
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
        $(document).on('change', '.send_email_on', function () {
            if($(this).val() !== '0'){
                $(".alternate_email_sec").show();
            } else
            {
                 $(".alternate_email_sec").hide();
                 $('.alternate_email').val('');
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
	$().ready(function() {
            $("#commentForm").validate({
                rules: {
                        first_name: "required",
                        last_name: "required",
                        department: "required",
                        business_unit: "required",
                        phone: {
                                required: true,
                                phoneno: true
                        },
                        alternate_email: {
                            email: true,
                            domain1:true,
                            required: function (element) {
                            if ($('.send_email_on').val() === '0') {
                                return false;
                                }
                                return true;
                            }
				},

                },
                messages: {
                        first_name: "Please enter a first name",
                        last_name: "Please enter a last name",
                        department: "Please select department",
                        business_unit: "Please select a organization",
                        phone: {
                                required: "Please enter a phone number",
                                phoneno: "Please enter a valid phone number."
                        },
                        alternate_email: {
                   // required: "Please enter a email address",
                    email: "Please enter a valid alternate email address",
					domain1: "Please enter alternate email under these domains('us.tel.com','tel.com','teqmavens.com')."
				},
                }
            });
	});
</script>

<script type="text/javascript">
   $(document).on("click",".select_image",function(){
       $(".get_image").trigger("click");
    
    });

    $(document).on("change",".get_image",function(){
        var image = $("#get_image")[0].files[0];
       if (image != null && typeof image != 'undefined') {
        var size = parseFloat(image.size / 1024).toFixed(2);
        var image_name = image.name;
        var image_type = image.type.split("/");
       
        if (image_type[1] !== "jpg" && image_type[1] !== "jpeg" && image_type[1] !== "png") {
            //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG");
            swal({
                text: "Invalid Format. Allowed Format: JPG, JPEG, PNG",
                icon: "warning",
            });
            return false;
        }
        else if(size > 970 ){
            //alert("Invalid Image Size. Image size must be less than 1 MB");
            swal({
                text: "Invalid Image Size. Image size must be less than 1 MB",
                icon: "warning",
            });
            return false;
        }
        else {
            $(document).find(".image_name").html(image_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
            $(document).find(".select_image").html("Change");
            
        }
         readURL(this);
    }
    });

    $(document).on("click",".remove_image",function(){
         $(document).find(".image_name").html('');
        $(document).find(".select_image").html("Select file");
        $(document).find("input[type=file]").val('');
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