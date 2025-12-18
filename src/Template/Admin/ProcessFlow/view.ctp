<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessFlow $processFlow
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Process Flow'), ['action' => 'edit', $processFlow->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Process Flow'), ['action' => 'delete', $processFlow->id], ['confirm' => __('Are you sure you want to delete # {0}?', $processFlow->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Process Flow'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Process Flow'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="processFlow view large-9 medium-8 columns content">
    <h3><?= h($processFlow->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($processFlow->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Document') ?></th>
            <td><?= h($processFlow->document) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Image') ?></th>
            <td><?= h($processFlow->image) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Info') ?></th>
            <td><?= h($processFlow->info) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Flow File') ?></th>
            <td><?= h($processFlow->flow_file) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($processFlow->id) ?></td>
        </tr>
    </table>
</div>
