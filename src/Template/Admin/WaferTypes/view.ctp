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
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-pencil"></i><?= $this->Html->link($this->Custom->langSettings('WAFER_TYPE_EDIT_TITLE',$setlanguage), ['action' => 'edit', $waferType->id]) ?></li>
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-trash-o"></i><?= $this->Form->postLink($this->Custom->langSettings('WAFER_TYPE_VIEW_TITLE_DELETE',$setlanguage), ['action' => 'delete', $waferType->id], ['confirm' => __('Are you sure you want to delete # {0}?', $waferType->id)]) ?></li>
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-list"></i><?= $this->Html->link($this->Custom->langSettings('WAFER_TYPE_VIEW_TITLE_LISTING',$setlanguage), ['action' => 'index']) ?></li>
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-wrench"></i><?= $this->Html->link($this->Custom->langSettings('WAFER_TYPE_VIEW_TITLE_ADD',$setlanguage), ['action' => 'add']) ?></li>
                </ul>
            </div>
        </div>
    
   
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><?=  h($waferType->wafer_type) ?></h3>
                </div>
                <div class="ibox-content">
                    <table class="table">
                        <tr>
                            <th scope="row"><?= $this->Custom->langSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$setlanguage) ?></th>
                            <td><?= h($waferType->wafer_type) ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>
                            <td><?= h(($waferType->status == 0) ? "Active" : "Inactive")   ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


