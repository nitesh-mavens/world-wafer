<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\NewsAnnouncement[]|\Cake\Collection\CollectionInterface $newsAnnouncements
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>

<div class="row">
    <div class="col-lg-12">
      <!--  <div class="top-buttons pull-left">
            <ul class="no-padding">
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link($this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_ADD',$langarray), ['action' => 'add']) ?></li>
            </ul>
        </div> -->
        <div class="ibox float-e-margins">
            <div class="ibox-title pend-order">
                <h5><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_LISTING',$langarray) ?></h5>
                <div class="ibox-tools">
                    <div class="btn-group ">
                    </div>
                </div>
            </div>
            <div class="ibox-content">
                <div class="table-responsive">
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter cellpadding="0" cellspacing="0">
                        <thead>
                            <tr>
                                <th scope="col"><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_TITLE',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_DATE',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_STATUS',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_CREATED',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_ACTIONS', $langarray) ?><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_ACTIONS', $textlangarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $count =  count($newsAnnouncements);
                            if(!empty($count >0 )){ ?>
                            <?php foreach ($newsAnnouncements as $newsAnnouncement): ?>
                            <tr>
                                <td><?= h($newsAnnouncement->title) ?></td>
                                <td><?= h(date('m-d-Y', strtotime($newsAnnouncement->date))) ?></td>
                                <td><?= ($newsAnnouncement->status == 0) ? 'ACTIVE' : (($newsAnnouncement->status == 1) ? 'INACTIVE' : 'DELETED') ?></td>
                                <td><?= h(date("m-d-Y", strtotime($newsAnnouncement->created_at))) ?></td>
                                <td class="actions">
                                    
                                    <?= $this->Html->link(__('<i class="fa fa-eye" aria-hidden="true" title="View"></i>'), ['action' => 'view', $newsAnnouncement->id],['escape'=>false]) ?>
                                    <?php  if(in_array($user_main_role_id, Configure::read('add_news_announcement_access'))) { ?>
                                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $newsAnnouncement->id],['escape'=>false]) ?>
                                    <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'processtype_delete','id' => $newsAnnouncement->id]) ?>
                                    <?php  } ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php } 
                            else { ?>
                            <tr><td colspan="10">No record found</td></tr>
                           <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7">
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

<script>
    $(document).ready(function () {
        //$('.footable').footable({'ordering' : false});

        $(".processtype_delete").on("click",function(e){
            e.preventDefault();
            var doc_id = $(this).attr("id");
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
                        url: base_url + "/admin/news-announcements/delete/" + doc_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                            location.reload();
                        }
                    });
                } 
            });
        });
    });
</script>