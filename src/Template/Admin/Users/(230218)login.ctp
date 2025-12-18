<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="login-box">

     
    <a href="#" class="logo-name login-logo"> <?= $this->Html->image('site-logo.png') ?></a>


    <div class="admin-title"> <h3><span></span> <?= $this->Custom->getLangSettings('COMMON_ADMIN_LOGIN',$langarray) ?> <span></span></h3>  </div>
      <div class="login_flash_msg">
        <?= $this->Flash->render() ?>
    </div> 
    <?= $this->Form->create('', ['class' => 'm-t']) ?>	
    <div class="form-group">
        <?= $this->Form->control('email', ['class' => 'form-control', 'placeholder' => $this->Custom->getLangSettings('COMMON_USER_ID',$langarray), 'label' => false, 'required' => true]) ?>
    </div>
    <div class="form-group">
        <?= $this->Form->control('password', ['class' => 'form-control', 'placeholder' => $this->Custom->getLangSettings('USER_FIELD_PASSWORD',$langarray), 'label' => false, 'required' => true]) ?>
    </div>

    <div class="checkbox m-r-xs">
        <?= $this->Form->control('remember_me', ['id' => 'checkbox1', 'type' => 'checkbox', 'label' => false, 'required' => false]) ?>
        <label for="checkbox1">
           <?= $this->Custom->getLangSettings('COMMON_REMEMBER_ME',$langarray) ?> 
        </label>
        
        
        
    </div>

    <div class="form-group">
        <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_LOGIN',$langarray), ['class' => 'btn btn-primary block m-b','label' => false, 'type' => 'submit']); ?>

 </div>
 
  <div class="user-links">
		<?= $this->Html->link(__($this->Custom->getLangSettings('COMMON_FORGOT_PASSWORD',$langarray)), ['controller' => 'Users', 'action' => 'forgotPasswordEmail'], ['class' => 'forgot-pass']) ?>
        <?= $this->Html->link(__($this->Custom->getLangSettings('COMMON_NEW_USER_REGISTER',$langarray)), ['controller' => 'Users', 'action' => 'register'], ['class' => 'register-user']) ?>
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





