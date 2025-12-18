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
$billback_order_type = Configure::read('billback_order_type');
$status_japan = Configure::read('status_japan');
$status_wse = Configure::read('status_wse');
$status_japan_wse = Configure::read('status_japan_wse');
$noncharge_status = Configure::read('noncharge_status');
$noncharge_status_wse = Configure::read('noncharge_status_wse');
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>

<div class="table-responsive m-t-md">
    <table id = "cancelled" class="footable table table-striped table-bordered table-hover" data-page-size="50" data-filter=#filter>
<?php
$user = $this->request->session()->read('Auth.User');
$count = count($cancelledOrders);
if ($count > 0) {
    ?>
                                <thead>
                                    <tr>
                                        <th data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_NAME', $langarray) ?></th> 
                                        <th data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $langarray) ?></th>   
                                          
                                        <th data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER', $langarray) ?></th>
                                        <th data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_OWNER', $langarray) ?></th>                        
                                        <th data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $langarray) ?></th>
                                       <th data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE', $langarray) ?></th>
                                        <th data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_ESTIMATED_COMPLETED_DATE', $langarray) ?></th>
                                        <th data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_STATUS', $langarray) ?>  </th>
                                        <th data-sort-ignore="true"><?= $this->Custom->getLangSettings('CANCELLED_ORDER_ACTIONS', $langarray) ?><?= $this->Custom->getLangSettings('CANCELLED_ORDER_ACTIONS', $textlangarray) ?> </th>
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

        $count_reci_id = 0;
        foreach($cancelled['order_details'] as $order_detail_key => $order_detail){
            if($order_detail['recipe_id'] != 0){
                $count_reci_id++;
            }  
        }

          $name =  (!empty($cancelled['engineer'])) ? $cancelled['engineer']['first_name']." ".$cancelled['engineer']['last_name'] : "--";
                                      
        ?>
                                        <tr>
                                            <td><img src="<?php echo $this->Url->image('uploads/flags/'.$cancelled['site']['flag']); ?>" width="25" title="<?php echo $cancelled['site']['site_name']; ?>"></td>
                                            <td><?= h($cancelled['request_id']) ?> 
                                            <?php echo $this->Custom->old_request_ids($cancelled['prev_req_id']);?> 
                                            </td>
                                            <td><?= h($cancelled['user']['first_name']) . ' ' . h($cancelled['user']['last_name']) ?></td>
                                            <td><?= h($name) ?></td>
                                            <td><?php
                                                if ($cancelled['created'] == NULL) {
                                                    echo '--';
                                                } else {
                                                    echo date('m/d/Y', strtotime($cancelled['created']));
                                                }
                                                ?></td>
                                               <td><?php
                                                if ($cancelled['committed_delivery_date'] == NULL) {
                                                    echo '--';
                                                } else {
                                                    echo date('m/d/Y', strtotime($cancelled['committed_delivery_date']));
                                                }
                                                ?></td>
                                            <td><?php
                                                if ($cancelled['processing_complete_date'] == NULL) {
                                                    echo '--';
                                                } else {
                                                    echo date('m/d/Y', strtotime($cancelled['processing_complete_date']));
                                                }
                                                ?></td>
                                            <!--<td><span class="label label-cancelled"><i class="fa fa-check"></i><?//= h($this->Custom->modify($cancelled['status'])) ?></span></td>-->
                                            <?php if ($user_main_role_id == 3) { ?>
                                                <td><span class="label label-cancelled chkstatusapprover"><i class="fa fa-check"></i><?= h($this->Custom->modify($cancelled['status'])) ?></span></td>
                                            <?php } else {
                                                if($approver_manager == $user['id'] && in_array($cancelled['order_type'], $billback_order_type) && $cancelled['status'] == 'pending_manager_approval'){
                                                    if($user_main_role_id != 1){
                                                        $statuspermit = 'chkstatusapprover';
                                                    }else{
                                                        $statuspermit = 'chkcancl';
                                                    }
                                                }else if($cancelled['status'] == 'denied_order'){
                                                    if($user_main_role_id != 1){
                                                        $statuspermit = 'chkstatusapprover';
                                                    }else{
                                                        $statuspermit = 'chkcancl';
                                                    }
                                                }else{
                                                        $statuspermit = 'chkcancl';
                                                }
                                                
                                                ?>
                                                <td data-email="<?=$cancelled['user']['email'];?>" data-id="<?=$cancelled['order_type'];?>">

                                                    <span class="label label-cancelled <?= $statuspermit ?>" ><i class="fa fa-check"></i><?= h($this->Custom->modify($cancelled['status'])) ?></span>
                                                    <?php echo $this->Form->control('status', ['required' => false, 'options' => $status_new, 'class' => 'form-control order_status canclchk none', 'value' => $cancelled['status'], 'label' => false, 'id' => 'cancelled_status']); ?>  <?php echo $this->Form->control('cancelledorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $cancelled['id'], 'label' => false, 'id' => 'cancelledorder_id']); ?>

                                                    <input type="hidden" value="<?php echo $cancelled['status']; ?>" class="currentstatus" >

                                                </td>

                                        <?php } ?>


                                            <td>
                                             <?php /** code commented as every role user can see edit page */ ?>
                                              <?php /*if($user_main_role_id != 3){ ?>
                                              <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $cancelled['id']], ['escape' => false]) ?>
                                                <?php } else if($cancelled['created_by'] == $user['id'] && ($user_main_role_id == 3)) { ?>
                                                 <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $cancelled['id']], ['escape' => false]) ?>
                                                <?php } else {  echo $this->Html->link(
                                                    '<i class="fa fa-pencil-square" aria-hidden="true" title="Permission Denied"></i>',
                                                    'javascript:void(0)',
                                                    ['escape' => false]
                                                ); }*/  ?>
                                                 <?php /** // code commented as every role user can see edit page */ ?>
                                                 <?php echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit Order"></i>'), ['action' => 'edit', $cancelled['id']], ['target' => '_blank','escape' => false]) ?>
                                              <?php if($view_only != 2){ ?> 
                                                echo $this->Html->link(__('<i class="fa fa-retweet" aria-hidden="true" title="Re-Order"></i>'), ['action' => 'reorder', $cancelled['id']], ['target' => '_blank','escape' => false]) 
                                            <?php } ?>
                                              <?php if(Configure::read('redo_enable') == 0){
                                                echo $this->Html->link(__('<i class="fa fa-rotate-right" aria-hidden="true" title="Redo"></i>'), ['action' => 'redo', $cancelled['id']], ['target' => '_blank','escape' => false]);
                                                } ?>
                                             <?php $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View Order"></i>'), ['action' => 'view', $cancelled['id']], ['escape' => false]) ?>  
                                            
                                            <?php if($user_main_role_id == 2){
                                             echo $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View As Requester" style="color: #00a9e0;"></i>'), ['action' => 'edit', $cancelled['id'],'requester'], ['escape' => false]); 
                                            } ?>
                                            <?php if($user_main_role_id != 3){ ?>
                                            <?php echo  $this->Html->link(__('<i class="fa fa-file-excel-o" aria-hidden="true" title="Space Finder Excel"></i>'), ['action' => 'orderIdExport', $cancelled['id']], ['escape' => false]) ?>
                                            <?php if (!empty($cancelled['document'])) {
                                            $filename = $cancelled['document'];
                                            $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                            if(file_exists($filename)){?>
                                            <?php echo  $this->Html->link(__('<i class="fa fa-file-image-o" aria-hidden="true" title="Space Finder Image"></i>'), ['action' => 'download','?' => array('document' => $cancelled['document'],'id' => $cancelled['id'])], ['escape' => false]) ?>
                                            <?php }}} ?>
                                            <?php  if(in_array($user_main_role_id, Configure::read('delete_order_access'))) {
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
                                <tr><td colspan="8"><?= $this->Custom->getLangSettings('ORDER_MSG_NO_CANCELLED', $langarray) ?></td></tr>
                                <?php } ?>
 			<tfoot>
                        <tr>
                            <td colspan="12">
                                <ul class="pagination pull-right"></ul>
                            </td>
                        </tr>
                        </tfoot>
                        </table>
                
                    </div>
                        <div class="paginator" id="cancelled_order_pag">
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
$(document).ready(function () {
     
     $('.canclchk').hide();
    $('.chkcancl').on('click', function () {
        $(this).next().find("select").show();
        $(this).hide();
    });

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