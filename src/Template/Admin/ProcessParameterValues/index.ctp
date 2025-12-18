<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessParameterValue[]|\Cake\Collection\CollectionInterface $processParameterValues
 */

use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <!--<div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link( $this->Custom->langSettings('PROCESS_PARAMS_VALUE_ADD_TITLE',$setlanguage), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_LISTING_TITLE',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                                            <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                                            
                                            <div class="row margin-bottom zero-padding">
                                            <!-- Site filter -->
                                          <div class="col-md-3">
                                            <div class="form-arrow">
                                           
                                            <?php if(isset($searchordersiteid)){
                                                    $searchordersiteids =  $searchordersiteid;
                                                }else{
                                                    $searchordersiteids =  '';
                                                }
                                            ?>  
                                            <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchordersiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                            </div>
                                            </div>
                                            <!-- site filter end -->
                                            <!-- process area filter-->
                                            <?php
                                        /*    $style = "none";
                                            if(!empty($searchordersiteids) || $searchordersiteids != ''){
                                            $style = "";
                                            } */ ?> 
                                            <div class="col-md-3 processtype_input">
                                            <div class="form-arrow">
                                           
                                            <?php if(isset($searchprocesstype)){
                                                    $searchprocesstype =  $searchprocesstype;
                                                }else{
                                                    $searchprocesstype =  '';
                                                }
                                            ?>  
                                            <?php echo $this->Form->control('processtype', ['required'=>false,'options'=>$processTypes,'class' => 'form-control' ,'id' => 'search-processtype','value' => $searchprocesstype, 'label' => false,'empty'=> "Please Select Process Area" ]); ?>
                                            </div>
                                            </div>
                                            <?php
                                            $pstyle = "none";
                                            if(!empty($searchprocesstype) || $searchprocesstype != ''){
                                            $pstyle = "";
                                            } ?>
                                           <div class="col-md-3 processparameter_input" style="display:<?= $pstyle ?>">
                                           <div class="form-arrow">
                                            <?php if(isset($searchprocessparameter)){
                                                        $valprocessparameter =  $searchprocessparameter;

                                                    }else{
                                                        $valprocessparameter =  '';
                                                    }
                                                        ?> 
                                            <?php if(isset($sortedparameters)){
                                                        $valsortedprocessparameter =  $sortedparameters;

                                                    }else{
                                                        $valsortedprocessparameter =  array();
                                                    }
                                                        ?> 
                                            <?php echo $this->Form->control('processparameter', ['required'=>false,'options'=>$valsortedprocessparameter,'class' => 'form-control' ,'id' => 'search-processparameter','value' => $valprocessparameter, 'label' => false,'empty'=>'Please Select Process Parameter']); ?>
                                            </div>
                                            </div>
                            
                                    <!--    <div class="col-md-4">
                                            <div class="form-arrow">
                                           <?php if(isset($searchstatus)){
                                                    $valstatus =  $searchstatus;
                                                    }else{
                                                        $valstatus =  '';
                                                    }
                                            ?> 
                                            <?php echo $this->Form->control('status', ['required'=>false,'options'=>$getstatus,'class' => 'form-control' ,'value' => $valstatus, 'label' => false,'empty'=>'Please Select Status']); ?>
  
                                            </div>
                                            </div>-->
                                            
                                            <div class="col-md-3 text-right top-margin">
                                            <?php echo $this->Form->button($this->Custom->langSettings('PROCESS_PARAMETER_UNIT_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('PROCESS_PARAMETER_UNIT_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                                            <?php echo $this->Html->link($this->Custom->langSettings('PROCESS_PARAMETER_UNIT_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), array('controller' => 'process-parameter-values', 'action' => 'index','?'  => ['site_id' => '']), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('PROCESS_PARAMETER_UNIT_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage))); ?>
                                            <?php /* echo $this->Form->button('Search', ['class'=>"btn btn-primary" ,'id'=>"search_filter"]); ?>
                                            <?php echo $this->Html->link('Clear', array('controller' => 'process-parameter-values', 'action' => 'index'), array('class' => 'btn btn-white')); */ ?>
                                             <?= $this->Form->end() ?>
                                            </div>
                                            
                                            </div>
                                           
                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col"><?= $this->Custom->langSettings('COMMON_SR_NO',$setlanguage) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$setlanguage) ?></th>
                                <?php /* if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('COMMON_ORGANIZATION',$setlanguage)) ?></th>
                                <?php } */ ?>
                                <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('ORDER_MANAGE_FIELD_NAME',$setlanguage)) ?></th>
                                <?php } ?>
                                <!--<th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('PROCESS_PARAMETER_UNIT_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('PROCESS_PARAMETER_UNIT_ACTIONS', $setlanguage) ?></th>
                           
                            </tr>
                        </thead>
                        <tbody>

                            <?php  $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                            $count =  count($processParameterValues);
                            if(!empty($count >0 )){
                            foreach ($processParameterValues as $processParameterValues): ?>
                                <tr>
                                    <!--td><?= $this->Html->link($i, ['controller' => 'process-parameter-values', 'action' => 'view', $processParameterValues->id]) ?></td-->
                                    <td><?= h($processParameterValues->process_parameter->parameter_name) ?></td>
                                    <td><?= h($processParameterValues->parameter_value) ?></td>
                                   <?php /* if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                     <td><?= h($processParameterValues->business_unit->name) ?></td>
                                   <?php } */ ?>
                                   <?php  if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                    <td><?= h($processParameterValues->process_parameter->process_type->site->site_name) ?></td>
                                   <?php } ?>
                                    <!--  <td><?= h(($processParameterValues->status == 1) ? "Inactive" : "Active") ?></td>-->
                                    <td class="actions">
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $processParameterValues->id],['escape'=>false]) ?>
    <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $processParameterValues->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $processParameterValues->parameter_value)]) ?>
  <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'paramsval_delete','id' => $processParameterValues->id]); } ?>
               <?php if(in_array($processParameterValues->id, $process_parameter_value_history)){
                        if($valsCount[$processParameterValues->id] > 1){
                            $latestRecordId = $this->Custom->getLatestHistoryRecordId($processParameterValues->id,'process_parameter_value_id','ProcessParameterValueHistory');
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$processParameterValues->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                        }
                    }?>
                </td>
            </tr>
    <?php $i++;
