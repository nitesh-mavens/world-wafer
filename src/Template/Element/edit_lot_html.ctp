<?php
use Cake\Core\Configure;
$wafer_count_discount_case = Configure::read('wafer_count_discount_case');
$recipe_colours = Configure::read('recipe_colours');
$discount_included_site_id = Configure::read('discount_included_site_id');
$discountWaferCount = Configure::read('discount_wafer_count');
$discount_site_value = Configure::read('discount_site_value');
$costCalcEnableCheckboxCount = Configure::read('costCalcEnableCheckboxCount');
$imec_lotCount_recipe = Configure::read('imec_lotCount_recipe');
$euv_time_open_nr_from  = Configure::read('euv_time_open_nr_from');
$euv_time_open_nr_to  = Configure::read('euv_time_open_nr_to');
$tem_operation_range_from = Configure::read('tem_operation_range_from');
$tem_operation_range_to = Configure::read('tem_operation_range_to');
$tem_extra_lt = Configure::read('tem_extra_lt');
$costCalcEnableCheckboxCountVal = (isset($layout) && $layout == "cost_calculator") ? $costCalcEnableCheckboxCount : 25;
  $divclass = $divid = (isset($layout) && $layout == "cost_calculator") ? "costCalcRecipeHtml" : "";
$total_count = count($lot_count);
$lot = 1;
$totalprice =  $perlotcost = 0;
$suggest_recipe_line = '';
$user_main_role_id = $this->request->session()->read('user_main_role_id');
$save_flow_access = Configure::read('save_flow_access');
$objOrdersController = new \App\Controller\Admin\OrdersController;
foreach ($lot_count as $lots) {

    
    $lotClass = ($lot > 1)?'child_table_action':'';
    $lotTableClass = ($lot > 1)?'child_table':'';
    $readonlyLot = ($lot > 1)?'readonly':'';
    if($order->status == 'complete_processing' && in_array($user_main_role_id,$save_flow_access)) { 
        $lotClass = '';//
        $lotTableClass = '';
        $readonlyLot = '';
    }
    // $lotClass = '';
    // $lotTableClass ='';
    // $readonlyLot = '';
    //echo $lots['id'];
    ?>
    <div class="lotTableContainer <?= $divclass?>" id = <?= $divid?>>
        <div class="tableActionBar text-right"><div class="lotLabelDiv">
                <!--div class="lotNumberContainer assign-left"><span class="label label-pending assignlot"><i class="fa fa-check"></i><?php
                if ($lots['assigned_lotid'] != "") {
                    echo $lots['assigned_lotid'];
                } else {
                    echo "Assign Lot Id";
                }
                ?></span><span class="assign-input-box" style="display:none;"><input class="form-control assigninglot" data-attr="<?= $lots['id'] ?>" value="<?php
                if ($lots['assigned_lotid'] != "") {
                    echo $lots['assigned_lotid'];
                }
                ?>" placeholder="Assign Lotid" type="text"></span></div-->
                <div class="lotNumberContainer"><?= $this->Custom->getLangSettings('ORDER_LOT_TEXT', $langarray) ?>  <span class="lotNumber"><?= $lot; ?></span></div></div><div class="tableAction">
                <?php
                if (!empty($imec_file_history)) { 
                    echo $this->Html->link($this->Custom->getLangSettings('ORDER_IMEC_HISTORY', $langarray), ['controller' => 'OrdersImport', 'action' => 'ImecImportHistory', $order['id'] ], ['escape' => false, 'class' => 'btn btn-info btn-xs']);
                    echo '&nbsp';

                }
                
                $user = $this->request->session()->read('Auth.User');
                if(!isset($layout)) {
                    if($view_only != 2){
                        if(in_array($user_main_role_id,$save_flow_access)){
                            echo '<button type="button" class="btn btn-info btn-xs save_flow" data-toggle="modal" data-target="#saveflow">Save Flow</button>&nbsp;'; 
                        }
                    }

                    if ($user_main_role_id != 3 && $lot == 1) {
                    ?>
                        <button type="button" class="btn btn-info btn-xs view_common_tools" data-toggle="modal" data-target="#commontools<?= $lot; ?>" > 
                        Common Tools</button>&nbsp;

                        <!-- <button type="button" class="btn btn-info btn-xs view_common_tools" data-toggle="modal" data-target="#commontools2<?= $lot; ?>" > 
                        Common Tools Multi</button>&nbsp; -->

                    <button type="button" class="btn btn-info btn-xs view_splits" data-toggle="modal" data-target="#split<?= $lot; ?>" ><?= $this->Custom->langSettings('ORDER_VIEW_SPLITS_TEXT', $setlanguage) ?></button>
                    <!--<button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#splitLot<?= $lot; ?>" >View Split Lot Wise</button>&nbsp;-->
                    <?php } ?>
                    <?php if($lot == 1) { ?>
                        <button type="button" class="btn btn-info btn-xs uploadcsv" >Upload Flow</button>&nbsp;
                        <?php } ?>
                      
                    
                <?php } 
                else { ?>
                    <input type="hidden" class="uploadcsv" >
                    <!-- <button type="button" class="btn btn-info btn-xs exportrecipes" rel = <?php echo "g-".$lot; ?> >Export Recipes</button> -->
                    &nbsp;
               <?php } ?>
               <?php if(isset($layout) && $layout == "cost_calculator") { ?>
                <!-- <button type="button" class="btn btn-info btn-xs copyLotbtn" ><?= $this->Custom->getLangSettings('ORDER_COPY_LOT_TEXT', $langarray) ?></button> -->
                 <?php }
                 else {
                     ?>
                <button type="button" class="btn btn-info btn-xs copyLotbtn" ><?= $this->Custom->getLangSettings('ORDER_COPY_LOT_TEXT', $langarray) ?></button>
                 <?php
                 } ?>
                &nbsp;
                <?php
                if(isset($layout) && $layout == "cost_calculator") { 
                   if ($lot > 1){ 
                    echo '<button type="button" class="btn btn-info btn-xs removeLotbtn" >' . $this->Custom->getLangSettings("ORDER_REMOVE_LOT_TEXT", $langarray) . '</button></div></div>';
                   } 
                }
                else{
                    if ($lot > 1):
                    echo '<button type="button" class="btn btn-info btn-xs removeLotbtn" >' . $this->Custom->getLangSettings("ORDER_REMOVE_LOT_TEXT", $langarray) . '</button></div></div>';
                    else:
                        //echo '<button type="button" class="btn btn-info btn-xs addLotbtn" page="edit" >' . $this->Custom->getLangSettings("ORDER_ADD_LOT_TEXT", $langarray) . '</button>';
                       echo '</div></div>';
                    endif;
                }
                
                ?>
                <div class = "sa_scroll_table">
                <table class="table table-striped table-bordered table-hover dataTables-example lotTable <?php echo $lotTableClass ?>" id= <?php echo "g-".$lot; ?> >
                    <thead>
                        <tr>
                            <th><?= $this->Custom->getLangSettings('RECIPE_ACTIONS', $langarray) ?> </th>
                            <th><?= $this->Custom->getLangSettings('ORDER_RECIPE_SLOT_TEXT', $langarray) ?> </th>
                            <?php
                            $enableDisableRow = '';
                            //pr($lots);
                            for ($i = 1; $i <= $costCalcEnableCheckboxCountVal; $i++) {
                                $disabled = '';
                                echo '<th>' . $i . '</th>';
                                $checked_status = '';
                                if($lots['es'.$i] == 1){
                                    $checked_status = 'checked = 1';
                                }
                                // if(in_array($selectedSites,$imec_id)){                                    
                                //     if($i == 1 || $i == 25){
                                //         $disabled = 'disabled';
                                //         $checked_status = '';
                                //     }
                                // }
//                                foreach ($order_details as $details) {
//                                    //pr($details);
//                                    if ($lots['id'] == $details['order_lot_details_id']) {
//
//                                        if ($details['s' . $i] == 1) {
//                                            $checked_status = 'checked = 1';
//                                        }
//                                    }
//                                }
                                $enableDisableRow .= '<th><label class="custom-check"><input class="slotEnableDisable '.$lotClass.'" '.$disabled.' name="enabledslots' . $i . '[' . $lot . ']" type="checkbox" id="slotEnableDisable_' . $i . '" ' . $checked_status . '/><span></span></label></th>';
                            }
                            //if ($user['user_role_id'] != 3) {
                            $enableDisableRow .= '<th></th>';
                            echo '<th class="th_imec">' . $this->Custom->getLangSettings('TOOL_FIELD_LT_COUNT', $langarray) . '</th>';
                           
                            echo '<th class="th_not_imec">' . $this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST', $langarray) . '</th>';

                            echo '<th class="th_imec">' . $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_EUV_TIME', $langarray) . '</th>';
                            echo '<th class="th_not_imec">' . $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID', $langarray) . '</th>';

                            echo '<th>' . $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME', $langarray) . '</th>';
                            echo '<th class="th_not_imec">' . $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) . '</th>';
                            echo '<th class="th_imec">' . $this->Custom->getLangSettings('TOOL_FIELD_COST_OPERATION',$langarray) . '</th>';
                            echo '<th>'.$this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray).'</th>';
                            // }
                            ?>
                            <th><?= $this->Custom->getLangSettings('RECIPE_STEP', $langarray) ?>
                            <?= $this->Custom->getLangSettings('RECIPE_STEP', $textlangarray) ?></th>
                        </tr>

                        <tr class="uncheckAll"><th></th><th class="enable_disable"><?= $this->Custom->getLangSettings('ORDER_ENABLE_DISABLE_TEXT', $langarray) ?></th><?= $enableDisableRow; ?><th></th><th></th><th></th><th></th><th><div class="allactions"><a href="javascript:void(0)"><i class="fa fa-check checkUncheckWaferRow <?php echo $lotClass; ?>" aria-hidden="true" title="Enable Disable All"></i></a></div></th></tr>

                        <tr>
                            <th></th>
                            <th><?= $this->Custom->getLangSettings('ORDER_WAFER_ID_TEXT', $langarray) ?></th>
                            <?php
                            foreach ($wafer_details as $wafers) {
                                if ($lots['id'] == $wafers['order_lot_details_id']) {
                                    for ($i = 1; $i <= $costCalcEnableCheckboxCountVal; $i++) {
                                        echo '<td><input type="text" value="' . $wafers['w' . $i] . '" class="waferInputBox ' .$lotClass.'" '.$readonlyLot.' name="wafer' . $i . '[]" size="1"/></td>';
                                    }
                                }
                            }
                            //if ($user['user_role_id'] != 3) {
                            echo '<th></th><th></th><th></th>';
                            //}
                            ?>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="sortable">

                        <?php
                        if (count($order_details) > 0) {
                            $recipe_number = 1;
                            foreach ($order_details as $orders) {
                                // echo "<pre>"; print_r($orders); exit; 
                                $toolCost = isset($newOrder) ? $orders['Recipes']['Tools']['cost'] : $orders['tool_cost'];
                                if ($orders['order_lot_details_id'] == $lots['id']) {
                                    
                                      
                                    
                                    $recipe_type = '';
                                    $flag = '';
                                    
                                    if ($orders['Recipes']['recipe_type'] == 0) {
                                        $recipeType = "FeolRecipe";
                                    } elseif ($orders['Recipes']['recipe_type'] == 1) {
                                        $recipeType = "BeolRecipe";
                                    } elseif ($orders['Recipes']['recipe_type'] == 2) {
                                        $recipeType = "BothRecipe";
                                    }
                                        
                                    if(isset($orders['Recipes']['recipe_type']) && $orders['Recipes']['recipe_type'] != ''){
                                        if ($orders['Recipes']['recipe_type'] == 0) {
                                            $recipe_type = "Feol Recipe";
                                            $flag = "F";
                                        } elseif ($orders['Recipes']['recipe_type'] == 1) {
                                            $recipe_type = "Beol Recipe";
                                            $flag = "B";
                                        } elseif ($orders['Recipes']['recipe_type'] == 2) {
                                            $recipe_type = "Feol & Beol Recipe";
                                            $flag = "F/B";
                                        }
                                    }
                                    
                                    


                                    $recipe_type_html = '';
                                    if($recipe_type != '' && $flag != ''){
                                        $recipe_type_html .= '<div class="recipe-help-tip"><span>'.$flag.'</span><p>'.$recipe_type.'</p></div>';
                                    }
                                    $dependentRecipeNames = $objOrdersController->getOrdersDependentRecipeNames($orders['id']);
                                    //echo "<pre>"; print_r($dependentRecipeNames); die();

                                    $dependentBeforeString = '';
                                    $dependentAfterString = '';
                                    if (isset($dependentRecipeNames[0]) && !empty($dependentRecipeNames[0])) {
                                        $dependentBeforeString = '<ul>';
                                        foreach ($dependentRecipeNames[0] as $dependentBefore) {
                                            $dependentBeforeString .= '<li>' . $dependentBefore . '</li>';
                                        }
                                        $dependentBeforeString .= '</ul>';
                                        $dependentBeforeString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="' . $dependentBeforeString . '">
                                Dependent Before
                            </a>';
                                    }

                                    if (isset($dependentRecipeNames[1]) && !empty($dependentRecipeNames[1])) {
                                        $dependentAfterString = '<ul>';
                                        foreach ($dependentRecipeNames[1] as $dependentAfter) {
                                            $dependentAfterString .= '<li>' . $dependentAfter . '</li>';
                                        }
                                        $dependentAfterString .= '</ul>';
                                        $dependentAfterString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="' . $dependentAfterString . '">
                                Dependent After
                            </a>';
                                    }
                                    $orderNote = '';
                                    $suggest_flag = '';
                                    
                                    if ($orders['note']) {
                                        if (isset($orders['Recipes']['status']) && $orders['Recipes']['status'] == 3 && empty($orders['Recipes']['recipe_name'])) {
                                            $suggest_flag = 'suggestedRecipe';
                                        }
                                        $orderNoteString = '<ul><li>' . $orders['note'] . '</li></ul>';
                                        $orderNote = '<a data-html="true" type="button" class="recipeNoteClass '.$suggest_flag.'" data-toggle="popover" data-placement="auto top" data-content="' . $orderNoteString . '">
                                Check Note
                            </a>';
                                    }
                                    $suggest_flag = '';
                                    if (isset($orders['Recipes']['status']) && $orders['Recipes']['status'] == 3) {
                                        $readonly = 'readonly';
                                        $suggest_recipe_line = "*Price does not include unconfirmed recipe requests";
                                        $recipe_name = $orders['Recipes']['recipe_name'];
                                        $suggest_flag = 'suggestedRecipe';
                                        $routeId = $toolName = '';
                        
                                        if(!$orders['Recipes']['recipe_name']){
                                            //$recipe_name = $this->Html->link(__($orders['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orders['Recipes']['id'],$order_details[0]['order_id']], array('class' => 'suggestedRecipe'));
                                            if(in_array($userRole, Configure::read('recipes_access'))){
                                                $recipe_name  = '<span class="suggestedRecipe '.$lotClass.'" order_id='.$order_details[0]['order_id'].' recipe_id='.$orders['Recipes']['id'].' method="suggest-note-ajax">'.$orders['note'].'</span>';
                                            }else{
                                                $recipe_name  = '<span class="suggestedRecipe">'.$orders['note'].'</span>';
                                            }
                                        }else{
                                            //$recipe_name = $this->Html->link(__($orders['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orders['Recipes']['id'],$order_details[0]['order_id']], array('class' => 'suggestedRecipe'));
                                            if(in_array($userRole, Configure::read('recipes_access'))){
                                                $recipe_name  = '<span class="suggestedRecipe" order_id='.$order_details[0]['order_id'].' recipe_id='.$orders['Recipes']['id'].' method="suggest-ajax">'.$orders['Recipes']['recipe_name'].'</span>';
                                            }else{
                                                $recipe_name  = '<span class="suggestedRecipe">'.$orders['Recipes']['recipe_name'].'</span>';
                                            }
                                        }
                                        //$recipe_name = $this->Html->link(__($orders['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orders['Recipes']['id'], $order_details[0]['order_id']], array('class' => 'suggestedRecipe'));
                                    } else {
                                        $readonly = '';
                                        $dataSite =  empty($orders['order_site_id']) ? " " : "data-site = " .$orders['order_site_id']; 
                                        $recipe_name = $orders['Recipes']['recipe_name'];
                                        $routeId = $toolName = '';
                                        if(isset($orders['Recipes']['recipeid']))
                                        {
                                            $routeId = $orders['Recipes']['recipeid'];
                                            $toolName = isset($orders['Recipes']['Tools']['hex_id']) ? $orders['Recipes']['Tools']['hex_id'] : "";
                                        }
                                        $recipe_name = htmlentities($orders['Recipes']['recipe_name'], null, 'utf-8');
                                        $recipe_name = str_replace("&nbsp;", "", $recipe_name);
                                    }
                                    $recipeNameHtml = '<div class="showDependentClass">' . $dependentBeforeString . $recipe_name . $dependentAfterString . '</div>';
                                    $dataSite =  empty($orders['order_site_id']) ? " " : "data-site = " .$orders['order_site_id']; 
                                    ?>

                                    <?php
                                        $recipe_child_number = explode(',',$orders['recipe_child_number']);
                                        $color = '';
                                        $colorss = $colorhtml ='';
                                        
                                        if ($recipe_child_number > 3) {
                                            foreach ($recipe_child_number as $key => $value) {
                                                if (is_numeric($value)) {
                                                    $numchild .= $value . ',';
                                                    $colorss = "background-color:" . $recipe_colours[$value];
                                                    $colorhtml .= '<span class="parentcolor"  style="' . $colorss . '"></span>';
                                                }
                                            }
                                        } else {
                                            if (isset($orders['recipe_child_number'][0])) {
                                                if (is_numeric($orders['recipe_child_number'][0])) {
                                                    $numchild = $orders['recipe_child_number'][0];
                                                    $color = "background-color:" . $recipe_colours[$numchild];
                                                }
                                            }
                                        }



                                        if(!empty($recipe_child_number)){
                                            foreach ($recipe_child_number as $key => $value) {
                                                
                                            }       
                                        }
                                        if(!empty($orders['recipe_child_number'])){
                                            $color = "background-color:" . $recipe_colours[$orders['recipe_child_number']];
                                        }
                                        
                                    ?>
                                    <tr style="<?php echo $color; ?>"   class="<?php echo $readonly;?>" <?php echo $dataSite;?> >
                                        <td class=" <?php echo $lotClass;?> addRecipes"><?php
                                        if($lot == 1) {
                                            echo "<span class='drag-icon'></span>";
                                        } ?>
                                        <i class="fa fa-search addRecipe <?php echo $lotClass;?>" aria-hidden="true" title="Select Recipe" ></i> 
                                        <?php if(empty($orders['order_site_id'])){ ?>
                                        <?php //if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) { ?>
                                        <?php if($lot == 1) { ?>
                                        <img src="<?= $site_url.'icon-dolor.png';?>" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">
                                        <?php } ?>
                                        <?php //} ?>
                                        <!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i><span id="textbox" class="boxtext" title="Add Recipe Suggestion"><?= $this->Custom->getLangSettings('ORDER_CREATE_ADD_RECIPE', $langarray) ?></span--><input type="hidden" name="site<?= $lot; ?>[]" class="site-input-box" value="<?php echo 'site'.$orders['Recipes']['site_id'];?>"/><input type="hidden" data="<?= $recipeType; ?>" name="recipe<?= $lot; ?>[]" class="recipe-input-box" value="<?php echo $orders['recipe_id']; ?>"/>
                                        <?php }else{ ?>
                                        <input type="hidden" name="recipe<?= $lot; ?>[]" class="recipe-input-box transport_sites" value="transport_site_<?php echo $orders['order_site_id']; ?>"/>
                                        <?php } ?>
                                        <input type="hidden" name="recipe_child_number<?= $lot; ?>[]" class="recipe_child_number" value="<?php echo $orders['recipe_child_number']; ?>"/>
                                        </td>
                                        <td><?= empty($orders['order_site_id']) ? $recipe_type_html : "Transport to " .$sites[$orders['order_site_id']]; ?><?php echo (!empty($orders['Recipes']['id'])) ? $recipeNameHtml : "";  ?><?php echo $colorhtml; ?><input type="hidden" name="note<?= $lot; ?>[]" autocomplete="off" class="note-input-box" value="<?php echo $orders['note']; ?>"/><div class="SuggestNote"></div></td>
                                        <?php
                                        $totalcheckedrow = 0;
                                        for ($i = 1; $i <= $costCalcEnableCheckboxCountVal; $i++) {
                                            $disable_status = 'disabled="disabled"';
                                            foreach ($order_details as $details) {

                                                if ($lots['id'] == $details['order_lot_details_id']) {

                                                    if ($details['s' . $i] == 1 && $lots['es'.$i] == 1) {
                                                        $disable_status = '';
                                                    }else if($details['s' . $i] != 1 && $lots['es'.$i] == 1){
                                                        $disable_status = '';
                                                    }
                                                }
                                            }
                                            $checked = ($orders['s' . $i] == 1) ? "checked" : "";
                                            if($checked == "checked")
                                            {
                                                $totalcheckedrow++;
                                            }
                                            $classSiteCheckbox = "";
                                            $styleHide = "";
                                            if(!empty($orders['order_site_id'])) {
                                                $disable_status = 'disabled="disabled"';
                                                $checked ="";
                                                $classSiteCheckbox = "siteCheckbox";
                                                $styleHide = "display:none";
                                            }
                                            // if(in_array($selectedSites,$imec_id)){
                                            //     if($i == 1 || $i == 25){
                                            //         $disable_status = 'disabled';
                                            //         $checked = '';
                                            //     }
                                            // }
                                            echo '<td><label class="custom-check"><input class="slotCheckbox '.' '.$lotClass.' '.$classSiteCheckbox.'" ' . $checked . ' type="checkbox" ' . $disable_status . ' name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                                        }
                                        
                                        // if($order->wafer_count >= $discountWaferCount && array_key_exists($orders['Recipes']['site_id'], $wafer_count_discount_case)){
                                        //     $perlotcost =  $wafer_count_discount_case[$orders['Recipes']['site_id']] * $orders['tool_cost'];
                                        // }else{
                                        //     $perlotcost =  $totalcheckedrow * $orders['tool_cost'];
                                        // };
                                        /** commented as all tia recipes will get discount */
                                        //if($totalcheckedrow >= $discountWaferCount && in_array($order->site_id, $discount_included_site_id) && array_key_exists($orders['Recipes']['site_id'], $wafer_count_discount_case)){
                                        if($totalcheckedrow >= $discountWaferCount && array_key_exists($orders['Recipes']['site_id'], $wafer_count_discount_case)){
                                           $perlotcost =  (25 * $toolCost) * $discount_site_value[$orders['Recipes']['site_id']] / 100;
                                        }else{
                                           $perlotcost =  $totalcheckedrow * $toolCost;
                                           //echo  $perlotcost ; // exit;
                                        };
                                        $totalprice +=  $totalcheckedrow * $toolCost;
                                        
                                        //if ($user['user_role_id'] != 3) {

                                        if (isset($orders['Recipes']['tool']) && isset($orders['Recipes']['tool']['tool_name'])) {
                                            $tool_namee =  $orders['Recipes']['tool']['tool_name'];
                                            $tool_id =  $orders['Recipes']['tool']['id'];
                                        } else if (isset($orders['Recipes']['Tools']) && isset($orders['Recipes']['Tools']['tool_name'])) {
                                            $tool_namee =   $orders['Recipes']['Tools']['tool_name'];
                                            $tool_id =  $orders['Recipes']['Tools']['id'];
                                        } else {
                                            $tool_namee = '';
                                            $tool_id = '';
                                        }

                                        if(in_array(trim($recipe_name),$imec_lotCount_recipe)){
                                            $toolCost = "1";
                                        } 

                                        echo '<td><input style="'.$styleHide.'" type="text" class="tool-cost '.$lotClass.'" '.$readonlyLot.' name="tool_cost' . $lot . '[]" value="' . $toolCost . '" size="1"/ '.$readonly.'></td>';
                                        $euv_time_open_nr = range($euv_time_open_nr_from, $euv_time_open_nr_to);
                                        $tem_operation_range = range($tem_operation_range_from, $tem_operation_range_to);
                                        echo '<input type="hidden" name="operation_number' . $lot . '[]" class="recipe-input-box" value="'.$orders['opennr'].'"/>';
                                        if (($orders['Recipes']['site_id'] == 3) && in_array($orders['opennr'],$euv_time_open_nr)) {
                                            if(empty($orders['process_duration_wafer'])){
                                                $orders['process_duration_wafer'] = $process_duration_wafer; 
                                            }
                                            echo '<td class="tool_hex_id"><input type="hidden" class="rec_site_id" value="'.$orders['site_id'].'"><input type="number" id="rec_' . $orders['id'] . '" class="tool_euv_time" name="imec_euv_time' . $lot . '[]" value=' . $orders['imec_euv_time'] . ' ><input type="hidden" class="imec_tem_val" openNr = '.$orders['opennr'].' name="imec_tem' . $lot . '[]" value="0"><input type="hidden" class="process_duration_wafer"  name="process_duration_wafer'.$lot.'[]" value="'.$orders['process_duration_wafer'].'" > </td>';
                                        }elseif (in_array($orders['opennr'],$tem_operation_range)) {
                                            echo  '<td class="tool_hex_id">';
                                            echo  '<input type="hidden" class="rec_site_id" value="' . $orders['Recipes']['site_id'] . '"><input type="number" class="imec_tem_val" openNr = '.$orders['opennr'].' name="imec_tem' . $lot . '[]" id="rec_' . $orders['id'] . '" value="'.$orders['imec_tem'].'"><input type="hidden" class="tool_euv_time getreset" name="imec_euv_time' . $order_detail_add . '[]" value="">';
                                            echo '<input type="hidden" name="process_duration_wafer' . $lot . '[]" value=""></td>';
                                        
                                        }  else {
                                            if (isset($orders['Recipes']['tool']) && isset($orders['Recipes']['tool']['hex_id'])) {
                                                echo '<td class="tool_hex_id">' . $orders['Recipes']['tool']['hex_id'] . '</td>';
                                            } else if (isset($orders['Recipes']['Tools']) && isset($orders['Recipes']['Tools']['hex_id'])) {
                                                echo '<td class="tool_hex_id">' . $orders['Recipes']['Tools']['hex_id'] . '</td>';
                                                echo '<input type="hidden" class="rec_site_id" value="'.$orders['site_id'].'"><input type="hidden" class="imec_tem_val" name="imec_tem' . $lot . '[]" value="0"><input type="hidden" name="imec_euv_time' . $lot . '[]" value="">';
                                                echo '<input type="hidden" name="process_duration_wafer' . $lot . '[]" value="">';

                                            } else {
                                                echo '<td class="tool_hex_id"></td>';
                                                echo '<input type="hidden" class="rec_site_id" value="'.$orders['site_id'].'"><input type="hidden" class="imec_tem_val" name="imec_tem' . $lot . '[]" value="0"><input type="hidden" name="imec_euv_time' . $lot . '[]" value="">';
                                                echo '<input type="hidden" name="process_duration_wafer' . $lot . '[]" value="">';

                                            }
                                        }


                                        //if (!in_array($orders['Recipes']['site_id'], $japan_id)){
                                        //   if(isset($orders['Recipes']['tool']) && isset($orders['Recipes']['tool']['hex_id'])){
                                        //     echo '<td class="tool_hex_id">'.$orders['Recipes']['tool']['hex_id'].'</td>';
                                        //     } else if(isset($orders['Recipes']['Tools']) && isset($orders['Recipes']['Tools']['hex_id'])){
                                        //         echo '<td class="tool_hex_id">'.$orders['Recipes']['Tools']['hex_id'].'</td>';
                                        //     } else{
                                        //         echo '<td class="tool_hex_id"></td>';
                                        //     }
                                        // }


                                        //if (!in_array($orders['Recipes']['site_id'], $japan_id)){
                                        //   if(isset($orders['Recipes']['tool']) && isset($orders['Recipes']['tool']['hex_id'])){
                                        //     echo '<td class="tool_hex_id">'.$orders['Recipes']['tool']['hex_id'].'</td>';
                                        //     } else if(isset($orders['Recipes']['Tools']) && isset($orders['Recipes']['Tools']['hex_id'])){
                                        //         echo '<td class="tool_hex_id">'.$orders['Recipes']['Tools']['hex_id'].'</td>';
                                        //     } else{
                                        //         echo '<td class="tool_hex_id"></td>';
                                        //     }  
//                                        }else{
//                                            echo '<td class="tool_hex_id"></td>';
//                                        }
                                                echo '<td class="tool_name" data-id="'.$tool_id.'">'.$tool_namee.'</td>';
                                        //echo '<td class="tool_name"></td>'; 
                                        if(!empty($orders['order_site_id'])) { $perlotcost = ""; }                                       
                                        echo '<td id="tool-cost-total" class="tool-cost-total">'.$perlotcost.'</td>';
                                        echo '<td class="logicalRecipe">'.$routeId.'</td>';
                                        //}
                                        ?>
                                        <td class="actions">
                                            <div class=" <?php echo $lotClass;?> allactions">
                                            <?php //if(isset($page) && ($page == 'reorder')){ ?>
                                            <a href="javascript:void(0)"><i style="<?php echo $styleHide ?>" class="fa fa-check checkUncheckRow <?php echo $lotClass;?>" aria-hidden="true" title="Check Uncheck All"></i></a>&nbsp;
                                            <?php //} ?>
                                            <a href="javascript:void(0)"><i class="fa fa-plus  <?php echo $lotClass;?> addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp;
                                            <a href="javascript:void(0)"><i style="<?php echo $styleHide ?>" class="fa fa-copy copyLotRow <?php echo $lotClass;?>" aria-hidden="true" title="Copy"></i></a>&nbsp;
                                            <a href="javascript:void(0)"><i class="fa fa-remove removeLotRow <?php echo $lotClass;?>" aria-hidden="true" title="Remove"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                    $recipe_number++;
                                }
                            }
                        } else {
                            $recipe_number = 1;
                            ?>
                            <tr>
                                <td class="addRecipes"><span class='drag-icon'></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i> 
                                <?php //if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) { ?>
                                <img src="<?= $site_url.'icon-dolor.png';?>" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">
                                <?php //} ?>
                                <!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i><!--span id="textbox" class="boxtext" title="Add Recipe Suggestion"><?= $this->Custom->getLangSettings('ORDER_CREATE_ADD_RECIPE', $langarray) ?></span--><input type="hidden" name="recipe<?= $lot; ?>[]" class="recipe-input-box" value=""/><?php //echo "Add Recipe"; ?><input type="hidden" name="note<?= $lot; ?>[]" autocomplete="off" class="note-input-box" value=""/><div class="SuggestNote"></div></td>
                                <td><span class="emptyrecipe">-------</span><div class="showDependentClass"></div><div class="SuggestNote"></div><input type="hidden" name="note<?= $lot; ?>[]" autocomplete="off" class="form-control note-input-box" value="0"/></td>
                                <?php
                                //$checked_status = 'disabled="disabled"';
                                for ($i = 1; $i <= $costCalcEnableCheckboxCountVal; $i++) {
                                    $disable_status = '';
                                    if(!empty($order_details)){
                                        foreach ($order_details as $details) {
                                            if ($lots['id'] == $details['order_lot_details_id']) {
                                                if ($details['s' . $i] == 1 && $lots['es'.$i] == 1) {
                                                    $checked_status = 'checked = 1';
                                                }else{
                                                    $checked_status = 'disabled="disabled"';
                                                }
                                            }
                                        }
                                    }else{
                                        //echo "hureeeee";
                                        if ($lots['es'.$i] == 1) {
                                            $checked_status = 'checked = 1';
                                        }else{
                                            $checked_status = '';
                                        }
                                    }
                                    // if(in_array($selectedSites,$imec_id)){
                                    //     if($i == 1 || $i == 25){
                                    //         $disable_status = 'disabled';
                                    //         $checked_status = '';
                                    //     }
                                    // }
                                    echo '<td><label class="custom-check"><input class="slotCheckbox '. $lotClass.'" '.$disable_status.' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number .']" '.$checked_status .'/><span></span></label></td>';
                                }
                                echo '<td><input type="text" class="tool-cost '.$lotClass.'" name="tool_cost' . $lot . '[]" readonly value="" size="1"/></td>'
                                ?>
                                <td class="tool_hex_id"></td>
                                <td class="tool_name"></td>
                                <td id="tool-cost-total" class="tool-cost-total"></td>
                                <td class="logicalRecipe"></td>
                                <td class="actions">
                                    <div class="allactions">
                                    <?php //if(isset($page) && ($page == 'reorder')){ ?>
                                            <a href="javascript:void(0)"><i class="fa fa-check checkUncheckRow" aria-hidden="true" title="Check Uncheck All"></i></a>&nbsp;
                                            <?php //} ?>
                                    <a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp;
                                    <a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp;
                                    <a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                            $recipe_number++;
                        }
                        ?>
                    </tbody>
                </table>

                
            </div>
        </div>
            <?php
            $lot++;
        }
        $waferCost = 0;
        //pr($order);
        if ($order->wafer_type) {
            $waferCost = $order->wafer_count * $order->WaferTypes->cost;
            //$waferCost = $order->wafer_count * $order->wafer_cost;
        }
        

        echo "<input type='hidden' id='selected_wafer_cost' value='" . $waferCost . "'>";
        if(isset($layout) && $layout == "cost_calculator") {
            echo $this->element('tool_cost_html');
            echo "<input type='hidden' id='selected_wafer_cost_calc' value='" . $waferCost . "'>";
        }
        
        ?>