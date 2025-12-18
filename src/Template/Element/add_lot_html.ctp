<?php
use Cake\Core\Configure;
$imec_id = Configure::read('imec_id');

$costCalcEnableCheckboxCount = Configure::read('costCalcEnableCheckboxCount');
isset($totalLot) ? $lotCount = $totalLot : $lotCount = 1;
$user = $this->request->session()->read('Auth.User');
//if ($user['user_role_id'] != 3):
    $toolCostHeading = '<th class="th_imec">' . $this->Custom->getLangSettings('TOOL_FIELD_LT_COUNT', $langarray).'</th><th class="th_not_imec">'.$this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST', $langarray).'</th>';

    $toolHexIdHeading = '<th class="th_imec">' . $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_EUV_TIME', $langarray) . '</th><th class="th_not_imec">'.$this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID', $langarray).'</th>';
    $toolNameHeading = '<th >'.$this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME', $langarray).'</th>';
    $emptyTableHeading = ((isset($layout) && $layout == 'cost_calculator') ? '' : '<th></th>');;
    $toolCostInputBox = '<td><input type="text" class="tool-cost" name="tool_cost' . $lotCount . '[]" size="1"/></td>';
    $toolHexIdBox = '<td class="tool_hex_id"></td>';
    $toolNameBox = '<td class="tool_name"></td>';
