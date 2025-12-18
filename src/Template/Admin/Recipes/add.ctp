<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 */
use Cake\Core\Configure;
$recipe_site_change_permission = Configure::read('recipe_site_change_permission');
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>
                        <?= $this->Custom->getLangSettings('RECIPE_CREATE_TITLE', $langarray) ?>
                        <?php $languageSetting = $this->viewVars['lang_record'];
                        ?>
                        <small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($recipe, ['class' => 'form-horizontal', 'id' => 'commentForm']) ?>
                    <input type="hidden" name="japan_id" id="japan_id" value="<?= $japanids; ?>">
                    <input type="hidden" name="imec_id" id="imec_id" value="<?= $imec_ids; ?>">   
                    <div class="row">
                    <div class="col-md-8">
                        <div class="row">                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('VIRTUAL_RECIPES', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('VIRTUAL_RECIPES', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" name="virtual_recipe" id="virtual-recipe" order_id ="" class=""><span></span><?= $this->Custom->getLangSettings('VIRTUAL_HEADING', $langarray) ?>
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
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?>
                            </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','id' => 'site_id','options' => $sites,'value'=> $selectedSites,'class' => 'form-control', 'label' => false,'disabled' => $disabled ]); ?></div>
                            <input type="hidden" name="site_id" id="siteactualval" value="<?= $selectedSites ?>">
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 col-xs-12" id="recipe_name_field" style="display:<?= (in_array($selectedSites, $japan_id) == true || in_array($selectedSites, $imec_id) == true)?"inline-block":"none"; ?>">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME', $textlangarray) ?>
                                    <span class="star">*</span></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('recipe_name', ['class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                    <!--   <div class="col-md-6 col-sm-12 col-xs-12" id="equipment_recipe_name_field">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('EQUIPMENT_RECIPE_NAME', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('EQUIPMENT_RECIPE_NAME', $textlangarray) ?>
                                    </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('equipment_recipe_name', ['class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div> -->
                       <!-- <div class="col-md-6 col-sm-4 col-xs-12" id="recipeidfield" style="display:<?= (in_array($selectedSites, $japan_id) != true)?"inline-block":"none"; ?>"> -->
                       <div class="col-md-6 col-sm-4 col-xs-12" id="recipeidfield" style="display:inline-block">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ID', $langarray) ?>
                                    <span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('recipeid', ['type' => 'text', 'class' => 'form-control', 'label' => false, 'required' => 'false']); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-4 col-xs-12" id="routeidfield" style="display:<?= (in_array($selectedSites, $japan_id) != true)?"inline-block":"none"; ?>">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID', $langarray) ?>
                                    <span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('routeid', ['type' => 'text', 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>



                        <div class="col-md-6 col-sm-4 col-xs-12" id="pdidfield">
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

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" id="costfield" style="display:none">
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

                        <?php /*
                        <div class="col-md-6 col-sm-4 col-xs-12 operation_name_div">
                            <div class="form-group">
                                <label class="col-lg-12 control-label">
                                    <?php 
                                        echo $this->Custom->getLangSettings('RECIPIE_FIELD_OPERATION_NAME', $langarray); ?>
                                        <span class="star">*</span>
                                        <?php echo $this->Custom->getLangSettings('RECIPIE_FIELD_OPERATION_NAME', $textlangarray);
                                    ?>
                                    
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('operation_name', ['placeholder' => 'Operation Name', 'class' => 'form-control operation_name', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                        */ ?>

                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group"><label class="col-lg-12 control-label">

                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_DESCRIPTION', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_DESCRIPTION', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12">

                                    <?php echo $this->Form->control('description', ['type' => 'textarea', 'class' => 'form-control textarea-height m-b', 'label' => false, 'required' => false]); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group"><label class="col-lg-12 control-label">

                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NOTE', $langarray) ?>
                                     <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NOTE', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12">

                                    <?php echo $this->Form->control('recipe_note', ['type' => 'textarea', 'class' => 'form-control textarea-height m-b', 'label' => false, 'required' => false]); ?>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        
 
                       <div class="row">

                        <div class="col-md-12 col-sm-12 col-xs-12" style="display:none">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">

                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_WITNESS_WAFER', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_WITNESS_WAFER', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check" for="witness-wafer"><input type="hidden" name="is_wafer" value="0"><input type="checkbox" name="is_wafer" value="1" id="witness-wafer"><span></span>Witness Wafer</label></div></div>
                            </div>
                        </div>
                        

                        <div class="col-md-12 col-sm-12 col-xs-12" id="beofrefield">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">

                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12">
                                    <div class="params_val-main stakes">
                                        <?php echo $this->Form->control('before_recp', ['id' => 'before_recp', 'options' => $recipeDepds,'empty' => 'Please Select', 'class' => 'chosen-select form-control', 'label' => false, 'required' => false]); ?>
                                        <div class="paramsnewadd">
                                            <i class="fa fa-plus extraparamss" aria-hidden="true" title="Add Before Recipe">

                                            </i></div><div class="appendtext"></div></div> 
                                </div>
                            </div>
                           
                            <div class="form-group height-label-1" id="afterfield"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NEEDED_AFTER', $langarray) ?>
                                <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NEEDED_AFTER', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12">
                                     <div class="params_val-main stakes">
                                        <?php echo $this->Form->control('after_recp', ['id' => 'after_recp', 'options' => $recipeDepds, 'class' => 'chosen-select form-control', 'label' => false, 'required' => false,'empty' => 'Please Select']); ?>
                                        <div class="paramsnewadd">
                                            <i class="fa fa-plus extraparamss1" aria-hidden="true" title="Add After Recipe">

                                            </i></div><div class="appendtext"></div></div> 
                                </div>
                            </div>
                        </div> 
                        <div class="col-md-12 col-sm-12 col-xs-12" style="display:none;">
                            <div class="form-group"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION', $langarray) ?>
                                    <span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['options' => $businessUnits, 'class' => 'form-control select_business', 'label' => false, 'empty' => 'Please Select', 'required' => false]); ?></div>
                            </div>
                        </div>

                        <!--div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group department_drop">
                        </div>
                        </div-->

                         <div class="col-md-12 col-sm-12 col-xs-12 spec_temp_name_div" style="display:<?= (in_array($selectedSites, $imec_id) == true)? "inline-block" : "none";?>">
                            <div class="form-group">
                                <label class="col-lg-12 control-label">
                                    <?php 
                                        echo $this->Custom->getLangSettings('RECIPIE_FIELD_SPEC_TEMP_NAME', $langarray); ?>
                                        <span class="star">*</span>
                                        <?php echo $this->Custom->getLangSettings('RECIPIE_FIELD_SPEC_TEMP_NAME', $textlangarray);
                                    ?>
                                    
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('spec_temp_name', ['placeholder' => 'Spec Temp Name', 'class' => 'form-control spec_temp_name', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                        

                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group tool_ids">
                                <label class="col-lg-12 control-label addmulti">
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



                        <div class="col-md-12 col-sm-12 col-xs-12 ptypeajax" style="display:none;">
                            <div class="form-group process_types"><label class="col-lg-12 control-label">

                                    <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE', $langarray) ?>
                                    <span class="star">*</span>
                                     <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><select name="process_types" class="form-control process_types valid" id="process_types_ajax" aria-invalid="false"></select></div>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12 col-xs-12 recipe_type" style="display:none;">
                            <div class="form-group"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE', $textlangarray) ?>
                                </label>
                               
                                <div class="col-lg-12"><?php echo $this->Form->control('recipe_type', ['options' =>  array('1' => 'BEOL' , '2' => 'BOTH','0' => 'FEOL' ), 'value' => 0, 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                        
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group parameter_section"><label class="col-lg-12 control-label">

                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_SELECT_PROCESS_PARAMETERS', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_SELECT_PROCESS_PARAMETERS', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12 process_params_ajax"></div>
                            </div>
                        </div>

                    </div>

</div>
                    </div>


                   <div class = "row">
                    

                   <?php $disabledmulti = 'disabled="disabled"';
                        $readonlymulti = 'readonly'; 
                        $multilayer_view = Configure::read('multilayer_manage_access');
                        if($multilayer_view = 1){
                        if(in_array($user_role_id, Configure::read('multilayer_access'))) { 
                            $disabledmulti = ''; $readonlymulti = '';
                        }?>
                        <div class="col-md-4 col-sm-6 col-xs-12 custom-checkbox">
                            <div class="form-group height-label checkbox-height">
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input <?= $disabledmulti; ?> type="checkbox"  name="is_multilayer" value="1" class="multilayer"><span></span><?= $this->Custom->getLangSettings('RECIPE_FIELD_IS_MULTILAYER',$langarray) ?></label></div></div>
                            </div>
                        </div>


                        <!-- <div class="col-md-4 col-sm-6 col-xs-12" style="display:<?php // echo $disp;?>">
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
                        <?php //$countShow = ($recipe->is_multilayer==1) ? 'block':'none' ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 recipecount" style = "display:none">
                            <div class="form-group"><label class="col-lg-12 control-label">

                                <?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER', $langarray) ?>
                                <?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12">
                                <?php echo $this->Form->control('recipe_count', ['type' => 'number','readonly' => $readonlymulti,'min' => '0' ,'class' => 'form-control m-b', 'label' => false, 'required' => false]); ?>
                                </div>

                            </div>
                        </div>
                       <?php } ?>
                    </div>
                        <div class="text-right m-t-sm">
                            <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_RECIPE_CANCEL_BUTTON', $langarray), array('controller' => 'recipes', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('ADD_RECIPE_CANCEL_BUTTON', $helptextlangarray))); ?>
                            <?php echo $this->Form->button($this->Custom->getLangSettings('ADD_RECIPE_BUTTON', $langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('ADD_RECIPE_BUTTON', $helptextlangarray)]); ?>
                        </div>
                    
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>

<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
    $(document).ready(function () {
       // $('.operation_name_div').hide() 
        // $('.spec_temp_name_div').hide()
    }) 
</script>
<script>
    $(document).on('change','#site_id',function(){
        $(".parameter_section").hide();
        $(".ptypeajax").hide();
        $(".recipe_type").hide();
        var selected = $(this).val();
        var japan_id = $('#japan_id').val();
        var res = japan_id.split(",");
        var imec_id = '<?php echo json_encode(Configure::read('imec_id')); ?>';
        imec_id = $.parseJSON(imec_id);



        // $('.operation_name_div').hide() 
        $('.spec_temp_name_div').hide() 
        if(jQuery.inArray(selected, imec_id) !== -1){ 
           //$('.operation_name_div').show() 
           $('.spec_temp_name_div').show();
        }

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
        var dInput = <?php echo $businessUnitId; ?>;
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
        
        //console.log(res);
        $('#siteactualval').val(selected);
        $.each(res, function( index, value ) {
            //alert( index + ": " + value );
            console.log(value +'-------'+ selected);
            if(value == selected){
            //    $('#recipeidfield').hide();
                $('#routeidfield').hide();
                $('.process_step').show();
                $('.work_order').show();
                $("#recipe_name_field").show();                
                return false;
            }else{
                if($('input[type="checkbox"]').prop("checked") == true){
                    //$('#recipeidfield').show();
                    //$('#routeidfield').show();
                }else{
                    $('#recipeidfield').show();
                    $('#routeidfield').show();
                    if(jQuery.inArray(selected, imec_id) !== -1){
                        $("#recipe_name_field").show();
                    }else{
                        $("#recipe_name_field").hide();
                    }

                    
                }
                
                $('.process_step').hide();
                $('.work_order').hide();
                
            }
        });
    });
    $(document).on('change', '.multilayer', function () {
       
       if ($(this).is(':checked')) {
           $('.recipecount').show();
           toolHexOdd();
       } else {   
           $('.recipecount').hide();
       }
   });
    $(document).ready(function () {
        var str = $('.addmulti').text();
        var dInput = <?php echo $businessUnitId; ?>;
        $('input[type="checkbox"][name="virtual_recipe"]').click(function(){
            if($(this).prop("checked") == true){
                $(".parameter_section").hide();
                $(".ptypeajax").hide();
                $(".recipe_type").hide();
                //$('.addmulti').prepend('Multi');
                $("#recipe_name_field").show();
                $('#recipe-name').attr('required', 'required');
                $("#costfield").show();
                $('#virtual-cost').attr('required', 'required');
                $("#equipment_recipe_name_field").hide();
                $("#beofrefield").hide();
                $("#afterfield").hide();
                $("#recipeidfield").hide();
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
                $(".recipe_type").hide();
                $("#equipment_recipe_name_field").show();
                $("#beofrefield").show();
                $("#afterfield").show();
                //$('.addmulti').text(str);
            //    $("#recipe_name_field").hide();
                $('#recipe-name').removeAttr('required');
                $("#costfield").hide();
                $('#virtual-cost').removeAttr('required');
                $("#recipeidfield").show();
                $('#recipeid').attr('required', 'required');
                var selected = $("#site_id").val();
                var japan_id = $('#japan_id').val();
                var res = japan_id.split(",");
                if(jQuery.inArray(selected, res) !== -1){
                }else{
                    //$("#recipeidfield").show();
                    //$('#recipeid').attr('required', 'required');
                    $("#routeidfield").show();
                    $("#recipe_name_field").hide();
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
        $(".department_drop").hide();
        /*$(document).on('change', '.select_business', function () {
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
            $(".tool_ids").hide();
            $(".parameter_section").hide();
            $(".ptypeajax").hide();
            
            if ($(this).val() != "")
            {
                var siteactualval = $('#siteactualval').val();
                var dInput = $(this).val();
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/recipes/ajax-get-tools",
                    data: 'id=' + dInput + '&siteactualval='+ siteactualval,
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
            }
        });

        //$(".tool_ids").hide();
        $(document).on('change', '.department_id', function () {
            $(".parameter_section").hide();
            if ($(this).val() != "")
            {
                var business = $(".select_business").val();
                var dInput = $(this).val();
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/recipes/ajax-get-tools",
                    data: 'depart_id=' + dInput + '&bu_id=' + business,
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
            }
        })
    });
</script>
<script>
    $(document).ready(function () {
        $(".parameter_section").hide();
        toolHexOdd();
        $(document).on('change', '#tool-id', function () {
            $(".recipe_type").hide();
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
            /*
            if ($(this).val() != "")
            {
                var dInput = $(this).val();
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/process-parameters/ajax-get-process-params",
                    data: 'id=' + dInput,
                    success: function (data) {
                        if (data != "")
                        {
                            $(".parameter_section").show();
                            $(".process_params_ajax").html(data);
                            $(".select_pp_values").next().hide();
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
                            //$(".chosen-container").hide();
                        } else
                        {
                            $(".parameter_section").hide();
                        }

                    }
                });
            } else
            {
                $(".parameter_section").hide();
            }*/
        });
        $(document).on('change', '#process_types_ajax', function () {
            if ($(this).val() != "")
            {
                var toolid = $("#tool-id").val();
                var dInput = $(this).val();
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/process-parameters/ajax-get-process-params",
                    data: 'id=' + toolid + '&ptype=' + dInput,
                    success: function (data) {
                        if (data != "")
                        {
                            $(".parameter_section").show();
                            $(".process_params_ajax").html(data);
                            $(".select_pp_values").next().hide();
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
                            //$(".chosen-container").hide();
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
    });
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


    $(document).ready(function () {

        $(document).on('blur', '#recipe-count', function () {
            toolHexOdd();      
        })


        $(document).on('click', '.select_parameter', function () {
            if ($(this).is(':checked'))
            {
                $(this).parents().next().find("select").next().show();
                $(this).parents().next().find("select").next().next().show();
                $(this).parents().next().find("select").next().next().next().show();
            } else
            {
                $(this).parents().next().find("select").next().hide();
                $(this).parents().next().find("select").next().next().hide();
                $(this).parents().next().find("select").next().next().next().hide();
            }
        });
    });
</script>

<script>
    $().ready(function () {
        $.validator.addMethod(
            "checkRecipeId", 
            function(value, element) {
                if(value){
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/recipes/checkRecipeExistOrNot/"+value,
                        data: "recipeid="+value,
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
                }else{
                    response = true;
                }
                
                return response;
            }
        );
        $("#commentForm").validate({
            rules: {
                    recipe_name: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                            }
                    },
//                recipeid: {
//                        required: true,
//                        normalizer: function(value){
//                            return $.trim(value);
//                        }
//                },
                process_types:{
                    required: true,
                },
                recipeid: {
                    required: function (element) {
                    /*    var selected = $("#site_id").val();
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
                        var selected = $("#site_id").val();
                        var japan_id = $('#japan_id').val();
                        //console.log(japan_id+'tttt');
                        var res = japan_id.split(",");
                        if(jQuery.inArray(selected, res) !== -1){
                            //console.log(selected+'----');
                            //return false;
                        }
                        return true;
                        //return ($("#site_id").val() != "2");
                    }
                },
//                routeid: {
//                            required: true,
//                            normalizer: function(value){
//                                return $.trim(value);
//                        }
//                },
                routeid:{
                    required: function (element) {
                        var selected = $("#site_id").val();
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
                business_unit_id: "required",
                tool_id: {
                    required: function (element) {
                        var selected = $("#site_id").val();
                        var imec_id = $('#imec_id').val();
                        var resNew = imec_id.split(",");
                        if(jQuery.inArray(selected, resNew) !== -1){
                            //console.log(selected+'----');
                            return false;
                        }
                        return true;
                    }
                },

                
                // operation_name: "required",
                spec_temp_name: "required",
//                tool_id: {
//                    required: function (element) {
//                        return ($("#business-unit-id").val() != "");
//                    }
//                }
                /*department_id: {
                 required: function (element) {
                 return ($("#business-unit-id").val() != "");
                 }
                 },
                 tool_id: {
                 required: function (element) {
                 return ($("#department-id").val() != "");
                 }
                 }*/
                 virtual_cost: "required",
            },
            messages: {
                recipe_name: "Please enter a recipe name",
                recipeid: {
                    required: "Please enter a logical recipe",
                    checkRecipeId: "Logical Recipe already exist",
                },
                routeid: "Please enter PD ID",
                recipe_dependent: "Please select a recipe dependent",
                business_unit_id: "Please select a organization",
                //department_id: "Please select a department",
                tool_id: "Please select a tool",
                virtual_cost: "Please enter recipe cost",
                recipe_count: "Please add recipe count",
                // operation_name: "Please add operation name",
                spec_temp_name: "Please add spec temp name",
                process_types:"Please select process type"
            }
        });
    });

    $(document).on('click', 'i.extraparams', function () {
        var valueid = $(this).attr("data-attr");
        var measure = $(this).attr("data-measure");
        var current = $(this);
        if(measure == 'yes')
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
         }
        else
        {
        $(this).parent().next().append('<div class="appendparam"><input type="text" class="measure_items" name="process_params_vals[' + valueid + '][]"><i class="fa fa-minus minusrow" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i></div>');
        //$(this).parent().next().append('<div class="appendparam"><input type="text" class="measure_items" name="process_params_vals[' + valueid + '][]"><i class="fa fa-plus extraparams1" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i></div>');
        }
     });
    $(document).on('click', 'i.extraparamss', function () {
        var recpval = $("#before_recp").val();
        if(recpval != ''){
        var recpvalname = $("#before_recp option:selected").text();
        $(this).parent().next().append('<div class="appendparam"><input type="text" readonly value="' + recpvalname + '" name="recipe_before_dependent_name[]"><input type="hidden" readonly value="' + recpval + '" name="recipe_before_dependent[]"><i class="fa fa-times minusrow"  aria-hidden="true" title="Remove Before Recipe"></i></div>');
        }
        else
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
        if(recpval != ''){
        var recpvalname = $("#after_recp option:selected").text();
        $(this).parent().next().append('<div class="appendparam"><input type="text"   readonly value="' + recpvalname + '" name="recipe_after_dependent_name[]"><input type="hidden" readonly value="' + recpval + '" name="recipe_after_dependent[]"><i class="fa fa-times minusrow"  aria-hidden="true" title="Remove After Recipe"></i></div>');
        }
        else
        {
            swal({
                text: "Please Select any value",
                icon: "warning",
            });
            //alert("Please Select any value");
        }
    });
    $(document).on('click', 'i.extraparams1', function () {
        var valueid = $(this).attr("data-attr");
        var measure = $(this).attr("data-measure");
          var current = $(this);
        if(measure == 'yes')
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
         }
        else
        {
                $(this).parent().parent().append('<div class="appendparam"><input type="text" class="measure_items" name="process_params_vals[' + valueid + '][]"><i class="fa fa-plus extraparams1" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i></div>');
         }
   });
    $(document).on('click', 'i.minusrow', function () {
        $(this).parent().remove();
    });

    /* $(document).ready(function () {
     $("#recipe-before-dependent").chosen().change(function () {
     ajaxGetRecipeOptions($(this).val(),'recipe-before-dependent');
     });
     });
     $(document).ready(function () {
     $("#recipe-after-dependent").chosen().change(function () {
     ajaxGetRecipeOptions($(this).val(),'recipe-after-dependent');
     });
     })
     */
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


