<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
use Cake\Core\Configure;
use Cake\ORM\TableRegistry;

$user = $this->request->session()->read('Auth.User');
$user_main_role_id = $this->request->session()->read('user_main_role_id');
$save_flow_access = Configure::read('save_flow_access');
//pr($order); exit;
$requesterTitle = '';
if(($this->request->params['pass'][1]??"") == 'requester' && $user_main_role_id == 2){
  $user_main_role_id = 3;
  $requesterTitle = 'Currently Viewing as requeter.';
}
$disabled_bu = '';
if($order->created_by != $current_user['id']){
    $disabled_bu = 'disabled';
}
$multi_site_eng = Configure::read('multi_site_eng');
$lotid_stat = Configure::read('lotid_status');
$mta_stat = Configure::read('mta_status');
$order_status_change_permisons = Configure::read('order_status_change_permisons');
$priority_val = 0;
$classification_stat = Configure::read('classification_status');
$shipping_stat = Configure::read('shipping_status');
$statusNotRequired = Configure::read('statusNotRequired');
$redo_work_enable = Configure::read('redo_order_email_work_enable');

$checked = ($order->order_chargeable == 1) ? "checked" : "";
$checked_1 = ($order->type_flag == 2 && $redo_work_enable == 1) ? "" : "checked";
$bonding_wafer_check = ($order->bonding_wafer == 1) ? "checked" : "";
$po_recived = ($order->po_recived == 1) ? "checked" : "";
$reg = '';
$billback_order_type = Configure::read('billback_order_type');
$request_status  = Configure::read('change_request_status');
$wafer_provided_by_site  = Configure::read('wafer_provided_by_site');
$tiaSite = Configure::read('tia_site_id');
$japan_site = Configure::read('japan_site');
$shipping_person_status = Configure::read('shipping_person_status');
$track_num_access = Configure::read('track_num_access');
$pre_request_id = Configure::read('Pre_Request_ID');
//$lot_turn_value = Configure::read('lot_turn_value');
$imec_setting = Configure::read('IMAC_SETTINGS');
$bonding_wafer_site = Configure::read('bonding_wafer_site');
$euv_wafer_chekbox = Configure::read('EUV_WAFER_CHECKBOX');
$site_url = Configure::read('site_url');
$order_chargable = '';
$billback_display = (in_array($order->project_code_required_as_per_busunit,$billback_order_type)) ? "block" : "none";
//$billback_display = "block";
$billback_checkbox = (in_array($order->order_type,$billback_order_type)) ? "" : "checked";
$process_qual_checkbox = ($order->process_qual_check != 1) ? "" : "checked";
$disabled =  ($user_main_role_id == 3) ? "disabled" : "";
if(!in_array($order->status,$request_status) && $user_main_role_id == 2) {
    $order_chargable = 'order_chargable';
}
$stakeholders_array = explode(',',$order->stakeholders);
//echo "<pre>"; print_r($order['recipecount']); die;
$wafer_counter_value = $wafer_counter_value;

if (isset($this->request->params['pass'][1])) {
    $arrString = $this->request->params['pass'][1];
} else {
    // Handle the case where the key is not set
    $arrString = ''; // or some default value
}

?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
..table-striped a{
    float: none;
}
#drop_file_zone {
    background-color: #EEE;
    border: #c0c0c0 3px dashed;
    padding: 0px;
    font-size: 18px;
    border-radius: 8px;
}
	#drag_upload_file {
	  width:100%;
	  margin:0 auto;
	}
	#drag_upload_file p {
	  text-align: center;
	}
	#drag_upload_file #selectfile {
	  display: none;
	}
    .textbox{display:none;}
    #lotforcsv{display:none;}
    #checkedinputs{display:none;}
    #existingrecipes{display:none;}
    .none{display: none;}
    .classificationright{float:right}
    .engineerinchargechk{display:none;}
    .doc_email{
        color:#fff !important;
        margin-bottom:0px !important }
    .active-block {
    background: #cae9af; 
}
#documentfile1:focus{
    outline: 0px auto -webkit-focus-ring-color;
}

    .textbox{display:none;}
    #lotforcsv{display:none;}
    #checkedinputs{display:none;}
    #existingrecipes{display:none;}
    .none{display: none;}
    .classificationright{float:right}
    .engineerinchargechk{display:none;}
    .doc_email{
        color:#fff !important;
        margin-bottom:0px !important }
    .active-block {
    background: #cae9af; 
}
/* .table-status {
  width:600px;
} */
.lot-status-table th{
    min-width: 112px;
}
.active-block .custom-check input[type="checkbox"]:checked + span::before {
    background: #fff;
}
.active-block .custom-check {
    color: #597542;
}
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
    .proxy_checkbox {min-height:77px;}
    .bonding_checkbox {min-height:78px;}

    .to_cc_section {margin-top:10px;}
   .to_cc_row {
    margin-left: 0px;
    width: 100%;
    }
    .new-radio-button label{padding-top:2% !important;}


    .fas.fa-chevron-down {
    float: right;
    }

    .panel-heading.active {
        background-color: #00a9e0;
        color: #ffffff;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 10px 15px -3px, rgba(0, 0, 0, 0.05) 0px 4px 6px -2px;
    }

    .panel-heading.active a {
    color: #fff;
    } 

    .highlight-error {
        border-color: red;
    }

    .ibox-content {
        float: unset;
    }
  
.ibox-title{
    margin-top: 14px;
}
.ibox-content.ibox-assign.line-height {
	float: left !important;
}


panel-group .panel-heading + .panel-collapse > .list-group, .panel-group .panel-heading + .panel-collapse > .panel-body {
  border-top: none;
}


<?php if($order['is_transport_order'] == 1){
        ?>

#headingFour {
  display: block !important;
}

<?php } ?>


</style>


<script>
    $(document).ready(function() {  
        // Prevent the default behavior of the accordion
        $('.panel-group').on('show.bs.collapse', function (e) {
            e.stopPropagation();
        });

        // Toggle the collapse element, and make it stay open if it's already open
        $('.panel-heading a').click(function() {
            var $collapse = $(this).closest('.panel').find('.panel-collapse');
            $collapse.collapse('toggle');
        });
    
        var isInputActive = false; // Flag to track if input field is active

        // Listen for focus and blur events on the input field
        $('#desired_date').on('focus', function() {
            isInputActive = true;
        }).on('blur', function() {
            isInputActive = false;
        });

        $('#committed_delivery_date').on('focus', function() {
            isInputActive = true;
        }).on('blur', function() {
            isInputActive = false;
        });

        // When a panel is shown (i.e., accordion is opened)
        $('.panel-collapse').on('show.bs.collapse', function () {
            $(this).prev('.panel-heading').addClass('active');

            // Check if input field is active, if so, don't scroll
            if (!isInputActive) {
                // Get the offset top of the active panel heading
                var offsetTop = $(this).prev('.panel-heading').offset().top;

                // Calculate the center of the window
                var windowHeight = $(window).height();
                var scrollTop = offsetTop - (windowHeight / 2);

                // Scroll to the calculated position
                $('html, body').animate({
                    scrollTop: scrollTop
                }, 500);
            }
        });

        // When a panel is hidden (i.e., accordion is closed)
        $('.panel-collapse').on('hide.bs.collapse', function () {
            $(this).prev('.panel-heading').removeClass('active');
        });    

        // Attach the click event handler to the button

        jQuery.validator.addMethod("nameRegex", function(value, element) { 
            if($("#wafer-provided-by").val() != "0"){                
                return value;  
            }
            return true; 
        }, "Please select wafer type.");

        jQuery.validator.addMethod("nameRegex1", function(value, element) {  
        
        
            var checked = $('#proxy_req_check').is(':checked');  
            //alert(checked);      
            if(checked){                
                return value;  
            }
            return true; 
        }, "Please select proxy requestor.");

        jQuery.validator.addMethod("alphanumeric", function(value, element) {
            //   /^[\w.]+$/i
            return this.optional(element) || /^[a-z0-9 ]*$/i.test(value);
        }, "Please insert only Letters and numbers.");

        jQuery.validator.addMethod("uniqueRequestId", function(value, element) {
            var data = "";
            $.ajax({
                url: base_url + "/admin/orders/requestunique/<?=$order->id?>",
                async : false,
                type: "post",
                data: {
                    'request_id': $(element).val(),
                },
                success: function(response){
                    data = response;
                }
            });

            if(data == 'Already'){
                return false;
            } else if(data == 'New') {
                return true;
            }

        }, "Request-Id already taken.");

        jQuery.validator.addMethod("requestIdRegex", function(value, element){
            var requestId = $(element).val();
            var requestIdArr = requestId.split('-');
            var arrLen = (requestIdArr.length) - 1;
            if(arrLen > 0){
                var LastDigit = requestIdArr[arrLen];
                if($.isNumeric(LastDigit) && LastDigit.length > 2){
                    return true;
                } else {
                    return false;
                }

            } else {
                return false;
            }
        }, "Not valid format. example : ABC-001");
    
        jQuery.validator.addMethod("regexMatch", function(value, element) {
            //   /^[\w.]+$/i
            var selected = $(".project_number_type").val();
        
            if(selected == 0){ 
                return value;
            }
            else {
                return this.optional(element) || /^[a-zA-Z]-\d\d\d\d\d\d-\d\d-[a-zA-Z]\d\d$/.test(value);
            }
            
        }, "Please insert format X-000001-11-X01.");
        //$.validator.setDefaults({ ignore: '.ignore' });
        $("#create-order-form").validate({        
            rules: {
                request_id: {
                    required: true,
                    requestIdRegex: true,
                    uniqueRequestId: true,
                },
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
                        //return ($("#site-id").val() != "2");
                    }
                },
                priority_count: {
                    min:1,
                    required: function (element) {
                        var selected = $("#priority").val();
                        if(selected == 0){
                            return false;
                        }
                        return true;
                    }
                },
                proxy_requestor: {
                nameRegex1: function (element) {
                    // Implement your validation logic here
                    // Example: Check if the value is not empty
                    return $.trim(element.value) !== "";
                }
                },
                project_number:{
                    normalizer: function(value){
                        return $.trim(value);
                    },
                    regexMatch: function (element) {
                        var selected = $(".project_number_type").val();
                    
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
                bu_id:{
                    required: function (element) {
                        var selected = $("#bunit_id").val();
                        if(selected == 0){
                            return false;
                        }
                        return true;
                    }
                },
                //wafer_type: {
                    //required: true,
                //    nameRegex: true,                    
                //},
                shipping_to: {
                    required: true,                    
                    normalizer: function(value) {  
                        return $.trim(value);
                    }
                },
                file: "required",
                committed_delivery_date: {
                    //required: true
                },
            },
            messages: {
                request_id:{
                    required: "Please insert Request ID.",
                },
                program: "Please insert order title.",
                project_number: {
                    required: "Please insert project number.",
                    alphanumeric: "Please insert only Letters and numbers."
                },
                priority_count: {
                    required: "Please insert priority number.",
                    min:'Please enter a positive number greater than 0.'
                },
                dept_code: {
                    required: "Please insert department code.",
                    // alphanumeric: "Please insert only Letters and numbers."
                },
                bu_id: {
                    required: "Please select business unit.",
                },
                proxy_requestor: "Please insert proxy requestor.",
                wafer_type: "Please select wafer type.",
                shipping_to: "Please insert shipping address.",
                file: "Please upload structure image.",
                committed_delivery_date: "Please select committed date",
                                
            },
            errorPlacement: function(error, element) {
                // Add the `help-block` class to the error element
                //error.addClass("help-block");
                if (element.attr("name") === "proxy_requestor") {
                error.insertAfter('#proxy-requestor'); // Updated to the correct ID
            } else {
                error.insertAfter(element);
            }
            },
        });

        // $('#create_edit_order_btn').on('click', function (event) {
        //     event.preventDefault(); // Prevent the default form submission

        //     var form = $('form#create-order-form');
        //     var order_id = <?php echo $order['id']; ?>;
        //     var formData = new FormData(form[0]);

        //     var dept_code = $.trim($(document).find('#dept-code').val());
        //     var dept_code_disp = $.trim($(document).find('.dept_code_disp').val());

        //     var validator = form.validate(); // Initialize the validator

        //     if (form.valid()) {
        //         if ((dept_code === null || dept_code === '') && dept_code_disp == "block") {    // Check here
        //             swal({
        //                 text: "Department code is blank! Do you want to proceed anyway?",
        //                 icon: "info",
        //                 //buttons: true,
        //                 buttons: ["No", "Yes"],
        //             })
        //             .then(function (willChange) {
        //                 if (willChange) {
        //                     stayOrder();  
        //                 }
        //                 else {
        //                     return false;
        //                 }
        //             });
        //         } else {
        //             stayOrder();
        //         }
        //     }else {
        //         validator.focusInvalid(); // Focus on the first invalid field
        //     }

        // });
    });  



function stayOrder() {

var form = $('form#create-order-form');
var order_id = <?php echo $order['id']; ?>;
var formData = new FormData(form[0]);


    var str = $('#edit_page_val').val();
    if (str === 'edit') {
        // swal({
        //     text: "Do you want to stay on this order ?",
        //     icon: "info",
        //     buttons: ["No", "Yes"],
        // }).then(function(willChange) {
        //     if (willChange) {
        //         $('#redirect_val').val('1');
        //         submitFormAjax();
        //     } else {
        //         $('#redirect_val').val('0');
        //         submitFormAjax();
        //     }
        // });
        $('#redirect_val').val('1');
        submitFormAjax();
    } else {
        submitFormAjax();
    }



}



