<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe[]|\Cake\Collection\CollectionInterface $recipes
 */
use Cake\Core\Configure;
$recipe_import_export_site_change_permission = Configure::read('recipe_import_export_site_change_permission');
?>
<style>
    .none{display: none;}


</style>
<?php $action = ($this->request->action!='exportData') ? "export_with_id" : "export_without_id"; ?>
<input type="hidden" id="action_value" value="<?=$action?>">
<div class="wrapper-content-inner animated fadeInRight">

    <!--div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>All Recipes
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-onlyrecipes" >
                            <thead>
                                <tr>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>

                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-recipe">
                                <?php /*
                                    $counter = 0;
                                    if(count($orders) < 0) {
//
                                        foreach ($orders as $order){
                                            ?>
                                                <tr>
                                                    <td><?php echo $order['order']['id'];?></td>
                                                    <td><?php echo $order['order']['program'];?></td>
                                                    <td><?php echo $order['order']['request_id'];?></td>
                                                    <td><?php echo $order['order']['project'];?></td>
                                                    <td><?php echo $order['order']['user']['first_name'] . ' ' . $order['order']['user']['last_name']; ?></td>
                                                    <td><?php echo $order['order']['engineer']['first_name'] . ' ' . $order['order']['engineer']['last_name']; ?></td>
                                                    <td><?= ($order['order']['expidite_flag'] == 0 ) ? "No" : "YES";?></td>
                                                    <td><?php echo $order['order']['confidential_level'];?></td>
                                                    <td><?php echo $order['order']['desired_date'];?></td>
                                                    <td><?= ($order['order']['internal_priority'] == 0) ? "Normal" : ($order['order']['internal_priority'] == 1 ? "Medium" : "High"); ?></td>
                                                    <td><?= $order['order']['shipping_to']; ?></td>
                                                    <td><?= ($order['order']['wafer_provided_by'] == 0) ? "Customer" : "TTCA Albany"; ?></td>
                                                    <td><?= $order['order']['coming_from']; ?></td>
                                                    <td><?= $order['order']['coat_check']; ?></td>
                                                    <td><?= $order['order']['WaferTypes']['wafer_type']; ?></td>
                                                    <td><?= ($order['order']['order_chargeable'] == 0) ? "No" : "Yes"; ?></td>
                                                    <td><?= $order['order']['lotid']; ?></td>
                                                    <td><?= $order['recipe']['recipe_name']; ?></td>
                                                    <td><?= $order['order_lot_detail']['lot_id']; ?></td>
                                                </tr>
                                            <?php
                                        }
                                    }  */
                                ?>



                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div-->

    <div class="row">
        <?php $disabled = 'disabled';
        if(in_array($user_role_id,$recipe_import_export_site_change_permission)){
            $disabled = '';
        }
        else { ?>
        <input type ="hidden" name = "site_id" value ="<?=$selectedSites?>">
        <?php }  ?>
        
        <div class="col-md-4 col-sm-6 col-xs-12  <?=(!empty($sheetData))?'hidden':'';?>">
            <div class="form-group height-label"><label class="col-lg-12 control-label">Select Site</label>
                <div class="col-lg-12">
                    <select name = "site_id" id = "site_id" class="form-control" <?=$disabled?>>
                    <option value = "all" >All</option>;
                        <?php foreach($sites as $key => $val) { ?>
                            <?php $sel = ($key == $selectedSites) ? "selected" : ""?>
                        <option <?php echo $sel; ?> value = <?=$key?> > <?=$val?> </option>;
                        <?php } ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('CHEMICAL_MECHANICAL_PROCESSING_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                   <!--  <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>                                    
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php $datas = $this->Custom->processParams(1);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
<!--                                    <th scope="col">Material</th>
                                    <th scope="col">Application</th>-->
                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-1">
                                <?php /*
                                    $counter = 0;
                                    if(count($orders) < 0) {
//
                                        foreach ($orders as $order){
                                            ?>
                                                <tr>
                                                    <td><?php echo $order['order']['id'];?></td>
                                                    <td><?php echo $order['order']['program'];?></td>
                                                    <td><?php echo $order['order']['request_id'];?></td>
                                                    <td><?php echo $order['order']['project'];?></td>
                                                    <td><?php echo $order['order']['user']['first_name'] . ' ' . $order['order']['user']['last_name']; ?></td>
                                                    <td><?php echo $order['order']['engineer']['first_name'] . ' ' . $order['order']['engineer']['last_name']; ?></td>
                                                    <td><?= ($order['order']['expidite_flag'] == 0 ) ? "No" : "YES";?></td>
                                                    <td><?php echo $order['order']['confidential_level'];?></td>
                                                    <td><?php echo $order['order']['desired_date'];?></td>
                                                    <td><?= ($order['order']['internal_priority'] == 0) ? "Normal" : ($order['order']['internal_priority'] == 1 ? "Medium" : "High"); ?></td>
                                                    <td><?= $order['order']['shipping_to']; ?></td>
                                                    <td><?= ($order['order']['wafer_provided_by'] == 0) ? "Customer" : "TTCA Albany"; ?></td>
                                                    <td><?= $order['order']['coming_from']; ?></td>
                                                    <td><?= $order['order']['coat_check']; ?></td>
                                                    <td><?= $order['order']['WaferTypes']['wafer_type']; ?></td>
                                                    <td><?= ($order['order']['order_chargeable'] == 0) ? "No" : "Yes"; ?></td>
                                                    <td><?= $order['order']['lotid']; ?></td>
                                                    <td><?= $order['recipe']['recipe_name']; ?></td>
                                                    <td><?= $order['order_lot_detail']['lot_id']; ?></td>
                                                </tr>
                                            <?php
                                        }
                                    }  */
                                ?>



                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ANNEAL_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-2" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                    <!-- <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->

                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>

                                    <?php $datas = $this->Custom->processParams(2);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
<!--                                    <th scope="col">Time</th>
                                    <th scope="col">Temperature</th>
                                    <th scope="col">Ambient</th>-->
                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-2">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('DIELECTRIC_FILMS_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-3" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                  <!--  <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php $datas = $this->Custom->processParams(3);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
<!--                                    <th scope="col">Thickness</th>
                                    <th scope="col">Material</th>
                                    <th scope="col">Temperature</th>
                                    <th scope="col">Process Type</th>-->
                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-3">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ION_IMPLANTATION_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-4" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                 <!--   <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->

                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php $datas = $this->Custom->processParams(4);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
<!--                                    <th scope="col">Dopant</th>
                                    <th scope="col">Dose</th>
                                    <th scope="col">Energy</th>-->
                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-4">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('LITHOGRAPHY_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-5" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>

                                <!--    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->

                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php $datas = $this->Custom->processParams(5);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
<!--                                    <th scope="col">Material</th>
                                    <th scope="col">Thickness</th>
                                    <th scope="col">Pattern Type</th>
                                    <th scope="col">Reticle</th>
                                    <th scope="col">Level</th>
                                    <th scope="col">Alignment</th>
                                    <th scope="col">Coat/Develop Only</th>-->
                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-5">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('MEASURMENT_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-6" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                 <!--   <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->

                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php $datas = $this->Custom->processParams(6);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
<!--                                    <th scope="col">Measurment Type</th>-->
                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-6">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('REACTIVE_ION_ETCHING_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-7" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                  <!--  <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->

                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php $datas = $this->Custom->processParams(11);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
<!--                                    <th scope="col">Material</th>
                                    <th scope="col">Application</th>
                                    <th scope="col">Description</th>-->
                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-7">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('WET_CHEMICAL_PROCESSING_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-8" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>

                                  <!--  <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th>-->

                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>

                                    <?php $datas = $this->Custom->processParams(12);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
                                    <!--th scope="col">Chemistry</th>
                                    <th scope="col">Application</th-->
                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-8">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('METALLIZATION_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-9" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                 <!--   <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->

                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php $datas = $this->Custom->processParams(13);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
<!--                                    <th scope="col">Material</th>
                                    <th scope="col">Thickness</th>
                                    <th scope="col">Process Type</th>
                                    <th scope="col">Application</th>-->
                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-9">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('NON_DIELECTRIC_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-10" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                   <!-- <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->

                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php $datas = $this->Custom->processParams(16);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
<!--                                    <th scope="col">Thickness</th>
                                    <th scope="col">Material</th>
                                    <th scope="col">Temperature</th>
                                    <th scope="col">Process Type</th>-->
                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-10">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--Display Bonding process type -->
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('BONDING_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-11" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                   <!-- <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->

                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php $datas = $this->Custom->processParams(19);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>

                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-11">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--Display Grinding process type -->
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('GRINDING_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-12" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                   <!-- <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->

                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php $datas = $this->Custom->processParams(20);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>

                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-12">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--Display Logistics process type -->
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('LOGISTICS_RECIPES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-13" >
                            <thead>
                                <tr>
                                    <?php if($this->request->action!='exportData'){?>
                                        <th scope="col">ID</th>
                                    <?php }?>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                   <!-- <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->

                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php $datas = $this->Custom->processParams(18);
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>

                                </tr>
                            </thead>
                            <tbody id="data-grid_processing-13">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<?= $this->Html->css('datatables.min.css') ?>
<?= $this->Html->script('datatables.min.js') ?>
<script src="https://cdn.datatables.net/scroller/2.0.0/js/dataTables.scroller.min.js"></script>
<script>
    $(document).ajaxStop(function() {
        $('.api-loading').hide();
    });
    $(document).ready(function() {
        exportTables();
    });
    $(document).on('change', '#site_id', function () {
        exportTables();
     });

    function exportTables() {
        $('.api-loading').show();
         var actionvalue = $('#action_value').val();
         var selected_site = $('#site_id').val();
         $('.dataTables-list-buttons-onlyrecipes').DataTable().clear().destroy();
         $('.dataTables-list-buttons').DataTable().clear().destroy();
         $('.dataTables-list-buttons-2').DataTable().clear().destroy();
         $('.dataTables-list-buttons-3').DataTable().clear().destroy();
         $('.dataTables-list-buttons-4').DataTable().clear().destroy();
         $('.dataTables-list-buttons-5').DataTable().clear().destroy();
         $('.dataTables-list-buttons-6').DataTable().clear().destroy();
         $('.dataTables-list-buttons-7').DataTable().clear().destroy();
         $('.dataTables-list-buttons-8').DataTable().clear().destroy();
         $('.dataTables-list-buttons-9').DataTable().clear().destroy();
         $('.dataTables-list-buttons-10').DataTable().clear().destroy();
         $('.dataTables-list-buttons-11').DataTable().clear().destroy();
         $('.dataTables-list-buttons-12').DataTable().clear().destroy();
         $('.dataTables-list-buttons-13').DataTable().clear().destroy();
        //For export All Recipes data Based on conditions
        var dataTable =  $('.dataTables-list-buttons-onlyrecipes').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "defaultContent": "---",
                "targets": '_all',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'AllRecipes',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export-all/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-onlyrecipes").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-recipe").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });


        var dataTable =  $('.dataTables-list-buttons').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "defaultContent": "---",
                "targets": '_all',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'ChemicalMechanicalProcessingRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export/1/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-1").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });

        var dataTable =  $('.dataTables-list-buttons-2').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "defaultContent": "---",
                "targets": '_all',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'AnnealRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export-two/2/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-procc").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $('#data-grid_processing-2').css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });

        var dataTable =  $('.dataTables-list-buttons-3').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "defaultContent": "---",
                "targets": '_all',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'DielectricFilmsRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export-two/3/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-compl").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-3").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });

        var dataTable =  $('.dataTables-list-buttons-4').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "defaultContent": "---",
                "targets": '_all',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'IonImplantationRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export/4/"+actionvalue+"/"+selected_site, // json datasource
                //data :
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-cancell").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-4").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });

        var dataTable =  $('.dataTables-list-buttons-5').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "defaultContent": "---",
                "targets": '_all',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'LithographyRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export-one/5/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-cancell").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-5").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });

        var dataTable =  $('.dataTables-list-buttons-6').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "defaultContent": "---",
                "targets": '_all',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'MeasurmentRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export-one/6/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-cancell").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-6").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });

        var dataTable =  $('.dataTables-list-buttons-7').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "defaultContent": "---",
                "targets": '_all',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'ReactiveIonEtchingRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export-one/11/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-cancell").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-7").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });

        var dataTable =  $('.dataTables-list-buttons-8').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "defaultContent": "---",
                "targets": '_all',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'WetChemicalProcessingRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export-new/12/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-cancell").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-8").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });

        var dataTable =  $('.dataTables-list-buttons-9').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "defaultContent": "---",
                "targets": '_all',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'MetallizationRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export-new/13/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-cancell").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-9").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });

        var dataTable =  $('.dataTables-list-buttons-10').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
                "defaultContent": "---",
                "targets": '_all',
                "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'Non-DielectricFilmsRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export-new/16/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-cancell").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-10").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });

        //Bonding recipe data-table
        var dataTable =  $('.dataTables-list-buttons-11').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
                "defaultContent": "---",
                "targets": '_all',
                "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'BondingRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export-new/19/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-cancell").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-11").css("display","none");
                },
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });

        //Grinding recipe data-table
        var dataTable =  $('.dataTables-list-buttons-12').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
                "defaultContent": "---",
                "targets": '_all',
                "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'GrindingRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export-new/20/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-cancell").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-12").css("display","none");
                },
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });

        //Logistics recipe data-table
        var dataTable =  $('.dataTables-list-buttons-13').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
                "defaultContent": "---",
                "targets": '_all',
                "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                extend: 'excel',
                filename: 'LogisticsRecipesExcel',
                action: newExportAction
                },
            ],
            ajax:{
                url : base_url + "admin/recipes/data-export-new/18/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-cancell").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-13").css("display","none");
                },
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 300,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });
    }
</script>
