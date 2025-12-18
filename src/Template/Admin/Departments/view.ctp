<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 */
?>
<div class="wrapper-content-inner">
    <div class="row animated fadeInDown">
        <div class="m-t-md">
            <div class="top-buttons pull-right">
                <ul>
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-pencil"></i><?= $this->Html->link(__('Edit Department'), ['action' => 'edit', $department->id]) ?></li>
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-trash-o"></i><?= $this->Form->postLink(__('Delete Department'), ['action' => 'delete', $department->id], ['confirm' => __('Are you sure you want to delete # {0}?', $department->id)]) ?></li>
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-list"></i><?= $this->Html->link(__('List Departments'), ['action' => 'index']) ?></li>
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-wrench"></i><?= $this->Html->link(__('New Department'), ['action' => 'add']) ?></li>
                </ul>
            </div>
        </div>
    
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><?=  h($department->name) ?></h3>
                </div>
                <div class="ibox-content">
                    <table class="table">
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_NAME',$langarray) ?></th>
                            <td><?= h($department->name) ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ABBREVIATED',$langarray) ?></th>
                            <td><?= h($department->abbreviated_name) ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_WAFER_PROVIDED',$langarray) ?></th>
                            <td><?= h($department->provider_bu) ?></td>
                        </tr>
                        <!--tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_APPROVER_EMAIL',$langarray) ?></th>
                            <td><?= h($department->approver_email_id) ?></td>
                        </tr-->
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SALES_PERSON_EMAIL',$langarray) ?></th>
                            <td><?= h($department->sales_person_email) ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_PERSON_EMAIL',$langarray) ?></th>
                            <td><?= h($department->ship_person_email) ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_PURCHASE_PERSON_EMAIL',$langarray) ?></th>
                            <td><?= h($department->purchase_person_email) ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>
                            <td><?= h(($department->status == 0) ? "Active" : "Inactive")   ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ORGANIZATION',$langarray) ?></th>
                            <td><?= $department->business_unit->name ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_TO',$langarray) ?></th>
                            <td><?= $this->Text->autoParagraph(h($department->ship_to_address)); ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_FROM',$langarray) ?></th>
                            <td><?= $this->Text->autoParagraph(h($department->ship_from_address)); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>