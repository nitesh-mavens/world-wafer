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
?>
<style>
    .dataTables_filter label { float: right; }
    .none{display: none;}
    #saveSearchModal .modal-content{height: 170px;}
    #userNote{border: 1px solid #EAEAEA;padding: 10px;width: 100%;}
    .label.label-processing{display: inline-block;padding: 5px 5px;}
    .label{float: left;padding: 5px;}
    .order-search {
    float:right;} 
</style>
<input type="hidden" id="sso_request_completed" value="0">
<?php $user = $this->request->session()->read('Auth.User'); 
$exact_url = parse_url($_SERVER['REQUEST_URI']);
$params = (isset($exact_url['query'])) ? "?".$exact_url['query'] : "";
//if($user['user_role_id'] != 3) { 
?>
<div class="wrapper-content-inner animated fadeInRight search-main search-main-index">
<div class="advance-serach">
<button type="button" class="btn btn-info btn-sm text-right adv-button" data-toggle="collapse" data-target="#demo" title = <?php echo $this->Custom->getLangHelpTextSettings('ORDER_ADVANCED_SEARCH_BUTTON', $setlanguage)?> > <?php echo $this->Custom->langSettings('ORDER_ADVANCED_SEARCH_BUTTON', $setlanguage) ?> </button>

<div class="collapse" id="demo">
 <div class="row search-margin">
 
   
  
 <?= $this->Form->create(null, ['class' => 'form-horizontal text-left','id' => 'searchForm','type'=>'get']) ?>

                    <div class="col-lg-2 search-box-height">
                        <div class="form-group search-mar">
                            <?php if(isset($searchordersiteid)){
                                    $searchordersiteids =  $searchordersiteid;
                                }else{
                                    $searchordersiteids =  '';
                                }
                            ?> 
                            <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchordersiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                        </div>

                    </div>
                    
                    <div class="col-md-2 search-box-height"> 
                        <input type="text" value="<?php if(isset($search_orderid)){echo $search_orderid;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$setlanguage) ?>" id="search_orderid" name="search_orderid" class=" form-control"> 
                    </div>
                    <div class="col-md-2 search-box-height"> 
                     <input type="text" value="<?php if(isset($search_program)){echo $search_program;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM',$setlanguage) ?>" id="search_program" name="search_program" class=" form-control"> 
                     </div>
                     <div class="col-md-2 search-box-height">
                    <div class="form-group search-mar">
                        <?php
                        if (isset($requestor)) {
                            $valrole = $requestor;
                        } else {
                            $valrole = '';
                        }
                        ?>
                        <?php echo $this->Form->control('requestor', ['required' => false, 'options' => $requestor_array, 'class' => 'chosen-select form-control', 'value' => $valrole, 'label' => false, 'empty' => $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUESTER',$setlanguage)]); ?>
                    </div>
                    </div>
                    <div class="col-md-2 search-box-height">
                    <div class="form-group search-mar">
                        <?php
                        if (isset($owner)) {
                            $valown = $owner;
                        } else {
                            $valown = '';
                        }
                        ?>
                        <?php echo $this->Form->control('owner', ['required' => false, 'options' => $owner_array, 'class' => 'form-control ', 'value' => $valown, 'label' => false, 'empty' => $this->Custom->langSettings('ORDER_MANAGE_FIELD_OWNER',$setlanguage)]); ?>
                    </div>
                    </div>
                    <div class="col-md-2 search-box-height" id="data_1">
                        <div class="form-group" >
                            <div class="input-group date more-padd">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?php if(isset($search_requestdate)){echo $search_requestdate;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $setlanguage) ?>" id="search_requestdate" name="search_requestdate">
                            </div>
                        </div>
                    </div> 
                     
                <div class="col-md-2 search-box-height">
                <div class="form-group search-mar">
                    <?php
                    if (isset($orderstatus)) {
                        $valstatus = $orderstatus;
                    } else {
                        $valstatus = '';
                    }
                    $showstatus = ($user['user_role_id'] == 4) ? $accountant_status : $status_all;
                    ?>
                    <?php echo $this->Form->control('orderstatus', ['required' => false, 'options' => $showstatus, 'class' => 'form-control ', 'value' => $valstatus, 'label' => false, 'empty' => $this->Custom->langSettings('COMMON_STATUS',$setlanguage)]); ?>
                </div>
                </div>
                <div class="col-md-2 search-box-height"> 
                     <input type="text" value="<?php if(isset($search_project)){echo $search_project;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_FIELD_PROJECT',$setlanguage) ?>" id="search_program" name="search_project" class=" form-control"> 
                </div>
     <div class="col-md-2 search-box-height">
                    <div class="form-group search-mar">
                            <?php
                            $styleforstatus = "none";
                            if (isset($search_organization)) {
                                $valorg = $search_organization;
                                if($search_organization){
                                    $styleforstatus = '';
                                }
                                
                            } else {
                                //$valorg = ($user['business_unit']) ? $user['business_unit'] : "";
                                $valorg = '';
                            }
                            ?>
                            <?php echo $this->Form->control('search_organization', ['required' => false, 'options' => $organization, 'class' => 'form-control ','id' => 'search-organization', 'value' => $valorg, 'label' => false, 'empty' => $this->Custom->langSettings('USER_FIELD_ORGANIZATION',$setlanguage)]); ?>
                        </div>
                        </div>
                        <div class="col-md-2" id="searchStatus" style="display:<?= $styleforstatus ?>">
                            <div class="form-arrow">

                                <?php if(isset($searchstatus)){
                                    $valstatus =  $searchstatus;
                                }else{
                                    $valstatus =  '';
                                }
                                ?> 
                                <?php echo $this->Form->control('status', ['required'=>false,'options'=>$getstatus,'class' => 'form-control' ,'id' => 'depstatus','value' => $valstatus, 'label' => false]); ?>
                            </div>
                        </div>
                        <?php
                        $style = "none";
                        if(!empty($valorg) || $valorg != ''){
                            $style = "";
                        }
                        ?>
                    <div class="col-md-2 search-box-height" id="searchDepartment" style="display:<?= $style ?>">
                    <div class="form-group search-mar">
                            <?php
                            if(isset($_GET['clear'])){
                                $valdprt = "";  
                            }
                            else if (isset($search_department)) {
                                $valdprt = $search_department;
                            } else {
                                if(!in_array($user['user_role_id'],array(1,5))) {
                                $valdprt = ($user['department']) ? $user['department'] : "";
                                }
                                else
                                {
                                $valdprt = "";  
                                }
                            }
                            //$department  = array(); //redifined 
                            ?>
                            <?php if(isset($sortedDepartments)){
                                $valsortedDepartments =  $sortedDepartments;
                                }else{
                                    $valsortedDepartments =  array();
                                } ?> 
                            <?php echo $this->Form->control('search_department', ['required' => false, 'options' => $valsortedDepartments, 'class' => 'form-control ','id' => 'search-department','value' => $valdprt, 'label' => false, 'empty' => $this->Custom->langSettings('USER_FIELD_DEPARTMENT',$setlanguage)]); ?>
                        </div>
                        </div>
  
   
     
         <div class="col-md-6 order-search text-right top-margin">
         <?php echo $this->Form->button($this->Custom->langSettings('ORDERS_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary","name" => "submit" ,"value" => "submit" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('ORDERS_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
         <?php  if(in_array($user['user_role_id'], Configure::read('save_searched_data_access'))) { 
         $value = (count($searchData) > 0) ? "exist":""; ?>
         <input type = "hidden" id = "history_btn" value="<?= $value ?>">
         <?php if($querystring != "") { ?>
            <?php echo $this->Form->button($this->Custom->langSettings('ORDERS_LISTING_SAVE_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary","name" => "save_search" ,"value" => "save_search" ,'id'=>"save_search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('ORDERS_LISTING_SAVE_SEARCH_BUTTON', $setlanguage)]); ?> 
         <?php } ?>
          <?php echo $this->Form->button($this->Custom->langSettings('ORDERS_SEARCH_HISTORY_BUTTON',$setlanguage), ['class'=>"btn btn-primary","name" => "search_history" , "value" => "search_history" ,'id'=>"search_history_filter",'title' =>  $this->Custom->getLangHelpTextSettings('ORDERS_SEARCH_HISTORY_BUTTON', $setlanguage)]); ?> 
         <?php } ?>       
           <?php //echo $this->Html->link($this->Custom->langSettings('COMMON_CLEAR',$setlanguage), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white')); ?>
            <?php echo $this->Form->button($this->Custom->langSettings('ORDERS_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary","name" => "clear" ,"value" => "clear" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('ORDERS_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage)]); ?>
            <?= $this->Form->end() ?>
    
      </div>
 </div>
 </div>
 </div>
 </div>
<?php //} ?>

    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title pend-order">
                    <h5><?= $this->Custom->langSettings('ORDER_MANAGE_TITLE_PENDING', $setlanguage) ?> </h5>

                    <div class="ibox-tools">


                        <div class="btn-group ">
                        </div>



                    </div>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table id = "pending" class="table table-striped">
                            <?php
                            $count = count($pendingOrders);
                            if ($count > 0) {
                                ?>
                                <thead>
                                    <tr>
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_NAME', $setlanguage) ?></th>                                           
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $setlanguage) ?></th>   
                                        <th><?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM', $setlanguage) ?></th>
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUESTER', $setlanguage) ?></th>
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_OWNER', $setlanguage) ?></th>                        
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $setlanguage) ?></th>
                                       <th><?= $this->Custom->langSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE', $setlanguage) ?></th>
                                        <!--th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_ESTIMATED_COMPLETED_DATE', $setlanguage) ?></th-->
                                        <th><?= $this->Custom->langSettings('ORDER_WAFER_COUNT', $setlanguage) ?>  </th>
                                        <th><?= $this->Custom->langSettings('COMMON_STATUS', $setlanguage) ?>  </th>
                                        <?php  if(in_array($user['user_role_id'], Configure::read('status_at_time_access'))) { ?>
                                        <th><div style="width: 70px;"><?= $this->Custom->langSettings('TIME_AT_STATUS', $setlanguage) ?></div></th>
                                        <?php } ?>
                                        <th class="langhelp"><?= $this->Custom->langSettings('PENDING_ORDER_ACTIONS', $setlanguage) ?> <?= $this->Custom->langtextSettings('PENDING_ORDER_ACTIONS', $setlanguage) ?></th>
                                    </tr>
                                </thead>
                                <tbody class="pending_tbody">
                                    <?php
                                    //echo '<pre>';print_r($pendingOrders); exit;
                                    //pr($pendingOrders);
                                    $i = 1;
                                    foreach ($pendingOrders as $pending):
                                        //echo '<pre>';print_r($pending); exit;
                                        $approver_manager = '';
                                        if(isset($pending['user']['approver_manager'])){
                                            $approver_manager = $pending['user']['approver_manager'];
                                        }
                                        if(in_array($pending['order_type'], $billback_order_type)){
                                            $status_new = ($pending['process_qual_check'] ==1 ) ?  $status_japan_wse : $status_japan;
                                        }else{
                                            $status_new = ($pending['process_qual_check'] ==1 ) ? $status_wse : $status;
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
                                        $poFlag = '';
                                        if($pending['po_recived'] == 1){
                                            $poFlag = '';
                                        }else{
                                            $poFlag = '<span class="color-4"><i class="fa fa-circle" aria-hidden="true"></i> PO Not Recived</span>';
                                        }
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
                                        ($pending['version'] == 0) ? $order_version = '' : $order_version = $pending['version'];
                                        ($pending['total_version'] == 0) ? $order_total_version = '' : $order_total_version = '<span class="color-5"><i class="fa fa-circle" aria-hidden="true"></i> Version - '.$pending['total_version'].'</span>';
                                        //echo $order_version;
                                        $name =  (!empty($pending['engineer'])) ? $pending['engineer']['first_name']." ".$pending['engineer']['last_name'] : "--";
                                        ?>

                                        <?php $type = ((in_array($user_main_role_id, Configure::read('order_drag_access')) || ($usersiteid == $pending['site_id'] && $pending['is_transport_order'] == 0) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['current_site_id']) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['site_id'] && $pending['current_site_id'] == 0) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['order_drag_access'] == "1")) && (in_array($pending['status'], Configure::read('order_drag_status')) || in_array($pending['status_of_current_site_id'], Configure::read('order_drag_status')))) ? "pending" : "not_pending"; ?>

                                        <?php $pending_class = (in_array($pending['status'], Configure::read('order_drag_status')) || in_array($pending['status_of_current_site_id'], Configure::read('order_drag_status'))) ? "pending_orders" : "" ?>

                                        <?php $class = ((in_array($user_main_role_id, Configure::read('order_drag_access')) || ($usersiteid == $pending['site_id'] && $pending['is_transport_order'] == 0) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['current_site_id']) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['site_id'] && $pending['current_site_id'] == 0) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['order_drag_access'] == "1")) && (in_array($pending['status'], Configure::read('order_drag_status')) || in_array($pending['status_of_current_site_id'], Configure::read('order_drag_status'))) && $pending['engineer_in_charge'] != NULL) ? "tr_droppable enable-drag" : "tr_not_droppable"; ?>

                                        <?php $permitted_class = (in_array($user_main_role_id, Configure::read('order_drag_access')) || ($usersiteid == $pending['site_id'] && $pending['is_transport_order'] == 0) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['current_site_id']) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['site_id'] && $pending['current_site_id'] == 0) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['order_drag_access'] == "1")) ? "permitted" : "not_permitted"; ?>

                                       <?php $status_drag = (in_array($pending['status'], Configure::read('order_drag_status')) || in_array($pending['status_of_current_site_id'], Configure::read('order_drag_status'))) ? "status_dragged" : ((in_array($user_main_role_id, Configure::read('order_drag_access')) || ($usersiteid == $pending['site_id'] && $pending['is_transport_order'] == 0) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['current_site_id']) || ($pending['is_transport_order'] == 1 && $usersiteid == $pending['site_id'] && $pending['current_site_id'] == 0) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['order_drag_access'] == "1"))  ? "status_not_dragged": ""); ?>
                                       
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
                                            $pending['order_details'],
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
                                            <td class= "<?php echo $status_drag." ".$permitted_class." ".$class?>" order-id="<?=$pending['id']?>" type = "<?php echo $type; ?>" data = "<?php echo $pending_class ?>" ><?php 
                                            // SOC multi site - is_transport_order==1 is multi site order
                                            $flag = ($pending['is_transport_order']==1) ? "united_nation_flag.png": $pending['site']['flag']; 
                                            // EOC multi site
                                            $title = ($pending['is_transport_order']==1) ? "" :($pending['site']['site_name']);
                                            ?>
                                            <div class="flagdetails"><img src="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/<?php echo $flag; ?>" width="25" title="<?php echo $title; ?>">
                                                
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
                                             
                                            <td class= "<?php echo $status_drag." ".$permitted_class." ".$class?>" order-id="<?=$pending['id']?>" type = <?php echo $type; ?> data = "<?php echo $pending_class ?>">
                                                
                                                <span class="flagdetails">
                                                    <?= h($pending['request_id']) ?>
                                                    <div class="tooltiptext"><span class="label1 label-pending <?= $order_status.'_class'?> "><?= h($this->Custom->modify($status_name)) ?></span><?= $order_delivery.' '.$expiditeval.' '.$order_chargeable.' '.$poFlag.' '.$order_total_version?></div>
                                                </span>
                                                <?php echo $this->Custom->old_request_ids($pending['prev_req_id']);?>
                                            </td>
                                            
                                            <td><?= h($pending['program']) ?></td>  
                                            <td><?= h($pending['user']['first_name']) . ' ' . h($pending['user']['last_name']) ?></td>
                                            <td><?= h($name) ?></td>
                                            <td><?php if($pending['created'] == NULL){
                                                echo '--' ;
                                             }else{
                                               echo date('m/d/Y', strtotime($pending['created'])); } ?>
                                            </td>
                                           <td><?php if($pending['committed_delivery_date'] == NULL){
                                                echo '--' ;
                                             }else{
                                               echo date('m/d/Y', strtotime($pending['committed_delivery_date'])); } ?>
                                            </td>
                                            <!--td><?php 
                                            if($pending['processing_complete_date'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($pending['processing_complete_date'])); }?>
                                            </td-->
                                            <!--<td><span class="label label-pending"><i class="fa fa-check"></i><?//= h($this->Custom->modify($pending['status'])) ?></span></td>-->
                                            <td><?= h($pending['wafer_count']) ?></td>                                            
                                            <?php
                                                if ($user['user_role_id'] == 3) {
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
                                                            <td data-email="<?=$pending['user']['email'];?>" data-id="<?=$pending['order_type'];?>">
                                                            <?php if($pending['created_by'] == $user['id'] && ($user['user_role_id'] == 3)) { ?>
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
                                                    
                                                    /*if($approver_manager == $user['id'] && in_array($pending['order_type'], $billback_order_type)){
                                                        if($user['user_role_id'] != 1){
                                                            $statuspermit = 'chkstatusapprover';
                                                        }else{
                                                            $statuspermit = 'chkpending';
                                                        }
                                                    }else{
                                                            $statuspermit = 'chkpending';
                                                    }*/
                                                    $statuspermit = 'chkpending';
                                                    // below check added as accountant can only change status of his own
                                                    /*if($pending['created_by'] != $user['id'] && $user['user_role_id'] == 4){
                                                       $statuspermit = 'chkstatusapprover'; 
                                                    }*/
                                                    ?>
                                                    <td data-email="<?=$pending['user']['email'];?>"  data-id="<?=$pending['order_type'];?>">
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
                                                    if($user['user_role_id'] == 1){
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
                                                        if($user['user_role_id'] != 1){
                                                            $statuspermit = 'chkstatusapprover';
                                                        }else{
                                                            $statuspermit = 'chkpending';
                                                        }
                                                    }else if($pending['status'] == 'denied_order'){
                                                        if($user['user_role_id'] != 1){
                                                            $statuspermit = 'chkstatusapprover';
                                                        }else{
                                                            $statuspermit = 'chkpending';
                                                        }
                                                    }else{
                                                        $statuspermit = 'chkpending';
                                                    }
                                                    // below check added as accountant can only change status of his own
                                                    /*if($pending['created_by'] != $user['id'] && $user['user_role_id'] == 4){
                                                       $statuspermit = 'chkstatusapprover'; 
                                                    }*/
                                                    ?>
                                                    <td class="order-status-change" data-email="<?=$pending['user']['email'];?>"  data-id="<?=$pending['order_type'];?>">
                                                    <?php
                                                            
                                                            
                                                            ?>
                                                        <span class="label label-pending <?= $order_status.'_class'?> <?= $statuspermit?>">
                                                            <i class="fa fa-check"></i>
                                                            
                                                            
                                                            <?= h($this->Custom->modify($status_name)) ?>
                                                        </span>
                                                        <?php 
                                                        
                                                        
                                                        echo $this->Form->control('status', ['required' => false, 'options' => $opt, 'class' => 'form-control  order_status pendingchk none', 'value' => $order_status, 'label' => false, 'id' => 'pending_status']); ?>         <?php echo $this->Form->control('pendingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $pending['id'], 'label' => false, 'id' => 'pendingorder_id']); ?>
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
                                                <?php if(in_array($user['user_role_id'], Configure::read('status_at_time_access'))) { ?>
                                                        <td> <?php echo h($pending['curr_status_time']); //echo  h($pending['modified']) ?></td> 
                                                <?php } ?>
                                         
                                                <td class="actions">
                                                <?php /** code commented as every role user can see edit page */ ?>
                                                    <?php /*if($user['user_role_id'] != 3){ ?>
                                                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $pending['id']], ['escape' => false]) ?>
                                                    <?php } else if($pending['created_by'] == $user['id'] && ($user['user_role_id'] == 3)) { ?>
                                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $pending['id']], ['escape' => false]) ?>
                                                    <?php } else {  
                                                        echo $this->Html->link('<i class="fa fa-pencil-square" aria-hidden="true" title="Permission Denied"></i>','javascript:void(0)',['escape' => false]);
                                                        }*/ ?>
                                                    <?php /** // code commented as every role user can see edit page */ ?>
                                                    <?php echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $pending['id']], ['escape' => false]) ?>
                                                    <?php echo  $this->Html->link(__('<i class="fa fa-retweet" aria-hidden="true" title="Re-Order"></i>'), ['action' => 'reorder', $pending['id']], ['escape' => false]) ?>
                                                    <?php //$this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View Order"></i>'), ['action' => 'view', $pending['id']], ['class' => 'view_order','data-attr' => $pending['id'],'escape' => false]); ?>    
                                                    <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete Order"></i>'), ['action' => 'delete', $pending['id']], ['escape' => false, 'confirm' => __('Are you sure you want to delete?', $pending['id'])]); ?>

                                                    <?php if($user['user_role_id'] == 2){
                                                        echo $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View As Requester" style="color: #00a9e0;"></i>'), ['action' => 'edit', $pending['id'],'requester'], ['escape' => false]); 
                                                        } ?>
                                                    <?php if($user['user_role_id'] != 3){ ?>
                                                    <?php echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $pending['id']], ['escape' => false]) ?>
                                                    <?php if (!empty($pending['document'])) {
                                                                    $filename = $pending['document'];
                                                                    $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                                                    if(file_exists($filename)){?>
                                                    <?php echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $pending['document'],'id' => $pending['id'])], ['escape' => false]) ?>
                                                    <?php }} }?>
                                                </td>

                                        </tr>
                                        <?php
                                        $i++;
                                    endforeach; 
                                    ?>
                                </tbody>
                            <?php } else { ?>
                                <tr><td colspan="8">No Pending Orders</td></tr>
                            <?php } ?>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </div>  




    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title pending-order">
                    <h5><?= $this->Custom->langSettings('ORDER_MANAGE_TITLE_PROCESSING', $setlanguage) ?> </h5>
                    <div class="ibox-tools">


                        <div class="btn-group">
                            <!--<button type="button" class="btn btn-primary btn-sm  all-btn">Show All</button>-->
                        </div>
                    </div>
                </div>
                <div class="ibox-content">

                    <div class="table-responsive">
                        <table id ="processing" class="table table-striped">
                            <?php
                            $count = count($processingOrders);
                            //pr($processingOrders);
                            if ($count > 0) {
                                ?>
                                <thead>
                                    <tr>
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_NAME', $setlanguage) ?></th>                                 
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $setlanguage) ?></th>  
                                        <th><?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM', $setlanguage) ?></th>
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUESTER', $setlanguage) ?></th>
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_OWNER', $setlanguage) ?></th>                        
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $setlanguage) ?></th>
                                        <th><?= $this->Custom->langSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE', $setlanguage) ?></th>
                                        <!--th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_ESTIMATED_COMPLETED_DATE', $setlanguage) ?></th-->
                                        <th><?= $this->Custom->langSettings('ORDER_WAFER_COUNT', $setlanguage) ?>  </th>
                                        <th style="width: 165px;"><?= $this->Custom->langSettings('COMMON_STATUS', $setlanguage) ?>  </th>
                                        <?php if(in_array($user['user_role_id'], Configure::read('status_at_time_access'))) { ?>
                                        <th><div style="width: 70px;"><?= $this->Custom->langSettings('TIME_AT_STATUS', $setlanguage) ?></div></th>
                                        <?php } ?>
                                        <th class="langhelp"><?= $this->Custom->langSettings('PROCESSING_ORDER_ACTIONS', $setlanguage) ?> <?= $this->Custom->langtextSettings('PROCESSING_ORDER_ACTIONS', $setlanguage) ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    //echo '<pre>';print_r($pendingOrders);
                                    $i = 1;
                                    foreach ($processingOrders as $processing):
                                        $approver_manager = '';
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
                                        //echo $order_delivery;
                                        $poFlag = '';
                                        if($processing['po_recived'] == 1){
                                            $poFlag = '';
                                        }else{
                                            $poFlag = '<span class="color-4"><i class="fa fa-circle" aria-hidden="true"></i> PO Not Recived</span>';
                                        }
