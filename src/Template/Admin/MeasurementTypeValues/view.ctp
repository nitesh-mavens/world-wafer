<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\MeasurementTypeValue $measurementTypeValue
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Measurement Type Value'), ['action' => 'edit', $measurementTypeValue->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Measurement Type Value'), ['action' => 'delete', $measurementTypeValue->id], ['confirm' => __('Are you sure you want to delete # {0}?', $measurementTypeValue->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Measurement Type Values'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Measurement Type Value'), ['action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="measurementTypeValues view large-9 medium-8 columns content">
    <h3><?= h($measurementTypeValue->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Measurement Unit') ?></th>
            <td><?= h($measurementTypeValue->measurement_unit) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($measurementTypeValue->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Measurement Type Id') ?></th>
            <td><?= $this->Number->format($measurementTypeValue->measurement_type_id) ?></td>
        </tr>
    </table>
</div>
