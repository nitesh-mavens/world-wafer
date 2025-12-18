<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\BusinessUnit[]|\Cake\Collection\CollectionInterface $businessUnits
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
           <!-- <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link(__($this->Custom->langSettings('ORGANIZATION_TITLE_ADD_UNIT',$setlanguage)), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('ORGANIZATION_LISTING_TITLE',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
           
                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('ORGANIZATION_FIELD_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('ORGANIZATION_FIELD_ABBR_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('ORGANIZATION_FIELD_TELEPHONE',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('ORGANIZATION_FIELD_FAX',$setlanguage) ?></th>
                             <!--<th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('ORGANIZATION_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('ORGANIZATION_ACTIONS', $setlanguage) ?></th>
                            </tr>
                        </thead>
                        <tbody>
         <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
         $count =  count($businessUnits);
         if(!empty($count >0 )){
          foreach ($businessUnits as $businessUnit): ?>
            <tr>
                <?php //pr($businessUnit);?>
              
                <td><?= h($businessUnit->name) ?></td>
                <td><?= h($businessUnit->abbreviated_name) ?></td>
                <td><?= h($businessUnit->Sites['site_name']) ?></td>
                <td><?= h($businessUnit->telephone_number) ?></td>
                <td><?= h($businessUnit->fax_number) ?></td>
                <!--<td><?= h(($businessUnit->status == 1) ? "Inactive" : (($businessUnit->status == 0) ? "Active" : "Suggested")) ?></td>-->   
                <td class="actions">
                    <?php //$this->Html->link(__('View'), ['action' => 'view', $department->id]) ?>
                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $businessUnit->id],['escape'=>false]) ?>
                     <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'organization_delete','id' => $businessUnit->id]); }?>
                    <?php if(in_array($businessUnit->id, $business_unit_history)){
                        if($valsCount[$businessUnit->id] > 1){
                            $latestRecordId = $this->Custom->getLatestHistoryRecordId($businessUnit->id,'business_unit_id','BusinessUnitHistory');
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$businessUnit->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                        }
                    }?>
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
        $(".organization_delete").on("click",function(e){
            e.preventDefault();
            var organization_id = $(this).attr("id");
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
                        url: base_url + "/admin/business-units/delete/" + organization_id,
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

            <!--tr>
                <td><?= $this->Number->format($businessUnit->id) ?></td>
                <td><?= h($businessUnit->name) ?></td>
                <td><?= h($businessUnit->abbreviated_name) ?></td>
                <td><?= h($businessUnit->physical_street_address) ?></td>
                <td><?= h($businessUnit->physical_postal_code) ?></td>
                <td><?= h($businessUnit->physical_state) ?></td>
                <td><?= h($businessUnit->physical_city) ?></td>
                <td><?= h($businessUnit->physical_town) ?></td>
                <td><?= h($businessUnit->shipping_postal_code) ?></td>
                <td><?= h($businessUnit->shipping_state) ?></td>
                <td><?= h($businessUnit->shipping_city) ?></td>
                <td><?= h($businessUnit->shipping_town) ?></td>
                <td><?= h($businessUnit->telephone_number) ?></td>
                <td><?= h($businessUnit->fax_number) ?></td>
                <td><?= h($businessUnit->status) ?></td>
                <td><?= $this->Number->format($businessUnit->created_by) ?></td>
                <td><?= $this->Number->format($businessUnit->modified_by) ?></td>
                <td><?= h($businessUnit->created) ?></td>
                <td><?= h($businessUnit->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $businessUnit->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $businessUnit->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $businessUnit->id], ['confirm' => __('Are you sure you want to delete # {0}?', $businessUnit->id)]) ?>
                </td>
            </tr-->
