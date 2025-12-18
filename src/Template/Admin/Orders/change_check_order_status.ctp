
<?php  
use Cake\Core\Configure;


$user = $this->request->session()->read('Auth.User');
//echo "<pre>"; print_r($order['pr_lot_requests'][0]['is_completed']); exit;
$requesterTitle = '';
if(($this->request->params['pass'][1]??"") == 'requester' && $user['user_role_id'] == 2){
  $user['user_role_id'] = 3;
  $requesterTitle = 'Currently Viewing as requeter.';
}
$disabled_bu = '';
if($order->created_by != $current_user['id']){
    $disabled_bu = 'disabled';
}
$multi_site_eng = Configure::read('multi_site_eng');
$lotid_stat = Configure::read('lotid_status');
$mta_stat = Configure::read('mta_status');
$priority_val = 0;
$classification_stat = Configure::read('classification_status');
$shipping_stat = Configure::read('shipping_status');
$statusNotRequired = Configure::read('statusNotRequired');
$checked = ($order->order_chargeable == 1) ? "checked" : "";
$bonding_wafer_check = ($order->bonding_wafer == 1) ? "checked" : "";
$po_recived = ($order->po_recived == 1) ? "checked" : "";
$reg = '';
$billback_order_type = Configure::read('billback_order_type');
$request_status  = Configure::read('change_request_status');
$wafer_provided_by_site  = Configure::read('wafer_provided_by_site');
$tiaSite = Configure::read('tia_site_id');
$japan_site = Configure::read('japan_site');
$shipping_person_status = Configure::read('shipping_person_status');
$track_num_access = Configure::read('track_num_access');
$pre_request_id = Configure::read('Pre_Request_ID');
//$lot_turn_value = Configure::read('lot_turn_value');
$imec_setting = Configure::read('IMAC_SETTINGS');
$bonding_wafer_site = Configure::read('bonding_wafer_site');
$euv_wafer_chekbox = Configure::read('EUV_WAFER_CHECKBOX');
$order_chargable = '';
$billback_display = (in_array($order->project_code_required_as_per_busunit,$billback_order_type)) ? "block" : "none";
//$billback_display = "block";
$billback_checkbox = (in_array($order->order_type,$billback_order_type)) ? "" : "checked";
$process_qual_checkbox = ($order->process_qual_check != 1) ? "" : "checked";
$disabled =  ($user['user_role_id'] == 3) ? "disabled" : "";
if(!in_array($order->status,$request_status) && $user['user_role_id'] == 2) {
    $order_chargable = 'order_chargable';
}
$stakeholders_array = explode(',',$order->stakeholders);
//echo "<pre>"; print_r($order['recipecount']); die;



