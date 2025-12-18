<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */
?>
<style>
  img.api-loading {
        margin: 10%;
    }
    .api-loading {
        display: block;
        position: fixed;
        z-index: 9999;
        opacity: 0.4;
        background-repeat: no-repeat;
        background-position: center;
        left: 45%;
        bottom: 0;
        right: 0;
        top: 0;
        width: 100%;
        margin: 0 auto;
        left: 0;
        text-align: center;
        background: #fff;
        height: 100%;
    }
img#loading-image {
    margin: 10%;
}
#loading {
    display: block;
    position: fixed;
    z-index: 9999;
    opacity: 0.4;
    background-repeat: no-repeat;
    background-position: center;
    left: 45%;
    bottom: 0;
    right: 0;
    top: 0;
    width: 100%;
    margin: 0 auto;
    left: 0;
    text-align: center;
    background: #fff;
    height: 100%;
}
fieldset {
  display: inline-grid;
  line-height: 1.5;
}
.new-radio-button [type="radio"]:checked + label, [type="radio"]:not(:checked) + label {padding-top: 8px;}
</style>


<?= $this->Html->css('bootstrap-select.css') ?>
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
                                    <?php echo $this->Form->control('ptype', ['options' => $ptype, 'class' => 'form-control', 'label' => false,'empty' => 'Please Select']); ?>
                                    <span id="ptype_name_error" class="error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-4 col-xs-12" id="prosparramid" style="display:none">
                            <div class="form-group">
                                <label class="col-lg-12  control-label"><?= $this->Custom->langSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$setlanguage) ?><span class="star">*</span>
                                    <?= $this->Custom->langtextSettings('PROCESS_PARAMS_VALUE_FIELD_NAME', $setlanguage) ?>
                                </label>
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('process_parameter_id', ['options' => array(), 'class' => 'form-control', 'label' => false,'empty' => 'Please Select']); ?>
                                     <span id="param_name_error" class="error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-12" id="processparamvaldata" style="display:none">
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
                             <!-- <fieldset>
                             </fieldset> -->

                                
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
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SYNONYM_FIELD_NAME', $setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('SYNONYM_FIELD_NAME', $setlanguage) ?></label>
                                <div class="col-lg-12 orderslist">
                                    <div class="params_val-main"><input type="text" name="names[]" placeholder="" class="syno_values stakeholders">
                                        <div class="paramsnewadd">
                                        <i class="fa fa-plus extrasyno" aria-hidden="true" title="Add New Synonym"></i>
                                        </div>
                                        <div class="appendtext"></div>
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
                    </div> <!-- row end-->

                    <div class=" text-right m-t-sm">
                         <?php echo $this->Html->link($this->Custom->langSettings('ADD_SITE_CANCEL_BUTTON',$setlanguage), array('controller' => 'synonyms', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('ADD_SITE_CANCEL_BUTTON', $setlanguage)));?>
                         <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('ADD_SITE_BUTTON',$setlanguage), ['class' => 'btn btn-primary addbtn','title' =>  $this->Custom->getLangHelpTextSettings('ADD_SITE_BUTTON', $setlanguage)]); }?>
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
        var dInput = $(this).val();
        if(dInput == ""){
            $('#prosparramid').hide();
        }else{
            $('#prosparramid').show();
        }
            $('#search').val('');
            
            $('#processparamvaldata').hide();
            $('#radio_data').empty();
            $('.checkval').val('');
            
            $.ajax({
                type: "post",
                url: base_url + "admin/process-parameter-values/ajax-get-params-by-type",
                data: 'id=' + dInput,
                success: function (data) {
                    $("#process-parameter-id").html(data);
                }
            });  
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
    
    
    $(document).on('click', '.orderslist i.extrasyno', function (e) {
    var syno_val = $(".syno_values").val();
     syno_val = $.trim(syno_val);
     var ppval = $("input[name='ppval_btn']:checked").val();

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
    else {
        $.ajax({
            type: "POST",
            url: base_url + "admin/synonyms/check-name-exist-or-not/"+syno_val,
            data: 'name='+syno_val + '&ppval='+ppval,
            dataType: 'json',
            async: false,
            success: function(data)
            {
                if(data.status === 'exist')
                {
                    swal({
                        text: "Already Exists",
                        icon: "warning",
                    });
                
                }else
                {
                   // return true;
                    // if (totalmail == 0 && $.trim(syno_val).length != 0) {
                    //     syno_val = $.trim(syno_val);
                    //     var valueid = $(this).attr("data-attr");
                    //     $('.orderslist i.extrasyno').parent().next().append('<div class="syno_div appendparam orderminus"><input type="text" readonly value="' + syno_val + '" placeholder="" name="names1[]" class="stakeholdersAdded"><i class="fa fa-times minusrow"  aria-hidden="true" title="Remove Synonyms"></i></div>');
                    //     $(".syno_values").val('');
                    // }
                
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
        $('.orderslist i.extrasyno').parent().next().append('<div class="syno_div appendparam orderminus"><input type="text" readonly value="' + syno_val + '" placeholder="" name="names1[]" class="stakeholdersAdded"><i class="fa fa-times minusrow"  aria-hidden="true" title="Remove Synonyms"></i></div>');
        $(".syno_values").val('');
    }
    // if (totalmail == 0 && $.trim(syno_val).length != 0) {
    //     syno_val = $.trim(syno_val);
    //     var valueid = $(this).attr("data-attr");
    //     $(this).parent().next().append('<div class="syno_div appendparam orderminus"><input type="text" readonly value="' + syno_val + '" placeholder="" name="names1[]" class="stakeholdersAdded"><i class="fa fa-times minusrow"  aria-hidden="true" title="Remove Synonyms"></i></div>');
    //     $(".syno_values").val('');
    // }
}
            }
        });
    }

});
    
    function validateForm(){
       
       var err = 0;
       var count = 0;
       var errtext = "";
       $('#name_error').text("");
       //if ($("input[name='ppval_btn']:checked").val() != "tool"){
        //var totalChecked = $('input[type=radio][class="ppval_child"]:checked').length;
       // var ppval = $("input[name='ppval_btn']:selected").val();
       // var totalChecked = $("input[name='ppval_btn']:selected").length;
       var ppval = $(".ppvalselect option:selected").val();
       var totalChecked = $(".ppvalselect option:selected").length;
        //alert(totalChecked);
        if (totalChecked > 0){ 
            // alert("hi");     
            $('#ppv_error').text("");
            //return true;        
        }else{
            //alert("hi66");   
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

    /** comment synonyms validation -old */

        // $(".syno_div input[type=text]").each(function (index) {

        //     var nameval = $(this).val();
        //     //alert(nameval);
        //         if($.trim(nameval) != "") {
        //             count++;
                   
        //        /* $.ajax({
        //             type: "POST",
        //             url: base_url + "admin/synonyms/check-name-exist-or-not/"+nameval,
        //             data: 'name='+nameval + '&ppval='+ppval,
        //             dataType: 'json',
        //             async: false,
        //             success: function(data)
        //             {
        //                 if(data.status === 'exist')
        //                 {
        //                     alert("heyy");
        //                     console.log("hi");
        //                     err++;
        //                     errtext = errtext + "\n" + nameval + " already exits."
                            
        //                     response = false;
                        
        //                 }else
        //                 {
        //                     console.log("fii");                            err++;
        //                     response = false;
        //                     //response = true;
        //                     // $('.addbtn').attr("disabled", false);
        //                 }
        //             }
        //         });*/

        //         }
                
        //  });
   

        //$('#name_error').text(errtext); 
        // if(count == 0) {
        // $('#name_error').text("Please enter name"); 
        // err++;
        // }

         /** //comment synonyms validation -old */

        
       if(err == 0) {
                return true;   
        }
        else {
         return false;   
        }
    }
    
    $(document).on('keyup','#search',function(){
        var val = $(this).val();
        var synoId = '';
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
        //$('.checkval').val('');
        //$('.checkval').val(checkedvalue);
        
        var dInput = $('#process-parameter-id').val();
        //return false;
        //
        //if(val !== ""){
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
        
//        $.ajax({
//            type: "post",
//            url: base_url + "/admin/synonyms/getProcessParameterValues",
//            data: '',
//            dataType: 'json',
//            success: function (data) {
//                console.log(data);
//                if(data.status == 'success'){
//                    $('#processparamvaldata').empty();
//                    $('#processparamvaldata').html(data.data);
//                }
//            }
//        });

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
                        data: "name="+value,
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
        //                 name: {
        //                     required: true,
        //                     normalizer: function(value){
        //                         return $.trim(value);
        //                     },
        //                     checkName: function (element) {
        //                         return true;
        //                 }
        //                 },
        //                 "process_parameter_values_id[]": {
        //                     required: true, 
        //                     checkboxValidate: function (element) {                                
        //                         console.log(totalChecked);
        //                         return true;                           
        //                     }
        //                 }   
        //         },
        //         messages: {
        //                 name: {required:"Please enter a synonym name!",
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

<?php /*


<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Sites'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="sites form large-9 medium-8 columns content">
    <?= $this->Form->create($site) ?>
    <fieldset>
        <legend><?= __('Add Site') ?></legend>
        <?php
            echo $this->Form->control('site_name');
            echo $this->Form->control('flag');
            echo $this->Form->control('currency');
            echo $this->Form->control('status');
            echo $this->Form->control('created_by');
            echo $this->Form->control('modified_by');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
*/ ?>

