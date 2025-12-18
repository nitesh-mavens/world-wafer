<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TagHistory[]|\Cake\Collection\CollectionInterface $tagHistory
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Tag History'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Tags'), ['controller' => 'Tags', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Tag'), ['controller' => 'Tags', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Sites'), ['controller' => 'Sites', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Site'), ['controller' => 'Sites', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="tagHistory index large-9 medium-8 columns content">
    <h3><?= __('Tag History') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('tag_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('tag_name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('site_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('status') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created_at') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modfied_at') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tagHistory as $tagHistory): ?>
            <tr>
                <td><?= $this->Number->format($tagHistory->id) ?></td>
                <td><?= $tagHistory->has('tag') ? $this->Html->link($tagHistory->tag->id, ['controller' => 'Tags', 'action' => 'view', $tagHistory->tag->id]) : '' ?></td>
                <td><?= h($tagHistory->tag_name) ?></td>
                <td><?= $tagHistory->has('site') ? $this->Html->link($tagHistory->site->id, ['controller' => 'Sites', 'action' => 'view', $tagHistory->site->id]) : '' ?></td>
                <td><?= $this->Number->format($tagHistory->status) ?></td>
                <td><?= $this->Number->format($tagHistory->created_by) ?></td>
                <td><?= h($tagHistory->created_at) ?></td>
                <td><?= $this->Number->format($tagHistory->modified_by) ?></td>
                <td><?= h($tagHistory->modfied_at) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $tagHistory->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $tagHistory->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $tagHistory->id], ['confirm' => __('Are you sure you want to delete # {0}?', $tagHistory->id)]) ?>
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
