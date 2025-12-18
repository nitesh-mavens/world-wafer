<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\CostCalculator[]|\Cake\Collection\CollectionInterface $costCalculator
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
                    <h5><?= $this->Custom->langSettings('COST_CALCULATOR_LISTING_TITLE',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
           
                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('COST_CALCULATOR_TITLE',$setlanguage) ?></th>
                               
                             <!--<th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('ORGANIZATION_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('ORGANIZATION_ACTIONS', $setlanguage) ?></th>
                            </tr>
                        </thead>
                        <tbody>
         <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
         $count =  count($costCalculator);
         if(!empty($count >0 )){
        // echo '<pre>'; print_R($costCalculator);  echo '</pre>';
          foreach ($costCalculator as $costCalc): ?>
            <tr>
                <?php //pr($businessUnit);?>
              
                <td><?= h($costCalc['title']) ?></td>  
                <td class="actions">
                    <?php //$this->Html->link(__('View'), ['action' => 'view', $department->id]) ?>
                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $costCalc['id']],['escape'=>false]) ?>
                     <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'cc_delete','id' => $costCalc['id']]);} ?>
                     <?php if($view_only != 2){
                     if($costCalc['html_type'] == 0) {
                     if($costCalc['ordercreate'] == '0') {
                    echo $this->Html->link(__('<i class="fa fa-telegram create-order" id='.$costCalc['id'].' aria-hidden="true" title="Create Order"></i>'), ['controller' => 'Orders', 'action' => 'add', $costCalc['id'], 'cost_calculator'], ['escape' => false]);
                     }else{
                     ?>
                     <a href="javascript:;" class="crtord"><i class="fa fa-telegram create-order"  aria-hidden="true" title="Create Order"></i></a>
                     <?php
                     
                     }
                     } }
                                ?>
                    <?php /*if(in_array($costCalculator->id, $business_unit_history)){
                        if($valsCount[$costCalculator->id] > 1){
                            $latestRecordId = $this->Custom->getLatestHistoryRecordId($costCalculator->id,'business_unit_id','BusinessUnitHistory');
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$costCalculator->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                        }
                    }*/ ?>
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
        $(".crtord").on("click",function(e){ 
         e.preventDefault();
          swal({
                text: "Some Recipes are in deleted or suggested state. Please resolve them first.",
                icon: "info",
              
            })
            
        });
        $(".cc_delete").on("click",function(e){
            e.preventDefault();
            var cc_id = $(this).attr("id");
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
                        url: base_url + "/admin/cost-calculator/delete/" + cc_id,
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
