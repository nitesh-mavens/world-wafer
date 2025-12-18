<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\BusinessUnit[]|\Cake\Collection\CollectionInterface $businessUnits
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('LISTING_BUSINESS_EUV_TOOL',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
           
                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SEARCH_FROM_DATE',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('SEARCH_TO_DATE',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('BUSINESS_EVU_TOOL_TIME_HOURS',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('BUSINESS_EVU_TOOL_TIME_COST',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('ORGANIZATION_ACTIONS',$langarray) ?><?= $this->Custom->getLangSettings('ORGANIZATION_ACTIONS', $textlangarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
         <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
         $count =  count($euv_tools);
         if(!empty($count >0 )){
          foreach ($euv_tools as $euv_tool): ?>
            <tr>
                <td><?= h($euv_tool->Bu->name) ?></td>
                <td><?= h(date('m/d/Y', strtotime($euv_tool->date_from))) ?></td>
                <td><?= h(date('m/d/Y', strtotime($euv_tool->date_to))) ?></td>
                <td><?= h($euv_tool->euv_tool_time_hours) ?></td>
                <td><?= h($euv_tool->euv_tool_time_cost) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $euv_tool->id],['escape'=>false]) ?>
                     <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'organization_delete','id' => $euv_tool->id]) ?>
                    <?php
                    if (in_array($euv_tool->id, $euv_tools_history)) { 
                        if ($valsCount[$euv_tool->id] > 1) {
                            $latestRecordId = $this->Custom->getLatestHistoryRecordId($euv_tool->id, 'business_euv_tool_id', 'BusinessEuvToolHistory');
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history', $euv_tool->id, $latestRecordId], ['escape' => false, 'class' => 'history']);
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
                        url: base_url + "/admin/business-euv-tools/delete/" + organization_id,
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