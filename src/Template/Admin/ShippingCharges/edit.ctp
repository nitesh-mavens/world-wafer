<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ShippingCharge $shippingCharge
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('SHIPPING_CHARGE_EDIT',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($shippingCharge, ['class' => 'form-horizontal','id' => "editChargeForm"]) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">    
                    <div class="col-md-4">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SHIPPING_CHARGE_FIELD',$langarray) ?><span class="star">*</span>
                            <?= $this->Custom->getLangSettings('SHIPPING_CHARGE_FIELD', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('charge', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                  <?php if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                    <div class="col-md-4">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?><span class="star">*</span>
                            <?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options'=>$bu_abbr,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <?php } ?> 
                    </div>
                    
                        
                            <div class="m-t-sm">
                     <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_SHIPPING_CHARGE_CANCEL_BUTTON',$langarray), array('controller' => 'shipping-charges', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_SHIPPING_CHARGE_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_SHIPPING_CHARGE_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('UPDATE_SHIPPING_CHARGE_BUTTON', $helptextlangarray)]); ?>
                            </div>
                       
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.validate.js') ?>
<script> // chahat validation
  $(document).ready(function () {
   
      $("#editChargeForm").validate({
			rules: {
				charge: {
                    required: true,
                            normalizer: function(value){
                                return $.trim(value);
                            }
                }
            },
			messages: {
				charge:{
                        required: "Please insert Shipping Charge.",
                    } 
			}
		});
	});
</script>