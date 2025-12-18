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
                    <li class="btn btn-sm btn-white new-button"><i class="fa fa-pencil"></i><?= $this->Html->link(__($this->Custom->getLangSettings('PROCESS_PARAMS_EDIT_TITLE',$langarray)), ['action' => 'edit', $processParameter->id]) ?></li>
                    <li class="btn btn-sm btn-white new-button"><i class="fa fa-trash-o"></i><?= $this->Form->postLink(__($this->Custom->getLangSettings('PROCESS_PARAMS_VIEW_TITLE_DELETE',$langarray)), ['action' => 'delete', $processParameter->id], ['confirm' => __('Are you sure you want to delete # {0}?', $processParameter->id)]) ?></li>
                    <li class="btn btn-sm btn-white new-button"><i class="fa fa-list"></i><?= $this->Html->link(__($this->Custom->getLangSettings('PROCESS_PARAMS_VIEW_TITLE_LISTING',$langarray)), ['action' => 'index']) ?></li>
                    <li class="btn btn-sm btn-white new-button"><i class="fa fa-wrench"></i><?= $this->Html->link(__($this->Custom->getLangSettings('PROCESS_PARAMS_VIEW_TITLE_ADD',$langarray)), ['action' => 'add']) ?></li>
                </ul>
           </div>
        </div>
    
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><?=  h($processParameter->parameter_name) ?></h3>
                </div>
                <div class="ibox-content">
                    <table class="table">
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_NAME',$langarray) ?></th>
                            <td><?= h($processParameter->parameter_name) ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_KEYWORDS',$langarray) ?></th>
                            <td><?= h($processParameter->keywords) ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_TYPE',$langarray) ?></th>
                            <td><?= $processParameter->process_type->process_type ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>
                            <td><?= h(($processParameter->status == 0) ? "Active" : "Inactive")   ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>