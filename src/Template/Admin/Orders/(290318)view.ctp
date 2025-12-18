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
 $user = $this->request->session()->read('Auth.User');
 $mta_stat = Configure::read('mta_status');
 $classification_stat = Configure::read('classification_status');
 $shipping_stat = Configure::read('shipping_status');
  $siteurl = $this->Custom->siteurl();
?>

<style>
    .none{display: none;}
</style>

<div class="wrapper">


<div class="row">
    <div class="col-md-6 ui-sortable">
    
        <div class="view-top-left">
<div class="row">
    <div class="col-md-6">
<div class="form-group">
        <div class="col-md-4"> <h5 class="order-detail-mrgn"><?= $this->Custom->langSettings('ORDER_VIEW_TITLE_CHECK_ORDER_STATUS', $setlanguage) ?></h5></div>

        <div class="col-md-8 my-pending-order">


                <span class="label statusorderlabel <?php echo $orderclass; ?><?php if ($user['user_role_id'] != 3 && $checkpermission == 0) { echo ' chkstatusval'; } if($checkpermission == 1) { echo " statuspermit"; } ?> "><i class="fa fa-check"></i><?= h($this->Custom->modify($order['status'])) ?></span>
                <?php   if($order['order_chargeable'] == 1){
                                                    $opt = $status;
                                                }
                                                else
                                                {
                                                     $opt = $noncharge_status;
                                                }
                                                $nextstatus = $this->Custom->get_next($opt, $order['status']); 
                                                echo $this->Form->control('status', ['required' => false, 'options' => $opt, 'class' => 'form-control order_status statusvalchk none', 'value' => $order['status'], 'label' => false, 'id' => 'processing_status']); ?>   <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $order['id'], 'label' => false, 'id' => 'processingorder_id']); ?>        

            </div>
        </div>
        </div>
           <div class="col-md-6">
  <div class="form-group">
        

		
        
        <div class="col-md-4"> <h5 class="order-detail-mrgn"><?= $this->Custom->langSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $setlanguage) ?></h5></div>

        <div class="col-md-8 my-pending-order">

                <?php echo $this->Form->control('engineer_in_charge', ['readonly' => 'readonly', 'required' => false, 'class' => 'form-control', 'value' => $enginner_name, 'label' => false]); ?> 


            </div>
        </div>
		 </div></div></div>
   </div>
   
   
   <div class="col-md-6 ">    <div class="view-top-right-group">  <!--div class="btn-group"-->
            <?php
            if ($user['user_role_id'] != 3) {
                ?>
                <?= $this->Html->link($this->Custom->langSettings('ORDER_BUTTON_REQUIRED_DOCUMENT', $setlanguage), array(), array('id' => 'orderdoc', 'class' => 'btn btn-default btn-sm')) ?> 
               
            <?php if (array_key_exists($order['status'], $mta_stat) && ($waferprovidedval != "Customer")) { if (file_exists($mta)) { 
               
               echo $this->Html->link($this->Custom->langSettings('ORDER_BUTTON_VIEW_MTA', $setlanguage),'/img/uploads/pdf/mta'.$order['id'].'.pdf', array('class'=>'btn btn-default btn-sm no-mrgn','target' => '_blank')); ?>
                 <?= $this->Html->link($this->Custom->langSettings('ORDER_BUTTON_REGENERATE_MTA', $setlanguage), array(), array('id' => 'mtanotes', 'class' => 'btn btn-default btn-sm','data-attr' => 'regenerate')) ?> 
                
            <?php } else { ?>
           
                <?= $this->Html->link($this->Custom->langSettings('ORDER_BUTTON_GENERATE_MTA', $setlanguage), array(), array('id' => 'mtanotes', 'class' => 'btn btn-default btn-sm generate_mta')) ?>

            <?php }  }?>
            <?php if (array_key_exists($order['status'], $classification_stat)) { if (file_exists($classification)) {  
                echo $this->Html->link($this->Custom->langSettings('ORDER_BUTTON_VIEW_CLASSIFICATION', $setlanguage),'/img/uploads/classification/classification_'.$order['id'].'.xls', array('class'=>'btn btn-default btn-sm no-mrgn')); ?>
          <!--   <?= $this->Html->link(__($this->Custom->langSettings('ORDER_BUTTON_REGENERATE_CLASSIFICATION', $setlanguage)), ['action' => 'downloadClassification', $order['id'],1], array('class' => 'btn btn-default btn-sm no-mrgn','escape'=>false,'confirm' => __('Are you sure you want to regenrate'))) ?> -->
            <?= $this->Html->link(__($this->Custom->langSettings('ORDER_BUTTON_REGENERATE_CLASSIFICATION', $setlanguage)),  ['action' => 'downloadClassification', $order['id'],1], array('class' => 'btn btn-default btn-sm no-mrgn','data-attr' => 'regenrate_classified','data-id'=>$order['id'],'id' => 'classified_imgss','escape'=>false,'confirm' => __('Are you sure you want to regenrate'))) ?>
            <?php } else { ?>
          <!--   <?= $this->Html->link(__('Classification Sheet'), ['action' => 'downloadClassification', $order['id']], array('class' => 'btn btn-default btn-sm no-mrgn classification_sheet')) ?> -->
           <?= $this->Html->link(__($this->Custom->langSettings('ORDER_BUTTON_CLASSIFICATION_SHEET', $setlanguage)), ['action' => 'downloadClassification', $order['id']], array('class' => 'btn btn-default btn-sm no-mrgn classification_sheet submit_classified','id' => 'classified_imgss','data-id'=>$order['id'])) ?>
            <?php }  } ?>
            
            
           <?php  if (array_key_exists($order['status'], $shipping_stat)) { if (file_exists($shipping)) { 
                  echo $this->Html->link($this->Custom->langSettings('ORDER_BUTTON_VIEW_SHIPPING', $setlanguage),'/img/uploads/shipping/shipping_'.$order['id'].'.xls', array('class'=>'btn btn-default btn-sm no-mrgn')); ?>
  <?= $this->Html->link(__($this->Custom->langSettings('ORDER_BUTTON_REGENERATE_SHIPPING', $setlanguage)), ['action' => 'downloadExcel', $order['id'],1],array('class' => 'btn btn-default btn-sm no-mrgn','escape'=>false,'confirm' => __('Are you sure you want to regenrate'))) ?>
   
            <?php } else { ?>
             <?= $this->Html->link(__($this->Custom->langSettings('ORDER_BUTTON_SHIPPING', $setlanguage)), ['action' => 'downloadExcel', $order['id']], array('class' => 'btn btn-default btn-sm no-mrgn shippin_form_download')) ?>
            <?php } ?>
            <?php } }?> 
          
            <?= $this->Html->link($this->Custom->langSettings('COMMON_EDIT', $setlanguage), array('controller' => 'orders', 'action' => 'edit', $order['id']), array('class' => 'btn btn-default btn-sm no-mrgn')) ?>                             
           <a class ="btn btn-default btn-sm print_order" href="javascript:void(0)">Print</a>
           <?php if($nextstatus != '' &&  $user['user_role_id'] != 3){ ?>
                 <a class ="btn btn-default btn-sm next_status" data-attr="<?php echo $checkpermission; ?>" href="javascript:void(0)">Next</a>
           <?php } ?>
        <!--/div-->

