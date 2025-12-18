<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight ddd">

    <div class="row">

        <div class="col-lg-12">
            
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('RECIPE_VIEW_TITLE_EDIT', $langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">
                 <?= $this->Form->create(null, ['url' => ['controller' => 'recipes', 'action' => 'similarrecipe'], 'class' => 'form-horizontal', 'type' => 'post']) ?>
                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group tool_idss"><label class="col-lg-12 control-label">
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
                        <div class="col-md-6 col-sm-6">
						<label class="col-lg-12 col-sm-12 blank-label"> &nbsp; </label>
						
                     <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE', $langarray), ['class' => 'btn btn-primary']); ?>
                        </div>
                    </div>
  <?= $this->Form->end() ?>
  
  <hr />
  
  
  
  <?= $this->Form->create($recipe, ['class' => 'form-horizontal', 'id' => 'commentForm']) ?>
<div class="row">
                    <div class="col-md-12">

                        
                        
                        
                        <div class="row">
 <div class="col-md-12">
   <div class="row">
       <!--div class="col-md-4 col-sm-4 col-xs-12">
            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME', $langarray) ?>
                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME', $textlangarray) ?>
                    <span class="star">*</span></label>
                <div class="col-lg-12"><?php echo $this->Form->control('recipe_name', ['class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
            </div>
        </div-->
    <div class="col-md-4 col-sm-6 col-xs-12">
        <div class="form-group height-label">
            <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?><span class="star">*</span>
                <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?>
            </label>
            <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','id' => 'site_id','options' => $sites,'value' => $selectedSites,'class' => 'form-control', 'label' => false]); ?></div>
            <input type="hidden" name="site_id" id="siteactualvalsuggestNote" value="<?= $selectedSites ?>">
        </div>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ID', $langarray) ?>
                                    <?php if($show_field){ ?>
                                        <span class="star">*</span>
                                    <?php }?>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('recipeid', ['type' => 'text', 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID', $langarray) ?>
                                    <?php if($show_field){ ?>
                                        <span class="star">*</span>
                                    <?php }?>
                                    
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('routeid', ['type' => 'text', 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                        
                        
                        
                          <div class="col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group"><label class="col-lg-12 control-label">

                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_DESCRIPTION', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_DESCRIPTION', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12">

                                    <?php echo $this->Form->control('description', ['type' => 'textarea', 'class' => 'form-control textarea-height m-b', 'label' => false, 'required' => false]); ?>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group"><label class="col-lg-12 control-label">

                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NOTE', $langarray) ?>
                                     <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NOTE', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12">

                                    <?php echo $this->Form->control('recipe_note', ['type' => 'textarea', 'class' => 'form-control textarea-height m-b', 'label' => false, 'required' => false]); ?>
                                </div>
                            </div>
                        </div>
       
                        <div class="col-md-4 col-sm-4 col-xs-12">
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
 
 
 </div></div>

 <div class="col-md-6">
 
                       <div class="row">

                       
                        

                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">

                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NEEDED_BEFORE', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12">
                                    <div class="params_val-main stakes">
                                        <?php echo $this->Form->control('before_recp', ['id' => 'before_recp', 'options' => $recipeDepds,'empty' => 'Please Select', 'class' => 'chosen-select form-control', 'label' => false, 'required' => false]); ?>
                                        <div class="paramsnewadd">
                                            <i class="fa fa-plus extraparamss0" aria-hidden="true" title="Add Before Recipe">

                                            </i></div><div class="appendtext"></div></div> 
                                </div>
                            </div>
                            
                            
                           
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">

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


                        

                      


                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION', $langarray) ?>
                                    <span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['options' => $businessUnits, 'class' => 'form-control select_business', 'label' => false,'empty' => 'Please Select', 'value' => $recipeCreatorBusinessUnit, 'required' => false]); ?></div>
                            </div>
                        </div>

                        <!--div class="col-md-6 col-sm-12 col-xs-12">
                         <div class="form-group department_drop">
                        </div>
                        </div-->

                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group tool_ids">
                                <label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID', $langarray) ?>

                                    <?php echo  $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID', $textlangarray); ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('tool_id', ['options' => $tools, 'empty' => 'Select Tool', 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
                            </div>
                        </div>
                                <div class="col-md-12 col-sm-12 col-xs-12 ptypeajax" style="display:none;">
                            <div class="form-group process_types"><label class="col-lg-12 control-label">

                                    <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE', $langarray) ?>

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
                               
                                <div class="col-lg-12"><?php echo $this->Form->control('recipe_type', ['options' => array('BEOL', 'BOTH', 'FEOL'), 'class' => 'form-control', 'label' => false, 'required' => false]); ?></div>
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
</div></div>
</div>


                   
                        <div class="text-right m-t-sm">
                            <?php //echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL', $langarray), array('controller' => 'orders', 'action' => 'edit',$orderid), array('class' => 'btn btn-white')); ?>
                            <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE', $langarray), ['class' => 'btn btn-primary']); ?>
                        </div>
                    
                    <?= $this->Form->end() ?>
  
  
  
  
  
  
  
  
  
  
  
  
                </div>
               
            </div>
        </div></div>
</div>

<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';

</script>
<script>
    $(document).ready(function () {
        $('.select_business').value().trigger('change');
        //$('.chosen-select').chosen({search_contains:true});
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
                
                var dInput = $(this).val();
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/recipes/ajax-get-tools",
                    data: 'id=' + dInput,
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

        $(".tool_ids").hide();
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
        //$("#business-unit-id").val("");
        $(".parameter_section").hide();
        $(document).on('change', '#tool-id', function () {
            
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
        $(document).on('change','#site_id',function(){
            var selected = $(this).val();
            $('#siteactualvalsuggestNote').val(selected);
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
    $(document).ready(function () {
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
                //recipe_name: "required",
                recipeid: {
                    required: function (element) {
                        return ($("#site_id").val() != "2");
                    },
                    checkRecipeId: function (element) {
                        return ($("#site_id").val() != "2");
                    }
                },
                //recipeid: "required",
                //routeid: "required",
                routeid:{
                    required: function (element) {
                        return ($("#site_id").val() != "2");
                    }
                },
                recipe_dependent: "required",
                business_unit_id: "required",
                tool_id: {
                    required: function (element) {
                        return ($("#business-unit-id").val() != "");
                    }
                }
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
            },
            messages: {
                //recipe_name: "Please enter a recipe name",
                recipeid: {
                    required: "Please enter a recipe id",
                    checkRecipeId: "Logical recipe is already exists."
                },
                //recipeid: "Please enter a recipe id",
                routeid: "Please enter a route id",
                recipe_dependent: "Please select a recipe dependent",
                business_unit_id: "Please select a organization",
                //department_id: "Please select a department",
                tool_id: "Please select a tool related to department"
            }
        });
    });

    $(document).off('click','i.extraparams').on('click', 'i.extraparams', function () {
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
        //$(this).parent().next().append('<div class="appendparam"><input type="text" class="measure_items" name="process_params_vals[' + valueid + '][]"><i class="fa fa-plus extraparams1" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i></div>');
        $(this).parent().next().append('<div class="appendparam"><input type="text" class="measure_items" name="process_params_vals[' + valueid + '][]"><i class="fa fa-minus minusrow" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i></div>');
        }
     });
    $(document).off('click','i.extraparamss0').on('click', 'i.extraparamss0', function () {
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
    $(document).off('click','i.extraparamss1').on('click', 'i.extraparamss1', function () {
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
    $(document).off('click','i.extraparams1').on('click', 'i.extraparams1', function () {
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

