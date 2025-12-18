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
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-pencil"></i><?= $this->Html->link($this->Custom->langSettings('DOCUMENT_EDITING_TITLE',$setlanguage), ['action' => 'edit', $document->id]) ?></li>
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-trash-o"></i><?= $this->Form->postLink($this->Custom->langSettings('DOCUMENT_VIEW_TITLE_DELETE',$setlanguage), ['action' => 'delete', $document->id], ['confirm' => __('Are you sure you want to delete # {0}?', $document->id)]) ?></li>
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-list"></i><?= $this->Html->link($this->Custom->langSettings('DOCUMENT_VIEW_TITLE_LISTING',$setlanguage), ['action' => 'index']) ?></li>
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-wrench"></i><?= $this->Html->link($this->Custom->langSettings('DOCUMENT_VIEW_TITLE_ADD',$setlanguage), ['action' => 'add']) ?></li>
                </ul>
            </div>
        </div>
    
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><?=  h($document->documents_category->category) ?></h3>
                </div>
                <div class="ibox-content">
                    <table class="table">
                        <tr>
                            <th scope="row"><?= $this->Custom->langSettings('DOCUMENT_FIELD_TYPE',$setlanguage) ?></th>
                            <td><?= h($document->documents_category->category) ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->langSettings('DOCUMENT_FIELD_UPLOAD',$setlanguage) ?></th>
                            <td><?= h($document->document) ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>
                            <td><?= h(($document->status == 0) ? "Active" : "Inactive")   ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>