</div>   
</div>
</div>
</div>


<div class="wrapper-content-inner  animated fadeInRight padding-bottom " id="printcontent">
    <div class="row" id="sortable-view">
        <div class="col-lg-3 ui-sortable">
        
            <div class="ibox">
                <div class="ibox-title ui-sortable-handle">
                    <h5><?= $this->Custom->langSettings('ORDER_VIEW_STAKEHOLDERS_FIELD', $setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
                    
                    <div class="form-group">
                        <h5><span><?= $this->Custom->langSettings('ORDER_FIELD_STAKEHOLDERS', $setlanguage) ?></span></h5>
                        <input name="Stakeholders" readonly="readonly" class="form-control" type="text" value ="<?php echo $order['stakeholders']; ?>">
                    </div>
                    <div class="form-group">
                         <h5><span><?= $this->Custom->langSettings('ORDER_FIELD_STAKEHOLDER_USERS', $setlanguage) ?></span></h5>
                        <input name="stakeholder_users" readonly="readonly" class="form-control" type="text" value ="<?php echo $stakeholders; ?>">
                    </div>
                </div>
            </div>
            
            <div class="ibox">
                <div class="ibox-title ui-sortable-handle">
                    <h5><?= $this->Custom->langSettings('ORDER_VIEW_HEADING_DOCUMENT', $setlanguage) ?></h5>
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
                    <h5><?= $this->Custom->langSettings('ORDER_VIEW_HEADING_ORDER_NO', $setlanguage) ?>: <?php echo $order['request_id']; ?></h5>
                </div>
                <div class="ibox-content line-height">

                    <h5><span><?= $this->Custom->langSettings('ORDER_FIELD_PROJECT', $setlanguage) ?> : </span><?php echo $order['project']; ?> </h5>
                    <h5><span><?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM', $setlanguage) ?> : </span><?php echo $order['program']; ?> </h5>
                    <h5><span><?= $this->Custom->langSettings('ORDER_FIELD_ACCESS_LEVEL', $setlanguage) ?> : </span><?php echo $orderaccesslevel; ?></h5>
                    <h5><span><?= $this->Custom->langSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $setlanguage) ?> : </span><?php echo $order['confidential_level']; ?></h5>
                    <h5><span><?= $this->Custom->langSettings('ORDER_FIELD_COAT_CHECK', $setlanguage) ?> : </span><?php echo $order['coat_check']; ?></h5>
                    <!--h5><span><?= $this->Custom->langSettings('ORDER_FIELD_EXTERNAL_PRIORITY', $setlanguage) ?> : </span><?php echo $externalpriority; ?></h5-->
                    <h5><span><?= $this->Custom->langSettings('ORDER_FIELD_INTERNAL_PRIORITY', $setlanguage) ?> : </span><?php echo $internalpriority; ?></h5>
                    <h5><span><?= $this->Custom->langSettings('ORDER_CREATED_DATE', $setlanguage) ?> : </span><?php echo date('m/d/Y', strtotime($order['created'])); ?></h5>
                </div>
            </div>
            



        </div>
        
        <div class="col-md-3 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('ORDER_VIEW_HEADING_WAFER_DETAILS', $setlanguage) ?></h5>
                </div>
                <div class="ibox-content line-height">

                    <h5><span><?= $this->Custom->langSettings('ORDER_WAFER_COUNT', $setlanguage) ?> : </span><?php echo h($this->Custom->modify($order['wafer_count'])); ?></h5>
                    <h5><span><?= $this->Custom->langSettings('ORDER_FIELD_WAFER_TYPE', $setlanguage) ?> : </span><?php echo $wafertypeval; ?></h5>
                    <h5><span><?= $this->Custom->langSettings('ORDER_VIEW_HEADING_WAFER_PROVIDED_BY', $setlanguage) ?> : </span><?php echo $waferprovidedval; ?></h5>
                    <h5><span><?= $this->Custom->langSettings('ORDER_VIEW_HEADING_WAFER_PROCESSING_COST', $setlanguage) ?> : </span><?php if($order['order_chargeable'] == 0){ echo "Non Chargeable"; } else { if($order['wafer_processing_cost'] == NULL){echo '--';}else{echo '$'.$order['wafer_processing_cost'];} } ?></h5>
                    <h5><span><?= $this->Custom->langSettings('ORDER_VIEW_HEADING_WAFER_PROCESSING_TIME', $setlanguage) ?> : </span><?php if($order['processing_complete_date'] == NULL){echo '--';}else{ echo date('m/d/Y', strtotime($order['processing_complete_date']));} ?></h5>

                </div>
            </div>
           
           <?php if ($user['user_role_id'] != 3) { ?>
           <div class="ibox">
                <div class="ibox-title">
                    <h5><h5><?= $this->Custom->langSettings('ORDER_FIELD_ASSIGN_LOT_ID', $setlanguage) ?></h5> </h5>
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
            </div>
           <?php } ?>
            </div>
            
            
            
            <div class="col-md-3 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('ORDER_VIEW_HEADING_FLAG_DETAILS', $setlanguage) ?></h5>
                </div>
                <div class="ibox-content  line-height">

                    <h5><span><?= $this->Custom->langSettings('ORDER_FIELD_FINANCIAL_ASSET', $setlanguage) ?>  : </span><?php
                            ($order['financial_asset_flag'] == 0) ? $financeval = 'NO' : $financeval = 'YES';
                            echo $financeval;
                            ?></h5>
                    <!--h5><span><?= $this->Custom->langSettings('ORDER_FIELD_PROFIT_ASSET', $setlanguage) ?>  : </span><?php
                            ($order['profit_asset_flag'] == 0) ? $profileval = 'NO' : $profileval = 'YES';
                            echo $profileval;
                            ?></h5-->
                    <h5><span><?= $this->Custom->langSettings('ORDER_FIELD_EXPIDITE_FLAG', $setlanguage) ?> :</span><?php
                            ($order['expidite_flag'] == 0) ? $expiditeval = 'NO' : $expiditeval = 'YES';
                            echo $expiditeval;
                            ?> </h5>


                </div>
            </div>
            
            
            <div class="col-md-12 no-padding">
            <div class="ibox">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('ORDER_VIEW_HEADING_DELIVERY_INFORMATION', $setlanguage) ?></h5>
                </div>
                <div class="ibox-content  line-height">



                    <h5><span><?= $this->Custom->langSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $setlanguage) ?> : </span><?php echo $newDate; ?></h5>



                </div>
            </div>
            </div>
            </div>
        

            
        

    </div>






    <div class="row">

       

        <?= $this->element('view_splits') ?>
        <?= $this->element('view_splits_lot_wise') ?>

        <div class="col-md-12">

            <div class="ibox">
                <div class="ibox-title height-button">
                    <!--<span class="pull-right">(<strong>5</strong>) items</span>-->
                    <h5><?= $this->Custom->langSettings('COMMON_LOT_DETAIL', $setlanguage) ?></h5>
                    <div class="pull-right">
                        <?php
                        $user = $this->request->session()->read('Auth.User');
                        if ($user['user_role_id'] != 3) {
                            ?>
                            <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#split1" ><?= $this->Custom->langSettings('ORDER_VIEW_SPLITS_TEXT', $setlanguage) ?></button>&nbsp;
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
                                <h5><?= $this->Custom->langSettings('DOCUMENT_LISTING_TITLE', $setlanguage) ?></h5>
                            </div>
                            <div class="ibox-content">
                                <?php if (count($documents) > 0) { ?>
                                    <table class="footable table table-striped table-bordered table-hover" data-page-size="8" data-filter=#filter>
                                        <thead>
                                            <tr>
                                                <th scope="col" data-hide="phone,tablet"><?= $this->Custom->langSettings('COMMON_SR_NO', $setlanguage) ?></th>
                                                <th scope="col"><?= $this->Custom->langSettings('ORDER_VIEW_TITLE_DOCUMENT_NAME', $setlanguage) ?></th>
                                                <th scope="col"><?= $this->Custom->langSettings('DOCUMENT_FIELD_UPLOAD', $setlanguage) ?></th>

                                                <th scope="col" data-hide="phone,tablet"><?= $this->Custom->langSettings('COMMON_STATUS', $setlanguage) ?></th>
                                                <th scope="col" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('COMMON_ACTIONS', $setlanguage) ?></th>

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
                                                        $userrole = Configure::read('user_role_'.$user['user_role_id']);
                                                        if((in_array($document['name'],$userrole)) || (($user['id'] == $order->created_by) && ($document['name'] == 'Pending PO')))
                                                        {
                                                          echo $this->Html->link(__('Upload Document'), ['action' => ''], ['class' => 'uploaddocs', 'data-id' => $document['id']], ['escape' => false]);
                                                          if(($document['name'] == 'Pending PO') && (($document['status'] == 'received')) && ($user['user_role_id'] != 3))
                                                          {
                                                            
                                                            echo $this->Html->link(__('/ Change Document Status'), ['action' => ''], ['class' => 'approvedocs', 'data-id' => $document['id']], ['escape' => false]);  
                                                          }
                                                        }
                                                        else if(($document['name'] == 'Pending PO') && (($document['status'] == 'received')) && (in_array($user['user_role_id'],array(1,2,5))))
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
        <h2><?php /*?><?= $this->Custom->langSettings('MESSAGE_VIEW_TITLE', $setlanguage) ?><?php */?></h2>
    </div>
    <div class="col-lg-2">

    </div>
</div>-->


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
                                                     <?= $this->Custom->langSettings('MESSAGE_TITLE_FOLLOWERS', $setlanguage) ?></button></a>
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



                        <div class="col-md-9 row-space-left no-padding">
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
                              <?php echo $this->Form->textarea('message', ['class' => 'summernote', 'id' => 'msgtxt', 'placeholder' => $this->Custom->langSettings('MESSAGE_ENTER_MSG_TEXT', $setlanguage)]); ?>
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
         
                <?php echo $this->Form->button($this->Custom->langSettings('COMMON_SUBMIT', $setlanguage), ['class' => 'btn btn-primary submit_mta_note', 'id' => 'submit']); ?>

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
         
                <?php echo $this->Form->button($this->Custom->langSettings('COMMON_SUBMIT', $setlanguage), ['class' => 'btn btn-primary submit_classified', 'id' => 'submit']); ?>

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

                <?php echo $this->Form->button($this->Custom->langSettings('COMMON_SUBMIT', $setlanguage), ['class' => 'btn btn-primary', 'id' => 'submit']); ?>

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
                    <label class="col-lg-4 control-label"><?= $this->Custom->langSettings('ORDER_VIEW_BUTTON_UPLOAD_DOCUMENT', $setlanguage) ?></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('file', ['type' => 'file', 'class' => 'form-control', 'label' => false]); ?> 
                        <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
                    </div>
                </div> 
                <?php echo $this->Form->control('requiredocid', ['required' => false, 'type' => 'hidden', 'value' => '', 'label' => false, 'id' => 'requiredocid']); ?>
            </div>
            <div class="modal-footer">

                <?php echo $this->Form->button($this->Custom->langSettings('COMMON_SUBMIT', $setlanguage), ['class' => 'btn btn-primary', 'id' => 'submit']); ?>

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
                    <label class="col-lg-4 control-label"><?= $this->Custom->langSettings('COMMON_STATUS', $setlanguage) ?></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('status', ['options' => array('approved' => 'Approved', 'rejected' => 'Rejected'), 'class' => 'form-control', 'label' => false]); ?>
                    </div>
                </div> 
                <div class="form-group">
                    <label class="col-lg-4 control-label"><?= $this->Custom->langSettings('ORDER_VIEW_TITLE_NOTE', $setlanguage) ?></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->textarea('note', ['class' => 'form-control', 'label' => false]); ?>
                    </div>
                </div> 

                <?php echo $this->Form->control('approvedocid', ['required' => false, 'type' => 'hidden', 'value' => '', 'label' => false, 'id' => 'approvedocid']); ?>

                <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
            </div>
            <div class="modal-footer">

                <?php echo $this->Form->button($this->Custom->langSettings('COMMON_SUBMIT', $setlanguage), ['class' => 'btn btn-primary', 'id' => 'submit']); ?>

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
                <h4 class="modal-title"><?= $this->Custom->langSettings('GROUP_TITLE', $setlanguage) ?></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <!--label class="col-lg-2 control-label"><?= $this->Custom->langSettings('GROUP_NAME_TITLE', $setlanguage) ?></label-->
                    <div class="col-lg-12">
                        <?php //echo $this->Form->control('groupname', ['id' => 'addgroup_name','class' => 'form-control', 'label' => false]); ?>
                        <label style="display:none;" class="ermsggp_cls"></label>
                        <?php echo $this->Form->control('grouporderid', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'grouporderidval']); ?>
                        <?php echo $this->Form->control('created_by', ['required' => false, 'type' => 'hidden', 'value' => $sender_id, 'label' => false, 'id' => 'groupcreatedidval']); ?>
                    </div>
                </div> 

                <div class="form-group">
                    <label class="col-lg-12 control-label"><?= $this->Custom->langSettings('GROUP_TITLE_SELECT_USERS', $setlanguage) ?></label>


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
                <?php echo $this->Form->button($this->Custom->langSettings('COMMON_ADD', $setlanguage), ['class' => 'btn btn-primary send-btn addchk', 'id' => 'submit']); ?>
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
            var r = confirm("Are you sure to change the status?");

            if (r == true) {
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                    data: {status: status},
                    success: function (data) {
                        alert('Order status changed successfully!!');
                        location.reload();
                        //$('#changeorderstatus').html(data);
                        //$("#changeorderstatus").modal('show');
                    }
                });
            } else {

            }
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

                 if(confirm("Are you sure you want to regenrate")){              
                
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
  var reg_mta= "<?php echo $this->Custom->langSettings('ORDER_BUTTON_REGENERATE_MTA', $setlanguage);?>";
            var view_mta = "<?php echo $this->Custom->langSettings('ORDER_BUTTON_VIEW_MTA', $setlanguage);?>";
           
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
            anchor += '<a href='+base_url +'admin/orders/view/'+data.id+' id="mtanotes" class="btn btn-default btn-sm" data-attr="regenerate" onclick="if (confirm(&quot;Are you sure you want to regenrate&quot;)) { return true; } return false;">'+reg_mta+'</a>'
            $(anchor).insertAfter($(".generate_mta"));
            $(".generate_mta").remove();
            // $(".view_regenerate").html(anchor);
            $("#mtanote").modal('hide');
        }
        else{
            alert("Something went wrong. Please try again later.");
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
 var reg_classification = "<?php echo $this->Custom->langSettings('ORDER_BUTTON_REGENERATE_CLASSIFICATION', $setlanguage);?>";
            var view_classification = "<?php echo $this->Custom->langSettings('ORDER_BUTTON_VIEW_CLASSIFICATION', $setlanguage);?>";
           
            setTimeout(function(){
             $.ajax({
                      type: "POST",
                      data: {id: id},
                      dataType: 'json',
                      url: base_url + 'admin/orders/check_classification/',
                      success: function (data) {
                     if (data != "" && data.status == "success") {
                        var anchor = ' <a href='+base_url +'img/uploads/classification/classification_'+data.id+'.xls class="btn btn-default btn-sm no-mrgn">'+view_classification+'</a>';
            anchor += '<a href="'+reg_url+'" class="btn btn-default btn-sm no-mrgn" data-attr="regenrate_classified" data-id="'+data.id+'" id="classified_imgss" onclick="if (confirm(&quot;Are you sure you want to regenrate&quot;)) { return true; } return false;">'+reg_classification+'</a>';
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
            var reg_shipping = "<?php echo $this->Custom->langSettings('ORDER_BUTTON_REGENERATE_SHIPPING', $setlanguage);?>";
            var view_shipping = "<?php echo $this->Custom->langSettings('ORDER_BUTTON_VIEW_SHIPPING', $setlanguage);?>";
           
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
            alert("Something went wrong. Please try again later.");
        }
                                       }
             });

            }, 3000);              
   
    });
         
        
        
