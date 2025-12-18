<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="login-box">


    <a href="#" class="logo-name login-logo">    <!--img width="62"  src="<?php echo $this->Url->build('/', true); ?>img/admin-logo.svg" class="pull-left" alt="" -->              
       <img width="100" src="<?php echo $this->Url->build('/', true); ?>img/admin-logo-text.png" class="text-logo" alt="">     </a>
</a>


    <div class="admin-title"> <h3>Modify a user</h3>  </div>
    <div class="login_flash_msg">
        <?= $this->Flash->render() ?>
    </div> 
    <?= $this->Form->create($users, ['class' => 'm-t','id' => 'commentForm']) ?>
    <div class="form-group">
      <?php echo $this->Form->control('first_name', ['class' => 'form-control', 'placeholder' => 'First Name', 'label' => false,'required' => true]); ?>
    </div>
    <div class="form-group">
      <?php echo $this->Form->control('last_name', ['class' => 'form-control', 'placeholder' => 'Last Name', 'label' => false,'required' => true]); ?>
    </div>
   <div class="form-group">
      <?php echo $this->Form->control('phone', ['class' => 'form-control', 'placeholder' => 'Phone', 'label' => false,'required' => true]); ?>
    </div>
    <div class="form-group">
      <?php echo $this->Form->control('email', ['class' => 'form-control', 'placeholder' => 'Email', 'label' => false,'required' => true]); ?>
    </div>
    <div class="form-group">
     <?php echo $this->Form->control('siview_userid', ['class' => 'form-control', 'placeholder' => 'SI View ID', 'label' => false]); ?>
    </div>
    <div class="form-group">
   <?php echo $this->Form->control('business_unit', ['required'=>false,'options'=>$bu_abbr,'class' => 'form-control select_business', 'label' => false,'empty'=>'Select Organization']); ?>
    </div>
   
   <div class="form-group department_drop">
       <?php echo $this->Form->control('department', ['options'=>$departments,'class' => 'form-control', 'label' => false]); ?>
    </div>


    <div class="form-group">
        <?php echo $this->Form->button('Save', ['class' => 'btn btn-primary block m-b', 'label' => false, 'type' => 'submit']); ?>

    </div>

</form> 

<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<?= $this->Html->script('mask.js') ?>
<?= $this->Html->script('custom.js') ?>

<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
</script>

<script>
    $(document).ready(function () {     
        $(document).on('change', '.select_business', function () {
            if($(this).val() != "")
            {

                    var dInput = $(this).val();
                    $.ajax({
                        type: "post",
                        url: base_url + "admin/users/ajax-get-modify-departments",
                        data: 'id=' + dInput,
                        success: function (data) {
                            if(data != "")
                            {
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
            else
            {
               
            }
        });
    });
</script>
<script>
    $().ready(function() {
		$("#commentForm").validate({
			rules: {
				first_name: "required",
				last_name: "required",
				email: {
					required: true,
					email: true,
                                        domain:true
				},
                             	phone: {
                                        required: true,
                                        phoneno: true
				},
                                business_unit: {
                                              required: function (element) {
                                                  return ($("#business-unit").val() == "");
                                              }
                                },
                                department: {
                                              required: function (element) {
                                                  return ($("#department").val() == "");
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
				department: "Please select a department name"
			}
		});
	});
</script>