//                                        if(!empty($processing['required_documents'])){
//                                            $html = '';
//                                            foreach($processing['required_documents'] as $document){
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
                                        ($processing['version'] == 0) ? $order_version = '' : $order_version = $processing['version'];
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
                                            $processing['order_details'],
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
                                            <td><?php 
                                            // SOC multi site - is_transport_order==1 is multi site order
                                            $flag = ($processing['is_transport_order']==1) ? "united_nation_flag.png": $processing['site']['flag']; 
                                            $title = ($processing['is_transport_order']==1) ? "" :($processing['site']['site_name']);
                                            // EOC multi site
                                            ?>
                                            <div class="flagdetails"><img src="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/<?php echo $flag; ?>" width="25" title="<?php  echo $title; ?>">
                                                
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
                                            <?php /*<td><?= h($processing['request_id']) ?></td>*/?>
                                            
                                            <td>
                                                
                                                <span class="flagdetails">
                                                    <?= h($processing['request_id']) ?>
                                                    <span class="tooltiptext"><span class="label1 label-processing <?= $order_status.'_class'?>">
                                                    <?= h($this->Custom->modify($status_name)) ?></span><?= $order_delivery.' '.$expiditeval.' '.$order_chargeable.' '.$poFlag.' '.$order_total_version?></span>
                                                </span>
                                                <?php echo $this->Custom->old_request_ids($processing['prev_req_id']);?>
                                            </td>
                                            
                                            <td><?= h($processing['program']) ?></td>
                                            <td><?= h($processing['user']['first_name']) . ' ' . h($processing['user']['last_name']) ?></td>
                                            <td><?= h($name) ?></td>
                                            <td><?php 
                                            if($processing['created'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($processing['created'])); }?></td>
                                           <td><?php if($processing['committed_delivery_date'] == NULL){
                                                echo '--' ;
                                             }else{
                                               echo date('m/d/Y', strtotime($processing['committed_delivery_date'])); } ?>
                                            </td>
                                            <!--td><?php 
                                            if($processing['processing_complete_date'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($processing['processing_complete_date'])); }?></td-->
                                            <!--<td><span class="label label-processing"><i class="fa fa-check"></i><?//= h($this->Custom->modify($processing['status'])) ?></span></td>-->
                                            <td><?= h($processing['wafer_count']) ?></td>
                                           
                                            <?php 
                                            // below check added as internal registrant can only change status of his own
                                                if ($user['user_role_id'] == 3) {
                                                   /* if($processing['created_by'] != $user['id']) { ?>
                                                    <td><span class="label label-processing <?= $order_status.'_class'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($status_name)) ?></span></td> 
                                                    <?php  }
                                                    else { */ ?>
                                                    <td><span class="label label-processing <?= $order_status.'_class chkstatusapprover'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($status_name)) ?></span></td>
                                                   <?php // } ?>
                                                <?php } 
                                                /* else if($this->Custom->changeStatusPermission($processing['id']) == 1){
                                                    if($user['user_role_id'] == 1){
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
                                                        if($user['user_role_id'] != 1){
                                                            $statuspermit = 'chkstatusapprover';
                                                        }else{
                                                            $statuspermit = 'chkprocessing';
                                                        }
                                                    }else if($processing['status'] == 'denied_order'){
                                                        if($user['user_role_id'] != 1){
                                                            $statuspermit = 'chkstatusapprover';
                                                        }else{
                                                            $statuspermit = 'chkprocessing';
                                                        }
                                                    }else{
                                                            $statuspermit = 'chkprocessing';
                                                    }
                                                    // below check added as accountant can only change status of his own
                                                    /*if($processing['created_by'] != $user['id'] && $user['user_role_id'] == 4){
                                                       $statuspermit = 'chkstatusapprover'; 
                                                    }*/
                                                    ?>
                                                    <td class="order-status-change" data-email="<?=$processing['user']['email'];?>"  data-id="<?=$processing['order_type'];?>">
                                                        <span class="label label-processing <?= $order_status.'_class'?> <?= $statuspermit?>"><i class="fa fa-check"></i>
                                                        
                                                        <?= h($this->Custom->modify($status_name)) ?></span>
                                                        <?php 
                                                        
                                                        echo $this->Form->control('status', ['required' => false, 'options' => $status_new, 'class' => 'form-control order_status processingchk none', 'value' => $order_status, 'label' => false, 'id' => 'processing_status']); ?>   <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $processing['id'], 'label' => false, 'id' => 'processingorder_id']); ?>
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
                                                    
                                                    
                                                <?php if(in_array($user['user_role_id'], Configure::read('status_at_time_access'))) { ?>
                                                      <td><?php echo h($processing['curr_status_time']); //echo h($processing['modified']); ?></td> 
                                                <?php } ?>
                                                <td>
                                                <?php /** // code commented as every role user can see edit page */ ?>
                                                    <?php /*if($user['user_role_id'] != 3){ ?>
                                                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $processing['id']], ['escape' => false]) ?>
                                                    <?php } else if($processing['created_by'] == $user['id'] && ($user['user_role_id'] == 3)) { ?>
                                                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $processing['id']], ['escape' => false]) ?>
                                                    <?php } else {  echo $this->Html->link(
                                                    '<i class="fa fa-pencil-square" aria-hidden="true" title="Permission Denied"></i>',
                                                    'javascript:void(0)',
                                                    ['escape' => false]
                                                    ); }*/  ?>
                                                <?php /** // code commented as every role user can see edit page */ ?>
                                                <?php echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $processing['id']], ['escape' => false]) ?>
                                                    <?= $this->Html->link(__('<i class="fa fa-retweet" aria-hidden="true" title="Re-Order"></i>'), ['action' => 'reorder', $processing['id']], ['escape' => false]) ?>
                                                    <!-- <?= $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View Order"></i>'), ['action' => 'view', $processing['id']], ['class' => 'view_order','data-attr' => $processing['id'],'escape' => false]) ?>     -->
                                                    <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete Order"></i>'), ['action' => 'delete', $processing['id']], ['escape' => false, 'confirm' => __('Are you sure you want to delete?', $processing['id'])]) ?>
                                            
                                                    <?php 
                                                
                                                if ($user['user_role_id'] == 3) { ?>
                                                
                                                <?php } else if($this->Custom->changeStatusPermission($processing['id']) == 1)
                                                { ?>
                                                     <?php if (!empty($processing['recipe_groups']) && $processing['recipe_groups'][0]['status'] == 1 && $processing['status'] == 'complete_processing' && $processing['order_details'][0]['recipe_id']){ ?> <i class="fa fa-object-group view-group group-ico" id="<?= $processing['recipe_groups'][0]['id']?>" title="View Recipe Group"></i> <?php }elseif($processing['status'] == 'complete_processing'){?> <i class="fa fa-object-group add-group group-ico" id="<?= $processing['id']?>" title="Add Recipe Group"></i> <?php } ?>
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
                                                <?php if (!empty($processing['recipe_groups']) && $processing['recipe_groups'][0]['status'] == 1 && $processing['status'] == 'complete_processing' && $processing['order_details'][0]['recipe_id']){ ?> <i class="fa fa-object-group group-ico view-group" id="<?= $processing['recipe_groups'][0]['id']?>" title="View Recipe Group"></i> <?php }elseif($processing['status'] == 'complete_processing'){?> <i class="fa fa-object-group add-group group-ico" id="<?= $processing['id']?>" title="Add Recipe Group"></i> <?php } ?>
                                                <?php } ?>

                                               <?php if($user['user_role_id'] == 2){
                                                 echo $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View As Requester" style="color: #00a9e0;"></i>'), ['action' => 'edit', $processing['id'],'requester'], ['escape' => false]); 
                                                } ?>
                                                <?php if($user['user_role_id'] != 3){ ?>
                                                <?php echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $processing['id']], ['escape' => false]) ?>
                    <?php if (!empty($processing['document'])) {
                                    $filename = $processing['document'];
                                    $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                    if(file_exists($filename)){?>
                    <?php echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $processing['document'],'id' => $processing['id'])], ['escape' => false]) ?>
                                                <?php }} }?> 
                                        </td>
                                        </tr>
                                        <?php
                                        $i++;
                                    endforeach;
                                    ?>
                                </tbody>
                            <?php } else { ?>
                                <tr><td colspan="8">No Processing Orders</td></tr>
<?php } ?>
                        </table>
                    </div>

                </div>



            </div>
        </div>


    </div>          

    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title comp-order">
                    <h5><?= $this->Custom->langSettings('ORDER_MANAGE_TITLE_COMPLETED', $setlanguage) ?>  </h5>
                    <div class="ibox-tools">


                        <div class="btn-group ">
                             <a class="btn btn-primary btn-sm  all-btn" href=<?php echo $site_url."admin/orders/completedorders".$params; ?>><?= $this->Custom->langSettings('COMMON_SHOW_ALL',$setlanguage) ?></a>
                        </div>



                    </div>
                </div>
                <div class="ibox-content">

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <?php
                            $count = count($completedOrders);
                            
                            if ($count > 0) {
                                ?>
                                <thead>
                                    <tr>
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_NAME', $setlanguage) ?></th>                        
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$setlanguage) ?></th>   
                                        <th><?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM', $setlanguage) ?></th>
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUESTER',$setlanguage) ?></th>
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_OWNER',$setlanguage) ?></th>                        
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_DATE',$setlanguage) ?></th>
                                        <th><?= $this->Custom->langSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE', $setlanguage) ?></th>
                                        <!--th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_ESTIMATED_COMPLETED_DATE',$setlanguage) ?></th-->
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_PROCESSING_COMPLETED_DATE',$setlanguage) ?></th>
                                        <th><?= $this->Custom->langSettings('SHIPPED_DATE',$setlanguage) ?></th>
                                        <th><?= $this->Custom->langSettings('ORDER_WAFER_COUNT', $setlanguage) ?>  </th>
                                        <th><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?>  </th>
                                        <?php if(in_array($user['user_role_id'], Configure::read('status_at_time_access'))) { ?>
                                        <th><div style="width: 70px;"><?= $this->Custom->langSettings('TIME_AT_STATUS', $setlanguage) ?></div></th>
                                        <?php } ?>
                                        <th class="langhelp"><?= $this->Custom->langSettings('COMPLETED_ORDER_ACTIONS',$setlanguage) ?> <?= $this->Custom->langtextSettings('COMPLETED_ORDER_ACTIONS', $setlanguage) ?></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    //echo '<pre>';print_r($pendingOrders);
                                    $i = 1;
                                    foreach ($completedOrders as $completed):
                                        $approver_manager = '';
                                        if(isset($completed['user']['approver_manager'])){
                                            $approver_manager = $completed['user']['approver_manager'];
                                        }
                                        if(in_array($completed['order_type'], $billback_order_type)){
                                            $status_new = ($completed['process_qual_check'] ==1 ) ?  $status_japan_wse : $status_japan;
                                        }else{
                                            $status_new = ($completed['process_qual_check'] ==1 ) ? $status_wse : $status;
                                        }
                                        //pr($completed);
                                        ($completed['expidite_flag'] == 0) ? $expiditeval = ' ' : $expiditeval = '<span class="color-2"><i class="fa fa-circle" aria-hidden="true"></i> Expedite </span>';
                                        //echo $expiditeval;
                                        ($completed['order_chargeable'] == 0) ? $order_chargeable = '<span class="color-3"><i class="fa fa-circle" aria-hidden="true"></i> Non-Chargable</span>' : $order_chargeable = '<span class="color-3"><i class="fa fa-circle" aria-hidden="true"></i> Chargable</span>';
                                        //echo $order_chargeable;
                                        $order_delivery = '';
                                        if(strtotime(date('m/d/y')) > strtotime($completed['desired_date']) && $completed['status'] != 'shipped'){
                                            $order_delivery = '<span class="color-1"><i class="fa fa-circle" aria-hidden="true"></i> Late</span>';
                                                    
                                        }
                                        //echo $order_delivery;
                                        $poFlag = '';
                                        if($completed['po_recived'] == 1){
                                            $poFlag = '';
                                        }else{
                                            $poFlag = '<span class="color-4"><i class="fa fa-circle" aria-hidden="true"></i> PO Not Recived</span>';
                                        }
