<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
use Cake\Core\Configure;
use Cake\I18n\Time;
$originalDate = $order['desired_date'];
if ($originalDate != "") {
    $newDate = date('m/d/Y', strtotime($originalDate));
} else {
    $newDate = "";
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
    .showview{display:none}
</style>

<div class="wrapper">


<div class="row">
    <div class="col-lg-6 col-sm-12 ui-sortable">
    
        <div class="view-top-left">
<div class="row">
    <div class="col-lg-6 col-md-12">
<div class="form-group">
        <div class="col-md-12"> <h5 class="order-detail-mrgn"><?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_CHECK_ORDER_STATUS', $langarray) ?></h5></div>

        <div class="col-md-12 my-pending-order">

                <?php 
                
                if($order['order_chargeable'] == 1){
                    $opt = $status;
                }
                else
                {
                     $opt = $noncharge_status;
                }
                $nextstatus = $this->Custom->get_next($opt, $order['status']); 
                if ($user_main_role_id != 3){?>
                    <span class="label statusorderlabel <?php echo $orderclass; ?><?php 
                    if ($user_main_role_id != 3 && $checkpermission == 0) { echo ' chkstatusval'; } 
                    if($checkpermission == 1) { echo " statuspermit"; } ?> ">
                        <i class="fa fa-check"></i> &nbsp; <?= h($this->Custom->modify($order['status'])) ?></span>
                    <?php   
                            echo $this->Form->control('status', ['required' => false, 'options' => $opt, 'class' => 'form-control order_status statusvalchk none', 'value' => $order['status'], 'label' => false, 'id' => 'processing_status']); ?>   <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $order['id'], 'label' => false, 'id' => 'processingorder_id']); ?>        

                <?php }else{ ?>
                    <span class="label statusorderlabel <?php echo $orderclass; ?><?php 
                    if (in_array($order['status'], $internal_registrant_status) && $order_history_revision <= 2 && $checkpermission == 0) { echo ' chkstatusval'; } 
                    if($checkpermission == 1) { echo " statuspermit"; } ?> ">
                        <i class="fa fa-check"></i> &nbsp; <?= h($this->Custom->modify($order['status'])) ?></span>
                    
                        <?php echo $this->Form->control('status', ['required' => false, 'options' => $cancellation_status, 'class' => 'form-control order_status statusvalchk none', 'value' => $order['status'], 'label' => false, 'id' => 'processing_status']); ?>   <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $order['id'], 'label' => false, 'id' => 'processingorder_id']);
                
                    }?>
            </div>
        </div>
        </div>
           <div class="col-lg-6 col-md-12">
  <div class="form-group">
        

    
        
        <div class="col-md-12"> <h5 class="order-detail-mrgn"><?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray) ?></h5></div>

        <div class="col-md-12 my-pending-order">
                 <?php //echo $this->Form->control('engineer_in_charge', ['readonly' => 'readonly', 'required' => false, 'class' => 'form-control', 'value' => $enginner_name, 'label' => false]); ?> 
<!--                     <span class="label statusorderlabel <?php echo $orderclass; ?><?php if ($user_main_role_id != 3 && $checkpermission == 0) { echo ' chkengineerincharge'; } if($checkpermission == 1) { echo " statuspermit"; } ?> "><i class="fa fa-check"></i> &nbsp; <?= h($this->Custom->modify($enginner_name)) ?></span>-->
<span class="label statusorderlabel <?php echo $orderclass; ?><?php if ($user_main_role_id != 3 && $checkpermission == 0) { echo ' chkengineerincharge'; } if($user_main_role_id != 3 && $checkpermission == 1) { echo " chkengineerincharge"; } ?> "><i class="fa fa-check"></i> &nbsp; <?= h($this->Custom->modify($enginner_name)) ?></span>
                <div class="col-lg-12"><?php echo $this->Form->control('engineer_in_charge', ['options' => $engineer_in_charge, 'default' => $enginner_id, 'class' => 'form-control engineerinchargechk', 'label' => false, 'empty' => 'Please Select']); ?></div>


            </div>
        </div>
     </div></div></div>
   </div>
   
   
   <div class="col-lg-6 col-sm-12">


   <div class="view-top-right-group view-top-bottom">   <!--div class="btn-group"-->
            <?php
            if ($user_main_role_id != 3) {
                ?>
                <?= $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_REQUIRED_DOCUMENT', $langarray), array(), array('id' => 'orderdoc', 'class' => 'btn btn-default btn-md')) ?> 
               
            <?php if (array_key_exists($order['status'], $mta_stat) && ($waferprovidedval != "Customer")) { if (file_exists($mta)) { 
               
               echo $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_VIEW_MTA', $langarray),'/img/uploads/pdf/mta'.$order['id'].'.pdf', array('class'=>'btn btn-default btn-md no-mrgn','target' => '_blank')); ?>
                 <?= $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_MTA', $langarray), array(), array('id' => 'mtanotes', 'class' => 'btn btn-default btn-md','data-attr' => 'regenerate')) ?> 
                
            <?php } else { ?>
           
                <?= $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_GENERATE_MTA', $langarray), array(), array('id' => 'mtanotes', 'class' => 'btn btn-default btn-md generate_mta')) ?>

            <?php }  }?>
            <?php if (array_key_exists($order['status'], $classification_stat)) { if (file_exists($classification)) {  
               $reg = 1;
                echo $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_VIEW_CLASSIFICATION', $langarray),'/img/uploads/classification/classification_'.$order['id'].'.xls', array('class'=>'btn btn-default btn-md no-mrgn')); ?>
          <!--   <?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_CLASSIFICATION', $langarray)), ['action' => 'downloadClassification', $order['id'],1], array('class' => 'btn btn-default btn-md no-mrgn','escape'=>false,'confirm' => __('Are you sure you want to regenrate'))) ?> -->
            <!--?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_CLASSIFICATION', $langarray)),  ['action' => 'downloadClassification', $order['id'],1], array('class' => 'btn btn-default btn-md no-mrgn','data-attr' => 'regenrate_classified','data-id'=>$order['id'],'id' => 'classified_imgss','escape'=>false,'confirm' => __('Are you sure you want to regenrate'))) ?-->
            <?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_CLASSIFICATION', $langarray)),  ['action' => ''], array('class' => 'btn btn-default btn-md no-mrgn submit_classified_question','reg' => '1','data-attr' => 'regenrate_classified','data-id'=>$order['id'],'id' => 'classified_imgss','escape'=>false)) ?>
                <?php } else { ?>
          <!--   <?= $this->Html->link(__('Classification Sheet'), ['action' => 'downloadClassification', $order['id']], array('class' => 'btn btn-default btn-md no-mrgn classification_sheet')) ?> -->
           <!--?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_CLASSIFICATION_SHEET', $langarray)), ['action' => 'downloadClassification', $order['id']], array('class' => 'btn btn-default btn-md no-mrgn classification_sheet submit_classified','id' => 'classified_imgss','data-id'=>$order['id'])) ?-->
          <?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_CLASSIFICATION_SHEET', $langarray)), ['action' => ''], array('class' => 'btn btn-default btn-md no-mrgn classification_sheet submit_classified_question','id' => 'classified_imgss','data-id'=>$order['id'])) ?>
            <?php }  } ?>
            
            
           <?php  if (array_key_exists($order['status'], $shipping_stat)) { if (file_exists($shipping)) { 
                  echo $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_VIEW_SHIPPING', $langarray),'/img/uploads/shipping/shipping_'.$order['id'].'.xls', array('class'=>'btn btn-default btn-md no-mrgn')); ?>
  <?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_SHIPPING', $langarray)), ['action' => 'downloadExcel', $order['id'],1],array('class' => 'btn btn-default btn-md no-mrgn','escape'=>false,'confirm' => __('Are you sure you want to regenrate'))) ?>
   
            <?php } else { ?>
             <?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_SHIPPING', $langarray)), ['action' => 'downloadExcel', $order['id']], array('class' => 'btn btn-default btn-md no-mrgn shippin_form_download')) ?>
            <?php } ?>
            <?php } 
            $count =  count($order_views);
                            if(!empty($count > 0 )){
            ?>
            
            <?= $this->Html->link(__('Order Views'), ['action' => 'views', $order['id']], array('class' => 'btn btn-default btn-md no-mrgn')) ?>
                            <?php }}?> 
          
            <!--?= $this->Html->link($this->Custom->getLangSettings('COMMON_EDIT', $langarray), array('controller' => 'orders', 'action' => 'edit', $order['id']), array('class' => 'btn btn-default btn-md no-mrgn editview','order_id' => $order['id'])) ?-->                             
            <?= $this->Html->link('View', array('controller' => 'orders', 'action' => 'view', $order['id']), array('class' => 'btn btn-default btn-md no-mrgn showview','order_id' => $order['id'])) ?>                             
           
           <!--a class ="btn btn-default btn-sm print_order" href="javascript:void(0)">Print</a-->
              <?= $this->Html->link('Print', array('controller' => 'orders', 'action' => 'downloadSample', $order['id']), array('class' => 'btn btn-default btn-sm')) ?>  
           <?php if($nextstatus != '' &&  $user_main_role_id != 3){ ?>
                 <!--a class ="btn btn-default btn-sm next_status" data-attr="<?php echo $checkpermission; ?>" href="javascript:void(0)">Next</a-->
           <?php } ?>
        <!--/div-->

