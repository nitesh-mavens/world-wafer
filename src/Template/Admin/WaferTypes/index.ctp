<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\WaferType[]|\Cake\Collection\CollectionInterface $waferTypes
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
           <!-- <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link($this->Custom->langSettings('WAFER_TYPE_CREATE_TITLE',$setlanguage), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('WAFER_TYPE_LISTING_TITLE',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                            <div class="row margin-bottom zero-padding">
                                <div class="col-md-4"> 
                                    <?php
                                        if(isset($searchedwafersiteid)){
                                            $searchedwafersiteid =  $searchedwafersiteid;
                                        } else {
                                            $searchedwafersiteid =  '';
                                        }
                                    ?> 
                                    <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchedwafersiteid, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                </div>
                                <div class="col-lg-2 col-md-9 text-right top-margin">
                                    <?php echo $this->Form->button($this->Custom->langSettings('TOOL_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('TOOL_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                                    <?php echo $this->Html->link($this->Custom->langSettings('TOOL_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), array('controller' => 'WaferTypes', 'action' => 'index','?'  => ['site_id' => '']), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('TOOL_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage))); ?>

                                    <?= $this->Form->end() ?>
                                </div>

                            </div>
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col"><?= $this->Custom->langSettings('COMMON_SR_NO',$setlanguage) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('WAFER_TYPE_PART_NUMBER',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('WAFER_TYPE_FIELD_COST',$setlanguage) ?></th>
                                <?php //if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                <!--<th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('COMMON_ORGANIZATION',$setlanguage)) ?></th> -->  
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage)) ?></th> 
                                <?php //} ?>
                                <!--<th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('WAFER_TYPE_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('WAFER_TYPE_ACTIONS', $setlanguage) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                            foreach ($waferTypes as $waferTypes): ?>
                                <tr>
                                    <!--td><?= $this->Html->link($i, ['controller' => 'wafer-types', 'action' => 'view', $waferTypes->id]) ?></td-->
                                    <td><?= h($waferTypes->wafer_type) ?></td>
                                    <td><?= h(($waferTypes->waferid) ? $waferTypes->waferid : "--") ?></td>
                                    <td> <?= $waferTypes->site->currency_symbol.''.$waferTypes->cost ?></td>
                                    <?php //if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                   <!-- <td><?= h($waferTypes->business_unit->name) ?></td> -->
                                    <td><?= h($sites[$waferTypes->site_id]) ?></td> 
                                    <?php // } ?>
                                    <!--<td><?= h(($waferTypes->status == 1) ? "Inactive" : "Active") ?></td>-->
                                    <td class="actions">
                                    <?php  // if($waferTypes->site_id == $selectedSites || in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                        <?php // if($waferTypes->organization == $user['business_unit']){
                                            //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $waferTypes->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $waferTypes->wafer_type)]);
                                        if((in_array($user['user_role_id'], Configure::read('wafer_type_access')) && $waferTypes->site_id == $selectedSites) || in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { 
                                                echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $waferTypes->id],['escape'=>false]);
                                                if($view_only != 2){  echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'wafertype_delete','id' => $waferTypes->id]);}
                                                if(in_array($waferTypes->id, $wafer_type_history)){
                                                    if($valsCount[$waferTypes->id] > 1){
                                                        $latestRecordId = $this->Custom->getLatestHistoryRecordId($waferTypes->id,'wafer_type_id','WaferTypeHistory');

                                                        echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$waferTypes->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                                                    }
                                                }
                                            } 
                                      // }?>
                                         <?php // } ?>  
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
        $(".wafertype_delete").on("click",function(e){
            e.preventDefault();
            var wafertype_id = $(this).attr("id");
            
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
                        url: base_url + "/admin/wafer-types/delete/" + wafertype_id,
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