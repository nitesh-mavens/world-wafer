<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DocumentsCategory $documentsCategory
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<?php $organization = $this->Custom->organizations(); ?>
<div class="wrapper-content-inner animated fadeInRight">
    
     <?php if($historyid && !empty($document_category_history) && !empty($documentsCategory)){
       // pr($compare_result);
       // die;?>
            
        <div class="row">
            <div class="col-lg-6 ui-sortable">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>History: </h5>
                    </div>
                    <div class="ibox-content line-height">
                        <?php 
                        $prev_count=count($document_category_history['document_category_files_history']);
                        $current_count=count($documentsCategory['document_category_files_history']);
                        if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { 
                            if(array_key_exists('organization',$compare_result)){
                                ?>
                                <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$document_category_history['organization']]) ? $bu_abbr[$document_category_history['organization']] : '')?></h5>
                            <?php
 
                            }else{ 
                                ?>
                                <h5><span><?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$document_category_history['organization']]) ? $bu_abbr[$document_category_history['organization']] : '')?></h5>
                            <?php
                            }
                        }
                        
                        if(array_key_exists('category',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('DOCUMENT_CATEGORY_FIELD_CATEGORY',$langarray) ?> : </span><?= $document_category_history['category']?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('DOCUMENT_CATEGORY_FIELD_CATEGORY',$langarray) ?> : </span><?= $document_category_history['category']?></h5>
                        <?php
                        }

                        if($prev_count!=$current_count){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DOCUMENT',$langarray) ?> : </span>       
                            <div ><?php foreach($document_category_history['document_category_files_history'] as $document_history){ ?> <?= $document_history['document_name']?><br><?php } ?></div></h5>
                        <?php
                        
                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DOCUMENT',$langarray) ?> : </span><div ><?php foreach($document_category_history['document_category_files_history'] as $document_history){ ?> <?= $document_history['document_name']?><br><?php } ?></div></h5>
                        <?php
                        }
                        if(array_key_exists('status',$compare_result)){
                            ?>
                            <!--<h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($document_category_history['status'] == '0' ? 'Active' : 'Inactive')?></h5>-->
                        <?php

                        }else{ 
                            ?>
                            <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($document_category_history['status'] == '0' ? 'Active' : 'Inactive')?></h5>-->
                        <?php
                        }
                        
                        if(array_key_exists('description',$compare_result)){ 
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('DOCUMENT_CATEGORY_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $document_category_history['description']?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('DOCUMENT_CATEGORY_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $document_category_history['description']?></h5>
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
                        <?php if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?> 
                            <h5><span><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?> : </span><?= (isset($bu_abbr[$documentsCategory['organization']]) ? $bu_abbr[$documentsCategory['organization']] : '')?></h5>
                        <?php }?>
                        <h5><span><?= $this->Custom->getLangSettings('DOCUMENT_CATEGORY_FIELD_CATEGORY',$langarray) ?> : </span><?= $documentsCategory['category']?></h5>
                        <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DOCUMENT',$langarray) ?> : </span><div><?php foreach($documentsCategory['document_category_files_history'] as $document_history_data){ ?> <?= $document_history_data['document_name']?><br><?php } ?></div></h5>
                        <!--<h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($documentsCategory['status'] == 0 ? 'Active' : 'Inactive')?></h5>-->
                        <h5><span><?= $this->Custom->getLangSettings('DOCUMENT_CATEGORY_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $documentsCategory['description']?></h5>
                    </div>
                </div>
            </div>
        </div>
     <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Document Category History</h5>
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
                <?php if(!empty($document_category_history_list)){
                    $i = count($document_category_history_list);
                    foreach($document_category_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $document_category_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$document_category_history_list[$n]['modified_by']]) ? $allUsers[$document_category_history_list[$n]['modified_by']] : '');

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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['documents_category_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= $data ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['documents_category_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($document_category_history) && !empty($documentsCategory)){?>
    <div class="col-lg-6 ui-sortable">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>Update Information: </h5>
                    </div>
                    <div class="ibox-content line-height">
                        <h5><span>Modified By : </span><?= (isset($allUsers[$documentsCategory['modified_by']]) ? $allUsers[$documentsCategory['modified_by']] : '')?></h5>
                        <?php
                        $date = $documentsCategory['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                        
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