function submitFormAjax() {  
    var form = $('form#create-order-form');
    var order_id = <?php echo $order['id']; ?>;
    var formData = new FormData(form[0]);
    var redirect = $('#redirect_val').val();


    $.ajax({
        type: form.attr('method'),
        url: base_url + 'admin/orders/saveOrdersByAjax/' + order_id,
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function() {
            // Show loading indicator or perform any pre-submission tasks
        },
        success: function(response) {

            var response = JSON.parse(response);
            
            if (response.status == 'success') {

                if(redirect == 0){  

                    window.location.href = base_url + 'admin/orders';

                }else{

                    swal({
                        title: 'Success!',
                        text: 'The order has been saved.',
                        icon: 'success',
                        confirmButtonText: 'OK'
             
                    }).then(function(willChange){
                        location.reload()
                    })
                }

                   
            } else {


                swal({
                icon: 'error',
                title: 'Error',
                text: 'Please fill out all required fields.',
                confirmButtonText: 'OK',
                })
                

            // Remove previous error highlighting

              //$('#errorMessage').html('<div class="alert alert-danger alert-dismissible fade in"> <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>Please fill out all required fields.</div>').show();

            // const formFields = document.querySelectorAll('.highlight-error');
            // formFields.forEach(field => {
            //     field.classList.remove('highlight-error');
            // });

            // $(".file-up").removeClass("highlight-error");


            // Handle validation errors
            // const errors = response.data;  

            // for (const fieldName in errors) {
            //     const field = document.querySelector(`[name="${fieldName}"]`);
            //     if (field) {
            //         field.classList.add('highlight-error');
            //         $(".file-up").addClass("highlight-error");
            //     }
            //     if(field == "file"){

            //         $(".file-up").addClass("highlight-error");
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


function saveorderssteptwo() {
    var form = $('form#create-order-form');
    var validator = form.validate(); // Initialize the validator
    if (form.valid()) {
        var currentStatus = $('#checkstatuscurrent').val();
        var totalchecked = $('#g-1').find('thead').find('.slotEnableDisable:checked').length;
        
        let return_val = 0;
        // if(totalchecked % 2 != 0 && currentStatus != "complete_processing"){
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
            var str = $('#edit_page_val').val();
            if (str === 'edit') {
                // swal({
                //     text: "Do you want to stay on this order?",
                //     icon: "info",
                //     buttons: ["No", "Yes"],
                // }).then(function(willChange) {
                //     if (willChange) {
                //         $('#redirect_val').val('1');
                //         submitFormStepTwoAjax();
                //     } else {
                //         $('#redirect_val').val('0');
                //         submitFormStepTwoAjax();
                //     }
                // });
                $('#redirect_val').val('1');
                submitFormStepTwoAjax();
            } else {
                submitFormStepTwoAjax();
            }
        }
    }else{
        validator.focusInvalid(); 
    }    
}



function submitFormStepTwoAjax() {  
    var form = $('form#create-order-form');
    var order_id = <?php echo $order['id']; ?>;
    var formData = new FormData(form[0]);
    var redirect = $('#redirect_val').val();

    $.ajax({
        type: form.attr('method'),
        url: base_url + 'admin/orders/saveOrdersAjax/' + order_id,
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function() {
            // Show loading indicator or perform any pre-submission tasks
        },
        success: function(response) {

            var response = JSON.parse(response);
                if (response.status == 'success') {
                    if(redirect == 0){
                        window.location.href = base_url + 'admin/orders';
                    }else{  
                        swal({
                            title: 'Success!',
                            text: 'The order has been saved.',
                            icon: 'success',
                            confirmButtonText: 'OK',
                        }).then(function(willChange){
                            location.reload()
                        })
                    }

                 if(response.is_transport_order == 1){
                    $("#headingFour").css("display", "block");
                    var arrString = "<?php echo $arrString; ?>";
                    $.ajax({
                        type: "post",
                        url: base_url + 'admin/orders/changeOrderStatusDropdown/'+ order_id +'/'+ arrString,
                        data: '',
                        success: function(data) {
                            // Update the dropdown options with the received data
                            $('#changeorderstatusdropdown').html(data);


                            // Get references to the label and select elements
                                const label = document.querySelector('.statusorderlabel');
                                const select = document.querySelector('#processing_status');

                                // Add a click event listener to the label
                                label.addEventListener('click', () => {
                                    // Toggle the visibility of the label and select
                                    label.style.display = 'none';
                                    select.style.display = 'block';
                                });


                            //change status  
                            $('.order_status').on('change', function () {
                                
                                var admin = $(this).attr('admin');
                                var status = $(this).val();
                                var order_id = $('#order_id_val').val();
                                var checkstatuscurrent = $('#checkstatuscurrent').val();
                                
                                // if(status == 'customer_hold') {
                                //     var order_id = $(this).attr('data-id');
                                // }
                                // else {
                                //     var order_id = $(this).parents().next().val();
                                // }
                                //alert(order_id);
                                if(status == 'transport_shipping'){
                                
                                    var ifenable = '<?php echo $multi_site_eng; ?>';
                                    if(ifenable == 0){

                                        var site_engg_default = $('.engineerinchargechk').val()
                                        if(site_engg_default == '' || site_engg_default == '0'){
                                            swal({
                                                text: 'Please select site enginner',
                                                icon: "error",
                                                dangerMode: false
                                            })
                                            $('.statusorderlabel').show();
                                            $('.order_status').hide();

                                            return false;
                                        }

                                        var current_sites_id = $('#status_currentsite_id').val();
                                        if($('#multisite_engineer'+current_sites_id).length){
                                            var site_engg = $('#multisite_engineer'+current_sites_id).val()
                                            if(site_engg == '' || site_engg == '0'){
                                                swal({
                                                    text: 'Please select current site enginner',
                                                    icon: "error",
                                                    dangerMode: false
                                                })
                                                $('.statusorderlabel').show();
                                                $('.order_status').hide();

                                                return false;
                                            }
                                        }
                                    }
                                }
                                $noti = "";
                                $title = "";
                                if(admin == "yes"){
                                    $title = "There may be empty recipes in this order. Please review and make it correct to move forward.";
                                    $noti = "Are you sure to change the status?";
                                }else{
                                    $noti = "Are you sure to change the status?";
                                }
                                var status = $(this).val();
                                var site_id = 0;
                                if($("#site-id").length > 0 ){
                                    site_id = $("#site-id").val();
                                }
                                var current_site_id = 0;
                                if($("#current-site-id").length > 0 ){
                                    current_site_id = $("#current-site-id").val();
                                }
                                var current_site_name = "";
                                if($("#current-site-name").length > 0 ){
                                    current_site_name = $("#current-site-name").val();
                                }
                                
                                var transport_level = 0;
                                if($("#transport-level").length > 0 ){
                                    transport_level = $("#transport-level").val();
                                }
                                var transport_to_site_level = 0;
                                if($("#transport-to-site-level").length > 0 ){
                                    transport_to_site_level = $("#transport-to-site-level").val();
                                }
                                
                                var last_transport_site = 0;
                                if($("#last_transport_site").length > 0 ){
                                    last_transport_site = $("#last_transport_site").val();
                                }
                                

                                var total_transport_level = 0;
                                total_transport_level = $("#total_transport_level").val();
                                
                                $('.api-loading').show();
                                
                                if(status=="transport_shipping"){
                                    $title = "Are you sure to Transport/Shipping "+current_site_name+"?";
                                }

                                var enable_empty_recipe = "<?php echo Configure::read('recipe_empty'); ?>"
                                if(enable_empty_recipe == 0){
                                    if(!$('.showDependentClass').length){
                                        $title = "There is not recipes in the request."
                                    }
                                }



                                swal({
                                    title: $title,
                                    text: $noti ,
                                    icon: "info",
                                    buttons: true,
                                })
                                .then(function(willChange){
                                    if (willChange) {
                                        var orderForEmail = $('#orderForEmail').val();
                                        var project_type = $('#project_code_required').val();
                                       
                                        if(project_type==1 && status=='pending_wafer_service_approval'){
                                           
                                            var checkSSOStatus = checkSsoOnStatusChange('userPrincipalName', orderForEmail);
                                        }else if(project_type==0 && status=='pending_manager_approval'){
                                         
                                            var checkSSOStatus = checkSsoOnStatusChange('userPrincipalName', orderForEmail);
                                        }else{
                                            $('#sso_request_completed').val(1);
                                        }
                                        
                                        var myVar =  setInterval(function(){
                                                    var sso_request_completed = $('#sso_request_completed').val();
                                                    if(sso_request_completed==1){
                                                        clearInterval(myVar); 
                                                        $.ajax({
                                                            method: "POST",
                                                            url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                                                            data: {status: status,current_site_id: current_site_id,transport_level:transport_level,site_id:site_id,transport_to_site_level:transport_to_site_level,last_transport_site:last_transport_site,total_transport_level:total_transport_level},
                                                            dataType: 'json',
                                                            success: function (data) {                                            
                                                                        $('.api-loading').hide();
                                                                        if(data.status == 'success'){
                                                                            swal({
                                                                                text: data.msg,
                                                                                icon: "success",
                                                                                dangerMode: false,
                                                                            }).then(function(value){
                                                                                window.location.href = window.location.href.split('?')[0];
                                                                                //location.reload();
                                                                            });
                                                                        }else{
                                                                            swal({
                                                                                text: data.msg,
                                                                                icon: "warning",
                                                                                dangerMode: false,
                                                                            }).then(function(value){
                                                                                window.location.href = window.location.href.split('?')[0];
                                                                                //location.reload();
                                                                            });
                                                                        }
                                                                        
                                                            }
                                                        });

                                                    }                             
                                                }, 1000);
                                        
                                    }else{
                                        $('.api-loading').hide();
                                        $('.order_status').val(checkstatuscurrent)
                                    } 
                                });
                            });


                        }
                    });


                }


            
            
            } else { 
                //$('#errorMessage').html('<div class="alert alert-danger alert-dismissible fade in"> <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a> Error occurred. Please try again. </div>').show();

                swal({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please fill out all required fields.',
                    confirmButtonText: 'OK',
                }).then(function(willChange) {
                    location.reload();
                });



            

                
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




$(document).ready(function() {
            $("#headingFour").click(function() {
                $("#collapseFour").slideToggle(); // Toggle visibility with slide animation
            });
        });


</script>



<input type="hidden" id="user_role_id" value=<?php echo $user_main_role_id;?>>
<input type="hidden" id="orderForEmail" value="<?=$orderForEmail;?>">
<input type="hidden" id="sso_request_completed" value="0">
<input type="hidden" id="sso_dept_code_request_completed" value="0">
<input type="hidden" id="order_id_val" value=<?php echo $order['id'];?>>

<div>
<div id="successMessage"></div>
<div id="errorMessage"></div>

</div>


<div class="row">
    
   
    
    <div class="col-lg-6 col-sm-6 ui-sortable">    
        <div class="view-top-left">
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-6">
                <?php if($order['is_redo'] == 1) { ?>
                            <?php echo $this->Html->link(__('<i class="redo_info" aria-hidden="true" data-id = '.$order['id'].' title="Redo Order Info"></i>'), ['action' => 'javascript:void(0)'], ['escape' => false]); ?>
                        <?php } ?>
                        <div class="customtitile">
                            <h5><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $langarray) ?> : <?php echo $order['request_id']; ?></h5>
                            <span class="requesterTitle"><?= $requesterTitle; ?></span>
                            <?php if($order['prev_req_id']){
                                $data_array = explode(',',trim($order['prev_req_id']));?>
                               
                            <?php 
                                foreach($data_array as $k=>$v){?>
                                <span style="display:block;">
                                    <i class="fa fa-circle text-warning" style="font-size:14px;"></i> &nbsp; <?=$v;?>
                                    </span>
                                <?php }
                            }?>
                        </div>
                  
                </div>
                <?php 
                if (in_array($user_main_role_id, Configure::read('request_id_change_access')) || $user['request_id_permission'] == 0) { ?>
                

                <div class="col-md-6 col-sm-6 col-xs-6 border-left">
                    
                      
                    <h4><strong>Change Request ID</strong></h4>
                               
                    
                 <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-6">
                 
                <div class="customtitile">
                <label class="control-label">
                <?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION', $langarray) ?>
                <?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION', $textlangarray) ?>
                 </label>
               
                    <?php echo $this->Form->control('search_organization', ['required' => false, 'options' => $organization, 'class' => 'form-control ','id' => 'search-organization', 'value' => $valorg, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray)]); ?>
                </div>
              
                </div>
                <div class="col-md-6 col-sm-6 col-xs-6" id = "searchDepartment">
               
                <div class="customtitile">
                <label class="control-label">
                <?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT', $langarray) ?>
                <?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT', $textlangarray) ?>
                 </label>
               
                    <?php echo $this->Form->control('search_department', ['required' => false, 'options' => $departments, 'class' => 'form-control ','id' => 'search-department','value' => $order->department, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT',$langarray)]); ?>
                </div>
               </div>
             </div>

                <?php 
                 if($order['created_by'] != $current_user['id'] && $user_main_role_id == 3)  { 
                    $btnDisabled = 'disabled';
                    } else {
                    $btnDisabled = '';
                } 
                echo $this->Form->button($this->Custom->getLangSettings('CHANGE_REQUEST_ID_BUTTON', $langarray), ['class' => 'btn btn-warning btn-sm mt-4 send_order', 'id' => 'create_update_edit_order_btn', 'type'=>'button', 'disabled' => $btnDisabled, 'name' => 'send_order', 'style'=>'margin-top:15px; float:right;', 'value' => 'send_order','title' => 'Update RequestId', $this->Custom->getLangSettings('CHANGE_REQUEST_ID_BUTTON', $helptextlangarray)]);  
                ?>
                
                </div>
                <?php } ?>
                 
            </div>
        </div>
    </div>


    <div class="col-lg-6 col-sm-6 ui-sortable">    
        <div class="view-top-left">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                  
                        <label class="control-label"><?= $this->Custom->getLangSettings('SELECT_FLOW_FROM_EXISTING_ORDER', $langarray) ?>
                            <?= $this->Custom->getLangSettings('SELECT_FLOW_FROM_EXISTING_ORDER', $textlangarray) ?>
                        </label>
                        <div class="custom_ptype">
                               <?php echo $this->Form->control('existing_flow', ['id' => 'existing_flow','required' => false,'class' => 'chosen-select', 'options' => $allOrder, 'label' => false ,'empty' => 'Choose From Existing Flow']); ?>
                        </div>                        
                 
                </div>
            </div>
        </div>
    </div>
</div>


<div class="row">
<div class="col-lg-6 col-sm-12 ui-sortable">

    <div class="view-top-left">
<div class="row">
<div class="col-lg-5 col-md-12">
<div class="form-group">
   <h5 class="order-detail-mrgn"><?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_CHECK_ORDER_STATUS', $langarray) ?></h5>

    <div id ="changeorderstatusdropdown" class="my-pending-order">

            <?php 

            //pr($order);
            if($order['order_chargeable'] == 1){
                $opt = $status;
            }
            else
            {
                $opt = $noncharge_status;
            }
            $statusList = $opt;
            $admin = '';
            $lotpermission = "extraparamss";
            if($approver_manager == $current_user['id'] && in_array($order->order_type,$billback_order_type) && $order['status'] == 'pending_manager_approval'){
                if($user_main_role_id != 1){
                    $statuspermit = 'chkstatusapprover';
                }else{
                    $statuspermit = 'chkstatusval';
                }
            }else if($order['status'] == 'denied_order'){
                if($user_main_role_id != 1){
                    $statuspermit = 'chkstatusapprover';
                }else{
                    $statuspermit = 'chkstatusval';
                }
            }
            else if($order['status'] == 'draft_order' && $checkpermission == 1){
                $opt = $pending_wafer_status;
                $lotpermission = "statuspermit";
                if($user_main_role_id != 3){
                    $statuspermit = 'chkstatusval ';
                }else{
                    $statuspermit = 'chkstatusval';
                }
            } /*else if($checkpermission == 1){
                if($user_main_role_id == 1){
                    $statuspermit = 'chkstatusval';
                    $admin = "yes";
                }else{
                    $statuspermit = 'statuspermit';
                }
                
                $lotpermission = "statuspermit";
            }*/ else{
                if($user_main_role_id != 3){
                    $statuspermit = ' chkstatusval ';
                }
            }
            $approveorder = 'order_approve';
            $porecive = 'po-recive';
            if($checkpermission == 1){
                $porecive = 'statuspermit';
                $approveorder = 'statuspermit';
                $lotpermission = "statuspermit";
            }
            if($approver_manager == $current_user['id'] && in_array($order->order_type,$billback_order_type) && $order['status'] == 'pending_manager_approval'){
                $lotpermission = 'chkstatusapprover';
            }
            if($order['status'] == 'denied_order'){
                $lotpermission = 'chkstatusapprover';
            }
            if(in_array($order->order_type,$billback_order_type) && in_array($order->site_id,$wafer_provided_by_site) && $order->wafer_provided_by != 0){
                $status_for_manager = 'pending_start';
            }
            else {
                $status_for_manager = 'send_wafer';
            }
            $nextstatus = $this->Custom->get_next($opt, $order['status']);
            if ($user_main_role_id != 3 ){
                //start Shipper Permission
                if($user_main_role_id == 7){
                    //echo $order['status'].'<br>';
                    //echo "<pre>";
                    //print_r($order);
                    if(!in_array($order['status'], $shipping_person_status)){
                        $statuspermit = 'chkstatusapprover';
                    }
                    if($order['status'] == "transport_shipping"){
                        //echo 'here<br>';
                        // echo $order['status_of_current_site_id'].'<br>';
                        if(in_array(trim($order['status_of_current_site_id']), $shipping_person_status)){
                            // echo "in";
                            $statuspermit = 'chkstatusval';
                        }
                    }
                } //  end Shipper Permission
                //$order['status'] = 'customer_hold';
                if ($order['status'] == 'customer_hold') { // not click able if status customer_hold
                    $statuspermit ='chkstatusval';
                    echo $this->Form->control('status', ['required' => false, 'options' => $customer_hold_status,'class' => 'form-control order_status statusvalchk none', 'value' => $order['status'],'data-id' =>$order['id'], 'label' => false, 'id' => 'selectForCustomerHold']);    
                }
                $statuspermit = (!in_array($user_main_role_id, Configure::read('cancelled_order_access_multisite')) && $order['is_transport_order'] == 1 && $order['status'] == 'cancelled_order') ? ' chkstatusapprover' : $statuspermit;

                ?>
                <input type="hidden" value="<?php echo $order['status']; ?>" id='checkstatuscurrent' >
                <span class="label statusorderlabel <?php echo $orderclass; ?><?php
                /*if($user_main_role_id == 4 && $order['created_by'] != $current_user['id']) { // if user role is accountant and is not requestor(cannot change status)
                  $statuspermit = 'chkstatusapprover' ;  
                }*/
                if(!in_array($user_main_role_id, Configure::read('status_change_access'))){
                    if($order['status'] == 'pending_start'){
                        if(count($order['pr_lot_requests']) > 0 && $order['pr_lot_requests'][0]['is_completed'] != 1) {
                            $statuspermit = 'chkstatusapproverpcs' ;  
                        }
                    }
                    if($order['status'] == 'processing') {
                        $lot_status = explode(',',$order['lotid_stat']);
                        $values = array_unique($lot_status);
                        if(count($order['pr_lot_requests']) != 0 && (in_array(0,$lot_status) ||in_array(1,$lot_status))) {     
                            $statuspermit = 'chkstatusapproverpcs';
                        }
                    }
                }
                echo ' '.$statuspermit;?> ">
                    <i class="fa fa-check"></i> &nbsp; 
                    <?php
                    // SOC multi site
                    $transport_to = "";
                    $transport_to_id = 0;
                    $transport_to_site_level = 0;
                    $order_history_site_id = [];
                    //echo "<pre>"; print_r($order_history); exit;
                    foreach($order_history as $order_history_data){
                        $order_history_site_id[] = $order_history_data['current_site_id'];
                    }
                    $transport_levels = [];
                    $transport_levels[0]['site_id'] = $order['site_id'];
                    $transport_levels[0]['site_level'] = 0;
                    $keys = array_column($order['recipecount'], 'id');
                    array_multisort($keys, SORT_ASC, $order['recipecount']);
                 
                    $lastTransportSite = $this->Custom->getTransportSite($order['recipecount'],$order['current_site_id']);
                    $requestorSite = $this->Custom->getRequestorSite($order->created_by);
                    
                    $isOutsiteJapan = $this->Custom->checkIsOutsiteJapan($lastTransportSite);
                   
                    $key = (in_array($requestorSite, $japan_id)) ? array_search($requestorSite, $japan_id) : array_search($lastTransportSite, $japan_id);
                   $o=0;
                     $has_recipe = 0;
                    foreach($order['recipecount'] as $k=>$order_detail){
                        if(!empty($order_detail['order_site_id'])){
                            
                            $o++;
                            $next_index = $k+1;
                            $has_receipe = 0;
                            if(isset($order['recipecount'][$next_index]['order_recipe_type']) && $order['recipecount'][$next_index]['order_recipe_type'] ==0) {
                                $has_receipe = 1;
                            }
                             $transport_levels[] = ['site_id'=>$order_detail['order_site_id'],'site_level'=>$o,'has_receipe'=>$has_receipe];
                        }
                    }
                    $last_row = end($order['recipecount']); 
                    //$last_row = end($order['recipecount']); 
                    foreach ($transport_levels as $kk => $vv) {
                        if($order['transport_level'] == $vv['site_level']) {
                            if($kk < count($transport_levels)-1) {
                             $transport_to_id = $transport_levels[$kk+1]['site_id'];
                             $transport_to_site_level = $transport_levels[$kk+1]['site_level'];
                             $transport_to = $sites[$transport_to_id];
                             $has_recipe =  isset($transport_levels[$kk]['has_receipe'])?$transport_levels[$kk]['has_receipe']:0;
                             
                            }
                        }
                    }
                    // $ty = (count($transport_levels)-1);
                   // echo $ty; exit;
                   // echo "<pre>"; print_r($transport_levels); ; exit;

                        //  //   $transport_levels['site_id'] = $order_detail['order_site_id'];
                        //     if(!in_array($order_detail['order_site_id'],$order_history_site_id)){
                        // //        echo "---1---";
                        //         if($lastTransportSite != $order['current_site_id']) {
                        // //             echo "---11---";
                        //         $transport_to = $order_detail['site']['site_name'];
                        //         $transport_to_id = $order_detail['site']['id'];
                        //         }
                        //         else {
                        // //             echo "---111----";
                        //             $transport_to = $sites[$order['site_id']];
                        //             $transport_to_id = $order['site_id'];
                        //         }
                        //         break;
                        //     }else{
                        //         if($lastTransportSite != $order['current_site_id']) {
                        //  //            echo "---11---";
                        //         $transport_to = $order_detail['site']['site_name'];
                        //         $transport_to_id = $order_detail['site']['id'];
                        //         }
                        //         else {
                        //  //            echo "---111----";
                        //             $transport_to = $sites[$order['site_id']];
                        //             $transport_to_id = $order['site_id'];
                        //         }
                        //     }
                            
                        
                       
                
                    $status_name = $order['status'];
                    $order_status = $order['status'];
                    $orderStatus = $order['status'];
                    if($order['is_transport_order']==1){
                        
                        $status_name = $order['status']." ( ".$sites[$selectedSites]." )";
                        //echo $status_name; 
                        $sitename = $sites[$selectedSites];
                        $opt = $this->Custom->multiSiteStatuses($opt,$sitename,$transport_to,$order['process_qual_check']);
                        $jkey  = array_keys($japan_site);
                        if(!empty($order['current_site_id'])){
                            if($order['transport_level'] == (count($transport_levels)-1)) {
                                if(!in_array($lastTransportSite,$japan_id)) { 
                                $transport_to = "transport_complete";
                                $transport_to_id = 0;
                                }
                               else {
                                    //if(in_array($requestorSite,$japan_id)) {
                                    if($isOutsiteJapan == 1) {
                                    $transport_to = "transport_complete";
                                    $transport_to_id = 0;
                                    }
                                    else {
                                        if(in_array($requestorSite,$japan_id)) {
                                            $transport_to = "transport_complete";
                                            $transport_to_id = 0;
                                        }
                                        else {
                                            if(empty($last_row['order_site_id'])){ 
                                                $has_recipe = 1;
                                            }
                                            $transport_to = $outsite_japan_allowed_site['site_name'];
                                            $transport_to_id = $outsite_japan_allowed_site['id'];
                                            $transport_to_site_level = -1; // when last site is tia and need to move to CRD
                                        }
                                    }
                                }
                            }
                            if($order['transport_level'] < 0) {
                                $transport_to = "transport_complete";
                                $transport_to_id = 0;
                                $lastTransportSite = $outsite_japan_allowed_site['id'];
                            }
                           //echo $lastTransportSite; exit;
                            $current_site_id = $order['current_site_id'];
                            $status_name = ($order['status_of_current_site_id']) ? $order['status_of_current_site_id']." ( ".$sites[$current_site_id]." )" : (($order['current_site_id'] != 0) ? $order_status." ( ".$sites[$current_site_id]." )" : $orderStatus);
                            // if($order['status'] != "transport_shipping"){
                            //     $status_name = $orderStatus;
                            // }
                           
                            $order_status = ($order['status'] == 'transport_shipping') ? $order['status_of_current_site_id'] : $order['status'] ;
                            $sitename = $sites[$current_site_id];
                            $opt = $this->Custom->multiSiteChildStatuses($sitename,$transport_to,$orderStatus, $statusList,$has_recipe,$order['status_of_current_site_id'],$order['transport_level']);
                            echo $this->Form->control('last_transport_site', ['type'=>"hidden",'id'=>"last_transport_site", "value"=>$lastTransportSite, 'label' => false]);
                           // echo $status_name;  exit;
                            // if($transport_to == "transport_complete") {
                            //     $status_name = $opt[$status_name]; 
                            // }
                            //$status_name = $opt[$status_name]; 
                        }
                        else {
                            $status_name = $order['status']." ( ".$sites[$order['site_id']]." )";
                            //$status_name = $this->Custom->modify($status_name);
                        }  
                        //start Shipper Permission 
                        if($user_main_role_id == 7){
                            foreach($opt as $s=>$valStatus){
                                if(in_array($s, $statusNotRequired)){
                                    unset($opt[$s]);
                                }
                            }    
                        } //  end Shipper Permission
                    }else{
                        //start Shipper Permission 
                        if($user_main_role_id == 7){
                            foreach($opt as $s=>$valStatus){
                                if(in_array($s, $statusNotRequired)){
                                    unset($opt[$s]);
                                }
                            }    
                        } //  end Shipper Permission
                    }
                    // EOC multi site 
                //    print_r($opt); 
                if (str_contains($status_name, 'cancelled_order')) { 
                    $str = explode("(",$status_name);
                    $status_name = $str[0];
                }
                     //echo $status_name; exit;
                     echo h($this->Custom->modify($status_name)); 
                     ?></span>
               
                <?php  
                
                echo $this->Form->control('status', ['required' => false, 'options' => $opt,'admin' => $admin, 'class' => 'form-control order_status statusvalchk none', 'value' => $order_status, 'label' => false, 'id' => 'processing_status']); ?>
                <input type="hidden" value="<?php echo $statuspermit ?>" id='checkstatuscurrentpcs' >
                
                <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $order['id'], 'label' => false, 'id' => 'processingorder_id']); 
                
                echo $this->Form->control('status_currentsite_id',['type' => 'hidden', 'class' => 'form-control', 'value' => $order['current_site_id'], 'label' => false, 'id' => 'status_currentsite_id']);


                
                echo $this->Form->control('current_site_id', ['type'=>"hidden", "value"=>$transport_to_id, 'label' => false]); ?>
                <?php echo $this->Form->control('current_site_name', ['type'=>"hidden", "value"=>$transport_to, 'label' => false]); ?>
                
                <?php
               // echo $this->Form->control('transport_to_site_level', ['type'=>"hidden", "value"=>array_search($transport_to_id,$transport_levels), 'label' => false]); 
                echo $this->Form->control('transport_to_site_level', ['type'=>"hidden", "value"=>$transport_to_site_level, 'label' => false]); ?>
                <?php echo $this->Form->control('transport_level', ['type'=>"hidden", "value"=>$order['transport_level'], 'label' => false]); ?>
                <?php 
                echo $this->Form->control('total_transport_level', ['type'=>"hidden", "value"=>(count($transport_levels) -1), 'id' =>"total_transport_level", 'label' => false]); ?>
            <?php } else { ?>
                <span class="label statusorderlabel <?php echo $orderclass; ?>
                    <?php 
                    //    if (in_array($order['status'], $internal_registrant_status) && $order_history_revision <= 2 && $checkpermission == 0)
                    /** check added - internal register can change status only of his own order */
                    if($order['created_by'] == $current_user['id']) {
                        if (in_array($order['status'], $internal_registrant_status)){ 
                            echo ' chkstatusval';
                        }
                    } else {
                        echo ' chkstatusapprover';  
                    }
                    /** //  check added - internal register can change status only of his own order */
                    //if($checkpermission == 1) { echo " statuspermit"; } 
                    ?> ">
                
                <i class="fa fa-check"></i> &nbsp; <?php
                    // SOC multi site
                    $status_name = $order['status'];
                    $order_status = $order['status'];
                    if($order['is_transport_order']==1){
                        $status_name = $order['status']." ( ".$sites[$selectedSites]." )";
                        if(!empty($order['current_site_id'])){
                            $current_site_id = $order['current_site_id'];
                            $status_name = $order['status_of_current_site_id']." ( ".$sites[$current_site_id]." )";
                            $order_status = $order['status_of_current_site_id'];
                        } 
                    }
                   // echo $status_name; exit;
                    echo h($this->Custom->modify($status_name)); 
                    // EOC multi site
                    ?></span>
                
                    <?php echo $this->Form->control('status', ['required' => false, 'options' => $cancellation_status, 'admin' => $admin, 'class' => 'form-control order_status statusvalchk none', 'value' => $order_status, 'label' => false, 'id' => 'processing_status']); ?>   <?php echo $this->Form->control('processingorder_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $order['id'], 'label' => false, 'id' => 'processingorder_id']);
            
            }?>
        </div>
    </div>
    </div>
       <div class="col-lg-7 col-md-12">
        <div class="form-group">
    
 
<div class="row"> 
<?php  if($multi_site_eng == 0){ ?>
<div class="col-lg-4 col-md-12">     </div>
<?php } ?>
<div class="col-lg-8 col-md-12">     <h5 class="order-detail-mrgn"><?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray) ?></h5>   </div>   
</div>


    <div class="row my-pending-order ">
             <?php //echo $this->Form->control('engineer_in_charge', ['readonly' => 'readonly', 'required' => false, 'class' => 'form-control', 'value' => $enginner_name, 'label' => false]); ?> 
            <!--                     <span class="label statusorderlabel <?php echo $orderclass; ?><?php if ($user_main_role_id != 3 && $checkpermission == 0) { echo ' chkengineerincharge'; } if($checkpermission == 1) { echo " statuspermit"; } ?> "><i class="fa fa-check"></i> &nbsp; <?= h($this->Custom->modify($enginner_name)) ?></span>-->
            
            
            <?php
             if($multi_site_eng == 0){
            $Sites = TableRegistry::get('Sites');
            $sites_data = $Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status' => 0])->hydrate(false)->toArray();
            $siteanme = $this->Custom->get_site_name_by_id($sites_data, $order['site_id']);

            ?>

            <label class="col-lg-4 control-label">
                    <?php echo $siteanme; ?>
            </label>
             <?php } ?>
            <div class="col-lg-8 engineer_class">
            <span class="label statusorderlabel <?php echo $orderclass; ?>
            <?php // below check added as accountant can only change engg. in charge of his own order 
            /*if ($user_main_role_id == 4  && $order['created_by'] != $current_user['id']) { echo ""; } else{*/ ?>
            <?php if ($user_main_role_id != 3 && $checkpermission == 0) { echo ' chkengineerincharge'; } if($user_main_role_id != 3 && $checkpermission == 1) { echo " chkengineerincharge"; } 
            //} ?> 
            "><i class="fa fa-check"></i> &nbsp; <?= h($this->Custom->modify($enginner_name)) ?></span>


           <?php echo $this->Form->control('engineer_in_charge', ['options' => $engineer_in_charge, 'default' => $enginner_id, 'class' => 'form-control engineerinchargechk', 'label' => false, 'empty' => 'Please Select']); ?>
            </div>
        </div>
    </div>
     <?php
     if($multi_site_eng == 0){
         if (!empty($order_details_engg)) {
             foreach ($order_details_engg as $keyy => $order_site_id) {

                 $style = '';
                 if ($order->current_site_id == $order_site_id['order_site_id']) {
                     $style = '';
                 } else {
                     if(empty($order_site_id['site_engineer'])){
                         $style = 'display:none';
                     }
                 }
                 ?>
                 <div class="form-group" style="<?php echo $style; ?>">
                      <div class="row">
                         <label class="col-lg-4 control-label">
                             <?php echo $order_site_id['site']['site_name']; ?>
                         </label>
                         <div class="col-lg-8">
                        <?php
                        $getname = $this->Custom->getCurrentUser($order_site_id['site_engineer']);
                        $namess = $getname['first_name'] . ' ' . $getname['last_name'];

                        ?>
                         <span class="label label-pending statusorderlabel chkengineerincharge_multi" dataid="<?php echo $keyy; ?>" ><i class="fa fa-check"></i> &nbsp; <?= h($namess) ?></span>

                             <?php echo $this->Form->control('multisite_engineer',
                                 ['options' => $engineer_in_charge,
                                 'id' => 'multisite_engineer'.$order_site_id['order_site_id'],
                                 'empty' => 'Please Select',
                                 'data-id' => $order_site_id['order_site_id'],
                                 'value' => $order_site_id['site_engineer'], 'class' => 'form-control multisite_engineers engineerinchargechk'.$keyy, 'label' => false, 'style' => 'display:none']);
                             ?>
                         </div>
                     </div>
                 </div>
                 <?php }
             }
        
     }
            ?>
 </div>


</div></div>
</div>


<div class="col-lg-6 col-sm-12">


<div class="view-top-right-group view-top-bottom">   <!--div class="btn-group"-->
        <?php

        if ($user_main_role_id != 3) { ?>
        <!-- <?= $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_REQUIRED_DOCUMENT', $langarray), array(), array('id' => 'orderdoc', 'class' => 'btn btn-default btn-md')) ?> -->
        <?php if (array_key_exists($order['status'], $mta_stat) && ($waferprovidedval != "Customer")) { if (file_exists($mta)) { 
           
            $mta_document = Configure::read('mta_document');
            if($mta_document == 1){
                echo $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_VIEW_MTA', $langarray),'/img/uploads/pdf/mta'.$order['id'].'.pdf', array('class'=>'btn btn-default btn-md no-mrgn','target' => '_blank'));
            } ?>

             <?= $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_MTA', $langarray), array(), array('id' => 'mtanotes', 'class' => 'btn btn-default btn-md','data-attr' => 'regenerate')) ?> 
            
        <?php } else { ?>
       
            <?= $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_GENERATE_MTA', $langarray), array(), array('id' => 'mtanotes', 'class' => 'btn btn-default btn-md generate_mta')) ?>

        <?php }  } ?>
        <?php if (array_key_exists($order['status'], $classification_stat)) { if (file_exists($classification)) {  
           $reg = 1;
            echo $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_VIEW_CLASSIFICATION', $langarray),'/img/uploads/classification/classification_'.$order['id'].'.xls', array('class'=>'btn btn-default btn-md no-mrgn')); ?>
      <!--   <?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_CLASSIFICATION', $langarray)), ['action' => 'downloadClassification', $order['id'],1], array('class' => 'btn btn-default btn-md no-mrgn','escape'=>false,'confirm' => __('Are you sure you want to regenerate'))) ?> -->
        <!--?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_CLASSIFICATION', $langarray)),  ['action' => 'downloadClassification', $order['id'],1], array('class' => 'btn btn-default btn-md no-mrgn','data-attr' => 'regenrate_classified','data-id'=>$order['id'],'id' => 'classified_imgss','escape'=>false,'confirm' => __('Are you sure you want to regenerate'))) ?-->
        <?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_CLASSIFICATION', $langarray)),  ['action' => ''], array('class' => 'btn btn-default btn-md no-mrgn submit_classified_question','reg' => '1','data-attr' => 'regenrate_classified','data-id'=>$order['id'],'id' => 'classified_imgss','escape'=>false)) ?>
            <?php } else { ?>
       <!-- <?= $this->Html->link(__('Classification Sheet'), ['action' => 'downloadClassification', $order['id']], array('class' => 'btn btn-default btn-md no-mrgn classification_sheet')) ?> -->
       <!--?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_CLASSIFICATION_SHEET', $langarray)), ['action' => 'downloadClassification', $order['id']], array('class' => 'btn btn-default btn-md no-mrgn classification_sheet submit_classified','id' => 'classified_imgss','data-id'=>$order['id'])) ?-->
      <?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_CLASSIFICATION_SHEET', $langarray)), ['action' => ''], array('class' => 'btn btn-default btn-md no-mrgn classification_sheet submit_classified_question','id' => 'classified_imgss','data-id'=>$order['id'])) ?>
        <?php }  } ?>
        
        <?php 
        /** chahat code */
        if (!($order['order_chargeable'] == 1 && $order['order_type'] ==  1)) {
            if (array_key_exists($order['status'], $shipping_stat) || ($order['status'] == 'complete_processing')) { 
           // if (array_key_exists($order['status'], $shipping_stat)) { 
                if($order['status'] == 'complete_processing'){
                    if($order['is_transport_order'] == 1) {
                        $shipFlag = explode('_',$order['shipping_download_flag']);
                        if(($order['transport_level'] == 0 && $order['site_id'] == 1) || ($order['transport_level'] !== 0 && $order['current_site_id'] == 1)) {
                            if(($shipFlag[1] != $order['transport_level']) || $order['shipping_download_flag'] == 'level_0_0') {
                                echo $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_SHIPPING', $langarray)), ['action' => 'downloadExcel', $order['id']], array('class' => 'btn btn-default btn-md no-mrgn shippin_form_download'));
                            }
                            else {
                                if (file_exists($this->Custom->getLangSettings('ORDER_BUTTON_VIEW_SHIPPING', $langarray),'/img/uploads/shipping/'.$order['request_id'].' shipping_form.xlsx')) {   
                                    echo $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_VIEW_SHIPPING', $langarray),'/img/uploads/shipping/'.$order['request_id'].' shipping_form.xlsx', array('class'=>'btn btn-default btn-md no-mrgn')); 

                                }
                                echo $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_SHIPPING', $langarray)), ['action' => 'downloadExcel', $order['id'],1],array('class' => 'btn btn-default btn-md no-mrgn','escape'=>false,'confirm' => __('Are you sure you want to regenerate')));
                            }
                             
                        }
                    }
                }
                else {
                if(file_exists($shipping)) { 
                 //   exit;
                echo $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_VIEW_SHIPPING', $langarray),'/img/uploads/shipping/'.$order['request_id'].' shipping_form.xlsx', array('class'=>'btn btn-default btn-md no-mrgn')); ?>
                <?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_SHIPPING', $langarray)), ['action' => 'downloadExcel', $order['id'],1],array('class' => 'btn btn-default btn-md no-mrgn','escape'=>false,'confirm' => __('Are you sure you want to regenerate'))) ?>

                <?php } else { ?>
                    <?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_SHIPPING', $langarray)), ['action' => 'downloadExcel', $order['id']], array('class' => 'btn btn-default btn-md no-mrgn shippin_form_download')) ?>
                <?php  } 
                }
            }

            
            
            /* if (array_key_exists($order['status'], $shipping_stat)) { 
            if(file_exists($shipping)) { 
                echo $this->Html->link($this->Custom->getLangSettings('ORDER_BUTTON_VIEW_SHIPPING', $langarray),'/img/uploads/shipping/'.$order['request_id'].' shipping_form.xlsx', array('class'=>'btn btn-default btn-md no-mrgn')); ?>
                <?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_SHIPPING', $langarray)), ['action' => 'downloadExcel', $order['id'],1],array('class' => 'btn btn-default btn-md no-mrgn','escape'=>false,'confirm' => __('Are you sure you want to regenerate'))) ?>

            <?php } else { ?>
                <?= $this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_SHIPPING', $langarray)), ['action' => 'downloadExcel', $order['id']], array('class' => 'btn btn-default btn-md no-mrgn shippin_form_download')) ?>
            <?php } ?>
        <?php } */
        } // chahat code
        $count =  count($order_views);
        if(!empty($count > 0 )){
        ?>
        
        <?= $this->Html->link(__('Order Views'), ['action' => 'views', $order['id']], array('class' => 'btn btn-default btn-md no-mrgn')) ?>
        <?php }}?> 
      
        <!--?= $this->Html->link($this->Custom->getLangSettings('COMMON_EDIT', $langarray), array('controller' => 'orders', 'action' => 'edit', $order['id']), array('class' => 'btn btn-default btn-md no-mrgn editview','order_id' => $order['id'])) ?-->                             
        <!-- <?= $this->Html->link('View', array('controller' => 'orders', 'action' => 'view', $order['id']), array('class' => 'btn btn-default btn-md no-mrgn showview','order_id' => $order['id'])) ?> -->                            
       
       <!--a class ="btn btn-default btn-sm print_order" href="javascript:void(0)">Print</a-->
        <?= $this->Html->link('Print', array('controller' => 'orders', 'action' => 'downloadSample', $order['id']), array('class' => 'btn btn-default btn-sm')) ?>  
        <?php if($nextstatus != '' &&  $user_main_role_id != 3){ ?>
        <!--a class ="btn btn-default btn-sm next_status" data-attr="<?php echo $checkpermission; ?>" href="javascript:void(0)">Next</a-->
       <?php } 
       if (in_array($user_main_role_id, Configure::read('order_note_access'))) {
            echo $this->Html->link($this->Custom->getLangSettings('ORDER_NOTE', $langarray), array(), array('id' => 'orderNote','class' => 'btn btn-default btn-md'));
        }
       
         if($user_main_role_id != '3' && $user['order_view_requester'] == 1){
           echo $this->Html->link(__('View as Requester'), ['action' => 'edit', $order['id'],'requester'], array('class' => 'btn btn-default btn-md no-mrgn'));
          }

        ?>
        
        <?php
         if(!empty($order_history) && count($order_history) > 1){ 
        $history_version_access = Configure::read('history_version_access');
        if (in_array($user_main_role_id, $history_version_access)) { ?>
        <?= $this->Html->link('Order History', array('controller' => 'orders', 'action' => 'orderHistoryPage', $order['id']), array('class' => 'btn btn-default btn-sm')) ?>
        <?php };
            };
        ?>
       
                
          
                  
       
    <!--/div-->

</div>   
</div>
</div>


<div class="order-note-div">
<?php 
if (in_array($user_main_role_id, Configure::read('order_note_access')) && count($order_notes) > 0){ ?>

<div class="row" id="order-note-id">  
<div class="col-lg-6 col-sm-6 ui-sortable">    
    <div class="view-top-left">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="ibox">
                    <div class="table-scroll-y">
                        <table class="table modify-table">
                            <thead>
                              <tr>
                                <th width="90%">Order Note</th>
                                <th width="10%">Action</th>
                              </tr>
                            </thead>
                            <tbody>
                            <?php
                                foreach($order_notes as $k => $order_note){ ?>
                                    <tr class="note_order" id = <?php echo $order_note['id'] ?>>
                                        <td id = <?php echo 'data-'.$order_note['id'] ?>><span><?= $order_note['note'] ?></span></td>
                                        <td>
                                            <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Update Order Note"></i>'), [], ['noteid' => $order_note['id'],'class' => 'orderNoteUpdate','escape' => false]);
                                             echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete Order Note"></i>'), ['action' => ''],['class' => 'delete-order-note','escape' => false ,'id' => $order_note['id']]); } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<?php } ?>
</div>

<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
<?= $this->Form->create($order, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'create-order-form','validate' => 'update']) ?>
    <div class=" panel-default">
    <div class="ibox-title panel-heading active" role="tab" id="headingOne">
    <h4 class="panel-title">
    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
    Order Form
    <i class="fas fa-chevron-down"></i>
    </a>
    </h4>
    </div>
    <div id="collapseOne" class="ibox-content panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
    <!-- step one start -->
    <div class="panel-body" id="ajax_order_form">
 


<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="">
                    <!-- <h5><?= $this->Custom->getLangSettings('ORDER_EDIT_TITLE', $langarray) ?><small></small></h5> -->
                    <?php //$user = $this->request->session()->read('Auth.User'); ?>
                </div>
                <div class="">
                    
                    <input name = 'redirect_val' type="hidden" id="redirect_val" value="0">
                    <input name = 'edit_page_val' type="hidden" id="edit_page_val" value="edit">
                    <input type="hidden" name="order_type" id="project_code_required" value="<?= $order->order_type ?>">
                    <input type="hidden" name="japan_id" id="japan_id" value="<?= $japanids ?>">
                    <input type="hidden" name="imec_id" id="imec_id" value="<?= $imec_ids; ?>">                    
                    <input type="hidden" id="pagetype" value="edit">
                    <?php
                       if(!empty($order->lot_turn_value)){
                           $lot_turn_value = $order->lot_turn_value;
                        } 
                        if(!empty($order->wafer_count_value)){
                            $wafer_counter_value = $order->wafer_count_value;
                        } 
                        if(!empty($order->imec_lot_turn_tem)){
                            $lot_turn_tem = $order->imec_lot_turn_tem;
                        } 
                        if(!empty($order->euv_time)){
                            $euv_time = $order->euv_time;
                        } 
                        if(!empty($order->imec_process_duration_wafer)){
                            $process_duration_wafer = $order->imec_process_duration_wafer;
                        } 
                        ?>
                    <input type="hidden" id="process_duration_wafer" name="imec_process_duration_wafer" value="<?= $process_duration_wafer; ?>">
                    <input type="hidden" id="lot_turn_tem" name="imec_lot_turn_tem" value="<?= $lot_turn_tem; ?>">
                    <input type="hidden" name="lot_turn_value" id="lot_turn_value" value="<?= $lot_turn_value; ?>">
                    <input type="hidden" name="wafer_count_value" id="wafer_count_value" value="<?= $wafer_counter_value; ?>">
                    <input type="hidden" name="euv_time" id="euv_time" value="<?= $euv_time; ?>">
                    <!--<input type="hidden" id="refer_url" name="refer_url" value="<?= $refer_url; ?>">-->
                    <?php 
                        $disabled = "";
                      /*  if($user_main_role_id == 3){
                            $disabled = "disabled";
                        }*/
                    ?>
                    <div class="row">
                        <input type = "hidden" name = "tia_markup_cost" id ="tia_markup_cost" value="<?= $order->tia_markup_cost ?>">
                        <input type = "hidden" name = "tia_original_markup_cost" id ="tia_original_markup_cost" value="">
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?><span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','id' => 'site-id','options' => $sites,'value' => $selectedSites,'class' => 'form-control', 'label' => false,'disabled'=>$disabled]); ?></div>
                                <input type="hidden" name="site_id" id="siteactualval" value="<?= $selectedSites ?>">
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12 col-xs-12" style="display:none">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_count', ['readonly' => 'readonly', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div>
                        
                        <?php  
                        /*if(in_array($user_main_role_id,array(1,5))) {
                            $read = '';
                            if(in_array($user_main_role_id,array(1))){
                                $read = 'readonly';
                            }
                            ?>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('request_id', ['readonly' => $read,'type' => 'text','class' => 'form-control', 'label' => false ]); ?></div>
                            </div>
                        </div>  
                        <?php }*/ ?>


                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM', $langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM', $textlangarray) ?>

                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('program', ['required'=> 'false','class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div> 
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('project', ['class' => 'form-control', 'type'=>'textarea', 'label' => false, 'style'=>'resize: vertical;']); ?></div>
                                <!--<div class="col-lg-12 control-label" id="charNum"> <?=(160 - strlen($order['project']))?> characters Remaning.</div>-->
                            </div>
                        </div>
                        
                            </div>
                        <div class = "row">
                        <?php  $reqDisplay = ($order->proxy_req_check == 1) ? "block" : 'none';
                        $reqCheck = ($order->proxy_req_check == 1) ? "checked" : '';
                        $reqCheckRequired = ($order->proxy_req_check == 1) ? true : false;
                        ?> 
                        <div class="col-md-4 col-sm-6 col-xs-12 proxy_checkbox">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_PROXY_REQUEST_CHECK', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_PROXY_REQUEST_CHECK', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $reqCheck ?> name="proxy_req_check" id="proxy_req_check" ><span></span>Proxy Order</label></div></div>
                            </div>
                        </div> 
                        <div class="col-md-4 col-sm-6 col-xs-12 proxy_requestor" style="display:<?= $reqDisplay ?>">
                            <div class="form-group height-label-1">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROXY_REQUESTOR', $langarray)  ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_PROXY_REQUESTOR', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('proxy_requestor', ['options' => $orderfor, 'class' => 'form-control', 'empty'=>"Please Select",'label' => false, 'required' => $reqCheckRequired]); ?>
                                </div>
                            </div>
                        </div>
                        <?php if ($user_main_role_id != 3): ?>
                         
                         <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_ORDER_FOR', $langarray)  ?>
                                     <?= $this->Custom->getLangSettings('ORDER_FIELD_ORDER_FOR', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12">
                                         <?php echo $this->Form->control('user_session_id', ['id' => 'user_session_id', 'options' => $orderfor, 'class' => 'chosen-select form-control', 'label' => false, 'required' => false,'value' => $order->created_by]); ?>
                                    </div>
                                </div>
                         </div>
                        <?php endif; ?>
                        <?php 
                        if(Configure::read('lot_route_id_enable') == 0){
                        if($order->lot_route_id !== null){ ?>
                         
                         <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_ROUTE_ID', $langarray)  ?>
                                     <?= $this->Custom->getLangSettings('ORDER_FIELD_ROUTE_ID', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12">
                                         <?php echo $this->Form->control('lot_route_id', ['type'=>'text','class' => 'form-control', 'label' => false, 'required' => false,'readonly'=>'readonly', 'value' => $order->lot_route_id]); ?>
                                    </div>
                                </div>
                         </div>
                        <?php } } ?>
                         <?php $tagDisp = (in_array($user_main_role_id, Configure::read('order_tag_access'))) ? 'block' : 'none'; ?>
                            <?php if(Configure::read('tag_enable') == 0){ ?>
                          <div class="col-md-4 col-sm-6 col-xs-12" style="display:<?php echo $tagDisp; ?>;">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('TAG_NAME', $langarray)  ?>
                                     <?= $this->Custom->getLangSettings('TAG_NAME', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12">
                                         <?php echo $this->Form->control('tag_id[]', ['id' => 'tag_id', 'options' => $tags_arr, 'class' => 'form-control chosen-select-tags', 'label' => false, 'multiple', 'required' => false, 'value'=> $order_tags]); ?>
                                    </div>
                                </div>
                         </div> <?php } ?>
                         
                    <?php
                    //echo "<pre>"; print_r($order); exit;
                    if($order->is_redo == 1){?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_REDO_REASON', $langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_REDO_REASON', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('redo_reason', ['required' => 'false','class' => 'form-control', 'label' => false,'readonly' => 'readonly','type'=>'textarea', 'style'=>'resize: vertical;']); ?></div>
                            </div>
                        </div> 
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_REDO_REQUEST', $langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_REDO_REQUEST', $textlangarray) ?>
                            </label>
                             <div class="col-lg-12"><?php echo $this->Form->control('redo_request_id', ['required' => 'false','class' => 'form-control', 'label' => false,'readonly' => 'readonly','value' => $order->redo_request_id,'type' => 'text']); ?></div>
                                <!-- <div class="col-lg-12"><?php echo $this->Form->control('redo_request_id', ['required' => 'false','class' => 'form-control', 'label' => false, 'value' => '']); ?></div> -->
                            </div>
                        </div> 
                        <?php } ?>
                    </div>
                    <div class = "row">
                        <?php  if($order->duplicate_order == 1) {
                        $dchecked = "checked";
                        $dstyle = "block";
                        } 
                        else {
                             $dchecked = "";
                             $dstyle = "none";
                        }
                        ?>
                        
                        <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_DUPLICATE_ORDER', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_DUPLICATE_ORDER', $textlangarray) ?>
                                    </label>
                                    <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?php echo $dchecked ?> name="duplicate_order" id="duplicate_order" ><span></span>Yes</label></div></div>
                                </div>
                            </div> 
                         

                        <div class="col-md-4 col-sm-6 col-xs-12 req_id" style="display:<?php echo $dstyle; ?>;">
                            <div class="form-group height-label-1">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_PREVIOUS_REQUEST_ID', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_PREVIOUS_REQUEST_ID', $textlangarray) ?>
                                    <?php
                                    if (($pre_request_id == 0) && (!empty($order->duplicate_order_id))) {
                                        $texx = 'Previously Assign Lot Id -- Not Found';
                                        if (!empty($get_duplidate_order_lot)) {
                                            $texx = 'Previously Assign lot ID: ' . $get_duplidate_order_lot;

                                        }?>

                                        <div class="help-tip-view" style="margin-right:73px;">
                                        <a href="<?php echo $site_url . "/admin/orders/edit/" . $order->duplicate_order_id ?>" target="_blank" class="label label-pending"> Previous Lot ID </a><p><?php echo $texx ?></p></div>
                                    <?php } ?>
                                     
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('duplicate_order_id', ['options'=>$reqIds,'class' => 'duplicate_order_id form-control chosen-select', 'value'=> $order->duplicate_order_id,'id'=>'req_id','label' => false]); ?></div>
                            </div>
                        </div>

                        <!-- <div class="col-md-1 col-sm-6 col-xs-12 req_id" style="display:<?php echo $dstyle; ?>;">
                            <div class="form-group height-label-1">
                                <div class="col-lg-12">
                                   
                                </div>
                            </div>
                        </div> -->

                        <?php if(in_array($user_main_role_id, Configure::read('add_priority_access'))){ ?>
                         <?php if(($order->status == "pending_start" ||  $order->status_of_current_site_id == "pending_start" ) && $order->engineer_in_charge != "" && $order->committed_delivery_date != "" && in_array($order->site_id, Configure::read('order_drag_site'))) { 
                        $priority_val = 1;
                        ?>
                          <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1">
                                        <label class="col-lg-12 control-label">
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_PRIORITY_COUNT', $langarray) ?>
                                            <span class="star">*</span>
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_PRIORITY_COUNT', $textlangarray) ?>
                                        </label>
                                        <div class="col-lg-12">
                                            <input type="text" class="form-control" name = "priority_count" id="priority_count" value="<?php echo $order->sorting_order; ?>">
                                        </div>
                                   </div>
                                </div> 
                     <?php } ?>
                     <?php } ?>
                    <input type = "hidden" id = "priority"  value = <?php echo $priority_val; ?> >
                        <div class="project_number_id" style="display:<?=($projectCode == true)?'block':'none'?>">
                         <?php /* ?>
                        <div class="col-md-4 col-sm-6 col-xs-12"> 
                                <div class="form-group height-label-1">
                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PROJECT_NUMBER', $langarray) ?><span class="star">*</span>
                                        <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                    </label>
                                    <!---label class="control-label tooltips"><span class="tooltiptext">
                                    <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?></span></label-->
                                    <div class="col-lg-12"><?php echo $this->Form->control('project_number', ['class' => 'form-control', 'label' => false, 'required'=>$projectCode]); ?></div>
                                </div>
                            </div>
                             <?php */ ?>
                            <?php  ?>
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1">
                                        <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PROJECT_NUMBER', $langarray) ?><span class="star">*</span>
                                            <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                        </label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('project_number_type', ['options' => array(0 => 'Project Number', 1 => 'WBS'), 'class' => 'form-control project_number_type', 'label' => false]); ?></div>
                                    </div>
                                </div>
                                 <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1">
                                        
                                        <label class="col-lg-12 control-label pn_label" style = "display:<?=($order->project_number_type == 0)?'block':'none'?>">Project Number<span class="star">*</span>
                                            <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                        </label>
                                        <label class="col-lg-12 control-label wbs_label" style = "display:<?=($order->project_number_type == 1)?'block':'none'?>">WBS<span class="star">*</span>
                                            <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                        </label>
                                        <!---label class="control-label tooltips"><span class="tooltiptext">
                                        <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?></span></label-->
                                        <div class="col-lg-12"><?php echo $this->Form->control('project_number', ['class' => 'form-control', 'label' => false, 'required'=>$projectCode,'style' => "text-transform:uppercase"]); ?></div>
                                    </div>
                                </div>
                                 <?php  ?>
                             <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1">
                                        <label class="col-lg-12 control-label">
                                            <?= $this->Custom->getLangSettings('ORDER_PHONE_NUMBER', $langarray) ?>
                                            <?= $this->Custom->getLangSettings('ORDER_PHONE_NUMBER', $textlangarray) ?>
                                        </label>
                                        <div class="col-lg-12">
                                            <input type="text" class="form-control" id="orderPageUserPhoneText" value="<?php echo $userPhone; ?>" readonly>
                                        </div>
                                   </div>
                                </div> 
                        </div> 
                        <?php /** order sequence chahat */
                        $ostatus = ($order->status == 'transport_shipping') ? $order->status_of_current_site_id :$order->status;
                        $statusIndexCurrent = array_search($ostatus, $status_index);
                        if((in_array($selectedSites, $japan_id) == true) && $statusIndexCurrent > 1 && in_array($order->order_type,$billback_order_type)) {
                                $seq_display = "block"; 
                            }
                            else{
                                $seq_display = "none";
                            } 
                            ?> 
                           <div class="col-md-4 col-sm-6 col-xs-12 order_sequence" style="display:<?= $seq_display ?>">
                                    <div class="form-group height-label-1">
                                        <label class="col-lg-12 control-label">
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_ORDER_SEQUENCE', $langarray) ?>
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_ORDER_SEQUENCE', $textlangarray) ?>
                                        </label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('order_sequence', ['class' => 'form-control', 'label' => false, 'id' => 'order_seq','readonly' => 'readonly','value' => $order_sequence]); ?></div>
                                    </div>
                            </div>
                        <?php /** dept code work chahat */
                        
                           if (in_array($selectedSites, $japan_id) == true || in_array($order->order_type,$billback_order_type)) {
                                $dept_display = "block";
                                $required = true;
                            }
                            else{
                                $dept_display = "none";
                                $required = false;
                            } 
                            // $required = false;
                            ?>   
                            <input type = 'hidden' class = 'dept_code_disp' value = "<?php echo $dept_display;?>">                      
                           <div class="col-md-4 col-sm-6 col-xs-12 dept_code" style="display:<?= $dept_display ?>">
                                    <div class="form-group height-label-1">
                                        <label class="col-lg-12 control-label">
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE', $langarray) ?>
                                            <!-- <span class="star">*</span> -->
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE', $textlangarray) ?><span class="star">*</span>
                                        </label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('dept_code', ['class' => 'form-control','value' => $order['dept_code'],'label' => false,'required'=>$required]); ?></div>
                                    </div>
                            </div> 
                           
                                             
                        

                        <?php /*<div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?php
                                    if ($user_main_role_id != 3): echo $this->Custom->getLangSettings('ORDER_FIELD_EXTERNAL_PRIORITY', $langarray);
                                    endif;
                                    ?>
                                    <?php
                                    if ($user_main_role_id == 3): echo $this->Custom->getLangSettings('ORDER_FIELD_PRIORITY', $langarray);
                                    endif;
                                    ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('external_priority', ['options' => array(0 => 'Normal ', 1 => 'Medium', 2 => 'High'), 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div
                        <?php if ($user_main_role_id != 3): ?>  
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('engineer_in_charge', ['options' => $users, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select']); ?></div>
                                </div>
                            </div
                        <?php endif; ?>
                        */ ?> 

                        <?php if ($user_main_role_id != 3): ?>
                         
                         
                           <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1">
                                        <label class="col-lg-12 control-label">
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_APPROVER_MANAGER', $langarray) ?>
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_APPROVER_MANAGER', $textlangarray) ?>
                                        </label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('approver_manager', ['class' => 'form-control', 'label' => false,'readonly' => 'readonly','value' => $approver_manager_name]); ?></div>
                                    </div>
                            </div> 


                         

                        <?php /*<div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROFIT_ASSET', $langarray) ?></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('profit_asset_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div */ ?>


                        <?php endif; ?>
                        <?php //if(!empty($bu_unit)):?>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1">
                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $langarray) ?><span class="star">*</span>
                                        <?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $textlangarray) ?>
                                    </label>
                                    <!---label class="control-label tooltips"><span class="tooltiptext">
                                    <?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $textlangarray) ?></span></label-->
                                    <div class="col-lg-12"><?php echo $this->Form->control('bu_id', ['class' => 'form-control', 'label' => false, 'required'=>true,'options'=>$bu_unit, 'empty'=>$this->Custom->getLangSettings('SELECT_BUSINESS_UNITE_BU', $langarray)]); ?></div>
                                </div>
                            </div>
                        <?php //endif; ?>
                        <!-- <input type = "hidden" id = "bunit_id"  value = <?php echo $order['bu_id']; ?> > -->
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('employee_id', ['type'=>'text','class' => 'form-control', 'label' => false,'readonly' => 'readonly','value' => $order['user']['employee_id']]); ?></div>
                            </div>
                        </div>



                        <?php if ($user_main_role_id != 3): ?>             
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $langarray) ?>
                                     <?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('expidite_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('confidential_level', ['options' => $confidential, 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div> 
                        <?php endif; ?>


                          
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <?php
                            $originalDate = $order->desired_date;
                            if ($originalDate != "") {
                                $newDate = date('Y-m-d', strtotime($originalDate));
                            } else {
                                $newDate = "";
                            }
                            ?>
                            <div class="form-group height-label-1" id="data_1">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $langarray) ?>
                                     <?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $textlangarray) ?>
                                </label>
                                <div class="input-group date more-padd">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?php echo $newDate; ?>"  placeholder="Please Select" name="desired_date" id="desired_date">
                                </div>
                            </div>
                        </div>
                        
                        <?php
                        $ostatus = ($order->status == 'transport_shipping') ? $order->status_of_current_site_id :$order->status;
                        $statusIndexCurrent = array_search($ostatus, $status_index);
                        $style_commit_date = "none"; ?>
                        <?php if (in_array($user_main_role_id, Configure::read('committed_date_access')) && $statusIndexCurrent >= 1){ ?>
                        <?php $style_commit_date = "block"; ?>
                        <?php } ?>
                        <?php if (in_array($user_main_role_id, Configure::read('committed_date_access_internal_registrant')) && $statusIndexCurrent >= 2){ ?>
                        <?php $style_commit_date = "block"; ?>
                        <?php } ?>
                        <?php $committed_delivery_date = ($order->committed_delivery_date != "") ? date('Y-m-d', strtotime($order->committed_delivery_date)) : "" ;?>
                        <?php echo $this->Form->control('old_order_status', ['type'=>"hidden","Field", "value"=>$ostatus, 'label' => false]); ?>
                        <div class="col-md-4 col-sm-12 col-xs-12" style="display:<?= $style_commit_date ?>">
                            <div class="form-group height-label-1" id="data_1">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE', $langarray) ?><!--span class="star">*</span-->
                                     <?= $this->Custom->getLangSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE', $textlangarray) ?></label>
                                <div class="input-group date more-padd">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    <?php /*<input type="text" class="form-control" value="<?php echo $committed_delivery_date; ?>"  placeholder="Please Select" name="committed_delivery_date">*/ ?>
                                    <?php echo $this->Form->control('committed_delivery_date', ['type'=>"text", "placeholder"=>"Please Select", "value"=>$committed_delivery_date, 'class' => 'form-control', "id"=>"committed_delivery_date", 'label' => false]); ?>
                                </div>
                            </div>
                        </div>
                        

                         <?php if ($user_main_role_id != 3): ?>
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY', $langarray) ?>
                                     <?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('internal_priority', ['options' => array(2 => 'High',1 => 'Medium',0 => 'Normal'), 'class' => 'form-control','default' => 0,'label' => false]); ?></div>
                                </div>
                            </div>
                         <?php endif; ?>

                         

                            <?php 
                            $style = "none";
                            if($show_wafer_type){
                                $style = "block";
                            } ?>
                        <div class="col-md-4 col-sm-12 col-xs-12 wafer_provided_by_visibility" style="display:<?= $style ?>">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY', $langarray) ?>
                                 <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_provided_by', ['options' => $siteForWafers, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div>  
                        
                               <?php
                            if($multi_site_eng == 1){
                            if(!empty($order_details_engg)){
                            foreach ($order_details_engg as $order_site_id) { 
                                if($order->current_site_id == $order_site_id['order_site_id']){
                                        $style = '';
                                    }else{
                                        $style = 'display:none';

                                    }
                                ?>
                                <div class="col-md-4 col-sm-12 col-xs-12" style="<?php echo $style; ?>">
                                    <div class="form-group height-label-1">
                                        <label class="col-lg-12 control-label">
                                           <?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray) ?> 
                                            for <?php echo $order_site_id['site']['site_name']; ?>
                                        </label>
                                        <div class="col-lg-12">
                                            <?php echo $this->Form->control('site_engineer['.$order_site_id['order_site_id'].']',
                                                ['options' => $engineer_in_charge,
                                                 'empty' => 'Please Select',
                                                'value' => $order_site_id['site_engineer'], 'class' => 'form-control', 'label' => false]);
                                            ?>
                                        </div>
                                    </div>
                                </div>  
                            <?php }
                     }  
                    }else{
                        foreach ($order_details_engg as $order_site_id) {
                                $style = 'display:none'; ?>
                                <div class="col-md-4 col-sm-12 col-xs-12" style="<?php echo $style; ?>">
                                        <?php echo $this->Form->control('site_engineer[' . $order_site_id['order_site_id'] . ']',
                                            ['options' => $engineer_in_charge,
                                                'empty' => 'Please Select',
                                                'value' => $order_site_id['site_engineer'], 'class' => 'form-control', 'label' => false]);
                                        ?>
                                </div>
                        <?php }
                     }
                            ?>

                          <?php 
                            $style = "none";
                            if($show_wafer_type){
                                $style = "block";
                            }
                            if($order->wafer_provided_by != 0){
                                $style = "none";
                            }
                             // ($order->wafer_provided_by != 0) ? "none" : "block"; 
                            ?>  
                     
                           <div class="col-md-4 col-sm-6 col-xs-12 shipping_from" style="display:<?= $style ?>">
                                <div class="form-group height-label-1">
                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM', $langarray) ?>
                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('coming_from', ['type' => 'textarea', 'class' => 'form-control', 'label' => false, 'style'=>'resize: vertical;']); ?></div>
                                </div>
                            </div>
                                                         
                        <?php if ($user_main_role_id != 3): ?>                 
                            <!--div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_CREATE_FIELD_LOTID', $langarray) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('lotid', ['class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div-->
                         
                        <?php endif; ?>

                        <?php /*if ($user_main_role_id != 3): ?>                 
                            <div class="col-md-4 col-sm-12 col-xs-12 coatcheck" style="display:<?php
                            if ($order->wafer_provided_by != 0) {
                                echo 'none';
                            }
                            ?>">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('coat_check', ['class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>
                        <?php endif;*/ ?>

                        
                        <div class="col-md-4 col-sm-6 col-xs-12 itdnumber" style="display:<?= (in_array($selectedSites, $japan_id) == true)?"block":"none"; ?>">
                                <div class="form-group height-label-1">
                                    <label class="col-lg-12 control-label">
                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_IDT_NUMBER', $langarray) ?>
                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_IDT_NUMBER', $textlangarray) ?>
                                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('itd_number', ['class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                        </div>
                       
                        <?php 
                            $site_wafer_type = isset($site_wafer_type)?$site_wafer_type:[];
                            $style = "none";
                            if($show_wafer_type){
                                $style = "block";
                            }
                            if($order->wafer_provided_by == 0){
                                $style = "none";
                            }
                        ?>
                        <div class="col-md-4 col-sm-12 col-xs-12 wafer_type_visibility" style="display:<?= $style ?>">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $langarray) ?><span class="star">*</span>
                            <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_type', ['required' => 'false','options' => $site_wafer_type, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select']); ?></div>
                            </div>
                        </div>
                        </div>
                        <div class = "row">
                        <div class="col-md-4 col-sm-6 col-xs-12 bonding_checkbox">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                            <?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER', $langarray) ?>
                            <?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $bonding_wafer_check ?> name="bonding_wafer" id="bonding_wafer" ><span></span>Yes</label></div></div>
                            </div>
                        </div>
                        
                        <?php $bonding_disp = ($bonding_wafer_check == "checked") ?  "block" : "none"; ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 bonding_wafer_provided_by" style="display:<?= $bonding_disp ?>">
                            <div class="form-group height-label-1">
                            <label class="col-lg-12 control-label"><?=     $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER_PROVIDED_BY', $langarray) ?>
                            <?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER_PROVIDED_BY', $textlangarray) ?></label>
                                <div class="col-lg-12">
                                <?php echo $this->Form->control('bonding_wafer_provided_by', ['options' => array('0' => 'Customer' , '1' => 'Previous Order','2' => $bonding_wafer_site) ,'class' => 'form-control bonding_wafer_provider', 'label' => false]); ?>
                                <?php //echo $this->Form->control('bonding_wafer_provided_by', ['options' => array('0' => 'Customer' , '1' => 'Previous Order') ,'class' => 'form-control bonding_wafer_provider', 'label' => false]); ?>
                                </div>
                            </div>
                        </div>

                        <?php $prev_order_disp = ($order->bonding_wafer_provided_by == 1) ?  "block" : "none"; ?>
                        <?php $bond_wafer_disp = ($order->bonding_wafer_provided_by == 2) ?  "block" : "none"; ?>

                        <div class="col-md-4 col-sm-6 col-xs-12 previous_order_wafer" style="display:<?= $prev_order_disp ?>">

                            <div class="form-group height-label-1">
                            <label class="col-lg-12 control-label"><?=     $this->Custom->getLangSettings('ORDER_FIELD_PREVIOUS_ORDER', $langarray) ?>
                            <?= $this->Custom->getLangSettings('ORDER_FIELD_PREVIOUS_ORDER', $textlangarray) ?></label>
                                 <div class="col-lg-12"><?php echo $this->Form->control('bonding_wafer_order', ['class' => 'form-control chosen-select', 'options' => $ordersArray ,'label' => false]); ?></div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 all_wafers" style="display:<?= $bond_wafer_disp ?>">

                            <div class="form-group height-label-1">
                            <label class="col-lg-12 control-label"><?=     $this->Custom->getLangSettings('BONDING_WAFER_TYPE', $langarray) ?>
                            <?= $this->Custom->getLangSettings('BONDING_WAFER_TYPE', $textlangarray) ?></label>
                                 <div class="col-lg-12"><?php echo $this->Form->control('bonding_wafer_type', ['class' => 'form-control chosen-select', 'options' => $wafer_types ,'label' => false]); ?></div>
                            </div>
                        </div>
                        </div>
                        <div class = "row">
                            <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_SHIPPING_TO', $langarray) ?><span class="star">*</span>
                                </label>
                            </div>

                            <?php   if(Configure::read('shiiping_if_outsider') == 0){ ?>    
                            <div class="form-group height-label-1">
                                <label class="col-lg-12 control-label">Do you want to ship to outside? </label>
                                 <div class="col-lg-12">
                                    <?php
                                    $optt = ['No','Yes'];    
                                    echo $this->Form->control('is_addentent_outsider', ['id' => 'attendent_outsider', 'class' => 'form-control', 'options' => $optt, 'value'=>  $order->is_addentent_outsider, 'label' => false]); ?>
                                </div>
                            </div>
                                <?php } ?>
                            </div>
                        </div>
                        <input type="hidden" name ="existing_transport_level" id="existing_transport_level" value="<?php echo $order->transport_level ?>">
                        <input type="hidden" name ="request_dept" id="request_dept" value="<?php echo $order->department ?>">   
                        <div class = "row">
                            <div class="col-md-4 col-sm-6 col-xs-12 shipping_to">

                                <?php   if(Configure::read('order_shipping_address') == 0){?>               
            
                                <div class="form-group height-label-1">
                                    <div class="col-lg-12">
                                        <?php echo $this->Form->control('address_attendent', ['required'=> 'false','options' => $orderfor,'class' => 'form-control', 'empty' => 'Select Attendent', 'label' => false]); ?>
                                    </div>
                                </div>

                                <div class="form-group height-label-1">
                                    <div class="col-lg-12">
                                        <?php echo $this->Form->control('address_department', ['required'=> 'false','class' => 'form-control', 'options' => $departments, 'empty' => 'Select Company/Department', 'label' => false]); ?>
                                    </div>
                                </div>
                                <div class="form-group height-label-1">
                                    <div class="col-lg-12">
                                        <?php echo $this->Form->control('address_country', ['required'=> 'false','class' => 'form-control', 'options' => Configure::read('countriess'), 'empty' => 'Ship to Country', 'label' => false]); ?>
                                    </div>
                                </div>
                                <?php }else{?>
                                                            
                                <?php }?>                        
                                
                                


                                <?php
                                if(isset($sampleRequest->shipping_address) && trim($sampleRequest->shipping_address) != ""){
                                    $shippingTo = $sampleRequest->shipping_address;
                                }
                                else{
                                    $shippingTo = $address;
                                }
                                ?>
                           
                                <div class="form-group height-label-1">
                                    <div class="col-lg-12">
                                    <?php echo $this->Form->control('shipping_to', ['required' => 'false','type' => 'textarea', 'value' => $shippingTo,'class' => 'form-control', 'label' => false, 'style'=>'resize: vertical;']); ?>
                               
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12 shipping_to_outseider" style="display:none">
                                <div class="form-group height-label-1">
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('outsider_attendent_name', ['required'=> 'false','class' => 'form-control', 'label' => false, 'value' => $order->outsider_attendent_name, 'placeholder' => 'Attendent Name' ]); ?>
                                </div>
                                </div>

                                <div class="form-group height-label-1">
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('outsider_attendent_phone', ['required'=> 'false','class' => 'form-control', 'label' => false, 'value' => $order->outsider_attendent_phone, 'placeholder' => 'Attendent Phone' ]); ?>
                                </div>
                                </div>

                                <div class="form-group height-label-1">
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('address_department', ['required'=> 'false','class' => 'form-control', 'options' => $departments_ad, 'value'=> $order->address_department, 'empty' => 'Select Company/Department', 'label' => false]); ?>
                                </div>
                                </div>
                                <div class="form-group height-label-1">
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('address_country', ['required'=> 'false','class' => 'form-control', 'options' => Configure::read('countriess'), 'empty' => 'Ship to Country', 'value' => $order->address_country, 'label' => false]); ?>
                                </div>
                                </div>
                                <div class="form-group height-label-1">
                                    <div class="col-lg-12">
                                    <?php echo $this->Form->control('outsider_shipping_to', ['required' => 'false','type' => 'textarea', 'value' => $order->outsider_shipping_to,'class' => 'form-control', 'label' => false, 'style'=>'resize: vertical;']); ?>
                               
                                    </div>
                                </div>

                        </div>
<!--                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDER_USERS', $langarray) ?>
                                
                                 <?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDER_USERS', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12 custom_ptype">
                                    <?php echo $this->Form->control('stakeholder_users', ['options' => $stakeholders, 'multiple' => 'multiple', 'class' => 'chosen-select', 'label' => false, 'required' => false, 'value' => $stake_users]); ?></div></div>
                        </div>-->
                            <div class="col-md-4 col-sm-12 col-xs-12">
                             <!--div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $langarray) ?> (Comma Separated)</label>
                                    <div class="col-lg-12">
                            <?php echo $this->Form->control('stakeholders', ['type' => 'textarea', 'class' => 'form-control', 'placeholder' => 'Ex: admin@us.tel.com,admin@tel.com', 'label' => false, 'style'=>'resize: vertical;']); ?></div>
                                </div-->
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $textlangarray) ?>
                            </label>
                            
                            <div class="col-lg-12 orderslist">
                                            <div class="params_val-main stakes">
                                <?php 
                                //$holdername = ""; if(!empty($order->stakeholders)) { $stkholdr = explode(",",$order->stakeholders); 
                                //$holdername = $stkholdr[0]; } else { $holdername = ""; } ?>
                                                <input type="email" name="stakeholderss[]" placeholder=" Ex: admin@tel.com" class="stakeemail stakeholders" value="">
                                                <div class="paramsnewadd">
                                                    <i class="fa fa-plus extraparams" aria-hidden="true" title="Add New Stakeholder">

                                                        
                                                    </i></div><div class="appendtext">
                                 <?php if(!empty($order->stakeholders)) {
                                  $total_stakes = count(explode(",",$order->stakeholders));
                                  $sholders = explode(",",$order->stakeholders);
                                  for($start=0;$start<$total_stakes;$start++){
                                 ?>  
                                 <div class="appendparam orderminus"><input type="email" readonly name="stakeholderss[]" placeholder=" Ex: admin@tel.com" value="<?php echo $sholders[$start]; ?>">
                                      <i class="fa fa-times minusrow" aria-hidden="true" title="Remove Stakeholder"></i></div>
                                  <?php } } ?>
                                               
                                                    
                                                    </div></div> 
                              </div>

                            </div>
                        </div>
                        
                            <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_UPLOAD_DOCUMENT', $langarray) ?><span class="star">*</span>
                                 <?= $this->Custom->getLangSettings('ORDER_FIELD_UPLOAD_DOCUMENT', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12">
                                <div class="file-up">                                    
                                    <?php echo $this->Form->control('file', ['id' => 'get_image','type' => 'file', 'class' => 'form-control get_image', 'label' => false,'style' => 'display:none;']); ?>
                                    <span class="btn btn-default select_image">Select file</span> 
                                            <span class="image_name"></span>
                                    <?php
                                    if (!empty($order->document)) {
                                        $filename = $order->document;
                                        $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                        if(file_exists($filename)){
                                            echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($order->document) . '</i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $order->document)], ['escape' => false, 'title' => 'Download']);
                                        }else{
                                            echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($order->document) . '</i>', ['controller' => 'Orders', 'action' => 'edit',$order['id']], ['escape' => false, 'title' => 'Download','class' => 'fileNotAvailable']);
                                        } 
                                    }
                                    ?>
                                   
                                </div>
                                <img id="uploadingimg" src="#" width="150" alt="your image" style="display:none;"/> </div>

                            </div>
                        </div>
                    </div>
                    <div class="row" style="margin-top:15px">
                            <?php if ($user_main_role_id != 3) {?>
                           <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_IS_CHARGEABLE', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_IS_CHARGEABLE', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $checked ?> name="order_chargeable" id="witness-wafer" order_id ="<?= $order['id'] ?>" class="<?= $order_chargable ?>"><span></span>Chargeable ?</label></div></div>
                            </div>
                          </div>
                          <?php } ?>
                          <!--is order new or repeat (visiable for wafer_service_engineer only) -->
                          <?php /*if(in_array($user_main_role_id, Configure::read('new_repeat_order_access'))){ ?>
                            <?php $rchecked = ($order->is_new_or_repeat == 0) ? "checked" : ""; 
                            $tchecked = ($order->is_new_or_repeat == 1) ? "checked" : ""; ?>
                             <div class="col-md-4 col-sm-6 col-xs-12 shipping_to">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label">Is Order</label>
                                <div class="new-radio-button">
                                    <input  id="new_btn" class = "new_repeat_btn"  value='0' <?php echo $rchecked; ?> name = "is_new_or_repeat" type="radio" checked ><label for="new_btn" id = "new_btn_label">New</label>
                                   
                                    <input id="repeat_btn" class = "new_repeat_btn" value='1' <?php echo $tchecked; ?> name = "is_new_or_repeat"  type="radio"><label for="repeat_btn" id = "repeat_btn_label">Repeat</label> 
                                </div>  
                                </div>
                            </div>
                            <?php }*/ ?>
                          <?php   if (in_array($user_main_role_id, Configure::read('billback_checkbox_access'))): ?>
                        <div class="col-md-4 col-sm-12 col-xs-12 billback_div" style="display:<?= $billback_display ?>">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_BILLBACK', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_BILLBACK', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox"<?= $disabled ?> name="billback_check" value="0" <?= $billback_checkbox ?> class="billback_check"><span></span>Yes</label></div></div>
                            </div>
                          </div>
                          <?php endif;  ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('countofprocess', ['type'=>'text','class' => 'form-control', 'label' => false,'readonly' => 'readonly','value' => $countOfRecipes]); ?></div>
                            </div>
                        </div> 
                         <?php if (in_array($user_main_role_id, Configure::read('process_qual_checkbox_visibility_access'))) { ?>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_PROCESS_QUALIFICATION', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_PROCESS_QUALIFICATION', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" name="process_qual_check" <?= $process_qual_checkbox ?> class="process_qual_check"><span></span>Yes</label></div></div>
                            </div>
                          </div>
                          <?php } ?>
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1">
                                <div class="col-lg-12">
                                
                                <?php
                                if (!empty($order->document)) {
                                $filename = $site_url . 'img/uploads/orders/' . $order->document;
                                if(file_exists(WWW_ROOT . 'img/uploads/orders/' .$order->document)){
                                echo '<img src="'.$filename.'" width="" class="lastimg">';
                                }
                                }
                                ?> </div>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 ui-sortable">
                <?php if ($user_main_role_id != 3) { ?>
                    <div class="ibox">
                        <div class="ibox-title">
                            <h5><h5><?= $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID', $langarray) ?></h5> </h5>
                        </div>
                        <div class="ibox-content ibox-assign line-height">
                            <div class="col-lg-12">
                                <div class="params_val-main stakes"><input type="text" name="lotids[]" id="enterlotid" placeholder="Please Enter a lot ID" class="stakeemail stakeholders">
                                    <div class="paramsnewadd">
                                        <i class="fa fa-plus <?= $lotpermission ?>" aria-hidden="true" title="Add New LotId"></i>
                                    </div>
                                    <div class="appendtext">
                                        <?php if(!empty($order->lotid)) {
                                        $total_assign = count(explode(",",$order->lotid));
                                        $assignlots = explode(",",$order->lotid);
                                        $assignlotsid_stat = array();
                                        if($order->lotid_stat != ""){
                                            $assignlotsid_stat = explode(",",$order->lotid_stat);
                                        }
                                        for($start=0;$start<$total_assign;$start++){
                                            if(!empty($assignlotsid_stat)){
                                                if(isset($assignlotsid_stat[$start])){
                                                    $lotid_status = $assignlotsid_stat[$start];
                                                }else{
                                                    $lotid_status = '1';
                                                }
                                            }else{
                                                $lotid_status = '1';
                                            }
                                            //echo $assignlotsid_stat[$start];
                                        ?>  
                                        <div class="appendparamlot lotidsminus">
                                            <input type="text" readonly name="lotids[]" id="existlotids" placeholder="Please Enter a lot ID" value="<?php echo $assignlots[$start]; ?>">
                                            <?php //echo $this->Form->control('status', ['options' => $lotid_stat, 'default' => $lotid_status,'class' => 'form-control lotidstatus','data-attr' => $start, 'label' => false]); ?> 
                                            <select name="lotidstatus" class="form-control lotidstatus" data-attr="<?php echo $start;?>" label = false>
                                                <?php 
                                                foreach($lotid_stat as $k=>$lotidstat){
                                                    
                                                    ?>
                                                    <option value="<?= $k ?>" <?= $lotid_status == $k ? ' selected="selected"' : '';?>><?= $lotidstat ?></option>
                                                <?php 
                                                }
                                                ?>
                                            </select>
                                            <i class="fa fa-times minusrow removeLotId" data-attr="<?php echo $assignlots[$start]; ?>" aria-hidden="true" title="Remove Assigned LotId"></i>
                                        </div>
                                        <?php } } ?>
                                    </div>
                                </div> 
                            </div>
                        </div>
                     </div>
                <?php } ?>
                <?php if ($user_main_role_id == 3) { ?>
                    <div class="ibox">
                        <div class="ibox-title">
                            <h5><h5><?= $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID', $langarray) ?></h5> </h5>
                        </div>
                        <div class="ibox-content line-height">
                            <div class="col-lg-12">
                                <div class="params_val-main stakes">
                                    <div class="appendtext">
                                        <?php if(!empty($order->lotid)) {
                                        $total_assign = count(explode(",",$order->lotid));
                                        $assignlots = explode(",",$order->lotid);
                                        $assignlotsid_stat = array();
                                        if($order->lotid_stat != ""){
                                            $assignlotsid_stat = explode(",",$order->lotid_stat);
                                        }
                                        for($start=0;$start<$total_assign;$start++){
                                            if(!empty($assignlotsid_stat)){
                                                if(isset($assignlotsid_stat[$start])){
                                                    $lotid_status = $assignlotsid_stat[$start];
                                                }else{
                                                    $lotid_status = '1';
                                                }
                                            }else{
                                                $lotid_status = '1';
                                            }
                                            //echo $assignlotsid_stat[$start];
                                        ?>  
                                        <div class="appendparamlot lotidsminus">
                                            <input type="text" readonly name="lotids[]" id="existlotids" placeholder="Please Enter a lot ID" value="<?php echo $assignlots[$start]; ?>">
                                        </div>
                                        <?php } } ?>
                                    </div>
                                </div> 
                            </div>
                        </div>
                     </div>
            <?php } ?>
                    
  
            </div>

           
            <div class="col-lg-6 ui-sortable">

            </div>
      

        </div>


           <?php /*<div class="form-group">
                        <div class="col-sm-12 text-right">
                            <span class="orderstatusconfir" style="display:none"><?= $confirmation?></span>
                            <?php 
                                echo $this->Html->link($this->Custom->getLangSettings('EDIT_ORDER_CANCEL_BUTTON', $langarray),array('controller' => 'orders', 'action' => 'index','?' => $refer_url), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_ORDER_CANCEL_BUTTON', $helptextlangarray)));
                                //echo 'ssssssssss'. $user_main_role_id;
                                if (in_array($user_main_role_id, Configure::read('order_customer_hold_option')))
                                {
                                    if ($order['status'] == 'customer_hold') {
                                        echo $this->Form->button($this->Custom->getLangSettings('UPDATE_ORDER_BUTTON', $langarray), ['class' => 'btn btn-warning send_order', 'id' => 'create_edit_order_btn', 'type' => 'button', 'name' => 'send_order', 'value' => 'send_order','disabled' => 'disabled',$this->Custom->getLangSettings('UPDATE_ORDER_BUTTON', $helptextlangarray)]);

                                        //echo $this->Html->link(__($this->Custom->getLangSettings('ROLLBACK_ORDER_BUTTON', $langarray)), ['action' => 'rollback_history_to_status', $order['id'], $recentOrderhistory], ['escape' => false, 'class' => 'btn btn-warning']);

                                       
                                    }else{

                                        echo $this->Form->button($this->Custom->getLangSettings('UPDATE_ORDER_BUTTON', $langarray), ['class' => 'btn btn-warning send_order', 'id' => 'create_edit_order_btn', 'type' => 'button', 'name' => 'send_order', 'value' => 'send_order', 'title' => $this->Custom->getLangSettings('UPDATE_ORDER_BUTTON', $helptextlangarray)]);

                                    }


                                }
                                else {
                                if(in_array($order->status,$request_status)) {
                                    if($approver_manager == $current_user['id'] && in_array($order->order_type,$billback_order_type) && $order['status'] == 'pending_manager_approval'){
                                        if($statusIndexCurrent <=1){
                                            //echo $this->Form->button($this->Custom->getLangSettings('ORDER_BUTTON_UPDATE_ORDER', $langarray), ['class' => 'btn btn-warning send_order', 'name' => 'send_order', 'value' => 'send_order']); 
                                        }
                                    }else{
                                        if(($this->request->params['pass'][1]??"") != 'requester'){    
                                            // below check added as accountant and internal reg. can only update order of his own
                                            //if($order['created_by'] != $current_user['id'] && ($user_main_role_id == 3 || $user_main_role_id == 4))  { 
                                            if($order['created_by'] != $current_user['id'] && $user_main_role_id == 3)  { 
                                               $btnDisabled = 'disabled';
                                            } else {
                                            $btnDisabled = '';
                                            } 
                                            echo $this->Form->button($this->Custom->getLangSettings('UPDATE_ORDER_BUTTON', $langarray), ['class' => 'btn btn-warning send_order', 'id' => 'create_edit_order_btn', 'type'=>'button', 'disabled' => $btnDisabled, 'name' => 'send_order', 'value' => 'send_order','title' =>  $this->Custom->getLangSettings('UPDATE_ORDER_BUTTON', $helptextlangarray)]);  
                                        }  
                                    }
                                    
                                } else { echo $this->Form->button("You can't change anything because order is under process", ['class' => 'btn btn-warning grey', 'disabled' => 'disabled', 'name' => 'under_process', 'value' => 'under_process']); 
                           } }?>
                            <?php //if($order->status == 'draft_order') { echo $this->Form->button($this->Custom->getLangSettings('ORDER_BUTTON_SAVE_PROGRESS', $langarray), ['class' => 'btn btn-primary', 'name' => 'save_progress', 'value' => 'save_progress']);  } ?>
                            
                        </div>
                        
                     </div> */ ?>
 
 

                    
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</div>
     <!-- step one end -->
    </div>
    </div>
    <div class=" panel-default">
    <div class="ibox-title panel-heading" role="tab" id="headingTwo">
    <h4 class="panel-title">
    <a class="collapsed" role="button" data-id="lot_section" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
    Lot Section <i class="fas fa-chevron-down"></i>
    </a>
    </h4>
    </div>
    <div id="collapseTwo" class="ibox-content panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
    <!-- step two start -->
    <div id="ajax_lot_section" class="panel-body">




    </div>
    <!-- step two end -->
    </div>
    </div>
    <?= $this->Form->end() ?>
    <div class=" panel-default">
    <div class="ibox-title panel-heading" role="tab" id="headingThree">
    <h4 class="panel-title">
    <a class="collapsed" role="button" data-id="document_listing" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
    Document Listing <i class="fas fa-chevron-down"></i>
    </a>
    </h4>
    </div>
    <div id="collapseThree" class="ibox-content panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
    <!-- step three start -->
    <div class="panel-body" id="ajax_documents">





    </div>
    <!-- step three end -->
    </div>
    </div>

    <div class=" panel-default">
    <div class="ibox-title panel-heading" role="tab" id="headingFour" style="display:none;">
    <h4 class="panel-title">
    <a class="collapsed" role="button" data-id="multi_site_process" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
    Multi-site process view <i class="fas fa-chevron-down"></i>
    </a>
    </h4>
    </div>
    <div id="collapseFour" class=" ibox-content panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour" style="display:none;">
       <!-- step four start -->
    <div id="ajax_multi_site" class="panel-body">




    </div>
        <!-- step four end -->
    </div>


    </div>

    <div class=" panel-default">
    <div class="ibox-title panel-heading" role="tab" id="headingFive">
    <h4 class="panel-title">
    <a class="collapsed" role="button" data-id="multi_site_process" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
    Message Section <i class="fas fa-chevron-down"></i>
    </a>
    </h4>
    </div>
    <div id="collapseFive" class="ibox-content panel-collapse collapse" role="tabpanel" aria-labelledby="headingFive">
    <!-- step five start -->
    <div id= "ajax_message_section" class="panel-body">




    </div>
    <!-- step five end -->
    </div>
   


