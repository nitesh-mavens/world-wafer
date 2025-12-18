<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Document $document
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <?php if($historyid && !empty($document_history) && !empty($document)){
      
    ?>
        
        <div class="row">
            
            <div class="col-lg-6 ui-sortable">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>History: </h5>
                    </div>
                    <div class="ibox-content line-height">
                        <?php 
                        if(array_key_exists('film_type',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_TYPE',$langarray) ?> : </span><?= $document_history['documents_category']['category']?></h5>
                        <?php
                        
                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_TYPE',$langarray) ?> : </span><?= $document_history['documents_category']['category']?></h5>
                        <?php 
                        
                        }
                        if(array_key_exists('status',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($document_history['status'] == 0 ? 'Active' : 'Inactive')?></h5>
                        <?php
                        
                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($document_history['status'] == 0 ? 'Active' : 'Inactive')?></h5>
                        <?php 
                        
                        }
                        if(array_key_exists('access_level',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_ACCESS_LEVEL',$langarray) ?> : </span><?= ($document_history['access_level'] == '0' ? 'private' :($document_history['access_level'] != '' ? $document_history['business_unit']['name'] : 'Entire TEL')) ?></h5>
                        <?php
                        
                        }else{
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_ACCESS_LEVEL',$langarray) ?> : </span><?= ($document_history['access_level'] == '0' ? 'private' :($document_history['access_level'] != '' ? $document_history['business_unit']['name'] : 'Entire TEL')) ?></h5>
                        <?php 
                        
                        }
                        if(array_key_exists('document',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DOCUMENT', $langarray) ?> : </span><?= $document_history['document']?></h5>
                        <?php
                        
                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DOCUMENT', $langarray) ?> : </span><?= $document_history['document']?></h5>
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
                        <h5><span><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_TYPE',$langarray) ?> : </span><?= $document['documents_category']['category']?></h5>
                        <h5><span><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?> : </span><?= ($document['status'] == 0 ? 'Active' : 'Inactive')?></h5>
                        <h5><span><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_ACCESS_LEVEL',$langarray) ?> : </span><?= ($document['access_level'] == '0' ? 'private' :($document['access_level'] != '' ? $document['business_unit']['name'] : 'Entire TEL')) ?></h5>
                        <h5><span><?= $this->Custom->getLangSettings('ORDER_VIEW_HEADING_DOCUMENT', $langarray) ?> : </span><?= $document['document']?></h5>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
    
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Document History</h5>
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
                <?php if(!empty($document_history_list)){
                    $i = count($document_history_list);
                    foreach($document_history_list as $k => $documenthistory){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $document_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$document_history_list[$n]['modified_by']]) ? $allUsers[$document_history_list[$n]['modified_by']] : '');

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
                            if($historyid == $documenthistory['id']){
                                $icon = '<i class="fa fa-eye" aria-hidden="true" title="Currently Viewing"></i>';
                            }
                            ?>
                            <tr>
                                <td><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?= $date ?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?= $time ?></td>
                                <td><?= $data ?></td>
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$documenthistory['document_id'],$documenthistory['id']], ['escape' => false]).' '.$icon ?></td>
                            </tr>
                            <!--h5><span><?= 'Updation' ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$documenthistory['document_id'],$documenthistory['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($document_history) && !empty($document)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$document['modified_by']]) ? $allUsers[$document['modified_by']] : '')?></h5>
                        <?php
                        $date = $document['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                        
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
        <?php }?>
    </div>
</div>
