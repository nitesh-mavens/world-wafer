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

    <?php if ($historyid && !empty($imec_history) && !empty($imec_setting)) {

    ?>

    <div class="row">

        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php
                    if (array_key_exists('cost_per_lot_turn', $compare_result)) {
                    ?>
                        <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('COST_PER_LOT_TURN_LABEL', $langarray)?> : </span><?=$imec_history['cost_per_lot_turn']?></h5>
                    <?php

                    } else {
                    ?>
                        <h5><span><?=$this->Custom->getLangSettings('COST_PER_LOT_TURN_LABEL', $langarray)?> : </span><?=$imec_history['cost_per_lot_turn']?></h5>
                        <?php

                    }
                    if (array_key_exists('wafer_count_value', $compare_result)) {
                    ?>
                        <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('WAFER_COUNT_VALUE_LABEL', $langarray)?> : </span><?=$imec_history['wafer_count_value']?></h5>
                    <?php

                    } else {
                        ?>
                        <h5><span><?=$this->Custom->getLangSettings('WAFER_COUNT_VALUE_LABEL', $langarray)?> : </span><?=$imec_history['wafer_count_value']?></h5>
                    <?php

                    }
                    if (array_key_exists('evu_time', $compare_result)) {
                        ?>
                        <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('IMEC_EVU_TIME', $langarray)?> : </span><?=$imec_history['evu_time']?></h5>
                    <?php

                    } else {
                        ?>
                        <h5><span><?=$this->Custom->getLangSettings('IMEC_EVU_TIME', $langarray)?> : </span><?=$imec_history['evu_time']?></h5>
                    <?php

                    }

                    if (array_key_exists('process_duration_wafer', $compare_result)) {
                        ?>
                        <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('IMEC_PROCESS_DURATION', $langarray)?> : </span><?=$imec_history['process_duration_wafer']?></h5>
                    <?php

                    } else {
                        ?>
                        <h5><span><?=$this->Custom->getLangSettings('IMEC_PROCESS_DURATION', $langarray)?> : </span><?=$imec_history['process_duration_wafer']?></h5>
                    <?php

                    }
                    if (array_key_exists('lot_turn_tem', $compare_result)) {
                        ?>
                        <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('IMEC_COST_PER_LOTTURN_TEM', $langarray)?> : </span><?=$imec_history['lot_turn_tem']?></h5>
                    <?php

                    } else {
                        ?>
                        <h5><span><?=$this->Custom->getLangSettings('IMEC_COST_PER_LOTTURN_TEM', $langarray)?> : </span><?=$imec_history['lot_turn_tem']?></h5>
                    <?php

                    }

                    if (array_key_exists('created_by', $compare_result)) {
                        ?>
                        <h5 class="deletedrow"><span>Created By : </span><?= $allUsers[$imec_history['created_by']]; ?></h5>
                    <?php

                    } else {
                        ?>
                        <h5><span>Created By : </span><?= $allUsers[$imec_history['created_by']]; ?></h5>
                    <?php

                    }
                    if (array_key_exists('created_on', $compare_result)) {
                        ?>
                        <h5 class="deletedrow">
                            <span>
                                From Date : </span> <?= date('m-d-Y h:i:s A', strtotime($imec_history['created_at'])); ?></h5>
                    <?php

                    } else {
                        ?>
                            <h5><span>From Date : </span><?= date('m-d-Y h:i:s A', strtotime($imec_history['created_at'])); ?></h5>
                        <?php

                    }
                    if (array_key_exists('created_on', $compare_result)) {
                        ?>
                        <h5 class="deletedrow">
                            <span>
                                To Date : </span> <?=date('m-d-Y h:i:s A', strtotime($next_imec_history['created_at']));?></h5>
                    <?php

                    } else {
                        ?>
                            <h5><span>To Date : </span><?=date('m-d-Y h:i:s A', strtotime($next_imec_history['created_at']));?></h5>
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
                    <h5><span><?=$this->Custom->getLangSettings('COST_PER_LOT_TURN_LABEL', $langarray)?> : </span><?=$imec_setting['cost_per_lot_turn']?></h5>
                    <h5><span><?=$this->Custom->getLangSettings('WAFER_COUNT_VALUE_LABEL', $langarray)?> : </span><?=$imec_setting['wafer_count_value']?></h5>
                    <h5><span><?=$this->Custom->getLangSettings('IMEC_EVU_TIME', $langarray)?> : </span><?=$imec_setting['evu_time']?></h5>
                    <h5><span><?=$this->Custom->getLangSettings('IMEC_PROCESS_DURATION', $langarray)?> : </span><?=$imec_setting['process_duration_wafer']?></h5>
                    <h5><span><?=$this->Custom->getLangSettings('IMEC_COST_PER_LOTTURN_TEM', $langarray)?> : </span><?=$imec_setting['lot_turn_tem']?></h5>
                    <h5><span>Created By : </span><?= $allUsers[$imec_setting['created_by']]; ?></h5>
                    <h5><span>Created On : </span><?= date('m-d-Y h:i:s A', strtotime($imec_setting['created_at']));?> </h5>
                </div>
            </div>
        </div>
    </div>
    <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Imec History</h5>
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
                <?php if (!empty($imec_history_history_list)) {

    $i = count($imec_history_history_list);
    foreach ($imec_history_history_list as $k => $historydata) {
        if ($k != 0) {
            $n = $k - 1;
            $data = '';
            $date = '';
            $date = $imec_history_history_list[$n]['created_at']->i18nFormat('yyyy-MM-dd HH:mm:ss');

            $data = (isset($allUsers[$imec_history_history_list[$n]['modified_by']]) ? $allUsers[$imec_history_history_list[$n]['modified_by']] : '');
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
                                <td><?=$this->Html->link(__('Version ' . $i), ['action' => 'ImecHistory', $historydata['imec_setting_id'], $historydata['id']], ['escape' => false]) . ' ' . $icon?></td>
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
        <?php if ($historyid && !empty($imec_history) && !empty($imec_setting)) {
            // echo '<pre>';
            // print_r($imec_setting);

    ?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?=(isset($allUsers[$imec_setting['modified_by']]) ? $allUsers[$imec_setting['modified_by']] : '')?></h5>
                    <?php
                    $date = $imec_setting['created_at']->i18nFormat('yyyy-MM-dd HH:mm:ss');;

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
</div>
<?=$this->Html->script('jquery.js')?>
<?=$this->Html->script('jquery.validate.js')?>
<?=$this->Html->script('mask.js')?>
<?=$this->Html->script('custom.js')?>

<script type="text/javascript">
    window.base_url = '<?=$this->Url->build('/', true);?>';
</script>
