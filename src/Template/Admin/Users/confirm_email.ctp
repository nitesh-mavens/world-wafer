<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="login-box">

      <div class="login_flash_msg">
        <?= $this->Flash->render() ?>
    </div> 
    <a href="#" class="logo-name login-logo">    <!--img width="62"  src="<?php echo $this->Url->build('/', true); ?>img/admin-logo.svg" class="pull-left" alt="" /-->              
       <img width="100" src="<?php echo $this->Url->build('/', true); ?>img/admin-logo-text.png" class="text-logo" alt="">     </a>
</a>


    <div class="admin-title"> <h3>Create Your Password</h3>  </div>
    <div class="login_flash_msg">
        <?= $this->Flash->render() ?>
    </div> 
    <?= $this->Form->create('', ['class' => 'm-t']) ?>	
    <div class="form-group">
        <?= $this->Form->control('password', ['minlength'=>8,'class' => 'form-control', 'placeholder' => 'Password', 'label' => false, 'required' => false]) ?>
    </div>
    <div class="form-group">
        <?= $this->Form->control('confirm_password', ['minlength'=>8,'type' => 'password', 'class' => 'form-control', 'placeholder' => 'Confirm Password', 'label' => false, 'required' => false]) ?>
    </div>


    <div class="form-group">
        <?php echo $this->Form->button('Save', ['class' => 'btn btn-primary block m-b', 'label' => false, 'type' => 'submit']); ?>

    </div>

    <!--<a class="btn btn-sm btn-white btn-block" href="register.html">Create an account</a>-->
</form>

</div>












