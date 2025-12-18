<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\OrderDocument $orderDocument
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Order Document'), ['action' => 'edit', $orderDocument->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Order Document'), ['action' => 'delete', $orderDocument->id], ['confirm' => __('Are you sure you want to delete # {0}?', $orderDocument->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Order Documents'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Order Document'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="orderDocuments view large-9 medium-8 columns content">
    <h3><?= h($orderDocument->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Document Name') ?></th>
            <td><?= h($orderDocument->document_name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('User Role') ?></th>
            <td><?= h($orderDocument->user_role) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($orderDocument->id) ?></td>
        </tr>
    </table>
</div>
