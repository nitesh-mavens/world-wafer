<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Department $department
 */
use Cake\Core\Configure;
$messages = Configure::read('dept_merge_message'); ?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <?php if($historyid && !empty($department_history) && !empty($department)){
        //pr($department);
        //die;?>
        
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php 
                    if(array_key_exists('business_unit_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_TITLE_CUSTOMER_ORGANIZATION',$langarray) ?> : </span><?= (isset($businessUnits[$department_history['business_unit_id']]) ? $businessUnits[$department_history['business_unit_id']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_TITLE_CUSTOMER_ORGANIZATION',$langarray) ?> : </span><?= (isset($businessUnits[$department_history['business_unit_id']]) ? $businessUnits[$department_history['business_unit_id']] : '')?></h5>
                    <?php
                    }

                    if(array_key_exists('name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_NAME',$langarray) ?> : </span><?= $department_history['name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_NAME',$langarray) ?> : </span><?= $department_history['name']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('abbreviated_name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ABBREVIATED',$langarray) ?> : </span><?= $department_history['abbreviated_name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ABBREVIATED',$langarray) ?> : </span><?= $department_history['abbreviated_name']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('sales_person_email',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SALES_PERSON_EMAIL',$langarray) ?> : </span><?= $department_history['sales_person_email']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SALES_PERSON_EMAIL',$langarray) ?> : </span><?= $department_history['sales_person_email']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('ship_person_email',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_PERSON_EMAIL',$langarray) ?> : </span><?= $department_history['ship_person_email']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_PERSON_EMAIL',$langarray) ?> : </span><?= $department_history['ship_person_email']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('purchase_person_email',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_PURCHASE_PERSON_EMAIL',$langarray) ?> : </span><?= $department_history['purchase_person_email']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_PURCHASE_PERSON_EMAIL',$langarray) ?> : </span><?= $department_history['purchase_person_email']?></h5>
                    <?php
                    }
                    
                    if(array_key_exists('status',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($department_history['status'] == 0) ? 'Active' :(($department_history['status'] == 3) ? 'Suggested' : 'Inactive')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($department_history['status'] == 0) ? 'Active' :(($department_history['status'] == 3) ? 'Suggested' : 'Inactive')?></h5>
                    <?php
                    }
                    
                    if(array_key_exists('last_order_count',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_SERIAL_LAST_COUNT',$langarray) ?> : </span><?= $department_history['last_order_count']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORDER_SERIAL_LAST_COUNT',$langarray) ?> : </span><?= $department_history['last_order_count']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('ship_from_address',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_FROM',$langarray) ?> : </span><?= $department_history['ship_from_address']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_FROM',$langarray) ?> : </span><?= $department_history['ship_from_address']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('ship_to_address',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_TO',$langarray) ?> : </span><?= $department_history['ship_to_address']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_TO',$langarray) ?> : </span><?= $department_history['ship_to_address']?></h5>
                    <?php
                    }
                    ?>
                    <?php
                    if(array_key_exists($department_history['count_change_note'],$messages)){
                   ?>
                        <h5 class="deletedrow"><span>Merge Status : </span><?=$messages[$department_history['count_change_note']] . $allDepartmets[$department_history['dept_merge_unmerge_id']]; ?></h5>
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
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_TITLE_CUSTOMER_ORGANIZATION',$langarray) ?> : </span><?= (isset($businessUnits[$department['business_unit_id']]) ? $businessUnits[$department['business_unit_id']] : '')?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_NAME',$langarray) ?> : </span><?= $department['name']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ABBREVIATED',$langarray) ?> : </span><?= $department['abbreviated_name']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SALES_PERSON_EMAIL',$langarray) ?> : </span><?= $department['sales_person_email']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_PERSON_EMAIL',$langarray) ?> : </span><?= $department['ship_person_email']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_PURCHASE_PERSON_EMAIL',$langarray) ?> : </span><?= $department['purchase_person_email']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($department['status'] == 0) ? 'Active' :(($department['status'] == 3) ? 'Suggested' : 'Inactive')?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORDER_SERIAL_LAST_COUNT',$langarray) ?> : </span><?= $department['last_order_count']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_FROM',$langarray) ?> : </span><?= $department['ship_from_address']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_TO',$langarray) ?> : </span><?= $department['ship_to_address']?></h5>
                    <?php if(array_key_exists($department['count_change_note'],$messages)){
                   ?>
                        <h5><span>Merge Status : </span><?=$messages[$department['count_change_note']] . $allDepartmets[$department['dept_merge_unmerge_id']]; ?></h5>
                    <?php

                    } ?>
                </div>
            </div>
        </div>
    </div>
    <?php }
    ?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Department History</h5>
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
                <?php if(!empty($department_history_list)){
                    $i = count($department_history_list);
                    foreach($department_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $department_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$department_history_list[$n]['modified_by']]) ? $allUsers[$department_history_list[$n]['modified_by']] : '');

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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['department_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= 'Updation' ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['department_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($department_history) && !empty($department)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$department['modified_by']]) ? $allUsers[$department['modified_by']] : '')?></h5>
                    <?php
                    $date = $department['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                    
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
