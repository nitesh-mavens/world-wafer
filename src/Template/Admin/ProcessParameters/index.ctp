<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessParameter[]|\Cake\Collection\CollectionInterface $processParameters
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
          <!--  <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link(__('Add New Process Parameter'), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('PROCESS_PARAMS_LISTING_TITLE',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                                            <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                                            <div class="row margin-bottom zero-padding">
                                            <div class="col-md-4"> 
                                                <?php
                                                    if(isset($searchtoolsiteid)){
                                                        $searchtoolsiteids =  $searchtoolsiteid;
                                                    } else {
                                                        $searchtoolsiteids =  '';
                                                    }
                                                ?> 
                                                <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchtoolsiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                            </div>
                                            <div class="col-md-4"> 
                                            <div class="form-arrow">
                                                <?php if(isset($searchprocesstype)){
                                                $valprocesstype =  $searchprocesstype;

                                            }else{
                                                $valprocesstype =  '';
                                            }
                                                ?> 
         <?php echo $this->Form->control('processtype', ['required'=>false,'options'=>$processTypes,'class' => 'form-control' ,'value' => $valprocesstype, 'label' => false,'empty'=>'Process Area']); ?>
                                            </div>
                                            </div>
                                            
<!--                                            <div class="col-md-4">
                                            <div class="form-arrow">
                                                       <?php if(isset($searchstatus)){
                                                       $valstatus =  $searchstatus;
                                                       
                                                   }else{
                                                       $valstatus =  '';
                                                   }
                                                       ?> 
                <?php echo $this->Form->control('status', ['required'=>false,'options'=>$getstatus,'class' => 'form-control' ,'value' => $valstatus, 'label' => false,'empty'=>'Status']); ?>
                                            </div>
                                            </div>-->
                                            <div class="col-md-4 text-right top-margin">
                                            <?php echo $this->Form->button($this->Custom->langSettings('PROCESS_PARAMETER_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('PROCESS_PARAMETER_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                                            <?php echo $this->Html->link($this->Custom->langSettings('PROCESS_PARAMETER_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), array('controller' => 'process-parameters', 'action' => 'index','?'  => ['site_id' => '']), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('PROCESS_PARAMETER_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage))); ?>
                                            <?php /* echo $this->Form->button('Search', ['class'=>"btn btn-primary" ,'id'=>"search_filter"]); ?>
                                            <?php echo $this->Html->link('Clear', array('controller' => 'process-parameters', 'action' => 'index'), array('class' => 'btn btn-white')); */ ?>
                                   
                                        <?= $this->Form->end() ?>
                                            </div>
                                            </div>
                                            
                                   
                                 
                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col"><?= $this->Custom->langSettings('COMMON_SR_NO',$setlanguage) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_FIELD_TYPE',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_FIELD_NAME',$setlanguage) ?></th>
                                <!--<th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_FIELD_KEYWORDS',$setlanguage) ?></th>-->
                              <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                               <!-- <th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('COMMON_ORGANIZATION',$setlanguage)) ?></th> -->
                               <th scope="col" data-sort-ignore="true"><?= __($this->Custom->langSettings('ORDER_MANAGE_FIELD_NAME',$setlanguage)) ?></th>
                                <?php } ?>
                                <!--<th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('PROCESS_PARAMETER_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('PROCESS_PARAMETER_ACTIONS', $setlanguage) ?></th>
                                
                            </tr>
                        </thead>
                        <tbody>

                            <?php  $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                            $count =  count($processParameters);
                            if(!empty($count >0 )){
                            foreach ($processParameters as $processParameter): ?>
                                <tr>
                                    <!--td><?= $this->Html->link($i, ['controller' => 'process-parameters', 'action' => 'view', $processParameter->id]) ?></td-->
                                    <td><?= h($processParameter->process_type->process_type) ?></td>
                                    <td><?= h($processParameter->parameter_name) ?></td>
                                    <!--<td><?= h($processParameter->keywords) ?></td>-->
                                  <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                  <!-- <td><?= h($processParameter->business_unit->name) ?></td> 
                                  -->
                                  <td><?= h($processParameter->process_type->site->site_name) ?></td>
                                  <?php } ?>
                                    <!--<td><?= h(($processParameter->status == 1) ? "Inactive" : "Active") ?></td>-->
                                    <td class="actions">
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $processParameter->id],['escape'=>false]) ?>
    <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $processParameter->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $processParameter->parameter_name)]) ?>
 <?php if($view_only != 2){ echo  $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'processparams_delete','id' => $processParameter->id]); } ?>
                                    <?php if(in_array($processParameter->id, $process_parameter_history)){
                                            if($valsCount[$processParameter->id] > 1){
                                                $latestRecordId = $this->Custom->getLatestHistoryRecordId($processParameter->id,'process_parameter_id','ProcessParameterHistory');
                                                echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$processParameter->id,$latestRecordId],['escape'=>false , 'class' => 'user_history']); 
                                            }   
                                        }?>
                                    </td>
                                </tr>
    <?php $i++;
endforeach; }else{?><tr><td colspan="6">No record found</td></tr>
                           <?php } ?>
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
        $(".processparams_delete").on("click",function(e){
            e.preventDefault();
            var params_id = $(this).attr("id");
            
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
                         url: base_url + "/admin/process-parameters/delete/" + params_id,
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