<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
//echo '<pre>';print_r($order);
$originalDate = $order['desired_date'];
if ($originalDate != "") {
    $newDate = date('m/d/Y', strtotime($originalDate));
} else {
    $newDate = "";
}
 $user = $this->request->session()->read('Auth.User');
 $siteurl = $this->Custom->siteurl();
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>




<style>  .lotTable1 .addRecipe {
    padding-left: 0px !important;
    width: auto;
}
.lotTable1 tr td {
  padding: 0 !important;
  text-align: center !important;
}
.ibox-content {
  background-color: rgba(255, 255, 255, 0.5);
  border: medium none;
  border-radius: 5px;
  box-shadow: 0 2px 4px rgba(126, 142, 177, 0.12);
  color: inherit;
  float: left;
  margin-top: 0;
  padding: 0;
  width: 100%;
}  .none{display:none;} 


.custom-check input[type="checkbox"] + span::before {

  display: none;

}


.custom-check input[type="checkbox"]:checked + span::before {
  display: none;
}
.custom-check input[type="checkbox"] {
  display: block;
}
.table-striped a {
  color: #000000;
  float: none;
  font-size: 14px;
  margin: 3px 5px;
  outline: medium none;
}
.btn-info {
    border-color: #000;
}


</style>


<div class="wrapper" style="padding: 0 20px;"><div class="row" style="">
    <div class=" ui-sortable" style="width: 100%;">
    
        <div class="view-top-left" style="  background: #ffffff none repeat scroll 0 0;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(126, 142, 177, 0.12);
    float: left;
    margin-top: 0;
    padding: 0px;
    width: 100%;">
<div class="row">
    <div class="col-md-6" style="width: 50%; float:left;">
<div class="form-group" style="float: left;
    margin-bottom: 10px;
    width: 100%;
">
        <div class="col-md-4" style=" width:100%;  "> <h5 class="order-detail-mrgn" style=" color: #444444;
    display: inline-block;
    float: left;
    font-size: 16px;
    margin: 0;min-height: 30px;
    padding: 0;
    text-overflow: ellipsis;
    text-transform: uppercase;"><?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_CHECK_ORDER_STATUS', $langarray) ?></h5></div>

        <div class="col-md-8 my-pending-order" style="width:100%; float:left; ">


                <span class="label statusorderlabel <?php echo $orderclass; ?><?php if ($user_main_role_id != 3) { echo ' chkstatusval'; } ?> " style=" background-color:rgb(238, 193, 58);
    color: #ffffff;border-radius: 3px;    float: left;    font-size: 12px;  float:left;   height: 40px;    padding: 13px 10px;    width: 100%;"><i class="fa fa-check"></i><?= h($this->Custom->modify($order['status'])) ?></span>
                <?php   if($order['order_chargeable'] == 1){
                                                    $opt = $status;
                                                }
                                                else
                                                {
                                                     $opt = $noncharge_status;
                                                }
                                                echo $this->Form->control('status', ['required' => false, 'options' => $opt, 'class' => 'form-control order_status statusvalchk none', 'value' => $order['status'], 'label' => false, 'id' => 'processing_status']); ?>   <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $order['id'], 'label' => false, 'id' => 'processingorder_id']); ?>        

            </div>
        </div>
        </div>
           <div class="col-md-6" style="width:50% ;  float: left;">
  <div class="form-group" style="    float: left;
    margin-bottom: 10px;
    width: 100%;
">
        

		
        
        <div class="col-md-4" style=" width: 100%;  "> <h5 class="order-detail-mrgn" style=" color: #444444;
    display: inline-block;
    float: left;
    font-size: 16px;
    margin: 0;min-height: 30px;
    padding: 0;
    text-overflow: ellipsis;
    text-transform: uppercase;"><?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray) ?></h5></div>

        <div class="col-md-8 my-pending-order" style="width: 100%;">

  <?php echo $this->Form->control('engineer_in_charge', ['readonly' => 'readonly', 'required' => false, 'class' => 'form-control','style' => '  background-color: rgba(255, 255, 255, 0.2); border: 1px solid rgb(229, 230, 231);    border-radius: 1px;    color: rgb(103, 106, 108) !important;    float:left;   font-size: 14px;    padding: 6px 12px;    transition: border-color 0.15s ease-in-out 0s, box-shadow 0.15s ease-in-out 0s;    width: 100%;', 'value' => $enginner_name, 'label' => false]); ?> 


            </div>
        </div>
		 </div></div></div>
   </div>
   
   

