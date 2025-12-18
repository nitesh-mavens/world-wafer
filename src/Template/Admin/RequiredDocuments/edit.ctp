<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RequiredDocument $requiredDocument
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $requiredDocument->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $requiredDocument->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Required Documents'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Orders'), ['controller' => 'Orders', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Order'), ['controller' => 'Orders', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="requiredDocuments form large-9 medium-8 columns content">
    <?= $this->Form->create($requiredDocument) ?>
    <fieldset>
        <legend><?= __('Edit Required Document') ?></legend>
        <?php
            echo $this->Form->control('order_id', ['options' => $orders]);
            echo $this->Form->control('name');
            echo $this->Form->control('uploaded_document');
            echo $this->Form->control('note');
            echo $this->Form->control('status');
            echo $this->Form->control('created_by');
            echo $this->Form->control('modified_by');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
