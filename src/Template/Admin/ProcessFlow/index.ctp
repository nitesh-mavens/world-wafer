<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessFlow[]|\Cake\Collection\CollectionInterface $processFlow
 */
?>

<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessFlow[]|\Cake\Collection\CollectionInterface $processFlow
 */
use Cake\Core\Configure;
?>
  <?php $user = $this->request->session()->read('Auth.User');?>
  <div class="wrapper-content-inner animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
            <?php // pr($processFlow); ?>
<!--                <div class="top-buttons pull-left">
                    <ul class="no-padding">
                    <li class="btn btn-sm btn-white new-button"><i class="fa fa-tencent-weibo"></i><?= $this->Html->link(__($this->Custom->langSettings('PROCESS_FLOW_CREATE_TITLE',$setlanguage)), ['action' => 'add']) ?></li>
                    </ul>
                </div>-->
                <div class="ibox float-e-margins doc-mar-bott">
                    <div class="ibox-title">
                        <h5><?= $this->Custom->langSettings('PROCESS_FLOW_LISTING_TITLE',$setlanguage) ?></h5>
                    </div>
                    <div class="ibox-content">
					<div class="table-responsive">
                        <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                        <div class="row margin-bottom zero-padding">
                        <!-- Department search filter chahat -->
                        <div class="col-md-4">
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
                         <div class="col-md-4 text-right top-margin">
                            <?php echo $this->Form->button($this->Custom->langSettings('DEPARTMENT_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('DEPARTMENT_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                            <?php echo $this->Html->link($this->Custom->langSettings('DEPARTMENT_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), array('controller' => 'process-flow', 'action' => 'index','?'  => ['site_id' => '']), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('DEPARTMENT_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage))); ?>
                            <?= $this->Form->end() ?>
                         </div>
                    </div>
                    </br>
                        <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_FLOW_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_FLOW_INFO',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_FLOW_DOCUMENT',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('PROCESS_FLOW_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('PROCESS_FLOW_ACTIONS', $setlanguage) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php  //$i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1; 
                        $count =  count($processFlow);
                        if(!empty($count >0 )){
                        foreach ($processFlow as $flow): ?>
                            <tr>
                                <td><?php  echo $flow->name ?></td>
                                <td><?php  echo $flow->info ?></td>
                                <td><?php  echo $sites[$flow->site_id] ?></td>
                                <td> <?php if($flow->document){
                                    //echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($flow->document) . '</i>', ['controller' => 'processFlow', 'action' => 'download', '?' => array('id' => $flow->id,'document' => $flow->document)], ['escape' => false, 'title' => 'Download']);
                                    echo $this->Html->link('<i class="fa fa-download"></i>', ['controller' => 'processFlow', 'action' => 'download', '?' => array('id' => $flow->id,'document' => $flow->document)],['escape'=>false,'title'=>'Download']);
                                    echo $this->Html->link($flow->document, ['controller' => 'processFlow', 'action' => 'openDocInBrowser', '?' => array('id' => $flow->id,'document' => $flow->document)], ['escape' => false, 'title' => 'Open','target' => '_blank']);
                                }?>
                                </td>                           
                                <td class="actions">
                      
                                <?php //$this->Html->link(__('View'), ['action' => 'view', $document->id]) ?>
                                <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $flow->id],['escape'=>false]) ?>
                                <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $document->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $document->document)]) ?>
                                <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'doc_delete','id' => $flow->id]); } ?>
                                <?php if(in_array($flow->id, $process_flow_history)){
                                        if($valsCount[$flow->id] > 1){
                                            $latestRecordId = $this->Custom->getLatestHistoryRecordId($flow->id,'process_flows_id','ProcessFlowHistory');
                                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$flow->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                                        }
                                    }?>   
                                </td>
                            </tr>
                        <?php //$i++; 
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
        var deleteBtn;
        $(".doc_delete").on("click",function(e){
            e.preventDefault();
            deleteBtn = $(this); 
            var doc_id = deleteBtn.attr("id");
        
            swal({
                text: "Are you sure you want to delete ?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                   $.ajax({
                        type: "post",
                        url: base_url + "admin/processFlow/delete/" + doc_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                        location.reload();
                        // deleteBtn.parent().parent().remove();
                        }
                    });
                } 
            });


         }) 
     });
</script>
