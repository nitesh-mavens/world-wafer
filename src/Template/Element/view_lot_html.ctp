<?php
$total_count = count($lot_count);
$lot = 1;
$objOrdersController = new \App\Controller\Admin\OrdersController;
$totalprice =  $perlotcost = 0;
//pr($lot_count); pr($order_details); die;
foreach($lot_count as $lots){
    $lots['id'];
?>

 <div class="order-scroll">
<div class="lotTableContainer1 order-fixblock">
    <div class="tableActionBar"><div class="lotLabelDiv1"><div class="lotNumberContainer1 text-left"><?= $this->Custom->getLangSettings('ORDER_LOT_TEXT',$langarray) ?> <span class="lotNumber1"><?= $lot; ?></span></div></div><div class="tableAction">
                         
            <table class="table table-striped table-bordered table-hover dataTables-example lotTable lotTable1">
                <thead>
                    <tr>
                        <th><?= $this->Custom->getLangSettings('ORDER_RECIPE_SLOT_TEXT',$langarray) ?></th>
                        <?php
                        $enableDisableRow = '';
                        for ($i = 1; $i <= 25; $i++) {
                            echo '<th>' . $i . '</th>';
                            $enableDisableRow .= '<th><label class="custom-check"><input disabled="disabled" class="slotEnableDisable" type="checkbox" id="slotEnableDisable_' . $i . '" checked="1"/><span></span></label></th>';
                        }
                        //if($this->request->params['action']!="prints"){
                        echo '<th>'.$this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray).'</th><th>'.$this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray).'</th><th>'.$this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray).'</th>';
                    //}
                        ?>
                        <!--<th>Action</th>-->
                    </tr>

                    <!--<tr><th>Enable/Disable</th><?//= $enableDisableRow; ?><th></th></tr>-->

                    <tr>
                        <th><?= $this->Custom->getLangSettings('ORDER_WAFER_ID_TEXT',$langarray) ?></th>
                        <?php
                        foreach($wafer_details as $wafers)
                        {
                            if($lots['id'] == $wafers['order_lot_details_id'])
                            {
                                for ($i = 1; $i <= 25; $i++) {
                                    // echo '<td><input disabled="disabled" type="text" value="'.$wafers['w'.$i].'" class="waferInputBox" name="wafer' . $i . '[]" size="1"/></td>';
                                     echo '<td><input  type="text" data-lot="'.$lots['id'].'" data-wafer-num="'.$i.'" value="'.$wafers['w'.$i].'" class="waferInputBox" name="wafer' . $i . '[]" size="1"/></td>';
                                }
                                 // if($this->request->params['action']!="prints"){
                                 echo '<td></td><td></td><td></td>';
                                //}
                            }
                        }

                        ?>
                        <!--<th></th>-->
                    </tr>
                </thead>
                <tbody>
                    
                    <?php if(count($order_details) > 0) {  $recipe_number = 1;  foreach($order_details as $orders) { if($orders['order_lot_details_id'] == $lots['id']) {
                    $recipe_type = '';
                    $flag = '';
                    if(isset($orders['Recipes']['recipe_type']) && $orders['Recipes']['recipe_type'] != ''){
                        if ($orders['Recipes']['recipe_type'] == 0) {
                            $recipe_type = "Feol Recipe";
                            $flag = "F";
                        } elseif ($orders['Recipes']['recipe_type'] == 1) {
                            $recipe_type = "Beol Recipe";
                            $flag = "B";
                        } elseif ($orders['Recipes']['recipe_type'] == 2) {
                            $recipe_type = " Feol & Beol Recipe";
                            $flag = "F/B";
                        }
                    }
                    
                    $recipe_type_html = '';
                    if($recipe_type != '' && $flag != ''){
                        $recipe_type_html .= '<div class="recipe-help-tip"><span>'.$flag.'</span><p>'.$recipe_type.'</p></div>';
                    }
                    //echo $orders['id'];
                    $dependentRecipeNames = $objOrdersController->getOrdersDependentRecipeNames($orders['id']);
                    $dependentBeforeString = '';
                    $dependentAfterString = '';
                    if(isset($dependentRecipeNames[0]) && !empty($dependentRecipeNames[0]))
                    {   
                        $dependentBeforeString = '<ul>';
                        foreach($dependentRecipeNames[0] as $dependentBefore)
                        {
                            $dependentBeforeString .= '<li>'.$dependentBefore.'</li>';
                        }
                        $dependentBeforeString .= '</ul>';
                        $dependentBeforeString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="'.$dependentBeforeString.'">
                                Dependent Before
                            </a>';
                    }
                    
                    if(isset($dependentRecipeNames[1]) && !empty($dependentRecipeNames[1]))
                    {
                        $dependentAfterString = '<ul>';
                        foreach($dependentRecipeNames[1] as $dependentAfter)
                        {
                            $dependentAfterString .= '<li>'.$dependentAfter.'</li>';
                        }
                        $dependentAfterString .= '</ul>';
                        $dependentAfterString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="'.$dependentAfterString.'">
                                Dependent After
                            </a>';
                    }
                    $orderNote = '';
                    //pr($order_details); die;
                    if($orders['note'])
                    {
                        $orderNoteString = '<ul><li>'.$orders['note'].'</li></ul>';
                        $orderNote = '<a data-html="true" type="button" class="recipeNoteClass" data-toggle="popover" data-placement="auto top" data-content="'.$orderNoteString.'">
                                Check Note
                            </a>';
                    }
                    if(isset($orders['Recipes']['status']) && $orders['Recipes']['status'] == 3)
                    {   $routeId = $toolName = '';
                        
                        if(!$orders['Recipes']['recipe_name']){
                            $recipe_name = $this->Html->link(__($orders['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orders['Recipes']['id'],$order_details[0]['order_id']], array('class' => 'suggestedRecipe'));
                        }else{
                            $recipe_name = $this->Html->link(__($orders['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orders['Recipes']['id'],$order_details[0]['order_id']], array('class' => 'suggestedRecipe'));
                        }
                        
                    }
                    else
                    {
                        $routeId = $toolName = '';
                        //if(isset($orders['Recipes']['routeid']) && $this->request->params['action']!="prints")
                        if(isset($orders['Recipes']['recipeid']))
                        {
                            $routeId = $orders['Recipes']['recipeid'];
                            $toolName = isset($orders['Recipes']['Tools']['hex_id']) ? $orders['Recipes']['Tools']['hex_id'] : "";
                        }
//                        $recipe_name = '<ul><li><b>Tool : </b>'.$toolName.'</li><li><b>Route : </b>'.$routeId.'</li></ul>';
//                        $recipe_name = '<a data-html="true" type="button" class="" data-toggle="popover" data-placement="auto top" data-content="'.$recipe_name.'">
//                                '.$orders['Recipes']['recipe_name'].'
//                            </a>';
                        //$recipe_name = $orders['Recipes']['recipe_name'];
                        $recipe_name = htmlentities($orders['Recipes']['recipe_name'], null, 'utf-8');
                        $recipe_name = str_replace("&nbsp;", "", $recipe_name);
                                
                    }
                    
                    
                    
                    $recipeNameHtml = '<div class="showDependentClass">'.$dependentBeforeString.$recipe_name.$dependentAfterString.'</div>';
                        ?>
                    <tr>
                        <td width="15%" class="addRecipes"><?= $recipe_type_html;?><span class='drag-icon'></span><input type="hidden" name="recipe<?= $lot; ?>[]" class="recipe-input-box" value="<?php echo $orders['recipe_id']; ?>"/><?php echo (!empty($orders['Recipes']['id'])) ? $recipeNameHtml : "Add Recipe"; ?><input type="hidden" name="note<?= $lot; ?>[]" class="note-input-box" value="<?php echo $orders['note']; ?>"/></td>
           
                        <?php
                        $totalcheckedrow = 0;
                        for ($i = 1; $i <= 25; $i++) {
                            $checked = ($orders['s'.$i] == 1) ? "checked" : ""; 
                            if($checked == "checked")
                            {
                                $totalcheckedrow++;
                            }
                            echo '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" '.$checked.' type="checkbox" name="slot' . $i . '['.$lot.']['.$recipe_number.']"/><span></span></label></td>';
                        }
                         //if($this->request->params['action']!="prints"){
                        $totalprice +=  $totalcheckedrow * $orders['tool_cost'];
                        $perlotcost =  $totalcheckedrow * $orders['tool_cost'];

                     // }
                        echo'<td>'.$toolName.'</td><td>'.$routeId.'</td>';
                        echo '<td><input type="text" class="tool-cost" value="'.$perlotcost.'" readonly size="1"/></td>';
                        ?>
                        <!--<td class="actions">

                            <a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp;
                            <a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp;
                            <a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a>

                        </td>-->
                    </tr>
                    <?php $recipe_number++; } } } else {  $recipe_number = 1; ?>
                    <tr>
                        <td class="addRecipes"><span class='drag-icon'></span><input type="hidden" name="recipe<?= $lot; ?>[]" class="recipe-input-box" value=""/><?php echo "Add Recipe"; ?><input type="hidden" name="note<?= $lot; ?>[]" class="note-input-box" value=""/></td>
           
                        <?php
                        for ($i = 1; $i <= 25; $i++) {
                            echo '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" type="checkbox" name="slot' . $i . '['.$lot.']['.$recipe_number.']"/><span></span></label></td>';
                        }
                        ?>
                        <!--<td class="actions">

                            <a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp;
                            <a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp;
                            <a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a>

                        </td>-->
                    </tr>
                    <?php $recipe_number++; } ?>
                    <?php if($this->request->params['action']=="prints"){ ?>
 
                    <?php $perlotcost = 0; } ?>
                </tbody>
            </table>
        </div>
       </div>
    </div>
</div>
<?php $lot++; } ?>
<?php //if($this->request->params['action']=="prints"){ 
echo "<p style='float:right;padding-right:20px'>";
 $waferCost = 0;
 if ($order->wafer_type) {
                                 echo $this->Custom->getLangSettings('ORDER_WAFER_COST_FIELD', $langarray) . ": $";
                                echo $waferCost = $order->wafer_count * $order->wafer_cost;
                                echo '<br>';
                            }

$totalcost = $totalprice + $waferCost; 
$markup = ($totalcost * 5)/100;
$ordertotalcost = $totalcost + $markup;
echo "Processing Cost : $".$totalprice;
echo "<br>";
//echo "Order Cost : $".$totalcost;
//echo "<br>";
echo "Mark Up 05% : $".$markup;
echo "<br>";
echo "Order Total Cost : $".$ordertotalcost;
echo "</p>";
//echo "Order Total Cost : $".$totalprice + $wafercost."</p>"; 
//} ?>
