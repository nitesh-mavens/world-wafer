<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order[]|\Cake\Collection\CollectionInterface $orders
 */
use Cake\Core\Configure;
use Cake\Routing\Router;
$querystring = '';
if(isset($_SERVER['QUERY_STRING'])){
    $querystring = $_SERVER['QUERY_STRING'];
}
$user = $this->request->session()->read('Auth.User'); 
$cancellation_status = Configure::read('cancellation_status');
$statusNotRequired = Configure::read('statusNotRequired');
$tooltip_request_id_enable = Configure::read('tooltip_request_id_enable');
$status_for_requestor = Configure::read('status_for_requestor_internal');
$status_for_shipping_person = Configure::read('status_for_shipping_person');
$billback_order_type = Configure::read('billback_order_type');
$status_japan = Configure::read('status_japan');
$status_wse = Configure::read('status_wse');
$status_japan_wse = Configure::read('status_japan_wse');
$noncharge_status = Configure::read('noncharge_status');
$noncharge_status_wse = Configure::read('noncharge_status_wse');
$cls = "fa fa-fw fa-sort";
//$cls = "";
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<style>
    .comm_date{display: none;}

    .fa.fa-pencil-square-o.duplicate {
            color: #78be2d;
	}

</style>
<table id ="processing" class="table table-striped">
    <?php $count = count($processingOrders);
        if ($count > 0) { ?>
        <thead>
            <tr>
                <?php if(in_array('Site', $filters)){ ?>
                    <th data-name = 'Sites.site_name' field-order= 'ASC'><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_NAME', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>  
                <?php } ?>
                
                <?php if(in_array('request_id', $filters)){ ?>
                    <th data-name = 'Orders.request_id' field-order= 'ASC'><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>    
                <?php } ?>
                
                <?php if(in_array('order_title', $filters)){ ?>
                    <th data-name = 'Orders.program' field-order= 'ASC'><?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                <?php } ?>
                
                <?php if(in_array('requester', $filters)){ ?>
                    <th data-name = 'Users.first_name' field-order= 'ASC'><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUESTER', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                <?php } ?>
                
                <?php if(in_array('owner', $filters)){ ?>
                    <th data-name = 'UsersLeft.first_name' field-order= 'ASC'><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_OWNER', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>          
                <?php } ?>
                
                <?php if(in_array('request_date', $filters)){ ?>
                    <th data-name = 'Orders.created' field-order= 'ASC'><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                <?php } ?>
                <?php if(in_array('committed_delivery_date', $filters)){ ?>
                    <th data-name = 'Orders.committed_delivery_date' field-order= 'ASC'><?= $this->Custom->langSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                <?php } ?>
                
                <!--th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_ESTIMATED_COMPLETED_DATE', $setlanguage) ?></th-->
                <?php if(in_array('wafer_count', $filters)){ ?>
                    <th data-name = 'Orders.wafer_count' field-order= 'ASC'><?= $this->Custom->langSettings('ORDER_WAFER_COUNT', $setlanguage) ?><i class="<?php echo $cls; ?>"></i>  </th>
                <?php } ?>

                <?php  if (in_array($user_main_role_id, Configure::read('order_tag_access'))){ ?>
                <?php if(Configure::read('tag_enable') == 0 && !empty($searchtags)){ ?>
                 <th data-name = 'OrderTags.tag_id' field-order= 'ASC'><?= $this->Custom->langSettings('TAG_NAME', $setlanguage) ?>  <i class="<?php echo $cls; ?>"></i></th> <?php } ?>
                <?php } ?>
                 
                <?php if(in_array('status', $filters)){ ?>
                    <th data-name = 'Orders.status' field-order= 'ASC'><?= $this->Custom->langSettings('COMMON_STATUS', $setlanguage) ?> <i class="<?php echo $cls; ?>"></i> </th>
                <?php } ?>
                
                <?php if(in_array('time_at_status', $filters)){ ?>
                    <?php  if(in_array($user_main_role_id, Configure::read('status_at_time_access'))) { ?>
                        <th class="time_at_status"><div style="width: 70px;"><?= $this->Custom->langSettings('TIME_AT_STATUS', $setlanguage) ?></div></th>
                        <?php } ?>
                <?php } ?>
                <th class="Orders.langhelp"><?= $this->Custom->getLangSettings('PROCESSING_ORDER_ACTIONS', $langarray) ?> <?= $this->Custom->getLangSettings('PROCESSING_ORDER_ACTIONS', $textlangarray) ?></th>
            </tr>
        </thead>
                <tbody>
                    <?php
                    //echo '<pre>';print_r($pendingOrders);
                    $i = 1;
                    foreach ($processingOrders as $processing):
                        $trasnport_crd = 0;
                        $approver_manager = '';
                        $count_reci_id = 0;
                        foreach($processing['order_details'] as $order_detail_key => $order_detail){
                            if($order_detail['recipe_id'] != 0){
                                $count_reci_id++;
                            }  
                        }

                        if(isset($processing['user']['approver_manager'])){
                            $approver_manager = $processing['user']['approver_manager'];
                        }
                        if(in_array($processing['order_type'], $billback_order_type)){
                            $status_new = ($processing['process_qual_check'] ==1 ) ?  $status_japan_wse : $status_japan;
                        }else{
                            $status_new = ($processing['process_qual_check'] ==1 ) ? $status_wse : $status;
                        }
                        ($processing['expidite_flag'] == 0) ? $expiditeval = ' ' : $expiditeval = '<span class="color-2"><i class="fa fa-circle" aria-hidden="true"></i> Expedite </span>';
                        //echo $expiditeval;
                        ($processing['order_chargeable'] == 0) ? $order_chargeable = '<span class="color-3"><i class="fa fa-circle" aria-hidden="true"></i> Non-Chargable</span>' : $order_chargeable = '<span class="color-3"><i class="fa fa-circle" aria-hidden="true"></i> Chargable</span>';
                        //echo $order_chargeable;
                        $order_delivery = '';
                        if(strtotime(date('m/d/y')) > strtotime($processing['desired_date']) && $processing['status'] != 'shipped'){
                            $order_delivery = '<span class="color-1"><i class="fa fa-circle" aria-hidden="true"></i> Late</span>';

                        }
                        if($tooltip_request_id_enable == 1){
                            $poFlag = '';
                                    if(!empty($processing['is_redo'] == 1 || $processing['duplicate_order'] == 1)){
                                        $poFlag = '<span class="color-4"><i class="fa fa-circle" aria-hidden="true"></i>'.$processing['order_duplicate_id']['request_id'].'</span>';   
                                    }else{
                                        $poFlag = '';                    
                                    }
                                    (empty($processing['lotid'] && $processing['status'] == 'processing' )) ? $Lot_id = '' : $Lot_id = '<span class="color-5"><i class="fa fa-circle" aria-hidden="true"></i>  Lot-id - '.$processing['lotid'].'</span>';
                        }
                        //echo $order_delivery;
                        // $poFlag = '';
                        // if($processing['po_recived'] == 1){
                        //     $poFlag = '';
                        // }else{
                        //     $poFlag = '<span class="color-4"><i class="fa fa-circle" aria-hidden="true"></i> PO Not Recived</span>';
                        // }

                        //($processing['version'] == 0) ? $order_version = '' : $order_version = $processing['version'];
                        ($processing['total_version'] == 0) ? $order_total_version = '' : $order_total_version = '<span class="color-5"><i class="fa fa-circle" aria-hidden="true"></i> Version - '.$processing['total_version'].'</span>';
                        //echo $order_version;
                        $name =  (!empty($processing['engineer'])) ? $processing['engineer']['first_name']." ".$processing['engineer']['last_name'] : "--";
                        
                        ?>
                        <tr>
                        <?php
                            if($processing['order_chargeable'] == 1){
                                $opt = $status_new;
                            }
                            else
                            {
                                $opt = ($processing['process_qual_check'] ==1 ) ? $noncharge_status_wse :$noncharge_status;
                            }
                            $statusList = $opt;
                            $data = $this->Custom->getTransportSiteData(
                                $processing['order_history'],
                                $processing['site_id'],
                                $processing['recipecount'],
                                //$processing['order_details'],
                                
                                $processing['current_site_id'],
                                $processing['status_of_current_site_id'],
                                $processing['status'],
                                $processing['is_transport_order'],
                                $opt,$sites,$processing['transport_level'],$processing['created_by'],$outsite_japan_allowed_site,$processing['process_qual_check']);   
                            $status_new = $data['opt'];
                            $transport_to = $data['transport_to'];
                            $transport_to_id = $data['transport_to_id'];
                            $lastTransportSite = $data['lastTransportSite'];
                            $transport_levels = $data['transport_levels'];
                            $order_status = $data['order_status'];
                            $status_name = $data['status_name'];
                            $order_history_site_id = $data['order_history_site_id'];
                            $transport_to_site_level = $data['transport_to_site_level'];
                            // // SOC multi site
                            // $transport_to = "";
                            // $transport_to_id = 0;
                            // $order_history_site_id = [];
                            // foreach($processing['order_history'] as $order_history_data){
                            //     $order_history_site_id[] = $order_history_data['current_site_id'];
                            // }
                            // $transport_levels = [];
                            // $transport_levels[] = $processing['site_id'];
                            // $keys = array_column($processing['order_details'], 'id');
                            //  array_multisort($keys, SORT_ASC, $processing['order_details']);
                            //  $lastTransportSite = $this->Custom->getTransportSite($processing['order_details'],$processing['current_site_id']);
                            // foreach($processing['order_details'] as $order_detail){
                            //     if(!empty($order_detail['order_site_id'])){
                            //         $transport_levels[] = $order_detail['order_site_id'];
                            //     if(!in_array($order_detail['order_site_id'],$order_history_site_id)){
                            //         $transport_to = $order_detail['site']['site_name'];
                            //         $transport_to_id = $order_detail['site']['id'];
                            //         break;
                            //     }else{
                            //             if($lastTransportSite != $processing['current_site_id']) {
                            //             $transport_to = $order_detail['site']['site_name'];
                            //             $transport_to_id = $order_detail['site']['id'];
                            //             }
                            //             else {
                            //                 $transport_to = $sites[$processing['site_id']];
                            //                 $transport_to_id = $processing['site_id'];
                            //             }
                            //         }
                            //     }
                            // }
                            // $status_name = $processing['status'];
                            // $order_status = $processing['status'];
                            // if($processing['is_transport_order']==1){
                            //     $status_name = $processing['status']." ( ".$sites[$processing['site_id']]." )";
                            //     $sitename = $sites[$processing['site_id']];
                            //     $status_new = $this->Custom->multiSiteStatuses($status_new,$sitename,$transport_to);
                            //     if(!empty($processing['current_site_id']) ){
                            //         if($lastTransportSite == $processing['current_site_id']) {
                            //             $transport_to = "transport_complete";
                            //             $transport_to_id = 0;
                            //          }
                            //         $current_site_id = $processing['current_site_id'];
                            //         $status_name = $processing['status_of_current_site_id']." ( ".$sites[$current_site_id]." )";
                            //         $order_status = $processing['status_of_current_site_id'];
                            //         $orderStatus = $processing['status'];
                            //         $sitename = $sites[$current_site_id];
                            //         $status_new = $this->Custom->multiSiteChildStatuses($sitename,$transport_to,$orderStatus, $statusList);
                                        
                            //     }   
                                
                            // }
                            // EOC multi site
                            ?>
                             <?php if(in_array('Site', $filters)){ ?>
                            <td><span class="comm_date"><?php echo $processing['site']['site_name']?></span><?php 
                            // SOC multi site - is_transport_order==1 is multi site order
                            $flag = ($processing['is_transport_order']==1) ? "united_nation_flag.png": $processing['site']['flag']; 
                            $title = ($processing['is_transport_order']==1) ? "" :($processing['site']['site_name']);
                            // EOC multi site
                            ?>
                            <div class="flagdetails"><img src="<?php echo $this->Url->image('uploads/flags/'.$flag); ?>" width="25" title="<?php  echo $title; ?>">
                                
                            <!-- SOC multi site -->
                                <?php  if($processing['is_transport_order']==1){ 
                                    $requestorId = $processing['created_by'];
                                        $requestorSite = $this->Custom->getRequestorSite($requestorId);
                                        $isOutsiteJapan = $this->Custom->checkIsOutsiteJapan($lastTransportSite);
                                    ?>
                                <div class="tooltip-box tooltiptext">
                                    <?php 
                                        $transport_to_site_name = $processing['site']['site_name'];
                                        $transport_to_flag = $processing['site']['flag'];
                                        $progress = "tool-process";
                                        $progressIcon = 'fa-refresh';
                                        if(!empty($processing['current_site_id'])){
                                            $progress = "tool-done";
                                            $progressIcon = 'fa-check';
                                        }
                                    ?>
                                    <div class="toolflag">
                                        <img width="18" src="<?php echo $this->Url->image('uploads/flags/'.$transport_to_flag); ?>"> <?php echo $transport_to_site_name; ?> 
                                        <span class="tool-icon <?= $progress ?>"> <i
                                            class="fa <?= $progressIcon ?>" aria-hidden="true"></i> <i class="fa fa-arrow-down aro" aria-hidden="true"></i></span>
                                    </div>
                                    <hr>
                                    <?php
                                    $order_details_count = 0;
                                    foreach($processing['order_details'] as $order_detail_key => $order_detail){
                                        if(!empty($order_detail['order_site_id'])){
                                            $order_details_count++;
                                            
                                            if($order_detail['order_site_id'] == 2){
                                                $trasnport_crd = 1;
                                            }    
                                        }
                                    }
                                    $keys = array_column($processing['order_details'], 'id');
                                    array_multisort($keys, SORT_ASC, $processing['order_details']);
                                    
                                        $k = 0;
                                    foreach($processing['order_details'] as $order_detail_key => $order_detail){
                                            if(!empty($order_detail['order_site_id'])){
                                                $k++;
                                                $transport_to_site_name = $order_detail['site']['site_name'];
                                                $transport_to_flag = $order_detail['site']['flag'];
                                                $progress = "tool-nostart";
                                                $progressIcon = 'fa-circle';
                                                // if($processing['current_site_id']==$order_detail['order_site_id'] && $processing['transport_level'] !== -1){
                                                //     $progress = "tool-process";
                                                //     $progressIcon = 'fa-refresh';  
                                                // } 
                                                // if($processing['current_site_id']==$order_detail['order_site_id'] && $processing['transport_level'] == -1){
                                                //     $progress = "tool-done";
                                                //     $progressIcon = 'fa-check'; 
                                                // }  
                                                // if($processing['current_site_id']!=$order_detail['order_site_id'] && in_array($order_detail['order_site_id'],$order_history_site_id)){
                                                //     $progress = "tool-done";
                                                //     $progressIcon = 'fa-check';
                                                // }
                                                if($processing['transport_level'] >= 0){
                                                //    echo $processing['transport_level']; echo "--". $k;
                                                    if($processing['transport_level'] != $k) {
                                                        if($processing['transport_level'] > $k) {
                                                            $progress = "tool-done";
                                                            $progressIcon = 'fa-check'; 
                                                        }
                                                        else {
                                                            $progress = "tool-nostart";
                                                            $progressIcon = 'fa-circle';
                                                        }
                                                    }
                                                    else {
                                                            $progress = "tool-process";
                                                            $progressIcon = 'fa-refresh'; 
                                                    }    
                                                } 
                                                else {
                                                    $progress = "tool-done";
                                                    $progressIcon = 'fa-check';

                                                }
                                            
                                        
                                    ?>    
                                    <div class="toolflag"><img width="18" src="<?php echo $this->Url->image('uploads/flags/'.$transport_to_flag); ?>"> <?php echo $transport_to_site_name; ?> <span class="tool-icon <?= $progress ?>"> <i
                                        class="fa <?= $progressIcon ?>" aria-hidden="true"></i> 
                                        <?php if($order_details_count !== $k){ ?>
                                        <i class="fa fa-arrow-down aro" aria-hidden="true"></i>
                                        <?php }?>
                                        <?php if($order_details_count == $k) {
                                                if($processing['transport_level'] == -1) { ?>
                                                <i class="fa fa-arrow-down aro" aria-hidden="true"></i>
                                            <?php } }?>
                                        </span>
                                    </div>
                                    <?php if($order_details_count !== $k){ ?>
                                        <hr>
                                    <?php } ?>  
                                        <?php if($order_details_count == $k) {
                                                if($processing['transport_level'] == -1) { 
                                                ?>
                                                    <hr>
                                            <?php } }?>  
                                    <?php 
                                            }
                                        }
                                    ?> 
                                    <?php 
                                        $progressbar = 0;
                                        //if(in_array($lastTransportSite,$japan_id)) {

                                        if($processing['transport_level'] == -1) {
                                        $transportSiteName = $outsite_japan_allowed_site['site_name'];
                                        $transportSiteFlag = $outsite_japan_allowed_site['flag'];  
                                            
                                            
                                            if($processing['transport_level'] == -1) {
                                            $progressbar = 1; 
                                            }
                                            if($progressbar == 1){
                                            $progress = "tool-process";
                                            $progressIcon = 'fa-refresh';
                                            }
                                            else {
                                                $progress = "tool-nostart";
                                                $progressIcon = 'fa-circle'; 
                                            }
                                            ?> <div class="toolflag"><img width="18" src="<?php echo $this->Url->image('uploads/flags/'.$transportSiteFlag); ?>"> <?php echo $transportSiteName; ?> <span class="tool-icon <?= $progress ?>"> <i
                                            class="fa <?= $progressIcon ?>" aria-hidden="true"></i> <div> 
                                        
                                        <?php }  
                                        ?>  
                                            
                                    <!-- <div class="toolflag"><img width="18" src="<?php echo $this->Url->image('uploads/flags/japan.png'); ?>"> CRD Japan <span class="tool-icon tool-nostart"> <i
                                        class="fa fa-circle" aria-hidden="true"></i> <i class="fa fa-arrow-down aro" aria-hidden="true"></i></span></div>
                                        <hr>
                                    <div class="toolflag"><img width="18" src="<?php echo $this->Url->image('uploads/flags/tia.png'); ?>"> TIA <span class="tool-icon tool-done"> <i class="fa fa-check"
                                        aria-hidden="true"></i></span></div> -->
                                </div>
                                <?php }  ?>
                                <!-- EOC multi site -->
                            </div>
                            </td>
                            <?php } ?>
                            <?php /*<td><?= h($processing['request_id']) ?></td>*/?>
                            <?php if(in_array('request_id', $filters)){ ?>
                            <td class = "redo_disp">
                                <span class="flagdetails">
                                    <?= h($processing['request_id']) ?>
                                    <span class="tooltiptext"><span class="label1 label-processing <?= $order_status.'_class'?>">
                                    <?= h($this->Custom->modify($status_name)) ?></span><?= $order_delivery.' '.$expiditeval.' '.$order_chargeable.' '.$poFlag.' '.$Lot_id?></span>
                                </span>
                                <?php echo $this->Custom->old_request_ids($processing['prev_req_id']);?>
                                <?php if($processing['is_redo'] == 1) { ?>
                                    <?php echo $this->Html->link(__('<i class="fa fa-info redo_info-circle" aria-hidden="true" data-id = '.$processing['id'].' title="Redo Order Info"></i>'), ['action' => 'javascript:void(0)'], ['escape' => false]); ?>
                                <?php } ?>
                            </td>
                            <?php } ?>
                            <?php if(in_array('order_title', $filters)){ ?>
                                <td><?= h($processing['program']) ?></td>
                            <?php } ?>
                            <?php if(in_array('requester', $filters)){ ?>
                                <td><?= h($processing['user']['first_name']) . ' ' . h($processing['user']['last_name']) ?></td>
                            <?php } ?>
                            <?php if(in_array('owner', $filters)){ ?>                            
                                <td><?php if($name == "--") { ?>
                                    <span class="add_owner">----</span>
                                    <?php 
                                if(in_array($user_main_role_id, array(1,2,5))) {
                                    echo $this->Html->link(__('<i class="fa fa-plus add_order_owner" aria-hidden="true" data-id = '.$processing['id'].' title="Add Owner"></i>'), ['action' => ''], ['escape' => false]);
                                }}else{
                                    echo $name; } ?> 
                            </td>
                            <?php } ?>
                            <?php if(in_array('request_date', $filters)){ ?>
                                <td><?php 
                            if($processing['created'] == NULL){
                                echo '--' ;
                            }else{ ?>
                                <span class="comm_date"><?php echo str_replace("/", "", date('Y/m/d', strtotime($processing['created'])));?></span>
                                <?php 
                            echo date('m/d/Y', strtotime($processing['created'])); }?></td>
                            <?php } ?>
                            <?php if(in_array('committed_delivery_date', $filters)){ ?>
                            <td><?php if($processing['committed_delivery_date'] == NULL){ ?>
                            <span class="add_comm">----</span>
                            <?php 
                            if(in_array($user_main_role_id, array(1,2,5))) {
                            echo $this->Html->link(__('<i class="fa fa-plus add_comm_date" aria-hidden="true" data-id = '.$processing['id'].' title="Add Committed Delivery Date"></i>'), ['action' => ''], ['escape' => false]);
                            }}else{ ?>
                                <span class="comm_date"><?php echo str_replace("/", "", date('Y/m/d', strtotime($processing['committed_delivery_date'])));?></span>
                            <?php  echo date('m/d/Y', strtotime($processing['committed_delivery_date'])); } ?>
                            </td>
                            <?php } ?>
                            <!--td><?php 
                            if($processing['processing_complete_date'] == NULL){
                                echo '--' ;
                            }else{
                            echo date('m/d/Y', strtotime($processing['processing_complete_date'])); }?></td-->
                            <!--<td><span class="label label-processing"><i class="fa fa-check"></i><?//= h($this->Custom->modify($processing['status'])) ?></span></td>-->
                            <?php if(in_array('wafer_count', $filters)){ ?>
                                <td><?= h($processing['wafer_count']) ?></td>
                            <?php } ?>
                             <?php  if (in_array($user_main_role_id, Configure::read('order_tag_access'))){ ?>
                                        <?php if(Configure::read('tag_enable') == 0  && !empty($searchtags)){ ?>

                            <td>
                                <?php
                                $tagg = [];
                                foreach ($processing['order_tags'] as $keytag => $valuetag) {

                                    $tagg[] = $valuetag['tag']['tag_name'];
                                }
                                echo implode(', ', $tagg);



                            ?>
                            </td>
                            <?php } ?>
                            <?php } ?>
                            <?php
                                if(in_array('status', $filters)){
                                // below check added as internal registrant can only change status of his own
                                // start Shipper Permission 
                                if($user_main_role_id == 7){ 
                                    $level = count($transport_levels) -1;
                                    if($processing['is_transport_order'] == 1){
                                        foreach($status_new as $s=>$valStatus){
                                            if(in_array($s, $statusNotRequired)){
                                                unset($status_new[$s]);
                                            }
                                        }                                        
                                        //$upcoming_status = $this->Custom->searchUpdatedStatus($processing['id'],$transport_to_id,$processing['site_id'],$transport_to_site_level,$level,$lastTransportSite,$processing['status']);
                                    }else{
                                        $status_new = $shipping_person_statuss;
                                    }
                                    // echo "<pre>";
                                    // print_r($shipping_person_statuss);
                                    // echo "</pre>";
                                    // echo $order_status;
                                    if(in_array($order_status, $shipping_person_status)){ $statuspermit = 'chkprocessing'; ?>
                                        <td class="order-status-change" data-email="<?=$processing['user']['email'];?>" data-order="<?php echo $order_status; ?>" data-id="<?=$processing['order_type'];?>">
                                            <span class="label label-processing <?= $order_status.'_class'?> <?= $statuspermit?>"><i class="fa fa-check"></i>                                    
                                                <?php if($processing['current_site_id'] != 0 &&$processing['current_site_id'] != $processing['site_id'])  {
                                                $status_name =  $status_name.' ('. $sites[$processing['current_site_id']].')';
                                                } ?>
                                                <?= h($this->Custom->modify($status_name)) ?>
                                            </span>
                                            <?php echo $this->Form->control('status', ['required' => false, 'options' => $status_new, 'class' => 'form-control order_status processingchk none', 'value' => $order_status, 'label' => false, 'id' => 'processing_status']); ?>   <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $processing['id'], 'label' => false, 'id' => 'processingorder_id']); ?>
                                            <?php echo $this->Form->control('current_site_id', ['type'=>"hidden",'class'=>"current-site-id", "value"=>$transport_to_id, 'label' => false]); ?>
                                            <?php echo $this->Form->control('site_id', ['type'=>"hidden",'class'=>"site-id", "value"=>$processing['site_id'], 'label' => false]); ?>
                                            <?php echo $this->Form->control('current_site_name', ['type'=>"hidden",'class'=>"current-site-name", "value"=>$transport_to, 'label' => false]); ?>
                                            <?php // echo $this->Form->control('transport_to_site_level', ['type'=>"hidden",'class'=>"transport-to-site-level", "value"=>array_search($transport_to_id,$transport_levels), 'label' => false]); 
                                                echo $this->Form->control('transport_to_site_level', ['type'=>"hidden", 'class'=>"transport-to-site-level","value"=>$transport_to_site_level, 'label' => false]); 
                                            ?>
                                            <?php echo $this->Form->control('transport_level', ['type'=>"hidden",'class'=>"transport-level", "value"=>$processing['transport_level'], 'label' => false]); ?>
                                            <?php echo $this->Form->control('total_transport_level', ['type'=>"hidden", "id" => "total_transport_level".$processing['id'], "value"=>(count($transport_levels) -1), 'label' => false]); ?>
                                            <?php echo $this->Form->control('last_transport_site', ['type'=>"hidden",'class'=>"last_transport_site", "value"=>$lastTransportSite, 'label' => false]); ?>
                                        </td>
                                    <?php } else { ?>
                                        <td><span class="label label-processing <?= $order_status.'_class chkstatusapprover'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($status_name)) ?></span></td>
                                    <?php } ?>
                                    <!-- in_array($processing['status'], $shipping_person_status) -->                                    
                                <?php } else //  end Shipper Permission
                                
                                if ($user_main_role_id == 3) {
                                    /* if($processing['created_by'] != $user['id']) { ?>
                                    <td><span class="label label-processing <?= $order_status.'_class'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($status_name)) ?></span></td> 
                                    <?php  }
                                    else { */ ?>
                                    <td><span class="label label-processing <?= $order_status.'_class chkstatusapprover'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($status_name)) ?></span></td>
                                    <?php // } ?>
                                <?php } 
                                /* else if($this->Custom->changeStatusPermission($processing['id']) == 1){
                                    if($user_main_role_id == 1){
                                        $statuspermit = "chkprocessing";
                                        $admin = "yes";
                                    }else{
                                        $admin = " ";
                                        if($approver_manager == $user['id'] && in_array($processing['order_type'], $billback_order_type) && $processing['status'] == 'pending_manager_approval'){
                                            $statuspermit = 'chkstatusapprover';                
                                        }else if($processing['status'] == 'denied_order'){
                                            $statuspermit = 'chkstatusapprover';
                                        }else{
                                            $statuspermit = "statuspermit";
                                        }
                                        $statuspermit = "statuspermit";
                                    }?>
                                    <td><span class="label label-processing <?= $processing['status'].'_class' .' '. $statuspermit?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($processing['status'])) ?></span>
                                        <?php  if($processing['order_chargeable'] == 1){
                                            $opt = $status_new;
                                        }
                                        else
                                        {
                                            $opt = $noncharge_status;
                                        }
                                        echo $this->Form->control('status', ['required' => false,'admin' => $admin,'options' => $status_new, 'class' => 'form-control order_status processingchk none', 'value' => $processing['status'], 'label' => false, 'id' => 'processing_status']); ?>   <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $processing['id'], 'label' => false, 'id' => 'processingorder_id']); ?>
                                    </td>  
                                <?php } */ else { 
                                    if($approver_manager == $user['id'] && in_array($processing['order_type'], $billback_order_type) && $processing['status'] == 'pending_manager_approval'){
                                        if($user_main_role_id != 1){
                                            $statuspermit = 'chkstatusapprover';
                                        }else{
                                            $statuspermit = 'chkprocessing';
                                        }
                                    }else if($processing['status'] == 'denied_order'){
                                        if($user_main_role_id != 1){
                                            $statuspermit = 'chkstatusapprover';
                                        }else{
                                            $statuspermit = 'chkprocessing';
                                        }
                                    }else{
                                            $statuspermit = 'chkprocessing';
                                    }
                                    if(!in_array($user_main_role_id, Configure::read('status_change_access'))){ 
                                        if($processing['status'] == 'processing') {
                                            $lot_status = explode(',',$processing['lotid_stat']);
                                            $values = array_unique($lot_status);
                                            if (isset($processing['pr_lot_requests'])) {
                                            if(count($processing['pr_lot_requests']) != 0 && (in_array(0,$lot_status) ||in_array(1,$lot_status))) {     
                                                $statuspermit = 'chkstatusapproverpcs';
                                            }
                                          }
                                        }
                                    }
                                    // below check added as accountant can only change status of his own
                                    /*if($processing['created_by'] != $user['id'] && $user_main_role_id == 4){
                                        $statuspermit = 'chkstatusapprover'; 
                                    }*/
                                    ?>
                                    <td class="order-status-change" data-email="<?=$processing['user']['email'];?>" data-order="<?php echo $order_status; ?>" data-id="<?=$processing['order_type'];?>">
                                        <span class="recipe_count" style="display:none"><?php echo $count_reci_id; ?></span>
                                        <span class="label label-processing <?= $order_status.'_class'?> <?= $statuspermit?>"><i class="fa fa-check"></i>
                                        <?php //echo $status_name; exit; ?>   
                                        <?php if($processing['current_site_id'] != 0 &&$processing['current_site_id'] != $processing['site_id'])  {
                                                $status_name =  $status_name.' ('. $sites[$processing['current_site_id']].')';
                                                } ?>
                                        <?= h($this->Custom->modify($status_name)) ?></span>
                                        <?php 
                                        
                                        echo $this->Form->control('status', ['required' => false, 'options' => $status_new, 'class' => 'form-control order_status processingchk none', 'value' => $order_status, 'label' => false, 'id' => 'processing_status']); ?>   <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $processing['id'], 'label' => false, 'id' => 'processingorder_id']); ?>
                                        <input type="hidden" value="<?php echo $order_status ?>" class="currentstatus">
                                        <?php echo $this->Form->control('current_site_id', ['type'=>"hidden",'class'=>"current-site-id", "value"=>$transport_to_id, 'label' => false]); ?>
                                        <?php echo $this->Form->control('site_id', ['type'=>"hidden",'class'=>"site-id", "value"=>$processing['site_id'], 'label' => false]); ?>
                                        <?php echo $this->Form->control('current_site_name', ['type'=>"hidden",'class'=>"current-site-name", "value"=>$transport_to, 'label' => false]); ?>
                                        <?php // echo $this->Form->control('transport_to_site_level', ['type'=>"hidden",'class'=>"transport-to-site-level", "value"=>array_search($transport_to_id,$transport_levels), 'label' => false]); 
                                        echo $this->Form->control('transport_to_site_level', ['type'=>"hidden", 'class'=>"transport-to-site-level","value"=>$transport_to_site_level, 'label' => false]); 
                                        ?>
                                        <?php echo $this->Form->control('transport_level', ['type'=>"hidden",'class'=>"transport-level", "value"=>$processing['transport_level'], 'label' => false]); ?>
                                        <?php echo $this->Form->control('total_transport_level', ['type'=>"hidden", "id" => "total_transport_level".$processing['id'], "value"=>(count($transport_levels) -1), 'label' => false]); ?>
                                        <?php echo $this->Form->control('last_transport_site', ['type'=>"hidden",'class'=>"last_transport_site", "value"=>$lastTransportSite, 'label' => false]); ?>
                                    </td>
                                <?php } ?>
                                <?php } ?>
                                <?php if(in_array('time_at_status', $filters)){    ?>
                                <?php if(in_array($user_main_role_id, Configure::read('status_at_time_access'))) { ?>
                                        <td><span class="comm_date"><?php echo(strtotime($processing['curr_status_time'])); ?></span>
                                        <?php echo h($processing['curr_status_time']); //echo h($processing['modified']); ?></td> 
                                <?php } ?>
                                <?php } ?>
                                <td>
                                <?php /** // code commented as every role user can see edit page */ ?>
                                    <?php /*if($user_main_role_id != 3){ ?>
                                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $processing['id']], ['escape' => false]) ?>
                                    <?php } else if($processing['created_by'] == $user['id'] && ($user_main_role_id == 3)) { ?>
                                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $processing['id']], ['escape' => false]) ?>
                                    <?php } else {  echo $this->Html->link(
                                    '<i class="fa fa-pencil-square" aria-hidden="true" title="Permission Denied"></i>',
                                    'javascript:void(0)',
                                    ['escape' => false]
                                    ); }*/  ?>
                                <?php /** // code commented as every role user can see edit page */ ?>  
                                <?php echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $processing['id']], ['target' => '_blank','escape' => false]) ?>
                                
                                <?php if($view_only != 2){ echo  $this->Html->link(__('<i class="fa fa-retweet" aria-hidden="true" title="Re-Order"></i>'), ['action' => 'reorder', $processing['id']], ['target' => '_blank','escape' => false]); } ?>
                                    <?php if(Configure::read('redo_enable') == 0 && in_array($user_main_role_id,$redo_access)){
                                    echo $this->Html->link(__('<i class="fa fa-rotate-right" aria-hidden="true" title="Redo"></i>'), ['action' => 'redo', $processing['id']], ['target' => '_blank','escape' => false]);
                                    } ?>
                                    <!-- <?= $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View Order"></i>'), ['action' => 'view', $processing['id']], ['class' => 'view_order','data-attr' => $processing['id'],'escape' => false]) ?>     -->
                                    <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete Order"></i>'), ['action' => 'delete', $processing['id']], ['escape' => false, 'confirm' => __('Are you sure you want to delete?', $processing['id'])]) ?>
                            
                                    <?php 
                                
                                if ($user_main_role_id == 3) { ?>
                                
                                <?php } else if($this->Custom->changeStatusPermission($processing['id']) == 1)
                                { ?>
                                        <?php /* 
                                        if (!empty($processing['recipe_groups']) && $processing['recipe_groups'][0]['status'] == 1 && $processing['status'] == 'complete_processing' && $processing['order_details'][0]['recipe_id']){ 
                                            ?> <i class="fa fa-object-group view-group group-ico" id="<?= $processing['recipe_groups'][0]['id']?>" title="View Recipe Group"></i> <?php 
                                        }elseif($processing['status'] == 'complete_processing'){
                                                ?> <i class="fa fa-object-group add-group group-ico" id="<?= $processing['id']?>" title="Add Recipe Group"></i> <?php 
                                        } */ ?>
                                <?php }
                                else { ?>
                                
                                <?php if($processing['order_chargeable'] == 1){
                                    $opt = $status_new;
                                }
                                else
                                {
                                    
                                $opt = ($processing['process_qual_check'] ==1 ) ? $noncharge_status_wse :$noncharge_status;
                                }
                                
                                ?>
                                <?php /*
                                    if (!empty($processing['recipe_groups']) && $processing['recipe_groups'][0]['status'] == 1 && $processing['status'] == 'complete_processing' && $processing['order_details'][0]['recipe_id']){ 
                                        ?> <i class="fa fa-object-group group-ico view-group" id="<?= $processing['recipe_groups'][0]['id']?>" title="View Recipe Group"></i> <?php 
                                    }elseif($processing['status'] == 'complete_processing'){
                                        ?> <i class="fa fa-object-group add-group group-ico" id="<?= $processing['id']?>" title="Add Recipe Group"></i> <?php 
                                    } */?>
                                <?php } ?>

                                <?php if($user_main_role_id == 2){
                                    echo $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View As Requester" style="color: #00a9e0;"></i>'), ['action' => 'edit', $processing['id'],'requester'], ['escape' => false]); 
                                } ?>
                                <?php if($user_main_role_id != 3){ ?>
                                <?php    $space_finder_pdf = Configure::read('space_finder_pdf');
                                    if($space_finder_pdf == 0){ 
                                ?>
                                    <?php if($processing['site_id'] == 2 || $trasnport_crd == 1){ ?>

                                <?php echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $processing['id']], ['escape' => false]) ?>
                    <?php if (!empty($processing['document'])) {
                                    $filename = $processing['document'];
                                    $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                    if(file_exists($filename)){?>
                    <?php echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $processing['document'],'id' => $processing['id'])], ['escape' => false]) ?>
                    <?php }} } }else{
                     echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $processing['id']], ['escape' => false]) ?>
                    <?php if (!empty($processing['document'])) {
                        $filename = $processing['document'];
                        $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                        if(file_exists($filename)){?>
                    <?php echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $processing['document'],'id' => $processing['id'])], ['escape' => false]);
                                                    
                                                } } } } ?> 
                                        </td>
                                        </tr>
                                        <?php
                                        $i++;
                                    endforeach;
                                    ?>
                                </tbody>
                            <?php } else { ?>
                                <tr><td colspan="8">No Processing Orders</td></tr>
                    <?php } 
                    $sort_col = isset($sortCol['field_name']) ? $sortCol['field_name'] : '';?>
                    <input type="hidden" value="<?php echo $sort_col; ?>" class="sorting_column_pro">
                        </table>
                        <div class="paginator" id="processing_order_pag">
                            <ul class="pagination">
                                <?= $this->Paginator->first('<< ') ?>
                                <?= $this->Paginator->prev('< ') ?>
                                <?= $this->Paginator->numbers() ?>
                                <?= $this->Paginator->next(' >') ?>
                                <?= $this->Paginator->last(' >>') ?>
                            </ul>
                            <p>
                            <?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
                        </div>

