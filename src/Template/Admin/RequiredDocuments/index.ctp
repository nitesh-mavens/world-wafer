<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RequiredDocument[]|\Cake\Collection\CollectionInterface $requiredDocuments
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Required Document'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Orders'), ['controller' => 'Orders', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Order'), ['controller' => 'Orders', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="requiredDocuments index large-9 medium-8 columns content">
    <h3><?= __('Required Documents') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('order_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('uploaded_document') ?></th>
                <th scope="col"><?= $this->Paginator->sort('status') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified_by') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($requiredDocuments as $requiredDocument): ?>
            <tr>
                <td><?= $this->Number->format($requiredDocument->id) ?></td>
                <td><?= $requiredDocument->has('order') ? $this->Html->link($requiredDocument->order->id, ['controller' => 'Orders', 'action' => 'view', $requiredDocument->order->id]) : '' ?></td>
                <td><?= h($requiredDocument->name) ?></td>
                <td><?= h($requiredDocument->uploaded_document) ?></td>
                <td><?= h($requiredDocument->status) ?></td>
                <td><?= $this->Number->format($requiredDocument->created_by) ?></td>
                <td><?= $this->Number->format($requiredDocument->modified_by) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $requiredDocument->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $requiredDocument->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $requiredDocument->id], ['confirm' => __('Are you sure you want to delete # {0}?', $requiredDocument->id)]) ?>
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