endforeach; }else{?><tr><td colspan="5">No record found</td></tr><?php } ?>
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
        $(".paramsval_delete").on("click",function(e){
            e.preventDefault();
            var paramsval_id = $(this).attr("id");
            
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
                        url: base_url + "/admin/process-parameter-values/delete/" + paramsval_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                            location.reload();
                        }
                    });
                } 
            });
        }) 
    //    $(".processtype_input").hide();
    //    $(".processparameter_input").hide();
    $(document).on('change', '#site-id', function () {
        $(".processtype_input").show();
        $(".processparameter_input").hide();
                    var dInput = $(this).val();
                    if (dInput == "")
                    {
                        $(".processtype_input").hide();
                        $(".processparameter_input").hide();
                    }
                    // alert(dInput);
                    $.ajax({
                        type: "post",
                        url: base_url + "admin/process-parameters/ajax-get-process-type",
                        data: 'id=' + dInput,
                        success: function (data) {
                            $("#search-processtype").html(data);
                            $("#search-processtype").prepend('<option value="" selected>Please Select Process Area</option>');
                           // $("#process-parameter-id").html('<option value="" selected>Please Select</option>');
                        }
                    });  
            });  
        $("#search-processtype").on("change", function () {
            $(".processparameter_input").show();
            var dInput = $(this).val();
            if (dInput == "")
                    {
                        $(".processparameter_input").hide();
                    }
                    $.ajax({
                        type: "post",
                        url: base_url + "admin/process-parameter-values/ajax-get-params-by-type",
                        data: 'id=' + dInput,
                        success: function (data) {
                            $("#search-processparameter").html(data);
                        }
                    });  
        /*    if ($(this).val() == 0)
            {
                $("#searchDepartment").hide();
            } else
            {
                var organizationid = $(this).val();
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/getDepartmentByOrg/" + organizationid,
                    data: {status: status},
                    dataType: 'json',
                    success: function (data) {
                        if(data.status == 'success'){
                            $("#searchDepartment").show();
                            $('#search-department').html(data.data);
                        }else{
                            $("#searchDepartment").show();
                            $('#search-department').html(data.data);
                            //$("#searchDepartment").hide();
                        }
                    }
                });
                
            } */
        });
    });
</script>