//                                        if(!empty($completed['required_documents'])){
//                                            $html = '';
//                                            foreach($completed['required_documents'] as $document){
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
                                        ($completed['version'] == 0) ? $order_version = '' : $order_version = $completed['version'];
                                        ($completed['total_version'] == 0) ? $order_total_version = '' : $order_total_version = '<span class="color-5"><i class="fa fa-circle" aria-hidden="true"></i> Version - '.$completed['total_version'].'</span>';
                                       $name =  (!empty($completed['engineer'])) ? $completed['engineer']['first_name']." ".$completed['engineer']['last_name'] : "--";
                                      
                                        ?>
                                        <tr>
                                        <?php
                                            if($completed['order_chargeable'] == 1){
                                                $opt = $status_new;
                                            }
                                            else
                                            {
                                                $opt = ($completed['process_qual_check'] ==1 ) ? $noncharge_status_wse :$noncharge_status;
                                            }
                                            
                                            $statusList = $opt;
                                            $data = $this->Custom->getTransportSiteData(
                                            $completed['order_history'],
                                            $completed['site_id'],
                                            $completed['order_details'],
                                            $completed['current_site_id'],
                                            $completed['status_of_current_site_id'],
                                            $completed['status'],
                                            $completed['is_transport_order'],
                                            $opt,$sites,$completed['transport_level'],$completed['created_by'],$outsite_japan_allowed_site,$completed['process_qual_check']);   
                                            $opt = $data['opt'];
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
                                            // foreach($completed['order_history'] as $order_history_data){
                                            //     $order_history_site_id[] = $order_history_data['current_site_id'];
                                            // }
                                            // $transport_levels = [];
                                            // $transport_levels[] = $completed['site_id'];
                                            // $keys = array_column($completed['order_details'], 'id');
                                            //  array_multisort($keys, SORT_ASC, $completed['order_details']);
                                            //  $lastTransportSite = $this->Custom->getTransportSite($completed['order_details'],$completed['current_site_id']);
                                            // foreach($completed['order_details'] as $order_detail){
                                            //     if(!empty($order_detail['order_site_id'])){
                                            //         $transport_levels[] = $order_detail['order_site_id'];
                                            //     if(!in_array($order_detail['order_site_id'],$order_history_site_id)){
                                            //         $transport_to = $order_detail['site']['site_name'];
                                            //         $transport_to_id = $order_detail['site']['id'];
                                            //         break;
                                            //     }else{
                                            //         if($lastTransportSite != $completed['current_site_id']) {
                                            //             $transport_to = $order_detail['site']['site_name'];
                                            //             $transport_to_id = $order_detail['site']['id'];
                                            //             }
                                            //             else {
                                            //                 $transport_to = $sites[$completed['site_id']];
                                            //                 $transport_to_id = $completed['site_id'];
                                            //             }
                                            //     }
                                                
                                            
                                            // }
                                            // }
                                            // $status_name = $completed['status'];
                                            // $order_status = $completed['status'];
                                            // if($completed['is_transport_order']==1){
                                            //     $status_name = $completed['status']." ( ".$sites[$completed['site_id']]." )";
                                            //     $sitename = $sites[$completed['site_id']];
                                            //     $opt = $this->Custom->multiSiteStatuses($status_new,$sitename,$transport_to);
                                            //     if(!empty($completed['current_site_id'])){
                                            //         if($lastTransportSite == $completed['current_site_id']) {
                                            //             $transport_to = "transport_complete";
                                            //             $transport_to_id = 0;
                                            //          }
                                            //         $current_site_id = $completed['current_site_id'];
                                            //         $status_name = $completed['status_of_current_site_id']." ( ".$sites[$current_site_id]." )";
                                            //         $order_status = $completed['status_of_current_site_id'];
                                            //         $orderStatus = $completed['status'];
                                            //         $sitename = $sites[$current_site_id];
                                            //         $opt = $this->Custom->multiSiteChildStatuses($sitename,$transport_to,$orderStatus, $statusList);
                                                      
                                            //     }   
                                                
                                            // }
                                            // EOC multi site
                                            ?>
                                            <td><?php 
                                            // SOC multi site - is_transport_order==1 is multi site order
                                            $flag = ($completed['is_transport_order']==1) ? "united_nation_flag.png": $completed['site']['flag']; 
                                            $title = ($completed['is_transport_order']==1) ? "" :($completed['site']['site_name']);
                                            // EOC multi site
                                            ?>
                                            <div class="flagdetails"><img src="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/<?php echo $flag; ?>" width="25" title="<?php echo $title; ?>">
                                                
                                                <!-- SOC multi site -->
                                                    <?php  if($completed['is_transport_order']==1){ 
                                                        $requestorId = $completed['created_by'];
                                                        $requestorSite = $this->Custom->getRequestorSite($requestorId);
                                                        $isOutsiteJapan = $this->Custom->checkIsOutsiteJapan($lastTransportSite); ?>
                                                    <div class="tooltip-box tooltiptext">
                                                        <?php 
                                                            $transport_to_site_name = $completed['site']['site_name'];
                                                            $transport_to_flag = $completed['site']['flag'];
                                                            $progress = "tool-process";
                                                            $progressIcon = 'fa-refresh';
                                                            if(!empty($completed['current_site_id'])){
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
                                                        foreach($completed['order_details'] as $order_detail_key => $order_detail){
                                                            if(!empty($order_detail['order_site_id'])){
                                                                $order_details_count++;
                                                            }
                                                        }
                                                        $keys = array_column($completed['order_details'], 'id');
                                                        array_multisort($keys, SORT_ASC, $completed['order_details']);
                                                        $k = 0;
                                                        foreach($completed['order_details'] as $order_detail_key => $order_detail){
                                                                if(!empty($order_detail['order_site_id'])){
                                                                    $k++;
                                                                    $transport_to_site_name = $order_detail['site']['site_name'];
                                                                    $transport_to_flag = $order_detail['site']['flag'];
                                                                $progress = "tool-nostart";
                                                                $progressIcon = 'fa-circle';
                                                                // if($completed['current_site_id']==$order_detail['order_site_id'] && $completed['transport_level'] !== -1){
                                                                //     $progress = "tool-process";
                                                                //     $progressIcon = 'fa-refresh';  
                                                                // }
                                                                // if($completed['current_site_id']==$order_detail['order_site_id'] && $completed['transport_level'] == -1){
                                                                //     $progress = "tool-done";
                                                                //     $progressIcon = 'fa-check';  
                                                                // }  
                                                                // if($completed['current_site_id']!=$order_detail['order_site_id'] && in_array($order_detail['order_site_id'],$order_history_site_id)){
                                                                //     if($completed['current_site_id'] == $lastTransportSite) {
                                                                //     $progress = "tool-done";
                                                                //     $progressIcon = 'fa-check';
                                                                //     }
                                                                    
                                                                // }
                                                                if($completed['transport_level'] >= 0){
                                                                //    echo $processing['transport_level']; echo "--". $k;
                                                                    if($completed['transport_level'] != $k) {
                                                                        if($completed['transport_level'] > $k) {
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
                                                               if($completed['transport_level'] == -1  ) { ?>
                                                                <i class="fa fa-arrow-down aro" aria-hidden="true"></i>
                                                            <?php } }?>
                                                            </span>
                                                        </div>
                                                        <?php if($order_details_count !== $k){ ?>
                                                            <hr>
                                                        <?php } ?>  
                                                         <?php if($order_details_count == $k) {
                                                                if($completed['transport_level'] == -1  ) { 
                                                                ?>
                                                                 <hr>
                                                            <?php } }?>  
                                                        <?php 
                                                                }
                                                            }
                                                        ?>  
                                                        <?php 
                                                       $progressbar = 0;
                                                      // if(in_array($lastTransportSite,$japan_id)) {


                                                        if($completed['transport_level'] == -1  ) {

                                                        $transportSiteName = $outsite_japan_allowed_site['site_name'];
                                                        $transportSiteFlag = $outsite_japan_allowed_site['flag'];  
                                                        if($completed['transport_level'] == -1  ) {
                                                            $progressbar = 1; 
                                                           }
                                                       
                                                        if($progressbar == 1){
                                                            $progress = "tool-done";
                                                                $progressIcon = 'fa-check';
                                                        }
                                                        else {
                                                            $progress = "tool-process";
                                                            $progressIcon = 'fa-refresh';
                                                        }
                                                        ?>
                                                        </hr>
                                                        <div class="toolflag"><img width="18" src="<?php echo $this->Url->image('uploads/flags/'.$transportSiteFlag); ?>"> <?php echo $transportSiteName; ?> <span class="tool-icon <?= $progress ?>"> <i
                                                            class="fa <?= $progressIcon ?>" aria-hidden="true"></i> <div>   
                                                        
                                                   <?php }  ?>
                                                       
                                                         
                                                          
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
                                            <?php /*<td><?= h($completed['request_id']) ?></td>*/ ?>
                                           
                                            <td>
                                                
                                                <span class="flagdetails">
                                                    <?= h($completed['request_id']) ?><span class="tooltiptext"><span class="label1 label-primary <?= $order_status.'_class'?>"><?= h($this->Custom->modify($status_name)) ?></span><?= $order_delivery.' '.$expiditeval.' '.$order_chargeable.' '.$poFlag.' '.$order_total_version  ?></span>
                                                </span>
                                                <?php echo $this->Custom->old_request_ids($completed['prev_req_id']);?>
                                            </td>
                                            
                                            <td><?= h($completed['program']) ?></td>
                                            <td><?= h($completed['user']['first_name']) . ' ' . h($completed['user']['last_name']) ?></td>
                                            <td><?= h($name) ?></td>
                                            <td><?php 
                                            if($completed['created'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($completed['created'])); }?></td>
                                           <td><?php if($completed['committed_delivery_date'] == NULL){
                                                echo '--' ;
                                             }else{
                                               echo date('m/d/Y', strtotime($completed['committed_delivery_date'])); } ?>
                                            </td>
                                            <!--td><?php 
                                            if($completed['processing_complete_date'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($completed['processing_complete_date'])); }?></td-->
                                            <td><?php 
                                            if($completed['processing_complete_date_by_status'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($completed['processing_complete_date_by_status'])); }?></td>
                                            <td><?php 
                                           /* if($completed['status'] == "shipped"){
                                                if($completed['shipped_date'] == NULL  || $completed['shipped_date'] == ""){
                                                    echo date('m/d/Y', strtotime($completed['modified']));
                                                }else{
                                                    echo date('m/d/Y', strtotime($completed['shipped_date']));
                                                }
                                            }*/
                                            if($completed['shipped_date'])
                                            {
                                                echo date('m/d/Y', strtotime($completed['shipped_date']));
                                            }
                                            else{
                                                echo 'N/A' ;
                                                
                                            }?></td>
                                            <!--<td><span class="label label-primary"><i class="fa fa-check"></i><?//= h($this->Custom->modify($completed['status'])) ?></span></td>-->
                                            <td><?= h($completed['wafer_count']) ?></td>
                                            <?php
                                            // below check added as accountant and internal reg. can only change status of his own 
                                               // if ($user['user_role_id'] == 3 || ($user['user_role_id'] == 4 && $completed['created_by'] != $user['id'])) { ?>
                                               <?php if ($user['user_role_id'] == 3) { ?>
                                                    <td><span class="label label-primary chkstatusapprover <?= $completed['status'].'_class'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($completed['status'])) ?></span></td>
                                                <?php } /*else if($this->Custom->changeStatusPermission($completed['id']) == 1){ 
                                                    if($user['user_role_id'] == 1){
                                                        $statuspermit = "chkcomplete";
                                                        $admin = "yes";
                                                    }else{
                                                        $admin = " ";
                                                        if($approver_manager == $user['id'] && in_array($completed['order_type'], $billback_order_type) && $completed['status'] == 'pending_manager_approval'){
                                                            $statuspermit = 'chkstatusapprover';                
                                                        }else if($completed['status'] == 'denied_order'){
                                                            $statuspermit = 'chkstatusapprover';
                                                        }else{
                                                            $statuspermit = "statuspermit";
                                                        }
                                                    }  
                                                    ?>
                                                    <td><span class="label label-primary <?= $completed['status'].'_class'.' '.$statuspermit?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($completed['status'])) ?></span>
                                                        <?php if($completed['order_chargeable'] == 1){
                                                            $opt = $status_new;
                                                        }
                                                        else
                                                        {
                                                             $opt = $noncharge_status;
                                                        }
                                                        echo $this->Form->control('status', ['required' => false,'admin' => $admin ,'options' => $opt, 'class' => 'form-control order_status completechk none', 'value' => $completed['status'], 'label' => false, 'id' => 'completed_status']); ?>
                                                        <?php echo $this->Form->control('completedorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $completed['id'], 'label' => false, 'id' => 'completedorder_id']); ?>

                                                    </td>
                                                <?php } */ else {
                                                    if($approver_manager == $user['id'] && in_array($completed['order_type'], $billback_order_type) && $completed['status'] == 'pending_manager_approval'){
                                                        if($user['user_role_id'] != 1){
                                                            $statuspermit = 'chkstatusapprover';
                                                        }else{
                                                            $statuspermit = 'chkcomplete';
                                                        }
                                                    }else if($completed['status'] == 'denied_order'){
                                                        if($user['user_role_id'] != 1){
                                                            $statuspermit = 'chkstatusapprover';
                                                        }else{
                                                            $statuspermit = 'chkcomplete';
                                                        }
                                                    }else{
                                                            $statuspermit = 'chkcomplete';
                                                    }
                                                    
                                                    ?>
                                                    <td class="order-status-change" data-email="<?=$completed['user']['email'];?>"  data-id="<?=$completed['order_type'];?>">
                                                        <span class="label label-primary <?= $completed['status'].'_class'?> <?= $statuspermit ?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($completed['status'])) ?></span>
                                                        <?php 
                                                    echo $this->Form->control('status', ['required' => false, 'options' => $opt, 'class' => 'form-control order_status completechk none', 'value' => $completed['status'], 'label' => false, 'id' => 'completed_status']); ?>
                                                    <?php echo $this->Form->control('completedorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $completed['id'], 'label' => false, 'id' => 'completedorder_id']); ?>
                                                    <?php echo $this->Form->control('current_site_id', ['type'=>"hidden",'class'=>"current-site-id", "value"=>$transport_to_id, 'label' => false]); ?>
                                                    <?php echo $this->Form->control('site_id', ['type'=>"hidden",'class'=>"site-id", "value"=>$completed['site_id'], 'label' => false]); ?>
                                                    <?php echo $this->Form->control('current_site_name', ['type'=>"hidden",'class'=>"current-site-name", "value"=>$transport_to, 'label' => false]); ?>
                                                    <?php //echo $this->Form->control('transport_to_site_level', ['type'=>"hidden",'class'=>"transport-to-site-level", "value"=>array_search($transport_to_id,$transport_levels), 'label' => false]); ?>
                                                    <?php echo $this->Form->control('transport_to_site_level', ['type'=>"hidden",'class'=>"transport-to-site-level", "value"=>$transport_to_site_level, 'label' => false]); ?>
                                                    <?php echo $this->Form->control('transport_level', ['type'=>"hidden",'class'=>"transport-level", "value"=>$completed['transport_level'], 'label' => false]); ?>
                                                    <?php echo $this->Form->control('total_transport_level',  ['type'=>"hidden",  "id" => "total_transport_level".$completed['id'], "value"=>(count($transport_levels) -1), 'label' => false]); ?>
                                                    <?php echo $this->Form->control('last_transport_site', ['type'=>"hidden",'class'=>"last_transport_site", "value"=>$lastTransportSite, 'label' => false]); ?>
                                                                                        </td>

                                                <?php } ?>
                                            <?php if(in_array($user['user_role_id'], Configure::read('status_at_time_access'))) { ?>
                                            <td><?php echo h($completed['curr_status_time']) //echo  h($completed['modified']) ?></td> 
                                            <?php } ?>
                                            <td>
                                             <?php /** code commented as every role user can see edit page */ ?>
                                                <?php /*if($user['user_role_id'] != 3){ ?>
                                                <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $completed['id']], ['escape' => false]) ?>
                                                <?php } else if($completed['created_by'] == $user['id'] && ($user['user_role_id'] == 3)) { ?>
                                                 <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $completed['id']], ['escape' => false]) ?>
                                                <?php } else {  echo $this->Html->link(
                                                    '<i class="fa fa-pencil-square" aria-hidden="true" title="Permission Denied"></i>',
                                                    'javascript:void(0)',
                                                    ['escape' => false]
                                                ); }*/  ?>
                                                 <?php /** // code commented as every role user can see edit page */ ?>
                                                <?php echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $completed['id']], ['escape' => false]) ?>
                                                <?= $this->Html->link(__('<i class="fa fa-retweet" aria-hidden="true" title="Re-Order"></i>'), ['action' => 'reorder', $completed['id']], ['escape' => false]) ?>
                                                <!-- <?= $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View Order"></i>'), ['action' => 'view', $completed['id']], ['class' => 'view_order','data-attr' => $completed['id'],'escape' => false]) ?>     -->
                                                <?php // $this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete Order"></i>'), ['action' => 'delete', $completed['id']], ['escape' => false, 'confirm' => __('Are you sure you want to delete?', $completed['id'])]) ?>
                                                    
                                                <?php if($user['user_role_id'] == 2){
                                                 echo $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View As Requester" style="color: #00a9e0;"></i>'), ['action' => 'edit', $completed['id'],'requester'], ['escape' => false]); 
                                                } ?>
                                                 <?php if($user['user_role_id'] != 3){ ?>
                                                <?php echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $completed['id']], ['escape' => false]) ?>
                    <?php if (!empty($completed['document'])) {
                                    $filename = $completed['document'];
                                    $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                    if(file_exists($filename)){?>
                    <?php echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $completed['document'],'id' => $completed['id'])], ['escape' => false]) ?>
                                                 <?php }} }?>
                                            </td>
                                        </tr>
                                        <?php
                                        $i++;
                                    endforeach;
                                    ?>
                                </tbody>
                            <?php } else { ?>
                                <tr><td colspan="8">No Completed Orders</td></tr>
<?php } ?>
                        </table>
                    </div>

                </div>



            </div>
        </div>


    </div>

