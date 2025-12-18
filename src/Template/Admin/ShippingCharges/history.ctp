<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ShippingCharge $shippingCharge
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    
   
    
     <?php if($historyid && !empty($shipping_charge_history) && !empty($shippingCharge)){
        //pr($shippingCharge);
        //die;?>
       
            
        <div class="row">
            <div class="col-lg-6 ui-sortable">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>History: </h5>
                    </div>
                    <div class="ibox-content line-height">
                        <?php 
                        if(array_key_exists('charge',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SHIPPING_CHARGE_FIELD',$langarray) ?> : </span><?= $shipping_charge_history['charge']?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('SHIPPING_CHARGE_FIELD',$langarray) ?> : </span><?= $shipping_charge_history['charge']?></h5>
                        <?php
                        }
                        if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { 
                            if(array_key_exists('organization',$compare_result)){
                                ?>
                                <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$shipping_charge_history['organization']]) ? $bu_abbr[$shipping_charge_history['organization']] : '')?></h5>
                            <?php

                            }else{ 
                                ?>
                                <h5><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$shipping_charge_history['organization']]) ? $bu_abbr[$shipping_charge_history['organization']] : '')?></h5>
                            <?php
                            }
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
                        
                        <h5><span><?= $this->Custom->getLangSettings('SHIPPING_CHARGE_FIELD',$langarray) ?> : </span><?= $shippingCharge['charge']?></h5>
                        <?php if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?> 
                            <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$shippingCharge['organization']]) ? $bu_abbr[$shippingCharge['organization']] : '')?></h5>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
    <?php }?>
     <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Shipping Charge History</h5>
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
                <?php if(!empty($shipping_charge_history_list)){
                    $i = count($shipping_charge_history_list);
                    foreach($shipping_charge_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $shipping_charge_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$shipping_charge_history_list[$n]['created_by']]) ? $allUsers[$shipping_charge_history_list[$n]['created_by']] : '');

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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['shipping_charge_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= 'Updation' ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['shipping_charge_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
         <?php if($historyid && !empty($shipping_charge_history) && !empty($shippingCharge)){?>
         <div class="col-lg-6 ui-sortable">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>Update Information: </h5>
                    </div>
                    <div class="ibox-content line-height">
                        <h5><span>Modified By : </span><?= (isset($allUsers[$shippingCharge['created_by']]) ? $allUsers[$shippingCharge['created_by']] : '')?></h5>
                        <?php
                        $date = $shippingCharge['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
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
