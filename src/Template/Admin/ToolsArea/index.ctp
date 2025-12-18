<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ToolsArea[]|\Cake\Collection\CollectionInterface $toolsArea
 */
use Cake\Core\Configure;
?>

<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <!-- <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link($this->Custom->langSettings('TOOL_AREA_CREATE_TITLE',$setlanguage), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('TOOL_AREA_LISTING_TITLE',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                        <div class="row margin-bottom zero-padding">
                            <!-- Department search filter chahat -->
                            <div class="col-md-4">
                                <div class="form-arrow">
                                    <?php
                                        if(isset($searchtoolsiteid)){
                                            $searchtoolsiteids =  $searchtoolsiteid;
                                        } else {
                                            $searchtoolsiteids =  '';
                                        }
                                    ?> 
                                    <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchtoolsiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                </div>    
                            </div>
                            <?php
                            $style = "none";
                            if(!empty($searchtoolsiteids) || $searchtoolsiteids != ''){
                                $style = "";
                            } ?>           
                            <!-- <div class="col-md-4" id="toolsareasearch" style="display:<?= $style ?>">                             
                                <div class="form-arrow">
                                    <?php
                                    if(isset($searchtoolarea)){
                                        $valtoolarea =  $searchtoolarea;
                                    }
                                    else {
                                        $valtoolarea =  '';
                                    }
                                    ?> 
                                    <?php echo $this->Form->control('toolarea', ['required'=>false,'options'=>$gettoolArea,'class' => 'form-control' ,'value' => $valtoolarea, 'label' => false,'empty'=>$this->Custom->langSettings('TOOL_AREA_FIELD_TOOL_AREA',$setlanguage)]); ?>
                                </div>     
                            </div>  -->
                            <div class="col-md-4 text-right top-margin">
                                <?php echo $this->Form->button($this->Custom->langSettings('DEPARTMENT_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('DEPARTMENT_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                                <?php echo $this->Html->link($this->Custom->langSettings('DEPARTMENT_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), array('controller' => 'tools-area', 'action' => 'index','?'  => ['site_id' => '']), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('DEPARTMENT_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage))); ?>

                                <?= $this->Form->end() ?>

                            </div>
                        </div>
                                            
                   <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col"><?= $this->Custom->langSettings('COMMON_SR_NO',$setlanguage) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('TOOL_AREA_FIELD_TOOL_AREA',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('TOOL_AREA_FIELD_DESCRIPTION',$setlanguage) ?></th>
                              <?php  //if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                <!--<th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('COMMON_ORGANIZATION',$setlanguage)) ?></th>--> 
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage)) ?></th> 
                                <?php //}?>
                                <!--<th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('TOOL_DESCRIPTION_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('TOOL_DESCRIPTION_ACTIONS', $setlanguage) ?></th>
                            
                            </tr>
                        </thead>
                        <tbody>
                            <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                            $count =  count($toolsArea);
                            if(!empty($count >0 )){
                            foreach ($toolsArea as $toolsArea): ?>
                                <tr>
                                    <!--td><?= $this->Html->link($i, ['controller' => 'tools-area', 'action' => 'view', $toolsArea->id]) ?></td-->
                                    <td><?= h($toolsArea->area) ?></td>
                                    <td><?= h($toolsArea->description) ?></td>
                                    <?php  //if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                    <!--<td><?= h($toolsArea->organization->name) ?></td>-->
                                    <td><?= h($sites[$toolsArea->site_id]) ?></td>
                                    <?php //} ?>
                                    <!--<td><?= h(($toolsArea->status == 1) ? "Inactive" : "Active") ?></td>-->
                                    <td class="actions">
                                    <?php  // if($toolsArea->site_id == $selectedSites || in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $toolsArea->id],['escape'=>false]) ?>
                                        <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $toolsArea->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $toolsArea->area)]) ?>
                                        <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'toolarea_delete','id' => $toolsArea->id]);} ?>
                           <?php if(in_array($toolsArea->id, $tools_area_history)){
                                    if($valsCount[$toolsArea->id] > 1){
                                        $latestRecordId = $this->Custom->getLatestHistoryRecordId($toolsArea->id,'tools_area_id','ToolsAreaHistory');
                                        echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$toolsArea->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                                    }
                                }?>
                                <?php // } ?>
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
        
        $(document).on('change', '#site-id', function () {
            var dInput = $(this).val();
            if (dInput == ""){
                $("#toolsareasearch").hide();
            }
            $.ajax({
                type: "post",
                url: base_url + "admin/tools-area/ajax-get-tools-area",
                data: 'id=' + dInput,
                success: function (data) {
                    if(data){
                        $("#toolsareasearch").show();        
                        $("#toolarea").html(data);
                        $("#toolarea").prepend('<option value="" selected>Please Select Tools Area</option>');                   
                    }
                    
                }
            });  
        });
        
        $('.footable').footable({'ordering' : false});
        //$('.footable2').footable();
        $(".toolarea_delete").on("click",function(e){
            e.preventDefault();
            var area_id = $(this).attr("id");
            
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
                        url: base_url + "/admin/tools-area/delete/" + area_id,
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