</div>


 

<div id="classified_csv" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">


        <div class="modal-content">
      
            <?= $this->Form->create(null, ['url' => ['controller' => '', 'action' => ''], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'type' => 'post', 'id' => 'csv_form']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Upload Flow</h4>
            </div>
            <div class="modal-body">
                
    
                    <?php 
                    if(in_array($user_main_role_id,$save_flow_access)){
                    ?>
                    <div class="form-group">
                        <label class="col-lg-4 control-label">Upload Saved Flow</label>
                        <div class="col-lg-6" style="text-align: left">
                            <?php echo $this->Form->control('saved_upload_flow', ['empty' =>'Please Select', 'id' => 'saved_flows', 'options' => $savedFlow, 'class' => 'form-control', 'label' => false]); ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                        </div>
                        <div class="col-lg-2 mt-5">
                            <label class="col-lg-4 control-label"><b>OR</b></label>
                        </div>
                        <div class="col-lg-2 ">
                        </div>
                    </div>

                <?php } ?>

                

                <div class="form-group mt-5">
                    <?php 
                        if(in_array($selectedSites,$imec_id)){
                            $html = '<label class="col-lg-4 control-label upload_file_lable">Upload (.xlsx)</label>';
                            $style = 'display:none';
                        }else{
                            $html = '<label class="col-lg-4 control-label upload_file_lable">Upload (.htm,.csv)</label>';
                            $style = '';
                        }
                        echo $html;
                    ?>
                    <div class="col-lg-6 show_image" style="text-align: left">
                        <img id="blah" src="" alt="your image" style="display:none; padding: 5px;" width="150" height="100" />
                        <?php echo $this->Form->control('file', ['required' => true,'type' => 'file','class' => 'form-control csvupload', 'label' => false, "id" => "csvupload"]); ?>
                        <label id="image_type_error" class="error" style="display:none;"></label>
                        <div></div>
                    </div>
                </div>

                <div class="form-group" id="overwrite_mark" style="<?php echo $style?>">
                    <label class="col-lg-4 control-label">Overwrite Existing Lot Recipes</label>
                    <div class="col-lg-6 show_image" style="text-align: left">
                        <label class="custom-check">   <input type="checkbox" name="overwrited" id="overwrite" checked><span></span></label>
                     
                        <label id="image_type_error" class="error" style="display:none;"></label>
                        <div></div>
                    </div>
                </div>

                 <?php echo $this->Form->control('regenrate', ['required' => false, 'type' => 'hidden', 'value' => 0, 'label' => false, 'id' => 'regenrate_classified']); ?>
                <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
            </div>
            <div class="modal-footer">
                <span id="lotforcsv"></span>
                <span id="existingrecipes"></span>
                <span id="checkedinputs"></span>
                <?php echo $this->Form->button($this->Custom->getLangSettings('EDIT_ORDER_SUBMIT_CSV_BUTTON', $langarray), ['class' => 'btn btn-primary submit_csv', 'id' => 'submit','page' => "edit",'onclick' => "uploadcsv(this);",'title' =>  $this->Custom->getLangSettings('EDIT_ORDER_SUBMIT_CSV_BUTTON', $helptextlangarray)]); ?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>
<div id="approve_doc" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">
        <div class="modal-content">
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'docstatusupdate'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderstatusform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Change Status</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label"><?= $this->Custom->getLangSettings('COMMON_STATUS', $langarray) ?></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('status', ['options' => array('approved' => 'Approved', 'rejected' => 'Rejected'), 'class' => 'form-control', 'label' => false]); ?>
                    </div>
                </div> 
                <div class="form-group">
                    <label class="col-lg-4 control-label"><?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_NOTE', $langarray) ?></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->textarea('note', ['class' => 'form-control', 'label' => false, 'style'=>'resize: vertical;']); ?>
                    </div>
                </div> 
                <?php echo $this->Form->control('approvedocid', ['required' => false, 'type' => 'hidden', 'value' => '', 'label' => false, 'id' => 'approvedocid']); ?>
                <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
            </div>
            <div class="modal-footer">
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary', 'id' => 'submit']); ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<div id="email_doc" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">
        <div class="modal-content">
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'docsEmail', $order['id']], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'docsemailform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Email</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-8 col-sm-12 col-xs-12">
                    <div class="form-group height-label-1"><label class="col-lg-12 control-label"></label>
                        <div class="col-lg-12 orderslist2">
                        <div class="col-md-3">
                            <select name = "to_cc_option" id ="to_cc" class="form-control">
                            <option value = "0">To:</option>
                            <option value = "1" >Cc:</option>
                            </select>
                             <?php //echo $this->Form->control('to_cc_option', ['options' => array(0 => 'To: ', 1 => 'CC'), 'class' => 'form-control', 'label' => false]); ?>
                        </div>
                           
                            <div class="col-md-9 params_val-main stakes">
                           
                                <input type="email" name="docemails[]" placeholder=" Ex: admin@tel.com" class="stakeemail2 stakeholders" value="">
                                <div class="paramsnewadd">
                                <i class="fa fa-plus extraparams" aria-hidden="true" title="Add New Email"></i>
                                </div>
                                </div>

                                <div class="appendtext doc_email_section">
                                <div class = "row to_cc_row">
                                 <?php  if(isset($order->engineer->email)) {?>
                                <!-- <div class="col-md-3 to_cc_section">
                                    <select name="docemails[type][]" id ="to_cc" class="form-control" disabled>
                                    <option value = "0">To:</option>
                                    <option value = "1" >Cc:</option>
                                    </select>
                                    <?php //echo $this->Form->control('to_cc_option', ['options' => array(0 => 'To: ', 1 => 'CC'), 'class' => 'form-control', 'label' => false]); ?>
                                </div> -->
                           
                                <!-- <div class="col-md-9 params_val-main stakes"> -->
                           
                                
                               <?php //$remove = (in_array($user_main_role_id, Configure::read('doc_email_change_access'))) ? '<i class="fa fa-times minusrow minusrow_doc"  aria-hidden="true" title="Remove Email"></i>' : ""; 
                               $remove = "";
                               ?>
                                   
                                   <!-- <div class="billback appendparam orderminus"><input type="email" style="text-indent:20px" readonly  value="" id = "engg_mail" name="docemails[email][]"  class="stakeholdersAdded"><?php echo $remove; ?>
                                   <?php $enggMail = (isset($order->engineer->email)) ? $order->engineer->email : ""; ?>
                                   <input type="hidden" value="0" name="docemails[type][]" >
                                   <input type="hidden" value="<?php echo $enggMail;?>" id = "engg_email"></div> -->
                                   
                                    <?php /*if(!empty($order->stakeholders)) {
                                    $total_stakes = count(explode(",",$order->stakeholders));
                                    $sholders = explode(",",$order->stakeholders);
                                    for($start=0;$start<$total_stakes;$start++){
                                    ?>  
                                    <div class="appendparam orderminus"><input type="email" readonly name="docemails[]" placeholder=" Ex: admin@tel.com" value="<?php echo $sholders[$start]; ?>">
                                      <i class="fa fa-times minusrow" aria-hidden="true" title="Remove Email"></i></div>
                                    <?php } }*/ ?>
                                
                                <!-- </div> -->
                              <?php  }  ?>
                              </div>
                        </div>
                    </div>
                </div>
            </div>
             
            <input type = "hidden" value = "" id = "document_name_val" name = "document_name_val">
            <input type = "hidden" value = "" id = "uploaded_doc" name = "uploaded_doc">
            <div class="modal-footer">
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SEND', $langarray), ['class' => 'btn btn-primary', 'id' => 'send_email']); ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
</div>

