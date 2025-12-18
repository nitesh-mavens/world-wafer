<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\MeasurementType $measurementType
 */
use Cake\Core\Configure;
?>
<?php $organization = $this->Custom->organizations(); ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= __($this->Custom->langSettings('MEASUREMENT_TYPE_CREATE_TITLE', $setlanguage)) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($measurementType, ['class' => 'form-horizontal','id' => 'commentForm']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">   
                    <?php /* if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                <div class="col-md-4">
                                    <div class="form-group"><label class="col-lg-12 control-label">
                                            <?= $this->Custom->langSettings('COMMON_ORGANIZATION', $setlanguage) ?>
                                            <span class="star">*</span>
                                            <?= $this->Custom->langtextSettings('COMMON_ORGANIZATION', $setlanguage) ?>
                                        </label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $organization, 'required' => 'false', 'class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div> 
                    <?php } */?> 
                    <div class="col-md-4">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $setlanguage) ?><span class="star">*</span>
<?= $this->Custom->langtextSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $setlanguage) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('measurement_type_name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    </div>
                    
              
                            <div class=" m-t-sm">
                     <?php echo $this->Html->link($this->Custom->langSettings('ADD_MEASUREMENT_TYPE_CANCEL_BUTTON',$setlanguage), array('controller' => 'measurement-type', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('ADD_MEASUREMENT_TYPE_CANCEL_BUTTON', $setlanguage)));?>
                                <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('ADD_MEASUREMENT_TYPE_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('ADD_MEASUREMENT_TYPE_BUTTON', $setlanguage)]); }?>
                            </div>
                       
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
	$().ready(function() {
            jQuery.validator.addMethod("nameRegex", function(value, element) {    	       
                return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
    	    }, "Name must contain only letters & space");
            
            // validate signup form on keyup and submit
            $("#commentForm").validate({
                    rules: {
                            measurement_type_name: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                }
                            }

                    },
                    messages: {
                            measurement_type_name: "Please enter a measurement type name!",

                    }
            });
	});
</script>