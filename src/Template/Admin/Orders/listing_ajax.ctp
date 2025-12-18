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

$cancellation_status = Configure::read('cancellation_status');
$status_for_requestor = Configure::read('status_for_requestor_internal');
$tooltip_request_id_enable = Configure::read('tooltip_request_id_enable');
$user = $this->request->session()->read('Auth.User'); 
$exact_url = parse_url($_SERVER['REQUEST_URI']);
$params = (isset($exact_url['query'])) ? "?".$exact_url['query'] : "";
//if($user_main_role_id != 3) { 
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>

<style>
    /*.input.select {display:none}*/
    .dataTables_filter label { float: right; }
    .none{display: none;}
    #saveSearchModal .modal-content{height: 170px;}
    #userNote{border: 1px solid #EAEAEA;padding: 10px;width: 100%;}
    .label.label-processing{display: inline-block;padding: 5px 5px;}
    .label{float: left;padding: 5px;}
    .order-search {
    float:right;} 
    .comm_date{display: none;}
    .fa.fa-pencil-square-o.duplicate {
            color: #78be2d;
	}

</style>
<?php 
$cls = "fa fa-fw fa-sort";
//$cls = "";
//echo $html; ?>
<table id = "pending" class="table table-striped">
    <?php
    $count = count($pendingOrders);
    if ($count > 0) {
        ?>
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

                <th class="Orders.langhelp"><?= $this->Custom->langSettings('PENDING_ORDER_ACTIONS', $setlanguage) ?> <?= $this->Custom->langtextSettings('PENDING_ORDER_ACTIONS', $setlanguage) ?></th>
            </tr>
        </thead>
        <tbody class="pending_tbody">
            <?php
           // echo '<pre>';print_r($pendingOrders); exit;
            //pr($pendingOrders);
            $i = 1;
            foreach ($pendingOrders as $pending):
                //echo '<pre>';print_r($pending); exit;
                $trasnport_crd = 0;
                $approver_manager = '';
                $count_reci_id = 0;
                if(isset($pending['user']['approver_manager'])){
                    $approver_manager = $pending['user']['approver_manager'];
                }
                if(in_array($pending['order_type'], $billback_order_type)){
                    $status_new = ($pending['process_qual_check'] ==1 ) ?  $status_japan_wse : $status_japan;
                }else{
                    $status_new = ($pending['process_qual_check'] ==1 ) ? $status_wse : $status;
                }

                foreach($pending['order_details'] as $order_detail_key => $order_detail){
                    if($order_detail['recipe_id'] != 0){
                        $count_reci_id++;
                    }  
                }

                //pr($status);
                //pr($pending);
                ($pending['expidite_flag'] == 0) ? $expiditeval = ' ' : $expiditeval = '<span class="color-2"><i class="fa fa-circle" aria-hidden="true"></i> Expedite </span>';
                //echo $expiditeval;
                ($pending['order_chargeable'] == 0) ? $order_chargeable = '<span class="color-3"><i class="fa fa-circle" aria-hidden="true"></i> Non-Chargable</span>' : $order_chargeable = '<span class="color-3"><i class="fa fa-circle" aria-hidden="true"></i> Chargable</span>';
                //echo $order_chargeable;
                $order_delivery = '';
                if(strtotime(date('m/d/y')) > strtotime($pending['desired_date']) && $pending['status'] != 'shipped'){
                    $order_delivery = '<span class="color-1"><i class="fa fa-circle" aria-hidden="true"></i> Late</span>';

                }
                //echo $order_delivery;
                if($tooltip_request_id_enable == 1){ // hover request id showing on redo and reorder
                    $poFlag = '';
                            if(!empty($pending['is_redo'] == 1 || $pending['duplicate_order'] == 1)){
                                $poFlag = '<span class="color-4"><i class="fa fa-circle" aria-hidden="true"></i> '. $pending['order_duplicate_id']['request_id'].'</span>';   
                            }else{
                                $poFlag = '';                    
                            }

                            (empty($pending['lotid'] && $pending['status'] == 'processing' )) ? $Lot_id = '' : $Lot_id = '<span class="color-5"><i class="fa fa-circle" aria-hidden="true"></i>  Lot-id - '.$pending['lotid'].'</span>';
                }
                // $poFlag = '';
                // if($pending['po_recived'] == 1){
                //     $poFlag = '';
                // }else{
                //     $poFlag = '';
                //     // $poFlag = '<span class="color-4"><i class="fa fa-circle" aria-hidden="true"></i> PO Not Recived</span>';
                // }
//                                        if(!empty($pending['required_documents'])){
//                                            $html = '';
//                                            foreach($pending['required_documents'] as $document){
//                                                if($document['name'] == 'Pending PO'){
//                                                    if($document['status'] == "pending"){
//                                                        $poFlag = '<span class="color-4"><i class="fa fa-circle" aria-hidden="true"></i> PO Not Recived</span>';
//                                                    }else{
//                                                        $poFlag = " ";
//                                                    }
//                                                }
//                                            }
//                                        }
                //echo $poFlag;
                //($pending['version'] == 0) ? $order_version = '' : $order_version = $pending['version'];
                ($pending['total_version'] == 0) ? $order_total_version = '' : $order_total_version = '<span class="color-5"><i class="fa fa-circle" aria-hidden="true"></i> Version - '.$pending['total_version'].'</span>';
                //echo $order_version;
                $name =  (!empty($pending['engineer'])) ? $pending['engineer']['first_name']." ".$pending['engineer']['last_name'] : "--";
                ?>
                <?php //print_r($pending); exit; ?>
                <?php $type = ((in_array($user_main_role_id, Configure::read('order_drag_access')) || ($usersiteid == $pending['site_id'] && $pending['is_transport_order'] == 0) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['current_site_id']) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['site_id'] && $pending['current_site_id'] == 0) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['order_drag_access'] == "1")) && (in_array($pending['site_id'], Configure::read('order_drag_site'))) && (in_array($pending['status'], Configure::read('order_drag_status')) || in_array($pending['status_of_current_site_id'], Configure::read('order_drag_status')))) ? "pending" : "not_pending"; ?>

                <?php $pending_class = (in_array($pending['status'], Configure::read('order_drag_status')) || in_array($pending['status_of_current_site_id'], Configure::read('order_drag_status'))) ? "pending_orders" : "" ?>

                <?php $class = ((in_array($user_main_role_id, Configure::read('order_drag_access')) || ($usersiteid == $pending['site_id'] && $pending['is_transport_order'] == 0) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['current_site_id']) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['site_id'] && $pending['current_site_id'] == 0) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['order_drag_access'] == "1")) && (in_array($pending['site_id'], Configure::read('order_drag_site'))) && (in_array($pending['status'], Configure::read('order_drag_status')) || in_array($pending['status_of_current_site_id'], Configure::read('order_drag_status'))) && $pending['engineer_in_charge'] != NULL) ? "tr_droppable enable-drag" : "tr_not_droppable"; ?>

                <?php $permitted_class = (in_array($user_main_role_id, Configure::read('order_drag_access')) || ($usersiteid == $pending['site_id'] && $pending['is_transport_order'] == 0) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['current_site_id']) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['site_id'] && $pending['current_site_id'] == 0) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['order_drag_access'] == "1")) && (in_array($pending['site_id'], Configure::read('order_drag_site'))) ? "permitted" : "not_permitted"; ?>

               <?php $status_drag = (in_array($pending['status'], Configure::read('order_drag_status')) || in_array($pending['status_of_current_site_id'], Configure::read('order_drag_status'))) ? "status_dragged" : ((in_array($user_main_role_id, Configure::read('order_drag_access')) || ($usersiteid == $pending['site_id'] && $pending['is_transport_order'] == 0) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['current_site_id']) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['site_id'] && $pending['current_site_id'] == 0) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['order_drag_access'] == "1") && (in_array($pending['site_id'], Configure::read('order_drag_site'))))  ? "status_not_dragged": ""); ?>

               <?php $site_drag = (!in_array($pending['site_id'], Configure::read('order_drag_site'))) ? "site_not_dragged" : ""; ?>
                <tr sort-id = "<?=$pending['sorting_order']?>" order-id="<?=$pending['id']?>">
                <?php
                    if($pending['order_chargeable'] == 1){
                        $opt = $status_new;
                    }
                    else
                    {
                        $opt = ($pending['process_qual_check'] ==1 ) ? $noncharge_status_wse :$noncharge_status;
                    }
                    $statusList = $opt;
                     // SOC multi site
                    $data = $this->Custom->getTransportSiteData(
                    $pending['order_history'],
                    $pending['site_id'],
                    $pending['recipecount'],
                    //$pending['order_details'],
                    $pending['current_site_id'],
                    $pending['status_of_current_site_id'],
                    $pending['status'],
                    $pending['is_transport_order'],
                    $opt,$sites,$pending['transport_level'],$pending['created_by'],$outsite_japan_allowed_site,$pending['process_qual_check']); 

                    $opt = $data['opt'];



                    $transport_to = $data['transport_to'];
                    $transport_to_id = $data['transport_to_id'];
                    $lastTransportSite = $data['lastTransportSite'];
                    $transport_levels = $data['transport_levels'];
                    $order_status = $data['order_status'];
                    $status_name = $data['status_name'];
                    $order_history_site_id = $data['order_history_site_id'];
                    $transport_to_site_level = $data['transport_to_site_level'];
                    $total_transport_level = (count($transport_levels) - 1);

                    //echo "<pre>"; print_r($data);       
                    //  $transport_to = "";
                    //  $transport_to_id = 0;
                    //  $order_history_site_id = [];
                    //  foreach($pending['order_history'] as $order_history_data){
                    //      $order_history_site_id[] = $order_history_data['current_site_id'];
                    //  }
                    //  //print_r($order_history_site_id); exit;
                    //  $transport_levels = [];
                    //  $transport_levels[] = $pending['site_id'];
                    //  $keys = array_column($pending['order_details'], 'id');
                    //  array_multisort($keys, SORT_ASC, $pending['order_details']);
                    //  $lastTransportSite = $this->Custom->getTransportSite($pending['order_details'],$pending['current_site_id']);
                    //     foreach($pending['order_details'] as $order_detail){
                    //        if(!empty($order_detail['order_site_id'])){
                    //          $transport_levels[] = $order_detail['order_site_id'];
                    //             if(!in_array($order_detail['order_site_id'],$order_history_site_id)){
                    //                 $transport_to = $order_detail['site']['site_name'];
                    //                 $transport_to_id = $order_detail['site']['id'];
                    //                 break;
                    //             }else{
                    //                 if($lastTransportSite != $pending['current_site_id']) {
                    //                     $transport_to = $order_detail['site']['site_name'];
                    //                     $transport_to_id = $order_detail['site']['id'];
                    //                 }
                    //                 else {
                    //                     $transport_to = $sites[$pending['site_id']];
                    //                     $transport_to_id = $pending['site_id'];
                    //                 }
                    //             }
                    //         }
                    //     }
                    //  $status_name = $pending['status'];
                    //  $order_status = $pending['status'];

                    //  if($pending['is_transport_order']==1 ){
                    //      $status_name = $pending['status']." ( ".$sites[$pending['site_id']]." )";
                    //      $sitename = $sites[$pending['site_id']];
                    //      $opt = $this->Custom->multiSiteStatuses($opt,$sitename,$transport_to);
                    //      if(!empty($pending['current_site_id'])){
                    //         if($lastTransportSite == $pending['current_site_id']) {
                    //             $transport_to = "transport_complete";
                    //             $transport_to_id = 0;
                    //          }
                    //          $orderStatus = $pending['status'];
                    //          $current_site_id = $pending['current_site_id'];
                    //          $status_name = $pending['status_of_current_site_id']." ( ".$sites[$current_site_id]." )";
                    //          $order_status = $pending['status_of_current_site_id'];
                    //          $sitename = $sites[$current_site_id];
                    //          $opt = $this->Custom->multiSiteChildStatuses($sitename,$transport_to,$orderStatus, $statusList);

                    //      }   

                    //  }
                     // EOC multi site


                     ?>
                    <?php if(in_array('Site', $filters)){ ?>
                    <td class= "<?php echo $status_drag." ".$permitted_class." ".$class." ".$site_drag?>" order-id="<?=$pending['id']?>" type = "<?php echo $type; ?>" data = "<?php echo $pending_class ?>" >
                    <span class="comm_date"><?php echo $pending['site']['site_name']?></span>
                    <?php 
                    // SOC multi site - is_transport_order==1 is multi site order
                    $flag = ($pending['is_transport_order']==1) ? "united_nation_flag.png": $pending['site']['flag']; 
                    // EOC multi site
                    $title = ($pending['is_transport_order']==1) ? "" :($pending['site']['site_name']);
                    ?>
                    <div class="flagdetails"><img src="<?php echo $this->Url->image('uploads/flags/'.$flag); ?>" width="25" title="<?php  echo $title; ?>">

                        <!-- SOC multi site -->
                            <?php  if($pending['is_transport_order']==1){ 
                                $requestorId = $pending['created_by'];
                                $requestorSite = $this->Custom->getRequestorSite($requestorId);
                                $isOutsiteJapan = $this->Custom->checkIsOutsiteJapan($lastTransportSite);
                                ?>
                                <div class="tooltip-box tooltiptext">
                                    <?php   $transport_to_site_name = $pending['site']['site_name'];
                                        $transport_to_flag = $pending['site']['flag'];
                                        $progress = "tool-process";
                                        $progressIcon = 'fa-refresh';
                                        if(!empty($pending['current_site_id'])){
                                            $progress = "tool-done";
                                            $progressIcon = 'fa-check';
                                        } ?>
                                    <div class="toolflag">
                                        <img width="18" src="<?php echo $this->Url->image('uploads/flags/'.$transport_to_flag); ?>"> <?php echo $transport_to_site_name; ?> 
                                        <span class="tool-icon <?= $progress; ?>"> 
                                        <i class="fa <?= $progressIcon ?>" aria-hidden="true"></i> 
                                        <i class="fa fa-arrow-down aro" aria-hidden="true"></i></span>
                                    </div>
                                    <hr>
                                    <?php
                                    $order_details_count = 0;
                                    foreach($pending['order_details'] as $order_detail_key => $order_detail){
                                        if(!empty($order_detail['order_site_id'])){
                                            $order_details_count++;

                                            if($order_detail['order_site_id'] == 2){
                                                $trasnport_crd = 1;
                                            }
                                        }
                                        if($order_detail['recipe_id'] != 0){
                                                $order_detail_key;
                                        }  
                                    }
                                    $keys = array_column($pending['order_details'], 'id');
                                    array_multisort($keys, SORT_ASC, $pending['order_details']);

                                    $k = 0;
                                    foreach($pending['order_details'] as $order_detail_key => $order_detail){
                                        if(!empty($order_detail['order_site_id'])){
                                            $k++;
                                            $transport_to_site_name = $order_detail['site']['site_name'];
                                            $transport_to_flag = $order_detail['site']['flag'];
                                            $progress = "tool-nostart";
                                            $progressIcon = 'fa-circle';
                                            if($pending['transport_level'] >= 0){
                                            //    echo $pending['transport_level']; echo "--". $k;
                                                if($pending['transport_level'] != $k) {
                                                    if($pending['transport_level'] > $k) {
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
                                            // if($pending['current_site_id']==$order_detail['order_site_id'] && $pending['transport_level'] == -1){
                                            //     $progress = "tool-done";
                                            //     $progressIcon = 'fa-check'; 
                                            // }  
                                            // if($pending['current_site_id']!=$order_detail['order_site_id'] && in_array($order_detail['order_site_id'],$order_history_site_id)){
                                            //     $progress = "tool-done";
                                            //     $progressIcon = 'fa-check';
                                            // } ?>    
                                            <div class="toolflag"><img width="18" src="<?php echo $this->Url->image('uploads/flags/'.$transport_to_flag); ?>"> 
                                                <?php echo  $transport_to_site_name; ?> 
                                                <span class="tool-icon <?= $progress ?>"> 
                                                    <i class="fa <?= $progressIcon ?>" aria-hidden="true"></i> 
                                                    <?php
                                                    if($order_details_count !== $k) { ?>
                                                    <i class="fa fa-arrow-down aro" aria-hidden="true"></i>
                                                    <?php }  
                                                    else { if($pending['transport_level'] == -1) {?>
                                                        <i class="fa fa-arrow-down aro" aria-hidden="true"></i>
                                                    <?php } 
                                                    } ?>
                                                </span>
                                            </div>
                                            <?php if($order_details_count !== $k){ ?>
                                            <hr>
                                            <?php } ?> 
                                            <?php if($order_details_count == $k) {
                                            if($pending['transport_level'] == -1) {  ?>
                                            <hr> <?php } }  
                                        } 
                                    } ?> 
                                    <?php if($pending['transport_level'] == -1) {
                                        $transportSiteName = $outsite_japan_allowed_site['site_name'];$transportSiteFlag = $outsite_japan_allowed_site['flag'];  
                                        $progressbar = ($pending['transport_level'] == -1) ? 1:0;
                                            if($progressbar == 1){
                                            $progress = "tool-process";
                                            $progressIcon = 'fa-refresh';
                                            }
                                            else {
                                            $progress = "tool-nostart";
                                            $progressIcon = 'fa-circle'; 
                                            } ?> 
                                        <div class="toolflag"><img width="18" src="<?php echo $this->Url->image('uploads/flags/'.$transportSiteFlag); ?>"> <?php echo $transportSiteName; ?> <span class="tool-icon <?= $progress ?>"> 
                                        <i class="fa <?= $progressIcon ?>" aria-hidden="true"></i> <div>
                                    <?php  } ?>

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
                    <?php if(in_array('request_id', $filters)){ ?>
                    <td class= "redo_disp <?php echo $status_drag." ".$permitted_class." ".$class." ".$site_drag?>" order-id="<?=$pending['id']?>" type = <?php echo $type; ?> data = "<?php echo $pending_class ?>">

                        <span class="flagdetails">
                            <?= h($pending['request_id']) ?>
                            <div class="tooltiptext"><span class="label1 label-pending <?= $order_status.'_class'?> "><?= h($this->Custom->modify($status_name)) ?></span><?= $order_delivery.' '.$expiditeval.' '.$order_chargeable.' '.$poFlag.' '.$Lot_id?></div>
                        </span>
                        <?php echo $this->Custom->old_request_ids($pending['prev_req_id']);?>
                   <?php if($pending['is_redo'] == 1) { ?>
                        <?php echo $this->Html->link(__('<i class="redo_info" aria-hidden="true" data-id = '.$pending['id'].' title="Redo Order Info"></i>'), ['action' => 'javascript:void(0)'], ['escape' => false]); ?>
                    <?php } ?>
                    </td>
                    <?php } ?>
                    <?php if(in_array('order_title', $filters)){ ?>
                        <td><?= h($pending['program']) ?></td>  
                    <?php } ?>
                    <?php if(in_array('requester', $filters)){ ?>
                        <td><?= h($pending['user']['first_name']) . ' ' . h($pending['user']['last_name']) ?></td>
                    <?php } ?>

                    <?php if(in_array('owner', $filters)){ ?>
                        <td class="owner_row"><?php if($name == "--") { ?>
                        <span class="add_owner">----</span>
                            <?php 
                            if(in_array($user_main_role_id, array(1,2,5))) {
                                $add_moore = 'add_order_owner';
                                if($pending['status'] == 'customer_hold'){
                                    $add_moore = 'not_clickable_btn';    
                                }

                            echo $this->Html->link(__('<i class="fa fa-plus '.$add_moore.' aria-hidden="true" data-id = '.$pending['id'].' title="Add Owner"></i>'), ['action' => 'javascript:void(0)'], ['escape' => false]);
                        } }else{
                        echo $name; } ?> 
                        </td>
                    <?php } ?>
                    <?php if(in_array('request_date', $filters)){ ?>
                        <td><?php if($pending['created'] == NULL){
                            echo '--' ;
                        }else{ ?>
                            <span class="comm_date"><?php echo str_replace("/", "", date('Y/m/d', strtotime($pending['created'])));?></span>
                        <?php echo date('m/d/Y', strtotime($pending['created'])); } ?>
                        </td>
                    <?php } ?>
                    <?php if(in_array('committed_delivery_date', $filters)){ ?>
                        <td class="comm_date_row"><?php if($pending['committed_delivery_date'] == NULL){ ?>
                            <span class="add_comm">----</span>
                            <?php 
                            if(in_array($user_main_role_id, array(1,2,5))) {

                                $add_comm_date = 'add_comm_date';
                                if ($pending['status'] == 'customer_hold') {
                                    $add_comm_date = 'not_clickable_btn';
                                }
                            echo '<a href="#"><i class="fa fa-plus '.$add_comm_date.'" aria-hidden="true" data-id="'.$pending['id'].'" title="Add Committed Delivery Date"></i></a>';    


                            // echo $this->Html->link(__('<i class="fa fa-plus add_comm_date" aria-hidden="true" data-id = '.$pending['id'].' title="Add Committed Delivery Date"></i>'), ['action' => ''], ['escape' => false]);
                        }}else{ ?>
                            <span class="comm_date"><?php echo str_replace("/", "", date('Y/m/d', strtotime($pending['committed_delivery_date'])));?></span>
                            <?php echo date('m/d/Y', strtotime($pending['committed_delivery_date'])); } ?>
                        </td>
                    <?php } ?>
                    
                    <!--td><?php 
                    if($pending['processing_complete_date'] == NULL){
                        echo '--' ;
                    }else{
                    echo date('m/d/Y', strtotime($pending['processing_complete_date'])); }?>
                    </td-->
                    <!--<td><span class="label label-pending"><i class="fa fa-check"></i><?//= h($this->Custom->modify($pending['status'])) ?></span></td>-->
                    <?php if(in_array('wafer_count', $filters)){ ?>
                        <td><?= h($pending['wafer_count']) ?></td>   
                    <?php } ?>

                    <?php  if (in_array($user_main_role_id, Configure::read('order_tag_access'))){ ?> 
                         <?php if(Configure::read('tag_enable') == 0 && !empty($searchtags)){ ?>
                    <td>
                        <?php
                        $tagg = [];
                        foreach($pending['order_tags'] as $keytag => $valuetag){
                            
                            $tagg[] = $valuetag['tag']['tag_name'];
                        }
                        echo implode(', ',$tagg);
                    ?>
                    </td>
                        <?php } ?>
                        <?php } ?>
                    <?php
                    if(in_array('status', $filters)){
                        // start Shipper Permission 
                        if($user_main_role_id == 7){
                            ?>
                            <td data-email="<?=$pending['user']['email'];?>" data-order="<?php echo $order_status; ?>" data-id="<?=$pending['order_type'];?>">
                                <span class="label label-pending chkstatusapprover <?= $order_status.'_class'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($status_name)) ?></span>                                
                            </td>
                        <?php } else //  end Shipper Permission
                        if ($user_main_role_id == 3) {
                        //    if(in_array($pending['status'], $internal_registrant_status) && $pending['version'] <= 2)
                            if(in_array($pending['status'], $internal_registrant_status)){                                
                                if(array_key_exists($pending['status'],$status_for_requestor)){
                                    $cancellation_status = array_merge($status_for_requestor,$cancellation_status);
                                }else{
                                    $cancellation_status1[$pending['status']] = $pending['status'];
                                    $cancellation_status = array_merge($cancellation_status1,$cancellation_status);
                                }

                                if($approver_manager == $user['id'] && in_array($pending['order_type'], $billback_order_type) && $pending['status'] == 'pending_manager_approval'){                
                                    $statuspermit = 'chkstatusapprover';                
                                //}else if($this->Custom->changeStatusPermission($pending['id']) == 0){
                                    //$class = 'chkpending';
                                }else{
                                    $class = 'chkpending';
                                    //$class = 'statuspermit';
                                }
                                ?>
                                    <td data-email="<?=$pending['user']['email'];?>" data-order="<?php echo $order_status; ?>" data-id="<?=$pending['order_type'];?>">
                                    <?php if($pending['created_by'] == $user['id'] && ($user_main_role_id == 3)) { ?>
                                        <span class="label label-pending <?= $pending['status'].'_class'?> <?= $class?>">
                                            <i class="fa fa-check"></i><?= h($this->Custom->modify($pending['status'])) ?>
                                        </span>
                                            <?php 	echo $this->Form->control('status', ['required' => false, 'options' => $cancellation_status, 'class' => 'form-control  order_status pendingchk none', 'value' => $pending['status'], 'label' => false, 'id' => 'pending_status']); ?> 
                                            <?php } 
                                            else { ?>
                                            <span class="label label-pending <?= $pending['status'].'_class'?> chkstatusapprover "><i class="fa fa-check"></i><?= h($this->Custom->modify($pending['status'])) ?></span>
                                        <?php } ?>
                                        <?php echo $this->Form->control('pendingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $pending['id'], 'label' => false, 'id' => 'pendingorder_id']); ?>
                                    </td>

                                    <?php  } else { ?>
                                <td>
                                    <span class="label label-pending chkstatusapprover <?= $order_status.'_class'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($status_name)) ?></span>
                                </td>
                            <?php }  ?>

                        <?php } else if($pending['status'] == 'draft_order' && $this->Custom->changeStatusPermission($pending['id']) == 1){ 
                            //echo "hello";
                            /*if($approver_manager == $user['id'] && in_array($pending['order_type'], $billback_order_type)){
                                if($user_main_role_id != 1){
                                    $statuspermit = 'chkstatusapprover';
                                }else{
                                    $statuspermit = 'chkpending';
                                }
                            }else{
                                    $statuspermit = 'chkpending';
                            }*/
                            $statuspermit = 'chkpending';
                            // below check added as accountant can only change status of his own
                            /*if($pending['created_by'] != $user['id'] && $user_main_role_id == 4){
                               $statuspermit = 'chkstatusapprover'; 
                            }*/
                            ?>
                            <td data-email="<?=$pending['user']['email'];?>"  data-order="<?php echo $order_status; ?>" data-id="<?=$pending['order_type'];?>">
                                <span class="label label-pending <?= $pending['status'].'_class'?> <?= $statuspermit?>">
                                    <i class="fa fa-check"></i><?= h($this->Custom->modify($pending['status'])) ?>
                                </span>
                                <?php 

                                    $opt = $pending_wafer_status;
                                    echo $this->Form->control('status', ['required' => false, 'options' => $opt, 'class' => 'form-control  order_status pendingchk none', 'value' => $pending['status'], 'label' => false, 'id' => 'pending_status']); ?>         
                                    <?php echo $this->Form->control('pendingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $pending['id'], 'label' => false, 'id' => 'pendingorder_id']); ?>
                            </td>                                 
                            <!--td><span class="label label-pending statuspermit"><i class="fa fa-check"></i><?= h($this->Custom->modify($pending['status'])) ?></span></td-->
                        <?php } 
                        /*
                        else if($this->Custom->changeStatusPermission($pending['id']) == 1){
                            if($user_main_role_id == 1){
                                $statuspermit = "chkpending";
                                $admin = "yes";
                            }else{
                                $admin = " ";
                                if($approver_manager == $user['id'] && in_array($pending['order_type'], $billback_order_type) && $pending['status'] == 'pending_manager_approval'){
                                    $statuspermit = 'chkstatusapprover';                
                                }else if($pending['status'] == 'denied_order'){
                                    $statuspermit = 'chkstatusapprover';
                                }else{
                                    $statuspermit = "statuspermit";
                                }            
                            }
                            ?>
                            <td>
                                    <span class="label label-pending <?= $pending['status'].'_class'.' '. $statuspermit ?>">
                                            <i class="fa fa-check"></i><?= h($this->Custom->modify($pending['status'])) ?>
                                    </span>
                                            <?php 
                                    if($pending['order_chargeable'] == 1){
                                    $opt = $status_new;
                                }
                                else
                                {
                                    $opt = $noncharge_status;
                                }
                                echo $this->Form->control('status', ['required' => false,'admin' => $admin, 'options' => $opt, 'class' => 'form-control  order_status pendingchk none', 'value' => $pending['status'], 'label' => false, 'id' => 'pending_status']); ?>         <?php echo $this->Form->control('pendingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $pending['id'], 'label' => false, 'id' => 'pendingorder_id']); ?>
                            </td>

                        <?php } */ 
                        else { 
                            if($approver_manager == $user['id'] && in_array($pending['order_type'], $billback_order_type) && $pending['status'] == 'pending_manager_approval'){
                                if($user_main_role_id != 1){
                                    $statuspermit = 'chkstatusapprover';
                                }else{
                                    $statuspermit = 'chkpending';
                                }
                            }else if($pending['status'] == 'denied_order'){
                                if($user_main_role_id != 1){
                                    $statuspermit = 'chkstatusapprover';
                                }else{
                                    $statuspermit = 'chkpending';
                                }
                            }
                            else if($pending['status'] == 'customer_hold'){ 
                                    $statuspermit = 'chkpending';
                                    $cusOpt = $this->Custom->getCustomerHoldOptions($pending['id']);
                                    $opt = $cusOpt;
                                    //echo $this->Form->control('status', ['required' => false, 'options' => $cusOpt, 'class' => 'form-control  order_status pendingchk none', 'value' => $order_status, 'label' => false, 'id' => 'pending_status']); 
                            }
                            else{
                                $statuspermit = 'chkpending';
                            }
                            // below check added as accountant can only change status of his own
                            /*if($pending['created_by'] != $user['id'] && $user_main_role_id == 4){
                               $statuspermit = 'chkstatusapprover'; 
                            }*/
                            if(!in_array($user_main_role_id, Configure::read('status_change_access'))){
                                if($pending['status'] == 'pending_start') {
                                    if(count($pending['pr_lot_requests']) != 0 && $pending['pr_lot_requests'][0]['is_completed'] != 1) {
                                        $statuspermit = 'chkstatusapproverpcs';
                                    }
                                }
                                if($pending['status'] == 'processing') {
                                    $lot_status = explode(',',$pending['lotid_stat']);
                                    if(count($pending['pr_lot_requests']) != 0 && in_array(0,$lot_status)) {     
                                        $statuspermit = 'chkstatusapproverpcs';
                                    }
                                }
                            }
                            ?>
                            <td class="order-status-change" data-email="<?=$pending['user']['email'];?>" data-order="<?php echo $order_status; ?>" data-id="<?=$pending['order_type'];?>">
                                <span class="recipe_count" style="display:none"><?php echo $count_reci_id; ?></span>
                                <span class="comm_date"><?php echo $order_status; ?></span>
                                <span class="label label-pending <?= $order_status.'_class'?> <?= $statuspermit?> order_status_class">
                                    <i class="fa fa-check"></i>
                                    <?= h($this->Custom->modify($status_name)) ?>
                                </span>
                                <?php
                                    if(!in_array($user_main_role_id, Configure::read('order_customer_hold_option'))){  //  customer_hold only for 1,2,5 roles
                                        unset($opt['customer_hold']);
                                    }
                                
                                echo $this->Form->control('status', ['required' => false, 'options' => $opt, 'class' => 'form-control  order_status pendingchk none', 'value' => $order_status, 'label' => false, 'id' => 'pending_status']); ?>    

                                <?php echo $this->Form->control('pendingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $pending['id'], 'label' => false, 'id' => 'pendingorder_id']); ?>

                                <input type="hidden" value="<?php echo $order_status ?>" class="currentstatus">

                                <?php echo $this->Form->control('site_id', ['type'=>"hidden",'class'=>"site-id", "value"=>$pending['site_id'], 'label' => false]); ?>
                                <?php echo $this->Form->control('current_site_id', ['type'=>"hidden",'class'=>"current-site-id", "value"=>$transport_to_id, 'label' => false]); ?>
                                <?php echo $this->Form->control('current_site_name', ['type'=>"hidden",'class'=>"current-site-name", "value"=>$transport_to, 'label' => false]); ?>
                                <?php //echo $this->Form->control('transport_to_site_level', ['type'=>"hidden", 'class'=>"transport-to-site-level","value"=>array_search($transport_to_id,$transport_levels), 'label' => false]); 
                                echo $this->Form->control('transport_to_site_level', ['type'=>"hidden", 'class'=>"transport-to-site-level","value"=>$transport_to_site_level, 'label' => false]); 
                                ?>
                                <?php echo $this->Form->control('transport_level', ['type'=>"hidden",'class'=>"transport-level", "value"=>$pending['transport_level'], 'label' => false]); ?>
                                <?php echo $this->Form->control('total_transport_level', ['type'=>"hidden",  "id" => "total_transport_level".$pending['id'],"value"=>$total_transport_level, 'label' => false]); ?>
                                <?php echo $this->Form->control('last_transport_site', ['type'=>"hidden",'class'=>"last_transport_site", "value"=>$lastTransportSite, 'label' => false]); ?>
                            </td>                            
                        <?php } ?>
                    <?php } ?>
                     <?php if(in_array('time_at_status', $filters)){ ?>
                        <?php if(in_array($user_main_role_id, Configure::read('status_at_time_access'))) { ?>
                            <td>
                                <span class="comm_date"><?php echo(strtotime($pending['curr_status_time'])); ?></span>   
                                <?php echo $pending['curr_status_time']; echo  h($pending['modified']) ?></td> 
                        <?php } ?>
                    <?php } ?>

                        <td class="actions">
                        <?php /** code commented as every role user can see edit page */ ?>
                            <?php /*if($user_main_role_id != 3){ ?>
                            <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $pending['id']], ['escape' => false]) ?>
                            <?php } else if($pending['created_by'] == $user['id'] && ($user_main_role_id == 3)) { ?>
                                <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $pending['id']], ['escape' => false]) ?>
                            <?php } else {  
                                echo $this->Html->link('<i class="fa fa-pencil-square" aria-hidden="true" title="Permission Denied"></i>','javascript:void(0)',['escape' => false]);
                                }*/ ?>
                            <?php /** // code commented as every role user can see edit page */ ?>
                            <?php echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $pending['id']], ['target' => '_blank','escape' => false]) ?>
                            
                            <?php if($view_only != 2){  echo  $this->Html->link(__('<i class="fa fa-retweet" aria-hidden="true" title="Re-Order"></i>'), ['action' => 'reorder', $pending['id']], ['target' => '_blank','escape' => false]); ?>
                            <?php
                             if(Configure::read('redo_enable') == 0 && in_array($user_main_role_id,$redo_access)){                                
                                echo $this->Html->link(__('<i class="fa fa-rotate-right" aria-hidden="true" title="Redo"></i>'), ['action' => 'redo', $pending['id']], ['target' => '_blank','escape' => false]);
                            }  }?>
                            <?php //$this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View Order"></i>'), ['action' => 'view', $pending['id']], ['class' => 'view_order','data-attr' => $pending['id'],'escape' => false]); ?>    
                            <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete Order"></i>'), ['action' => 'delete', $pending['id']], ['escape' => false, 'confirm' => __('Are you sure you want to delete?', $pending['id'])]); ?>

                            <?php if($user_main_role_id == 2){
                                echo $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View As Requester" style="color: #00a9e0;"></i>'), ['action' => 'edit', $pending['id'],'requester'], ['escape' => false]); 
                                } ?>
                            <?php if($user_main_role_id != 3){ 
                                $space_finder_pdf = Configure::read('space_finder_pdf');
                                
                                if($space_finder_pdf == 0){ 
                                if($pending['site_id'] == 2 || $trasnport_crd == 1){ 
                                     ?>
                                
                            <?php echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $pending['id']], ['escape' => false]) ?>
                            <?php if (!empty($pending['document'])) {
                                            $filename = $pending['document'];
                                            $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                            if(file_exists($filename)){?>
                            <?php echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $pending['document'],'id' => $pending['id'])], ['escape' => false]) ?>
                            <?php }} } }else{

                               
                            echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $pending['id']], ['escape' => false]) ?>
                            <?php if (!empty($pending['document'])) {
                                            $filename = $pending['document'];
                                            $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                            if(file_exists($filename)){
                             echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $pending['document'],'id' => $pending['id'])], ['escape' => false]); 


                            }  } } }?>

                            <?php if(isset($pending['order_lot_details'])) {?>
                            <?php if(($pending['status'] == 'pending_start' || $pending['status_of_current_site_id'] == 'pending_start') && (count($pending['pr_lot_requests']) == 0) || (isset($pending['pr_lot_requests'][0]) && $pending['pr_lot_requests'][0]['status'] == 2)) { ?>
                            <?php // $str = $this->Custom->getBuDetail($pending['bu_id']); ?>
                            <?php  if(isset($pending['order_lot_details'])) { ?>
                            <?php echo '<a href="javascript:void(0)"><i class="fa fa-send-o generate_input" aria-hidden="true" data-lot = "'.count($pending['order_lot_details']).'" data-id="'.$pending['id'].'" title="Generate Lot Input" id="generate_input_'.$pending['id'].'"></i></a>';    

                            // echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Generate Lot Input"></i>'), ['action' => 'download','?' => array('document' => $pending['document'],'id' => $pending['id'])], ['escape' => false]) ?>
                            <?php } } } ?>
                        </td>

                </tr>
                <?php
                $i++;
            endforeach; 
            ?>
        </tbody>
    <?php } else { ?>
        <tr><td colspan="8">No Pending Orders</td></tr>
    <?php } 
    $sort_col = isset($sortCol['field_name']) ? $sortCol['field_name'] : ''; ?>
    <input type="hidden" value="<?php echo $sort_col; ?>" class="sorting_column">
