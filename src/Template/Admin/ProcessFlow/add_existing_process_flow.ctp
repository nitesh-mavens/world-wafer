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
                    <li class="btn btn-sm btn-white new-button"><i class="fa fa-tencent-weibo"></i><?= $this->Html->link(__($this->Custom->langSettings('PROCESS_FLOW_CREATE_TITLE',$setlanguage)), ['action' => 'add']) ?></li>
                    </ul>
                </div>-->
                <div class="ibox float-e-margins doc-mar-bott">
                    <div class="ibox-title">
                        <h5><?= $this->Custom->langSettings('CREATE_EXISTING_ORDER',$setlanguage) ?></h5>
                    </div>
                    <div class="ibox-content">
                        <div class="table-responsive">
                        <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_FLOW_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_FLOW_INFO',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_FLOW_DOCUMENT',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('COMMON_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('COMMON_ACTIONS', $setlanguage) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php  
                        $createOrderTitle = $this->Custom->langSettings("SIDEBAR_MENU_CREATE_ORDER",$setlanguage);
                        $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1; 
                        $count =  count($processFlow);
                        if(!empty($count > 0)){
                        foreach ($processFlow as $flow): ?>
                            <tr>
                                <td><?php  echo $flow->name ?></td>
                                <td><?php  echo $flow->info ?></td>
                                <td> <?php if($flow->document){
                                    echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($flow->document) . '</i>', ['controller' => 'processFlow', 'action' => 'download', '?' => array('id' => $flow->id,'document' => $flow->document)], ['escape' => false, 'title' => 'Download']);
                                }?>
                                </td>                           
                                <td class="actions">
                                <?php
                                echo $this->Html->link(__('<i class="fa fa-plus create-order" id='.$flow->id.' aria-hidden="true" title="'.$createOrderTitle.'"></i>'), ['controller' => 'Orders', 'action' => 'add', $flow->id, 'processflow'], ['escape' => false])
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
