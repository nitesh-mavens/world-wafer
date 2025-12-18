<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\WaferType $waferType
 */
use Cake\Core\Configure;
?>
<?php $organization = $this->Custom->organizations(); ?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <?php if($historyid && !empty($wafer_type_history) && !empty($waferType)){
     // pr($waferType);
     //die;?>
    
        
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php 
                    /* if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { 
                      if(array_key_exists('organization',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$wafer_type_history['organization']]) ? $bu_abbr[$wafer_type_history['organization']] : '')?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$wafer_type_history['organization']]) ? $bu_abbr[$wafer_type_history['organization']] : '')?></h5>
                        <?php
                        }
                    } */ 
                    if(array_key_exists('site_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $sites[$wafer_type_history['site_id']]?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $sites[$wafer_type_history['site_id']]?></h5>
                    <?php
                    } 
                    if(array_key_exists('wafer_type',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$langarray) ?> : </span><?= $wafer_type_history['wafer_type']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$langarray) ?> : </span><?= $wafer_type_history['wafer_type']?></h5>
                    <?php
                    }
                    
                    if(array_key_exists('waferid',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('WAFER_TYPE_PART_NUMBER',$langarray) ?> : </span><?= $wafer_type_history['waferid']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('WAFER_TYPE_PART_NUMBER',$langarray) ?> : </span><?= $wafer_type_history['waferid']?></h5>
                    <?php
                    }
                    
                    if(array_key_exists('cost',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_COST',$langarray) ?> : </span><?= $wafer_type_history['cost']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_COST',$langarray) ?> : </span><?= $wafer_type_history['cost']?></h5>
                    <?php
                    }

                    if(array_key_exists('status',$compare_result)){
                        ?>
                        <!--<h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($wafer_type_history['status'] == '0' ? 'Active' : 'Inactive')?></h5>-->
                    <?php

                    }else{ 
                        ?>
                        <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($wafer_type_history['status'] == '0' ? 'Active' : 'Inactive')?></h5>-->
                    <?php
                    }

                    if(array_key_exists('description',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $wafer_type_history['description']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $wafer_type_history['description']?></h5>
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
                     <?php /* if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?> 
                        <h5><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$waferType['organization']]) ? $bu_abbr[$waferType['organization']] : '')?></h5>
                    <?php } */ ?>
                  <h5><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $sites[$waferType['site_id']]?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$langarray) ?> : </span><?= $waferType['wafer_type']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('WAFER_TYPE_PART_NUMBER',$langarray) ?> : </span><?= $waferType['waferid']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_COST',$langarray) ?> : </span><?= $waferType['cost']?></h5>
                    <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($waferType['status'] == 0 ? 'Active' : 'Inactive')?></h5>-->
                    <h5><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $waferType['description']?></h5>
                </div>
            </div>
        </div>
    </div>
    <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Wafer Type History</h5>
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
                <?php if(!empty($wafer_type_history_list)){
                    $i = count($wafer_type_history_list);
                    foreach($wafer_type_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $wafer_type_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$wafer_type_history_list[$n]['modified_by']]) ? $allUsers[$wafer_type_history_list[$n]['modified_by']] : '');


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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['wafer_type_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= $data ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['wafer_type_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($wafer_type_history) && !empty($waferType)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$waferType['modified_by']]) ? $allUsers[$waferType['modified_by']] : '')?></h5>
                    <?php
                    $date = $waferType['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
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

