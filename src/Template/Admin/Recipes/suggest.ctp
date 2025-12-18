<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">

    <div class="row">

        <div class="col-lg-12">
            
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('RECIPE_VIEW_TITLE_EDIT', $langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">
                 <?= $this->Form->create(null, ['url' => ['controller' => 'recipes', 'action' => 'similarrecipe'], 'class' => 'form-horizontal', 'id' => 'similarrecipes' , 'type' => 'post']) ?>
                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group tool_ids"><label class="col-lg-12 control-label">
                                   <?= $this->Custom->getLangSettings('SUGGEST_RECIPE_FIELD_SIMILAR', $langarray) ?>
                                    <span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('SUGGEST_RECIPE_FIELD_SIMILAR', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('similar_recipe', ['id' => 'similar_recipe', 'options' => $recipeDepds, 'class' => 'chosen-select form-control', 'label' => false, 'required' => false, 'empty' => 'Select Similar Recipe']); ?>
                                    <?php //echo $this->Form->control('similar_recipe', ['options' => $recipeDepds, 'empty' => 'Select Similar Recipe', 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                        <input type="hidden" name="controller" value="<?php echo $this->request->params['controller'];?>">
                        <input type="hidden" name="action" value="<?php echo $this->request->params['action'];?>">
                        <input type="hidden" name="orderid" value="<?= $orderid ?>">
                        <input type="hidden" name="recipeid" value="<?= $recipeid ?>">
                        <input type="hidden" name="pagetype" id="pagetype" value="<?= $type ?>">
                        <div class="col-md-6 col-sm-6">
						<label class="col-lg-12 col-sm-12 blank-label"> &nbsp; </label>
						
                     <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE', $langarray), ['class' => 'btn btn-primary']); ?>
                        </div>
                    </div>
  <?= $this->Form->end() ?>
  
  <hr />
  
  
  
  <?= $this->Form->create($recipe, ['class' => 'form-horizontal', 'id' => 'commentForm']) ?>


                    <div class="row">

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME', $langarray) ?>
<?php $languageSetting = $this->viewVars['lang_record']; ?>
                                    <span class="star">*</span>
                                     <?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('recipe_name', ['class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
<?= $this->Custom->getLangSettings('RECIPE_FIELD_ID', $langarray) ?>
                                    <span class="star">*</span>

                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('recipeid', ['type' => 'text', 'class' => 'form-control', 'label' => false, 'required' => false , 'autocomplete'=>'off']); ?></div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
<?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID', $langarray) ?>
                                    <span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('routeid', ['type' => 'text', 'class' => 'form-control', 'label' => false, 'required' => false , 'autocomplete'=>'off']); ?></div>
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


<div class="col-md-4 col-sm-6 col-xs-12">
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

                        <div class="col-md-4 col-sm-6 col-xs-12 recipe_type" <?php if ($recipe_type != "show") { ?> style="display:none"<?php } ?>>
                            <div class="form-group"><label class="col-lg-12 control-label">
<?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE', $langarray) ?>
<?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('recipe_type', ['options' => array('BEOL', 'BOTH', 'FEOL'), 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                                <label class="col-lg-12 control-label">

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

                        <div class="col-md-4 col-sm-6 col-xs-12">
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
} ?></div></div> 
                                </div>
                            </div>
                        </div>


                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group"><label class="col-lg-12 control-label">
<?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION', $langarray) ?>

                                    <span class="star">*</span>

<?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['options' => $businessUnits,'disabled' => 'disabled', 'class' => 'form-control select_business', 'label' => false, 'empty' => 'Please Select', 'required' => false]); ?></div>
                            </div>
                        </div>



                        <!--div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group department_drop">
     <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT', $langarray) ?>
     <span class="star">*</span></label><div class="col-lg-12"><?php echo $this->Form->control('department_id', ['options' => $departments, 'class' => 'form-control department_id', 'label' => false, 'empty' => 'Please Select', 'required' => false]); ?></div>
                        </div>
                        </div-->

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group tool_ids"><label class="col-lg-12 control-label">
<?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID', $langarray) ?>
                                    <span class="star">*</span>
<?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('tool_id', ['options' => $tools, 'empty' => 'Select Tool', 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group parameter_section"><label class="col-lg-12 control-label">
<?= $this->Custom->getLangSettings('RECIPE_FIELD_SELECT_PROCESS_PARAMETERS', $langarray) ?>
                                
<?= $this->Custom->getLangSettings('RECIPE_FIELD_SELECT_PROCESS_PARAMETERS', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12 process_params_ajax"><?php echo $parameters; ?></div>
                            </div>
                        </div>




                                    <?php //pr($related_recipe); die;  ?>

                    </div>




                    <div class="form-group">
                        <div class="col-sm-12 text-right m-t-sm">
                    <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL', $langarray), array('controller' => 'orders', 'action' => 'view',$orderid), array('class' => 'btn btn-white')); ?>
                    <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE', $langarray), ['class' => 'btn btn-primary']); ?>
                        </div>
                    </div>            <?php echo $this->Form->hidden('prev_toolid', ['value' => $recipe->tool_id]); ?>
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
</script>
<script>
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
            var business = $(this).val();
            //var dInput = $(this).val();
            $.ajax({
                type: "post",
                url: base_url + "/admin/recipes/ajax-get-tools",
                data: 'id=' + business,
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
                $(this).parent().parent().next().find("select").next().show();
                $(this).parent().parent().next().find("select").next().next().show();
                $(this).parent().parent().next().find("select").next().next().next().show();
            } else
            {
                $(this).parent().parent().next().find("select").next().hide();
                $(this).parent().parent().next().find("select").next().next().hide();
                $(this).parent().parent().next().find("select").next().next().next().hide();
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
                current.parent().next().append('<div class="appendparam"><input type="text" name="process_params_vals[' + valueid + '][]"><i class="fa fa-plus extraparams1" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i></div>');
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
                current.parent().parent().append('<div class="appendparam"><input type="text" name="process_params_vals[' + valueid + '][]"><i class="fa fa-plus extraparams1" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i></div>');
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
        $("#commentForm").validate({
            rules: {
                recipe_name: "required",
                recipeid: "required",
                routeid: "required",
                recipe_dependent: "required",
                business_unit_id: "required",
                tool_id: "required",
//                tool_id: {
//                    required: function (element) {
//                        return ($("#business-unit-id").val() != "");
//                    }
//                }
            },
            messages: {
                recipe_name: "Please enter a recipe name",
                recipeid: "Please enter a recipe id",
                routeid: "Please enter a PD ID",
                recipe_dependent: "Please select a recipe dependent",
                business_unit_id: "Please select a organization",
                tool_id: "Please select a tool related to department"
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

