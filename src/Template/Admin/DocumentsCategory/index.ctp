<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DocumentsCategory[]|\Cake\Collection\CollectionInterface $documentsCategory
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>

<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
           <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link($this->Custom->getLangSettings('DOCUMENT_FIELD_UPLOAD',$langarray), ['action' => 'documentCategoryUpload']) ?></li>
            </ul>
           </div>           
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <div class="col-12">
                        
                    <h5><?= $this->Custom->getLangSettings('DOCUMENT_CATEGORY_LISTING_TITLE',$langarray) ?></h5>
                     <!--?= $this->Html->link($this->Custom->getLangSettings('DOCUMENT_FIELD_UPLOAD',$langarray), array('controller' => 'DocumentsCategory', 'action' => 'documentCategoryUpload'), array('class' => 'btn btn-primary pull-right','style'=>"margin-top:-8px;")); ?-->
                </div>
                
            </div>
                <div class="ibox-content">
					<div class="table-responsive">
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col" data-sort-ignore="true" ><?= $this->Custom->getLangSettings('COMMON_SR_NO',$langarray) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('DOCUMENT_CATEGORY_FIELD_CATEGORY',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('DOCUMENT_CATEGORY_FIELD_DESCRIPTION',$langarray) ?></th>
                                <?php if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray)) ?></th>
                                <?php } ?>
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('ORDER_VIEW_HEADING_DOCUMENT',$langarray)) ?></th>
                                <!--<th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('DOCUMENT_CATEGORY_ACTIONS',$langarray) ?><?= $this->Custom->getLangSettings('DOCUMENT_CATEGORY_ACTIONS', $textlangarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                              
                            foreach ($documentsCategory as $documentsCategory): 
                           ?>

                                <tr>
                                    <!--td><?= $this->Html->link($i, ['controller' => 'documents-category', 'action' => 'view', $documentsCategory->id]) ?></td-->
                                    <td><?= h($documentsCategory->category) ?></td>
                                    
                                    <td><?= h($documentsCategory->description) ?></td>
                                    <?php if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                                    <td><?= h($documentsCategory->business_unit->name) ?></td>
                                    <?php } ?>
                                    <!--<td><?= h(($documentsCategory->status == 1) ? "Inactive" : "Active") ?></td>-->
                                    <td><?php $document_file=(isset($documentsCategory['document_category_files']))?  $documentsCategory['document_category_files']:"";   ?><?php foreach($document_file as $filename){ ?>
                                        <a href="<?= $url?>img/uploads/documentcategory/<?=$filename['document_name']?>"download><?= $filename['document_name']?></a><br>
                                        
                                    <?php  }?> </td>
                                    <td class="actions">
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $documentsCategory->id],['escape'=>false]) ?>
    <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $documentsCategory->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $documentsCategory->category)]) ?>
   <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'document_cat_delete','id' => $documentsCategory->id]) ?>
                                           
                                    <?php if(in_array($documentsCategory->id, $document_category_history)){
                                            if($valsCount[$documentsCategory->id] > 1){
                                                $latestRecordId = $this->Custom->getLatestHistoryRecordId($documentsCategory->id,'documents_category_id','DocumentsCategoryHistory');
                                                echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$documentsCategory->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                                            }   
                                        }?>
                                    </td>
                                </tr>
    <?php $i++;
endforeach; ?>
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
        $(".document_cat_delete").on("click",function(e){
            e.preventDefault();
            var document_cat_id = $(this).attr("id");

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
                        url: base_url + "/admin/documents-category/delete/" + document_cat_id,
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