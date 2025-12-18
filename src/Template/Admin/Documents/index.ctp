<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Document[]|\Cake\Collection\CollectionInterface $documents
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
  <?php $user = $this->request->session()->read('Auth.User');  ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <?php /* if (in_array($user_main_role_id, Configure::read('document_access'))) { ?>
            <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-files-o"></i><?= $this->Html->link($this->Custom->getLangSettings('DOCUMENT_CREATE_TITLE',$langarray), ['action' => 'add']) ?></li>
            </ul>
           </div>
            <?php } */?>
            <div class="ibox float-e-margins doc-mar-bott">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('DOCUMENT_LISTING_TITLE',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                   <div class="table-responsive">
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_SR_NO',$langarray) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_TYPE',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_UPLOAD',$langarray) ?></th>
                                <!--<th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>-->
                                <?php if (in_array($user_main_role_id, Configure::read('document_access'))) { ?>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('DOCUMENT_ACTIONS',$langarray) ?><?= $this->Custom->getLangSettings('DOCUMENT_ACTIONS', $textlangarray) ?></th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
      <?php  $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1; foreach ($documents as $document): ?>
            <tr>
                <!--td><?= $this->Html->link($i, ['controller' => 'documents', 'action' => 'view', $document->id]) ?></td-->
                <td><?php  echo $document->documents_category->category; ?></td>
                <!-- <td> <?= $this->Html->link('<i class="fa fa-download">'.h($document->document).'</i>', ['controller' => 'Documents', 'action' => 'download', '?' => array('film_type' => $document->film_type, 'document' => $document->document)],['escape'=>false,'title'=>'Download']); ?></td> -->
                <td><?php echo $this->Html->link('<i class="fa fa-download"></i>', ['controller' => 'Documents', 'action' => 'download', '?' => array('film_type' => $document->film_type, 'document' => $document->document)],['escape'=>false,'title'=>'Download']);
                echo $this->Html->link($document->document, ['controller' => 'Documents', 'action' => 'openDocInBrowser', '?' => array('film_type' => $document->film_type,'document' => $document->document)], ['escape' => false, 'title' => 'Open','target' => '_blank']); ?></td>
                <!--<td><?= h(($document->status == 1) ? "Inactive" : "Active") ?></td>-->
                <?php if (in_array($user_main_role_id, Configure::read('document_access'))) { ?>
                <td class="actions">
                      
                    <?php //$this->Html->link(__('View'), ['action' => 'view', $document->id]) ?>
                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $document->id],['escape'=>false]) ?>
                    <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $document->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $document->document)]) ?>
                    <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'document_delete','id' => $document->id]) ?>
                    
                    <?php if(in_array($document->id, $document_history)){
                        if($valsCount[$document->id] > 1){
                            $latestRecordId = $this->Custom->getLatestHistoryRecordId($document->id,'document_id','DocumentHistory');
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$document->id,$latestRecordId],['escape'=>false , 'class' => 'document_history']); 
                        }    
                    }?>
                </td>
                <?php } ?>
            </tr>
            <?php $i++; endforeach; ?>
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="12">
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
<script>
     $(document).ready(function () {
        $('.footable').footable({'ordering' : false});
        //$('.footable2').footable();
        $(".document_delete").on("click",function(e){
            e.preventDefault();
            var doc_id = $(this).attr("id");
        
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
                        url: base_url + "/admin/documents/delete/" + doc_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                           location.reload();
                        }
                    });
                } 
            });
         }) 
     });
</script>