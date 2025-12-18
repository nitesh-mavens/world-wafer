<?php 
//echo "<pre>"; print_r($site_processingcost); 
//echo "<pre>"; print_r($site_processingcost_history); 
use Cake\Core\Configure;

$tiaSite = Configure::read('tia_site_id');
$markupSite = Configure::read('markup_site_id');$markupSiteValue = Configure::read('markup_site_value');
$wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
$round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
$round_down_cost_included_site_id = Configure::read('round_down_cost_included_site_id');
$discount_included_site_id = Configure::read('discount_included_site_id');
$wafer_count_discount_case = Configure::read('wafer_count_discount_case');
$wafer_cost_not_included_site_id_string = implode(",",$wafer_cost_not_included_site_id);
$round_up_cost_included_site_id_string = implode(",",$round_up_cost_included_site_id);
$round_down_cost_included_site_id_string = implode(",",$round_down_cost_included_site_id);
$markupSiteValueString = json_encode($markupSiteValue);
//$wafer_count_discount_case = json_encode($wafer_count_discount_case);
$discountWaferCount = Configure::read('discount_wafer_count');
$discountSiteValue = Configure::read('discount_site_value');
$discountSiteValueString = json_encode($discountSiteValue);
$discount_included_site_id_string = implode(",",$discount_included_site_id);
$tia_site_id_string = implode(",",$tiaSite);
$markupSiteString = implode(",",$markupSite);
$countable_mark_up_cost = 0;
$tia_markup_desc = 0;
$desc_sign = "";
$subTotalCost = $subTotalCostHistory = 0;
//$waferCost = 0;


//$arr = $site_processingcost_history[$key]; 

