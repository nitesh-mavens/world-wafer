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
    .input-group-addon {
   border: 0px solid #e5e6e7;
    }
    .modal-dialog{
    overflow-y: initial !important
}
    .routetablebody{
        height: 80vh;
        width: 100%;
        overflow: auto;
        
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
                    <div class="row margin-bottom zero-padding">
                        <?php if(in_array($user_main_role_id, Configure::read('sw_projectname_access'))){ ?>
                        <div class="col-md-3"> 
                        <input type="text" value="<?php if(isset($search_projectname)){echo $search_projectname;}?>" placeholder="<?= $this->Custom->getLangSettings('SW_PROJECT_NAME',$langarray) ?>" id="search_projectname" name="search_projectname" class="form-control"> 
                        </div>
                        <?php } ?>
                        <div class="col-md-3"> 
                        <input type="text" value="<?php if(isset($searchrouteid)){echo $searchrouteid;}?>" placeholder="<?= $this->Custom->getLangSettings('SW_ROUTE_ID',$langarray) ?>" id="search_routeid" name="search_routeid" class="form-control" autocomplete="off" > 
                        </div>
                        <!-- <div class="col-md-3 search-box-height">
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
                        </div> -->
                        <div class="col-md-3 search-box-height" id="data_111">
                            <div class="form-group" >
                                <div class="input-group date">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?php if(isset($search_transferdate)){echo $search_transferdate;}?>" placeholder="<?= $this->Custom->getLangSettings('SW_TRANSFER_DATE', $langarray) ?>" id="search_transferdate" name="search_transferdate">
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class = 'row'>
                        <div class="col-md-4 pull-right text-right top-margin">
                        <?php echo $this->Form->button($this->Custom->getLangSettings('RECIPE_LISTING_SEARCH_BUTTON',$langarray), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangSettings('RECIPE_LISTING_SEARCH_BUTTON', $helptextlangarray)]); ?>
                        <?php echo $this->Html->link($this->Custom->getLangSettings('RECIPE_LISTING_CLEAR_SEARCH_BUTTON',$langarray), array('controller' => 'orders', 'action' => 'sample-request'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('RECIPE_LISTING_CLEAR_SEARCH_BUTTON', $helptextlangarray))); ?>
                        <?= $this->Form->end() ?>
                        </div>
                    </div>
                    <div class="table-responsive tableruler">
                        <?php echo $this->Html->link($this->Custom->getLangSettings('SW_SAMPLE_ROUTE_ADD',$langarray), array('controller' => 'Orders', 'action' => 'add-route'), array('class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('SW_SAMPLE_ROUTE_ADD', $helptextlangarray))); ?>
                        <table class="footable table table-striped table-bordered table-hover m-t-md pull-left"  data-page-size="50" data-filter=#filter>
                        <thead>
                        <tr>
                        <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SW_SAMPLE_REQUEST_ID', $langarray) ?></th> -->
                       <?php if(in_array($user_main_role_id, Configure::read('sw_projectname_access'))){ ?>
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SW_PROJECT_VERSION', $langarray) ?></th>
                        <?php } ?>
                         <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray) ?></th> -->
                        <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT',$langarray) ?></th> -->
                        <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SW_PROJECT_NAME', $langarray) ?></th> -->
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SW_ROUTE_ID', $langarray) ?></th>
                        <?php if(in_array($user_main_role_id, Configure::read('sw_projectname_access'))){ ?>
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_STATUS', $langarray) ?></th>
                       <?php } ?> 
                        <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $langarray) ?></th>
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SW_ESTIMATED_DELIVERY_DATE', $langarray) ?></th> -->
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SW_TRANSFER_DATE', $langarray) ?></th>
                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_ACTIONS', $langarray) ?></th>
                        </tr>
                        </thead>
                        <tbody class= "sample_tbody">
                            <?php  //echo "<pre>"; print_r($swSampleRequests); 
                            $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 50) + 1 : 1;
                            $count =  count($swSampleRequests);
                            echo $count;
                            if(!empty($count >0 )){
                                foreach ($swSampleRequests as $swSampleRequest): ?>
                                <tr sample-id="<?=$swSampleRequest['id']?>">

                                    <?php //if(in_array($user_main_role_id, Configure::read('sw_projectname_access'))){ ?>
                                    <td></td>
                                    <?php //} ?>
                                    
                                    <td><?= h($swSampleRequest->route_id) ?></td>
                                    <?php //if(in_array($user_main_role_id, Configure::read('sw_projectname_access'))){ ?>
                                    <td class="status_sample_<?= $swSampleRequest['id']?>">
                                    <?php $val = ($swSampleRequest->status == 'released_to_gws') ? 0 : 1; ?>
                                    <?php echo $this->Form->control('status', ['required' => false, 'options' => array('0'=>'Valid','1'=>'Invalid'), 'class' => 'form-control order_status  ', 'value' => $val, 'label' => false, 'id' => 'sample_status']); ?>
                                    </td>
                                    <?php //} ?>
                                    <td><?= h($swSampleRequest->created) ?></td> 
                                    <td class="actions">
                                    <?= $this->Html->link(__('<i class="fa fa-telegram" aria-hidden="true" title="Create Order"></i>'), ['controller' => 'orders','action' => 'add',$swSampleRequest->id,'sampleWafer'],['escape'=>false]) ?>
                                    <?php if($swSampleRequest->sample_id == null) {?>
                                    <?= $this->Html->link(__('<i class="fa fa-info-circle" aria-hidden="true" title="Edit Route"></i>'), ['action' => 'edit-route'],['escape'=>false, 'class' => 'view_route '.$docClass]) ?>
                                    <?php } ?>
                                    <?php $docClass = ($swSampleRequest->document == null) ? 'noDoc' : 'docClass' ?>
                                    <?= $this->Html->link(__('<i class="fa fa-info-circle" aria-hidden="true" title="View Route"></i>'), ['action' => ''],['escape'=>false, 'class' => 'view_route '.$docClass]) ?>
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
<div id="view_route_modal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Route Details</h4>
            </div>
            <div class="modal-body routetablebody">
                <div class="modal-container">                    
                    <div class="tab-content col-md-12">
                    <div class="tableruler">
                        <table class="footable table table-striped table-bordered table-hover m-t-md pull-left routetable" data-filter=#filter>
                        <thead class = 'html'>
                        <tr>
                        <td>Module Number</td>
                        <td>Module Process Definition</td>
                        <td>Same Time Release In Change Notice</td>
                        <td>Module Process Definition In Change Notice</td>
                        <td>Stage</td>
                        <td>Operation Number</td>
                        <td>Process Definition</td>
                        <td>Process Definition Name</td>
                        <td>Description</td>
                        <td>PD Type</td>
                        <td>Department</td>
                        <td>Default Logical Recipe</td>
                        <td>Technology</td>
                        <td>Logical Recipe</td>
                        <td>Product Group</td>
                        <td>Logical Recipe</td>
                        <td>Product</td>
                        <td>Logical Recipe</td>
                        <td>Equipments</td>
                        <td>Technology</td>
                        <td>Equipments</td>
                        <td>Product Group</td>
                        <td>Equipments</td>
                        <td>Product</td>
                        <td>Equipments</td>
                        <td>Standard Process Time</td>
                        <td>Standard Wait Time</td>
                        <td>Standard WPH</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Photo Layer</td>
                         <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Carrier Category</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td> Corresponding Operation Number for SPEC/SPC Check</td>
                        <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Responsible Operation Number</td>
                        <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Mandatory Operation Required</td>
                        <td>Module PD</td>
                        <td>Main PD	</td> 
                        <td>Auto Bank In Required</td>
                        <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>End of Monitor Relation	</td>
                        <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Monitor Group Release</td>
                        <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Name</td>
                        <td>Target Operation</td>
                        <td>Flow Batching Offset Time</td>
                        <td>Max Batch Size</td>
                        <td>Min Batch Size</td>
                        <td>Min Wafer Count</td>
                        <td>Module PD	</td>
                        <td>Main PD	</td>
                        <td>DC Spec	</td>
                         <td>Module PD	</td>
                        <td>Main PD	</td>
                        <td>Technology</td>
                        <td>DC Spec	</td>
                         <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Product Group</td>
                         <td>DC Spec</td>
                         <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Product	</td>
                        <td>DC Spec	</td>
                        <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Test Spec</td>
                         <td>Module PD</td>
                        <td>Main PD	</td>
                         <td>Technology</td>
                        <td>Test Spec</td>
                         <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Product Group</td>
                        <td>Test Spec</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Product</td>
                        <td>Test Spec</td>
                        <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Pre Measurement Operation Number</td>
                        <td>Pre DC Definition</td>
                        <td>Current DC Definition</td>
                        <td>Delta DC Definition</td>
                         <td>Module PD	</td>
                        <td>Main PD	</td>
                         <td>Delta DC Definition</td>
                        <td>Delta DC Spec</td>
                         <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Technology</td>
                        <td>Delta DC Definition</td>
                        <td>Delta DC Spec</td>
                         <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Product Group</td>
                        <td>Delta DC Definition</td>
                        <td>Delta DC Spec</td>
                         <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Product</td>
                         <td>Delta DC Definition</td>
                        <td>Delta DC Spec</td>
                         <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Main Process Definition	</td>
                        <td>Joining Operation Number</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                         <td>Main Process Definition</td>
                        <td>Joining Operation Number</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Script</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Script</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Script</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Limit</td>
                        <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Technology</td>
                        <td>Limit</td>
                        <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Product Group</td>
                        <td>Limit</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Product</td>
                        <td>Limit</td>
                         <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Limit</td>
                        <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Technology</td>
                        <td>Limit</td>
                        <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Product Group</td>
                        <td>Limit</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Product</td>
                        <td>Limit</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Target Operation Number	</td>
                        <td>Duration</td>
                        <td>Module PD</td>
                        <td>Main PD	</td>
                        <td>Technology</td>
                        <td>Target Operation Number	</td>
                        <td>Duration</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Product Group</td>
                        <td>Target Operation Number	</td>
                        <td>Duration</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Product	</td>
                        <td>Target Operation Number	</td>
                        <td>Duration</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Duration</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Technology</td>
                        <td>Duration</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Product Group</td>
                        <td>Duration</td>
                        <td>Module PD</td>
                        <td>Main PD</td>
                        <td>Product</td>
                        <td>Duration</td>
                        </tr>
                        </thead>
                        <thead class = 'csv'>
                        <td>Process Area</td>
                        <td>Process Step</td>
                        <td>Tool Name</td>
                        <td>Recipe Name</td>
                        <td>Work Order</td>
                        <td>Logical Recipe</td>
                        </thead>
                        <tbody class = 'routetbody'></tbody>
                        </table>
                    </div>    
                    </div><!-- tab content --> 
               </div><!-- end of container -->
            </div>
            
         
        </div>
    </div>
</div>
<div id="add_route_modal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
        <?= $this->Form->create(null, ['url' => ['controller' => '', 'action' => ''], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'type' => 'post', 'id' => 'sw_csv_form']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Update Flow</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <div class="tab-content col-md-12">
                        <div class="row">
                            <input type = "hidden" class = "sample_id" id = "sample_id" value = "">
                           <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SW_ROUTE_ID',$langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('SW_ROUTE_ID', $textlangarray) ?>
                                </label>
                                <input type = "text" id = "route_id" name = "route_id" value = "" class = "route_id_val form-control">
                                </div>
                            </div>
                            <div class="form-group">
                            <label class="col-lg-4 control-label">Upload (.htm,.csv)</label>
                                <div class="col-lg-6 show_image" style="text-align: left">
                                    <img id="blah" src="" alt="your image" style="display:none; padding: 5px;" width="150" height="100" />
                                    <?php echo $this->Form->control('file', ['required' => true,'type' => 'file','class' => 'form-control swcsvupload', 'label' => false, "id" => "swcsvupload"]); ?>
                                    <input type = 'text' id="document_name" class="form-control document_name" value="" readonly="readonly" style="display:none;"/>
                                    <label id="image_type_error" class="error" style="display:none;"></label>
                                <div>
                            </div>
                        </div>
                    </div><!-- tab content --> 
               </div><!-- end of container -->
            </div>
            <div class="modal-footer">
                <?php echo $this->Form->button($this->Custom->getLangSettings('ADD_ORDER_SUBMIT_CSV_BUTTON', $langarray), ['class' => 'btn btn-primary swsubmit','title' =>  $this->Custom->getLangSettings('ADD_ORDER_SUBMIT_CSV_BUTTON', $helptextlangarray)]); ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
<div id="disqualify_request_modal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
        <?= $this->Form->create(null, ['url' => ['controller' => '', 'action' => ''], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'type' => 'post', 'id' => 'sw_csv_form']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Disqualify Request</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <div class="tab-content col-md-12">
                        <div class="row">
                            <input type = "hidden" class = "sample_id" id = "sample_id" value = "">
                           <div class="col-md-12 col-sm-6 col-xs-12">
                                <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PR_COMMENTS',$langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('PR_COMMENTS', $textlangarray) ?>
                                </label>
                                <textarea style="width: 100%;" id = "disqualify_comments" name = "disqualify_comments" class = "form-control"></textarea>
                                
                                <input type = "hidden" id = "sampleid_val" name = "sampleid_val" class = "form-control" value = <?php echo $swSampleRequest->id ?>>
                                </div>
                            </div>
                        </div>
                    </div><!-- tab content --> 
               </div><!-- end of container -->
            </div>
            <div class="modal-footer">
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE', $langarray), ['class' => 'btn btn-primary commentsubmit','title' =>  $this->Custom->getLangSettings('COMMON_UPDATE', $langarray)]); ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
<!-- Modal end -->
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
$(document).on("change","#sample_status",function(e){
//$(document).on("click",".disqualify_request",function(e){
    e.preventDefault();
    var status = $(this).val();
    var sample_id = $(this).closest('tr').attr('sample-id');
    if(status == 1) {
        swal({
        text: "Are you sure you want to disqualify request?",
        icon: "info",
        buttons: true,
        })
        .then(function(willChange){
            if (willChange) {
                $("#sample_id").val(sample_id);
                $("#disqualify_request_modal").modal('show')
            }
        });
    }
    else {
        swal({
        text: "Are you sure you want to change status?",
        icon: "info",
        buttons: true,
        })
        .then(function(willChange){
            if (willChange) {
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/changesamplestatus/" + sample_id,
                    data: {status: status},
                    dataType: 'json',
                    success: function (data) {
                        if(data.status === "error") {
                            swal({
                                text: data.msg,
                                icon: "warning",
                            }).then(function(value){
                                location.reload();
                            });
                        } else {
                            swal({
                                text: data.msg,
                                icon: "success",
                            }).then(function(value){
                                location.reload();
                            });
                        }
                    }
                });
            }
        }); 
    }
});
$(document).on("click",".addRoute",function(e){ 
    e.preventDefault();
    $("#add_route_modal").modal('show');
});

$(document).on("click",".view_route",function(e){
    e.preventDefault();
    if ($(this).hasClass('noDoc')) {
       swal({
            text: "No Document Available",
            icon: "warning",
        });
        return false;
     }
    var sample_id = $(this).closest('tr').attr('sample-id');
    $.ajax({
            method: "POST",
            url: base_url + "/admin/orders/getRouteData/" + sample_id,
            dataType: 'json',
            success: function (data) {
                  //alert('ji');
                if(data.status == 'success'){
                    var type = data.type;
                    if(type === 'csv') {
                        $('.html').hide();
                        $('.csv').show();
                    }
                    else {
                        $('.csv').hide();
                        $('.html').show();
                    }
                    $("#view_route_modal").modal('show');
                    $(".routetbody").html('');
                    $(".routetbody").html(data.html);
                    
                }else{
                    $("#view_route_modal").modal('show');
                }
            }
        });
   
});
/*$(document).on("change","#sample_status",function(e){
    e.preventDefault();
    var status = $(this).val();
    var sample_id = $(this).closest('tr').attr('sample-id');
    swal({
    text: "Are you sure you want to change status?",
    icon: "info",
    buttons: true,
    })
    .then(function(willChange){
        if (willChange) {
            $.ajax({
                method: "POST",
                url: base_url + "/admin/orders/changesamplestatus/" + sample_id,
                data: {status: status},
                dataType: 'json',
                success: function (data) {
                    if(data.status === "error") {
                        swal({
                            text: data.msg,
                            icon: "warning",
                        }).then(function(value){
                            location.reload();
                        });
                    } else {
                        swal({
                            text: data.msg,
                            icon: "success",
                        }).then(function(value){
                            location.reload();
                        });
                    }
                }
            });
        }
    });     
});*/
$('#search_routeid').on('keyup', function () {
    $(this).autocomplete({
            //source:base_url + "/admin/orders/getRoutes",
            source: function( request, response ) {
            $.ajax({
            url:base_url + "/admin/orders/getRoutes",
            dataType: "json",
            data: {
                q: request.term
            },
            success: function( data ) {
                response( data );
            }
            });
        },
            minLength: 4,
            focus: function (event, ui) {
                //createTables($(this));
                //checkReorder();
                //$( ".note-input-box" ).val( ui.item.label );
                return false;
            },
            select: function (event, ui) {
                //console.log(ui.item);
                //console.log(ui.item.hex_id);
               // $(this).val('');
                
               return false;
            }
       });
    var route = $(this).val();
   /* if (route.length >= 4) {
        $.ajax({
            type: "post",
            url: base_url + "/admin/orders/getRoutes",
            data: {route: route},
            dataType: 'json',
            success: function (data) {
                //alert(data);
                //console.log(data);
               // $('#searchResult').show();
               // $('#searchResult').html(data.html);
            }
        });
    } */
});
$(document).on('click','.commentsubmit', function (e) {
     e.preventDefault();
    // var sample_id = $(this).closest('tr').attr('sample-id');
    // var route_id = $('#route_id').val();
    var comments = $.trim($('#disqualify_comments').val());
    var sample_id = $('#sample_id').val();
    //alert(sample_id);
    if(comments === 'undefined' || comments.length == 0){
        //alert(route_id);
        swal({
            text: "Please add comment",
            icon: "warning",
        });
    }
    else {
        $.ajax({
            method: "POST",
            url: base_url + "/admin/orders/saveDisqualifyComment/" + sample_id,
            data: {comments: comments},
            dataType: 'json',
            success: function (data) {
                
                if(data.status === "error") {
                    $("#disqualify_request_modal").modal('hide'); 
                            swal({
                                text: data.msg,
                                icon: "warning",
                            }).then(function(value){
                                location.reload();
                            });
                    
                }
                else {
                    $("#disqualify_request_modal").modal('hide'); 
                            swal({
                                text: data.msg,
                                icon: "success",
                            }).then(function(value){
                                location.reload();
                            });
                }
                
            }
        });
    }
});
    $('.swsubmit').on('click', function (e) {   // e.preventDefault();
        e.preventDefault();
        var route_id = $.trim($('.route_id_val').val());
        var csv = $("#swcsvupload")[0].files[0];
        console.log(csv);
        if (csv != null && typeof csv != 'undefined') {
            //console.log('hello');
            var sample_id= $('#sample_id').val();
            var route_id = $.trim($('.route_id_val').val());
            //console.log(route_id+'hello');
            var size = parseFloat(csv.size / 1024).toFixed(2);
            var csv_name = csv.name;
            var csv_type = csv.type.split("/");
            console.log(csv_type[1]);
            var doc_type = csv_type[1];
        }
        else {
            swal({
                    text: "Please upload document",
                    icon: "warning",
                });
                return false;
        }
       // alert(route_id);
        if(route_id === 'undefined' || route_id.length == 0){
            //alert(route_id);
            swal({
                text: "Please add route id",
                icon: "warning",
            });
        }
        else if (csv_type[1] !== "csv" && csv_type[1] !== "vnd.ms-excel" && csv_type[1] !== "html") {
            swal({
                text: "Invalid Format. Allowed Format: CSV/HTM",
                icon: "warning",
            });
        }
        else if(size > 10000 ){
            swal({
                text: "Invalid File Size.Size must be less than 10 MB",
                icon: "warning",
            });
        }
        else {
        var form_data = new FormData();                  
        form_data.append('file', csv);
            $.ajax({
                type: "post",
                 url: base_url + "/admin/orders/saveSampleRoute/",
                data: form_data,   
                contentType: false,
                cache: false,
                processData: false,
                dataType: 'json',
                success: function (data) {
                    
                    if(data.status === "error") {
                        $("#add_route_modal").modal('hide'); 
                                swal({
                                    text: data.msg,
                                    icon: "warning",
                                }).then(function(value){
                                    location.reload();
                                });
                        
                    }
                    else {
                        $("#add_route_modal").modal('hide'); 
                                swal({
                                    text: data.msg,
                                    icon: "success",
                                }).then(function(value){
                                    location.reload();
                                });
                    }
                    
                }
            });
        }
    });
</script>

