<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessType[]|\Cake\Collection\CollectionInterface $processType
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
           <!-- <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link(__($this->Custom->langSettings('PROCESS_TYPE_CREATE_TITLE',$setlanguage)), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?php echo $this->Custom->langSettings('PROCESS_TYPE_LISTING_TITLE',$setlanguage);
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
                                <?php echo $this->Form->button($this->Custom->langSettings('DEPARTMENT_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('DEPARTMENT_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                                <?php echo $this->Html->link($this->Custom->langSettings('DEPARTMENT_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), array('controller' => 'process-type', 'action' => 'index','?'  => ['site_id' => '']), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('DEPARTMENT_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage))); ?>

                                <?= $this->Form->end() ?>

                            </div>
                        </div>
                                            
                   <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col" data-sort-ignore="true"><?php echo $this->Custom->langSettings('COMMON_SR_NO',$setlanguage);
                            ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('PROCESS_AREA_FIELD_TYPE',$setlanguage)) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('PROCESS_TYPE_FIELD_DESCRIPTION',$setlanguage)) ?></th>
                                <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                            <!--    <th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('COMMON_ORGANIZATION',$setlanguage)) ?></th> -->
                               <th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage)) ?></th> 
                                <?php } ?>
                                <!--<th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('COMMON_STATUS',$setlanguage)) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= __($this->Custom->langSettings('PROCESS_AREA_ACTIONS',$setlanguage)) ?><?= $this->Custom->langtextSettings('PROCESS_AREA_ACTIONS', $setlanguage) ?></th>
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
                                    <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                  <!--  <td><?= h($processType->business_unit->name) ?></td> -->
                                    <td><?= h($sites[$processType->site_id]) ?></td> 
                                    <?php } ?>
                                    <!--<td><?= h(($processType->status == 1) ? "Inactive" : "Active") ?></td>-->
                                    <td class="actions">
                                    <?php  if($processType->site_id == $selectedSites || in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $processType->id],['escape'=>false]) ?>
                                        <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $processType->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $processType->process_type)]) ?>
                                        <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'processtype_delete','id' => $processType->id]);  ?>
                                        <?= $this->Html->link(__('<i class="fa fa-refresh" aria-hidden="true" title="Regenerate Recipe Name"></i>'), ['action' => ''],['escape'=>false , 'class' => 'process_type_id','id' => $processType->id]); }?>          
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