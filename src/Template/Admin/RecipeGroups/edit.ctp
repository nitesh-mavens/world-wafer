<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RecipeGroup $recipeGroup
 */

use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>
                        <?= $this->Custom->getLangSettings('EDIT_RECIPE_GROUP', $langarray) ?>
                        <?php $languageSetting = $this->viewVars['lang_record'];
                        ?>
                        <small></small>
                    </h5>
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create($recipeGroup, ['class' => 'form-horizontal', 'id' => 'commentFormm']) ?>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="row">
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                        <div class="form-group height-label-1">
                                            <label class="col-lg-12 control-label">
                                                <?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_ID', $langarray) ?>
                                                <span class="star">*</span>
                                                <?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_ID', $textlangarray) ?>
                                            </label>
                                            <div class="col-lg-12"><?php echo $this->Form->control('groupname', ['type' => 'text', 'class' => 'form-control', 'label' => false, 'required' => 'false']); ?></div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                        <div class="form-group"><label class="col-lg-12 control-label">
                                                <?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE', $langarray) ?>
                                                <span class="star">*</span>
                                                <?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE', $textlangarray) ?>
                                            </label>
                                            <div class="col-lg-12"><?php echo $this->Form->control('wafer_id', ['id' => 'wafer-id', 'options' => $allWafers,'empty' => 'Please Select', 'class' => 'form-control', 'label' => false,'default'=> $wafer_type_id,'required' => false]); ?></div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                        <div class="form-group height-label-1"><label class="col-lg-12 control-label">

                                                <?= $this->Custom->getLangSettings('SELECT_RECIPE_GROUP', $langarray) ?>
                                                <span class="star">*</span>
                                                <?= $this->Custom->getLangSettings('SELECT_RECIPE_GROUP', $textlangarray) ?>
                                            </label>
                                            
                                            <div class="col-lg-12">
                                                <div class="params_val-main stakes">
                                                    <?php echo $this->Form->select('recipe_id', $options,['id' => 'recpie-id','class' => 'chosen-select form-control','empty' => 'Please Select','label' => false, 'required' => false]);?>
                                                    <?php //echo $this->Form->control('recipe_id', ['id' => 'recpie-id', 'options' => $allrecipes,'empty' => 'Please Select', 'class' => 'chosen-select form-control', 'label' => false, 'required' => false]); ?>
                                                    <div class="paramsnewadd">
                                                        <i class="fa fa-plus extraparamss" aria-hidden="true" title="Add Recipe For Group">

                                                        </i></div><div class="appendtext"></div></div> 
                                            </div>
                                            
                                        </div> 
                                    </div>
                                    <!--div class="col-md-12 col-sm-12 col-xs-12">
                                        <div class="form-group height-label-1">

                                            <label class="col-lg-12 control-label">Upload Recipe CSV</label>
                                            <div class="col-lg-12">
                                                <div class="file-up">
                                                    <span class="btn btn-default select_csv">Upload CSV file</span> 
                                                    <span class="image_name"></span>
                                                    <?php echo $this->Form->control('file', ['required' => 'false','id' => 'get_csv','type' => 'file', 'class' => 'form-control get_csv', 'label' => false,'style' => 'display:none;']); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div-->
                                                                   
                                </div>
                            </div>
                            <div class="col-md-7"> 
                                <div class="row">
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                        <div class="form-group"><label class="col-lg-12 control-label">
                                                <?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_DESCRIPTION', $langarray) ?>
                                                <?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_DESCRIPTION', $textlangarray) ?>
                                            </label>
                                            <div class="col-lg-12">
                                                <?php echo $this->Form->control('group_description', ['type' => 'textarea', 'class' => 'form-control textarea-height m-b', 'label' => false, 'required' => 'false']); ?>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        

                    </div>

                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <table class="footable table table-striped table-bordered table-hover m-t-md pull-left pagin-table"  data-page-size="50" data-filter=#filter>
                                    <thead>
                                        <tr>                                                
                                            <th scope="col" data-sort-ignore="true">
                                            </th>
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?>
                                            </th>
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?>
                                            </th>
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL',$langarray) ?>
                                            </th>
                                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?>
                                            </th>

                                            <th scope="col" data-sort-ignore="true"  data-hide="phone,tablet" class="actions">
                                                <?= $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray) ?>
                                                <?= $this->Custom->getLangSettings('COMMON_ACTIONS', $textlangarray) ?>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>                           
                                                                                                
                                           <?php                            
                                                $count =  count($groupRecipes);                                            
                                                //pr($groupRecipes);
                                                $html = '';
                                                if(!empty($count >0 )){
                                                    $i = 1;
                                                    foreach($groupRecipes as $recipes){
                                                        //pr($recipes);
                                                        //$html .= '<tr><td>'.$recipes['name'].'<input type="hidden" readonly value='.$recipes['recipe_id'].' name="recipe_group[]"></td><td><i class="fa fa-trash-o delete_recipe_db" id = '.$recipes['id'].' aria-hidden="true" title="Delete"></i></td></tr>';
                                                        $html .='<tr><td class=""><i class="fa fa-bars handle" aria-hidden="true"></i></td>
                                                                <td>'.$recipes['name'].'</td><td>'.$recipes['logicalId'].'</td>
                                                                <td>'.$recipes['toolName'].'</td>
                                                                <td><input type="text" class="waferInputBox" name="cost[]" size="1" value='.$recipes['cost'].'></td>
                                                                <td><a href="javascript:void(0)"><i class="fa fa-copy copyRecipeRow" aria-hidden="true" title="Copy"></i></a><a href="javascript:void(0)"><i class="fa fa-remove delete_recipe" aria-hidden="true" title="Remove"></i></a></td>
                                                                <input type="hidden" readonly value="'.$recipes['toolId'].'" name="tool_id[]"><input type="hidden" readonly value="'.$recipes['recipe_id'].'" name="recipe_group[]"></tr>';
                                                        $i++;
                                                    }
                                                    echo $html;
                                                    
                                                }
                                                ?>        
                                               
                                    </tbody>                                            
                                </table>
                            </div>
                        </div>
                    </div>
                   <div class="col-md-12">
                        <div class="row">
                            <div class="text-right m-t-sm">
                                <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL', $langarray), array('controller' => 'recipeGroups', 'action' => 'index'), array('class' => 'btn btn-white')); ?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE', $langarray), ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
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
        
        $(document).on("click",".select_csv",function(){
            $(".get_csv").trigger("click");
        });
        
        $(document).on("change",".get_csv",function(){

            var csv = $("#get_csv")[0].files[0];
            var csv1 = $("#get_csv")[0].files;
            
            
            if (csv != null && typeof csv != 'undefined') {
                var size = parseFloat(csv.size / 1024).toFixed(2);
                var csv_name = csv.name;
                var csv_type = csv.type.split("/");
                
                if (csv_type[1] !== "csv") {
                    //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG");
                    swal({
                        text: "Invalid Format. Allowed Format: CSV",
                        icon: "warning",
                    });
                    return false;
                }
                else if(size > 970 ){
                    //alert("Invalid Image Size. Image size must be less than 1 MB");
                    swal({
                        text: "Invalid CSV Size. CSV size must be less than 1 MB",
                        icon: "warning",
                    });
                    return false;
                }
                else {
                    var form = $('#commentFormm');
                    var formData = new FormData($("#commentFormm")[0]);
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/recipeGroups/upload-recipe-csv",
                        data: formData,
                        dataType:'json',
                        contentType: false,
                        cache: false,
                        processData: false,
                        success: function (data) {
                            console.log(data['status']);
                            if (data['status'] == "error")
                            {
                                swal({
                                    text: "Unable to find Recipe, Check line " + data['line'] +".",
                                    icon: "warning",
                                });
                                return false;
                            } else
                            {
                                if($.isEmptyObject(data['recipes'])){
                                    swal({
                                        text: "No recipe to upload",
                                        icon: "warning",
                                    });
                                }else{
                                    for (var i in data['recipes']) 
                                    {
                                        var recipe = data['recipes'][i];
                                        $('.footable.pagin-table').show();
                                        $(document).find('.footable tbody').append('<tr><td class=""><i class="fa fa-bars handle" aria-hidden="true"></i></td><td>'+ recipe['recipename'] +'</td><td>'+ recipe['recipid'] +'</td><td>'+recipe['toolname']+'</td><td><input type="text" class="waferInputBox" name="cost[]" size="1" value='+recipe['cost']+'></td><td><a href="javascript:void(0)"><i class="fa fa-copy copyRecipeRow" aria-hidden="true" title="Copy"></i></a><a href="javascript:void(0)"><i class="fa fa-remove delete_recipe" aria-hidden="true" title="Remove"></i></a></td><input type="hidden" readonly value="' + recipe['toolid'] + '" name="tool_id[]"><input type="hidden" readonly value="' + recipe['id'] + '" name="recipe_group[]"></tr>');
                                    }
                                }
                            }

                        }
                    });
                    
                    $(document).find(".image_name").html(csv_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
                    $(document).find(".select_csv").html("Change");

                }
                readURL(this);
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
        $("#commentFormm").validate({
            rules: {
                groupname: {
                    required: true,
                    normalizer: function(value){
                        return $.trim(value);
                    }
                },
                group_description: {
                    required: true,
                    normalizer: function(value){
                        return $.trim(value);
                    }
                },
                wafer_id: "required",
                // routeid: "required",
                // recipe_dependent: "required",
                // business_unit_id: "required",
                
                // recpie_id: {
                //     required: function (element) {                        
                //         return ($(".footable tr").length != "");
                //     }
                // }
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
                groupname: "Please enter a group name",
                group_description: "Please enter group description",
                wafer_id: "Please select wafer type",
                //recpie_id: "Please enter a route id",
                // recipe_dependent: "Please select a recipe dependent",
                // business_unit_id: "Please select a organization",
                // //department_id: "Please select a department",
                // tool_id: "Please select a tool related to department"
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
        $(this).parent().next().append('<div class="appendparam"><input type="text" class="measure_items" name="process_params_vals[' + valueid + '][]"><i class="fa fa-plus extraparams1" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="' + valueid + '" aria-hidden="true" title="Add New Parameters"></i></div>');
        }
     });
    $(document).on('click', 'i.extraparamss', function () {

        var recpval = $("#recpie-id").val();
       
        if(recpval != ''){
        var count = parseInt($(document).find('.footable tbody tr').length); 
        count = count+1;
        //var select_second = parseInt($('select#second').val(), 10);       
        //var recpvalname = $("#recpie-id option:selected").text();
        var recpvalname = $("#recpie-id option:selected").attr('name');
        var logicalid = $("#recpie-id option:selected").attr('logicalid');
        var toolid = $("#recpie-id option:selected").attr('toolid');
        var toolname = $("#recpie-id option:selected").attr('toolname');
        var toolcost = $("#recpie-id option:selected").attr('toolcost'); 
        $('.footable.pagin-table').show();
        $(document).find('.footable tbody').append('<tr><td class=""><i class="fa fa-bars handle" aria-hidden="true"></i></td><td>'+ recpvalname +'</td><td>'+ logicalid +'</td><td>'+toolname+'</td><td><input type="text" class="waferInputBox" name="cost[]" size="1" value='+toolcost+'></td><td><a href="javascript:void(0)"><i class="fa fa-copy copyRecipeRow" aria-hidden="true" title="Copy"></i></a><a href="javascript:void(0)"><i class="fa fa-remove delete_recipe" aria-hidden="true" title="Remove"></i></a></td><input type="hidden" readonly value="' + toolid + '" name="tool_id[]"><input type="hidden" readonly value="' + recpval + '" name="recipe_group[]"></tr>');        
        }
        else
        {   
            swal({
                text: "Please Select any recipe",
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
                text: "Please Select any recipe",
                icon: "warning",
            });
            //alert("Please Select any value");
        }
    });
    $(document).on('click','.delete_recipe_db',function(e){
        
        var relation_id = $(this).attr('id');
        
        e.preventDefault();
        var recipe_id = $(this).attr("id");
         if (confirm("Are you sure you want to delete ?")) {
                $(this).parents("tr").remove();
                $.ajax({
                     type: "post",
                     url: base_url + "/admin/recipeGroups/deleteRecipe/" + relation_id,
                     //data: 'recipeArray=' + recipeArray,
                     success: function (data) {
                     }
                 });
         }
    })
    $(document).on('click','.delete_recipe',function(){
        var count = $('.footable tbody tr').length;
        //alert(count);
        //return false;
        $(this).closest('tr').remove();
    })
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
    $(document).on('click', '.copyRecipeRow', function () {
        
        var $tr = $(this).closest('tr');
        var $clone = $tr.clone();
        $tr.after($clone);

    });
    </script>

 
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.js"></script> 



<script type="text/javascript">
  $('tbody').sortable({
      handle: ".handle"
  });
</script>

