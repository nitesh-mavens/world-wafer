<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ToolsArea $toolsArea
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('TOOL_AREA_EDIT_TITLE',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($toolsArea, ['class' => 'form-horizontal']) ?>

                    <form method="get" class="form-horizontal">
                    
                    <div class="row">
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('TOOL_AREA_FIELD_TOOL_AREA',$setlanguage) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('area', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('USER_FIELD_ORGANIZATION',$setlanguage) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit', ['options'=>$bu_abbr,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <?php } ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('status', ['options'=>array("0" => "Active","1" => "Inactive"),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('TOOL_AREA_FIELD_TOOL_AREA',$setlanguage) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('description', ['class' => 'form-control','type'=>'textarea', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    </div>
                    
                    
                    
                    
                         
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                              <?php echo $this->Html->link($this->Custom->langSettings('COMMON_CANCEL',$setlanguage), array('controller' => 'tools-area', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button($this->Custom->langSettings('COMMON_UPDATE',$setlanguage), ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>

