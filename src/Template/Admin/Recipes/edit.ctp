<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 */
use Cake\Core\Configure;
$checked = ($recipe->virtual_recipe == 1) ? "checked" : "";
$recipe_site_change_permission = Configure::read('recipe_site_change_permission');
$recipe_name_change_permission = Configure::read('recipe_name_change_permission');
$recipenamechangepermission = implode(',', $recipe_name_change_permission);
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('RECIPE_VIEW_TITLE_EDIT', $langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($recipe, ['class' => 'form-horizontal', 'id' => 'commentForm']) ?>
                    <input type="hidden" name="japan_id" id="japan_id" value="<?= $japanids; ?>">
                    <input type="hidden" name="imec_id" id="imec_id" value="<?= $imec_ids; ?>"> 
                    <input type="hidden" name="userroleid" id="userroleid" value="<?= $user_role_id; ?>">
                    <input type="hidden" name="recipe_name_change_permission" id="recipe_name_change_permission" value="<?= $recipenamechangepermission; ?>">
                    <!--<input type="hidden" name="refer_url" value="<?= $refer_url; ?>">-->

                    <div class="row">
                        <div class="col-md-8">
                                <div class="row">   

                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('VIRTUAL_RECIPES', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('VIRTUAL_RECIPES', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $checked ?> name="virtual_recipe" id="virtual-recipe" order_id ="" class=""><span></span><?= $this->Custom->getLangSettings('VIRTUAL_HEADING', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('VIRTUAL_HEADING', $textlangarray) ?> ?</label></div></div>
                            </div>
                        </div>
                        <?php 
                        $disabled = 'disabled';
                        if(in_array($user_role_id,$recipe_site_change_permission)){
                            $disabled = '';
                        }
                        ?>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?><span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','id' => 'site-id','options' => $sites, 'class' => 'form-control','value' => $selectedSites, 'label' => false,'disabled'=>$disabled]); ?></div>
                                <input type="hidden" name="site_id" id="siteactualval" value="<?= $selectedSites ?>">
                            </div>
                        </div>
                        <?php if(in_array($selectedSites, $japan_id)){
                                if($checked){
                                    $readonly = "readonly";
                                }else{
                                    $readonly = "";
                                }
                                
                            } 
                            else {
                                if(in_array($user_role_id,$recipe_name_change_permission )){
                                    $readonly = "";
                                }else{
                                    $readonly = "readonly";
                                }
                                
                            }?>
                        <div class="col-md-6 col-sm-6 col-xs-12" id="recipe_name_field">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME', $langarray) ?>
                                    <?php $languageSetting = $this->viewVars['lang_record']; ?>
                                    <span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('recipe_name', ['readonly'=> $readonly,'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                        <?php 
                            $display = "inline-block";
                            if($checked){
                                $display = "none";
                            }elseif(in_array($selectedSites, $japan_id)){
                                $display = "none";
                            } 
                        
                        ?>
                        <div class="col-md-6 col-sm-6 col-xs-12" id="recipeidfield" style="display:<?= ($checked) ? "none":"inline-block"; ?>">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ID', $langarray) ?>
                                    <span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('recipeid', ['type' => 'text', 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                        <input type="hidden" name="logical_recipe" id="logical_recipe" value="<?= $recipe->recipeid; ?>">
                       <div class="col-md-6 col-sm-6 col-xs-12" id="routeidfield" style="display:<?= $display; ?>">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID', $langarray) ?>
                                    <span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('routeid', ['type' => 'text', 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-12" id="pdidfield">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('pd_id', ['type' => 'text', 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-4 col-xs-12 process_step" style="display:<?= (in_array($selectedSites, $japan_id) == true)?"inline-block":"none"; ?>">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP', $langarray) ?>
                                    
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('process_step', ['type' => 'text', 'class' => 'form-control', 'label' => false, 'required' => 'false']); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-4 col-xs-12 work_order" style="display:<?= (in_array($selectedSites, $japan_id) == true)?"inline-block":"none"; ?>">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER', $langarray) ?>
                                    
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('work_order', ['type' => 'text', 'class' => 'form-control', 'label' => false, 'required' => 'false']); ?></div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12" id="costfield" style="display:<?= ($checked) ? "inline-block" : "none"; ?>">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?>
                               <span class="star">*</span>

                                <?= $this->Custom->getLangSettings('TOOL_FIELD_COST', $textlangarray) ?>
                           </label>
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <span class="input-group-addon currency-sign"><?= $currencySymbol ?></span>
                                    <?php echo $this->Form->control('virtual_cost', ['placeholder' => 'Please enter cost in number.', 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                                    </div>
                            </div>

                        </div>
                       
                        
                        <!--div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group height-label"><label class="col-lg-12 control-label">
                             
<?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE', $langarray) ?>
                                </label>
                            <div class="col-lg-12"> <?php echo $this->Form->control('recipe_dependent', ['options' => $recipeDepds + $related_recipe, 'multiple' => 'multiple', 'class' => 'chosen-select', 'label' => false, 'required' => false, 'default' => array_keys($related_recipe)]); ?>
                          </div>
                        </div>
                        </div>
                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group height-label"><label class="col-lg-12 control-label">
<?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NEEDED_AFTER', $langarray) ?></label>
                            <div class="col-lg-12"> <?php echo $this->Form->control('recipe_after_dependent', ['options' => $recipeDepds + $after_related_recipe, 'multiple' => 'multiple', 'class' => 'chosen-select', 'label' => false, 'required' => false, 'default' => array_keys($after_related_recipe)]); ?>
                          </div>
                        </div>
                        </div-->
                      <!-- <div class="col-md-4 col-sm-12 col-xs-12" id="equipment_recipe_name_field" style="display:<?= ($checked) ? "none" : "inline-block"; ?>">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('EQUIPMENT_RECIPE_NAME', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('EQUIPMENT_RECIPE_NAME', $textlangarray) ?>
                                    </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('equipment_recipe_name', ['class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div> -->

                        <?php /*                            
                        <div class="col-md-6 col-sm-12 col-xs-12 operation_name_div">
                            <div class="form-group">
                                <label class="col-lg-12 control-label">
                                    <?php 
                                        echo $this->Custom->getLangSettings('RECIPIE_FIELD_OPERATION_NAME', $langarray); ?>
                                        <span class="star">*</span>
                                        <?php echo $this->Custom->getLangSettings('RECIPIE_FIELD_OPERATION_NAME', $textlangarray);
                                    ?>
                                    
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('operation_name', ['placeholder' => 'Operation Name', 'class' => 'form-control operation_name', 'label' => false, 'value' => $recipe->operation_name, 'required' => false]); ?></div>
                            </div>
                        </div>
                          */  ?>
                        
                        <div class="col-md-6 col-sm-12 col-xs-12 spec_temp_name_div" style="display:<?= (in_array($selectedSites, $imec_id) == true)? "inline-block" : "none";?>">
                            <div class="form-group">
                                <label class="col-lg-12 control-label">
                                    <?php 
                                        echo $this->Custom->getLangSettings('RECIPIE_FIELD_SPEC_TEMP_NAME', $langarray); ?>
                                        <span class="star">*</span>
                                        <?php echo $this->Custom->getLangSettings('RECIPIE_FIELD_SPEC_TEMP_NAME', $textlangarray);
                                    ?>
                                    
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('spec_temp_name', ['placeholder' => 'Spec Temp Name', 'class' => 'form-control spec_temp_name', 'label' => false,  'value' => $recipe->spec_temp_name, 'required' => false]); ?></div>
                            </div>
                        </div>

                        
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
<?= $this->Custom->getLangSettings('RECIPE_FIELD_DESCRIPTION', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_DESCRIPTION', $textlangarray) ?>

                                </label>
                                <div class="col-lg-12">
<?php echo $this->Form->control('description', ['type' => 'textarea', 'class' => 'form-control m-b', 'label' => false, 'required' => false]); ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group"><label class="col-lg-12 control-label">

                                <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NOTE', $langarray) ?>
                                <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NOTE', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12">
                                <?php echo $this->Form->control('recipe_note', ['type' => 'textarea', 'class' => 'form-control m-b', 'label' => false, 'required' => false]); ?>
                                </div>

                            </div>
                        </div>


                        
                        
                        <div class="col-md-6 col-sm-6 col-xs-12 recipe_type" <?php if ($recipe_type != "show") { ?> style="display:none"<?php } ?>>
                            <div class="form-group"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE', $langarray) ?>
                                <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('recipe_type', ['options' => array('1' => 'BEOL' , '2' => 'BOTH','0' => 'FEOL' ), 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                        


                        
                        
                        <div class="col-md-6 col-sm-6 col-xs-12" style="display:none">
                            <div class="form-group"><label class="col-lg-12 control-label">
<?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION', $langarray) ?>
                                    <span class="star">*</span>
                                     <?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['options' => $businessUnits,'value' => $recipe['business_unit_id'], 'class' => 'form-control select_business', 'label' => false, 'empty' => 'Please Select', 'required' => false]); ?></div>
                            </div>
                        </div>



                        <!--div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group department_drop">
     <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT', $langarray) ?>
     <span class="star">*</span></label><div class="col-lg-12"><?php echo $this->Form->control('department_id', ['options' => $departments, 'class' => 'form-control department_id', 'label' => false, 'empty' => 'Please Select', 'required' => false]); ?></div>
                        </div>
                        </div-->







                        <?php 
                        $disabledmulti = 'disabled="disabled"';
                        $readonlymulti = 'readonly'; 
                        $multilayer_view = Configure::read('multilayer_manage_access');
                        if($multilayer_view = 1){
                        if(in_array($user_role_id, Configure::read('multilayer_access'))) { 
                            $disabledmulti = ''; $readonlymulti = '';
                        }?>
                        
                        <div style = "display:none"></div>
                        <div class="col-md-6 col-sm-6 col-xs-12 custom-checkbox">
                            <div class="form-group height-label checkbox-height">
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input <?= $disabledmulti; ?> type="checkbox"  name="is_multilayer" value="1" <?php echo ($recipe->is_multilayer==1)?'checked="checked"':'';?> class="multilayer"><span></span><?= $this->Custom->getLangSettings('RECIPE_FIELD_IS_MULTILAYER',$langarray) ?></label></div></div>
                            </div>
                        </div>


                        <!-- <div class="col-md-4 col-sm-6 col-xs-12" style="display:<?php echo $disp;?>">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('RECIPE_FIELD_IS_MULTILAYER', $langarray) ?>
                                <?= $this->Custom->getLangSettings('RECIPE_FIELD_IS_MULTILAYER', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><div class="input checkbox">
                                    <label class="custom-check">
                                    <?php echo $this->Form->checkbox('is_multilayer', ['label' => true, 'class' => 'mar-left']); ?> <span></span>Is Multi Layer</label>
                                </div></div>
                            </div>
                        </div> -->
                        <?php $countShow = ($recipe->is_multilayer==1) ? 'block':'none' ?>
                        <div class="col-md-6 col-sm-6 col-xs-12 recipecount" style = "display:<?php echo $countShow ?>">
                            <div class="form-group"><label class="col-lg-12 control-label">

                                <?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER', $langarray) ?>
                                <?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12">
                                <?php echo $this->Form->control('recipe_count', ['type' => 'number', 'min' => '0' ,'class' => 'form-control m-b','readonly' => $readonlymulti,'label' => false, 'required' => false]); ?>
                                </div>

                            </div>
                        </div>
                       <?php } ?>
                                <div class="col-md-6 col-sm-6 col-xs-12" style="display:none">
                                                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('RECIPE_FIELD_WITNESS_WAFER', $langarray) ?>
                                <?= $this->Custom->getLangSettings('RECIPE_FIELD_WITNESS_WAFER', $textlangarray) ?>
                                                                </label>
                                                                <div class="col-lg-12"><div class="input checkbox">
                                                                <label class="custom-check">
                                <?php echo $this->Form->checkbox('is_wafer', ['label' => true, 'class' => 'mar-left']); ?> <span></span>Witness Wafer</label>
                                                                    </div></div>
                                                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="col-md-4">
                                <div class="row">   
                                    <div class="col-md-12 col-sm-12 col-xs-12" id="beofrefield" style="display:<?= ($checked) ? "none" : "inline-block"; ?>">
                                        <div class="form-group height-label"><label class="col-lg-12 control-label">

                                            <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE', $langarray) ?>
                                            <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE', $textlangarray) ?>
                                            </label>
                                            <div class="col-lg-12">
                                                <div class="params_val-main stakes">
                                                    <?php echo $this->Form->control('before_recp', ['id' => 'before_recp', 'options' => $recipeDepds, 'empty' => 'Please Select', 'class' => 'chosen-select form-control', 'label' => false, 'required' => false]); ?>
                                                    <div class="paramsnewadd">
                                                        <i class="fa fa-plus extraparamss" aria-hidden="true" title="Add Before Recipe">

                                                        </i></div><div class="appendtext">
                                                            <?php if (count($related_recipe) > 0) {
                                                            foreach ($related_recipe as $key => $value) { ?>
                                                                <div class="appendparam"><input type="text" readonly="" value="<?= $value ?>" name="recipe_before_dependent_name[]" class="valid" aria-invalid="false"><input type="hidden" readonly="" value="<?= $key ?>" name="recipe_dependent[]"><i class="fa fa-times minusrow" aria-hidden="true" title="Remove Before Recipe"></i></div>

                                                                <?php }
                                                            } ?></div></div> 
                                            </div>
                                        </div>
                                    </div>
                        <div class="col-md-12 col-sm-12 col-xs-12" id="afterfield" style="display:<?= ($checked) ? "none" : "inline-block"; ?>">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">

                                        <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NEEDED_AFTER', $langarray) ?>
                                        <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NEEDED_AFTER', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12">
                                    <div class="params_val-main stakes">
                                        <?php echo $this->Form->control('after_recp', ['id' => 'after_recp', 'options' => $recipeDepds, 'class' => 'chosen-select form-control', 'label' => false, 'required' => false, 'empty' => 'Please Select']); ?>
                                        <div class="paramsnewadd">
                                            <i class="fa fa-plus extraparamss1" aria-hidden="true" title="Add After Recipe">

                                            </i></div><div class="appendtext">
                                            <?php if (count($after_related_recipe) > 0) {
                                                foreach ($after_related_recipe as $key => $value) { ?>
                                                    <div class="appendparam"><input type="text" readonly="" value="<?= $value ?>" name="recipe_after_dependent_name[]" class="valid" aria-invalid="false"><input type="hidden" readonly="" value="<?= $key ?>" name="recipe_after_dependent[]"><i class="fa fa-times minusrow" aria-hidden="true" title="Remove After Recipe"></i></div>

                                        <?php }
                                    } ?></div>
                                    </div> 
                                </div>
                            </div>
                        </div>  

                        <div class="col-md-12 col-md-12 col-xs-12">
                            <div class="form-group tool_ids"><label class="col-lg-12 control-label">
                                    <?php 
                                        if(!in_array($selectedSites, $japan_id) && !in_array($selectedSites, $imec_id)){
                                            echo $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID', $langarray); ?>
                                            <span class="star">*</span>
                                            <?php echo  $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID', $textlangarray);
                                        }else{
                                            echo $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME', $langarray); ?>
                                            <span class="star" style="display:<?= (!in_array($selectedSites, $imec_id) == true)? "inline-block" : "none"; ?>">*</span>
                                            <?php echo $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME', $textlangarray);
                                        }
                                    ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('tool_id', ['options' => $tools, 'empty' => 'Select Tool', 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                        <?php 
                        $displayProcessArea = "inline-block";
                        if(empty($ptypes)){
                            $displayProcessArea = "none";
                        }
                        // echo "<pre>";
                        // print_r($ptypes);

                        // echo "</pre>";
                        // ?>
                        <div class="col-sm-12 col-sm-12 col-xs-12 ptypeajax" style="display:<?= $displayProcessArea ?>">
                            <div class="form-group"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE', $langarray) ?>
                                    <span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE', $textlangarray) ?>
                                </label>
                                <?php  //echo $recipe_process;?>
                                <div class="col-lg-12"><?php echo $this->Form->control('recipe_process_type', ['options' => $ptypes, 'empty' => 'Select Process Area', 'id' => 'process_types_ajax','class' => 'form-control', 'label' => false, 'required' => false,'value' => $recipe_process]); ?></div>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-6 col-xs-12">
                            <div class="form-group parameter_section"  style="display:<?= $displayProcessArea ?>"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('RECIPE_FIELD_SELECT_PROCESS_PARAMETERS', $langarray) ?>
                                <?= $this->Custom->getLangSettings('RECIPE_FIELD_SELECT_PROCESS_PARAMETERS', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12 process_params_ajax"><?php echo $parameters; ?></div>
                            </div>
                        </div>
                                                            
                            </div>
                        </div>
                    </div>




                 
                        <div class="text-right m-t-md">
                    <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_RECIPE_CANCEL_BUTTON', $langarray), ['action' => 'index','?'=>$refer_url], array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_RECIPE_CANCEL_BUTTON', $helptextlangarray))); ?>
                    <?php   if($recipe->site_id == $selectedSitesUser || in_array($user_role_id, Configure::read('organization_drop_access'))) { ?>
                    <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_RECIPE_BUTTON', $langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('UPDATE_RECIPE_BUTTON', $helptextlangarray)]); ?>
                    <?php }?>
                        </div>
                               <?php echo $this->Form->hidden('prev_toolid', ['value' => $recipe->tool_id]); ?>
                    <?php echo $this->Form->hidden('prev_params', ['value' => $recipe->parameter]); ?>
                    <?php echo $this->Form->hidden('prev_param_values', ['value' => $recipe->parameter_value]); ?>

<?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
    window.toolid = '<?= $select_params->tool_id ?>';
    window.recipeid = '<?= $select_params->id ?>';
    window.businessid = '<?= $select_params->business_unit_id ?>';
    window.select_process = '<?= $selected_ptype ?>';
</script>
<script>

    $(document).ready(function () {
        var imec_id = '<?php echo json_encode(Configure::read('imec_id')); ?>';
        imec_id = $.parseJSON(imec_id);

        var siteid = '<?php echo $recipe->site_id;  ?>'

        // $('.operation_name_div').hide() 
        $('.spec_temp_name_div').hide() 
        if(jQuery.inArray(siteid, imec_id) !== -1){ 
            //$('.operation_name_div').show() 
            $('.spec_temp_name_div').show() 
        }

    }) 

    
    $(document).ready(function () {
        document.getElementById("myCheck").disabled = true;
        var str = $('.addmulti').text();
        var dInput = <?php echo $recipe->business_unit_id; ?>;
        $('input[type="checkbox"][name="virtual_recipe"]').click(function(){
            if($(this).prop("checked") == true){
                $(".parameter_section").hide();
                $(".ptypeajax").hide();
                //$('.addmulti').prepend('Multi');
                $("#costfield").show();
                $('#virtual-cost').attr('required', 'required');
                $("#equipment_recipe_name_field").hide();
                $("#beofrefield").hide();
                $("#afterfield").hide();
                $("#recipeidfield").hide();
                $("#recipe-name").attr('readonly', true);
                $('#recipeid').removeAttr('required');
                $("#routeidfield").hide();
                $('#routeid').removeAttr('required');
                var type = "Multi";
                $.ajax({
                    type: "post",
                    //url: base_url + "/admin/tools/ajax-get-tool",
                    url: base_url + "/admin/recipes/ajax-get-tools",
                    data: 'id=' + dInput + '&siteactualval='+ selected + '&type='+ type,
                    //data: 'id=' + dInput,
                    success: function (data) {                        
                        $("#tool-id").html(data);
                    }
                });
            }
            else if($(this).prop("checked") == false){
                $(".parameter_section").hide();
                $(".ptypeajax").hide();
                $("#equipment_recipe_name_field").show();
                $("#beofrefield").show();
                $("#afterfield").show();
                //$('.addmulti').text(str);
                $("#costfield").hide();
                $('#virtual-cost').removeAttr('required');
                $("#recipeidfield").show();
                $('#recipeid').attr('required', 'required');
                var selected = $("#site-id").val();
                var japan_id = $('#japan_id').val();
                var recipe_name_change_permission = $('#recipe_name_change_permission').val();
                var userroleid = $('#userroleid').val();
                var res = japan_id.split(",");
                if(jQuery.inArray(selected, res) !== -1){
                    $("#recipe-name").attr('readonly', false);
                }else{
                    if(jQuery.inArray(userroleid, recipe_name_change_permission) !== -1){
                        $("#recipe-name").attr('readonly', false);
                    }
                    //$("#recipeidfield").show();
                    //$('#recipeid').attr('required', 'required');
                    $("#routeidfield").show();
                    $('#routeid').attr('required', 'required');
                    
                
                }
                var type = "Normal";
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/recipes/ajax-get-tools",
                    //url: base_url + "/admin/tools/ajax-get-tool",
                    data: 'id=' + dInput + '&siteactualval='+ selected + '&type='+ type,
                    //data: 'id=' + dInput,
                    success: function (data) {                        
                        $("#tool-id").html(data);
                    }
                });
            }
        });
    });
        
    $(document).on('change','#site-id',function(){
        $(".parameter_section").hide();
        $(".ptypeajax").hide();
        $(".recipe_type").hide();
        var selected = $(this).val();
        var japan_id = $('#japan_id').val();
        var recipe_name_change_permission = $('#recipe_name_change_permission').val();
        var userroleid = $('#userroleid').val();
        //console.log(japan_id);
        var res = japan_id.split(",");
        
        var imec_id = '<?php echo json_encode(Configure::read('imec_id')); ?>';
        imec_id = $.parseJSON(imec_id);



       // $('.operation_name_div').hide() 
        $('.spec_temp_name_div').hide() 
        if(jQuery.inArray(selected, imec_id) !== -1){ 
          // $('.operation_name_div').show() 
           $('.spec_temp_name_div').show() 
        }


        //console.log(res);
         $.ajax({
            type: "post",
            url: base_url + "/admin/sites/getSites/"+selected,
            data: {siteid:selected},
            dataType:'json',
            success: function (data) {
                if (data['status'] == 1){
                    $('.currency-sign').text(data['symbol']);
                }else{
                    $('.currency-sign').text(" ");
                }
            }
        });
        var dInput = <?php echo $recipe->business_unit_id; ?>;
        var type = 'normal';
        if($('input[type="checkbox"]').prop("checked") == true){
            type = "Multi";
        }
        $.ajax({
            type: "post",
            url: base_url + "/admin/recipes/ajax-get-tools",
            data: 'id=' + dInput + '&siteactualval='+ selected + '&type='+ type,
            success: function (data) {
                if (data != "")
                {
                    $(".tool_ids").show();
                    $(".tool_ids").html(data);
                } else
                {
                    $(".tool_ids").hide();
                }

            }
        });
        $('#siteactualval').val(selected);
        $.each(res, function( index, value ) {
            //alert( index + ": " + value );
            console.log(value +'-------'+ selected);
            if(value == selected){
             //   $('#recipeidfield').hide();
                $('#routeidfield').hide();
                $('.process_step').show();
                $('.work_order').show();
                if($('input[type="checkbox"]').prop("checked") == true){
                    $("#recipe-name").attr('readonly', true);
                }else{
                    $('#recipe-name').attr('readonly', false);
                }
                
                return false;
            }else{
                if($('input[type="checkbox"]').prop("checked") == true){
                    //$('#recipeidfield').show();
                    //$('#routeidfield').show();   
                    $("#recipe-name").attr('readonly', true);
                }else{
                    if(jQuery.inArray(userroleid, recipe_name_change_permission) !== -1){
                        $("#recipe-name").attr('readonly', false);
                    }else{
                        $("#recipe-name").attr('readonly', true);
                    }
                    $('#recipeidfield').show();
                    $('#routeidfield').show();
                }
                
                $('.process_step').hide();
                $('.work_order').hide();
                
            }
        });
    });
    /* $(document).on('change', '.select_business', function () {
     $(".tool_ids").hide();
     $(".parameter_section").hide();
     if($(this).val() != "")
     {
     var dInput = $(this).val();
     $.ajax({
     type: "post",
     url: base_url + "/admin/departments/ajax-get-departments",
     data: 'id=' + dInput,
     success: function (data) {
     if(data != "")
     {
     $(".department_drop").show();
     $(".department_drop").html(data);                           
     }
     else
     {
     $(".department_drop").hide();                   
     }
     
     }
     });
     }
     else
     {
     $(".department_drop").hide();
     }
     });*/
    $(document).on('change', '.select_business', function () {
        $(".parameter_section").hide();
        if ($(this).val() != "")
        {
            var siteactualval = $('#siteactualval').val();
            var business = $(this).val();
            //var dInput = $(this).val();
            $.ajax({
                type: "post",
                url: base_url + "/admin/recipes/ajax-get-tools",
                data: 'id=' + business+ '&siteactualval='+ siteactualval,
                success: function (data) {
                    if (data != "")
                    {
                        $(".tool_ids").show();
                        $(".tool_ids").html(data);
                    } else
                    {
                        $(".tool_ids").hide();
                    }

                }
            });
        } else
        {
            $(".tool_ids").hide();
            $(".ptypeajax").hide();
        }
    })
</script>
<script>


        function toolHexOdd() {
            var checknow =  '<?php echo Configure::read('number_process_recipies'); ?>';
            if(checknow == 0){

                if ($('.multilayer').is(':checked')) {
                    var toolid =  $('#tool-id option:selected').text();
                    if(toolid === 'MTF501' || toolid === 'MTF501a'){
                        var process_number =  $('#recipe-count').val();

                        if (process_number !== '') { 
                            if (process_number % 2 == 1) { 
                                swal({
                                    text: "# of process cannot be Odd number, if Tool Hex Id is MTF501 or MTF501a",
                                    icon: "warning",
                                });
                                $('#recipe-count').val('');
                                return false
                            }
                        }
            
                    } 
                    
                }
            }
        }



    $(document).on('blur', '#recipe-count', function () {
        toolHexOdd();      
    })

   $(document).on('change', '#tool-id', function () {
     $(".parameter_section").hide();
     $(".recipe_type").hide();
     toolHexOdd();      
        if ($(this).val() != "")
        {
            var dInput = $(this).val();
            $.ajax({
                type: "post",
                url: base_url + "/admin/recipes/ajax-get-tool-process-types",
                data: 'id=' + dInput,
                success: function (data) {
                    $(".ptypeajax").show();
                    $("#process_types_ajax").html(data);
                    $(".parameter_section").hide();

                }
            });



        } else
        {
            $(".parameter_section").hide();
            $(".ptypeajax").hide();
        }
    });
    $(document).on('change', '#process_types_ajax', function () {  
        if ($(this).val() != "")
        {
             var toolid1 = $("#tool-id").val();
            var dInput = $(this).val();
            
            if ((toolid == toolid1) && (dInput == select_process))
            {
                //$(".select_pp_values").next().show();
                var actions_name = "ajax-get-process-params-edit";
            } else
            {
                var actions_name = "ajax-get-process-params";
            }
            $.ajax({
                type: "post",
                url: base_url + "/admin/process-parameters/" + actions_name,
                data: 'id=' + toolid1 + '&recipeid=' + recipeid + '&ptype=' + dInput,
                success: function (data) {
                    if (data != "")
                    {
                       
                        $(".parameter_section").show();
                        $(".process_params_ajax").html(data);

                        if ((toolid == toolid1) && (dInput == select_process))
                        {
                            // $(".select_pp_values").next().next().show(); 
                            $(".params_val").hide();
                        } else
                        {
                            $(".select_pp_values").next().hide();
                        }
                        if ($(".tool_type").val() == "2")
                        {
                            $(".recipe_type").show();
                            $(".tool_not_both").remove();
                        } else
                        {
                            $(".tool_not_both").show();
                            $(".tool_not_both").val($(".tool_type").val());
                            $(".recipe_type").hide();
                        }

                    } else
                    {
                        $(".parameter_section").hide();
                    }

                }
            });
        } else
        {
            $(".parameter_section").hide();
        }
    });
</script>
<script>
    $(document).ready(function () {
        $(".select_parameter").each(function (index) {
            if (!$(this).is(':checked')) {
                $(this).parents().next().find(".select_pp_values").next().hide();
                $(this).parents().next().find(".select_pp_values").next().next().hide();
            }
        });
        $(document).on('click', '.select_parameter', function () {
            if ($(this).is(':checked'))
            {
                
                $(this).parents().next().find(".recipe_select_params").show();
                $(this).parents().next().find("select").next().show();
                $(this).parents().next().find("select").next().next().show();
                $(this).parents().next().find("select").next().next().next().show();
            } else
            {
                $(this).parents().next().find(".recipe_select_params").hide();
                $(this).parents().next().find("select").next().hide();
                $(this).parents().next().find("select").next().next().hide();
                $(this).parents().next().find("select").next().next().next().hide();
            }
        });
        $(document).on('click', 'i.extraparams', function () {
            var valueid = $(this).attr("data-attr");
            var measure = $(this).attr("data-measure");
            var current = $(this);
            if (measure == 'yes')
            {
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/process-parameters/ajax-get-measurements",
                    data: 'id=' + valueid,
                    success: function (data) {
                        //alert(data);
                        current.parent().next().append(data);
                    }
                });
            } else
            {
                current.parent().next().append('<div class="appendparam"><input type="text" name="process_params_vals[' + valueid + '][]"><i class="fa fa-minus minusrow" data-attr="' + valueid + '" aria-hidden="true" title="Remove"></i></div>');
                //current.parent().next().append('<div class="appendparam"><input type="text" name="process_params_vals[' + valueid + '][]"><i class="fa fa-plus extraparams1" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i></div>');
            }
            //$(this).parent().next().append('<div class="appendparam"><input type="text" name="process_params_vals['+valueid+'][]"><i class="fa fa-plus extraparams1" data-attr="'+valueid+'" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="'+valueid+'" aria-hidden="true" title="Add New Parameters"></i></div>');
        });

        $(document).on('click', 'i.extraparams1', function () {
            var valueid = $(this).attr("data-attr");
            var measure = $(this).attr("data-measure");
            var current = $(this);
            if (measure == 'yes')
            {
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/process-parameters/ajax-get-measurements",
                    data: 'id=' + valueid,
                    success: function (data) {
                        //alert(data);
                        current.parent().parent().append(data);
                    }
                });
                // $(this).parent().parent().append('<div class="appendparam"><input type="text" name="process_params_vals[' + valueid + '][]"><input type="text" name="measurement_vals[' + valueid + '][]"><i class="fa fa-plus extraparams1"  data-measure="yes" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i></div>');
            } else
            {
                current.parent().parent().append('<div class="appendparam"><input type="text" name="process_params_vals[' + valueid + '][]"><i class="fa fa-plus extraparams1" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="' + valueid + '" aria-hidden="true" title="Remove"></i></div>');
            }
            //$(this).parent().parent().append('<div class="appendparam"><input type="text" name="process_params_vals['+valueid+'][]"><i class="fa fa-plus extraparams1" data-attr="'+valueid+'" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="'+valueid+'" aria-hidden="true" title="Add New Parameters"></i></div>');
        });
        $(document).on('click', 'i.minusrow', function () {
            $(this).parent().remove();
        });
    });
</script>

<script>
    $().ready(function () {
        var existing_lr = $("#logical_recipe").val(); 
        $(".chosen-select").chosen({width: "100%"});
        $.validator.addMethod(
            "checkRecipeId", 
            function(value, element) {
                if(value){
                    if(value != existing_lr) {
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/recipes/checkRecipeExistOrNot/"+value,
                        data: "recipeid="+value+"&id="+recipeid,
                        dataType:"html",
                        async: false, 
                        success: function(msg)
                        {
                            if(msg == 'exist'){
                                response = false;
                            }else{
                                response = true;
                            }
                        }
                    });
                    }
                    else {
                       response = true; 
                    }
                    
                }else{
                    response = true;
                }
                
                return response;
            },'Recipe Id already exist.'
        );
        $("#commentForm").validate({
            rules: {
                recipe_name: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                            }
                    },
                recipe_process_type:{
                    required: true,
                },
                recipeid: {
                    required: function (element) {
                    /*    var selected = $("#site-id").val();
                        var japan_id = $('#japan_id').val();
                        //console.log(japan_id+'tttt');
                        var res = japan_id.split(",");
                        if(jQuery.inArray(selected, res) !== -1){
                            //console.log(selected+'----');
                            return false;
                        }*/
                        return true;
                        //return ($("#site_id").val() != "2");
                    },
                    checkRecipeId: function (element) {
                        var selected = $("#site-id").val();
                        var japan_id = $('#japan_id').val();
                        //console.log(japan_id+'tttt');
                        var res = japan_id.split(",");
                        if(jQuery.inArray(selected, res) !== -1){
                            console.log(selected+'----');
                            //return false;
                        }
                        return true;
                        //return ($("#site_id").val() != "2");
                    }
                },
                //routeid: "required",
                routeid:{
                    required: function (element) {
                        var selected = $("#site-id").val();
                        var japan_id = $('#japan_id').val();
                        //console.log(japan_id+'tttt');
                        var res = japan_id.split(",");
                        if(jQuery.inArray(selected, res) !== -1){
                            //console.log(selected+'----');
                            return false;
                        }
                        return true;
                        //return ($("#site_id").val() != "2");
                    }
                },
                recipe_count: {
                    required: function (element) {
                       // var selected = $(".multilayer").val();
                        if (!$('.multilayer').is(':checked')) {
                          return false;
                        }
                        return true;
                    }
                },
                recipe_dependent: "required",
                //business_unit_id: "required",
                tool_id:{
                    required: function (element) {
                        var selected = $("#site-id").val();
                        var imec_id = $('#imec_id').val();
                        var resNew = imec_id.split(",");
                        if(jQuery.inArray(selected, resNew) !== -1){
                                return false;
                        }
                        return true;
                    }
                },
                virtual_cost: "required",
                // operation_name: "required",
                spec_temp_name: "required",

//                tool_id: {
//                    required: function (element) {
//                        return ($("#business-unit-id").val() != "");
//                    }
//                }
            },
            messages: {
                recipe_name: "Please enter a recipe name",
                //recipeid: "Please enter a recipe id",
                recipeid: {
                    required: "Please enter a logical recipe",
                    checkRecipeId: "Logical Recipe already exist",
                },
                routeid: "Please enter PD ID",
                recipe_dependent: "Please select a recipe dependent",
                business_unit_id: "Please select a organization",
                tool_id: "Please select a tool",
                virtual_cost: "Please enter recipe cost",
                recipe_count: "Please add recipe count",
                // operation_name: "Please add operation name",
                spec_temp_name: "Please add spec temp name",
                recipe_process_type:"Please select process type"
            }
        });
    });

    /*$(document).ready(function () {
     $("#recipe-before-dependent").chosen().change(function () {
     ajaxGetRecipeOptions($(this).val(),'recipe-before-dependent');
     });
     });
     $(document).ready(function () {
     $("#recipe-after-dependent").chosen().change(function () {
     ajaxGetRecipeOptions($(this).val(),'recipe-after-dependent');
     });
     })*/

    $(document).on('click', 'i.extraparamss', function () {
        var recpval = $("#before_recp").val();
        if (recpval != '') {
            var recpvalname = $("#before_recp option:selected").text();
            $(this).parent().next().append('<div class="appendparam"><input type="text" readonly value="' + recpvalname + '" name="recipe_before_dependent_name[]"><input type="hidden" readonly value="' + recpval + '" name="recipe_dependent[]"><i class="fa fa-times minusrow"  aria-hidden="true" title="Remove Before Recipe"></i></div>');
        } else
        {   
            swal({
                text: "Please Select any value",
                icon: "warning",
            });
            //alert("Please Select any value");
        }
    });
    $(document).on('click', 'i.extraparamss1', function () {
        var recpval = $("#after_recp").val();
        if (recpval != '') {
            var recpvalname = $("#after_recp option:selected").text();
            $(this).parent().next().append('<div class="appendparam"><input type="text" readonly value="' + recpvalname + '" name="recipe_after_dependent_name[]"><input type="hidden" readonly value="' + recpval + '" name="recipe_after_dependent[]"><i class="fa fa-times minusrow"  aria-hidden="true" title="Remove After Recipe"></i></div>');
        } else
        {
            swal({
                text: "Please Select any value",
                icon: "warning",
            });
            //alert("Please Select any value");
        }
    });
    $(document).on('change', '.multilayer', function () {
       
        if ($(this).is(':checked')) {
            $('.recipecount').show();
            toolHexOdd();

        } else {   
            $('.recipecount').hide();
        }
    });
    function ajaxGetRecipeOptions(recipeArray, id)
    {
        $.ajax({
            type: "post",
            url: base_url + "/admin/orders/ajax-get-recipe-options",
            data: 'recipeArray=' + recipeArray,
            success: function (data) {
                $('#' + id).prepend(data);
                $('#' + id).trigger('chosen:updated');
            }
        });
    }
</script>

