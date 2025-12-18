<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */
use Cake\Core\Configure;
$discount_included_site_id = Configure::read('discount_included_site_id');
        $discountSiteValue = Configure::read('discount_site_value');
        $tiaSite = Configure::read('tia_site_id');
        $markupSite = Configure::read('markup_site_id');
        $markupSiteValue = Configure::read('markup_site_value');
        $discount_included_site_value = Configure::read('discount_site_value');
        $discountWaferCount = Configure::read('discount_wafer_count');
        $access = Configure::read('export_menu_access');
        $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
        $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
        $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
?>
 
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                <h5><?= $this->Custom->getLangSettings('IMPORT_HISTORY',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="text-right" style="height:40px;">
                        <a href="javascript:void(0)" id="history_submit" style="display:none;" onclick="validateForm()" class="btn btn-primary"><?= $this->Custom->getLangSettings('ROLLBACK_TO_PREVIOUS',$langarray) ?></a>
                    </div>
                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'dataRollbackForm']) ?>
                    <div class="table-responsive">
                         
                        <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                            <thead>
                            <tr> <?php if($template_val != 1) { ?>
                                <th scope="col" data-sort-ignore="true"><input class="allCheck" type="checkbox" onchange="check_uncheck_checkbox(this.checked)"></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_OWNER',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_DATE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_PROCESSING_COMPLETED_DATE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SHIPPED_DATE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>
                                    <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TIME_AT_STATUS',$langarray) ?></th> -->
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('PROJECT_NUMBER',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_APPROVER_MANAGER',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_PHONE_NUMBER',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_SHIPPING_TO',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_IS_CHARGEABLE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID',$langarray) ?></th>
                                    <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray).' / '.$this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_LOT_TEXT',$langarray) ?></th> -->
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('AVAILABLE_NEW_VERSION_FIELD',$langarray) ?></th>   

                                    <?php } 
                                    else { ?>
                                    <th scope="col" data-sort-ignore="true"><input class="allCheck" type="checkbox" onchange="check_uncheck_checkbox(this.checked)"></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('PROJECT_NUMBER',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT',$langarray) ?></th>
                                    <th scope="col">Company</th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_ORDER_FOR',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_APPROVER_MANAGER',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_PHONE_NUMBER',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SHIPPED_DATE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_SHIPPING_TO',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_IS_CHARGEABLE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_IDT_NUMBER',$langarray) ?></th>
                                    <th scope="col">Lot Number</th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>
                                    <th scope="col"> TTCA Wafer Cost(USD)</th>
                                    <th scope="col">TTCA Process Cost(USD)</th>
                                    <th scope="col">TTCA Markup Cost(USD)</th>
                                    <th scope="col">TTCA Total Cost(USD)</th>
                                    <th scope="col">CRD Wafer Cost(YEN)</th>
                                    <th scope="col">CRD Process Cost(YEN)</th>
                                    <th scope="col">CRD Markup Cost(YEN)</th>
                                    <th scope="col">CRD Total Cost(YEN)</th>
                                    <th scope="col">TIA Wafer Cost(YEN)</th>
                                    <th scope="col">TIA Process Cost(YEN)</th>
                                    <th scope="col">TIA Management Cost(YEN)</th>
                                    <th scope="col">TIA Total Cost(YEN)</th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('AVAILABLE_NEW_VERSION_FIELD',$langarray) ?></th>    
                                    <?php }
                                    ?>                           
                            </tr>
                        </thead>
                        <tbody>
         <?php   
         
         
         if($history_data ){
             $i=0;
          foreach ($history_data as $orders): 
        
          ?>
           
            <tr <?= ($orders->new_records>0)?'class="newversion"':'' ?>>
                <?php if($template_val == 1) {
                    
                    
                    //    print_r($orders); exit;

                        /** BOC cost work */
                //$discount = (in_array( $rows['site_id'], $discount_included_site_id) &&   $rows['wafer_count'] >= $discountWaferCount ) ? "yes":"no";

                if( $orders->wafer_provided_by == 0){
                    $wafer_cost = "";
                    $total_wafer_cost = 0;
                    $markup_wafer_cost = 0;
                }else{
                   $wafer_cost =   $orders->wafer_cost;
                   $total_wafer_cost =  $orders->wafer_cost* $orders->wafer_count;
                   $markup_wafer_cost = ($total_wafer_cost * $markupSiteValue[ $orders->site_id])/100;
                   $markup_wafer_cost = number_format($markup_wafer_cost,2,".","");
                }
               // print_r($orders->wafer_cost); exit;
                $final = array(); $pre_cost = 0;
                $lot_number = count($orders->order_lot_detail_history);
                foreach( $orders->order_detail_history as $orderdetail){
                    //print_r($orderdetail); exit;
                    $markupValue = $markupSiteValue[$orderdetail->Recipes->site_id];
                    $pre_cost =  $final[$orderdetail->Recipes->site_id]['totalProcesCost']??0;
                    if(in_array($orderdetail->Recipes->site_id,$wafer_cost_not_included_site_id)){
                        $pre_markup = $final[$orderdetail->Recipes->site_id]['mark_up']??0;
                    }else{
                        $pre_markup = $final[$orderdetail->Recipes->site_id]['mark_up']??$markup_wafer_cost;
                    }
                    /** commented as all tia recipes will get discount */
                    //if( $orderdetail->enabled_slots >= $discountWaferCount && in_array($orders->site_id,$discount_included_site_id) && array_key_exists($orderdetail->Recipes->site_id, $wafer_count_discount_case)){
                    if( $orderdetail->enabled_slots >= $discountWaferCount && array_key_exists($orderdetail->Recipes->site_id, $wafer_count_discount_case)){
                        //$final[$orderdetail->Recipes->site_id]['totalProcesCost'] = ($pre_cost+($wafer_count_discount_case[$orderdetail->Recipes->site_id] * $orderdetail->tool_cost));            
                        $final[$orderdetail->Recipes->site_id]['totalProcesCost'] = $pre_cost+(($wafer_count_discount_case[$orderdetail->Recipes->site_id] * $orderdetail->tool_cost) * $discountSiteValue[$orderdetail->Recipes->site_id]/100);
                    } 
                    else{
                         $final[$orderdetail->Recipes->site_id]['totalProcesCost'] = ($pre_cost+$orderdetail->total_slots_cost);
                    }
                   // $final[$orderdetail->Recipes->site_id]['currency_symbol'] = $orderdetail->currency_symbol;

                    if (in_array($orderdetail->Recipes->site_id, $markupSite)) {
                        if(in_array($orderdetail->Recipes->site_id,$wafer_cost_not_included_site_id)){
                            /** commented as all tia recipes will get discount */
                            //if($orderdetail->enabled_slots >= $discountWaferCount && in_array($orders->site_id,$discount_included_site_id) && array_key_exists($orderdetail->Recipes->site_id, $wafer_count_discount_case)){ 
                            if($orderdetail->enabled_slots >= $discountWaferCount && array_key_exists($orderdetail->Recipes->site_id, $wafer_count_discount_case)){                                                      
                            $final[$orderdetail->Recipes->site_id]['mark_up'] = $pre_markup+(((($wafer_count_discount_case[$orderdetail->Recipes->site_id] * $orderdetail->tool_cost) * $discountSiteValue[$orderdetail->Recipes->site_id]/100) * $markupValue)/100); 
                            }
                            else{
                                 $final[$orderdetail->Recipes->site_id]['mark_up'] = $pre_markup+(($orderdetail->total_slots_cost * $markupValue)/100);
                            }
                            //$final[$orderdetail->Recipes->site_id']]['mark_up'] = (intval($pre_markup+(($orderdetail->total_slots_cost'] * 5)/100)));
                            
                        }else{
                            /** commented as all tia recipes will get discount */
                            //if($orderdetail->enabled_slots >= $discountWaferCount && in_array($orders->site_id,$discount_included_site_id) && array_key_exists($orderdetail->Recipes->site_id, $wafer_count_discount_case)){
                            if($orderdetail->enabled_slots >= $discountWaferCount && array_key_exists($orderdetail->Recipes->site_id, $wafer_count_discount_case)){
                            $result = ($pre_markup+(((($wafer_count_discount_case[$orderdetail->Recipes->site_id] * $orderdetail->tool_cost) * $discountSiteValue[$orderdetail->Recipes->site_id]/100) * $markupValue)/100));
                             }
                             else{
                            $result = ($pre_markup+(($orderdetail->total_slots_cost * $markupValue)/100));
                            }
                            //$result = number_format($result,2);
//                                                    if(is_float($result)){
//                                                        $result = number_format($result,2);
//                                                    }
                            $final[$orderdetail->Recipes->site_id]['mark_up'] = $result;
                        }
                    }else{
                        $final[$orderdetail->Recipes->site_id]['mark_up'] = 0;
                    }
                   
                    $final[$orderdetail->Recipes->site_id]['tool_cost'] = $orderdetail->tool_cost;
                    $final[$orderdetail->Recipes->site_id]['currency_symbol'] = $orderdetail->currency_symbol;
                }

                $i = 1; $total_process_cost = array(); $total_markup = array(); $total_cost = array();
                foreach ($final as  $k => $value) {
                   // print_r($value); exit;
                    if($i != 1){ 
                        //$total_process_cost .=  ", ";  
                    } 
                        $currency_symbol[$k] = $value['currency_symbol'];
                        $total_process_cost[$k] = $value['totalProcesCost'];
                        $total_cost[$k] = $value['totalProcesCost'];
                    // if(in_array($k,$discount_included_site_id) && $discount == "yes"){
                    //     $total_cost[$k] = (($total_cost[$k] * $discount_included_site_value[$k] )/100);
                    //     $value['totalProcesCost'] =  $total_cost[$k];
                    //     $value['mark_up'] = (($total_cost[$k] * $markupSiteValue[$k]) /100);
                    // }
                    if($value['mark_up'] > 0){
                        if($i != 1){
                            //$total_markup .=  ", "; 
                        }
                        if(!in_array($k,$wafer_cost_not_included_site_id)){
                            $total_markup[$k] = $value['mark_up'];
                            //$total_process_cost[$k] = $value['currency_symbol'].number_format($value['totalProcesCost'],2);
                        }else{
                            $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (int)$value['mark_up'];
                          //$total_markup[$k] = round($value['mark_up']);
                        }
                        //$total_markup[$k] = $value['currency_symbol'].$value['mark_up'];
                        if(isset($total_cost[$k])){
                            $total_cost[$k] = in_array($k,$tiaSite) ? ((int)$total_cost[$k] + (int)$value['mark_up']) : ($total_cost[$k] + $value['mark_up']); 
                           // $total_cost[$k] = $total_cost[$k] + $value['mark_up'];
                        }else{
                            $total_cost[$k] = $total_markup[$k];
                        }
                    }
                    if(!in_array($k,$wafer_cost_not_included_site_id)){
                        $total_cost[$k] += $total_wafer_cost;
                        $total_process_cost[$k] = $value['totalProcesCost'];
                    }else{
                        $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
                        //$total_process_cost[$k] = $value['totalProcesCost'];
                    }
                    $i++;
                }
//                echo "-------------<br>";
//                pr($final);
//                pr($total_process_cost);
//                echo $total_wafer_cost.'<br>';
//                echo "-------------<br>";   
                //die();
//                    if(isset($total_process_cost[1])){
//                        //$total_process_cost
//                    }
                //echo $total_markup;

                $totalcost = ( $orders->wafer_cost *  $orders->wafer_count);

                /** EOC cost work */ ?> 
                <td><input type="checkbox" name="idds[]" onchange="manage_main_checkbox()" class="historyCheckbox  <?= ($orders->new_records>0)?'newversioncheck':'' ?>" value="<?= h($orders->id) ?>"></td>
                <td><?= h($orders->Sites->site_name) ?></td>
                <td><?= h($orders->program) ?></td>
                <td><?= h($orders->request_id) ?></td>
                <td><?= h($orders->project_number) ?></td>
                <td><?= h($orders->dept_code) ?></td>
                <td><?= h($orders->project) ?></td>
                <td><?= h($allcompanies[$orders->user->business_unit]) ?></td>
                <td><?= h(($orders->BU) ? $orders->Bu->name : "None") ?></td>

                <td><?= h($orders->user->first_name. ' '.$orders->user->last_name) ?></td>
                <td><?= h($orders->engineer->first_name. ' '.$orders->engineer->last_name) ?></td>
                <td><?= h(($orders->user->approver_manager) == 0 ? '' : $allUsers[$orders->user->approver_manager]) ?></td>
                <td><?= h($orders->user->phone) ?></td>
                <td><?= h(($orders->expidite_flag== 0 ) ? "No" : "YES") ?></td>
                <td><?= h($orders->confidential_level) ?></td>
                <td><?= h($orders->desired_date) ?></td>
                <td><?= h($orders->committed_delivery_date) ?></td>
                <td><?= h($orders->shipped_date) ?></td>
                <td><?= h(($orders->internal_priority == 0) ? "Normal" : ($orders->internal_priority= 1 ? "Medium" : "High")) ?></td>
                <td><?= h($orders->shipping_to) ?></td>
                <td><?= h(($orders->wafer_provided_by== 0) ? "Customer" : "TTCA Albany") ?></td>
                <td><?= h($orders->coming_from) ?></td>
                <td><?= h($orders->coat_check) ?></td>
                <td><?= h($orders->wafer_type) ?></td>
                <td><?= h(($orders->order_chargeable == 0) ? "No" : "Yes") ?></td>
                <td><?= h($orders->lot_id) ?></td>
                <td><?= h($orders->itd_number) ?></td>
                <td><?= h($lot_number) ?></td>
                <td><?= h($orders->wafer_count) ?></td>
                <td><?= h(ucwords(str_replace("_", " ", $orders->status))) ?></td>
                <td><?= ($total_wafer_cost) ?  $this->Custom->getSiteCurrencySymbol(1).' '.$total_wafer_cost :  $this->Custom->getSiteCurrencySymbol(1).' 0'; ?></td>
                <td><?= (isset($total_process_cost[1]) ?  $this->Custom->getSiteCurrencySymbol(1).' '.$total_process_cost[1] :  $this->Custom->getSiteCurrencySymbol(1).' 0'); ?></td>
                <td><?= (isset($total_markup[1]) ?  $this->Custom->getSiteCurrencySymbol(1).' '.$total_markup[1] :  $this->Custom->getSiteCurrencySymbol(1).' 0'); ?></td>
                <td><?= (isset($total_cost[1]) ?  $this->Custom->getSiteCurrencySymbol(1).' '.$total_cost[1] :  $this->Custom->getSiteCurrencySymbol(1).' 0'); ?></td>
                <td><?= $this->Custom->getSiteCurrencySymbol(2).'0'; ?></td>
                <td><?= (isset($total_process_cost[2]) ?  $this->Custom->getSiteCurrencySymbol(2).$total_process_cost[2] :  $this->Custom->getSiteCurrencySymbol(2).'0'); ?></td>
                <td><?= (isset($total_markup[2]) ?  $this->Custom->getSiteCurrencySymbol(2).$total_markup[2] :  $this->Custom->getSiteCurrencySymbol(2).'0'); ?></td>
                <td><?= (isset($total_cost[2]) ?  $this->Custom->getSiteCurrencySymbol(2).$total_cost[2] :  $this->Custom->getSiteCurrencySymbol(2).'0'); ?></td>
                <td><?= $this->Custom->getSiteCurrencySymbol(2).'0'; ?></td>
                <td><?= (isset($total_process_cost[4]) ?  $this->Custom->getSiteCurrencySymbol(4).$total_process_cost[4] :  $this->Custom->getSiteCurrencySymbol(4).'0'); ?></td>
                <td><?= (isset($total_markup[4]) ? $this->Custom->getSiteCurrencySymbol(4).$total_markup[4] : $this->Custom->getSiteCurrencySymbol(4).'0'); ?></td>
                <td><?= (isset($total_cost[4]) ?  $this->Custom->getSiteCurrencySymbol(4).$total_cost[4] :  $this->Custom->getSiteCurrencySymbol(4).'0'); ?></td>   
               <td><?= ($orders->new_records>0)?$orders->new_records.' latest version(s)':'-' ?></td> 
                
                <?php } else { ?> 
                    <td><input type="checkbox" name="idds[]" onchange="manage_main_checkbox()" class="historyCheckbox  <?= ($orders->new_records>0)?'newversioncheck':'' ?>" value="<?= h($orders->id) ?>"></td>
                <td><?= h($orders->Sites->site_name) ?></td>
                <td><?= h($orders->request_id) ?></td>
                <td><?= h($orders->program) ?></td>
                <td><?= h($orders->user->first_name. ' '.$orders->user->last_name) ?></td>
                <td><?= h($orders->engineer->first_name. ' '.$orders->engineer->last_name) ?></td>
                <td><?= h($orders->created) ?></td>
                <td><?= h($orders->processing_complete_date) ?></td>
                <td><?= h($orders->shipped_date) ?></td>
                <td><?= h($orders->wafer_count) ?></td>
                <td><?= h(ucwords(str_replace("_", " ", $orders->status)))  ?></td>
                <td><?= h($orders->project_number) ?></td>
                <td><?= h($orders->dept_code) ?></td>
                <td><?= h($orders->project) ?></td>
                <td><?= h(($orders->BU) ? $orders->Bu->name : "None") ?></td>
                <td><?= h(($orders->user->approver_manager) == 0 ? '' : $allUsers[$orders->user->approver_manager]) ?></td>
                <td><?= h($orders->user->phone) ?></td>
                <td><?= h(($orders->expidite_flag== 0 ) ? "No" : "YES") ?></td>
                <td><?= h($orders->confidential_level) ?></td>
                <td><?= h($orders->desired_date) ?></td>
                <td><?= h($orders->committed_delivery_date) ?></td>
                <td><?= h(($orders->internal_priority == 0) ? "Normal" : ($orders->internal_priority == 1 ? "Medium" : "High")) ?></td>
                <td><?= h($orders->shipping_to) ?></td>
                <td><?= h(($orders->wafer_provided_by== 0) ? "Customer" : "TTCA Albany") ?></td>
                <td><?= h($orders->coming_from) ?></td>
                <td><?= h($orders->coat_check) ?></td>
                <td><?= h($orders->wafer_type) ?></td>
                <td><?= h(($orders->order_chargeable == 0) ? "No" : "Yes") ?></td>
                <td><?= h($orders->lot_id) ?></td>
                <td><?= ($orders->new_records>0)?$orders->new_records.' latest version(s)':'-' ?></td>
                <?php } ?>              
            </tr>
            <?php $i++; 
            endforeach; }else{?><tr><td colspan="4">No record found</td></tr><?php } ?>
                        </tbody>
                       <tfoot>
                        <tr>
                            <td colspan="12">
                                <ul class="pagination pull-right"></ul>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function check_uncheck_checkbox(isChecked) {
	if(isChecked) {
		$('.historyCheckbox').prop('checked',true);
        $('#history_submit').css('display','inline-block');
	} else {
		$('.historyCheckbox').prop('checked',false);
        $('#history_submit').css('display','none');
	}
}

function manage_main_checkbox(){
    var totCheckbox = $('.historyCheckbox').length;
    var Totalchecked = $('.historyCheckbox').filter(':checked').length;
    $('#history_submit').css('display','none');
    if(Totalchecked>0){              
        $('#history_submit').css('display','inline-block');
    }
    if(totCheckbox==Totalchecked){
        $('.allCheck').prop('checked',true);
    }else{
        $('.allCheck').prop('checked',false);
    }

     
    
}

function validateForm(){
    var Totalchecked = $('.newversioncheck').filter(':checked').length;
    
    // if(Totalchecked>0){
    //     proceed_rollback('Some of selected records have newer verison of data. These will also be rolled back into previous version. Please click OK to proceed or cancel to verify the data.'); 
    //     $('.newversioncheck').filter(':checked').parents('tr').css('background','#ffcccb');
    // }else{
    //     proceed_rollback('Are you sure you want to rollback selected data?');        
    // }
    proceed_rollback('Are you sure you want to rollback selected data?');
}

function proceed_rollback(msg){
    swal({
                text: msg,
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $('#dataRollbackForm').submit(); 
                } 
            });
}
</script>
 