/*else:
    $toolCostHeading = '';
    $emptyTableHeading = '';
    $toolCostInputBox = '';
endif;*/
?>
<?php $inputText = ((isset($layout) && $layout == 'cost_calculator') ? "cost_calculator" : ""); ?>
<input type = "hidden" id = "calc_layout" value = <?php echo $inputText; ?> />
<div class="lotTableContainer costCalcRecipeHtml" id = "costCalcRecipeHtml">
    <div class="tableActionBar text-right "><div class="lotLabelDiv"><div class="lotNumberContainer"><?= $this->Custom->getLangSettings('ORDER_LOT_TEXT', $langarray) ?> <span class="lotNumber"><?= $lotCount; ?></span></div></div><div class="tableAction">
    <?php if(isset($layout) && $layout == 'cost_calculator') { ?>
    <input type="hidden" class="uploadcsv" >
    <!--<button type="button" class="btn btn-info btn-xs exportrecipes" rel = <?php echo "g-".$lotCount; ?> >Export Recipes</button>-->
    <?php } 
    else {
    ?>
    <button type="button" class="btn btn-info btn-xs uploadcsv" >Upload Flow</button>&nbsp;
    <?php } ?>
    <?php if(!isset($layout)) { ?>
    <button type="button" class="btn btn-info btn-xs copyLotbtn" ><?= $this->Custom->getLangSettings('ORDER_COPY_LOT_TEXT', $langarray) ?></button>&nbsp;
    <?php } ?>
            <?php
            if ($lotCount > 1):
                echo '<button type="button" class="btn btn-info btn-xs removeLotbtn" >' . $this->Custom->getLangSettings('ORDER_REMOVE_LOT_TEXT', $langarray) . '</button></div></div>';
            else:
                if(!isset($layout)) :
                    //echo '<button type="button" class="btn btn-info btn-xs addLotbtn" page="add">' . $this->Custom->getLangSettings('ORDER_ADD_LOT_TEXT', $langarray) . '</button>';
                endif; 
                echo '</div></div>';              
            endif;
            
            ?>
            <div class = "sa_scroll_table">
            <table class="table table-striped table-bordered table-hover dataTables-example lotTable" id= <?php echo "g-".$lotCount; ?> >
                <thead>
                    <tr>
                        <th><?= $this->Custom->getLangSettings('RECIPE_ACTIONS', $langarray) ?></th>
                        <th><?= $this->Custom->getLangSettings('ORDER_RECIPE_SLOT_TEXT', $langarray) ?></th>                        
                        <?php
                        $enableDisableRow = '';
                        
                        if(isset($layout) && $layout == 'cost_calculator') {
                            for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
                            echo '<th>' . $i . '</th>';
                            $enableDisableRow .= '<th><label class="custom-check"><input class="slotEnableDisable" type="checkbox" name="enabledslots' . $i . '[' . $lotCount . ']" id="slotEnableDisable_' . $i . '" checked="1"/><span></span></label></th>';
                        }
                        } else {   
                            for ($i = 1; $i <= 25; $i++) {
                                $disabled = '';
                                $checked = 'checked';
                                if(in_array($selectedSites,$imec_id)){                                    
                                    if($i == 1 || $i == 25){
                                        $disabled = 'disabled';
                                        $checked = '';
                                    }
                                }
                                echo '<th>' . $i . '</th>';
                                $enableDisableRow .= '<th><label class="custom-check"><input class="slotEnableDisable" '.$disabled.' type="checkbox" name="enabledslots' . $i . '[' . $lotCount . ']" id="slotEnableDisable_' . $i . '" '.$checked.'/><span></span></label></th>';

                                
                            }
                        }
                        $enableDisableRow .= $emptyTableHeading;
                        echo $toolCostHeading;
                        echo $toolHexIdHeading;
                        echo $toolNameHeading;
                        if((isset($page) && $page == 'edit') || (isset($layout) && $layout == 'cost_calculator' && (isset($cost_calculator_page) && $cost_calculator_page != "add"))){
                            echo '<th class="th_not_imec">' . $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) . '</th><th class="th_imec">' . $this->Custom->getLangSettings('TOOL_FIELD_COST_OPERATION',$langarray) . '</th>';
                            echo '<th>'.$this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray).'</th>';
                        }

                        if((isset($page) && $page == 'add')){
                            echo '<th class="th_imec">' . $this->Custom->getLangSettings('TOOL_FIELD_COST_OPERATION',$langarray) . '</th>';
                            echo '<th class="th_imec">'.$this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray).'</th>';
                        }
                        if((isset($page) && $page == 'redo')){
                            echo '<th class="th_imec">' . $this->Custom->getLangSettings('TOOL_FIELD_COST_OPERATION',$langarray) . '</th>';
                            echo '<th class="th_imec">'.$this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray).'</th>';
                        }
                        ?>
                        <th><?= $this->Custom->getLangSettings('RECIPE_STEP', $langarray) ?>
                            <?= $this->Custom->getLangSettings('RECIPE_STEP', $textlangarray) ?>
                        </th>
                    </tr>

                    <tr class="uncheckAll">
                        <th></th>
                        <th class="enable_disable"><?= $this->Custom->getLangSettings('ORDER_ENABLE_DISABLE_TEXT', $langarray) ?></th>                             
                        <?= $enableDisableRow; ?>
                        <th></th>
                        <th></th>
                        <?php if(isset($layout) && $layout == 'cost_calculator') { ?>
                        <th></th>
                        <?php } ?>
                        <?php if((isset($page) && $page == 'edit') || (isset($layout) && $layout == 'cost_calculator' && (isset($layout) && $layout == 'cost_calculator') && (isset($cost_calculator_page) && $cost_calculator_page != "add"))){ ?>
                            <th></th>
                        <th></th> 
                        <?php }?>
                        <?php if((isset($page) && $page == 'add')){ ?>
                            <th class="th_imec" ></th>
                            <th class="th_imec" ></th> 
                        <?php }?>                        
                        <?php if((isset($page) && $page == 'redo')){ ?>
                            <th class="th_imec" ></th>
                            <th class="th_imec" ></th> 
                        <?php }?>                        
                        <th class="actions"><div class="allactions"><a href="javascript:void(0)"><i class="fa fa-check checkUncheckWaferRow" aria-hidden="true" title="Enable Disable All"></i></a></div></th>
                    </tr>

                    <tr>
                        <th></th>
                        <th><?= $this->Custom->getLangSettings('ORDER_WAFER_ID_TEXT', $langarray) ?></th>
                        <th class="textbox"></th>
                        <?php
                        if($orderidmergeview){
                            $class = 'waferInputBoxx';
                        }else{
                            $class = 'waferInputBox';
                        }
                        if(isset($layout) && $layout == 'cost_calculator') {
                            for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
                                echo '<td><input type="text" class='.$class.' name="wafer' . $i . '[]" size="1"/></td>';
                            }
                        }
                        else {
                            for ($i = 1; $i <= 25; $i++) {
                                echo '<td><input type="text" class='.$class.' name="wafer' . $i . '[]" size="1"/></td>';
                            }
                        }    
                        ?>
                        
                        <?php
                        echo $emptyTableHeading;
                        ?>
                        <th></th>
                        <th></th>
                        <th></th>
                       
                        <?php 
                        if((isset($page) && $page == 'edit') || (isset($layout) && $layout == 'cost_calculator' && (isset($cost_calculator_page) && $cost_calculator_page != "add"))){ ?>
                            <th></th>
                            <th></th> 
                        <?php } ?>
                        <?php if((isset($page) && $page == 'add')){ ?>
                            <th class="th_imec" ></th>
                            <th class="th_imec" ></th> 
                        <?php }?>                        
                        <?php if((isset($page) && $page == 'redo')){ ?>
                            <th class="th_imec" ></th>
                            <th class="th_imec" ></th> 
                        <?php }?>                        
                    </tr>
                </thead>
                <tbody class="sortable">
                    <tr>
                        
                        <td class="addRecipes">
                            <span class='drag-icon'></span>
