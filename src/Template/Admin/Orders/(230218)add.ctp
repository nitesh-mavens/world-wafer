<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('ORDER_CREATE_TITLE', $setlanguage) ?><small></small></h5>
                    <?php $user = $this->request->session()->read('Auth.User'); ?>
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create($order, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'create-order-form']) ?>
                    <form method="get" class="form-horizontal">
                        <div class="row">  
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM', $setlanguage) ?><span class="star">*</span></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('program', ['class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>   
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_PROJECT', $setlanguage) ?><span class="star">*</span></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('project', ['class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>
                            <?php if ($user['user_role_id'] != 3): ?> 
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $setlanguage) ?></label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('engineer_in_charge', ['options' => $users, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select']); ?></div>
                                    </div>
                                </div>  
                            <?php endif; ?>
                            <?php if ($user['user_role_id'] != 3): ?>                 
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_FINANCIAL_ASSET', $setlanguage) ?></label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('financial_asset_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_PROFIT_ASSET', $setlanguage) ?></label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('profit_asset_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div>  
                            <?php endif; ?>
                            <?php if ($user['user_role_id'] != 3): ?>                 
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_EXPIDITE_FLAG', $setlanguage) ?></label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('expidite_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $setlanguage) ?></label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('confidential_level', ['options' => array('public' => 'Public','tel_strictly_confidential' => 'TEL Strictly Confidential','tel_confidential'=>'TEL Confidential', 'TEL' => 'TEL Internal','business_unit' => 'Organization Internal', 'department' => 'Department Internal','individual' => 'Individual'), 'class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div>   
                            <?php endif; ?>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_UPLOAD_DOCUMENT', $setlanguage) ?></label>
                                    <div class="col-lg-12">
                                        <?php echo $this->Form->control('file', ['type' => 'file', 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>   
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                        <?php if ($user['user_role_id'] != 3): echo $this->Custom->langSettings('ORDER_FIELD_EXTERNAL_PRIORITY', $setlanguage);
                                        endif; ?>
<?php if ($user['user_role_id'] == 3): echo $this->Custom->langSettings('ORDER_FIELD_PRIORITY', $setlanguage);
endif; ?>
                                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('external_priority', ['options' => array(0 => 'Normal ', 1 => 'Medium', 2 => 'High'), 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1" id="data_1">
                                    <label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $setlanguage) ?></label>
                                    <div class="input-group date more-padd">
                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="" placeholder="Please Select" name="desired_date">
                                    </div>
                                </div>
                            </div>
<?php if ($user['user_role_id'] != 3): ?>
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_INTERNAL_PRIORITY', $setlanguage) ?></label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('internal_priority', ['options' => array(0 => 'Normal ', 1 => 'Medium', 2 => 'High'), 'class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div>
<?php endif; ?>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_WAFER_PROVIDED_BY', $setlanguage) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('wafer_provided_by', ['options' => $bu, 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>
                           <?php if ($user['user_role_id'] != 3): ?>                 
                                <!--div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_CREATE_FIELD_LOTID', $setlanguage) ?></label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('lotid', ['class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div-->
                            <?php endif; ?>
                            <?php if ($user['user_role_id'] != 3): ?>                 
                                <div class="col-md-4 col-sm-6 col-xs-12 coatcheck" style="display:none;">
                                    <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_COAT_CHECK', $setlanguage) ?></label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('coat_check', ['class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="col-md-4 col-sm-6 col-xs-12 wafer_type_visibility">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_WAFER_TYPE', $setlanguage) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('wafer_type', ['options' => $wafer_type, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select']); ?></div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_STAKEHOLDER_USERS', $setlanguage) ?></label>
                                    <div class="col-lg-12">
                                        <?php echo $this->Form->control('stakeholder_users', ['options' => $stakeholders, 'multiple' => 'multiple', 'class' => 'chosen-select', 'label' => false]); ?></div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                              <!--div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_STAKEHOLDERS', $setlanguage) ?> (Comma Separated)</label>
                                    <div class="col-lg-12">
                                        <?php echo $this->Form->control('stakeholders', ['type' => 'textarea','class' => 'form-control','placeholder'=>'Ex: admin@us.tel.com,admin@tel.com', 'label' => false]); ?></div>
                                </div-->
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_STAKEHOLDERS', $setlanguage) ?></label>
       
                                    <div class="col-lg-12 orderslist">
                                            <div class="params_val-main stakes"><input type="email" name="stakeholderss[]" placeholder=" Ex: admin@tel.com" class="stakeemail stakeholders">
                                                <div class="paramsnewadd">
                                                    <i class="fa fa-plus extraparams" aria-hidden="true" title="Add New Stakeholder">

                                                    </i></div><div class="appendtext"></div></div> </div>
                                </div>
                            </div>   
                        </div>
                        <div id="order-placement">
                            <div class="ibox-content no-border" id="orderGraphicsContainerDiv">
<?= $this->element('add_lot_html') ?>
                            </div>


                        </div>


                        <div class="form-group">
                            <div class="col-sm-12 text-right">
<?php echo $this->Html->link($this->Custom->langSettings('COMMON_CANCEL',$setlanguage), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white')); ?>
                        <?php echo $this->Form->button($this->Custom->langSettings('ORDER_BUTTON_SEND_ORDER',$setlanguage), ['class' => 'btn btn-warning','name' => 'send_order','value' => 'send_order']); ?>
                        <?php echo $this->Form->button($this->Custom->langSettings('ORDER_BUTTON_SAVE_PROGRESS',$setlanguage), ['class' => 'btn btn-primary','name' => 'save_progress','value' => 'save_progress']); ?>
                        <?php if ($user['user_role_id'] != 3): ?>
                                <!--<div class="orderTotalCostClass"><?php echo $this->Custom->langSettings('ORDER_TOTAL_COST',$setlanguage)." $"; ?><span id="orderTotalCost">0</span></div>-->        
                                <?php endif; ?>
                            </div>
                        </div>
<?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>
<script>
    var removeButtonHTML = '&nbsp;<button type="button" class="btn btn-info btn-xs removeLotbtn" ><?= $this->Custom->langSettings('ORDER_REMOVE_LOT_TEXT',$setlanguage) ?></button></div></div>';
    $(document).ready(function () {
        $("#wafer-provided-by").on("change", function () {
            if ($(this).val() == 0)
            {
                $(".wafer_type_visibility").hide();
                $(".coatcheck").show();
            } else
            {
                $(".coatcheck").hide();
                $(".wafer_type_visibility").show();
            }
        });
    });
</script>
<?= $this->element('Modal/add_recipe') ?>