<?php if(!empty($condition)){?>
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title cancel-order">
                    <h5><?= $this->Custom->langSettings('ORDER_MANAGE_TITLE_CANCELLED', $setlanguage) ?></h5>
                    <div class="ibox-tools">


                        <div class="btn-group ">
                            <a class="btn btn-primary btn-sm  all-btn" href=<?php echo $site_url."admin/orders/cancelledorders".$params; ?>><?= $this->Custom->langSettings('COMMON_SHOW_ALL',$setlanguage) ?></a>
                       </div>
                    </div>
                </div>
                <div class="ibox-content">

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <?php
                            $count = count($cancelledOrders);
                            if ($count > 0) {
                                ?>
                                <thead>
                                    <tr>
                                            <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_NAME', $setlanguage) ?></th> 
                                                
                                            <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $setlanguage) ?></th>   
                                            <th><?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM', $setlanguage) ?></th>
                                            <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUESTER', $setlanguage) ?></th>
                                            <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_OWNER', $setlanguage) ?></th>                        
                                            <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $setlanguage) ?></th>
                                            <th><?= $this->Custom->langSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE', $setlanguage) ?></th>
                                            <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_ESTIMATED_COMPLETED_DATE', $setlanguage) ?></th>
                                            <th><?= $this->Custom->langSettings('ORDER_WAFER_COUNT', $setlanguage) ?>  </th>
                                            <th><?= $this->Custom->langSettings('COMMON_STATUS', $setlanguage) ?>  </th>
                                            <th><div style="width: 70px;"><?= $this->Custom->langSettings('TIME_AT_STATUS', $setlanguage) ?></div></th>
                                            <th class="langhelp"><?= $this->Custom->langSettings('CANCELLED_ORDER_ACTIONS', $setlanguage) ?> <?= $this->Custom->langtextSettings('CANCELLED_ORDER_ACTIONS', $setlanguage) ?></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    //echo '<pre>';print_r($pendingOrders);
                                    $i = 1;
                                    foreach ($cancelledOrders as $cancelled):
                                        $approver_manager = '';
                                        if(isset($cancelled['user']['approver_manager'])){
                                            $approver_manager = $cancelled['user']['approver_manager'];
                                        }
                                        if(in_array($cancelled['order_type'], $billback_order_type)){
                                            $status_new = ($cancelled['process_qual_check'] ==1 ) ?  $status_japan_wse : $status_japan;
                                        }else{
                                            $status_new = ($cancelled['process_qual_check'] ==1 ) ? $status_wse : $status;
                                        }
                                        //pr($cancelled);
                                        ($cancelled['expidite_flag'] == 0) ? $expiditeval = ' ' : $expiditeval = '<span class="color-2"><i class="fa fa-circle" aria-hidden="true"></i> Expedite </span>';
                                        //echo $expiditeval;
                                        ($cancelled['order_chargeable'] == 0) ? $order_chargeable = '<span class="color-3"><i class="fa fa-circle" aria-hidden="true"></i> Non-Chargable</span>' : $order_chargeable = '<span class="color-3"><i class="fa fa-circle" aria-hidden="true"></i> Chargable</span>';
                                        //echo $order_chargeable;
                                        $order_delivery = '';
                                        if(strtotime(date('m/d/y')) > strtotime($cancelled['desired_date']) && $cancelled['status'] != 'shipped'){
                                            $order_delivery = '<span class="color-1"><i class="fa fa-circle" aria-hidden="true"></i> Late</span>';
                                                    
                                        }
                                        //echo $order_delivery;
                                        $poFlag = '';
                                        if($cancelled['po_recived'] == 1){
                                            $poFlag = '';
                                        }else{
                                            $poFlag = '<span class="color-4"><i class="fa fa-circle" aria-hidden="true"></i> PO Not Recived</span>';
                                        }
