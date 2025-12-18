<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\MeasurementType $measurementType
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Measurement Type'), ['action' => 'edit', $measurementType->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Measurement Type'), ['action' => 'delete', $measurementType->id], ['confirm' => __('Are you sure you want to delete # {0}?', $measurementType->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Measurement Type'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Measurement Type'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Measurement Type Values'), ['controller' => 'MeasurementTypeValues', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Measurement Type Value'), ['controller' => 'MeasurementTypeValues', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="measurementType view large-9 medium-8 columns content">
    <h3><?= h($measurementType->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Measurement Type Name') ?></th>
            <td><?= h($measurementType->measurement_type_name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($measurementType->id) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Measurement Type Values') ?></h4>
        <?php if (!empty($measurementType->measurement_type_values)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Measurement Type Id') ?></th>
                <th scope="col"><?= __('Measurement Unit') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($measurementType->measurement_type_values as $measurementTypeValues): ?>
            <tr>
                <td><?= h($measurementTypeValues->id) ?></td>
                <td><?= h($measurementTypeValues->measurement_type_id) ?></td>
                <td><?= h($measurementTypeValues->measurement_unit) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'MeasurementTypeValues', 'action' => 'view', $measurementTypeValues->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'MeasurementTypeValues', 'action' => 'edit', $measurementTypeValues->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'MeasurementTypeValues', 'action' => 'delete', $measurementTypeValues->id], ['confirm' => __('Are you sure you want to delete # {0}?', $measurementTypeValues->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
