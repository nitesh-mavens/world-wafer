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
$order_status_change_permisons = Configure::read('order_status_change_permisons');
$user = $this->request->session()->read('Auth.User');
$user_main_role_id = $this->request->session()->read('user_main_role_id');
$cls = "fa fa-fw fa-sort";
//$cls = "";
?>
<style>
.order-search {
    float:right;
} 
.comm_date{display: none;}
#saveSearchModal .modal-content{height: 170px;}
</style>
<?php   $sort_col = isset($sortCol['field_name']) ? $sortCol['field_name'] : '';?>
            <input type="hidden" value="<?php echo $sort_col; ?>" class="sorting_col">
<div class="wrapper-content-inner animated fadeInRight">
<!--    <div class="row">
        <div class="col-lg-12">

            <div class="top-buttons pull-left">
                <ul class="no-padding">
                    <li class="btn btn-sm btn-white new-button"><i class="fa fa-file-text-o"></i><?= $this->Html->link(__($this->Custom->langSettings('ORDER_CREATE_TITLE', $setlanguage)), ['action' => 'add']) ?></li>
                </ul>
            </div>
        </div>
    </div>-->
    <!--<div class="paginator">
        <ul class="pagination">
            <?//= $this->Paginator->first('<< ' . __('first')) ?>
            <?//= $this->Paginator->prev('< ' . __('previous')) ?>
            <?//= $this->Paginator->numbers() ?>
            <?//= $this->Paginator->next(__('next') . ' >') ?>
            <?//= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?//= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
    </div>-->