//                                        if(!empty($cancelled['required_documents'])){
//                                            $html = '';
//                                            foreach($cancelled['required_documents'] as $document){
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
                                        ($cancelled['version'] == 0) ? $order_version = '' : $order_version = $cancelled['version'];
                                        ($cancelled['total_version'] == 0) ? $order_total_version = '' : $order_total_version = '<span class="color-5"><i class="fa fa-circle" aria-hidden="true"></i> Version - '.$cancelled['total_version'].'</span>';
                                        $name =  (!empty($cancelled['engineer'])) ? $cancelled['engineer']['first_name']." ".$cancelled['engineer']['last_name'] : "--";
                                      
                                        ?>
                                        <tr>
                                        <?php
                                            if($cancelled['order_chargeable'] == 1){
                                                $opt = $status_new;
                                            }
                                            else
                                            {
                                                 $opt = ($cancelled['process_qual_check'] ==1 ) ? $noncharge_status_wse :$noncharge_status;
                                            }
                                            $statusList = $opt;
                                            // SOC multi site
                                            // $transport_to = "";
                                            // $transport_to_id = 0;
                                            // $order_history_site_id = [];
                                            // foreach($cancelled['order_history'] as $order_history_data){
                                            //     $order_history_site_id[] = $order_history_data['current_site_id'];
                                            // }
                                            // $transport_levels = [];
                                            // $transport_levels[] = $cancelled['site_id'];
                                            // foreach($cancelled['order_details'] as $order_detail){
                                            //     if(!empty($order_detail['order_site_id'])){
                                            //         $transport_levels[] = $order_detail['order_site_id'];
                                            //     if(!in_array($order_detail['order_site_id'],$order_history_site_id)){
                                            //         $transport_to = $order_detail['site']['site_name'];
                                            //         $transport_to_id = $order_detail['site']['id'];
                                            //         break;
                                            //     }else{
                                            //         $transport_to = $sites[$pending['site_id']];
                                            //         $transport_to_id = $pending['site_id'];
                                            //     }
                                                
                                            
                                            // }
                                            // }
                                            // $status_name = $cancelled['status'];
                                            // $order_status = $cancelled['status'];
                                            // if($cancelled['is_transport_order']==1 && $cancelled['current_site_id'] != $cancelled['site_id']){
                                            //     $status_name = $cancelled['status']." ( ".$sites[$cancelled['site_id']]." )";
                                            //     $sitename = $sites[$cancelled['site_id']];
                                            //     $opt = $this->Custom->multiSiteStatuses($status_new,$sitename,$transport_to);
                                            //     if(!empty($cancelled['current_site_id']) && $cancelled['current_site_id'] != $cancelled['site_id']){
                                            //         $current_site_id = $cancelled['current_site_id'];
                                            //         $status_name = $cancelled['status_of_current_site_id']." ( ".$sites[$current_site_id]." )";
                                            //         $order_status = $cancelled['status_of_current_site_id'];
                                            //          $orderStatus = $cancelled['status'];
                                            //         $sitename = $sites[$current_site_id];
                                            //         $opt = $this->Custom->multiSiteChildStatuses($sitename,$transport_to,$orderStatus, $statusList);
                                            //     }   
                                                
                                            // }
                                            $data = $this->Custom->getTransportSiteData(
                                            $cancelled['order_history'],
                                            $cancelled['site_id'],
                                            $cancelled['order_details'],
                                            $cancelled['current_site_id'],
                                            $cancelled['status_of_current_site_id'],
                                            $cancelled['status'],
                                            $cancelled['is_transport_order'],
                                            $opt,$sites,$cancelled['transport_level'],$cancelled['created_by'],$outsite_japan_allowed_site,$cancelled['process_qual_check']);   
                                            $opt = $data['opt'];
                                            $transport_to = $data['transport_to'];
                                            $transport_to_id = $data['transport_to_id'];
                                            $lastTransportSite = $data['lastTransportSite'];
                                            $transport_levels = $data['transport_levels'];
                                            $order_status = $data['order_status'];
                                            $status_name = $data['status_name'];
                                            $order_history_site_id = $data['order_history_site_id'];
                                            $transport_to_site_level = $data['transport_to_site_level'];
                                            
                                            // EOC multi site
                                            ?>
                                            <td><?php 
                                            // SOC multi site - is_transport_order==1 is multi site order
                                            $flag = ($cancelled['is_transport_order']==1) ? "united_nation_flag.png": $cancelled['site']['flag']; 
                                            $title = ($cancelled['is_transport_order']==1) ? "" :($cancelled['site']['site_name']);
                                            // EOC multi site
                                            ?>
                                            <div class="flagdetails"><img src="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/<?php echo $flag; ?>" width="25" title="<?php echo $title; ?>">
                                                
                                            <!-- SOC multi site -->
                                                <?php  if($cancelled['is_transport_order']==1){
                                                    $requestorId = $pending['created_by'];
                                                        $requestorSite = $this->Custom->getRequestorSite($requestorId);
                                                         $isOutsiteJapan = $this->Custom->checkIsOutsiteJapan($lastTransportSite);
                                                    ?>
                                                <div class="tooltip-box tooltiptext">
                                                    <?php 
                                                        $transport_to_site_name = $cancelled['site']['site_name'];
                                                        $transport_to_flag = $cancelled['site']['flag'];
                                                        $progress = "tool-process";
                                                        $progressIcon = 'fa-refresh';
                                                        if(!empty($cancelled['current_site_id'])){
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
                                                    foreach($cancelled['order_details'] as $order_detail_key => $order_detail){
                                                        if(!empty($order_detail['order_site_id'])){
                                                            $order_details_count++;
                                                        }
                                                    }
                                                    $keys = array_column($cancelled['order_details'], 'id');
                                                    array_multisort($keys, SORT_ASC, $cancelled['order_details']);
                                                    
                                                        $k = 0;
                                                    foreach($cancelled['order_details'] as $order_detail_key => $order_detail){
                                                            if(!empty($order_detail['order_site_id'])){
                                                                $k++;
                                                                $transport_to_site_name = $order_detail['site']['site_name'];
                                                                $transport_to_flag = $order_detail['site']['flag'];
                                                                $progress = "tool-nostart";
                                                                $progressIcon = 'fa-circle';
                                                                if($cancelled['current_site_id']==$order_detail['order_site_id']){
                                                                    $progress = "tool-process";
                                                                    $progressIcon = 'fa-refresh';  
                                                                }  
                                                                if($cancelled['current_site_id']!=$order_detail['order_site_id'] && in_array($order_detail['order_site_id'],$order_history_site_id)){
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
                                                                if(in_array($lastTransportSite,$japan_id) && ($isOutsiteJapan != 1)) { ?>
                                                                <i class="fa fa-arrow-down aro" aria-hidden="true"></i>
                                                            <?php } }?>
                                                        </span>
                                                    </div>
                                                    <?php if($order_details_count !== $k){ ?>
                                                        <hr>
                                                    <?php } ?>    
                                                     <?php if($order_details_count == $k) {
                                                                if(in_array($lastTransportSite,$japan_id) && ($isOutsiteJapan != 1)) { 
                                                                ?>
                                                                 <hr>
                                                            <?php } }?>
                                                    <?php 
                                                            }
                                                        }
                                                    ?>  
                                                    <?php 
                                                       $progressbar = 0;
                                                      // if(in_array($lastTransportSite,$japan_id)) {
                                                           if(in_array($lastTransportSite,$japan_id) && ($isOutsiteJapan != 1)) {
                                                        $transportSiteName = $outsite_japan_allowed_site['site_name'];
                                                        $transportSiteFlag = $outsite_japan_allowed_site['flag'];    
                                                            
                                                         
                                                           if($cancelled['transport_level'] == -1) {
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
                                                        ?>  
                                                        <div class="toolflag"><img width="18" src="<?php echo $this->Url->image('uploads/flags/'.$transportSiteFlag); ?>"> <?php echo $transportSiteName; ?> <span class="tool-icon <?= $progress ?>"> <i
                                                            class="fa <?= $progressIcon ?>" aria-hidden="true"></i> <div> <?php
                                                        
                                                       }  ?>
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
                                            <?php /*<td><?= h($cancelled['request_id']) ?></td> */ ?>
                                            
                                            <td>
                                                
                                                <span class="flagdetails">
                                                    <?= h($cancelled['request_id']) ?><span class="tooltiptext"><span class="label1 label-cancelled"><?= h($this->Custom->modify($status_name)) ?></span><?= $order_delivery.' '.$expiditeval.' '.$order_chargeable.' '.$poFlag.' '.$order_total_version ?></span>
                                                </span>
                                                <?php echo $this->Custom->old_request_ids($cancelled['prev_req_id']);?>
                                            </td>
                                            
                                            <td><?= h($cancelled['program']) ?></td>
                                            <td><?= h($cancelled['user']['first_name']) . ' ' . h($cancelled['user']['last_name']) ?></td>
                                            <td><?= h($name) ?></td>
                                            <td><?php 
                                            if($cancelled['created'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($cancelled['created'])); }?></td>
                                           <td><?php if($cancelled['committed_delivery_date'] == NULL){
                                                echo '--' ;
                                             }else{
                                               echo date('m/d/Y', strtotime($cancelled['committed_delivery_date'])); } ?>
                                            </td>
                                            <td><?php 
                                            if($cancelled['processing_complete_date'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($cancelled['processing_complete_date'])); }?></td>
                                            <!--<td><span class="label label-cancelled"><i class="fa fa-check"></i><?//= h($this->Custom->modify($cancelled['status'])) ?></span></td>-->
                                            <td><?= h($cancelled['wafer_count']) ?></td>
                                            <?php 
                                            // below check added as internal reg. can only change status of his own
                                                if ($user['user_role_id'] == 3) {
                                                    /*if($cancelled['created_by'] != $user['id'] ){
                                                       $statuspermit = 'chkstatusapprover'; 
                                                    }*/
                                                    ?>
                                                    <td><span class="label label-cancelled chkstatusapprover"><i class="fa fa-check"></i><?= h($this->Custom->modify($cancelled['status'])) ?></span></td>
                                                <?php } /*else if($this->Custom->changeStatusPermission($cancelled['id']) == 1){ 
                                                    if($user['user_role_id'] == 1){
                                                        $statuspermit = "chkcancl";
                                                        $admin = "yes";
                                                    }else{
                                                        $admin = " ";
                                                        if($approver_manager == $user['id'] && in_array($cancelled['order_type'], $billback_order_type) && $cancelled['status'] == 'pending_manager_approval'){
                                                            $statuspermit = 'chkstatusapprover';                
                                                        }else if($cancelled['status'] == 'denied_order'){
                                                            $statuspermit = 'chkstatusapprover';
                                                        }else{
                                                            $statuspermit = "statuspermit";
                                                        }
                                                    }  
                                                    ?>
                                                    <td><span class="label label-cancelled <?= $statuspermit ?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($cancelled['status'])) ?></span>
                                                        <?php       
                                                        if($cancelled['order_chargeable'] == 1){
                                                            $opt = $status_new;
                                                        }
                                                        else
                                                        {
                                                            $opt = $noncharge_status;
                                                        }
                                                        echo $this->Form->control('status', ['required' => false,'admin' => $admin ,'options' => $opt, 'class' => 'form-control order_status canclchk none', 'value' => $cancelled['status'], 'label' => false, 'id' => 'cancelled_status']); ?>  <?php echo $this->Form->control('cancelledorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $cancelled['id'], 'label' => false, 'id' => 'cancelledorder_id']); ?>
                                                
                                                    </td>   
                                                <?php } */else { 
                                                    if($approver_manager == $user['id'] && in_array($cancelled['order_type'], $billback_order_type) && $cancelled['status'] == 'pending_manager_approval'){
                                                        if($user['user_role_id'] != 1){
                                                            $statuspermit = 'chkstatusapprover';
                                                        }else{
                                                            $statuspermit = 'chkcancl';
                                                        }
                                                    }else if($cancelled['status'] == 'denied_order'){
                                                        if($user['user_role_id'] != 1){
                                                            $statuspermit = 'chkstatusapprover';
                                                        }else{
                                                            $statuspermit = 'chkcancl';
                                                        }
                                                    }else{
                                                            $statuspermit = 'chkcancl';
                                                    }
                                                    // below check added as accountant can only change status of his own
                                                    /*if($cancelled['created_by'] != $user['id'] && $user['user_role_id'] == 4){
                                                       $statuspermit = 'chkstatusapprover'; 
                                                    }*/
                                                    ?>
                                                    <td class="order-status-change" data-email="<?=$cancelled['user']['email'];?>"  data-id="<?=$cancelled['order_type'];?>">
                                                        <span class="label label-cancelled <?= $statuspermit ?> " ><i class="fa fa-check"></i><?= h($this->Custom->modify($cancelled['status'])) ?></span>
                                                        <?php       
                                                        
                                                        
                                                        echo $this->Form->control('status', ['required' => false, 'options' => $opt, 'class' => 'form-control order_status canclchk none', 'value' => $cancelled['status'], 'label' => false, 'id' => 'cancelled_status']); ?>  <?php echo $this->Form->control('cancelledorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $cancelled['id'], 'label' => false, 'id' => 'cancelledorder_id']); ?>
                                                        <?php echo $this->Form->control('current_site_id', ['type'=>"hidden",'class'=>"current-site-id", "value"=>$transport_to_id, 'label' => false]); ?>
                                                        <?php echo $this->Form->control('site_id', ['type'=>"hidden",'class'=>"site-id", "value"=>$cancelled['site_id'], 'label' => false]); ?>
                                                        <?php echo $this->Form->control('current_site_name', ['type'=>"hidden",'class'=>"current-site-name", "value"=>$transport_to, 'label' => false]); ?>
                                                        <?php //echo $this->Form->control('transport_to_site_level', ['type'=>"hidden",'class'=>"transport-to-site-level", "value"=>array_search($transport_to_id,$transport_levels), 'label' => false]); ?>
                                                        <?php echo $this->Form->control('transport_to_site_level', ['type'=>"hidden",'class'=>"transport-to-site-level", "value"=>$transport_to_site_level, 'label' => false]); ?>
                                                        <?php echo $this->Form->control('transport_level', ['type'=>"hidden",'class'=>"transport-level", "value"=>$cancelled['transport_level'], 'label' => false]); ?>
                                                        <?php echo $this->Form->control('total_transport_level', ['type'=>"hidden",  "id" => "total_transport_level".$cancelled['id'],"value"=>(count($transport_levels) -1), 'label' => false]); ?>
                                                        <?php echo $this->Form->control('last_transport_site', ['type'=>"hidden",'class'=>"last_transport_site", "value"=>$lastTransportSite, 'label' => false]); ?>
                                                  </td>

                                                <?php } ?>
                                                <td><?php echo h($cancelled['curr_status_time']) //echo  h($completed['modified']) ?></td>
                                            <td>
                                             <?php /**  code commented as every role user can see edit page */ ?>
                                              <?php /*if($user['user_role_id'] != 3){ ?>
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $cancelled['id']], ['escape' => false]) ?>
                                                <?php } else if($cancelled['created_by'] == $user['id'] && ($user['user_role_id'] == 3)) { ?>
                                                 <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $cancelled['id']], ['escape' => false]) ?>
                                                <?php } else {  echo $this->Html->link(
                                                    '<i class="fa fa-pencil-square" aria-hidden="true" title="Permission Denied"></i>',
                                                    'javascript:void(0)',
                                                    ['escape' => false]
                                                ); }*/  ?>
                                                 <?php /** // code commented as every role user can see edit page */ ?>
                                                <?php echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $cancelled['id']], ['escape' => false]) ?>
                                           <?= $this->Html->link(__('<i class="fa fa-retweet" aria-hidden="true" title="Re-Order"></i>'), ['action' => 'reorder', $cancelled['id']], ['escape' => false]) ?>
                                          <!--  <?= $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View Order"></i>'), ['action' => 'view', $cancelled['id']], ['class' => 'view_order','data-attr' => $cancelled['id'],'escape' => false]) ?>    -->
                                            <?php // $this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete Order"></i>'), ['action' => 'delete', $cancelled['id']], ['escape' => false, 'confirm' => __('Are you sure you want to delete?', $cancelled['id'])]) ?>
                                            <?php if($user['user_role_id'] == 2){
                                                 echo $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View As Requester" style="color: #00a9e0;"></i>'), ['action' => 'edit', $cancelled['id'],'requester'], ['escape' => false]); 
                                                } ?>
                                           <?php if($user['user_role_id'] != 3){ ?>
                                                <?php echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $cancelled['id']], ['escape' => false]) ?>
                                            <?php if (!empty($cancelled['document'])) {
                                                            $filename = $cancelled['document'];
                                                            $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                                            if(file_exists($filename)){?>
                                            <?php echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $cancelled['document'],'id' => $cancelled['id'])], ['escape' => false]) ?>
                                           <?php }}} ?>
                                           <?php  if(in_array($user['user_role_id'], Configure::read('delete_order_access'))) {
                                                    echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete Order"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'order_delete','id' => $cancelled['id']]); 
                                                } ?>
                                            </td>
                                            
                                        </tr>
                                        <?php
                                        $i++;
                                    endforeach;
                                    ?>
                                </tbody>
                            <?php } else { ?>
                                <tr><td colspan="8">No Cancelled Orders</td></tr>
<?php } ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php }else{ ?>
    <div class="wrapper-content-inner animated fadeInRight search-main search-main-index">
        <div class="ibox-tools ">
            <div class="btn-group ">
                <a class="btn btn-primary btn-sm btn-darkGray  all-btn " href=<?php echo $site_url."admin/orders/cancelledorders".$params; ?>><?= $this->Custom->langSettings('ORDER_MANAGE_TITLE_CANCELLED',$setlanguage) ?></a>
           </div>
        </div>
    </div>
<?php } ?>
<!-- Save Searched data Modal start -->
<div id="saveSearchModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Save Search Name</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <div class="tab-content col-md-12">
                        <div class="row">
                        <?= $this->Form->create(null,['url'=>Router::url(['controller'=>'orders','action'=>'orderSaveAdvancedSearch'],true), 'class' => 'form-horizontal','id' => 'savesearchform']) ?>
                        <div class="col-md-8">
                            <input type="text" value="" placeholder="Search Name" id="search_name" name="search_name" class=" form-control">
                            <input type="hidden" value="<?php echo $querystring ?>" name = "search_value" class=" form-control">
                            </div>
                            <div class="col-md-2">
                                <div class="text-center"><button type="submit" id="savesearch" class="btn btn-info btn-md"><?= $this->Custom->langSettings('COMMON_SUBMIT', $setlanguage); ?></button></div>
                            </div>
                            <?= $this->Form->end() ?>
                        </div>
                    </div><!-- tab content --> 
               </div><!-- end of container -->
            </div>
        </div>
    </div>
