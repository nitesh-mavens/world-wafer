<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <?php if($historyid && !empty($synonym_history) && !empty($synonym)){
        ?>
    
        
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php 
                //   pr($site_history);
                  //  die();
                    
                //echo "<pre>"; print_r($synonym_history); exit;
                    if(array_key_exists('name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SYNONYM_FIELD_NAME',$langarray) ?> : </span><?= $synonym_history['name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('SYNONYM_FIELD_NAME',$langarray) ?> : </span><?= $synonym_history['name']?></h5>
                    <?php
                    }
                    if(array_key_exists('process_type_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_TYPE_FIELD_TYPE',$langarray) ?> : </span><?= $synonym_history['ProcessType']['process_type']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_TYPE_FIELD_TYPE',$langarray) ?> : </span><?= $synonym_history['ProcessType']['process_type']?></h5>
                    <?php
                    }

                     if(array_key_exists('parameter_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$langarray) ?> : </span><?= $synonym_history['ProcessParameters']['parameter_name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$langarray) ?> : </span><?= $synonym_history['ProcessParameters']['parameter_name']?></h5>
                    <?php
                    }
                    
                    if($synonym_history['synonym_value_history'][0]['parameter_values_id'] != $synonym['synonym_value_history'][0]['parameter_values_id']){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$langarray) ?> : </span><?= $synonym_history['synonym_value_history'][0]['ProcessParameterValues']['parameter_value']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$langarray) ?> : </span><?= $synonym_history['synonym_value_history'][0]['ProcessParameterValues']['parameter_value']?></h5>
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
                    <h5><span><?= $this->Custom->getLangSettings('SYNONYM_FIELD_NAME',$langarray) ?> : </span><?= $synonym['name']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_TYPE_FIELD_TYPE',$langarray) ?> : </span><?= $synonym['ProcessType']['process_type']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$langarray) ?> : </span><?= $synonym['ProcessParameters']['parameter_name']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$langarray) ?> : </span><?= $synonym['synonym_value_history'][0]['ProcessParameterValues']['parameter_value']?></h5>
                    
                    
                    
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
                    <h5>Synonym History</h5>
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
                <?php if(!empty($synonym_history_list)){
                    $i = count($synonym_history_list);
                    foreach($synonym_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $synonym_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$synonym_history_list[$n]['modified_by']]) ? $allUsers[$synonym_history_list[$n]['modified_by']] : '');
                            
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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['synonyms_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= 'Updation' ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['synonyms_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($synonym_history) && !empty($synonym)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$synonym['modified_by']]) ? $allUsers[$synonym['modified_by']] : '')?></h5>
                    <?php
                    $date = '';
                    $date = $synonym['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                    
                        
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