</div>
</div>


<div class="wrapper-content-inner  animated fadeInRight padding-bottom " id="printcontent">
    <div class="row" id="sortable-view" >
        <div class=" ui-sortable" style="float:left; width:100%;">
        
            <div class="ibox col-lg-3" style="float:left; width:50%; clear: none; min-height: 30px; left: 0;">

                <div class="ibox-title" style="float:left;  padding:0px 0 10px 0px; width:100%; min-height: 30px; left: 0;">
                    <h5 style=" color: #444444;
    display: inline-block;
    float: left;
    font-size: 16px;
    margin: 0;
    padding: 0;
    text-overflow: ellipsis;
    text-transform: uppercase;"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $langarray) ?></h5>
                </div>
                <div class="ibox-content line-height" style="float:left; margin:0px; padding:0px; width:100%;">
                    <div class="form-group">
                        <input name="Stakeholders" readonly="readonly" class="form-control" type="text" value ="<?php echo $order['stakeholders']; ?>">
                    </div>

                </div>
            </div>
            
            <div class="ibox col-lg-3" style="float:left; width:50%; clear: none;">
                <div class="ibox-title" style="float:left;  padding:0px 0 10px 0px; width:100%; min-height: 30px; left: 0;">
                    <h5 style=" color: #444444;
    display: inline-block;
    float: left;
    font-size: 16px;
    margin: 0;
    padding: 0;
    text-overflow: ellipsis;
    text-transform: uppercase;"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDER_USERS', $langarray) ?></h5>
                </div>
                <div class="ibox-content line-height" style="float:left; margin:0px; padding:0px; width:100%;">
                    <div class="form-group">
                        <input name="stakeholder_users" readonly="readonly" class="form-control" type="text" value ="<?php echo $stakeholders; ?>">
                    </div>
                </div>
            </div>



        </div>
        
       
        
        <div class="col-lg-3 ui-sortable" style="float:left; width:50%;">
        
            
            <div class="ibox">
                <div class="ibox-title" style="float:left;  padding:0px 0 10px 0px; width:100%; min-height: 30px; left: 0;">
                    <h5 style=" color: #444444;
    display: inline-block;
    float: left;
    font-size: 16px;
    margin: 0;
    padding: 0;
    text-overflow: ellipsis;
    text-transform: uppercase;"><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_ORDER_NO', $langarray) ?>: <?php echo $order['request_id']; ?></h5>
                </div>
                <div class="ibox-content line-height" style="float:left; margin:0px; padding:0px; width:100%;">

                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT', $langarray) ?> : </span><?php echo $order['project']; ?> </h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM', $langarray) ?> : </span><?php echo $order['program']; ?> </h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_ACCESS_LEVEL', $langarray) ?> : </span><?php echo $orderaccesslevel; ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $langarray) ?> : </span><?php echo $order['confidential_level']; ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK', $langarray) ?> : </span><?php echo $order['coat_check']; ?></h5>
                    <!--h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_EXTERNAL_PRIORITY', $langarray) ?> : </span><?php echo $externalpriority; ?></h5-->
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY', $langarray) ?> : </span><?php echo $internalpriority; ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_CREATED_DATE', $langarray) ?> : </span><?php echo date('m/d/Y', strtotime($order['created'])); ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DOCUMENT', $langarray) ?> : </span><?php
                            if (!empty($order['document'])) {
                                  $filename = $order['document'];
                                     $allowed = array('png', 'jpg', 'jpeg');
                                     $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                                     if (in_array($ext, $allowed)) {
                                       $filename = $siteurl . 'img/uploads/orders/' . $filename;
                                       if(file_exists(WWW_ROOT . 'img/uploads/orders/' . $order['document'])){
                                             echo '<img height="150" src="'.$filename.'">';
                                       }
                                      else {
                                            echo 'No Document';
                                        }
                                     }
                                     else
                                     {
                                         echo 'File Format is not printable';
                                     }
                               
                            } else {
                                echo 'No Document';
                            }
                            ?></span></h5>

                </div>
            </div>
            



        </div>
        
