<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order[]|\Cake\Collection\CollectionInterface $orders
 */
use Cake\Core\Configure;
$cancellation_status = Configure::read('cancellation_status');
$status_for_requestor = Configure::read('status_for_requestor_internal');
?>
<style>
    .dataTables_filter label { float: right; }
    .none{display: none;}
    #userNote{border: 1px solid #EAEAEA;padding: 10px;width: 100%;}
    .label.label-processing{display: inline-block;padding: 5px 5px;}
    .label{float: left;padding: 5px;}
    
</style>
<?php $user = $this->request->session()->read('Auth.User'); 
$exact_url = parse_url($_SERVER['REQUEST_URI']);
$params = (isset($exact_url['query'])) ? "?".$exact_url['query'] : "";
//if($user['user_role_id'] != 3) { 
?>
<div class="wrapper-content-inner animated fadeInRight search-main search-main-index">
<div class="advance-serach">
<button type="button" class="btn btn-info btn-sm text-right adv-button" data-toggle="collapse" data-target="#demo">Advanced Search</button>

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
                    <div class="col-md-2 search-box-height" id="data_1">
                        <div class="form-group" >
                            <div class="input-group date more-padd">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?php if(isset($search_requestdate)){echo $search_requestdate;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $setlanguage) ?>" id="search_requestdate" name="search_requestdate">
                            </div>
                        </div>
                    </div> 
                     <div class="col-md-3 search-box-height"> 
                     <input type="text" value="<?php if(isset($search_program)){echo $search_program;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM',$setlanguage) ?>" id="search_program" name="search_program" class=" form-control"> 
                     </div>
                     
                     <div class="col-md-3 search-box-height"> 
                     <input type="text" value="<?php if(isset($search_project)){echo $search_project;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_FIELD_PROJECT',$setlanguage) ?>" id="search_program" name="search_project" class=" form-control"> 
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
   <div class="col-md-2 search-box-height">
   <div class="form-group search-mar">
         <?php
         if (isset($search_organization)) {
             $valorg = $search_organization;
         } else {
             //$valorg = ($user['business_unit']) ? $user['business_unit'] : "";
             $valorg = '';
         }
         ?>
         <?php echo $this->Form->control('search_organization', ['required' => false, 'options' => $organization, 'class' => 'form-control ','id' => 'search-organization', 'value' => $valorg, 'label' => false, 'empty' => $this->Custom->langSettings('USER_FIELD_ORGANIZATION',$setlanguage)]); ?>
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
         <?php echo $this->Form->control('search_department', ['required' => false, 'options' => $department, 'class' => 'form-control ','id' => 'search-department','value' => $valdprt, 'label' => false, 'empty' => $this->Custom->langSettings('USER_FIELD_DEPARTMENT',$setlanguage)]); ?>
     </div>
     </div>
         <div class="col-md-2 text-right top-margin">
                                               <?php echo $this->Form->button($this->Custom->langSettings('COMMON_SEARCH',$setlanguage), ['class'=>"btn btn-primary","name" => "submit" ,"value" => "submit" ,'id'=>"search_filter"]); ?>
                <?php //echo $this->Html->link($this->Custom->langSettings('COMMON_CLEAR',$setlanguage), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white')); ?>
               <?php echo $this->Form->button($this->Custom->langSettings('COMMON_CLEAR',$setlanguage), ['class'=>"btn btn-primary","name" => "clear" ,"value" => "clear" ,'id'=>"search_filter"]); ?>
                      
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
                                        <!--th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_ESTIMATED_COMPLETED_DATE', $setlanguage) ?></th-->
                                        <th><?= $this->Custom->langSettings('ORDER_WAFER_COUNT', $setlanguage) ?>  </th>
                                        <th><?= $this->Custom->langSettings('COMMON_STATUS', $setlanguage) ?>  </th>
                                        <?php if ($user['user_role_id'] == 1) { ?>
                                        <th><div style="width: 70px;"><?= $this->Custom->langSettings('TIME_AT_STATUS', $setlanguage) ?></div></th>
                                        <?php } ?>
                                        <th class="langhelp"><?= $this->Custom->langSettings('COMMON_ACTIONS', $setlanguage) ?> <?= $this->Custom->langtextSettings('COMMON_ACTIONS', $setlanguage) ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    //echo '<pre>';print_r($pendingOrders);
                                    //pr($pendingOrders);
                                    $i = 1;
                                    foreach ($pendingOrders as $pending):
                                        $approver_manager = '';
                                        if(isset($pending['user']['approver_manager'])){
                                            $approver_manager = $pending['user']['approver_manager'];
                                        }
                                        if(in_array($pending['order_type'], $billback_order_type)){
                                            $status_new = $status_japan;
                                        }else{
                                            $status_new = $status;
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

                                        <tr>
                                            <td><img src="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/<?php echo $pending['site']['flag'] ?>" width="25" title="<?= h($pending['site']['site_name']) ?>"></td>
                                            <td class="flagdetails"><?= h($pending['request_id']) ?>
                                                <div class="tooltiptext"><span class="label1 label-pending <?= $pending['status'].'_class'?> "><?= h($this->Custom->modify($pending['status'])) ?></span><?= $order_delivery.' '.$expiditeval.' '.$order_chargeable.' '.$poFlag.' '.$order_total_version?></div>
                                            </td>
                                            <td><?= h($pending['program']) ?></td>  
                                            <td><?= h($pending['user']['first_name']) . ' ' . h($pending['user']['last_name']) ?></td>
                                            <td><?= h($name) ?></td>
                                            <td><?php if($pending['created'] == NULL){
                                                echo '--' ;
                                             }else{
                                               echo date('m/d/Y', strtotime($pending['created'])); } ?>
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
                                                    if(in_array($pending['status'], $internal_registrant_status) && $pending['version'] <= 2){
                                                        if(array_key_exists($pending['status'],$status_for_requestor)){
                                                            $cancellation_status = array_merge($status_for_requestor,$cancellation_status);
                                                        }else{
                                                            $cancellation_status1[$pending['status']] = $pending['status'];
                                                            $cancellation_status = array_merge($cancellation_status1,$cancellation_status);
                                                        }
                                                        
                                                        if($approver_manager == $user['id'] && in_array($pending['order_type'], $billback_order_type) && $pending['status'] == 'pending_manager_approval'){                
                                                            $statuspermit = 'chkstatusapprover';                
                                                        }else if($this->Custom->changeStatusPermission($pending['id']) == 0){
                                                            $class = 'chkpending';
                                                        }else{
                                                            $class = 'statuspermit';
                                                        }
                                                        ?>
                                                            <td>
                                                                <span class="label label-pending <?= $pending['status'].'_class'?> <?= $class?>">
                                                                    <i class="fa fa-check"></i><?= h($this->Custom->modify($pending['status'])) ?>
                                                                </span>
                                                                    <?php 	echo $this->Form->control('status', ['required' => false, 'options' => $cancellation_status, 'class' => 'form-control  order_status pendingchk none', 'value' => $pending['status'], 'label' => false, 'id' => 'pending_status']); ?> 
                                                                <?php echo $this->Form->control('pendingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $pending['id'], 'label' => false, 'id' => 'pendingorder_id']); ?>
                                                            </td>

                                                            <?php  } else { ?>
                                                        <td>
                                                            <span class="label label-pending <?= $pending['status'].'_class'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($pending['status'])) ?></span>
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
                                                    ?>
                                                    <td>
                                                        <span class="label label-pending <?= $pending['status'].'_class'?> <?= $statuspermit?>">
                                                            <i class="fa fa-check"></i><?= h($this->Custom->modify($pending['status'])) ?>
                                                        </span>
                                                        <?php 

                                                            $opt = $pending_wafer_status;
                                                            echo $this->Form->control('status', ['required' => false, 'options' => $opt, 'class' => 'form-control  order_status pendingchk none', 'value' => $pending['status'], 'label' => false, 'id' => 'pending_status']); ?>         
                                                            <?php echo $this->Form->control('pendingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $pending['id'], 'label' => false, 'id' => 'pendingorder_id']); ?>
                                                    </td>                                 
                                                    <!--td><span class="label label-pending statuspermit"><i class="fa fa-check"></i><?= h($this->Custom->modify($pending['status'])) ?></span></td-->
                                                <?php } else if($this->Custom->changeStatusPermission($pending['id']) == 1){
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

                                                <?php }else { 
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

                                                    ?>
                                                    <td>
                                                        <span class="label label-pending <?= $pending['status'].'_class'?> <?= $statuspermit?>">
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
                                                        echo $this->Form->control('status', ['required' => false, 'options' => $opt, 'class' => 'form-control  order_status pendingchk none', 'value' => $pending['status'], 'label' => false, 'id' => 'pending_status']); ?>         <?php echo $this->Form->control('pendingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $pending['id'], 'label' => false, 'id' => 'pendingorder_id']); ?>
                                                    </td>

                                                <?php } ?>
                                                <?php if ($user['user_role_id'] == 1) { ?>
                                                        <td> <?php echo h($pending['curr_status_time']); //echo  h($pending['modified']) ?></td> 
                                                <?php } ?>
                                         
                                                <td class="actions">
                                                    <?php if($user['user_role_id'] != 3){ ?>
                                                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $pending['id']], ['escape' => false]) ?>
                                                    <?php } else if($pending['created_by'] == $user['id'] && ($user['user_role_id'] == 3)) { ?>
                                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $pending['id']], ['escape' => false]) ?>
                                                    <?php } else {  
                                                        echo $this->Html->link('<i class="fa fa-pencil-square" aria-hidden="true" title="Permission Denied"></i>','javascript:void(0)',['escape' => false]);
                                                        } ?>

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
                                        <!--th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_ESTIMATED_COMPLETED_DATE', $setlanguage) ?></th-->
                                        <th><?= $this->Custom->langSettings('ORDER_WAFER_COUNT', $setlanguage) ?>  </th>
                                        <th style="width: 165px;"><?= $this->Custom->langSettings('COMMON_STATUS', $setlanguage) ?>  </th>
                                        <?php if ($user['user_role_id'] == 1) { ?>
                                        <th><div style="width: 70px;"><?= $this->Custom->langSettings('TIME_AT_STATUS', $setlanguage) ?></div></th>
                                        <?php } ?>
                                        <th class="langhelp"><?= $this->Custom->langSettings('COMMON_ACTIONS', $setlanguage) ?> <?= $this->Custom->langtextSettings('COMMON_ACTIONS', $setlanguage) ?></th>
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
                                            $status_new = $status_japan;
                                        }else{
                                            $status_new = $status;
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
                                            <td><img src="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/<?php echo $processing['site']['flag'] ?>" width="25" title="<?= h($processing['site']['site_name']) ?>"></td>
                                            <?php /*<td><?= h($processing['request_id']) ?></td>*/?>
                                            <td class="flagdetails"><?= h($processing['request_id']) ?><span class="tooltiptext"><span class="label1 label-processing <?= $processing['status'].'_class'?>"><?= h($this->Custom->modify($processing['status'])) ?></span><?= $order_delivery.' '.$expiditeval.' '.$order_chargeable.' '.$poFlag.' '.$order_total_version?></span></td>
                                            
                                            <td><?= h($processing['program']) ?></td>
                                            <td><?= h($processing['user']['first_name']) . ' ' . h($processing['user']['last_name']) ?></td>
                                            <td><?= h($name) ?></td>
                                            <td><?php 
                                            if($processing['created'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($processing['created'])); }?></td>
                                            <!--td><?php 
                                            if($processing['processing_complete_date'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($processing['processing_complete_date'])); }?></td-->
                                            <!--<td><span class="label label-processing"><i class="fa fa-check"></i><?//= h($this->Custom->modify($processing['status'])) ?></span></td>-->
                                            <td><?= h($processing['wafer_count']) ?></td>
                                            <?php 
                                            
                                                if ($user['user_role_id'] == 3) { ?>
                                                    <td><span class="label label-processing <?= $processing['status'].'_class'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($processing['status'])) ?></span></td>
                                                <?php } else if($this->Custom->changeStatusPermission($processing['id']) == 1){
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
                                                <?php } else { 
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
                                                    ?>
                                                    <td>
                                                        <span class="label label-processing <?= $processing['status'].'_class'?> <?= $statuspermit?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($processing['status'])) ?></span>
                                                        <?php if($processing['order_chargeable'] == 1){
                                                            $opt = $status_new;
                                                        }
                                                        else
                                                        {
                                                             $opt = $noncharge_status;
                                                        }
                                                        echo $this->Form->control('status', ['required' => false, 'options' => $status_new, 'class' => 'form-control order_status processingchk none', 'value' => $processing['status'], 'label' => false, 'id' => 'processing_status']); ?>   <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $processing['id'], 'label' => false, 'id' => 'processingorder_id']); ?>
                                                    </td>
                                                <?php } ?>
                                                    
                                                    
                                                <?php if ($user['user_role_id'] == 1) { ?>
                                                      <td><?php echo h($processing['curr_status_time']); //echo h($processing['modified']); ?></td> 
                                                <?php } ?>
                                                <td>
                                                    <?php if($user['user_role_id'] != 3){ ?>
                                                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $processing['id']], ['escape' => false]) ?>
                                                    <?php } else if($processing['created_by'] == $user['id'] && ($user['user_role_id'] == 3)) { ?>
                                                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $processing['id']], ['escape' => false]) ?>
                                                    <?php } else {  echo $this->Html->link(
                                                    '<i class="fa fa-pencil-square" aria-hidden="true" title="Permission Denied"></i>',
                                                    'javascript:void(0)',
                                                    ['escape' => false]
                                                    ); }  ?>
                                                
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
                                                     $opt = $noncharge_status;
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
                                        <!--th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_ESTIMATED_COMPLETED_DATE',$setlanguage) ?></th-->
                                        <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_PROCESSING_COMPLETED_DATE',$setlanguage) ?></th>
                                        <th><?= $this->Custom->langSettings('SHIPPED_DATE',$setlanguage) ?></th>
                                        <th><?= $this->Custom->langSettings('ORDER_WAFER_COUNT', $setlanguage) ?>  </th>
                                        <th><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?>  </th>
                                        <?php if ($user['user_role_id'] == 1) { ?>
                                        <th><div style="width: 70px;"><?= $this->Custom->langSettings('TIME_AT_STATUS', $setlanguage) ?></div></th>
                                        <?php } ?>
                                        <th class="langhelp"><?= $this->Custom->langSettings('COMMON_ACTIONS',$setlanguage) ?> <?= $this->Custom->langtextSettings('COMMON_ACTIONS', $setlanguage) ?></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    //echo '<pre>';print_r($pendingOrders);
                                    $i = 1;
                                    foreach ($completedOrders as $completed):
                                        $approver_manager = '';
                                        if(isset($completed['approver_manager'])){
                                            $approver_manager = $completed['approver_manager'];
                                        }
                                        if(in_array($completed['order_type'], $billback_order_type)){
                                            $status_new = $status_japan;
                                        }else{
                                            $status_new = $status;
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
                                       $name =  ($completed['first_name']) ? $completed['first_name']." ".$completed['last_name'] : "--";
                                      
                                        ?>
                                        <tr>
                                            <td><img src="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/<?php echo $completed['flag'] ?>" width="25" title="<?= h($completed['site_name']) ?>"></td>
                                            <?php /*<td><?= h($completed['request_id']) ?></td>*/ ?>
                                            <td class="flagdetails"><?= h($completed['request_id']) ?><span class="tooltiptext"><span class="label1 label-primary <?= $completed['status'].'_class'?>"><?= h($this->Custom->modify($completed['status'])) ?></span><?= $order_delivery.' '.$expiditeval.' '.$order_chargeable.' '.$poFlag.' '.$order_total_version  ?></span></td>
                                            <td><?= h($completed['program']) ?></td>
                                            <td><?= h($completed['users_first_name']) . ' ' . h($completed['users_last_name']) ?></td>
                                            <td><?= h($name) ?></td>
                                            <td><?php 
                                            if($completed['created'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($completed['created'])); }?></td>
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
                                                echo 'NULL' ;
                                                
                                            }?></td>
                                            <!--<td><span class="label label-primary"><i class="fa fa-check"></i><?//= h($this->Custom->modify($completed['status'])) ?></span></td>-->
                                            <td><?= h($completed['wafer_count']) ?></td>
                                            <?php 
                                                if ($user['user_role_id'] == 3) { ?>
                                                    <td><span class="label label-primary <?= $completed['status'].'_class'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($completed['status'])) ?></span></td>
                                                <?php } else if($this->Custom->changeStatusPermission($completed['id']) == 1){ 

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
                                                <?php } else {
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
                                                    <td>
                                                        <span class="label label-primary <?= $completed['status'].'_class'?> <?= $statuspermit ?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($completed['status'])) ?></span>
                                                        <?php if($completed['order_chargeable'] == 1){
                                                        $opt = $status_new;
                                                    }
                                                    else
                                                    {
                                                         $opt = $noncharge_status;
                                                    }
                                                    echo $this->Form->control('status', ['required' => false, 'options' => $opt, 'class' => 'form-control order_status completechk none', 'value' => $completed['status'], 'label' => false, 'id' => 'completed_status']); ?>
                                                    <?php echo $this->Form->control('completedorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $completed['id'], 'label' => false, 'id' => 'completedorder_id']); ?>
                                                                                        </td>

                                                <?php } ?>
                                            <?php if ($user['user_role_id'] == 1) { ?>
                                            <td><?php echo h($completed['curr_status_time']) //echo  h($completed['modified']) ?></td> 
                                            <?php } ?>
                                            <td>
                                                <?php if($user['user_role_id'] != 3){ ?>
                                                <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $completed['id']], ['escape' => false]) ?>
                                                <?php } else if($completed['created_by'] == $user['id'] && ($user['user_role_id'] == 3)) { ?>
                                                 <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $completed['id']], ['escape' => false]) ?>
                                                <?php } else {  echo $this->Html->link(
                                                    '<i class="fa fa-pencil-square" aria-hidden="true" title="Permission Denied"></i>',
                                                    'javascript:void(0)',
                                                    ['escape' => false]
                                                ); }  ?>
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
                                            <th><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_ESTIMATED_COMPLETED_DATE', $setlanguage) ?></th>
                                            <th><?= $this->Custom->langSettings('ORDER_WAFER_COUNT', $setlanguage) ?>  </th>
                                            <th><?= $this->Custom->langSettings('COMMON_STATUS', $setlanguage) ?>  </th>
                                            <th><div style="width: 70px;"><?= $this->Custom->langSettings('TIME_AT_STATUS', $setlanguage) ?></div></th>
                                            <th class="langhelp"><?= $this->Custom->langSettings('COMMON_ACTIONS', $setlanguage) ?> <?= $this->Custom->langtextSettings('COMMON_ACTIONS', $setlanguage) ?></th>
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
                                            $status_new = $status_japan;
                                        }else{
                                            $status_new = $status;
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
                                            <td><img src="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/<?php echo $cancelled['site']['flag'] ?>" width="25" title="<?= h($cancelled['site']['site_name']) ?>"></td>
                                            <?php /*<td><?= h($cancelled['request_id']) ?></td> */ ?>
                                            <td class="flagdetails"><?= h($cancelled['request_id']) ?><span class="tooltiptext"><span class="label1 label-cancelled"><?= h($this->Custom->modify($cancelled['status'])) ?></span><?= $order_delivery.' '.$expiditeval.' '.$order_chargeable.' '.$poFlag.' '.$order_total_version ?></span></td>
                                            <td><?= h($cancelled['program']) ?></td>
                                            <td><?= h($cancelled['user']['first_name']) . ' ' . h($cancelled['user']['last_name']) ?></td>
                                            <td><?= h($name) ?></td>
                                            <td><?php 
                                            if($cancelled['created'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($cancelled['created'])); }?></td>
                                            <td><?php 
                                            if($cancelled['processing_complete_date'] == NULL){
                                                echo '--' ;
                                            }else{
                                            echo date('m/d/Y', strtotime($cancelled['processing_complete_date'])); }?></td>
                                            <!--<td><span class="label label-cancelled"><i class="fa fa-check"></i><?//= h($this->Custom->modify($cancelled['status'])) ?></span></td>-->
                                            <td><?= h($cancelled['wafer_count']) ?></td>
                                            <?php 
                                                if ($user['user_role_id'] == 3) { ?>
                                                    <td><span class="label label-cancelled"><i class="fa fa-check"></i><?= h($this->Custom->modify($cancelled['status'])) ?></span></td>
                                                <?php } else if($this->Custom->changeStatusPermission($cancelled['id']) == 1){ 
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
                                                <?php } else { 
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
                                                    ?>
                                                    <td>
                                                        <span class="label label-cancelled <?= $statuspermit ?> " ><i class="fa fa-check"></i><?= h($this->Custom->modify($cancelled['status'])) ?></span>
                                                        <?php       
                                                        if($cancelled['order_chargeable'] == 1){
                                                            $opt = $status_new;
                                                        }
                                                        else
                                                        {
                                                            $opt = $noncharge_status;
                                                        }
                                                        echo $this->Form->control('status', ['required' => false, 'options' => $opt, 'class' => 'form-control order_status canclchk none', 'value' => $cancelled['status'], 'label' => false, 'id' => 'cancelled_status']); ?>  <?php echo $this->Form->control('cancelledorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $cancelled['id'], 'label' => false, 'id' => 'cancelledorder_id']); ?>
                                                  </td>

                                                <?php } ?>
                                                <td><?php echo h($cancelled['curr_status_time']) //echo  h($completed['modified']) ?></td>
                                            <td>
                                              <?php if($user['user_role_id'] != 3){ ?>
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $cancelled['id']], ['escape' => false]) ?>
                                                <?php } else if($cancelled['created_by'] == $user['id'] && ($user['user_role_id'] == 3)) { ?>
                                                 <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $cancelled['id']], ['escape' => false]) ?>
                                                <?php } else {  echo $this->Html->link(
                                                    '<i class="fa fa-pencil-square" aria-hidden="true" title="Permission Denied"></i>',
                                                    'javascript:void(0)',
                                                    ['escape' => false]
                                                ); }  ?>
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

<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('plugins/dataTables/datatables.min.js') ?>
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
        $("#search-organization").on("change", function () {
            if ($(this).val() == 0)
            {
                $("#searchDepartment").hide();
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
                            $('#search-department').html(data.data);
                        }else{
                            $("#searchDepartment").show();
                            $('#search-department').html(data.data);
                            //$("#searchDepartment").hide();
                        }
                    }
                });
                
            }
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

            var order_id = $(this).parents().next().val();
            //alert(order_id);
            var status = $(this).val();
            //$("#changeorderstatus").modal('show');
            //$('#orderstatusval').val(status);
            //$('#orderidval').val(order_id);
            var admin = $(this).attr('admin');
            $noti = "";
            $title = "";
            if(admin == "yes"){
                $noti = "There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.";
                $title = "Are you sure to change the status?";
            }else{
                $noti = "Are you sure to change the status?";
            }
            swal({
                title: $title,
                text: $noti ,
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                        data: {status: status},
                        dataType: 'json',
                        success: function (data) {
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