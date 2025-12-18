<?php
isset($totalLot) ? $lotCount = $totalLot : $lotCount = 1;
use Cake\Core\Configure;
$user = $this->request->session()->read('Auth.User');
//if ($user['user_role_id'] != 3):
    $toolCostHeading = '<th>'.$this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST', $langarray).'</th>';
    $toolHexIdHeading = '<th>'.$this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID', $langarray).'</th>';
    $toolNameHeading = '<th>'.$this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME', $langarray).'</th>';
    $emptyTableHeading = '<th></th>';
    $toolCostInputBox = '<td class="cost-block"><input type="text" class="tool-cost" name="tool_cost' . $lotCount . '[]" size="1"/></td>';
    $toolHexIdBox = '<td class="tool_hex_id"></td>';
    $toolNameBox = '<td class="tool_name"></td>';
/*else:
    $toolCostHeading = '';
    $emptyTableHeading = '';
    $toolCostInputBox = '';
endif;*/
?>
<div class="lotTableContainer">
    <div class="tableActionBar text-right"><div class="lotLabelDiv"><div class="lotNumberContainer"><?= $this->Custom->getLangSettings('ORDER_LOT_TEXT', $langarray) ?> <span class="lotNumber"><?= $lotCount; ?></span></div></div><div class="tableAction"><button type="button" class="btn btn-info btn-xs uploadcsv" >Upload Flow</button>&nbsp;<button type="button" class="btn btn-info btn-xs copyLotbtn" ><?= $this->Custom->getLangSettings('ORDER_COPY_LOT_TEXT', $langarray) ?></button>&nbsp;
            <?php
            if ($lotCount > 1):
                echo '<button type="button" class="btn btn-info btn-xs removeLotbtn" >' . $this->Custom->getLangSettings('ORDER_REMOVE_LOT_TEXT', $langarray) . '</button></div></div>';
            else:
                //echo '<button type="button" class="btn btn-info btn-xs addLotbtn" >' . $this->Custom->getLangSettings('ORDER_ADD_LOT_TEXT', $langarray) . '</button>';
                echo '</div></div>';
            endif;
            ?>
            <div class = "sa_scroll_table">
            <table class="table table-striped table-bordered table-hover dataTables-example lotTable">
                <thead>
                    <tr>
                        <th><?= $this->Custom->getLangSettings('RECIPE_ACTIONS', $langarray) ?></th>
                        <th><?= $this->Custom->getLangSettings('ORDER_RECIPE_SLOT_TEXT', $langarray) ?></th>
                        <?php
                        $enableDisableRow = '';
                        for ($i = 1; $i <= 25; $i++) {
                            echo '<th>' . $i . '</th>';
                            $enableDisableRow .= '<th><label class="custom-check"><input class="slotEnableDisable" name="enabledslots' . $i . '[' . $lotCount . ']" type="checkbox" id="slotEnableDisable_' . $i . '" checked="1"/><span></span></label></th>';
                        }
                        $enableDisableRow .= $emptyTableHeading;
                        echo $toolCostHeading;
                        echo $toolHexIdHeading;
                        echo $toolNameHeading
                        ?>
                        <th><?= $this->Custom->getLangSettings('RECIPE_STEP', $langarray) ?>
                        <?= $this->Custom->getLangSettings('RECIPE_STEP', $textlangarray) ?></th>
                    </tr>

                    <tr class="uncheckAll">
                        <th></th>
                        <th class="enable_disable"><?= $this->Custom->getLangSettings('ORDER_ENABLE_DISABLE_TEXT', $langarray) ?></th><?= $enableDisableRow; ?>
                        <th></th>
                        <th></th>
                        <th><div class="allactions"><a href="javascript:void(0)"><i class="fa fa-check checkUncheckWaferRow" aria-hidden="true" title="Enable Disable All"></i></a></div></th>
                    </tr>

                    <tr>
                        <th></th>
                        <th><?= $this->Custom->getLangSettings('ORDER_WAFER_ID_TEXT', $langarray) ?></th>
                        <?php
                        for ($i = 1; $i <= 25; $i++) {
                            echo '<td><input type="text" class="waferInputBox" name="wafer' . $i . '[]" size="1"/></td>';
                        }
                        echo $emptyTableHeading;
                        ?>
                        <th></th>
                        <th></th>                        
                        <th></th>                        
                    </tr>
                </thead>
                <tbody class="sortable">
                    <?php 
                    $count = count($RecipeGroup);                    
                    if(!empty($count > 0)){
                        $j = 1;
                        foreach($RecipeGroup as $recipes){
                            //pr($recipes);
                            $recipe_type = '';
                            $flag = '';
                            if(isset($recipes['recipe_type']) && $recipes['recipe_type'] != ''){
                                if ($recipes['recipe_type'] == 0) {
                                    $recipe_type = "Feol Recipe";
                                    $flag = "F";
                                } elseif ($recipes['recipe_type'] == 1) {
                                    $recipe_type = "Beol Recipe";
                                    $flag = "B";
                                } elseif ($recipes['recipe_type'] == 2) {
                                    $recipe_type = "Feol & Beol Recipe";
                                    $flag = "F/B";
                                }
                            }

                            $recipe_type_html = '';
                            if($recipe_type != '' && $flag != ''){
                                $recipe_type_html .= '<div class="recipe-help-tip"><span>'.$flag.'</span><p>'.$recipe_type.'</p></div>';
                            }
                        ?>
                         <tr>                        
                            <td class="addRecipes">
                                <span class='drag-icon'></span>
                                <i class="fa fa-search addRecipe" aria-hidden="true" title="Select Recipe" ></i>
                                <?php //if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) { ?>
                                <img src="<?= $site_url.'icon-dolor.png';?>" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">
                                <?php //} ?>
                                <!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i>
                                <!--span id="textbox" class="boxtext" title="Add Recipe Suggestion"><?= $this->Custom->getLangSettings('ORDER_CREATE_ADD_RECIPE', $langarray) ?></span-->
                                <input type="hidden" name="recipe<?= $lotCount; ?>[]" class="recipe-input-box" value="<?= $recipes['recipe_id']?>"/>
                                
                            </td>
                            <td>
                                <?= $recipe_type_html;?>
                                <div class="showDependentClass"><?= $recipes['name']?></div>
                                <div class="SuggestNote"></div>
                                <input type="hidden" name="note<?= $lotCount; ?>[]" class="note-input-box" value="0"/>
                            </td>
                            <?php
                            for ($i = 1; $i <= 25; $i++) {
                                echo '<td><label class="custom-check"><input class="slotCheckbox" type="checkbox" name="slot' . $i . '[' . $lotCount . '][' . $j . ']" checked/><span></span></label></td>';
                            }
                            $recipe_cost = "0";
                            if(isset($recipes['tool_cost']) && !empty($recipes['tool_cost'])){
                                $recipe_cost = $recipes['tool_cost'];
                            };
                            
                            echo $toolCostInputBox = '<td class="cost-block"><input type="text" class="tool-cost" name="tool_cost' . $lotCount . '[]" value='.$recipe_cost.' size="1"/></td>';
                            if(isset($recipes['hex_id'])){
                                echo '<td class="tool_hex_id">'.$recipes['hex_id'].'</td>';
                            }else{
                                echo '<td class="tool_hex_id"></td>';
                            }
                            if(isset($recipes['tool_name'])){
                                echo '<td class="tool_name">'.$recipes['tool_name'].'</td>';
                            }else{
                                echo '<td class="tool_name"></td>';
                            }
                            ?>
                            <td class="actions">
                                <div class="allactions">
                                <a href="javascript:void(0)"><i class="fa fa-check checkUncheckRow" aria-hidden="true" title="Check Uncheck All"></i></a>&nbsp;
                                <a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp;
                                <a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp;
                                <a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a>
                                </div>
                            </td>
                        </tr>
                         <?php 
                           $j++; 
                        }
                        
                    }else{?>
                        <tr>
                        
                        <td class="addRecipe">
                            <span class='drag-icon'></span>
                            <i class="fa fa-search addRecipe" aria-hidden="true" title="Select Recipe" ></i>
                            <?php //if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) { ?>
                            <img src="<?= $site_url.'icon-dolor.png';?>" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">
                            <?php //} ?>
                            <input type="hidden" name="recipe<?= $lotCount; ?>[]" class="recipe-input-box" value="0"/>
                            <input type="hidden" name="recipe<?= $lotCount; ?>[]" class="recipe-input-box" value=""/>
                        </td>
                        <td>
                            <span class="emptyrecipe">-------</span>
                            <div class="showDependentClass"></div>
                            <div class="SuggestNote"></div>
                            <input type="hidden" name="note<?= $lotCount; ?>[]" class="note-input-box" value="0"/>
                        </td>
                        <?php
                        for ($i = 1; $i <= 25; $i++) {
                            echo '<td><label class="custom-check"><input class="slotCheckbox" type="checkbox" name="slot' . $i . '[' . $lotCount . '][1]" checked/><span></span></label></td>';
                        }
                        echo $toolCostInputBox;
                        ?>
                        <td class="tool_hex_id"></td>
                        <td class="actions">
                            <div class="allactions">
                            <a href="javascript:void(0)"><i class="fa fa-check checkUncheckRow" aria-hidden="true" title="Check Uncheck All"></i></a>&nbsp;
                            <a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp;
                            <a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp;
                            <a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a>
                            </div>
                        </td>
                        
                        
                    </tr>
                   <?php }
                    ?>
                    
                </tbody>
            </table>
            </div>
        </div>