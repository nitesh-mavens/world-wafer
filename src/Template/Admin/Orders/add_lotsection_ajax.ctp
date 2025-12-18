<?php 

use Cake\Core\Configure;
$billback_order_type = Configure::read('billback_order_type');
$billback_display = (in_array($project_code_required,$billback_order_type)) ? "block" : "none";
//$billback_display = "block";
$billback_checkbox = (in_array($project_code_required,$billback_order_type)) ? "" : "checked";
$user = $this->request->session()->read('Auth.User');
$disabled =  ($user['user_role_id'] == 3) ? "disabled" : "";
$wafer_count_discount_case = Configure::read('wafer_count_discount_case');
$wafer_count_discount_case = json_encode($wafer_count_discount_case);
$discount_included_site_id = Configure::read('discount_included_site_id');
$discount_included_site_id_string = implode(",",$discount_included_site_id);
$discountWaferCount = Configure::read('discount_wafer_count');
$discountSiteValue = Configure::read('discount_site_value');
$discountSiteValueString = json_encode($discountSiteValue);
$bonding_wafer_site = Configure::read('bonding_wafer_site');
$euv_wafer_chekbox = Configure::read('EUV_WAFER_CHECKBOX');

//print_r($sampleRequest); exit;
$langarray= $this->Custom->newLangSettings($setlanguage);
$textlangarray= $this->Custom->newLangtextSettings($setlanguage);
$helptextlangarray= $this->Custom->newGetLangHelpTextSettings($setlanguage);
$imec_setting = Configure::read('IMAC_SETTINGS');

?>       


<div id="order-placement">
        <div class="order-scroll">
            <div class="order-fixblock" id="orderGraphicsContainerDiv">
                <?php if($id){
                    if($module == 'cost_calculator')
                    {
                        echo $this->element('cost_calc_edit_lot_html');
                    }
                    else {
                        if($module == 'sampleWafer') {
                            
                            $getHtml =  $this->Custom->getSampleFlow($id);
                            if($getHtml !== 'empty') {
                                echo $getHtml;
                            }
                            else {
                                echo $this->element('add_lot_html'); 
                            }
                            
                        }
                        else {
                            echo $this->element('add_existing_lot_html');
                        }
                        
                    }
                    
                }else{
                    echo $this->element('add_lot_html');
                }
                ?>
            </div>
        </div>       
</div>

<div class="form-group">
        <div class="col-sm-12 text-right">
            <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_ORDER_CANCEL_BUTTON',$langarray), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('ADD_ORDER_CANCEL_BUTTON', $helptextlangarray))); ?>
            <!--?php echo $this->Form->button($this->Custom->getLangSettings('ORDER_BUTTON_SEND_ORDER',$langarray), ['class' => 'btn btn-warning','name' => 'send_order','value' => 'send_order']); ?>
            <!--?php echo $this->Form->button($this->Custom->getLangSettings('ORDER_BUTTON_SAVE_PROGRESS',$langarray), ['class' => 'btn btn-primary','name' => 'save_progress','value' => 'save_progress']); ?-->
            
            <?php
                if($view_only != 2){
                    echo $this->Form->button(
                        $this->Custom->getLangSettings('CREATE_ORDER_BUTTON', $langarray),
                        [
                            'class' => 'btn btn-primary save_progress_order',
                            'name' => 'save_progress',
                            'value' => 'save_progress',
                            'title' => $this->Custom->getLangSettings('CREATE_ORDER_BUTTON', $helptextlangarray),
                            'type' => 'button',
                            'id' => 'create_new_order_btn' // Add the 'id' attribute here
                        ]
                    );
                }
            ?>


        </div>
        <div class="col-sm-12 text-right">
            <?php
                //pr($site_processingcost);
                if(!empty($allSites)){
                    
                    foreach($allSites as $k => $site){ 
                        ?>
                        <div style="display:none" class="col-sm-3 text-right pull-right processingsites <?= 'site'.$site['site_id'].'class';?>">
                            <div class="orderTotalCostClass">
                                <div class="processingsites <?= 'site'.$site['site_id'].'class';?>"><?= $site['site_name'].' '.$this->Custom->getLangSettings('ORDERS_LABEL_PROCESSING_COST', $langarray). ": ".$site['currency_symbol'];?><span id="<?= 'site'.$site['site_id'];?>"><?= (isset($site['processingcost'])) ? $site['processingcost'] : 0;?></span></div>  
                            </div>
                        </div>
                    <?php }
                }
            ?>
                <!--<div class="col-sm-12 text-right">
                <div class="orderTotalCostClass">
                    <?php echo $this->Custom->getLangSettings('ORDER_TOTAL_COST',$langarray)." $"; ?><span id="orderProcessingCost">0</span>
                </div> 
            </div>-->
        </div>
