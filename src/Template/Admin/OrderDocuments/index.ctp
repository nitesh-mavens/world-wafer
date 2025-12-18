<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\OrderDocument[]|\Cake\Collection\CollectionInterface $orderDocuments
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="top-buttons pull-left">
            <ul class="no-padding">
            <!-- <li class="btn btn-sm btn-white new-button"><?= $this->Html->link(__('Add New Document'), ['action' => 'add']) ?></li> -->
            
            </ul>
           </div>
           <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('DOCUMENT_NAME_LISTING',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
           
                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_VIEW_TITLE_DOCUMENT_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('USER_FIELD_USER_ROLE',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('SITE_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('SITE_ACTIONS', $setlanguage) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                        $count =  count($orderDocuments);
                        //echo "<pre>"; print_r($orderDocuments); exit;
                        if(!empty($count >0 )){
                        foreach ($orderDocuments as $doc): ?>
                            <tr>
                                <td><?= h($doc->document_name) ?></td>
                                <td><?= h($this->Custom->getUserRoles($doc->user_role)) ?></td>
                                <td><?= $this->Custom->modify($doc->order_status) ?></td>
                                
                                <td class="actions">
                                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $doc->id],['escape'=>false]) ?>
                                    <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete',$doc->id],['escape'=>false , 'class' => 'doc_delete','id' => $doc->id]); } ?>
                                </td>
                            </tr>
                            <?php $i++; 
                        endforeach; 
                        }else{ ?>
                        <tr><td colspan="11">No record found</td></tr><?php } ?>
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
        $(".doc_delete").on("click",function(e){
            e.preventDefault();
            var site_id = $(this).attr("id");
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
                        url: base_url + "/admin/order-documents/delete/" + site_id,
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
