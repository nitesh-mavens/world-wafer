<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\WaferType $waferType
 */
use Cake\Core\Configure;
?>
<?php $organization = $this->Custom->organizations(); ?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <?php if($historyid && !empty($tag_history) && !empty($tag)){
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
                  
                    if(array_key_exists('site_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $sites[$tag_history['site_id']]?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $sites[$tag_history['site_id']]?></h5>
                    <?php
                    } 
                    if(array_key_exists('tag_name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('TAG_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $tag_history['tag_name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('TAG_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $tag_history['tag_name']?></h5>
                    <?php
                    }
                    
  


                    if(array_key_exists('status',$compare_result)){
                        ?>
                        <!--<h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($tag_history['status'] == '0' ? 'Active' : 'Inactive')?></h5>-->
                    <?php

                    }else{ 
                        ?>
                        <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($tag_history['status'] == '0' ? 'Active' : 'Inactive')?></h5>-->
                    <?php
                    }

                    if(array_key_exists('description',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $tag_history['description']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $tag_history['description']?></h5>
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
                    
                  <h5><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $sites[$tag['site_id']]?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('TAG_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $tag['tag_name']?></h5>
                    <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($tag['status'] == 0 ? 'Active' : 'Inactive')?></h5>-->
                    <h5><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $tag['description']?></h5>
                </div>
            </div>
        </div>
    </div>
    <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Tags History</h5>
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
                <?php if(!empty($tag_history_list)){
                    $i = count($tag_history_list);
                    foreach($tag_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $tag_history_list[$n]['created_at']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$tag_history_list[$n]['modified_by']]) ? $allUsers[$tag_history_list[$n]['modified_by']] : '');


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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['tag_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= $data ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['tag_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($tag_history) && !empty($waferType)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$waferType['modified_by']]) ? $allUsers[$waferType['modified_by']] : '')?></h5>
                    <?php
                    $date = $waferType['created_at']->i18nFormat('yyyy-MM-dd HH:mm:ss');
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

