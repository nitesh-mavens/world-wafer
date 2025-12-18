<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\NewsAnnouncement[]|\Cake\Collection\CollectionInterface $newsAnnouncements
 */
use Cake\Core\Configure;
$action_array = Configure::read('action_array');
$permission_array = Configure::read('permission_array');
$only_view_key = Configure::read('only_view_access');
?>
<div class="row">
    <div class="col-lg-12">
       
        <div class="ibox float-e-margins">
            <div class="ibox-title pend-order">
                <h5><?= $this->Custom->getLangSettings('MANAGE_PERMISSION',$langarray) ?></h5>
                <div class="ibox-tools">
                    <div class="btn-group ">
                        <?php if(isset($history_data) && !empty($history_data)):
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history-new',$id,$history_data['Id']],['escape'=>false , 'class' => 'history']); 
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
                                <?php foreach($action_array as $key=>$value):?>
                                  <th><?=$value['name']?></th>
                                 <?php endforeach;?>
                               <!-- <th>All</th> -->
                               </tr>
                        </thead>
                        
                        <tbody>
                            <?php foreach($permission_data as $permission):?>
                                <tr>
                                    <td>
                                    <?php $value = $permission['access_name'];?>
                                        <?= $permission_array[$value] ?>
                                    </td>
                                    <?php 
                                    foreach($action_array as $rkey=>$rvalue):
                               $arr = explode(',' ,$permission['permission_action']);
                                    ?> <?php // print_r ($rvalue); ?>
                                    <td><input type="checkbox" value="<?=$rkey?>" name="<?=$value?>[<?=$rkey?>]" class = "<?=$rvalue['class']?>" <?=(in_array($rkey,$arr)) ? 'checked' : ''?> /></td>
                                    <?php endforeach;?>
                                  <!-- <td><input type="checkbox" value="" name="<?=$value?>" class = "selectall"  /></td> -->
                                </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table></br></br>
                    <div>
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter cellpadding="0" cellspacing="0">
                    <thead>
                    <tr>
                    <th>Additional Access</th>
                     <th>View</th> 
                    </tr>
                    </thead><tbody>
                    <?php foreach($permission_data_view as $permission_view):?>
                                <tr>
                                    <td>
                                    <?php 
                            //        print_r($permission_view); die();
                                    $value = $permission_view['access_name'];?>
                                        <?= $permission_array[$value] ?>
                                    </td>
                                     <td><input type="checkbox" value="<?=$only_view_key?>" name="<?=$value?>[<?=$only_view_key?>]" class = "" <?=( $permission_view['permission_action'] == $only_view_key) ? 'checked' : ''?> /></td>
                                    
                                  <!-- <td><input type="checkbox" value="" name="<?=$value?>" class = "selectall"  /></td> -->
                                </tr>
                            <?php endforeach;?>
                    </tbody></table>
                    </div>
                    <div class="text-right m-t-sm">
                        <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL',$langarray), array('action' => 'index'), array('class' => 'btn btn-white'));?>
                        <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE',$langarray), ['class' => 'btn btn-primary']); ?>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$('input[type=checkbox][class="selectall"]').click(function (event) {
        var checked = $(this).is(':checked');
        if (checked) {
           $(this).closest('tr').find('input[type=checkbox][class="action"]').prop('checked', true);
            }
            else {
            $(this).closest('tr').find('input[type=checkbox][class="action"]').prop('checked', false); 
        }
           
});
$('input[type=checkbox][class="action"]').click(function (event) {
        var checked = $(this).is(':checked');
        if (!checked) {
        $(this).closest('tr').find('input[type=checkbox][class="selectall"]').prop('checked', false); 
        }
        else
        {  
         //  var check = $(this).closest('tr').find('input[type=checkbox][class="action"]').is(':checked');
           var total=$(this).closest('tr').find('input[type=checkbox][class="action"]:checked').length;
           console.log("check");
           console.log(total);
          if (total == 4)
          {
            $(this).closest('tr').find('input[type=checkbox][class="selectall"]').prop('checked', true);    
          } 
             
        } 
        
        });
</script>