/** BOC - cost data for history record */
    if($order_history['wafer_provided_by'] == 0){
        $wafer_cost_history = 0;
        $total_wafer_cost_history = 0;
        $markup_wafer_cost_history = 0;
    }else{
        $wafer_cost_history =  $order_history['wafer_cost'];
        $total_wafer_cost_history = $order_history['wafer_cost']*$order_history['wafer_count'];
        
        $markup_wafer_cost_history = ($total_wafer_cost_history * $markupSiteValue[$order_history['site_id']])/100;
        $markup_wafer_cost_history = number_format($markup_wafer_cost_history,2,".","");
    }
        $wafer_site_id_history = $order_history['wafer_provided_by'];
        $order_wafer_cost_history[$wafer_site_id_history] = $total_wafer_cost_history;
        $finalHistory = array(); $pre_cost_history = 0;

        
    if(!empty($site_processingcost_history)){
    // foreach($site_processingcost as $key=>$cost){
    foreach($site_processingcost_history as  $key=>$orderdetail){

            $pre_cost_history =  $finalHistory[$orderdetail['site_id']]['totalProcesCost']??0;
            if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                $pre_markup = $finalHistory[$orderdetail['site_id']]['mark_up']??0;
            }else{
                if($orderdetail['site_id'] == $wafer_site_id_history) {
                    $pre_markup = $finalHistory[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost_history;
                }
                else {
                    $pre_markup = $finalHistory[$orderdetail['site_id']]['mark_up']??0; 
                }
            }
            if(isset($orderdetail['enabled_slots'])) {
                /** commented as all tia recipes will get discount */
            if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order_history['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
            //if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                $finalHistory[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost_history+($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']));            
                $finalHistory[$orderdetail['site_id']]['totalProcesCost'] = $pre_cost_history+(($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100);
            } 
            else{
                $finalHistory[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost_history+$orderdetail['total_slots_cost']);
            }
            $finalHistory[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];
            if (in_array($orderdetail['site_id'], $markupSite)) {
                if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                    /** commented as all tia recipes will get discount */
                    if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order_history['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                    //if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $finalHistory[$orderdetail['site_id']]['mark_up'] = $pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100);
                    }else{
                        $finalHistory[$orderdetail['site_id']]['mark_up'] = $pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100);
                    }
                }else{
                    /** commented as all tia recipes will get discount */
                    if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order_history['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                    //if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $result = ($pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100));
                    }else{
                        $result = ($pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100));
                    }                            
                    
                    $finalHistory[$orderdetail['site_id']]['mark_up'] = $result;
                }
            }else{
                $finalHistory[$orderdetail['site_id']]['mark_up'] = 0;
            }
            $finalHistory[$orderdetail['site_id']]['tool_cost'] = $orderdetail['tool_cost'];
            $finalHistory[$orderdetail['site_id']]['site_name'] = $orderdetail['site_name'];
            $finalHistory[$orderdetail['site_id']]['markupLabel'] = (in_array($orderdetail['site_id'],$tiaSite)) ? "Management Cost": "Markup Cost";
            $finalHistory[$orderdetail['site_id']]['markupVal'] = $markupSiteValue[$orderdetail['site_id']];
        }
        }

        $j = 1; $total_process_cost_history = array(); $total_markup_history = array(); $total_cost_history = array();
        foreach ($finalHistory as  $k => $value) {
            $total_process_cost_history[$k] = $value['totalProcesCost'];
            $total_cost_history[$k] = $value['totalProcesCost'];
            
            if($value['mark_up'] > 0){
                if(!in_array($k,$wafer_cost_not_included_site_id)){
                    $total_markup_history[$k] =  (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id) ? (int)$value['mark_up']:$value['mark_up']);
                }else{
                    $total_markup_history[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (int)$value['mark_up'];
                }
                if(isset($total_cost_history[$k])){
                    $total_cost_history[$k] = in_array($k,$tiaSite) ? ((int)$total_cost_history[$k] + (int)$value['mark_up']) : ($total_cost_history[$k] + $value['mark_up']); 
                }else{
                    $total_cost_history[$k] = $total_markup_history[$k];
                }
            }
            if(!in_array($k,$wafer_cost_not_included_site_id)){
                if($k == $wafer_site_id_history) {
                $total_cost_history[$k] += $total_wafer_cost_history;
                }
                $total_process_cost_history[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
            }else{
                $total_process_cost_history[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
            }
            $j++;
        }
    } 

    /** EOC - cost data for history record */   


    /** BOC - cost data for current record */
    if($order['wafer_provided_by'] == 0){
        $wafer_cost = 0;
        $total_wafer_cost = 0;
        $markup_wafer_cost = 0;
    }else{
        $wafer_cost =  $order['wafer_cost'];
        $total_wafer_cost = $order['wafer_cost']*$order['wafer_count'];
        
        $markup_wafer_cost = ($total_wafer_cost * $markupSiteValue[$order['site_id']])/100;
        $markup_wafer_cost = number_format($markup_wafer_cost,2,".","");
    }
        $wafer_site_id = $order['wafer_provided_by'];
        $order_wafer_cost[$wafer_site_id] = $total_wafer_cost;
        $final = array(); $pre_cost = 0;

        
    if(!empty($site_processingcost)){
    // foreach($site_processingcost as $key=>$cost){
    foreach($site_processingcost as  $key=>$orderdetail){
            //$enabled_lots = isset($cost['enabled_lots']) ? $cost['enabled_lots'] : 0;
            $pre_cost =  $final[$orderdetail['site_id']]['totalProcesCost']??0;
            if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0;
            }else{
                if($orderdetail['site_id'] == $wafer_site_id) {
                    $pre_markup = $final[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost;
                }
                else {
                    $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0; 
                }
            }
            if(isset($orderdetail['enabled_slots'])) {
                /** commented as all tia recipes will get discount */
            if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
            //if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']));            
                $final[$orderdetail['site_id']]['totalProcesCost'] = $pre_cost+(($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100);
            } 
            else{
                $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+$orderdetail['total_slots_cost']);
            }
            $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];
            if (in_array($orderdetail['site_id'], $markupSite)) {
                if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                    /** commented as all tia recipes will get discount */
                    if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                    //if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100);
                    }else{
                        $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100);
                    }
                }else{
                    /** commented as all tia recipes will get discount */
                    if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                    //if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $result = ($pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100));
                    }else{
                        $result = ($pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100));
                    }                            
                    
                    $final[$orderdetail['site_id']]['mark_up'] = $result;
                }
            }else{
                $final[$orderdetail['site_id']]['mark_up'] = 0;
            }
            $final[$orderdetail['site_id']]['tool_cost'] = $orderdetail['tool_cost'];
            $final[$orderdetail['site_id']]['site_name'] = $orderdetail['site_name'];
            $final[$orderdetail['site_id']]['markupLabel'] = (in_array($orderdetail['site_id'],$tiaSite)) ? "Management Cost": "Markup Cost";
            $final[$orderdetail['site_id']]['markupVal'] = $markupSiteValue[$orderdetail['site_id']];
            


        }
    }

        $i = 1; $total_process_cost = array(); $total_markup = array(); $total_cost = array();
        foreach ($final as  $k => $value) {
            $total_process_cost[$k] = $value['totalProcesCost'];
            $total_cost[$k] = $value['totalProcesCost'];
            
            if($value['mark_up'] > 0){
                if(!in_array($k,$wafer_cost_not_included_site_id)){
                    $total_markup[$k] = $value['mark_up'];
                }else{
                    $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id) ? (int)$value['mark_up']:$value['mark_up']);
                }
                if(isset($total_cost[$k])){
                    $total_cost[$k] = in_array($k,$tiaSite) ? ((int)$total_cost[$k] + (int)$value['mark_up']) : ($total_cost[$k] + $value['mark_up']); 
                }else{
                    $total_cost[$k] = $total_markup[$k];
                }
            }
            if(!in_array($k,$wafer_cost_not_included_site_id)){
                if($k == $wafer_site_id) {
                $total_cost[$k] += $total_wafer_cost;
                }
                $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
            }else{
                $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
            }
            $i++;
        }
    } 
    /** EOC - cost data for current record */   

