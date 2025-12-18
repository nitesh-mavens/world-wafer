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
    
    <?php if($historyid && !empty($user_history) && !empty($user)){
      
    ?>
        
    <div class="row">
        
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php 
                    if(array_key_exists('first_name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('USER_FIELD_FIRST',$langarray) ?> : </span><?= $user_history['first_name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_FIRST',$langarray) ?> : </span><?= $user_history['first_name']?></h5>
                    <?php 

                    }
                    if(array_key_exists('last_name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('USER_FIELD_LAST',$langarray) ?> : </span><?= $user_history['last_name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_LAST',$langarray) ?> : </span><?= $user_history['last_name']?></h5>
                    <?php 

                    }
                    if(array_key_exists('phone',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('USER_FIELD_PHONE',$langarray) ?> : </span><?= $user_history['phone']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_PHONE',$langarray) ?> : </span><?= $user_history['phone']?></h5>
                    <?php 

                    }
                    if(array_key_exists('email',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('USER_FIELD_EMAIL', $langarray) ?> : </span><?= $user_history['email']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_EMAIL', $langarray) ?> : </span><?= $user_history['email']?></h5>
                    <?php 

                    }
                    if(array_key_exists('alternate_email',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('USER_FIELD_ALTERNATE_EMAIL', $langarray) ?> : </span><?= $user_history['alternate_email']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_ALTERNATE_EMAIL', $langarray) ?> : </span><?= $user_history['alternate_email']?></h5>
                    <?php 

                    }
                    if(!empty($compare_roles)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('USER_FIELD_USER_ROLE',$langarray) ?> : </span><?= trim($oldRoles,","); ?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_USER_ROLE',$langarray) ?> : </span><?= trim($oldRoles,",");?></h5>
                    <?php 

                    }
                    if(array_key_exists('siview_userid',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('USER_FIELD_SIVIEW',$langarray) ?> : </span><?= $user_history['siview_userid']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_SIVIEW',$langarray) ?> : </span><?= $user_history['siview_userid']?></h5>
                    <?php 

                    }
                    if(array_key_exists('business_unit',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$user_history['business_unit']]) ? $bu_abbr[$user_history['business_unit']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$user_history['business_unit']]) ? $bu_abbr[$user_history['business_unit']] : '')?></h5>
                    <?php 

                    }
                    if(array_key_exists('department',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT', $langarray) ?> : </span><?= (isset($department_array[$user_history['department']]) ? $department_array[$user_history['department']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT', $langarray) ?> : </span><?= (isset($department_array[$user_history['department']]) ? $department_array[$user_history['department']] : '')?></h5>
                    <?php 

                    }
                    if(array_key_exists('status',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($user_history['status'] == '0' ? 'Active' :(($user_history['status'] == '1' || $user_history['status'] == '4') ? 'Inactive' : ''))?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($user_history['status'] == '0' ? 'Active' :(($user_history['status'] == '1' || $user_history['status'] == '4')? 'Inactive' : ''))?></h5>
                    <?php 

                    }
                    if(array_key_exists('employee_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID',$langarray) ?> : </span><?= $user_history['employee_id']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID',$langarray) ?> : </span><?= $user_history['employee_id']?></h5>
                    <?php 

                    }
                    if(array_key_exists('approver_manager',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('USER_FIELD_APPROVER',$langarray) ?> : </span><?= (isset($approver_manager[$user_history['approver_manager']]) ? $approver_manager[$user_history['approver_manager']] : '') ?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_APPROVER',$langarray) ?> : </span><?= (isset($approver_manager[$user_history['approver_manager']]) ? $approver_manager[$user_history['approver_manager']] : '') ?></h5>
                    <?php 

                    }
                    $ad = Configure::read('CAN_CHANGE_ACTIVE_DIRECTORY');
                    if ($ad == 0) {
                    if (array_key_exists('can_change_active_directory', $compare_result)) {
                    ?>
                    <h5 class="deletedrow"><span><?=$this->Custom->getLangSettings('CAN_CHANGE_ACTIVE_DIRECTORY', $langarray)?> : </span><?= ($user_history['can_change_active_directory'] == 0) ?  'Yes' : 'No' ?></h5>
                    <?php

                    } else {
                        ?>
                        <h5><span><?=$this->Custom->getLangSettings('CAN_CHANGE_ACTIVE_DIRECTORY', $langarray)?> : </span><?= ($user_history['can_change_active_directory'] == 0) ?  'Yes' : 'No' ?></h5>
                    <?php
                        } }
                    ?>
                    <!--h5><span><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION_NAME',$langarray) ?> : </span></h5>
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT_NAME',$langarray) ?> : </span></h5-->
                </div>
            </div>
        </div>
        <div class="col-lg-6 ui-sortable">
        <?php //echo '<pre>'; print_r($user);  ?>    
        <div class="ibox">
                <div class="ibox-title">
                    <h5>Current: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_FIRST',$langarray) ?> : </span><?= $user['first_name']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_LAST',$langarray) ?> : </span><?= $user['last_name']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_PHONE',$langarray) ?> : </span><?= $user['phone']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_EMAIL', $langarray) ?> : </span><?= $user['email']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_ALTERNATE_EMAIL', $langarray) ?> : </span><?= $user['alternate_email']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_USER_ROLE',$langarray) ?> : </span><?= trim($newRoles,",");?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_SIVIEW',$langarray) ?> : </span><?= $user['siview_userid']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$user['business_unit']]) ? $bu_abbr[$user['business_unit']] : '') ?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT', $langarray) ?> : </span><?= (isset($department_array[$user['department']]) ? $department_array[$user['department']] : '') ?></h5>
                    <!--h5><span><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION_NAME',$langarray) ?> : </span></h5>
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT_NAME',$langarray) ?> : </span></h5-->
                    <h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($user['status'] == '0' ? 'Active' : (($user['status'] == 1 || $user['status'] == 4)? 'Inactive' : ''))?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID',$langarray) ?> : </span><?= $user['employee_id']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_APPROVER',$langarray) ?> : </span><?= (isset($approver_manager[$user['approver_manager']]) ? $approver_manager[$user['approver_manager']] : '') ?></h5>
                    <?php
                    $ad = Configure::read('CAN_CHANGE_ACTIVE_DIRECTORY');
                    if ($ad == 0) { ?>
                     <h5><span><?= $this->Custom->getLangSettings('CAN_CHANGE_ACTIVE_DIRECTORY',$langarray) ?> : </span><?= ($user['can_change_active_directory'] == 0) ?  'Yes' : 'No' ?></h5>
                     <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>User History</h5>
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
                <?php if(!empty($user_history_list)){
                    $i = count($user_history_list);
                    foreach($user_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $user_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$user_history_list[$n]['modified_by']]) ? $allUsers[$user_history_list[$n]['modified_by']] : '');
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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['user_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= 'Updation' ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['user_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($user_history) && !empty($user)){
      
    ?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$user['modified_by']]) ? $allUsers[$user['modified_by']] : '')?></h5>
                    <?php 
                    $date = $user['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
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
        <?php } 
    ?>
    </div>
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<?= $this->Html->script('mask.js') ?>
<?= $this->Html->script('custom.js') ?>

<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
</script>
