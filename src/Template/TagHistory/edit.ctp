<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TagHistory $tagHistory
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $tagHistory->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $tagHistory->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Tag History'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Tags'), ['controller' => 'Tags', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Tag'), ['controller' => 'Tags', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Sites'), ['controller' => 'Sites', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Site'), ['controller' => 'Sites', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="tagHistory form large-9 medium-8 columns content">
    <?= $this->Form->create($tagHistory) ?>
    <fieldset>
        <legend><?= __('Edit Tag History') ?></legend>
        <?php
            echo $this->Form->control('tag_id', ['options' => $tags, 'empty' => true]);
            echo $this->Form->control('tag_name');
            echo $this->Form->control('site_id', ['options' => $sites, 'empty' => true]);
            echo $this->Form->control('description');
            echo $this->Form->control('status');
            echo $this->Form->control('created_by');
            echo $this->Form->control('created_at', ['empty' => true]);
            echo $this->Form->control('modified_by');
            echo $this->Form->control('modfied_at');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
