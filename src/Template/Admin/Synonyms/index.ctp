<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Synonym[]|\Cake\Collection\CollectionInterface $synonyms
 */
?>


<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
          <!--  <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link(__($this->Custom->langSettings('SITE_TITLE_ADD_UNIT',$setlanguage)), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('SYNONYM_LISTING',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                    <div class="row margin-bottom zero-padding">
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
                        <?php
                        $pvstyle = "none";
                        if(isset($searchprocessparameter)){
                            if(!empty($searchprocessparameter) || $searchprocessparameter != ''){
                                $pvstyle = "";
                            }   
                        }
                        ?>
                        <div class="col-md-3 processparametervalue_input" style="display:<?= $pvstyle ?>">
                            <div class="form-arrow">
                                <?php if(isset($searchprocessparametervalue)){
                                        $valprocessparameter =  $searchprocessparametervalue;
                                    }else{
                                        $valprocessparameter =  '';
                                    }
                                ?> 
                                <?php if(isset($sortedparametersValues)){
                                            $valsortedprocessparameter =  $sortedparametersValues;
                                    }else{
                                        $valsortedprocessparameter =  array();
                                    }
                                ?> 
                                <?php echo $this->Form->control('processparametervalue', ['required'=>false,'options'=>$valsortedprocessparameter,'class' => 'form-control' ,'id' => 'search-processparameter-value','value' => $valprocessparameter, 'label' => false,'empty'=>'Please Select Process Parameter']); ?>
                            </div>
                        </div>

                        <div class="col-md-3 text-right top-margin">
                            <?php echo $this->Form->button($this->Custom->langSettings('PROCESS_PARAMETER_UNIT_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('PROCESS_PARAMETER_UNIT_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                            <?php echo $this->Html->link($this->Custom->langSettings('PROCESS_PARAMETER_UNIT_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), array('controller' => 'synonyms', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('PROCESS_PARAMETER_UNIT_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage))); ?>
                            <?= $this->Form->end() ?>
                        </div>
                    </div>
                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('SYNONYM_FIELD_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_TYPE_FIELD_TYPE',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('SITE_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('SITE_ACTIONS', $setlanguage) ?></th>
                            </tr>
                        </thead>
                        <tbody>
         <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
         $count =  count($synonyms);
        
         if(!empty($count >0 )){
          foreach ($synonyms as $synonym): 
          //pr($synonym);
          //die();
          ?>
            <tr>
                <?php 
                    $paramvalues = array();
                    if(isset($synonym['synonym_name']) && !empty($synonym['synonym_name'])){
                        $synparams = explode(',',$synonym['synonym_name']);
                        foreach($synparams as $synparam){
                           $ppval = $this->Custom->getParamValueData($synparam);
                           array_push($paramvalues,$ppval['parameter_value']);
                          // print_r($paramvalues); exit;
                            // if(isset($synparam['process_parameter_value']) && !empty($synparam['process_parameter_value'])){
                            //     $paramvalues = $synparam['process_parameter_value']['parameter_value'];
                            // }                            
                        }
                    }
                   
                    if(!empty($paramvalues)){
                        $paramvalues = implode(', ',$paramvalues);
                    }                  
                  //  print_r($paramvalues); exit;
               ?>
                <?php 
                    //$paramvalues = array();
                    /*if(isset($synonym['synonym_values']) && !empty($synonym['synonym_values'])){
                        foreach($synonym['synonym_values'] as $synparam){
                           // print_r($synparam); exit;
                            if(isset($synparam['process_parameter_value']) && !empty($synparam['process_parameter_value'])){
                                $paramvalues = $synparam['process_parameter_value']['parameter_value'];
                            }                            
                        }
                    }
                    // if(!empty($paramvalues)){
                    //     $paramvalues = implode(', ',$paramvalues);
                    // } */                   
                ?>
                <td><?= h($synonym->process_parameter_value->parameter_value) ?></td>
                <td><?= h($paramvalues) ?></td>                
                <td><?= h($synonym->process_parameter->parameter_name) ?></td>
                <td><?= h($synonym->process_type->process_type) ?></td>
                
                
                <?php /*<td><?= h(($site->status == 1) ? "Inactive" : (($site->status == 0) ? "Active" : "Suggested")) ?></td>*/ ?>
                <td class="actions">
                    <?php //$this->Html->link(__('View'), ['action' => 'view', $department->id]) ?>
                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $synonym->synonym->id],['escape'=>false]) ?>
                    <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'synonym_delete','id' => $synonym->synonym->id]); } ?>
                    <?php  
                    //print_r($synonym_history); exit;
                    if(in_array($synonym->synonym->id, $synonym_history)){
                        if($valsCount[$synonym->synonym->id] > 1){
                            $latestRecordId = $this->Custom->getLatestHistoryRecordId($synonym->synonym->id,'synonyms_id','SynonymHistory');
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$synonym->synonym->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                        }
                    } 
                    ?>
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
        $(".synonym_delete").on("click",function(e){
            e.preventDefault();
            var site_id = $(this).attr("id");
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
                        url: base_url + "/admin/synonyms/delete/" + site_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                            location.reload();
                        }
                    });
                } 
            });
        }) 
    });
    $("#search-processtype").on("change", function () {
        $(".processparameter_input").show();
        $(".processparametervalue_input").hide();
        var dInput = $(this).val();
        if (dInput == ""){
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
        
    });
    $("#search-processparameter").on("change", function () {
        $(".processparametervalue_input").show();
        var dInput = $(this).val();
        var processtype = $('#search-processtype').val();
        if (dInput == ""){
            $(".processparametervalue_input").hide();
        }
        $.ajax({
            type: "post",
            url: base_url + "admin/process-parameter-values/ajax-get-param-value-by-type",
            data: 'id=' + dInput +"&processType="+processtype,
            success: function (data) {
                $("#search-processparameter-value").html(data);
            }
        });  
        
    });
</script>










<!-- <nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Synonym'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Synonym Values'), ['controller' => 'SynonymValues', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Synonym Value'), ['controller' => 'SynonymValues', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="synonyms index large-9 medium-8 columns content">
    <h3><?= __('Synonyms') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modiefied_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($synonyms as $synonym): ?>
            <tr>
                <td><?= $this->Number->format($synonym->id) ?></td>
                <td><?= h($synonym->name) ?></td>
                <td><?= $this->Number->format($synonym->created_by) ?></td>
                <td><?= $this->Number->format($synonym->modiefied_by) ?></td>
                <td><?= h($synonym->created) ?></td>
                <td><?= h($synonym->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $synonym->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $synonym->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $synonym->id], ['confirm' => __('Are you sure you want to delete # {0}?', $synonym->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
    </div>
</div>  -->
