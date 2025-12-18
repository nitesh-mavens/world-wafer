<?php
use Cake\Core\Configure;
$costCalcEnableCheckboxCount = Configure::read('costCalcEnableCheckboxCount');
isset($totalLot) ? $lotCount = $totalLot : $lotCount = 1;
$user = $this->request->session()->read('Auth.User');
  $japan_id = Configure::read('japan_id');
//echo "<pre>"; print_r($costCalculator->html); 
//exit;
if(isset($costCalculator)) {
    $style = ($costCalculator->html_type == 1) ? "block" : "none";
}
else if (isset($order)) {
    $style = ($order->html_type == 1) ? "block" : "none";
}
else {
    $style = "none";
}
?>
<div class="lotTableContainer11 costCalcTool" id = "costCalcToolHtml" style = "display:<?=$style?>">
    <table id="detailprocess" class="table table-striped table-bordered table-hover dataTables-example">
        <thead>
        <th><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?>
            <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?></th>
        
        <?php if(in_array($selectedSitesUser,$japan_id)) { ?>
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
            <tr>   
            <td><select class = "tool_site form-control" name="detailAdd[tool_site_id][]">
            <?php foreach($sitesData as $k => $sdata) {
                    $site_selected = ($selectedSitesUser == $k) ? "selected" :"";
                 ?>
            <option value="<?=$k?>" <?=$site_selected?>><?php echo $sdata; ?></option>
            <?php } ?>
            </select></div>
            <td><div class="showDependentClass"></div>
            <select name="detailAdd[tool_id][]" class="form-control tool_hexid chosen-select"><option value=""></option>
            <?php foreach ($hexids as $tkey => $tvalue) {
            $selected = "";
            $val = (in_array($selectedSitesUser,$japan_id)) ? $tvalue['tool_name'] : $tvalue['hex_id'];
            ?>
            <option value="<?=$tvalue['id']?>" <?=$selected?> data-cost="<?=$tvalue['cost']?>" data-site="<?=$tvalue['site_id']?>"><?php echo $val ?></option>
            <?php } ?>
            </select>
            </td>
            <td class="cost-block"><input type="text" id = "calc_tool_cost" class="tool-cost calc_tool_cost" name="detailAdd[toolcost][]" value='' step="1" min="0"/></td>
            <td class="actions">
            <a href="javascript:void(0)"><i class="fa fa-plus addLotRowTool" data-id="recipeSelectBox" aria-hidden="true" title="Add"></i></a>
            <a href="javascript:void(0)"><i class="fa fa-copy copyLotRowTool" aria-hidden="true" title="Copy"></i></a>&nbsp;
            <a href="javascript:void(0)"><i class="fa fa-remove removeLotRowTool" aria-hidden="true" title="Remove"></i></a></td></tr>
        </tbody>
    </table>
</div>
<?php echo "<input type='hidden' id='selected_wafer_cost_calc' value=''>"; ?>