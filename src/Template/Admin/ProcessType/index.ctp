<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessType[]|\Cake\Collection\CollectionInterface $processType
 */
use Cake\Core\Configure;
$imecid = rtrim(implode(',',$imec_id),',');
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
           <!-- <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link(__($this->Custom->getLangSettings('PROCESS_TYPE_CREATE_TITLE',$langarray)), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?php echo $this->Custom->getLangSettings('PROCESS_TYPE_LISTING_TITLE',$langarray);
                            ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                        <div class="row margin-bottom zero-padding">
                            <div class="col-md-4">
                                <div class="form-arrow">
                                    <?php
                                        if(isset($searchptypesiteid)){
                                            $searchptypesiteids =  $searchptypesiteid;
                                        } else {
                                            $searchptypesiteids =  '';
                                        }
                                    ?> 
                                    <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchptypesiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                </div>    
                            </div>
                            <div class="col-md-4 text-right top-margin">
                                <?php echo $this->Form->button($this->Custom->getLangSettings('DEPARTMENT_LISTING_SEARCH_BUTTON',$langarray), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangSettings('DEPARTMENT_LISTING_SEARCH_BUTTON', $helptextlangarray)]); ?>
                                <?php echo $this->Html->link($this->Custom->getLangSettings('DEPARTMENT_LISTING_CLEAR_SEARCH_BUTTON',$langarray), array('controller' => 'process-type', 'action' => 'index','?'  => ['site_id' => '']), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('DEPARTMENT_LISTING_CLEAR_SEARCH_BUTTON', $helptextlangarray))); ?>

                                <?= $this->Form->end() ?>

                            </div>
                        </div>
                                            
                   <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col" data-sort-ignore="true"><?php echo $this->Custom->getLangSettings('COMMON_SR_NO',$langarray);
                            ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray)) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('PROCESS_TYPE_FIELD_DESCRIPTION',$langarray)) ?></th>
                                <?php if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                                <!--    <th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray)) ?></th> -->
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray)) ?></th> 
                                <?php } 
                                $toolowner = "block";
                                if(in_array($selectedSites, $imec_id) == true){
                                    $toolowner = "none";
                                }?>
                                <?php 
                                if($searchptypesiteids == '' || in_array($selectedSites, $imec_id)|| (is_array($searchptypesiteid) && in_array($imecid,$searchptypesiteid))){ 
                                    ?>
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('LOT_TURN',$langarray)) ?>
                                <br><?php echo "(Cost Per Lot Turn: ".$lot_turn_value.")"; ?>
                                </th>
                                <?php } ?>
                                <!--<th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('COMMON_STATUS',$langarray)) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= __($this->Custom->getLangSettings('PROCESS_AREA_ACTIONS',$langarray)) ?><?= $this->Custom->getLangSettings('PROCESS_AREA_ACTIONS', $textlangarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                            //pr($processType);
                            foreach ($processType as $processType): ?>
                                <tr>
                                    <!--td><?= $this->Html->link($i, ['controller' => 'process-type', 'action' => 'view', $processType->id]) ?></td-->
                                    <td><?= h($processType->process_type) ?></td>
                                    <td><?= h($processType->description) ?></td>
                                    <?php if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                                  <!--  <td><?= h($processType->business_unit->name) ?></td> -->
                                    <td><?= h($sites[$processType->site_id]) ?></td>
                                    <?php } ?>
                                   <?php  if($searchptypesiteids == '' || in_array($selectedSites, $imec_id) || (is_array($searchptypesiteid) && in_array($imecid,$searchptypesiteid))){ 
                                    ?>
                                    <td><?= h($processType->cost) ?></td> 
                                    <?php } ?>
                                    <!--<td><?= h(($processType->status == 1) ? "Inactive" : "Active") ?></td>-->
                                    <td class="actions">
                                    <?php  if($processType->site_id == $selectedSites || in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $processType->id],['escape'=>false]) ?>
                                        <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $processType->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $processType->process_type)]) ?>
                                        <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'processtype_delete','id' => $processType->id]) ?>
                                        <?= $this->Html->link(__('<i class="fa fa-refresh" aria-hidden="true" title="Regenerate Recipe Name"></i>'), ['action' => ''],['escape'=>false , 'class' => 'process_type_id','id' => $processType->id]) ?>          
                                        <?php if(in_array($processType->id, $process_type_history)){
                                            if($valsCount[$processType->id] > 1){
                                                $latestRecordId = $this->Custom->getLatestHistoryRecordId($processType->id,'process_type_id','ProcessTypeHistory');
                                                echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$processType->id,$latestRecordId],['escape'=>false , 'class' => 'process_type_history']); 
                                            }   
                                        }?>
                            <?php  }  ?>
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
        $(".processtype_delete").on("click",function(e){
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
                        url: base_url + "/admin/process-type/delete/" + doc_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                            location.reload();
                        }
                    });
                } 
            });
        }) 
     
        $(".process_type_id").on("click",function(e){
            e.preventDefault();
            var id = $(this).attr("id");
            swal({
                text: "Are you sure you want to regenerate the recipe name?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/recipes/change-recipe-name/" + id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                            if(data == 0)
                            {  
                                swal({
                                    text: "This process type does not have any recipes.",
                                    icon: "warning",
                                })
                                .then(function(value){
                                    location.reload();
                                });
                                //alert("This process type does not have any recipes.");
                            }
                            else
                            {
                                swal({
                                    text: data+ " recipes are renamed successfully !",
                                    icon: "success",
                                })
                                .then(function(value){
                                    location.reload();
                                });
                                //alert(data+ " recipes are renamed successfully !");
                            }
                            //location.reload();
                        }
                    });
                    location.reload();
                } 
            });
        }) 
    });
     
    
</script>