<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site[]|\Cake\Collection\CollectionInterface $sites
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('database_update',$langarray) ?></h5>
                    <div class="ibox-tools">
                        <div class="btn-group ">
                        <?php  if($valsCount > 1):
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'db-update-history',$days['id'],$days_history],['target'=> '_blank' ,'escape'=>false , 'class' => 'history']); 
                            endif;
                        ?>
                        </div>
                    </div>
                </div>
                <div class="ibox-content">
                <form method="post" action="<?php echo Configure::read('site_url_s');; ?>admin/DbUpdate/update" class="form-horizontal">
                <div class="wrapper-content-inner animated fadeInRight">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group height-label">
                                <label class="col-lg-12 control-label">
                                    <?php echo 'Cron Run Date'; //$this->Custom->langtextSettings('cron_database_update_after_days', $setlanguage) ?>
                                </label>
                                    <div class="col-lg-4 orderslist">
                                        <div class="params_val-main stakes">
                                            <input type="hidden" name="id" value="<?php echo  $days['id'] ?>" >
                                            <input type="hidden" name="modified_by" value="<?php echo  $current_user['id'] ?>" >
                                            <?php
                                                $datenew = $days['db_update_date'];
                                                if($datenew == ''){
                                                    $datenew = date('M-d-Y');
                                                }else{
                                                    $datenew = date('M-d-Y', strtotime($datenew));
                                                }
                                            ?>
                                            <input type="text" name="db_update_date" readonly class="form-control" id="calender" value="<?php echo $datenew; ?>">
                                        </div> 
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group height-label">
                                            <label class="col-lg-12 control-label">Automatically Move Database </label>
                                            <div class="col-lg-12">
                                                <label class="custom-check">
                                                <?php
                                                    $checkbox = '';
                                                    if($days['is_enabled'] == 1){
                                                        $checkbox = 'checked';   
                                                    }
                                                ?>
                                                    <input type="checkbox" <?php echo $checkbox ?> name="is_enabled" id="auto_send" autocomplete = "false" ><span></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                        <div class=" text-left m-t-sm">
                         <?php //echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL',$langarray), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                         <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE',$langarray), ['class' => 'btn btn-primary']); ?>
                        </div>
                       <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function (){
    $("#calender").datepicker({
        autoclose: true,
        todayHighlight: true,
        format: 'M-dd-yyyy',
        changeYear: true
    });
});
</script>