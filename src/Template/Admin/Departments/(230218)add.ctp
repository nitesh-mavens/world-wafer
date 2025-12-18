<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Department $department
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('DEPARTMENT_CREATE_TITLE',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($department, ['class' => 'form-horizontal']) ?>
                    <form method="get" class="form-horizontal">
                    <div class="row">
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_NAME',$setlanguage) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                        <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_ABBREVIATED',$setlanguage) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('abbreviated_name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                        <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_ORGANIZATION',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        <?php } ?>
                        
                         <!--div class="col-md-6">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_WAFER_PROVIDED',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('provider_bu', ['options' => array('yes'=>'Yes','no'=>'No'),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div-->
                        
                        <!--div class="col-md-6">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_APPROVER_EMAIL',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('approver_email_id', ['required'=>'false','type' => 'text','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                        <div class="col-md-6">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_APPROVER_USER',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('approver_user_id', ['required'=>'false','type' => 'text','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div-->
                        
                         <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_SALES_PERSON_EMAIL',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('sales_person_email', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                            <!--div class="col-md-6">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_SALES_PERSON_ID',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('sales_person_id', ['required'=>'false','type' => 'text','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div-->
                        
                         <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_SHIP_PERSON_EMAIL',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('ship_person_email', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                        <!--div class="col-md-6">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_SHIP_PERSON_ID',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('ship_person_id', ['required'=>'false','type' => 'text','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div-->
                        
                        <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_PURCHASE_PERSON_EMAIL',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('purchase_person_email', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                         
                        
                         <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_SHIP_FROM',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('ship_from_address', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
     
                        
                        <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_SHIP_TO',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('ship_to_address', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                        <!--div class="col-md-6">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_PURCHASE_PERSON_ID',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('purchase_person_id', ['required'=>'false','type' => 'text','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div-->
                        
                        </div>
                    
                        
                        
                        
                        
                                       
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
            <?php echo $this->Html->link($this->Custom->langSettings('COMMON_CANCEL',$setlanguage), array('controller' => 'departments', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button($this->Custom->langSettings('COMMON_ADD',$setlanguage), ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>