<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\NewsAnnouncement[]|\Cake\Collection\CollectionInterface $newsAnnouncements
 */
?>

<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title pend-order">
                <h5><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT',$langarray) ?></h5>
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
                                <th scope="col"><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_DATE',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_FLOW_LISTING_TITLE',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_DESC',$langarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($news as $newsAnnouncement): ?>
                            <tr>
                                <td><?= h(date('m-d-Y', strtotime($newsAnnouncement->date))) ?></td>
                                <td><?= h($newsAnnouncement->title) ?></td>
                                <td><?= h($newsAnnouncement->description) ?></td>
                                
                            </tr>
                            <?php endforeach; ?>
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
        $('.footable').footable({'ordering' : false});
    });
</script>