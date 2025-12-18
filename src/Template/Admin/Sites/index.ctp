<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site[]|\Cake\Collection\CollectionInterface $sites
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
                    <h5><?= $this->Custom->langSettings('SITE_LISTING',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
           
                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('SITE_FIELD_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('SITE_FIELD_CURRENCY',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('SITE_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('SITE_ACTIONS', $setlanguage) ?></th>
                            </tr>
                        </thead>
                        <tbody>
         <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
         $count =  count($sites);
         if(!empty($count >0 )){
          foreach ($sites as $site): ?>
            <tr>
              
                <td><img src="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/<?php echo $site->flag ?>" width="30">&nbsp;&nbsp;&nbsp;&nbsp;<?= h($site->site_name) ?></td>
                <td><?= h($site->currency) ?></td>
                
                <?php /*<td><?= h(($site->status == 1) ? "Inactive" : (($site->status == 0) ? "Active" : "Suggested")) ?></td>*/ ?>
                <td class="actions">
                    <?php //$this->Html->link(__('View'), ['action' => 'view', $department->id]) ?>
                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $site->id],['escape'=>false]) ?>
                    <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'site_delete','id' => $site->id]); }?>
                    <?php if(in_array($site->id, $site_history)){
                        if($valsCount[$site->id] > 1){
                            $latestRecordId = $this->Custom->getLatestHistoryRecordId($site->id,'sites_id','SiteHistory');
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$site->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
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
        $(".site_delete").on("click",function(e){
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
                        url: base_url + "/admin/sites/delete/" + site_id,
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









<?php /*


<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Site'), ['action' => 'add']) ?></li>
    </ul>
</nav>
<div class="sites index large-9 medium-8 columns content">
    <h3><?= __('Sites') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('site_name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('flag') ?></th>
                <th scope="col"><?= $this->Paginator->sort('currency') ?></th>
                <th scope="col"><?= $this->Paginator->sort('status') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sites as $site): ?>
            <tr>
                <td><?= $this->Number->format($site->id) ?></td>
                <td><?= h($site->site_name) ?></td>
                <td><?= h($site->flag) ?></td>
                <td><?= h($site->currency) ?></td>
                <td><?= h($site->status) ?></td>
                <td><?= $this->Number->format($site->created_by) ?></td>
                <td><?= $this->Number->format($site->modified_by) ?></td>
                <td><?= h($site->created) ?></td>
                <td><?= h($site->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $site->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $site->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $site->id], ['confirm' => __('Are you sure you want to delete # {0}?', $site->id)]) ?>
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
</div>

*/ ?>