if($order['order_chargeable'] == 1){
    $opt = $status;
}
else
{
    $opt = $noncharge_status;
}
$statusList = $opt;
$admin = '';
$lotpermission = "extraparamss";
if($approver_manager == $current_user['id'] && in_array($order->order_type,$billback_order_type) && $order['status'] == 'pending_manager_approval'){
    if($user['user_role_id'] != 1){
        $statuspermit = 'chkstatusapprover';
    }else{
        $statuspermit = 'chkstatusval';
    }
}else if($order['status'] == 'denied_order'){
    if($user['user_role_id'] != 1){
        $statuspermit = 'chkstatusapprover';
    }else{
        $statuspermit = 'chkstatusval';
    }
}
else if($order['status'] == 'draft_order' && $checkpermission == 1){
    $opt = $pending_wafer_status;
    $lotpermission = "statuspermit";
    if($user['user_role_id'] != 3){
        $statuspermit = 'chkstatusval ';
    }else{
        $statuspermit = 'chkstatusval';
    }
} /*else if($checkpermission == 1){
    if($user['user_role_id'] == 1){
        $statuspermit = 'chkstatusval';
        $admin = "yes";
    }else{
        $statuspermit = 'statuspermit';
    }
    
    $lotpermission = "statuspermit";
}*/ else{
    if($user['user_role_id'] != 3){
        $statuspermit = ' chkstatusval ';
    }
}
$approveorder = 'order_approve';
$porecive = 'po-recive';
if($checkpermission == 1){
    $porecive = 'statuspermit';
    $approveorder = 'statuspermit';
    $lotpermission = "statuspermit";
}
if($approver_manager == $current_user['id'] && in_array($order->order_type,$billback_order_type) && $order['status'] == 'pending_manager_approval'){
    $lotpermission = 'chkstatusapprover';
}
if($order['status'] == 'denied_order'){
    $lotpermission = 'chkstatusapprover';
}
// if(in_array($order->order_type,$billback_order_type) && in_array($order->site_id,$wafer_provided_by_site) && $order->wafer_provided_by != 0){
//     $status_for_manager = 'pending_start';
// }
// else {
//     $status_for_manager = 'send_wafer';
// }
$nextstatus = $this->Custom->get_next($opt, $order['status']);
if ($user['user_role_id'] != 3 ){
    //start Shipper Permission
    if($user['user_role_id'] == 7){
        //echo $order['status'].'<br>';
        //echo "<pre>";
        //print_r($order);
        if(!in_array($order['status'], $shipping_person_status)){
            $statuspermit = 'chkstatusapprover';
        }
        if($order['status'] == "transport_shipping"){
            //echo 'here<br>';
            // echo $order['status_of_current_site_id'].'<br>';
            if(in_array(trim($order['status_of_current_site_id']), $shipping_person_status)){
                // echo "in";
                $statuspermit = 'chkstatusval';
            }
        }
    } //  end Shipper Permission
    //$order['status'] = 'customer_hold';
    if ($order['status'] == 'customer_hold') { // not click able if status customer_hold
        $statuspermit ='chkstatusval';
        echo $this->Form->control('status', ['required' => false, 'options' => $customer_hold_status,'class' => 'form-control order_status statusvalchk none', 'value' => $order['status'],'data-id' =>$order['id'], 'label' => false, 'id' => 'selectForCustomerHold']);    
    }
    $statuspermit = (!in_array($user['user_role_id'], Configure::read('cancelled_order_access_multisite')) && $order['is_transport_order'] == 1 && $order['status'] == 'cancelled_order') ? ' chkstatusapprover' : $statuspermit;

    ?>
    <input type="hidden" value="<?php echo $order['status']; ?>" id='checkstatuscurrent' >
    <span class="label statusorderlabel <?php echo $orderclass; ?><?php
    /*if($user['user_role_id'] == 4 && $order['created_by'] != $current_user['id']) { // if user role is accountant and is not requestor(cannot change status)
        $statuspermit = 'chkstatusapprover' ;  
    }*/
    if(!in_array($user_main_role_id, Configure::read('status_change_access'))){ 
        if($order['status'] == 'pending_start'){
            if(count($order['pr_lot_requests']) > 0 && $order['pr_lot_requests'][0]['is_completed'] != 1  && $order['pr_lot_requests'][0]['status'] != 2) {
                $statuspermit = 'chkstatusapproverpcs' ;
            }
        }
        if($order['status'] == 'processing') {
            $lot_status = explode(',',$order['lotid_stat']);
            $values = array_unique($lot_status);
            if(count($order['pr_lot_requests']) != 0 && (in_array(0,$lot_status) ||in_array(1,$lot_status))) {     
                $statuspermit = 'chkstatusapproverpcs';
            }
        }
    }   
    echo ' '.$statuspermit;?> ">
        <i class="fa fa-check"></i> &nbsp; 
        <?php
        // SOC multi site
        $transport_to = "";
        $transport_to_id = 0;
        $transport_to_site_level = 0;
        $order_history_site_id = [];
        //echo "<pre>"; print_r($order_history); exit;
        foreach($order_history as $order_history_data){
            $order_history_site_id[] = $order_history_data['current_site_id'];
        }
        $transport_levels = [];
        $transport_levels[0]['site_id'] = $order['site_id'];
        $transport_levels[0]['site_level'] = 0;
        $keys = array_column($order['recipecount'], 'id');
        array_multisort($keys, SORT_ASC, $order['recipecount']);
        
        $lastTransportSite = $this->Custom->getTransportSite($order['recipecount'],$order['current_site_id']);
        $requestorSite = $this->Custom->getRequestorSite($order->created_by);
        
        $isOutsiteJapan = $this->Custom->checkIsOutsiteJapan($lastTransportSite);
        
        $key = (in_array($requestorSite, $japan_id)) ? array_search($requestorSite, $japan_id) : array_search($lastTransportSite, $japan_id);
        $o=0;
            $has_recipe = 0;
        foreach($order['recipecount'] as $k=>$order_detail){
            if(!empty($order_detail['order_site_id'])){
                
                $o++;
                $next_index = $k+1;
                $has_receipe = 0;
                if(isset($order['recipecount'][$next_index]['order_recipe_type']) && $order['recipecount'][$next_index]['order_recipe_type'] ==0) {
                    $has_receipe = 1;
                }
                    $transport_levels[] = ['site_id'=>$order_detail['order_site_id'],'site_level'=>$o,'has_receipe'=>$has_receipe];
            }
        }
        $last_row = end($order['recipecount']); 
        //$last_row = end($order['recipecount']); 
        foreach ($transport_levels as $kk => $vv) {
            if($order['transport_level'] == $vv['site_level']) {
                if($kk < count($transport_levels)-1) {
                    $transport_to_id = $transport_levels[$kk+1]['site_id'];
                    $transport_to_site_level = $transport_levels[$kk+1]['site_level'];
                    $transport_to = $sites[$transport_to_id];
                    $has_recipe =  isset($transport_levels[$kk]['has_receipe'])?$transport_levels[$kk]['has_receipe']:0;
                    
                }
            }
        }
        // $ty = (count($transport_levels)-1);
        // echo $ty; exit;
        // echo "<pre>"; print_r($transport_levels); ; exit;

            //  //   $transport_levels['site_id'] = $order_detail['order_site_id'];
            //     if(!in_array($order_detail['order_site_id'],$order_history_site_id)){
            // //        echo "---1---";
            //         if($lastTransportSite != $order['current_site_id']) {
            // //             echo "---11---";
            //         $transport_to = $order_detail['site']['site_name'];
            //         $transport_to_id = $order_detail['site']['id'];
            //         }
            //         else {
            // //             echo "---111----";
            //             $transport_to = $sites[$order['site_id']];
            //             $transport_to_id = $order['site_id'];
            //         }
            //         break;
            //     }else{
            //         if($lastTransportSite != $order['current_site_id']) {
            //  //            echo "---11---";
            //         $transport_to = $order_detail['site']['site_name'];
            //         $transport_to_id = $order_detail['site']['id'];
            //         }
            //         else {
            //  //            echo "---111----";
            //             $transport_to = $sites[$order['site_id']];
            //             $transport_to_id = $order['site_id'];
            //         }
            //     }
                
            
            
    
        $status_name = $order['status'];
        $order_status = $order['status'];
        $orderStatus = $order['status'];
        if($order['is_transport_order']==1){
            
            $status_name = $order['status']." ( ".$sites[$selectedSites]." )";
            //echo $status_name; 
            $sitename = $sites[$selectedSites];
            $opt = $this->Custom->multiSiteStatuses($opt,$sitename,$transport_to,$order['process_qual_check']);
            $jkey  = array_keys($japan_site);
            if(!empty($order['current_site_id'])){
                if($order['transport_level'] == (count($transport_levels)-1)) {
                    if(!in_array($lastTransportSite,$japan_id)) { 
                    $transport_to = "transport_complete";
                    $transport_to_id = 0;
                    }
                    else {
                        //if(in_array($requestorSite,$japan_id)) {
                        if($isOutsiteJapan == 1) {
                        $transport_to = "transport_complete";
                        $transport_to_id = 0;
                        }
                        else {
                            if(in_array($requestorSite,$japan_id)) {
                                $transport_to = "transport_complete";
                                $transport_to_id = 0;
                            }
                            else {
                                if(empty($last_row['order_site_id'])){ 
                                    $has_recipe = 1;
                                }
                                $transport_to = $outsite_japan_allowed_site['site_name'];
                                $transport_to_id = $outsite_japan_allowed_site['id'];
                                $transport_to_site_level = -1; // when last site is tia and need to move to CRD
                            }
                        }
                    }
                }
                if($order['transport_level'] < 0) {
                    $transport_to = "transport_complete";
                    $transport_to_id = 0;
                    $lastTransportSite = $outsite_japan_allowed_site['id'];
                }
                //echo $lastTransportSite; exit;
                $current_site_id = $order['current_site_id'];
                $status_name = ($order['status_of_current_site_id']) ? $order['status_of_current_site_id']." ( ".$sites[$current_site_id]." )" : (($order['current_site_id'] != 0) ? $order_status." ( ".$sites[$current_site_id]." )" : $orderStatus);
                // if($order['status'] != "transport_shipping"){
                //     $status_name = $orderStatus;
                // }
                
                $order_status = ($order['status'] == 'transport_shipping') ? $order['status_of_current_site_id'] : $order['status'] ;
                $sitename = $sites[$current_site_id];
                $opt = $this->Custom->multiSiteChildStatuses($sitename,$transport_to,$orderStatus, $statusList,$has_recipe,$order['status_of_current_site_id'],$order['transport_level']);
                echo $this->Form->control('last_transport_site', ['type'=>"hidden",'id'=>"last_transport_site", "value"=>$lastTransportSite, 'label' => false]);
                // echo $status_name;  exit;
                // if($transport_to == "transport_complete") {
                //     $status_name = $opt[$status_name]; 
                // }
                //$status_name = $opt[$status_name]; 
            }
            else {
                $status_name = $order['status']." ( ".$sites[$order['site_id']]." )";
                //$status_name = $this->Custom->modify($status_name);
            }  
            //start Shipper Permission 
            if($user['user_role_id'] == 7){
                foreach($opt as $s=>$valStatus){
                    if(in_array($s, $statusNotRequired)){
                        unset($opt[$s]);
                    }
                }    
            } //  end Shipper Permission
        }else{
            //start Shipper Permission 
            if($user['user_role_id'] == 7){
                foreach($opt as $s=>$valStatus){
                    if(in_array($s, $statusNotRequired)){
                        unset($opt[$s]);
                    }
                }    
            } //  end Shipper Permission
        }
        // EOC multi site 
    //    print_r($opt); 
    if (str_contains($status_name, 'cancelled_order')) { 
        $str = explode("(",$status_name);
        $status_name = $str[0];
    }
            //echo $status_name; exit;
            echo h($this->Custom->modify($status_name)); 
            ?></span>
    
    <?php  
    
    echo $this->Form->control('status', ['required' => false, 'options' => $opt,'admin' => $admin, 'class' => 'form-control order_status statusvalchk none', 'value' => $order_status, 'label' => false, 'id' => 'processing_status']); ?>
    <input type="hidden" value="<?php echo $statuspermit ?>" id='checkstatuscurrentpcs' >
    
    <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $order['id'], 'label' => false, 'id' => 'processingorder_id']); 
    
    echo $this->Form->control('status_currentsite_id',['type' => 'hidden', 'class' => 'form-control', 'value' => $order['current_site_id'], 'label' => false, 'id' => 'status_currentsite_id']);


    
    echo $this->Form->control('current_site_id', ['type'=>"hidden", "value"=>$transport_to_id, 'label' => false]); ?>
    <?php echo $this->Form->control('current_site_name', ['type'=>"hidden", "value"=>$transport_to, 'label' => false]); ?>
    
    <?php
    // echo $this->Form->control('transport_to_site_level', ['type'=>"hidden", "value"=>array_search($transport_to_id,$transport_levels), 'label' => false]); 
    echo $this->Form->control('transport_to_site_level', ['type'=>"hidden", "value"=>$transport_to_site_level, 'label' => false]); ?>
    <?php echo $this->Form->control('transport_level', ['type'=>"hidden", "value"=>$order['transport_level'], 'label' => false]); ?>
    <?php 
    echo $this->Form->control('total_transport_level', ['type'=>"hidden", "value"=>(count($transport_levels) -1), 'id' =>"total_transport_level", 'label' => false]); ?>
