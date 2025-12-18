<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RecipeGroup $recipeGroup
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Recipe Group'), ['action' => 'edit', $recipeGroup->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Recipe Group'), ['action' => 'delete', $recipeGroup->id], ['confirm' => __('Are you sure you want to delete # {0}?', $recipeGroup->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Recipe Groups'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Recipe Group'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Recipes'), ['controller' => 'Recipes', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Recipe'), ['controller' => 'Recipes', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="recipeGroups view large-9 medium-8 columns content">
    <h3><?= h($recipeGroup->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Group Des') ?></th>
            <td><?= h($recipeGroup->group_des) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Recipe') ?></th>
            <td><?= $recipeGroup->has('recipe') ? $this->Html->link($recipeGroup->recipe->id, ['controller' => 'Recipes', 'action' => 'view', $recipeGroup->recipe->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($recipeGroup->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Recipe Order') ?></th>
            <td><?= $this->Number->format($recipeGroup->recipe_order) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($recipeGroup->created_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified By') ?></th>
            <td><?= $this->Number->format($recipeGroup->modified_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($recipeGroup->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($recipeGroup->modified) ?></td>
        </tr>
    </table>
</div>
