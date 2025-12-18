<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\MeasurementTypeValue[]|\Cake\Collection\CollectionInterface $measurementTypeValues
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
           <!-- <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link(__($this->Custom->getLangSettings('MEASUREMENT_TYPE_VALUE_CREATE_TITLE', $langarray)), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= __($this->Custom->getLangSettings('MEASUREMENT_TYPE_UNITS_LISTING_TITLE', $langarray)) ?></h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col" data-sort-ignore="true"><?php echo $this->Custom->getLangSettings('COMMON_SR_NO',$langarray);
                            ?></th-->
                                <?php /* if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray)) ?></th>
                                <?php } */ ?>
                                 <th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $langarray)) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES', $langarray)) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= __($this->Custom->getLangSettings('MEASUREMENT_TYPE_UNIT_ACTIONS',$langarray)) ?><?= $this->Custom->getLangSettings('MEASUREMENT_TYPE_UNIT_ACTIONS', $textlangarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                            foreach ($measurementTypeValues as $measurementTypeValues): ?>
                                <tr>
                                    <!--td><?= $i //$this->Html->link($i, ['controller' => 'measurement-type', 'action' => 'view', $measurementType->id]) ?></td-->
                                    <?php /* if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                                    <td><?= h($measurementTypeValues->business_unit->name) ?></td>
                                    <?php } */ ?>
                                    <td><?= h($measurementTypeValues->measurement_type->measurement_type_name) ?></td>
                                    <td><?= h($measurementTypeValues->measurement_unit) ?></td>
                                  
                                    <td class="actions">
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $measurementTypeValues->id],['escape'=>false]) ?>
    <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $measurementTypeValues->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $measurementTypeValues->measurement_type_name)]) ?>
 <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'measurement_val_del','id' => $measurementTypeValues->id]) ?>
                                        <?php if(in_array($measurementTypeValues->id, $measurement_type_value_history)){
                                            if($valsCount[$measurementTypeValues->id] > 1){
                                                $latestRecordId = $this->Custom->getLatestHistoryRecordId($measurementTypeValues->id,'measurement_type_value_id','MeasurementTypeValuesHistory');
                                                echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$measurementTypeValues->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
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
        $(".measurement_val_del").on("click",function(e){
            e.preventDefault();
            var measurement_id = $(this).attr("id");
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
                        url: base_url + "/admin/measurement-type-values/delete/" + measurement_id,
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