<input type="hidden" id="sso_request_completed" value="0">


    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title cancel-order">
                    <h5><?= $this->Custom->langSettings('ORDER_MANAGE_TITLE_CANCELLED', $setlanguage) ?></h5>
                    <?php 
                        $display = 'None';
                        if(!empty($sortCol)){                                
                            $display = 'block';                                                                    
                        }  
                    ?>
                    <div class="ibox-tools orders_cancelled" style="display:<?php echo $display; ?>">
                    <?php   
                        echo $this->Form->button('Remove Sorting', ['class'=>"btn btn-primary removeSorting","name" => "remove_sorting" ,"value" => "" ,'module' => 'orders_cancelled']);                             
                            //echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Remove Sorting"></i>'), ['action' => ''], ['class' => 'removeSorting','module' => 'orders_cancelled','escape' => false]);
                        ?>
                    </div>
                </div>
                <div class="ibox-content">
                    <div class="row">
                        <?= $this->Form->create(null, ['class' => 'form-horizontal', 'id' => 'searchForm', 'type' => 'get']) ?>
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
                        
                        <div class="col-md-2"> <div class="form-group"><div class="col-lg-12">
                            <input type="text" value="<?php
                            if (isset($search_orderid)) {
                                echo $search_orderid;
                            }
                            ?>" placeholder="<?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $setlanguage) ?>" id="search_orderid" name="search_orderid" class=" form-control"> 
                        </div></div></div>
                        <div class="col-md-2"> <div class="form-group"><div class="col-lg-12">
                            <input type="text" value="<?php
                            if (isset($search_program)) {
                                echo $search_program;
                            }
                            ?>" placeholder="<?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM', $setlanguage) ?>" id="search_program" name="search_program" class=" form-control"> 
                        </div></div></div>
                         <div class="col-md-2"><div class="form-group"><div class="col-lg-12">
                            <?php
                            if (isset($requestor)) {
                                $valrole = $requestor;
                            } else {
                                $valrole = "";
                            }
                            ?>
                            <?php echo $this->Form->control('requestor', ['required' => false, 'options' => $requestor_array, 'class' => 'form-control ', 'value' => $valrole, 'label' => false, 'empty' => $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUESTER', $setlanguage)]); ?>
                        </div></div></div>
                        <div class="col-md-2"><div class="form-group"><div class="col-lg-12">
                            <?php
                            if (isset($owner)) {
                                $valown = $owner;
                            } else {
                                $valown = '';
                            }
                            ?>
                            <?php echo $this->Form->control('owner', ['required' => false, 'options' => $requestor_array, 'class' => 'form-control ', 'value' => $valown, 'label' => false, 'empty' => $this->Custom->langSettings('ORDER_MANAGE_FIELD_OWNER', $setlanguage)]); ?>
                        </div> </div></div>
                        <div class="col-md-2" id="data_1"> <div class="form-group"><div class="col-lg-12">

                                <div class="input-group date">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?php
                            if (isset($search_requestdate)) {
                                echo $search_requestdate;
                            }
                            ?>" placeholder="<?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $setlanguage) ?>" id="search_requestdate" name="search_requestdate">
                                </div>
                            </div></div> </div>
                        

                        <div class="col-md-2"> <div class="form-group"><div class="col-lg-12">
                            <input type="text" value="<?php
                            if (isset($search_project)) {
                                echo $search_project;
                            }
                            ?>" placeholder="<?= $this->Custom->langSettings('ORDER_FIELD_PROJECT', $setlanguage) ?>" id="search_program" name="search_project" class=" form-control"> 
                        </div> </div></div>
                        <?php  if (in_array($user['user_role_id'], Configure::read('order_tag_access'))){ ?>
                        <?php if(Configure::read('tag_enable') == 0){ ?>

                        <div class="col-md-2" id="searchTags">
                            <div class="form-arrow">
                                <?php if(isset($searchtags)){
                                    $valstatus =  $searchtags;
                                }else{
                                    $valstatus =  '';
                                }
                                ?>
                                <?php echo $this->Form->control('searchtags[]', ['required'=>false,'options'=>$tag,'class' => 'form-control chosen-select-tags', 'multiple', 'data-placeholder'=> "Select Tags", 'value' => $valstatus, 'label' => false]); ?>
                            </div>
                        </div>        
                        <?php } ?>
                        <?php } ?>
                        <div class="col-md-2 search-box-height"> 
                            <input type="text" value="<?php if(isset($order_note)){echo $order_note;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_NOTE',$setlanguage) ?>" id="order_note" name="order_note" class=" form-control"> 
                        </div>
                        <?php  if (in_array($user['user_role_id'], Configure::read('lotid_hexid_adv_search_access'))){ ?>
                            <div class="col-md-2 search-box-height">
                                <input type="text" value="<?php if(isset($search_lotid)){echo $search_lotid;}?>" placeholder="<?= $this->Custom->langSettings('PR_LOT_ID',$setlanguage) ?>" id="search_lotid" name="search_lotid" class=" form-control">
                            </div>

                            <div class="col-md-2 search-box-height">
                                <div class="form-group search-mar">
                                    <?php
                                        if (isset($search_tools)) {
                                            $valrole = $search_tools;
                                        } else {
                                            $valrole = '';
                                        }
                                    ?>
                                    <?php echo $this->Form->control('search_tools', ['required' => false, 'options' => $tools, 'class' => 'chosen-select form-control', 'value' => $valrole, 'label' => false, 'empty' => $this->Custom->langSettings('TOOL_FIELD_HEX_ID',$setlanguage)]); ?>
                                </div>
                            </div>
                        <?php } ?>
                        <div class="col-md-2"><div class="form-group"><div class="col-lg-12">
<?php
$styleforstatus = "none";
if (isset($search_organization)) {
    $valorg = $search_organization;
    if($search_organization){
        $styleforstatus = '';
    }
} else {
  //  $valorg = ($user['business_unit']) ? $user['business_unit'] : "";
      $valorg = '';
}
?>
                            <?php echo $this->Form->control('search_organization', ['required' => false, 'options' => $organization, 'class' => 'form-control ', 'value' => $valorg, 'label' => false, 'empty' => $this->Custom->langSettings('USER_FIELD_ORGANIZATION', $setlanguage)]); ?>
                        </div></div></div>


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
                        //$style = "";
                        if(!empty($valorg) || $valorg != ''){
                            $style = "";
                        }
                        ?>
                        <div class="col-md-2" id="searchDepartment" style="display:<?= $style ?>"><div class="form-group"><div class="col-lg-12">
                        <?php
                        if(isset($_GET['clear'])){
                                    $valdprt = "";  
                                }
                                else if (isset($search_department)) {
                            $valdprt = $search_department;
                        } else {
                            $valdprt = ($user['department']) ? $user['department'] : "";
                        }
                        ?>
                        <?php if(isset($sortedDepartments)){
                                    $valsortedDepartments =  $sortedDepartments;
                                    }else{
                                        $valsortedDepartments =  array();
                                    } ?> 
                        <?php echo $this->Form->control('search_department', ['required' => false, 'options' => $valsortedDepartments,'id' => 'search-department', 'class' => 'form-control ', 'value' => $valdprt, 'label' => false, 'empty' => $this->Custom->langSettings('USER_FIELD_DEPARTMENT', $setlanguage)]); ?>
                        </div></div></div>

                        <div class="col-md-6 order-search text-right top-margin">
                        <?php echo $this->Form->button($this->Custom->langSettings('CANCELLED_ORDERS_LISTING_SEARCH_BUTTON', $setlanguage), ['class' => "btn btn-primary", 'id' => "search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('CANCELLED_ORDERS_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                        <?php  if(in_array($user['user_role_id'], Configure::read('save_searched_data_access'))) { 
                         if($querystring != "") { ?>
                            <?php echo $this->Form->button($this->Custom->langSettings('ORDERS_LISTING_SAVE_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary","name" => "save_search" ,"value" => "save_search" ,'id'=>"save_search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('ORDERS_LISTING_SAVE_SEARCH_BUTTON', $setlanguage)]); ?> 
                        <?php } 
                        $value = (count($searchData) > 0) ? "exist":""; ?>
                        <input type = "hidden" id = "history_btn" value="<?= $value ?>">
                        <?php echo $this->Form->button($this->Custom->langSettings('ORDERS_SEARCH_HISTORY_BUTTON',$setlanguage), ['class'=>"btn btn-primary","name" => "search_history" , "value" => "search_history" ,'id'=>"search_history_filter",'title' =>  $this->Custom->getLangHelpTextSettings('ORDERS_SEARCH_HISTORY_BUTTON', $setlanguage)]); ?> 
                        <?php } ?>       
                            
                            <?php //echo $this->Html->link($this->Custom->langSettings('COMMON_CLEAR', $setlanguage), array('controller' => 'orders', 'action' => 'cancelledorders'), array('class' => 'btn btn-white')); ?>
                            <?php echo $this->Form->button($this->Custom->langSettings('CANCELLED_ORDERS_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary","name" => "clear" ,"value" => "clear" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('CANCELLED_ORDERS_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage)]); ?>
                            <?= $this->Form->end() ?>
                        </div> </div><br>
                        <div class="row">
                        <?php $refer_url = $this->request->getQueryParams();
                            echo $this->Html->link($this->Custom->langSettings('COMMON_BACK',$setlanguage), ['controller' => 'orders', 'action' => 'index','?' => $refer_url], array('class' => 'back_btn btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('COMMON_BACK', $setlanguage))); ?></div>
                   
                    
                    <div class="table-responsive m-t-md">
                     <table class="footable table table-striped table-bordered table-hover" data-page-size="50" data-filter=#filter id="cancelled_orders">
<?php
$user = $this->request->session()->read('Auth.User');
$count = count($cancelledOrders);
if ($count > 0) {
    ?>
                                <thead>
                                    <tr>
                                        <th data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_NAME', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th> 
                                        <th data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>   
                                          
                                        <th data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUESTER', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                                        <th data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_OWNER', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>                        
                                        <th data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                                       <th data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                                        
                                       <th data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_ESTIMATED_COMPLETED_DATE', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                                        <?php  if (in_array($user['user_role_id'], Configure::read('order_tag_access'))){ ?>
                                         <?php if(Configure::read('tag_enable') == 0){ ?>
                                       <th data-sort-ignore="true"><?= $this->Custom->langSettings('TAG_NAME', $setlanguage) ?></th>   
                                       <?php } ?>
                                       <?php } ?>
                                       <th data-sort-ignore="true"><?= $this->Custom->langSettings('COMMON_STATUS', $setlanguage) ?><i class="<?php echo $cls; ?>"></i>  </th>
                                        <th data-sort-ignore="true"><?= $this->Custom->langSettings('CANCELLED_ORDER_ACTIONS', $setlanguage) ?><?= $this->Custom->langtextSettings('CANCELLED_ORDER_ACTIONS', $setlanguage) ?> </th>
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

        $trasnport_crd = 0;
        foreach($cancelled['order_details'] as $order_detail_key => $order_detail){
            if(!empty($order_detail['order_site_id'])){
                $order_details_count++;

                if($order_detail['order_site_id'] == 2){
                    $trasnport_crd = 1;
                }

            }
        }

        $opt = $status_new;
        //echo '<pre>';print_r($cancelled); exit;
        $data = $this->Custom->getTransportSiteData(
                                $cancelled['order_history'],
                                $cancelled['site_id'],
                                //$cancelled['recipecount'],
                                $cancelled['order_details'],
                                
                                $cancelled['current_site_id'],
                                $cancelled['status_of_current_site_id'],
                                $cancelled['status'],
                                $cancelled['is_transport_order'],
                                $opt,$sites,$cancelled['transport_level'],$cancelled['created_by'],$outsite_japan_allowed_site,$cancelled['process_qual_check']);   
                            $status_new = $data['opt'];
                            $transport_to = $data['transport_to'];
                            $transport_to_id = $data['transport_to_id'];
                            $lastTransportSite = $data['lastTransportSite'];
                            $transport_levels = $data['transport_levels'];
                            $order_status = $data['order_status'];
                            $status_name = $data['status_name'];
                            $order_history_site_id = $data['order_history_site_id'];
                            $transport_to_site_level = $data['transport_to_site_level'];
          $name =  (!empty($cancelled['engineer'])) ? $cancelled['engineer']['first_name']." ".$cancelled['engineer']['last_name'] : "--";
         // echo $cancelled['id'];
          //  echo '<pre>';print_r($data); exit;                          
        ?>
                                        <tr>
                                            <td><span class="comm_date"><?php echo $cancelled['site']['site_name']?></span><img src="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/<?php echo $cancelled['site']['flag'] ?>" width="25" title="<?= h($cancelled['site']['site_name']) ?>"></td>
                                            <td><?= h($cancelled['request_id']) ?> 
                                            <?php echo $this->Custom->old_request_ids($cancelled['prev_req_id']);?> 
                                            </td>
                                            <td><?= h($cancelled['user']['first_name']) . ' ' . h($cancelled['user']['last_name']) ?></td>
                                            <td><?= h($name) ?></td>
                                            <td><?php
                                                if ($cancelled['created'] == NULL) {
                                                    echo '--';
                                                } else { ?>
                                                    <span class="comm_date"><?php echo str_replace("/", "", date('Y/m/d', strtotime($cancelled['created'])));?></span>
                                                  <?php 
                                                    echo date('m/d/Y', strtotime($cancelled['created']));
                                                }
                                                ?></td>
                                               <td><?php
                                                if ($cancelled['committed_delivery_date'] == NULL) {
                                                    echo '--';
                                                } else { ?>
                                                    <span class="comm_date"><?php echo str_replace("/", "", date('Y/m/d', strtotime($cancelled['committed_delivery_date'])));?></span>
                                                  <?php 
                                                    echo date('m/d/Y', strtotime($cancelled['committed_delivery_date']));
                                                }
                                                ?></td>
                           
                                                <td> <?php
                                                if ($cancelled['processing_complete_date'] == NULL) {
                                                    echo '--';
                                                } else {
                                                    echo date('m/d/Y', strtotime($cancelled['processing_complete_date']));
                                                }
                                                ?></td>
                                                <?php  if (in_array($user['user_role_id'], Configure::read('order_tag_access'))){ ?>
                                                <?php if(Configure::read('tag_enable') == 0){ ?>

                                                <td>
                                                    <?php

                                                $tagg = [];
                                                foreach ($cancelled['order_tags'] as $keytag => $valuetag) {

                                                    $tagg[] = $valuetag['tag']['tag_name'];
                                                }
                                                echo implode(', ', $tagg);



                                                 ?>
                                                </td>
                                                 <?php } ?>
                                                 <?php } ?>
                                            <!--<td><span class="label label-cancelled"><i class="fa fa-check"></i><?//= h($this->Custom->modify($cancelled['status'])) ?></span></td>-->
                                            <?php if ($user['user_role_id'] == 3) { ?>
                                                <td><span class="label label-cancelled chkstatusapprover"><i class="fa fa-check"></i><?= h($this->Custom->modify($cancelled['status'])) ?></span></td>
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
                                                $statuspermit = (!in_array($user['user_role_id'], Configure::read('cancelled_order_access_multisite')) && $cancelled['is_transport_order'] == 1) ? ' chkstatusapprover' : $statuspermit;
                                                ?>
                                                <td data-email="<?=$cancelled['user']['email'];?>" data-id="<?=$cancelled['order_type'];?>">
                                                    <span class="label label-cancelled <?= $statuspermit ?>" ><i class="fa fa-check"></i>
                                                    <?php if($cancelled['current_site_id'] != 0 &&$cancelled['current_site_id'] != $cancelled['site_id'])  {
                                                       // $status_name =  $status_name.' ('. $sites[$cancelled['current_site_id']].')';
                                                    } ?>
                                                    <?= h($this->Custom->modify($status_name)) ?>
                                                    </span>
                                                    <?php echo $this->Form->control('status', ['required' => false, 'options' => $status_new, 'class' => 'form-control order_status canclchk none', 'value' => $cancelled['status'], 'label' => false, 'id' => 'cancelled_status']); ?>  <?php echo $this->Form->control('cancelledorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $cancelled['id'], 'label' => false, 'id' => 'cancelledorder_id']); ?>
                                                    <input type="hidden" value="<?php echo $cancelled['status']; ?>" class="currentstatus" >

                                                </td>

                                        <?php } ?>


                                            <td>
                                             <?php /** code commented as every role user can see edit page */ ?>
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
                                                 <?php echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $cancelled['id']], ['target' => '_blank','escape' => false]) ?>
                                              <?= $this->Html->link(__('<i class="fa fa-retweet" aria-hidden="true" title="Re-Order"></i>'), ['action' => 'reorder', $cancelled['id']], ['target' => '_blank','escape' => false]) ?>
                                              <?php if(Configure::read('redo_enable') == 0 && in_array($user_main_role_id,$redo_access)){
                                                echo $this->Html->link(__('<i class="fa fa-rotate-right" aria-hidden="true" title="Redo"></i>'), ['action' => 'redo', $cancelled['id']], ['target' => '_blank','escape' => false]);
                                              } ?>
                                             <?php $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View Order"></i>'), ['action' => 'view', $cancelled['id']], ['escape' => false]) ?>  
                                            
                                            <?php if($user['user_role_id'] == 2){
                                             echo $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View As Requester" style="color: #00a9e0;"></i>'), ['action' => 'edit', $cancelled['id'],'requester'], ['escape' => false]); 
                                            } ?>
                            <?php if($user['user_role_id'] != 3){
                                $space_finder_pdf = Configure::read('space_finder_pdf');
                                
                                if($space_finder_pdf == 0){ 
                                if($cancelled['site_id'] == 2 || $trasnport_crd == 1){ 
                            ?>

                            <?php echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $cancelled['id']], ['escape' => false]) ?>
                            <?php if (!empty($cancelled['document'])) {
                                $filename = $cancelled['document'];
                                $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                if(file_exists($filename)){?>
                            <?php echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $cancelled['document'],'id'=>$cancelled['id'])], ['escape' => false]) ?>
                            <?php }} } }else{

                                            
                            echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $cancelled['id']], ['escape' => false]) ?>
                            <?php if (!empty($cancelled['document'])) {
                                            $filename = $cancelled['document'];
                                            $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                            if(file_exists($filename)){
                                echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $cancelled['document'],'id' => $cancelled['id'])], ['escape' => false]); 


                                            }  } } } ?>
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
                                <tr><td colspan="8"><?= $this->Custom->langSettings('ORDER_MSG_NO_CANCELLED', $setlanguage) ?></td></tr>
                                <?php } ?>
 			<tfoot>
                        <tr>
                            <td colspan="9">
                                <ul class="pagination pull-right"></ul>
                            </td>
                        </tr>
                        </tfoot>
                        </table>
                
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>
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
<?= $this->Html->script('datatables.min.js') ?>
<!-- <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script> -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script>
$(function() {
//   $('input[name="search_requestdate"]').daterangepicker({
//     autoUpdateInput: false,
//     opens: 'left'
//   }, function(start, end, label) {
//     console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
//     $('input[name="search_requestdate"]').val(start.format('MM/DD/YYYY') + ' - ' + end.format('MM/DD/YYYY'));
//   });
});
</script>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
</script>
<script>
    var oTableCan = '';
    $(document).ready(function () {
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
                                    text:" Unable to delete order!",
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
        $('.footable').footable(
                        {'ordering' : false});
        //cancel
        $('.canclchk').hide();
        $('.chkcancl').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });
        $('.order_status').on('change', function () {
            var obj = $(this);
            var order_id = $(this).parents().next().val();

            var order_status_change_permisons = '<?php echo $order_status_change_permisons; ?>'
            var user_main_role_id = '<?php echo $user_main_role_id; ?>'
            var checkPermission = '';
            $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/getOrderChangePermission/",
                    data: {order_id:order_id},
                    dataType: 'json',
                    'async': false,
                    success: function (data) {
                        if(data.status == 'success'){                           
                            checkPermission = data.checkPermission;
                        }
                    }
                });
            var status = $(this).val();
            var currentstatus = $(this).parents('tr').find('.currentstatus').val();

            $('.api-loading').show();
            if(order_status_change_permisons == 1 && user_main_role_id == 5 && checkPermission == 1){
            swal({
                text: "Are you sure to change the status?",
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
                                    swal({                
                                    text: "There may be  empty/suggested recipes in this order.Do you want to continue?" ,
                                    icon: "info",
                                    buttons: true,
                                }).then(function(willChange){
                                    $('.api-loading').hide();
                                    if (willChange) {
                                    $.ajax({
                                        method: "POST",
                                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                                        data: {status: status},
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
                            });                            
                                }                             
                            }, 1000);
                    
                }else{
                    $('.api-loading').hide();
                    obj.val(currentstatus);
                } 
            });
        } else {

            swal({
                text: "Are you sure to change the status?",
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
                                        data: {status: status},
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
                    obj.val(currentstatus);
                } 
            });
        }
        });

        //Sorting columns
        var sortCol = $('.sorting_col').val();
        var orderVal = false;
        if(sortCol){
            orderVal = sortCol.split(",");
        }
      
        oTableCan = $('#cancelled_orders').DataTable({
            order: [],
            searching: false, 
            paging: false, 
            info: false,
        });
        if(orderVal){
            oTableCan.order(orderVal).draw();
        }
        $(document).on('click','.removeSorting',function(e){
            e.preventDefault();
            $this = $(this);
            var module = $(this).attr("module");
            swal({
                text: "Are you sure you want to remove sorting?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/orders/orderSaveSorting/" + module,
                        dataType: 'json',
                        success: function (data) {      
                            if(data.status == 'success'){
                                swal({
                                    text: "Sorting removed successfully!",
                                    icon: "success",
                                    dangerMode: false,
                                })
                                $this.hide();
                                location.reload();
                            }
                            else{
                                swal({
                                    text: "Unable to remove sorting!",
                                    icon: "warning",
                                    dangerMode: false,
                                }).then(function(value){
                                    //location.reload();
                                });
                            }
                        }
                    });
                }
            });
        });

    });

    $(document).ready(function () {
        $('.chosen-select-tags').chosen({width: "100%",  placeholder_text_single: "Select Tags",search_contains:true});
    })

    $('#cancelled_orders thead').on('click', 'th', function () {
           // alert(this.innerHTML);
            //table = $('#cancelled_orders').DataTable();
            var table = oTableCan;
            var index = table.column(this).index();
            var oo = table.order();
            var tableName = 'cancelled';
           // alert('index : '+oo);
           $.ajax({
            type: "POST",
            url: base_url + "admin/orders/orderSaveSorting/",
            data: "name="+oo + '&tableName=' + tableName,
            dataType: 'json',
            success: function(data)
            {
                if(data.status == 'update')
                {
                    // alert(data.msg);
                    response = false;
                    $('.orders_cancelled').show();
                }else
                {
                    // alert(data.msg);
                    response = true;
                    $('.orders_cancelled').show();
                }
            }
        });

    });
</script>
