<?php
isset($totalLot) ? $lotCount = $totalLot : $lotCount = 1;
$user = $this->request->session()->read('Auth.User');
if ($user['user_role_id'] != 3):
    $toolCostHeading = '<th>Tool Cost</th>';
    $emptyTableHeading = '<th></th>';
    $toolCostInputBox = '<td><input type="text" class="tool-cost" name="tool_cost' . $lotCount . '[]" size="1"/></td>';
else:
    $toolCostHeading = '';
    $emptyTableHeading = '';
    $toolCostInputBox = '';
endif;
?>
<div class="table-responsive lotTableContainer">
    <div class="tableActionBar text-right"><div class="lotLabelDiv"><div class="lotNumberContainer"><?= $this->Custom->langSettings('ORDER_LOT_TEXT', $setlanguage) ?> <span class="lotNumber"><?= $lotCount; ?></span></div></div><div class="tableAction"><button type="button" class="btn btn-info btn-md copyLotbtn" ><?= $this->Custom->langSettings('ORDER_COPY_LOT_TEXT', $setlanguage) ?></button>&nbsp;
            <?php
            if ($lotCount > 1):
                echo '<button type="button" class="btn btn-info btn-md removeLotbtn" >' . $this->Custom->langSettings('ORDER_REMOVE_LOT_TEXT', $setlanguage) . '</button></div></div>';
            else:
                echo '<button type="button" class="btn btn-info btn-md addLotbtn" >' . $this->Custom->langSettings('ORDER_ADD_LOT_TEXT', $setlanguage) . '</button></div></div>';
            endif;
            ?>
            <table class="table table-striped table-bordered table-hover dataTables-example lotTable">
                <thead>
                    <tr>
                        <th><?= $this->Custom->langSettings('ORDER_RECIPE_SLOT_TEXT', $setlanguage) ?></th>
                        <?php
                        $enableDisableRow = '';
                        for ($i = 1; $i <= 25; $i++) {
                            echo '<th>' . $i . '</th>';
                            $enableDisableRow .= '<th><label class="custom-check"><input class="slotEnableDisable" type="checkbox" id="slotEnableDisable_' . $i . '" checked="1"/><span></span></label></th>';
                        }
                        $enableDisableRow .= $emptyTableHeading;
                        echo $toolCostHeading;
                        ?>
                        <th><?= $this->Custom->langSettings('COMMON_ACTIONS', $setlanguage) ?></th>
                    </tr>

                    <tr class="uncheckAll">
                        <th><?= $this->Custom->langSettings('ORDER_ENABLE_DISABLE_TEXT', $setlanguage) ?></th><?= $enableDisableRow; ?>
                        <th><a href="javascript:void(0)"><i class="fa fa-check checkUncheckWaferRow" aria-hidden="true" title="Enable Disable All"></i></a></th>
                    </tr>

                    <tr>
                        <th><?= $this->Custom->langSettings('ORDER_WAFER_ID_TEXT', $setlanguage) ?></th>
                        <?php
                        for ($i = 1; $i <= 25; $i++) {
                            echo '<td><input type="text" class="waferInputBox" name="wafer' . $i . '[]" size="1"/></td>';
                        }
                        echo $emptyTableHeading;
                        ?>

                        <th></th>                        
                    </tr>
                </thead>
                <tbody class="sortable">
                    <tr>
                        
                        <td class="addRecipe">
<!--                            <button data-html="true" type="button" class="btn btn-primary" data-toggle="popover" data-placement="auto top" data-content="<ul><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li></ul>" data-original-title="" title="" aria-describedby="popover773406">
                                Popover on top
                            </button>-->
                            <input type="hidden" name="recipe<?= $lotCount; ?>[]" class="recipe-input-box" value="0"/><input type="hidden" name="note<?= $lotCount; ?>[]" class="note-input-box" value="0"/>Add Recipe
<!--                        <button data-html="true" type="button" class="btn btn-primary" data-toggle="popover" data-placement="auto top" data-content="<ul><li>2dfdsfsdfdsfs</li><li>2sdfsdfs</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li><li>1</li></ul>" data-original-title="" title="" aria-describedby="popover773406">
                                Popover on top
                            </button>-->
                            </td>
                                <?php
                        for ($i = 1; $i <= 25; $i++) {
                            echo '<td><label class="custom-check"><input class="slotCheckbox" type="checkbox" name="slot' . $i . '[' . $lotCount . '][1]" checked/><span></span></label></td>';
                        }
                        echo $toolCostInputBox;
                        ?>

                        <td class="actions">

                            <a href="javascript:void(0)"><i class="fa fa-check checkUncheckRow" aria-hidden="true" title="Check Uncheck All"></i></a>&nbsp;
                            <a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp;
                            <a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp;
                            <a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a>

                        </td>
                        
                        
                    </tr>
                </tbody>
            </table>
        </div>