<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Synonym $synonym
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Synonym'), ['action' => 'edit', $synonym->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Synonym'), ['action' => 'delete', $synonym->id], ['confirm' => __('Are you sure you want to delete # {0}?', $synonym->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Synonyms'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Synonym'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Synonym Values'), ['controller' => 'SynonymValues', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Synonym Value'), ['controller' => 'SynonymValues', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="synonyms view large-9 medium-8 columns content">
    <h3><?= h($synonym->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($synonym->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($synonym->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($synonym->created_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modiefied By') ?></th>
            <td><?= $this->Number->format($synonym->modiefied_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($synonym->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($synonym->modified) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Synonym Values') ?></h4>
        <?php if (!empty($synonym->synonym_values)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Synonym Id') ?></th>
                <th scope="col"><?= __('Parameter Id') ?></th>
                <th scope="col"><?= __('Parameter Values Id') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($synonym->synonym_values as $synonymValues): ?>
            <tr>
                <td><?= h($synonymValues->id) ?></td>
                <td><?= h($synonymValues->synonym_id) ?></td>
                <td><?= h($synonymValues->parameter_id) ?></td>
                <td><?= h($synonymValues->parameter_values_id) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'SynonymValues', 'action' => 'view', $synonymValues->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'SynonymValues', 'action' => 'edit', $synonymValues->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'SynonymValues', 'action' => 'delete', $synonymValues->id], ['confirm' => __('Are you sure you want to delete # {0}?', $synonymValues->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