</div>   
</div>
</div>
</div>


<div class="wrapper-content-inner  animated padding-bottom " id="printcontent">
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
                    <div class="form-group">
                         <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDER_USERS', $langarray) ?></span></h5>
                        <input name="stakeholder_users" readonly="readonly" class="form-control" type="text" value ="<?php echo $stakeholders; ?>">
                    </div>
                </div>
            </div>
            
            <div class="ibox">
                <div class="ibox-title ui-sortable-handle">
                    <h5><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DOCUMENT', $langarray) ?></h5>
                </div>
                <div class="ibox-content">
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
            </div>



        </div>
        
       
        
        <div class="col-lg-3 ui-sortable">
        
            
            <div class="ibox">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_ORDER_NO', $langarray) ?>: <?php echo $order['request_id']; ?></h5>
                </div>
                <div class="ibox-content line-height">

                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT', $langarray) ?> : </span><?php echo $order['project']; ?> </h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM', $langarray) ?> : </span><?php echo $order['program']; ?> </h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_ACCESS_LEVEL', $langarray) ?> : </span><?php echo $orderaccesslevel; ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $langarray) ?> : </span><?php echo $order['confidential_level']; ?></h5>
                    <!--h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK', $langarray) ?> : </span><?php echo $order['coat_check']; ?></h5-->
                    <!--h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_EXTERNAL_PRIORITY', $langarray) ?> : </span><?php echo $externalpriority; ?></h5-->
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY', $langarray) ?> : </span><?php echo $internalpriority; ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_CREATED_DATE', $langarray) ?> : </span><?php echo date('m/d/Y', strtotime($order['created'])); ?></h5>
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
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $langarray) ?> : </span><?php echo $wafertypeval; ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROVIDED_BY', $langarray) ?> : </span><?php echo $waferprovidedval; ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROCESSING_COST', $langarray) ?> : </span><?php if($order['order_chargeable'] == 0){ echo "Non Chargeable"; } else { if($order['wafer_processing_cost'] == NULL){echo '--';}else{echo '$'.$order['wafer_processing_cost'];} } ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROCESSING_TIME', $langarray) ?> : </span><?php if($order['processing_complete_date'] == NULL){echo '--';}else{ echo date('m/d/Y', strtotime($order['processing_complete_date']));} ?></h5>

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
                    <!--h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_PROFIT_ASSET', $langarray) ?>  : </span><?php
                            ($order['profit_asset_flag'] == 0) ? $profileval = 'NO' : $profileval = 'YES';
                            echo $profileval;
                            ?></h5-->
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $langarray) ?> :</span><?php
                            ($order['expidite_flag'] == 0) ? $expiditeval = 'NO' : $expiditeval = 'YES';
                            echo $expiditeval;
                            ?> </h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_IS_CHARGEABLE', $langarray) ?>: </span><?php
                            ($order['order_chargeable'] == 0) ? $order_chargeable = 'NO' : $order_chargeable = 'YES';
                            echo $order_chargeable;
                            ?></h5>
                            <?php 
                            if(strtotime(date('m/d/y')) > strtotime($order['desired_date']) && $order['status'] != 'shipped'){?>
                                <h5><span>Order Delivery  : </span>Late</h5>
                            <?php }
                            
                            if(!empty($documents)){
                                $html = '';
                                foreach($documents as $document){
                                    if($document['name'] == 'Pending PO'){
                                        if($document['status'] == "pending"){
                                            $poFlag = "PO Not Recived";
                                        }else{
                                            $poFlag = "PO Recived";
                                        }
                                        $html = '<h5><span>PO  : </span>'.$poFlag.'</h5>';
                                    }
                                }
                                echo $html;
                            }
                            ?>
                </div>
            </div>
            
            
            <div class="col-md-12 no-padding">
            <div class="ibox">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DELIVERY_INFORMATION', $langarray) ?></h5>
                </div>
                <div class="ibox-content  line-height">



                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $langarray) ?> : </span><?php echo $newDate; ?></h5>
