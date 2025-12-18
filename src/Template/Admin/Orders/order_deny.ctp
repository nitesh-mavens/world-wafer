<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="login-box">


    <a href="#" class="logo-name login-logo"> <!--img width="62"  src="<?php echo $this->Url->build('/', true); ?>img/admin-logo.svg" class="pull-left" alt="" -->              
       <img width="100" src="<?php echo $this->Url->build('/', true); ?>img/admin-logo-text.png" class="text-logo" alt="">  </a>


    <div class="admin-title"> <h3>Deny a order</h3><h4>Send a note to user for deny an order </h4></div>
    <div class="login_flash_msg">
        <?= $this->Flash->render() ?>
    </div> 
    <?= $this->Form->create("order", ['class' => 'm-t','id' => 'commentForm']) ?>
    <div class="form-group">
      <?php echo $this->Form->control('deny_note', ['type'=>'textarea','class' => 'form-control', 'placeholder' => 'Deny Note', 'label' => false,'required' => true]); ?>
    </div>

    <div class="form-group">
        <?php echo $this->Form->button('Save', ['class' => 'btn btn-primary block m-b', 'label' => false, 'type' => 'submit']); ?>

    </div>

    <!--<a class="btn btn-sm btn-white btn-block" href="register.html">Create an account</a>-->
</form>