//processing

</script>
<script>
$(document).on("click",".print_order",function(){
    // alert(1);
    var filepath = "<?php echo $print_order_path;?>";
    var id = "<?php echo $order['id'];?>";   
         $.ajax({
                      type: "POST",
                      data: {id: id},
                      dataType: 'json',
                      url: base_url + 'admin/orders/print_order/'+id,
                      success: function (data) {
                     if (data != "" && data.status == "success") {
                        // alert(1);
                      window.open(filepath, '_blank');
        }
       
                                       }
             });
   
});

$(document).on("click",".next_status",function(){
    var status = "<?php echo $nextstatus;?>";  
           var order_id = "<?php echo $order['id'];?>"; 
            if($(this).attr("data-attr") == 1)
            {
                alert("There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.");
                return false;
            }
            var r = confirm("Are you sure to move the next step?");

            if (r == true) {
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                    data: {status: status},
                    success: function (data) {
                        alert('Order status changed successfully!!');
                        location.reload();
                        //$('#changeorderstatus').html(data);
                        //$("#changeorderstatus").modal('show');
                    }
                });
            }
   
});


$(document).on("click",".extraparams",function(){
           var  lotid = $("#enterlotid").val();  
           var order_id = "<?php echo $order['id'];?>"; 
            if(lotid == '')
            {
                alert("Please Enter a Lot Id");
                return false;
            }
            $.ajax({
                method: "POST",
                url: base_url + "admin/orders/enterLotId/" + order_id,
                data: {lotid: lotid},
                success: function (data) {
                    if(data == 1){
                         alert('LotId Assigned successfully!');
                    }
                    else
                    { 
                        alert("LotId did't assigned, Please try again");
                    }
                    location.reload();
                    //$('#changeorderstatus').html(data);
                    //$("#changeorderstatus").modal('show');
                }
            });
   
});


$(document).on("click",".minusrow",function(){
           var removeid = $(this).attr("data-attr");;  
           var order_id = "<?php echo $order['id'];?>"; 
           var r = confirm("Are you sure ?");
           if (r == true) {
            $.ajax({
                method: "POST",
                url: base_url + "admin/orders/removeLotId/" + order_id,
                data: {lotid: removeid},
                success: function (data) {
                    if(data == 1){
                         alert('LotId Removed successfully!');
                    }
                    else
                    { 
                        alert("LotId did't removed, Please try again");
                    }
                    location.reload();
                    //$('#changeorderstatus').html(data);
                    //$("#changeorderstatus").modal('show');
                }
            });
        }
   
});

</script>

