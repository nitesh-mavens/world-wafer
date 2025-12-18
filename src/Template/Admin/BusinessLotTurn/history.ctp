<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\BusinessUnit $businessUnit
 */
?>
<div class="wrapper-content-inner animated fadeInRight">

    <?php if ($historyid && !empty($lotturn_history) && !empty($lotturn)) {
    //pr($businessUnit);
    //die;?>


    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php
//                     echo '<pre>';
// print_r($lotturn_history); die;
                if (array_key_exists('bu_id', $compare_result)) {
                ?>
                        <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('LOT_TURN_BUSINESS_NAME', $langarray)?> : </span><?=$lotturn_history['bu']['name']?></h5>
                    <?php

                } else {
                    ?>
                        <h5><span><?=$this->Custom->getLangSettings('LOT_TURN_BUSINESS_NAME', $langarray)?> : </span><?=$lotturn_history['bu']['name']?></h5>
                    <?php
                }

                if (array_key_exists('date_from', $compare_result)) {
                    ?>
                        <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('LOT_TURN_START_FROM', $langarray)?> : </span><?=h(date('m/d/Y', strtotime($lotturn_history['date_from'])))?></h5>
                    <?php

                } else {
                    ?>
                        <h5><span><?=$this->Custom->getLangSettings('LOT_TURN_START_FROM', $langarray)?> : </span><?=h(date('m/d/Y', strtotime($lotturn_history['date_from'])))?></h5>
                    <?php
                }

                if (array_key_exists('date_to', $compare_result)) {
                    ?>
                        <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('LOT_TURN_END_FROM', $langarray)?> : </span><?=h(date('m/d/Y', strtotime($lotturn_history['date_to'])))?></h5>
                    <?php

                } else {
                    ?>
                        <h5><span><?=$this->Custom->getLangSettings('LOT_TURN_END_FROM', $langarray)?> : </span><?=h(date('m/d/Y', strtotime($lotturn_history['date_to'])))?></h5>
                    <?php
                }

                if (array_key_exists('lot_turn', $compare_result)) {
                    ?>
                        <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('LOT_TURN_LOT_TURN', $langarray)?> : </span><?=$lotturn_history['lot_turn']?></h5>
                    <?php

                } else {
                    ?>
                        <h5><span><?=$this->Custom->getLangSettings('LOT_TURN_LOT_TURN', $langarray)?> : </span><?=$lotturn_history['lot_turn']?></h5>
                    <?php
                }

                 if (array_key_exists('lot_turn_eur', $compare_result)) {
                ?>
                        <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('LOT_TURN_LOT_TURN_EUR', $langarray)?> : </span><?=$lotturn_history['lot_turn_eur']?></h5>
                    <?php

                } else {
                    ?>
                        <h5><span><?=$this->Custom->getLangSettings('LOT_TURN_LOT_TURN_EUR', $langarray)?> : </span><?=$lotturn_history['lot_turn_eur']?></h5>
                    <?php
                }

                    if (array_key_exists('note', $compare_result)) {
                        ?>
                        <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('BUSINESS_LOT_TURN_NOTES', $langarray)?> : </span><?=$lotturn_history['note']?></h5>
                    <?php

                } else {
                    ?>
                        <h5><span><?=$this->Custom->getLangSettings('BUSINESS_LOT_TURN_NOTES', $langarray)?> : </span><?=$lotturn_history['note']?></h5>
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
                    <?php

                ?>
                    <h5><span><?=$this->Custom->getLangSettings('LOT_TURN_BUSINESS_NAME', $langarray)?> : </span><?=$lotturn['bu']['name'];?></h5>
                    <h5><span><?=$this->Custom->getLangSettings('LOT_TURN_START_FROM', $langarray)?> : </span><?=h(date('m/d/Y', strtotime($lotturn['date_from'])))?></h5>
                    <h5><span><?=$this->Custom->getLangSettings('LOT_TURN_END_FROM', $langarray)?> : </span><?=h(date('m/d/Y', strtotime($lotturn['date_to'])))?></h5>
                    <h5><span><?=$this->Custom->getLangSettings('LOT_TURN_LOT_TURN', $langarray)?> : </span><?=$lotturn['lot_turn']?></h5>
                    <h5><span><?=$this->Custom->getLangSettings('LOT_TURN_LOT_TURN_EUR', $langarray)?> : </span><?=$lotturn['lot_turn_eur']?></h5>
                    <h5><span><?=$this->Custom->getLangSettings('BUSINESS_LOT_TURN_NOTES', $langarray)?> : </span><?=$lotturn['note']?></h5>
                </div>
            </div>
        </div>
    </div>
    <?php
}?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Business Lot Turn History</h5>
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
                <?php if (!empty($lotturn_history_list)) {
                        $i = count($lotturn_history_list);
                        foreach ($lotturn_history_list as $k => $historydata) {
                            if ($k != 0) {
                                $n = $k - 1;
                                $data = '';
                                $date = '';
                                $date = date('Y-m-d H:i:s', strtotime($lotturn_history_list[$n]['created']));
                                $data = (isset($allUsers[$lotturn_history_list[$n]['modified_by']]) ? $allUsers[$lotturn_history_list[$n]['modified_by']] : '');

                                $icon = '';
                                $time = '';
                                if ($date != '') {
                                    $datetime = new DateTime($date);
                                    $date = $datetime->format('m-d-Y');
                                    $time = $datetime->format('h:i:s A');
                                } else {
                                    $date = '-------';
                                    $time = '-------';
                                }
                                if ($historyid == $historydata['id']) {
                                    $icon = '<i class="fa fa-eye" aria-hidden="true" title="Currently Viewing"></i>';
                                }
                                ?>
                            <tr>
                                <td><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?=$date?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?=$time?></td>
                                <td><?=$data?></td>
                                <td><?=$this->Html->link(__('Version ' . $i), ['action' => 'history', $historydata['business_lot_turn_id'], $historydata['id']], ['escape' => false]) . ' ' . $icon?></td>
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
        <?php if ($historyid && !empty($lotturn_history) && !empty($lotturn)) {?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?=(isset($allUsers[$lotturn['modified_by']]) ? $allUsers[$lotturn['modified_by']] : '')?></h5>
                    <?php
                        $date = '';
                        $date = date('Y-m-d H:i:s', strtotime($lotturn['created']));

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
        <?php }?>
    </div>
</div>
