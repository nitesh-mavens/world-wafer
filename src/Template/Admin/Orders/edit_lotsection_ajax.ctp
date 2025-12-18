<?php 

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
$billback_order_type = Configure::read('billback_order_type');
$billback_display = (in_array($order->project_code_required_as_per_busunit,$billback_order_type)) ? "block" : "none";
$billback_checkbox = (in_array($order->order_type,$billback_order_type)) ? "" : "checked";
$imec_setting = Configure::read('IMAC_SETTINGS');
?>


<!-- <?= $this->Form->create($order, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'create-order-step-form-two','validate' => 'update']) ?> -->

<div id="order-placement">
                        <div class="order-scroll">
                            <div class="order-fixblock" id="orderGraphicsContainerDiv">
                            <input type="hidden" name="site_id" class="siteactualvallot" value="">
                            <?php //echo count($lot_count); exit; 
                                if(count($lot_count) === 0) {
                                    echo $this->element('add_lot_html') ;
                                } else{

                                    echo $this->element('edit_lot_html');
                                }
                            ?>   
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-2"> <button type="button" id="reset_euv_time" class="reset_euv_time btn btn-primary btn-md pull-left"> Reset EUV Time</button>  </div>

                        <div class="col-sm-10 text-right">
                            <span class="orderstatusconfir" style="display:none"><?= $confirmation?></span>
                            <?php 
                                echo $this->Html->link($this->Custom->getLangSettings('EDIT_ORDER_CANCEL_BUTTON', $langarray),array('controller' => 'orders', 'action' => 'index','?' => $refer_url), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_ORDER_CANCEL_BUTTON', $helptextlangarray)));
                                //echo 'ssssssssss'. $user_main_role_id;
                                if (in_array($user_main_role_id, Configure::read('order_customer_hold_option')))
                                {
                                    if($view_only != 2){
                                    if ($order['status'] == 'customer_hold') {
                                        echo $this->Form->button($this->Custom->getLangSettings('UPDATE_ORDER_BUTTON', $langarray), ['class' => 'btn btn-warning send_order', 'onclick' => 'saveorderssteptwo()', 'type' => 'button', 'name' => 'send_order', 'value' => 'send_order','disabled' => 'disabled',$this->Custom->getLangSettings('UPDATE_ORDER_BUTTON', $helptextlangarray)]);

                                        //echo $this->Html->link(__($this->Custom->getLangSettings('ROLLBACK_ORDER_BUTTON', $langarray)), ['action' => 'rollback_history_to_status', $order['id'], $recentOrderhistory], ['escape' => false, 'class' => 'btn btn-warning']);

                                       
                                    }else{

                                        echo $this->Form->button($this->Custom->getLangSettings('UPDATE_ORDER_BUTTON', $langarray), ['class' => 'btn btn-warning send_order', 'onclick' => 'saveorderssteptwo()', 'type' => 'button', 'name' => 'send_order', 'value' => 'send_order', 'title' => $this->Custom->getLangSettings('UPDATE_ORDER_BUTTON', $helptextlangarray)]);

                                    }
                                    }

                                }
                                else {
                                if(in_array($order->status,$request_status)) {
                                    if($approver_manager == $current_user['id'] && in_array($order->order_type,$billback_order_type) && $order['status'] == 'pending_manager_approval'){
                                        if($statusIndexCurrent <=1){
                                            //echo $this->Form->button($this->Custom->getLangSettings('ORDER_BUTTON_UPDATE_ORDER', $langarray), ['class' => 'btn btn-warning send_order', 'name' => 'send_order', 'value' => 'send_order']); 
                                        }
                                    }else{
                                        if(($this->request->params['pass'][1]??"") != 'requester'){    
                                            // below check added as accountant and internal reg. can only update order of his own
                                            //if($order['created_by'] != $current_user['id'] && ($user_main_role_id == 3 || $user_main_role_id == 4))  { 
                                            if($order['created_by'] != $current_user['id'] && $user_main_role_id == 3)  { 
                                               $btnDisabled = 'disabled';
                                            } else {
                                            $btnDisabled = '';
                                            } 
                                            if($view_only != 2){  
                                            echo $this->Form->button($this->Custom->getLangSettings('UPDATE_ORDER_BUTTON', $langarray), ['class' => 'btn btn-warning send_order', 'onclick'=>'saveorderssteptwo()', 'type'=>'button', 'disabled' => $btnDisabled, 'name' => 'send_order', 'value' => 'send_order','title' =>  $this->Custom->getLangSettings('UPDATE_ORDER_BUTTON', $helptextlangarray)]);  
                                            }
                                        }
                                    }
                                    
                                } else { echo $this->Form->button("You can't change anything because order is under process", ['class' => 'btn btn-warning grey', 'disabled' => 'disabled', 'name' => 'under_process', 'value' => 'under_process']); 
                           } }?>
                            <?php //if($order->status == 'draft_order') { echo $this->Form->button($this->Custom->getLangSettings('ORDER_BUTTON_SAVE_PROGRESS', $langarray), ['class' => 'btn btn-primary', 'name' => 'save_progress', 'value' => 'save_progress']);  } ?>
                            
                        </div>
                        <div class="col-sm-12 text-right">
                            <div class="row">
                            <?php
                            $tiaSite = Configure::read('tia_site_id');
                            $markupSite = Configure::read('markup_site_id');$markupSiteValue = Configure::read('markup_site_value');$new_markup_site_value = Configure::read('new_markup_site_value');
                            $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
                            $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
                            $round_down_cost_included_site_id = Configure::read('round_down_cost_included_site_id');
                            $discount_included_site_id = Configure::read('discount_included_site_id');
                            $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
                            $wafer_cost_not_included_site_id_string = implode(",",$wafer_cost_not_included_site_id);
                            $round_up_cost_included_site_id_string = implode(",",$round_up_cost_included_site_id);
                            $round_down_cost_included_site_id_string = implode(",",$round_down_cost_included_site_id);
                            
                            $markupSiteValueString = json_encode($markupSiteValue);
                            $wafer_count_discount_case = json_encode($wafer_count_discount_case);
                            $discountWaferCount = Configure::read('discount_wafer_count');
                            $discountSiteValue = Configure::read('discount_site_value');
                            $discountSiteValueString = json_encode($discountSiteValue);
                            $discount_included_site_id_string = implode(",",$discount_included_site_id);
                            $tia_site_id_string = implode(",",$tiaSite);
                            $new_markup_site_id = Configure::read('new_markup_site_id');                                                
                            $newmarkupSiteString = implode(",",$new_markup_site_id);                                             

                        //    echo $markupSiteValueString; die();
                            $markupSiteString = implode(",",$markupSite);
                            $countable_mark_up_cost = 0;
                            $tia_markup_desc = 0;
                            $desc_sign = "";
                            $waferCost = 0;
                            //pr($site_processingcost);
                            ?> <div class = "row">
                            </div> <?php
                            if(!empty($site_processingcost)){
                                foreach($site_processingcost as $cost){
                                    if(isset($cost['processingcost'])){
                                        if(in_array($cost['site_id'],$markupSite)){
                                            $countable_mark_up_cost += $cost['processingcost'];
                                        }
                                        if(in_array($cost['site_id'],$tiaSite)) {
                                            $tia_markup_desc = 1;
                                            $desc_sign = "*";
                                        }
                                        $markupLabel = in_array($cost['site_id'],$tiaSite) ? $this->Custom->getLangSettings('MANAGEMENT_COST', $langarray) : $this->Custom->getLangSettings('MARK_UP', $langarray);
                                        ?>
                                        <div class="col-sm-3 text-right pull-right dfdf processingsites <?= 'site'.$cost['site_id'].'class';?>">
                                            <div class="orderWaferCost" style = "display:<?=($cost['site_id'] == $order->wafer_provided_by)?'block':'none'?>"><?php
                                            $waferCost = 0; 
                                                if ($order->wafer_type) {
                                                    echo $this->Custom->getLangSettings('ORDER_WAFER_COST_FIELD', $langarray) . ":". $this->Custom->getSiteCurrencySymbol($order->wafer_provided_by);
                                                    echo $waferCost = $order->wafer_count * $order->wafer_cost;
                                                }
                                                $mark_up = $order->wafer_processing_cost + $waferCost;
                                                $markup = ($mark_up * 5)/100; ?>
                                                <input type = "hidden" value = "<?= $waferCost?>" class = "waferCostVal">
                                                
                                            </div>
                                            <div style = "display:<?=($cost['site_id'] == $order->wafer_provided_by)?'block':'none'?>">
                                            <?php 
                                                // $new_markup_access = Configure::read('new_markup_access');                                                
                                                if(in_array($cost['site_id'],$new_markup_site_id)){
                                                    if(in_array($cost['site_id'],$tiaSite)){
                                                        $markupValue = $new_markup_site_value[$cost['site_id']];
                                                        echo $markupLabel." ". $markupValue."%".$desc_sign.": ";
                                                    
                                                    echo $cost['currency_symbol']; 
                                                    $newmanagmetcostforTia = ($waferCost * 5)/100; 
                                                ?>
                                                    <span id="newmanagmetcostforTia" class="<?= 'newsite'.$cost['site_id'].'markupcost';?>"><?= ($newmanagmetcostforTia) ? $newmanagmetcostforTia : 0;?></span>
                                                 <?php }
                                                } ?> 
                                                <!-- <input type="hidden" class="" value="<?php //echo $new_markup_access; ?>" id="new_markup_access"> -->
                                                
                                            </div>
                                            <div class="orderTotalCostClass">
                                            <?php
                                            $lot_turn_text = $thclass ='';
                                            if ($imec_setting == 0 && $cost['site_id'] == 3) {
                                                $thclass='th_imec';
                                                //$lot_turn_text = ' (Lot Turn: ' . $lot_turn_value . ' )';
                                                ?>
                                                <div class="th_imec"><?=$this->Custom->getLangSettings('WAFER_COUNT_LABEL', $langarray)?> ( <span class="wafer_counter"> </span> LT): € <span class=" th_imec wafer_counter_value"></span></div>
                                                <!-- <div class=""><?=$this->Custom->getLangSettings('WAFER_COST_LT', $langarray)?>: <span class="wafer_cost_lt"></span></div> -->
                                                <div class="th_imec euvtime_total_div"></div>
                                                <div class="th_imec euvtime_tem_div"></div>
                                                <?php
                                                    $total_lt = ' (<span class="totalcost_wf"> </span> LT )';
                                                } ?>

                                                <div class="processingsites <?= 'site'.$cost['site_id'].'class ' . $thclass;?>">
                                                <?= $cost['site_name'].' '.$this->Custom->getLangSettings('ORDERS_LABEL_PROCESSING_COST', $langarray). $total_lt.": ".$cost['currency_symbol'];?>
                                                <span id="<?= 'site'.$cost['site_id'];?>" class= "<?= 'site'.$cost['site_id'].'process';?>">
                                                <?= ($cost['processingcost']) ? $cost['processingcost'] : 0;?></span></div>
                                                 <?php if ($imec_setting == 0 && $cost['site_id'] == 3) { ?>
                                                        <div class="th_imec imec_total"> </div>

                                                <?php } ?>


                                                <?php
                                                    if(in_array($cost['site_id'],$markupSite)){
                                                        $countable_mark_up_cost += $cost['processingcost']; 
                                                        $new_mark_up = $cost['processingcost'] + $waferCost;
                                                        $markupValue = $markupSiteValue[$cost['site_id']];
                                                  ////  if($cost){
                                                      //  $new_mark_up = ($new_mark_up * $m///arkupValue)/100;
                                                    //} else
                                                      //  {    
                                                        $new_mark_up = ($new_mark_up * $markupValue)/100;
                                                    //}
                                                        //echo $new_mark_up;
                                                        ?>
                                                        <div class="orderTotalCostClass">
                                                                                                            
                                                        <?php echo $markupLabel." ". $markupValue."%".$desc_sign.": "; ?>
                                                        <?php /* } */
                                                         if(in_array($cost['site_id'],$tiaSite) && in_array($user_main_role_id, Configure::read('tia_custom_mark_up'))){ 
                                                           //echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Update Management Cost"></i>'), ['action' => ''], ['escape' => false,'class' => 'update_tia_cost', 'data-id' => $order->id]);
                                                        } ?>
                                                        <?php //if(!in_array($cost['site_id'],$tiaSite) || (in_array($cost['site_id'],$tiaSite) && !in_array($user_main_role_id, Configure::read('tia_custom_mark_up')))){ ?>
                                                        <?php echo $cost['currency_symbol']; ?><span id="orderMarkupCost_old" class="<?= 'site'.$cost['site_id'].'markupcost';?>"><?= ($new_mark_up) ? $new_mark_up : 0;?></span>
                                                        <?php /* } */
                                                         if(in_array($cost['site_id'],$tiaSite) || (in_array($cost['site_id'],$tiaSite) && in_array($user_main_role_id, Configure::read('tia_custom_mark_up')))){ ?> 

                                                         <!-- <span id="updated_cost">Updated Management Cost :<?php echo $cost['currency_symbol']; ?>
                                                         <input type = "number" class="" value="<?php echo ($order->tia_markup_cost)?$order->tia_markup_cost:0; ?>" id="tia_markup"></span> -->
                                                         <input type = "hidden" class="" value="<?php echo ($order->tia_markup_cost)?$order->tia_markup_cost:0; ?>" id="tia_markup">
                                                        <span style = "display:none" class="<?= 'site'.$cost['site_id'].'markupcost1';?>"></span>
                                                        <span style = "display:none" class="<?= 'site'.$cost['site_id'].'markupcost_old';?>"></span>
                                                        <input type = "hidden" class="page_ready" value = "" >
                                                        
                                                        <?php } ?>
                                                        </div>
                                                        <div class = "overallCost" style = "display:none">
                                                        <?= $cost['site_name'].' '.'Total Cost'. ": ".$cost['currency_symbol'];?><span id="<?= 'site'.$cost['site_id'].'overallCost';?>"></span>
                                                        </div>
                                                    <?php }
                                                ?>
                                                
                                            </div>
                                            <?php if ($tia_markup_desc == 1) {
                                            ?>  <div class="col-sm-12">
                                            <?php echo "<p class='suggestednote'>* TIA amount not rounded up </p>"; ?> </div> 
                                            <?php } ?>
                                        </div>
                                        <?php
                                    }else{
                                    ?>
                                        <div style="display:none" class="col-sm-3 ddddd text-right pull-right processingsites <?= 'site'.$cost['site_id'].'class';?>">

                                        <?php
                                            $lot_turn_text = $thclass = '';
                                            if ($imec_setting == 0 && $cost['site_id'] == 3) {
                                                $thclass = 'th_imec';
                                                //$lot_turn_text = ' (Lot Turn: ' . $lot_turn_value . ' )';
                                                ?>
                                                <div class="th_imec"><?=$this->Custom->getLangSettings('WAFER_COUNT_LABEL', $langarray)?> ( <span class="th_imec wafer_counter"> </span> LT): € <span class="th_imec  wafer_counter_value">0</span></div>
                                                <!-- <div class=""><?=$this->Custom->getLangSettings('WAFER_COST_LT', $langarray)?>: <span class="wafer_cost_lt"></span></div> -->
                                                <div class="th_imec euvtime_total_div"></div>
                                                <div class="th_imec euvtime_tem_div"></div>
                                                <?php
                                                    $total_lt = ' (<span class="totalcost_wf"> </span> LT )';
                                                } ?>


                                            <div class="orderTotalCostClass">
                                                <div class="processingsites <?= 'site'.$cost['site_id'].'class ' . $thclass;?>"><?= $cost['site_name'].' '.$this->Custom->getLangSettings('ORDERS_LABEL_PROCESSING_COST', $langarray). ": ".$cost['currency_symbol'];?><span id="<?= 'site'.$cost['site_id'];?>"><?= (isset($cost['processingcost'])) ? $cost['processingcost'] : 0;?></span></div>
                                            </div>

                                            <?php if ($imec_setting == 0 && $cost['site_id'] == 3) { 
                                               
                                                ?>
                                                        <div class="th_imec imec_total"> </div>

                                                <?php } ?>

                                        </div>
                                    <?php
                                    }
                                }
                            }
                            $new_mark_up = $countable_mark_up_cost + $waferCost;
                            $new_mark_up = ($new_mark_up * 5)/100;
                            //die();  
                            ?>
                            <!--<div class="orderTotalCostClass"><?php echo $this->Custom->getLangSettings('ORDERS_LABEL_PROCESSING_COST', $langarray) . ": $"; ?><span id="orderProcessingCost"><?= ($order->wafer_processing_cost) ? $order->wafer_processing_cost : 0;?></span></div>-->        
                            <!--<div class="orderTotalCostClass"><?php echo $this->Custom->getLangSettings('MARK_UP', $langarray) . " 5%: $"; ?><span id="orderMarkupCost"><?= ($markup) ? $markup : 0;?></span></div>-->
                            <!--<div class="orderTotalCostClass"><?php echo $this->Custom->getLangSettings('ORDER_TOTAL_COST', $langarray) . ": $"; ?><span id="orderTotalCost"><?= $order->wafer_processing_cost + $waferCost + $markup;?></span></div>-->        
                            <div class="markupSiteArray" style="display:none"><?= $markupSiteString ?></div>
                            <div class="newmarkupSiteArray" style="display:none"><?= $newmarkupSiteString ?></div>
                            <div class="waferCostNotIncludeArray" style="display:none"><?= $wafer_cost_not_included_site_id_string ?></div>
                           </div>
                           <div class="roundUpCostIncludeArray" style="display:none"><?= $round_up_cost_included_site_id_string ?></div>
                           <div class="roundDownCostIncludeArray" style="display:none"><?= $round_down_cost_included_site_id_string ?></div>
                           <div class="markupSiteValueArray" style="display:none"><?=  $markupSiteValueString ?></div>
                           <div class="wafer_count_discount_case" style="display:none"><?=  $wafer_count_discount_case ?></div>
                           <div class="discountSiteValueArray" style="display:none"><?=  $discountSiteValueString ?></div>
                           <div class="discountWaferCountValue" style="display:none"><?=  $discountWaferCount ?></div>
                           <div class="discountIncludeArray" style="display:none"><?= $discount_included_site_id_string ?></div>
                           <div class="tiaSiteArray" style="display:none"><?= $tia_site_id_string ?></div>
                        </div>
                        <div class="col-sm-12 text-right"> 
                            <?php $suggest_recp = 0;
                           foreach($order_details as $details){
                                if($details['Recipes']['status'] == 3 && isset($details['Recipes']['status']))
                                {
                                    $suggest_recp = 1;
                                   
                                }
                            }
                            if($suggest_recp == 1)
                            {
                                 echo "<p class='suggestednote'>*Price does not include unconfirmed recipe requests</p>";
                            }
                            ?>
                        </div>
                    </div>
                    <?php 
                    $approveorder = 'order_approve';
                    if($checkpermission == 1){
                        $approveorder = 'statuspermit';
                    }
                    if($approver_manager == $current_user['id'] && $current_user['id'] != $order->created_by && in_array($order->order_type,$billback_order_type) && $order['status'] == 'pending_manager_approval' && ($this->request->params['pass'][1]??"") != 'requester'){ ?>
                        <div class="form-group">
                            <div class="col-sm-12 text-right">
                                <?php if($statusIndexCurrent < 4 && $order->status != 'denied_order'){
                                    echo $this->Html->link($this->Custom->getLangSettings('APPROVE_ORDER_BUTTON', $langarray), array(), array('id' => $approveorder, 'order_id' => $order->id ,'class' => 'btn btn-info btn-xm'));
                                }
                                if($order->status != 'denied_order'){
                                    echo " ";
                                    echo $this->Html->link($this->Custom->getLangSettings('DECLINE_ORDER_BUTTON', $langarray), array(), array('id' => 'order_decline','order_id' => $order->id , 'class' => 'btn btn-danger'));
                                } ?> 
                            </div>
                        </div>                    
                    <?php } 
                   /** Complete order button on shipped status - 09-07-2020*/
                /*   else {
                        if ($order['status'] == 'shipped' && $current_user['id'] == $order->created_by) { ?>
                                <div class="form-group">
                                <div class="col-sm-12 text-right">
                               <?php echo $this->Form->button($this->Custom->getLangSettings('COMPLETE_ORDER_BUTTON', $langarray), ['class' => 'btn btn-warning complete_order', 'name' => 'complete_order', 'value' => 'complete_order','title' =>  $this->Custom->getLangSettings('COMPLETE_ORDER_BUTTON', $helptextlangarray)]); ?>
                               </div>
                               </div>
                               <?php
                        } 
                    }  */ ?>
                     <!-- <?= $this->Form->end() ?> -->