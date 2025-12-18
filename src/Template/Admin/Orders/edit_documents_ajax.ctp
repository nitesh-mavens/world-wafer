<?php 

use Cake\Core\Configure;
$po_recived = ($order->po_recived == 1) ? "checked" : "";
$user_main_role_id = $this->request->session()->read('user_main_role_id');
$site_url = Configure::read('site_url');
?>


<div class="wrapper-content-inner animated fadeInRight  padding-top">

<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
                        
                            
                            <div class="porecived">
                            <?php if($view_only != 2){ if(($userRole == '1' || $userRole == '2' || $userRole == '4' || $userRole == '5') && !in_array($order->order_type,$billback_order_type)){ ?>
                                <?php if(($this->request->params['pass'][1]??"") != 'requester'){ ?>
                                <label class="custom-check"><input type="checkbox" <?= $po_recived ?> name="po_recieved" id= <?= $porecive ?> order_id = "<?= $order['id'];?>"><span></span>PO Received ?</label>
                                <?php } ?>
                            <?php } ?> 
                            <?php if(($userRole == '1' || $userRole == '2' || $userRole == '4' || $userRole == '5' || $userRole == '7')){  ?>
                            
                            <?= $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_REQUIRED_DOCUMENT', $langarray), array(), array('id' => 'orderdoc', 'class' => 'btn btn-primary btn-md pull-right', 'style' => 'margin-top: -7px; margin-left: 12px; margin-bottom: 10px;')) ?> 
                            
                            <?php }} ?> 
                        </div>
                        
                        
                        
                        <?php if (count($documents) > 0) { ?>
                            <table class="footable table table-striped table-bordered table-hover childgrid" id = "doc_table" data-page-size="8" data-filter=#filter>
                            <thead>
                            <tr>
                            <th></th>
                            <th scope="col" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_SR_NO', $langarray) ?></th>
                            <th scope="col"><?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_DOCUMENT_NAME', $langarray) ?></th>
                            <th scope="col"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_UPLOAD', $langarray) ?></th>
                            <?php if (in_array($user_main_role_id, Configure::read('track_num_access'))) { ?>
                            <th scope="col"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_TRACKING_NUMBER', $langarray) ?></th>
                                <?php } ?>
                            <th scope="col" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_STATUS', $langarray) ?></th>
                            <th scope="col" colspan="2" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('COMMON_ACTIONS', $langarray) ?><?= $this->Custom->getLangSettings('COMMON_ACTIONS', $textlangarray) ?></th>

                            </tr>
                            </thead>
                            <tbody class= "document_tbody">
                            <?php
                            $doc = 1;
                            foreach ($documents as $document) {
                                $str = "";
                                ?>
                                <tr class = "draggable_tr" data-id = <?=$document['id']?> >
                                    <td class = "addDoc"><span class="drag-icon"></span></td>
                                    <td><?= $doc; ?></td>
                                    <?php 
                                    if(isset($document['site_from']) && isset($document['site_to'])) {
                                        $str = ($document['name'] == "Invoice" || $document['name'] == "Commercial Invoice") ? ' ('.$sites[$document['site_from']] .'->'.$sites[$document['site_to']].')' : "";
                                        
                                    }
                                     ?>
                                    <td><?php echo $document['name'].$str; ?></td>
                                    <td><?php
                                        if (!empty($document['uploaded_document'])) {

                                            $document_arr = explode(',', $document['uploaded_document']);
                                            
                                            foreach ($document_arr as $key => $docs) {
                                                echo '<div class="orderdoc_files">';
                                                $file =  $site_url . 'img/uploads/orders/' . $docs;

                                                $ext = strtolower(pathinfo($docs, PATHINFO_EXTENSION));

                                                echo $this->Html->link('<i class="fa fa-download"></i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $docs)], ['escape' => false, 'title' => 'Download']); ?>

                                                <?php if($ext == 'htm' || $ext == 'html') { ?>
                                                    <a href="<?php echo $file ?>" target="_blank"><?php echo $docs; ?></a>
                                                <?php } else { 



                                                $ext = strtolower(pathinfo($docs, PATHINFO_EXTENSION));
                                                if(($ext == 'xls' || $ext == 'xlsx')){   
                                                    $pdfname = str_replace('xlsx', 'pdf', $docs);
                                                    $pdfname = str_replace('xls', 'pdf', $pdfname);   
                                                    if(file_exists(WWW_ROOT . 'img/uploads/orders/' .$pdfname)){
                                                        echo $this->Html->link($docs, ['controller' => 'Orders', 'action' => 'openDocInBrowser', '?' => array('document' => $pdfname)], ['escape' => false, 'title' => 'Open','target' => '_blank']);
                                                    }else{
                                                        echo $this->Html->link($docs, ['controller' => 'Orders', 'action' => 'openDocInBrowser', '?' => array('document' => $docs)], ['escape' => false, 'title' => 'Open','target' => '_blank']);
                                                    }
                                                }else{
                                                    echo $this->Html->link($docs, ['controller' => 'Orders', 'action' => 'openDocInBrowser', '?' => array('document' => $docs)], ['escape' => false, 'title' => 'Open','target' => '_blank']);
                                                }
                                              
                                              }
                                                
                                                if($view_only != 2){  echo  $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => ''],['escape'=>false , 'class' => 'delete_document_single','id' => "delete_document_single" , 'data-name' => $docs, 'data-id' => $document['id']]);

                                                }
                                                echo '</div>';

                                            }
                                        }
                                        $uploadeddocument = (!empty($document['uploaded_document'])) ? $document['uploaded_document'] : "";
                                        ?>
                                        </td>
                                    <?php   if (in_array($user_main_role_id, Configure::read('track_num_access'))) { ?>
                                    <td class = "track_number_<?=$document['id']?>"><?=$document['tracking_number']?></td>
                                    <?php } ?>
                                    <td><?= $this->Custom->modify($document['status']); ?></td>
                                    <td class="actions">

                                        <?php
                                        if($document['name'] != 'MTA'){if($view_only != 2){ 
                                        if($order['status'] !== 'customer_hold'){


                                        
                                        $userrole = Configure::read('user_role_'.$user_main_role_id);
                                        //if((in_array($document['name'],$userrole)) || (($user['id'] == $order->created_by) && ($document['name'] == 'Pending PO')))
                                        if(($user_main_role_id != 3) || (($user['id'] == $order->created_by) && ($document['name'] == 'Pending PO')))
                                        {
                                            //echo $this->Html->link(__('Upload Document'), ['action' => ''], ['class' => 'uploaddocs', 'data-id' => $document['id']], ['escape' => false]);
                                            echo $this->Html->link(__('<i class="fa fa-cloud-upload" aria-hidden="true" title="Upload Document"></i>'), ['action' => ''], ['escape' => false,'class' => 'uploaddocs', 'data-id' => $document['id']]);

                                            if(($document['name'] == 'Pending PO') && (($document['status'] == 'received')) && ($user_main_role_id != 3)){
                                                //echo $this->Html->link(__('/ Change Document Status'), ['action' => ''], ['class' => 'approvedocs', 'data-id' => $document['id']], ['escape' => false]);
                                                echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Change Document Status"></i>'), ['action' => ''], ['escape' => false,'class' => 'approvedocs', 'data-id' => $document['id']]);  
                                            }
                                        }
                                        else if(($document['name'] == 'Pending PO') && (($document['status'] == 'received')) && (in_array($user_main_role_id,array(1,2,5))))
                                        {
                                            //echo $this->Html->link(__('Change Document Status'), ['action' => ''], ['class' => 'approvedocs', 'data-id' => $document['id']], ['escape' => false]);  
                                            echo $this->Html->link(__('<i class="fa fa-file" aria-hidden="true" title="Change Document Status"></i>'), ['action' => ''], ['escape' => false,'class' => 'approvedocs', 'data-id' => $document['id']]);  
                                        }
                                        else
                                        {
                                            echo "-------";
                                        }  ?>  
                                        <?php echo " "; ?>  
                                        <?php if (in_array($user_main_role_id, Configure::read('track_num_access'))) { ?>  
                                         <?php
                                           
                                            if (!empty($document['uploaded_document'])) { ?>   

                                        <!-- <?= $this->Html->link(__('/ Upload Tracking Number'), ['action' => ''],['escape'=>false , 'class' => 'upload_track_num','id' => "upload_track_num",'data-id' => $document['id']]) ?>    -->
                                        <?= $this->Html->link(__('<i class="fa fa-upload" aria-hidden="true" title="Upload Tracking Number"></i>'), ['action' => ''],['escape'=>false , 'class' => 'upload_track_num','id' => "upload_track_num",'data-id' => $document['id']]) ?>   
                                        <?php } } ?>   
                                         <!-- <?= $this->Html->link(__('/ Delete'), ['action' => ''],['escape'=>false , 'class' => 'delete_document','id' => "delete_document",'data-id' => $document['id']]) ?>    -->
                                        <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => ''],['escape'=>false , 'class' => 'delete_document','id' => "delete_document",'data-id' => $document['id']]); ?>
                                        
                                      <?php  
                                      } // customer hold condition end
                                      }} // mta name cond end
                                        ?>   
                                                                       

                                    </td>
                                    <td>
                                        <?php
                                        if($view_only != 2){
                                                                                                                                                                                                    if($order['id'] !== 'customer_hold'){

                                        if (!empty($document['uploaded_document'])) { ?>
                                        <!-- <?= $this->Html->link(__('Email'), ['action' => ''],['escape'=>false , 'style' => 'padding-left:5px', 'class' => 'btn btn-info btn-xs doc_email','id' => "doc_email",'data-doc' => $uploadeddocument,'data-name' => $document['name']]) ?> -->
                                        <?= $this->Html->link(__('<i class="fa fa-envelope" aria-hidden="true" title="Email"></i>'), ['action' => ''],['escape'=>false , 'style' => 'padding-left:5px', 'class' => 'btn btn-info btn-xs doc_email','id' => "doc_email",'data-doc' => $uploadeddocument,'data-name' => $document['name']]) ?>
                                       <?php } 
                                                                                                                                                } // customer hold condition end
                                       ?> 
                                    </td>

                                </tr>
                                <?php
                                $doc++;
                            }}
                            ?>
                            </tbody>
                            </table>


<script>
$(document).ready(function () {
$('.uploaddocs').on('click', function (e) {
e.preventDefault();
var ids = $(this).attr('data-id');
$("#requiredocid").val(ids);
$("#upload_doc").modal('show');
return false;
});

$('.approvedocs').on('click', function () {

var ids = $(this).attr('data-id');
$("#approvedocid").val(ids);
$("#approve_doc").modal('show');
return false;
});

});
</script>

<?php
} else {
echo "No Records Found";
}
?>
        
                        
                    </div>





    </div>

</div>


</div>