<div id="upload_doc" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">
        <div class="modal-content">
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'docsupdate'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderstatusform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Upload Document</h4>
            </div>
            <div class="modal-body">

                <div class="form-group">
                    <label class="col-lg-4 control-label"><?= $this->Custom->getLangSettings('ORDER_VIEW_BUTTON_UPLOAD_DOCUMENT', $langarray) ?></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('file[]', ['type' => 'file', 'class' => 'form-control documentfile', 'label' => false, 'id' => 'documentfile']); ?> 
                        <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
                    </div>
                </div> 
                <?php echo $this->Form->control('requiredocid', ['required' => false, 'type' => 'hidden', 'value' => '', 'label' => false, 'id' => 'requiredocid']); ?>
            </div>
            <div class="modal-footer">

                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary docs_submit', 'id' => 'submit']); ?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>

<div id="upload_track_num_modal" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">
        <div class="modal-content">
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => ''], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderstatusform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Upload Tracking Number</h4>
            </div>
            <div class="modal-body">

                <div class="form-group">
                    <label class="col-lg-4 control-label"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_TRACKING_NUMBER', $langarray) ?></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('tracking_number', ['class' => 'form-control', 'label' => false]); ?>
                        <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?> 
                        <?php echo $this->Form->control('document_id', ['required' => false, 'type' => 'hidden', 'value' => "", 'label' => false, 'id' => 'doc_id']); ?>
                       
                    </div>
                </div> 
                
            </div>
            <div class="modal-footer">

                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary track_num_submit', 'id' => 'submit']); ?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>

