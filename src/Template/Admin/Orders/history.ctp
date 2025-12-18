    <?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
use Cake\Core\Configure;
$imec_id = Configure::read('imec_id');
$imec_ids = implode(',', $imec_id);
$user_main_role_id = $this->request->session()->read('user_main_role_id');
if (!empty($order['lot_turn_value'])) {
    $lot_turn_value = $order['lot_turn_value'];
}
if (!empty($order['wafer_count_value'])) {
    $wafer_counter_value = $order['wafer_count_value'];
}
if (!empty($order['euv_time'])) {
    $euv_time = $order['euv_time'];
}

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

?>

<style>
    .none{display: none;}
    .classificationright{float:right}    
</style>




<div class="row">
<?php // pr($order_history); ?>
        <div class="col-lg-3 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Order Status: </h5>
                </div>
                 
                <?php

                    /** Order status */
                    $order_status_print = $order['is_transport_order']==1 && $order['status'] == 'transport_shipping' ? $order['status_of_current_site_id']:$order['status'];
                    $order_status_history_print = $order_history['is_transport_order']==1 && $order_history['status'] == 'transport_shipping' ? $order_history['status_of_current_site_id'] : $order_history['status'];
                    /** //Order status */

                    $order_site = '';
                    $order_history_site = '';
                    if($order['is_transport_order']==1){
                        /** Getting site name if transport order */
                        $order_site = $order['current_site_id'] > 0 ? ' ('.$all_sites[$order['current_site_id']].')' :  ' ('.$all_sites[$order['site_id']].')' ;
                        $order_history_site = $order_history['current_site_id'] > 0 ? ' ('.$all_sites[$order_history['current_site_id']].')' :  ' ('.$all_sites[$order_history['site_id']].')' ;
                        /** //Getting site name if transport order */

                        /** Checking if same status but different transport site */
                        if($order_status_print==$order_status_history_print && $order['current_site_id']!=$order_history['current_site_id']){
                            $order_status_print = $order_status_print.$order_site;
                            $order_status_history_print = $order_status_history_print.$order_history_site;
                            $order_site = '';
                            $order_history_site = '';
                        }
                        /** //Checking if same status but different transport site */
                    }
                 
                    

                    

                ?>
                <div class="ibox-content line-height">
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_CHECK_ORDER_STATUS', $langarray) ?></span><?= $this->Custom->modify($order_status_print).$order_site; ?></h5>
                    <?php if($order_status_history_print != $order_status_print){
                  ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_CHECK_ORDER_STATUS', $langarray) ?> - Old</span><?= $this->Custom->modify($order_status_history_print).$order_history_site; ?></h5>
                    
                <?php }?>
                    
                    </div>
            </div>
        </div>
         <div class="col-lg-3 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Engineer In Charge: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>
                        <?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray) ?>
                    </span><?= (isset($allUsers[$enginner_id]) ? $allUsers[$enginner_id] : '')?></h5>
                    
                    <?php 
                    if($enginner_id_history == ''){
                        
                    }else{
                        if($enginner_id_history != $enginner_id){

                    ?>
                    <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray) ?> - Old</span><?= (isset($allUsers[$enginner_id_history]) ? $allUsers[$enginner_id_history] : '')?></h5>

                      <?php }
                    }?>
                    
                    
                </div>
                <?php 
               // print_r($allUsers); die;
                foreach ($order_details_engg as $current_key => $current_value) { ?>
                 <div class="ibox-content line-height">
                   <h5>
                    <span>
                        <?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray)  ?>
                        <?php echo $current_value['site']['site_name']. ' :'; ?>
                    </span>
                    <?= (isset($allUsers[$current_value['site_engineer']]) ? $allUsers[$current_value['site_engineer']] : '')?>
                    </h5>
                    <?php 
                        foreach ($order_details_engg_history as $engg_historykey => $engg_historyvalue) {
                            if($current_value['order_site_id'] == $engg_historyvalue['order_site_id']){
                                if($current_value['site_engineer'] !== $engg_historyvalue['site_engineer']){ ?>
                                <h5 class="deletedrow">
                                    <span><?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray) ?>
                                     - Old
                                    </span>
                                    <?= (isset($allUsers[$engg_historyvalue['site_engineer']]) ? $allUsers[$engg_historyvalue['site_engineer']] : '')?></h5>

                                <?php }
                            }
                        }
                    ?>

                </div>
                <?php }?>
          </div>
        </div>
   
   
   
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
                <div class="ibox-title ui-sortable-handle">
                    <h5><?= $this->Custom->getLangSettings('ORDER_VIEW_STAKEHOLDERS_FIELD', $langarray) ?></h5>
                </div>
                <div class="ibox-content">
                    
                    <div class="form-group">
                        <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $langarray) ?></span></h5>
                        <input name="Stakeholders" readonly="readonly" class="form-control" type="text" value ="<?php echo $order['stakeholders']; ?>">
                    </div>
                    <?php if($order_history['stakeholders'] !=  $order['stakeholders']) {?>
                        <div class="form-group">
                            <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $langarray) ?> - Old</span></h5>
                            <input name="Stakeholders" readonly="readonly" class="form-control deletedrow" type="text" value ="<?php echo $order_history['stakeholders']; ?>">
                        </div>
                    <?php } ?>
                    
                    <div class="form-group">
                         <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDER_USERS', $langarray) ?></span></h5>
                        <input name="stakeholder_users" readonly="readonly" class="form-control" type="text" value ="<?php echo $stakeholders; ?>">
                    </div>
                    <?php if($stakeholders_history !=  $stakeholders) {?>
                        <div class="form-group">
                            <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDER_USERS', $langarray) ?> - Old</span></h5>
                            <input name="stakeholder_users" readonly="readonly" class="form-control deletedrow" type="text" value ="<?php echo $stakeholders_history; ?>">
                        </div>
                    <?php } ?>
                    
                </div>
            </div>
            
            <div class="ibox">
                <div class="ibox-title ui-sortable-handle">
                    <h5><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DOCUMENT', $langarray) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="form-group">
                        <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DOCUMENT', $langarray) ?></span></h5>
                        
                    
                   <?php
                            if (!empty($order['document'])) {
                              $filename = $order['document'];
                              $filename = $siteurl . 'img/uploads/orders/' . $filename;
                              if(file_exists(WWW_ROOT . 'img/uploads/orders/' . $order['document'])){
                                     $allowed = array('png', 'jpg', 'jpeg');
                                     $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                                     if (in_array($ext, $allowed)) {
                                       echo '<img height="150" src="'.$filename.'">';
                                      echo $this->Html->link('<i class="fa fa-download">' . h($order['document']) . '</i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $order['document'])], ['escape' => false, 'title' => 'Download']);
                          
                                     }
                                     else
                                     {
                                         echo $this->Html->link('<i class="fa fa-download">' . h($order['document']) . '</i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $order['document'])], ['escape' => false, 'title' => 'Download']);
                                     }
                              }
                              else
                              {
                                    echo 'No Document';
                              }
                            } else {
                                echo 'No Document';
                            }
                            ?>
                        </div>
                    <?php if($order_history['document'] !=  $order['document']) {?>
                    <div class="form-group deletedrow">
                        <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DOCUMENT', $langarray) ?> -Old</span></h5>
                        
                    
                   <?php
                            if (!empty($order_history['document'])) {
                              $filename = $order_history['document'];
                              $filename = $siteurl . 'img/uploads/orders/' . $filename;
                              if(file_exists(WWW_ROOT . 'img/uploads/orders/' . $order_history['document'])){
                                     $allowed = array('png', 'jpg', 'jpeg');
                                     $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                                     if (in_array($ext, $allowed)) {
                                       echo '<img height="150" src="'.$filename.'">';
                                      echo $this->Html->link('<i class="fa fa-download">' . h($order_history['document']) . '</i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $order_history['document'])], ['escape' => false, 'title' => 'Download']);
                          
                                     }
                                     else
                                     {
                                         echo $this->Html->link('<i class="fa fa-download">' . h($order_history['document']) . '</i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $order_history['document'])], ['escape' => false, 'title' => 'Download']);
                                     }
                              }
                              else
                              {
                                    echo 'No Document';
                              }
                            } else {
                                echo 'No Document';
                            }
                            ?>
                        </div>
                    <?php }?>
                </div>
            </div>



        </div>
        
       
        
        <div class="col-lg-3 ui-sortable">
        
            
            <div class="ibox">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_ORDER_NO', $langarray) ?>: <?php echo $order['request_id']; ?></h5>
                </div>
                <div class="ibox-content line-height">
                    <input type="hidden"id="site_id" value="<?php echo $order['site_id']; ?>">        
                    <input type="hidden"id="imec_id" value="<?php echo $imec_ids; ?>">  
                    <input type="hidden" id="process_duration_wafer" name="process_duration_wafer" value="<?= $process_duration_wafer; ?>">
                   <input type="hidden" name="lot_turn_value" id="lot_turn_value" value="<?= $lot_turn_value; ?>">
                    <input type="hidden" name="wafer_count_value" id="wafer_count_value" value="<?= $wafer_counter_value; ?>">
                    <input type="hidden" name="euv_time" id="euv_time" value="<?= $euv_time; ?>">      
                    <h5><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $langarray) ?> : </span><?php echo $sites[$order['site_id']]; ?> </h5>
                    <?php if($order_history['site_id'] !=  $order['site_id']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $langarray) ?> - Old : </span><?php echo $sites[$order_history['site_id']]; ?> </h5><?php }?>
                    
                    <?php if(empty($order_history['bu_id'])) { ?>
                    <h5><span><?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $langarray) ?> : </span><?php echo isset($bu_unit[$order['bu_id']]) ? $bu_unit[$order['bu_id']] : ''; ?> </h5>
                    <?php } 
                    else { ?>
                    <h5><span><?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $langarray) ?> : </span><?php echo $bu_unit[$order['bu_id']]; ?> </h5>
                    <?php if($order_history['bu_id'] !=  $order['bu_id']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $langarray) ?> - Old : </span><?php echo $bu_unit[$order_history['bu_id']]; ?> </h5><?php }?>
                    <?php } ?>

                    <?php if(empty($order_history['request_id'])) { ?>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $langarray) ?> : </span><?php echo $order['request_id'].($order['prev_req_id'] ? ' ('.$order['prev_req_id'].')' : ""); ?> </h5>
                    <?php } 
                    else { ?>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $langarray) ?> : </span><?php echo $order['request_id'].($order['prev_req_id'] ? ' ('.$order['prev_req_id'].')' : ""); ?> </h5>
                    <?php if($order_history['request_id'] !=  $order['request_id']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $langarray) ?> - Old : </span><?php echo $order_history['request_id'].($order_history['prev_req_id'] ? ' ('.$order_history['prev_req_id'].')' : ""); ?> </h5><?php }?>
                    <?php } ?>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_BILLBACK', $langarray) ?> : </span><?php echo ($order['order_type'] == 0)? 'No': 'Yes'; ?> </h5>
                    <?php if($order_history['order_type'] !=  $order['order_type']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_BILLBACK', $langarray) ?> - Old : </span><?php echo ($order_history['order_type']== 0)? 'No': 'Yes'; ?> </h5><?php }?>
                    <h5><span><?= $this->Custom->getLangSettings('PROJECT_NUMBER', $langarray) ?> : </span><?php echo $order['project_number']; ?> </h5>
                    <?php if($order_history['project_number'] !=  $order['project_number']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROJECT_NUMBER', $langarray) ?> - Old : </span><?php echo $order_history['project_number']; ?> </h5><?php }?>

                   <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE', $langarray) ?> : </span><?php echo $order['dept_code']; ?> </h5>
                    <?php if($order_history['dept_code'] !=  $order['dept_code']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE', $langarray) ?> - Old : </span><?php echo $order_history['dept_code']; ?> </h5><?php }?> 
                    
                    <?php if(in_array($order_history['site_id'], $japan_id) == true ||
                    in_array($order['site_id'], $japan_id) == true) { ?>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_IDT_NUMBER', $langarray) ?> : </span><?php echo $order['itd_number']; ?> </h5>
                    <?php if($order_history['itd_number'] !=  $order['itd_number']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_IDT_NUMBER', $langarray) ?> - Old : </span><?php echo $order_history['itd_number']; ?> </h5><?php }?>
                    <?php } ?>

                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT', $langarray) ?> : </span><?php echo $order['project']; ?> </h5>
                    <?php 
                    $order_history_project = preg_replace( "/<br>|\n|\s/", "", $order_history['project']);
                    $order_project = preg_replace( "/<br>|\n|\s/", "", $order['project'] );
                    if(strcmp($order_history_project, $order_project)) { ?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT', $langarray) ?> - Old : </span><?php echo $order_history['project']; ?> </h5><?php }?>
                    
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM', $langarray) ?> : </span><?php echo $order['program']; ?> </h5>
                    <?php if($order_history['program'] !=  $order['program']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM', $langarray) ?> - Old : </span><?php echo $order_history['program']; ?> </h5><?php }?>
                    
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_ACCESS_LEVEL', $langarray) ?> : </span><?php echo $orderaccesslevel; ?></h5>
                    <?php if($orderaccesslevel_history !=  $orderaccesslevel) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_ACCESS_LEVEL', $langarray) ?> - Old : </span><?php echo $orderaccesslevel_history; ?></h5><?php }?>
                    
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $langarray) ?> : </span><?php echo $order['confidential_level']; ?></h5>
                    <?php if($order_history['confidential_level'] !=  $order['confidential_level']) {?> <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $langarray) ?> - Old : </span><?php echo $order_history['confidential_level']; ?></h5><?php }?>
                    
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK', $langarray) ?> : </span><?php echo $order['coat_check']; ?></h5>
                    <?php if($order_history['coat_check'] !=  $order['coat_check']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK', $langarray) ?> - Old : </span><?php echo $order_history['coat_check']; ?></h5><?php }?>
                    
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_DUPLICATE_ORDER', $langarray) ?> : </span><?php echo ($order['duplicate_order'] == 0 ? 'No' : 'Yes'); ?></h5>
                    <?php if($order_history['duplicate_order'] !=  $order['duplicate_order']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_DUPLICATE_ORDER', $langarray) ?> - Old : </span><?php echo ($order_history['duplicate_order'] == 0 ? 'No' : 'Yes'); ?></h5><?php }?>
                    
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_PREVIOUS_REQUEST_ID', $langarray) ?> : </span><?php echo $reqIds[$order['duplicate_order_id']]; ?></h5>
                    <?php if($order_history['duplicate_order_id'] !=  $order['duplicate_order_id']) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_PREVIOUS_REQUEST_ID', $langarray) ?> - Old : </span><?php echo $reqIds[$order_history['duplicate_order_id']]; ?></h5><?php }?>


                    
                    <!--h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_EXTERNAL_PRIORITY', $langarray) ?> : </span><?php echo $externalpriority_history; ?></h5-->
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY', $langarray) ?> : </span><?php echo $internalpriority; ?></h5>
                    <?php if($internalpriority_history !=  $internalpriority) {?><h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY', $langarray) ?> - Old : </span><?php echo $internalpriority_history; ?></h5><?php }?>
                    
                </div>
            </div>
            



        </div>
        
        <div class="col-lg-3 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_DETAILS', $langarray) ?></h5>
                </div>
                <div class="ibox-content line-height">
                    
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT', $langarray) ?> : </span><?php echo h($this->Custom->modify($order['wafer_count'])); ?></h5>
                    <?php 
                    if($order_history['wafer_count'] !=  $order['wafer_count']) {?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT', $langarray) ?> - Old: </span> <?php echo h($this->Custom->modify($order_history['wafer_count'])); ?></h5>
                    <?php }?>
                    <?php if(!in_array($order['site_id'],$japan_id) || !in_array($order_history['site_id'],$japan_id)) {?>
                    
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $langarray) ?> : </span><?php echo $wafertypeval; ?></h5>
                    <?php if($wafertypeval_history !=  $wafertypeval) {?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $langarray) ?> - Old : </span><?php echo $wafertypeval_history; ?></h5>
                    <?php }?>
                    
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROVIDED_BY', $langarray) ?> : </span><?php echo $waferprovidedval; ?></h5>
                    <?php if($waferprovidedval_history !=  $waferprovidedval) {?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROVIDED_BY', $langarray) ?> - Old : </span><?php echo $waferprovidedval_history; ?></h5>
                    <?php }?>
                    <?php } ?>
                     <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER', $langarray) ?> : </span><?php echo ($order['bonding_wafer'] == 1) ? 'Yes' : 'No'; ?></h5>
                    <?php if($order_history['bonding_wafer'] !=  $order['bonding_wafer']) {?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER', $langarray) ?> - Old : </span><?php echo ($order_history['bonding_wafer'] == 1) ? 'Yes' : 'No'; ?></h5>
                    <?php }?>
                    <?php  // echo "<pre>"; print_r($order); exit; ?>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER_PROVIDED_BY', $langarray) ?> : </span><?php 
                    echo ($order['bonding_wafer_provided_by'] == NULL) ? "" : ($order['bonding_wafer_provided_by'] == 1 ? "Previous Order" : "Customer"); ?></h5>
                    <?php if($order_history['bonding_wafer_provided_by'] !=  $order['bonding_wafer_provided_by']) {?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER_PROVIDED_BY', $langarray) ?> - Old : </span><?php echo ($order_history['bonding_wafer_provided_by'] == NULL) ? "" : ($order_history['bonding_wafer_provided_by'] == 1 ? "Previous Order" : "Customer"); ?></h5>
                    <?php }?>
                    <?php if(isset($orderRequestID) || isset($orderRequestIDHistory)) { ?>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_PREVIOUS_ORDER', $langarray) ?> : </span><?php echo isset($orderRequestID) ? $orderRequestID : ''; ?></h5>
                    <?php if($order_history['bonding_wafer_order'] !=  $order['bonding_wafer_order']) {?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_PREVIOUS_ORDER', $langarray) ?> - Old : </span><?php echo isset($orderRequestIDHistory) ? $orderRequestIDHistory : ''; ?></h5>
                    <?php }?>
                    <?php }?>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROCESSING_COST', $langarray) ?> : </span><?php if($order['order_chargeable'] == 0){ echo "Non Chargeable"; } else { if($order['wafer_processing_cost'] == NULL){echo '$0';}else{echo '$'.$order['wafer_processing_cost'];} } ?></h5>
                    <?php if($order_history['order_chargeable'] !=  $order['order_chargeable'] || $order_history['wafer_processing_cost'] != $order['wafer_processing_cost']) {?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROCESSING_COST', $langarray) ?> - Old : </span><?php if($order_history['order_chargeable'] == 0){ echo "Non Chargeable"; } else { if($order_history['wafer_processing_cost'] == NULL){echo '$0';}else{echo '$'.$order_history['wafer_processing_cost'];} } ?></h5>
                    <?php }?>
                    
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROCESSING_TIME', $langarray) ?> : </span><?php if($order['processing_complete_date'] == NULL){echo '--';}else{ echo date('m/d/Y', strtotime($order['processing_complete_date']));} ?></h5>
                    <?php if($order_history['processing_complete_date'] !=  $order['processing_complete_date']) {?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROCESSING_TIME', $langarray) ?> - Old : </span><?php if($order_history['processing_complete_date'] == NULL){echo '--';}else{ echo date('m/d/Y', strtotime($order_history['processing_complete_date']));} ?></h5>
                    <?php }?>
                </div>
            </div>
           
           <?php if ($user_main_role_id != 3) { ?>
           <!--div class="ibox">
                <div class="ibox-title">
                    <h5><h5><?= $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID', $langarray) ?></h5> </h5>
                </div>
                <div class="ibox-content line-height">

                                  <div class="col-lg-12">
                                            <div class="params_val-main stakes"><input type="text" name="lotid[]" id="enterlotid" placeholder="Please Enter a lot id" class="stakeemail stakeholders">
                                                <div class="paramsnewadd">
                                                    <i class="fa fa-plus extraparams" aria-hidden="true" title="Add New LotId">

                                                    </i></div><div class="appendtext">
                              <?php if(!empty($order->lotid)) {
                                  $total_assign = count(explode(",",$order->lotid));
                                  $assignlots = explode(",",$order->lotid);
                                  for($start=0;$start<$total_assign;$start++){
                                 ?>  
                                 <div class="appendparam lotidsminus"><input type="email" readonly name="lotid[]" placeholder="Please Enter a lot id" value="<?php echo $assignlots[$start]; ?>">
                                      <i class="fa fa-times minusrow" data-attr="<?php echo $assignlots[$start]; ?>" aria-hidden="true" title="Remove Assigned LotId"></i></div>
                                  <?php } } ?>
                                               
                                                        
                                                </div></div> </div>
                </div>
            </div-->
           <?php } ?>
            </div>
                                 
            
            
            <div class="col-lg-3 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_FLAG_DETAILS', $langarray) ?></h5>
                </div>
                <div class="ibox-content  line-height">

                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_FINANCIAL_ASSET', $langarray) ?>  : </span><?php
                            ($order['financial_asset_flag'] == 0) ? $financeval = 'NO' : $financeval = 'YES';
                            echo $financeval;
                            ?></h5>
                    <?php if($order_history['financial_asset_flag'] !=  $order['financial_asset_flag']) {?> 
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_FINANCIAL_ASSET', $langarray) ?> - Old : </span><?php
                            ($order_history['financial_asset_flag'] == 0) ? $financeval = 'NO' : $financeval = 'YES';
                            echo $financeval;
                            ?></h5>
                    <?php }?>
                    
                    
                    <!--h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_PROFIT_ASSET', $langarray) ?>  : </span><?php
                            ($order['profit_asset_flag'] == 0) ? $profileval = 'NO' : $profileval = 'YES';
                            echo $profileval;
                            ?></h5-->
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $langarray) ?> :</span><?php
                            ($order['expidite_flag'] == 0) ? $expiditeval = 'NO' : $expiditeval = 'YES';
                            echo $expiditeval;
                            ?> </h5>
                    <?php if($order_history['expidite_flag'] !=  $order['expidite_flag']) {?> 
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $langarray) ?> - Old:</span><?php
                            ($order_history['expidite_flag'] == 0) ? $expiditeval = 'NO' : $expiditeval = 'YES';
                            echo $expiditeval;
                            ?> </h5>
                    <?php }?>
                    


                </div>
            </div>
            
            
            <div class="col-md-12 no-padding">
            <div class="ibox">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DELIVERY_INFORMATION', $langarray) ?></h5>
                </div>
                <div class="ibox-content  line-height">
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $langarray) ?> : </span><?php echo $newDate; ?></h5>
                    <?php if($historyDate !=  $newDate) {?> 
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $langarray) ?> - Old : </span><?php echo $historyDate; ?></h5>
                    <?php }?>
                    <?php 
                    if($order->wafer_provided_by == 0) { ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM', $langarray) ?> </span><?php echo $order->coming_from; ?></h5>
                    <?php } ?>
                    
                    <?php 
                    $history_coming_from = preg_replace( "/<br>|\n|\s/", "", $order_history->coming_from );
                    $coming_from = preg_replace( "/<br>|\n|\s/", "", $order->coming_from );
                    if(strcmp($history_coming_from, $coming_from)) {?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM', $langarray) ?> -Old </span><?php echo $order_history->coming_from; ?></h5>
                    <?php }?>
                        
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_SHIPPING_TO', $langarray) ?> </span><?php echo $order->shipping_to; ?></h5>
                    <?php 
                        $history_shipping_to = htmlentities($order_history->shipping_to, null, 'utf-8');
                        $shipping_to = htmlentities($order->shipping_to, null, 'utf-8');
                        $history_shipping_to = preg_replace( "/<br>|\n|&nbsp;\s/", "", $history_shipping_to);
                       
                        $shipping_to = preg_replace( "/<br>|\n|&nbsp;\s/", "", $shipping_to);
                        if(strcmp($history_shipping_to, $shipping_to)) {?> 
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_FIELD_SHIPPING_TO', $langarray) ?> - Old </span><?php echo $order_history->shipping_to; ?></h5>
                    <?php }?>
                </div>
            </div>
            </div>
            
            </div>
        
    </div>
    
    <div class="row"> 
    <?php  if (in_array($user_main_role_id, Configure::read('order_tag_access'))){ ?>
                    <?php if(Configure::read('tag_enable') == 0){ ?>

        <div class="col-md-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('TAG_NAME', $langarray) ?> </h5>
                </div>
                <div class="ibox-content">

                    <h5><span><?= $this->Custom->getLangSettings('TAG_NAME', $langarray) ?> : </span>
                    <?php 
                    $tagg1 = [];
                        if(!empty($order['order_tag_history'])){
                            foreach($order['order_tag_history'] as $order_tag_history){
                                $tagg1[] = h($this->Custom->modify($allTags[$order_tag_history['tag_id']])); 
                            }
                        }
                        echo $newtag =  implode(', ', $tagg1);

                        ?>
                        </h5>
                        
                    <?php 
                        $tagg2 = [];
                        if(!empty($order_history['order_tag_history'])){ 
                            foreach($order_history['order_tag_history'] as $order_tag_history){ 
                                $tagg2[] = h($this->Custom->modify($allTags[$order_tag_history['tag_id']])); 
                            }
                        }
                        $oldtag =  implode(', ', $tagg2);
                        

                        if(!empty($oldtag) && ($oldtag != $newtag)){ ?>
                            <h5 class="deletedrow"><span>
                            <?= $this->Custom->getLangSettings('TAG_NAME', $langarray) ?> - Old: <?php echo $oldtag; ?> </span>
                            </h5>

                        <?php } ?>

                </div>
            </div>
        </div>    <?php } ?>
         <?php } ?>
            <div class="col-lg-6 ui-sortable">
                <?php if ($user_main_role_id != 3) { ?>
                    <div class="ibox">
                        <div class="ibox-title">
                            <h5><h5><?= $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID', $langarray) ?></h5> </h5>
                        </div>
                        <div class="ibox-content line-height">
                            <div class="form-group">
                            <div class="col-lg-12">
                                <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID', $langarray) ?></span></h5>
                                <div class="params_val-main stakes">
                                    <div class="appendtext">
                                        <?php if(!empty($order->lotid)) {
                                        $total_assign = count(explode(",",$order->lotid));
                                        $assignlots = explode(",",$order->lotid);
                                        $assignlotsid_stat = array();
                                        if(!empty($order->lotid_stat)){
                                            $assignlotsid_stat = explode(",",$order->lotid_stat);
                                        }
                                        for($start=0;$start<$total_assign;$start++){
                                            if(!empty($assignlotsid_stat)){
                                                if(isset($assignlotsid_stat[$start])){
                                                    $lotid_status = $assignlotsid_stat[$start];
                                                }else{
                                                    $lotid_status = '0';
                                                }
                                            }else{
                                                $lotid_status = '0';
                                            }
                                            //echo $assignlotsid_stat[$start];
                                        ?>  
                                        <div class="appendparamlot lotidsminus">
                                            <input type="email" readonly name="lotid[]" placeholder="Please Enter a lot ID" value="<?php echo $assignlots[$start]; ?>">
                                            <?php echo $this->Form->control('status', ['options' => $lotid_stat, 'default' => $lotid_status,'class' => 'form-control lotidstatus','data-attr' => $start, 'label' => false]); ?> 
                                            <i class="fa fa-times minusrow" data-attr="<?php echo $assignlots[$start]; ?>" aria-hidden="true" title="Remove Assigned LotId"></i>
                                        </div>
                                        <?php } }else{
                                            echo 'No Lot ID';
                                        } ?>
                                    </div>
                                </div>
                                <div class="params_val-main stakes">
                                    <div class="appendtext">
                                        <?php if(!empty($order->lotid)) {
                                        $total_assign = count(explode(",",$order->lotid));
                                        $assignlots = explode(",",$order->lotid);
                                        $assignlotsid_stat = array();
                                        if(!empty($order->lotid_stat)){
                                            $assignlotsid_stat = explode(",",$order->lotid_stat);
                                        }
                                        for($start=0;$start<$total_assign;$start++){
                                            if(!empty($assignlotsid_stat)){
                                                if(isset($assignlotsid_stat[$start])){
                                                    $lotid_status = $assignlotsid_stat[$start];
                                                }else{
                                                    $lotid_status = '0';
                                                }
                                            }else{
                                                $lotid_status = '0';
                                            }
                                         } } ?>
                                    </div>
                                </div> 
                            </div>
                            </div>
                            <?php 
                            //pr($order_history);
                            if($order_history->lotid !=  $order->lotid || $order_history->lotid_stat !=  $order->lotid_stat) {?> 
                                
                            <div class="form-group ">
                                <div class="col-lg-12 deletedrow formargin">
                                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID', $langarray) ?> - Old</span></h5>
                                    <div class="params_val-main stakes">
                                        <div class="appendtext">
                                            
                                            <?php 
                                            if(!empty($order_history->lotid)) {
                                            $total_assign = count(explode(",",$order_history->lotid));
                                            $assignlots = explode(",",$order_history->lotid);
                                            $assignlotsid_stat = array();
                                            if(!empty($order_history->lotid_stat)){
                                                $assignlotsid_stat = explode(",",$order_history->lotid_stat);
                                            }
                                            for($start=0;$start<$total_assign;$start++){
                                                if(!empty($assignlotsid_stat)){
                                                    if(isset($assignlotsid_stat[$start])){
                                                        $lotid_status = $assignlotsid_stat[$start];
                                                    }else{
                                                        $lotid_status = '0';
                                                    }
                                                }else{
                                                    $lotid_status = '0';
                                                }
                                             } }else{
                                                echo 'No Lot ID';
                                            } ?>
                                        </div>
                                    </div>
                                    <div class="params_val-main stakes">
                                        <div class="appendtext">
                                            <?php if(!empty($order_history->lotid)) {
                                            $total_assign = count(explode(",",$order_history->lotid));
                                            $assignlots = explode(",",$order_history->lotid);
                                            $assignlotsid_stat = array();
                                            if(!empty($order_history->lotid_stat)){
                                                $assignlotsid_stat = explode(",",$order_history->lotid_stat);
                                            }
                                            for($start=0;$start<$total_assign;$start++){
                                                if(!empty($assignlotsid_stat)){
                                                    if(isset($assignlotsid_stat[$start])){
                                                        $lotid_status = $assignlotsid_stat[$start];
                                                    }else{
                                                        $lotid_status = '0';
                                                    }
                                                }else{
                                                    $lotid_status = '0';
                                                }
                                                //echo $assignlotsid_stat[$start];
                                            ?>  
                                            <div class="appendparamlot lotidsminus">
                                                <input type="email" readonly name="lotid[]" placeholder="Please Enter a lot ID" value="<?php echo $assignlots[$start]; ?>">
                                                <?php echo $this->Form->control('status', ['options' => $lotid_stat, 'default' => $lotid_status,'class' => 'form-control lotidstatus','data-attr' => $start, 'label' => false]); ?> 
                                                <i class="fa fa-times minusrow" data-attr="<?php echo $assignlots[$start]; ?>" aria-hidden="true" title="Remove Assigned LotId"></i>
                                            </div>
                                            <?php } } ?>
                                        </div>
                                    </div> 
                                </div>
                            </div>
                            <?php }?>
                            
                        </div>
                     </div>
                <?php } ?>
            </div>
            
                
            <?php if(!empty($order_history_list) && count($order_history_list) > 1){ 
                ?>
            <div class="col-lg-6 ui-sortable">
                <?php if ($user_main_role_id != 3) { ?>
                    <div class="ibox">
                        <div class="ibox-title">
                            <h5>Order History</h5>
                        </div>
                        <div class="ibox-content line-height">
                            <table class="table modify-table">
                                <thead>
                                    <tr>
                                        <th width="40%">Modified On</th>
                                        <th width="40%">Modified By</th>
                                        <th width="20%">Version Code</th>
                                        <th width="20%">Rollback</th>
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
                                        //$icon = '<i class="fa fa-eye" aria-hidden="true" title="Currently Viewing"></i>';
                                        $icon = $this->Html->link(__('<i  class="fa fa-history" aria-hidden="true" data-id="' . $orderhistory['id'] . '" title="' . $orderhistory['rollback_comments'] . '"></i>'), ['action' => 'rollback_history', $orderhistory['order_id'], $orderhistory['id'], $i], ['escape' => false, 'class' => 'rollback_alert']);

                                    }
                                    ?>
                                    <tr>
                                        <td><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?= $date ?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?= $time ?></td>
                                        <td><?= $data ?></td>
                                        <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$orderhistory['order_id'],$orderhistory['id']], ['escape' => false]) ?></td>
                                        <td> <?=  $icon ?></td>
                                    </tr>
                                    
                                    <!--h5><span><?= $data ?> : </span>
                                    <?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$orderhistory['order_id'],$orderhistory['id']], ['escape' => false]).' '.$icon ?>
                                    </h5-->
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

