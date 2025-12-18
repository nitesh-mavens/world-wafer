<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\MeasurementType[]|\Cake\Collection\CollectionInterface $measurementType
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <!--<div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link(__($this->Custom->getLangSettings('MEASUREMENT_TYPE_CREATE_TITLE', $langarray)), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('MEASUREMENT_TYPE_LISTING_TITLE', $langarray) ?> </h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col"><?php echo $this->Custom->getLangSettings('COMMON_SR_NO',$langarray);
                            ?></th-->
                                <?php /* if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray)) ?></th>
                                <?php } */?>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= __($this->Custom->getLangSettings('MEASUREMENT_TYPE_ACTION',$langarray)) ?><?= $this->Custom->getLangSettings('MEASUREMENT_TYPE_ACTION', $textlangarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                            foreach ($measurementType as $measurementType): ?>
                                <tr>
                                    <!--td><?= $i //$this->Html->link($i, ['controller' => 'measurement-type', 'action' => 'view', $measurementType->id]) ?></td-->
                                    <?php /*if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                                    <td><?= h($measurementType->business_unit->name) ?></td>
                                    <?php } */?>
                                    <td><?= h($measurementType->measurement_type_name) ?></td>
                                   
                                    <td class="actions">
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $measurementType->id],['escape'=>false]) ?>
    <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $measurementType->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $measurementType->measurement_type_name)]) ?>
<?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'measurement_type_delete','id' => $measurementType->id]) ?>
                                        <?php if(in_array($measurementType->id, $measurement_type_history)){
                                            if($valsCount[$measurementType->id] > 1){
                                                $latestRecordId = $this->Custom->getLatestHistoryRecordId($measurementType->id,'measurement_type_id','MeasurementTypeHistory');
                                                echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$measurementType->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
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
        $(".measurement_type_delete").on("click",function(e){
            e.preventDefault();
            var measurement_type_id = $(this).attr("id");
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
                        url: base_url + "/admin/measurement-type/delete/" + measurement_type_id,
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