<div class="col-md-3 ui-sortable" style="float:left; width:50%;">
            <div class="ibox">
                <div class="ibox-title" style="float:left;  padding:0px 0 10px 0px; width:100%; min-height: 30px; left: 0;">
                    <h5 style=" color: #444444;
    display: inline-block;
    float: left;
    font-size: 16px;
    margin: 0;
    padding: 0;
    text-overflow: ellipsis;
    text-transform: uppercase;"><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_DETAILS', $langarray) ?></h5>
                </div>
                <div class="ibox-content line-height" style="float:left; margin:0px; padding:0px; width:100%;">

                    <h5><span><?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT', $langarray) ?> : </span><?php echo h($this->Custom->modify($order['wafer_count'])); ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $langarray) ?> : </span><?php echo $wafertypeval; ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROVIDED_BY', $langarray) ?> : </span><?php echo $waferprovidedval; ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROCESSING_COST', $langarray) ?> : </span><?php if($order['order_chargeable'] == 0){ echo "Non Chargeable"; } else { if($order['wafer_processing_cost'] == NULL){echo '--';}else{echo '$'.$order['wafer_processing_cost'];} } ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_WAFER_PROCESSING_TIME', $langarray) ?> : </span><?php if($order['processing_complete_date'] == NULL){echo '--';}else{ echo date('m/d/Y', strtotime($order['processing_complete_date']));} ?></h5>

                </div>
            </div>
       <div class="ibox">
                <div class="ibox-title" style="float:left;  padding:0px 0 10px 0px; width:100%; min-height: 30px; left: 0;">
                    <h5 style=" color: #444444;
    display: inline-block;
    float: left;
    font-size: 16px;
    margin: 0;
    padding: 0;
    text-overflow: ellipsis;
    text-transform: uppercase;"><?= $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID', $langarray) ?></h5>
                </div>
                <div class="ibox-content line-height" style="float:left; margin:0px; padding:0px; width:100%;">
                                <?php if(!empty($order->lotid)) {
                                  $total_assign = count(explode(",",$order->lotid));
                                  $assignlots = explode(",",$order->lotid);
                                  for($start=0;$start<$total_assign;$start++){
                                 ?>  
                    <h5><span><?= $assignlots[$start]; ?> </span></h5>
                   
                                  <?php } } ?>
                    
                </div>
            </div>
    
            </div>
        

            
        

    </div>
<div class="row" >
        
            
            
            
            <div class=" ui-sortable" style="float:left; width:100%;">
            <div class="ibox col-md-3" style="width:50%; float:left;">
                <div class="ibox-title" style="float:left;  padding:0px 0 10px 0px; width:100%; min-height: 30px; left: 0;">
                    <h5 style=" color: #444444;
    display: inline-block;
    float: left;
    font-size: 16px;
    margin: 0;
    padding: 0;
    text-overflow: ellipsis;
    text-transform: uppercase;"><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_FLAG_DETAILS', $langarray) ?></h5>
                </div>
                 <div class="ibox-content line-height" style="float:left; margin:0px; padding:0px; width:100%;">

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


                </div>
            </div>
            
            
            <div class="col-md-12 no-padding" style="float:left; width:50%;">
            <div class="ibox">
                <div class="ibox-title" style="float:left;  padding:0px 0 10px 0px; width:100%; min-height: 30px; left: 0;">
                    <h5 style=" color: #444444;
    display: inline-block;
    float: left;
    font-size: 16px;
    margin: 0;
    padding: 0;
    text-overflow: ellipsis;
    text-transform: uppercase;"><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DELIVERY_INFORMATION', $langarray) ?></h5>
                </div>
                 <div class="ibox-content line-height" style="float:left; margin:0px; padding:0px; width:100%;">



                    <h5><span><?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $langarray) ?> : </span><?php echo $newDate; ?></h5>



                </div>
            </div>
            </div>
            </div>

