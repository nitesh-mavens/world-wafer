<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\BusinessUnit $measurement_type
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">   
    <?php if($historyid && !empty($measurement_type_values_history) && !empty($measurement_type_values)){ ?>
    
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php 
                    if(array_key_exists('measurement_unit',$compare_result)){?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE',$langarray) ?> : </span><?= $measurement_type_values_history['measurement_unit']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE',$langarray) ?> : </span><?= $measurement_type_values_history['measurement_unit']?></h5>
                    <?php
                    }

                 /*   if(array_key_exists('organization',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= isset($bu_abbr[$measurement_type_values_history['organization']]) ? $bu_abbr[$measurement_type_values_history['organization']] : ""?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= isset($bu_abbr[$measurement_type_values_history['organization']]) ? $bu_abbr[$measurement_type_values_history['organization']] : ""?></h5>
                    <?php
                    } */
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
                    <h5><span><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE',$langarray) ?> : </span><?= $measurement_type_values['measurement_unit']?></h5>
                 <!--   <h5><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$measurement_type_values['organization']]) ? $bu_abbr[$measurement_type_values['organization']] : "")?></h5> -->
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
                    <h5>Measurement Type Units History</h5>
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
                <?php if(!empty($measurement_type_values_history_list)){
                    $i = count($measurement_type_values_history_list);
                    foreach($measurement_type_values_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $measurement_type_values_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$measurement_type_values_history_list[$n]['modified_by']]) && !empty($allUsers[$measurement_type_values_history_list[$n]['modified_by']]) ? $allUsers[$measurement_type_values_history_list[$n]['modified_by']] : '');
                            
                            $icon = '';
                            $time = '';
                            if($date != ''){
                                $datetime = new DateTime($date);
                                $date = $datetime->format('m-d-Y');
                                $time = $datetime->format('h:i:s A');
                            }else{
                                $date = '-------';
                                $time = '-------';
                            }
                            if($historyid == $historydata['id']){
                                $icon = '<i class="fa fa-eye" aria-hidden="true" title="Currently Viewing"></i>';
                            }
                            ?>
                            <tr>
                                <td><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?= $date ?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?= $time ?></td>
                                <td><?= $data ?></td>
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['measurement_type_value_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= 'Updation' ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['measurement_type_value_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
                            <?php
                            $i--;
                        }
                    }
                };?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php if($historyid && !empty($measurement_type_values_history) && !empty($measurement_type_values)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$measurement_type_values['modified_by']]) && !empty($allUsers[$measurement_type_values['modified_by']]) ? $allUsers[$measurement_type_values['modified_by']] : '')?></h5>
                    <?php
                    $date = '';
                    $date = $measurement_type_values['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                    
                        
                    if($date != ''){
                        $datetime = new DateTime($date);
                        $date = $datetime->format('m-d-Y');
                        $time = $datetime->format('h:i:s A');
                    }else{
                        $date = '-------';
                        $time = '-------';
                    }
                    ?>
                    <h5><span>Date : </span><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?= $date ?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?= $time ?></h5>
                    
                    </div>
            </div>
        </div> 
        <?php } ?>
    </div>
</div>
