<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $bU
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit B U'), ['action' => 'edit', $bU->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete B U'), ['action' => 'delete', $bU->id], ['confirm' => __('Are you sure you want to delete # {0}?', $bU->id)]) ?> </li>
        <li><?= $this->Html->link(__('List B U'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New B U'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="bU view large-9 medium-8 columns content">
    <h3><?= h($bU->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($bU->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Status') ?></th>
            <td><?= h($bU->status) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($bU->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Business Unit Id') ?></th>
            <td><?= $this->Number->format($bU->business_unit_id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($bU->created_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified By') ?></th>
            <td><?= $this->Number->format($bU->modified_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($bU->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($bU->modified) ?></td>
        </tr>
    </table>
</div>
