<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <?php 
    if($historyid && !empty($recipe_history) && !empty($recipe)){
       // pr($recipe);
        ?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>History: </h5>
                </div>
                <div class="ibox-content line-height">
                <?php 
                
                /** Chahat code */
                  if(array_key_exists('virtual_recipe',$compare_result)){
                    ?>
                    <h5 class="deletedrow"><span><?= $this->Custom->langSettings('VIRTUAL_RECIPES',$setlanguage) ?> : </span><?= $recipe_history['virtual_recipe']?></h5>
                    <?php

                      }else{ 
                    ?>
                    <h5><span><?= $this->Custom->langSettings('VIRTUAL_RECIPES',$setlanguage) ?> : </span><?= $recipe_history['virtual_recipe']?></h5>
                     <?php
                      }
                    if(array_key_exists('site_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage) ?> : </span><?= $sites[$recipe_history['site_id']]?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage) ?> : </span><?= $sites[$recipe_history['site_id']] ?></h5>
                    <?php
                    } 
                    if(in_array($recipe_history['site_id'],$japan_id))
                    {
                        if(array_key_exists('process_step',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_PROCESS_STEP',$setlanguage) ?> : </span><?= $recipe_history['process_step']?></h5>
                        <?php
    
                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_PROCESS_STEP',$setlanguage) ?> : </span><?= $recipe_history['process_step'] ?></h5>
                        <?php
                        } 
                        if(array_key_exists('work_order',$compare_result)){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_WORK_ORDER',$setlanguage) ?> : </span><?= $recipe_history['work_order']?></h5>
                        <?php
    
                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_WORK_ORDER',$setlanguage) ?> : </span><?= $recipe_history['work_order'] ?></h5>
                        <?php
                        }    
                    }
                    else{
                    if(in_array($recipe['site_id'],$japan_id))
                    { 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_PROCESS_STEP',$setlanguage) ?> : </span></h5> 
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_WORK_ORDER',$setlanguage) ?> : </span></h5><?php
                    } 
                }
                /**code end */
                    if(array_key_exists('recipe_name',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_NAME',$setlanguage) ?> : </span><?= $recipe_history['recipe_name']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_NAME',$setlanguage) ?> : </span><?= $recipe_history['recipe_name']?></h5>
                    <?php
                    } 
                    /**chahat code */
                    if ($recipe_history['virtual_recipe'] == '1')
                    {
                        if(array_key_exists('virtual_cost',$compare_result) || $recipe['virtual_recipe'] == '0'){
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->langSettings('TOOL_FIELD_COST',$setlanguage) ?> : </span><?= $recipe_history['virtual_cost']?></h5>
                        <?php
    
                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->langSettings('TOOL_FIELD_COST',$setlanguage) ?> : </span><?= $recipe_history['virtual_cost']?></h5>
                        <?php
                        }  
                    }
                    else
                    {
                        if($recipe['virtual_recipe'] == '1')
                        { ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->langSettings('TOOL_FIELD_COST',$setlanguage) ?> : </span></h5> <?php
                        }
                    }
                    if(!in_array($recipe_history['site_id'],$japan_id)) 
                    {
                        if (in_array($recipe['site_id'],$japan_id))
                        { ?>
                            <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_ID',$setlanguage) ?> : </span></h5>
                            <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_ROUTE_ID',$setlanguage) ?> : </span></h5> <?php
                        }
                        else
                        {
                    if($recipe_history['virtual_recipe'] == '0')
                    {
                    if(array_key_exists('recipeid',$compare_result) || $recipe['virtual_recipe'] == '1'){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_ID',$setlanguage) ?> : </span><?= $recipe_history['recipeid']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_ID',$setlanguage) ?> : </span><?= $recipe_history['recipeid']?></h5>
                    <?php
                    } 
                    if(array_key_exists('routeid',$compare_result) || $recipe['virtual_recipe'] == '1'){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_PD_ID',$setlanguage) ?> : </span><?= $recipe_history['routeid']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_PD_ID',$setlanguage) ?> : </span><?= $recipe_history['routeid']?></h5>
                    <?php
                    } 
                    }
                    else
                    {
                        if($recipe['virtual_recipe'] == '0')
                        { ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_ID',$setlanguage) ?> : </span></h5>
                            <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_ROUTE_ID',$setlanguage) ?> : </span></h5>
                             <?php
                        }
                    }
                }
                }
                    /**code end */
                    if(array_key_exists('description',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_DESCRIPTION',$setlanguage) ?> : </span><?= $recipe_history['description']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_DESCRIPTION',$setlanguage) ?> : </span><?= $recipe_history['description']?></h5>
                    <?php
                    } 
                    if(array_key_exists('recipe_note',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NOTE',$setlanguage) ?> : </span><?= $recipe_history['recipe_note']?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NOTE',$setlanguage) ?> : </span><?= $recipe_history['recipe_note']?></h5>
                    <?php
                    }
                    /**chahat code */
                if($recipe_history['virtual_recipe'] == '0')
                {
                    if ($recipe['virtual_recipe'] == '1')
                    { ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE',$setlanguage) ?> : </span>
                           
                                
                        </h5> 
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NEEDED_AFTER',$setlanguage) ?> : </span>
                            
                                
                        </h5>
                        <?php
                    }
                    else{
                    if($related_recipe_compare){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE',$setlanguage) ?> : </span>
                            <?php if (count($related_recipe_history) > 0) {
                            foreach ($related_recipe_history as $key => $value) { ?>
                                <?= $value .','?>

                            <?php }
                        } ?>
                                
                        </h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE',$setlanguage) ?> : </span>
                            <?php if (count($related_recipe_history) > 0) {
                            foreach ($related_recipe_history as $key => $value) { ?>
                                <?= $value .','?>

                            <?php }
                        } ?>
                        </h5>
                    <?php
                    }
                    if($after_related_recipe_compare){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NEEDED_AFTER',$setlanguage) ?> : </span>
                            <?php if (count($after_related_history) > 0) {
                            foreach ($after_related_history as $key => $value) { ?>
                                <?= $value .','?>

                            <?php }
                        } ?>
                                
                        </h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NEEDED_AFTER',$setlanguage) ?> : </span>
                            <?php if (count($after_related_history) > 0) {
                            foreach ($after_related_history as $key => $value) { ?>
                                <?= $value .','?>

                            <?php }
                        } ?>
                        </h5>
                    <?php
                    }
                }
            }
            else
            {
                if ($recipe['virtual_recipe'] == '0')
                    { ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE',$setlanguage) ?> : </span>
                           
                                
                        </h5> 
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NEEDED_AFTER',$setlanguage) ?> : </span>
                            
                                
                        </h5>
                        <?php
                    }
            }
                /**code end */
                    if(array_key_exists('business_unit_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_ORGANIZATION',$setlanguage) ?> : </span><?= (isset($businessUnits[$recipe_history['business_unit_id']]) ? $businessUnits[$recipe_history['business_unit_id']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_ORGANIZATION',$setlanguage) ?> : </span><?= (isset($businessUnits[$recipe_history['business_unit_id']]) ? $businessUnits[$recipe_history['business_unit_id']] : '')?></h5>
                    <?php
                    }
                    if(array_key_exists('department_id',$compare_result)){
                        ?>
                        <!--h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_DEPARTMENT',$setlanguage) ?> : </span><?= (isset($departments[$recipe_history['department_id']]) ? $departments[$recipe_history['department_id']] : '')?></h51-->
                    <?php

                    }else{ 
                        ?>
                        <!--h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_DEPARTMENT',$setlanguage) ?> : </span><?= (isset($departments[$recipe_history['department_id']]) ? $departments[$recipe_history['department_id']] : '')?></h5-->
                    <?php
                    }
                    if(array_key_exists('tool_id',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_TOOL_HEX_ID',$setlanguage) ?> : </span><?= (isset($tools[$recipe_history['tool_id']]) ? $tools[$recipe_history['tool_id']] : '')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_TOOL_HEX_ID',$setlanguage) ?> : </span><?= (isset($tools[$recipe_history['tool_id']]) ? $tools[$recipe_history['tool_id']] : '')?></h5>
                    <?php
                    }
                    if ($recipe_process_type != '0')
                    {
                        if(array_key_exists('recipe_process_type',$compare_result)){
                            
                            ?>
                            <h5 class="deletedrow"><span><?= $this->Custom->langSettings('TOOL_FIELD_PROCESS_TYPE',$setlanguage) ?> : </span><?= (isset($allProcessTypess[$recipe_history['recipe_process_type']]) ? $allProcessTypess[$recipe_history['recipe_process_type']] : '')?></h5>
                        <?php

                        }else{ 
                            ?>
                            <h5><span><?= $this->Custom->langSettings('TOOL_FIELD_PROCESS_TYPE',$setlanguage) ?> : </span><?= (isset($allProcessTypess[$recipe_history['recipe_process_type']]) ? $allProcessTypess[$recipe_history['recipe_process_type']] : '')?></h5>
                        <?php
                        }
                    }
                    else
                    {
                       ?> <h5><span><?= $this->Custom->langSettings('TOOL_FIELD_PROCESS_TYPE',$setlanguage) ?> : </span></h5> <?php
                    }
                        
                    if(array_key_exists('tool_id',$compare_result)){
                        ?>
                        <?php $count =  count($process_param_history_lis_array); 
                       if(!empty($count >0 ))
                        {
                            $class = "deletedrow";
                        }
                        else
                        {
                            $class = "";
                        }
                        ?>
                            <h5 class=<?= $class ?>><span><?= $this->Custom->langSettings('RECIPE_FIELD_SELECT_PROCESS_PARAMETERS', $setlanguage) ?> : </span>
                            <table class="footable table table-bordered m-t-md pull-left pagin-table"  data-page-size="50" data-filter=#filter>
                                <thead>
                                    <tr> 
                                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$setlanguage) ?>
                                        </th>
                                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$setlanguage) ?>

                                    </tr>
                                </thead> 
                                <tbody>
                                       <?php                            
                                            
                                            $html = '';
                                            if(!empty($count >0 )){
                                                foreach($process_param_history_lis_array as $k=>$process_param){
                                                    //pr($process_param);
                                                    $html .='<tr>
                                                            <td>'.$process_param['name'].'</td><td>'.$process_param['param'].'</td>
                                                            </tr>';
                                                }
                                                echo $html;

                                            }
                                        ?>        

                                </tbody>                                            
                            </table>
                        
                    </h5>
                        <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_SELECT_PROCESS_PARAMETERS', $setlanguage) ?> : </span>
                            <table class="footable table table-bordered m-t-md pull-left pagin-table"  data-page-size="50" data-filter=#filter>
                                <thead>
                                    <tr> 
                                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$setlanguage) ?>
                                        </th>
                                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$setlanguage) ?>

                                    </tr>
                                </thead> 
                                <tbody>
                                       <?php                            
                                            $count =  count($process_param_history_lis_array); 
                                            $html = '';
                                            if(!empty($count >0 )){
                                                foreach($process_param_history_lis_array as $k=>$process_param){
                                                    if(isset($process_param_current_lis_array[$k]['param'])){
                                                        if($process_param_history_lis_array[$k]['param'] != $process_param_current_lis_array[$k]['param']){
                                                            $html .='<tr class="deletedrow">
                                                                 <td>'.$process_param['name'].'</td><td>'.$process_param['param'].'</td>
                                                                 </tr>';
                                                        }else{
                                                            $html .='<tr>
                                                                 <td>'.$process_param['name'].'</td><td>'.$process_param['param'].'</td>
                                                                 </tr>';
                                                        };
                                                    }else{
                                                         $html .='<tr class="deletedrow">
                                                                 <td>'.$process_param['name'].'</td><td>'.$process_param['param'].'</td>
                                                                 </tr>';
                                                    }
                                                   
                                                    
                                                   
                                                }
                                                echo $html;

                                            }
                                        ?>        

                                </tbody>                                            
                            </table>
                        
                        </h5>
                        
                        <?php
                    }
                    
                    if(array_key_exists('is_wafer',$compare_result)){
                        ?>
                        <h5 class="deletedrow"><span><?= $this->Custom->langSettings('RECIPE_FIELD_WITNESS_WAFER',$setlanguage) ?> : </span><?= ($recipe_history['is_wafer'] == 1 ? 'Yes' : 'No')?></h5>
                    <?php

                    }else{ 
                        ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_WITNESS_WAFER',$setlanguage) ?> : </span><?= ($recipe_history['is_wafer'] == 1 ? 'Yes' : 'No')?></h5>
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
                <!-- chahat code---- -->
               <?php // pr($recipe); ?>
                    <h5><span><?= $this->Custom->langSettings('VIRTUAL_RECIPES',$setlanguage) ?> : </span><?= $recipe['virtual_recipe']?></h5>
                    <h5><span><?= $this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage) ?> : </span><?= $sites[$recipe['site_id']]?></h5>
                    <?php
                if (in_array($recipe['site_id'],$japan_id))
                {
                ?>
                    <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_PROCESS_STEP',$setlanguage) ?> : </span><?= $recipe['process_step']?></h5>
                    <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_WORK_ORDER',$setlanguage) ?> : </span><?= $recipe['work_order']?></h5>
                <?php } 
                else
                {
                    if(in_array($recipe_history['site_id'],$japan_id))
                    { ?>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_PROCESS_STEP',$setlanguage) ?> : </span></h5>
                        <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_WORK_ORDER',$setlanguage) ?> : </span></h5> <?php
                    }
                }
                ?>
                    <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_NAME',$setlanguage) ?> : </span><?= $recipe['recipe_name']?></h5>
                    <?php if( $recipe['virtual_recipe'] == '1' ) {
                    ?>
                    <h5><span><?= $this->Custom->langSettings('TOOL_FIELD_COST',$setlanguage) ?> : </span><?= $recipe['virtual_cost']?></h5>
                    <?php }
                    else
                    {
                        if($recipe_history['virtual_recipe'] == '1')
                        {
                            ?>
                            <h5><span><?= $this->Custom->langSettings('TOOL_FIELD_COST',$setlanguage) ?> : </span></h5>
                            <?php
                        }
                    }
                    ?>
                    <?php 
                    if(!in_array($recipe_history['site_id'],$japan_id) || !in_array($recipe['site_id'],$japan_id))
                    {
                    if( $recipe['virtual_recipe'] == '0') {
                    ?>
                    <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_ID',$setlanguage) ?> : </span><?= $recipe['recipeid']?></h5>
                    
                    <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_PD_ID', $setlanguage) ?> : </span><?= $recipe['routeid']?></h5>
                    <?php }
                    else
                    {
                        if($recipe_history['virtual_recipe'] == '0')
                        { ?>
                            <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_ID',$setlanguage) ?> : </span></h5>
                    
                            <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_PD_ID', $setlanguage) ?> : </span></h5> <?php
                        }
                    }
                }
                    ?>
                    <!-- code end -->
                    <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_DESCRIPTION',$setlanguage) ?> : </span><?= $recipe['description']?></h5>
                    <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NOTE',$setlanguage) ?> : </span><?= $recipe['recipe_note']?></h5>
                    <!--h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_TYPE',$setlanguage) ?> : </span><?= $processParameterValue['description']?></h5-->
                    <?php
                    /** chahat code */
                    if($recipe['virtual_recipe'] == '0')
                    {
                        if($recipe_history['virtual_recipe'] == '1')
                        {
                        if (count($related_recipe) > 0) 
                        {
                            $class= "newrowadd";
                        }
                        else
                        {
                            $class= "";
                        }
                        if (count($after_related_recipe) > 0) 
                        {
                            $class= "newrowadd";
                        }
                        else
                        {
                            $class= "";
                        }
                    }
                    else
                    {
                        $class = "";
                    }
                    ?>
                    <h5 class = <?= $class ?> ><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE',$setlanguage) ?> : </span>
                        <?php if (count($related_recipe) > 0) {
                            foreach ($related_recipe as $key => $value) { ?>
                                <?= $value .','?>

                            <?php }
                        } ?>
                    </h5>
                    <h5 class = <?= $class ?> ><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NEEDED_AFTER',$setlanguage) ?> : </span>
                    <?php if (count($after_related_recipe) > 0) {
                        foreach ($after_related_recipe as $key => $value) { ?>
                            <?= $value .','?>

                    <?php }} ?>
                    </h5>
                        <?php } 
                        else
                        {
                            if($recipe_history['virtual_recipe'] == '0')
                            {
                             ?>  <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE',$setlanguage) ?> : </span>
                       
                    </h5>
                    <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NEEDED_AFTER',$setlanguage) ?> : </span>
                    
                    </h5> <?php
                            }
                        }
                        /**code end */
                        ?>
                    <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_ORGANIZATION',$setlanguage) ?> : </span><?= (isset($businessUnits[$recipe['business_unit_id']]) ? $businessUnits[$recipe['business_unit_id']] : '')?></h5>
                    <!--h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_DEPARTMENT', $setlanguage) ?> : </span><?= (isset($departments[$recipe['department_id']]) ? $departments[$recipe['department_id']] : '')?></h5-->
                    <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_TOOL_HEX_ID',$setlanguage) ?> : </span><?= (isset($tools[$recipe['tool_id']]) ? $tools[$recipe['tool_id']] : '')?></h5>
                    <h5><span><?= $this->Custom->langSettings('TOOL_FIELD_PROCESS_TYPE', $setlanguage) ?> : </span><?= (isset($allProcessTypess[$recipe['recipe_process_type']]) ? $allProcessTypess[$recipe['recipe_process_type']] : '')?></h5>
                    <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_SELECT_PROCESS_PARAMETERS', $setlanguage) ?> : </span>
                        <table class="footable table table-bordered m-t-md pull-left pagin-table"  data-page-size="50" data-filter=#filter>
                            <thead>
                                <tr> 
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$setlanguage) ?>
                                    </th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$setlanguage) ?>
                                    
                                </tr>
                            </thead>
                            <tbody>                           

                                   <?php                            
                                        $count =  count($process_param_current_lis_array); 
                                        $html = '';
                                        if(!empty($count >0 )){
                                            
                                            foreach($process_param_current_lis_array as $k=>$process_param){
                                                if(isset($process_param_history_lis_array[$k]['param'])){
                                                    
                                                    $html .='<tr>
                                                        <td>'.$process_param['name'].'</td><td>'.$process_param['param'].'</td>
                                                        </tr>';
                                                }else{
                                                    if(array_key_exists('tool_id',$compare_result)){
                                                     $html .='<tr>
                                                             <td>'.$process_param['name'].'</td><td>'.$process_param['param'].'</td>
                                                             </tr>';
                                                    }else{
                                                        $html .='<tr class="newrowadd">
                                                             <td>'.$process_param['name'].'</td><td>'.$process_param['param'].'</td>
                                                             </tr>';
                                                    }
                                                }
                                            }
                                            echo $html;

                                        }
                                        ?>        

                            </tbody>                                            
                        </table>
                        
                    </h5>
                    <h5><span><?= $this->Custom->langSettings('RECIPE_FIELD_WITNESS_WAFER',$setlanguage) ?> : </span><?= ($recipe['is_wafer'] == 1 ? 'Yes' : 'No')?></h5>
                    
                </div>
            </div>
        </div>
    </div>
    <?php }?>
    <div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5><h5>Recipe History</h5> </h5>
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
                <?php if(!empty($recipe_history_list)){
                    $i = count($recipe_history_list);
                    foreach($recipe_history_list as $k => $historydata){
                        if($k != 0){
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $recipe_history_list[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$recipe_history_list[$n]['modified_by']]) ? $allUsers[$recipe_history_list[$n]['modified_by']] : '');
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
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$historydata['recipe_id'],$historydata['id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= $data ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['recipe_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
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
        <?php if($historyid && !empty($recipe_history) && !empty($recipe)){ ?>
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Update Information: </h5>
                </div>
                <div class="ibox-content line-height">
                    <h5><span>Modified By : </span><?= (isset($allUsers[$recipe['modified_by']]) ? $allUsers[$recipe['modified_by']] : '')?></h5>
                    <?php 
                    $date = $recipe['created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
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