</div>
<!-- save searched data Modal end -->
<!-- Search history Modal start -->
<div id="searchHistoryModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Search History</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <div class="tab-content col-md-12">
                        <div class="row">
                            <div class="ibox-content">
                                <div class="table-responsive">
                                    <table id = "searchHistoryTable" class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th>Search Name</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach($searchData as $sdata): 
                                     //  print_r($sdata['search_value']); exit;
                                    $ss =  $sdata['search_value']; ?>
                                    <tr>
                                    <td> <?= h($sdata['search_name']) ?></td>
                                    <td><a href="<?=Router::url(['controller'=>'orders', 'action'=>'index'],true);?>?<?=$ss;?>"><i class="fa fa-eye" aria-hidden="true" title="View Order Listing"></i></a> </td>
                                    </tr>
                                    <?php  endforeach;  ?>
                                    </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div><!-- tab content --> 
               </div><!-- end of container -->
            </div>
        </div>
    </div>
</div>
<!-- Search History Modal end -->
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<?= $this->Html->script('plugins/dataTables/datatables.min.js') ?>
<!-- <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>-->
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" /> 

<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
</script>
<script>
  
    $(document).on('click','.add-group',function(e){
        var id = $(this).attr('id');
        //alert(id);
        $('#orderId').val(id);
        $("#addRecipeModal").modal('show');
        return false;
       
    });

    
