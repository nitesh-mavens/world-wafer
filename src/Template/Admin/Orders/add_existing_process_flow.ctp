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
<style>
tr.msg {
  text-align: center;
}
</style>
  <?php $user = $this->request->session()->read('Auth.User');?>
  <div class="wrapper-content-inner animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
            <?php // pr($processFlow); ?>
<!--                <div class="top-buttons pull-left">
                    <ul class="no-padding">
                    <li class="btn btn-sm btn-white new-button"><i class="fa fa-tencent-weibo"></i><?= $this->Html->link(__($this->Custom->getLangSettings('PROCESS_FLOW_CREATE_TITLE',$langarray)), ['action' => 'add']) ?></li>
                    </ul>
                </div>-->
                <div class="ibox float-e-margins doc-mar-bott">
                    <div class="ibox-title">
                        <h5><?= $this->Custom->getLangSettings('CREATE_EXISTING_ORDER',$langarray) ?></h5>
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
                            <?php echo $this->Form->button($this->Custom->getLangSettings('DEPARTMENT_LISTING_SEARCH_BUTTON',$langarray), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangSettings('DEPARTMENT_LISTING_SEARCH_BUTTON', $helptextlangarray)]); ?>
                            <?php echo $this->Html->link($this->Custom->getLangSettings('DEPARTMENT_LISTING_CLEAR_SEARCH_BUTTON',$langarray), array('controller' => 'Orders', 'action' => 'addExistingProcessFlow','?'  => ['site_id' => '']), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('DEPARTMENT_LISTING_CLEAR_SEARCH_BUTTON', $helptextlangarray))); ?>
                            <?= $this->Form->end() ?>
                         </div>
                    </div> </br>
                        <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('PROCESS_FLOW_NAME',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('PROCESS_FLOW_INFO',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_NAME',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('PROCESS_FLOW_DOCUMENT',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('CREATE_ORDER_FROM_EXISTING_ACTION',$langarray) ?><?= $this->Custom->getLangSettings('CREATE_ORDER_FROM_EXISTING_ACTION', $textlangarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php  
                        $createOrderTitle = $this->Custom->getLangSettings("SIDEBAR_MENU_CREATE_ORDER",$langarray);
                        $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1; 
                        $count =  count($processFlow);
                        if(!empty($count > 0)){
                        foreach ($processFlow as $flow): ?>
                            <tr>
                                <td><?php  echo $flow->name ?></td>
                                <td><?php  echo $flow->info ?></td>
                                <td><?php  echo $sites[$flow->site_id] ?></td>
                                <td> <?php if($flow->document){
                                    echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($flow->document) . '</i>', ['controller' => 'processFlow', 'action' => 'download', '?' => array('id' => $flow->id,'document' => $flow->document)], ['escape' => false, 'title' => 'Download']);
                                }?>
                                </td>                           
                                <td class="actions">
                                <?php
                                echo $this->Html->link(__('<i class="fa fa-telegram create-order" id='.$flow->id.' aria-hidden="true" title="'.$createOrderTitle.'"></i>'), ['controller' => 'Orders', 'action' => 'add', $flow->id, 'processflow'], ['escape' => false])
                                ?>
                                </td>
                            </tr>
                        <?php $i++; endforeach; ?>
                            <?php } 
                            else
                            {
                                ?><tr class="msg"><td colspan="10">Please create a process flow to create order from existing flow.</td></tr>
                           <?php }
                            ?>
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
       
     });
</script>
