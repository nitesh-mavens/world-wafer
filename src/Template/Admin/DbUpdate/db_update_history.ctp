<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */

use Cake\Core\Configure;

?>
<?php
// echo '<pre>';
// print_r($compare_result); die;
//pr($user);
//pr($user_history);
?>

<div class="wrapper-content-inner animated fadeInRight">

    <?php if ($historyid && !empty($db_update_history) && !empty($db_update)) {?>

    <div class="row">

        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php
                    if (array_key_exists('days', $compare_result)) {
                    ?>
                        <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('cron_database_update_after_days', $langarray)?> : </span><?=$db_update_history['days']?></h5>
                    <?php

                    } else {
                    ?>
                    <h5><span><?=$this->Custom->getLangSettings('cron_database_update_after_days', $langarray)?> : </span><?=$db_update_history['days']?></h5>
                    <?php

                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Current: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span><?=$this->Custom->getLangSettings('cron_database_update_after_days', $langarray)?> : </span><?=$db_update['days']?></h5>
                    <h5><span>Created By : </span><?= $allUsers[$db_update['modified_by']]; ?></h5>
                    <h5><span>Created On : </span><?= date('m-d-Y h:i:s A', strtotime($db_update['created']));?> </h5>
                </div>
            </div>
        </div>
    </div>
    <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Versions History</h5>
                </div>
                <div class="ibox-content line-height">
                    <table class="table modify-table">
                                <thead>
                                    <tr>
                                        <th width="40%">Modified On</th>
                                        <th width="40%">Modified By</th>
                                        <th width="20%">Version Code</th>
                                    </tr>
                                </thead>
                                <tbody>
                <?php
                 if (!empty($db_update_history_list)) {

                    $i = count($db_update_history_list);
                    foreach ($db_update_history_list as $k => $historydata) {
                        if ($k != 0) {
                            $n = $k - 1;
                            $data = '';
                            $date = '';
                            $date = $db_update_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');

                            $data = (isset($allUsers[$db_update_history_list[$n]['modified_by']]) ? $allUsers[$db_update_history_list[$n]['modified_by']] : '');
                            $icon = '';
                            if ($historyid == $historydata['id']) {
                                $icon = '<i class="fa fa-eye" aria-hidden="true" title="Currently Viewing"></i>';
                            }
                            $time = '';
                            if ($date != '') {
                                $datetime = new DateTime($date);

                                $date = $datetime->format('m-d-Y');

                                $time =$datetime->format('h:i:s A');

                            
                            } else {
                                $date = '-------';
                                $time = '-------';
                            }
                            ?>
                            <tr>
                                <td><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?=$date?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?=$time?></td>
                                <td><?=$data?></td>
                                <td><?=$this->Html->link(__('Version ' . $i), ['action' => 'db-update-history', $historydata['db_update_days_id'], $historydata['id']], ['escape' => false]) . ' ' . $icon?></td>
                            </tr>
                            <?php
                        $i--;
                                }

                            }
                        }
                        ;?>
                        </tbody>
                        </table>
                </div>
            </div>
        </div>
        <?php if ($historyid && !empty($db_update_history) && !empty($db_update)) {

                ?>
                    <div class="col-lg-6 ui-sortable">
                        <div class="ibox">
                            <div class="ibox-title">
                                <h5>Update Information: </h5>
                            </div>
                            <div class="ibox-content line-height">
                                <h5><span>Modified By : </span><?=(isset($allUsers[$db_update->modified_by]) ? $allUsers[$db_update->modified_by] : '')?></h5>
                                <?php
                                $date = $db_update['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');;

                                if ($date != '') {
                                    $datetime = new DateTime($date);

                                    $date = $datetime->format('m-d-Y');

                                    $time = $datetime->format('h:i:s A');


                                } else {
                                    $date = '-------';
                                    $time = '-------';
                                }
                                ?>
                                <h5><span>Date : </span><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?=$date?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?=$time?></h5>

                                </div>
                        </div>
                    </div>
                    <?php }
            ?>




    </div>

    <?php if (!empty($update_db_history_cron)) { ?>
    <div class="row">
         <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Database Updation History</h5>
                </div>
                <div class="ibox-content line-height">
                    <table class="table modify-table">
                                <thead>
                                    <tr>
                                        <th width="100%">Database Updated</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            if (!empty($update_db_history_cron)) {
                                foreach ($update_db_history_cron as $k => $historydata) { ?>
                                    <tr>
                                        <td><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?php echo date('Y-m-d', strtotime($historydata['created'])) ?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo date('H:i:s', strtotime($historydata['created'])) ?></td>
                                    </tr>
                                <?php
                                }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div> 
    </div> 
    <?php } ?>

</div>
<?=$this->Html->script('jquery.js')?>
<?=$this->Html->script('jquery.validate.js')?>
<?=$this->Html->script('mask.js')?>
<?=$this->Html->script('custom.js')?>

<script type="text/javascript">
    window.base_url = '<?=$this->Url->build('/', true);?>';
</script>
