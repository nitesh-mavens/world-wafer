<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 */
?>
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Edit Recipes <small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($recipe, ['class' => 'form-horizontal','id'=>'commentForm']) ?>
                    
                    
                    <div class="row">
                    
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group height-label"><label class="col-lg-12 control-label"><?php $languageSetting  = $this->viewVars['lang_record'];
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_NAME') ? $var[$setlanguage] : "";
                                }); 
                            ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('recipe_name', ['class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                        </div>
                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group height-label"><label class="col-lg-12 control-label"><?php 
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_ID') ? $var[$setlanguage] : "";
                                }); 
                            ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('recipeid', ['type' => 'text', 'class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                        </div>
                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group height-label"><label class="col-lg-12 control-label"><?php 
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_ROUTE_ID') ? $var[$setlanguage] : "";
                                }); 
                            ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('routeid', ['type' => 'text', 'class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                        </div>
                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group height-label"><label class="col-lg-12 control-label"><?php 
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_WITNESS_WAFER') ? $var[$setlanguage] : "";
                                }); 
                            ?></label>
                        <div class="col-lg-12"><div class="input checkbox">
     <?php  echo $this->Form->checkbox('is_wafer', ['label' => true , 'class' => 'mar-left']); ?> <label for="witness-wafer">Witness Wafer</label>
                                </div></div>
                        </div>
                        </div>
                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group height-label"><label class="col-lg-12 control-label"><?php 
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_RECIPE_NEEDED_BEFORE') ? $var[$setlanguage] : "";
                                }); 
                            ?></label>
                            <div class="col-lg-12"> <?php echo $this->Form->control('recipe_dependent', ['options'=>$recipeDepds,'multiple'=>'multiple','class' => 'chosen-select' , 'label' => false,'required' => false,'default' => $related_recipe]); ?>
                          </div>
                        </div>
                        </div>
                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group height-label"><label class="col-lg-12 control-label"><?php 
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_RECIPE_NEEDED_AFTER') ? $var[$setlanguage] : "";
                                }); 
                            ?></label>
                            <div class="col-lg-12"> <?php echo $this->Form->control('recipe_after_dependent', ['options'=>$recipeDepds,'multiple'=>'multiple','class' => 'chosen-select' , 'label' => false,'required' => false,'default' => $after_related_recipe]); ?>
                          </div>
                        </div>
                        </div>
                        
                         <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group height-label"><label class="col-lg-12 control-label"><?php 
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_DESCRIPTION') ? $var[$setlanguage] : "";
                                }); 
                            ?></label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('description', ['type' => 'textarea', 'class' => 'form-control m-b', 'label' => false,'required' => false]); ?>
                            </div>
                        </div>
                        </div>
                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group"><label class="col-lg-12 control-label"><?php 
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_RECIPE_NOTE') ? $var[$setlanguage] : "";
                                }); 
                            ?></label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('recipe_note', ['type' => 'textarea', 'class' => 'form-control m-b', 'label' => false,'required' => false]); ?>
                            </div>
          
                        </div>
                        </div>
                        
                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group"><label class="col-lg-12 control-label"><?php 
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_RECIPE_TYPE') ? $var[$setlanguage] : "";
                                }); 
                            ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('recipe_type', ['options' => array('FEOL', 'BEOL', 'BOTH'), 'class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                        </div>
                        
                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group"><label class="col-lg-12 control-label"><?php 
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_ORGANIZATION') ? $var[$setlanguage] : "";
                                }); 
                            ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['options' => $businessUnits,'class' => 'form-control select_business', 'label' => false,'empty'=>'Please Select','required' => false]); ?></div>
                        </div>
                        </div>
                        
                        
                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group department_drop">
     <label class="col-lg-12 control-label"><?php 
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_DEPARTMENT') ? $var[$setlanguage] : "";
                                }); 
                            ?></label><div class="col-lg-12"><?php echo $this->Form->control('department_id', ['options' => $departments,'class' => 'form-control department_id', 'label' => false,'empty'=>'Please Select','required' => false]); ?></div>
                        </div>
                        </div>
                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group tool_ids"><label class="col-lg-12 control-label"><?php 
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_TOOL_HEX_ID') ? $var[$setlanguage] : "";
                                }); 
                            ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('tool_id', ['options' => $tools,'empty' => 'Select Tool', 'class' => 'form-control', 'label' => false,'required' => false]); ?></div>
                        </div>
                        </div>
                        
                        <div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group parameter_section"><label class="col-lg-12 control-label"><?php 
                                array_filter($languageSetting, function ($var) use ($setlanguage) {
                                    echo ($var['language_variable'] == 'RECIPE_FIELD_SELECT_PROCESS_PARAMETERS') ? $var[$setlanguage] : "";
                                }); 
                            ?></label>
                            <div class="col-lg-12 process_params_ajax"><?php echo $parameters; ?></div>
                        </div>
                        </div>
                        
                       
                        
                    </div>

                        
                        
                    
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                             <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL',$langarray), array('controller' => 'recipes', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE',$langarray), ['class' => 'btn btn-primary']); ?>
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
        $(document).on('change', '.select_business', function () {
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
        });
        $(document).on('change', '.department_id', function () {
            $(".parameter_section").hide();
            if($(this).val() != "")
            {
                var business = $(".select_business").val();
                var dInput = $(this).val();
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/recipes/ajax-get-tools",
                    data: 'depart_id=' + dInput+'&bu_id='+business,
                    success: function (data) {
                        if(data != "")
                        {
                          $(".tool_ids").show();
                          $(".tool_ids").html(data);                           
                        }
                        else
                        {
                          $(".tool_ids").hide();                   
                        }

                    }
                });
            }
            else
            {
                $(".tool_ids").hide();
            }
        })