<?php } else { ?>
    <span class="label statusorderlabel <?php echo $orderclass; ?>
        <?php 
        //    if (in_array($order['status'], $internal_registrant_status) && $order_history_revision <= 2 && $checkpermission == 0)
        /** check added - internal register can change status only of his own order */
        if($order['created_by'] == $current_user['id']) {
            if (in_array($order['status'], $internal_registrant_status)){ 
                echo ' chkstatusval';
            }
        } else {
            echo ' chkstatusapprover';  
        }
        /** //  check added - internal register can change status only of his own order */
        //if($checkpermission == 1) { echo " statuspermit"; } 
        ?> ">
    
    <i class="fa fa-check"></i> &nbsp; <?php
        // SOC multi site
        $status_name = $order['status'];
        $order_status = $order['status'];
        if($order['is_transport_order']==1){
            $status_name = $order['status']." ( ".$sites[$selectedSites]." )";
            if(!empty($order['current_site_id'])){
                $current_site_id = $order['current_site_id'];
                $status_name = $order['status_of_current_site_id']." ( ".$sites[$current_site_id]." )";
                $order_status = $order['status_of_current_site_id'];
            } 
        }
        // echo $status_name; exit;
        echo h($this->Custom->modify($status_name)); 
        // EOC multi site
        ?></span>
    
        <?php echo $this->Form->control('status', ['required' => false, 'options' => $cancellation_status, 'admin' => $admin, 'class' => 'form-control order_status statusvalchk none', 'value' => $order_status, 'label' => false, 'id' => 'processing_status']); ?>   <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $order['id'], 'label' => false, 'id' => 'processingorder_id']);

}?>