<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\WaferType $waferType
 */
use Cake\Core\Configure;
?>
<?php $organization = $this->Custom->organizations(); ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('WAFER_TYPE_EDIT_TITLE',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($waferType, ['class' => 'form-horizontal']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">
                    <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                            <?= $this->Custom->langSettings('COMMON_ORGANIZATION',$setlanguage) ?>
                                <span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $organization,'required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div> 
                    <?php } ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$setlanguage) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('wafer_type', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('WAFER_TYPE_FIELD_WAFER_ID',$setlanguage) ?><span class="star"></span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('waferid', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                     <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('WAFER_TYPE_FIELD_COST',$setlanguage) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('cost', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></label>
               <div class="col-lg-12"><?php echo $this->Form->control('status', ['options'=>array("0" => "Active","1" => "Inactive"),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div> 
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('WAFER_TYPE_FIELD_DESCRIPTION',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('description', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                 
                    </div>
                    
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                     <?php echo $this->Html->link($this->Custom->langSettings('COMMON_CANCEL',$setlanguage), array('controller' => 'wafer-types', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button($this->Custom->langSettings('COMMON_UPDATE',$setlanguage), ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>