</div>




    <div class="row" style="page-break-before: always; ">

       

        <?= $this->element('view_splits') ?>
        <?= $this->element('view_splits_lot_wise') ?>

        <div class="col-md-12">

            <div class="ibox">
                <div class="ibox-title" style="float:left;  padding:0px 0 10px 0px; width:100%; min-height: 30px; left: 0;">
                    <!--<span class="pull-right">(<strong>5</strong>) items</span>-->
                    <h5 style=" color: #444444;
    display: inline-block;
    float: left;
    font-size: 16px;
    margin: 0;
    padding: 0;
    text-overflow: ellipsis;
    text-transform: uppercase;"><?= $this->Custom->getLangSettings('COMMON_LOT_DETAIL', $langarray) ?></h5>
                    <div class="pull-right">
                        <?php
                        $user = $this->request->session()->read('Auth.User');
                        if ($user_main_role_id != 3) {
                            ?>
                          <!--   <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#split1" ><?= $this->Custom->getLangSettings('ORDER_VIEW_SPLITS_TEXT', $langarray) ?></button>&nbsp; -->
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
    <div class="modal-dialog modal-lg modal-width">


        <div class="modal-content">
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'addgroup'], 'class' => 'form-horizontal', 'id' => 'groupform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new"><?= $this->Custom->getLangSettings('GROUP_TITLE', $langarray) ?></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <!--label class="col-lg-2 control-label"><?= $this->Custom->getLangSettings('GROUP_NAME_TITLE', $langarray) ?></label-->
                    <div class="col-lg-10">
                        <?php //echo $this->Form->control('groupname', ['id' => 'addgroup_name','class' => 'form-control', 'label' => false]); ?>
                        <label style="display:none;" class="ermsggp_cls"></label>
                        <?php echo $this->Form->control('grouporderid', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'grouporderidval']); ?>
                        <?php echo $this->Form->control('created_by', ['required' => false, 'type' => 'hidden', 'value' => $sender_id, 'label' => false, 'id' => 'groupcreatedidval']); ?>
                    </div>
                </div> 

                <div class="form-group">
                    <label class="col-lg-2 control-label"><?= $this->Custom->getLangSettings('GROUP_TITLE_SELECT_USERS', $langarray) ?></label>


                    <div class="col-lg-10 chosen-select-main ">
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

           
				<div class="modal-footer-button">
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_ADD', $langarray), ['class' => 'btn btn-primary send-btn addchk', 'id' => 'submit']); ?>
				</div>
           
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>




<!--edit-->


<div class="modal inmodal fade edit-dog-app-waiver in" id="edit_group" tabindex="-1" role="dialog" aria-hidden="true">

</div> 






<?= $this->Html->script('jquery.js') ?>
<script>
    $(document).ready(function () {
        $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
        // Add slimscroll to element
        $('.scroll_content').slimscroll({
            height: '486px'
        });
        $('.scroll_content2').slimscroll({
            height: '580px'
        });
        $('.tagsinput').tagsinput({
            tagClass: 'label label-primary'
        });
        //$('#scroll').scrollTop($('#scroll')[0].scrollHeight);
    });
</script>
<script>
    $(document).ready(function () {
        //$('.summernote').summernote();
        $('.summernote').summernote({
            placeholder: 'Enter message text',
            height: 150
        });
    });
