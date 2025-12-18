<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Synonym $synonym
 */
?>
<style>
.new-radio-button [type="radio"]:checked + label, [type="radio"]:not(:checked) + label {padding-top: 8px;}
</style>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('ADD_SYNONYM_FOR_PROCESS_PARAMETER_VALUES_HEADING',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($synonym, ['class' => 'form-horizontal','id' => 'commentForm', 'onSubmit'=>'return validateForm();']) ?>

                    
                    <div class="row">
                        <div class="col-md-6 col-sm-4 col-xs-12">
                            <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->langSettings('PROCESS_TYPE_FIELD_TYPE',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('PROCESS_TYPE_FIELD_TYPE', $setlanguage) ?>

                        </label>
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('ptype', ['options' => $ptype, 'class' => 'form-control', 'label' => false,'empty' => 'Please Select','value' => $synonym['process_type_id']]); ?>
                                    <span id="ptype_name_error" class="error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label class="col-lg-12  control-label"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$setlanguage) ?><span class="star">*</span>
                                    <?= $this->Custom->langtextSettings('PROCESS_PARAMS_VALUE_FIELD_NAME', $setlanguage) ?>
                                </label>
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('process_parameter_id', ['options' => $processParameters, 'class' => 'form-control', 'label' => false,'empty' => 'Please Select','value' => $synonym['parameter_id']]); ?>
                                     <span id="param_name_error" class="error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-4 col-xs-12" id="processparamvaldata" style="display:none">
                            <div class="form-group height-label">
                                <label class="col-lg-12 control-label">
                                    <?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$setlanguage) ?><span class="star">*</span>
                                    <?= $this->Custom->langtextSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE', $setlanguage) ?>
                                </label>
                                <!-- <div class="col-lg-12"><?php echo $this->Form->control('search', ['required'=>'false','class' => 'form-control', 'label' => false,'autocomplete' => 'off']); ?></div> -->
                            </div>
                            
                            <!-- <div id="processparamvaldata" style="display:none"> -->
                            <div class="new-radio-button" id = "radio_data">
                            <!-- </div> -->
                            </div>
                            <span id="ppv_error" class="error"></span>
                        </div>


                        <!-- <div class="col-md-6 col-sm-4 col-xs-12">
                          <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SYNONYM_FIELD_NAME',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('SYNONYM_FIELD_NAME', $setlanguage) ?>
                             </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('name', ['required'=>'false','class' => 'form-control', 'label' => false,'autocomplete' => 'off']); ?></div>
                            <input type="hidden" name="checkval" class="checkval">
                            </div>
                            <span id="name_error" class="error"></span>
                        </div> -->

                    <!-- <div class="col-md-6 col-sm-4 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SYNONYM_FIELD_NAME', $setlanguage) ?>
                            <span class="star">*</span>
                            <?= $this->Custom->langtextSettings('SYNONYM_FIELD_NAME', $setlanguage) ?>
                            </label>
                                <div class="col-lg-12 orderslist">
                                    <div class="params_val-main stakes">
                                        <input type="email" name="names[]" placeholder="" class="syno_values stakeholders" value="">
                                        <div class="paramsnewadd">
                                            <i class="fa fa-plus extrasyno" aria-hidden="true" title="Add New Stakeholder">
                                            </i>
                                        </div>
                                    <div class="appendtext">
                                    <?php if(!empty($synonym['name'])) {
                                    $total_stakes = count(explode(",",$synonym['name']));
                                    $sholders = explode(",",$synonym['name']);
                                    for($start=0;$start<$total_stakes;$start++){
                                    ?>  
                                    <div class="appendparam syno_div orderminus"><input type="text" readonly name="names1[]" placeholder="" value="<?php echo $sholders[$start]; ?>">
                                      <i class="fa fa-times minusrow" aria-hidden="true" title="Remove Synonym"></i></div>
                                  <?php } } ?>
                                    </div>
                                    </div> 
                                    </div>
                            </div>
                            <input type="hidden" name="checkval" class="checkval">
                            
                            <span id="name_error" class="error"></span>
                        </div> -->
                        <div class="col-md-6 col-sm-4 col-xs-12 synonym_param_values" style="display:none">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">     
                                <?= $this->Custom->langSettings('SYNONYM_FIELD_NAME',$setlanguage) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->langtextSettings('SYNONYM_FIELD_NAME', $setlanguage) ?>
                            </label>
                                <div class="col-lg-12 custom_ptype">
                                    <?php //echo $this->Form->control('process_value_id', ['required' => true,'multiple' => 'multiple', 'class' => 'chosen-select', 'options' => $processTypes, 'label' => false]); ?>
                                </div>
                            </div>

                        </div>
                        <span id="name_error" class="error"></span>
                    </div> <!-- row end -->

                    <div class=" text-right m-t-sm">
                         <?php echo $this->Html->link($this->Custom->langSettings('ADD_SITE_CANCEL_BUTTON',$setlanguage), array('controller' => 'synonyms', 'action' => 'index','?' => $refer_url), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('ADD_SITE_CANCEL_BUTTON', $setlanguage)));?>
                         <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('UPDATE_SITE_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('UPDATE_SITE_BUTTON', $setlanguage)]); }?>
                    </div>
                    
                    <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>


<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<?= $this->Html->script('bootstrap-select.js') ?>
<?= $this->Html->script('jquery.transfer.js?v=0.0.6') ?>
<script>
    $(document).on('change', '#ptype', function () {
            $('#search').val('');
            $('#processparamvaldata').hide();
            $('#radio_data').empty();
            $('.checkval').val('');
            var dInput = $(this).val();
            $.ajax({
                type: "post",
                url: base_url + "admin/process-parameter-values/ajax-get-params-by-type",
                data: 'id=' + dInput,
                success: function (data) {
                    $("#process-parameter-id").html(data);
                }
            });  
    });

        $(document).on('click', '.orderslist i.extrasyno', function (e) {
    var syno_val = $(".syno_values").val();
     syno_val = $.trim(syno_val);
    var totalmail = 0;
    
    if ($.trim(syno_val).length == 0) {
         
        //alert($.trim(syno_val).length);
        swal({
            text: "Please enter Synonym.",
            icon: "warning",
        });
        e.preventDefault();
        //totalmail == 0)
        //alert('Please enter valid email address');
       
    }
    $(".syno_div input[type=text]").each(function (index) {
       //if ($(this).val() != "") {
        if ($(this).val().toLowerCase() === syno_val.toLowerCase()) {
                    swal({
                        text: "You can not use same synonym multiple time.",
                        icon: "warning",
                    });
                    //alert('You can not use same email for multiple time.');
                    e.preventDefault();
                    totalmail = 1;
                }
        //}
        
    });
    
    if (totalmail == 0 && $.trim(syno_val).length != 0) {
        syno_val = $.trim(syno_val);
        var valueid = $(this).attr("data-attr");
        $(this).parent().next().append('<div class="syno_div appendparam orderminus"><input type="text" readonly value="' + syno_val + '" placeholder="" name="names1[]" class="stakeholdersAdded"><i class="fa fa-times minusrow"  aria-hidden="true" title="Remove Synonyms"></i></div>');
        $(".syno_values").val('');
    }


});
    
    $(document).on('change', '#process-parameter-id', function () {
            $('#search').val('');
            $('#processparamvaldata').hide();
            $('#radio_data').empty();
            $('.checkval').val('');
            var dInput = $(this).val();
            var synoId = "";
            var alreadycheckedval = "";
            var val = "";
            $.ajax({
                type: "post",
                 url: base_url + "/admin/synonyms/getProcessParameterValues/"+synoId,
                data: {serach : val,checkedvalue : alreadycheckedval,id : dInput},
                dataType: 'json',
                success: function (data) {
                    console.log(data);
                    if(data.status == 'success'){
                        $('#processparamvaldata').show();
                        $('.synonym_param_values').show();
                        $('#radio_data').empty();
                        $('#radio_data').html(data.data);
                        $('.custom_ptype').html(data.data1);
                    }
                    if(data.status == 'error'){
                        $('#processparamvaldata').show();
                        $('#radio_data').empty();
                        $('#radio_data').text("No result found");

                    }
                }
            });  
    }); 
    
    window.synoId = '<?= $synonym->id ?>';
    function validateForm(){
        var count = 0;
        var err = 0;
        var errtext = "";
       $('#name_error').text("");
       // var totalChecked = $('input[type=checkbox][class="ppval_child"]:checked').length;
        // var ppval = $("input[name='ppval_btn']:selected").val();
       // var totalChecked = $("input[name='ppval_btn']:selected").length;
       var ppval = $(".ppvalselect option:selected").val();
       var totalChecked = $(".ppvalselect option:selected").length;
        if(totalChecked>0){        
            $('#ppv_error').text("");
            //return true;        
        }else{
            $('#ppv_error').text("Please select atleast one process param value");
            //return false;
            err++;

        }
        //var nameval = $('#name').val();
        var process_parameter_id = $(document).find('#process-parameter-id').val();
        var ptype = $('#ptype').val();
        var pvalue = $('.select_pp_values').val();
        if(process_parameter_id == "" || process_parameter_id == "undefined") {
            $('#param_name_error').text("Please select parameter name");
            err++;
        }else{
            $('#param_name_error').text("");
        }
        if(ptype == "" || ptype == "undefined") {
            $('#ptype_name_error').text("Please select process area");
            err++;
        }else{
            $('#ptype_name_error').text("");
        }
        if(pvalue == "" || pvalue == "undefined") {
            $('#name_error').text("Please select synonym");
            err++;
        }else{
            $('#name_error').text("");
        }

        /*$(".syno_div input[type=text]").each(function (index) {
            var nameval = $(this).val();
                if($.trim(nameval) != "") {
                    count++;
                $.ajax({
                    type: "POST",
                    url: base_url + "admin/synonyms/check-name-exist-or-not/",
                    data: "name="+nameval + '&ppval='+ppval+ '&id=' + synoId,
                    dataType: 'json',
                    async: false,
                    success: function(data)
                    {
                        if(data.status == 'exist')
                        {
                            err++;
                             errtext = errtext + "," + nameval + " already exits."
                            
                            response = false;
                        
                        }else
                        {
                            response = true;
                            // $('.addbtn').attr("disabled", false);
                        }
                    }
                });

                }
                
         });
        $('#name_error').text(errtext);
        if(count == 0) {
            $('#name_error').text("Please enter name"); 
            err++;
        }*/

        if(err == 0) {
            return true;   
        }
        else {
         return false;   
        }
    }

    $(document).on('keyup','#search',function(){
        var val = $(this).val();
        //$(document).find('ppval_child')
        //var checkedvalue = [];
        var alreadycheckedval = $('.checkval').val();
        if(alreadycheckedval){
            alreadycheckedval = alreadycheckedval.split(',');
        }else{
            var alreadycheckedval = [];
        }
        
        $(".ppval_child").each(function () {
            if($(this).is(':checked'))
            {
                var sssid = $(this).val();
                var result = sssid.split(',');
                alreadycheckedval.push(result[0]);
            }
        });
        var checkedvalue = alreadycheckedval.join();
//        console.log(alreadycheckedval);
//        checkedvalue.forEach(function(item){
//            alert(item);
//            console.log(alreadycheckedval);
//        });
//        $('.checkval').val('');
//        $('.checkval').val(checkedvalue);
        //return false;
        //
        //if(val !== ""){
        var dInput = $('#process-parameter-id').val();
        $.ajax({
            type: "post",
            url: base_url + "/admin/synonyms/getProcessParameterValues/",
            data: {serach : val,checkedvalue : alreadycheckedval,id : dInput},
            dataType: 'json',
            success: function (data) {
                console.log(data);
                if(data.status == 'success'){
                    $('#processparamvaldata').show();
                    $('.synonym_param_values').show();
                    $('#radio_data').empty();
                    $('#radio_data').html(data.data);
                    $('.custom_ptype').html(data.data1);
                }
                if(data.status == 'error'){
                    $('#processparamvaldata').show();
                    $('#radio_data').empty();
                    $('#radio_data').text("No result found");
                }
            }
        });
        //}
    })

    $().ready(function() {
        $(window).keydown(function(event){
            if(event.keyCode == 13) {
              event.preventDefault();
              return false;
            }
        });
        
        $(document).on('click','.selectall', function(){
            if ($(this).is(':checked')) {
                $(this).parent().parent().find('.ppval_child').prop('checked', true);
            } else {
                $(this).parent().parent().find('.ppval_child').prop('checked', false);
            }
            
        })
        
        $(document).on('click','.ppval_child', function(){
            var sssid = $(this).val();
            var result = sssid.split(',');
            var alreadycheckedval = $('.checkval').val();
            var checkedval = [];
            if(jQuery(this).is(':checked')) {
                if(alreadycheckedval){
                    alreadycheckedval = alreadycheckedval.split(',');
                    alreadycheckedval.push(result[0]);
                    var checkedvalue = alreadycheckedval.join();
                    $('.checkval').val('');
                    $('.checkval').val(checkedvalue);
                }else{
                    $('.checkval').val(result[0]);
                }
            }else{
                if(alreadycheckedval){
                    alreadycheckedval = alreadycheckedval.split(',');
                    if(jQuery.inArray(result[0], alreadycheckedval) !== -1){
                        alreadycheckedval.forEach(function(item){
                            if(item != result[0]){
                                checkedval.push(item);
                            }

                        });
                        var checkedvalue = checkedval.join();
                        $('.checkval').val('');
                        $('.checkval').val(checkedvalue);
                    }
                }
            }
            var here = $(this);
            var allchildtotal = $(this).parent().parent().find('.ppval_child').length;
            var totalChecked = 0;
            $(this).parent().parent().find('.ppval_child').each(function(){
                if ($(this).is(':checked')) {
                    totalChecked = totalChecked + 1;
                }
            });
            if(totalChecked === allchildtotal){
                here.parent().parent().parent().find('.selectall').prop('checked', true);
            }else{
                here.parent().parent().parent().find('.selectall').prop('checked', false);
            }
            //console.log(totalChecked + 'dddd');
            //console.log(allchildtotal + 'dddd');
        })
        var dInput = $('#process-parameter-id').val();
        $.ajax({
            type: "post",
            url: base_url + "/admin/synonyms/getProcessParameterValues/"+synoId,
            data: {id : dInput},
            dataType: 'json',
            success: function (data) {
                console.log(data);
                if(data.status == 'success'){
                    $('#processparamvaldata').show();
                    $('.synonym_param_values').show();
                    $('#radio_data').empty();
                    $('.checkval').val(data.ids);
                    $('#radio_data').html(data.data);
                    $('.custom_ptype').html(data.data1);
                }
            }
        });

        jQuery.validator.addMethod("checkboxValidate",function(value, element) {
            var totalChecked = $('input[type=checkbox][class="ppval_child"]:checked').length;
            console.log(totalChecked);
                if(totalChecked > 0){
                    return true;
                }else
                {
                    return false;
                }
                
                
            }
        );

        jQuery.validator.addMethod("checkName",function(value, element) {
            var response = true;  
                if(value){
                   $.ajax({
                        type: "POST",
                        url: base_url + "admin/synonyms/check-name-exist-or-not/"+value,
                        data: "name="+value+ '&id=' + synoId,
                        success: function(data)
                        {
                            if(data.status == 'exist')
                            {
                                response = false;
                            }else
                            {
                                 // alert(response);
                                response = true;
                            }
                        }
                    });
                }else
                {
                    response = true;
                }
                
                return response;
            });
        
        jQuery.validator.addMethod("nameRegex", function(value, element) {             
            return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
        }, "Name must contain only letters & space");

        // validate signup form on keyup and submit
        // $("#commentForm").validate({
        //         rules: {
        //                name: {
        //                    required: true,
        //                     normalizer: function(value){
        //                         return $.trim(value);
        //                    },
        //                     checkName: function (element) {
        //                        return true;
        //                 }
        //                 },
        //                 "process_parameter_values_id[]": {
        //                     required: true, 
        //                     checkboxValidate: function (element) {
                                
        //     console.log(totalChecked);
        //                         return true;                           
        //                 }
        //                 }   
        //         },
        //         messages: {
        //                  name: {required:"Please enter a synonym name!",
        //                 checkName: "Name already exists"
        //                 },
        //                 process_parameter_values_id:{
        //                 required: "Please select parameter value.",
        //                 checkboxValidate: "Please select parameter value.",
                       
        //                 } 
                        

                        

        //         }
        // });


         



    });
</script>
