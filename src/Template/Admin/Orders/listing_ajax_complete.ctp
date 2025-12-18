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
$status_for_shipping_person = Configure::read('status_for_shipping_person');
$shipping_person_status = Configure::read('shipping_person_status');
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

    <table id = "completed" class="footable table table-striped table-bordered table-hover" data-page-size="50" data-filter=#filter>
        <?php $user = $this->request->session()->read('Auth.User');
          //  echo '<pre>';print_r($completedOrders); exit;

        $count = count($completedOrders);
        if ($count > 0) { ?>
        <thead>
            <tr>
                <?php if(in_array('Site', $filters)){ ?>
                    <th data-name = 'Sites.site_name' field-order= 'ASC' data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_NAME', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th> 
                <?php } ?>
                <?php if(in_array('request_id', $filters)){ ?>
                    <th data-name = 'Orders.request_id' field-order= 'ASC' data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>   
                <?php } ?>
                <?php if(in_array('order_title', $filters)){ ?>
                    <th data-name = 'Orders.program' field-order= 'ASC' data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                <?php } ?>
                
                <?php if(in_array('requester', $filters)){ ?>
                    <th data-name = 'Users.first_name' field-order= 'ASC' data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUESTER', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                <?php } ?>
                <?php if(in_array('owner', $filters)){ ?>
                    <th data-name = 'UsersLeft.first_name' field-order= 'ASC' data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_OWNER', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>                        
                <?php } ?>
                <?php if(in_array('request_date', $filters)){ ?>
                    <th data-name = 'Orders.created' field-order= 'ASC' data-sort='YYYYMMDD' data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                <?php } ?>
                <?php if(in_array('committed_delivery_date', $filters)){ ?>
                    <th data-name = 'Orders.committed_delivery_date' field-order= 'ASC' data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                    <!--th data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_ESTIMATED_COMPLETED_DATE', $setlanguage) ?></th-->
                <?php } ?>
                <th data-name = 'Orders.processing_complete_date' field-order= 'ASC' data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_PROCESSING_COMPLETED_DATE', $setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                <th data-name = 'Orders.shipped_date' field-order= 'ASC' data-sort-ignore="true"><?= $this->Custom->langSettings('SHIPPED_DATE',$setlanguage) ?><i class="<?php echo $cls; ?>"></i></th>
                <?php if(in_array('wafer_count', $filters)){ ?>
                        <th data-name = 'Orders.wafer_count' field-order= 'ASC' data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_WAFER_COUNT', $setlanguage) ?> <i class="<?php echo $cls; ?>"></i> </th>
                <?php } ?>
                <?php  if (in_array($user_main_role_id, Configure::read('order_tag_access'))){ ?>
               <?php if(Configure::read('tag_enable') == 0  && !empty($searchtags)){ ?>

                <th data-name = 'OrderTags.tag_id' field-order= 'ASC' data-sort-ignore="true"><?= $this->Custom->getLangSettings('TAG_NAME', $langarray) ?> <i class="<?php echo $cls; ?>"></i> </th>
               <?php } ?>
               <?php } ?>
               <?php if(in_array('status', $filters)){ ?>
                   <th data-name = 'Orders.status' field-order= 'ASC' data-sort-ignore="true"><?= $this->Custom->langSettings('COMMON_STATUS', $setlanguage) ?> <i class="<?php echo $cls; ?>"></i> </th>
                <?php } ?>
                <?php if(in_array('time_at_status', $filters)){ ?>
                <?php if(in_array($user_main_role_id, Configure::read('status_at_time_access'))) { ?>
                    <th class="time_at_status" data-sort-ignore="true"><div style="width: 70px;"><?= $this->Custom->langSettings('TIME_AT_STATUS', $setlanguage) ?></div></th>
                <?php } ?>
                <?php } ?>
                <th data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMPLETED_ORDER_ACTIONS', $langarray) ?><?= $this->Custom->getLangSettings('COMPLETED_ORDER_ACTIONS', $textlangarray) ?> </th>
            </tr>
        </thead>
        <tbody>

    <?php
    $i = 1;
    foreach ($completedOrders as $completed):    
        $completed_status = ($completed['status'] == 'transport_shipping') ? $completed['status_of_current_site_id'] : $completed['status'];
        $approver_manager = '';
        $trasnport_crd = 0;

        foreach($completed['order_details'] as $order_detail_key => $order_detail){
            if(!empty($order_detail['order_site_id'])){
                $order_details_count++;

                if($order_detail['order_site_id'] == 2){
                    $trasnport_crd = 1;
                }

            }
        }

        if(isset($completed['user']['approver_manager'])){
            $approver_manager = $completed['user']['approver_manager'];
        }
        
//        if(in_array($completed['order_type'], $billback_order_type)){
//            $status_new = $status_japan;
//        }else{
//            $status_new = $status;
//        }
         //pr($completed); die;
          
         //--calculate ststus time here----// 
        $config = new \Cake\Controller\ComponentRegistry();
        $CustomComponent = new \App\Controller\Component\CustomComponent($config); 

        if(count($completed['order_history']) > 0){
           foreach($completed['order_history'] as $singleversion){
            $curr_status_time = "--";
            if($singleversion['status'] == $completed_status  && $singleversion['avg_inc_flag'] == 1){
                $curr_status_time =$CustomComponent->dateDifference(date('Y-m-d H:i:s',strtotime($singleversion['time_for_avg'])),date('Y-m-d H:i:s'));
                break;
            }
           }            
        }else{
            $curr_status_time = "--";
        }

        

        ($completed['expidite_flag'] == 0) ? $expiditeval = ' ' : $expiditeval = '<span class="color-2"><i class="fa fa-circle" aria-hidden="true"></i> Expedite </span>';
        ($completed['order_chargeable'] == 0) ? $order_chargeable = '<span class="color-3"><i class="fa fa-circle" aria-hidden="true"></i> Non-Chargable</span>' : $order_chargeable = '<span class="color-3"><i class="fa fa-circle" aria-hidden="true"></i> Chargable</span>';
        $order_delivery = '';
        if(strtotime(date('m/d/y')) > strtotime($completed['desired_date']) && $completed_status != 'shipped'){
            $order_delivery = '<span class="color-1"><i class="fa fa-circle" aria-hidden="true"></i> Late</span>';

        }
        if($tooltip_request_id_enable == 1){
            $poFlag = '';
                    if(!empty($completed['is_redo'] == 1 || $completed['duplicate_order'] == 1)){
                        $poFlag = '<span class="color-4"><i class="fa fa-circle" aria-hidden="true"></i>'.$completed['order_duplicate_id']['request_id'].'</span>';   
                    }else{
                        $poFlag = '';                    
                    }
                    (empty($completed['lotid'] && $completed['status'] == 'processing' )) ? $Lot_id = '' : $Lot_id = '<span class="color-5"><i class="fa fa-circle" aria-hidden="true"></i>  Lot-id - '.$completed['lotid'].'</span>';
        }
        // $poFlag = '';
        // if($completed['po_recived'] == 1){
        //     $poFlag = '';
        // }else{
        //     $poFlag = '<span class="color-4"><i class="fa fa-circle" aria-hidden="true"></i> PO Not Recived</span>';
        // }
        //($completed['version'] == 0) ? $order_version = '' : $order_version = $completed['version'];
        // (empty($completed['order_history_tover_count'])) ? $order_total_version = '' : $order_total_version = '<span class="color-5"><i class="fa fa-circle" aria-hidden="true"></i> Version - '.$completed['order_history_tover_count'][0]['total'].'</span>';
        $name =  (!empty($completed['engineer'])) ? $completed['engineer']['first_name']." ".$completed['engineer']['last_name'] : "--"; ?>
        <tr>
            <?php 
            // SOC multi site - is_transport_order==1 is multi site order
            $flag = ($completed['is_transport_order']==1) ? "united_nation_flag.png": $completed['site']['flag']; 
            $title = ($completed['is_transport_order']==1) ? "" :($completed['site']['site_name']);
            // EOC multi site
            ?>
            <?php if(in_array('Site', $filters)){ ?>
                <td><span class="comm_date"><?php echo $completed['site']['site_name']?></span><img src="<?php echo $this->Url->image('uploads/flags/'.$flag); ?>" width="25" title="<?php echo $title; ?>"></td>
            <?php } ?>    
            <!--td><?= h($completed['request_id']) ?></td-->
            <?php if(in_array('request_id', $filters)){ ?>
                <td class = "redo_disp">
                    <span class="flagdetails"><?= h($completed['request_id']) ?>
                        <span class="tooltiptext">
                            <span class="label1 label-primary <?= $completed_status.'_class'?>"><?= h($this->Custom->modify($completed_status)) ?></span>
                            <?= $order_delivery.' '.$expiditeval.' '.$order_chargeable.' '.$poFlag.' '.$Lot_id  ?>
                        </span>
                    </span>
                    <?php echo $this->Custom->old_request_ids($completed['prev_req_id']);?>
                <?php if($completed['is_redo'] == 1) { ?>
                    <?php echo $this->Html->link(__('<i class="fa fa-plus redo_info" aria-hidden="true" data-id = '.$completed['id'].' title="Redo Order Info"></i>'), ['action' => 'javascript:void(0)'], ['escape' => false]); ?>
                <?php } ?>
                </td>
            <?php } ?>
            <?php if(in_array('order_title', $filters)){ ?>
                <td><?= h($completed['program']) ?></td>
            <?php } ?>
            <?php if(in_array('requester', $filters)){ ?>
                <td><?= h($completed['user']['first_name']) . ' ' . h($completed['user']['last_name']) ?></td>
            <?php } ?>
           
            <?php if(in_array('owner', $filters)){ ?>
                <td><?php if($name == "--") { ?>
                    <span class="add_owner">----</span>
                    <?php 
                    if(in_array($user_main_role_id, array(1,2,5))) { 
                        echo $this->Html->link(__('<i class="fa fa-plus add_order_owner" aria-hidden="true" data-id = '.$completed['id'].' title="Add Owner"></i>'), ['action' => ''], ['escape' => false]);
                    }}else{
                        echo $name; } ?> 
                </td>
            <?php } ?>
            <?php if(in_array('request_date', $filters)){ ?>
                <td><?php
                if ($completed['created'] == NULL) {
                    echo '--';
                } else { ?>
                    <span class="comm_date"><?php echo str_replace("/", "", date('Y/m/d', strtotime($completed['created'])));?></span>
                  <?php 
                    echo date('m/d/Y', strtotime($completed['created']));
                }
                ?></td>
            <?php } ?>   
            <?php if(in_array('committed_delivery_date', $filters)){ ?> 
                <td><?php if($completed['committed_delivery_date'] == NULL){ ?>
                <span class="add_comm">----</span>
                <?php 
                if(in_array($user_main_role_id, array(1,2,5))) { 
                echo $this->Html->link(__('<i class="fa fa-plus add_comm_date" aria-hidden="true" data-id = '.$completed['id'].' title="Add Committed Delivery Date"></i>'), ['action' => ''], ['escape' => false]);
                }}else{ ?>
                    <span class="comm_date"><?php echo str_replace("/", "", date('Y/m/d', strtotime($completed['committed_delivery_date'])));?></span>
                  <?php 
                echo date('m/d/Y', strtotime($completed['committed_delivery_date'])); } ?>
                </td>
            <?php } ?>      
            <!--td><?php
                if ($completed['processing_complete_date'] == NULL) {
                    echo '--';
                } else {
                    echo date('m/d/Y', strtotime($completed['processing_complete_date']));
                }
                ?></td-->
                <td> <?php echo $this->Custom->checkProcessingCompleteDate($completed);?></td>
            <td><?php 
            /* if($completed_status == "shipped"){
                if($completed['shipped_date'] == NULL  || $completed['shipped_date'] == ""){
                    echo date('m/d/Y', strtotime($completed['modified']));
                }else{
                    echo date('m/d/Y', strtotime($completed['shipped_date']));
                }
            }*/
            if($completed['shipped_date'])
            { ?>
                <span class="comm_date"><?php echo str_replace("/", "", date('Y/m/d', strtotime($completed['shipped_date'])));?></span>
              <?php 
                echo date('m/d/Y', strtotime($completed['shipped_date']));
            }
            else{
                echo 'N/A' ;
                
            }?></td>
            <?php if(in_array('wafer_count', $filters)){ ?> 
                <td><?= h($completed['wafer_count']) ?></td>
            <?php } ?>    
            <?php  if (in_array($user_main_role_id, Configure::read('order_tag_access'))){ ?>
            <?php if(Configure::read('tag_enable') == 0  && !empty($searchtags)){ ?>

            <td>
            <?php


                                                $tagg = [];
                                                foreach ($completed['order_tags'] as $keytag => $valuetag) {

                                                    $tagg[] = $valuetag['tag']['tag_name'];
                                                }
                                                echo implode(', ', $tagg);



            ?>
            </td>  <?php } ?>
             <?php } ?>
            <!--<td><span class="label label-primary"><i class="fa fa-check"></i><?//= h($this->Custom->modify($completed_status)) ?></span></td>-->
            <?php // below check added as accountant can only change status of his own 
            // if ($user_main_role_id == 3 || ($user_main_role_id == 4 && $completed['created_by'] != $user['id'])) { ?>
            <?php  
            // start Shipper Permission 
             if(in_array('status', $filters)){  

            if($user_main_role_id == 7){

                if(in_array($completed_status, $shipping_person_status)){  $statuspermit = 'chkcomplete'; ?>
                    <td data-email="<?=$completed['user']['email'];?>" data-order="<?php echo $completed_status; ?>" data-id="<?=$completed['order_type'];?>">
                        <span class="label label-primary <?= $completed_status.'_class' ?> <?= $statuspermit ?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($completed_status)) ?></span>
                        <?php echo $this->Form->control('status', ['required' => false, 'options' => $status_for_shipping_person, 'class' => 'form-control order_status completechk none', 'value' => $completed_status, 'label' => false, 'id' => 'completed_status']); ?>
                        <?php echo $this->Form->control('completedorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $completed['id'], 'label' => false, 'id' => 'completedorder_id']); ?>
                    </td>
                <?php } else { ?>
                    <td><span class="label label-processing <?= $completed_status.'_class chkstatusapprover'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($completed_status)) ?></span></td>
                <?php } ?>
                <!-- in_array($processing['status'], $shipping_person_status) -->                                    
            <?php } else //  end Shipper Permission
            if ($user_main_role_id == 3) { ?>
                <td><span class="label label-primary chkstatusapprover <?= $completed_status.'_class' ?> "><i class="fa fa-check"></i><?= h($this->Custom->modify($completed_status)) ?></span></td>
            <?php } else { 
                if($approver_manager == $user['id'] && in_array($completed['order_type'], $billback_order_type) && $completed_status == 'pending_manager_approval'){
                    if($user_main_role_id != 1){
                        $statuspermit = 'chkstatusapprover';
                    }else{
                        $statuspermit = 'chkcomplete';
                    }
                }else if($completed_status == 'denied_order'){
                    if($user_main_role_id != 1){
                        $statuspermit = 'chkstatusapprover';
                    }else{
                        $statuspermit = 'chkcomplete';
                    }
                }else{
                        $statuspermit = 'chkcomplete';
                }
                //echo $statuspermit.'--'.$completed['request_id'];
                ?>
                <td data-email="<?=$completed['user']['email'];?>" data-order="<?php echo $completed_status; ?>" data-id="<?=$completed['order_type'];?>">
                    <span class="label label-primary <?= $completed_status.'_class' ?> <?= $statuspermit ?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($completed_status)) ?></span>
                    <?php echo $this->Form->control('status', ['required' => false, 'options' => $status, 'class' => 'form-control order_status completechk none', 'value' => $completed_status, 'label' => false, 'id' => 'completed_status']); ?>
                    <input type="hidden" value="<?php echo $completed_status ?>" class="currentstatus" >

            <?php echo $this->Form->control('completedorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $completed['id'], 'label' => false, 'id' => 'completedorder_id']); ?>
                </td>

        <?php } ?>
        <?php } ?>
        <?php echo $this->Form->control('completedorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $completed['id'], 'label' => false, 'id' => 'completedorder_id']); ?></td>
        
        <?php if(in_array('time_at_status', $filters)){  ?>

            <?php if(in_array($user_main_role_id, Configure::read('status_at_time_access'))) { ?>
            <td><span class="comm_date"><?php echo(strtotime($curr_status_time)); ?></span>
            <?php echo h($curr_status_time); //echo h($completed['modified']) ?></td> 
            <?php } ?>
            
            <?php } ?>
            <td>
            <?php /**  code commented as every role user can see edit page */ ?>
            <?php /*if($user_main_role_id != 3){ ?>
            <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $completed['id']], ['escape' => false]) ?>
            <?php } else if($completed['created_by'] == $user['id'] && ($user_main_role_id == 3)) { ?>
            <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $completed['id']], ['escape' => false]) ?>
            <?php } else {  echo $this->Html->link(
                '<i class="fa fa-pencil-square" aria-hidden="true" title="Permission Denied"></i>',
                'javascript:void(0)',
                ['escape' => false]
            ); }*/  ?>
                <?php /** // code commented as every role user can see edit page */ ?>
                <?php echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $completed['id']], ['target' => '_blank','escape' => false]) ?>
                
                <?php if($view_only != 2){ ?> echo $this->Html->link(__('<i class="fa fa-retweet" aria-hidden="true" title="Re-Order"></i>'), ['action' => 'reorder', $completed['id']], ['target' => '_blank','escape' => false]) <?php } ?>
             <?php if(Configure::read('redo_enable') == 0 && in_array($user_main_role_id,$redo_access)){
            echo $this->Html->link(__('<i class="fa fa-rotate-right" aria-hidden="true" title="Redo"></i>'), ['action' => 'redo', $completed['id']], ['target' => '_blank','escape' => false]);
            } ?>
            <?php $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View Order"></i>'), ['action' => 'view', $completed['id']], ['escape' => false]) ?>

            <?php if($user_main_role_id == 2){
            echo $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View As Requester" style="color: #00a9e0;"></i>'), ['action' => 'edit', $completed['id'],'requester'], ['escape' => false]); 
            } ?>
            <?php if($user_main_role_id != 3){
                $space_finder_pdf = Configure::read('space_finder_pdf');
                
                if($space_finder_pdf == 0){ 
                if($completed['site_id'] == 2 || $trasnport_crd == 1){ 
            ?>

            <?php echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $completed['id']], ['escape' => false]) ?>
            <?php if (!empty($completed['document'])) {
                $filename = $completed['document'];
                $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                if(file_exists($filename)){?>
            <?php echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $completed['document'],'id'=>$completed['id'])], ['escape' => false]) ?>
              <?php }} } }else{

                               
            echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $completed['id']], ['escape' => false]) ?>
            <?php if (!empty($completed['document'])) {
                            $filename = $completed['document'];
                            $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                            if(file_exists($filename)){
                echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $completed['document'],'id' => $completed['id'])], ['escape' => false]); 


                            }  } } } ?>
            </td>     
        </tr>
        <?php
        $i++;
            endforeach; ?>
        </tbody>
        <?php } else { ?>
        <tr><td colspan="8">No Completed Orders</td></tr>
        <?php } ?>
