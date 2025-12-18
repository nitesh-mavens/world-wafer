<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RecipeGroup[]|\Cake\Collection\CollectionInterface $recipeGroups
 */
use Cake\Core\Configure;
?>

<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="top-buttons pull-left">
          <ul class="no-padding">
          <li class="btn btn-sm btn-white new-button"><i class="fa fa-tencent-weibo"></i><?= $this->Html->link(__($this->Custom->getLangSettings('RECIPE_GROUP_CREATE_TITLE',$langarray)), ['action' => 'add']) ?></li>
          </ul>
         </div>
            
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('RECIPE_GROUP_LISTING_TITLE',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                         </h5>
                </div>
                <div class="ibox-content"> 
                    <div class="row">
                        <div class="col-sm-6"> </div>
                        <div class="col-sm-6"><div class="filter-search">
                            <label>                  
                                <input type="text" class="form-control input-sm" id="filter" placeholder ="Search">
                            </label></div>
                        </div>
                    </div>
                    <div class="table-responsive">
                    <table class="footable table table-striped table-bordered"  data-page-size="50" data-filter=#filter>
                        <thead>
                            <tr>
                               
                                <!--th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_SR_NO',$langarray) ?>
                                </th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_ID',$langarray) ?>
                                </th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_INCLUDED',$langarray) ?>
                                </th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet">
                                     <?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE', $langarray) ?>                                                
                                </th>
                                 <th scope="col" data-sort-ignore="true" data-hide="phone,tablet">
                                     <?= $this->Custom->getLangSettings('COMMON_CREATED_DATE',$langarray) ?>
                                </th>                               
                                <th scope="col" data-sort-ignore="true"  data-hide="phone,tablet" class="actions">
                                    <?= $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray) ?>
                                    <?= $this->Custom->getLangSettings('COMMON_ACTIONS', $textlangarray) ?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 50) + 1 : 1;
                           
                            $count =  count($groupData);
                            if(!empty($count >0 )){
                           
                            foreach ($groupData as $recipeGroup):
                              
                               $html = '';
                              
                                foreach(array_reverse($recipeGroup['recipe']) as $recipegroup){
                                  $html .= $recipegroup['recipe_name'] ? $recipegroup['recipe_name'] : '' ;
                                  $html .= '<br>';
                                }

                              
                                ?>
                                <tr>
                                    <!--td><?= $this->Html->link($i, ['controller' => 'Recipes', 'action' => 'view', $recipeGroup->id]) ?></td-->
                                    <td><?= h($recipeGroup['groupname']) ?></td>
                                    
                                    <td><?= $html ?></td>
                                    <td><?= h($recipeGroup['wafer_type'])?></td>
                                    <td><?php 
                                    $date = new DateTime($recipeGroup['created']);
                                     echo $date->format('m/d/Y');?> </td>
                                    <td class="actions">
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $recipeGroup['recipe_group_id']],['escape'=>false]) ?>
                                        <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $recipeGroup->id],['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $recipeGroup->recipe_name)]) ?>
                                   <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'recipe_delete','id' => $recipeGroup['recipe_group_id']]) ?>
                                  <?php if(in_array($recipeGroup['recipe_group_id'], $recipe_group_history)){
                                            if($valsCount[$recipeGroup['recipe_group_id']] > 1){
                                                $latestRecordId = $this->Custom->getLatestHistoryRecordId($recipeGroup['recipe_group_id'],'recipe_group_id','RecipeGroupHistory');
                                                echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$recipeGroup['recipe_group_id'],$latestRecordId],['escape'=>false , 'class' => 'history']); 
                                            }
                                        }?>
                                    </td>
                                </tr>
                                <?php
                                $i++;
                                endforeach; }else{
                            ?><tr><td colspan="10">No record found</td></tr>
                           <?php } ?>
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
    <!--div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
    </div-->
</div>
<script>
    $(document).ready(function () {
        $('.footable').footable({'ordering' : false});
        //$('.footable2').footable();
        $(".recipe_delete").on("click",function(e){
            e.preventDefault();
            var recipe_id = $(this).attr("id");
        
            swal({
                text: "Are you sure you want to delete ?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    var count = $('.footable tbody tr').length;
                    $.ajax({
                         type: "post",
                         url: base_url + "/admin/recipeGroups/delete/" + recipe_id,
                         //data: 'recipeArray=' + recipeArray,
                         success: function (data) {
                            if(data == 'success'){
                                setTimeout(function(){
                                    //alert('Recipe Group Added Successfully.');
                                    swal({
                                        text: "Recipe Group Deleted Successfully.",
                                        icon: "success",
                                    })
                                    .then(function(value){
                                        location.reload();
                                    });
                                    //location.reload();
                                }, 1000);

                                if(count < 1){
                                    $('.footable tbody').append('<tr><td colspan="10">No record found</td></tr>');
                                }
                            }else{
                                swal({
                                    text: "Unable to delete. Please try again.",
                                    icon: "warning",
                                })
                                //alert('Unable to delete. Please try again.');
                            }                        
                        }
                    });
                } 
            });
        }) 
    });
</script>
