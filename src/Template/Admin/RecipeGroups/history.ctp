<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RecipeGroup $recipeGroup
 */

use Cake\Core\Configure;
?>

<div class="wrapper-content-inner animated fadeInRight">
    
    <?php if($historyid && !empty($recipe_group_history) && !empty($recipeGroup)){
        //pr($recipeGroup);
        ?>
    <div class="row">
        
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                    <?php 
                    if(array_key_exists('groupname',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_ID',$langarray) ?> : </span><?= $recipe_group_history['groupname']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_ID',$langarray) ?> : </span><?= $recipe_group_history['groupname']?></h5>
                    <?php
                    }
                    
                    if(array_key_exists('wafer_type_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$langarray) ?> : </span><?= (isset($allWafers[$recipe_group_history['wafer_type_id']]) ? $allWafers[$recipe_group_history['wafer_type_id']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$langarray) ?> : </span><?= (isset($allWafers[$recipe_group_history['wafer_type_id']]) ? $allWafers[$recipe_group_history['wafer_type_id']] : '')?></h5>
                    <?php
                    }
                    if(array_key_exists('group_description',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $recipe_group_history['group_description']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_DESCRIPTION',$langarray) ?> : </span><?= $recipe_group_history['group_description']?></h5>
                    <?php
                    }
                    ?>
                    <h5><span>Included Recipe: </span>
                    <table class="footable table table-bordered m-t-md pull-left pagin-table"  data-page-size="50" data-filter=#filter>
                                    <thead>
                                        <tr> 
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?>
                                            </th>
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?>
                                            </th>
                                            <!--th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL',$langarray) ?>
                                            </th-->
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>                           
                                                                                                
                                           <?php                            
                                                $count =  count($history_recipe_array); 
                                                $html = '';
                                                if(!empty($count >0 )){
                                                    foreach($history_recipe_array as $k=>$history_recipe){
                                                        //pr($history_recipe);
                                                        $addClass = '';
                                                        $costClass = '';
                                                        if(isset($current_recipe_array[$k])){
                                                            if($current_recipe_array[$k]['id'] != $history_recipe['id']){
                                                                $addClass = "deletedrow";
                                                            }else if($current_recipe_array[$k]['cost'] != $history_recipe['cost']){
                                                                $costClass = "deletedrow";
                                                            }
                                                                $html .='<tr class='.$addClass.'>
                                                                <td>'.$history_recipe['recipe_name'].'</td><td>'.$history_recipe['recipeid'].'</td>
                                                                <!--td>'.$history_recipe['tool_name'].'</td-->
                                                                <td class='.$costClass.'>'.$history_recipe['cost'].'</td></tr>';
                                                        }else{
                                                           
                                                        $html .='<tr class="deletedrow">
                                                                <td>'.$history_recipe['recipe_name'].'</td><td>'.$history_recipe['recipeid'].'</td>
                                                                <!--td>'.$history_recipe['tool_name'].'</td-->
                                                                <td>'.$history_recipe['cost'].'</td></tr>';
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
                    <h5><span><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_ID',$langarray) ?> : </span><?= $recipeGroup['groupname']?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$langarray) ?> : </span><?= (isset($allWafers[$recipeGroup['wafer_type_id']]) ? $allWafers[$recipeGroup['wafer_type_id']] : '')?></h5>
                    <h5><span><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_DESCRIPTION', $langarray) ?> : </span><?= $recipeGroup['group_description']?></h5>
                    <h5><span>Included Recipe: </span>
                    <table class="footable table table-bordered m-t-md pull-left pagin-table"  data-page-size="50" data-filter=#filter>
                                    <thead>
                                        <tr> 
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?>
                                            </th>
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?>
                                            </th>
                                            <!--th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL',$langarray) ?>
                                            </th-->
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>                           
                                                                                                
                                           <?php 
                                                $count =  count($current_recipe_array); 
                                                $html = '';
                                                if(!empty($count > 0 )){
                                                    foreach($current_recipe_array as $k=>$current_recipe){
                                                        $addClass = '';
                                                        $costClass = '';
                                                        if(isset($history_recipe_array[$k])){
                                                           
                                                            $html .='<tr class='.$addClass.'>
                                                            <td>'.$current_recipe['recipe_name'].'</td><td>'.$current_recipe['recipeid'].'</td>

                                                            <td class='.$costClass.'>'.$current_recipe['cost'].'</td></tr>';
                                                        }else{
                                                           
                                                        $html .='<tr class="newrowadd">
                                                                <td>'.$current_recipe['recipe_name'].'</td><td>'.$current_recipe['recipeid'].'</td>
                                                                
                                                                <td>'.$current_recipe['cost'].'</td></tr>';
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
                    <h5>Recipe Group History</h5>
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
                <?php if(!empty($recipe_group_history_list)){
                    $i = count($recipe_group_history_list);
                    foreach($recipe_group_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $recipe_group_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$recipe_group_history_list[$n]['modified_by']]) ? $allUsers[$recipe_group_history_list[$n]['modified_by']] : '');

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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['recipe_group_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= $data ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['recipe_group_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($recipe_group_history) && !empty($recipeGroup)){?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$recipeGroup['modified_by']]) ? $allUsers[$recipeGroup['modified_by']] : '')?></h5>
                    <?php
                    $date = $recipeGroup['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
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
