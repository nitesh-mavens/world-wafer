<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="login-box">


    <a href="#" class="logo-name login-logo">    <!--img width="62"  src="<?php echo $this->Url->build('/', true); ?>img/admin-logo.svg" class="pull-left" alt="" /-->              
       <img width="100" src="<?php echo $this->Url->build('/', true); ?>img/admin-logo-text.png" class="text-logo" alt="">     </a>
</a>


    <div class="admin-title"> <h3><?= $this->Custom->getLangSettings('COMMON_REGISTER_USER',$langarray) ?></h3>  </div>
    <div class="login_flash_msg">
        <?= $this->Flash->render() ?>
    </div> 
    <?= $this->Form->create($user, ['class' => 'm-t','id' => 'commentForm']) ?>
    <div class="form-group">
      <?php echo $this->Form->control('first_name', ['class' => 'form-control', 'placeholder' => $this->Custom->getLangSettings('USER_FIELD_FIRST',$langarray), 'label' => false,'required' => 'false']); ?>
    </div>
    <div class="form-group">
      <?php echo $this->Form->control('last_name', ['class' => 'form-control', 'placeholder' => $this->Custom->getLangSettings('USER_FIELD_LAST',$langarray), 'label' => false,'required' => 'false']); ?>
    </div>
   <div class="form-group">
      <?php echo $this->Form->control('phone', ['class' => 'form-control', 'placeholder' => $this->Custom->getLangSettings('USER_FIELD_PHONE',$langarray), 'label' => false,'required' => 'false']); ?>
    </div>
    <div class="form-group">
      <?php echo $this->Form->control('email', ['class' => 'form-control', 'placeholder' => $this->Custom->getLangSettings('USER_FIELD_EMAIL',$langarray), 'label' => false,'required' => 'false']); ?>
    </div>
    <div class="form-group">
     <?php echo $this->Form->control('siview_userid', ['class' => 'form-control', 'placeholder' => $this->Custom->getLangSettings('USER_FIELD_SIVIEW',$langarray), 'label' => false]); ?>
    </div>
   
    <div class="form-group">
   <?php echo $this->Form->control('business_unit', ['required'=>'false','options'=>$bu_abbr,'class' => 'form-control select_business', 'label' => false,'value' => $buid ,'empty'=> $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray)]); ?>
    </div>
      
   <div class="form-group department_drop">
       <?php echo $this->Form->control('department', ['options'=>$department_array,'class' => 'form-control', 'label' => false]); ?>
    </div>

  
         <div class="form-group business_unit_name"><?php echo $this->Form->control('business_unit_name', ['required'=>'false','class' => 'form-control ', 'label' => false,'placeholder' => $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION_NAME',$langarray)]); ?>
      </div>
    
    <div class="form-group department_name"><?php echo $this->Form->control('department_name', ['class' => 'form-control', 'label' => false, 'placeholder' => $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT_NAME',$langarray)]); ?>
      </div>

    
    <div class="button-links text-left">

    	<?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_BACK',$langarray), array('controller' => 'users', 'action' => 'login'), array('class' => 'btn btn-default back block m-b back-button text-left'));  ?>
         <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SAVE',$langarray), ['class' => 'btn btn-primary block m-b pull-right', 'label' => false, 'type' => 'submit']); ?>
        
 </div>

    <!--<a class="btn btn-sm btn-white btn-block" href="register.html">Create an account</a>-->
</form>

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
        //work here nitesh
        var data = $('.select_business').val();
        setTimeout(function(){
            var department_id  = $('.department_id :selected').val();
            //alert(department_id);
        },2000);
        
        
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
         
        $(document).on('change', '.select_business', function () {
            if($(this).val() != "")
            {
                if($(this).val() == 0)
                {
                    $(".department_name").show();
                    $(".business_unit_name").show(); 
                    $(".department_drop").hide();
                }
                else
                {
                    var dInput = $(this).val();
                    $.ajax({
                        type: "post",
                        url: base_url + "admin/users/ajax-get-departments",
                        data: 'id=' + dInput,
                        success: function (data) {
                            if(data != "")
                            {
                              $(".department_name").hide();
                              $(".business_unit_name").hide(); 
                              $(".department_drop").show();
                              $(".department_drop").html(data);  
                            }
                            else
                            {
                              $(".department_drop").hide();   
                            }

                        }
                    });  
                }
            }
            else
            {
                $(".department_drop").hide();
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
        
    });
</script>
<script>
    $().ready(function() {
        jQuery.validator.addMethod("nameRegex", function(value, element) {    	       
            return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
        }, "Name must contain only letters & space");
		$("#commentForm").validate({
			rules: {
				first_name: {
                                    required: true,
                                    nameRegex: true,
                                    normalizer: function(value){
                                        return $.trim(value);
                                    }
                                },
                                last_name: {
                                    required: true,
                                    nameRegex: true,
                                    normalizer: function(value){
                                        return $.trim(value);
                                    }
                                },				
				business_unit: "required",
				email: {
					required: true,
					email: true,
                                        domain:true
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
				department: "Please select a department name"
			}
		});
	});
</script>


<script>
    $(document).ready(function () { 
        $(document).on('click', '.change_language', function (e) {
            e.preventDefault();
            var language = $(this).attr("data-attr");
            $.ajax({
                type: "post",
                url: base_url + "admin/users/language",
                data: 'lang=' + language,
                success: function (data) {
                    if(data != "")
                    {
                      location.reload();  
                    }
                }
            });  
        });
    });
</script>
