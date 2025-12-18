<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
use Cake\Core\Configure;
$originalDate = $order['desired_date'];
if ($originalDate != "") {
    $newDate = date('m/d/Y', strtotime($originalDate));
} else {
    $newDate = "";
}
$HistoryDate = $order_history['desired_date'];
if ($HistoryDate != "") {
    $historyDate = date('m/d/Y', strtotime($HistoryDate));
} else {
    $historyDate = "";
}
$user = $this->request->session()->read('Auth.User');
$mta_stat = Configure::read('mta_status');
$lotid_stat = Configure::read('lotid_status');
$classification_stat = Configure::read('classification_status');
$shipping_stat = Configure::read('shipping_status');
$siteurl = $this->Custom->siteurl();
$reg = '';
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>

<style>
    .none{display: none;}
    .classificationright{float:right}    
</style>




<div class="row">
    <?php // pr($order_history); exit; ?>
    <div class="col-lg-6 col-sm-12">
        <div class="ibox">
            <div class="ibox-title">
                <h5>Update Information: </h5>
            </div>
            <div class="ibox-content line-height">
                <h5><span>Modified By : </span><?= (isset($allUsers[$order['modified_by']]) ? $allUsers[$order['modified_by']] : '')?></h5>
                <?php 
                $date = $order['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                
                if($date != ''){
                    $datetime = new DateTime($date);
                    $date = $datetime->format('m-d-Y');
                    $time = $datetime->format('h:i:s A');
                }else{
                    $date = '-------';
                    $time = '-------';
                }
                ?>
                <h5><span>Date : </span><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?= $date ?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?= $time ?></h5>
            </div>
        </div>
    </div>
</div>

<div class="wrapper-content-inner  animated fadeInRight padding-bottom " id="printcontent">
    <div class="row" id="sortable-view">
    <div class="col-lg-3 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
               
                     <h5> Details
                     <!-- <?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_DETAILS', $langarray) ?> --> </h5> 
                </div>
                <div class="ibox-content  line-height">

                    
                    <h5><span><?= $this->Custom->getLangSettings('COST_CALCULATOR_TITLE', $langarray) ?> : </span><?php echo $order['title']; ?> </h5>
                    <?php if($order_history['title'] !=  $order['title']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COST_CALCULATOR_TITLE', $langarray) ?> - Old : </span><?php echo $order_history['title']; ?> </h5><?php }?>
                    <h5><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $langarray) ?> : </span><?php echo $sites[$order['site_id']]; ?> </h5>
                    <?php if($order_history['site_id'] !=  $order['site_id']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $langarray) ?> - Old : </span><?php echo $sites[$order_history['site_id']]; ?> </h5><?php }?>
                </div>
            </div>
        </div>
        <div class="col-lg-3 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_DETAILS', $langarray) ?></h5>
                </div>
                <div class="ibox-content  line-height">

                    <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROVIDED_BY', $langarray) ?> :</span><?php
                            ($order['wafer_provided_by'] == 0) ? $expiditeval = 'Customer' : $expiditeval = $sites[$order['wafer_provided_by']];
                            echo $expiditeval;
                            ?> </h5>
                    <?php if($order_history['wafer_provided_by'] !=  $order['wafer_provided_by']) {?> 
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROVIDED_BY', $langarray) ?> - Old:</span><?php
                            ($order_history['wafer_provided_by'] == 0) ? $expiditeval = 'Customer' : $expiditeval = $sites[$order_history['wafer_provided_by']];
                            echo $expiditeval;
                            ?> </h5>
                    <?php }?>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $langarray) ?> : </span><?php echo $wafertypeval; ?></h5>
                    <?php if($wafertypeval_history !=  $wafertypeval) {?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $langarray) ?> - Old : </span><?php echo $wafertypeval_history; ?></h5>
                    <?php }?>
                </div>
            </div>
        </div>
    </div>
    <div class="row" id="sortable-view">
        <div class="col-md-12">
            <div class="ibox">
                <div class="ibox-title height-button">
                    <!--<span class="pull-right">(<strong>5</strong>) items</span>-->
                    <h5><?= $this->Custom->getLangSettings('COMMON_LOT_DETAIL', $langarray) ?></h5>
                </div>
               <div class="ibox-content">
                     <?= $this->element('view_cost_calc_lot_history_html') ?>
                     <?= $this->element('cost_display_html') ?>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
            <?php if(!empty($order_history_list) && count($order_history_list) > 1){ 
                ?>
            <div class="col-lg-6 ui-sortable">
                <?php if ($user_main_role_id != 3) { ?>
                    <div class="ibox">
                        <div class="ibox-title">
                            <h5>Cost Calculator History</h5>
                        </div>
                        <div class="ibox-content line-height">
                            <table class="table modify-table">
                                <thead>
                                    <tr>
                                        <th width="40%">Modified On</th>
                                        <th width="40%">Modified By</th>
                                        <th width="20%">Version Code</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i = count($order_history_list);
                            $order_history_list1 = $order_history_list;
                            $j = $i-1;
                            $i = $i;
                            foreach($order_history_list as $k => $orderhistory){
                                if($k != 0){  
                                    $date = '';
                                    $n = $k-1;
                                    //$order_history_list1[$n]['modified_by'];
                                    $icon = '';
                                    $date = ($order_history_list1[$n]['created'])? $order_history_list1[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss') : ' ';
                                    //$date = $order_history_list1[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                                    $data = (isset($allUsers[$order_history_list1[$n]['modified_by']]) ? $allUsers[$order_history_list1[$n]['modified_by']] : '');
                                    $time = '';
                                    if($date != ''){
                                        $datetime = new DateTime($date);
                                        $date = $datetime->format('m-d-Y');
                                        $time = $datetime->format('h:i:s A');
                                    }else{
                                        $date = '-------';
                                        $time = '-------';
                                    }
                                    if($history_id == $orderhistory['id']){
                                        $icon = '<i class="fa fa-eye" aria-hidden="true" title="Currently Viewing"></i>';
                                    }
                                    ?>
                                    <tr>
                                        <td><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?= $date ?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?= $time ?></td>
                                        <td><?= $data ?></td>
                                        <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$orderhistory['cost_calculator_id'],$orderhistory['id']], ['escape' => false]).' '.$icon ?></td>
                                    </tr>
                                    <!--h5><span><?= $data ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$orderhistory['order_id'],$orderhistory['id']], ['escape' => false]).' '.$icon ?></h5-->
                                    <?php
                                    $i--;
                                }
                            }
                        ?>
                            </tbody>
                            
                        </table>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php  };?>

    </div>


    
   

  





</div>




<script>



    
$(document).ready(function () {
    $(".hii").each(function(){
        if($.trim($(this).html())=='') {
        // alert('hi');  
        $(this).hide(); 
        }
    })
});




</script>