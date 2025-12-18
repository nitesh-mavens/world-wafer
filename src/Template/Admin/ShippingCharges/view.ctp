<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ShippingCharge $shippingCharge
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Shipping Charge'), ['action' => 'edit', $shippingCharge->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Shipping Charge'), ['action' => 'delete', $shippingCharge->id], ['confirm' => __('Are you sure you want to delete # {0}?', $shippingCharge->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Shipping Charges'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Shipping Charge'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="shippingCharges view large-9 medium-8 columns content">
    <h3><?= h($shippingCharge->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($shippingCharge->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Charge') ?></th>
            <td><?= $this->Number->format($shippingCharge->charge) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Organization') ?></th>
            <td><?= $this->Number->format($shippingCharge->organization) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($shippingCharge->created_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($shippingCharge->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($shippingCharge->modified) ?></td>
        </tr>
    </table>
</div>