//    $(document).on('mousedown','.view_order',function(e){
//        var order_id = $(this).attr('data-attr');
//        if(order_id && (e.which == 2 || e.which == 1)){
//            $.ajax({
//                method: "POST",
//                url: base_url + "/admin/orders/order-view/" + order_id,
//                data: {status: status},
//                success: function (data) {
//                    
//                }
//            });
//        }
//    })
    $(document).ready(function () {
        // $('input[name="search_requestdate"]').daterangepicker({
        //     autoUpdateInput: false,
        //     opens: 'left'
        // }, function(start, end, label) {
        //     console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
        //     $('input[name="search_requestdate"]').val(start.format('MM/DD/YYYY') + ' - ' + end.format('MM/DD/YYYY'));
        // });
        if($('#history_btn').val() !== "exist")
        {
            $('#search_history_filter').hide();
        }
        /**  validation for save advance searched data*/
        $("#savesearchform").validate({
			rules: {
				search_name: {
                    required: true,
                    normalizer: function(value){
                        return $.trim(value);
                    },
                    remote: {
                        url: base_url + "admin/orders/check-name-exist-or-not/",
                        type: "get"
                    }
                }
            },
			messages: {
				search_name:{
                    required: "Please insert search name.",
                    remote: "Name already exists",
                } 
			}
        });
        /** // validation for save advance searched data*/
        $("#search-organization").on("change", function () {
            if ($(this).val() == 0)
            {
                $("#searchDepartment").hide();
                $("#searchStatus").hide();
            } else
            {
                var organizationid = $(this).val();
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/getDepartmentByOrg/" + organizationid,
                    data: {status: status},
                    dataType: 'json',
                    success: function (data) {
                        if(data.status == 'success'){
                            $("#searchDepartment").show();
                            $("#searchStatus").show();
                            $("#depstatus").val(0);
                            $('#search-department').html(data.data);
                        }else{
                            $("#searchDepartment").show();
                            $("#searchStatus").show();
                            $("#depstatus").val(0);
                            $('#search-department').html(data.data);
                            //$("#searchDepartment").hide();
                        }
                    }
                });
                
            }
        });
        
        $(document).on("change",'#depstatus',function () {            
            var status = $(this).val();
            var organizationid = $('#search-organization').val();            
            $.ajax({
                method: "POST",
                url: base_url + "/admin/orders/getDepartmentByOrg/" + organizationid +"/"+ status,
                data: {status: status},
                dataType: 'json',
                success: function (data) {
                    if(data.status == 'success'){
                        $("#searchDepartment").show();
                        $("#searchStatus").show();
                        $('#search-department').html(data.data);
                    }else{
                        $("#searchDepartment").show();
                        $("#searchStatus").show();
                        $('#search-department').html(data.data);
                        //$("#searchDepartment").hide();
                    }
                }
            });
        });
        
        $(".order_delete").on("click",function(e){
            e.preventDefault();
            var order_id = $(this).attr("id");
        
            swal({
                text: "Are you sure you want to delete ?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    
                    $(this).parents("tr").remove();
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/orders/delete/" + order_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                           if(data == 'success'){
                                swal({
                                    text: "Order deleted successfully!",
                                    icon: "success",
                                    dangerMode: false,
                                }).then(function(value){
                                    location.reload();
                                });
                            }
                            else{
                                swal({
                                    text: "Unable to delete order!",
                                    icon: "warning",
                                    dangerMode: false,
                                }).then(function(value){
                                    location.reload();
                                });
                            }
                        }
                    });
                } 
            });
         });  
        $('#pending_filter').css("float", "right");

        //pending
        $('.pendingchk').hide();
        $('.chkpending').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });

        //processing
        $('.processingchk').hide();
        $('.chkprocessing').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });

        //complete
        $('.completechk').hide();
        $('.chkcomplete').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });


        //cancel
        $('.canclchk').hide();
        $('.chkcancl').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });

        //change status
        $('.order_status').on('change', function () {
            //$("#changeorderstatus").modal('show');return false;
            var obj = $(this); 
            var order_id = $(this).parents().next().val();
            //alert(order_id);
            var status = $(this).val();
            var current_site_id = 0;
            current_site_id = $(this).closest(".order-status-change").find(".current-site-id").val();
            var site_id = 0;
            site_id = $(this).closest(".order-status-change").find(".site-id").val();
            var current_site_name = 0;
            current_site_name = $(this).closest(".order-status-change").find(".current-site-name").val();
            var transport_level = 0;
            transport_level = $(this).closest(".order-status-change").find(".transport-level").val();
            var transport_to_site_level = 0;
            transport_to_site_level = $(this).closest(".order-status-change").find(".transport-to-site-level").val();
            var last_transport_site = 0;
            last_transport_site = $(this).closest(".order-status-change").find(".last_transport_site").val();
            var total_transport_level = 0;
            total_transport_level = $("#total_transport_level" + order_id).val();
            //$("#changeorderstatus").modal('show');
            //$('#orderstatusval').val(status);
            //$('#orderidval').val(order_id);
            //alert(last_transport_site);
            var admin = $(this).attr('admin');
            $noti = "";
            $title = "";
            if(admin == "yes"){
                $noti = "There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.";
                $title = "Are you sure to change the status?";
            }else{
                $noti = "Are you sure to change the status?";
            }
            $('.api-loading').show();
            if(status=="transport_shipping"){
                $noti = "Are you sure to Transport/Shipping "+current_site_name+"?";
            }
            swal({
                title: $title,
                text: $noti ,
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    var orderForEmail = obj.parents('td').data('email');
                    var project_type = obj.parents('td').data('id');
                    console.log('Email : '+orderForEmail);
                    console.log('Project Type : '+project_type);
                    if(project_type==1 && status=='pending_wafer_service_approval'){
                        console.log('Project Type : '+project_type+', Status : '+status);
                        var checkSSOStatus = checkSsoOnStatusChange('userPrincipalName', orderForEmail);
                    }else if(project_type==0 && status=='pending_manager_approval'){
                        console.log('Project Type : '+project_type+', Status : '+status);
                        var checkSSOStatus = checkSsoOnStatusChange('userPrincipalName', orderForEmail);
                    }else{
                        $('#sso_request_completed').val(1);
                    }
                    var myVar =  setInterval(function(){
                                var sso_request_completed = $('#sso_request_completed').val();
                                if(sso_request_completed==1){
                                    clearInterval(myVar); 
                                    $.ajax({
                                        method: "POST",
                                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                                        data: {status: status,current_site_id: current_site_id,transport_level:transport_level,site_id:site_id,transport_to_site_level:transport_to_site_level,last_transport_site:last_transport_site,total_transport_level:total_transport_level},
                                        dataType: 'json',
                                        success: function (data) {
                                            $('.api-loading').hide();
                                            if(data.status == 'success'){
                                                swal({
                                                    text: data.msg,
                                                    icon: "success",
                                                    dangerMode: false,
                                                }).then(function(value){
                                                    location.reload();
                                                });
                                            }else{
                                                swal({
                                                    text: data.msg,
                                                    icon: "warning",
                                                    dangerMode: false,
                                                }).then(function(value){
                                                    location.reload();
                                                });
                                            }               
                                                    
                                        }           
                                    });
                                }                             
                            }, 1000);
                        
                    
                }else{
                    $('.api-loading').hide();
                } 
            });
        });

        $('#pending').DataTable(
            //{"bSort": false, "bPaginate": false, "language": {search: "", searchPlaceholder: "Search..."}, }
            {"bSort": false, "bPaginate": false,searching: false, }
        );
        $('#processing').DataTable(
            //{"bSort": false, "bPaginate": false, "language": {search: "", searchPlaceholder: "Search..."}, }
            {"bSort": false, "bPaginate": false,searching: false,}
        );


    });






</script>
<?= $this->element('Modal/add_recipe_group') ?>
<?= $this->element('Modal/view_recipe_group') ?>