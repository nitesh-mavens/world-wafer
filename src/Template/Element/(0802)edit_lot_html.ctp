<?php
$total_count = count($lot_count);
$lot = 1;
$objOrdersController = new \App\Controller\Admin\OrdersController;
foreach ($lot_count as $lots) {
   // echo $lots['id'];
    ?>
    <div class="table-responsive lotTableContainer">
        <div class="tableActionBar text-right"><div class="lotLabelDiv"><div class="lotNumberContainer assign-left"  <?php if($order_details[0]['order_id'] != 15) { ?>style="display:none;" <?php } ?>><span class="label label-pending assignlot"><i class="fa fa-check"></i><?php if($lots['assigned_lotid'] != "") { echo $lots['assigned_lotid']; } else { echo "Assign Lot Id"; }  ?></span><span class="assign-input-box" style="display:none;"><input class="form-control assigninglot" data-attr="<?= $lots['id'] ?>" value="<?php if($lots['assigned_lotid'] != "") { echo $lots['assigned_lotid']; } ?>" placeholder="Assign Lotid" type="text"></span></div>
                <div class="lotNumberContainer"><?= $this->Custom->langSettings('ORDER_LOT_TEXT',$setlanguage) ?>  <span class="lotNumber"><?= $lot; ?></span></div></div><div class="tableAction">
                <?php
                $user = $this->request->session()->read('Auth.User');
                if ($user['user_role_id'] != 3 && $lot == 1) {
                    ?>
                    <button type="button" class="btn btn-info btn-md" data-toggle="modal" data-target="#split<?= $lot; ?>" ><?= $this->Custom->langSettings('ORDER_VIEW_SPLITS_TEXT',$setlanguage) ?></button>&nbsp;
                    <!--<button type="button" class="btn btn-info btn-md" data-toggle="modal" data-target="#splitLot<?= $lot; ?>" >View Split Lot Wise</button>&nbsp;-->
                <?php } ?>
                <button type="button" class="btn btn-info btn-md copyLotbtn" ><?= $this->Custom->langSettings('ORDER_COPY_LOT_TEXT',$setlanguage) ?></button>&nbsp;
                <?php
                if ($lot > 1):
                    echo '<button type="button" class="btn btn-info btn-md removeLotbtn" >'.$this->Custom->langSettings("ORDER_REMOVE_LOT_TEXT",$setlanguage).'</button></div></div>';
                else:
                    echo '<button type="button" class="btn btn-info btn-md addLotbtn" >'.$this->Custom->langSettings("ORDER_ADD_LOT_TEXT",$setlanguage).'</button></div></div>';
                endif;
                ?>
                <table class="table table-striped table-bordered table-hover dataTables-example lotTable">
                    <thead>
                        <tr>
                            <th><?= $this->Custom->langSettings('ORDER_RECIPE_SLOT_TEXT',$setlanguage) ?> </th>
                            <?php
                            $enableDisableRow = '';
                            for ($i = 1; $i <= 25; $i++) {
                                echo '<th>' . $i . '</th>';
                                $enableDisableRow .= '<th><label class="custom-check"><input class="slotEnableDisable" type="checkbox" id="slotEnableDisable_' . $i . '" checked="1"/><span></span></label></th>';
                            }
                            if ($user['user_role_id'] != 3) {
                            $enableDisableRow .= '<th></th>';
                            echo '<th>Tool Cost</th>';
                            }
                            ?>
                            <th><?= $this->Custom->langSettings('COMMON_ACTIONS',$setlanguage) ?></th>
                        </tr>

                        <tr><th><?= $this->Custom->langSettings('ORDER_ENABLE_DISABLE_TEXT',$setlanguage) ?></th><?= $enableDisableRow; ?><th></th></tr>

                        <tr>
                            <th><?= $this->Custom->langSettings('ORDER_WAFER_ID_TEXT',$setlanguage) ?></th>
                            <?php
                            foreach ($wafer_details as $wafers) {
                                if ($lots['id'] == $wafers['order_lot_details_id']) {
                                    for ($i = 1; $i <= 25; $i++) {
                                        echo '<td><input type="text" value="' . $wafers['w' . $i] . '" class="waferInputBox" name="wafer' . $i . '[]" size="1"/></td>';
                                    }
                                }
                            }
                            if ($user['user_role_id'] != 3) {
                            echo '<th></th>';
                            }
                            ?>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="sortable">

    <?php if (count($order_details) > 0) {
        $recipe_number = 1;
        foreach ($order_details as $orders) {
            if ($orders['order_lot_details_id'] == $lots['id']) { 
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
                    $recipeNameHtml = '<div class="showDependentClass">'.$dependentBeforeString.$orders['Recipes']['recipe_name'].$dependentAfterString.'</div>';
                ?>
                                    <tr>
                                        <td class="addRecipe"><input type="hidden" name="recipe<?= $lot; ?>[]" class="recipe-input-box" value="<?php echo $orders['recipe_id']; ?>"/><?php echo (!empty($orders['Recipes']['recipe_name'])) ? $recipeNameHtml : "Add Recipe"; ?><input type="hidden" name="note<?= $lot; ?>[]" class="note-input-box" value="<?php echo $orders['note']; ?>"/></td>

                                        <?php
                                        for ($i = 1; $i <= 25; $i++) {
                                            $checked = ($orders['s' . $i] == 1) ? "checked" : "";
                                            echo '<td><label class="custom-check"><input class="slotCheckbox" ' . $checked . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                                        }
                                        if ($user['user_role_id'] != 3) {
                                            echo '<td><input type="text" class="tool-cost" name="tool_cost'.$lot.'[]" value="'.$orders["tool_cost"].'" size="1"/></td>';
                                        }
                                        ?>
                                        <td class="actions">

                                            <a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp;
                                            <a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp;
                                            <a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a>

                                        </td>
                                    </tr>
                <?php $recipe_number++;
            }
        }
    } else {
        $recipe_number = 1; ?>
                            <tr>
                                <td class="addRecipe"><input type="hidden" name="recipe<?= $lot; ?>[]" class="recipe-input-box" value=""/><?php echo "Add Recipe"; ?><input type="hidden" name="note<?= $lot; ?>[]" class="note-input-box" value=""/></td>

        <?php
        for ($i = 1; $i <= 25; $i++) {
            echo '<td><label class="custom-check"><input class="slotCheckbox" type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
        }
        ?>
                                <td class="actions">

                                    <a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp;
                                    <a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp;
                                    <a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a>

                                </td>
                            </tr>
        <?php $recipe_number++;
    } ?>
                    </tbody>
                </table>
            </div>
    <?php $lot++;
} ?>