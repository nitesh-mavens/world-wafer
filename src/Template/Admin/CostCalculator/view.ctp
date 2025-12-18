<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\CostCalculator $costCalculator
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Cost Calculator'), ['action' => 'edit', $costCalculator->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Cost Calculator'), ['action' => 'delete', $costCalculator->id], ['confirm' => __('Are you sure you want to delete # {0}?', $costCalculator->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Cost Calculator'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Cost Calculator'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Orders'), ['controller' => 'Orders', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Order'), ['controller' => 'Orders', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Sites'), ['controller' => 'Sites', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Site'), ['controller' => 'Sites', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Cost Calculator Details'), ['controller' => 'CostCalculatorDetails', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Cost Calculator Detail'), ['controller' => 'CostCalculatorDetails', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="costCalculator view large-9 medium-8 columns content">
    <h3><?= h($costCalculator->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Order') ?></th>
            <td><?= $costCalculator->has('order') ? $this->Html->link($costCalculator->order->id, ['controller' => 'Orders', 'action' => 'view', $costCalculator->order->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Site') ?></th>
            <td><?= $costCalculator->has('site') ? $this->Html->link($costCalculator->site->id, ['controller' => 'Sites', 'action' => 'view', $costCalculator->site->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Recipe File') ?></th>
            <td><?= h($costCalculator->recipe_file) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($costCalculator->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Wafer Provided By') ?></th>
            <td><?= $this->Number->format($costCalculator->wafer_provided_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Wafer Id') ?></th>
            <td><?= $this->Number->format($costCalculator->wafer_id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Wafer Cost') ?></th>
            <td><?= $this->Number->format($costCalculator->wafer_cost) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Wafer Count') ?></th>
            <td><?= $this->Number->format($costCalculator->wafer_count) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($costCalculator->created_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified By') ?></th>
            <td><?= $this->Number->format($costCalculator->modified_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($costCalculator->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($costCalculator->modified) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Cost Calculator Details') ?></h4>
        <?php if (!empty($costCalculator->cost_calculator_details)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Cost Calculator Id') ?></th>
                <th scope="col"><?= __('Order Id') ?></th>
                <th scope="col"><?= __('Order Lot Details Id') ?></th>
                <th scope="col"><?= __('Recipe Id') ?></th>
                <th scope="col"><?= __('Tool Cost') ?></th>
                <th scope="col"><?= __('S1') ?></th>
                <th scope="col"><?= __('S2') ?></th>
                <th scope="col"><?= __('S3') ?></th>
                <th scope="col"><?= __('S4') ?></th>
                <th scope="col"><?= __('S5') ?></th>
                <th scope="col"><?= __('S6') ?></th>
                <th scope="col"><?= __('S7') ?></th>
                <th scope="col"><?= __('S8') ?></th>
                <th scope="col"><?= __('S9') ?></th>
                <th scope="col"><?= __('S10') ?></th>
                <th scope="col"><?= __('S11') ?></th>
                <th scope="col"><?= __('S12') ?></th>
                <th scope="col"><?= __('S13') ?></th>
                <th scope="col"><?= __('S14') ?></th>
                <th scope="col"><?= __('S15') ?></th>
                <th scope="col"><?= __('S16') ?></th>
                <th scope="col"><?= __('S17') ?></th>
                <th scope="col"><?= __('S18') ?></th>
                <th scope="col"><?= __('S19') ?></th>
                <th scope="col"><?= __('S20') ?></th>
                <th scope="col"><?= __('S21') ?></th>
                <th scope="col"><?= __('S22') ?></th>
                <th scope="col"><?= __('S23') ?></th>
                <th scope="col"><?= __('S24') ?></th>
                <th scope="col"><?= __('S25') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($costCalculator->cost_calculator_details as $costCalculatorDetails): ?>
            <tr>
                <td><?= h($costCalculatorDetails->id) ?></td>
                <td><?= h($costCalculatorDetails->cost_calculator_id) ?></td>
                <td><?= h($costCalculatorDetails->order_id) ?></td>
                <td><?= h($costCalculatorDetails->order_lot_details_id) ?></td>
                <td><?= h($costCalculatorDetails->recipe_id) ?></td>
                <td><?= h($costCalculatorDetails->tool_cost) ?></td>
                <td><?= h($costCalculatorDetails->s1) ?></td>
                <td><?= h($costCalculatorDetails->s2) ?></td>
                <td><?= h($costCalculatorDetails->s3) ?></td>
                <td><?= h($costCalculatorDetails->s4) ?></td>
                <td><?= h($costCalculatorDetails->s5) ?></td>
                <td><?= h($costCalculatorDetails->s6) ?></td>
                <td><?= h($costCalculatorDetails->s7) ?></td>
                <td><?= h($costCalculatorDetails->s8) ?></td>
                <td><?= h($costCalculatorDetails->s9) ?></td>
                <td><?= h($costCalculatorDetails->s10) ?></td>
                <td><?= h($costCalculatorDetails->s11) ?></td>
                <td><?= h($costCalculatorDetails->s12) ?></td>
                <td><?= h($costCalculatorDetails->s13) ?></td>
                <td><?= h($costCalculatorDetails->s14) ?></td>
                <td><?= h($costCalculatorDetails->s15) ?></td>
                <td><?= h($costCalculatorDetails->s16) ?></td>
                <td><?= h($costCalculatorDetails->s17) ?></td>
                <td><?= h($costCalculatorDetails->s18) ?></td>
                <td><?= h($costCalculatorDetails->s19) ?></td>
                <td><?= h($costCalculatorDetails->s20) ?></td>
                <td><?= h($costCalculatorDetails->s21) ?></td>
                <td><?= h($costCalculatorDetails->s22) ?></td>
                <td><?= h($costCalculatorDetails->s23) ?></td>
                <td><?= h($costCalculatorDetails->s24) ?></td>
                <td><?= h($costCalculatorDetails->s25) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'CostCalculatorDetails', 'action' => 'view', $costCalculatorDetails->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'CostCalculatorDetails', 'action' => 'edit', $costCalculatorDetails->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'CostCalculatorDetails', 'action' => 'delete', $costCalculatorDetails->id], ['confirm' => __('Are you sure you want to delete # {0}?', $costCalculatorDetails->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
