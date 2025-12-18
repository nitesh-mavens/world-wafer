<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\WaitingTime[]|\Cake\Collection\CollectionInterface $waitingTime
 */
use Cake\Core\Configure;
?>

<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('AVERAGE_WAITING_FIELD_TIME_STATUS', $langarray) ?></h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_STATUS', $langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('AVERAGE_WAITING_TIME_FIELD', $langarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            foreach ($average_time as $average): ?>
                                <tr>
                                    <td><?= h($this->Custom->modify($average->status)) ?></td>
                                    <td><?= h(round($average->average). " Minutes") ?></td>
                                </tr>
    <?php
endforeach; ?>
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


<!--nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Waiting Time'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Orders'), ['controller' => 'Orders', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Order'), ['controller' => 'Orders', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="waitingTime index large-9 medium-8 columns content">
    <h3><?= __('Waiting Time') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('business_unit_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('order_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('status') ?></th>
                <th scope="col"><?= $this->Paginator->sort('time') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($waitingTime as $waitingTime): ?>
            <tr>
                <td><?= $this->Number->format($waitingTime->id) ?></td>
                <td><?= $this->Number->format($waitingTime->business_unit_id) ?></td>
                <td><?= $waitingTime->has('order') ? $this->Html->link($waitingTime->order->id, ['controller' => 'Orders', 'action' => 'view', $waitingTime->order->id]) : '' ?></td>
                <td><?= h($waitingTime->status) ?></td>
                <td><?= $this->Number->format($waitingTime->time) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $waitingTime->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $waitingTime->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $waitingTime->id], ['confirm' => __('Are you sure you want to delete # {0}?', $waitingTime->id)]) ?>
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
</div-->