<?php if($order->wafer_provided_by == 0) { ?>
 <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM', $langarray) ?> </span><?php echo $order->coming_from; ?></h5>
<?php } ?>
 <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_SHIPPING_TO', $langarray) ?> </span><?php echo $order->shipping_to; ?></h5>

                </div>
            </div>
            </div>
            </div>
    </div>
    <div class="row">
            
            <div class="col-lg-6 ui-sortable">
                <?php if ($user_main_role_id != 3) { ?>
                    <!--div class="ibox">
                        <div class="ibox-title">
                            <h5><h5><?= $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID', $langarray) ?></h5> </h5>
                        </div>
                        <div class="ibox-content line-height">
                            <div class="col-lg-12">
                                <div class="params_val-main stakes"><input type="text" name="lotid[]" id="enterlotid" placeholder="Please Enter a lot id" class="stakeemail stakeholders">
                                    <div class="paramsnewadd">
                                        <i class="fa fa-plus extraparams" aria-hidden="true" title="Add New LotId"></i>
                                    </div>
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
                                            <input type="email" readonly name="lotid[]" placeholder="Please Enter a lot id" value="<?php echo $assignlots[$start]; ?>">
                                            <?php echo $this->Form->control('status', ['options' => $lotid_stat, 'default' => $lotid_status,'class' => 'form-control lotidstatus','data-attr' => $start, 'label' => false]); ?> 
                                            <i class="fa fa-times minusrow" data-attr="<?php echo $assignlots[$start]; ?>" aria-hidden="true" title="Remove Assigned LotId"></i>
                                        </div>
                                        <?php } } ?>
                                    </div>
                                </div> 
                            </div>
                        </div>
                     </div-->
                <?php } ?>
            </div>
        <?php if(!empty($order_history) && count($order_history) > 1){ ?>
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
      </tr>
    </thead>
    <tbody>
                            <?php
                            $i = count($order_history);
                            $order_history_list1 = $order_history;
                            $j = $i-1;
                            $i = $i;
                            foreach($order_history as $k => $orderhistory){
                                if($k != 0){
                                $n = $k-1;
                                $data = '';
                                
                                $date = ($order_history_list1[$n]['created'])? $order_history_list1[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss') : ' ';
                                $data = ($order_history_list1[$n]['modified_by'])? $allUsers[$order_history_list1[$n]['modified_by']]: '------------------';
                                
                                $time = '';
                                if($date != ''){
                                    $datetime = new DateTime($date);
                                    $date = $datetime->format('m-d-Y');
                                    $time = $datetime->format('h:i:s A');
                                }else{
                                    $date = '-------';
                                    $time = '-------';
                                }
                                ?>
                            
                            
         
      <tr>
        <td><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?= $date ?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?= $time ?></td>
        <td><?= $data ?></td>
        <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$orderhistory['order_id'],$orderhistory['id']], ['escape' => false]) ?></td>
      </tr>
    
                            
                            
                            
                                <!--h5><span><?= $data ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$orderhistory['order_id'],$orderhistory['id']], ['escape' => false]) ?></h5-->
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






    <div class="row">
        <span class="orderstatusconfir" style="display:none"><?= $confirmation?></span>
       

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
                        if ($user_main_role_id != 3) {
                            ?>
                            <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#split1" ><?= $this->Custom->getLangSettings('ORDER_VIEW_SPLITS_TEXT', $langarray) ?></button>&nbsp;
                            <!--<button type="button" class="btn btn-info btn-md" data-toggle="modal" data-target="#splitLot1" >View Split Lot Wise</button>&nbsp;-->
                        <?php } ?>
                    </div>
                </div>
                <div class="ibox-content">


                    <?= $this->element('view_lot_html') ?>

                </div>




                <!--div class="ibox-content">

                            <<button class="btn btn-primary pull-right"><i class="fa fa fa-shopping-cart"></i> Checkout</button>
                            <button class="btn btn-white"><i class="fa fa-arrow-left"></i> Continue shopping</button>>

                </div-->
            </div>

                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <h5><?= $this->Custom->getLangSettings('DOCUMENT_LISTING_TITLE', $langarray) ?></h5>
                            </div>
                            <div class="ibox-content">
                                <?php if (count($documents) > 0) { ?>
                                    <table class="footable table table-striped table-bordered table-hover" data-page-size="8" data-filter=#filter>
                                        <thead>
                                            <tr>
                                                <th scope="col" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_SR_NO', $langarray) ?></th>
                                                <th scope="col"><?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_DOCUMENT_NAME', $langarray) ?></th>
                                                <th scope="col"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_UPLOAD', $langarray) ?></th>

                                                <th scope="col" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_STATUS', $langarray) ?></th>
                                                <th scope="col" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('COMMON_ACTIONS', $langarray) ?><?= $this->Custom->getLangSettings('COMMON_ACTIONS', $textlangarray) ?></th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $doc = 1;
                                            foreach ($documents as $document) {
                                                ?>
                                                <tr>
                                                    <td><?= $doc; ?></td>
                                                    <td><?= $document['name']; ?></td>
                                                    <td><?php
                                                        if (!empty($document['uploaded_document'])) {
                                                            echo $this->Html->link('<i class="fa fa-download">' . h($document['uploaded_document']) . '</i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $document['uploaded_document'])], ['escape' => false, 'title' => 'Download']);
                                                        }
                                                        ?></td>
                                                    <td><?= $this->Custom->modify($document['status']); ?></td>
                                                    <td class="actions">
                                                        <?php
                                                        $userrole = Configure::read('user_role_'.$user_main_role_id);
                                                        if((in_array($document['name'],$userrole)) || (($user['id'] == $order->created_by) && ($document['name'] == 'Pending PO')))
                                                        {
                                                          echo $this->Html->link(__('Upload Document'), ['action' => ''], ['class' => 'uploaddocs', 'data-id' => $document['id']], ['escape' => false]);
                                                          if(($document['name'] == 'Pending PO') && (($document['status'] == 'received')) && ($user_main_role_id != 3))
                                                          {
                                                            
                                                            echo $this->Html->link(__('/ Change Document Status'), ['action' => ''], ['class' => 'approvedocs', 'data-id' => $document['id']], ['escape' => false]);  
                                                          }
                                                        }
                                                        else if(($document['name'] == 'Pending PO') && (($document['status'] == 'received')) && (in_array($user_main_role_id,array(1,2,5))))
                                                        {
                                                            
                                                            echo $this->Html->link(__('Change Document Status'), ['action' => ''], ['class' => 'approvedocs', 'data-id' => $document['id']], ['escape' => false]);  
                                                        }
                                                        else
                                                        {
                                                            echo "-------";
                                                        }?>
                                                    </td>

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




</div>


  <!--
<div class="row wrapper border-bottom white-bg page-heading">
  <div class="col-lg-10">
        <h2><?php /*?><?= $this->Custom->getLangSettings('MESSAGE_VIEW_TITLE', $langarray) ?><?php */?></h2>
    </div>
    <div class="col-lg-2">

    </div>
</div>-->

<?php /*
<div class="wrapper-content-inner animated fadeInRight  padding-top">

    <div class="row">
        <div class="col-lg-12">

            <div class="ibox chat-view">


                <div class="ibox-content">
                    <div class="row border-bottom-chat">

                        <div class="col-md-3 row-space-right no-padd">

                            <div class="form-group chat-search ibox-title">
                                <div class="inner-addon left-addon">
                                    <i class="fa fa-search"></i>
                                    <input type="text" class="form-control" placeholder="Search"  id = "searchuser"/>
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
                                                ?>" data-attr="<?= $group['id'] ?>" >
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
                            
                            
                            <div class="col-md-12 text-left button-border">
                                            <div class="project-people chat-user-add">
                                                <div class="update_member_div">
                                                    

                                                </div>
                                                <div class="chat-group-button col-lg-5">
                                              <a href=""><button id = "groupadd" type="button" class="btn btn-primary group-chat">
                                                                             <i class="fa fa-users"></i> 
                                                     <?= $this->Custom->getLangSettings('MESSAGE_TITLE_FOLLOWERS', $langarray) ?></button></a>
                                                </div>
                                                
                                            <div class="chat-group-button col-lg-4">
                                             <a data-target-id="" class="group_edit none" id = "groupedit" data-toggle="modal" title="Edit Group" data-target="#edit_group" href="#"><button type="button" class="btn btn-info group-chat"><i class="fa fa-pencil"></i>Edit Group</button></a>
                                             </div>
                                             
                                             <div class="chat-group-button col-lg-3">
                                            <a data-target-id="" class="group_edit none" id = "groupedit" data-toggle="modal" title="Edit Group" data-target="#edit_group" href="#"><button class="btn btn-warning" type="submit">Edit</button></a> 
                                            </div>
                                            
                                            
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
                         <div class="chatmain"> <div class="chatmain-text"> 
                              <?php echo $this->Form->textarea('message', ['class' => 'summernote', 'id' => 'msgtxt', 'placeholder' => $this->Custom->getLangSettings('MESSAGE_ENTER_MSG_TEXT', $langarray)]); ?>
                          </div> 
                          
                           <div class="chatmain-btn">
                                        <?php echo $this->Form->control('sender_id', ['required' => false, 'type' => 'hidden', 'value' => $sender_id, 'label' => false, 'id' => 'sender_id']); ?>   
                                        <?php echo $this->Form->control('group_id', ['required' => false, 'type' => 'hidden', 'value' => $group_id, 'label' => false, 'id' => 'group_id']); ?> 
                                        <?php echo $this->Form->control('msgorderid', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'msgorderidval']); ?>   
                                        <?php echo $this->Form->button('<i class="fa fa-paper-plane send-button-chat" aria-hidden="true"></i><span>Send</span>', ['class' => 'btn btn-primary send-btn chat', 'id' => 'send']); ?>
                                    </div>
                         </div>
                         
                         
                         
                         
                          
                          
                          
                          
        
                                    
                                     
                        </div>


                    </div>

                </div>
            </div>
        </div>

    </div>


</div>
 * 
 */
?>
<!-- messages end ---->




<div id="mtanote" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">


        <div class="modal-content">
      
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'generate-mta'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderstatusform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">MTA Notes / Special Instructions</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label">Note</label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('mta_note', ['required' => true,'type' => 'text','class' => 'form-control mta_note_text', 'label' => false]); ?>
                    </div>
                </div>
                 <?php echo $this->Form->control('regenrate', ['required' => false, 'type' => 'hidden', 'value' => 0, 'label' => false, 'id' => 'regenrate']); ?>
                <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
            </div>
            <div class="modal-footer">
         
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary submit_mta_note', 'id' => 'submit']); ?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>


<div id="classified_image" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">


        <div class="modal-content">
      
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'download-classification'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'type' => 'post', 'id' => 'classified_sheet_form']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Classification Sheet / Upload image</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label">Upload Image</label>
                    <div class="col-lg-6 show_image" style="text-align: left">
                        <img id="blah" src="" alt="your image" style="display:none; padding: 5px;" width="150" height="100" />
                        <?php echo $this->Form->control('Upload image', ['required' => true,'type' => 'file','class' => 'form-control mta_classification_upload', 'label' => false, "id" => "mta_classification_upload", 'onchange' => "readURL(this);"]); ?>
                        <label id="image_type_error" class="error" style="display:none;"></label>
                        <div></div>
                        <span><b><small>Note: Picture size must be less than 500 Kb</small></b></span>
                    </div>
                </div>
                 <?php echo $this->Form->control('regenrate', ['required' => false, 'type' => 'hidden', 'value' => 0, 'label' => false, 'id' => 'regenrate_classified']); ?>
                <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
            </div>
            <div class="modal-footer">
         
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary submit_classified', 'id' => 'submit']); ?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>


<div id="orderdocument" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">


        <div class="modal-content">
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'uploaddocument'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderstatusform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Document Title</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label">Document Title</label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('doc_name', ['class' => 'form-control', 'label' => false]); ?>
                    </div>
                </div>

                <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
            </div>
            <div class="modal-footer">

                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary', 'id' => 'submit']); ?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>

<div id="upload_doc" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">


        <div class="modal-content">
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'docsupdate'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderstatusform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Upload Document</h4>
            </div>
            <div class="modal-body">

                <div class="form-group">
                    <label class="col-lg-4 control-label"><?= $this->Custom->getLangSettings('ORDER_VIEW_BUTTON_UPLOAD_DOCUMENT', $langarray) ?></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('file', ['type' => 'file', 'class' => 'form-control', 'label' => false]); ?> 
                        <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
                    </div>
                </div> 
                <?php echo $this->Form->control('requiredocid', ['required' => false, 'type' => 'hidden', 'value' => '', 'label' => false, 'id' => 'requiredocid']); ?>
            </div>
            <div class="modal-footer">

                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary', 'id' => 'submit']); ?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>

<div id="approve_doc" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">


        <div class="modal-content">
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'docstatusupdate'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderstatusform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Change Status</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label"><?= $this->Custom->getLangSettings('COMMON_STATUS', $langarray) ?></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('status', ['options' => array('approved' => 'Approved', 'rejected' => 'Rejected'), 'class' => 'form-control', 'label' => false]); ?>
                    </div>
                </div> 
                <div class="form-group">
                    <label class="col-lg-4 control-label"><?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_NOTE', $langarray) ?></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->textarea('note', ['class' => 'form-control', 'label' => false]); ?>
                    </div>
                </div> 

                <?php echo $this->Form->control('approvedocid', ['required' => false, 'type' => 'hidden', 'value' => '', 'label' => false, 'id' => 'approvedocid']); ?>

                <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
            </div>
            <div class="modal-footer">

                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary', 'id' => 'submit']); ?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>


<div id="addgroup" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-md modal-width">


        <div class="modal-content">
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'addgroup'], 'class' => 'form-horizontal', 'id' => 'groupform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title"><?= $this->Custom->getLangSettings('GROUP_TITLE', $langarray) ?></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <!--label class="col-lg-2 control-label"><?= $this->Custom->getLangSettings('GROUP_NAME_TITLE', $langarray) ?></label-->
                    <div class="col-lg-12">
                        <?php //echo $this->Form->control('groupname', ['id' => 'addgroup_name','class' => 'form-control', 'label' => false]); ?>
                        <label style="display:none;" class="ermsggp_cls"></label>
                        <?php echo $this->Form->control('grouporderid', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'grouporderidval']); ?>
                        <?php echo $this->Form->control('created_by', ['required' => false, 'type' => 'hidden', 'value' => $sender_id, 'label' => false, 'id' => 'groupcreatedidval']); ?>
                    </div>
                </div> 

                <div class="form-group">
                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('GROUP_TITLE_SELECT_USERS', $langarray) ?></label>


                    <div class="col-lg-12">
                        <?php
                        if (isset($Users) && !empty($Users)) {
                            foreach ($Users as $usrkey => $usrval) {
                                $usr_member[$usrval['id']] = $usrval['first_name'] . ' ' . $usrval['last_name'];
                            }
                        }

                        echo $this->Form->select('User', @$usr_member, ['hiddenField' => false, 'multiple' => true, 'data-placeholder' => 'Choose a member...', 'class' => 'chosen-select', 'style' => 'width:350px;', 'tabindex' => '4', 'tabindex' => '3', 'id' => 'memberid', 'default' => @$userid, 'data-select2order' => true]);
                        ?>
                        <label style="display:none;" class="ermsg_cls"></label>
                    </div>
                </div> 
            </div>

           
        <div class="modal-footer">
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_ADD', $langarray), ['class' => 'btn btn-primary send-btn addchk', 'id' => 'submit']); ?>
        </div>
           
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>
<?php $print_order_path = $site_url . "img/uploads/print_order/order" . $order['id'] . ".pdf";?>


