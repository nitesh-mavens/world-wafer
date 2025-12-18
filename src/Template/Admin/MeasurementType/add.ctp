<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\MeasurementType $measurementType
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<?php $organization = $this->Custom->organizations(); ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= __($this->Custom->getLangSettings('MEASUREMENT_TYPE_CREATE_TITLE', $langarray)) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($measurementType, ['class' => 'form-horizontal','id' => 'commentForm']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">   
                    <?php /* if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                                <div class="col-md-4">
                                    <div class="form-group"><label class="col-lg-12 control-label">
                                            <?= $this->Custom->getLangSettings('COMMON_ORGANIZATION', $langarray) ?>
                                            <span class="star">*</span>
                                            <?= $this->Custom->getLangSettings('COMMON_ORGANIZATION', $textlangarray) ?>
                                        </label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $organization, 'required' => 'false', 'class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div> 
                    <?php } */?> 
                    <div class="col-md-4">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $langarray) ?><span class="star">*</span>
<?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('measurement_type_name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    </div>
                    
              
                            <div class=" m-t-sm">
                     <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_MEASUREMENT_TYPE_CANCEL_BUTTON',$langarray), array('controller' => 'measurement-type', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('ADD_MEASUREMENT_TYPE_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('ADD_MEASUREMENT_TYPE_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('ADD_MEASUREMENT_TYPE_BUTTON', $helptextlangarray)]); ?>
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