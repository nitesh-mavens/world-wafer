
<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\NewsAnnouncement $newsAnnouncements
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
 ?>
<div class="row">
    <div class="col-lg-12">
        <!--div class="top-buttons pull-right">
            <ul class="no-padding">
                <li class="btn btn-sm btn-white"><i class="fa fa-trash-o"></i><?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $newsAnnouncement->id], ['confirm' => __('Are you sure you want to delete # {0}?', $newsAnnouncement->id)]) ?> </li>
                <li class="btn btn-sm btn-white"><i class="fa fa-cogs"></i><?= $this->Html->link(__('Back'), ['action' => 'index']) ?> </li>
            </ul>
        </div-->
        <div class="ibox float-e-margins">
            <div class="ibox-title pend-order">
                <h5><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_EDIT',$langarray) ?></h5>
                <div class="ibox-tools">
                    <div class="btn-group ">
                    </div>
                </div>
            </div>
            <div class="ibox-content">
                <?= $this->Form->create($newsAnnouncement,['class'=>'form-horizontal','id' => 'newsForm']) ?>
                    <div class="row">
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <?=$this->Form->control('title',['readonly'=>false, 'autocomplete'=>'off', 'class'=>'form-control', 'label'=>$this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_TITLE',$langarray).'*'])?>
                        </div>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <?=$this->Form->control('description',['readonly'=>false, 'autocomplete'=>'off', 'class'=>'form-control', 'label'=>$this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_DESC',$langarray).'*'])?>
                        </div>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <?=$this->Form->control('date',['readonly'=>true, 'autocomplete'=>'off', 'class'=>'form-control datepicker','type'=>'text', 'value'=>date('m-d-Y', strtotime($newsAnnouncement->date)), 'label'=>$this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_DATE',$langarray)])?>
                        </div>
                        
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <?=$this->Form->control('status',['class'=>'form-control', 'options'=>['ACTIVE', 'INACTIVE'], 'label'=>$this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_STATUS',$langarray)])?>
                        </div>
                    </div>
                    
                    <div class="text-right m-t-sm">
                        <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_NEWS_ANNOUNCEMENT_CANCEL_BUTTON',$langarray), array('action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_NEWS_ANNOUNCEMENT_CANCEL_BUTTON', $helptextlangarray)));?>
                        <?php  if(in_array($user_main_role_id, Configure::read('add_news_announcement_access'))) {  ?>
                        <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_NEWS_ANNOUNCEMENT_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('UPDATE_NEWS_ANNOUNCEMENT_BUTTON', $helptextlangarray)]); ?>
                    <?php } ?>
                    </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
    $(function(){
        $('.datepicker').datepicker({
            format : 'mm-dd-yyyy',
            startDate : new Date()
        })
    });
    // chahat -- validation
   $(document).ready(function () {
   
   $("#newsForm").validate({
         rules: {
             title: {
                 required: true,
                         normalizer: function(value){
                             return $.trim(value);
                         }
                         
            },
            description: {
                 required: true,
                         normalizer: function(value){
                             return $.trim(value);
                         }
            }
        },
         messages: {
             title: "Please insert title.",
             description: "Please insert description.",
        }
     });
 });
</script>