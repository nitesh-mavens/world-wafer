<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\BusinessUnit $businessUnit
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <?php if($historyid && !empty($business_unit_history) && !empty($businessUnit)){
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
                    // pr($business_unit_history);
                   /*
                    if(array_key_exists('status_type',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('STATUS_TYPE_CUSTOMER_ORGANIZATION',$langarray) ?> : </span><?= ($business_unit_history['status_type'] == '0') ? 'PO' : 'Bill-back'?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('STATUS_TYPE_CUSTOMER_ORGANIZATION',$langarray) ?> : </span><?= ($business_unit_history['status_type'] == '0') ? 'PO' : 'Bill-back' ?></h5>
                    <?php
                    } */

                    if(array_key_exists('name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_NAME',$langarray) ?> : </span><?= $business_unit_history['name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_NAME',$langarray) ?> : </span><?= $business_unit_history['name']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('abbreviated_name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_ABBR_NAME',$langarray) ?> : </span><?= $business_unit_history['abbreviated_name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_ABBR_NAME',$langarray) ?> : </span><?= $business_unit_history['abbreviated_name']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('physical_street_address',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_ADDRESS',$langarray) ?> : </span><?= $business_unit_history['physical_street_address']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_ADDRESS',$langarray) ?> : </span><?= $business_unit_history['physical_street_address']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('physical_postal_code',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_POSTAL_CODE',$langarray) ?> : </span><?= $business_unit_history['physical_postal_code']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_POSTAL_CODE',$langarray) ?> : </span><?= $business_unit_history['physical_postal_code']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('physical_state',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_STATE',$langarray) ?> : </span><?= $business_unit_history['physical_state']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_STATE',$langarray) ?> : </span><?= $business_unit_history['physical_state']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('physical_city',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_CITY',$langarray) ?> : </span><?= $business_unit_history['physical_city']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_CITY',$langarray) ?> : </span><?= $business_unit_history['physical_city']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('physical_town',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_TOWN',$langarray) ?> : </span><?= $business_unit_history['physical_town']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_TOWN',$langarray) ?> : </span><?= $business_unit_history['physical_town']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('shipping_postal_code',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_POSTAL_CODE',$langarray) ?> : </span><?= $business_unit_history['shipping_postal_code']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_POSTAL_CODE',$langarray) ?> : </span><?= $business_unit_history['shipping_postal_code']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('shipping_state',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_STATE',$langarray) ?> : </span><?= $business_unit_history['shipping_state']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_STATE',$langarray) ?> : </span><?= $business_unit_history['shipping_state']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('shipping_city',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_CITY',$langarray) ?> : </span><?= $business_unit_history['shipping_city']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_CITY',$langarray) ?> : </span><?= $business_unit_history['shipping_city']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('shipping_town',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_TOWN',$langarray) ?> : </span><?= $business_unit_history['shipping_town']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_TOWN',$langarray) ?> : </span><?= $business_unit_history['shipping_town']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('telephone_number',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_TELEPHONE',$langarray) ?> : </span><?= $business_unit_history['telephone_number']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_TELEPHONE',$langarray) ?> : </span><?= $business_unit_history['telephone_number']?></h5>
                    <?php
                    }
                    
                    

                    if(array_key_exists('fax_number',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_FAX',$langarray) ?> : </span><?= $business_unit_history['fax_number']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_FAX',$langarray) ?> : </span><?= $business_unit_history['fax_number']?></h5>
                    <?php
                    }
                    
                    if(array_key_exists('project_code_required',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROJECT_CODE',$langarray) ?> : </span><?= ($business_unit_history['project_code_required'] == '0') ? 'YES' : 'NO'?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROJECT_CODE',$langarray) ?> : </span><?= ($business_unit_history['project_code_required'] == '0') ? 'YES' : 'NO'?></h5>
                    <?php
                    }
                    
                    /*if(array_key_exists('is_outside_japan',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span>Outside JPN Allowed : </span><?= ($business_unit_history['is_outside_japan'] == '0') ? 'YES' : 'NO'?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span>Outside JPN Allowed : </span><?= ($business_unit_history['is_outside_japan'] == '0') ? 'YES' : 'NO'?></h5>
                    <?php
                    }*/
                    

                    if(array_key_exists('shipping_street_address',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_STREET',$langarray) ?> : </span><?= $business_unit_history['shipping_street_address']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_STREET',$langarray) ?> : </span><?= $business_unit_history['shipping_street_address']?></h5>
                    <?php
                    }
                    
                    if(array_key_exists('status',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($business_unit_history['status'] == '0') ? 'Active' : (($business_unit_history['status'] == '3') ? 'Suggested' : 'Inactive')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($business_unit_history['status'] == '0') ? 'Active' : ( ($business_unit_history['status'] == '3') ? 'Suggested' : 'Inactive')?></h5>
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
                    
                    <!--h5><span><?= $this->Custom->getLangSettings('STATUS_TYPE_CUSTOMER_ORGANIZATION',$langarray) ?> : </span><?= ($businessUnit['status_type'] == '0') ? 'PO' : 'Bill-back' ?></h5-->
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_NAME',$langarray) ?> : </span><?= $businessUnit['name']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_ABBR_NAME',$langarray) ?> : </span><?= $businessUnit['abbreviated_name']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_ADDRESS',$langarray) ?> : </span><?= $businessUnit['physical_street_address']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_POSTAL_CODE',$langarray) ?> : </span><?= $businessUnit['physical_postal_code']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_STATE',$langarray) ?> : </span><?= $businessUnit['physical_state']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_CITY',$langarray) ?> : </span><?= $businessUnit['physical_city']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_TOWN',$langarray) ?> : </span><?= $businessUnit['physical_town']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_POSTAL_CODE',$langarray) ?> : </span><?= $businessUnit['shipping_postal_code']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_STATE',$langarray) ?> : </span><?= $businessUnit['shipping_state']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_CITY',$langarray) ?> : </span><?= $businessUnit['shipping_city']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_TOWN',$langarray) ?> : </span><?= $businessUnit['shipping_town']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_TELEPHONE',$langarray) ?> : </span><?= $businessUnit['telephone_number']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_FAX',$langarray) ?> : </span><?= $businessUnit['fax_number']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('PROJECT_CODE',$langarray) ?> : </span><?= ($businessUnit['project_code_required'] == '0') ? 'YES' : 'NO'?></h5>
                     <!-- <h5><span>Outside JPN Allowed : </span><?= ($businessUnit['is_outside_japan'] == '0') ? 'YES' : 'NO'?></h5> -->
                    <h5><span><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_STREET',$langarray) ?> : </span><?= $businessUnit['shipping_street_address']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($businessUnit['status'] == '0') ? 'Active' : (($businessUnit['status'] == '3') ? 'Suggested' : 'Inactive')?></h5>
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
                    <h5>Organization History</h5>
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
                <?php if(!empty($business_unit_history_list)){
                    $i = count($business_unit_history_list);
                    foreach($business_unit_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $business_unit_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$business_unit_history_list[$n]['modified_by']]) ? $allUsers[$business_unit_history_list[$n]['modified_by']] : '');
                            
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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['business_unit_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= 'Updation' ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['business_unit_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($business_unit_history) && !empty($businessUnit)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$businessUnit['modified_by']]) ? $allUsers[$businessUnit['modified_by']] : '')?></h5>
                    <?php
                    $date = '';
                    $date = $businessUnit['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                    
                        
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
