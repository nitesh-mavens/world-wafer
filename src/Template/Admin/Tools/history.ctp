<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Tool $tool
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <?php if($historyid && !empty($tools_history) && !empty($tool)){
        //pr($tool);
        ?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                    
                    <?php 

                    if(array_key_exists('site_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= (isset($sites[$tools_history['site_id']]) ? $businessUnits[$tools_history['site_id']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= (isset($sites[$tools_history['site_id']]) ? $sites[$tools_history['site_id']] : '')?></h5>
                    <?php
                    }

                    if(array_key_exists('process_type_id',$compare_result)){
                       ?>a
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE',$langarray) ?> : </span>
                            <?php 
                                if($tools_history['process_type_id']){
                                    $process_type = explode(",",$tools_history['process_type_id']);
                                    //pr($process_type);
                                    foreach($process_type as $processType){

                                        if(isset($processTypes[$processType])){
                                            echo $processTypes[$processType].', ';
                                        }
                                    }
                                }
                            ?>
                        </h5>
                    <?php

                    }else{
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE',$langarray) ?> : </span>
                            <?php 
                                if($tools_history['process_type_id']){
                                    $process_type = explode(",",$tools_history['process_type_id']);
                                     //pr($process_type);
                                    foreach($process_type as $processType){
                                      
                                        if(isset($processTypes[$processType])){
                                            echo $processTypes[$processType].', ';
                                         }
                                    }
                                }
                            ?>
                        </h5>
                    <?php
                    }
                    if(array_key_exists('tool_owner',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER',$langarray) ?> : </span><?= $tools_history['tool_owner']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER',$langarray) ?> : </span><?= $tools_history['tool_owner']?></h5>
                    <?php
                    }
                    if(array_key_exists('tool_name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?> : </span><?= $tools_history['tool_name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?> : </span><?= $tools_history['tool_name']?></h5>
                    <?php
                    }
                    if(array_key_exists('tool_owner_email',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER_EMAIL',$langarray) ?> : </span><?= $tools_history['tool_owner_email']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER_EMAIL',$langarray) ?> : </span><?= $tools_history['tool_owner_email']?></h5>
                    <?php
                    }
                    if(array_key_exists('tool_manufacturer',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_MANUFACTURER',$langarray) ?> : </span><?= $tools_history['tool_manufacturer']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_MANUFACTURER',$langarray) ?> : </span><?= $tools_history['tool_manufacturer']?></h5>
                    <?php
                    }
                    if(array_key_exists('hex_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?> : </span><?= $tools_history['hex_id']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?> : </span><?= $tools_history['hex_id']?></h5>
                    <?php
                    }
                /*    if(array_key_exists('business_unit_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_ORGANIZATION',$langarray) ?> : </span><?= (isset($businessUnits[$tools_history['business_unit_id']]) ? $businessUnits[$tools_history['business_unit_id']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_ORGANIZATION',$langarray) ?> : </span><?= (isset($businessUnits[$tools_history['business_unit_id']]) ? $businessUnits[$tools_history['business_unit_id']] : '')?></h5>
                    <?php
                    } */
                    
                   /* if(array_key_exists('department_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_DEPARTMENT',$langarray) ?> : </span><?= (isset($department[$tools_history['department_id']]) ? $department[$tools_history['department_id']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_DEPARTMENT',$langarray) ?> : </span><?= (isset($department[$tools_history['department_id']]) ? $department[$tools_history['department_id']] : '')?></h5>
                    <?php
                    } */
                    if(array_key_exists('area',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA',$langarray) ?> : </span><?= (isset($tool_area[$tools_history['area']]) ? $tool_area[$tools_history['area']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA',$langarray) ?> : </span><?= (isset($tool_area[$tools_history['area']]) ? $tool_area[$tools_history['area']] : '')?></h5>
                    <?php
                    }
                    if(array_key_exists('tool_type',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_TYPE',$langarray) ?> : </span><?= ($tools_history['tool_type'] == 0 ? 'FEOL' :( $tools_history['tool_type'] == 1 ? 'BEOL' : 'BOTH')) ?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_TYPE',$langarray) ?> : </span><?= ($tools_history['tool_type'] == 0 ? 'FEOL' :( $tools_history['tool_type'] == 1 ? 'BEOL' : 'BOTH')) ?></h5>
                    <?php
                    }
                    if(array_key_exists('application',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_APPLICATION',$langarray) ?> : </span><?= $tools_history['application']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_APPLICATION',$langarray) ?> : </span><?= $tools_history['application']?></h5>
                    <?php
                    }
                 /*   if(array_key_exists('wait_time',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_WAIT_TIME',$langarray) ?> : </span><?= $tools_history['wait_time']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_WAIT_TIME',$langarray) ?> : </span><?= $tools_history['wait_time']?></h5>
                    <?php
                    }
                    if(!empty($compare_result_equi_ids)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_EQUIVALENT_TOOL_SELECTION',$langarray) ?> : </span>
                            <?php
                            if($related_tools_history){
                                foreach($related_tools_history as $relatedtool){

                                    if(isset($equi_tools[$relatedtool])){
                                        echo $equi_tools[$relatedtool].', ';
                                    }
                                }
                            }
                            ?>
                        </h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_EQUIVALENT_TOOL_SELECTION',$langarray) ?> : </span>
                            <?php
                            if($related_tools_history){
                                foreach($related_tools_history as $relatedtool){

                                    if(isset($equi_tools[$relatedtool])){
                                        echo $equi_tools[$relatedtool].', ';
                                    }
                                }
                            }
                        ?>
                        </h5>
                    <?php
                    } */
                    
                    if(in_array($tool['site_id'],$imec_id)){
                        $costText = $this->Custom->getLangSettings('LOT_TURN',$langarray);
                    }else{
                        $costText = $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray);
                    }
                    
                    if(array_key_exists('cost',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $costText ?> : </span><?= $tools_history['cost']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $costText ?> : </span><?= $tools_history['cost']?></h5>
                    <?php
                    }
                /*    if(array_key_exists('processing_time',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSING_TIME',$langarray) ?> : </span><?= $tools_history['processing_time']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSING_TIME',$langarray) ?> : </span><?= $tools_history['processing_time']?></h5>
                    <?php
                    } */
                    if(array_key_exists('status',$compare_result)){
                        ?>
                        <!--<h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($tools_history['status'] == 0 ) ? 'Active' :(($tools_history['status'] == 3 ) ? 'Decommissioned' :(($tools_history['status'] == 4 )? 'Unavailable':'Inactive'))?></h5>-->
                    <?php

                    }else{ 
                        ?>
                        <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($tools_history['status'] == 0 ) ? 'Active' :(($tools_history['status'] == 3 ) ? 'Decommissioned' :(($tools_history['status'] == 4 )? 'Unavailable':'Inactive'))?></h5>-->
                    <?php
                    }
                    if(array_key_exists('Memo',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_MEMO',$langarray) ?> : </span><?= $tools_history['Memo']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_MEMO',$langarray) ?> : </span><?= $tools_history['Memo']?></h5>
                    <?php
                    }
                    if(array_key_exists('processes',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSES',$langarray) ?> : </span><?= $tools_history['processes']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSES',$langarray) ?> : </span><?= $tools_history['processes']?></h5>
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
                <h5><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= (isset($sites[$tool['site_id']]) ? $sites[$tool['site_id']] : '')?> </h5>
                    <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE',$langarray) ?> : </span>
                    <?php 
                    if($tool['process_type_id']){
                        $process_type = explode(",",$tool['process_type_id']);
                        //pr($process_type);
                        foreach($process_type as $processType){

                            if(isset($processTypes[$processType])){
                                echo $processTypes[$processType].', ';
                            }
                        }
                    }
                    ?>
                    </h5>
                    <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER',$langarray) ?> : </span><?= $tool['tool_owner']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?> : </span><?= $tool['tool_name']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER_EMAIL', $langarray) ?> : </span><?= $tool['tool_owner_email']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_MANUFACTURER',$langarray) ?> : </span><?= $tool['tool_manufacturer']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?> : </span><?= $tool['hex_id']?></h5>
                    <!-- <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_ORGANIZATION',$langarray) ?> : </span><?= (isset($businessUnits[$tool['business_unit_id']]) ? $businessUnits[$tool['business_unit_id']] : '')?> </h5> -->
                    
                    <!-- <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_DEPARTMENT',$langarray) ?> : </span><?= (isset($department[$tool['department_id']]) ? $department[$tool['department_id']] : '')?></h5> -->
                    <h5><span><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA',$langarray) ?> : </span><?= (isset($tool_area[$tool['area']]) ? $tool_area[$tool['area']] : '')?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_TYPE',$langarray) ?> : </span><?= ($tool['tool_type'] == 0 ? 'FEOL' :( $tool['tool_type'] == 1 ? 'BEOL' : 'BOTH')) ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_APPLICATION',$langarray) ?> : </span><?= $tool['application']?></h5>
                    <!--  <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_WAIT_TIME',$langarray) ?> : </span><?= $tool['wait_time']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_EQUIVALENT_TOOL_SELECTION',$langarray) ?> : </span>
                        <?php
                            if($related_tools){
                                foreach($related_tools as $relatedtool){

                                    if(isset($equi_tools[$relatedtool])){
                                        echo $equi_tools[$relatedtool].', ';
                                    }
                                }
                            }
                        ?>                        
                    </h5> -->
                    <?php 
                    if(in_array($tool['site_id'],$imec_id)){
                        $costText = $this->Custom->getLangSettings('LOT_TURN',$langarray);
                    }else{
                        $costText = $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray);
                    }
                    ?>
                    <h5><span><?= $costText ?> : </span><?= $tool['cost']?></h5>
                <!--    <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSING_TIME',$langarray) ?> : </span><?= $tool['processing_time']?></h5> -->
                    <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($tool['status'] == 0 ) ? 'Active' :(($tool['status'] == 3 ) ? 'Decommissioned' :(($tool['status'] == 4 )? 'Unavailable':'Inactive')) ?></h5>-->
                    <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_MEMO',$langarray) ?> : </span><?= $tool['Memo']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSES',$langarray) ?> : </span><?= $tool['processes']?></h5-->
                </div>
            </div>
        </div>
    </div>
    <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Tool History</h5>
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
                <?php if(!empty($tools_history_list)){
                    $i = count($tools_history_list);
                    foreach($tools_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $tools_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$tools_history_list[$n]['modified_by']]) ? $allUsers[$tools_history_list[$n]['modified_by']] : '');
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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['tools_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= $data ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['tools_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($tools_history) && !empty($tool)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    
                    <h5><span>Modified By : </span><?= (isset($allUsers[$tool['modified_by']]) ? $allUsers[$tool['modified_by']] : '')?></h5>
                    <?php 
                    $date = $tool['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                    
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
        <?php }?>
    </div>
</div>
