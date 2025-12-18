<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\WaitingTime $waitingTime
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Waiting Time'), ['action' => 'edit', $waitingTime->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Waiting Time'), ['action' => 'delete', $waitingTime->id], ['confirm' => __('Are you sure you want to delete # {0}?', $waitingTime->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Waiting Time'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Waiting Time'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Orders'), ['controller' => 'Orders', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Order'), ['controller' => 'Orders', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="waitingTime view large-9 medium-8 columns content">
    <h3><?= h($waitingTime->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Order') ?></th>
            <td><?= $waitingTime->has('order') ? $this->Html->link($waitingTime->order->id, ['controller' => 'Orders', 'action' => 'view', $waitingTime->order->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Status') ?></th>
            <td><?= h($waitingTime->status) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($waitingTime->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Business Unit Id') ?></th>
            <td><?= $this->Number->format($waitingTime->business_unit_id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Time') ?></th>
            <td><?= $this->Number->format($waitingTime->time) ?></td>
        </tr>
    </table>
</div>
