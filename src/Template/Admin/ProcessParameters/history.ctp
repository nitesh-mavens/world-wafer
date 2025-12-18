<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessParameter $processParameter
 */
use Cake\Core\Configure;
$checked = ($processParameter->include_in_recipe == 1) ? "checked" : "";
$finite_checked = ($processParameter->finite_options == 1) ? "checked" : "";
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <?php if($historyid && !empty($process_parameter_history) && !empty($processParameter)){
        //pr($processParameter);
        ?>
    
        
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { 
                       /* if(array_key_exists('organization',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$process_parameter_history['organization']]) ? $bu_abbr[$process_parameter_history['organization']] : '')?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$process_parameter_history['organization']]) ? $bu_abbr[$process_parameter_history['organization']] : '')?></h5>
                        <?php
                        } */
                        if($siteselect_history != $siteselect){
                            ?>
                                   <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_NAME',$langarray) ?> : </span><?= (isset($sites[$siteselect_history]) ? $sites[$siteselect_history] : '')?></h5>
                               <?php
           
                               }else{ 
                                   ?>
                                   <h5><span><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_NAME',$langarray) ?> : </span><?= (isset($sites[$siteselect_history]) ? $sites[$siteselect_history] : '')?></h5>
                               <?php
                               }
                    }
                    if(array_key_exists('process_type_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_TYPE',$langarray) ?> : </span><?= (isset($prcstype[$process_parameter_history['process_type_id']]) ? $prcstype[$process_parameter_history['process_type_id']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_TYPE',$langarray) ?> : </span><?= (isset($prcstype[$process_parameter_history['process_type_id']]) ? $prcstype[$process_parameter_history['process_type_id']] : '')?></h5>
                    <?php
                    }
                    if(array_key_exists('keywords',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_KEYWORDS',$langarray) ?> : </span><?= $process_parameter_history['keywords']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_KEYWORDS',$langarray) ?> : </span><?= $process_parameter_history['keywords']?></h5>
                    <?php
                    }
                    if(array_key_exists('parameter_name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_NAME',$langarray) ?> : </span><?= $process_parameter_history['parameter_name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_NAME',$langarray) ?> : </span><?= $process_parameter_history['parameter_name']?></h5>
                    <?php
                    }
                    if(array_key_exists('measurement_type_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span>Measurement Type : </span><?= (isset($measurementTypes[$process_parameter_history['measurement_type_id']]) ? $measurementTypes[$process_parameter_history['measurement_type_id']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span>Measurement Type : </span><?= (isset($measurementTypes[$process_parameter_history['measurement_type_id']]) ? $measurementTypes[$process_parameter_history['measurement_type_id']] : '')?></h5>
                    <?php
                    }
                    
                    if(array_key_exists('status',$compare_result)){
                        ?>
                        <!--<h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($process_parameter_history['status'] == 0 ? 'Active' : 'Inactive')?></h5>-->
                    <?php

                    }else{ 
                        ?>
                        <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($process_parameter_history['status'] == 0 ? 'Active' : 'Inactive')?></h5>-->
                    <?php
                    }
                    
                    if(array_key_exists('description',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $process_parameter_history['description']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $process_parameter_history['description']?></h5>
                    <?php
                    }
                    
                    if(array_key_exists('include_in_recipe',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span>Include In Recipe Name : </span><?= ($process_parameter_history['include_in_recipe'] == 0 ? 'No' : 'Yes')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span>Include In Recipe Name : </span><?= ($process_parameter_history['include_in_recipe'] == 0 ? 'No' : 'Yes')?></h5>
                    <?php
                    }
                    
                    if(array_key_exists('finite_options',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span>Has Finite Search Options : </span><?= ($process_parameter_history['finite_options'] == 0 ? 'No' : 'Yes')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span>Has Finite Search Options : </span><?= ($process_parameter_history['finite_options'] == 0 ? 'No' : 'Yes')?></h5>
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
                    <?php if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?> 
                    <!--    <h5><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$processParameter['organization']]) ? $bu_abbr[$processParameter['organization']] : '')?></h5> -->
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_NAME',$langarray) ?> : </span><?= (isset($sites[$siteselect]) ? $sites[$siteselect] : '')?></h5>
                    <?php }?>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_TYPE',$langarray) ?> : </span><?= (isset($prcstype[$processParameter['process_type_id']]) ? $prcstype[$processParameter['process_type_id']] : '')?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_KEYWORDS',$langarray) ?> : </span><?= $processParameter['keywords']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_NAME', $langarray) ?> : </span><?= $processParameter['parameter_name']?></h5>
                    <h5><span>Measurement Type : </span><?= (isset($measurementTypes[$processParameter['measurement_type_id']]) ? $measurementTypes[$processParameter['measurement_type_id']] : '')?></h5>
                    <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($processParameter['status'] == 0 ? 'Active' : 'Inactive')?></h5>-->
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $processParameter['description']?></h5>
                    <h5><span>Include In Recipe Name : </span><?= ($processParameter['include_in_recipe'] == 0 ? 'No' : 'Yes')?></h5>
                    <h5><span>Has Finite Search Options : </span><?= ($processParameter['finite_options'] == 0 ? 'No' : 'Yes')?></h5>
                </div>
            </div>
        </div>
    </div>
    <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Process Parameter History</h5>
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
                <?php if(!empty($process_parameter_history_list)){
                    $i = count($process_parameter_history_list);
                    foreach($process_parameter_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $process_parameter_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$process_parameter_history_list[$n]['modified_by']]) ? $allUsers[$process_parameter_history_list[$n]['modified_by']] : '');

                            $icon = '';
                            if($historyid == $historydata['id']){
                                $icon = '<i class="fa fa-eye" aria-hidden="true" title="Currently Viewing"></i>';
                            }
                            $time = '';
                            if($date != ''){
                                $datetime = new DateTime($date);
                                $date = $datetime->format('m-d-Y');
                                $time = $datetime->format('h:i:s A');
                            }else{
                                $date = '-------';
                                $time = '-------';
                            }
                            ?>
                            <tr>
                                <td><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?= $date ?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?= $time ?></td>
                                <td><?= $data ?></td>
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['process_parameter_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= $data ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['process_parameter_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($process_parameter_history) && !empty($processParameter)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$processParameter['modified_by']]) ? $allUsers[$processParameter['modified_by']] : '')?></h5>
                    <?php
                    $date = $processParameter['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                       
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
