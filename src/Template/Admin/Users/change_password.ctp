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
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_CHANGE_PASSWORD',$langarray) ?> <small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($user, ['class' => 'form-horizontal']) ?>

                    <form method="get" class="form-horizontal">
                     <div class="row">
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                            <label class="col-lg-12 control-label">     
                             <?= $this->Custom->getLangSettings('USER_FIELD_OLD_PASSWORD',$langarray) ?><span class="star">*</span>
                            </label>
                            <div class="col-lg-12">
							<?php echo $this->Form->control('oldpassword', ['type' => 'password','class' => 'form-control', 'label' => false]); ?>
                            </div>
                            </div>
                    </div>
                    
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                            <label class="col-lg-12 control-label">     
                             <?= $this->Custom->getLangSettings('USER_FIELD_NEW_PASSWORD',$langarray) ?><span class="star">*</span>
                            </label>
                            <div class="col-lg-12">
							<?php echo $this->Form->control('password', ['type' => 'password','class' => 'form-control', 'label' => false]); ?>
                            </div>
                            </div>
                    </div>
                    
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                            <label class="col-lg-12 control-label">     
                             <?= $this->Custom->getLangSettings('USER_FIELD_CONFIRM_PASSWORD',$langarray) ?><span class="star">*</span>
                            </label>
                            <div class="col-lg-12">
							<?php echo $this->Form->control('confirm_password', ['type' => 'password','class' => 'form-control', 'label' => false]); ?>
                            </div>
                            </div>
                    </div>

                       </div>
                       
                            <div class="text-right m-t-sm">
                                  <?php echo $this->Html->link($this->Custom->getLangSettings('CHANGE_PASSWORD_CANCEL_BUTTON',$langarray), array('controller' => 'users', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('CHANGE_PASSWORD_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('CHANGE_PASSWORD_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('CHANGE_PASSWORD_BUTTON', $helptextlangarray)]); ?>
                            </div>
                        
                        <?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>