<!--edit-->


<div class="modal inmodal fade edit-dog-app-waiver in" id="edit_group" tabindex="-1" role="dialog" aria-hidden="true">

</div> 






<?= $this->Html->script('jquery.js') ?>
<script>
    $(document).ready(function () {
//        $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
//        // Add slimscroll to element
//        $('.scroll_content').slimscroll({
//            height: '486px'
//        });
//        $('.scroll_content2').slimscroll({
//            height: '580px'
//        });
//        $('.tagsinput').tagsinput({
//            tagClass: 'label label-primary'
//        });
//        //$('#scroll').scrollTop($('#scroll')[0].scrollHeight);
    });
</script>
<script>
    var html = '';
    $(document).on('click','.editview',function(e){
        e.preventDefault();
        var $this = $(this);
        var order_id = $this.attr('order_id');
        //alert(order_id);
        //return false;
        $.ajax({                    
            url: base_url + "/admin/orders/edit-view/" + order_id,         
            data: '',
            //dataType:'text',
            success: function(data) {
                $("body").toggleClass("mini-navbar");
                html = $(document).find('#printcontent').html();
                $(document).find('#printcontent').html(' ');
                $('#printcontent').html(data);
                updateOrderCost();
                //$(document).find('.waferInputBox').replaceWith('.waferInputBoxx');
                $('.waferInputBox').removeClass('waferInputBox').addClass('waferInputBoxx');
                $('.addLotbtn').attr('order_id',order_id);
                //$('.addLotbtn').removeClass('addLotbtn').addClass('addLotbtnn');
                $this.hide();
                $('.showview').show();
                $('.chosen-select').chosen({width: "100%",search_contains:true});
            }
        });
    });
    
    $(document).on('click','.showview',function(e){
        e.preventDefault();
        var $this = $(this);
        $(document).find('#printcontent').html(' ');
        $("body").toggleClass("mini-navbar");
        $(document).find('#printcontent').html(html);
        $this.hide();
        $('.editview').show();
    });
    
    $(document).ready(function () {
        
        //$('.summernote').summernote();
        $('.summernote').summernote({
            dialogsInBody: true,
            placeholder: 'Enter message text',
            height: 150,
            callbacks: {
                onImageUpload: function(files, editor, welEditable) {
                
                    sendFile(files[0], editor, welEditable);
                }
            },
            toolbar: [
                ["style", ["style"]],
                ["font", ["bold", "underline", "clear"]],
                ["fontname", ["fontname"]],
                ["color", ["color"]],
                ["para", ["ul", "ol", "paragraph"]],
                ["table", ["table"]],
                ["insert", ["link", "picture"]],
                //["insert", ["link", "picture", "video"]],
                //["view", ["fullscreen", "codeview", "help"]]
                ["view", ["codeview", "help"]]
              ]
        });
        
        function sendFile(file, editor, welEditable) {            
            data = new FormData();
            data.append("file", file);
            $.ajax({
                data: data,
                type: "POST",
                url: base_url + "/admin/orders/decodeImage/",
                cache: false,
                contentType: false,
                processData: false,
                success: function(url) {
                    var image = $('<img>').attr('src', url);
                    //console.log(image[0]);
                    $('.summernote').summernote("insertNode", image[0]);
                    //editor.insertImage(welEditable, url);
                }
            });
        }
    });
