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

                       
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                                  <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL',$langarray), array('controller' => 'users', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('SIDEBAR_MENU_CHANGE_PASSWORD',$langarray), ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>
