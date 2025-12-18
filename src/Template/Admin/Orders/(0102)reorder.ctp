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
                    <h5><?= $this->Custom->langSettings('ORDER_REORDER_TITLE', $setlanguage) ?><small></small></h5>
                    <?php $user = $this->request->session()->read('Auth.User'); ?>
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create($orders, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'create-order-form']) ?>
                    <div class="row">                  
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_WAFER_COUNT', $setlanguage) ?></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_count', ['readonly' => 'readonly', 'class' => 'form-control', 'label' => false, 'value' => $order->wafer_count]); ?></div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM', $setlanguage) ?></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('program', ['class' => 'form-control', 'label' => false, 'value' => $order->program]); ?></div>
                            </div>
                        </div>                       
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_PROJECT', $setlanguage) ?></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('project', ['class' => 'form-control', 'label' => false, 'value' => $order->project]); ?></div>
                            </div>
                        </div>

                        <!--div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">   
                                    <?php
                                    if ($user['user_role_id'] != 3): echo $this->Custom->langSettings('ORDER_FIELD_EXTERNAL_PRIORITY', $setlanguage);
                                    endif;
                                    ?>
                                    <?php
                                    if ($user['user_role_id'] == 3): echo $this->Custom->langSettings('ORDER_FIELD_PRIORITY', $setlanguage);
                                    endif;
                                    ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('external_priority', ['options' => array(0 => 'Normal ', 1 => 'Medium', 2 => 'High'), 'class' => 'form-control', 'label' => false, 'value' => $order->external_priority]); ?></div>
                            </div>
                        </div--> 


                        <?php if ($user['user_role_id'] != 3): ?>   
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $setlanguage) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('engineer_in_charge', ['options' => $users, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select', 'value' => $order->engineer_in_charge]); ?></div>
                                </div>
                            </div>     

                        <?php endif; ?>

                        <?php if ($user['user_role_id'] != 3): ?>            
                            <!--div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_FINANCIAL_ASSET', $setlanguage) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('financial_asset_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false, 'value' => $order->financial_asset_flag]); ?></div>
                                </div>
                            </div>


                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_PROFIT_ASSET', $setlanguage) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('profit_asset_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false, 'value' => $order->profit_asset_flag]); ?></div>
                                </div>
                            </div--> 

                        <?php endif; ?>
                        <?php if ($user['user_role_id'] != 3): ?>        
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_EXPIDITE_FLAG', $setlanguage) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('expidite_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false, 'value' => $order->expidite_flag]); ?></div>
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $setlanguage) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('confidential_level', ['options' => array('public' => 'Public','tel_strictly_confidential' => 'TEL Strictly Confidential','tel_confidential'=>'TEL Confidential', 'TEL' => 'TEL Internal','business_unit' => 'Organization Internal', 'department' => 'Department Internal','individual' => 'Individual'), 'class' => 'form-control', 'label' => false, 'value' => $order->confidential_level]); ?></div>
                                </div>
                            </div>  

                        <?php endif; ?>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_UPLOAD_DOCUMENT', $setlanguage) ?></label>
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('file', ['type' => 'file', 'class' => 'form-control', 'label' => false]); ?>
                                    <?php
                                    if (!empty($order->document)) {
                                        echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($order->document) . '</i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $order->document)], ['escape' => false, 'title' => 'Download']);
                                    }
                                    ?>

                                </div>

                            </div>
                        </div>   


                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <?php
                            $originalDate = $order->desired_date;
                            if ($originalDate != "") {
                                $newDate = date('Y-m-d', strtotime($originalDate));
                            } else {
                                $newDate = "";
                            }
                            ?>
                            <div class="form-group height-label-1" id="data_1">
                                <label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $setlanguage) ?></label>
                                <div class="input-group date more-padd">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?php echo $newDate; ?>" placeholder="Please Select" name="desired_date">
                                </div>
                            </div>
                        </div>  

                        <?php if ($user['user_role_id'] != 3): ?>
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_INTERNAL_PRIORITY', $setlanguage) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('internal_priority', ['options' => array(0 => 'Normal ', 1 => 'Medium', 2 => 'High'), 'class' => 'form-control', 'label' => false, 'value' => $order->internal_priority]); ?></div>
                                </div>
                            </div>

                        <?php endif; ?>

                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_WAFER_PROVIDED_BY', $setlanguage) ?></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_provided_by', ['options' => $bu, 'class' => 'form-control', 'label' => false, 'value' => $order->wafer_provided_by]); ?></div>
                            </div>
                        </div> 
                        <?php if ($user['user_role_id'] != 3): ?>                 
                            <!--div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_CREATE_FIELD_LOTID', $setlanguage) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('lotid', ['class' => 'form-control', 'label' => false, 'value' => $order->lotid]); ?></div>
                                </div>
                            </div-->
                        <?php endif; ?> 
                        <?php if ($user['user_role_id'] != 3): ?>          
                            <div class="col-md-4 col-sm-12 col-xs-12 coatcheck" style="display:<?php
                            if ($order->wafer_provided_by != 0) {
                                echo 'none';
                            }
                            ?>">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_COAT_CHECK', $setlanguage) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('coat_check', ['class' => 'form-control', 'label' => false, 'value' => $order->coat_check]); ?></div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="col-md-4 col-sm-12 col-xs-12 wafer_type_visibility" style="display:<?php
                        if ($order->wafer_provided_by == 0) {
                            echo 'none';
                        }
                        ?>">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_WAFER_TYPE', $setlanguage) ?></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_type', ['options' => $wafer_type, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select', 'value' => $order->wafer_type]); ?></div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_STAKEHOLDER_USERS', $setlanguage) ?></label>
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('stakeholder_users', ['options' => $stakeholders, 'multiple' => 'multiple', 'class' => 'chosen-select', 'label' => false, 'required' => false, 'value' => $stake_users]); ?></div></div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-xs-12">
                           <!--div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_STAKEHOLDERS', $setlanguage) ?> (Comma Separated)</label>
                                  <div class="col-lg-12">
                            <?php echo $this->Form->control('stakeholders', ['type' => 'textarea', 'class' => 'form-control', 'placeholder' => 'Ex: admin@us.tel.com,admin@tel.com', 'label' => false]); ?></div>
                              </div-->
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('ORDER_FIELD_STAKEHOLDERS', $setlanguage) ?></label>
 <div class="col-lg-12 orderslist">
                                            <div class="params_val-main stakes">
                                <?php 
                                //$holdername = ""; if(!empty($order->stakeholders)) { $stkholdr = explode(",",$order->stakeholders); 
                                //$holdername = $stkholdr[0]; } else { $holdername = ""; } ?>
                                                <input type="email" name="stakeholderss[]" placeholder=" Ex: admin@tel.com" class="stakeemail stakeholders" value="">
                                                <div class="paramsnewadd">
                                                    <i class="fa fa-plus extraparams" aria-hidden="true" title="Add New Stakeholder">

                                                        
                                                    </i></div><div class="appendtext">
                                 <?php if(!empty($order->stakeholders)) {
                                  $total_stakes = count(explode(",",$order->stakeholders));
                                  $sholders = explode(",",$order->stakeholders);
                                  for($start=0;$start<$total_stakes;$start++){
                                 ?>  
                                 <div class="appendparam orderminus"><input type="email" readonly name="stakeholderss[]" placeholder=" Ex: admin@tel.com" value="<?php echo $sholders[$start]; ?>">
                                     <i class="fa fa-times minusrow" aria-hidden="true" title="Remove Stakeholder"></i></div>
                                  <?php } } ?>
                                               
                                                    
                                                    </div></div> </div>

                            </div>
                        </div>  
                    </div>

                    <div id="order-placement">

                        <div class="ibox-content no-border" id="orderGraphicsContainerDiv">

                            <?= $this->element('edit_lot_html') ?>

                        </div>

                    </div>


                    <div class="form-group">
                        <div class="col-sm-12 text-right">
                            <?php echo $this->Html->link($this->Custom->langSettings('COMMON_CANCEL', $setlanguage), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white')); ?>
                            <?php echo $this->Form->button($this->Custom->langSettings('ORDER_REORDER_TITLE', $setlanguage), ['class' => 'btn btn-primary']); ?>
                            <?php if ($user['user_role_id'] != 3): ?>
                                <!--<div class="orderTotalCostClass"><?php echo $this->Custom->langSettings('ORDER_TOTAL_COST', $setlanguage) . " $"; ?><span id="orderTotalCost"><?= $order->wafer_processing_cost; ?></span></div>-->        
                                <?php endif; ?>
                        </div>
                    </div>
                    <?php
                    /* echo $this->Form->control('status', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->status]);
                      echo $this->Form->control('completed_flag', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->completed_flag]);
                      echo $this->Form->control('shipping_flag', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->shipping_flag]);
                      echo $this->Form->control('route', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->route]);
                      echo $this->Form->control('processing_start_date', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->processing_start_date]);
                      echo $this->Form->control('processing_complete_date', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->processing_complete_date]);
                      echo $this->Form->control('po_recived', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->po_recived]); */
                    ?>
                    <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<script>
    var removeButtonHTML = '&nbsp;<button type="button" class="btn btn-info btn-xs removeLotbtn" ><?= $this->Custom->langSettings('ORDER_REMOVE_LOT_TEXT', $setlanguage) ?></button></div></div>';
    $(document).ready(function () {
        $("#wafer-provided-by").on("change", function () {
            if ($(this).val() == 0)
            {
                $(".wafer_type_visibility").hide();
                $(".coatcheck").show();
            } else
            {
                $(".wafer_type_visibility").show();
                $(".coatcheck").hide();
            }
        });
    });
</script>
<?= $this->element('Modal/add_recipe') ?>
