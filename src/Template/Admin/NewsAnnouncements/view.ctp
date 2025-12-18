<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\NewsAnnouncement $newsAnnouncement
 */
?>
<div class="row">
    <div class="col-lg-12">
        <!--div class="top-buttons pull-right">
            <ul class="no-padding">
                <li class="btn btn-sm btn-white"><i class="fa fa-pencil-square-o"></i><?= $this->Html->link(__('Edit'), ['action' => 'edit', $newsAnnouncement->id]) ?> </li>
                <li class="btn btn-sm btn-white"><i class="fa fa-trash-o"></i><?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $newsAnnouncement->id], ['confirm' => __('Are you sure you want to delete # {0}?', $newsAnnouncement->id)]) ?> </li>
                <li class="btn btn-sm btn-white"><i class="fa fa-add"></i><?= $this->Html->link(__('Add new'), ['action' => 'add']) ?> </li>
                <li class="btn btn-sm btn-white"><i class="fa fa-cogs"></i><?= $this->Html->link(__('Back'), ['action' => 'index']) ?> </li>
            </ul>
        </div-->
        <div class="ibox float-e-margins">
            <div class="ibox-title pend-order">
                <h5><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_VIEW',$langarray) ?></h5>
                <div class="ibox-tools">
                    <div class="btn-group ">
                    </div>
                </div>
            </div>
            <div class="ibox-content">
                <?= $this->Form->create($newsAnnouncement,['class'=>'form-horizontal']) ?>
                <fieldset>
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <?=$this->Form->control('title',['readonly'=>true, 'class'=>'form-control', 'label' => $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_TITLE',$langarray) ])?>
                    </div>
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <?=$this->Form->control('description',['readonly'=>true, 'class'=>'form-control', 'label'=>$this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_DESC',$langarray)])?>
                    </div>
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <?=$this->Form->control($this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_DATE',$langarray),['readonly'=>true, 'class'=>'form-control','type'=>'text', 'value'=>date('m-d-Y', strtotime($newsAnnouncement->date))])?>
                    </div>
                    
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <?=$this->Form->control($this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_STATUS',$langarray),['readonly'=>true,'class'=>'form-control', 'type'=>'text',  'value'=>($newsAnnouncement->status == '0') ? 'ACTIVE' : (($newsAnnouncement->status == '1') ? 'INACTIVE' : 'DELETED')])?>
                    </div>
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <?=$this->Form->control($this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_CREATED',$langarray),['readonly'=>true, 'type'=>'text', 'value'=>date('m-d-Y h:i A', strtotime($newsAnnouncement->created_at)), 'class'=>'form-control'])?>
                    </div>
                    <?php if(!empty($newsAnnouncement->modified_at)): ?>
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <?=$this->Form->control($this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_MODIFIED',$langarray),['readonly'=>true, 'type'=>'text', 'value'=>date('m-d-Y h:i A', strtotime($newsAnnouncement->modified_at)), 'class'=>'form-control'])?>
                    </div>
                    <?php endif; ?>
                </fieldset>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>
