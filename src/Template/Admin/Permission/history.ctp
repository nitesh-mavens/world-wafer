<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\BusinessUnit $measurement_type
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">    
    <?php if(!empty($oldData) && !empty($newData)){ ?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                    <div class="ibox-content line-height">
                        <?php foreach ($oldData as $key => $value) { ?>
                        <h5 class="<?=(in_array($key,$compareResult)) ? 'deletedrow' : ''?>"><span><?=$key?> : </span>
                            <?php $rolename = array(); foreach(ROLE_ARRAY as $rkey=>$rvalue):                                
                                if(in_array($rkey, $value)){
                                    $rolename[] = $rvalue;
                                }
                            endforeach;?>
                            <?=implode(', ', $rolename)?>
                        </h5>
                        <?php }?>
                    </div>
            </div>
        </div>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Current: </h5>
                </div>
                <div class="ibox-content line-height">                    
                        <?php foreach ($newData as $key => $value) { ?>
                        <h5 ><span><?=$key?> : </span>
                            <?php $rolename = array(); foreach(ROLE_ARRAY as $rkey=>$rvalue):                                
                                if(in_array($rkey, $value)){
                                    $rolename[] = $rvalue;
                                }
                            endforeach;?>
                            <?=implode(', ', $rolename)?>
                        </h5>
                        <?php }?>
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
                    <h5>Permission History</h5>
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
                <?php if(!empty($history)){
                    $i = count($history);
                    foreach($history as $k => $historydata){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $historydata['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$historydata['created_by']]) && !empty($allUsers[$historydata['created_by']]) ? $allUsers[$historydata['created_by']] : '');
                            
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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= 'Updation' ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['measurement_type_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
                            <?php
                            $i--;
                        
                    }
                };?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    </div>
</div>
