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


    <div class="admin-title"> <h3><?= $this->Custom->getLangSettings('COMMON_FORGOT_PASSWORD',$langarray) ?></h3>  </div>
      <div class="login_flash_msg">
        <?= $this->Flash->render() ?>
    </div> 
    <?= $this->Form->create('', ['class' => 'm-t']) ?>	
    <div class="form-group">
        <?= $this->Form->control('email', ['class' => 'form-control', 'placeholder' => $this->Custom->getLangSettings('USER_FIELD_EMAIL',$langarray), 'label' => false, 'required' => true]) ?>
    </div>


    <div class="button-links text-left">
    	<?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_BACK',$langarray), array('controller' => 'users', 'action' => 'login'), array('class' => 'btn btn-default back block m-b back-button text-left'));  ?>
        <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SEND',$langarray), ['class' => 'btn btn-primary block m-b send-button pull-right','label' => false, 'type' => 'submit']); ?>
        
 </div>

    <!--<a class="btn btn-sm btn-white btn-block" href="register.html">Create an account</a>-->
</form>

</div>

<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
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












