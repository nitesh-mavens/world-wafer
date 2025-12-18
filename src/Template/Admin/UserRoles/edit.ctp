<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UserRole $userRole
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $userRole->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $userRole->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List User Roles'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="userRoles form large-9 medium-8 columns content">
    <?= $this->Form->create($userRole) ?>
    <fieldset>
        <legend><?= __('Edit User Role') ?></legend>
        <?php
        $roleArray = array('admin'=>'Admin','wafer_service_engineer'=>'Wafer Service Engineer','internal_registrant'=>'Internal Registrant','external_registrant'=>'External Registrant');
            echo $this->Form->control('role',['type'=>'select','options'=> $roleArray]);
            //echo $this->Form->control('status');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
