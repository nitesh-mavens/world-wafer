<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */
use Cake\Core\Configure;

$is_outside_japan_shipping_arr = [0=>'No',1=>'Yes']
?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <?php if($historyid && !empty($site_history) && !empty($site)){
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
                    

                    if(array_key_exists('site_name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SITE_FIELD_NAME',$langarray) ?> : </span><?= $site_history['site_name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('SITE_FIELD_NAME',$langarray) ?> : </span><?= $site_history['site_name']?></h5>
                    <?php
                    }
                    if(array_key_exists('currency',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SITE_FIELD_CURRENCY',$langarray) ?> : </span><?= $site_history['currency']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('SITE_FIELD_CURRENCY',$langarray) ?> : </span><?= $site_history['currency']?></h5>
                    <?php
                    }

                    if(array_key_exists('is_outside_japan_shipping',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?php echo $this->Custom->getLangSettings('OUTSIDE_JAPAN_CHECK',$langarray) ?> : </span><?= $is_outside_japan_shipping_arr[$site_history['is_outside_japan_shipping']];?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?php echo $this->Custom->getLangSettings('OUTSIDE_JAPAN_CHECK',$langarray) ?> : </span><?= $is_outside_japan_shipping_arr[$site_history['is_outside_japan_shipping']];?></h5>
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
                    <h5><span><?= $this->Custom->getLangSettings('SITE_FIELD_NAME',$langarray) ?> : </span><?= $site['site_name']?></h5>
                    
                    <h5><span><?= $this->Custom->getLangSettings('SITE_FIELD_CURRENCY',$langarray) ?> : </span><?= $site['currency']?></h5>

                    <h5><span><?php echo $this->Custom->getLangSettings('OUTSIDE_JAPAN_CHECK',$langarray) ?> : </span><?= $is_outside_japan_shipping_arr[$site['is_outside_japan_shipping']];?></h5>
                    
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
                    <h5>Site History</h5>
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
                <?php if(!empty($site_history_list)){
                    $i = count($site_history_list);
                    foreach($site_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $site_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$site_history_list[$n]['modified_by']]) ? $allUsers[$site_history_list[$n]['modified_by']] : '');
                            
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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['sites_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= 'Updation' ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['sites_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($site_history) && !empty($site)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$site['modified_by']]) ? $allUsers[$site['modified_by']] : '')?></h5>
                    <?php
                    $date = '';
                    $date = $site['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                    
                        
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