<div id="orderdocument" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">
        <div class="modal-content">
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'uploaddocument'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderdocumentform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Document Type</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label">Document Type</label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('doc_name', ['options' => $requireDocumentArray,'value' => 'Pending PO','class' => 'form-control doc_name', 'label' => false]); ?>
                    </div>
                </div>
                <div class="form-group other_doc_name" style="display:none">
                    <label class="col-lg-4 control-label"></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('document_name', ['class' => 'form-control', 'label' => false,'placeholder' => "Document Name"]); ?>
                    </div>
                </div>
                 <div class="form-group site_section" style="display:none">
                    <label class="col-lg-4 control-label"></label>
                        <div class="col-md-3">
                            <div class="form-group height-label">
                            <label class="col-lg-12 control-label">From</label>
                                <div class="col-lg-12"><?php echo $this->Form->control('site_from',  ['required' => 'false','options' => $sites,'class' => 'form-control site_from', 'label' => false,'empty' => 'Please Select']); ?></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group height-label">
                                <label class="col-lg-12 control-label">To</label>
                             <div class="col-lg-12"><?php echo $this->Form->control('site_to',  ['required' => 'false','options' => $sites,'class' => 'form-control site_to', 'label' => false,'empty' => 'Please Select']); ?></div>
                            </div>
                        </div>
                </div>
                <div class="form-group">
                    <label class="col-lg-4 control-label"><?= $this->Custom->getLangSettings('ORDER_VIEW_BUTTON_UPLOAD_DOCUMENT', $langarray) ?></label>
                    <div class="col-lg-6">
                        
                    <div id="drop_file_zone">
                        <br>
                        <div id="drag_upload_file">
                            <p>Drop file here</p>
                            <p>or</p>
                            <p>
                                <?php echo $this->Form->control('file[]', ['type' => 'file', 'multiple' => 'multiple',  'class' => 'form-control documentfile1', 'style' => 'padding: 77px 89px 95px 101px; margin-top: -84px; background: transparent; border: 0;', 'label' => false, 'id' => 'documentfile1']); ?>
                            </p>
                            <input type="file" id="selectfile" />
                        </div>
                    </div>

 


                        <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
                    </div>
                </div>
                <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
            </div> 
            <div class="modal-footer">
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary submit_doc', 'id' => 'submit']); ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<div id="orderNoteModal" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">
        <div class="modal-content">
        <!-- <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'ordernote'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderstatusform', 'type' => 'post']) ?> -->
            <?= $this->Form->create(null, [ 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderstatusform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Order Note</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label notelable"><?php echo $this->Custom->getLangSettings('ADD_ORDER_NOTE', $langarray); ?></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('note', ['type' => 'textarea','class' => 'form-control order_note', 'label' => false, 'style'=>'resize: vertical;']); ?>
                    </div>
                </div>

                <?php echo $this->Form->control('order_id', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
            </div>
            <div class="modal-footer">

                <?php 
                if($view_only != 2){
                echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary submit_order_note', 'id' => 'submit']); }?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>
<div id="updateTiaCostModal" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">
        <div class="modal-content">
        
            <?= $this->Form->create(null, [ 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderstatusform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Update Management Cost</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label notelable"><?php echo $this->Custom->getLangSettings('MANAGEMENT_COST', $langarray); ?></label>
                    <div class="col-lg-6">
                    <input type="number" class="form-control" id="tia_cost" min="0" name="points" step=".01">
                    </div>
                </div>

             
            </div>
            <div class="modal-footer">

                <?php echo $this->Form->button("Update", ['class' => 'btn btn-primary', 'id' => 'update_cost_btn']); ?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>

<div id="orderNoteUpdateModal" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">
        <div class="modal-content">
            <!-- <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'ordernoteupdate'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderstatusform', 'type' => 'post']) ?> -->
            <?= $this->Form->create(null, ['enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'orderstatusform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Order Note</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label notelable"><?php echo $this->Custom->getLangSettings('UPDATE_ORDER_NOTE', $langarray); ?></label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('note', ['type' => 'textarea','class' => 'form-control note', 'label' => false, 'style'=>'resize: vertical;']); ?>
                    </div>
                </div>

                <?php echo $this->Form->control('order_id', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
                <?php echo $this->Form->control('order_note_id', ['required' => false, 'type' => 'hidden', 'value' => '', 'label' => false, 'id' => 'ordernoteidval']); ?>
            </div>
            <div class="modal-footer">

                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary update_order_note', 'id' => 'submit']); ?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>
<div id="mtanote" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-lg modal-width">


        <div class="modal-content">
      
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'generate-mta'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">MTA Notes / Special Instructions</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label">Note</label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('mta_note', ['required' => false,'type' => 'text','class' => 'form-control mta_note_text', 'label' => false]); ?>
                    </div>
                </div>
                 <?php echo $this->Form->control('regenrate', ['required' => false, 'type' => 'hidden', 'value' => 0, 'label' => false, 'id' => 'regenrate']); ?>
                <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
            </div>
            <?php if($view_only != 2){ ?>
            <div class="modal-footer">
         
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary submit_mta_note', 'id' => 'submit']); ?>

            </div>
            <?php } ?>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>
<div id="addgroup" class="modal fade in" role="dialog">
    <div class="modal-dialog modal-md modal-width">


        <div class="modal-content">
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'addgroupnew'], 'class' => 'form-horizontal', 'id' => 'groupform', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title"><?= $this->Custom->getLangSettings('GROUP_TITLE', $langarray) ?></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <!--label class="col-lg-2 control-label"><?= $this->Custom->getLangSettings('GROUP_NAME_TITLE', $langarray) ?></label-->
                    <div class="col-lg-12">
                        <?php //echo $this->Form->control('groupname', ['id' => 'addgroup_name','class' => 'form-control', 'label' => false]); ?>
                        <label style="display:none;" class="ermsggp_cls"></label>
                        <?php echo $this->Form->control('grouporderid', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'grouporderidval']); ?>
                        <?php echo $this->Form->control('created_by', ['required' => false, 'type' => 'hidden', 'value' => $sender_id, 'label' => false, 'id' => 'groupcreatedidval']); ?>
                    </div>
                </div> 

                <div class="form-group">
                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('GROUP_TITLE_SELECT_USERS', $langarray) ?></label>


                    <div class="col-lg-12">
                        <?php
                        if (isset($Users) && !empty($Users)) {
                            foreach ($Users as $usrkey => $usrval) {
                                $usr_member[$usrval['id']] = $usrval['first_name'] . ' ' . $usrval['last_name'];
                            }
                        }

                        echo $this->Form->select('User', @$usr_member, ['hiddenField' => false, 'multiple' => true, 'data-placeholder' => 'Choose a member...', 'class' => 'chosen-select', 'style' => 'width:350px;', 'tabindex' => '4', 'tabindex' => '3', 'id' => 'memberid', 'default' => @$userid, 'data-select2order' => true]);
                        ?>
                        <label style="display:none;" class="ermsg_cls"></label>
                    </div>
                </div> 
            </div>

           
        <div class="modal-footer">
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_ADD', $langarray), ['class' => 'btn btn-primary send-btn addchk', 'id' => 'submit']); ?>
        </div>
           
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>
<?= $this->Html->script('jquery.validate.js') ?>
<script>



// $(document).ready(function() {
//     // Attach click event listener to accordion element

//         // Get the ID of the clicked accordion element
//         var accordionId = "order_form";

//         var order_id = <?php echo $order['id']; ?>;

//         //alert(accordionId);

//         // Make an AJAX request
//         $.ajax({
//             url: base_url + 'admin/orders/edit/' + order_id, // Replace with your CakePHP controller URL
//             type: 'POST',
//             data: {
//                 accordionId: accordionId
//             },
//             success: function(response) {
//                 // Handle the AJAX response
//                 console.log(response);
//                 // Do something with the response data

//                 // Assuming you have a container element in your view with the ID "responseContainer"
//                 //$('#ajax_order_form').html(response);
//             },
//             error: function(xhr, status, error) {
//                 // Handle the AJAX error
//                 console.error(error);
//             }
//         });
    
// });


// $(document).ready(function() {
//     // Attach click event listener to accordion element
//     var ajaxRequestMadeTwo = false;

//     $('#collapseTwo').on('shown.bs.collapse', function() {
//     // Check if the accordion is open

//         // Get the ID of the clicked accordion element
//         var accordionId = "lot_section";

//         var order_id = <?php echo $order['id']; ?>;

//         if (!ajaxRequestMadeTwo) {



//         // Make an AJAX request
//         $.ajax({
//             url: base_url + 'admin/orders/edit/' + order_id, // Replace with your CakePHP controller URL
//             type: 'POST',
//             data: {
//                 accordionId: accordionId
//             },
//             success: function(response) {
//                 // Handle the AJAX response
                
//                 // Do something with the response data

//                 // Assuming you have a container element in your view with the ID "responseContainer"
//                 $('#ajax_lot_section').html(response);



//                 var siteid = $('#site-id').val();
//                 var imec_id = $('#imec_id').val();
//                 var res_imec = imec_id.split(",");
            

//                 $.each(res_imec, function( index, value ) {
//                     if(value == siteid){


//                         // var layout = $('#calc_layout').val();
//                         // var page = $('#pagetype').val();
//                         // $.ajax({
//                         // type: "post",
//                         // url:  base_url + "/admin/orders/addLotHtmlUndo",
//                         // data: 'order_id=' + order_id + '&page='+page + '&layout=' + layout  +'&' + 'selectedSites=' + siteid,
//                         //     success: function (data) {
//                         //         $('.api-loading').hide();
//                         //         $('#orderGraphicsContainerDiv').html('');
//                         //         $('#orderGraphicsContainerDiv').html(data);
//                         //         $('.th_imec').show()
//                         //         $('.th_not_imec').hide()
//                         //         setTimeout(function(){
//                         //             lotTableContainerCount()
//                         //             lotTableeuvtime()
//                         //         }, 500); 
//                         //     }
//                         // })



                        
//                         $('#slotEnableDisable_1').prop('disabled', true);
//                         $('#slotEnableDisable_25').prop('disabled', true);
//                         $('.th_imec').show()
//                         $('.th_not_imec').hide()

//                         $(document).on("change",".lotTableContainer  [type='checkbox']",function(){
//                             lot_and_wafer_cost()
//                             lotTableContainerCount()
//                             lotTableeuvtime()
//                         })
//                         $(document).on("change",".tool_euv_time, .tool-cost",function(){
//                             lotTableeuvtime()
//                             updateOrderCost();

//                         })
                    
//                     }else{
//                         $('.th_imec').hide()
//                         $('.th_not_imec').show()

//                     }
//                 })

//                 updateOrderCost()
                
//                 ajaxRequestMadeTwo = true;
//             },
//             error: function(xhr, status, error) {
//                 // Handle the AJAX error
//                 console.error(error);
//             }
//         });

//     }
    
//     });


// });

// $(document).ready(function() {

//     var ajaxRequestMadeThree = false;

//     // Attach click event listener to accordion element

//     $('#collapseThree').on('shown.bs.collapse', function() {
//         if (!ajaxRequestMadeThree) {
//     // Check if the accordion is open

//         // Get the ID of the clicked accordion element
//         var accordionId = "document_listing";

//         var order_id = <?php echo $order['id']; ?>;

//         var arrString = "<?php echo $arrString; ?>";

//         //alert(accordionId);

//         // Make an AJAX request
//         $.ajax({
//             url: base_url + 'admin/orders/edit/' + order_id +'/'+ arrString, // Replace with your CakePHP controller URL
//             type: 'POST',
//             data: {
//                 accordionId: accordionId
//             },
//             success: function(response) {
//                 // Handle the AJAX response
               
//                 // Do something with the response data

//                 // Assuming you have a container element in your view with the ID "responseContainer"
//                 $('#ajax_documents').html(response);

//                 ajaxRequestMadeThree = true;
//             },
//             error: function(xhr, status, error) {
//                 // Handle the AJAX error
//                 console.error(error);
//             }
//         });
//         }
//     });


// });


// $(document).ready(function() {

//     var ajaxRequestMadeFour = false;
//     // Attach click event listener to accordion element

//     $('#collapseFour').on('shown.bs.collapse', function() {

//     if (!ajaxRequestMadeFour) {
//     // Check if the accordion is open

//         // Get the ID of the clicked accordion element
//         var accordionId = "multi_site";

//         var order_id = <?php echo $order['id']; ?>;

//         var arrString = "<?php echo $arrString; ?>";

//         //alert(accordionId);

//         // Make an AJAX request
//         $.ajax({
//             url: base_url + 'admin/orders/edit/' + order_id +'/'+ arrString, // Replace with your CakePHP controller URL
//             type: 'POST',
//             data: {
//                 accordionId: accordionId
//             },
//             success: function(response) {
//                 // Handle the AJAX response
              
//                 // Do something with the response data

//                 // Assuming you have a container element in your view with the ID "responseContainer"
//                 $('#ajax_multi_site').html(response);

//                 ajaxRequestMadeFour = true;
//             },
//             error: function(xhr, status, error) {
//                 // Handle the AJAX error
//                 console.error(error);
//             }
//         });
//     }
    
//     });


// });

// $(document).ready(function() {  
//     var ajaxRequestMadeFive = false;  
//     // Attach click event listener to accordion element

//     $('#collapseFive').on('shown.bs.collapse', function() {

//         if (!ajaxRequestMadeFive) {
//     // Check if the accordion is open

//         // Get the ID of the clicked accordion element
//         var accordionId = "message_section";

//         var order_id = <?php echo $order['id']; ?>;

//         //alert(accordionId);

//         // Make an AJAX request
//         $.ajax({
//             url: base_url + 'admin/orders/edit/' + order_id, // Replace with your CakePHP controller URL
//             type: 'POST',
//             data: {
//                 accordionId: accordionId
//             },
//             success: function(response) {
//                 // Handle the AJAX response
               
//                 // Do something with the response data

//                 // Assuming you have a container element in your view with the ID "responseContainer"
//                 $('#ajax_message_section').html(response);

//                 callSummerNoteFunction();

//                 ajaxRequestMadeFive = true;


//             },
//             error: function(xhr, status, error) {
//                 // Handle the AJAX error
//                 console.error(error);
//             }
//         });

//     }
    
//     }); 
// });

$(document).ready(function() {

    
    var ajaxRequestMadeTwo = false;
    var ajaxRequestMadeThree = false;
    var ajaxRequestMadeFour = false;
    var ajaxRequestMadeFive = false;

    // This script append the data to lot section by ajax.
    function callLotSectionAjax() {

            // Get the ID of the clicked accordion element
            var accordionId = "lot_section";

            var order_id = <?php echo $order['id']; ?>;
            var arrString = "<?php echo $arrString; ?>";
            // Make an AJAX request
                $.ajax({
                url: base_url + 'admin/orders/edit/' + order_id +'/'+ arrString, // Replace with your CakePHP controller URL
                type: 'POST',
                data: {
                    accordionId: accordionId
                },
                success: function(response) {
                    // Handle the AJAX response
                    
                    // Do something with the response data

                    // Assuming you have a container element in your view with the ID "responseContainer"
                    $('#ajax_lot_section').html(response);
                    if (arrString !== "" && arrString !== 'requester') {
                        $('[data-toggle="collapse"][href="#collapseTwo"]').trigger('click');
                    }  

                    var selectedValue = $('#site-id').val();

                    $('.siteactualvallot').val(selectedValue);



                    var siteid = $('#site-id').val();
                    var imec_id = $('#imec_id').val();
                    var res_imec = imec_id.split(",");
                

                    $.each(res_imec, function( index, value ) {
                        if(value == siteid){


                            // var layout = $('#calc_layout').val();
                            // var page = $('#pagetype').val();
                            // $.ajax({
                            // type: "post",
                            // url:  base_url + "/admin/orders/addLotHtmlUndo",
                            // data: 'order_id=' + order_id + '&page='+page + '&layout=' + layout  +'&' + 'selectedSites=' + siteid,
                            //     success: function (data) {
                            //         $('.api-loading').hide();
                            //         $('#orderGraphicsContainerDiv').html('');
                            //         $('#orderGraphicsContainerDiv').html(data);
                            //         $('.th_imec').show()
                            //         $('.th_not_imec').hide()
                            //         setTimeout(function(){
                            //             lotTableContainerCount()
                            //             lotTableeuvtime()
                            //         }, 500); 
                            //     }
                            // })



                            
                            $('#slotEnableDisable_1').prop('disabled', true);
                            $('#slotEnableDisable_25').prop('disabled', true);
                            $('.th_imec').show()
                            $('.th_not_imec').hide()

                            $(document).on("change",".lotTableContainer  [type='checkbox']",function(){
                                lot_and_wafer_cost()
                                lotTableeuvtime()
                            })
                            $(document).on("change",".tool_euv_time, .tool-cost",function(){
                                lotTableeuvtime()
                                updateOrderCost();

                            })
                        
                        }else{
                            $('.th_imec').hide()
                            $('.th_not_imec').show()

                        }
                    })

                    updateOrderCost();
                    sortableTable();

                
                    ajaxRequestMadeTwo = true;

                    // Call document section ajax on lot section success ajax.

                    makeAjaxRequest("document_listing", "ajax_documents");
                },
                error: function(xhr, status, error) {
                    // Handle the AJAX error
                    console.error(error);
                }
            });

    }

    callLotSectionAjax();

    // Function to handle the AJAX request
    function makeAjaxRequest(accordionId, containerId, callback = null) {
        var order_id = <?php echo $order['id']; ?>;
        var arrString = "<?php echo $arrString; ?>";
        $.ajax({
            url: base_url + 'admin/orders/edit/' + order_id+'/'+arrString,
            type: 'POST',
            data: {
                accordionId: accordionId
            },
            success: function(response) {
                $('#' + containerId).html(response);

                // If a callback function is provided, call it
                if (callback) {
                    callback();
                }

                // Update the corresponding ajaxRequestMade flag
                switch (accordionId) {
                    case "document_listing":
                        ajaxRequestMadeThree = true;
                        // Call multi_site section ajax on document_listing section success ajax.
                        makeAjaxRequest("multi_site", "ajax_multi_site");
                        break;
                    case "multi_site":
                        ajaxRequestMadeFour = true;
                        // Call multi_site section ajax on document_listing section success ajax.
                        makeAjaxRequest("message_section", "ajax_message_section", callSummerNoteFunction);
                        callSummerNoteFunction();
                        break;
                    case "message_section":
                        ajaxRequestMadeFive = true;
                        break;
                    default:
                        break;
                }
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    // Attach click event listener to accordionTwo element
    $('#collapseTwo').on('shown.bs.collapse', function() {
        if (!ajaxRequestMadeTwo) {
            callLotSectionAjax();
        }
    });

    // Attach click event listener to accordionThree element
    $('#collapseThree').on('shown.bs.collapse', function() {
        if (!ajaxRequestMadeThree) {
            makeAjaxRequest("document_listing", "ajax_documents");
        }
    });

    // Attach click event listener to accordionFour element
    $('#collapseFour').on('shown.bs.collapse', function() {
        if (!ajaxRequestMadeFour) {
            makeAjaxRequest("multi_site", "ajax_multi_site");
        }
    });

    // Attach click event listener to accordionFive element
    $('#collapseFive').on('shown.bs.collapse', function() {
        if (!ajaxRequestMadeFive) {
            makeAjaxRequest("message_section", "ajax_message_section", callSummerNoteFunction);
            callSummerNoteFunction();
        }
    });


});



function callSummerNoteFunction() {

    $('.summernote').summernote({
            dialogsInBody: true,
            placeholder: 'Enter message text',
            height: 150,
            callbacks: {
                onImageUpload: function(files, editor, welEditable) {
                
                    sendFile(files[0], editor, welEditable);
                }
            },
            toolbar: [
                ["style", ["style"]],
                ["font", ["bold", "underline", "clear"]],
                ["fontname", ["fontname"]],
                ["color", ["color"]],
                ["para", ["ul", "ol", "paragraph"]],
                ["table", ["table"]],
                ["insert", ["link", "picture"]],
                //["insert", ["link", "picture", "video"]],
                //["view", ["fullscreen", "codeview", "help"]]
                ["view", ["codeview", "help"]]
              ]
        });



    var url = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
    url = window.location.href.split('?')[0];
    var parts = url.split("/");
    var last_part = parts[parts.length-1];


    if(last_part == 'chatarea'){            
        setTimeout(function(){
            $('html, body').animate({
                scrollTop: $('#chatarea').offset().top
            }, 2000);
    }, 2000);            
    }


    $('#groupadd').on('click', function () {
        $('#addgroup').modal('show');
        $('#groupform').bind('submit', function (e) {
            
            var group_name = $('#addgroup_name').val();
            //alert(group_name);return false;
            if(group_name == ''){
                $(".ermsggp_cls").css("display", "inline-block");
                $('.ermsggp_cls').addClass('text-danger');
                $(".ermsggp_cls").css("color", "#cc5965");
                $(".ermsggp_cls").css("float", "left");
                $(".ermsggp_cls").css("font-size", "11px");
                $(".ermsggp_cls").css("margin", "0 0 0 0");
                $('.ermsggp_cls').html('Please add group name');
                return false;
            }else{
                $(".ermsggp_cls").css("display", "none");
                $('.ermsggp_cls').html('');
            }
            //alert(group_name);return false;

            var numItems = $('#memberid_chosen .chosen-choices .search-choice').length;
            //alert(numItems);return false;  
            if(numItems == '0'){//alert('uu');return false;
                $(".ermsg_cls").css("display", "inline-block");
                $('.ermsg_cls').addClass('text-danger');
                $(".ermsg_cls").css("color", "#cc5965");
                $(".ermsg_cls").css("float", "left");
                $(".ermsg_cls").css("font-size", "11px");
                $(".ermsg_cls").css("margin", "0 0 0 0");
                $('.ermsg_cls').html('Please Select Members.');

                return false;
                }else{
                    $(".ermsg_cls").css("display", "none");
                    $('.ermsg_cls').html('');
                }
            var button = $('.addchk');

            // Disable the submit button while evaluating if the form should be submitted
            button.prop('disabled', true);

            var valid = true;

            // Do stuff (validations, etc) here and set
            // "valid" to false if the validation fails

            if (!valid) {
                // Prevent form from submitting if validation failed
                e.preventDefault();

                // Reactivate the button if the form was not submitted
                button.prop('disabled', false);
            }
        });

        return false;
    });


    $(document).on('click', '.chatlist', listing);




    var reloadXML = setInterval(function () {
        var group_id = $('div.chatstatus.active').find("a").attr("data-attr");
        var group_name = '';

        if ($.type(group_id) == 'undefined') {
            group_name = 'sasa';
        } else {
            group_name = $('div.chatstatus.active').find("a").attr("data-name");

            repeatajax(group_id, group_name);
        }
    }, 30000);



    $(document).on('keyup', '#searchuser', searchgroup);
    
    $('#groupedit').on("click",function (e) {
                            var id = $(this).attr('data-target-id');
                            $.ajax({
                                       type: "POST",
                                       data: {id: id},
                                       url: base_url + 'admin/orders/edit-group/'+id,
                                       success: function (data) {
                                           //alert(data);
                                           $("#edit_group").html(data);
                                           $('#edit_group').modal('show');
                                       }
                                   });

        });


}


function listing() {
        //alert('search');
        $('.chatstatus').removeClass('active');
        $(this).parents().parents().addClass('active');
        var group_id = $(this).attr("data-attr");
        var group_name = $(this).attr("data-name");
        var order_id = <?php echo $order['id']; ?>;
       
        $("#group_id").val(group_id);
        var mid = "";
        var mid = $("#message_id_chat").val();
        if (group_id != "") {
            $.ajax({
                type: "POST",
                data: {id: group_id, order_id: order_id, mid: mid, repeat: 'norepeat'},
                url: base_url + 'admin/orders/messagelisting/' + group_id,
                success: function (data) {
                    $("#list").html(data);
                    $(".currentusername").html('<i class="fa fa-comment-o" aria-hidden="true"></i>' + group_name);
                    $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
                }
            });
            getgroupmembers(group_id);
            $('#groupedit').show();
            $('#groupedit').attr('data-target-id',group_id);
           
        }
    }


function sendFile(file, editor, welEditable) {            
            data = new FormData();
            data.append("file", file);
            $.ajax({
                data: data,
                type: "POST",
                url: base_url + "/admin/orders/decodeImage/",
                cache: false,
                contentType: false,
                processData: false,
                success: function(url) {
                    var image = $('<img>').attr('src', url);
                    //console.log(image[0]);
                    $('.summernote').summernote("insertNode", image[0]);
                    //editor.insertImage(welEditable, url);
                }
            });
    }


//        function setCookie(key, value) {
//            var expires = new Date();
//            expires.setTime(expires.getTime() + (1 * 1 * 60 * 60 * 1000));
//            document.cookie = key + '=' + value + ';expires=' + expires.toUTCString();
//        }
//
//        function getCookie(key) {
//            var keyValue = document.cookie.match('(^|;) ?' + key + '=([^;]*)(;|$)');
//            return keyValue ? keyValue[2] : null;
//        }

    function repeatajax(group_id, group_name) {
        // console.log(stop);
        if(stop == false){
            return false;
        }
        var mid = '';
        $("#group_id").val(group_id);
        var mid = $("#message_id_chat").val();
        var order_id = <?php echo $order['id']; ?>;

        //alert(mid);
        //alert(user_id);
        if (group_id != "" && group_id != 0) {
            $("#message_id_chat").remove();
            $.ajax({
                type: "POST",
                data: {id: group_id, order_id: order_id, mid: mid, repeat: 'repeat'},
                url: base_url + 'admin/orders/messagelisting1/' + group_id,
                success: function (data) {
                    //alert(data);
                    $(".chatuserdiv").append(data);
                    $(".currentusername").html('<i class="fa fa-comment-o" aria-hidden="true"></i>' + group_name);
                    $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
                }
            });
            getgroupmembers(group_id);
        }
    }

    function getgroupmembers(group_id) {
        $.ajax({
            type: "POST",
            data: {id: group_id},
            url: base_url + 'admin/orders/groupmembers/' + group_id,
            success: function (data) {
                //alert(member);
                $('.update_member_div').html(data);
                //$('#groupedit').show();
            }
        });
        return false;
    }

    function searchgroup(){
        //alert('uu');
        var value = $(this).val();
        var order_id = $('#msgorderidval').val();

        $.ajax({
            type: "POST",
            data: {searchtext: value, order_id: order_id},
            url: base_url + 'admin/orders/searchGroup/',
            success: function (data) {
                //alert(data);
                $(".searchdata").html(data);
            }
        });
    }

    var refer_url = '';
    $(document).on('keyup','textarea',function(){
        var key = window.event.keyCode;
        if (key === 13) {
            $(this).val($(this).val() + "\n");
        }
        // var maxLen = parseInt($(this).attr('maxlength'));

        // if(isNaN(maxLen)){
        //     return false;
        // } else {
        //     var enterChar = $(this).val().length;

        //     if(enterChar < maxLen){
        //         if (key === 13) {
        //             $(this).val($(this).val() + "\n");
        //         }
        //     }

        //     $('#charNum').html((maxLen - enterChar)+' characters Remaning.');
        //     return false;
        // }
    });
    $(document).on('keyup','#tia_markup',function(){
       var cost = $(this).val();
      // alert(cost);
      $("#tia_markup_cost").val(cost);
    });
    
    $(document).ready(function(){
        $('.chosen-select-tags').chosen({width: "100%",search_contains:true});
        
       //return false;
        var order_id = "<?php echo $order['id'];?>";
        //site_id = $("#site-id").val();
        site_id = 1;  // for ttca albany
        $.ajax({ 
            method: "POST",
            url: base_url + "/admin/orders/GetRecipeProcess/"+ order_id +"/"+ site_id,         
            //data: {checkval: checkval},
            //dataType: 'json',
            success: function(data) {
                $('#countofprocess').val(data);
            }
        });

        //var marupSiteId = <?php // echo json_encode($markupSite); ?>;  
        //$('.markupSiteArray').text(marupSiteId);
    })
    $(document).on('change','.multisite_engineers',function(e){
        e.preventDefault();
        var siteid = $(this).attr('data-id');
        var engineer_id = $(this).val();
        var order_id = $('#processingorder_id').val();

        $.ajax({ 
            method: "POST",
            data: {siteid: siteid, engineer_id: engineer_id, order_id: order_id},
            url: base_url + "/admin/orders/updateMultiSiteEng",         
            success: function(data) {
                swal({
                    text: 'Site Engineer updated successfully',
                    icon: "success",
                    dangerMode: false
                }).then(function(willChange){
                    if(willChange){
                        location.reload()
                    }
                });
                
            }
        });
    })
    var previous_siteid;
    $(document).on('focus','#site-id',function(){
        previous_siteid = this.value;
    })

    $(document).on('change','#site-id',function(){
        var lotCount = $('.tableActionBar').length;
        var order_id = "<?php echo $order['id'];?>";
        var selected = $(this).val();
        var japan_id = $('#japan_id').val();
        var imec_id = $('#imec_id').val();
        var project_code_required = $('#project_code_required').val();
        var res = japan_id.split(",");
        var res_imec = imec_id.split(",");
        $('#siteactualval').val(selected);

        $.ajax({ 
            method: "POST",
            dataType:'json',
            url: base_url + "/admin/orders/GetTags/"+selected +"/"+ order_id,         
            success: function(data) {
                $('.chosen-select-tags').html('').trigger("chosen:updated");
                $('.chosen-select-tags').html(data.html).trigger("chosen:updated");
                $('.duplicate_order_id').html('').trigger("chosen:updated");
                $('.duplicate_order_id').html(data.htmll).trigger("chosen:updated");
                //$('#existing_flow').html('').trigger("chosen:updated");
                //$('#existing_flow').html(data.htmll).trigger("chosen:updated");

            }
        });

        $.ajax({
            method: "POST",
            url: base_url + "/admin/orders/getDepartments/"+ selected,     
            success: function(data) {
                $('#address-department').html('');
                $('#address-department').html(data).trigger("chosen:updated");

            }
        });

        

        
        $(".processingsites").each(function() {
            if($(this).hasClass('site'+selected+'class')){
                $(this).css('display','block')                
            }else{
                $(this).css('display','none')                
            }
        });

        $.each(res_imec, function( index, value ) {
            //upload_file_lable

            if(value == selected){
                
                if(previous_siteid !== '3'){
                    swal({
                        text: "All recipes will removed from lot's.  Are you Sure ??",
                        icon: 'info',
                        type: 'warning',
                        buttons: true,
                    })
                    .then(function(willChange){
                        if(willChange){
                            $('.api-loading').show();
                            var layout = $('#calc_layout').val();
                            var page = $('#pagetype').val();


                            $.ajax({
                            type: "post",
                            url:  base_url + "/admin/orders/deleteLotReceipe",
                            data: 'order_id=' + order_id,
                                success: function (data) {

                                }
                            })

                             
                            $.ajax({
                            type: "post",
                            url:  base_url + "/admin/orders/addLotHtmlUndo",
                            data: 'order_id=' + order_id + '&page='+page + '&layout=' + layout  +'&' + 'selectedSites=' + selected,
                                success: function (data) {
                                    $('.api-loading').hide();
                                    $('#orderGraphicsContainerDiv').html('');
                                    $('#orderGraphicsContainerDiv').html(data);
                                    $('.th_imec').show()
                                    $('.th_not_imec').hide()
                                }
                            })


     

                        
                        }else{
                            $('#site-id').val(previous_siteid).change();
                            return false;
                        }
                    });
                }
               
                $('.th_imec').show()
                $('.th_not_imec').hide()
                $('#slotEnableDisable_1').prop('disabled', true);
                $('#slotEnableDisable_25').prop('disabled', true);
                $('.upload_file_lable').text('Upload (.xlsx)');
                $('#overwrite_mark').hide();
                for ($i = 1; $i <= lotCount; $i++) {
                    var ddd = $(document).find('.slotEnableDisable:input[name="enabledslots1['+$i+']"]').attr("checked", false);
                    ddd.closest('.lotTableContainer').find('input[name^="slot1["]').each(function () {            
                        $(this).attr('checked', false).attr("disabled", true);
                    });
                    $(document).find('.slotEnableDisable:input[name="enabledslots1['+$i+']"]').attr("disabled", true);
                    var ddd = $(document).find('.slotEnableDisable:input[name="enabledslots25['+$i+']"]').attr("checked", false);
                    ddd.closest('.lotTableContainer').find('input[name^="slot25["]').each(function () {            
                        $(this).attr('checked', false).attr("disabled", true);
                    });
                    $(document).find('.slotEnableDisable:input[name="enabledslots25['+$i+']"]').attr("disabled", true);
                } 
                //$('.save_progress_order').attr('disabled','disabled');
                return false;
            }else{
                 if(previous_siteid == '3'){
                    swal({
                        text: "All recipes will removed from lot's.  Are you Sure ??",
                        icon: 'info',
                        type: 'warning',
                        buttons: true,
                    })
                    .then(function(willChange){
                        if(willChange){
                                $('.api-loading').show();
                                 var page = $('#pagetype').val();
                                var layout = $('#calc_layout').val();
                                $.ajax({
                                type: "post",
                                url:  base_url + "/admin/orders/addLotHtmlUndo",
                                data: 'order_id=' + order_id +'&page='+page + '&layout=' + layout  +'&' + 'selectedSites=' + selected,
                                    success: function (data) {
                                        $('#orderGraphicsContainerDiv').html('');
                                        $('#orderGraphicsContainerDiv').html(data);
                                        $('.api-loading').hide();
                                        $('.th_imec').hide()
                                        $('.th_not_imec').show()
                                        $('.reset_euv_time').hide()
                                    }
                                })
                        }else{
                                $('#site-id').val(previous_siteid).change();
                                return false;
                        }
                    });
                }
                $('.th_imec').hide()
                $('.th_not_imec').show()
                for ($i = 1; $i <= lotCount; $i++) {
                    var ddd = $(document).find('.slotEnableDisable:input[name="enabledslots1['+$i+']"]');
                    ddd.closest('.lotTableContainer').find('input[name^="slot1["]').each(function () {            
                        $(this).attr("disabled", false);
                    });
                    $(document).find('.slotEnableDisable:input[name="enabledslots1['+$i+']"]').attr("disabled", false);
                    var ddd = $(document).find('.slotEnableDisable:input[name="enabledslots25['+$i+']"]');
                    ddd.closest('.lotTableContainer').find('input[name^="slot25["]').each(function () {            
                        $(this).attr("disabled", false);
                    });
                    $(document).find('.slotEnableDisable:input[name="enabledslots25['+$i+']"]').attr("disabled", false);
                }            
                $('.upload_file_lable').text('Upload (.htm,.csv)'); 
                $('#overwrite_mark').show(); 
                $('.save_progress_order').removeAttr('disabled');

            }
        });

        $.each(res, function( index, value ) {
            //alert( index + ": " + value );
            //console.log(value +'-------'+ selected);
            if(value == selected){
                //$('.wafer_type_visibility').hide();
                //$('.wafer_provided_by_visibility').hide();
                $(".shipping_from").hide();
                $(".itdnumber").show();
                $(".dept_code").show();
                var status = $('.order_status').val();
                // order seq work commented for live
                if(!(status == "draft_order" || status == "pending_wafer_service_approval")) {
                 //   alert("test");
                $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/updateOrderSequence/" + order_id,
                        data: {str: "get_order_sequence"},
                        success: function (data) {
                            if(data){
                                $(".order_sequence").show();
                                $("#order_seq").val(data);
                            }
                        }
                    });
                } 
                //$('#dept-code').attr('required', 'required');
                
                //$('.project_number_id').hide();
                //$('#project-number').removeAttr('required');
                
                //  if(project_code_required == 0){
                // $('.project_number_id').show();
                // $('#project-number').attr('required', 'required');
                // }
                
                
                return false;
            }else{
                //$('.project_number_id').hide();
                //$('#project-number').removeAttr('required');
                $(".itdnumber").hide();
                $(".order_sequence").hide(); 
                $("#itd-number").val("");
                var waferprovidedby = $('#wafer-provided-by').val();
                if(waferprovidedby != 0){
                    $(".wafer_type_visibility").show();
                }
                $('.wafer_provided_by_visibility').show();

                if(waferprovidedby == 0){
                    $(".shipping_from").show();
                }
                if( project_code_required == 1)
                {
                    $(".dept_code").hide(); 
                    $('#dept-code').removeAttr('required');
                }
            }
        });
    }).trigger('change');
    window.confirm = function(message) {

        //console.log(message);
        //console.log(this.document.activeElement.href);
        //console.log(this.document.activeElement.outerHTML);
        var html = this.document.activeElement.outerHTML;
        var link = this.document.activeElement.href;
        var finale = false;
        var returnVal = false;

        swal({
            text: message,
            icon: 'info',
            type: 'warning',
            buttons: true,
        })
        .then(function(willChange){
            if(willChange){
                window.location.assign(link);
            }
        });
    };
    $(document).ready(function () {
        $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
        // Add slimscroll to element
        $('.scroll_content').slimscroll({
            height: '486px'
        });
        $('.scroll_content2').slimscroll({
            height: '580px'
        });
        $('.tagsinput').tagsinput({
            tagClass: 'label label-primary'
        });
        //$('#scroll').scrollTop($('#scroll')[0].scrollHeight);
    });

    
    function getRandomColor() {
        var letters = '0123456789ABCDEF';
        var color = '#';
        for (var i = 0; i < 6; i++) {
            color += letters[Math.floor(Math.random() * 16)];
        }
        return color;
    }

    var removeButtonHTML = '&nbsp;<button type="button" class="btn btn-info btn-xs removeLotbtn" ><?= $this->Custom->langSettings('ORDER_REMOVE_LOT_TEXT', $setlanguage) ?></button></div></div>';
    
    function uploadcsv(e){
        var selectedsite = $("#site-id").val();
        var overwrite = $('#overwrite').is(':checked'); 
        var page = $(e).attr('page');
        var imec_id = $('#imec_id').val();
        var res_imec = imec_id.split(",");
        var lotnumber = $(e).parent().find('#lotforcsv').html();
      
        var checkedinputs = $(e).parent().find('#checkedinputs').html();
        if(!checkedinputs){
            checkedinputs = "empty";
        }
        var existingrecipes = $(e).parent().find('#existingrecipes').html();
        if(overwrite == true){
            existingrecipes = '';
        }
        event.preventDefault();
        
        var csv = $("#csvupload")[0].files[0];
        if (csv != null && typeof csv != 'undefined') {
            var size = parseFloat(csv.size / 1024).toFixed(2);
            var csv_name = csv.name;
            var csv_type = csv.type.split("/");
            var doc_type = csv_type[1];
            var typeoffile = 0;
            
            $.each(res_imec, function( index, value ) {  
                //upload_file_lable
                if(value == selectedsite){
                    typeoffile = 1;
                    return false;
                }else{   
                    typeoffile = 0;
                    return false;
                }
            });
            // alert(typeoffile);
            if(typeoffile == 0){
                // if (csv_type[1] !== "csv" && csv_type[1] !== "vnd.ms-excel" && csv_type[1] !== "html") {
                if (csv_type[1] !== "csv" && csv_type[1] !== "html") {
                    swal({
                        text: "Invalid Format. Allowed Format: CSV/HTM",
                        icon: "warning",
                    });
                    return false;
                }
                else if(size > 10000  ){
                    swal({
                        text: "Invalid File Size.Size must be less than 10 MB",
                        icon: "warning",
                    });
                    return false;
                }
                else {
                    var formData = new FormData($("#csv_form")[0]);
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/orders/upload-recipe-csv/"+lotnumber+"/"+page+"/"+checkedinputs+"/"+doc_type+"/"+existingrecipes,
                        data: formData,
                        dataType:'json',
                        contentType: false,
                        //async: false,
                        cache: false,
                        processData: false,
                        success: function (data) {
                          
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
                                        text: "No recipe to upload or Somethin wrong with your file.",
                                        icon: "warning",
                                    });
                                }else{
                                    if(overwrite){
                                        var recipe = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').html(' ');
                                        //console.log(recipe);   
                                    }
                                    $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').append(data['recipes']);
                                    $("#classified_csv").modal('hide');
                                    var elem  = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody');
                                    updateOrderCost();
                                    createTables(elem);

                                }
                            }

                        }
                    });

                    //$(document).find(".image_name").html(csv_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
                    $(document).find(".select_csv").html("Change");

                }
            } else {
                if (csv_type[1] !== "vnd.ms-excel" && csv_type[1] !== "application/vnd.ms-excel" && csv_type[1] !== "vnd.openxmlformats-officedocument.spreadsheetml.sheet" && csv_type[1] !== "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet") {                
                    swal({
                        text: "Invalid Format. Allowed Format: XLSX",
                        icon: "warning",
                    });
                    return false;
                }
                else if(size > 10000 ){
                    swal({
                        text: "Invalid File Size.Size must be less than 10 MB",
                        icon: "warning",
                    });
                    return false;
                } else {
                    var formData = new FormData($("#csv_form")[0]);
                    doc_type = 'xlsx';
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/orders/upload-recipe-csv/"+lotnumber+"/"+page+"/"+checkedinputs+"/"+doc_type+"/"+existingrecipes,
                        data: formData,
                        dataType:'json',
                        contentType: false,
                        //async: false,
                        cache: false,
                        processData: false,
                        success: function (data) {
                            //console.log(data);
                            $('.reset_euv_time').hide()
                            if (data['status'] == "error")
                            {
                                if(typeof data['msg'] != 'undefined') {
                                    swal({
                                        text: data['msg'],
                                        icon: "warning",
                                    });
                                }
                                else {
                                    swal({
                                        text: "Unable to find Recipe, Check line " + data['line'] +".",
                                        icon: "warning",
                                    });
                                }
                                return false;
                            } else
                            {
                                if($.isEmptyObject(data['recipes'])){
                                    swal({
                                        text: "No recipe to upload or Somethin wrong with your file.",
                                        icon: "warning",
                                    });
                                }else{
                                    if(overwrite){
                                        var recipe = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').html(' ');
                                        //console.log(recipe);   
                                    }
                                    $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').append(data['recipes']);
                                    $("#classified_csv").modal('hide');
                                    var elem  = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody');
                                    updateOrderCost();
                                    createTables(elem);
                                    lot_and_wafer_cost();
                                    // lotTableeuvtime()
                                    // lotTableContainerCount()

                                }
                            }

                            var imec_wafer_checkbox = '<?php  echo Configure::read('IMEC_WAFER_CHECKBOX'); ?>';
                            if(imec_wafer_checkbox == 0){
                                
                                   $('.slotEnableDisable').prop('checked', false); // Unchecks it
                                   $(".slotCheckbox").each(function() { 
                                       
                                        var attrr = $(this).attr('data-number');
                                        var checkkk = 0;    
                                        
                                        for (let i = 1; i < 25; i++) {
                                            if(attrr == i){
                                                if($(this).prop("checked") == true){
                                                    var checkkk = 1;
                                                }
                                            }
                                        }
                                        if(checkkk == 1){
                                            $('#slotEnableDisable_'+attrr).prop('checked', true); // Unchecks it
                                        }
                                    });
                            }

                        }
                    });
                    //$(document).find(".image_name").html(csv_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
                    $(document).find(".select_csv").html("Change");
                }
            }
            $('.save_flow').hide();
            readURL(this);
        }else{
            var saved_flows =  $('#saved_flows').val();
            var order_id = "<?php echo $order['id'];?>";
            
            if(saved_flows !== ''){
                var doc_type = 'csv';
                $.ajax({
                        type: "post",
                        url: base_url + "/admin/orders/upload-recipe-csv/"+lotnumber+"/"+page+"/"+checkedinputs+"/"+doc_type+"/"+existingrecipes,
                        data: {'saved_flows':saved_flows, 'order_id':order_id},
                        dataType:'json',
                        // contentType: false,
                        //async: false,
                        // cache: false,
                        // processData: false,
                        success: function (data) {
                          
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
                                        text: "No recipe to upload or Somethin wrong with your file.",
                                        icon: "warning",
                                    });
                                }else{
                                    if(overwrite){
                                        var recipe = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').html(' ');
                                        //console.log(recipe);   
                                    }
                                    $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').append(data['recipes']);
                                    $("#classified_csv").modal('hide');
                                    var elem  = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody');
                                    updateOrderCost();
                                    createTables(elem);

                                }
                            }

                        }
                    });

                    //$(document).find(".image_name").html(csv_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
                    $(document).find(".select_csv").html("Change");
                /* $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/uploadSavedFlow/" + order_id,
                    data: {saved_flows: saved_flows},
                    dataType: 'json',
                    success: function (data) {
                        if(data.status == 'success'){
                            swal({
                                text: 'Upload Saved Flow Sucessfully',
                                icon: "success",
                                dangerMode: false,
                            }).then(function(value){
                                location.reload();
                            });
                        }else{
                            swal({
                                text: 'something went wrong',
                                icon: "warning",
                                dangerMode: false,
                            }).then(function(value){
                                //location.reload();
                            });
                        }
                    }
                }); */

            }else{
                swal({
                    text: "Please select file.",
                    icon: "warning",
                });
                return false;
            }

        }
    }
    $(document).on("click",".submit_mta_note",function(){
       
        var mta_note_text = $(".mta_note_text").val();
        var reg_mta= "<?php echo $this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_MTA', $langarray);?>";
        var view_mta = "<?php echo $this->Custom->getLangSettings('ORDER_BUTTON_VIEW_MTA', $langarray);?>";
           
       //if(mta_note_text != ""){
            var id = "<?php echo $order['id'];?>";
            setTimeout(function(){

             $.ajax({
                  type: "POST",
                  data: {id: id},
                  dataType: 'json',
                  url: base_url + 'admin/orders/check_mta/',
                  success: function (data) {
                    
                     if (data != "" && data.status == "success") {
                       //var anchor = '<a href='+base_url +'img/uploads/pdf/mta'+data.id+'.pdf class="btn btn-default btn-sm no-mrgn" target="_blank">'+view_mta+'</a>';
                        var anchor = '<a href='+base_url +'admin/orders/view/'+data.id+' id="mtanotes" class="btn btn-default btn-sm" data-attr="regenerate" >'+reg_mta+'</a>'
                        $(anchor).insertAfter($(".generate_mta"));
                        $(".generate_mta").remove();
                        // $(".view_regenerate").html(anchor);
                        $("#mtanote").modal('hide');  
                        window.location = base_url + 'admin/orders/edit/'+id;
                    }else{
                        //alert("Something went wrong. Please try again later.");
                        swal({
                            text: "Something went wrong. Please try again later.",
                            icon: "warning",
                        })
                    }
                }
             });

            }, 2000); 
            
            
        // }else{
        //     return false;
        // }
    });
    
    $(document).on('click','.submit_classified_question',function(){
        var val = $(this).attr('data-attr');        
        if(val){
            swal({
                text: "Are you sure you want to regenerate",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $("#classificationQuestions").modal('show');
                } 
            });
            // if (confirm("Are you sure you want to regenerate")) {
            //     $("#classificationQuestions").modal('show');
            // }
            return false;
        }else{
            $("#classificationQuestions").modal('show');
            return false;
        } 
        
    })
    $('.complete_order').on('click', function (e) {
        e.preventDefault();
        var order_id = "<?php echo $order['id'];?>";
       // alert(order_id);
        var status = "order_received";
        $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                        data: {status: status},
                        dataType: 'json',
                        success: function (data) {
                            if(data.status == 'success'){
                                swal({
                                    text: data.msg,
                                    icon: "success",
                                    dangerMode: false,
                                }).then(function(value){
                                    window.location.href = window.location.href.split('?')[0];
                                    location.reload();
                                });
                            }else{
                                swal({
                                    text: data.msg,
                                    icon: "warning",
                                    dangerMode: false,
                                }).then(function(value){
                                    //location.reload();
                                });
                            }
                        }
                    });
    })
    $(document).on("click",".submit_classified",function(){         
           
    /*var image = $("#mta_classification_upload")[0].files[0];
    
   
    // return  false;
    if (image != null && typeof image != 'undefined') {
        var size = parseFloat(image.size / 1024).toFixed(2);

        var image_type = image.type.split("/");
        console.log(image_type[1]);

        if (image_type[1] !== "jpg" && image_type[1] !== "gif" && image_type[1] !== "jpeg" && image_type[1] !== "bmp" && image_type[1] !== "png") {
            
            $("#image_type_error").show();
            $("#image_type_error").html("Please upload valid image");
            return false;
        }
        else if(size > 490 ){
             $("#image_type_error").show();
            $("#image_type_error").html("Please upload valid size image");
            return false;
        }
        
         else {

            var src = $("#blah").attr('src');
            $("#image_type_error").hide();
            $("#image_type_error").html("");
             var id = "<?php echo $order['id'];?>";

            setTimeout(function(){
             $.ajax({
                      type: "POST",
                      data: {id: id},
                      dataType: 'json',
                      url: base_url + 'admin/orders/check_classification/',
                      success: function (data) {
                     if (data != "" && data.status == "success") {
                        var anchor = ' <a href='+base_url +'img/uploads/classification/classification_'+data.id+'.xls class="btn btn-default btn-sm no-mrgn">View Classification</a>';
            anchor += '<a href="javascript:void(0)" class="btn btn-default btn-sm no-mrgn" data-attr = "regenrate_classified" id = "classified_img">Regenerate Classification</a>';
            $(anchor).insertAfter($(".classification_sheet"));
            $(".classification_sheet").remove();
            $("#classified_image").modal('hide');
        }
        else{
            alert("Something went wrong. Please try again later.");
        }
                                       }
                                   });

            }, 2000); 

            
        }

    }else{
         $("#image_type_error").show();
            $("#image_type_error").html("Please upload image");
            return false;
    }*/

    
        var id = "<?php echo $order['id'];?>";
        var reg_url = base_url + 'admin/orders/download-classification/' + id + '/1';
        var reg_classification = "<?php echo $this->Custom->getLangSettings('ORDER_BUTTON_REGENERATE_CLASSIFICATION', $langarray);?>";
            var view_classification = "<?php echo $this->Custom->getLangSettings('ORDER_BUTTON_VIEW_CLASSIFICATION', $langarray);?>";
           
            setTimeout(function(){
             $.ajax({
                      type: "POST",
                      data: {id: id},
                      dataType: 'json',
                      url: base_url + 'admin/orders/check_classification/',
                      success: function (data) {
                     if (data != "" && data.status == "success") {
                            $("#classificationQuestions").modal('hide');
                            location.reload(true);
                            var anchor = ' <a href='+base_url +'img/uploads/classification/classification_'+data.id+'.xls class="btn btn-default btn-sm no-mrgn">'+view_classification+'</a>';
                            anchor += '<a href="'+reg_url+'" class="btn btn-default btn-sm no-mrgn" data-attr="regenrate_classified" data-id="'+data.id+'" id="classified_imgss" onclick="if (confirm(&quot;Are you sure you want to regenerate&quot;)) { return true; } return false;">'+reg_classification+'</a>';
                            $(anchor).insertAfter($(".classification_sheet"));
                            
                            $(".classification_sheet").remove();
                            $("#classified_image").modal('hide');
                        }
                        else{
                            //alert("Something went wrong. Please try again later.");
                            swal({
                                text: "Something went wrong. Please try again later.",
                                icon: "warning",
                            });
                        }
                                       }
                                   });

            }, 2000);     
   
       
    });
    $(document).ready(function () {
        $('#orderNote').on('click', function (e) {
             e.preventDefault();
            if($('#checkstatuscurrent').val() == 'customer_hold'){
                swal({
                    text: "Request can not be updated, Please roll back to previous status first.",
                    icon: "warning",
                });
                return false;
            }
            $("#orderNoteModal").modal('show');
            return false;
            //$('#orderstatusval').val(status);
            //$('#orderidval').val(order_id);
        });
        $('.update_tia_cost').on('click', function (e) {
             e.preventDefault();
            $("#updateTiaCostModal").modal('show');
            return false;
        });
        
        $(document).on('click', '.orderNoteUpdate', function () { 
            var noteid = $(this).attr('noteid');
            var pn = $(this).closest('td').prev('td').text();
            $('textarea#note').val(pn);
            $('input[name="order_note_id"]').val(noteid);
            $("#orderNoteUpdateModal").modal('show');
            return false;
        });
        
        
        $('.approvedocs').on('click', function () {

            var ids = $(this).attr('data-id');
            $("#approvedocid").val(ids);
            $("#approve_doc").modal('show');
            return false;
        });
        $('.uploaddocs').on('click', function (e) {
             e.preventDefault();
            var ids = $(this).attr('data-id');
            $("#requiredocid").val(ids);
            $("#upload_doc").modal('show');
            return false;
        });
        $(document).on('click', '.upload_track_num', function (e) {
            e.preventDefault();
            var doc_id = $(this).attr('data-id');
            $("#upload_track_num_modal").modal('show');
            $("#doc_id").val(doc_id);
        });
        $(document).on("change",".project_number_type",function(){
            var pn_val = $(this).val();
            if(pn_val == 1) {
                $('.pn_label').hide();
                $('.wbs_label').show();
            }
            else {
                $('.pn_label').show();
                $('.wbs_label').hide();
            }
        });
        $(document).on('click', '#mtanotes',function () {
            
            var noAttr = $(this).attr('data-attr'); // undefined
            if(typeof noAttr != 'undefined') { // strict equality comparison doesn't work
               
                swal({
                    text: "Are you sure you want to regenerate ?",
                    icon: "info",
                    buttons: true,
                })
                .then(function(willChange){
                    if (willChange) {
                        $("#regenrate").val(1);
                        $("#mtanote").modal('show');
                    } 
                });
            }
            else
            {   
                $("#regenrate").val(0);
                $("#mtanote").modal('show');
            }
            return false;
        });
        
        $(document).on('click','#order_approve', function (e) {
            e.preventDefault();
            var status = '<?php  echo $status_for_manager; ?>';
            var order_id = $(this).attr('order_id');
            swal({
                text: "Are you sure you want to approve order ?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    var button = $('#order_approve');
                    button.prop('disabled', true);
                    //var status = "send_wafer";
                    var status = '<?php  echo $status_for_manager; ?>';
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                        data: {status: status},
                        dataType: 'json',
                        success: function (data) {
                            if(data.status == 'success'){
                                swal({
                                    text: data.msg,
                                    icon: "success",
                                    dangerMode: false,
                                }).then(function(value){
                                    window.location.href = window.location.href.split('?')[0];
                                    //location.reload();
                                });
                            }else{
                                swal({
                                    text: data.msg,
                                    icon: "warning",
                                    dangerMode: false,
                                }).then(function(value){
                                    //location.reload();
                                });
                            }
                        }
                    });
                } 
            });
        });
        
        $(document).on('click','#order_decline', function (e) {     
            e.preventDefault();
            var order_id = $(this).attr('order_id');
            swal({
                text: "Are you sure you want to deny order ?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    var status = "denied_order";
                    var button = $('#order_decline');
                    button.prop('disabled', true);
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                        data: {status: status},
                        dataType: 'json',
                        success: function (data) {
                            if(data.status == 'success'){
                                swal({
                                    text: data.msg,
                                    icon: "success",
                                    dangerMode: false,
                                }).then(function(value){
                                    window.location.href = window.location.href.split('?')[0];
                                    //location.reload();
                                });
                            }else{
                                swal({
                                    text: data.msg,
                                    icon: "warning",
                                    dangerMode: false,
                                }).then(function(value){
                                    //location.reload();
                                });
                            }
                        }
                    });
                } 
            });
        });
        
        $('.rollback_alert').on('click', function (event) {
            event.preventDefault();
            var href = $(this).attr('href')    
            var array = $(this).attr('href').split('/');
            var order_id = $(this).attr('order_id');
            var existing_transport_level = $('#existing_transport_level').val();
            var lastEl = array[array.length-2];
           // alert(existing_transport_level);
           // return false;
           // BOC - can rollback to previous site
            /*$.ajax({
                method: "POST",
                url: base_url + "/admin/orders/getTransportLevel/" + lastEl,
                data: {existing_transport_level: existing_transport_level},
                //dataType: 'json',
                success: function (data) { 
                    if(data) { */
                   // EOC - can rollback to previous site
                        //alert(data);
                       // return false;
                        //if(data == existing_transport_level) {
                            swal({
                                    title: 'Alert',
                                    text: 'Are you sure you want to roll back',
                                    icon: "info",
                                    buttons: true,
                                })
                                .then(function(willChange){
                                    if (willChange) {
                                    window.location.href = href;  
                                    }
                                })
                        // }
                        // else {
                        //     swal({
                        //             text: "Cannot Rollback Data to Previous Site",
                        //             icon: "warning",
                        //             dangerMode: false,
                        //         }).then(function(value){
                        //             //window.location.href = window.location.href.split('?')[0];
                        //             //location.reload();
                        //         });
                        // }
                // BOC - can rollback to previous site
                    /* }       
                            
                }
            }); */
            // EOC - can rollback to previous site
           // alert(lastEl);  
           // return false;
            
        })    
        
        
        //required documents
        //$('#orderdoc').on('click', function () {
        $(document).on("click","#orderdoc",function (e){
            e.preventDefault();
            if($('#checkstatuscurrent').val() == 'customer_hold'){ 
             swal({
                    text: "Request can not be updated, Please roll back to previous status first.",
                    icon: "warning",
                });
                return false;
            }
            $("#orderdocument").modal('show');
            return false;
            //$('#orderstatusval').val(status);
            //$('#orderidval').val(order_id);
        });
    
        $('.statusvalchk').hide();
        $('.chkstatusval').on('click', function () {
            if($('#checkstatuscurrent').val() == 'customer_hold'){
                //return false;
                $(this).prev().prev().find("select").show();
                $(this).hide();
            }
            else{
                $(this).next().find("select").show();
                $(this).hide();
            }
        });
        
        $('.statuspermit_new').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });
        
        //$('.chkengineerincharge').on('click', function () {
        $(document).on('click', '.chkengineerincharge', function (e) {
            if($('#checkstatuscurrent').val() == 'customer_hold'){
                return false;
            }

            $(this).next().find("select").show();
            $('.engineerinchargechk').show();
            $(this).hide();
        });

        $(document).on('click', '.chkengineerincharge_multi', function (e) {
            var multi_id = $(this).attr('dataid');
            $('.engineerinchargechk'+multi_id).show();
            $(this).hide();
        });


        //change status
        $('.order_status').on('change', function () {
            
            var admin = $(this).attr('admin');
            var status = $(this).val();
            var order_id = $('#order_id_val').val();
            var user_main_role_id = '<?php echo $user_main_role_id; ?>'
            var checkpermission = '<?php echo $checkpermission; ?>'
            var order_status_change_permisons = '<?php echo $order_status_change_permisons; ?>'

            // if(status == 'customer_hold') {
            //     var order_id = $(this).attr('data-id');
            // }
            // else {
            //     var order_id = $(this).parents().next().val();
            // }
            //alert(order_id);
            if(status == 'transport_shipping'){
               
                var ifenable = '<?php echo $multi_site_eng; ?>';
                if(ifenable == 0){

                    var site_engg_default = $('.engineerinchargechk').val()
                    if(site_engg_default == '' || site_engg_default == '0'){
                        swal({
                            text: 'Please select site enginner',
                            icon: "error",
                            dangerMode: false
                        })
                        $('.statusorderlabel').show();
                        $('.order_status').hide();

                        return false;
                    }

                    var current_sites_id = $('#status_currentsite_id').val();
                    if($('#multisite_engineer'+current_sites_id).length){
                        var site_engg = $('#multisite_engineer'+current_sites_id).val()
                        if(site_engg == '' || site_engg == '0'){
                            swal({
                                text: 'Please select current site enginner',
                                icon: "error",
                                dangerMode: false
                            })
                            $('.statusorderlabel').show();
                            $('.order_status').hide();

                            return false;
                        }
                    }
                }
            }
            $noti = "";
            $title = "";
            if(admin == "yes"){
                $noti = "There may be empty recipes in this order. Please review and make it correct to move forward.";
                $title = "Are you sure to change the status?";
            }else{
                $noti = "Are you sure to change the status?";
            }
            var status = $(this).val();
            var site_id = 0;
            if($("#site-id").length > 0 ){
                site_id = $("#site-id").val();
            }
            var current_site_id = 0;
            if($("#current-site-id").length > 0 ){
                current_site_id = $("#current-site-id").val();
            }
            var current_site_name = "";
            if($("#current-site-name").length > 0 ){
                current_site_name = $("#current-site-name").val();
            }
            
            var transport_level = 0;
            if($("#transport-level").length > 0 ){
                transport_level = $("#transport-level").val();
            }
            var transport_to_site_level = 0;
            if($("#transport-to-site-level").length > 0 ){
                transport_to_site_level = $("#transport-to-site-level").val();
            }
            
            var last_transport_site = 0;
            if($("#last_transport_site").length > 0 ){
                last_transport_site = $("#last_transport_site").val();
            }
            

            var total_transport_level = 0;
            total_transport_level = $("#total_transport_level").val();
            
            $('.api-loading').show();
             
            if(status=="transport_shipping"){
                $noti = "Are you sure to Transport/Shipping "+current_site_name+"?";
            }
            if(order_status_change_permisons == 1 && user_main_role_id == 5 && checkpermission == 1){
            swal({
                title: $title,
                text: $noti ,
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                $('.api-loading').hide();
                if (willChange) {
                    var orderForEmail = $('#orderForEmail').val();
                    var project_type = $('#project_code_required').val();
                   
                    if(project_type==1 && status=='pending_wafer_service_approval'){
                        
                        var checkSSOStatus = checkSsoOnStatusChange('userPrincipalName', orderForEmail);
                    }else if(project_type==0 && status=='pending_manager_approval'){
                       
                        var checkSSOStatus = checkSsoOnStatusChange('userPrincipalName', orderForEmail);
                    }else{
                        $('#sso_request_completed').val(1);
                    }
                    
                    var myVar =  setInterval(function(){
                                var sso_request_completed = $('#sso_request_completed').val();
                                if(sso_request_completed==1){
                                    clearInterval(myVar); 

                                    swal({                
                                        text: "There may be empty/suggested recipes in this order.Do you want to continue?" ,
                                        icon: "info",
                                        buttons: true,
                                    }).then(function(willChange){
                                        $('.api-loading').hide();
                                        if (willChange) {


                                            
                                    $.ajax({
                                        method: "POST",
                                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                                        data: {status: status,current_site_id: current_site_id,transport_level:transport_level,site_id:site_id,transport_to_site_level:transport_to_site_level,last_transport_site:last_transport_site,total_transport_level:total_transport_level},
                                        dataType: 'json',
                                        success: function (data) {                                            
                                                    $('.api-loading').hide();
                                                    if(data.status == 'success'){
                                                        swal({
                                                            text: data.msg,
                                                            icon: "success",
                                                            dangerMode: false,
                                                        }).then(function(value){
                                                            window.location.href = window.location.href.split('?')[0];
                                                            //location.reload();
                                                        });
                                                    }else{
                                                        swal({
                                                            text: data.msg,
                                                            icon: "warning",
                                                            dangerMode: false,
                                                        }).then(function(value){
                                                            window.location.href = window.location.href.split('?')[0];
                                                            //location.reload();
                                                        });
                                                    }
                                                    
                                        }
                                    });
                                }
                                });

                                }                             
                            }, 1000);
                    
                }else{
                    $('.api-loading').hide();
                    $('.order_status').val(checkstatuscurrent)
                } 
            });
        }else{

            swal({
                title: $title,
                text: $noti ,
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    var orderForEmail = $('#orderForEmail').val();
                    var project_type = $('#project_code_required').val();
                   
                    if(project_type==1 && status=='pending_wafer_service_approval'){
                       
                        var checkSSOStatus = checkSsoOnStatusChange('userPrincipalName', orderForEmail);
                    }else if(project_type==0 && status=='pending_manager_approval'){
                      
                        var checkSSOStatus = checkSsoOnStatusChange('userPrincipalName', orderForEmail);
                    }else{
                        $('#sso_request_completed').val(1);
                    }
                    
                    var myVar =  setInterval(function(){
                                var sso_request_completed = $('#sso_request_completed').val();
                                if(sso_request_completed==1){
                                    clearInterval(myVar); 
                                    $.ajax({
                                        method: "POST",
                                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                                        data: {status: status,current_site_id: current_site_id,transport_level:transport_level,site_id:site_id,transport_to_site_level:transport_to_site_level,last_transport_site:last_transport_site,total_transport_level:total_transport_level},
                                        dataType: 'json',
                                        success: function (data) {                                            
                                                    $('.api-loading').hide();
                                                    if(data.status == 'success'){
                                                        swal({
                                                            text: data.msg,
                                                            icon: "success",
                                                            dangerMode: false,
                                                        }).then(function(value){
                                                            window.location.href = window.location.href.split('?')[0];
                                                            //location.reload();
                                                        });
                                                    }else{
                                                        swal({
                                                            text: data.msg,
                                                            icon: "warning",
                                                            dangerMode: false,
                                                        }).then(function(value){
                                                            window.location.href = window.location.href.split('?')[0];
                                                            //location.reload();
                                                        });
                                                    }
                                                    
                                        }
                                    });
                               

                                }                             
                            }, 1000);
                    
                }else{
                    $('.api-loading').hide();
                    $('.order_status').val(checkstatuscurrent)
                } 
            });  
        }
        });
        $(document).on('change','.engineerinchargechk', function () {
            var order_id = $("#processingorder_id").val();
            var engineer_in_charge = $(this).val();
            var orderclass = "<?php echo $orderclass; ?>";
            
            swal({
                text: "Are you sure to change the engineer in charge?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/changengineerincharge/" + order_id,
                        data: {engineer_in_charge: engineer_in_charge,orderclass: orderclass},
                        dataType: 'json',
                        success: function (result) {
                            // swal({
                            //     text: "Engineer In Charge changed successfully!",
                            //     icon: "success",
                            //     dangerMode: false,
                            // }).then(function(value){
                            //     window.location.href = window.location.href.split('?')[0];
                            //     //location.reload('rrrr');
                            // });
                            if(result.status == "success"){
                                swal({
                                    text: "Engineer In Charge changed successfully!",
                                    icon: "success",
                                    dangerMode: false,
                                }).then(function(value){
                                    $('.engineer_class').html(result.html);
                                });
                            }
                            else{
                                swal({
                                text: "Something went wrong. Please try again later.",
                                icon: "warning",
                            }).then(function(value){
                                    $('.engineer_class').html(result.html);
                                });
                            }
                        }
                    });
                }
            });
        });
    
        $(document).on("click",".extraparamss",function(){
            if($('#checkstatuscurrent').val() == 'customer_hold'){
                swal({
                    text: "Request can not be updated, Please roll back to previous status first.",
                    icon: "warning",
                });
                return false;
            }
            if($('#checkstatuscurrentpcs').val() == 'chkstatusapproverpcs'){
                swal({
                    text: "Request can not be updated, under processing in PCS",
                    icon: "warning",
                });
                return false;
            }
            var  lotid = $("#enterlotid").val();  
            var statuschange = 1;
            var  processing_status = $("#processing_status").val();  
            var  lotids = $("#existlotids").val();  
            var order_id = "<?php echo $order['id'];?>"; 
            if(lotid == ''){
                swal({
                    text: "Please Enter a Lot ID.",
                    icon: "warning",
                });
                //alert("Please Enter a Lot Id");
                return false;
            }            
            /* // comment for test 
            $.ajax({
               method: "POST",
               url: base_url + "admin/orders/enterLotId/" + order_id,
               data: {lotid: lotid,status:processing_status},
               dataType: 'json',
               async: false,
               success: function (data) {
                   if(data.status == 'success'){
                      swal({
                         text: data.msg,
                          icon: "success",
                          dangerMode: false,
                      }).then(function(value){
                          window.location.href = window.location.href.split('?')[0];
                          //location.reload();
                      });
                  }else{
                      swal({
                          text: data.msg,
                          icon: "warning",
                          dangerMode: false,
                      }).then(function(value){
                          window.location.href = window.location.href.split('?')[0];
                          //location.reload();
                      });
                  }
              }
            }); */ // comment for test end
            
            // comment for live 
            if(processing_status != "processing"){                
                    swal({
                        text: 'Do you want to move to "Processing" ?',
                        icon: "info",
                        buttons: true,
                        buttons: ["NO", "OK"],
                    }).then(function(willChange){                
                        if(willChange){
                            $.ajax({
                                method: "POST",
                                url: base_url + "admin/orders/enterLotId/" + order_id,
                                data: {lotid: lotid,changestatus: 1},
                                dataType: 'json',
                                async: false,
                                success: function (data) {
                                    if(data.status == 'success'){
                                       swal({
                                           text: data.msg,
                                           icon: "success",
                                           dangerMode: false,
                                       }).then(function(value){
                                           window.location.href = window.location.href.split('?')[0];                                           
                                       });
                                   }else{
                                       swal({
                                           text: data.msg,
                                           icon: "warning",
                                           dangerMode: false,
                                       }).then(function(value){
                                           window.location.href = window.location.href.split('?')[0];
                                       });
                                   }
                                }
                            });
                        }else{
                            $.ajax({
                                method: "POST",
                                url: base_url + "admin/orders/enterLotId/" + order_id,
                                data: {lotid: lotid,changestatus: 0},
                                dataType: 'json',
                                async: false,
                                success: function (data) {
                                    if(data.status == 'success'){
                                       swal({
                                           text: data.msg,
                                           icon: "success",
                                           dangerMode: false,
                                       }).then(function(value){
                                           window.location.href = window.location.href.split('?')[0];
                                           //location.reload();
                                       });
                                   }else{
                                       swal({
                                           text: data.msg,
                                           icon: "warning",
                                           dangerMode: false,
                                       }).then(function(value){
                                           window.location.href = window.location.href.split('?')[0];
                                           //location.reload();
                                       });
                                   }
                                }
                            });
                        }                        
                    });
                
            }else{
                $.ajax({
                    method: "POST",
                    url: base_url + "admin/orders/enterLotId/" + order_id,
                    data: {lotid: lotid,changestatus: 1},
                    dataType: 'json',
                    async: false,
                    success: function (data) {
                        if(data.status == 'success'){
                           swal({
                               text: data.msg,
                               icon: "success",
                               dangerMode: false,
                           }).then(function(value){
                               window.location.href = window.location.href.split('?')[0];
                               //location.reload();
                           });
                       }else{
                           swal({
                               text: data.msg,
                               icon: "warning",
                               dangerMode: false,
                           }).then(function(value){
                               window.location.href = window.location.href.split('?')[0];
                               //location.reload();
                           });
                       }
                    //    if(data == 1){
                    //        swal({
                    //            text: "LotId Assigned successfully!",
                    //            icon: "success",
                    //        })
                    //        .then(function(value){
                    //            location.reload();
                    //        });
                    //        //alert('LotId Assigned successfully!');
                    //    }
                    //    else
                    //    {
                    //        swal({
                    //            text: "LotId did't assigned, Please try again",
                    //            icon: "warning",
                    //        })
                    //        .then(function(value){
                    //            location.reload();
                    //        });
                    //        //alert("LotId did't assigned, Please try again");
                    //    }
                        //location.reload();
                        //$('#changeorderstatus').html(data);
                        //$("#changeorderstatus").modal('show');
                    }
                });
            } // comment for live end
            
            
            });
            
            $('.lotidstatus').on('change',function(){
            var status = $(this).val();
            var statposs = $(this).attr('data-attr');
            var order_id = "<?php echo $order['id'];?>";
            swal({
                text: "Are you sure to change the Lot Id status?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/changelotidstatus/" + order_id,
                        data: {statposs: statposs,status: status},
                        success: function (data) {
                            //alert('Order status changed successfully!!');
                            swal({
                                text: "Lot Id status changed successfully!",
                                icon: "success",
                                dangerMode: false,
                            }).then(function(value){
                                window.location.href = window.location.href.split('?')[0];
                                //location.reload();
                            });

                        }
                    });
                } 
            });
        
        });
        
        $(document).on("click",".removeLotId",function(){
            var removeid = $(this).attr("data-attr");;  
            var order_id = "<?php echo $order['id'];?>";
            swal({
                text: "Are you sure ?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "admin/orders/removeLotId/" + order_id,
                        data: {lotid: removeid},
                        success: function (data) {
                            if(data == 1){
                                //alert('LotId Removed successfully!');
                                swal({
                                    text: "LotId Removed successfully!",
                                    icon: "success",
                                    dangerMode: false,
                                }).then(function(value){
                                    window.location.href = window.location.href.split('?')[0];
                                    //location.reload();
                                });
                            }
                            else
                            { 
                                //alert("LotId did't removed, Please try again");
                                swal({
                                    text: "LotId did't removed, Please try again",
                                    icon: "warning",
                                    dangerMode: false,
                                }).then(function(value){
                                    window.location.href = window.location.href.split('?')[0];
                                    //location.reload();
                                });
                            }
                            //location.reload();
                            //$('#changeorderstatus').html(data);
                            //$("#changeorderstatus").modal('show');
                        }
                    });
                } 
            });
        });
        
        //        $(document).on('click','.send_order',function(){
        //            event.preventDefault();
        //            var orderstatusconfir = $('.orderstatusconfir').text();
        //            if(orderstatusconfir == 1){
        //                //alert(orderstatusconfir);
        //                swal({
        //                    text: "Order status would be restored into the Quotation. Want to proceed ?",
        //                    icon: "info",
        //                    buttons: {
        //                        cancel: true,
        //                        confirm: "No",
        //                        roll: {
        //                          text: "Confirm",
        //                          value: "roll",
        //                        },
        //                    },
        //                }).then(function(willChange){
        //                    if(willChange){
        //                        if(willChange == 'roll'){
        //                            alert(3);
        //                            //$('#create-order-form').submit();
        //                            
        //                        }else{
        //                            alert(2);
        //                            $('#create-order-form').submit();
        //                        }
        //                        return true;
        //                    }
        //                });
        //            }else{
        //                alert(1);f
        //                $('#create-order-form').submit();
        //            } 
        //            return true;
        //        })
        
        $(document).on('click','.uploadcsv',function(){
            var lotnumber = $(this).parent().parent().find('.lotNumber').html();
            var unchecked = [];
            for ($i = 1; $i <= 25; $i++)
            {
                var prop = $(this).parent().parent().parent().find('#slotEnableDisable_'+$i).prop('checked');
                if(prop == false){
                    unchecked.push($i);
                }
            }
            var count = 0;
            var recipelength = $(this).parent().parent().parent().find('input[name="recipe'+lotnumber+'[]"]').length;
            // alert(recipelength);
            // $(this).parent().parent().parent().find('input[name="recipe'+lotnumber+'[]"]').each(function(){
            //     var recipe = $(this).val();
            //     if(recipe == '0' || recipe == "" || recipe == 'undefined'){
            //         var note = $(this).closest('tr').find('input[name="note'+lotnumber+'[]"]').val();
            //         if(note != '0' || note != "" || note != 'undefined'){
            //             count++;
            //         }
            //     }else{
            //         count++;
            //     }
            // });
            // alert(count);
            $("#classified_csv").modal('show');
            $('#lotforcsv').html(lotnumber);
            //alert(recipelength+1);
            $('#existingrecipes').html(recipelength+1);
        
            $('#checkedinputs').text(unchecked);
            
        });
        
        $('#existing_flow').on('change',function(){
            var order_id = $(this).val();
            var siteid = $('#site-id').val();
            var imec_id = $('#imec_id').val();
            var res_imec = imec_id.split(",");


            if (order_id !== "") {

            if (!$('#collapseTwo').hasClass('in')) {
                // Trigger a click on the accordion trigger element to open the accordion
                
                isCodeTriggered = true;

                $('[data-toggle="collapse"][href="#collapseTwo"]').trigger('click');

            }

            }  



            if(order_id){
                swal({
                    text: "Are you sure to change the existing flow of order?",
                    icon: "info",
                    buttons: true,
                })
                .then(function(willChange){
                    if (willChange) {
                        $.ajax({
                            method: "POST",
                            url: base_url + "/admin/orders/existingflow/" + order_id+"/<?=$order->id;?>",
                         //   url: base_url + "/admin/orders/existingflow/" + order_id+"/",
                            data: '',
                            dataType: 'html',
                            success: function (data){
                                if(data){
                                    $('#orderGraphicsContainerDiv').html('');
                                    $('#orderGraphicsContainerDiv').html(data);
                                    $('.orderWaferCost').hide();
                                    $.each(res_imec, function( index, value ) {
                                        if(value !== siteid){
                                            $('.th_imec').hide()
                                            $('.th_not_imec').show()
                                        }
                                    })
                                    updateOrderCost();
                                    sortableTable();
                                    swal({
                                        text: "Order Flow Assigned Successfully!",
                                        icon: "success",
                                    });
                                    //alert('Order Flow Assigned Successfully!');
                                }else{
                                    swal({
                                        text: "Unable To Process Your Request!",
                                        icon: "warning",
                                    });
                                    //alert('Unable To Process Your Request!');
                                } 
                            }
                        });
                    } 
                });
            }            
        });
        
        $('#req_id').on('change',function(){
            var order_id = $(this).val();
            var orderclass = "<?php echo $orderclass; ?>";
            var siteid = $('#site-id').val();
            var imec_id = $('#imec_id').val();
            var res_imec = imec_id.split(",");
            if($('#checkstatuscurrent').val() == 'pending_wafer_service_approval'){
            if(order_id){
                swal({
                    text: "Are you sure to change the existing flow of order?",
                    icon: "info",
                    buttons: true,
                })
                .then(function(willChange){
                    if (willChange) {
                        $('.api-loading').show();
                        $.ajax({
                            method: "POST",
                            url: base_url + "/admin/orders/previousexistingflow/" + order_id+"/<?=$order->id;?>",
                         //   url: base_url + "/admin/orders/existingflow/" + order_id+"/",
                            data: '',
                            async: false,
                            dataType: 'html',
                            success: function (data){
                                if(data){
                                    $('#orderGraphicsContainerDiv').html('');
                                    $('#orderGraphicsContainerDiv').html(data);
                                    $('.orderWaferCost').hide();
                                    $.each(res_imec, function( index, value ) {
                                        if(value !== siteid){
                                            $('.th_imec').hide()
                                            $('.th_not_imec').show()
                                        }
                                    })
                                    updateOrderCost();
                                    sortableTable();

                                    
                                    //alert('Order Flow Assigned Successfully!');
                                }else{
                                    
                                    //alert('Unable To Process Your Request!');
                                } 
                                $.ajax({
                                    type: "post",
                                    url: base_url + "/admin/orders/ajax-get-prev-order-info",
                                    data: { order_id: order_id,orderclass: orderclass },
                                    dataType: 'json',
                                    success: function (data1) {
                                       if (data1) {
                                           $('.api-loading').hide();
                                          // alert('ho');
                                          
                                         //  alert(data1.engghtml);
                                           $('.engineer_class').html(data1.engghtml);
                                           $(".chosen-select-tags").val(data1.tagshtml).trigger("chosen:updated");
                                           swal({
                                                text: "Previous Order Flow Assigned Successfully!",
                                                icon: "success",
                                            });

                                        } else {
                                          swal({
                                                text: "Unable To Process Your Request!",
                                                icon: "warning",
                                            });
                                        }
                                    },
                                    error: function (jqXHR, textStatus, errorThrown) {

                                    }
                                });
                            }

                        });
                    } 
                });
            }
        }
        else {
              swal({
                text: "You can only change on Pending Wafer Service Approval status",
                icon: "info",
                });
                return false;
            }            
        });
        
        $("#wafer-provided-by").on("change", function () {
            if ($(this).val() == 0)
            {
                $(".wafer_type_visibility").hide();
                //$(".coatcheck").show();
                $(".shipping_from").show();
                $(".shipping_to").show();
            } else
            {
                //$(".coatcheck").hide();
                $(".wafer_type_visibility").show();
                $(".shipping_from").hide();
                $(".shipping_to").show();
            }
        });
        
         $(document).on('click','.order_chargable',function(){
            //var checkval = $('.order_chargable:checkbox:checked').length > 0;
            var order_id = $(this).attr('order_id');
            var chargable = $(this).is(':checked');
            if(chargable == true){
                var charged = '1';
                var msg = 'Are you sure you want to make order chargable?';
            }else{
                var charged = '0';
                var msg = 'Are you sure you want to make order non chargable?';
            }
            swal({
                text: msg,
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/orderchargableupdate/" + order_id + "/" + charged,
                        data: '',
                        dataType: 'json',
                        success: function (data){
                           
                            if(data.status == 'success'){
                                swal({
                                    text: data.msg,
                                    icon: "success",
                                });
                                window.location.href = window.location.href.split('?')[0];
                                //location.reload();
                            }else{
                                swal({
                                    text: data.msg,
                                    icon: "warning",
                                });
                                window.location.href = window.location.href.split('?')[0];
                                //location.reload();
                            } 
                        }
                    });
                } 
            });
            return false;
        });
        
        $('.assignlot').on('click', function () {
            $(this).next().show();
            $(this).hide();
        });
        
        $('.assigninglot').on('change', function () {
            var orderlotid = $(this).attr("data-attr");
            var assignid = $(this).val();
            var current = $(this);
            $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/assignlot/" + orderlotid,
                    data: {assignid: assignid},
                    success: function (data) {
                        //alert('Assigned Lotid successfully!!');
                        swal({
                            text: "Assigned Lotid successfully!",
                            icon: "success",
                        });
                        current.parent().prev().show();
                        current.parent().prev().html('<i class="fa fa-check"></i>'+assignid);
                        current.parent().hide();
                    }
                });
        });

    });

    $(document).on("click",".select_image",function(){
       $(".get_image").trigger("click");
    
    });

    $(document).on("click",".docs_submit",function(){ 
        var image = $("#documentfile")[0].files[0];
        if (image != null && typeof image != 'undefined') {
        var size = parseFloat(image.size / 1024).toFixed(2);
        var image_name = image.name;
        var image_type = image.type.split("/");
        var extension = image_name.substr( (image_name.lastIndexOf('.') +1) );
        var extension = extension.toLowerCase();
        //alert(ext);

        if (extension !== "zip" && extension !== "potx" && extension !== "pdf" && extension !== "ppt" && extension !== "pptx" && extension !== "dot" && extension !== "pps" && extension !== "jpg" && extension !== "jpeg" && extension !== "png"  && extension !== "htm"  && extension !== "doc"  && extension !== "html" && extension !== "xls" && extension !== "xlsx" && extension !== "csv" && extension !== "txt"  && extension !== "docx" && extension !== "vnd.ms-excel" ) {
            
            //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG");
            swal({
                text: "Invalid Format. Allowed Format: PDF, JPG, JPEG, PNG, HTM, CSV, DOC, XLS, XLSX, ZIP, POTX, PPT, PPTX, DOT, PPS",
                icon: "warning",
            });
            return false;
        }
        }
    });
    
    $(document).on("click",".delete_document",function(e){ 
        e.preventDefault();
        var order_id = "<?php echo $order['id'];?>";
        var documentId = $(this).attr('data-id');
        swal({
            text: "Are you sure you want to delete document?",
            icon: "info",
            buttons: true,
        })
        .then(function(willChange){
            if (willChange) {
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/deleteOrderDocument/",
                    data: {doc_id: documentId,order_id: order_id},
                    dataType: 'json',
                    success: function (data) {
                       if(data.status == 'success'){
                            swal({
                                text: "Order document deleted successfully!",
                                icon: "success",
                                dangerMode: false,
                            })

                        }else{
                            swal({
                                text: "Something Wrong. Please try again lator",
                                icon: "success",
                                dangerMode: false,
                            })
                        }
                        location.reload();
                    }
                });
            }
            
        });        
    });
    
    $(document).on("click",".track_num_submit",function(e){ 
        e.preventDefault();
        var order_id = "<?php echo $order['id'];?>";
        var doc_id = $("#doc_id").val();
        var tracking_number = $('#tracking-number').val();
        var nn = ".track_number_"+doc_id;
        //alert(nn);
        if($.trim(tracking_number) != ""){
         $.ajax({
            method: "POST",
            url: base_url + "/admin/orders/updateTrackingNumber/",
            data: {doc_id: doc_id,order_id: order_id,tracking_number: tracking_number},
            dataType: 'json',
            success: function (data) {
               if(data.status == 'success'){
                    
                    $("#upload_track_num_modal").modal('hide');
                    $(".track_number_"+doc_id).text(tracking_number);
                    $("#tracking-number").val("");
                    swal({
                        text: "Tracking Number updated successfully!",
                        icon: "success",
                        dangerMode: false,
                    })
                    
                }else{
                    swal({
                        text: "Something Wrong. Please try again lator",
                        icon: "success",
                        dangerMode: false,
                    })
                }                
            }
        });
     }
     else {
          swal({
                text: "Please enter Tracking Number.",
                icon: "warning",
            });
            return false;
     }
    });   
    $(document).on("change",".get_image",function(){
        
        var image = $("#get_image")[0].files[0];
        if (image != null && typeof image != 'undefined') {
            var size = parseFloat(image.size / 1024).toFixed(2);
            var image_name = image.name;
            var image_type = image.type.split("/");
            // alert(image.name);

            if (image_type[1] !== "jpg" && image_type[1] !== "jpeg" && image_type[1] !== "png") {
                
                //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG");
                swal({
                    text: "Invalid Format. Allowed Format: JPG, JPEG, PNG",
                    icon: "warning",
                });
                return false;
            }
            else if(size > 970 ){
                swal({
                    text: "Invalid Image Size. Image size must be less than 1 MB",
                    icon: "warning",
                });
                //alert("Invalid Image Size. Image size must be less than 1 MB");
                return false;
            }
            else {
                $(document).find(".image_name").html(image_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
                $(document).find(".select_image").html("Change");
                
            }
            readURL(this);
        }
    });

    $(document).on("click",".remove_image",function(){
         $(document).find(".image_name").html('');
        $(document).find(".select_image").html("Select file");
        $(document).find("input[type=file]").val('');
    });
    $(document).on("focusout",".note-input-box:input",function(e){       
        $main = $(this);
        $('.boxtext').show(500);
        $(this).siblings('.emptyrecipe').show('');
        $(this).prop("type", "hidden");
        $(this).siblings('.recipe-help-tip').show(500);
        $(this).closest('tr').find('.boxtext').attr('active','');
        $(this).closest('td').find('.showDependentClass').show();
        $(this).closest('td').find('.SuggestNote').show();
        setTimeout(function(){
           $main.closest('tr').find('.boxtext').prop('disabled', false);
        },500)
                
    });    
    
    $(document).on('change','.doc_name',function(){
        var docval = $(this).val();
        if(docval == 'Other'){
            $('.other_doc_name').show();
        }else{
            $('.other_doc_name').hide();
        }
        
        if(docval == 'Commercial Invoice' || docval == 'Invoice'){
            $('.site_section').show();
        }else{
            $('.site_section').hide();
        }
    });
    
    $(document).on("click",".submit_doc",function(){
        var docval = $('.doc_name').val();
        if(docval == 'Commercial Invoice' || docval == 'Invoice'){ 
             var site_to = $('.site_to').val();
             var site_from = $('.site_from').val();
            if(site_from === "" || site_to === ""){
                swal({
                    text: "Please select site.",
                    icon: "warning",
                });
                return false;
            }
        }
        
        var image = $("#documentfile1")[0].files[0];
         if(image != null && typeof image != 'undefined') {
            var size = parseFloat(image.size / 1024).toFixed(2);
            var image_name = image.name;
            var image_type = image.type.split("/");
            var extension = image_name.substr( (image_name.lastIndexOf('.') +1) );
            var extension = extension.toLowerCase();
            //alert(ext);

            if (extension !== "zip" && extension !== "potx" && extension !== "pdf" && extension !== "ppt" && extension !== "pptx" && extension !== "dot" && extension !== "pps" && extension !== "jpg" && extension !== "jpeg" && extension !== "png"  && extension !== "htm"  && extension !== "doc"  && extension !== "html" && extension !== "xls" && extension !== "xlsx" && extension !== "csv" && extension !== "txt"  && extension !== "docx" && extension !== "vnd.ms-excel" ) {

                //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG");
                swal({
                    text: "Invalid Format. Allowed Format: PDF, JPG, JPEG, PNG, HTM, CSV, DOC, XLS, XLSX, ZIP, POTX, PPT, PPTX, DOT, PPS",
                    icon: "warning",
                });
                return false;
            }
        }
    });

    /*$(document).on('change','.site_to',function(){
         //$('.site_from').prop('selectedIndex',0);
        var siteval = $(this).val();
        if(siteval != ''){
              $("#site-id > option").each(function() {
                var site = $(this).val();
            if(siteval === site) {
                $(".site_from option[value='"+siteval+"']").hide();
            }
            else {
                $(".site_from option[value='"+site+"']").show();
            }

        });
            
        }
        else {
             $("#site-id > option").each(function() {
                var site = $(this).val();
               // alert(site);
            $(".site_from option[value='"+site+"']").show();

        });
        }
    });*/
     $(document).on('change','.site_from',function(){
        $('.site_to').prop('selectedIndex',0);
        var siteval = $(this).val();
        if(siteval != ''){
              $("#site-id > option").each(function() {
                var site = $(this).val();
                $(".site_from option[value='"+site+"']").show();
            if(siteval === site) {
                $(".site_to option[value='"+siteval+"']").hide();
            }
            else {
                $(".site_to option[value='"+site+"']").show();
            }

        });
            
        }
        else {
             $("#site-id > option").each(function() {
                var site = $(this).val();
               // alert(site);
            $(".site_to option[value='"+site+"']").show();

        });
        }
    });
    
    jQuery.validator.addMethod("uniqueDocName", function(value, element) {
        var data = "";
        $.ajax({
            url: base_url + "/admin/orders/requestuniquedoc",
            async : false,
            type: "post",
            data: {
                'docname': $(element).val(),
            },
            success: function(response){
                
                data = response;
            }
        });

        if(data == 'Already'){
            return false;
        } else if(data == 'New') {
            return true;
        }

    }, "Document already exist.");
    
    $("#orderdocumentform").validate({
        rules: {
            document_name: {
                required: true,
                uniqueDocName: true,
                normalizer: function(value){
                    return $.trim(value);
                }
            },
        },
        messages: { 
            document_name: {
                required: "Please insert document name.",
                uniqueDocName: "Document already exist."
            },
        }
    });

    // $(document).on('input','#flow_name',function(e){
    //     e.preventDefault();
    //     $('.flow_save_buton').prop('disabled', false)
    //     var flow_name = $('#flow_name').val();
    //     var order_id = $('#orderidval').val();
    //     var order_id = $('#order_id_flow').val(order_id);
    //     if(flow_name == ''){
    //         swal({
    //             text: "Please add Flow name.",
    //             icon: "warning",
    //         });
    //         return false;
    //     }
    //     $.ajax({
    //         method: "POST",
    //         url: base_url + "/admin/orders/checkFlowName/",         
    //         data: {flow_name: flow_name},
    //         dataType: 'json',
    //         success: function(data) {
    //             if(data.status == 'success'){
    //                 $('.flow_save_buton').prop('disabled', false)
    //             }else{
    //                 $('.flow_save_buton').prop('disabled', true)
    //                 swal({
    //                     text: data.status,
    //                     icon: "warning",
    //                 });
    //                 return false;
    //             }
    //         }
    //     })
    // });

    $(document).on('change','#saved_flows',function(e){
        $('#csvupload').val('');
    })
    $(document).on('change','#csvupload',function(e){
        $('#saved_flows').val('');
    })
    $(document).on('click','.flow_save_buton',function(e){
        e.preventDefault();
        $('.flow_save_buton').prop('disabled', false)
        var flow_name = $('#flow_name').val();
        var order_id = $('#orderidval').val();
        $('#order_id_flow').val(order_id);
        if(flow_name == ''){
            swal({
                text: "Please add Flow name.",
                icon: "warning",
            });
            return false;
        }


        $.ajax({
            method: "POST",
            url: base_url + "admin/orders/checkFlowName/",         
            data: {flow_name: flow_name, order_id: order_id},
            dataType: 'json',
            success: function(data) {
                if(data.status == 'success'){

                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/downloadcsvFlow/",         
                        data: {flow_name: flow_name, order_id: order_id},
                        dataType: 'json',
                        success: function(data) {
                            if(data.status == 'success'){
                                swal({
                                    text: 'Upload Flow saved sucessfully',
                                    icon: "success",
                                });
                                var opt =  '<option value="'+data.uploadFlowId+'">'+flow_name+'</option>';
                                $('#saved_flows').append(opt)
                                $('#saveflow').modal('hide');
                                var fullurl =  base_url+'admin/orders/download?document='+data.file_name+'&filename_exact_download='+data.flow_name+'.csv';
                                window.open(fullurl, '_blank');

                            }else{
                                swal({
                                    text: 'Something Went Wrong',
                                    icon: "warning",
                                });
                                return false;
                            }
                        }
                    })

                }else{
                    swal({
                        text: data.status,
                        icon: "warning",
                    });
                    return false;
                }
            }
        })


    });
    
    
    $(document).on('change','.note-input-box:input',function(){
        
        $data = $(this).val();       
        $(this).closest('tr').find('.recipe-input-box').val('');
        $(this).closest('td').find('.showDependentClass').text('');
        $(this).closest('td').find('.showDependentClass').show();
        $(this).prop("type", "hidden");
        $(this).siblings('.emptyrecipe').remove('');
        $(this).siblings('.recipe-help-tip').remove('');
        $text = $(this).closest('tr').find('.SuggestNote').text();
        $(this).closest('tr').find('.SuggestNote').show();
        //$(this).closest('tr').find('td:eq(1)').html($data);
        $(this).closest('tr').find('.SuggestNote').text($data);
        $(this).closest('tr').find('.tool-cost').val(00);
        $(this).closest('tr').find('.tool_hex_id').html('');
        $(this).closest('tr').find('#tool-cost-total').html('');
        $(this).closest('tr').find('.logicalRecipe').html('');
        createTables($(this));
    })
    
    $(document).on('click','#po-recive',function(){

        if($('#checkstatuscurrent').val() == 'customer_hold'){
            swal({
                text: "Request can not be updated, Please roll back to previous status first.",
                icon: "warning",
            });
            return false;
        }
        var checkval = $('#po-recive:checkbox:checked').length > 0;
        if(checkval){
            checkval = '1';
        }else{
            checkval = '0';
        }
        $order_id  = $(this).attr('order_id');
        if(!$order_id){
            return false;
        }else{
            swal({
                text: "Are you sure to change Order status into PO Received?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({ 
                        method: "POST",
                        url: base_url + "/admin/orders/changependingpo/"+ $order_id,         
                        data: {checkval: checkval},
                        dataType: 'json',
                        success: function(data) {
                            if(data.status == 'success'){
                                swal({
                                    text: data.msg,
                                    icon: "success",
                                    dangerMode: false,
                                }).then(function(value){
                                    window.location.href = window.location.href.split('?')[0];
                                    //location.reload();
                                });
                            }else{
                                swal({
                                    text: data.msg,
                                    icon: "warning",
                                    dangerMode: false,
                                }).then(function(value){
                                    window.location.href = window.location.href.split('?')[0];
                                    //location.reload();
                                });
                            }
                        //    swal({
                        //        text: "Po Recieved Updated Successfully!",
                        //        icon: "success",
                        //        dangerMode: false,
                        //    }).then(function(value){
                        //        location.reload();
                        //    });
                        }
                    });
                } 
            });
            return false;
        }
    });
    $(document).on('click', '.suggestedRecipe', function(e) { 
        if($('#checkstatuscurrent').val() == 'customer_hold'){
            swal({
                text: "Suggested Recipe  cannot be added, when status is customer hold",
                icon: "warning",
            });
            return false;
        }        
        e.preventDefault();
        var row = $(this).parents('tr').index();
        //console.log(row);
        //alert('Row: ' + row);
        var obj = $(this);
        var css_class = (obj.attr('class'));
        if(css_class.includes('child_table_action')){
            return false;
        }
        //$(document).on('click','.suggestedRecipe',function(){
        $order_id  = $(this).attr('order_id');
        $recipe_id  = $(this).attr('recipe_id');
        $method  = $(this).attr('method');
        //alert($method);
        if(!$order_id && !$recipe_id && !$method){
            return false;
        }else{
            $("#suggestRecipeModal").modal('show');
            $('#loading').hide();
            $.ajax({                    
                url: base_url + "/admin/recipes/"+ $method +"/"+ $recipe_id +"/"+ $order_id+"/"+row,         
                data:'',
                //dataType:'text',
                beforeSend: function () {
                    $('#suggestRecipeHtml').empty();
                    createTables(obj);
                }, 
                success: function(data) {
                    $('#suggestRecipeHtml').html(data);
                     $('.chosen-select').chosen({width: "100%",search_contains:true});
                     createTables(obj);
                }
            });
        }
    })


    $(document).on("click",".boxtext",function(){
        
        $main = $(this);
        $(this).hide(500);
        //$(this).prop('disabled', true);
        $data = $(this).closest('td').next('td').find('.note-input-box').val();       
        $(this).closest('td').next('td').find('.recipe-help-tip').hide(500);
        if($data == 0){
            $data = '';
        }
        $main.closest('tr').find('.emptyrecipe').hide();
        var active = $(this).attr('active');
        $(".common_parameter_process").val("");
        $recipe = $(this).find(".recipe-input-box:input").val();
        $lot =  $(this).closest('.lotTableContainer').find('.lotNumber').text();
        $row = $(this).parents('tr').index() + 1;
        
        $("#userNote").val('');
        //console.log($(this).parents('tr').index());
        if(active){
            $(this).attr('active','');
            //$(this).closest('.addRecipes').find('.desc').remove();
            $(this).closest('td').next('td').find('.note-input-box').prop("type", "hidden");
            //$(this).closest('.addRecipes').find('.recipe-input-box').val('');
            //$(this).closest('.addRecipes').find('.note-input-box').val('');
            //$(this).closest('.addRecipes').find('.showDependentClass').val('');           
        }else{  
            //console.log('hey');
            //$(this).closest('.addRecipes').find('.recipe-input-box').val('');
            //$(this).closest('.addRecipes').find('.note-input-box').val('');
            
            setTimeout(function(){ 
                $main.closest('td').next('td').find('.showDependentClass').hide();
                $main.attr('active','active');
                $("#password").prop("type", "text");
                $main.closest('td').next('td').find('.note-input-box').prop("type", "text");
                $main.closest('td').next('td').find('.note-input-box').val($data);
                $main.closest('td').next('td').find('.SuggestNote').hide();
                $main.closest('td').next('td').find('.note-input-box').focus();
            },500);
            
            
            //$(this).closest('td').append('<input type="text" class="form-control desc" name="wafer" size="1"/>');
        }       
    });
    $(document).ready(function () {
        
        //$('.summernote').summernote();
        $('.summernote').summernote({
            dialogsInBody: true,
            placeholder: 'Enter message text',
            height: 150,
            callbacks: {
                onImageUpload: function(files, editor, welEditable) {
                
                    sendFile(files[0], editor, welEditable);
                }
            },
            toolbar: [
                ["style", ["style"]],
                ["font", ["bold", "underline", "clear"]],
                ["fontname", ["fontname"]],
                ["color", ["color"]],
                ["para", ["ul", "ol", "paragraph"]],
                ["table", ["table"]],
                ["insert", ["link", "picture"]],
                //["insert", ["link", "picture", "video"]],
                //["view", ["fullscreen", "codeview", "help"]]
                ["view", ["codeview", "help"]]
              ]
        });
        
        function sendFile(file, editor, welEditable) {            
            data = new FormData();
            data.append("file", file);
            $.ajax({
                data: data,
                type: "POST",
                url: base_url + "/admin/orders/decodeImage/",
                cache: false,
                contentType: false,
                processData: false,
                success: function(url) {
                    var image = $('<img>').attr('src', url);
                    //console.log(image[0]);
                    $('.summernote').summernote("insertNode", image[0]);
                    //editor.insertImage(welEditable, url);
                }
            });
        }
        
        var url = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
        url = window.location.href.split('?')[0];
        var parts = url.split("/");
        var last_part = parts[parts.length-1];
        //alert(last_part);
        //alert(url);
        // var vars = [], hash;
        // for(var i = 0; i < url.length; i++)
        // {
            
        //     hash = url[i].split('=');
        //     hash[1] = unescape(hash[1]);           
        //     vars.push(hash[0]);             
        //     vars[hash[0]] = hash[1];
        // }
        // console.log(vars);
        // var page = window.location.hash;
        // //alert(page);
        // if(url){
        //     //page = '#chatarea';
        // }
        
        if(last_part == 'chatarea'){            
            setTimeout(function(){
                $('html, body').animate({
                    scrollTop: $('#chatarea').offset().top
                }, 2000);
           }, 2000);            
        }
        
        $('#groupadd').on('click', function () {
            $('#addgroup').modal('show');
            $('#groupform').bind('submit', function (e) {
                
                var group_name = $('#addgroup_name').val();
                //alert(group_name);return false;
                if(group_name == ''){
                    $(".ermsggp_cls").css("display", "inline-block");
                    $('.ermsggp_cls').addClass('text-danger');
                    $(".ermsggp_cls").css("color", "#cc5965");
                    $(".ermsggp_cls").css("float", "left");
                    $(".ermsggp_cls").css("font-size", "11px");
                    $(".ermsggp_cls").css("margin", "0 0 0 0");
                    $('.ermsggp_cls').html('Please add group name');
                    return false;
                }else{
                    $(".ermsggp_cls").css("display", "none");
                    $('.ermsggp_cls').html('');
                }
                //alert(group_name);return false;
        
                var numItems = $('#memberid_chosen .chosen-choices .search-choice').length;
                  //alert(numItems);return false;  
                if(numItems == '0'){//alert('uu');return false;
                    $(".ermsg_cls").css("display", "inline-block");
                    $('.ermsg_cls').addClass('text-danger');
                    $(".ermsg_cls").css("color", "#cc5965");
                    $(".ermsg_cls").css("float", "left");
                    $(".ermsg_cls").css("font-size", "11px");
                    $(".ermsg_cls").css("margin", "0 0 0 0");
                    $('.ermsg_cls').html('Please Select Members.');

                    return false;
                    }else{
                        $(".ermsg_cls").css("display", "none");
                        $('.ermsg_cls').html('');
                    }
                var button = $('.addchk');

                // Disable the submit button while evaluating if the form should be submitted
                button.prop('disabled', true);

                var valid = true;

                // Do stuff (validations, etc) here and set
                // "valid" to false if the validation fails

                if (!valid) {
                    // Prevent form from submitting if validation failed
                    e.preventDefault();

                    // Reactivate the button if the form was not submitted
                    button.prop('disabled', false);
                }
            });

            return false;
        });
        
    });
    $(document).on('click', '.chatlist', listing);
    function listing() {
        //alert('search');
        $('.chatstatus').removeClass('active');
        $(this).parents().parents().addClass('active');
        var group_id = $(this).attr("data-attr");
        var group_name = $(this).attr("data-name");
        var order_id = <?php echo $order['id']; ?>;
       
        $("#group_id").val(group_id);
        var mid = "";
        var mid = $("#message_id_chat").val();
        if (group_id != "") {
            $.ajax({
                type: "POST",
                data: {id: group_id, order_id: order_id, mid: mid, repeat: 'norepeat'},
                url: base_url + 'admin/orders/messagelisting/' + group_id,
                success: function (data) {
                    $("#list").html(data);
                    $(".currentusername").html('<i class="fa fa-comment-o" aria-hidden="true"></i>' + group_name);
                    $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
                }
            });
            getgroupmembers(group_id);
            $('#groupedit').show();
            $('#groupedit').attr('data-target-id',group_id);
           
        }
    }
    
    $(document).ready(function () {
        $('div.note-editable').empty();
        var stop = true;
        $(document).on('click', '#send', sendmessage);
        function sendmessage() {
            
            var message = $('div.note-editable').html();
            //var message = $('div.note-editable').text();
            if (message != ""){
                $('#send').prop('disabled', true);
            }
            var sender_id = $('#sender_id').val();
            var group_id = $('#group_id').val();
            var order_id = $('#msgorderidval').val();
            var text = $('div.note-editable').text();
            var stack_holders = 1; // 1 for sent mail to stackholder else 0
            if (message != "") {
                $.ajax({
                    type: "POST",
                    data: {message: message, sender_id: sender_id, group_id: group_id, order_id: order_id},
                    url: base_url + 'admin/orders/send/'+ stack_holders,
                    beforeSend: function () {
                        stop = false;                            
                    },
                    success: function (data) {
                        //alert('message send!!');
                        
                        var dataresult = $.parseJSON(data);
                        $("#message_id_chat").val(dataresult.mid);
                        $('.note-editable').empty();
                        $(".chatuserdiv").append(dataresult.result);
                        $(".nomsg").empty();
                        $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
                    },
                    complete: function() {
                        stop = true;
                        $('#send').prop('disabled', false);
                    }
                });
            }
        }
    
        var reloadXML = setInterval(function () {
            var group_id = $('div.chatstatus.active').find("a").attr("data-attr");
            var group_name = '';

            if ($.type(group_id) == 'undefined') {
                group_name = 'sasa';
            } else {
                group_name = $('div.chatstatus.active').find("a").attr("data-name");

                repeatajax(group_id, group_name);
            }
        }, 30000);

        // function setCookie(key, value) {
        //     var expires = new Date();
        //     expires.setTime(expires.getTime() + (1 * 1 * 60 * 60 * 1000));
        //     document.cookie = key + '=' + value + ';expires=' + expires.toUTCString();
        // }

        // function getCookie(key) {
        //     var keyValue = document.cookie.match('(^|;) ?' + key + '=([^;]*)(;|$)');
        //     return keyValue ? keyValue[2] : null;
        // }

        function repeatajax(group_id, group_name) {
            // console.log(stop);
            if(stop == false){
                return false;
            }
            var mid = '';
            $("#group_id").val(group_id);
            var mid = $("#message_id_chat").val();
            var order_id = <?php echo $order['id']; ?>;

            //alert(mid);
            //alert(user_id);
            if (group_id != "" && group_id != 0) {
                $("#message_id_chat").remove();
                $.ajax({
                    type: "POST",
                    data: {id: group_id, order_id: order_id, mid: mid, repeat: 'repeat'},
                    url: base_url + 'admin/orders/messagelisting1/' + group_id,
                    success: function (data) {
                        //alert(data);
                        $(".chatuserdiv").append(data);
                        $(".currentusername").html('<i class="fa fa-comment-o" aria-hidden="true"></i>' + group_name);
                        $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
                    }
                });
                getgroupmembers(group_id);
            }
        }


        function getgroupmembers(group_id) {
            $.ajax({
                type: "POST",
                data: {id: group_id},
                url: base_url + 'admin/orders/groupmembers/' + group_id,
                success: function (data) {
                    //alert(member);
                    $('.update_member_div').html(data);
                    //$('#groupedit').show();
                }
            });
            return false;
        }
    
    });
    
    $(document).on('keyup', '#searchuser', searchgroup);
    function searchgroup(){
        //alert('uu');
        var value = $(this).val();
        var order_id = $('#msgorderidval').val();

        $.ajax({
            type: "POST",
            data: {searchtext: value, order_id: order_id},
            url: base_url + 'admin/orders/searchGroup/',
            success: function (data) {
                //alert(data);
                $(".searchdata").html(data);
            }
        });

    }
    
    $('#groupedit').on("click",function (e) {
        var id = $(this).attr('data-target-id');
        $.ajax({
            type: "POST",
            data: {id: id},
            url: base_url + 'admin/orders/edit-group/'+id,
            success: function (data) {
                //alert(data);
                $("#edit_group").html(data);
                $('#edit_group').modal('show');
            }
        });
    });
    $(document).ready(function() {
        // $('#user_session_id').trigger('change');
        $(window).keydown(function(event){
            if(event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
        var cost = $("#tia_markup").val();
        if(cost !== undefined ) {
            $("#tia_markup_cost").val(cost);
        }
    });
    $(document).on('change','#user_session_id',function(){
        return false;
        // alert(userid);
        if ($(this).val() != ""){
            var dInput = $(this).val();
            var selected = $("#site-id").val();
            var japan_id = $('#japan_id').val();
            var res = japan_id.split(",");
        //   if(userid != dInput)
        // alert(dInput);
            $.ajax({
                type: "post",
                url: base_url + "/admin/orders/ajaxGetUserOrg",
                data: 'id=' + dInput,
                dataType: 'json',
                success: function (data) {
                    if(data.response.user_email){
                        $('#orderForEmail').val(data.response.user_email);
                    } 
                    if (data.response.approver_manager)  
                    {
                        $('#approver-manager').val(data.response.approver_manager);
                    } 
                    else
                    {
                        $('#approver-manager').val(""); 
                    }
                    if (data.response.project_code == "0") // project code required
                    {
                        // alert(data);
                        $('.billback_check').removeAttr('checked');
                        $(".billback_div").show(); 
                        $('.project_number_id').show();
                        $('#project_code_required').val(data.response.project_code);
                        $('#project-number').attr('required', 'required');
                        $(".dept_code").show(); 
                        //$('#dept-code').attr('required', 'required');
                    }
                    if (data.response.project_code == "1") // project code not required
                    {
                    // $('.billback_check').removeAttr('checked');
                        $(".billback_div").hide(); 
                        $('.project_number_id').hide();
                        $('#project_code_required').val(data.response.project_code);
                        $('#project-number').removeAttr('required');
                        if(jQuery.inArray(selected, res) == -1){
                            $(".dept_code").hide();
                            $('#dept-code').removeAttr('required');
                            }
                    }
                }
            }); 
        }
    })
    $("#search-organization").on("change", function () {
        if ($(this).val() == 0){
            $("#searchDepartment").hide();
            $("#searchStatus").hide();     
        } else {
            var organizationid = $(this).val();
            $.ajax({
                method: "POST",
                url: base_url + "/admin/orders/getDepartmentByOrg/" + organizationid,
                data: {status: status},
                dataType: 'json',
                success: function (data) {
                    if(data.status == 'success'){
                        $("#searchDepartment").show();
                        $("#depstatus").val(0);
                        $("#searchStatus").show();                            
                        $('#search-department').html(data.data);
                    }else{
                        $("#searchDepartment").show();
                        $("#depstatus").val(0);
                        $("#searchStatus").show();
                        $('#search-department').html(data.data);
                        //$("#searchDepartment").hide();
                    }
                }
            });
            
        }
    });
    $("#search-department").on("change", function () {
        var dval = $(this).val();
        $("#request_dept").val(dval);
    });
    /*$(".process_qual_check").on("change", function () {
        var status = $('.order_status').val();
            // order seq work commented for live
        if(!(status == "draft_order" || status == "pending_wafer_service_approval")) {
            swal({
            text: "Please move the status to Draft Order or Pending Wafer Service Approval",
            icon: "warning",
        });
        return false;
        }
    });*/

    $(".process_qual_check").on("change", function () {

        var transport_level =  $('#existing_transport_level').val();
        if(transport_level !== '0'){
            swal({
                text: "Unable to change status. Request currently processed on another site.",
                icon: "warning",
            });
            return false;
        }

        if ($(this).is(':checked')) {
            var checked = 1;
        }else{
            var checked = 0;
        }

        var order_id = <?php echo $order['id']; ?>;
        if(checked == 1){
            swal({
                text: "Are you sure you want to move request to process qualification.",
                icon: "info",
                buttons: true,
            }).then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/process_qual_check_status/",
                        data: {'order_id':order_id, 'is_checked':checked},
                        success: function (data) {
                            swal({
                                text: "Request move to process qualification sucessfully.",
                                icon: "success",
                            });
                            location.reload();
                        }
                    });
                }else{
                    $(".process_qual_check").prop('checked', false);
                }
            });
        }
        
    

    });

    $(document).on('mouseover', 'td.addDoc', function (event) {
        if (event.target == event.currentTarget) {
            $(".drag-iconn").remove();
            //event.preventDefault();
            //$(this).prepend("<i class='fa-bars drag-iconn'></i>");
            $(this).find('.drag-icon').append("<i class='fa fa-bars drag-iconn'></i>");
        }
    });

    $(document).on('mouseleave', 'td.addDoc', function () {
        $(".drag-iconn").remove();
    });
    $(document).on('click', '.doc_open', function (e) { 
        e.preventDefault();
        var docName = $(this).text();
        alert(docName);
        $.ajax({ 
                method: "POST",
                data: {docName: docName},
                url: base_url + "/admin/orders/openDocInBrowser",         
                success: function(data) {
                    
                }
            });
    });
    $(document).on('click', '.doc_email', function (e) {
        e.preventDefault();
        var name = $(this).attr('data-name');
        var doc = $(this).attr('data-doc');
        $("#document_name_val").val(name);
        $("#uploaded_doc").val(doc);
        var order_id = <?php echo $order['id']; ?>;
        $.ajax({
            method: "POST",
            url: base_url + "/admin/orders/getEnggData/" + order_id,
            dataType: 'json',
            success: function (data) {
                if(data.status == 'success'){
                    $("#email_doc").modal('show');
                // $("#engg_mail").val(data.email);

                }else{
                    $("#email_doc").modal('show');
                }
            }
        });    
        // $('#email_doc').show();
        // alert("hi");
    });

    $(document).on('click', '#send_email', function () {
        var count = 0;
        var name = $('#engg_email').val();
        var data = $(".stakeholdersAdded").val();
            
            if(data === undefined){
                swal({
                    text: "Please add email address.",
                    icon: "warning",
                });
                return false;
        }
        //alert(name);
        $('.stakeholdersAdded').each(function () {
            if($.trim($(this).val()) === name) {
                count++;
            }

        });
        if(count === 0){
        swal({
            text: "Please add engineer in charge Email",
            icon: "warning",
        }); 
        return false;
        }


    });

    //Order Note
    $(document).on("click",".submit_order_note",function(e){
        e.preventDefault();
        var order_note_text = $(".order_note").val();
        var order_id = $("#orderidval").val();
        if($.trim(order_note_text) != ""){
             $.ajax({
                  type: "POST",
                  data: {order_note_text: order_note_text},
                  dataType: 'json',
                  url: base_url + 'admin/orders/orderNote/' +order_id,
                  success: function (data) {
                      if(data.status == "success"){
                            swal({
                                text: "Order note added successfully.",
                                icon: "success",
                                dangerMode: false,
                            }).then(function(value){
                              $('.order-note-div').html(data.html);
                            });
                            $("#orderNoteModal").modal('hide');
                            $(".order_note").val('');
                        }
                        else{
                            swal({
                                text: "Something went wrong. Please try again later.",
                                icon: "warning",
                            });
                            $("#orderNoteModal").modal('hide');
                            $(".order_note").val('');
                        }
                    }
             });
         }
          else {
          swal({
                text: "Please enter order note.",
                icon: "warning",
            });
            return false;
        }
    });
    $(document).on("click","#update_cost_btn",function(e){
        e.preventDefault();
        var cost= $("#tia_cost").val();
        $("#tia_markup_cost").val(cost);
        $("#tia_markup").val(cost);
        $(".site4markupcost").text(cost);
        $("#tia_cost").val("");
        var waferprovidedby = $('#wafer-provided-by').val();
        if(waferprovidedby == 4){
            var alltotalCost = parseFloat($('.site4markupcost').text()) + parseInt($('.site4process').text())+parseInt($('.waferCostVal').val());
        }
        else {
            var alltotalCost = parseFloat($('.site4markupcost').text()) + parseInt($('.site4process').text());
        }
        
        $('#site4overallCost').text(alltotalCost);
        $('.overallCost').show();
        $("#updateTiaCostModal").modal('hide');
    });
    
    //Update order note 
    $(document).on("click",".update_order_note",function(e){
        e.preventDefault();
        var order_note_text = $(".note").val();
        var order_id = $("#orderidval").val();

        var order_note_id = $("#ordernoteidval").val();
        if($.trim(order_note_text) != ""){
             $.ajax({
                  type: "POST",
                  data: {order_note_text: order_note_text,order_note_id:order_note_id},
                  dataType: 'json',
                  url: base_url + 'admin/orders/orderNoteUpdate/' + order_id,

                  success: function (data) {
                      if(data.status == "success"){
                            swal({
                                text: "Order note updated successfully.",
                                icon: "success",
                                dangerMode: false,
                            }).then(function(value){

                                $('#data-'+order_note_id).html('');

                                $('#data-'+order_note_id).html('<span>'+order_note_text+'</span>');
                            });
                              $("#orderNoteUpdateModal").modal('hide');
                              $(".order_note").val('');
                        }
                        else{
                            swal({
                                text: "Something went wrong. Please try again later.",
                                icon: "warning",
                            });
                            $("#orderNoteUpdateModal").modal('hide');
                        }
                        }
             });
         }
          else {
          swal({
                text: "Please enter order note.",
                icon: "warning",
            });
            return false;
        }
    });


    $(document).on('click','.delete-order-note',function(e){
        e.preventDefault();
        var order_note_id = $(this).closest('tr').attr('id');

        swal({
            text: "Are you sure you want to delete?",
            icon: "info",
            buttons: true,
        })
        .then(function(willChange){
            if (willChange) {
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/deleteNote/"+order_note_id,
                    //data: {doc_id: documentId,order_id: order_id},
                    dataType: 'json',
                    success: function (data) {
                       if(data.status == 'success'){
                            swal({
                                text: "Order note deleted successfully!",
                                icon: "success",
                                dangerMode: false,
                            }).then(function(value){
                                //window.location.href = window.location.href.split('?')[0];
                                //    location.reload();
                              $('.order-note-div').html(data.html);
                            });

                        }else{
                            swal({
                                text: "Something Wrong. Please try again lator",
                                icon: "warning",
                                dangerMode: false,
                            })
                        }
                       // location.reload();
                    }
                });
            }

        });
    });

    $(document).on('click','.reset_euv_time',function(e){
        e.preventDefault();
        var order_id = '<?php echo $order->id; ?>';

        $.ajax({
            type: "post",
            url: base_url + "/admin/orders/getEuvTime/"+order_id,
            success: function (data) {
                $.each($.parseJSON(data), function(idx, obj) {
                    if(obj.imec_euv_time !== '' && obj.imec_euv_time != '0'){
                        $('#rec_'+obj.id).val(obj.imec_euv_time)
                    }
                    if(obj.imec_tem !== '' && obj.imec_tem != '0'){
                        $('#rec_'+obj.id).val(obj.imec_tem)
                    }
                });
                $('.tool_euv_time').change()
                $('.reset_euv_time').hide()
            }
        });
    });

    $(document).on('change','.tool_euv_time , .imec_tem_val',function(){
        $('.reset_euv_time').css('display','block')
    });

    var imec_settingss = '<?php echo $imec_setting; ?>';
    if(imec_settingss == 0){
        function lotTableContainerCount(){
            setTimeout(function(){
                var count = 0;
                var counts = 0;
                var maxx = 0;
    
                var yesComposeLot = 0
                var wafer_counter_value = $('#wafer_count_value').val();
                // var lot_turn_value = $('#lot_turn_value').val(); // Using cost per lot turn
                var lot_turn_value = $('#lot_turn_tem').val(); // Cost per lot turn(for wafer count and TEM) 
                var euv_time_open_nr_from = '<?php echo $euv_time_open_nr_from ?>'; 
                var euv_time_open_nr_to = '<?php echo $euv_time_open_nr_to ?>';       
                // alert(euv_time_open_nr_from + '----' + euv_time_open_nr_to)     
                $('.lotTableContainer').find('tr').each(function() {
                    var count = 0;
                    var tool_name = $(this).find('.tool_name').text();
                    var process_duration_wafer = $(this).find('.process_duration_wafer').val();
                    var openNr = $(this).find('.imec_tem_val').attr("openNr"); 
                    if(openNr >= euv_time_open_nr_from && openNr <= euv_time_open_nr_to){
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
                console.log(count+'i am here outside');
                if(count == 0){
                    console.log(count+'i am here');
                    $(document).find('.lotTableContainer tr').each(function() {
                        var text= $(this).find('.showDependentClass').text();
                        if(text === 'ComposeLot'){
                            console.log('i am here');
                            yesComposeLot = 1
                            //var tr_parent  = $(this).parents('tr')
                            $(this).find('.slotCheckbox').each(function() {
                                if($(this).is(":checked")){
                                    count++
                                }
                            })
                            var wafer_counter_value_count = parseInt(count) * parseInt(wafer_counter_value)
                            var wafer_coute = wafer_counter_value_count / lot_turn_value
                            $(this).find('.tool-cost').val(wafer_coute.toFixed(3));                            
                            $(this).find('.tool-cost-total').text(wafer_counter_value_count);
                            
                        }
                    })
                }
           
               
                var wafer_counter_value_count = parseInt(count) * parseInt(wafer_counter_value)
                $('.wafer_counter_value').text(wafer_counter_value_count.toFixed(2))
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
                     $('.wafer_counter_value').text(dwafer_counter_value_count.toFixed(2))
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
            var euv_time_open_nr_from = '<?php echo $euv_time_open_nr_from ?>';
            var euv_time_open_nr_to = '<?php echo $euv_time_open_nr_to ?>';
            var tem_operation_range_from = '<?php echo $tem_operation_range_from ?>';
            var tem_operation_range_to = '<?php echo $tem_operation_range_to ?>';
            var tem_extra_lt = '<?php echo $tem_extra_lt ?>';
            var euv_time_static = '<?php echo $euv_time ?>';
            var static_val =  parseInt(euv_wafer_chekbox_static) * parseInt(euv_time_static) * parseFloat(process_duration_static);
            var tatol_tr = static_val;
            var l_t_value = 0;
            var total_recipe_euv_time = 0;
            var toolcostn = 0;
            var toolcost = 1;
            var imec_tem_tr = 0;
            var imec_tem_tr_total = 0;
            var lot_turn_value = $('#lot_turn_value').val()
            var lot_turn_tem = $('#lot_turn_tem').val()
            var euv_time = $('#euv_time').val()
            $('.orderWaferCost').hide();
            $('.lotTableContainer').find('tr').each(function() {
                var tr_euv_checkbox = tr_lt_checkbox = 0;
                $(this).find('.slotCheckbox').each(function() {
                    if ($(this).is(':checked')) {
                        tr_euv_checkbox++; 
                    }
                });                
                var tool_name = $(this).find('.tool_name').text();
                var recipe_name = $(this).find('.showDependentClass').text();
                var openNr = $(this).find('.imec_tem_val').attr("openNr");
                // console.log(openNr);
                var tool_cost = $(this).find('.tool-cost').val();
                var rec_site_id = $(this).find('.rec_site_id').val();


                // if(rec_site_id == '3'){
                if(openNr >= euv_time_open_nr_from && openNr <= euv_time_open_nr_to){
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
                            tool_euv_time = lotturn_value.toFixed(3);
                        }
                    }
                    var euv_time = $('#euv_time').val();
                    var toolcost = parseFloat(tool_euv_time) * parseInt(euv_time);
                    // console.log(tool_euv_time+'tool_euv_time')
                    var recipe_euv_time = parseFloat(tool_euv_time);
                    // console.log(recipe_euv_time+'recipe_euv_time')
                    let regexPattern = /^-?[0-9]+$/;
                    let result = regexPattern.test(toolcost);
                    if(result){
                        toolcost = toolcost
                    }else{
                        toolcost = toolcost.toFixed(2)
                    }
                    var tool_cost = $(this).find('.tool-cost').val();
                    var total_lotturn1 =  parseInt(tool_cost) * parseInt(lot_turn_value);                
                    total_lotturn1 = parseFloat(toolcost) + parseInt(total_lotturn1)
                    $(this).find('.tool-cost-total').text(total_lotturn1.toFixed(2));

                    var imec_euv_time = $(this).find('.tool_euv_time').val()
                    var process_duration_wafer = $(this).find('.process_duration_wafer').val()
                    if(tool_euv_time){
                        
                        tatol_tr += parseFloat(toolcost) 
                        total_recipe_euv_time += recipe_euv_time;
                        var imec_Text = parseFloat(tatol_tr.toFixed(2)) /  parseInt(euv_time);
                        tatol_tr = parseFloat(total_recipe_euv_time) * parseInt(euv_time)
                        // console.log(recipe_euv_time+'recipe_euv_time-1')
                        $('.euvtime_total_div').html('EUV Time(<span>'+ total_recipe_euv_time.toFixed(2) +'</span> hr.): € <span class="euvtime_total"> '+tatol_tr.toFixed(2)+'</span>')
                        
                    }   

                }else if(openNr >= tem_operation_range_from && openNr <= tem_operation_range_to){
                    var imec_tem = $(this).find('.imec_tem_val').val()
                    if(imec_tem == ''){
                        $(this).find('.imec_tem_val').val(tem_extra_lt)
                        imec_tem = tem_extra_lt;
                    }
                    
                    var euv_time = $('#euv_time').val();
                    var toolcost = parseFloat(imec_tem) * parseInt(lot_turn_tem);

                    var tool_cost = $(this).find('.tool-cost').val();
                    var total_lotturn1 =  parseInt(tool_cost) * parseInt(lot_turn_value);
                    // console.log(toolcost+'dddddiiii');
                    // console.log(total_lotturn1+'dddddiiii');
                    total_lotturn1 = parseFloat(toolcost) + parseInt(total_lotturn1)
                    $(this).find('.tool-cost-total').text(total_lotturn1.toFixed(2));
                    // $(this).find('.tool-cost-total').text(parseFloat(toolcost) + parseInt(total_lotturn1));
                    imec_tem_tr += parseFloat(imec_tem);
                    var toolcosttotal = $(this).find('.tool-cost-total').text();
                    imec_tem_tr_total += toolcost;
                    // imec_tem_tr_total += parseInt(toolcosttotal);
                    //alert('imec_tem_tr_total ', imec_tem_tr_total)
                }else{
                    if(tool_cost !== ''){ 
                        // console.log('tool_cost ' +tool_cost)
                        // console.log('lot_turn_value ' +lot_turn_value)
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
                        $('#site3').text((parseInt(toolcostn) * parseInt(lot_turn_value)).toFixed(2))
                    }

                });                
                
            });
            imec_tem_tr_total =  imec_tem_tr.toFixed(2) * parseInt(lot_turn_tem);
            setTimeout(function(){
                //console.log('imec_tem_tr_total ', imec_tem_tr_total)
                $('.euvtime_tem_div').html('TEM (<span>'+ imec_tem_tr.toFixed(2) +' LT</span>): €<span class="total_tem"> '+imec_tem_tr_total.toFixed(2)+'</span>')    
                wafer_cost_lt = parseFloat(($('.wafer_counter_value').text()) ? $('.wafer_counter_value').text() : 0);
                wafer_cost_lt += parseFloat(($('.euvtime_total').text()) ? $('.euvtime_total').text() : 0);
                wafer_cost_lt += parseFloat(($('#site3').text()) ? $('#site3').text() : 0);
                wafer_cost_lt += parseFloat(($('.total_tem').text()) ? $('.total_tem').text() : 0);                  
                $('.imec_total').html('IMEC Total: € <span>'+ wafer_cost_lt.toFixed(2) +'</span>');
            }, 1500);
            lotTableContainerCount();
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
                    lotTableeuvtime()
                })
                $(document).on("change",".tool_euv_time, .tool-cost, .imec_tem_val",function(e){
                    e.preventDefault()
                    updateOrderCost();
                    lotTableeuvtime()

                });          
                // $(document).ready(function (){
                //     setTimeout(function(){
                //         lotTableContainerCount()
                //         lotTableeuvtime()
                //     }, 500);    
                // })
            }else{
                $('.th_imec').hide()
                $('.th_not_imec').show()
            }
        });
    }


    $(document).on('click','#create_update_edit_order_btn',function(e){
        e.preventDefault();

        var dep_id = $('#search-department').val();
        var order_id = $("#orderidval").val();
        swal({
            text: "Are you Sure Want to Change Update RequestId ??",
            icon: 'info',
            type: 'warning',
            buttons: true,
        })
        .then(function(willChange){
            if(willChange){
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/orders/requestIdUpdate/"+dep_id +'/'+order_id,
                    success: function (data) {
                        //alert(data)
                        if(data != ''){
                            $('.customtitile').find('h5').text('Request ID : '+data)                            
                                swal({
                                title: 'Success!',
                                text: 'The Request ID has been changed.',
                                icon: 'success',
                                confirmButtonText: 'OK'
    
                                     })                            
                        }
                    }
                });
            }else{                    
                return false;
            }
        });

        
    });

    
    var current_attent = '<?php echo $order->is_addentent_outsider; ?>'
    if(current_attent == '1'){
        $('.shipping_to_outseider').show();
        $('.shipping_to').hide();
    }else{
        $('.shipping_to_outseider').hide();
        $('.shipping_to').show();
    }

    $(document).on("change","#attendent_outsider",function(e){
        e.preventDefault();
        var atten = $(this).val();
        if(atten == '1'){
            $('.shipping_to_outseider').show();
            $('.shipping_to').hide();
        }else{
            $('.shipping_to_outseider').hide();
            $('.shipping_to').show();
        }
    });

    $(document).on("click",".delete_document_single",function(e){ 
        e.preventDefault();
        var order_id = "<?php echo $order['id'];?>";
        var documentId = $(this).attr('data-id');
        var documentname = $(this).attr('data-name');
        swal({
            text: "Are you sure you want to delete document?",
            icon: "info",
            buttons: true,
        })
        .then(function(willChange){
            if (willChange) {
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/deleteOrderDocumentSingle/",
                    data: {doc_id: documentId,order_id: order_id, document_name:documentname},
                    dataType: 'json',
                    success: function (data) {
                       if(data.status == 'success'){
                            swal({
                                text: "Order document deleted successfully!",
                                icon: "success",
                                dangerMode: false,
                            })

                        }else{
                            swal({
                                text: "Something Wrong. Please try again lator",
                                icon: "success",
                                dangerMode: false,
                            })
                        }
                        location.reload();
                    }
                });
            }
            
        });        
    });
</script>

<?= $this->element('Modal/classification_questions',[
    "varToElement" => $reg
]) ?>
<?= $this->element('view_splits') ?>
<?= $this->element('view_splits_lot_wise') ?>
<?= $this->element('Modal/add_recipe_new') ?>
<?= $this->element('saveflow') ?>
<?= $this->element('commontools') ?>
<?= $this->element('commontools_multicolor') ?>
<?php //$this->element('Modal/add_recipe') ?>
<?= $this->element('Modal/suggest_recipe') ?>
<?= $this->element('Modal/add_recipe_options') ?>
<?= $this->element('Modal/add_recipe_by_des') ?>
<?= $this->element('Modal/redo_order_info') ?>