</script>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
</script>
<script>
    window.confirm = function(message) {

        //console.log(message);
        //console.log(this.document.activeElement.href);
        //console.log(this.document.activeElement.outerHTML);
        var html = this.document.activeElement.outerHTML;
        var link = this.document.activeElement.href;
        var finale = false;
        var returnVal = false;

        swal({
            text: message,
            icon: 'info',
            type: 'warning',
            buttons: true,
        })
        .then(function(willChange){
            if(willChange){
                window.location.assign(link);
            }
        });
    };
    
    $(document).ready(function () {
        
        var url = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
        url = window.location.href.split('?')[0];
        var parts = url.split("/");
        var last_part = parts[parts.length-1];
        //alert(last_part);
        //alert(url);
//        var vars = [], hash;
//        for(var i = 0; i < url.length; i++)
//        {
//            
////            hash = url[i].split('=');
////            hash[1] = unescape(hash[1]);           
////            vars.push(hash[0]);             
////            vars[hash[0]] = hash[1];
//        }
//        console.log(vars);
//        var page = window.location.hash;
//        //alert(page);
//        if(url){
//            //page = '#chatarea';
//        }
        
        if(last_part == 'chatarea'){            
            setTimeout(function(){
                $('html, body').animate({
                    scrollTop: $('#chatarea').offset().top
                }, 2000);
           }, 2000);            
        }
        //alert(page);
        
        //$('#scroll').scrollTop($('#scroll')[0].scrollHeight);

        $('.statusvalchk').hide();
        $('.chkstatusval').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });


        
    
        $('.chkengineerincharge').on('click', function () {
            $(this).next().find("select").show();
            $('.engineerinchargechk').show();
            $(this).hide();
        });


        //change status
        $('.order_status').on('change', function () {
            var order_id = $(this).parents().next().val();
            //alert(order_id);
            var status = $(this).val();
            
            swal({
                text: "Are you sure to change the status?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                        data: {status: status},
                        success: function (data) {
                            //alert('Order status changed successfully!!');
                            swal({
                                text: "Order status changed successfully!",
                                icon: "success",
                                dangerMode: false,
                            }).then(function(value){
                                location.reload();
                            });

                        }
                    });
                } 
            });
        });

        $('.lotidstatus').on('change',function(){
            var status = $(this).val();
            var statposs = $(this).attr('data-attr');
            var order_id = "<?php echo $order['id'];?>";
            swal({
                text: "Are you sure to change the Lot ID status?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/changelotidstatus/" + order_id,
                        data: {statposs: statposs,status: status},
                        success: function (data) {
                            //alert('Order status changed successfully!!');
                            swal({
                                text: "Lot ID status changed successfully!",
                                icon: "success",
                                dangerMode: false,
                            }).then(function(value){
                                location.reload();
                            });

                        }
                    });
                } 
            });
        
        });
        
         $('.engineerinchargechk').on('change', function () {
            var order_id = $("#processingorder_id").val();
            var engineer_in_charge = $(this).val();
            
            swal({
                text: "Are you sure to change the engineer in charge?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/changengineerincharge/" + order_id,
                        data: {engineer_in_charge: engineer_in_charge},
                        success: function (data) {
                            //alert('Order status changed successfully!!');
                            swal({
                                text: "Engineer In Charge changed successfully!",
                                icon: "success",
                                dangerMode: false,
                            }).then(function(value){
                                location.reload();
                            });

                        }
                    });
                } 
            });
        }); 

        //required documents
        $('#orderdoc').on('click', function () {
            $("#orderdocument").modal('show');
            return false;
            //$('#orderstatusval').val(status);
            //$('#orderidval').val(order_id);
        });
        $(document).on('click', '#mtanotes',function () {
            
            var noAttr = $(this).attr('data-attr'); // undefined
            if(typeof noAttr != 'undefined') { // strict equality comparison doesn't work
                console.log('there');
                swal({
                    text: "Are you sure you want to regenrate ?",
                    icon: "info",
                    buttons: true,
                })
                .then(function(willChange){
                    if (willChange) {
                        $("#regenrate").val(1);
                        $("#mtanote").modal('show');
                    } 
                });
            }
            else
            {   
                $("#regenrate").val(0);
                $("#mtanote").modal('show');
            }
            return false;
        });

        $(document).on('click', '#classified_img',function () {

            $("#mta_classification_upload").val('');
                var src = $("#blah").hide();    
                $("#image_type_error").hide();
             $("#image_type_error").html("");
            var order_id = $(this).attr('data-id');
            var noAttr = $(this).attr('data-attr'); // undefined
            if(typeof noAttr != 'undefined') { // strict equality comparison doesn't work
                
                swal({
                    text: "Are you sure you want to regenrate",
                    icon: "info",
                    buttons: true,
                })
                .then(function(willChange){
                    if (willChange) {
                        $("#regenrate_classified").val(1);
                        //$("#classified_image").modal('show');
                        $.ajax({
                            type: "POST",
                            data: {regenrate: 1, orderidval: order_id},
                            url: base_url + 'admin/orders/download-classification/',
                            success: function (data) {
                              // location.reload();

                            }
                        });
                    } 
                });
//                if(confirm("Are you sure you want to regenrate")){              
//                
//                    $("#regenrate_classified").val(1);
//                    //$("#classified_image").modal('show');
//                    $.ajax({
//                        type: "POST",
//                        data: {regenrate: 1, orderidval: order_id},
//                        url: base_url + 'admin/orders/download-classification/',
//                        success: function (data) {
//                          // location.reload();
//
//                        }
//                    });
//
//                }

                return false;
            }
            else
            {   
                  
                      $("#regenrate_classified").val(0);                   
                    $.ajax({
                    type: "POST",
                    data: {regenrate: 0, orderidval: order_id},
                    url: base_url + 'admin/orders/download-classification/',
                    success: function (data) {
                   var anchor = ' <a href='+base_url +'img/uploads/classification/classification_'+order_id+'.xls class="btn btn-default btn-sm no-mrgn">View Classification</a>';
                    anchor += '<a href="javascript:void(0)" class="btn btn-default btn-sm no-mrgn" data-attr = "regenrate_classified" id = "classified_img">Regenerate Classification</a>';
                    $(anchor).insertAfter($(".classification_sheet"));
                    $(".classification_sheet").remove();
                        }
                       });
                   
                    
                
                 return false; 
            }
            
            
        });
        
        $('.approvedocs').on('click', function () {

            var ids = $(this).attr('data-id');
            $("#approvedocid").val(ids);
            $("#approve_doc").modal('show');
            return false;
        });
        $('.uploaddocs').on('click', function () {
            var ids = $(this).attr('data-id');
            $("#requiredocid").val(ids);
            $("#upload_doc").modal('show');
            return false;
        });
        
        
        

        //groupadd
        $('#groupadd').on('click', function () {
            $('#addgroup').modal('show');
            $('#groupform').bind('submit', function (e) {
                
                var group_name = $('#addgroup_name').val();
                //alert(group_name);return false;
                if(group_name == ''){
                    $(".ermsggp_cls").css("display", "inline-block");
                    $('.ermsggp_cls').addClass('text-danger');
                    $(".ermsggp_cls").css("color", "#cc5965");
                    $(".ermsggp_cls").css("float", "left");
                    $(".ermsggp_cls").css("font-size", "11px");
                    $(".ermsggp_cls").css("margin", "0 0 0 0");
                    $('.ermsggp_cls').html('Please add group name');
                    return false;
                }else{
                    $(".ermsggp_cls").css("display", "none");
                    $('.ermsggp_cls').html('');
                }
                //alert(group_name);return false;
        
                var numItems = $('#memberid_chosen .chosen-choices .search-choice').length;
                  //alert(numItems);return false;  
                if(numItems == '0'){//alert('uu');return false;
                    $(".ermsg_cls").css("display", "inline-block");
                    $('.ermsg_cls').addClass('text-danger');
                    $(".ermsg_cls").css("color", "#cc5965");
                    $(".ermsg_cls").css("float", "left");
                    $(".ermsg_cls").css("font-size", "11px");
                    $(".ermsg_cls").css("margin", "0 0 0 0");
                    $('.ermsg_cls').html('Please Select Members.');

                    return false;
                    }else{
                        $(".ermsg_cls").css("display", "none");
                        $('.ermsg_cls').html('');
                    }
                var button = $('.addchk');

                // Disable the submit button while evaluating if the form should be submitted
                button.prop('disabled', true);

                var valid = true;

                // Do stuff (validations, etc) here and set
                // "valid" to false if the validation fails

                if (!valid) {
                    // Prevent form from submitting if validation failed
                    e.preventDefault();

                    // Reactivate the button if the form was not submitted
                    button.prop('disabled', false);
                }
            });

            return false;
        });
        
        
    });
    
    $(document).on('click', '.chatlist', listing);
    function listing() {
        //alert('search');
        $('.chatstatus').removeClass('active');
        $(this).parents().parents().addClass('active');
        var group_id = $(this).attr("data-attr");
        var group_name = $(this).attr("data-name");
        var order_id = <?php echo $order['id']; ?>;
       
        $("#group_id").val(group_id);
        var mid = "";
        var mid = $("#message_id_chat").val();
        if (group_id != "") {
            $.ajax({
                type: "POST",
                data: {id: group_id, order_id: order_id, mid: mid, repeat: 'norepeat'},
                url: base_url + 'admin/orders/messagelisting/' + group_id,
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
    
    $(document).ready(function () {
        $('div.note-editable').empty();
        var stop = true;
        $(document).on('click', '#send', sendmessage);
            function sendmessage() {
                
                var message = $('div.note-editable').html();
                //var message = $('div.note-editable').text();
                if (message != ""){
                    $('#send').prop('disabled', true);
                }
                var sender_id = $('#sender_id').val();
                var group_id = $('#group_id').val();
                var order_id = $('#msgorderidval').val();
                var text = $('div.note-editable').text();
                var stack_holders = 1; // 1 for sent mail to stackholder else 0
                if (message != "") {
                    $.ajax({
                        type: "POST",
                        data: {message: message, sender_id: sender_id, group_id: group_id, order_id: order_id},
                        url: base_url + 'admin/orders/send/'+ stack_holders,
                        beforeSend: function () {
                            stop = false;                            
                        },
                        success: function (data) {
                            //alert('message send!!');
                            
                            var dataresult = $.parseJSON(data);
                            $("#message_id_chat").val(dataresult.mid);
                            $('.note-editable').empty();
                            $(".chatuserdiv").append(dataresult.result);
                            $(".nomsg").empty();
                            $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
                        },
                        complete: function() {
                            stop = true;
                            $('#send').prop('disabled', false);
                        }
                    });
                }
            }
    
        var reloadXML = setInterval(function () {
            var group_id = $('div.chatstatus.active').find("a").attr("data-attr");
            var group_name = '';

            if ($.type(group_id) == 'undefined') {
                group_name = 'sasa';
            } else {
                group_name = $('div.chatstatus.active').find("a").attr("data-name");

                repeatajax(group_id, group_name);
            }
        }, 30000);

//        function setCookie(key, value) {
//            var expires = new Date();
//            expires.setTime(expires.getTime() + (1 * 1 * 60 * 60 * 1000));
//            document.cookie = key + '=' + value + ';expires=' + expires.toUTCString();
//        }
//
//        function getCookie(key) {
//            var keyValue = document.cookie.match('(^|;) ?' + key + '=([^;]*)(;|$)');
//            return keyValue ? keyValue[2] : null;
//        }

        function repeatajax(group_id, group_name) {
//            console.log(stop);
            if(stop == false){
                return false;
            }
            var mid = '';
            $("#group_id").val(group_id);
            var mid = $("#message_id_chat").val();
            var order_id = <?php echo $order['id']; ?>;

            //alert(mid);
            //alert(user_id);
            if (group_id != "" && group_id != 0) {
                $("#message_id_chat").remove();
                $.ajax({
                    type: "POST",
                    data: {id: group_id, order_id: order_id, mid: mid, repeat: 'repeat'},
                    url: base_url + 'admin/orders/messagelisting1/' + group_id,
                    success: function (data) {
                        //alert(data);
                        $(".chatuserdiv").append(data);
                        $(".currentusername").html('<i class="fa fa-comment-o" aria-hidden="true"></i>' + group_name);
                        $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
                    }
                });
                getgroupmembers(group_id);
            }
        }


        function getgroupmembers(group_id) {
            $.ajax({
                type: "POST",
                data: {id: group_id},
                url: base_url + 'admin/orders/groupmembers/' + group_id,
                success: function (data) {
                    //alert(member);
                    $('.update_member_div').html(data);
                    //$('#groupedit').show();
                }
            });
            return false;
        }
    
    });
    
    
    $(document).on('keyup', '#searchuser', searchgroup);
    function searchgroup()
    {
        //alert('uu');
        var value = $(this).val();
        var order_id = $('#msgorderidval').val();

        $.ajax({
            type: "POST",
            data: {searchtext: value, order_id: order_id},
            url: base_url + 'admin/orders/searchGroup/',
            success: function (data) {
                //alert(data);
                $(".searchdata").html(data);
            }
        });

    }
    
    
    

    $('#groupedit').on("click",function (e) {
                            var id = $(this).attr('data-target-id');
                            $.ajax({
                                       type: "POST",
                                       data: {id: id},
                                       url: base_url + 'admin/orders/edit-group/'+id,
                                       success: function (data) {
                                           //alert(data);
                                           $("#edit_group").html(data);
                                           $('#edit_group').modal('show');
                                       }
                                   });





        });

    $(document).on("click",".submit_mta_note",function(){
       
        var mta_note_text = $(".mta_note_text").val();
  var reg_mta= "<?php echo $this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_MTA', $langarray);?>";
            var view_mta = "<?php echo $this->Custom->getLangSettings('ORDER_BUTTON_VIEW_MTA', $langarray);?>";
           
        if(mta_note_text != ""){
            var id = "<?php echo $order['id'];?>";
            setTimeout(function(){
             $.ajax({
                      type: "POST",
                      data: {id: id},
                      dataType: 'json',
                      url: base_url + 'admin/orders/check_mta/',
                      success: function (data) {

                        
                     if (data != "" && data.status == "success") {
                       var anchor = '<a href='+base_url +'img/uploads/pdf/mta'+data.id+'.pdf class="btn btn-default btn-sm no-mrgn" target="_blank">'+view_mta+'</a>';
            anchor += '<a href='+base_url +'admin/orders/view/'+data.id+' id="mtanotes" class="btn btn-default btn-sm" data-attr="regenerate" >'+reg_mta+'</a>'
            $(anchor).insertAfter($(".generate_mta"));
            $(".generate_mta").remove();
            // $(".view_regenerate").html(anchor);
            $("#mtanote").modal('hide');
        }
        else{
            //alert("Something went wrong. Please try again later.");
            swal({
                text: "Something went wrong. Please try again later.",
                icon: "warning",
            })
        }
                                       }
                                   });

            }, 2000); 
            
            
        }else{
            return false;
        }
    });
    $(document).on('click','.submit_classified_question',function(){
        var val = $(this).attr('data-attr');        
        if(val){
            swal({
                text: "Are you sure you want to regenrate",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $("#classificationQuestions").modal('show');
                } 
            });
//            if (confirm("Are you sure you want to regenrate")) {
//                $("#classificationQuestions").modal('show');
//            }
            return false;
        }else{
            $("#classificationQuestions").modal('show');
            return false;
        } 
        
    })
    $(document).on("click",".submit_classified",function(){         
           
    /*var image = $("#mta_classification_upload")[0].files[0];
    
   
    // return  false;
    if (image != null && typeof image != 'undefined') {
        var size = parseFloat(image.size / 1024).toFixed(2);

        var image_type = image.type.split("/");
        console.log(image_type[1]);

        if (image_type[1] !== "jpg" && image_type[1] !== "gif" && image_type[1] !== "jpeg" && image_type[1] !== "bmp" && image_type[1] !== "png") {
            
            $("#image_type_error").show();
            $("#image_type_error").html("Please upload valid image");
            return false;
        }
        else if(size > 490 ){
             $("#image_type_error").show();
            $("#image_type_error").html("Please upload valid size image");
            return false;
        }
        
         else {

            var src = $("#blah").attr('src');
            $("#image_type_error").hide();
            $("#image_type_error").html("");
             var id = "<?php echo $order['id'];?>";

            setTimeout(function(){
             $.ajax({
                      type: "POST",
                      data: {id: id},
                      dataType: 'json',
                      url: base_url + 'admin/orders/check_classification/',
                      success: function (data) {
                     if (data != "" && data.status == "success") {
                        var anchor = ' <a href='+base_url +'img/uploads/classification/classification_'+data.id+'.xls class="btn btn-default btn-sm no-mrgn">View Classification</a>';
            anchor += '<a href="javascript:void(0)" class="btn btn-default btn-sm no-mrgn" data-attr = "regenrate_classified" id = "classified_img">Regenerate Classification</a>';
            $(anchor).insertAfter($(".classification_sheet"));
            $(".classification_sheet").remove();
            $("#classified_image").modal('hide');
        }
        else{
            alert("Something went wrong. Please try again later.");
        }
                                       }
                                   });

            }, 2000); 

            
        }

    }else{
         $("#image_type_error").show();
            $("#image_type_error").html("Please upload image");
            return false;
    }*/

    
        var id = "<?php echo $order['id'];?>";
        var reg_url = base_url + 'admin/orders/download-classification/' + id + '/1';
        var reg_classification = "<?php echo $this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_CLASSIFICATION', $langarray);?>";
            var view_classification = "<?php echo $this->Custom->getLangSettings('ORDER_BUTTON_VIEW_CLASSIFICATION', $langarray);?>";
           
            setTimeout(function(){
             $.ajax({
                      type: "POST",
                      data: {id: id},
                      dataType: 'json',
                      url: base_url + 'admin/orders/check_classification/',
                      success: function (data) {
                     if (data != "" && data.status == "success") {
                            $("#classificationQuestions").modal('hide');
                            location.reload(true);
                            var anchor = ' <a href='+base_url +'img/uploads/classification/classification_'+data.id+'.xls class="btn btn-default btn-sm no-mrgn">'+view_classification+'</a>';
                            anchor += '<a href="'+reg_url+'" class="btn btn-default btn-sm no-mrgn" data-attr="regenrate_classified" data-id="'+data.id+'" id="classified_imgss" onclick="if (confirm(&quot;Are you sure you want to regenrate&quot;)) { return true; } return false;">'+reg_classification+'</a>';
                            $(anchor).insertAfter($(".classification_sheet"));
                            
                            $(".classification_sheet").remove();
                            $("#classified_image").modal('hide');
                        }
                        else{
                            //alert("Something went wrong. Please try again later.");
                            swal({
                                text: "Something went wrong. Please try again later.",
                                icon: "warning",
                            });
                        }
                                       }
                                   });

            }, 2000);     
   
       
    });


     function readURL(input) {
            var value = $(input).val();
         var Extension = value.substring(
                    value.lastIndexOf('.') + 1).toLowerCase();
             if (Extension == "jpeg" || Extension == "jpg" || Extension == "png" || Extension == "bmp" || Extension == "gif") {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $("#blah").show();
                    $('#blah').attr('src', e.target.result);
                    
                }

                reader.readAsDataURL(input.files[0]);
            }
             }
             else{
           $("#blah").hide();
          }
        }


    $(document).on("click",".shippin_form_download",function(){      
      
            var id = "<?php echo $order['id'];?>";
            var reg_shipping = "<?php echo $this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_SHIPPING', $langarray);?>";
            var view_shipping = "<?php echo $this->Custom->getLangSettings('ORDER_BUTTON_VIEW_SHIPPING', $langarray);?>";
           
             setTimeout(function(){
             $.ajax({
                      type: "POST",
                      data: {id: id},
                      dataType: 'json',
                      url: base_url + 'admin/orders/check_shipping/',
                      success: function (data) {
                     if (data != "" && data.status == "success") {
                        var anchor = ' <a href='+base_url +'img/uploads/shipping/shipping_'+data.id+'.xls class="btn btn-default btn-sm no-mrgn">'+view_shipping+'</a>';

   anchor += '<a href='+base_url +'admin/orders/download-excel/'+data.id+'/1 class="btn btn-default btn-sm no-mrgn" onclick="if (confirm(&quot;Are you sure you want to regenrate&quot;)) { return true; } return false;">'+reg_shipping+'</a>'
            // $(".view_regenerate_shipping").html(anchor); 
             $(anchor).insertAfter($(".shippin_form_download"));
            $(".shippin_form_download").remove();
        }
        else{
            swal({
                text: "Something went wrong. Please try again later.",
                icon: "warning",
            });
            //alert("Something went wrong. Please try again later.");
        }
                                       }
             });

            }, 3000);              
   
    });      
//processing
</script>
<script>
/*$(document).on("click",".print_order",function(){
    // alert(1);
    var filepath = "<?php echo $print_order_path;?>";
    var id = "<?php echo $order['id'];?>";   
         $.ajax({
                      type: "POST",
                      data: {id: id},
                      dataType: 'json',
                      url: base_url + 'admin/orders/print_order/'+id,
                      success: function (data) 
                      {
                        if (data != "" && data.status == "success") {
                          // alert(1);
                        window.open(filepath, '_blank');
                        }
                      }
             });
});*/
$(document).on("click",".next_status",function(){
           var status = "<?php echo $nextstatus;?>";  
           var order_id = "<?php echo $order['id'];?>"; 
            if($(this).attr("data-attr") == 1)
            {
                swal({
                    text: "There may be empty recipes in this order. Please review and make it correct to move forward.",
                    icon: "warning",
                });
                //alert("There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.");
                return false;
            }
            if(status == 'cancelled_order')
            {   
                swal({
                    text: "You are already on last step. Can't move further.",
                    icon: "warning",
                });
                //alert("You are already on last step. Can't move further.");
                return false;
            }
            
            swal({
                text: "Are you sure to move the next step?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                        data: {status: status},
                        success: function (data) {
                            //alert('Order status changed successfully!!');
                            swal({
                                text: "Order status changed successfully!",
                                icon: "success",
                                dangerMode: false,
                            }).then(function(value){
                                location.reload();
                            });

                        }
                    });
                } 
            });
   
});
$(document).on("click",".extraparams",function(){
           var  lotid = $("#enterlotid").val();  
           var order_id = "<?php echo $order['id'];?>"; 
            if(lotid == '')
            {
                swal({
                    text: "Please Enter a Lot ID.",
                    icon: "warning",
                });
                //alert("Please Enter a Lot Id");
                return false;
            }
            $.ajax({
                method: "POST",
                url: base_url + "admin/orders/enterLotId/" + order_id,
                data: {lotid: lotid},
                success: function (data) {
                    if(data == 1){
                        swal({
                            text: "LotId Assigned successfully!",
                            icon: "success",
                        })
                        .then(function(value){
                            location.reload();
                        });
                        //alert('LotId Assigned successfully!');
                    }
                    else
                    {
                        swal({
                            text: "LotId did't assigned, Please try again",
                            icon: "warning",
                        })
                        .then(function(value){
                            location.reload();
                        });
                        //alert("LotId did't assigned, Please try again");
                    }
                    //location.reload();
                    //$('#changeorderstatus').html(data);
                    //$("#changeorderstatus").modal('show');
                }
            });
   
});
$(document).on("click",".minusrow",function(){
    var removeid = $(this).attr("data-attr");;  
    var order_id = "<?php echo $order['id'];?>";
    swal({
         text: "Are you sure ?",
         icon: "info",
         buttons: true,
    })
    .then(function(willChange){
        if (willChange) {
            $.ajax({
                method: "POST",
                url: base_url + "admin/orders/removeLotId/" + order_id,
                data: {lotid: removeid},
                success: function (data) {
                    if(data == 1){
                        //alert('LotId Removed successfully!');
                        swal({
                            text: "LotId Removed successfully!",
                            icon: "success",
                            dangerMode: false,
                        }).then(function(value){
                            location.reload();
                        });
                    }
                    else
                    { 
                        //alert("LotId did't removed, Please try again");
                        swal({
                            text: "LotId did't removed, Please try again",
                            icon: "warning",
                            dangerMode: false,
                        }).then(function(value){
                            location.reload();
                        });
                    }
                    //location.reload();
                    //$('#changeorderstatus').html(data);
                    //$("#changeorderstatus").modal('show');
                }
            });
        } 
    });
});
$(document).on("change",".waferInputBox",function(){
    var orderlotid = $(this).data("lot");
    var wafernum = $(this).data("wafer-num");
    var orderid = "<?php echo $order['id'];?>";
    var val = $(this).val();
    var orderstatusconfir = $('.orderstatusconfir').text();
    if(orderstatusconfir == 1){
        swal({
            text: "Order status would be restored into the Quotation. Want to proceed ?",
            icon: "info",
            buttons: {
                cancel: true,
                confirm: "No",
                roll: {
                  text: "Confirm",
                  value: "roll",
                },
            },
        }).then(function(willChange){
            if(willChange){
                if(willChange == 'roll'){
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/updateWaferId/",
                        data: {orderlotid: orderlotid,orderid: orderid,wafernum: wafernum,val: val},
                        success: function (data) {
                            
                            $.ajax({
                                method: "POST",
                                url: base_url + "/admin/orders/changeorderstatus/" + orderid,
                                data: {status: 'generating_quotation'},
                                success: function (data) {
                                    
                                }
                            });
                            
                            swal({
                                text: "Wafer ID Added Successfully",
                                icon: "success",
                                dangerMode: false,
                            }).then(function(value){
                                location.reload();
                            });
                            //alert("Wafer Id Added Successfully");
                            //location.reload();
                        }
                    });
                    
                }else{
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/updateWaferId/",
                        data: {orderlotid: orderlotid,orderid: orderid,wafernum: wafernum,val: val},
                        success: function (data) {
                            swal({
                                text: "Wafer ID Added Successfully",
                                icon: "success",
                                dangerMode: false,
                            }).then(function(value){
                                location.reload();
                            });
                            //alert("Wafer Id Added Successfully");
                            //location.reload();
                        }
                    });
                }
                return true;
            }
        });
    }else{
        $.ajax({
            method: "POST",
            url: base_url + "/admin/orders/updateWaferId/",
            data: {orderlotid: orderlotid,orderid: orderid,wafernum: wafernum,val: val},
            success: function (data) {
                swal({
                    text: "Wafer ID Added Successfully",
                    icon: "success",
                    dangerMode: false,
                }).then(function(value){
                    location.reload();
                });
                //alert("Wafer Id Added Successfully");
                //location.reload();
            }
        });
    } 
    return true;
});
</script>
<?= $this->element('Modal/classification_questions',[
    "varToElement" => $reg
]) ?>
<style>
  
  .engineerinchargechk{
    display:none;
  }


</style>