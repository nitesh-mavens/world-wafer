<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Department $department
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('DEPARTMENT_CREATE_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($department, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <form method="get" class="form-horizontal">
                    <div class="row">
              
              <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_TITLE_CUSTOMER_ORGANIZATION',$langarray) ?><span class="star">*</span>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_TITLE_CUSTOMER_ORGANIZATION', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>      
                        
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_NAME',$langarray) ?><span class="star">*</span>
                        <?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_NAME', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                        <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ABBREVIATED',$langarray) ?>
                    <span class="star">*</span>

                        <?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ABBREVIATED', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('abbreviated_name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                        <?php /*if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ORGANIZATION',$langarray) ?>

                            <?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ORGANIZATION', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        <?php }*/ ?>
                        
                         <!--div class="col-md-6">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_WAFER_PROVIDED',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('provider_bu', ['options' => array('yes'=>'Yes','no'=>'No'),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div-->
                        
                        <!--div class="col-md-6">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_APPROVER_EMAIL',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('approver_email_id', ['required'=>'false','type' => 'text','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                        <div class="col-md-6">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_APPROVER_USER',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('approver_user_id', ['required'=>'false','type' => 'text','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div-->
                        
                         <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SALES_PERSON_EMAIL',$langarray) ?>
                            <?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SALES_PERSON_EMAIL', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('sales_person_email', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                            <!--div class="col-md-6">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SALES_PERSON_ID',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('sales_person_id', ['required'=>'false','type' => 'text','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div-->
                        
                         <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_PERSON_EMAIL',$langarray) ?>
                             <?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_PERSON_EMAIL', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('ship_person_email', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                        <!--div class="col-md-6">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_PERSON_ID',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('ship_person_id', ['required'=>'false','type' => 'text','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div-->
                        
                        <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_PURCHASE_PERSON_EMAIL',$langarray) ?>

                             <?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_PURCHASE_PERSON_EMAIL', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('purchase_person_email', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                         
                        
                         <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_FROM',$langarray) ?>

                             <?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_FROM', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('ship_from_address', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
     
                        
                        <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_TO',$langarray) ?>

                            <?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_TO', $textlangarray) ?>
                            <!--<span class="star">*</span> -->
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('ship_to_address', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                        <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12  control-label"><?= $this->Custom->getLangSettings('ORDER_SERIAL_LAST_COUNT',$langarray) ?>
                            <?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_TO', $textlangarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('last_order_count', ['required'=>'false','class' => 'form-control', 'label' => false, 'value' => 0 ,'min' => 0 ]); ?></div>
                        </div>
                        </div> 
                        
                        <!--div class="col-md-6">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_PURCHASE_PERSON_ID',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('purchase_person_id', ['required'=>'false','type' => 'text','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div-->
                        
                        </div>
                    
                        
                        
                        
                        
                                       
                        
                            <div class=" text-right m-t-sm">
            <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_DEPARTMENT_CANCEL_BUTTON',$langarray), array('controller' => 'departments', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('ADD_DEPARTMENT_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('ADD_DEPARTMENT_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('ADD_DEPARTMENT_BUTTON', $helptextlangarray)]); ?>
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
                return this.optional(element) || /^[a-z0-9 ]*$/i.test(value);
    	    }, "Only Letters And Numbers Are Allowed");
            
            // validate signup form on keyup and submit
            $("#commentForm").validate({
                    rules: {
                            name: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                }
                            },
                        /*    abbreviated_name: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                },
                                nameRegex:true
                            }, */
                        /*    ship_to_address: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                }
                            } */

                    },
                    messages: {
                            name: "Department Name must be required!",
                            abbreviated_name:
                            {
                            required: 'Abbreviated Name must be required!',
                            nameRegex: 'Only Letters And Numbers Are Allowed.'
                            }
                        //    ship_to_address: 'Ship to address must be required!',

                    }
            });
	});
</script>