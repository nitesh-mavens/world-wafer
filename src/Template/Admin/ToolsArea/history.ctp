<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ToolsArea $toolsArea
 */
use Cake\Core\Configure;
use Cake\I18n\Time;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <?php if($historyid && !empty($tools_area_history) && !empty($toolsArea)){
        //pr($toolsArea);
        //die;?>
        
            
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
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $sites[$tools_area_history['site_id']]?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $sites[$tools_area_history['site_id']]?></h5>
                        <?php
                        }
                        if(array_key_exists('area',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA',$langarray) ?> : </span><?= $tools_area_history['area']?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA',$langarray) ?> : </span><?= $tools_area_history['area']?></h5>
                        <?php
                        }
                        if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { 
                            if(array_key_exists('business_unit',$compare_result)){
                                ?>
                                <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$tools_area_history['business_unit']]) ? $bu_abbr[$tools_area_history['business_unit']] : '')?></h5>
                            <?php

                            }else{ 
                                ?>
                                <h5><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$tools_area_history['business_unit']]) ? $bu_abbr[$tools_area_history['business_unit']] : '')?></h5>
                            <?php
                            }
                        }
                        
                        if(array_key_exists('status',$compare_result)){
                            ?>
                            <!--<h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($tools_area_history['status'] == '0' ? 'Active' : 'Inactive')?></h5>-->
                        <?php

                        }else{ 
                            ?>
                            <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($tools_area_history['status'] == '0' ? 'Active' : 'Inactive')?></h5>-->
                        <?php
                        }
                        
                        if(array_key_exists('description',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $tools_area_history['description']?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $tools_area_history['description']?></h5>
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
                        
                       <h5><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $sites[$toolsArea['site_id']]?></h5>
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA',$langarray) ?> : </span><?= $toolsArea['area']?></h5>
                        <?php if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?> 
                            <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$toolsArea['business_unit']]) ? $bu_abbr[$toolsArea['business_unit']] : '')?></h5>
                        <?php }?>
                        <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($toolsArea['status'] == 0 ? 'Active' : 'Inactive')?></h5>-->
                        <h5><span><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $toolsArea['description']?></h5>
                    </div>
                </div>
            </div>
        </div>
    <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Tools Area History</h5>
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
                <?php if(!empty($tools_area_history_list)){
                    $i = count($tools_area_history_list);
                    foreach($tools_area_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $tools_area_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$tools_area_history_list[$n]['modified_by']]) ? $allUsers[$tools_area_history_list[$n]['modified_by']] : '');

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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['tools_area_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= $data ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['tools_area_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($tools_area_history) && !empty($toolsArea)){?>
   <div class="col-lg-6 ui-sortable">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>Update Information: </h5>
                    </div>
                    <div class="ibox-content line-height">
                        <h5><span>Modified By : </span><?= (isset($allUsers[$toolsArea['modified_by']]) ? $allUsers[$toolsArea['modified_by']] : '')?></h5>
                        <?php
                        $date = $toolsArea['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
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