//echo "<pre>"; print_r($final); exit;
//echo "<pre>"; print_r($finalHistory); exit;


if($order->html_type == 0 && $order_history->html_type == 0) {
//for($r=1; $r <=4; $r++) {
foreach($sites as $r=>$site){
        //echo $r;
        
        ?>
     <div class="col-sm-3 text-right pull-right" id = "site<?php echo $r?>">
    <?php if(isset($final[$r]))  { 
        $val = $final[$r];
        ?>
     <?php if(isset($order_wafer_cost_history[$r])){ 
            echo $val['site_name']." Wafer Cost : ".$val['currency_symbol'].$order_wafer_cost_history[$r];
                echo "<br>";
            }
            echo $val['site_name']." Processing Cost : ".$val['currency_symbol'].$val['totalProcesCost'];
                echo "<br>";
            echo $val['site_name']." ".$val['markupLabel']." ".$val['markupVal']. " % : ".$val['currency_symbol'].$val['mark_up'];
                echo "<br>";
         } ?>

    <?php if(isset($finalHistory[$r]))  { 
         $valHis = $finalHistory[$r];
        ?>
    <?php if(isset($final[$r]) && ($finalHistory[$r] !== $final[$r]))  { ?>
    <span class = "deletedrow">
           <?php if(isset($order_wafer_cost_history[$r])){ 
            echo $valHis['site_name']." Wafer Cost : ".$valHis['currency_symbol'].$order_wafer_cost_history[$r];
                echo "<br>";
            }
            echo $valHis['site_name']." Processing Cost : ".$valHis['currency_symbol'].$valHis['totalProcesCost'];
                echo "<br>";
            echo $valHis['site_name']." ".$valHis['markupLabel']." ".$valHis['markupVal']. "% : ".$valHis['currency_symbol'].$valHis['mark_up'];
                echo "<br>"; ?>
</span>
        <?php } 

        else { 
           if($finalHistory[$r] !== $final[$r]){
            ?>
 <span class = "deletedrow">
           <?php if(isset($order_wafer_cost_history[$r])){ 
            echo $valHis['site_name']." Wafer Cost : ".$valHis['currency_symbol'].$order_wafer_cost_history[$r];
                echo "<br>";
            }
            echo $valHis['site_name']." Processing Cost : ".$valHis['currency_symbol'].$valHis['totalProcesCost'];
                echo "<br>";
            echo $valHis['site_name']." ".$valHis['markupLabel']." ".$valHis['markupVal']. "%: ".$valHis['currency_symbol'].$valHis['mark_up'];
                echo "<br>"; ?>
</span>
     <?php  } }

    } ?>

     <?php ?>
    </div>

<?php unset($final[$r]); 

}
}
if($order->html_type == 1 && $order_history->html_type == 1) {
foreach($site_toolcost as $r=>$site){
    //echo "<pre>"; print_r($site_toolcost); die();
?> <div class="col-sm-3 text-right pull-right hii" id = "site<?php echo $r?>">
<?php if(isset($order_wafer_cost[$r])){ 
            if(isset($order_wafer_cost_history[$r])){ 
                if($order_wafer_cost[$r] == $order_wafer_cost_history[$r]){
                    echo $site_toolcost[$r]['site_name']." Wafer Cost : ".$site_toolcost[$r]['currency_symbol'].$order_wafer_cost[$r];
                    echo "<br>";
                }
                else {
                    echo $site_toolcost[$r]['site_name']." Wafer Cost : ".$site_toolcost[$r]['currency_symbol'].$order_wafer_cost[$r];
                    echo "<br>";
                    echo "<span class = 'deletedrow'>";
                    echo $site_toolcost[$r]['site_name']." Wafer Cost : ".$site_toolcost[$r]['currency_symbol'].$order_wafer_cost_history[$r];
                     echo "</span>";
                    echo "<br>";
                }
            }
            else {
                echo $site_toolcost[$r]['site_name']." Wafer Cost : ".$site_toolcost[$r]['currency_symbol'].$order_wafer_cost[$r];
                
                echo "<br>";
            }
        } 
        else {
          if(isset($order_wafer_cost_history[$r])){ 
              echo "<span class = 'deletedrow'>";
                    echo $site_toolcost[$r]['site_name']." Wafer Cost : ".$site_toolcost[$r]['currency_symbol'].$order_wafer_cost_history[$r];
                    echo "</span>";
                    echo "<br>";
          }  
        }
        ?>
<?php if(isset($site_toolcost[$r]['total_tool_cost'])) {
    if(isset($site_toolcost_history[$r]['total_tool_cost'])) {
            if($site_toolcost[$r]['total_tool_cost'] == $site_toolcost_history[$r]['total_tool_cost']) {
               echo $site_toolcost[$r]['site_name']." Tool Cost : ".$site_toolcost[$r]['currency_symbol'].$site_toolcost[$r]['total_tool_cost'];
                echo "<br>";
            }
            else {
                echo $site_toolcost[$r]['site_name']." Tool Cost : ".$site_toolcost[$r]['currency_symbol'].$site_toolcost[$r]['total_tool_cost'];
                echo "<br>";
                echo "<span class = 'deletedrow'>";
                echo $site_toolcost_history[$r]['site_name']." Tool Cost : ".$site_toolcost_history[$r]['currency_symbol'].$site_toolcost_history[$r]['total_tool_cost'];
                 echo "</span>";
                echo "<br>";
            }
    }
    else {
        echo $site_toolcost[$r]['site_name']." Tool Cost : ".$site_toolcost[$r]['currency_symbol'].$site_toolcost[$r]['total_tool_cost'];
        echo "<br>";
    }
}
else {
    if(isset($site_toolcost_history[$r]['tool_cost'])) {
                echo "<span class = 'deletedrow'>";
                echo $site_toolcost_history[$r]['site_name']." Tool Cost : ".$site_toolcost_history[$r]['currency_symbol'].$site_toolcost_history[$r]['total_tool_cost'];
                 echo "</span>";
                echo "<br>";
    }
} ?>
</div>

<?php unset($site_toolcost[$r]); 
}
}
if($order->html_type != $order_history->html_type) {
   
    $arr = ($order->html_type == 1) ? $finalHistory : $final;
    $rstyle = ($order->html_type == 1) ? "deletedrow" : "";
    $tstyle = ($order->html_type == 0) ? "deletedrow" : "";
    $arrTool = ($order->html_type == 1) ? $site_toolcost : $site_toolcost_history;

    //echo $order->html_type;
     
    foreach($sites as $r=>$site){ ?>
        <div class="col-sm-3 text-right pull-right"> <?php
        if(isset($order_wafer_cost[$r])){ 
            if(isset($order_wafer_cost_history[$r])){ 
                if($order_wafer_cost[$r] == $order_wafer_cost_history[$r]){
                    echo $site_toolcost[$r]['site_name']." Wafer Cost : ".$site_toolcost[$r]['currency_symbol'].$order_wafer_cost[$r];
                    echo "<br>";
                }
                else {
                    echo $site_toolcost[$r]['site_name']." Wafer Cost : ".$site_toolcost[$r]['currency_symbol'].$order_wafer_cost[$r];
                    echo "<br>";
                    echo "<span class = 'deletedrow'>";
                    echo $site_toolcost[$r]['site_name']." Wafer Cost : ".$site_toolcost[$r]['currency_symbol'].$order_wafer_cost_history[$r];
                     echo "</span>";
                    echo "<br>";
                }
            }
            else {
                echo $site_toolcost[$r]['site_name']." Wafer Cost : ".$site_toolcost[$r]['currency_symbol'].$order_wafer_cost[$r];
                 echo "<br>";
            }
        } 
        else {
            if(isset($order_wafer_cost_history[$r])){ 
                echo "<span class = 'deletedrow'>";
                echo $site_toolcost[$r]['site_name']." Wafer Cost : ".$site_toolcost[$r]['currency_symbol'].$order_wafer_cost_history[$r];
                echo "</span>";
                echo "<br>";
            }  
        }
        
        if(isset($arr[$r]['totalProcesCost'])) { 
           // echo "<pre>"; print_r($arr); exit;
           //echo $arr[$r]['site_name']; ?>
           <span class = "<?= $rstyle ?>">
            <?php echo $arr[$r]['site_name']." Processing Cost : ".$arr[$r]['currency_symbol'].$arr[$r]['totalProcesCost'];
            echo "<span>";
                echo "<br>";
        }
        if(isset($arr[$r]['mark_up'])) { ?>
            <span class = "<?= $rstyle ?>">
            <?php echo $arr[$r]['site_name']." ".$arr[$r]['markupLabel']." ".$arr[$r]['markupVal']. "%: ".$arr[$r]['currency_symbol'].$arr[$r]['mark_up'];
            echo "<span>";
                echo "<br>";
        }
        ?>
        </div> <?php
    }
foreach($arrTool as $r=>$site){ ?>
<div class="col-sm-3 text-right pull-right">
    <?php 
    if(isset($arrTool[$r]['total_tool_cost'])) { ?>
        <span class = "<?= $tstyle ?>">
        <?php echo $arrTool[$r]['site_name']." Tool Cost : ".$arrTool[$r]['currency_symbol'].$arrTool[$r]['total_tool_cost'];
        echo "<span>";     
        echo "<br>";
    }
    ?>
</div>

<?php } 
    
}
?>
<div class="clearfix"></div>
<div class="row">  
    <div class="col-lg-12"> <div class="monitor"><span class="monitor-y"><i class="fa fa-square" aria-hidden="true"></i> Replaced</span> <span class="monitor-r"><i class="fa fa-square" aria-hidden="true"></i> Changed Value and delete row</span> <span class="monitor-b"><i class="fa fa-square" aria-hidden="true"></i> New Row Added</span></div></div>

</div>
<?php
//echo "Order Total Cost : $".$totalprice + $wafercost."</p>"; 
//} ?> 