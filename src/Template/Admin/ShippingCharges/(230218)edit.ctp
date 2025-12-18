<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ShippingCharge $shippingCharge
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('SHIPPING_CHARGE_EDIT',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($shippingCharge, ['class' => 'form-horizontal']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">    
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SHIPPING_CHARGE_FIELD',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('charge', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                  <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options'=>$bu_abbr,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <?php } ?> 
                    </div>
                    
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                     <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL',$langarray), array('controller' => 'shipping-charges', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE',$langarray), ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
