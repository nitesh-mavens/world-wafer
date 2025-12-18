<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RequiredDocument $requiredDocument
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Required Document'), ['action' => 'edit', $requiredDocument->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Required Document'), ['action' => 'delete', $requiredDocument->id], ['confirm' => __('Are you sure you want to delete # {0}?', $requiredDocument->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Required Documents'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Required Document'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Orders'), ['controller' => 'Orders', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Order'), ['controller' => 'Orders', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="requiredDocuments view large-9 medium-8 columns content">
    <h3><?= h($requiredDocument->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Order') ?></th>
            <td><?= $requiredDocument->has('order') ? $this->Html->link($requiredDocument->order->id, ['controller' => 'Orders', 'action' => 'view', $requiredDocument->order->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($requiredDocument->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Uploaded Document') ?></th>
            <td><?= h($requiredDocument->uploaded_document) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Status') ?></th>
            <td><?= h($requiredDocument->status) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($requiredDocument->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($requiredDocument->created_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified By') ?></th>
            <td><?= $this->Number->format($requiredDocument->modified_by) ?></td>
        </tr>
    </table>
    <div class="row">
        <h4><?= __('Note') ?></h4>
        <?= $this->Text->autoParagraph(h($requiredDocument->note)); ?>
    </div>
</div>
