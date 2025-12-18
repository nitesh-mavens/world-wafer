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
                    <h5><?= $this->Custom->langSettings('SHIPPING_CHARGE_EDIT',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($shippingCharge, ['class' => 'form-horizontal','id' => "editChargeForm"]) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">    
                    <div class="col-md-4">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SHIPPING_CHARGE_FIELD',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('SHIPPING_CHARGE_FIELD', $setlanguage) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('charge', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                  <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                    <div class="col-md-4">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('USER_FIELD_ORGANIZATION',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('USER_FIELD_ORGANIZATION', $setlanguage) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options'=>$bu_abbr,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <?php } ?> 
                    </div>
                    
                        
                            <div class="m-t-sm">
                     <?php echo $this->Html->link($this->Custom->langSettings('EDIT_SHIPPING_CHARGE_CANCEL_BUTTON',$setlanguage), array('controller' => 'shipping-charges', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('EDIT_SHIPPING_CHARGE_CANCEL_BUTTON', $setlanguage)));?>
                                <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('UPDATE_SHIPPING_CHARGE_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('UPDATE_SHIPPING_CHARGE_BUTTON', $setlanguage)]); }?>
                            </div>
                       
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.validate.js') ?>
<script> // chahat validation
  /*$(document).ready(function () {
   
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
	});*/
</script>