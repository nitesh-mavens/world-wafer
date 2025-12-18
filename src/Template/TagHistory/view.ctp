<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TagHistory $tagHistory
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Tag History'), ['action' => 'edit', $tagHistory->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Tag History'), ['action' => 'delete', $tagHistory->id], ['confirm' => __('Are you sure you want to delete # {0}?', $tagHistory->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Tag History'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Tag History'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Tags'), ['controller' => 'Tags', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Tag'), ['controller' => 'Tags', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Sites'), ['controller' => 'Sites', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Site'), ['controller' => 'Sites', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="tagHistory view large-9 medium-8 columns content">
    <h3><?= h($tagHistory->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Tag') ?></th>
            <td><?= $tagHistory->has('tag') ? $this->Html->link($tagHistory->tag->id, ['controller' => 'Tags', 'action' => 'view', $tagHistory->tag->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Tag Name') ?></th>
            <td><?= h($tagHistory->tag_name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Site') ?></th>
            <td><?= $tagHistory->has('site') ? $this->Html->link($tagHistory->site->id, ['controller' => 'Sites', 'action' => 'view', $tagHistory->site->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($tagHistory->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Status') ?></th>
            <td><?= $this->Number->format($tagHistory->status) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($tagHistory->created_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified By') ?></th>
            <td><?= $this->Number->format($tagHistory->modified_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created At') ?></th>
            <td><?= h($tagHistory->created_at) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modfied At') ?></th>
            <td><?= h($tagHistory->modfied_at) ?></td>
        </tr>
    </table>
    <div class="row">
        <h4><?= __('Description') ?></h4>
        <?= $this->Text->autoParagraph(h($tagHistory->description)); ?>
    </div>
</div>
