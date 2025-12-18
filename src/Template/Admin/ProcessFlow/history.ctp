<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessFlow $processFlow
 */
use Cake\Core\Configure;
?>
 <?php if($historyid && !empty($processflows_history) && !empty($processFlow)){
        //pr($tool);
        ?>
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
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $sites[$processflows_history['site_id']]?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $sites[$processflows_history['site_id']]?></h5>
                    <?php
                    }
                    if(array_key_exists('name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_FLOW_NAME',$langarray) ?> : </span><?= $processflows_history['name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_FLOW_NAME',$langarray) ?> : </span><?= $processflows_history['name']?></h5>
                    <?php
                    }
                    if(array_key_exists('document',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_FLOW_DOCUMENT',$langarray) ?> : </span><?= $processflows_history['document']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_FLOW_DOCUMENT',$langarray) ?> : </span><?= $processflows_history['document']?></h5>
                    <?php
                    }
                    if(array_key_exists('image',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_FLOW_IMAGE',$langarray) ?> : </span><?= $processflows_history['image']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_FLOW_IMAGE',$langarray) ?> : </span><?= $processflows_history['image']?></h5>
                    <?php
                    }
                    if(array_key_exists('info',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('PROCESS_FLOW_INFO',$langarray) ?> : </span><?= $processflows_history['info']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('PROCESS_FLOW_INFO',$langarray) ?> : </span><?= $processflows_history['info']?></h5>
                    <?php
                    }
                    ?>
                    <h5><span>Included Recipe: </span>
                    <table class="footable table table-bordered m-t-md pull-left pagin-table"  data-page-size="50" data-filter=#filter>
                        <thead>
                            <tr> 
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?>
                                </th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?>
                                </th> 
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST',$langarray) ?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>                           
                        <?php                            
                        $count =  count($history_processflow_array); 
                        $html = '';
                        if(!empty($count >0 ))
                        {
                            foreach($history_processflow_array as $k=>$history_processflow)
                            {
                                $addClass = '';
                                $costClass = '';
                                if(isset($current_processflow_array[$k]))
                                {
                                    if($current_processflow_array[$k]['recipe_id'] != $history_processflow['recipe_id']){
                                        $addClass = "deletedrow";
                                    }else if($current_processflow_array[$k]['tool_cost'] != $history_processflow['tool_cost']){
                                        $costClass = "deletedrow";
                                    }
                                    $html .='<tr class='.$addClass.'>
                                    <td>'.$recipes[$history_processflow['recipe_id']].'</td><td>'.$tools[$history_processflow['tool_id']].'</td>
                                    <td class='.$costClass.'>'.$history_processflow['tool_cost'].'</td></tr>';
                                }
                                else
                                {
                                    $html .='<tr class="deletedrow">
                                    <td>'.$recipes[$history_processflow['recipe_id']].'</td><td>'.$tools[$history_processflow['tool_id']].'</td>
                                    <td>'.$history_processflow['tool_cost'].'</td></tr>';
                                }
                                                        
                            }
                                echo $html;
                        }
                        ?>        
                        </tbody>                                            
                                </table></h5> 
                </div>
            </div>
        </div>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Current: </h5>
                </div>
                <div class="ibox-content line-height">
                    
                    <h5><span><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?> : </span><?= $sites[$processFlow['site_id']]?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_FLOW_NAME',$langarray) ?> : </span><?= $processFlow['name']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_FLOW_DOCUMENT',$langarray) ?> : </span><?= $processFlow['document']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_FLOW_IMAGE', $langarray) ?> : </span><?= $processFlow['image']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('PROCESS_FLOW_INFO',$langarray) ?> : </span><?= $processFlow['info']?></h5>
                    <h5><span>Included Recipe: </span>
                    <table class="footable table table-bordered m-t-md pull-left pagin-table"  data-page-size="50" data-filter=#filter>
                                    <thead>
                                        <tr> 
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?>
                                            </th>
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?>
                                            </th>
                                            
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST',$langarray) ?>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>                           
                                    <?php 
                                                $count =  count($current_processflow_array); 
                                                $html = '';
                                                if(!empty($count > 0 )){
                                                    foreach($current_processflow_array as $k=>$current_processflow){
                                                        $addClass = '';
                                                        $costClass = '';
                                                        if(isset($history_processflow_array[$k])){
                                                           
                                                            $html .='<tr class='.$addClass.'>
                                                            <td>'.$recipes[$current_processflow['recipe_id']].'</td>
                                                            <td>'.$tools[$current_processflow['tool_id']].'</td>
                                                            <td class='.$costClass.'>'.$current_processflow['tool_cost'].'</td></tr>';
                                                        }else{
                                                           
                                                        $html .='<tr class="newrowadd">
                                                                <td>'.$recipes[$current_processflow['recipe_id']].'</td><td>'.$tools[$current_processflow['tool_id']].'</td>
                                                                
                                                                <td>'.$current_processflow['tool_cost'].'</td></tr>';
                                                        }
                                                        
                                                    }
                                                    echo $html;
                                                    
                                                }
                                                
                                                ?>        
                                               
                                    </tbody>                                            
                                </table></h5>
                </div>
            </div>
        </div>
    </div>
    <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>ProcessFlow History</h5>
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
                <?php if(!empty($processflows_history_list)){
                  //  pr ($processflows_history_list);
                    $i = count($processflows_history_list);
                    foreach($processflows_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $processflows_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$processflows_history_list[$n]['modified_by']]) ? $allUsers[$processflows_history_list[$n]['modified_by']] : '');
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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['process_flows_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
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
        <?php if($historyid && !empty($processflows_history) && !empty($processFlow)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    
                    <h5><span>Modified By : </span><?= (isset($allUsers[$processFlow['modified_by']]) ? $allUsers[$processFlow['modified_by']] : '')?></h5>
                    <?php 
                    $date = $processFlow['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                    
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

