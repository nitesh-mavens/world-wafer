<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\LanguageSetting $languageSetting
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    
    
    
    <?php if($historyid && !empty($language_setting_history) && !empty($languageSetting)){
        //pr($languageSetting);
        //die;?>
        <div class="row">
            
            <div class="col-lg-6 ui-sortable">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>History: </h5>
                    </div>
                    <div class="ibox-content line-height">
                        <?php 
                        if(array_key_exists('language_variable',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span>Language Variable : </span><?= $language_setting_history['language_variable']?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span>Language Variable : </span><?= $language_setting_history['language_variable']?></h5>
                        <?php
                        }
                        
                        if(array_key_exists('status',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($language_setting_history['status'] == '0' ? 'Active' : 'Inactive')?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($language_setting_history['status'] == '0' ? 'Active' : 'Inactive')?></h5>
                        <?php
                        }
                        
                        if(array_key_exists('lang_eng',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span>English Title : </span><?= $language_setting_history['lang_eng']?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span>English Title : </span><?= $language_setting_history['lang_eng']?></h5>
                        <?php
                        }
                        
                        if(array_key_exists('lang_jap',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span>Japanese Title : </span><?= $language_setting_history['lang_jap']?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span>Japanese Title : </span><?= $language_setting_history['lang_jap']?></h5>
                        <?php
                        }
                        
                        if(array_key_exists('help_eng',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span>English HelpText : </span><?= $language_setting_history['help_eng']?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span>English HelpText : </span><?= $language_setting_history['help_eng']?></h5>
                        <?php
                        }
                        
                        if(array_key_exists('help_japp',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span>Japanese HelpText : </span><?= $language_setting_history['help_japp']?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span>Japanese HelpText : </span><?= $language_setting_history['help_japp']?></h5>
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
                        <h5><span>Language Variable : </span><?= $languageSetting['language_variable']?></h5>
                        <h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($languageSetting['status'] == 0 ? 'Active' : 'Inactive')?></h5>
                        <h5><span>English Title : </span><?= $languageSetting['lang_eng']?></h5>
                        <h5><span>Japanese Title : </span><?= $languageSetting['lang_jap']?></h5>
                        <h5><span>English HelpText : </span><?= $languageSetting['help_eng']?></h5>
                        <h5><span>Japanese HelpText : </span><?= $languageSetting['help_japp']?></h5>
                    </div>
                </div>
            </div>
        </div>
    <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Language History</h5>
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
                <?php if(!empty($language_setting_history_list)){
                    $i = count($language_setting_history_list);
                    foreach($language_setting_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $language_setting_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$language_setting_history_list[$n]['modified_by']]) ? $allUsers[$language_setting_history_list[$n]['modified_by']] : '');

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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['language_setting_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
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
        <?php if($historyid && !empty($language_setting_history) && !empty($languageSetting)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$languageSetting['modified_by']]) ? $allUsers[$languageSetting['modified_by']] : '')?></h5>
                    <?php
                    $date = $languageSetting['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                    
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


