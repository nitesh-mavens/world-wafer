<?php
use Cake\Core\Configure;
$wafer_count_discount_case = Configure::read('wafer_count_discount_case');
$discount_included_site_id = Configure::read('discount_included_site_id');
$discountWaferCount = Configure::read('discount_wafer_count');
$discount_site_value = Configure::read('discount_site_value');
$costCalcEnableCheckboxCount = Configure::read('costCalcEnableCheckboxCount');
$user = $this->request->session()->read('Auth.User');
$user_main_role_id = $this->request->session()->read('user_main_role_id');

$total_count = count($lot_count);
$lot = 1;
$totalprice =  $perlotcost = 0;
$suggest_recipe_line = '';
$objOrdersController = new \App\Controller\Admin\OrdersController;
if(isset($layout) && $layout == "cost_calculator") {
    $html_type = $costCalculator->html_type;
}
//print_r($order_details); exit;
if(isset($html_type) && $html_type == 1) { ?>
<input type="hidden" id="user_role_id" value=<?php echo $$user_main_role_id;?>>
<div id = "cost_add_lot_div" style="display:none;">
<?php echo $this->element('add_lot_html'); ?> 
</div>
<?php }
else {
//print_r($order_details); exit;
foreach ($lot_count as $lots) {

    // echo $lots['id'];
    ?>
    <div class="lotTableContainer costCalcRecipeHtmlEdit" id ="costCalcRecipeHtmlEdit">
        <div class="tableActionBar text-right"><div class="lotLabelDiv">
                <!--div class="lotNumberContainer assign-left"><span class="label label-pending assignlot"><i class="fa fa-check"></i><?php
                // if ($lots['assigned_lotid'] != "") {
                //     echo $lots['assigned_lotid'];
                // } else {
                //     echo "Assign Lot Id";
                // }
                ?></span><span class="assign-input-box" style="display:none;"><input class="form-control assigninglot" data-attr="<?= $lots['id'] ?>" value="<?php
                // if ($lots['assigned_lotid'] != "") {
                //     echo $lots['assigned_lotid'];
                // }
                ?>" placeholder="Assign Lotid" type="text"></span></div-->
                <div class="lotNumberContainer"><?= $this->Custom->getLangSettings('ORDER_LOT_TEXT', $langarray) ?>  <span class="lotNumber"><?= $lot; ?></span></div></div><div class="tableAction">
                <?php
                $user = $this->request->session()->read('Auth.User');
                if(!isset($layout)) {
                 if ($user_main_role_id != 3 && $lot == 1) {
                    ?>
                    <!-- <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#split<?= $lot; ?>" ><?= $this->Custom->getLangSettings('ORDER_VIEW_SPLITS_TEXT', $langarray) ?></button>&nbsp; -->
                    <!--<button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#splitLot<?= $lot; ?>" >View Split Lot Wise</button>&nbsp;-->
                <?php } ?>
                    <button type="button" class="btn btn-info btn-xs uploadcsv" >Upload Flow</button>&nbsp;
                <?php } 
                else { ?>
                    <input type="hidden" class="uploadcsv" >
                    <!-- <button type="button" class="btn btn-info btn-xs exportrecipes" rel = <?php echo "g-".$lot; ?> >Export Recipes</button> -->
                    &nbsp;
               <?php } ?>
                <!-- <button type="button" class="btn btn-info btn-xs copyLotbtn" ><?= $this->Custom->getLangSettings('ORDER_COPY_LOT_TEXT', $langarray) ?></button> -->
                &nbsp;
                <?php
                if ($lot > 1):
                    echo '<button type="button" class="btn btn-info btn-xs removeLotbtn" >' . $this->Custom->getLangSettings("ORDER_REMOVE_LOT_TEXT", $langarray) . '</button>';
                else:
                    //echo '<button type="button" class="btn btn-info btn-xs addLotbtn" page="edit" >' . $this->Custom->getLangSettings("ORDER_ADD_LOT_TEXT", $langarray) . '</button></div></div>';
                endif;
                echo '</div></div>';
                ?>
                <div class = "sa_scroll_table">
                <table class="table table-striped table-bordered table-hover dataTables-example lotTable" id= <?php echo "g-".$lot; ?> >
                    <thead>
                        <tr>
                            <th><?= $this->Custom->getLangSettings('RECIPE_ACTIONS', $langarray) ?> </th>
                            <th><?= $this->Custom->getLangSettings('ORDER_RECIPE_SLOT_TEXT', $langarray) ?> </th>
                            <?php
                            $enableDisableRow = '';
                            //pr($lots);
                            $costCalcEnableCheckboxCountVal = (isset($layout) && $layout == "cost_calculator") ? $costCalcEnableCheckboxCount : 25;
                            for ($i = 1; $i <= $costCalcEnableCheckboxCountVal; $i++) {
                                echo '<th>' . $i . '</th>';
                                $checked_status = '';
                                if($lots['es'.$i] == 1){
                                    $checked_status = 'checked = 1';
                                }
//                                foreach ($order_details as $details) {
//                                    //pr($details);
//                                    if ($lots['id'] == $details['cost_calculator_lot_details_id']) {
//
//                                        if ($details['s' . $i] == 1) {
//                                            $checked_status = 'checked = 1';
//                                        }
//                                    }
//                                }
                                $enableDisableRow .= '<th><label class="custom-check"><input class="slotEnableDisable" name="enabledslots' . $i . '[' . $lot . ']" type="checkbox" id="slotEnableDisable_' . $i . '" ' . $checked_status . '/><span></span></label></th>';
                            }
                            //if ($user['user_role_id'] != 3) {
                            $enableDisableRow .= '<th></th>';
                            echo '<th>' . $this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST', $langarray) . '</th>';
                            echo '<th>' . $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID', $langarray) . '</th>';
                            echo '<th>' . $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME', $langarray) . '</th>';
                            echo '<th>' . $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) . '</th>';
                            echo '<th>'.$this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray).'</th>';
                            // }
                            ?>
                            <?php //if(!isset($layout)) { ?>
                            <th><?= $this->Custom->getLangSettings('RECIPE_STEP', $langarray) ?>
                            <?= $this->Custom->getLangSettings('RECIPE_STEP', $textlangarray) ?></th>
                            <?php //} ?>
                        </tr>

                        <tr class="uncheckAll"><th></th><th><?= $this->Custom->getLangSettings('ORDER_ENABLE_DISABLE_TEXT', $langarray) ?></th><?= $enableDisableRow; ?><th></th><th></th><th></th><th></th>
                        <?php //if(!isset($layout)) { ?>
                        <th><div class="allactions"><a href="javascript:void(0)"><i class="fa fa-check checkUncheckWaferRow" aria-hidden="true" title="Enable Disable All"></i></a></div></th>
                        <?php //} ?>
                        </tr>

                        <tr>
                            <th></th>
                            <th><?= $this->Custom->getLangSettings('ORDER_WAFER_ID_TEXT', $langarray) ?></th>
                            <?php
                            // foreach ($wafer_details as $wafers) {
                            //     if ($lots['id'] == $wafers['cost_calculator_lot_details_id']) {
                            //         for ($i = 1; $i <= 25; $i++) {
                            //             echo '<td><input type="text" value="' . $wafers['w' . $i] . '" class="waferInputBox" name="wafer' . $i . '[]" size="1"/></td>';
                            //         }
                            //     }
                            // }
                            //if ($user['user_role_id'] != 3) {
                            echo '<th></th><th></th><th></th>';
                            //}
                            ?>
                            <th></th>
                            <?php //if(!isset($layout)) { ?>        
                            <th></th>
                            <th></th>
                            <?php //} ?>
                        </tr>
                    </thead>
                    <tbody class="sortable">

                        <?php
                     //   echo "<pre>"; print_r($order_details); exit;
                        if (count($order_details) > 0) {
                            $recipe_number = 1;
                            foreach ($order_details as $orders) {
                                
                                if ($orders['cost_calculator_lot_details_id'] == $lots['id']) {
                                    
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
                                      // echo "<pre>"; print_r($order_details); exit;
                                        if(!$orders['Recipes']['recipe_name']){
                                            //$recipe_name = $this->Html->link(__($orders['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orders['Recipes']['id'],$order_details[0]['order_id']], array('class' => 'suggestedRecipe'));
                                             if(in_array($userRole, Configure::read('recipes_access'))){
                                                 $recipe_name  = '<span class="suggestedRecipe" order_id='.$order_details[0]['cost_calculator_id'].' recipe_id='.$orders['Recipes']['id'].' method="suggest-note-ajax">'.$orders['note'].'</span>';
                                            }else{
                                                $recipe_name  = '<span class="suggestedRecipe">'.$orders['note'].'</span>';
                                            }
                                        }else{
                                            //$recipe_name = $this->Html->link(__($orders['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orders['Recipes']['id'],$order_details[0]['order_id']], array('class' => 'suggestedRecipe'));
                                            if(in_array($userRole, Configure::read('recipes_access'))){
                                                $recipe_name  = '<span class="suggestedRecipe" order_id='.$order_details[0]['cost_calculator_id'].' recipe_id='.$orders['Recipes']['id'].' method="suggest-ajax">'.$orders['Recipes']['recipe_name'].'</span>';
                                            }else{
                                                $recipe_name  = '<span class="suggestedRecipe">'.$orders['Recipes']['recipe_name'].'</span>';
                                            }
                                        }
                                        //$recipe_name = $this->Html->link(__($orders['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orders['Recipes']['id'], $order_details[0]['order_id']], array('class' => 'suggestedRecipe'));
                                    } else {
                               if (isset($orders['Recipes']['status']) && $orders['Recipes']['status'] == 2) { 
                                 $readonly = 'readonly';
                                 $title='Deleted Recipe';
                                 
                                  $checkrecipe = $this->Custom->checkRecipe($orders['Recipes']['id'], $orders['Recipes']['recipeid']);
                                 if($checkrecipe){
                                        $title='';
                                        $readonly = '';
                                 }
                               }else{
                                        $title='';
                                        $readonly = '';
                               }
                                        $dataSite =  empty($orders['order_site_id']) ? " " : "data-site = " .$orders['site']['id']; 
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
                                    $recipeNameHtml = '<div title="'. $title .'" class="showDependentClass">' . $dependentBeforeString . $recipe_name . $dependentAfterString . '</div>';
                                    ?>
                                    <?php  $dataSite =  empty($orders['order_site_id']) ? " " : "data-site = " .$orders['site']['id']; ?>
                                    <tr class="<?php echo $readonly;?>" <?php echo $dataSite;?> >
                                        <td class="addRecipes"><span class='drag-icon'></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Select Recipe" ></i> 
                                        <?php if(empty($orders['order_site_id'])){ ?>
                                        <?php //if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) { ?>
                                        <img src="<?= $site_url.'icon-dolor.png';?>" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">
                                        <?php //} ?>
                                        <!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i><span id="textbox" class="boxtext" title="Add Recipe Suggestion"><?= $this->Custom->getLangSettings('ORDER_CREATE_ADD_RECIPE', $langarray) ?></span--><input type="hidden" name="site<?= $lot; ?>[]" class="site-input-box" value="<?php echo 'site'.$orders['Recipes']['site_id'];?>"/><input type="hidden" data="<?= $recipeType; ?>" name="recipe<?= $lot; ?>[]" class="recipe-input-box" value="<?php echo $orders['recipe_id']; ?>"/>
                                        <?php }else{ ?>
                                        <input type="hidden" name="recipe<?= $lot; ?>[]" class="recipe-input-box transport_sites" value="transport_site_<?php echo $orders['order_site_id']; ?>"/>
                                        <?php } ?>
                                        </td>
                                        <td><?=  $recipe_type_html ?><?php echo (!empty($orders['Recipes']['id'])) ? $recipeNameHtml : ""; ?><input type="hidden" name="note<?= $lot; ?>[]" autocomplete="off" class="note-input-box" value="<?php  echo $orders['note']; ?>"/><div class="SuggestNote"></div></td>
                                        <?php
                                        $totalcheckedrow = 0;
                                        $costCalcEnableCheckboxCountVal = (isset($layout) && $layout == "cost_calculator") ? $costCalcEnableCheckboxCount : 25;
                                        for ($i = 1; $i <= $costCalcEnableCheckboxCountVal; $i++) {
                                            $disable_status = 'disabled="disabled"';
                                            foreach ($order_details as $details) {

                                                if ($lots['id'] == $details['cost_calculator_lot_details_id']) {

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
                                            echo '<td><label class="custom-check"><input class="slotCheckbox '.$classSiteCheckbox.'" ' . $checked . ' type="checkbox" ' . $disable_status . ' name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                                        }
                                        
                                        // if($order->wafer_count >= $discountWaferCount && array_key_exists($orders['Recipes']['site_id'], $wafer_count_discount_case)){
                                        //     $perlotcost =  $wafer_count_discount_case[$orders['Recipes']['site_id']] * $orders['tool_cost'];
                                        // }else{
                                        //     $perlotcost =  $totalcheckedrow * $orders['tool_cost'];
                                        // };
                                        /** commented as all tia recipes will get discount */
                                        //if($totalcheckedrow >= $discountWaferCount && in_array($costCalculator->site_id, $discount_included_site_id) && array_key_exists($orders['Recipes']['site_id'], $wafer_count_discount_case)){
                                        if($totalcheckedrow >= $discountWaferCount && array_key_exists($orders['Recipes']['site_id'], $wafer_count_discount_case)){
                                           $perlotcost =  (25 * $orders['tool_cost']) * $discount_site_value[$orders['Recipes']['site_id']] / 100;
                                        }else{
                                           $perlotcost =  $totalcheckedrow * $orders['tool_cost'];
                                           //echo  $perlotcost ; // exit;
                                        };
                                        $totalprice +=  $totalcheckedrow * $orders['tool_cost'];
                                        
                                        //if ($user['user_role_id'] != 3) {
                                        
                                        echo '<td><input style="'.$styleHide.'" type="text" class="tool-cost" name="tool_cost' . $lot . '[]" value="' . $orders["tool_cost"] . '" size="1"/ '.$readonly.'></td>';
                                                                               
                                        //if (!in_array($orders['Recipes']['site_id'], $japan_id)){
                                          if(isset($orders['Recipes']['tool']) && isset($orders['Recipes']['tool']['hex_id'])){
                                            echo '<td class="tool_hex_id">'.$orders['Recipes']['tool']['hex_id'].'</td>';
                                            } else if(isset($orders['Recipes']['Tools']) && isset($orders['Recipes']['Tools']['hex_id'])){
                                                echo '<td class="tool_hex_id">'.$orders['Recipes']['Tools']['hex_id'].'</td>';
                                            } else{
                                                echo '<td class="tool_hex_id"></td>';
                                            }  
//                                        }else{
//                                            echo '<td class="tool_hex_id"></td>';
//                                        }
                                            if(isset($orders['Recipes']['tool']) && isset($orders['Recipes']['tool']['tool_name'])){
                                                echo '<td class="tool_name">'.$orders['Recipes']['tool']['tool_name'].'</td>';
                                            } else if(isset($orders['Recipes']['Tools']) && isset($orders['Recipes']['Tools']['tool_name'])){
                                                echo '<td class="tool_name">'.$orders['Recipes']['Tools']['tool_name'].'</td>';
                                            } else{
                                                echo '<td class="tool_name"></td>';
                                            } 
                                        //echo '<td class="tool_name"></td>'; 
                                        if(!empty($orders['order_site_id'])) { $perlotcost = ""; }                                       
                                        echo '<td id="tool-cost-total" class="tool-cost-total">'.$perlotcost.'</td>';
                                        echo '<td class="logicalRecipe">'.$routeId.'</td>';
                                        //}
                                        ?>
                                        <?php //if(!isset($layout)) { ?>
                                        <td class="actions">
                                            <div class="allactions">
                                            <?php //if(isset($page) && ($page == 'reorder')){ ?>
                                            <a href="javascript:void(0)"><i style="<?php echo $styleHide ?>" class="fa fa-check checkUncheckRow" aria-hidden="true" title="Check Uncheck All"></i></a>&nbsp;
                                            <?php //} ?>
                                            <a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp;
                                            <a href="javascript:void(0)"><i style="<?php echo $styleHide ?>" class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp;
                                            <a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a>
                                            </div>
                                        </td>
                                        <?php //} ?>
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
                                <?php // if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) { ?>
                                <img src="<?= $site_url.'icon-dolor.png';?>" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">
                                <?php //} ?>
                                <!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i><!--span id="textbox" class="boxtext" title="Add Recipe Suggestion"><?= $this->Custom->getLangSettings('ORDER_CREATE_ADD_RECIPE', $langarray) ?></span--><input type="hidden" name="recipe<?= $lot; ?>[]" class="recipe-input-box" value=""/><?php //echo "Add Recipe"; ?><input type="hidden" name="note<?= $lot; ?>[]" autocomplete="off" class="note-input-box" value=""/><div class="SuggestNote"></div></td>
                                <td><span class="emptyrecipe">-------</span><div class="showDependentClass"></div><div class="SuggestNote"></div><input type="hidden" name="note<?= $lot; ?>[]" autocomplete="off" class="form-control note-input-box" value="0"/></td>
                                <?php
                                //$checked_status = 'disabled="disabled"';
                                $costCalcEnableCheckboxCountVal = (isset($layout) && $layout == "cost_calculator") ? $costCalcEnableCheckboxCount : 25;
                                for ($i = 1; $i <= $costCalcEnableCheckboxCountVal; $i++) {
                                    if(!empty($order_details)){
                                        foreach ($order_details as $details) {
                                            if ($lots['id'] == $details['cost_calculator_lot_details_id']) {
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
                                    
                                    echo '<td><label class="custom-check"><input class="slotCheckbox" type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number .']" '.$checked_status .'/><span></span></label></td>';
                                }
                                echo '<td><input type="text" class="tool-cost" name="tool_cost' . $lot . '[]" value="" size="1"/></td>'
                                ?>
                                <td class="tool_hex_id"></td>
                                <td id="tool-cost-total" class="tool-cost-total"></td>
                                <td class="logicalRecipe"></td>
                                <?php //if(!isset($layout)) { ?>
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
                              <?php // } ?>  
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
    }
 // echo "<pre>"; print_r($order_details); exit;    
   ?>
   <?php if(isset($layout) && $layout == "cost_calculator") { ?>
   <?php if($html_type == 1) { ?>
<div class="lotTableContainer11 costCalcTool" id = "costCalcToolHtmlEdit">
    <table id="detailprocess" class="table table-striped table-bordered table-hover dataTables-example">
        <thead>
        <th><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?>
            <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?></th>
            <?php if(in_array($selectedSites,$japan_id)) { ?>
            <th class = "tool_heading" ><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?>
            <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME', $textlangarray) ?></th>
        <?php }  else { ?>
            <th class = "tool_heading"><?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?>
            <?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID', $textlangarray) ?></th>
        <?php } ?>
            <th><?= $this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST',$langarray) ?>
            <?= $this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST', $textlangarray) ?></th>
            <th><?= $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray) ?>
            <?= $this->Custom->getLangSettings('COMMON_ACTIONS', $textlangarray) ?></th>                                        
        </thead>
        <tbody class = "sortable">
            <?php foreach($order_details as $detail) { ?>
            <tr>   
            
            <td><select name ="detailEdit[tool_site_id][]" class="tool_site form-control">
            <?php foreach($sitesData as $skey => $sdata) {
                $site_selected = ($skey == $detail['tool_site_id']) ? "selected" : "";
                  ?>
            <option value="<?=$skey?>" <?=$site_selected?>><?php echo $sdata ?></option>
            <?php } ?>
            </select></div>
            <td><div class="showDependentClass"></div>
            <select name="detailEdit[tool_id][]" class="form-control chosen-select tool_hexid"><option value=""></option>
            <?php foreach ($hexids as $tkey => $tvalue) {
                if($tvalue['site_id'] == $detail['tool_site_id']){
                //print_r($tvalue); exit;
                $selected = "";
                if($tvalue['id'] == $detail['tool_id']){
                    $selected = "selected";
                } 
              $val = (in_array($tvalue['site_id'],$japan_id)) ? $tvalue['tool_name'] : $tvalue['hex_id'];
             ?>
            <option value="<?=$tvalue['id']?>" <?=$selected?> data-cost="<?=$tvalue['cost']?>" data-site="<?=$tvalue['site_id']?>"><?php echo $val ?></option>
            <?php } } ?>
            </select>
            </td>
            <td class="cost-block"><input type="text" id = "calc_tool_cost" class="tool-cost calc_tool_cost" name="detailEdit[toolcost][]" value="<?=$detail['tool_cost']?>" step="1" min="0"/></td>
            <td class="actions">
            <a href="javascript:void(0)"><i class="fa fa-plus addLotRowTool" data-id="recipeSelectBox" aria-hidden="true" title="Add"></i></a>
            <a href="javascript:void(0)"><i class="fa fa-copy copyLotRowTool" aria-hidden="true" title="Copy"></i></a>&nbsp;
            <a href="javascript:void(0)"><i class="fa fa-remove removeLotRowTool" aria-hidden="true" title="Remove"></i></a></td></tr>
          <?php  } ?>
        </tbody>
    </table>
</div> <?php
   }
        $waferCost = 0;
        //pr($costCalculator); exit;
         if ($costCalculator->wafer_id) {
             $waferCost = $costCalculator->wafer_count * $costCalculator->wafer_type->cost;
             //$waferCost = $order->wafer_count * $order->wafer_cost;
         }
        

        echo "<input type='hidden' id='selected_wafer_cost_calc' value='" . $waferCost . "'>";
        }
        ?>