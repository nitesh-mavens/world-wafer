<style>
.disabledbutton {
    pointer-events: none;
    
}
</style>
<?php
//pr($lot_count);
use Cake\Core\Configure;
$total_count = count($lot_count);
//pr($order_details); 
//echo "-------";
//pr($order_history);
$total_count_history = count($lot_count_history);
$lot = 1;
$objOrdersController = new \App\Controller\Admin\CostCalculatorController;
$objOrdersController1 = new \App\Controller\Admin\OrdersController;
$wafer_count_discount_case = Configure::read('wafer_count_discount_case');
$discount_included_site_id = Configure::read('discount_included_site_id');
$discountWaferCount = Configure::read('discount_wafer_count');
$discount_site_value = Configure::read('discount_site_value');

$totalprice =  $perlotcost = $totalprice_history = 0;
//pr($lot_count); pr($order_details); die;
$costCalcEnableCheckboxCount = Configure::read('costCalcEnableCheckboxCount');
$totoal_count = 0;
$totoal_count_key = '';

/** if both are of type - recipe */
if($order->html_type == 0 && $order_history->html_type == 0) {
foreach($lot_count_history as $k=>$lots){
    $totoal_count++;
    $totoal_count_key = $k;
    $lots['id'];
    if(!empty($lot_count) && isset($lot_count[$k])){
        ?>
        <div class="order-scroll">
<div class="lotTableContainer1 order-fixblock">
    <div class="tableActionBar"><div class="lotLabelDiv1"><div class="lotNumberContainer1 text-left"><?= $this->Custom->getLangSettings('ORDER_LOT_TEXT',$langarray) ?> <span class="lotNumber1"><?= $lot; ?></span></div></div><div class="tableAction">
                         
            <table class="table table-bordered dataTables-example lotTable lotTable1">
                <thead>
                    <tr>
                        <th><?= $this->Custom->getLangSettings('ORDER_RECIPE_SLOT_TEXT',$langarray) ?></th>
                        <?php
                        $enableDisableRow = '';
                        for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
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
                        //pr($wafer_details);
                        /*foreach($wafer_details_history as $j=>$wafers)
                        {
                            if(!empty($wafer_details) && isset($wafer_details[$j])){
                                $wafer_current = $wafer_details[$j];
                                
                                if($lots['id'] == $wafers['order_lot_details_id'])
                                {
                                    for ($i = 1; $i <= 25; $i++) {
                                        if($wafers['w'.$i] != $wafer_current['w'.$i]){
                                            // echo '<td><input disabled="disabled" type="text" value="'.$wafers['w'.$i].'" class="waferInputBox" name="wafer' . $i . '[]" size="1"/></td>';
                                            echo '<td class="deletedrow"><div class="recipe-help-tip"><span>c</span><p>'.$wafers['w'.$i].'</p></div><input  type="text" data-lot="'.$lots['id'].'" data-wafer-num="'.$i.'" value="'.$wafer_current['w'.$i].'" class="waferInputBox" name="wafer' . $i . '[]" size="1"/></td>';
                                        }else{
                                            // echo '<td><input disabled="disabled" type="text" value="'.$wafers['w'.$i].'" class="waferInputBox" name="wafer' . $i . '[]" size="1"/></td>';
                                            echo '<td><input  type="text" data-lot="'.$lots['id'].'" data-wafer-num="'.$i.'" value="'.$wafer_current['w'.$i].'" class="waferInputBox" name="wafer' . $i . '[]" size="1"/></td>';
                                        }

                                    }
                                     // if($this->request->params['action']!="prints"){
                                     echo '<td></td><td></td><td></td>';
                                    //}
                                }
                                
                            }
                        }*/

                        ?>
                        <!--<th></th>-->
                    </tr>
                </thead>
                <tbody>
                    
                    <?php 
                    $current_lot = array();
                  
                    if(count($order_details) > 0){
                        foreach($order_details as $order_detail){
                            //pr($order_detail);
                            if($order_detail['cost_calculator_lot_details_id'] == $lot_count[$k]['id']){
                                $current_lot[] =  $order_detail['id']; 
                            }
                        }
                    }
                    
                    $history_lot = array();
                    
                    if(count($order_details_history) > 0){
                        foreach($order_details_history as $orders){
                            //pr($orders);
                            if($orders['cost_calculator_lot_details_id'] == $lots['id']){
                                $history_lot[] =  $orders['id']; 
                            }
                        }
                    }
                    
                    $getOrdersAllRecipes = $objOrdersController->getOrdersAllRecipe($current_lot,$history_lot,$lot,$totalprice,$totalprice_history,$orderId,$type);
                    if($getOrdersAllRecipes){
                        echo $getOrdersAllRecipes[0];
                        $totalprice =  $getOrdersAllRecipes[1];
                        $totalprice_history = $getOrdersAllRecipes[2];
                    }
                     
                    else {  
                        $recipe_number = 1; ?>
                    <tr>
                        <td class="addRecipes"><span class='drag-icon'></span><input type="hidden" name="recipe<?= $lot; ?>[]" class="recipe-input-box" value=""/><?php echo "Add Recipe"; ?><input type="hidden" name="note<?= $lot; ?>[]" class="note-input-box" value=""/></td>
           
                        <?php
                        for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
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

        <?php
    }else{
       ?>
       
        <div class="order-scroll">
<div class="lotTableContainer1 order-fixblock">
    <div class="tableActionBar"><div class="lotLabelDiv1"><div class="lotNumberContainer1 text-left"><?= $this->Custom->getLangSettings('ORDER_LOT_TEXT',$langarray) ?> <span class="lotNumber1"><?= $lot; ?></span></div></div><div class="tableAction">
                         
            <table class="table table-bordered dataTables-example lotTable lotTable1 deletedrow">
                <thead>
                    <tr>
                        <th><?= $this->Custom->getLangSettings('ORDER_RECIPE_SLOT_TEXT',$langarray) ?></th>
                        <?php
                        $enableDisableRow = '';
                        for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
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
                        foreach($wafer_details_history as $k=>$wafers)
                        {
                            if($lots['id'] == $wafers['order_lot_details_id'])
                            {
                                for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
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
                    
                    <?php if(count($order_details_history) > 0) {  $recipe_number = 1;  foreach($order_details_history as $orders) { if($orders['order_lot_details_id'] == $lots['id']) {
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
//                    $dependentRecipeNames = $objOrdersController->getOrdersDependentRecipeNames($orders['id']);
//                    $dependentBeforeString = '';
//                    $dependentAfterString = '';
//                    if(isset($dependentRecipeNames[0]) && !empty($dependentRecipeNames[0]))
//                    {   
//                        $dependentBeforeString = '<ul>';
//                        foreach($dependentRecipeNames[0] as $dependentBefore)
//                        {
//                            $dependentBeforeString .= '<li>'.$dependentBefore.'</li>';
//                        }
//                        $dependentBeforeString .= '</ul>';
//                        $dependentBeforeString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="'.$dependentBeforeString.'">
//                                Dependent Before
//                            </a>';
//                    }
//                    
//                    if(isset($dependentRecipeNames[1]) && !empty($dependentRecipeNames[1]))
//                    {
//                        $dependentAfterString = '<ul>';
//                        foreach($dependentRecipeNames[1] as $dependentAfter)
//                        {
//                            $dependentAfterString .= '<li>'.$dependentAfter.'</li>';
//                        }
//                        $dependentAfterString .= '</ul>';
//                        $dependentAfterString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="'.$dependentAfterString.'">
//                                Dependent After
//                            </a>';
//                    }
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
                            $recipe_name = $this->Html->link(__($orders['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orders['Recipes']['id'],$order_details_history[0]['order_id']], array('class' => 'suggestedRecipe'));
                        }else{
                            $recipe_name = $this->Html->link(__($orders['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orders['Recipes']['id'],$order_details_history[0]['order_id']], array('class' => 'suggestedRecipe'));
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
                    
                    
                    
                    //$recipeNameHtml = '<div class="showDependentClass">'.$dependentBeforeString.$recipe_name.$dependentAfterString.'</div>';
                    $recipeNameHtml = '<div class="showDependentClass">'.$recipe_name.'</div>';
                    
                    ?>
                    <tr>
                        <td width="15%" class="addRecipes"><?= $recipe_type_html;?><span class='drag-icon'></span><input type="hidden" name="recipe<?= $lot; ?>[]" class="recipe-input-box" value="<?php echo $orders['recipe_id']; ?>"/><?php echo (!empty($orders['Recipes']['id'])) ? $recipeNameHtml : "Add Recipe"; ?><input type="hidden" name="note<?= $lot; ?>[]" class="note-input-box" value="<?php echo $orders['note']; ?>"/></td>
           
                        <?php
                        $totalcheckedrow = 0;
                        for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
                            $checked = ($orders['s'.$i] == 1) ? "checked" : ""; 
                            if($checked == "checked")
                            {
                                $totalcheckedrow++;
                            }
                            echo '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" '.$checked.' type="checkbox" name="slot' . $i . '['.$lot.']['.$recipe_number.']"/><span></span></label></td>';
                        }
                         //if($this->request->params['action']!="prints"){
                        $totalprice_history +=  $totalcheckedrow * $orders['tool_cost'];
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
                        for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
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

        <?php
    }
  
?>

<?php $lot++; }
if(count($lot_count) > $totoal_count){
    foreach($lot_count as $k => $lots){
        if($k > $totoal_count_key){
    ?>

 <div class="order-scroll">
<div class="lotTableContainer1 order-fixblock">
    <div class="tableActionBar"><div class="lotLabelDiv1"><div class="lotNumberContainer1 text-left"><?= $this->Custom->getLangSettings('ORDER_LOT_TEXT',$langarray) ?> <span class="lotNumber1"><?= $lot; ?></span></div></div><div class="tableAction">
                         
            <table class="table table-bordered dataTables-example lotTable lotTable1 newrowadd">
                <thead>
                    <tr>
                        <th><?= $this->Custom->getLangSettings('ORDER_RECIPE_SLOT_TEXT',$langarray) ?></th>
                        <?php
                        $enableDisableRow = '';
                        for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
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
                                for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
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
                    
//                    $recipe_type_html = '';
//                    if($recipe_type != '' && $flag != ''){
//                        $recipe_type_html .= '<div class="recipe-help-tip"><span>'.$flag.'</span><p>'.$recipe_type.'</p></div>';
//                    }
                    //echo $orders['id'];
//                    $dependentRecipeNames = $objOrdersController->getOrdersDependentRecipeNames($orders['id']);
//                    $dependentBeforeString = '';
//                    $dependentAfterString = '';
//                    if(isset($dependentRecipeNames[0]) && !empty($dependentRecipeNames[0]))
//                    {   
//                        $dependentBeforeString = '<ul>';
//                        foreach($dependentRecipeNames[0] as $dependentBefore)
//                        {
//                            $dependentBeforeString .= '<li>'.$dependentBefore.'</li>';
//                        }
//                        $dependentBeforeString .= '</ul>';
//                        $dependentBeforeString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="'.$dependentBeforeString.'">
//                                Dependent Before
//                            </a>';
//                    }
//                    
//                    if(isset($dependentRecipeNames[1]) && !empty($dependentRecipeNames[1]))
//                    {
//                        $dependentAfterString = '<ul>';
//                        foreach($dependentRecipeNames[1] as $dependentAfter)
//                        {
//                            $dependentAfterString .= '<li>'.$dependentAfter.'</li>';
//                        }
//                        $dependentAfterString .= '</ul>';
//                        $dependentAfterString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="'.$dependentAfterString.'">
//                                Dependent After
//                            </a>';
//                    }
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
                    
                    
                    
                    //$recipeNameHtml = '<div class="showDependentClass">'.$dependentBeforeString.$recipe_name.$dependentAfterString.'</div>';
                    $recipeNameHtml = '<div class="showDependentClass">'.$recipe_name.'</div>';    
                    ?>
                    <tr>
                        <td width="15%" class="addRecipes"><span class='drag-icon'></span><input type="hidden" name="recipe<?= $lot; ?>[]" class="recipe-input-box" value="<?php echo $orders['recipe_id']; ?>"/><?php echo (!empty($orders['Recipes']['id'])) ? $recipeNameHtml : "Add Recipe"; ?><input type="hidden" name="note<?= $lot; ?>[]" class="note-input-box" value="<?php echo $orders['note']; ?>"/></td>
           
                        <?php
                        $totalcheckedrow = 0;
                        for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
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
                        for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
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
<?php $lot++; 
        }
    }
}
}
/** //if both are of type - recipe */

/** if both are of type tool */
if($order->html_type == 1 && $order_history->html_type == 1) { 
    $site_id = $order->site_id;
    $site_id_history = $order_history->site_id;
    ?>
<div class="lotTableContainer" id = "costCalcToolHtmlEdit">
    <table id="detailprocess" class="table table-striped table-bordered table-hover dataTables-example">
        <thead>
            <th><?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?>
            <?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID', $textlangarray) ?></th>
            <th><?= $this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST',$langarray) ?>
            <?= $this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST', $textlangarray) ?></th>
        </thead>
        <tbody class = "sortable">

        <?php 
                    $current_lot = array();
                  
                    if(count($order_details) > 0){
                        foreach($order_details as $order_detail){
                            //pr($order_detail);
                           
                                $current_lot[] =  $order_detail['id']; 
                            
                        }
                    }
                    
                    $history_lot = array();
                    
                    if(count($order_details_history) > 0){
                        foreach($order_details_history as $orders){
                            //pr($orders);
                            
                                $history_lot[] =  $orders['id']; 
                            
                        }
                    }
                    
                    $getOrdersAlltools = $objOrdersController->getOrdersAllTool( $current_lot,$history_lot,$orderId,$type,$hexids,$hexids_history,$site_id,$site_id_history);
                    if($getOrdersAlltools){
                        
                        echo $getOrdersAlltools[0];
                        
                    }
             /*foreach($order_details as $detail) { ?>
            <tr>   
            <td><div class="showDependentClass"></div>
            <input type="hidden" name="recipe1[]" class="recipe-input-box" value="0"/>
            <select name="detail[tool_id][]" disabled class="form-control tool_hexid"><option value=""></option>
          
            <?php foreach ($hexids as $tkey => $tvalue) {
                //print_r($tvalue); exit;
                $selected = "";
                if($tvalue['id'] == $detail['tool_id']){
                    $selected = "selected";
                } 
              $val = (trim($tvalue['hex_id']) != "") ? ' ('.$tvalue['hex_id'].')' : "" ;
             ?>
            <option value="<?=$tvalue['id']?>" <?=$selected?> data-cost="<?=$tvalue['cost']?>" data-site="<?=$tvalue['site_id']?>"><?php echo $tvalue['tool_name'].$val ?></option>
            <?php } ?>
            </select>
            </td>
            <td class="cost-block"><input type="text" readonly = "readonly" id = "calc_tool_cost" class="tool-cost calc_tool_cost" name="detail[toolcost][]" value="<?=$detail['tool_cost']?>" step="1" min="0"/></td>
            </tr>
          <?php  }*/ ?>
        </tbody>
    </table>
</div> <?php
}
/** // if both are of type tool */
if($order->html_type != $order_history->html_type) { ?>
<?php $tooldiv = ($order->html_type == 0)?"deletedrow":""; 
$recipediv = ($order->html_type == 1)?"deletedrow":""; ?>
<?php $order_details_tool =  ($order->html_type == 0) ? $order_details_history : $order_details;
$hexidsData =  ($order->html_type == 0) ? $hexids_history : $hexids;
$order_site =  ($order->html_type == 0) ? $order_history->site_id : $order->site_id;
$order_details_recipe = ($order->html_type == 1) ? $order_details_history : $order_details;
$lot_count_recipe = ($order->html_type == 1) ? $lot_count_history : $lot_count;

//echo "<pre>";  print_r($order_details_recipe); exit;
?>

<div class="lotTableContainer disabledbutton <?= $tooldiv ?>">
    <table id="detailprocess" class="table table-striped table-bordered table-hover dataTables-example <?= $tooldiv ?>">
        <thead>
        <?php if(!in_array($order_site,$japan_id)){ ?>
            <th><?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?>
            <?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID', $textlangarray) ?></th>
        <?php } else {?>
            <th><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?>
            <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME', $textlangarray) ?></th>
            <?php } ?>
            <th><?= $this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST',$langarray) ?>
            <?= $this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST', $textlangarray) ?></th>
                                                    
        </thead>
        <tbody class = "sortable">
            <?php foreach($order_details_tool as $detail) { ?>
            <tr class = "<?= $tooldiv ?>">   
            <td><div class="showDependentClass"></div>
            <select name="detailEdit[tool_id][]" class="form-control tool_hexid">
            <?php foreach ($hexidsData as $tkey => $tvalue) {
                //print_r($tvalue); exit;
                $selected = "";
                if($tvalue['id'] == $detail['tool_id']){
                    $selected = "selected";
                } 
             $val = (in_array($order_site,$japan_id)) ? $tvalue['tool_name'] : $tvalue['hex_id'];
             ?>
            <option value="<?=$tvalue['id']?>" <?=$selected?> data-cost="<?=$tvalue['cost']?>" data-site="<?=$tvalue['site_id']?>"><?php echo $val ?></option>
            <?php } ?>
            </select>
            </td>
            <td class="cost-block"><input type="text" id = "calc_tool_cost" class="tool-cost calc_tool_cost" name="detail[toolcost][]" value="<?=$detail['tool_cost']?>" step="1" min="0"/></td>
            </tr>
          <?php  } ?>
        </tbody>
    </table>
</div>

<?php //} 

//if($order->html_type == 0 && $order_history->html_type == 1) { 
foreach ($lot_count_recipe as $lots) {

    // echo $lots['id'];
    ?>
    <div class="lotTableContainer costCalcRecipeHtmlEdit disabledbutton <?= $recipediv ?>" id ="costCalcRecipeHtmlEdit">
        <?php $user = $this->request->session()->read('Auth.User'); 
                ?>
                <div class = "sa_scroll_table">
                <table class="table table-striped table-bordered table-hover dataTables-example <?= $recipediv ?> lotTable" id= <?php echo "g-".$lot; ?> >
                    <thead>
                        <tr>
                            <th><?= $this->Custom->getLangSettings('RECIPE_ACTIONS', $langarray) ?> </th>
                            <th><?= $this->Custom->getLangSettings('ORDER_RECIPE_SLOT_TEXT', $langarray) ?> </th>
                            <?php
                            $enableDisableRow = '';
                            //pr($lots);
                            for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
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
                            
                        </tr>

                        <tr class="uncheckAll"><th></th><th><?= $this->Custom->getLangSettings('ORDER_ENABLE_DISABLE_TEXT', $langarray) ?></th><?= $enableDisableRow; ?><th></th><th></th><th></th><th></th>
                       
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
                    <tbody class="sortable <?= $recipediv ?> ">

                        <?php //echo "<pre>"; print_r($order_details_recipe); exit;
                     //   echo "<pre>"; print_r($order_details); exit;
                        if (count($order_details_recipe) > 0) {
                            $recipe_number = 1;
                            foreach ($order_details_recipe as $orders) {
                               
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
                                    $dependentRecipeNames = $objOrdersController1->getOrdersDependentRecipeNames($orders['id']);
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
                                    
                            //         if ($orders['note']) {
                            //             if (isset($orders['Recipes']['status']) && $orders['Recipes']['status'] == 3 && empty($orders['Recipes']['recipe_name'])) {
                            //                 $suggest_flag = 'suggestedRecipe';
                            //             }
                            //             $orderNoteString = '<ul><li>' . $orders['note'] . '</li></ul>';
                            //             $orderNote = '<a data-html="true" type="button" class="recipeNoteClass '.$suggest_flag.'" data-toggle="popover" data-placement="auto top" data-content="' . $orderNoteString . '">
                            //     Check Note
                            // </a>';
                            //         }
                                    $suggest_flag = '';
                                    if (isset($orders['Recipes']['status']) && $orders['Recipes']['status'] == 3) {
                                        $readonly = 'readonly';
                                        $suggest_recipe_line = "*Price does not include unconfirmed recipe requests";
                                        $recipe_name = $orders['Recipes']['recipe_name'];
                                        $suggest_flag = 'suggestedRecipe';
                                        $routeId = $toolName = '';
                        
                                        if(!$orders['Recipes']['recipe_name']){
                                            //$recipe_name = $this->Html->link(__($orders['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orders['Recipes']['id'],$order_details[0]['order_id']], array('class' => 'suggestedRecipe'));
                                            // if(in_array($userRole, Configure::read('recipes_access'))){
                                            //     $recipe_name  = '<span class="suggestedRecipe" order_id='.$order_details[0]['order_id'].' recipe_id='.$orders['Recipes']['id'].' method="suggest-note-ajax">'.$orders['note'].'</span>';
                                            // }else{
                                            //     $recipe_name  = '<span class="suggestedRecipe">'.$orders['note'].'</span>';
                                            // }
                                        }else{
                                            //$recipe_name = $this->Html->link(__($orders['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orders['Recipes']['id'],$order_details[0]['order_id']], array('class' => 'suggestedRecipe'));
                                            if(in_array($userRole, Configure::read('recipes_access'))){
                                                $recipe_name  = '<span class="suggestedRecipe" order_id='.$order_details_recipe[0]['order_id'].' recipe_id='.$orders['Recipes']['id'].' method="suggest-ajax">'.$orders['Recipes']['recipe_name'].'</span>';
                                            }else{
                                                $recipe_name  = '<span class="suggestedRecipe">'.$orders['Recipes']['recipe_name'].'</span>';
                                            }
                                        }
                                        //$recipe_name = $this->Html->link(__($orders['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orders['Recipes']['id'], $order_details[0]['order_id']], array('class' => 'suggestedRecipe'));
                                    } else {
                                        $readonly = '';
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
                                    $recipeNameHtml = '<div class="showDependentClass">' . $dependentBeforeString . $recipe_name . $dependentAfterString . '</div>';
                                    ?>
                                    <tr class="<?php echo $readonly;?> <?= $recipediv ?>" <?php echo $dataSite;?> >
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
                                        <td><?=  $recipe_type_html ?><?php echo (!empty($orders['Recipes']['id'])) ? $recipeNameHtml : ""; ?><input type="hidden" name="note<?= $lot; ?>[]" autocomplete="off" class="note-input-box" value="<?php // echo $orders['note']; ?>"/><div class="SuggestNote"></div></td>
                                        <?php
                                        $totalcheckedrow = 0;
                                        for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
                                            $disable_status = 'disabled="disabled"';
                                            foreach ($order_details_recipe as $details) {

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
                                <?php //if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) { ?>
                                <img src="<?= $site_url.'icon-dolor.png';?>" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">
                                <?php // } ?>
                                <!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i><!--span id="textbox" class="boxtext" title="Add Recipe Suggestion"><?= $this->Custom->getLangSettings('ORDER_CREATE_ADD_RECIPE', $langarray) ?></span--><input type="hidden" name="recipe<?= $lot; ?>[]" class="recipe-input-box" value=""/><?php //echo "Add Recipe"; ?><input type="hidden" name="note<?= $lot; ?>[]" autocomplete="off" class="note-input-box" value=""/><div class="SuggestNote"></div></td>
                                <td><span class="emptyrecipe">-------</span><div class="showDependentClass"></div><div class="SuggestNote"></div><input type="hidden" name="note<?= $lot; ?>[]" autocomplete="off" class="form-control note-input-box" value="0"/></td>
                                <?php
                                //$checked_status = 'disabled="disabled"';
                                for ($i = 1; $i <= $costCalcEnableCheckboxCount; $i++) {
                                    if(!empty($order_details_recipe)){
                                        foreach ($order_details_recipe as $details) {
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



