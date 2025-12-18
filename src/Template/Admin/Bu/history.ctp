<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $bU
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <?php if($historyid && !empty($bu_history) && !empty($bu)){
        ?>
    
        
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php 
                  // pr($bu_history);
                  //  die();

                    if(array_key_exists('name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('BU_NAME_FIELD',$langarray) ?> : </span><?= $bu_history['name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('BU_NAME_FIELD',$langarray) ?> : </span><?= $bu_history['name']?></h5>
                    <?php
                    }
                    if(array_key_exists('business_unit_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?> : </span><?= $bu_abbr[$bu_history['business_unit_id']]?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?> : </span><?= $bu_abbr[$bu_history['business_unit_id']]?></h5>
                    <?php
                    }
                     /*if(array_key_exists('wip_limit',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('BU_WIP_LIMIT',$langarray) ?> : </span><?= $bu_history['wip_limit']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('BU_WIP_LIMIT',$langarray) ?> : </span><?= $bu_history['wip_limit']?></h5>
                    <?php
                    }*/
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
                    <h5><span><?= $this->Custom->getLangSettings('BU_NAME_FIELD',$langarray) ?> : </span><?= $bu['name']?></h5>
                    
                    <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?> : </span><?= $bu_abbr[$bu['business_unit_id']]?></h5>
                    <!-- <h5><span><?= $this->Custom->getLangSettings('BU_WIP_LIMIT',$langarray) ?> : </span><?= $bu['wip_limit']?></h5> -->
                    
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
                    <h5>Business Unit History</h5>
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
                <?php if(!empty($bu_history_list)){
                    $i = count($bu_history_list);
                    foreach($bu_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $bu_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$bu_history_list[$n]['modified_by']]) ? $allUsers[$bu_history_list[$n]['modified_by']] : '');
                            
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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['bu_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            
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
        <?php if($historyid && !empty($bu_history) && !empty($bu)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$bu['modified_by']]) ? $allUsers[$bu['modified_by']] : '')?></h5>
                    <?php
                    $date = '';
                    $date = $bu['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                    
                        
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