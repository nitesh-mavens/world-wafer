<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $swSampleRequests
 */

use Cake\Core\Configure;
use Cake\Routing\Router;

?>
<style>
    .none{display: none;}
    .to-from-date{
        margin: 0px !important;
    }
</style>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('SW_SAMPLE_REQUESTS',$langarray) ?>
                    <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                    <!-- <div class="row margin-bottom zero-padding">
                        <div class="col-md-3"> 
                        <input type="text" value="<?php if(isset($search_projectname)){echo $search_projectname;}?>" placeholder="<?= $this->Custom->getLangSettings('SW_PROJECT_NAME',$langarray) ?>" id="search_projectname" name="search_projectname" class="form-control"> 
                        </div>
                        <div class="col-md-3"> 
                        <input type="text" value="<?php if(isset($searchrouteid)){echo $searchrouteid;}?>" placeholder="<?= $this->Custom->getLangSettings('SW_ROUTE_ID',$langarray) ?>" id="search_routeid" name="search_routeid" class="form-control"> 
                        </div>
                        <div class="col-md-3 search-box-height">
                            <div class="form-group search-mar">
                            <?php
                                if (isset($sample_for)) {
                                    $valown = $sample_for;
                                } else {
                                    $valown = '';
                                }
                            ?>
                            <?php echo $this->Form->control('sample_for', ['required' => false, 'options' => $users, 'class' => 'form-control ', 'value' => $valown, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray)]); ?>
                            </div>
                        </div>
                        <div class="col-md-3 search-box-height" id="data_111">
                        <div class="form-group" >
                            <div class="input-group date more-padd">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?php if(isset($search_transferdate)){echo $search_transferdate;}?>" placeholder="<?= $this->Custom->getLangSettings('SW_TRANSFER_DATE', $langarray) ?>" id="search_transferdate" name="search_transferdate">
                            </div>
                        </div>
                        </div>
                        <div class="col-md-3 text-left top-margin">
                        <?php echo $this->Form->button($this->Custom->getLangSettings('RECIPE_LISTING_SEARCH_BUTTON',$langarray), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangSettings('RECIPE_LISTING_SEARCH_BUTTON', $helptextlangarray)]); ?>
                        <?php echo $this->Html->link($this->Custom->getLangSettings('RECIPE_LISTING_CLEAR_SEARCH_BUTTON',$langarray), array('controller' => 'orders', 'action' => 'sample-request'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('RECIPE_LISTING_CLEAR_SEARCH_BUTTON', $helptextlangarray))); ?>
                        <?= $this->Form->end() ?>
                        </div>
                    </div> -->
                    <div class="table-responsive tableruler">
                        <table class="footable table table-striped table-bordered table-hover m-t-md pull-left"  data-page-size="50" data-filter=#filter>
                        <thead>
                        <tr>
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SW_SAMPLE_REQUEST_ID', $langarray) ?></th>
                        <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SW_VERSIONS', $langarray) ?></th> -->
                         <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray) ?></th>
                        <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT',$langarray) ?></th> -->
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SW_PROJECT_NAME', $langarray) ?></th>
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SW_ROUTE_ID', $langarray) ?></th>
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_STATUS', $langarray) ?></th>
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $langarray) ?></th>
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SW_ESTIMATED_DELIVERY_DATE', $langarray) ?></th>
                        <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SW_TRANSFER_DATE', $langarray) ?></th> -->
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_ACTIONS', $langarray) ?></th>
                        </tr>
                        </thead>
                        <tbody class= "sample_tbody">
                            <?php
                            $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 50) + 1 : 1;
                            $count =  count($swSampleRequests);
                            if(!empty($count >0 )){
                                foreach ($swSampleRequests as $swSampleRequest): ?>
                                <tr sort-id = "<?=$swSampleRequest['sorting_order']?>" sample-id="<?=$swSampleRequest['id']?>">


                                    <td class = "enable-drag" sort-id = "<?=$swSampleRequest['sorting_order']?>" sample-id="<?=$swSampleRequest['id']?>"><?= $this->Html->link(__($swSampleRequest->sample_requestid),['controller' => 'orders','action' => 'view-request',$swSampleRequest->id],['escape'=>false]) ?></td>
                                    <td><?= h($swSampleRequest->user->first_name.' '.$swSampleRequest->user->last_name) ?></td>
                                    <!-- <td><?= h($swSampleRequest->wafer_count) ?></td> -->
                                    <td><?= h($swSampleRequest->project_name) ?></td>
                                    <td><?= h($swSampleRequest->route_id) ?></td>
                                    <td class="status_sample_<?= $swSampleRequest['id']?>"><span class="label label-sample statuslist <?= $swSampleRequest->status.'_class'?>"><i class="fa fa-check"></i><?= h($this->Custom->modify($swSampleRequest->status)) ?></span>
                                    <?php echo $this->Form->control('status', ['required' => false, 'options' => $status_array, 'class' => 'form-control order_status  none', 'value' => $swSampleRequest->status, 'label' => false, 'id' => 'processing_status']); ?>
                                    </td>
                                    <td><?= h($swSampleRequest->desired_delivery_date) ?></td>
                                    <td><?= h($swSampleRequest->estimated_delivery_date) ?></td>
                                    <!-- <td><?= h($swSampleRequest->transfer_date) ?></td>  -->
                                    <td class="actions">
                                    <?= $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View Request"></i>'), ['controller' => 'orders','action' => 'view-request',$swSampleRequest->id],['escape'=>false]) ?>
                                    <?= $this->Html->link(__('<i class="fa fa-telegram" aria-hidden="true" title="Create Order"></i>'), ['controller' => 'orders','action' => 'add',$swSampleRequest->id,'sampleWafer'],['escape'=>false]) ?>
                                    </td>
                                    </td>
                                </tr>
                                <?php
                                $i++;
                                endforeach;
                            }else{
                            ?><tr><td colspan="10">No record found</td></tr>
                           <?php } ?>
                        </tbody>
                        <tfoot style="display:none">
                            <tr>
                            <td colspan="12">
                                <ul class="pagination pull-right" style="display:none"></ul>
                            </td>
                            </tr>
                        </tfoot>
                        </table>
                        <div class="paginator">
                            <ul class="pagination">
                                <?= $this->Paginator->first('<< ') ?>
                                <?= $this->Paginator->prev('< ') ?>
                                <?= $this->Paginator->numbers() ?>
                                <?= $this->Paginator->next(' >') ?>
                                <?= $this->Paginator->last(' >>') ?>
                            </ul>
                            <p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script>
$('input[name="search_transferdate"]').daterangepicker({
    autoUpdateInput: false,
    opens: 'left'
}, function(start, end, label) {
    console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
    $('input[name="search_transferdate"]').val(start.format('MM/DD/YYYY') + ' - ' + end.format('MM/DD/YYYY'));
});
</script>

