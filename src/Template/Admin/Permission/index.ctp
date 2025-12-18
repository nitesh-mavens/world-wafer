<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\NewsAnnouncement[]|\Cake\Collection\CollectionInterface $newsAnnouncements
 */
use Cake\Core\Configure;
?>
<div class="row">
    <div class="col-lg-12">
        <!--div class="top-buttons pull-left">
            <ul class="no-padding">
                <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link($this->Custom->langSettings('NEWS_ANNOUNCEMENT_ADD',$setlanguage), ['action' => 'add']) ?></li>
            </ul>
        </div-->
        <div class="ibox float-e-margins">
            <div class="ibox-title pend-order">
                <h5><?= $this->Custom->langSettings('MANAGE_PERMISSION',$setlanguage) ?></h5>
                <div class="ibox-tools">
                    <div class="btn-group ">
                        <?php if(isset($history) && !empty($history)):
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$history->id],['escape'=>false , 'class' => 'history']); 
                        endif; ?>
                    </div>
                </div>
            </div>
            <div class="ibox-content">
                <div class="table-responsive">
                <?= $this->Form->create(null,['class'=>'form-horizontal']) ?>
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter cellpadding="0" cellspacing="0">
                        <thead>
                            <tr>
                                <th>&nbsp;</th>
                                <?php foreach(ROLE_ARRAY as $key=>$value):?>
                                <th><?=$value?></th>
                                <?php endforeach;?>
                            </tr>
                        </thead>
                        
                        <tbody>
                            <?php foreach(PERMISSION_ARRAY as $key=>$value):?>
                                <tr>
                                    <td>
                                        <?=$value?>
                                    </td>
                                    <?php foreach(ROLE_ARRAY as $rkey=>$rvalue):?>
                                    <td><input type="checkbox" value="<?=$rkey?>" name="<?=$key?>[<?=$rkey?>]" <?=(in_array($rkey, Configure::read($key))) ? 'checked' : ''?> /></td>
                                    <?php endforeach;?>
                                </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                    <div class="text-right m-t-sm">
                        <?php echo $this->Html->link($this->Custom->langSettings('MANAGE_PERMISSION_CANCEL_BUTTON',$setlanguage), array('action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('MANAGE_PERMISSION_CANCEL_BUTTON', $setlanguage)));?>
                        <?php if($view_only != 2){  echo $this->Form->button($this->Custom->langSettings('UPDATE_MANAGE_PERMISSION_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('UPDATE_MANAGE_PERMISSION_BUTTON', $setlanguage)]); } ?>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>