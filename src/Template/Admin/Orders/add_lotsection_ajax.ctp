<?php 

use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
$billback_order_type = Configure::read('billback_order_type');
$billback_display = (in_array($project_code_required,$billback_order_type)) ? "block" : "none";
//$billback_display = "block";
$billback_checkbox = (in_array($project_code_required,$billback_order_type)) ? "" : "checked";
$user = $this->request->session()->read('Auth.User');
$disabled =  ($user_main_role_id == 3) ? "disabled" : "";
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
//$langarray= $this->Custom->newLangSettings($langarray);
// $textlangarray= $this->Custom->newLangtextSettings($setlanguage);
// $helptextlangarray = $this->Custom->newGetLangHelpTextSettings($setlanguage);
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
                                            $lot_turn_text = '';
                                            if ($site['site_id'] == 3) {
                                                $lot_turn_text = ' (Lot Turn: ' . $lot_turn_value . ' )';
                                                ?>
                                            <?php }?>
                                            
                                            <div style="display:none" class="col-sm-3 text-right pull-right processingsites <?= 'site'.$site['site_id'].'class';?>">
                                                
                                                <?php
                                            $lot_turn_text = '';
                                            if ($imec_setting == 0 && $site['site_id'] == 3) {
                                                //$lot_turn_text = ' (Lot Turn: ' . $lot_turn_value . ' )';
                                                ?>
                                                <div class="th_imec"><?=$this->Custom->getLangSettings('WAFER_COUNT_LABEL', $langarray)?> ( <span class="wafer_counter"> </span> LT): € <span class="wafer_counter_value">0</span></div>
                                                <!-- <div class=""><?=$this->Custom->getLangSettings('WAFER_COST_LT', $langarray)?>: <span class="wafer_cost_lt"></span></div> -->
                                                <div class="th_imec euvtime_total_div"></div>
                                                <div class="th_imec euvtime_tem_div"></div>
                                                <div class="orderTotalCostClass">
                                                    <?php
                                                    $imecclass = '';
                                                    if($site['site_id'] == 3) {
                                                        $imecclass = 'th_imec';
                                                    }
                                                    $total_lt = ' (<span class="totalcost_wf"> </span> LT )';
                                                    ?>
                                                    <div class="processingsites <?= 'site'.$site['site_id'].'class ' . $imecclass;?>"><?=   $site['site_name'].' '.$this->Custom->getLangSettings('ORDERS_LABEL_PROCESSING_COST', $langarray).' '.$total_lt. ": ".$site['currency_symbol'];?><span id="<?= 'site'.$site['site_id'];?>"><?= (isset($site['processingcost'])) ? $site['processingcost'] : 0;?></span></div>  
                                                </div>
                                                <div class="th_imec imec_total"> </div>
                                                <?php } ?>
                                            </div>

                                        <?php }
                                    }
                                ?>
<!--                                <div class="col-sm-12 text-right">
                                    <div class="orderTotalCostClass">
                                        <?php echo $this->Custom->getLangSettings('ORDER_TOTAL_COST',$langarray)." $"; ?><span id="orderProcessingCost">0</span>
                                    </div> 
                                </div>-->
                            </div>
                        </div>


        <script>

        // Attach the click event handler to the button
        $(document).ready(function () {  


            $("#create-order-form----").validate({  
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
//                            console.log(value +'-------'+ selected);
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
                        console.log(selected);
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
                    // alphanumeric: true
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
                    // alphanumeric: "Please insert only Letters and numbers."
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




            $('#create_new_order_btn').on('click', function (event) {
            event.preventDefault(); // Prevent the default form submission

            var form = $('form#create-order-form');
            var formData = new FormData(form[0]);
            var dept_code = $.trim($(document).find('#dept-code').val());

            var validator = form.validate(); // Initialize the validator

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
                if (form.valid()) {
                    submitFormAjax();
                    // if (dept_code === null || dept_code === '') {
                    // swal({
                    //     text: "Department code is blank! Do you want to proceed anyway?",
                    //     icon: "info",
                    //     //buttons: true,
                    //     buttons: ["No", "Yes"],
                    // }).then(function (willChange) {
                    //         if (willChange) {
                    //             submitFormAjax();
                    //         }
                    //         else {
                    //             return false;
                    //         }
                    //     });
                    // }else{
                    //     submitFormAjax();
                    // }
                    
                }else{  
                    validator.focusInvalid(); // Focus on the first invalid field
                }
            }
            });
        });



        
         
        function submitFormAjax() { 

            var form = $('form#create-order-form');
            var formData = new FormData(form[0]);

            // Get the current URL
            var currentURL = window.location.href;
            // Split the URL by '/' to get individual parts
            var urlParts = currentURL.split('/');
            // Find the index of 'addnew' in the URL
            var addNewIndex = urlParts.indexOf('add');
            // If 'addnew' is found in the URL and there is an item after it
            if (addNewIndex !== -1 && addNewIndex < urlParts.length - 1) {
                // Get the id which is the next part in the URL
                var id = urlParts[addNewIndex + 1];
                console.log('id:', id);
            } else {
                id = '';
                // console.log('id not found in URL');
            }
            if (currentURL.includes("processflow")) {
                // console.log("The URL contains 'processflow'");
                var modules = "processflow";
            } else if (currentURL.includes("sampleWafer")) {
                // console.log("The URL contains 'sampleWafer'");
                var modules = "sampleWafer";  
            } else if (currentURL.includes("cost_calculator")) {
                // console.log("The URL contains 'cost_calculator'");
                var modules = "cost_calculator";    
            } else {  
                // console.log("The URL does not contain 'processflow'");
                var modules = ''
            }

            

            $.ajax({
                type: form.attr('method'),
                url: base_url + 'admin/orders/saveAddOrdersByAjax/'+id+'/'+modules,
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


        // function lot_and_wafer_cost() {

        //     $('.lotTableContainer').find('tr').each(function () {
        //         var imec_count = 0;
        //         var process_duration_wafer = $(this).find('.process_duration_wafer').val()
        //         $(this).find('.slotCheckbox').each(function () {
        //             if ($(this).is(':checked')) {
        //                 imec_count++
        //             }
        //         })
        //         var lotturn_value = imec_count * process_duration_wafer
        //         $(this).find('.tool_euv_time').val(lotturn_value.toFixed(3))

        //     })
        // }
        
        </script>