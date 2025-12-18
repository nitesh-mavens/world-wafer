<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\BusinessUnit $businessUnit
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Business Unit'), ['action' => 'edit', $businessUnit->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Business Unit'), ['action' => 'delete', $businessUnit->id], ['confirm' => __('Are you sure you want to delete # {0}?', $businessUnit->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Business Units'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Business Unit'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Departments'), ['controller' => 'Departments', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Department'), ['controller' => 'Departments', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Tools'), ['controller' => 'Tools', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Tool'), ['controller' => 'Tools', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="businessUnits view large-9 medium-8 columns content">
    <h3><?= h($businessUnit->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($businessUnit->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Abbreviated Name') ?></th>
            <td><?= h($businessUnit->abbreviated_name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Physical Street Address') ?></th>
            <td><?= h($businessUnit->physical_street_address) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Physical Postal Code') ?></th>
            <td><?= h($businessUnit->physical_postal_code) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Physical State') ?></th>
            <td><?= h($businessUnit->physical_state) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Physical City') ?></th>
            <td><?= h($businessUnit->physical_city) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Physical Town') ?></th>
            <td><?= h($businessUnit->physical_town) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Shipping Postal Code') ?></th>
            <td><?= h($businessUnit->shipping_postal_code) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Shipping State') ?></th>
            <td><?= h($businessUnit->shipping_state) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Shipping City') ?></th>
            <td><?= h($businessUnit->shipping_city) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Shipping Town') ?></th>
            <td><?= h($businessUnit->shipping_town) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Telephone Number') ?></th>
            <td><?= h($businessUnit->telephone_number) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Fax Number') ?></th>
            <td><?= h($businessUnit->fax_number) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Status') ?></th>
            <td><?= h($businessUnit->status) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($businessUnit->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($businessUnit->created_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified By') ?></th>
            <td><?= $this->Number->format($businessUnit->modified_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($businessUnit->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($businessUnit->modified) ?></td>
        </tr>
    </table>
    <div class="row">
        <h4><?= __('Shipping Street Address') ?></h4>
        <?= $this->Text->autoParagraph(h($businessUnit->shipping_street_address)); ?>
    </div>
    <div class="related">
        <h4><?= __('Related Departments') ?></h4>
        <?php if (!empty($businessUnit->departments)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Name') ?></th>
                <th scope="col"><?= __('Abbreviated Name') ?></th>
                <th scope="col"><?= __('Business Unit Id') ?></th>
                <th scope="col"><?= __('Provider Bu') ?></th>
                <th scope="col"><?= __('Approver Email Id') ?></th>
                <th scope="col"><?= __('Approver User Id') ?></th>
                <th scope="col"><?= __('Sales Person Email') ?></th>
                <th scope="col"><?= __('Sales Person Id') ?></th>
                <th scope="col"><?= __('Ship Person Email') ?></th>
                <th scope="col"><?= __('Ship Person Id') ?></th>
                <th scope="col"><?= __('Purchase Person Email') ?></th>
                <th scope="col"><?= __('Purchase Person Id') ?></th>
                <th scope="col"><?= __('Ship To Address') ?></th>
                <th scope="col"><?= __('Ship From Address') ?></th>
                <th scope="col"><?= __('Status') ?></th>
                <th scope="col"><?= __('Last Order Count') ?></th>
                <th scope="col"><?= __('Successor Flag') ?></th>
                <th scope="col"><?= __('Created By') ?></th>
                <th scope="col"><?= __('Modified By') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($businessUnit->departments as $departments): ?>
            <tr>
                <td><?= h($departments->id) ?></td>
                <td><?= h($departments->name) ?></td>
                <td><?= h($departments->abbreviated_name) ?></td>
                <td><?= h($departments->business_unit_id) ?></td>
                <td><?= h($departments->provider_bu) ?></td>
                <td><?= h($departments->approver_email_id) ?></td>
                <td><?= h($departments->approver_user_id) ?></td>
                <td><?= h($departments->sales_person_email) ?></td>
                <td><?= h($departments->sales_person_id) ?></td>
                <td><?= h($departments->ship_person_email) ?></td>
                <td><?= h($departments->ship_person_id) ?></td>
                <td><?= h($departments->purchase_person_email) ?></td>
                <td><?= h($departments->purchase_person_id) ?></td>
                <td><?= h($departments->ship_to_address) ?></td>
                <td><?= h($departments->ship_from_address) ?></td>
                <td><?= h($departments->status) ?></td>
                <td><?= h($departments->last_order_count) ?></td>
                <td><?= h($departments->successor_flag) ?></td>
                <td><?= h($departments->created_by) ?></td>
                <td><?= h($departments->modified_by) ?></td>
                <td><?= h($departments->created) ?></td>
                <td><?= h($departments->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Departments', 'action' => 'view', $departments->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Departments', 'action' => 'edit', $departments->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Departments', 'action' => 'delete', $departments->id], ['confirm' => __('Are you sure you want to delete # {0}?', $departments->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Tools') ?></h4>
        <?php if (!empty($businessUnit->tools)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Process Type Id') ?></th>
                <th scope="col"><?= __('Tool Manufacturer') ?></th>
                <th scope="col"><?= __('Tool Name') ?></th>
                <th scope="col"><?= __('Hex Id') ?></th>
                <th scope="col"><?= __('Business Unit Id') ?></th>
                <th scope="col"><?= __('Department Id') ?></th>
                <th scope="col"><?= __('Tool Owner') ?></th>
                <th scope="col"><?= __('Tool Owner Email') ?></th>
                <th scope="col"><?= __('Area') ?></th>
                <th scope="col"><?= __('Application') ?></th>
                <th scope="col"><?= __('Tool Type') ?></th>
                <th scope="col"><?= __('Tool Image') ?></th>
                <th scope="col"><?= __('Processes') ?></th>
                <th scope="col"><?= __('Cost') ?></th>
                <th scope="col"><?= __('Processing Time') ?></th>
                <th scope="col"><?= __('Wait Time') ?></th>
                <th scope="col"><?= __('Memo') ?></th>
                <th scope="col"><?= __('Status') ?></th>
                <th scope="col"><?= __('Created By') ?></th>
                <th scope="col"><?= __('Modified By') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($businessUnit->tools as $tools): ?>
            <tr>
                <td><?= h($tools->id) ?></td>
                <td><?= h($tools->process_type_id) ?></td>
                <td><?= h($tools->tool_manufacturer) ?></td>
                <td><?= h($tools->tool_name) ?></td>
                <td><?= h($tools->hex_id) ?></td>
                <td><?= h($tools->business_unit_id) ?></td>
                <td><?= h($tools->department_id) ?></td>
                <td><?= h($tools->tool_owner) ?></td>
                <td><?= h($tools->tool_owner_email) ?></td>
                <td><?= h($tools->area) ?></td>
                <td><?= h($tools->application) ?></td>
                <td><?= h($tools->tool_type) ?></td>
                <td><?= h($tools->tool_image) ?></td>
                <td><?= h($tools->processes) ?></td>
                <td><?= h($tools->cost) ?></td>
                <td><?= h($tools->processing_time) ?></td>
                <td><?= h($tools->wait_time) ?></td>
                <td><?= h($tools->Memo) ?></td>
                <td><?= h($tools->status) ?></td>
                <td><?= h($tools->created_by) ?></td>
                <td><?= h($tools->modified_by) ?></td>
                <td><?= h($tools->created) ?></td>
                <td><?= h($tools->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Tools', 'action' => 'view', $tools->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Tools', 'action' => 'edit', $tools->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Tools', 'action' => 'delete', $tools->id], ['confirm' => __('Are you sure you want to delete # {0}?', $tools->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