<?php /*
    <div class="row">
    <!-- SOC multi site -->
    <?php  // echo "<pre>"; print_r($order_details); die(); 
                        $transportSites = [];
                        foreach($order_details as $orders){
                            if(!empty($orders['order_site_id'])){  
                                $orders['site']['order_site_status'] = $orders['order_site_status'];
                                $transportSites[] = $orders['site'];
                            } 
                        }
                        $transportSitesHistory = [];
                      //  print_r($order_details_history); die();
                        foreach($order_details_history as $order_detail_history){
                            if(!empty($order_detail_history['order_site_id'])){  
                                $order_detail_history['site']['order_site_status'] = $order_detail_history['order_site_status'];
                                $transportSitesHistory[] = $order_detail_history['site'];
                            } 
                        }
                    ?>
                    <?php  if(!empty($transportSites)){ 
                    //echo "<pre>"; print_r($transportSites); die(); 
                        ?>
                         <div class="col-lg-6 ui-sortable">
                    <div class="ibox">
                        <div class="ibox-title">
                            <h5><h5>Lot process status</h5> </h5>
                        </div>
                        <div class="ibox-content line-height">
                            <table class="table table-striped table-bordered table-hover dataTables-example">
                            
                            <tr>
                                <th><?php echo $sites[$order['site_id']]; ?></th>
                                <?php foreach($transportSites as $transportSite){
                                  $transportSiteName = $transportSite['site_name'];
                                ?>
                                    <th><?php echo $transportSiteName  ?> </th>
                                    
                                    
                                <?php } ?>
                             </tr>
                            <tr>
                                <td>
                                    <?php  
                                        $transportSiteChecked = ''; 
                                        if($order['order_site_status']==1) $transportSiteChecked = "checked"; 
                                    ?>
                                    <div class="input checkbox">
                                        <label class="custom-check">
                                            <input type="checkbox" name="order_site_status" disabled = "disabled"  <?= $transportSiteChecked ?>>
                                            <span></span>Completed
                                        </label>
                                    </div>
                                </td>
                                <?php
                                    
                                foreach($transportSites as $transportSite){
                                    $transportSiteChecked = '';
                                  $transportSiteStatus = $transportSite['order_site_status'];
                                  if($transportSiteStatus==1) $transportSiteChecked = "checked";
                                ?>
                                    <td><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $transportSiteChecked?> disabled = "disabled" name="transport_order_site_status[<?php echo $transportSite['id'] ?>]"><span></span>Completed</label></div></td>
                                <?php } ?>
                                
                            </tr>
                          
                           <?php 
                           $arrId = array_column($transportSites,'id');
                           $arrIdHistory = array_column($transportSitesHistory,'id');
                           $arrSts = array_column($transportSites,'order_site_status');
                           $arrStsHistory = array_column($transportSitesHistory,'order_site_status');   
                           if(!empty($transportSitesHistory) && (!($arrId === $arrIdHistory)|| !($arrSts === $arrStsHistory) || $order['order_site_status'] != $order_history['order_site_status'])) {
                            ?>
                            <tr>
                             
                                <th class = "deletedrow">
                                    <?php echo $sites[$order_history['site_id']];  ?>
                                </th>
                                <?php foreach($transportSitesHistory as $transportSiteHistory){
                                  $transportSiteHistoryName = $transportSiteHistory['site_name'];
                                ?>
                                    <th class = "deletedrow"><?php echo $transportSiteHistoryName  ?> </th>
                                <?php } ?>
                             </tr>
                            <tr>
                                <?php  
                                        $transportSiteHistoryChecked = ''; 
                                        if($order_history['order_site_status']==1) $transportSiteHistoryChecked = "checked";  
                                    ?>
                                <td class= "deletedrow">
                                    <div class="input checkbox">
                                        <label class="custom-check">
                                            <input type="checkbox" <?= $transportSiteHistoryChecked?> disabled = "disabled" >
                                            <span></span>
                                        Completed
                                        </label>
                                    </div>
                                </td>
                                <?php
                                    
                                foreach($transportSitesHistory as $transportSiteHistory){
                                    $transportSiteHistoryChecked = '';
                                  $transportSiteHistoryStatus = $transportSiteHistory['order_site_status'];
                                  if($transportSiteHistoryStatus==1) $transportSiteHistoryChecked = "checked";
                                ?>
                                    <td class= "deletedrow"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $transportSiteHistoryChecked?> disabled = "disabled" name="transport_order_site_status[<?php echo $transportSiteHistory['id'] ?>]"><span></span>Completed</label></div></td>
                                <?php } ?>
                                
                            </tr>
                           
                           <?php } ?>
                            </table>
                          
                        </div>
                    </div> </div>
                    <?php } ?>
                    <!-- EOC multi site --> 
    </div>  */ ?>
    
   

    <div class="row">

       

        <?= $this->element('view_splits') ?>
        <?= $this->element('view_splits_lot_wise') ?>

        <div class="col-md-12">

            <div class="ibox">
                <div class="ibox-title height-button">
                    <!--<span class="pull-right">(<strong>5</strong>) items</span>-->
                    <h5><?= $this->Custom->getLangSettings('COMMON_LOT_DETAIL', $langarray) ?></h5>
                    <div class="pull-right">
                        <?php
                        $user = $this->request->session()->read('Auth.User');
                        if ($user_main_role_id == 7) {
                            ?>
                            <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#split1" ><?= $this->Custom->getLangSettings('ORDER_VIEW_SPLITS_TEXT', $langarray) ?></button>&nbsp;
                            <!--<button type="button" class="btn btn-info btn-md" data-toggle="modal" data-target="#splitLot1" >View Split Lot Wise</button>&nbsp;-->
                        <?php } ?>
                    </div>
                </div>
                <div class="ibox-content">


                    <?= $this->element('view_lot_history_html') ?>

                </div>


                <!--div class="ibox-content">

                            <<button class="btn btn-primary pull-right"><i class="fa fa fa-shopping-cart"></i> Checkout</button>
                            <button class="btn btn-white"><i class="fa fa-arrow-left"></i> Continue shopping</button>>

                </div-->
            </div>
        </div>
        
 
        <div class="col-md-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('DOCUMENT_LISTING_TITLE', $langarray) ?> - Old</h5>
                </div>
                <div class="ibox-content">
                    <?php if (count($documents_history) > 0) { ?>
                        <table class="footable table table-striped table-bordered table-hover" data-page-size="8" data-filter=#filter>
                            <thead>
                                <tr>
                                    <th scope="col"><?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_DOCUMENT_NAME', $langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_UPLOAD', $langarray) ?></th>
                                    <th scope="col" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_STATUS', $langarray) ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $doc = 1;
                                foreach ($documents_history as $document) {
                                    ?>
                                    <tr>
                                        <td><?= $document['name']; ?></td>
                                        <td><?php
                                            if (!empty($document['uploaded_document'])) {
                                                $document_arr = explode(',', $document['uploaded_document']);
                                                foreach ($document_arr as $key => $value_doc) {
                                                    echo '<div class="orderdoc_files">';

                                                    echo $this->Html->link('<i class="fa fa-download">' . h($value_doc) . '</i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $value_doc)], ['escape' => false, 'title' => 'Download']);
                                                    echo '</div>';    
                                                }
                                            }
                                            ?></td>
                                        <td><?= $this->Custom->modify($document['status']); ?></td>

                                    </tr>
                                    <?php
                                    $doc++;
                                }
                                ?>
                            </tbody>
                        </table>
                        <?php
                    } else {
                        echo "No Records Found";
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('DOCUMENT_LISTING_TITLE', $langarray) ?> - Current</h5>
                </div>
                <div class="ibox-content">
                    <?php if (count($documents) > 0) { ?>
                        <table class="footable table table-striped table-bordered table-hover" data-page-size="8" data-filter=#filter>
                            <thead>
                                <tr>
                                    <th scope="col"><?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_DOCUMENT_NAME', $langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_UPLOAD', $langarray) ?></th>
                                    <th scope="col" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_STATUS', $langarray) ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $doc = 1;
                                foreach ($documents as $document) {
                                    ?>
                                    <tr>
                                        <td><?= $document['name']; ?></td>
                                        <td><?php
                                            if (!empty($document['uploaded_document'])) {
                                                $document_arr = explode(',', $document['uploaded_document']);
                                                foreach ($document_arr as $key => $value_doc) {
                                                    echo '<div class="orderdoc_files">';
                                                    echo $this->Html->link('<i class="fa fa-download">' . h($value_doc) . '</i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $value_doc)], ['escape' => false, 'title' => 'Download']);
                                                    echo '</div>';
                                                    
                                                }
                                            }
                                            ?></td>
                                        <td><?= $this->Custom->modify($document['status']); ?></td>

                                    </tr>
                                    <?php
                                    $doc++;
                                }
                                ?>
                            </tbody>
                        </table>
                        <?php
                    } else {
                        echo "No Records Found";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <!--div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5><h5><?= $this->Custom->getLangSettings('ORDER_NOTE', $langarray).' - Old' ?></h5> </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php if (count($order_notes_history) > 0) { ?>
                    <table class="footable table table-bordered pull-left pagin-table" data-filter=#filter>
                        <tbody> 
                            <?php
                            $i = 1;
                            foreach ($order_notes_history as $order_note) {
                                ?>
                                <tr>
                                    <td width="10%"><?= '#'.$i; ?></td>
                                    <td width="90%"><?= $order_note['note']; ?></td>
                                </tr>
                            <?php 
                            $i++;
                            
                            } ?>
                        </tbody>                                            
                    </table> 
                    <?php } else{
                        echo "No Records Found";
                    }?>
                </div>
             </div>
        </div>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5><h5><?= $this->Custom->getLangSettings('ORDER_NOTE', $langarray).' - Current' ?></h5> </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php if (count($order_notes) > 0) { ?>
                    <table class="footable table table-bordered pull-left pagin-table"  data-page-size="50" data-filter=#filter>
                        <tbody> 
                            <?php
                            $i = 1;
                            foreach ($order_notes as $order_note) {
                                ?>
                                <tr>
                                    <td width="10%"><?= '#'.$i; ?></td>
                                    <td width="90%"><?= $order_note['note']; ?></td>
                                </tr>
                            <?php 
                            $i++;
                            
                            } ?>
                        </tbody>                                            
                    </table> 
                    <?php } else{
                        echo "No Records Found";
                    }?>
                </div>
            </div>
        </div>
    </div-->




</div>


<div class="wrapper-content-inner animated fadeInRight  padding-top">

    <div class="row">
        <div class="col-lg-12">

            <div class="ibox chat-view">


                <div class="ibox-content">
                    <div class="row border-bottom-chat">

                        <div class="col-md-3 row-space-right no-padd">

                            <div class="form-group chat-search ibox-title">
                                <div class="inner-addon left-addon">
                                    <!--i class="fa fa-search"></i>
                                    <input type="text" class="form-control" placeholder="Search"  id = "searchuser"/-->
                                </div>
                            </div>

                            <div class="chat-users chat-user-list scroll_content">
                                <div class="users-list searchdata">
                                    <?php
                                    $i = 0;
                                    foreach ($Groups as $group):
                                        ?>
                                        <div class="chat-user chatstatus <?php
                                        if ($i == 0) {
                                            echo "active";
                                        }
                                        ?>">

                                                        <!--<span class="chat-user-img"> <img class="chat-avatar" src="img/a1.jpg" alt="" >  <span class="badge badge-primary user-online"></span> </span>-->
                                            <div class="chat-user-name">
                                                <a href="javascript:void(0);" class = "chatlist" data-name="<?php
                                                echo str_replace("-".$order->request_id,"",$group['name']);
                                                ?>" data-attr="<?= $group['id'] ?>" from="<?= $from?>" to="<?= $to?>">
                                               <?php
                                                echo str_replace("-".$order->request_id,"",$group['name']);
                                                ?>
                                                
                                                </a>
                                            </div>
                                        </div>
                                        <?php
                                        $i++;
                                    endforeach;
                                    ?>
                                    <!--<div class="chat-user">
                                         <span class="chat-user-img"> <img class="chat-avatar" src="img/a2.jpg" alt="" >  <span class="badge badge-primary user-offline"></span> </span>
                                        <div class="chat-user-name">
                                            <a href="#">Monica Smith</a>
                                        </div>
                                    </div>-->
                                </div>
                            </div>
                           
                        </div>



                        <div class="col-md-9 row-space-left no-padding" id="chatarea">
                            <div id="list">
                            <div class = "currentusername ibox-title"><i class="fa fa-comment-o" aria-hidden="true"></i><?= $topgroupname ?></div>
                            <div class="chat-discussion scroll_content2 chat-room chatuserdiv" id ="scroll">
                                <input type="hidden" id="message_id_chat" name="chat_messgae_id" value="<?= $lastmsgid; ?>" >
                                <?php
                                //echo '<pre>';print_r($Messages);
                                $count = count($Messages);
                                if ($count > 0) {
                                    foreach ($Messages as $message):
                                        ?>
                                        <div class="chat-message left">
                                         <div class="message">
                                             <canvas width="80" height="80" data-jdenticon-value="<?= $message['senderName']?>"></canvas>
                                       
                                            <a class="message-author" href="#"><?= $message['senderName']?></a>
                                <span class="message-date"><?=date("m/d/Y" , strtotime($message['created_on']));?></span>
                                </div>
                                        
                                        <div class="message-content-right">
                                            <span class="message-content">
                                <?=$message['message']?>
                                            </span>
                                         </div>
                                        
                                    </div>
                                        <?php
                                    endforeach;
                                } else {
                                    ?>
                                    <div class="message nomsg">
                                        No Conversation
                                    </div>
                                <?php } ?>
                            </div>
                            </div>
                            
                        </div>


                    </div>

                </div>
            </div>
        </div>

    </div>


</div>


<script>

        function lotTableContainerCount(){
            setTimeout(function(){
                var count = 0;
                var counts = 0;
                var maxx = 0;
    
                var yesComposeLot = 0
                var wafer_counter_value = $('#wafer_count_value').val();
                var lot_turn_value = $('#lot_turn_value').val();
                $('.lotTableContainer1').find('tr').each(function() {
                    var count = 0;
                    var tool_name = $(this).find('.tool_name').text();
                    var process_duration_wafer = $(this).find('.process_duration_wafer').val();
                    if(tool_name == 'TR3400'){
                        var tool_cost = $(this).find('.tool-cost').val();
                        if(tool_cost == 0){
                            $(this).find('.tool-cost').val('1');
                        }
                        yesComposeLot = 1
                        $(this).find('.slotCheckbox').each(function() {
                            if ($(this).is(':checked')) {
                                count++ 
                            }
                        })
                        if(count > maxx){
                            maxx = count; 
                        }
                    }
                    



                })
                count = maxx;
                if(count == 0){
                    $('.lotTableContainer1').find('tr').each(function() {
                        var text= $(this).find('.showDependentClass').text();
                        if(text === 'ComposeLot'){
                            yesComposeLot = 1
                            //var tr_parent  = $(this).parents('tr')
                            $(this).find('.slotCheckbox').each(function() {
                                if($(this).is(":checked")){
                                    count++
                                }
                            })
                        }
                    })
                }
           
    
                var wafer_counter_value_count = parseInt(count) * parseInt(wafer_counter_value)
                $('.wafer_counter_value').text(wafer_counter_value_count)
                var wafer_coute = wafer_counter_value_count / lot_turn_value
                $('.wafer_counter').text(wafer_coute.toFixed(3))
                
                if(yesComposeLot == 0){
                    var tr_parent  = $('.enable_disable').parents('tr')
                    tr_parent.find('.slotEnableDisable').each(function() {
                        if($(this).is(":checked")){
                            counts++
                        }
                    })
                    var dwafer_counter_value_count = parseInt(counts) * parseInt(wafer_counter_value)
                     $('.wafer_counter_value').text(dwafer_counter_value_count)
                }
            }, 1000);
        }
    
        function lot_and_wafer_cost(){

            $('.lotTableContainer1').find('tr').each(function() {
                var imec_count = 0;
                var process_duration_wafer = $(this).find('.process_duration_wafer').val()
                $(this).find('.slotCheckbox').each(function() {
                    if ($(this).is(':checked')) {
                        imec_count++ 
                    }
                })
                var lotturn_value =  imec_count * process_duration_wafer
                $(this).find('.tool_euv_time').val(lotturn_value.toFixed(3))
                
            })
        }


        function lotTableeuvtime(){

            var tatol_tr = 0
            var l_t_value = 0;
            var toolcostn = 1;
            var toolcost = 1;
            var lot_turn_value = $('#lot_turn_value').val()
            var euv_time = $('#euv_time').val()
            $('.lotTable').find('tr').each(function() {
              
                var tr_euv_checkbox = tr_lt_checkbox = 0;
                $(this).find('.slotCheckbox').each(function() {
                    if ($(this).is(':checked')) {
                            tr_euv_checkbox++; 
                    }
                })
                var tool_name = $(this).find('.tool_name').text();
                var tool_euv_time = $(this).find('.tool_euv_time').text();
                var tool_cost = $(this).find('.tool-cost').val();
                var rec_site_id = $(this).find('.rec_site_id').val();
                //  if(rec_site_id == '3'){
                    
                    if(tool_name == 'TR3400'){
                       // alert(tool_name)                       
                        if(tool_cost == 0){
                            $(this).find('.tool-cost').val('1');
                        }                    
                        $(this).find('.slotCheckbox').each(function() {
                            if ($(this).is(':checked')) {
                                    tr_lt_checkbox++; 
                            }
                        })
    
                        var euv_time = $('#euv_time').val();
                        var toolcost = parseFloat(tool_euv_time) * parseInt(euv_time);
                            let regexPattern = /^-?[0-9]+$/;
                            let result = regexPattern.test(toolcost);
                            if(result){
                                toolcost = toolcost
                            }else{
                                toolcost = toolcost.toFixed(2)
                            }
                        $(this).find('.tool-cost-total').text(toolcost);

                        var imec_euv_time = $(this).find('.tool_euv_time').val()
                        var process_duration_wafer = $(this).find('.process_duration_wafer').val()
                        if(tool_euv_time){
                           // alert(euv_time)
                            tatol_tr += parseFloat(tool_euv_time) * parseInt(euv_time)
                            var imec_Text = parseFloat(tatol_tr.toFixed(2)) /  parseInt(euv_time);
                            $('.euvtime_total_div').html('Euv Time(<span>'+ imec_Text +'</span>): €<span class="euvtime_total"> '+tatol_tr.toFixed(2)+'</span>')
                        }

                    }else{
                        if(tool_cost !== ''){ 
                            var toolcost = parseFloat(tool_cost) * parseInt(lot_turn_value)
                            let regexPattern = /^-?[0-9]+$/;
                            let result = regexPattern.test(toolcost);
                            if(result){
                                toolcost = toolcost
                            }else{
                                toolcost = toolcost.toFixed(2)
                            }
                            $(this).find('.tool-cost-total').text(toolcost);
                        }
                    }
               // }    

                $(this).find('.tool-cost').each(function(){
                    if($(this).val() !== 0 && $(this).val() !== '') {
                        toolcostn += parseInt($(this).val()) 
                        $('.totalcost_wf').text(toolcostn)
                        //$('#site3').text(parseInt(toolcostn) * parseInt(lot_turn_value))
                    }

                })
                setTimeout(function(){
                    wafer_cost_lt = parseInt(($('.wafer_counter_value').text()) ? $('.wafer_counter_value').text() : 0) + parseInt(($('.euvtime_total').text()) ? $('.euvtime_total').text() : 0) +  parseInt(($('#site3').text()) ? $('#site3').text() : 0);  
                    $('.imec_total').html('IMEC Total: €<span>'+ wafer_cost_lt +'</span>');
                }, 1500); 
                
                

            });
        }

        var siteid = $('#site_id').val();
        var imec_id = $('#imec_id').val();
        var res_imec = imec_id.split(",");
        $.each(res_imec, function( index, value ) {
            if(value == siteid){ 
                $('#slotEnableDisable_1').prop('disabled', true);
                $('#slotEnableDisable_25').prop('disabled', true);
                $('.th_imec').show()
                $('.th_not_imec').hide()
                $(document).ready(function (){
                    setTimeout(function(){
                        lot_and_wafer_cost()
                        lotTableContainerCount()
                        lotTableeuvtime()
                      }, 500);    
                })
            }else{
                $('.th_imec').hide()
                $('.th_not_imec').show()
            }
        })

$(document).on('click', '.chatlist', listing);
    function listing() {
        //alert('search');
        $('.chatstatus').removeClass('active');
        $(this).parents().parents().addClass('active');
        var group_id = $(this).attr("data-attr");
        var fromdate = $(this).attr("from");
        var todate = $(this).attr("to");
        var group_name = $(this).attr("data-name");
        var order_id = <?php echo $order['id']; ?>;
       
        $("#group_id").val(group_id);
        var mid = "";
        var mid = $("#message_id_chat").val();
        if (group_id != "") {
            $.ajax({
                type: "POST",
                data: {id: group_id, order_id: order_id, mid: mid, repeat: 'norepeat',fromdate: fromdate,todate: todate},
                url: base_url + 'admin/orders/sortmessagelisting/' + group_id,
                success: function (data) {
                    $("#list").html(data);
                    $(".currentusername").html('<i class="fa fa-comment-o" aria-hidden="true"></i>' + group_name);
                    $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
                }
            });
            getgroupmembers(group_id);
            $('#groupedit').show();
            $('#groupedit').attr('data-target-id',group_id);
           
        }
    }
</script>