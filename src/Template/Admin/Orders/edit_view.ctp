<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
use Cake\Core\Configure;
$checked = ($order->order_chargeable == 1) ? "checked" : "";
//pr($order); die;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<style>
    .textbox{display:none;}
    #lotforcsv{display:none;}
</style>
<input type="hidden" id="user_role_id" value=<?php echo $user_main_role_id;?>>
<?php if(!empty($userRole) && ($userRole == 2 || $userRole == 1)){
    ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 ui-sortable">    
            <div class="view-top-left">
                <div class="row">
                    <div class="col-md-4 col-sm-12 col-xs-12">

                    </div>
                    <div class="col-md-4 col-sm-12 col-xs-12">

                    </div>
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SELECT_FLOW_FROM_EXISTING_ORDER', $langarray) ?>
                                <?= $this->Custom->getLangSettings('SELECT_FLOW_FROM_EXISTING_ORDER', $textlangarray) ?>
                            </label>
                            <div class="col-lg-12 custom_ptype">
                                   <?php echo $this->Form->control('existing_flow', ['id' => 'existing_flow','required' => false,'class' => 'chosen-select', 'options' => $allOrder, 'label' => false ,'empty' => 'Choose From Existing Flow']); ?>
                            </div>                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_EDIT_TITLE', $langarray) ?><small></small></h5>
                    <?php $user = $this->request->session()->read('Auth.User'); ?>
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create($order, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'create-order-form','validate' => 'update']) ?>
                    <div class="row">                  
                        <div class="col-md-4 col-sm-12 col-xs-12" style="display:none">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_count', ['readonly' => 'readonly', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div>
                        
                        <?php  if(in_array($user_main_role_id,array(1,5))) {  ?>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('request_id', ['type' => 'text','class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div>  
                        <?php } ?>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM', $langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM', $textlangarray) ?>

                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('program', ['required'=> 'false','class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div>                      
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('project', ['class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div>
                        <!--div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?php
                                    if ($user_main_role_id != 3): echo $this->Custom->getLangSettings('ORDER_FIELD_EXTERNAL_PRIORITY', $langarray);
                                    endif;
                                    ?>
                                    <?php
                                    if ($user_main_role_id == 3): echo $this->Custom->getLangSettings('ORDER_FIELD_PRIORITY', $langarray);
                                    endif;
                                    ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('external_priority', ['options' => array(0 => 'Normal ', 1 => 'Medium', 2 => 'High'), 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div-->  
                        <?php if ($user_main_role_id != 3): ?>  
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('engineer_in_charge', ['options' => $users, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select']); ?></div>
                                </div>
                            </div>  

                        <?php endif; ?>
                        <?php if ($user_main_role_id != 3): ?>
                         <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_ORDER_FOR', $langarray)  ?>
                                         <?= $this->Custom->getLangSettings('ORDER_FIELD_ORDER_FOR', $textlangarray) ?>
                                    </label>
                                        <div class="col-lg-12">
                                             <?php echo $this->Form->control('user_session_id', ['id' => 'user_session_id', 'options' => $orderfor, 'class' => 'chosen-select form-control', 'label' => false, 'required' => false,'value' => $order->created_by]); ?>
                                     </div>
                                    </div>
                         </div>
                            <!--div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROFIT_ASSET', $langarray) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('profit_asset_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div--> 
                        <?php endif; ?>
                        <?php if ($user_main_role_id != 3): ?>             
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $langarray) ?>
                                     <?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('expidite_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('confidential_level', ['options' => $confidential, 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div> 
                        <?php endif; ?>
                           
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
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $langarray) ?>

                                     <?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $textlangarray) ?>
                                </label>
                                <div class="input-group date more-padd">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?php echo $newDate; ?>"  placeholder="Please Select" name="desired_date">
                                </div>
                            </div>
                        </div>  <?php if ($user_main_role_id != 3): ?>
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY', $langarray) ?>
                                     <?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('internal_priority', ['options' => array(0 => 'Normal ', 1 => 'Medium', 2 => 'High'), 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>

                        <?php endif; ?>
<div class="col-md-4 col-sm-6 col-xs-12 shipping_to">
                                <div class="form-group height-label-1">


                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_SHIPPING_TO', $langarray) ?><span class="star">*</span>

                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_SHIPPING_TO', $textlangarray) ?>

                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('shipping_to', ['required'=> 'false','type' => 'textarea','class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div> 
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY', $langarray) ?>
                                 <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_provided_by', ['options' => $bu, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div>  
                            
                     
                           <div class="col-md-4 col-sm-6 col-xs-12 shipping_from" style="display:<?= ($order->wafer_provided_by != 0) ? "none" : "block"; ?>">
                                <div class="form-group height-label-1">


                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM', $langarray) ?>

                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM', $textlangarray) ?>

                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('coming_from', ['type' => 'textarea', 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>
                            
                            
                        <?php if ($user_main_role_id != 3): ?>                 
                            <!--div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_CREATE_FIELD_LOTID', $langarray) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('lotid', ['class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div-->
                         
                        <?php endif; ?>
                        <?php if ($user_main_role_id != 3): ?>                 
                            <div class="col-md-4 col-sm-12 col-xs-12 coatcheck" style="display:<?php
                            if ($order->wafer_provided_by != 0) {
                                echo 'none';
                            }
                            ?>">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK', $langarray) ?>
                                    
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('coat_check', ['class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="col-md-4 col-sm-12 col-xs-12 wafer_type_visibility" style="display:<?php
                        if ($order->wafer_provided_by == 0) {
                            echo 'none';
                        }
                        ?>">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $langarray) ?><span class="star">*</span>
 <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_type', ['required' => 'false','options' => $wafer_type, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select']); ?></div>
                            </div>
                        </div>
                        

                        <div class="col-md-4 col-sm-12 col-xs-12">
                             <!--div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $langarray) ?> (Comma Separated)</label>
                                    <div class="col-lg-12">
                            <?php echo $this->Form->control('stakeholders', ['type' => 'textarea', 'class' => 'form-control', 'placeholder' => 'Ex: admin@us.tel.com,admin@tel.com', 'label' => false]); ?></div>
                                </div-->
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $textlangarray) ?>
                            </label>
 <div class="col-lg-12 orderslist">
                                            <div class="params_val-main stakes">
                                <?php 
                                //$holdername = ""; if(!empty($order->stakeholders)) { $stkholdr = explode(",",$order->stakeholders); 
                                //$holdername = $stkholdr[0]; } else { $holdername = ""; } ?>
                                                <input type="email" name="stakeholderss[]" placeholder=" Ex: admin@tel.com" class="stakeemail stakeholders" value="">
                                                <div class="paramsnewadd">
                                                    <i class="fa fa-plus extraparamss" aria-hidden="true" title="Add New Stakeholder">

                                                        
                                                    </i></div><div class="appendtext">
                                 <?php if(!empty($order->stakeholders)) {
                                  $total_stakes = count(explode(",",$order->stakeholders));
                                  $sholders = explode(",",$order->stakeholders);
                                  for($start=0;$start<$total_stakes;$start++){
                                 ?>  
                                 <div class="appendparam orderminus"><input type="email" readonly name="stakeholderss[]" placeholder=" Ex: admin@tel.com" value="<?php echo $sholders[$start]; ?>">
                                      <i class="fa fa-times minusrows" aria-hidden="true" title="Remove Stakeholder"></i></div>
                                  <?php } } ?>
                                               
                                                    
                                                    </div></div> </div>
                            </div>
                        </div>
                            <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDER_USERS', $langarray) ?>
                                
                                 <?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDER_USERS', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12 custom_ptype">
                                    <?php echo $this->Form->control('stakeholder_users', ['options' => $stakeholders, 'multiple' => 'multiple', 'class' => 'chosen-select', 'label' => false, 'required' => false, 'value' => $stake_users]); ?></div></div>
                        </div>
                        <?php if ($user_main_role_id != 3) {?>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_IS_CHARGEABLE', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_IS_CHARGEABLE', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $checked ?> name="order_chargeable" id="witness-wafer"><span></span>Chargeable ?</label></div></div>
                            </div>
                          </div>
                          <?php } ?>
                            <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_UPLOAD_DOCUMENT', $langarray) ?><span class="star">*</span>
                                 <?= $this->Custom->getLangSettings('ORDER_FIELD_UPLOAD_DOCUMENT', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12">
                                <div class="file-up">                                    
                                    <?php echo $this->Form->control('file', ['id' => 'get_image','type' => 'file', 'class' => 'form-control get_image', 'label' => false,'style' => 'display:none;']); ?>
                                    <span class="btn btn-default select_image">Select file</span> 
                                            <span class="image_name"></span>
                                    <?php
                                    if (!empty($order->document)) {
                                    $filename = $order->document;
                                    $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                    if(file_exists($filename)){
                                        echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($order->document) . '</i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $order->document)], ['escape' => false, 'title' => 'Download']);
                                    } 
                                    }
                                    ?>
                                   
                                </div>
                                <img id="uploadingimg" src="#" width="150" alt="your image" style="display:none;"/> </div>

                            </div>
                        </div>
                            <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1">
                                <div class="col-lg-12">
                                
                                <?php
                                if (!empty($order->document)) {
                                $filename = $site_url . 'img/uploads/orders/' . $order->document;
                                if(file_exists(WWW_ROOT . 'img/uploads/orders/' .$order->document)){
                                echo '<img src="'.$filename.'" width="" class="lastimg">';
                                }
                                }
                                ?> </div>

                            </div>
                        </div>
                    </div>
                    <div id="order-placement">
                        <div class="order-scroll">
                            <div class="order-fixblock" id="orderGraphicsContainerDiv">

                              <?= $this->element('edit_lot_html') ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-12 text-right">
                            <span class="orderstatusconfir" style="display:none"><?= $confirmation?></span>
                            <?php $request_status  = Configure::read('change_request_status');
                             echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL', $langarray), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white'));
                              if(in_array($order->status,$request_status)) { ?>
                            <?php echo $this->Form->button($this->Custom->getLangSettings('ORDER_BUTTON_UPDATE_ORDER', $langarray), ['class' => 'btn btn-warning send_order', 'name' => 'send_order', 'value' => 'send_order']); ?>
                            <?php } else { echo $this->Form->button("You can't change anything because order is under process", ['class' => 'btn btn-warning grey', 'disabled' => 'disabled', 'name' => 'under_process', 'value' => 'under_process']); 
                            } ?>
                            <?php if($order->status == 'draft_order') { echo $this->Form->button($this->Custom->getLangSettings('ORDER_BUTTON_SAVE_PROGRESS', $langarray), ['class' => 'btn btn-primary', 'name' => 'save_progress', 'value' => 'save_progress']);  } ?>
                            <div class="orderWaferCost"><?php
                            $waferCost = 0;
                            if ($order->wafer_type) {
                                 echo $this->Custom->getLangSettings('ORDER_WAFER_COST_FIELD', $langarray) . ": $";
                                echo $waferCost = $order->wafer_count * $order->wafer_cost;
                            }
                            
                            $mark_up = $order->wafer_processing_cost + $waferCost;
                            $markup = ($mark_up * 5)/100;
                            ?></div>
                            <div class="orderTotalCostClass"><?php echo $this->Custom->getLangSettings('ORDERS_LABEL_PROCESSING_COST', $langarray) . ": $"; ?><span id="orderProcessingCost"><?= ($order->wafer_processing_cost) ? $order->wafer_processing_cost : 0;?></span></div>        
                            <div class="orderTotalCostClass"><?php echo $this->Custom->getLangSettings('MARK_UP', $langarray) . " 05%: $"; ?><span id="orderMarkupCost"><?= ($markup) ? $markup : 0;?></span></div>
                            <div class="orderTotalCostClass"><?php echo $this->Custom->getLangSettings('ORDER_TOTAL_COST', $langarray) . ": $"; ?><span id="orderTotalCost"><?= $order->wafer_processing_cost + $waferCost + $markup;?></span></div>        
                          <?php $suggest_recp = 0;
                           foreach($order_details as $details){
                                if($details['Recipes']['status'] == 3 && isset($details['Recipes']['status']))
                                {
                                    $suggest_recp = 1;
                                   
                                }
                            }
                            if($suggest_recp == 1)
                            {
                                 echo "<p>*Price does not include unconfirmed recipe requests</p>";
                            }
                            ?>
                        </div>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>

<div id="classified_csv" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">


        <div class="modal-content">
      
            <?= $this->Form->create(null, ['url' => ['controller' => '', 'action' => ''], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'type' => 'post', 'id' => 'csv_form']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Upload Flow</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label">Upload CSV</label>
                    <div class="col-lg-6 show_image" style="text-align: left">
                        <img id="blah" src="" alt="your image" style="display:none; padding: 5px;" width="150" height="100" />
                        <?php echo $this->Form->control('file', ['required' => true,'type' => 'file','class' => 'form-control csvupload', 'label' => false, "id" => "csvupload"]); ?>
                        <label id="image_type_error" class="error" style="display:none;"></label>
                        <div></div>
                    </div>
                </div>
                 <?php echo $this->Form->control('regenrate', ['required' => false, 'type' => 'hidden', 'value' => 0, 'label' => false, 'id' => 'regenrate_classified']); ?>
                <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
            </div>
            <div class="modal-footer">
                <span id="lotforcsv"></span>
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary submit_csv', 'id' => 'submit','onclick' => "uploadcsv(this);"]); ?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
    $().ready(function () {
        jQuery.validator.addMethod("nameRegex", function(value, element) {            
            if($("#wafer-provided-by").val() == "1"){                
                return value;  
            }
            return true; 
        }, "Please select wafer type.");
        
        //$.validator.setDefaults({ ignore: '.ignore' });
        $("#create-order-form").validate({
            rules: {
                program: {
                    required: true,
                    normalizer: function(value){
                        return $.trim(value);
                    }
                },
                wafer_type: {
                    //required: true,
                    nameRegex: true,                    
                },
                shipping_to: {
                    required: true,                    
                    normalizer: function(value) {  
                        return $.trim(value);
                    }
                },
                file: "required",
            },
            messages: {
                program: "Please insert order title.",
                wafer_type: "Please select wafer type.",
                shipping_to: "Please insert shipping address.",
                file: "Please upload structure image.",
                              
            }
        });
    });
    
    $(document).on('click', '.orderminus i.minusrows', function () {
        $(this).parent().remove();
    });
    
    $(document).on('click', '.orderslist i.extraparamss', function (e) {
    e.stopImmediatePropagation();
    var sEmail = $(".stakeemail").val();
//    alert(sEmail);
//    console.log(sEmail);
    var totalmail = 0;
    if ($.trim(sEmail).length == 0) {
        swal({
            text: "Please enter valid email address.",
            icon: "warning",
        });
        //alert('Please enter valid email address');
        e.preventDefault();
    }
    $(".appendparam input[type=email]").each(function (index) {
        if ($(this).val() == sEmail)
        {   
            swal({
                text: "You can not use same email for multiple time.",
                icon: "warning",
            });
            //alert('You can not use same email for multiple time.');
            e.preventDefault();
            totalmail = 1;
        }
    });
    if (!validateEmail(sEmail) && ($.trim(sEmail).length > 0))
    {   
        swal({
            text: "Invalid Email Address.",
            icon: "warning",
        });
        //alert('Invalid Email Address');
        e.preventDefault();
    }
    if (validateEmail(sEmail) && (totalmail == 0)) {
        var valueid = $(this).attr("data-attr");
        $(this).parent().next().append('<div class="appendparam orderminus"><input type="email" readonly value="' + sEmail + '" placeholder=" Ex: admin@tel.com" name="stakeholderss[]"><i class="fa fa-times minusrows"  aria-hidden="true" title="Remove Stakeholder"></i></div>');
        $(".stakeemail").val('');
    }


});
    
    var removeButtonHTML = '&nbsp;<button type="button" class="btn btn-info btn-md removeLotbtn" ><?= $this->Custom->getLangSettings('ORDER_REMOVE_LOT_TEXT', $langarray) ?></button></div></div>';
    
     function uploadcsv(e){
        
        var lotnumber = $(e).parent().find('#lotforcsv').html();
        event.preventDefault();
        var csv = $("#csvupload")[0].files[0];
        if (csv != null && typeof csv != 'undefined') {
            var size = parseFloat(csv.size / 1024).toFixed(2);
            var csv_name = csv.name;
            var csv_type = csv.type.split("/");
            if (csv_type[1] !== "csv") {
                swal({
                    text: "Invalid Format. Allowed Format: CSV",
                    icon: "warning",
                });
                return false;
            }
            else if(size > 970 ){
                swal({
                    text: "Invalid CSV Size. CSV size must be less than 1 MB",
                    icon: "warning",
                });
                return false;
            }
            else {
                var formData = new FormData($("#csv_form")[0]);
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/orders/upload-recipe-csv/"+lotnumber,
                    data: formData,
                    dataType:'json',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function (data) {
                        //console.log(data);
                        if (data['status'] == "error")
                        {
                            swal({
                                text: "Unable to find Recipe, Check line " + data['line'] +".",
                                icon: "warning",
                            });
                            return false;
                        } else
                        {
                            if($.isEmptyObject(data['recipes'])){
                                swal({
                                    text: "No recipe to upload",
                                    icon: "warning",
                                });
                            }else{
                                var recipe = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').html(' ');
                                //console.log(recipe);
                                $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').append(data['recipes']);
                                $("#classified_csv").modal('hide');
                                updateOrderCost();
                            }
                        }

                    }
                });

                //$(document).find(".image_name").html(csv_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
                $(document).find(".select_csv").html("Change");

            }
            readURL(this);
        }else{
            swal({
                text: "Please select file.",
                icon: "warning",
            });
            return false;
        }
    }
    
    $(document).ready(function () {
        
//        $(document).on('click','.send_order',function(){
//            event.preventDefault();
//            var orderstatusconfir = $('.orderstatusconfir').text();
//            if(orderstatusconfir == 1){
//                //alert(orderstatusconfir);
//                swal({
//                    text: "Order status would be restored into the Quotation. Want to proceed ?",
//                    icon: "info",
//                    buttons: {
//                        cancel: true,
//                        confirm: "No",
//                        roll: {
//                          text: "Confirm",
//                          value: "roll",
//                        },
//                    },
//                }).then(function(willChange){
//                    if(willChange){
//                        if(willChange == 'roll'){
//                            alert(3);
//                            //$('#create-order-form').submit();
//                            
//                        }else{
//                            alert(2);
//                            $('#create-order-form').submit();
//                        }
//                        return true;
//                    }
//                });
//            }else{
//                alert(1);
//                $('#create-order-form').submit();
//            } 
//            return true;
//        })
        
        $(document).on('click','.uploadcsv',function(){
            var lotnumber = $(this).parent().parent().find('.lotNumber').html();
            $("#classified_csv").modal('show');
            $('#lotforcsv').html(lotnumber);
        });
        $('#data_1 .input-group.date').datepicker({
                    format: "yyyy-mm-dd",
                    todayBtn: "linked",
                    keyboardNavigation: false,
                    forceParse: false,
                    calendarWeeks: true,
                    autoclose: true
                });
        $('#existing_flow').on('change',function(){
            var order_id = $(this).val();
            if(order_id){
                swal({
                    text: "Are you sure to change the existing flow of order?",
                    icon: "info",
                    buttons: true,
                })
                .then(function(willChange){
                    if (willChange) {
                        $.ajax({
                            method: "POST",
                            url: base_url + "/admin/orders/existingflow/" + order_id,
                            data: '',
                            dataType: 'html',
                            success: function (data){
                                if(data){
                                    $('#orderGraphicsContainerDiv').html('');
                                    $('#orderGraphicsContainerDiv').html(data);
                                    $('.orderWaferCost').hide();
                                    $('.waferInputBox').removeClass('waferInputBox').addClass('waferInputBoxx');
                                    updateOrderCost();
                                    swal({
                                        text: "Order Flow Assigned Successfully!",
                                        icon: "success",
                                    });
                                    //alert('Order Flow Assigned Successfully!');
                                }else{
                                    swal({
                                        text: "Unable To Process Your Request!",
                                        icon: "warning",
                                    });
                                    //alert('Unable To Process Your Request!');
                                } 
                            }
                        });
                    } 
                });
            }            
        });
        
        $("#wafer-provided-by").on("change", function () {
            if ($(this).val() == 0)
            {
                $(".wafer_type_visibility").hide();
                $(".coatcheck").show();
                 $(".shipping_from").show();
                $(".shipping_to").show();
            } else
            {
                $(".coatcheck").hide();
                $(".wafer_type_visibility").show();
                 $(".shipping_from").hide();
                $(".shipping_to").show();
            }
        });
        
        $('.assignlot').on('click', function () {
            $(this).next().show();
            $(this).hide();
        });
        
        $('.assigninglot').on('change', function () {
            var orderlotid = $(this).attr("data-attr");
            var assignid = $(this).val();
            var current = $(this);
            $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/assignlot/" + orderlotid,
                    data: {assignid: assignid},
                    success: function (data) {
                        //alert('Assigned Lotid successfully!!');
                        swal({
                            text: "Assigned Lotid successfully!",
                            icon: "success",
                        });
                        current.parent().prev().show();
                        current.parent().prev().html('<i class="fa fa-check"></i>'+assignid);
                        current.parent().hide();
                    }
                });
        });

    });

    $(document).on("click",".select_image",function(){
       $(".get_image").trigger("click");
    
    });

    $(document).on("change",".get_image",function(){
        
        var image = $("#get_image")[0].files[0];
       if (image != null && typeof image != 'undefined') {
        var size = parseFloat(image.size / 1024).toFixed(2);
        var image_name = image.name;
        var image_type = image.type.split("/");
        // alert(image.name);

        if (image_type[1] !== "jpg" && image_type[1] !== "jpeg" && image_type[1] !== "png") {
            
            //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG");
            swal({
                text: "Invalid Format. Allowed Format: JPG, JPEG, PNG",
                icon: "warning",
            });
            return false;
        }
        else if(size > 970 ){
            swal({
                text: "Invalid Image Size. Image size must be less than 1 MB",
                icon: "warning",
            });
            //alert("Invalid Image Size. Image size must be less than 1 MB");
            return false;
        }
        else {
            $(document).find(".image_name").html(image_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
            $(document).find(".select_image").html("Change");
            
        }
        readURL(this);
    }
    });

    $(document).on("click",".remove_image",function(){
         $(document).find(".image_name").html('');
        $(document).find(".select_image").html("Select file");
        $(document).find("input[type=file]").val('');
    });
    $(document).on("focusout",".note-input-box:input",function(e){       
        $main = $(this);
        $('.boxtext').show(500);
        $(this).prop("type", "hidden");
        $(this).siblings('.recipe-help-tip').show(500);
        $(this).closest('tr').find('.boxtext').attr('active','');
        $(this).closest('.addRecipes').find('.showDependentClass').show();
        $(this).closest('tr').find('.SuggestNote').show();
        setTimeout(function(){
           $main.closest('tr').find('.boxtext').prop('disabled', false);
        },500)
                
    });    
    
    $(document).on('change','.note-input-box:input',function(){
        
        $data = $(this).val();       
        $(this).closest('.addRecipes').find('.recipe-input-box').val('');
        $(this).closest('.addRecipes').find('.showDependentClass').text('');
        $(this).closest('.addRecipes').find('.showDependentClass').show();
        $(this).prop("type", "hidden");
        $(this).siblings('.recipe-help-tip').remove('');
        $text = $(this).closest('tr').find('.SuggestNote').text();
        $(this).closest('tr').find('.SuggestNote').show();
        $(this).closest('tr').find('.SuggestNote').text($data);
        $(this).closest('tr').find('.tool-cost').val(00);
        $(this).closest('tr').find('.tool_hex_id').html('');
        
    })
    $(document).on("click",".boxtext",function(){
        
        $main = $(this);
        $(this).hide(500);
        //$(this).prop('disabled', true);
        $data = $(this).closest('td').find('.note-input-box').val();       
        $(this).siblings('.recipe-help-tip').hide(500);
        if($data == 0){
            $data = '';
        }
        var active = $(this).attr('active');
        $(".common_parameter_process").val("");
        $recipe = $(this).find(".recipe-input-box:input").val();
        $lot =  $(this).closest('.lotTableContainer').find('.lotNumber').text();
        $row = $(this).parents('tr').index() + 1;
        
        $("#userNote").val('');
        //console.log($(this).parents('tr').index());
        if(active){
            $(this).attr('active','');
            //$(this).closest('.addRecipes').find('.desc').remove();
            $(this).closest('td').find('.note-input-box').prop("type", "hidden");
            //$(this).closest('.addRecipes').find('.recipe-input-box').val('');
            //$(this).closest('.addRecipes').find('.note-input-box').val('');
            //$(this).closest('.addRecipes').find('.showDependentClass').val('');           
        }else{  
            //console.log('hey');
            //$(this).closest('.addRecipes').find('.recipe-input-box').val('');
            //$(this).closest('.addRecipes').find('.note-input-box').val('');
            
            setTimeout(function(){ 
                $main.closest('.addRecipes').find('.showDependentClass').hide();
                $main.attr('active','active');
                $("#password").prop("type", "text");
                $main.closest('td').find('.note-input-box').prop("type", "text");
                $main.closest('td').find('.note-input-box').val($data);
                $main.closest('td').find('.SuggestNote').hide();
                $main.closest('td').find('.note-input-box').focus();
            },500);
            
            
            //$(this).closest('td').append('<input type="text" class="form-control desc" name="wafer" size="1"/>');
        }       
    });
</script>
<?= $this->element('view_splits') ?>
<?= $this->element('view_splits_lot_wise') ?>
<?= $this->element('Modal/add_recipe') ?>
<?= $this->element('Modal/add_recipe_options') ?>
<?= $this->element('Modal/add_recipe_by_des') ?>