</div>


        <script>

        // Attach the click event handler to the button
        $(document).ready(function () {  


            $("#create-order-form").validate({  
            rules: {
                program: {
                    required: true,
                    normalizer: function(value){
                        return $.trim(value);
                    }
                },
                wafer_type: {
                    nameRegex:function (element) {
                        var selected = $("#site-id").val();
                        var japan_id = $('#japan_id').val();
                        var res = japan_id.split(",");
                        // if(jQuery.inArray(selected, res) !== -1){
                        //     //console.log(selected+'----');
                        //     return false;
                        // }
                        return true;
//                        $.each(res, function( index, value ){
//                           //  console.log(value +'-------'+ selected);
//                            if(value == selected){
//                                return (selected != value);
//                            }else{
//                                
//                            }
//                        });
                       
                        //return ($("#site-id").val() != "2");
                    }
                },
                proxy_requestor: {
                    nameRegex1:function (element) {
                       return true;
//                       
                    }

                },
                duplicate_order_id: {
                    nameRegex2:function (element) {
                       return true;
//                       
                    }

                },
                project_number:{
                    normalizer: function(value){
                        return $.trim(value);
                    },
                    regexMatch: function (element) {
                        var selected = $(".project_number_type").val();
                       //  console.log(selected);
                        if(selected == 0){
                          return true;
                        }
                        else{
                            return true;
                        }
                       
                    }
                },
                dept_code:{
                    normalizer: function(value){
                        return $.trim(value);
                    },
                    //alphanumeric: true
                },
//                wafer_type: {
//                    //required: true,
//                    nameRegex: true,                    
//                },
                //shipping_to: "required",
                shipping_to: {
                    required: true,                    
                    normalizer: function(value) {  
                        return $.trim(value);
                    }
                },
                file: {
                    nameRegex:function (element) {
                        var processflow_img = $(".processflow_img").val();
                        if(processflow_img){
                            return false;
                        }
                        return true;
                    }
                },
            },
            messages: {
                program: "Please insert order title.",
                project_number: {
                    required: "Please insert project number.",
                    alphanumeric: "Please insert only Letters and numbers."
                },
                dept_code: {
                   required: "Please insert department code.",
                //    alphanumeric: "Please insert only Letters and numbers."
                },
                proxy_requestor: "Please insert proxy requestor.",
                duplicate_order_id: "Please insert Request Id.",
                bu_id: {
                    required: "Please select business unit.",
                },
                wafer_type: "Please select wafer type.",
                shipping_to: "Please insert shipping address.",
                file: {
                    nameRegex: "Please upload structure image.",
                }
                              
            },
            errorPlacement: function(error, element) {
                // Add the `help-block` class to the error element
                //error.addClass("help-block");
                 if (element.attr("name") === "proxy_requestor") {
                    error.insertAfter(('#proxy_requestor_chosen'))
                } else {
                    if (element.attr("name") === "duplicate_order_id") {
                    error.insertAfter(('#req_id_chosen'))
                    }
                    else {
                        error.insertAfter(element);
                    }
                    
                }
            },
        });


    // This function create new order by ajax.

        $('#create_new_order_btn').on('click', function (event) {
            event.preventDefault(); // Prevent the default form submission

            var form = $('form#create-order-form');
            var formData = new FormData(form[0]);
            var dept_code = $.trim($(document).find('#dept-code').val());

            var validator = form.validate(); // Initialize the validator

            if (form.valid()) {
                submitFormAjax();
                // if (dept_code === null || dept_code === '') {
                //     swal({
                //         text: "Department code is blank! Do you want to proceed anyway?",
                //         icon: "info",
                //         //buttons: true,
                //         buttons: ["No", "Yes"],
                //     })
                //     .then(function (willChange) {
                //         if (willChange) {
                //             submitFormAjax();
                //         }
                //         else {
                //             return false;
                //         }
                //     });
                // }
                // else {
                //     submitFormAjax();
                // }
            }else {  
                validator.focusInvalid(); // Focus on the first invalid field
            }
      
            });
        });



        
        function submitFormAjax() { 

            var totalchecked = $('#g-1').find('thead').find('.slotEnableDisable:checked').length;
            let return_val = 0;
            // if(totalchecked % 2 != 0){
            //     $('#g-1').find('tbody').find('.tool_hex_id').each(function() {
            //         var hex_id = $(this).text();
            //         var hex_id = hex_id.substring(0, 6);
            //         var matchedhexid = 'MTF501';
            //         if(matchedhexid == hex_id){
            //             swal({
            //                 text: 'Lot Includes Recipies with Tool "MTF501 and MTF501*". Odd number # of wafers are not allowed in this case',
            //                 icon: 'warning',
            //             });
            //             return_val = 1;
            //         }
            //     });
            // }
            if(return_val == 0){
                var form = $('form#create-order-form');
                var formData = new FormData(form[0]);
    
                $.ajax({
                    type: form.attr('method'),
                    url: base_url + 'admin/orders/saveAddOrdersByAjax/',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        // Show loading indicator or perform any pre-submission tasks
                    },
                    success: function(response) {
    
                        var response = JSON.parse(response);
    
                       // console.log(response);  
                        
                        if (response.status == 'success') { 
                            
                            // $('#program-error').hide();
                            // $('.error-message').remove();  
                            
                            window.location.href = base_url + 'admin/orders';
    
                            //$('#successMessage').html('<div class="alert alert-success alert-dismissible fade in"> <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a> The order has been saved. </div>').show();
    
                            
    
                        } else {
                            // Remove previous error highlighting
    
                             $('#errorMessage').html('<div class="alert alert-danger alert-dismissible fade in"> <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>Please fill out all required fields.</div>').show();
    
                            // const formFields = document.querySelectorAll('.highlight-error');
                            // formFields.forEach(field => {
                            //     field.classList.remove('highlight-error');
                            // });
    
    
                            // $('#program-error').hide();
                            // $('.error-message').remove();  
    
                            
    
                            // // Handle validation errors
                            // const errors = response.data;  
    
                            // for (const fieldName in errors) {
                            //     const field = document.querySelector(`[name="${fieldName}"]`);
                            //     if (field) {
                            //         field.classList.add('highlight-error');  
                            //         const errorMessageText = errors[fieldName]['_empty'];
                            //         const errorMessage = document.createElement('div');
                            //         errorMessage.classList.add('error-message');
                            //         errorMessage.innerText = errorMessageText;
                            //         field.parentNode.insertBefore(errorMessage, field.nextSibling);
                            //     }
    
                            //     if(fieldName == "file"){
    
                            //     $(".file-up").addClass("highlight-error");
    
                            //     }
    
    
                            // }    
    
                            // Display error messages (if needed)
                            // You can add this part based on your UI structure
                        }
                  
                    },
                    error: function(xhr, status, error) {
                        // Handle the error response
                    },
                    complete: function() {
                        // Perform any post-submission tasks
                    }
                });
            }
        }






        function lot_and_wafer_cost() {

                $('.lotTableContainer').find('tr').each(function () {
                    var imec_count = 0;
                    var process_duration_wafer = $(this).find('.process_duration_wafer').val()
                    $(this).find('.slotCheckbox').each(function () {
                        if ($(this).is(':checked')) {
                            imec_count++
                        }
                    })
                    var lotturn_value = imec_count * process_duration_wafer
                    $(this).find('.tool_euv_time').val(lotturn_value.toFixed(3))

                })
        }



        var imec_settingss = '<?php echo $imec_setting; ?>';
        if(imec_settingss == 0){
            function lotTableContainerCount(){
                setTimeout(function(){  
                    var count = 0;
                    var counts = 0;
                    var maxx = 0;
        
                    var yesComposeLot = 0
                    var wafer_counter_value = $('#wafer_count_value').val();
                    var lot_turn_value = $('#lot_turn_value').val();
                    $('.lotTableContainer').find('tr').each(function() {
                        var count = 0;
                        var tool_name = $(this).find('.tool_name').text();
                        var process_duration_wafer = $(this).find('.process_duration_wafer').val();
                        if(tool_name == 'TR3400'){
                            var tool_cost = $(this).find('.tool-cost').val();
                            if(tool_cost == 0){
                                $(this).find('.tool-cost').val('1');
                            }
                            yesComposeLot = 1
                            $(this).find('.slotCheckbox').each(function() {
                                if ($(this).is(':checked')) {
                                    count++ 
                                }
                            })
                            if(count > maxx){
                                maxx = count; 
                            }
                        }
                        



                    })
                    count = maxx;
                    // if(count == 0){
                    //     $('.lotTableContainer').find('tr').each(function() {
                    //         var text= $(this).find('.showDependentClass').text();
                    //         if(text === 'ComposeLot'){
                    //             yesComposeLot = 1
                    //             //var tr_parent  = $(this).parents('tr')
                    //             $(this).find('.slotCheckbox').each(function() {
                    //                 if($(this).is(":checked")){
                    //                     count++
                    //                 }
                    //             })
                    //         }
                    //     })
                    // }
            
                   //  console.log('count ' , count)
                   //  console.log('wafer_counter_value ' , wafer_counter_value)
                    var wafer_counter_value_count = parseInt(count) * parseInt(wafer_counter_value)
                    $('.wafer_counter_value').text(wafer_counter_value_count)
                    var wafer_coute = wafer_counter_value_count / lot_turn_value
                    $('.wafer_counter').text(wafer_coute.toFixed(3))
                    
                    if(yesComposeLot == 0){
                        var tr_parent  = $('.enable_disable').parents('tr')
                        tr_parent.find('.slotEnableDisable').each(function() {
                            if($(this).is(":checked")){
                                counts++
                            }
                        })
                        var dwafer_counter_value_count = parseInt(counts) * parseInt(wafer_counter_value)
                        $('.wafer_counter_value').text(dwafer_counter_value_count)
                    }
                }, 1000);
            }
        
            function lot_and_wafer_cost(){

                $('.lotTableContainer').find('tr').each(function() {
                    var imec_count = 0;
                    var process_duration_wafer = $(this).find('.process_duration_wafer').val()
                    $(this).find('.slotCheckbox').each(function() {
                        if ($(this).is(':checked')) {
                            imec_count++ 
                        }
                    })
                    var lotturn_value =  imec_count * process_duration_wafer
                    if(isNaN(lotturn_value)){
                    }else{
                        $(this).find('.tool_euv_time').val(lotturn_value.toFixed(3))
                    } 
                    
                })
            }


            function lotTableeuvtime(){

                var euv_wafer_chekbox_static = '<?php echo $euv_wafer_chekbox ?>';
                var process_duration_static = '<?php echo $process_duration_wafer ?>';
                var euv_time_static = '<?php echo $euv_time ?>';
                var static_val =  parseInt(euv_wafer_chekbox_static) * parseInt(euv_time_static) * parseFloat(process_duration_static);
                var tatol_tr = static_val;
                var l_t_value = 0;
                var toolcostn = 1;
                var toolcost = 1;
                var imec_tem_tr = 0;
                var imec_tem_tr_total = 0;
                var lot_turn_value = $('#lot_turn_value').val()
                var euv_time = $('#euv_time').val()
                $('.orderWaferCost').hide();
                $('.lotTableContainer').find('tr').each(function() {
                    var tr_euv_checkbox = tr_lt_checkbox = 0;
                    $(this).find('.slotCheckbox').each(function() {
                        if ($(this).is(':checked')) {
                                tr_euv_checkbox++; 
                        }
                    })
                    
                    var tool_name = $(this).find('.tool_name').text();
                    var recipe_name = $(this).find('.showDependentClass').text();
                    var tool_cost = $(this).find('.tool-cost').val();
                    var rec_site_id = $(this).find('.rec_site_id').val();


                //  if(rec_site_id == '3'){
                        if(tool_name == 'TR3400'){
                            if(tool_cost == 0){
                                $(this).find('.tool-cost').val('1');
                            }                    
                            $(this).find('.slotCheckbox').each(function() {
                                if ($(this).is(':checked')) {
                                        tr_lt_checkbox++; 
                                }
                            })
        
                            var tool_euv_time = $(this).find('.tool_euv_time').val();
                            if(tool_euv_time == ''){
                                
                                var imec_count = 0;
                                var process_duration_wafer = $(this).find('.process_duration_wafer').val()
                                $(this).find('.slotCheckbox').each(function() {
                                    if ($(this).is(':checked')) {
                                        imec_count++ 
                                    }
                                })
                                var lotturn_value =  imec_count * process_duration_wafer
                                if(isNaN(lotturn_value)){
                                }else{
                                    $(this).find('.tool_euv_time').val(lotturn_value.toFixed(3))
                                } 

                            }
                            var euv_time = $('#euv_time').val();
                            //alert(euv_time + 'euv_time')
                            var toolcost = parseFloat(tool_euv_time) * parseInt(euv_time);
                                let regexPattern = /^-?[0-9]+$/;
                                let result = regexPattern.test(toolcost);
                                if(result){
                                    toolcost = toolcost
                                }else{ 
                                    toolcost = toolcost.toFixed(2)
                                }
                            var tool_cost = $(this).find('.tool-cost').val();
                            var total_lotturn1 =  parseInt(tool_cost) * parseInt(lot_turn_value);
                            // alert(tool_cost  + 'tool_cost')
                            // alert(total_lotturn1  + 'total_lotturn1')
                            
                            
                            $(this).find('.tool-cost-total').text(parseFloat(toolcost) + parseInt(total_lotturn1));
                            
                            var imec_euv_time = $(this).find('.tool_euv_time').val()
                            var process_duration_wafer = $(this).find('.process_duration_wafer').val()
                          
                            
                            // alert(imec_euv_time  + 'imec_euv_time')
                            // alert(process_duration_wafer  + 'process_duration_wafer')
                            if(tool_euv_time){

                                tatol_tr += parseFloat(toolcost) + parseInt(total_lotturn1)
                                //alert(total_lotturn1, 'total_lotturn1')

                                var imec_Text = parseFloat(tatol_tr.toFixed(2)) /  parseInt(euv_time);
                                $('.euvtime_total_div').html('EUV Time(<span>'+ imec_Text.toFixed(2) +'</span>): €<span class="euvtime_total"> '+tatol_tr.toFixed(2)+'</span>')
                            }   

                        }else if(recipe_name == 'Manual TEM Sample Preparation' || recipe_name == 'ETM TEM Measurement GridLot'){
                            var imec_tem = $(this).find('.imec_tem_val').val()
                            if(imec_tem == ''){
                                $(this).find('.imec_tem_val').val('1.8')
                                imec_tem = '1.8';
                            }
                            var lot_turn_tem = $('#lot_turn_tem').val()
                        
                            var euv_time = $('#euv_time').val();
                            var toolcost = parseFloat(imec_tem) * parseInt(lot_turn_tem);

                            var tool_cost = $(this).find('.tool-cost').val();
                            var total_lotturn1 =  parseInt(tool_cost) * parseInt(lot_turn_value);
                            $(this).find('.tool-cost-total').text(parseFloat(toolcost) + parseInt(total_lotturn1));
                            imec_tem_tr += parseFloat(imec_tem);
                            var toolcosttotal = $(this).find('.tool-cost-total').text();
                            imec_tem_tr_total += parseInt(toolcosttotal);

                        }else{
                            if(tool_cost !== ''){ 
                                ////  console.log('tool_cost ' +tool_cost)
                                ////  console.log('lot_turn_value ' +lot_turn_value)
                                var toolcost = parseFloat(tool_cost) * parseInt(lot_turn_value)
                                let regexPattern = /^-?[0-9]+$/;
                                let result = regexPattern.test(toolcost);
                                if(result){
                                    toolcost = toolcost
                                }else{
                                    toolcost = toolcost.toFixed(2)
                                }
                                $(this).find('.tool-cost-total').text(toolcost);
                            }
                        }


                // }    

                    $(this).find('.tool-cost').each(function(){
                        if($(this).val() !== 0 && $(this).val() !== '') {
                            toolcostn += parseInt($(this).val()) 
                            $('.totalcost_wf').text(toolcostn)
                            $('#site3').text(parseInt(toolcostn) * parseInt(lot_turn_value))
                        }

                    })
                    lotTableContainerCount()
                
                    setTimeout(function(){
                        $('.euvtime_tem_div').html('TEM (<span>'+ imec_tem_tr.toFixed(2) +' LT</span>): €<span class="total_tem"> '+imec_tem_tr_total.toFixed(2)+'</span>')                        

                        wafer_cost_lt = parseInt(($('.wafer_counter_value').text()) ? $('.wafer_counter_value').text() : 0) + parseInt(($('.euvtime_total').text()) ? $('.euvtime_total').text() : 0) +  parseInt(($('#site3').text()) ? $('#site3').text() : 0) +  parseInt(($('.total_tem').text()) ? $('.total_tem').text() : 0);  
                        $('.imec_total').html('IMEC Total: €<span>'+ wafer_cost_lt +'</span>');
                    }, 1500); 
                    
                    

                });
            }

            var siteid = $('#site-id').val();
            var imec_id = $('#imec_id').val();
            var res_imec = imec_id.split(",");
            $.each(res_imec, function( index, value ) {
                if(value == siteid){
                    $('#slotEnableDisable_1').prop('disabled', true);
                    $('#slotEnableDisable_25').prop('disabled', true);
                    $('.th_imec').show()
                    $('.th_not_imec').hide()
                    $(document).on("change",".lotTableContainer  [type='checkbox']",function(e){
                        e.preventDefault()
                        lot_and_wafer_cost()
                        lotTableContainerCount()
                        lotTableeuvtime()
                    })
                    $(document).on("change",".tool_euv_time, .tool-cost, .imec_tem_val",function(e){
                        e.preventDefault()
                        updateOrderCost();
                        lotTableeuvtime()

                    })
            
                }else{
                    $('.th_imec').hide()
                    $('.th_not_imec').show()
                }
            })

        }
        </script>