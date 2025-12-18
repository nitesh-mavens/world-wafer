<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessParameterValue $processParameterValue
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <?php if($historyid && !empty($process_parameter_value_history) && !empty($processParameterValue)){
        //pr($processParameterValue);
        ?>
    
        
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                <?php  if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { 
                if($siteselect_history != $siteselect){
                 ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_NAME',$langarray) ?> : </span><?= (isset($sites[$siteselect_history]) ? $sites[$siteselect_history] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_NAME',$langarray) ?> : </span><?= (isset($sites[$siteselect_history]) ? $sites[$siteselect_history] : '')?></h5>
                    <?php
                    }
                }?>
                    <?php /* if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { 
                        if(array_key_exists('organization',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$process_parameter_value_history['organization']]) ? $bu_abbr[$process_parameter_value_history['organization']] : '')?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$process_parameter_value_history['organization']]) ? $bu_abbr[$process_parameter_value_history['organization']] : '')?></h5>
                        <?php
                        }
                    } */
                    if(array_key_exists('process_parameter_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_TYPE_FIELD_TYPE',$langarray) ?> : </span><?= (isset($processParameters[$process_parameter_value_history['process_parameter_id']]) ? $processParameters[$process_parameter_value_history['process_parameter_id']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_TYPE_FIELD_TYPE',$langarray) ?> : </span><?= (isset($processParameters[$process_parameter_value_history['process_parameter_id']]) ? $processParameters[$process_parameter_value_history['process_parameter_id']] : '')?></h5>
                    <?php
                    }
                    if($ptypeselect_history != $ptypeselect){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$langarray) ?> : </span><?= (isset($ptype[$ptypeselect_history]) ? $ptype[$ptypeselect_history] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$langarray) ?> : </span><?= (isset($ptype[$ptypeselect_history]) ? $ptype[$ptypeselect_history] : '')?></h5>
                    <?php
                    }
                    if(array_key_exists('parameter_value',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$langarray) ?> : </span><?= $process_parameter_value_history['parameter_value']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$langarray) ?> : </span><?= $process_parameter_value_history['parameter_value']?></h5>
                    <?php
                    }
                    if(array_key_exists('measurement_unit',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE',$langarray) ?> : </span><?= $process_parameter_value_history['measurement_unit']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE',$langarray) ?> : </span><?= $process_parameter_value_history['measurement_unit']?></h5>
                    <?php
                    }
                    
                    if(array_key_exists('status',$compare_result)){
                        ?>
                        <!--<h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($process_parameter_value_history['status'] == 0 ? 'Active' : 'Inactive')?></h5>-->
                    <?php

                    }else{ 
                        ?>
                        <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($process_parameter_value_history['status'] == 0 ? 'Active' : 'Inactive')?></h5>-->
                    <?php
                    }
                    
                    if(array_key_exists('description',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $process_parameter_value_history['description']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $process_parameter_value_history['description']?></h5>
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
                    <?php  if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?> 
                      <!--  <h5><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$processParameterValue['organization']]) ? $bu_abbr[$processParameterValue['organization']] : '')?></h5> -->
                        <h5><span><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_NAME',$langarray) ?> : </span><?= (isset($sites[$siteselect]) ? $sites[$siteselect] : '')?></h5>
                    <?php }  ?>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_TYPE_FIELD_TYPE',$langarray) ?> : </span><?= (isset($processParameters[$processParameterValue['process_parameter_id']]) ? $processParameters[$processParameterValue['process_parameter_id']] : '')?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$langarray) ?> : </span><?= (isset($ptype[$ptypeselect]) ? $ptype[$ptypeselect] : '')?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE', $langarray) ?> : </span><?= $processParameterValue['parameter_value']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE',$langarray) ?> : </span><?= $processParameterValue['measurement_unit']?></h5>
                    <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($processParameterValue['status'] == 0 ? 'Active' : 'Inactive')?></h5>-->
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $processParameterValue['description']?></h5>
                </div>
            </div>
        </div>
    </div>
    
    <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Process Parameter Value History</h5>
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
                <?php if(!empty($process_parameter_value_history_list)){
                    $i = count($process_parameter_value_history_list);
                    foreach($process_parameter_value_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $process_parameter_value_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$process_parameter_value_history_list[$n]['modified_by']]) ? $allUsers[$process_parameter_value_history_list[$n]['modified_by']] : '');

                            $time = '';
                            if($date != ''){
                                $datetime = new DateTime($date);
                                $date = $datetime->format('m-d-Y');
                                $time = $datetime->format('h:i:s A');
                            }else{
                                $date = '-------';
                                $time = '-------';
                            }
                            $icon = '';
                            if($historyid == $historydata['id']){
                                $icon = '<i class="fa fa-eye" aria-hidden="true" title="Currently Viewing"></i>';
                            }
                            ?>
                            <tr>
                                <td><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?= $date ?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?= $time ?></td>
                                <td><?= $data ?></td>
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['process_parameter_value_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= $data ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['process_parameter_value_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($process_parameter_value_history) && !empty($processParameterValue)){?>
    <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$processParameterValue['modified_by']]) ? $allUsers[$processParameterValue['modified_by']] : '')?></h5>
                    <?php
                    $date = $processParameterValue['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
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
