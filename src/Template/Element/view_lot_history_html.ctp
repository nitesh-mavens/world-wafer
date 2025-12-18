<?php
use Cake\Core\Configure;

//pr($lot_count);
$total_count = count($lot_count);
//pr($lot_count_history);
$total_count_history = count($lot_count_history);
$lot = 1;
$objOrdersController = new \App\Controller\Admin\OrdersController;
$totalprice =  $perlotcost = $totalprice_history = 0;
//pr($lot_count); pr($order_details); die;
$tiaSite = Configure::read('tia_site_id');
$markupSite = Configure::read('markup_site_id');$markupSiteValue = Configure::read('markup_site_value');
$wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
$round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
$round_down_cost_included_site_id = Configure::read('round_down_cost_included_site_id');
$discount_included_site_id = Configure::read('discount_included_site_id');
$wafer_count_discount_case = Configure::read('wafer_count_discount_case');
$wafer_cost_not_included_site_id_string = implode(",",$wafer_cost_not_included_site_id);
$round_up_cost_included_site_id_string = implode(",",$round_up_cost_included_site_id);
$round_down_cost_included_site_id_string = implode(",",$round_down_cost_included_site_id);
$markupSiteValueString = json_encode($markupSiteValue);
//$wafer_count_discount_case = json_encode($wafer_count_discount_case);
$discountWaferCount = Configure::read('discount_wafer_count');
$discountSiteValue = Configure::read('discount_site_value');
$discountSiteValueString = json_encode($discountSiteValue);
$discount_included_site_id_string = implode(",",$discount_included_site_id);
$tia_site_id_string = implode(",",$tiaSite);
$markupSiteString = implode(",",$markupSite);
$countable_mark_up_cost = 0;
$tia_markup_desc = 0;
$desc_sign = "";
$subTotalCost = $subTotalCostHistory = 0;
$totoal_count = 0;
$totoal_count_key = '';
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
                        for ($i = 1; $i <= 25; $i++) {
                            echo '<th>' . $i . '</th>';
                            $enableDisableRow .= '<th><label class="custom-check"><input disabled="disabled" class="slotEnableDisable" type="checkbox" id="slotEnableDisable_' . $i . '" checked="1"/><span></span></label></th>';
                        }
                        //if($this->request->params['action']!="prints"){
                        echo '<th class="th_imec">' . $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_EUV_TIME', $langarray) . '</th><th class="th_not_imec">'.$this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray).'</th><th>Tool Name</th><th>'.$this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray).'</th><th class="th_not_imec">'.$this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray).'</th><th class="th_imec">' . $this->Custom->getLangSettings('TOOL_FIELD_COST_OPERATION',$langarray) . '</th>';
                    //}
                        ?>
                        <!--<th>Action</th>-->
                    </tr>

                    <!--<tr><th>Enable/Disable</th><?//= $enableDisableRow; ?><th></th></tr>-->

                    <tr>
                        <th><?= $this->Custom->getLangSettings('ORDER_WAFER_ID_TEXT',$langarray) ?></th>
                        <?php
                        //pr($wafer_details);
                        foreach($wafer_details_history as $j=>$wafers)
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
                        }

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
                            if($order_detail['order_lot_details_id'] == $lot_count[$k]['id']){
                                $current_lot[] =  $order_detail['id']; 
                            }
                        }
                    }
                    
                    $history_lot = array();
                    
                    if(count($order_details_history) > 0){
                        foreach($order_details_history as $orders){
                            //pr($orders);
                            if($orders['order_lot_details_id'] == $lots['id']){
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
                        for ($i = 1; $i <= 25; $i++) {
                            echo '<th>' . $i . '</th>';
                            $enableDisableRow .= '<th><label class="custom-check"><input disabled="disabled" class="slotEnableDisable" type="checkbox" id="slotEnableDisable_' . $i . '" checked="1"/><span></span></label></th>';
                        }
                        //if($this->request->params['action']!="prints"){
                        echo '<th class="th_imec">' . $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_EUV_TIME', $langarray) . '</th><th class="th_not_imec">'.$this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray).'</th><th>Tool Name</th><th>'.$this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray).'</th><th class="th_not_imec">'.$this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray).'</th><th class="th_imec">' . $this->Custom->getLangSettings('TOOL_FIELD_COST_OPERATION',$langarray) . '</th>';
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
                    {   $routeId = $toolName = $toolNamesss = '';
                        
                        if(!$orders['Recipes']['recipe_name']){
                            $recipe_name = $this->Html->link(__($orders['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orders['Recipes']['id'],$order_details_history[0]['order_id']], array('class' => 'suggestedRecipe'));
                        }else{
                            $recipe_name = $this->Html->link(__($orders['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orders['Recipes']['id'],$order_details_history[0]['order_id']], array('class' => 'suggestedRecipe'));
                        }
                        
                    }
                    else
                    {
                        $routeId = $toolName = $toolNamesss = '';
                        //if(isset($orders['Recipes']['routeid']) && $this->request->params['action']!="prints")
                        if(isset($orders['Recipes']['recipeid']))
                        {
                            $routeId = $orders['Recipes']['recipeid'];
                            $toolName = isset($orders['Recipes']['Tools']['hex_id']) ? $orders['Recipes']['Tools']['hex_id'] : "";
                            
                            $toolNamesss = isset($orders['Recipes']['Tools']['tool_name']) ? $orders['Recipes']['Tools']['tool_name'] : "";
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
                        for ($i = 1; $i <= 25; $i++) {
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
                        echo '<td>'.$toolNamesss.'</td><td>'.$toolName.'</td><td>'.$routeId.'</td>';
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
                    {   $routeId = $toolName = $toolNamesss = '';
                        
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
<?php $lot++; 
        }
    }
}


?>

<?php
if($order_history['wafer_provided_by'] == 0){
        $wafer_cost_history = 0;
        $total_wafer_cost_history = 0;
        $markup_wafer_cost_history = 0;
    }else{
        $wafer_cost_history =  $order_history['wafer_cost'];
        $total_wafer_cost_history = $order_history['wafer_cost']*$order_history['wafer_count'];
        
        $markup_wafer_cost_history = ($total_wafer_cost_history * $markupSiteValue[$order_history['site_id']])/100;
        $markup_wafer_cost_history = number_format($markup_wafer_cost_history,2,".","");
    }
        $wafer_site_id_history = $order_history['wafer_provided_by'];
        $order_wafer_cost_history[$wafer_site_id_history] = $total_wafer_cost_history;
        $finalHistory = array(); $pre_cost_history = 0;

        
    if(!empty($site_processingcost_history)){
    // foreach($site_processingcost as $key=>$cost){
    foreach($site_processingcost_history as  $key=>$orderdetail){

            $pre_cost_history =  $finalHistory[$orderdetail['site_id']]['totalProcesCost']??0;
            if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                $pre_markup = $finalHistory[$orderdetail['site_id']]['mark_up']??0;
            }else{
                if($orderdetail['site_id'] == $wafer_site_id_history) {
                    $pre_markup = $finalHistory[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost_history;
                }
                else {
                    $pre_markup = $finalHistory[$orderdetail['site_id']]['mark_up']??0; 
                }
            }
            if(isset($orderdetail['enabled_slots'])) {
                /** commented as all tia recipes will get discount */
            //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order_history['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
            if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                $finalHistory[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost_history+($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']));            
                $finalHistory[$orderdetail['site_id']]['totalProcesCost'] = $pre_cost_history+(($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100);
            } 
            else{
                $finalHistory[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost_history+$orderdetail['total_slots_cost']);
            }
            if($orderdetail['site_id'] == 3){
                $orderdetail['tool_cost'] = $orderdetail['tool_cost'] + 1;
                $finalHistory[$orderdetail['site_id']]['totalProcesCost'] = ($orderdetail['tool_cost'] * 1320);
                $finalHistory[$orderdetail['site_id']]['imec_euv'] = $orderdetail['imec_euv'];
                $finalHistory[$orderdetail['site_id']]['imec_euv_lt'] = $orderdetail['imec_euv_lt'];
                $finalHistory[$orderdetail['site_id']]['imec_tem'] = $orderdetail['imec_tem'];
                $finalHistory[$orderdetail['site_id']]['imec_tem_lt'] = $orderdetail['imec_tem_lt'];
                $finalHistory[$orderdetail['site_id']]['imec_processing_lt'] = $orderdetail['tool_cost'];
                

            }
            $finalHistory[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];
            if (in_array($orderdetail['site_id'], $markupSite)) {
                if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                    /** commented as all tia recipes will get discount */
                    //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order_history['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                    if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $finalHistory[$orderdetail['site_id']]['mark_up'] = $pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100);
                    }else{
                        $finalHistory[$orderdetail['site_id']]['mark_up'] = $pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100);
                    }
                }else{
                    /** commented as all tia recipes will get discount */
                    //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order_history['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                    if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $result = ($pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100));
                    }else{
                        $result = ($pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100));
                    }                            
                    
                    $finalHistory[$orderdetail['site_id']]['mark_up'] = $result;
                }
            }else{
                $finalHistory[$orderdetail['site_id']]['mark_up'] = 0;
            }
            $finalHistory[$orderdetail['site_id']]['tool_cost'] = $orderdetail['tool_cost'];
            $finalHistory[$orderdetail['site_id']]['site_name'] = $orderdetail['site_name'];
            $finalHistory[$orderdetail['site_id']]['markupLabel'] = (in_array($orderdetail['site_id'],$tiaSite)) ? "Management Cost": "Markup Cost";
            $finalHistory[$orderdetail['site_id']]['markupVal'] = $markupSiteValue[$orderdetail['site_id']];
        }
        }

        $j = 1; $total_process_cost_history = array(); $total_markup_history = array(); $total_cost_history = array();
        foreach ($finalHistory as  $k => $value) {
            $total_process_cost_history[$k] = $value['totalProcesCost'];
            $total_cost_history[$k] = $value['totalProcesCost'];
            
            if($value['mark_up'] > 0){
                if(!in_array($k,$wafer_cost_not_included_site_id)){
                    $total_markup_history[$k] =  (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id) ? (int)$value['mark_up']:$value['mark_up']);
                }else{
                    $total_markup_history[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (int)$value['mark_up'];
                }
                if(isset($total_cost_history[$k])){
                    $total_cost_history[$k] = in_array($k,$tiaSite) ? ((int)$total_cost_history[$k] + (int)$value['mark_up']) : ($total_cost_history[$k] + $value['mark_up']); 
                }else{
                    $total_cost_history[$k] = $total_markup_history[$k];
                }
            }
            if(!in_array($k,$wafer_cost_not_included_site_id)){
                if($k == $wafer_site_id_history) {
                $total_cost_history[$k] += $total_wafer_cost_history;
                }
                $total_process_cost_history[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
            }else{
                $total_process_cost_history[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
            }
            $j++;
        }
    } 

    /** EOC - cost data for history record */   


    /** BOC - cost data for current record */
    if($order['wafer_provided_by'] == 0){
        $wafer_cost = 0;
        $total_wafer_cost = 0;
        $markup_wafer_cost = 0;
    }else{
        $wafer_cost =  $order['wafer_cost'];
        $total_wafer_cost = $order['wafer_cost']*$order['wafer_count'];
        
        $markup_wafer_cost = ($total_wafer_cost * $markupSiteValue[$order['site_id']])/100;
        $markup_wafer_cost = number_format($markup_wafer_cost,2,".","");
    }
        $wafer_site_id = $order['wafer_provided_by'];
        $order_wafer_cost[$wafer_site_id] = $total_wafer_cost;
        $final = array(); $pre_cost = 0;

    if(!empty($site_processingcost)){
    // foreach($site_processingcost as $key=>$cost){
    foreach($site_processingcost as  $key=>$orderdetail){
            //$enabled_lots = isset($cost['enabled_lots']) ? $cost['enabled_lots'] : 0;
            $pre_cost =  $final[$orderdetail['site_id']]['totalProcesCost']??0;
            if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0;
            }else{
                if($orderdetail['site_id'] == $wafer_site_id) {
                    $pre_markup = $final[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost;
                }
                else {
                    $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0; 
                }
            }
            if(isset($orderdetail['enabled_slots'])) {
                /** commented as all tia recipes will get discount */
            //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
            if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']));            
                $final[$orderdetail['site_id']]['totalProcesCost'] = $pre_cost+(($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100);
            } 
            else{
                $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+$orderdetail['total_slots_cost']);
            }
            if($orderdetail['site_id'] == 3){
                $orderdetail['tool_cost'] = $orderdetail['tool_cost'] + 1;
                $final[$orderdetail['site_id']]['totalProcesCost'] = ($orderdetail['tool_cost'] * 1320);
                $final[$orderdetail['site_id']]['imec_euv'] = $orderdetail['imec_euv'];
                $final[$orderdetail['site_id']]['imec_euv_lt'] = $orderdetail['imec_euv_lt'];
                $final[$orderdetail['site_id']]['imec_tem'] = $orderdetail['imec_tem'];
                $final[$orderdetail['site_id']]['imec_tem_lt'] = $orderdetail['imec_tem_lt'];
                $final[$orderdetail['site_id']]['imec_processing_lt'] = $orderdetail['tool_cost'];


            }
            $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];
            if (in_array($orderdetail['site_id'], $markupSite)) {
                if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                    /** commented as all tia recipes will get discount */
                    //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                    if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100);
                    }else{
                        $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100);
                    }
                }else{
                    /** commented as all tia recipes will get discount */
                    //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                    if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $result = ($pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100));
                    }else{
                        $result = ($pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100));
                    }                            
                    
                    $final[$orderdetail['site_id']]['mark_up'] = $result;
                }
            }else{
                $final[$orderdetail['site_id']]['mark_up'] = 0;
            }
            $final[$orderdetail['site_id']]['tool_cost'] = $orderdetail['tool_cost'];
            $final[$orderdetail['site_id']]['site_name'] = $orderdetail['site_name'];
            $final[$orderdetail['site_id']]['markupLabel'] = (in_array($orderdetail['site_id'],$tiaSite)) ? "Management Cost": "Markup Cost";
            $final[$orderdetail['site_id']]['markupVal'] = $markupSiteValue[$orderdetail['site_id']];
            


        }
    }

        $i = 1; $total_process_cost = array(); $total_markup = array(); $total_cost = array();
        foreach ($final as  $k => $value) {
            $total_process_cost[$k] = $value['totalProcesCost'];
            $total_cost[$k] = $value['totalProcesCost'];
            
            if($value['mark_up'] > 0){
                if(!in_array($k,$wafer_cost_not_included_site_id)){
                    $total_markup[$k] = $value['mark_up'];
                }else{
                    $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id) ? (int)$value['mark_up']:$value['mark_up']);
                }
                if(isset($total_cost[$k])){
                    $total_cost[$k] = in_array($k,$tiaSite) ? ((int)$total_cost[$k] + (int)$value['mark_up']) : ($total_cost[$k] + $value['mark_up']); 
                }else{
                    $total_cost[$k] = $total_markup[$k];
                }
            }
            if(!in_array($k,$wafer_cost_not_included_site_id)){
                if($k == $wafer_site_id) {
                $total_cost[$k] += $total_wafer_cost;
                }
                $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
            }else{
                $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
            }
            $i++;
        }
    } 
   ?>
 <?php  foreach($sites as $r=>$site){
        //echo $r;
        
        ?>
     <div class="col-sm-3 text-right pull-right" id = "site<?php echo $r?>">
    <?php if(isset($final[$r]))  { 
        $lot_turn_text = '';
        $val = $final[$r];
         ?>
        
    <?php if(in_array($r,$tiaSite) && $tiaMarkup !== 0){ ?>
        <span class = "deletedrow">
            <?php } ?>
     <?php if(isset($order_wafer_cost_history[$r])){ 
            echo $val['site_name']." Wafer Cost : ".$val['currency_symbol'].$order_wafer_cost_history[$r];
                echo "<br>";
            }
            if($r == '3'){
                echo $val['site_name'] . " EUV Time (". $val['imec_euv_lt'] .") : " . $val['currency_symbol'] . $val['imec_euv'];
                echo "<br>";
                echo $val['site_name'] . " TEM (". $val['imec_tem_lt'] .") : " . $val['currency_symbol'] . $val['imec_tem'];
                echo "<br>";
                echo $val['site_name']." Processing Cost(".$val['imec_processing_lt']." LT) : ".$val['currency_symbol'].$val['totalProcesCost'];
                echo "<br>";
            }else{
                echo $val['site_name'] . " Processing Cost : " . $val['currency_symbol'] . $val['totalProcesCost'];
                echo "<br>";
            }
            if(in_array($r,$tiaSite) && $tiaMarkup !== 0){
                echo $val['site_name']." ".$val['markupLabel']." Updated: ".$val['currency_symbol'].$tiaMarkup;
                echo "<br>";
                echo $val['site_name']." ".$val['markupLabel']." ".$val['markupVal']. " % Old: ".$val['currency_symbol'].$val['mark_up'];
                echo "<br>";
            }
            else {
            if ($r != '3') {    
            echo $val['site_name']." ".$val['markupLabel']." ".$val['markupVal']. " % : ".$val['currency_symbol'].$val['mark_up'];
                echo "<br>";
            }
            } ?>

           <?php if(in_array($r,$tiaSite) && $tiaMarkup !== 0){ ?>
        <span class = "deletedrow">
            <?php } ?>
       <?php } ?>

    <?php if(isset($finalHistory[$r]))  { 
         $valHis = $finalHistory[$r];
        ?>
    <?php if(isset($final[$r]) && ($finalHistory[$r] !== $final[$r]))  { ?>
    <span class = "deletedrow">
           <?php if(isset($order_wafer_cost_history[$r])){ 
            echo $valHis['site_name']." Wafer Cost : ".$valHis['currency_symbol'].$order_wafer_cost_history[$r];
                echo "<br>";
            }
            if ($r == '3') {
                if($val['imec_euv'] !== $valHis['imec_euv']){

                    echo $valHis['site_name'] . " EUV Time(".$valHis['imec_euv_lt'].") : " . $valHis['currency_symbol'] . $valHis['imec_euv'];
                    echo "<br>";
                }
                if($val['imec_tem'] !== $valHis['imec_tem']){
                    echo $valHis['site_name'] . " TEM (" . $valHis['imec_tem_lt'] . ") : " . $valHis['currency_symbol'] . $valHis['imec_tem'];
                    echo "<br>";
                }
                echo $val['site_name']." Processing Cost(".$valHis['imec_processing_lt']." LT) : ".$val['currency_symbol'].$val['totalProcesCost'];
                echo "<br>";
            }else{
                echo $val['site_name'] . " Processing Cost : " . $val['currency_symbol'] . $val['totalProcesCost'];
                echo "<br>";
            }
              if ($r != '3') {
            echo $valHis['site_name']." ".$valHis['markupLabel']." ".$valHis['markupVal']. "% : ".$valHis['currency_symbol'].$valHis['mark_up'];
                echo "<br>"; ?>
                <?php } ?>
</span>
        <?php } 

        else { 
           if($finalHistory[$r] !== $final[$r]){
            ?>
        <span class = "deletedrow">
           <?php if(isset($order_wafer_cost_history[$r])){ 
            echo $valHis['site_name']." Wafer Cost : ".$valHis['currency_symbol'].$order_wafer_cost_history[$r];
                echo "<br>";
            }
            if ($r == '3') {
                echo $valHis['site_name'] . " EUV Time() : " . $valHis['currency_symbol'] . $valHis['imec_euv'];
                echo "<br>";
                echo $valHis['site_name'] . " TEM (" . $valHis['imec_tem_lt'] . ") : " . $valHis['currency_symbol'] . $valHis['imec_tem'];
                echo "<br>";


            }

            echo $valHis['site_name']." Processing Cost : ".$valHis['currency_symbol'].$valHis['totalProcesCost'];
                echo "<br>";
            if ($r != '3') {        
            echo $valHis['site_name']." ".$valHis['markupLabel']." ".$valHis['markupVal']. "%: ".$valHis['currency_symbol'].$valHis['mark_up'];
                echo "<br>"; ?>
            <?php  } ?>    
    </span>
     <?php  } }

    } ?>

     <?php ?>
    </div>

<?php unset($final[$r]); 

} ?>
<?php /* //if($this->request->params['action']=="prints"){ 
echo "<p class='ordertotaldetails'>";
 $waferCost = 0;
 if ($order->wafer_type) {
    echo $this->Custom->getLangSettings('ORDER_WAFER_COST_FIELD', $langarray) . ": $";
    echo $waferCost = $order->wafer_count * $order->wafer_cost;
    echo '<br>';
}
//pr($order_history);
 $waferCost_history = 0;
 if ($order_history->wafer_type && ($order_history->wafer_type != $order->wafer_type)) {
         ?>
<span class="deletedrow"><?php
    echo $this->Custom->getLangSettings('ORDER_WAFER_COST_FIELD', $langarray) . " - Old: $";
    echo $waferCost_history = $order_history->wafer_count * $order_history->wafer_cost;
    echo '<br>';
    ?>
    </span>
<?php
}else if($order_history->wafer_type){
    $waferCost_history = $order_history->wafer_count * $order_history->wafer_cost;
}
if($waferCost != $waferCost_history){?>
<span class="deletedrow"><?php
    echo $this->Custom->getLangSettings('ORDER_WAFER_COST_FIELD', $langarray) . " - Old: $";
    echo $waferCost_history = $order_history->wafer_count * $order_history->wafer_cost;
    echo '<br>';
    ?>
    </span>    

<?php }


$totalcost = $totalprice + $waferCost;
$totalcost_history = $totalprice_history + $waferCost_history;
$markup = ($totalcost * 5)/100;
$markup_history = ($totalcost_history * 5)/100;
$ordertotalcost = $totalcost + $markup;
$ordertotalcost_history = $totalcost_history + $markup_history;
echo "Processing Cost : $".$totalprice;
echo "<br>";
if($totalprice_history != $totalprice){
    ?>
<span class="deletedrow"><?php 
    echo "Processing Cost -Old: $".$totalprice_history;
    echo "<br>";?>
    </span>
<?php
}

//echo "Order Cost : $".$totalcost;
//echo "<br>";
echo "Mark Up 05% : $".$markup;
echo "<br>";
if($markup_history != $markup){
    ?>
<span class="deletedrow"><?php 
    echo "Mark Up 05% -Old: $".$markup_history;
    echo "<br>";?>
    </span>
<?php
}

echo "Order Total Cost : $".$ordertotalcost;
echo "</br>";
if($ordertotalcost_history != $ordertotalcost){
    ?>
<span class="deletedrow"><?php 
    echo "Order Total Cost -Old: $".$ordertotalcost_history; ?>
    </span>
    <?php echo "</p>";?>
<?php
}?>
<?php */ ?>
<div class="clearfix"></div>
<div class="row">  
    <div class="col-lg-12"> <div class="monitor"><span class="monitor-y"><i class="fa fa-square" aria-hidden="true"></i> Replaced</span> <span class="monitor-r"><i class="fa fa-square" aria-hidden="true"></i> Changed Value and delete row</span> <span class="monitor-b"><i class="fa fa-square" aria-hidden="true"></i> New Row Added</span></div></div>

</div>
<?php
//echo "Order Total Cost : $".$totalprice + $wafercost."</p>"; 
//} ?> 