</script>
<script>
        $(document).on('change', '#tool-id', function () {
            if ($(this).val() != "")
            {
                var dInput = $(this).val();
                if (toolid == dInput)
                {
                    var actions_name = "ajax-get-process-params-edit";
                } else
                {
                    var actions_name = "ajax-get-process-params";
                }
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/process-parameters/" + actions_name,
                    data: 'id=' + dInput + '&recipeid=' + recipeid,
                    success: function (data) {
                        if (data != "")
                        {
                            $(".parameter_section").show();
                            $(".process_params_ajax").html(data);
                            if (toolid == dInput)
                            {
                                $(".params_val").hide();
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
        $( ".select_parameter" ).each(function( index ) {
          if (!$(this).is(':checked')) {
                   $(this).parents().next().find(".select_pp_values").next().hide();    
          }
        });
        $(document).on('click', '.select_parameter', function () {
            if ($(this).is(':checked'))
            {
                $(this).parent().next().find("select").next().show();
                $(this).parent().next().find("select").next().next().show();
                $(this).parent().next().find("select").next().next().next().show();
            } else
            {
                $(this).parent().next().find("select").next().hide();
                $(this).parent().next().find("select").next().next().hide();
                $(this).parent().next().find("select").next().next().next().hide();
            }    
        });
    $(document).on('click', 'i.extraparams', function () {
            var valueid = $(this).attr("data-attr");
            $(this).parent().next().append('<div class="appendparam"><input type="text" name="process_params_vals['+valueid+'][]"><i class="fa fa-plus extraparams1" data-attr="'+valueid+'" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="'+valueid+'" aria-hidden="true" title="Add New Parameters"></i></div>');
        });
        
         $(document).on('click', 'i.extraparams1', function () {
            var valueid = $(this).attr("data-attr");
            $(this).parent().parent().append('<div class="appendparam"><input type="text" name="process_params_vals['+valueid+'][]"><i class="fa fa-plus extraparams1" data-attr="'+valueid+'" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="'+valueid+'" aria-hidden="true" title="Add New Parameters"></i></div>');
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
                department_id: {
                              required: function (element) {
                                  return ($("#business-unit-id").val() != "");
                              }
                },
                tool_id: {
                              required: function (element) {
                                  return ($("#department-id").val() != "");
                              }
                }
            },
            messages: {
                recipe_name: "Please enter a recipe name",
                recipeid: "Please enter a recipe id",
                routeid: "Please enter a route id",
                recipe_dependent: "Please select a recipe dependent",
                business_unit_id: "Please select a business unit",
                department_id: "Please select a department",
                tool_id: "Please select a tool related to department"
            }
        });
    });
</script>

