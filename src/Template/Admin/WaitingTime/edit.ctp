<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\WaitingTime $waitingTime
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $waitingTime->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $waitingTime->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Waiting Time'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Orders'), ['controller' => 'Orders', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Order'), ['controller' => 'Orders', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="waitingTime form large-9 medium-8 columns content">
    <?= $this->Form->create($waitingTime) ?>
    <fieldset>
        <legend><?= __('Edit Waiting Time') ?></legend>
        <?php
            echo $this->Form->control('business_unit_id');
            echo $this->Form->control('order_id', ['options' => $orders]);
            echo $this->Form->control('status');
            echo $this->Form->control('time');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