</table>
<div class="paginator" id="pending_order_pag">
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
    var oTable = '';
    $(document).ready(function () {
        
        $('.pendingchk').hide();
        $('.not_clickable_btn').on('click', function (e) {       
             e.preventDefault()
            swal({
                text: "Cannot be added, when status is customer hold",
                icon: "warning",
            });
            return false;   
        })


        $('.chkpending').on('click', function () {   
            // if($(this).hasClass('customer_hold_class')){
            //     $(this).prev().find("select").show();
            //     $(this).hide();
            // }
            // else{
                //$(this).next().find("select").removeAttr('hidden');
                $(this).next().find("select").show();
                $(this).hide();
            //}
        });
        //Sorting columns
        var sortCol = $('.sorting_column').val();
        var orderVal = sortCol.split(","); 
        var orderVal = false;
        if(sortCol){
            orderVal = sortCol.split(",");
        }
        
        //alert(orderVal);
        var rowCount = $('#pending tr').length;
        if(rowCount > 1) {
            oTable = $('#pending').DataTable( {
                 "bSort": false,
                // lengthMenu:   [
                //     [20, 40, 60, 80, 100, -1],
                //     [20, 40, 60, 80, 100, 'Show All'],
                // ],
            //     //sLengthMenu: "Display _MENU_ records",
                searching: false, 
            //     /*"StateSave": true,
            //     "fnStateSave": function (oSettings, oData) {
            //         localStorage.setItem('pending', JSON.stringify(oData));
            //     },
            //     "fnStateLoad": function (oSettings) {
            //         return JSON.parse(localStorage.getItem('pending'));
            //     },*/
                // pagingType: 'full_numbers',
               //  stateSave: true,
            //     //pagingType: 'full_numbers', 
            //     //pageLength : 20,
                 info: false,
                 paging: false,
             });
            if(orderVal){
                oTable.order(orderVal).draw();
            }
            
        }

        
        //oTable.order([1, 'asc']).draw();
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
//                                                    var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
//                                                    if(filter[1]){
//                                                        filter = filter[1];
//                                                    }else{
//                                                        filter = '';
//                                                    }
//                                                    listingCheck(filter);
//                                                    
//                                                    //location.reload();
//                                                });
//                                            }else{
//                                                swal({
//                                                    text: data.msg,
//                                                    icon: "warning",
//                                                    dangerMode: false,
//                                                }).then(function(value){
//                                                    //location.reload();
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
    /** sort start */
    $(".not_permitted").draggable({
        start: function (event, ui) {
            swal({
                    text: "You don't have the permission to sort the order.",
                    icon: "info",
                });
        }
    });
    $(".status_not_dragged").draggable({
        start: function (event, ui) {
            swal({
                    text: "This status cannot be sorted.",
                    icon: "info",
                });
        }
    });
    $(".site_not_dragged").draggable({
        start: function (event, ui) {
            swal({
                    text: "This site's order cannot be sorted.",
                    icon: "info",
                });
        }
    });
    $(".tr_not_droppable").draggable({ 
        revert: 'invalid',
        reverting: function () {
          
        },
        stop: function (event) {
            if (event.reverted) {
          
            }
        }

    });
    /** sort end */
    // $(".pending_tbody").sortable({
    //     items: ".tr_not_droppable",
    //     start: function (event, ui) {

    //         //console.log(totalRowLeft, lotNumberChange, "--2nd");
    //         // if (totalRowLeft == 1 && parseInt(lotNumberChange) == 1) {
    //         //console.log($(this).parents('.lotTableContainer').find('.lotNumber').text());
    //         swal({
    //             text: "You can not move last row of first lot.",
    //             icon: "error",
    //         });
    //         //alert("You can not move last row of first lot.");
    //         return true;
    //         // }
    //         //console.log("add Start lenght: " + totalRowLeft);
    //     },
    // });
    /** sort start */
    $(".pending_tbody").sortable({
        //items: "tr:not(.tr_not_droppable)",
        connectWith: ".pending_tbody",
        handle: '.enable-drag',
        // start: function (event, ui) {
        //     totalRowLeft = $(this).parents('.lotTableContainer').find('tbody tr').length - 1;
        // },
        stop: function (event, ui) {
            var draggedRowID = ui.item.attr("sort-id");
            var draggedRowOrderID = ui.item.attr("order-id");
            var parentRowID = ui.item.prev().attr("sort-id");
            var parentRowOrderID = ui.item.prev().attr("order-id");
            var childRowID = ui.item.next().attr("sort-id");
            var childRowOrderID = ui.item.next().attr("order-id");
            //console.log(id1);
            //arrayID = [];
            //var i = 1;
            // $("tbody.pending_tbody > tr").each(function () {
            //     var order_id = $(this).find("td:eq(1)").attr('order-id');
            //     var type = $(this).find("td:eq(1)").attr('data');
            //     if(type == "pending_orders") {

            //         arrayID.push(order_id);
            //         $(this).find("td:eq(1)").text(i);
            //         i++;
            //     }
            // });
            $.ajax({
                type: "post",
                url: base_url + "/admin/orders/sortOrderListing",
                data: { draggedRowID: draggedRowID, parentRowID: parentRowID, draggedRowOrderID: draggedRowOrderID, childRowID: childRowID, parentRowOrderID: parentRowOrderID, childRowOrderID: childRowOrderID },
                dataType: 'json',
                success: function (data) {
                    var i = 0;
                   
                }
            });
        },
        //update: function (event, ui) {
        //    var id = ui.item.attr("sort-id");
        //    console.log(id);
        //}
    });
    $(document).ready(function() {
    //$('#pending').DataTable().order([0, 'desc']).draw();

        $('.generate_input').on('click', function () {       
            var id = $(this).attr('data-id');
            var lotcount = $(this).attr('data-lot');
            var ele = '#generate_input_'+id;
            var owner = $(this).closest('tr').find('.owner_row').text();
            var comm_date = $(this).closest('tr').find('.comm_date_row').text();
            /*if($.trim(comm_date) === "----") {
                swal({
                text: "Please add committed delivery date.",
                icon: "info",
            });
            return false;  
            }
            if($.trim(owner) === "----") {
                swal({
                text: "Please add engineer in charge.",
                icon: "info",
            });
            return false;  
            }*/
            $.ajax({
                type: "POST",
                url: base_url + "admin/orders/getOrderDataPcs/",
                data: "id="+id,
                async: false,
                dataType: 'json',
                success: function(data)
                {
                    if(data.status == 'error'){
                        swal({
                            text: data.msg,
                            icon: "warning",
                            dangerMode: false,
                        })
                        return false;
                    }
                    else {
                        swal({
                            text: "Are you sure you want to generate Lot Input Request?",
                            icon: "info",
                            buttons: ["No", "Yes"],
                        })
                        .then(function(willChange){
                            if (willChange) {
                                $.ajax({
                                    type: "POST",
                                    url: base_url + "/production/lot-requests/saveorderrequest",
                                    data: "id="+id,
                                    dataType: 'json',
                                    success: function(data)
                                    {
                                        if(data.status == 'success'){
                                            // swal({
                                            //     text: data.msg,
                                            //     icon: "success",
                                            //     dangerMode: false,
                                            // })
                                            if(lotcount == 1) {
                                                window.open(base_url + "production/lot-requests/edit/" + data.id + "/0/" +id, '_blank');
                                                //window.location.href = base_url + "production/lot-requests/edit/" + data.id + "/0/" +id;
                                            }
                                            else {
                                                //window.open( base_url + "production/gwsorder/"  + id, '_blank');
                                                window.open(base_url + "production/lot-requests/edit/" + data.id + "/0/" +id, '_blank');
                                                //window.location.href = base_url + "production/gwsorder/" + id;
                                            }
                                            $(ele).hide();
                                            $(ele).closest('tr').find('.order_status_class').addClass("chkstatusapproverpcs");
                                        }
                                    }

                                });
                            }
                        });
                    }
                }


            });

            
        });
    });
</script>