</script>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
</script>
<script>
    $(document).ready(function () {
        $('#scroll').scrollTop($('#scroll')[0].scrollHeight);

        $('.statusvalchk').hide();
        $('.chkstatusval').on('click', function () {
            $(this).next().find("select").show();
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
                $("#regenrate").val(1);
            }
            else
            {
                 $("#regenrate").val(0);
            }
            $("#mtanote").modal('show');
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

                 if(confirm("Are you sure you want to regenerate")){              
                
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


    function repeatajax(group_id, group_name) {
        var mid = '';
        $("#group_id").val(group_id);
        var mid = $("#message_id_chat").val();
        var order_id = <?php echo $order['id']; ?>;

        //alert(mid);
        //alert(user_id);
        if (group_id != "") {
            $.ajax({
                type: "POST",
                data: {id: group_id, order_id: order_id, mid: mid, repeat: 'repeat'},
                url: base_url + 'admin/orders/messagelisting/' + group_id,
                success: function (data) {
                    //alert(data);
                    $("#list").html(data);
                    $(".currentusername").html('<i class="fa fa-comment-o" aria-hidden="true"></i>' + group_name);
                    $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
                }
            });
            getgroupmembers(group_id);
        }
    }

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

    $(document).on('click', '#send', sendmessage);
    function sendmessage() {

        // var message = $('div.note-editable').html();
           var message = $('div.note-editable').text();
        var sender_id = $('#sender_id').val();
        var group_id = $('#group_id').val();
        var order_id = $('#msgorderidval').val();
        var text = $('div.note-editable').text();

        if (message != "") {
            $.ajax({
                type: "POST",
                data: {message: message, sender_id: sender_id, group_id: group_id, order_id: order_id},
                url: base_url + 'admin/orders/send/',
                success: function (data) {
                    //alert('message send!!');
                    var dataresult = $.parseJSON(data);
                    $("#message_id_chat").val(dataresult.mid);
                    $('.note-editable').empty();
                    $(".chatuserdiv").append(dataresult.result);
                    $(".nomsg").empty();
                    $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
                }
            });
        }
    }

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
                       var anchor = '<a href='+base_url +'img/uploads/pdf/mta'+data.id+'.pdf class="btn btn-default btn-sm no-mrgn" target="_blank">View MTA</a>';
            anchor += '<a href='+base_url +'admin/orders/view/'+data.id+' id="mtanotes" class="btn btn-default btn-sm" data-attr="regenerate">Regenerate MTA</a>'
            $(anchor).insertAfter($(".generate_mta"));
            $(".generate_mta").remove();
            // $(".view_regenerate").html(anchor);
            $("#mtanote").modal('hide');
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

            }, 2000); 
            
            
        }else{
            return false;
        }
    });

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
            setTimeout(function(){
             $.ajax({
                      type: "POST",
                      data: {id: id},
                      dataType: 'json',
                      url: base_url + 'admin/orders/check_classification/',
                      success: function (data) {
                     if (data != "" && data.status == "success") {
                        var anchor = ' <a href='+base_url +'img/uploads/classification/classification_'+data.id+'.xls class="btn btn-default btn-sm no-mrgn">View Classification</a>';
            anchor += '<a href="'+reg_url+'" class="btn btn-default btn-sm no-mrgn" data-attr="regenrate_classified" data-id="'+data.id+'" id="classified_imgss" onclick="if (confirm(&quot;Are you sure you want to regenerate&quot;)) { return true; } return false;">Regenerate Classification</a>';
            $(anchor).insertAfter($(".classification_sheet"));
            $(".classification_sheet").remove();
            $("#classified_image").modal('hide');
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
             setTimeout(function(){
             $.ajax({
                      type: "POST",
                      data: {id: id},
                      dataType: 'json',
                      url: base_url + 'admin/orders/check_shipping/',
                      success: function (data) {
                     if (data != "" && data.status == "success") {
                        var anchor = ' <a href='+base_url +'img/uploads/shipping/shipping_'+data.id+'.xls class="btn btn-default btn-sm no-mrgn">View Shipping</a>';

   anchor += '<a href='+base_url +'admin/orders/download-excel/'+data.id+'/1 class="btn btn-default btn-sm no-mrgn" onclick="if (confirm(&quot;Are you sure you want to regenerate&quot;)) { return true; } return false;">Regenerate Shipping</a>'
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
// function myFunction() {
//             var divContents = $("#printcontent").html();
            
//             var printWindow = window.open();
       
//             ////printWindow.document.write('<link rel="stylesheet" href="http://localhost/wafer1/css/style.css"/>');
//            //printWindow.document.write('<link rel="stylesheet" href="http://localhost/wafer1/css/styles.css"/>');
//            // printWindow.document.write('<link rel="stylesheet" href="http://localhost/wafer1/css/custom.css"/>');
//             printWindow.document.write('<div class="wrapper-content-inner  animated fadeInRight " id="printcontent">');

//             printWindow.document.write(divContents);
//             printWindow.document.write('</div>');
//             printWindow.document.close();
//             printWindow.print();
// }
</script>