<script>
    var oTableP = '';
$(document).ready(function () {
     
    $('.processingchk').hide();
    $('.chkprocessing').on('click', function () {
        $(this).next().find("select").show();
        $(this).hide();
    });

    //Sorting columns
    var sortCol = $('.sorting_column_pro').val();
    var orderVal = false;
    if(sortCol){
        orderVal = sortCol.split(",");
    }
    var rowCount = $('#processing tr').length;
    if(rowCount > 1) {
        oTableP = $('#processing').DataTable( {
            order: [],
            searching: false,
            //paging: false,
            info: false,
            // stateSave: true,
            // lengthMenu: [
            //     [20, 40, 60, 80, 100, -1],
            //     [20, 40, 60, 80, 100, 'Show All'],
            // ],
            //pagingType: 'full_numbers', 
            paging: false, 
        });
        if(orderVal){
            oTableP.order(orderVal).draw();
        }
    }
    //change status
//        $('.order_status').on('change', function () {
//            //$("#changeorderstatus").modal('show');return false;
//            var obj = $(this); 
//            var order_id = $(this).parents().next().val();
//            //alert(order_id);
//            var status = $(this).val();
//            var current_site_id = 0;
//            current_site_id = $(this).closest(".order-status-change").find(".current-site-id").val();
//            var site_id = 0;
//            site_id = $(this).closest(".order-status-change").find(".site-id").val();
//            var current_site_name = 0;
//            current_site_name = $(this).closest(".order-status-change").find(".current-site-name").val();
//            var transport_level = 0;
//            transport_level = $(this).closest(".order-status-change").find(".transport-level").val();
//            var transport_to_site_level = 0;
//            transport_to_site_level = $(this).closest(".order-status-change").find(".transport-to-site-level").val();
//            var last_transport_site = 0;
//            last_transport_site = $(this).closest(".order-status-change").find(".last_transport_site").val();
//            var total_transport_level = 0;
//            total_transport_level = $("#total_transport_level" + order_id).val();
//            //$("#changeorderstatus").modal('show');
//            //$('#orderstatusval').val(status);
//            //$('#orderidval').val(order_id);
//            //alert(last_transport_site);
//            var admin = $(this).attr('admin');
//            $noti = "";
//            $title = "";
//            if(admin == "yes"){
//                $noti = "There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.";
//                $title = "Are you sure to change the status?";
//            }else{
//                $noti = "Are you sure to change the status?";
//            }
//            $('.api-loading').show();
//            if(status=="transport_shipping"){
//                $noti = "Are you sure to Transport/Shipping "+current_site_name+"?";
//            }
//            swal({
//                title: $title,
//                text: $noti ,
//                icon: "info",
//                buttons: true,
//            })
//            .then(function(willChange){
//                if (willChange) {
//                    var orderForEmail = obj.parents('td').data('email');
//                    var project_type = obj.parents('td').data('id');
//                    console.log('Email : '+orderForEmail);
//                    console.log('Project Type : '+project_type);
//                    if(project_type==1 && status=='pending_wafer_service_approval'){
//                        console.log('Project Type : '+project_type+', Status : '+status);
//                        var checkSSOStatus = checkSsoOnStatusChange('userPrincipalName', orderForEmail);
//                    }else if(project_type==0 && status=='pending_manager_approval'){
//                        console.log('Project Type : '+project_type+', Status : '+status);
//                        var checkSSOStatus = checkSsoOnStatusChange('userPrincipalName', orderForEmail);
//                    }else{
//                        $('#sso_request_completed').val(1);
//                    }
//                    var myVar =  setInterval(function(){
//                                var sso_request_completed = $('#sso_request_completed').val();
//                                if(sso_request_completed==1){
//                                    clearInterval(myVar); 
//                                    $.ajax({
//                                        method: "POST",
//                                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
//                                        data: {status: status,current_site_id: current_site_id,transport_level:transport_level,site_id:site_id,transport_to_site_level:transport_to_site_level,last_transport_site:last_transport_site,total_transport_level:total_transport_level},
//                                        dataType: 'json',
//                                        success: function (data) {
//                                            $('.api-loading').hide();
//                                            if(data.status == 'success'){
//                                                swal({
//                                                    text: data.msg,
//                                                    icon: "success",
//                                                    dangerMode: false,
//                                                }).then(function(value){
//                                                    location.reload();
//                                                });
//                                            }else{
//                                                swal({
//                                                    text: data.msg,
//                                                    icon: "warning",
//                                                    dangerMode: false,
//                                                }).then(function(value){
//                                                    location.reload();
//                                                });
//                                            }               
//                                                    
//                                        }           
//                                    });
//                                }                             
//                            }, 1000);
//                        
//                    
//                }else{
//                    $('.api-loading').hide();
//                } 
//            });
//        });

});
</script>