<!--                            <button data-html="true" type="button" class="btn btn-primary" data-toggle="popover" data-placement="auto top" data-content="<ul><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li></ul>" data-original-title="" title="" aria-describedby="popover773406">
                                Popover on top
                            </button>-->
                            <input type="hidden" name="recipe<?= $lotCount; ?>[]" class="recipe-input-box" value="0"/><i class="fa fa-search addRecipe" aria-hidden="true" title="Select Recipe" ></i>
                            <?php  //if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) { ?>
                            <img src="<?= $site_url.'icon-dolor.png';?>" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">
                            <?php //} ?>
                            <!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i><span id="textbox" class="boxtext" title="Add Recipe Suggestion"><?= $this->Custom->getLangSettings('ORDER_CREATE_ADD_RECIPE', $langarray) ?></span-->
                            <input type="hidden" name="site<?= $lotCount; ?>[]" class="site-input-box" value="0"/>
<!--                    
        <div class="SuggestNote"></div>
                        <button data-html="true" type="button" class="btn btn-primary" data-toggle="popover" data-placement="auto top" data-content="<ul><li>2dfdsfsdfdsfs</li><li>2sdfsdfs</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li></ul>" data-original-title="" title="" aria-describedby="popover773406">
                                Popover on top
                            </button>-->
                            </td>
                            <td><span class="emptyrecipe">-------</span><div class="showDependentClass"></div><div class="SuggestNote"></div><input type="hidden" name="note<?= $lotCount; ?>[]" autocomplete="off" class="form-control note-input-box" value="0"/></td>
                                <?php
                        // for ($i = 1; $i <= 25; $i++) {

                        //     if(isset($layout) && $layout == 'cost_calculator') {
                        //         $checked = ($i <= $costCalcEnableCheckboxCount) ? "checked" : "disabled";
                        //         echo '<td><label class="custom-check"><input class="slotCheckbox" type="checkbox" name="slot' . $i . '[' . $lotCount . '][1]" '.$checked.'/><span></span></label></td>';

                        //     }
                        //     else {
                        //         echo '<td><label class="custom-check"><input class="slotCheckbox" type="checkbox" name="slot' . $i . '[' . $lotCount . '][1]" checked/><span></span></label></td>';

                        //     }
                        // }



                        if(isset($layout) && $layout == 'cost_calculator') {
                            for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
                                echo '<td><label class="custom-check"><input class="slotCheckbox" type="checkbox" name="slot' . $i . '[' . $lotCount . '][1]" checked/><span></span></label></td>';
                            }
                         }
                        else {
                            for ($i = 1; $i <= 25; $i++) {
                                $disabled = '';
                                $checked = 'checked';
                                if(in_array($selectedSites,$imec_id)){
                                    if($i == 1 || $i == 25){
                                        $disabled = 'disabled';
                                        $checked = '';
                                    }
                                }
                                echo '<td><label class="custom-check"><input class="slotCheckbox" '.$disabled.' type="checkbox" name="slot' . $i . '[' . $lotCount . '][1]" '.$checked.'/><span></span></label></td>';
                            }
                        }
                        echo $toolCostInputBox;
                        echo $toolHexIdBox;
                        echo $toolNameBox;
                        if((isset($page) && $page == 'edit') || (isset($layout) && $layout == 'cost_calculator' && (isset($cost_calculator_page) && $cost_calculator_page != "add"))){?>
                            <td id="tool-cost-total" class="tool-cost-total"></td>
                            <td class="logicalRecipe"></td>
                        <?php }
                        
                        if((isset($page) && $page == 'add')){ ?>
                            <td id="tool-cost-total" class="tool-cost-total th_imec"></td>
                            <td class="th_imec logicalRecipe"></td>
                        <?php }?>                                                
                        <?php if((isset($page) && $page == 'redo')){ ?>
                            <td id="tool-cost-total" class="tool-cost-total th_imec"></td>
                            <td class="th_imec logicalRecipe"></td>
                        <?php }?>                                                
                       

                        <td class="actions">
                            <div class="allactions">
                                <a href="javascript:void(0)"><i class="fa fa-check checkUncheckRow" aria-hidden="true" title="Check Uncheck All"></i></a>&nbsp;
                                <a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp;
                                <a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp;
                                <a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a>
                            </div>
                        </td>
                        
                        
                    </tr>
                </tbody>
            </table>
            </div>
        </div> 
        <?php
         echo "<input type='hidden' id='selected_wafer_cost_calc' value=''>"; ?>