<tfoot>
            <tr>
                <td colspan="12">
                    <!--<ul class="pagination pull-right"></ul>-->
                    <ul class="pagination pull-right" style="display:none"></ul>
                </td>
            </tr>
            </tfoot>
            </table>
            <div class="paginator" id="completed_order_pag">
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
         <?php   $sort_col = isset($sortCol['field_name']) ? $sortCol['field_name'] : '';?>
        <input type="hidden" value="<?php echo $sort_col; ?>" class="sorting_col_com">

<script>
    var oTableC = '';
$(document).ready(function () {
     
    $('.completechk').hide();
        $('.chkcomplete').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });

    //Sorting columns
    var sortCol = $('.sorting_col_com').val();
    var orderVal = false;
    if(sortCol){
        orderVal = sortCol.split(",");
    }
    var rowCount = $('#completed tr').length;
        if(rowCount > 1) {
            oTableC = $('#completed').DataTable( {
                order: [],
                searching: false,
                // stateSave: true,
                // lengthMenu: [
                //     [20, 40, 60, 80, 100, -1],
                //     [20, 40, 60, 80, 100, 'Show All'],
                // ],
                // pagingType: 'full_numbers', 
                paging: false, 
                    //paging: false,
                    info: false,
                });
            if(orderVal){
                oTableC.order(orderVal).draw();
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


    var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');

    if(filter[1]){
        filter = filter[1];
    }else{
        filter = '';
    }

</script>