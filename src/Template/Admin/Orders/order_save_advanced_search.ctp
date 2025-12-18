<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site[]|\Cake\Collection\CollectionInterface $sites
 */
use Cake\Routing\Router;
?>

<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('ADVANCE_SEARCH_LISTING',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
           
                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('SITE_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('SITE_ACTIONS', $setlanguage) ?></th>
                            </tr>
                        </thead>
                        <tbody>
         <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
         $count =  count($searchData);
         if(!empty($count >0 )){
          foreach ($searchData as $kk=>$data): ?>
            <tr>
                <td><?= h($data['search_name']) ?></td>
                <td class="actions">
                    <a href="<?=Router::url(['controller'=>'orders', 'action'=>'index'],true);?>?<?=$data['search_value'];?>"><i class="fa fa-eye" aria-hidden="true" title="View Order Listing"></i></a>
                   <?php if($view_only != 2){  $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'search_delete','id' => $data['id']]); } ?>
                </td>
            </tr>
            <?php $i++; 
            endforeach; }else{?><tr><td colspan="11">No record found</td></tr><?php } ?>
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
        $(".search_delete").on("click",function(e){
            e.preventDefault();
            var adv_id = $(this).attr("id");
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
                        url: base_url + "/admin/orders/deleteSearch/" + adv_id,
                        dataType: 'json',
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                            if (data.status == "Success") { 
                                swal({
                                    text: "Advanced Search Deleted Successfully.",
                                    icon: "success",
                                })
                                .then(function(value){
                                    location.reload();
                                });
                            }
                        }
                    });
                } 
            });
        }) 
    });
</script>

