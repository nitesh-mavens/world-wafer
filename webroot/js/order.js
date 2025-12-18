var lotNumberChange, totalRowLeft, inputPramDropDownValues = [], recipeOrderResult, inputhexid = false;
function sortableTable() {
    $(".sortable").sortable({
        connectWith: ".sortable",
        //items: "tr:not(:last-child)",
        handle: '.drag-icon',
        start: function (event, ui) {
            totalRowLeft = $(this).parents('.lotTableContainer').find('tbody tr').length - 1;
            lotNumberChange = $(this).parents('.lotTableContainer').find('.lotNumber').text();
            //console.log(totalRowLeft, lotNumberChange);
            if (totalRowLeft == 1 && parseInt(lotNumberChange) == 1) {
                //console.log($(this).parents('.lotTableContainer').find('.lotNumber').text());
                swal({
                    text: "You can not move last row of first lot.",
                    icon: "error",
                });
                //alert("You can not move last row of first lot.");
                return true;
            }
            //console.log("Start lenght: " + totalRowLeft);
        },
        stop: function (event, ui) {
            if (totalRowLeft == 1 && lotNumberChange != 1) {
                $(".lotNumber:contains(" + lotNumberChange + ")").parents('.lotTableContainer').find('tbody').addClass('emptySpace');
            }
            checkReorder();

        },
        change: function (event, ui) {
            //            console.log(totalRowLeft, lotNumberChange);

        },
        update: function (event, ui) {
            if (totalRowLeft == 1 && lotNumberChange != 1) {
                //                console.log("Remove lot1:", lotNumberChange);
            }
            if (changeSlotIndexingOnDragDrop($(this).parents('.lotTableContainer').find('.lotNumber').text())) {
                //                return !event;
            }
            if (totalRowLeft === $(".lotNumber:contains(" + lotNumberChange + ")").parents('.lotTableContainer').find('tbody tr').length) {
                if (checkRecipeOrder(lotNumberChange)) {
                    if (ui.sender) {
                        ui.sender.sortable("cancel");
                    }
                    else {
                        return !event;
                    }
                }
            }
            createTables($(this));
            //console.log("Stop lenght: " + $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length);

        },
        receive: function (event, ui) {
            //console.log('recive in ' + $(this).parents('.lotTableContainer').find('.lotNumber').text())
            lotNumberChange = $(this).parents('.lotTableContainer').find('.lotNumber').text();
            totalRowLeft = $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length;
            //console.log("Recive Start lenght: " + $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length);
            //            console.log("Recive Start lenght: "+ $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length);

            if (checkRecipeOrder($(this).parents('.lotTableContainer').find('.lotNumber').text())) {
                ui.sender.sortable("cancel");
            }
            createTables($(this));

        }
            });
//    }).disableSelection();
}
/**  doc list */
$(document).ready(function () {
    $("#desired_date").on("focus", function() {
        $(this).attr("autocomplete", "off");
      });
         
      $("#committed_delivery_date").on('change', function () {
        $('#committed_delivery_date').val();
        var date = Date.parse($(this).val());
        if (date < Date.now()) {
            swal({
                text: 'Selected Committed Delivery date must be greater than today date. Please, try again.',
                icon: "warning",
                dangerMode: false
            });
            $(this).val('');
        }
    });

      $("#committed_delivery_date").on("focus", function() {
        $(this).attr("autocomplete", "off");
      });
    sortableTable();
    $('.document_tbody').sortable();
    $('.home_body').sortable();

    //$('.sample_tbody').sortable();
   // $('.pending_tbody').sortable();
});
$(".home_body").sortable({
    stop: function () {
        arrayID = [];
        var i = 1;
        $("tbody.home_body > tr").each(function () {
            var id = $(this).attr('data-id');
            arrayID.push(id);
            $(this).find("td:eq(1)").text(i);
            i++;
            
        });
        $.ajax({
            type: "post",
            url: base_url + "/admin/home/homeListing",
            data: { arrayID: arrayID },
            dataType: 'json',
            success: function (data) {
                var i = 0;
                // console.log(data[0]);
                $("tbody.home_body > tr").each(function () {
                    var id = $(this).attr('data-id',data[i]);
                   // var html = $(this).find('.actions .uploaddocs , .upload_track_num , .delete_document').attr('data-id',data[i]);
                    //var html = $(this).find('[class^="track_number"]').removeClass().addClass('track_number_'+data[i]);
                    i++;
                });
            }
        });
    },
    change: function (event, ui) {
        //var i = 1;
        $("tbody.home_body > tr").each(function () {
            //$(this).find("td:eq(1)").text(i);
            //i++;
        });
        

    },
});
$(".sample_tbody").sortable({
    connectWith: ".sample_tbody",
    handle: '.enable-drag',
    // start: function (event, ui) {
    //     totalRowLeft = $(this).parents('.lotTableContainer').find('tbody tr').length - 1;
    // },
    stop: function (event, ui) {
        var draggedRowID = ui.item.attr("sort-id");
        var draggedRowOrderID = ui.item.attr("sample-id");
        var parentRowID = ui.item.prev().attr("sort-id");
        var parentRowOrderID = ui.item.prev().attr("sample-id");
        var childRowID = ui.item.next().attr("sort-id");
        var childRowOrderID = ui.item.next().attr("sample-id");
        //console.log(id1);
        //arrayID = [];
        //var i = 1;
        // $("tbody.pending_tbody > tr").each(function () {
        //     var order_id = $(this).find("td:eq(1)").attr('order-id');
        //     var type = $(this).find("td:eq(1)").attr('data');
        //     if(type == "pending_orders") {

        //         arrayID.push(order_id);
        //         $(this).find("td:eq(1)").text(i);
        //         i++;
        //     }
        // });
        $.ajax({
            type: "post",
            url: base_url + "/sample-wafer/sw-sample-requests/sortSampleListing",
            data: { draggedRowID: draggedRowID, parentRowID: parentRowID, draggedRowOrderID: draggedRowOrderID, childRowID: childRowID, parentRowOrderID: parentRowOrderID, childRowOrderID: childRowOrderID },
            dataType: 'json',
            success: function (data) {
                var i = 0;
                // console.log(data[0]);
            }
        });
    },
});
$(".document_tbody").sortable({
    stop: function () {
        arrayID = [];
        var i = 1;
        $("tbody.document_tbody > tr").each(function () {
            var id = $(this).attr('data-id');
            arrayID.push(id);
            $(this).find("td:eq(1)").text(i);
            i++;
            
        });
        $.ajax({
            type: "post",
            url: base_url + "/admin/orders/sortDocListing",
            data: { arrayID: arrayID },
            dataType: 'json',
            success: function (data) {
                var i = 0;
                // console.log(data[0]);
                $("tbody.document_tbody > tr").each(function () {
                    var id = $(this).attr('data-id',data[i]);
                    var html = $(this).find('.actions .uploaddocs , .upload_track_num , .delete_document').attr('data-id',data[i]);
                    var html = $(this).find('[class^="track_number"]').removeClass().addClass('track_number_'+data[i]);
                    i++;
                });
            }
        });
    },
    change: function (event, ui) {
        //var i = 1;
        $("tbody.document_tbody > tr").each(function () {
            //$(this).find("td:eq(1)").text(i);
            //i++;
        });
        

    },
});
/** sort start */
$(".not_permitted").draggable({
    start: function (event, ui) {
        swal({
                text: "You don't have the permission to sort the order.",
                icon: "info",
            });
    }
 });
$(".status_not_dragged").draggable({
    start: function (event, ui) {
        swal({
                text: "This status cannot be sorted.",
                icon: "info",
            });
    }
 });
$(".tr_not_droppable").draggable({ 
    revert: 'invalid',
    reverting: function () {
        // console.log('reverted');
    },
    stop: function (event) {
        if (event.reverted) {
            // console.log('reverted');
        }
    }

});
/** sort end */
// $(".pending_tbody").sortable({
//     items: ".tr_not_droppable",
//     start: function (event, ui) {

//         //console.log(totalRowLeft, lotNumberChange, "--2nd");
//         // if (totalRowLeft == 1 && parseInt(lotNumberChange) == 1) {
//         //console.log($(this).parents('.lotTableContainer').find('.lotNumber').text());
//         swal({
//             text: "You can not move last row of first lot.",
//             icon: "error",
//         });
//         //alert("You can not move last row of first lot.");
//         return true;
//         // }
//         //console.log("add Start lenght: " + totalRowLeft);
//     },
// });
/** sort start */
$(".pending_tbody").sortable({
    //items: "tr:not(.tr_not_droppable)",
    connectWith: ".pending_tbody",
    handle: '.enable-drag',
    // start: function (event, ui) {
    //     totalRowLeft = $(this).parents('.lotTableContainer').find('tbody tr').length - 1;
    // },
    stop: function (event, ui) {
        var draggedRowID = ui.item.attr("sort-id");
        var draggedRowOrderID = ui.item.attr("order-id");
        var parentRowID = ui.item.prev().attr("sort-id");
        var parentRowOrderID = ui.item.prev().attr("order-id");
        var childRowID = ui.item.next().attr("sort-id");
        var childRowOrderID = ui.item.next().attr("order-id");
        //console.log(id1);
        //arrayID = [];
        //var i = 1;
        // $("tbody.pending_tbody > tr").each(function () {
        //     var order_id = $(this).find("td:eq(1)").attr('order-id');
        //     var type = $(this).find("td:eq(1)").attr('data');
        //     if(type == "pending_orders") {

        //         arrayID.push(order_id);
        //         $(this).find("td:eq(1)").text(i);
        //         i++;
        //     }
        // });
        $.ajax({
            type: "post",
            url: base_url + "/admin/orders/sortOrderListing",
            data: { draggedRowID: draggedRowID, parentRowID: parentRowID, draggedRowOrderID: draggedRowOrderID, childRowID: childRowID, parentRowOrderID: parentRowOrderID, childRowOrderID: childRowOrderID },
            dataType: 'json',
            success: function (data) {
                var i = 0;
                // console.log(data[0]);
            }
        });
    },
    //update: function (event, ui) {
    //    var id = ui.item.attr("sort-id");
    //    console.log(id);
    //}
});
//$("#pending_tbody tr").disableSelection();
/** sort end */
/** // doc list */
// $('.document_tbody').droppable({
//     // Drop should only fire when a draggable element is dropped into the sortables,
//     // and NOT when the sortables themselves are sorted (without something being dragged into).
//     drop: function (ev, ui) {
//          arrayID = [];
//         $("tbody.document_tbody > tr").each(function () {
//             var id = $(this).attr('data-id');
//             arrayID.push(id);

//         });
//         $.ajax({
//             type: "post",
//             url: base_url + "/admin/orders/sortDocListing",
//             data: { arrayID: arrayID },
//             dataType: 'json',
//             success: function (data) {
//                 if (data.msg == 'Success') {
//                     $("#wafer-provided-by").html(data.html);
//                     $(".wafer_type_visibility").hide();
//                 }
//             }
//         });
       
//     }
// });

$(function () {
    $(document).on("keyup", ".note-input-box", function (event, ui) {
        
        checkReorder();
        $(this).autocomplete({
            source: base_url_admin + 'recipes/getRecipes',
            minLength: 4,
            focus: function (event, ui) {
                createTables($(this));
                checkReorder();
                //$( ".note-input-box" ).val( ui.item.label );
                return false;
            },
            select: function (event, ui) {
                var tr = $(this).closest('tr');
                //console.log(ui.item);
                //console.log(ui.item.hex_id);
                $(this).val('');
                //$(this).closest('tr').find('.tool_hex_id').html('');
                $(this).closest('td').find('.note-input-box').prop("type", "hidden");
                $(this).siblings('.recipe-help-tip').remove('');
                $(this).siblings('.emptyrecipe').remove('');
                $(this).closest('td').find('.SuggestNote').text('');
                $(this).closest('td').find('.showDependentClass').remove('');
                $(this).closest('tr').find('.recipe-input-box').val(ui.item.id);
                $(this).closest('tr').find('.tool-cost').val(ui.item.tool_cost);
                $(this).closest('tr').find('.tool_hex_id').html(ui.item.hex_id);

                if ($(".lotTableContainer").find('#tool-cost-total').attr('class')) {
                    var checkCount = $(this).closest('tr').find('input[name^="slot"]:checked').length;
                    $(this).closest('tr').find('.tool-cost-total').html(ui.item.tool_cost * checkCount);
                    $(this).closest('tr').find('.logicalRecipe').html(ui.item.label);
                    //$(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(30)').html(recipeid);
                }
                //$( ".note-input-box" ).val( ui.item.label );
                //$clone.find('td:eq(1)').html('');
                $(this).closest('tr').find('td:eq(1)').append('<div class="recipe-help-tip"><span>' + ui.item.flag + '</span><p>' + ui.item.recipe_type + '</p></div>');
                $(this).closest('tr').find('td:eq(1)').append('<div class="showDependentClass">' + ui.item.recipename + '</div>');
                createTables(tr);
                //$( ".note-input-box-id" ).val( ui.item.value );
                //$( ".note-input-box-description" ).html( ui.item.desc );
               return false;
            }
       });
     //  createTables($(this));


    });
    
    $(document).on("keyup", ".note-input-box1", function (event, ui) {
        checkReorder();
        $(this).autocomplete({
            source: base_url_admin + 'recipes/getRecipes',
            minLength: 4,
            focus: function (event, ui) {
                //$( ".note-input-box" ).val( ui.item.label );
                return false;
            },
            select: function (event, ui) {
                //console.log(ui.item);
                //console.log(ui.item.hex_id);
                $(this).val('');
                //$(this).closest('tr').find('.tool_hex_id').html('');
                $(this).closest('td').find('.note-input-box1').prop("type", "hidden");
                $(this).closest('td').find('.note-input-box1').focusout();
                $(this).closest('td').find('.recipes_changes').val(ui.item.id);
                $(this).closest('td').find('.recipes_changes').show();
                $(this).closest('tr').find('.tool-cost').val(ui.item.tool_cost);
                $(this).closest('tr').find('.tools_changes').val(ui.item.tool_id);
                $(this).closest('tr').find('.note-input-box').val(ui.item.tool_id);
                //$( ".note-input-box-id" ).val( ui.item.value );
                //$( ".note-input-box-description" ).html( ui.item.desc );
                return false;
            }
        });

    });
    
    //            $( ".note-input-box" ).on( "autocomplete", function( event, ui ) {
    //                alert(event);
    //            } );
    //            $( ".note-input-box" ).autocomplete({
    //               source: base_url_admin+'recipes/getRecipes',
    //               minLength: 4,
    //               focus: function( event, ui ) {
    //                  //$( ".note-input-box" ).val( ui.item.label );
    //                     return false;
    //               },
    //               select: function( event, ui ) {
    //                   console.log(ui.item);
    //                   console.log(ui.item.value);
    //                   $(this).val('');
    //                   $(this).closest('tr').find('.tool_hex_id').html('');
    //                   $(this).closest('td').find('.note-input-box').prop("type", "hidden");
    //                   $(this).siblings('.recipe-help-tip').remove('');
    //                   $(this).closest('.addRecipes').find('.showDependentClass').remove('');
    //                   $(this).closest('td').find('.recipe-input-box').val(ui.item.id);
    //                  //$( ".note-input-box" ).val( ui.item.label );
    //                  $(this).closest('.addRecipes').prepend('<div class="recipe-help-tip"><span>'+ui.item.flag+'</span><p>'+ui.item.recipe_type+'</p></div>');
    //                  $(this).closest('.addRecipes').append('<div class="showDependentClass">'+ui.item.recipename+'</div>');
    //                  //$( ".note-input-box-id" ).val( ui.item.value );
    //                  //$( ".note-input-box-description" ).html( ui.item.desc );
    //                  return false;
    //               }
    //            });
});

$(document).on('change', '#site-id', function () {
    var selected = $(this).val();
    if ($('#cost_cal_page').val() != "active") {
        $.ajax({
            type: "post",
            url: base_url + "/admin/orders/ajaxGetWaferProvidedBySite",
            data: 'id=' + selected,
            dataType: 'json',
            success: function (data) {
                if (data.msg == 'Success') {
                    $("#wafer-provided-by").html(data.html);
                    $(".wafer_type_visibility").hide();
                }
            }
        });
    }
    var dInput = '';
    $.ajax({
        type: "post",
        url: base_url + "/admin/orders/ajax-get-tools",
        data: 'id=' + dInput + '&siteactualval='+ selected ,
        success: function (data) {
            if (data != ""){
                $('#search-tools').html('').trigger("chosen:updated");
                $('#search-tools').html(data).trigger("chosen:updated");
                // $("#search-tools").html(data);
            }else{
                $('#search-tools').html('').trigger("chosen:updated"); 
            }
        }
    });

});

$(document).on('change', '#user_session_id', function () {
    var userId = $(this).val();
    $('.api-loading').show();
    if (userId) {
        $('#bunit_id').val(1);
        $.ajax({
            type: "post",
            url: base_url_admin + "Users/getUserInfo",
            data: 'userId=' + userId,
            dataType: 'json',
            success: function (data) {
                //console.log(data.response);
                if (data.response.status == "sucsess") {                    
                    var interval = 0;
                    if(!data.response.dept_code ||  data.response.dept_code === null){
                        interval = 1000;
                        checkDeptCode('userPrincipalName', data.response.email);
                    }else{
                        $('#sso_dept_code_request_completed').val(1);
                    }                    
                    /** Code to add phone no. in order page */
                /*    if ($("#orderPageUserPhoneText").length == 0) {}else{
                        $('#orderPageUserPhoneText').html('<input type="text" class="form-control" value="' + data.response.phone +'" readonly>');
                    } */
                    var myVar =  setInterval(function(){
                        var sso_dept_code_request_completed = $('#sso_dept_code_request_completed').val();
                        if(sso_dept_code_request_completed==1){
                            clearInterval(myVar);
                            if (userId != "") {
                                var selected = $("#site-id").val();
                                var japan_id = $('#japan_id').val();
                                var res = japan_id.split(",");
                                $.ajax({
                                    type: "post",
                                    url: base_url + "/admin/orders/ajaxGetUserBussinessUnit",
                                    data: 'id=' + userId,
                                    dataType: 'json',
                                    success: function (response) {
                                        $("#bu-id").html(response.html);
                                        $('#approver-manager').val(response.approver_manager);

                                        if ($("#orderPageUserPhoneText").length == 0) {

                                        }else{
                                            $('#orderPageUserPhoneText').val('');
                                            $('#orderPageUserPhoneText').val(response.phone);
                                        } 
                                        /** Code to add phone no. in order page */
                                        ssoSearchFor = response.searchby;
                                        $('#employee-id').val(response.employeeId);
                                        //if(interval != 1000){                            
                                            $('#dept-code').val(response.dept_code);
                                        //} 

                                        if (response.project_code == "0") // project code required
                                        {
                                           // alert(data);
                                            $('.project_number_id').show();
                                            $('#project_code_required').val(response.project_code);
                                            $('#project-number').attr('required', 'required');
                                            $(".dept_code").show(); 
                                            $(".billback_check").prop("checked", false);
                                            $(".billback_div").show(); 
                                            //$('#dept-code').attr('required', 'required');
                                            $('#dept-code').attr('required', 'required');
                                        }
                                        if (response.project_code == "1") // project code not required
                                        {
                                            // $('.billback_check').removeAttr('checked');
                                            $(".billback_div").hide(); 
                                            $('.project_number_id').hide();
                                            $('#project_code_required').val(response.project_code);
                                            $('#project-number').removeAttr('required');
                                            if(jQuery.inArray(selected, res) == -1){
                                                $(".dept_code").hide();
                                                $('#dept-code').removeAttr('required');
                                                }
                                        }
                                        $('.api-loading').hide();
                                    }
                                });
                            } else {
                                $(".parameter_section").hide();
                                $(".ptypeajax").hide();
                            }
                            $('#sso_dept_code_request_completed').val(0);
                        }
//                        if ($("#orderPageUserPhoneText").length == 0) {
//                            
//                        }else{
//                            $('#orderPageUserPhoneText').val('');
//                            $('#orderPageUserPhoneText').val(data.response.phone);
//                        } 
//                        /** Code to add phone no. in order page */
//                        ssoSearchFor = data.response.searchby;
//                        $('#employee-id').val(data.response.employeeId);
//                        if(interval != 1000){                            
//                            $('#dept-code').val(data.response.dept_code);
//                        }                        
//                        
//                        if (data.response.employeeId == "") {
//                            //$('#employee-id').val('Undefined');
//                        }
                    }, interval);
                    
                } else {
                    $('#employee-id').val('');
                }
            }
        });
    }        
})
$(document).on('click', '.addLotbtn', function () {
    var page = $(this).attr('page');
    var layout = $('#calc_layout').val();
    var value = $('.tableActionBar').length;
    var order_id = $(this).attr('order_id');
    if (typeof order_id === "undefined") {
        order_id = '';
    }
    if($('#cost_cal_page').val() == "active") {
      layout = "cost_calculator";  
    }
    $.ajax({
        type: "post",
        url: base_url_admin + "Orders/addLotHtml",
        data: 'input_value=' + value + '&' + 'order_id=' + order_id + '&' + 'page=' + page + '&' + 'layout=' + layout,
        success: function (data) {
            object = $('<div/>').html(data).contents();
            object.find('.sortable').sortable({
                connectWith: ".sortable", handle: '.drag-icon',
                start: function (event, ui) {
                    totalRowLeft = $(this).parents('.lotTableContainer').find('tbody tr').length - 1;
                    lotNumberChange = $(this).parents('.lotTableContainer').find('.lotNumber').text();
                    //console.log(totalRowLeft, lotNumberChange, "--2nd");
                    if (totalRowLeft == 1 && parseInt(lotNumberChange) == 1) {
                        //console.log($(this).parents('.lotTableContainer').find('.lotNumber').text());
                        swal({
                            text: "You can not move last row of first lot.",
                            icon: "error",
                        });
                        //alert("You can not move last row of first lot.");
                        return true;
                    }
                    //console.log("add Start lenght: " + totalRowLeft);
                },
                stop: function (event, ui) {
                    if (totalRowLeft == 1 && lotNumberChange != 1) {
                        //console.log("Remove lot2:", lotNumberChange);
                        $(".lotNumber:contains(" + lotNumberChange + ")").parents('.lotTableContainer').find('tbody').addClass('emptySpace');
                    }

                },
                change: function (event, ui) {
                    //                    console.log(totalRowLeft, lotNumberChange);
                },
                update: function (event, ui) {
                    if (totalRowLeft == 1 && lotNumberChange != 1) {
                        //                console.log("Remove lot1:", lotNumberChange);
                    }
                    if (changeSlotIndexingOnDragDrop($(this).parents('.lotTableContainer').find('.lotNumber').text())) {
                        //                return !event;
                    }
                    if (totalRowLeft === $(".lotNumber:contains(" + lotNumberChange + ")").parents('.lotTableContainer').find('tbody tr').length) {
                        if (checkRecipeOrder(lotNumberChange)) {
                            if (ui.sender) {
                                ui.sender.sortable("cancel");
                            }
                            else {
                                return !event;
                            }
                        }
                    }
                    // console.log("Stop lenght: " + $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length);

                },
                receive: function (event, ui) {
                    //console.log('recive in ' + $(this).parents('.lotTableContainer').find('.lotNumber').text())
                    lotNumberChange = $(this).parents('.lotTableContainer').find('.lotNumber').text();
                    totalRowLeft = $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length;
                    //console.log("Recive Start lenght: " + $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length);
                    //            console.log("Recive Start lenght: "+ $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length);

                    if (checkRecipeOrder($(this).parents('.lotTableContainer').find('.lotNumber').text())) {
                        ui.sender.sortable("cancel");
                    }

                }

            });
            $("#orderGraphicsContainerDiv").append(object);
        },
        error: function (jqXHR, textStatus, errorThrown) {

        }
        //    });
    }).disableSelection();

});

$(document).on('click', '.copyLotbtn', function () {
    checkReorder();
    var value = $('.tableActionBar').length + 1;
    var clickedLotNumber = $(this).parents('.tableActionBar').find('.lotNumber').text();
    var $tr = $(this).closest('.lotTableContainer');
    var $clone = $tr.clone();
    
    /** cannot make changes in lot */
    /*$clone.find('.sortable').sortable({
        connectWith: ".sortable", handle: '.drag-icon',
        start: function (event, ui) {
            totalRowLeft = $(this).parents('.lotTableContainer').find('tbody tr').length - 1;
            lotNumberChange = $(this).parents('.lotTableContainer').find('.lotNumber').text();
            //console.log(totalRowLeft, lotNumberChange, '3rd');
            if (totalRowLeft == 1 && parseInt(lotNumberChange) == 1) {
                //console.log($(this).parents('.lotTableContainer').find('.lotNumber').text());
                swal({
                    text: "You can not move last row of first lot.",
                    icon: "error",
                });
                //alert("You can not move last row of first lot.");
                return true;
            }
            //console.log("copy Start lenght: " + totalRowLeft);
        },
        change: function (event, ui) {
            //            console.log(totalRowLeft, lotNumberChange);
        },
        stop: function (event, ui) {
            if (totalRowLeft == 1 && lotNumberChange != 1) {
                //console.log("Remove lot3:", lotNumberChange);
                $(".lotNumber:contains(" + lotNumberChange + ")").parents('.lotTableContainer').find('tbody').addClass('emptySpace');
            }

        },
        update: function (event, ui) {
            if (totalRowLeft == 1 && lotNumberChange != 1) {
                //                console.log("Remove lot1:", lotNumberChange);
            }
            if (changeSlotIndexingOnDragDrop($(this).parents('.lotTableContainer').find('.lotNumber').text())) {
                //                return !event;
            }
            if (totalRowLeft === $(".lotNumber:contains(" + lotNumberChange + ")").parents('.lotTableContainer').find('tbody tr').length) {
                if (checkRecipeOrder(lotNumberChange)) {
                    if (ui.sender) {
                        ui.sender.sortable("cancel");
                    }
                    else {
                        return !event;
                    }
                }
            }
            //console.log("Stop lenght: " + $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length);

        },
        receive: function (event, ui) {
            console.log('recive in ' + $(this).parents('.lotTableContainer').find('.lotNumber').text())
            lotNumberChange = $(this).parents('.lotTableContainer').find('.lotNumber').text();
            totalRowLeft = $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length;
            //console.log("Recive Start lenght: " + $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length);
            //            console.log("Recive Start lenght: "+ $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length);

            if (checkRecipeOrder($(this).parents('.lotTableContainer').find('.lotNumber').text())) {
                ui.sender.sortable("cancel");
            }

        }

        //    });
    }).disableSelection();*/
    /** // cannot make changes in lot */
   // alert(clickedLotNumber+'---'+value);
    $clone.find('.lotNumber').text('Lots ' + value);
    $clone.find('.recipe-input-box:input').attr('name', "recipe" + value + "[]");
    $clone.find('.note-input-box:input').attr('name', "note" + value + "[]");
    $clone.find('.tool-cost:input').attr('name', "tool_cost" + value + "[]");
    $clone.find('.site-input-box').attr('name', "site" + value + "[]");
    for ($i = 1; $i <= 25; $i++) {
        for ($j = 1; $j <= $clone.find('tbody tr').length; $j++) {
            $clone.find('.slotCheckbox:input[name="slot' + $i + '[' + clickedLotNumber + '][' + $j + ']"]').attr('name', "slot" + $i + "[" + value + "][" + $j + "]");
        }
    }
    for ($i = 1; $i <= 25; $i++) {
        //sconsole.log('hello');
        $clone.find('.slotEnableDisable:input[name="enabledslots' + $i + '[' + clickedLotNumber + ']"]').attr('name', "enabledslots" + $i + "[" + value + "]");
    }
    if ($clone.find('.addLotbtn').length) {
        $clone.find('.addLotbtn').remove();
        
    }
    var rmvbtn = $clone.find('.removeLotbtn').length;
    //alert(rmvbtn);
    if(rmvbtn === 0){
        $clone.find('.copyLotbtn').after(removeButtonHTML);
    }
    
    $clone.find('.lotTable').addClass("child_table");
    $clone.find('.lotTable').find(".allactions").addClass("child_table_action");
    $clone.find('.lotTable').find(".addRecipes").addClass("child_table_action");
    $clone.find('.lotTable').find(".suggestedRecipe").addClass("child_table_action");
    $clone.find('.lotTable').find("textarea,select").attr("disabled", "disabled");
    $clone.find('.lotTable').find(".allactions a,i").prop('disabled', true);
    
    //$clone.find('.copyLotbtn').addClass("child_table_action");
    //$clone.find('.custom-check').addClass("child_table_checkbox");
    $clone.find('input[type=checkbox]').addClass("child_table_action");
    $clone.find('.checkUncheckRow').addClass("child_table_action");
    $clone.find('.removeLotRow').addClass("child_table_action");
    $clone.find('.addRecipe').addClass("child_table_action");
    $clone.find('.waferInputBox').addClass("child_table_action");
    $clone.find('.waferInputBox').attr('readonly', true);
    $clone.find('.tool-cost').attr('readonly', true);
     $clone.find('.recipeiconn').remove();
    $clone.find('.drag-icon').addClass("child_table_action");
    $clone.find('input[name^="tool-cost"]').attr('readonly', true);
    $clone.find('.uploadcsv').remove();
    
    //$tr.after($clone);
    $("#orderGraphicsContainerDiv").append($clone);
    correctLotNumbers();
    changeSlotIndexing(value);
    $(".page_ready").val("");
    updateOrderCost();

});

function updateOrderCostTool() {
    if ($("input[name='cost_radio_btn']:checked").val() == "tool"){
    var toolCostArray = [];
    var siteDiscountVal = [];
    //var siteCostArray = [];
    var holder = {};
    var waferSiteId = $("#wafer-provided-by").val();
    var discount = 0;
    var selected = $("#site-id").val();
    var pageval = $('#cost_cal_page').val();
        if (pageval == "active") {
            if (waferSiteId !== 0) {
                var waferCount = 1;
                var waferId = $("#wafer-type").val();
                //console.log(waferId);
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/cost-calculator/ajaxGetWaferCost",
                    data: "id=" + waferId + "&str=" + "totalcost",
                    dataType: 'json',
                    async: false,
                    success: function (data) {
                        var totalcost = data.cost * waferCount;

                        $('.site' + data.site_id + 'class').show();
                        $('#orderWaferCost_' + data.site_id).show();
                        $('#orderWaferCost_' + data.site_id).text(data.cost_text + totalcost);
                        $('#selected_wafer_cost_calc').val(parseInt(totalcost));
                        $('.waferCostVal').val(parseInt(totalcost));
                        

                    }
                });
            }
        }
        if ($('#html_type').val() == 0 || $('#cost_cal_add_page').val() == "add") { 
            var div_id = "costCalcToolHtml";
        }
        else {
            var div_id = "costCalcToolHtmlEdit";
        }
        $("#" + div_id + " tbody.sortable > tr").each(function () {
           
        //if ($(this).find('.tool-cost').val() > 0) {
            var checkclass = $(this).attr('class');
            if (checkclass != 'readonly') {
               
                toolCostArray.push($(this).find('.tool-cost').val());
                var selected = $(this).children('td:eq(1)').find('option:selected');
                //console.log(selected);
                //console.log($(this).find('.tool-cost').val());
                var siteid = selected.data('site');
                //var siteid = $(this).attr('data-site');
                var site = "site" + siteid;
                //if (site != undefined) {
                //var siteid = site.split("site");
                //}

                if (holder.hasOwnProperty(site)) {
                    holder[site] = (parseInt(holder[site]) + parseInt($(this).find('.tool-cost').val()));
                } else {
                    holder[site] = parseInt($(this).find('.tool-cost').val());
                }

            }
        //}
        // else {
        //     var checkclass = $(this).attr('class');
        //     if (checkclass != 'readonly') {
        //         toolCostArray.push($(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val());
        //         var site = $(this).find('.site-input-box').val();
        //         //var siteid = site.split("site");
        //         //siteCostArray.push([site, $(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val()]);
        //         if (holder.hasOwnProperty(site)) {
        //             holder[site] = holder[site] + $(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val();
        //         } else {
        //             holder[site] = $(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val();
        //         }
        //     }
        // }
    });
    // console.log(holder);
    $('.toolCostDiv').hide();
    for (var prop in holder) {
        var selected = $("#site-id").val();
        var res = prop.split("site");
        //console.log(waferSiteId + '--'+selected);
        $('.toolCost' + prop).show();
        $('.tool' + prop + 'class').show();
        $('.' + prop + 'toolcost').text(holder[prop]);
        if (waferSiteId == res[1]) {
            var alltotalCost = parseFloat($('.' + prop + 'toolcost').text()) + parseInt($('.waferCostVal').val());
        }
        else {
            var alltotalCost = parseFloat($('.' + prop + 'toolcost').text());
        }
      
        $('.overallCostTool').show();
        var id_overall_cost = '#'+prop+'overallCostTool';
        $(id_overall_cost).text(alltotalCost);

    }
}
}
//$(document).on('click','.addRecipe,.showDependentClass',function(event){
//    if(event.target == event.currentTarget) {    
//         event.preventDefault();
//    
//    $(".common_parameter_process").val("");
//    $("#selectedRecipe").val($(this).find(".recipe-input-box:input").val());
//    $("#lotNumber").val($(this).closest('.lotTableContainer').find('.lotNumber').text());
//    $("#rowNumber").val($(this).parents('tr').index() + 1);
//    $("#userNote").val('');
//    
//    var recipesIds = $('input[name="recipe' + $(this).closest('.lotTableContainer').find('.lotNumber').text() + '[]"').map(function () {
//        return $(this).val();
//    }).get().filter(function (v) {
//        return v //!== '0'
//    });
//    var row = $(this).parents('tr').index();   
//    
//    $('#recipeOptionsModal #recipeIds').val(recipesIds);
//    $('#recipeOptionsModal #rowNumber').val(row);
//    $("#recipeOptionsModal").modal('show');
//    
//
//    // getRecipeTypeFilter($('input[name="recipe' + $(this).closest('.lotTableContainer').find('.lotNumber').text() + '[]"').map(function () {
//    //     return $(this).val();
//    // }).get().filter(function (v) {
//    //     return v //!== '0'
//    // }),$(this).parents('tr').index());
//     }
//     else
//     {         
//        
//        return true;
//        //child element clicked
//     }   
//});
//
//$(document).on('click','#suggest_btn_param',function(){
//    
//    $("#recipeOptionsModal").modal('hide');
//    var recipeIDs = $('#recipeOptionsModal #recipeIds').val();
//    var rows = $('#recipeOptionsModal #rowNumber').val();
//    setTimeout(function(){
//        getRecipeTypeFilter(recipeIDs,rows);
//    },1000)
//    
//    //$("#addRecipeModal").modal('show');
//    //return false;
//    
//});
//
//$(document).on('click','#suggest_btn_des',function(){
//    var recipeIDs = $('#recipeOptionsModal #recipeIds').val();
//    var rows = $('#recipeOptionsModal #rowNumber').val();
//    
//    var recipeIDs = $('#addRecipeByDes #recipeIds').val(recipeIDs);
//    var rows = $('#addRecipeByDes #rowNumber').val(rows);
//
//    $("#recipeOptionsModal").modal('hide');
//    setTimeout(function(){
//        $("#addRecipeByDes").modal('show');
//    },1000);
//    
//    
//    
//});
// $(document).on('click','[id^=ppv]',function(){
//     $('.chosen-container .default').val(' ');
// })
//$(document).on('click', '.addRecipe,.showDependentClass', function (event) {
$(document).on('click', '.addRecipe', function (event) {
    var obj = $(this);
    var css_class = (obj.attr('class'));
    if(css_class.includes('child_table_action')){
        return false;
    }
    if (event.target == event.currentTarget) {
        event.preventDefault();
        //console.log('here');
        $(".common_parameter_process").val("");
        var defaultsiteid = $("#site-id").val();
        var order_id = $("#order_id_val").val();
        $(".select_site").val(defaultsiteid).trigger('chosen:updated');
        $("#selectedRecipe").val($(this).find(".recipe-input-box:input").val());
        $("#lotNumber").val($(this).closest('.lotTableContainer').find('.lotNumber').text());
        $("#rowNumber").val($(this).parents('tr').index() + 1);
        $("#userNote").val('');
        // new recipe modal
        $(this).parents("tr").addClass("tr_clicked");
        var prev_recipe = getPrevSiblings();
        $.ajax({
            type: "post",
            url: base_url_admin + "Orders/ajax-get-recipe-modal-content",
            data: { prev_recipe: prev_recipe, siteId: defaultsiteid},
            dataType: 'html',
            async: false,
            success: function (data) {
                $('.recipemodalcontent').html('');
                $('.recipemodalcontent').html(data);
                $('[id^=ppv]').chosen({width: "100%",allow_single_deselect:true });
                $('.chosen-container .default').val(' ');                
            },
            error: function (jqXHR, textStatus, errorThrown) {
    
            }
        });
        
        //return false;

        var activeprocessArea = $('.parent-tabs').find('li.active').find('a').attr('data-id');
        getRecipeTypeFilter($('input[name="recipe' + $(this).closest('.lotTableContainer').find('.lotNumber').text() + '[]"').map(function () {
            return $(this).val();
        }).get().filter(function (v) {
            return v //!== '0'
        }), $(this).parents('tr').index(),activeprocessArea);
        var selected = 1; //default
        $.ajax({
            type: "post",
            url: base_url_admin + "Orders/ajax-get-site-based-tool",
            data: { siteId: selected, processType : activeprocessArea },
            success: function (data) {
                if (data) {
                    //console.log($(".inputhexid").html());
                    $(".inputhexid").html(data).trigger('chosen:updated');
                    $(".inputtoolname").html(data).trigger('chosen:updated');
    
                } else {
                    $(".inputhexid").html('').trigger('chosen:updated');
                    $(".inputtoolname").html('').trigger('chosen:updated');
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
    
            }
        });

    }
    else {
        return true;
        //child element clicked
    }

});

function getRecipeTypeFilter(recipeArray, rowIndex,activeprocessArea) {
    //console.log(rowIndex);
    //console.log(recipeArray,rowIndex);
    if (!$.isEmptyObject(recipeArray)) {
        //console.log("not empty");
//        $(".api-loading").show();
//        setTimeout(function () {
//            $(".api-loading").hide();
//        }, 30000);

        $.ajax({
            type: "post",
            url: base_url_admin + "Orders/ajax-recipe-type-filter",
            data: { recipeArray: recipeArray, rowIndex: rowIndex },
            beforeSend: function () {
                //                $('#loading').show();
            },
            success: function (data) {
                if (data) {
                    //console.log("Recipe type block:"+data);
                    if (data == 'FEOL') {
                        // $('.my-new-tabs a[data="1"]').trigger("click");
                        //$('.my-new-tabs a[data="2"]').trigger("click"); // load all tabs ajax
                        $('#tab_'+activeprocessArea).find('.my-new-tabs a[data="2"]').trigger("click"); // load only active tab ajax
                        /* -------- for transport tab ---------------*/
                        if(activeprocessArea == 0){
                            $('.parent-tabs a[href="#tab_0"]').trigger("click");
                        }
                        /* -------- for transport tab END---------------*/
                        $('.my-new-tabs a[data="0"]').attr({ 'data-toggle': "disable", href: "#disable" });
                    }
                    if (data == 'BEOL') {
                        $('#tab_'+activeprocessArea).find('.my-new-tabs a[data="2"]').trigger("click"); // load only active tab ajax
                        /* -------- for transport tab ---------------*/
                        if(activeprocessArea == 0){
                            $('.parent-tabs a[href="#tab_0"]').trigger("click");
                        }
                        /* -------- for transport tab END---------------*/
                        //$('.my-new-tabs a[data="2"]').trigger("click"); // load all tabs ajax
                        //                        $('.my-new-tabs a').attr({'data-toggle': "tab", href: "#subtab"});
                        setHrefForRecipeType();
                    
                    //    $('.my-new-tabs a[data="0"]').trigger("click");
                        $('.my-new-tabs a[data="1"]').attr({ 'data-toggle': "disable", href: "#disable" });
                    } 
                    //                    $(".new-radio-button :radio[data='FeolRecipe']").hide();
                } else {
                    //var reddd = $('#tab_'+activeprocessArea).attr('id');
                    //alert(reddd);
                    $('#tab_'+activeprocessArea).find('.my-new-tabs a[data="2"]').trigger("click"); // load only active tab ajax
                    /* -------- for transport tab ---------------*/
                    if(activeprocessArea == 0){
                        $('.parent-tabs a[href="#tab_0"]').trigger("click");
                    }
                    /* -------- for transport tab END---------------*/
                    //$('.my-new-tabs a[data="2"]').trigger("click"); // load all tabs ajax
                    //console.log("BEOL not exit");
                    //                    $('.my-new-tabs a').attr({'data-toggle': "tab", href: "#subtab"});
                    setHrefForRecipeType();
                    $('.my-new-tabs a[data="3"]').attr({ 'data-toggle': "tab", href: "#suggest_subtab" });
                }
                $('.toolnameshow').hide();
                $('.logicalRecipeShow').hide();
                $('.toolshow').show();
                $("#addRecipeModal").modal('show');
            },
            error: function (jqXHR, textStatus, errorThrown) {
                //                $('#loading').hide();
            }
        });
    } else {
        //console.log("empty");
        //        $('.my-new-tabs a').attr({'data-toggle': "tab", href: "#subtab"});
        setHrefForRecipeType();
        $("#addRecipeModal").modal('show');
    }
    $('.my-new-tabs a[data="3"]').attr({ 'data-toggle': "tab", href: "#suggest_subtab" });
}

function setHrefForRecipeType() {
    $('.my-new-tabs a[data="0"]').attr({ 'data-toggle': "tab", href: "#subtab" });
    $('.my-new-tabs a[data="1"]').attr({ 'data-toggle': "tab", href: "#subtab" });
}
$(document).on("hidden.bs.modal", '#addRecipeModal', function () {
    //$($($("ul.parent-tabs li.active").find('a').attr('href'))).find("select").val('').change();
    //$($($("ul.parent-tabs li.active").find('a').attr('href'))).find("select").val('').trigger('chosen:updated');
    $("ul.parent-tabs li").each(function () {
        var site_suggest = $($($(this).find('a').attr('href'))).find('select[name="suggest_site"]').val();
        $($($(this).find('a').attr('href'))).find("select").val('').trigger('chosen:updated');
        $($($(this).find('a').attr('href'))).find('select[name="suggest_site"]').val(site_suggest).trigger('chosen:updated');

        //var site_suggest = $($($(this).find('a').attr('href'))).find('select[name="suggest_site"]').val();
        //$($($(this).find('a').attr('href'))).find("select").val('').trigger('chosen:updated');
        //$($($(this).find('a').attr('href'))).find('select[name="suggest_site"]').val(site_suggest).trigger('chosen:updated');

    })
});

$(document).on('click', '.removeLotbtn', function () {
    checkReorder();
    var $totalLots = $(".lotTableContainer").length;
    var $removeLotNumber = $(this).parents(".tableActionBar").find('.lotNumber').text();
    if ($totalLots == $removeLotNumber) {
        //console.log("Last lot");
        $(this).closest(".lotTableContainer").remove();
        correctLotNumbers();
    } else {
        $(this).closest(".lotTableContainer").remove();
        correctLotNumbers();
        for (var $i = parseInt($removeLotNumber); $i < parseInt($totalLots); $i++) {
            //console.log("Loop:-", $i);
            changeSlotIndexingOnDragDrop($i);
        }

    }
    $(".page_ready").val("");
    updateOrderCost();
});

$(document).on('click', '.addLotRow', function () {
   
    var obj = $(this);
    var css_class = (obj.attr('class'));
    if(css_class.includes('child_table_action')){
        return false;
    }
    checkReorder();
    var $tr = $(this).closest('tr');
    var $lotNumber = $(this).parents('.lotTableContainer').find('.lotNumber').text();
    var role = $('#user_role_id').val();
    //var html = (role == 3) ? '':'<img src="' + base_url + 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion"></img>';
    var html = '<img src="' + base_url + 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';
    //    var $rowCount = $(this).parents('tbody').find('tr').length + 1;
        var $clickedRowNubmer = $tr.index() + 1;
    var $clone = $tr.clone();
    //$clone.find('.addRecipe').html('<input name="recipe' + $lotNumber + '[]" class="recipe-input-box" value="0" type="hidden"><input name="note' + $lotNumber + '[]" class="note-input-box" value="0" type="hidden">Add Recipe');
    $clone.find('.addRecipes').html('<span class="drag-icon"></span><input name="recipe' + $lotNumber + '[]" class="recipe-input-box" value="0" type="hidden"><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i>'+ html +'<!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i><span id="textbox" class="boxtext" title="Add Recipe Suggestion">Add Recipe</span--><input type="hidden" name="site' + $lotNumber + '[]" class="site-input-box" value="0"/>');
    $clone.find('.textbox').html('');

    //$clone.find('.siteCheckbox').prop('disabled', false);
    $clone.find('input:enabled:checkbox').prop('checked', true);
    $clone.find('td:eq(1)').html('<span class="emptyrecipe">-------</span><input name="note' + $lotNumber + '[]" autocomplete="off" class="form-control note-input-box" value="0" type="hidden"><div class="SuggestNote"></div>');
    $clone.find('.tool_hex_id').html('');
    $clone.find('.tool_name').html('');
    $clone.find('.logicalRecipe').html('');
    $clone.find('.tool-cost:input[name="tool_cost' + $lotNumber + '[]"]').val('');
    $clone.find('#tool-cost-total').html('');
    $clone.find('.tool-cost').removeAttr("readonly");
    $clone.removeClass("readonly");
    $clone.removeAttr("data-site");
    var $j = 1;
    for ($i = 1; $i <= 25; $i++)
    {
        var $lotNumber = $(this).parents('.lotTableContainer').find('.lotNumber').text();
        // console.log(lotNumber);
        // console.log('#slotEnableDisable_' + $i);
       
        if ($(this).parents('.lotTableContainer').find('#slotEnableDisable_' + $i).is(":checked")){
            //console.log('yes');
            //console.log('slot' + $i + '[' + $lotNumber + '][' + $clickedRowNubmer + ']');
            $clone.find('.siteCheckbox:input[name="slot' + $i + '[' + $lotNumber + '][' + $clickedRowNubmer + ']"]').prop('disabled', false);
            $clone.find('input:enabled:checkbox').prop('checked', true);
        }else{
            //console.log('no');
        }
        $j++;

    }
    $clone.find('.slotCheckbox').removeClass('siteCheckbox');
    $clone.find('.tool-cost').show();
    $clone.find('.checkUncheckRow').show();
    $clone.find('.copyLotRow').show();
    

    //    for ($i = 1; $i <= 25; $i++)
    //    {
    //        $clone.find('.slotCheckbox:input[name="slot' + $i + '[' + $lotNumber + '][' + $clickedRowNubmer + ']"]').attr('name', "slot" + $i + "[" + $lotNumber + "][" + $rowCount + "]");
    //    }
        
    $tr.after($clone);
    changeSlotIndexing($lotNumber);
    createTables($(this));

});
$(document).on("click", ".child_table_action", function (e) {
    e.preventDefault();
    swal({
        text: "You can only make changes in the first lot.",
        icon: "warning",
    });
    return false;
    //alert("There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.");   
});
$(document).on("click", ".child_table_checkbox", function (e) {
   
    e.preventDefault();
    swal({
        text: "You can only make changes in the first lot.",
        icon: "warning",
    });
    return false; 
});
$(document).on('click', '.checkUncheckRow', function () {
    var obj = $(this);
        
    var css_class = (obj.attr('class'));
    if(css_class.includes('child_table_action')){
        return false;
    }
    if ($(this).closest('tr').hasClass('uncheckAll')) {
        $(this).closest('tr').find('input:enabled:checkbox').prop('checked', true);
        $(this).closest('tr').removeClass('uncheckAll');
        var totalval = $(this).closest('tr').find('input[name^="slot"]:checked').length * $(this).closest('tr').find('.tool-cost').val();
        var tool_name = $(this).closest('tr').find('.tool_name').text();
        var rec_site_id = $(this).closest('tr').find('.rec_site_id').val();
        var siteid = $('#site-id').val();
        if (siteid != '3') {            //alert('3rsdfv')
            $(this).closest('tr').find('#tool-cost-total').html(totalval);
        }
    } else {
        $(this).closest('tr').find('input:checkbox').prop('checked', false);
        $(this).closest('tr').addClass('uncheckAll');
        $(this).closest('tr').find('#tool-cost-total').html(0);
    }
    createTables($(this));
    var siteid = $('#site-id').val();
    if (siteid == '3') {
        lotTableeuvtime()
    }
});

$(document).on('click', '.checkUncheckWaferRow', function () {
    var obj = $(this);
    var css_class = (obj.attr('class'));
    if(css_class.includes('child_table_action')){
        return false;
    }
    if ($(this).closest('tr').hasClass('uncheckAll')) {
        $(this).closest('tr').find('input:checkbox').prop('checked', true).trigger('click');
        $(this).closest('tr').removeClass('uncheckAll');
    } else {
        $(this).closest('tr').find('input:checkbox').prop('checked', false).trigger('click');
        $(this).closest('tr').addClass('uncheckAll');
    }
    createTables($(this));
    var siteid = $('#site-id').val();
    if (siteid == '3') {
        lotTableeuvtime()
    }
});
$(document).on('change', '.waferInputBox', function () {
    checkReorder();
    createTables($(this));
});

$(document).on('click', '.copyLotRow', function () {
    var obj = $(this);
    var css_class = (obj.attr('class'));
    if(css_class.includes('child_table_action')){
        return false;
    }
    checkReorder();
    var $tr = $(this).closest('tr');
    var $lotNumber = $(this).parents('.lotTableContainer').find('.lotNumber').text();
    var $clone = $tr.clone();
    $clone.find('.tool-cost').removeAttr("readonly");
    $clone.removeAttr("data-site");
    $tr.after($clone);
    changeSlotIndexing($lotNumber);
    $(".page_ready").val("");
    updateOrderCost();
    createTables($(this));
});

$(document).on('click', '.copyLotRowTool', function () {
    $('.tool_hexid').chosen('destroy');
    var $tr = $(this).closest('tr');
    var $clone = $tr.clone();
    $clone.find('.tool-cost').removeAttr("readonly");
    $clone.removeAttr("data-site");
    $clone.find('td:eq(1) select').val($tr.children('td:eq(1)').children('select').find(":selected").val());
    $clone.find('td:eq(0) select').val($tr.children('td:eq(0)').children('select').find(":selected").val());
   
    $tr.after($clone);
    //$('tr.data-wrapper:last select').chosen();
    $('.chosen-select').chosen({ width: "100%", search_contains: true });
    $(".page_ready").val("");
    updateOrderCost();
    updateOrderCostTool();
    
});

$(document).on('click', '.addLotRowTool', function () {
    //alert("hi");
    $('.tool_hexid').chosen('destroy');
    var $tr = $(this).closest('tr');
    var $clone = $tr.clone();
    var selected_site = $("#site-id").val();
    var page = ($('#cost_cal_add_page').val() == "add") ? 'add' : 'edit';
    $.ajax({
        type: "post",
        url: base_url + "/admin/cost-calculator/ajaxGetToolBySite",
        data: 'id=' + selected_site + '&page=' + page,
        dataType: 'json',
        async: false,
        success: function (data) {
            
            if (data.msg == 'Success') {

                $clone.html("");
                $clone.html(data.html);
                $tr.after($clone);
                $('.chosen-select').chosen({ width: "100%", search_contains: true });
                updateOrderCostTool();
                //$(".tool_column").html("");
                //$(".tool_column").html(data.html);
                //$(".wafer_type_visibility").hide();
            }
            else {
                //$('#detailprocess tbody').html("");
                //$('#detailprocess tbody').html("<h4>No tools found<h4>");

                 $clone.html("");
                 $clone.html(data.html);
                $tr.after($clone);
                $('.chosen-select').chosen({ width: "100%", search_contains: true });
                updateOrderCostTool();
            }
        }
    });
});


$(document).on('click', '.removeLotRow', function () {
    var obj = $(this);
    var css_class = (obj.attr('class'));
    if(css_class.includes('child_table_action')){
        return false;
    }
    checkReorder();
    var $element = $(this).parents('tbody');
    if ($(this).parents('tbody').find('tr').length > 1) {
        if ($(this).parents('tr').index() + 1 == $(this).parents('tbody').find('tr').length) {
            //console.log("index change not required");
            $(this).parents('tr').remove();
        } else {
            //console.log("index change required");
            var $lotNumber = $(this).parents('.lotTableContainer').find('.lotNumber').text();
            $(this).parents('tr').remove();
            changeSlotIndexing($lotNumber);
        }
        $(".page_ready").val("");
        updateOrderCost();
        updateOrderCostTool();
        createTables($element);

    } else {
        swal({
            text: "You can not delete last row.",
            icon: "error",
        });
        //alert('You can not delete last row.');
    }
});

$(document).on('click', '.removeLotRowTool', function () {
    if ($(this).parents('tbody').find('tr').length > 1) {
        $(this).parents('tr').remove();
        $(".page_ready").val("");
        updateOrderCost();
        updateOrderCostTool();
    } else {
        swal({
            text: "You can not delete last row.",
            icon: "error",
        });
        //alert('You can not delete last row.');
    }
});
$(document).on('click', '.add_comm_date', function (e) {
    e.preventDefault();
    var id = $(this).attr('data-id');
    $('#addDateModal').modal('show');
    $('#id_for_comm_date').val(id);
    $("#committed_delivery_date").on("focus", function() {
        $(this).attr("autocomplete", "off");
      });

    
});
$(document).on('click', '.add_order_owner', function (e) {
    e.preventDefault();
    var id = $(this).attr('data-id');
    $('#addOwnerModal').modal('show');
    $('#id_for_owner').val(id);
    
});

function checkMTF501(recipe_id){

    var totalchecked = $('#g-1').find('thead').find('.slotEnableDisable:checked').length;
    if(totalchecked % 2 != 0){
        if (recipe_id != 'undefined' && recipe_id != 0) {
            $.ajax({
                type: "post",
                url: base_url + "/admin/orders/checkToolHexId",
                data: 'recipeid=' + recipe_id,
                success: function (data) {
                    // console.log('sss',data)
                   if(data == 'not_allowed_odd_wafers'){
                    swal({
                        text: "Wafer cannot be Odd number, if Tool Hex Id is MTF501 or MTF501a.",
                        icon: "Error",
                    });
                    return false;
                   } 
                    
                }
            })
        }

    }

}

$(document).on('click', '#selectRecipe_btn', function () {
    checkReorder();
    //    console.log($('input[name=recipeId]:checked').val());
    //    console.log($('input[name=recipeId]:checked').closest("label").text());
    //    console.log($("#lotNumber").val());
    var recipeHTML = '';


    if ($('input[name=recipeId]:checked').length > 0) {
        var id = $('input[name=recipeId]:checked').attr('id');
        var recipeid = $('input[name=recipeId]:checked').attr('recipeid');
        var siteid = $('input[name=recipeId]:checked').attr('site_id');
        var rowNumber = $("#rowNumber").val() - 1;
        var recipetype = $('input[name=recipeId]:checked').attr('data');
        var flag = '';
        var recipe_type = '';
        var pageval = $('#cost_cal_page').val(); 
      
        
        // Gurpreet code check tool hex id if not mtf501
        // var totalchecked = $('#g-1').find('thead').find('.slotEnableDisable:checked').length;
        // if(totalchecked % 2 != 0){
     
        //     var hex_id = $('input[name=recipeId]:checked').attr('data-hex_id');
        //     var hex_id = hex_id.substring(0, 6);
        //     var matchedhexid = 'MTF501';
        //     if(matchedhexid == hex_id){
        //         swal({
        //             text: 'Recipies wth Tool "MTF501 and MTF501*" are not allowed on odd number # of wafers',
        //             icon: 'warning',
        //         });
        //         return false;
        //     }
        // }

        if (id != 'undefined' && rowNumber != 'undefined') {
            addToolHexId(id, rowNumber);
        }
        var role = $('#user_role_id').val();
        //var html = (role == 3) ? '' : '<img src="' + base_url + 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion"></img>';
        var html = '<img src="' + base_url + 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';
        //alert(rowNumber);
        if (recipetype != "") {
            if (recipetype == "BothRecipe") {
                flag = "F/B";
                recipe_type = 'Feol & Beol Recipe';
            } else if (recipetype == "FeolRecipe") {
                flag = "F";
                recipe_type = 'Feol Recipe';
            } else {
                flag = "B";
                recipe_type = 'Beol Recipe';
            }
        }
        recipeHTML = $('input[name=recipeId]:checked').next("label").clone();
        recipeHTML.find('span').remove();
        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(0)').html('<span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" >'+ html +'<!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i><span id="textbox" class="boxtext" title="Add Recipe Suggestion"> Add Recipe</span--><input type="hidden" name="site' + $("#lotNumber").val() + '[]" class="site-input-box" value="site' + $('input[name=recipeId]:checked').attr('site_id') + '"/><input name="recipe' + $("#lotNumber").val() + '[]" class="recipe-input-box" value="' + $('input[name=recipeId]:checked').val() + '" data="' + $('input[name=recipeId]:checked').attr('data') + '" type="hidden"></div>');
        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(1)').html('<div class="recipe-help-tip"><span>' + flag + '</span><p>' + recipe_type + '</p></div><div class="showDependentClass">' + recipeHTML.html() + '</div><div class="SuggestNote"></div><input name="note' + $("#lotNumber").val() + '[]" autocomplete="off" class="form-control note-input-box" value="' + $('#userNote').val() + '" type="hidden">');
        //$(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(1)').html("");
        if (pageval == "active") { 
            if ($(".lotTableContainer").find('.tool-cost').attr('name')) {
                $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(3)').html('<input name="tool_cost' + $("#lotNumber").val() + '[]" class="tool-cost" value="' + $('input[name=recipeId]:checked').attr('toolcost') + '" size="1">');
            }
        }
        else {
            if ($(".lotTableContainer").find('.tool-cost').attr('name')) {
                $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(27)').html('<input name="tool_cost' + $("#lotNumber").val() + '[]" class="tool-cost" value="' + $('input[name=recipeId]:checked').attr('toolcost') + '" size="1">');
            }
        }
        if ($(".lotTableContainer").find('#tool-cost-total').attr('class')) {
            var checkCount = $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') input[name^="slot"]:checked').length;
            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(30)').html($('input[name=recipeId]:checked').attr('toolcost') * checkCount);
            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(31)').html(recipeid);
        }

        $("#addRecipeModal").modal('hide');
         
        
        
        /** This code will only work if row was updated from Transport to site to Normal Recipe */
         
        var tr = $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ')');
        if(tr.find('.checkUncheckRow').is(":hidden")){
            tr.find('.checkUncheckRow').show();
            tr.find('.copyLotRow').show();
            tr.find('.tool-cost').show();
            tr.removeAttr('data-site');
            var lotNumber = $("#lotNumber").val();
            for (var i = 1; i <= 25; i++) {
                $('input[name="slot' + i + '[' + lotNumber + '][' + (rowNumber + 1) + ']"]').removeClass("siteCheckbox");
                
                if ($('#slotEnableDisable_' + i).prop('disabled')){
                    $('input[name="slot' + i + '[' + lotNumber + '][' + (rowNumber + 1) + ']"]').prop('disabled', true);
                }else{
                    if ($('#slotEnableDisable_' + i).is(":checked")){
                        $('input[name="slot' + i + '[' + lotNumber + '][' + (rowNumber + 1) + ']"]').prop('disabled', false).prop('checked',true);
                    }else{
                        $('input[name="slot' + i + '[' + lotNumber + '][' + (rowNumber + 1) + ']"]').prop('disabled', true);
                    }
                }
    
            }
            // console.log('Site to normal recipe change')
        }else{
            // console.log(' normal recipe selected')

        }        
        /** //This code will only work if row was updated from Transport to site to Normal Recipe */
        $(".page_ready").val("");
        updateOrderCost();
        createTables(tr);
    } else {
        swal({
            text: "Please select recipe.",
            icon: "warning",
        });
        //alert('Please select recipe.');
    }
});

function addToolHexId(id, rownumber) {
    var pageval = $('#cost_cal_page').val();
    if (id != 'undefined' && id != 0 && rownumber != 'undefined') {
        $.ajax({
            type: "post",
            url: base_url + "/admin/orders/getToolHexId",
            data: 'recipeid=' + id + '&' + 'rouwnumber=' + rownumber + '&lotNumber=' + $("#lotNumber").val(),
            dataType: 'json',
            success: function (data) {
                if (data.status != "error") {
                   
                    if ($(".lotTableContainer").find('.tool_hex_id')) {
                        if (pageval == "active") { 
                            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + data.rownumber + ') td:eq(4)').html(data.status);
                            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + data.rownumber + ') td:eq(5)').html(data.tool_name);
                        }
                        else {
                            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + data.rownumber + ') td:eq(28)').html(data.status);
                            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + data.rownumber + ') td:eq(29)').html(data.tool_name);
                        }
                        
                    }

                } else {
                    if ($(".lotTableContainer").find('.tool_hex_id')) {
                        if (pageval == "active") {  
                            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + data.rownumber + ') td:eq(4)').html('');
                            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + data.rownumber + ') td:eq(5)').html('');
                        }
                        else {
                            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + data.rownumber + ') td:eq(28)').html('');
                            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + data.rownumber + ') td:eq(29)').html('');
                        }
                        
                    }

                }
                if (data.site_id == 3){
                    lotTableeuvtime()
                    lot_and_wafer_cost()
                }
                
            }
        });
    };

}
$(document).on('change', '.tool_hexid', function (e) {
    var selected = $(this).find('option:selected');
    var cost = selected.data('cost');
    $(this).closest('td').next('td').find('input').val(cost);
    updateOrderCostTool();
    
});
$(document).on('click', '#addRecipe_group', function (e) {
    e.preventDefault();
    var order_id = $('#orderId').val();
    if ($('input[name=groupname]').val() == '') {
        swal({
            text: "Please add group name.",
            icon: "warning",
        });
        //alert('Please add group name.');
    } else if ($('#groupDes').val() == '') {
        swal({
            text: "Please add group description.",
            icon: "warning",
        });
        //alert('Please add group description.');
    } else {
        var groupName = $('input[name=groupname]').val();
        var groupDes = $('#groupDes').val();
        $.ajax({
            type: "post",
            url: base_url + "/admin/recipeGroups/add/" + order_id,
            data: 'groupname=' + groupName + '&' + 'groupDes=' + groupDes,
            dataType: 'json',
            success: function (data) {
                if (data.msg == 'Success') {
                    $("#addRecipeModal").modal('hide');

                    setTimeout(function () {
                        swal({
                            text: "Recipe Group Added Successfully.",
                            icon: "success",
                        })
                            .then(function (value) {
                                location.reload();
                            });
                        //alert('Recipe Group Added Successfully.');
                        //location.reload();
                    }, 1000);

                } else {
                    swal({
                        text: "Unable to add Recipe Group.",
                        icon: "warning",
                    });
                    //alert('Unable to add Recipe Group.');
                }
            }
        });
    }
});
$(document).on('click', '.view-group', function () {
    var recipeGroupId = $(this).attr('id');

    $.ajax({
        type: "post",
        url: base_url + "/admin/orders/orderRecipeView/" + recipeGroupId,
        //data: 'groupname=' + groupName + '&' + 'groupDes=' + groupDes, 
        dataType: 'json',
        success: function (data) {
            if (data.recipeGroup == 'error') {
                //alert('Unable to add Recipe Group.');
                swal({
                    text: "Unable to view Recipe Group.",
                    icon: "warning",
                });
            } else {
                $("#viewRecipeModal").modal('show');

                $('#groupName').text(data.recipeGroup.groupname);
                $('#groupDesc').text(data.recipeGroup.group_description);
                $('#waferType').text(data.waferType);
                //console.log(data.recipeGroup);
                //console.log(data.groupRecipes);
                $('#groupRespies').html('');
                $.each(data.groupRecipes, function (key, val) {
                    // console.log(val);
                    $('#groupRespies').append(val.name + "<br>");
                })
                //console.log(data.recipeGroup.group_description);
            }
        }
    });
})

function checkMTF501(obj,chekced){
    var totalchecked = $('#g-1').find('thead').find('.slotEnableDisable:checked').length;
    
    if(totalchecked % 2 != 0){
     

        $('#g-1').find('tbody').find('.tool_hex_id').each(function() {
            
            var hex_id = $(this).text();
            var hex_id = hex_id.substring(0, 6);

            var matchedhexid = 'MTF501';
            if(matchedhexid == hex_id){
                swal({
                    text: 'Lot Includes Recipies with Tool "MTF501 and MTF501*". Odd number # of wafers are not allowed in this case',
                    icon: 'warning',
                });
                if(chekced == 'unchecked'){
                    $(obj).prop('checked', false).change();
                }else{
                    $(obj).prop('checked', true).change();
                }

                return false;
            }

        });

    }

}

$(document).on('click', '.slotEnableDisable', function () {
    checkReorder();
    if ($(this).is(":checked")) {
        var chekced = 'unchecked';
    }else{
        var chekced = 'checked';
    }

    var obj = $(this);
    var css_class = (obj.attr('class'));
    if(css_class.includes('child_table_action')){
        return false;
    }
    //checkMTF501(obj,chekced);
    // checkReorder();
   //var len= $(this).closest('.lotTableContainer').find('child_table_action').length;
    //{
    //    var lotNumber  = $(this).closest('.lotTableContainer').find('.lotNumber').text();
    //    var tableBody = $(this).parents('.lotTable').find('tbody');
    var discountIncludeArray = $('.discountIncludeArray').text().split(",");
    var discountWaferCount = $('.discountWaferCountValue').text();
    var thisIndex = $(this).attr('id').split('_');
    var discount = 0;
    var wafer_count_discount_case = $('.wafer_count_discount_case').text();
    var discountwafercount = [];
    if(wafer_count_discount_case != ""){
        var discountwafercount = JSON.parse(wafer_count_discount_case);
    }
    var selected = $("#site-id").val();
    //alert(thisIndex);
    //    var tableObject = $('<div/>').html($(this).closest('.lotTableContainer').html()).contents();
    //console.log(thisIndex);
    //console.log(tableObject.find('input[name="slot' + thisIndex[1] + '[]"]').val());

    if ($(this).is(":checked")) {
        $(this).closest('.lotTableContainer').find('input[name="wafer' + thisIndex[1] + '[]"]').attr('disabled', false);
        $(this).closest('.lotTableContainer').find('input[name^="slot' + thisIndex[1] + '["]').each(function () {
            //var data = $(this).closest('.lotTableContainer').find('input[name^="slot' + thisIndex[1] + '["]').closest('tr').find('input[name^="slot"]:checked').length;
            //alert(data);
            //var totalval = $(this).closest('tr').find('input[name^="slot"]:checked').length * $(this).closest('tr').find('.tool-cost').val();
            //$(this).closest('tr').find('#tool-cost-total').val(totalval);
            //$(this).prop('checked', false);
            if(!$(this).hasClass("siteCheckbox")) $(this).attr('disabled', false).prop('checked', true);
        });
    } else {
        $(this).closest('.lotTableContainer').find('input[name^="slot' + thisIndex[1] + '["]').each(function () {
            var suggestRecipe = $(this).closest('.readonly').length;
            if(!$(this).hasClass("siteCheckbox")) $(this).attr('disabled', true).prop('checked', false);
        });
        $(this).closest('.lotTableContainer').find('input[name="wafer' + thisIndex[1] + '[]"]').attr('disabled', true);
    }
    $(this).closest('.lotTableContainer').find('tbody tr').each(function () {
        var site = $(this).find('.site-input-box').val();
        
        if (typeof site !== "undefined") {
        var siteid = site.split("site");
        var data = $(this).find('input[name^="slot"]:checked').length;
        var data1 = $(this).closest('.lotTableContainer').find('input[name^="enabledslots"]:checked').length;
        if(data1 >= discountWaferCount ) {
            discount = 1;
        }
        /** commented as all tia recipes will get discount */
        //if ((jQuery.inArray(selected, discountIncludeArray) > -1) && (jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount ==  1 && discountwafercount[siteid[1]] != 'undefined'){
       if ((jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount ==  1 && discountwafercount[siteid[1]] != 'undefined'){
            var totalval = discountwafercount[siteid[1]] * $(this).find('.tool-cost').val();
        }else{
            var totalval = data * $(this).find('.tool-cost').val();            
        }

        var tool_name = $(this).find('.tool_name').text();
        var rec_site_id = $(this).find('.rec_site_id').val();
            var siteid = $('#site-id').val();
            if (siteid != '3') {                       // alert('cvbt')
            $(this).find('#tool-cost-total').html(totalval);
        }
        //alert(data);
    }
    });
    $(".page_ready").val("");
    updateOrderCost();
    createTables($(this));
//}
});

$(document).on('change', '.inputPramDropDown', function (event) {
    event.preventDefault();
    
    var selected = $(this).parents('.my-new-panel').find(".select_site").val();
    var select_recipe_type = $(this).parents('.my-new-panel').find(".select_recipe_type").val();
    //var selected = $('.select_site').val();
    var japan_id = $('#japan_id').val();
    var res = japan_id.split(",");
        
    if (jQuery.inArray(selected, res) !== -1) {
        inputrecipeid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputrecipeid").val();
        inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputtoolname").val();
    } else {
        inputrecipeid = '';
        inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
    }   
    
    //console.log('.inputPramDropDown'); 
    //console.log($($("ul.parent-tabs li.active").find('a').attr('href'))); 
    inputPramDropDownValues = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    select_site = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_site").val();
    select_recipe_type = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_recipe_type").val();
    //inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
    searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'), '', inputhexid, select_site, select_recipe_type,inputrecipeid);
});

$(document).on('change', '.select_recipe_type', function (event) {
    event.preventDefault();
    var selected = $(this).val();
    var selectedSite = $('.select_site').val();
    var japan_id = $('#japan_id').val();
    //console.log(japan_id+'hey');
    var res = japan_id.split(",");
    if (selected == 1) {
        $('.toolshow').hide();
        $('.toolnameshow').hide();
        $('.processPramValue').hide();
        $('.logicalRecipeShow').hide();
        inputhexid = '';
        inputrecipeid = '';
    } else {
        if (jQuery.inArray(selectedSite, res) !== -1) {
            $('.toolshow').hide();
            $('.toolnameshow').show();
            inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputtoolname").val();
            $('.logicalRecipeShow').show();
            inputrecipeid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputrecipeid").val();
        } else {
            $('.toolnameshow').hide();
            $('.toolshow').show();
            $('.logicalRecipeShow').hide();
            inputrecipeid =  "";
            inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
        }
        $('.processPramValue').show();
    }
    inputPramDropDownValues = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    select_site = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_site").val();
    select_recipe_type = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_recipe_type").val();
    //inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
    searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'), '', inputhexid, select_site, select_recipe_type,inputrecipeid);
});

$(document).on('change', '.select_site', function (event) {
    event.preventDefault();
    var selected = $(this).val();
    $("#loading").show();
    $('.api-loading').show();
    
    $.ajax({
        type: "post",
        url: base_url_admin + "Orders/ajax-get-recipe-modal-content",
        data: { siteId: selected },
        dataType: 'html',
        async: false,
        beforeSend: function () {
            $("#loading").show();
            $('.api-loading').show();
        },
        success: function (data) {
            $('.recipemodalcontent').html('');
            $('.recipemodalcontent').html(data);
            $('[id^=ppv]').chosen({ width: "100%", allow_single_deselect: true });
            $('.chosen-container .default').val(' ');
            $('.api-loading').hide();
            $('#loading').hide();
            var select_recipe_type = $(this).parents('.my-new-panel').find(".select_recipe_type").val();
            var select_process_type = $("ul.parent-tabs li.active").find('a').attr('data-id');
            var japan_id = $('#japan_id').val();
            //console.log(japan_id+'hey');
            var res = japan_id.split(",");
            if (select_recipe_type == 1) {
                $('.toolshow').hide();
                $('.logicalRecipeShow').hide();
                $('.toolnameshow').hide();
                inputhexid = '';
                inputrecipeid = '';
            } else {
                if (jQuery.inArray(selected, res) !== -1) {
                    $('.toolshow').hide();
                    $('.toolnameshow').show();
                    $('.logicalRecipeShow').show();
                    inputrecipeid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputrecipeid").val();
                    inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputtoolname").val();
                } else {
                    $('.toolnameshow').hide();
                    $('.toolshow').show();
                    $('.logicalRecipeShow').hide();
                    inputrecipeid = "";
                    inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
                }
            }


            inputPramDropDownValues = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputPramDropDown").map(function () {
                return $(this).val();
            }).get();
            select_site = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_site").val();
            select_recipe_type = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_recipe_type").val();
            
            $("#loading").show();
            $('.api-loading').show();
            searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'), '', inputhexid, select_site, select_recipe_type, inputrecipeid);
            $.ajax({
                type: "post",
                url: base_url_admin + "Orders/ajax-get-site-based-tool",
                data: { siteId: selected, processType: select_process_type },
                success: function (data) {
                    $('.api-loading').hide();
                    $('#loading').hide();
                    if (data) {
                        //console.log($(".inputhexid").html());
                        $(".inputhexid").html(data).trigger('chosen:updated');
                        $(".inputtoolname").html(data).trigger('chosen:updated');

                    } else {
                        $(".inputhexid").html('').trigger('chosen:updated');
                        $(".inputtoolname").html('').trigger('chosen:updated');
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {

                }
            });
        }
    });

    
});
// $('.select-custom').select2({
//         ajax: {
//             url: "http://localhost/world-wafer/admin/Orders/ajax-get-synonym-values/",
//             dataType: 'json'             
//         },
//         tags: true,
//         dropdownParent: $("#addRecipeModal")
//     });


// $('.param_container').each(function(){
//     var select = $(this).children('select').attr('id');
//     var select_id = '#'+select; 
//     var ptv = $(select_id).data('id');
//     var pp = $(select_id).data('attr');
    // $(select_id).chosen({ width: "100%", search_contains: true });
    // $(search_container_id+' input').keyup(function(){
    //         var term = $.trim($(this).val());
    //         var ptv = $(select_id).data('id');
    //         var pp = $(select_id).data('attr');
            
    //         //debugger;
    //         $.ajax({
    //             url: base_url_admin + "Orders/ajax-get-synonym-values" + "?ptv=" + ptv + "&pp=" + pp +"&name=" + term,
    //             dataType: "json",
    //             success: function (data) {
    //             console.log(term);
    //                  $(select_id).empty();
    //                  $.map(data, function (item) {
    //                      $(select_id).append('<option value="' + item.id + '">' + item.name + '</option>');
    //                  });
    //                  $(select_id).trigger("chosen:updated");
    //                 $(search_container_id +' input').val(term);
    //             }
    //         });
    // });
    //});

$(document).on('change', '.inputhexid', function (event) {
    event.preventDefault();
    
    var selected = $(this).parents('.my-new-panel').find(".select_site").val();
    var select_recipe_type = $(this).parents('.my-new-panel').find(".select_recipe_type").val();
    //var selected = $('.select_site').val();
    var japan_id = $('#japan_id').val();
    var res = japan_id.split(",");
        
    if (jQuery.inArray(selected, res) !== -1) {
        inputrecipeid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputrecipeid").val();
    } else {
        inputrecipeid = '';
    } 
    
    // console.log('.inputPramDropDown'); 
    //console.log($($("ul.parent-tabs li.active").find('a').attr('href'))); 
    inputPramDropDownValues = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    select_site = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_site").val();
    select_recipe_type = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_recipe_type").val();
    inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
    searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'), '', inputhexid, select_site, select_recipe_type,inputrecipeid);
});
$(document).on('change', '.inputrecipeid', function (event) {
    event.preventDefault();
    
    var selected = $(this).parents('.my-new-panel').find(".select_site").val();
    var select_recipe_type = $(this).parents('.my-new-panel').find(".select_recipe_type").val();
    //var selected = $('.select_site').val();
    var japan_id = $('#japan_id').val();
    var res = japan_id.split(",");
        
    if (jQuery.inArray(selected, res) !== -1) {
        inputrecipeid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputrecipeid").val();
        inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputtoolname").val();
    } else {
        inputrecipeid = '';
        inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
    }   
    
    // console.log('.inputPramDropDown'); 
    //console.log($($("ul.parent-tabs li.active").find('a').attr('href'))); 
    inputPramDropDownValues = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    select_site = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_site").val();
    select_recipe_type = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_recipe_type").val();
    //inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
    searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'), '', inputhexid, select_site, select_recipe_type,inputrecipeid);
});
$(document).on('change', '.inputtoolname', function (event) {
    event.preventDefault();
    var selected = $(this).parents('.my-new-panel').find(".select_site").val();
    var select_recipe_type = $(this).parents('.my-new-panel').find(".select_recipe_type").val();
    //var selected = $('.select_site').val();
    var japan_id = $('#japan_id').val();
    var res = japan_id.split(",");
        
    if (jQuery.inArray(selected, res) !== -1) {
        inputrecipeid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputrecipeid").val();
    } else {
        inputrecipeid = '';
    } 
    // console.log('.inputPramDropDown'); 
    //console.log($($("ul.parent-tabs li.active").find('a').attr('href'))); 
    inputPramDropDownValues = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    select_site = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_site").val();
    select_recipe_type = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_recipe_type").val();
    inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputtoolname").val();
    searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'), '', inputhexid, select_site, select_recipe_type,inputrecipeid);
});

$(document).on('click', '#similar_recipe_show', function (event) {
    var selected = $('.select_site').val();
    var select_recipe_type = $(this).parents('.my-new-panel').find(".select_recipe_type").val();
    var japan_id = $('#japan_id').val();
    var res = japan_id.split(",");
    if (select_recipe_type == 1) {
        $('.toolshow').hide();
    } else {
        if (jQuery.inArray(selected, res) !== -1) {
            $('.toolshow').hide();
        } else {
            $('.toolshow').show();
        }
    }

    //    if(selected == japan_id){
    //        $('.toolshow').hide();
    //    }else{
    //        $('.toolshow').show();
    //    }
    event.preventDefault();
    //console.log('.inputPramDropDown'); 
    //console.log($($("ul.parent-tabs li.active").find('a').attr('href'))); 
    inputPramDropDownValues = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    select_site = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_site").val();
    select_recipe_type = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_recipe_type").val();
    inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
    searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'), 1, inputhexid, select_site);
});

$(document).on('click', '#clear_suggest', function (event) {
    event.preventDefault();
    var selected = $('.select_site').val();
    var japan_id = $('#japan_id').val();
    if (selected == japan_id) {
        $('.toolshow').hide();
    } else {
        $('.toolshow').show();
    }
    //console.log('.inputPramDropDown'); 
    // console.log($($("ul.parent-tabs li.active").find('a').attr('href'))); 
    inputPramDropDownValues = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    select_site = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_site").val();
    inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
    searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'), '', inputhexid, select_site);
});


$(document).on('click', '#suggest_tab', function (event) {
    event.preventDefault();
    var activetab = '';
    $('.tab-pane').each(function (i) {
        if ($(this).is('.active')) {
            if ($(this).attr("id") != "subtab") {
                var activetab = $(this).attr("id");
                $("#" + activetab + " ul.my-new-tabs li:nth-child(4) a").click();
            }
        }
    });
});


$(document).on('click', 'a[href="#subtab"]', function (event) {
    event.preventDefault();
    
//console.log("Hello testing");
    var selected = $(this).parents('.my-new-panel').find(".select_site").val();
    var select_recipe_type = $(this).parents('.my-new-panel').find(".select_recipe_type").val();
    //var selected = $('.select_site').val();
    var japan_id = $('#japan_id').val();
    var res = japan_id.split(",");


    if (select_recipe_type == 1) {
        $('.toolshow').hide();
        $('.processPramValue').hide();
        inputhexid = '';
        $('.logicalRecipeShow').hide();
        inputrecipeid =  "";
    } else {
        if (jQuery.inArray(selected, res) !== -1) {
            $('.toolshow').hide();
            $('.toolnameshow').show();
            $('.logicalRecipeShow').show();
            inputrecipeid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputrecipeid").val();
            inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputtoolname").val();
        } else {
            $('.toolnameshow').hide();
            $('.toolshow').show();
            $('.logicalRecipeShow').hide();
            inputrecipeid =  "";
            inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
        }
        $('.processPramValue').show();
    }
    //    if(selected == japan_id){
    //        $('.toolshow').hide();
    //    }else{
    //        $('.toolshow').show();
    //    }
    $(this).parents('.my-new-panel').find("#subtab").addClass('active');
    $(this).parents('.my-new-panel').find("#suggest_subtab").removeClass('active');
    $(".mar-left").show();
    $(".my-well").show();
    var inputPramDropDownValues = $(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    select_site = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_site").val();
    defaultsiteid = $("#site-id").val();
    
    select_recipe_type = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_recipe_type").val();
    //inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
    searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'), '', inputhexid, select_site, select_recipe_type,inputrecipeid);
    //    searchRecipe(inputPramDropDownValues,$(this).attr('data'),$("ul.parent-tabs li.active").find('a').attr('data-id'));
});
$(document).on('click', 'a[href="#suggest_subtab"]', function (event) {
    event.preventDefault();
    $(this).parents('.my-new-panel').find("#suggest_subtab").addClass('active');
    $(this).parents('.my-new-panel').find("#subtab").removeClass('active');
    $(".mar-left").hide();
    $(".my-well").hide();
});



$(document).on('click', '.parent-tabs li', function (event) {
    event.preventDefault();
    //console.log('hey');
    var selected = $('.select_site').val();
    var japan_id = $('#japan_id').val();
    $('.toolshow').show();
    //    if(selected == japan_id){
    //        $('.toolshow').hide();
    //    }else{
    //        $('.toolshow').show();
    //    }
    var activeProcessTypeId = $(this).find('a').attr('href');
    //console.log(activeProcessTypeId);
    inputPramDropDownValues = $(activeProcessTypeId).find(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    var selected = $(activeProcessTypeId).find('.select_site').val();
    var select_recipe_type = $(activeProcessTypeId).find(".select_recipe_type").val();
    var select_process_type = $("ul.parent-tabs li.active").find('a').attr('data-id');
    var res = japan_id.split(",");
    if (select_recipe_type == 1) {
        $('.toolshow').hide();
        $('.processPramValue').hide();
        inputhexid = '';
        $('.logicalRecipeShow').hide();
        inputrecipeid =  "";
    } else {
        if (jQuery.inArray(selected, res) !== -1) {
            $('.toolshow').hide();
            $('.toolnameshow').show();
            inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputtoolname").val();
            $('.logicalRecipeShow').show();
            inputrecipeid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputrecipeid").val();
        } else {
            $('.toolnameshow').hide();
            $('.toolshow').show();
            inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
            $('.logicalRecipeShow').hide();
            inputrecipeid =  "";
        }
        $('.processPramValue').show();
    }

    //    if(selected == japan_id){
    //        $('.toolshow').hide();
    //    }else{
    //        $('.toolshow').show();
    //    }
    select_site = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_site").val();
    defaultsiteid = $("#site-id").val();

    select_recipe_type = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_recipe_type").val();
    //inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
    searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'), '', inputhexid, select_site, select_recipe_type,inputrecipeid);
    $.ajax({
        type: "post",
        url: base_url_admin + "Orders/ajax-get-site-based-tool",
        data: { siteId: selected, processType : select_process_type },
        success: function (data) {
            if (data) {
                //console.log($(".inputhexid").html());
                $(".inputhexid").html(data).trigger('chosen:updated');
                $(".inputtoolname").html(data).trigger('chosen:updated');

            } else {
                $(".inputhexid").html('').trigger('chosen:updated');
                $(".inputtoolname").html('').trigger('chosen:updated');
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {

        }
    });
});

$(document).on('click', 'input[name="recipeId"]', function () {
    getRecipeNote($(this).val());
});

function getRecipeNote(recipeId) {
    if (recipeId != 0) {
        $.ajax({
            type: "post",
            url: base_url_admin + "Orders/ajax-get-recipe-note",
            data: { recipeId: recipeId },
            success: function (data) {
                if (data) {
                    $("#recipeNoteId").empty().html(data);
                } else {
                    $("#recipeNoteId").empty();
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {

            }
        });
    }
}

/** Function to add/remove class to find clicked tr */
$(document).on('click', '.addRecipe', function () {
    var obj = $(this);
    var css_class = (obj.attr('class'));
    if(css_class.includes('child_table_action')){
        return false;
    }
    //$('tr').removeClass("tr_clicked");
    $(this).parents("tr").addClass("tr_clicked");
    /** set previous transport site as default site */
    var prev_recipe = getPrevSiblings();
    if (!isNaN(prev_recipe) && prev_recipe > 0) {
        $(".select_site").val(prev_recipe).trigger('chosen:updated');
    }
    /** //set previous transport site as default site */
});
$('#addRecipeModal').on('hidden.bs.modal', function () {
    $('tr').removeClass("tr_clicked");
    $(".prevFinderTemp").removeClass("prevFinderTemp");
    $(".nextFinderTemp").removeClass("nextFinderTemp");
});

function getPrevSiblings() {
    $(".tr_clicked").prevAll('tr').addClass("prevFinderTemp");
    var prevArray = [];
    var i = 0;
    $('.prevFinderTemp').each(function (i) {
        var attr = $(this).attr('data-site');
        if (typeof attr !== 'undefined' && attr !== false) {
            prevArray[i] = attr;
            i++;
        }
    });
    var len = prevArray.length;
    var rData = 0;
    if (len > 0) {
        len = parseInt(len) - 1;
        rData = prevArray[len];
    }

    return rData;
}

function getNextSiblings() {
    $(".tr_clicked").nextAll('tr').addClass("nextFinderTemp");
    var nextArray = [];
    var i = 0;
    $('.nextFinderTemp').each(function () {
        var attr = $(this).attr('data-site');
        if (typeof attr !== 'undefined' && attr !== false) {
            nextArray[i] = attr;
            i++;
        }
    });
    var len = nextArray.length;
    var rData = 0;
    if (len > 0) {
        rData = nextArray[0];
    }
    return rData;
}
/** //Function to add/remove class to find clicked tr */

function searchRecipe(inputPramDropDownValues, method, parameterId, similar, inputhexid, site, recipe_type,inputrecipeid) {
    
   

    $('.parent-tabs li').attr("disabled", true);
    var selectedsiteid =  $('#site-id').val();
    var currentRequest = 'ToCancelPrevReq';
    var defaultsiteid = 0;
    
    if (similar == 1) {
        var url = base_url_admin + "Orders/ajax-search-similar-recipe";
    }
    else {
        var url = base_url_admin + "Orders/ajax-search-recipe";
    }
    //console.log(inputPramDropDownValues, method, parameterId);
    
    if (method == 3) {
        $(".mar-left").hide();
        $(".my-well").hide();
    }
    else {
        $(".mar-left").show();
        $(".my-well").show();
    }
    $(".transportAddMainDiv").hide();
    //$("#recipe-list-div").hide('Loading...');
    $("#recipe-list-div").empty();
    siteIDs = [];
    transport_site = 0;
    lastsiteID = [];
    if(parameterId == 0) {
        $(".transportAddMainDiv").show();
        $(".recipeAddMainDiv").hide();
        defaultsiteid = $("#site-id").val();
       
        var i = 0
        let rownumber = $("#rowNumber").val();
        let lotNumber = $("#lotNumber").val();
        /** commented Arvind's code 
           $("input[name='recipe" + lotNumber + "[]']").each(function () {
            let recipeVal = $(this).val();
            if (recipeVal.indexOf("transport_site") != -1) {
                siteVal = recipeVal.split("_");
                siteIDs[i] = siteVal[2];

            }
            i++;
        });


        lastsiteID[0] = siteIDs[rownumber - 2]; */

        var prev_recipe = getPrevSiblings();
        var next_recipe = getNextSiblings();

        ms_hide_array = ms_hide.split(",");

        /* Only select CRD after non-japan sites */
        if (prev_recipe>0){
            if (ms_hide_array.includes(prev_recipe)) {
                lastsiteID.push(ms_tia);
            }
        }else{            
            if (ms_hide_array.includes(defaultsiteid)) {                 
                lastsiteID.push(ms_tia);
            }
        }
        /* //Only select CRD after non-japan sites */
        
        
        if (prev_recipe > 0 && prev_recipe != defaultsiteid && next_recipe != defaultsiteid) {
            defaultsiteid = 0;
        }
        
        /** Show only CRD after TIA */
        if (!isNaN(prev_recipe) && prev_recipe > 0) {
            lastsiteID.push(prev_recipe);
            if (parseInt(prev_recipe) == parseInt(ms_tia)){                 
                for (var o = 0; o < ms_hide_array.length; o++){
                    lastsiteID.push(ms_hide_array[o]);
                } 
                  
            }           
        }
        /** //Show only CRD after TIA */

        

        if (!isNaN(next_recipe) && next_recipe > 0) {
            /** Remove next selected site from list */
            lastsiteID.push(next_recipe);
            /** //Remove next selected site from list */

            /** If next site is TIA show only CRD in list */
            if(parseInt(next_recipe)==parseInt(ms_tia)){
                for (var o = 0; o < ms_hide_array.length; o++) {
                    lastsiteID.push(ms_hide_array[o]);
                }
            }
            /** //If next site is TIA show only CRD in list */
        }

         



    }
    if (inputhexid === "undefined" || inputhexid == false) {
        var inputhexid = '';
    }

    if (site === "undefined" || site == false) {
        var site = '';
    }

    if (recipe_type === "undefined" || recipe_type == false) {
        var recipe_type = '';
    }
    
    if(inputrecipeid === "undefined" || inputrecipeid == false){
        var inputrecipeid = '';
    }
    var currentRequest = $.ajax({
        type: "post",
        url: url,
//        async: false,
        data: { inputPramDropDownValues: inputPramDropDownValues, method: method, parameterId: parameterId, recipeType: $(".my-new-tabs a[data-toggle='disable']").text(), inputhexid: inputhexid, site: site, recipe_type: recipe_type, recipeid: inputrecipeid, defaultsiteid: defaultsiteid, siteIDs: lastsiteID, selectedsiteid: selectedsiteid },
        beforeSend: function () {
            //alert('hey');
            $("#loading").show();
            if (currentRequest != 'ToCancelPrevReq' && currentRequest.readyState < 4) {
                //currentRequest.abort();
            }
        },
        success: function (data) {
            var current_urlll = window.location.href;
            if (data) {
//                if(parameterId == 0){
//                    $('.trasnporthide').show();
//                    $('.normalprocess').hide();
//                    $("#recipe-list-div-trasnsport").empty().html(data);
//                }else{
//                    $('.normalprocess').show();
//                    $('.trasnporthide').hide();
                    $("#recipe-list-div").empty().html(data);
                //}
                
            } else {
                var msg_to_show = (current_urlll.includes('admin/process-flow/edit') || current_urlll.includes('admin/process-flow/add')) ?'':', please use <b>Suggest Recipe Tab</b> to request new recipe';
                $("#recipe-list-div").empty().html('<p>Recipe not found' + msg_to_show+'.</p>');
            }
            $('.parent-tabs li').attr("disabled", false);
             $("#loading").hide();
        },
        error: function (jqXHR, textStatus, errorThrown) {

        }
    });
}

//$("#create-order-form").submit(function (event) {
//
//    var i = 1;
//    var j = 1;
//    $(".lotTableContainer").each(function () {
//        $(this).find('.recipe-input-box:input').attr('name', "recipe" + i + "[]");
//        for (j = 1; j <= 25; j++)
//        {
//            $(this).find('.slotCheckbox:input[name^="slot' + j + '"]').attr('name', "slot" + j + "[" + i + "][" + j + "][]");
//        }
//        i++;
//    }).promise().done(function () {
//        $("#create-order-form").submit();
////        $(this).unbind('submit').submit(); // continue the submit unbind preventDefault
//    });
//    return true;
//
//});

function changeSlotIndexing(lot) {
    var $j = 1;
    $(".lotNumber:contains(" + lot + ")").parents('.lotTableContainer').find('tbody tr').each(function () {
        $(this).find('.recipe-input-box:input').attr('name', "recipe" + lot + "[]");
        $(this).find('.note-input-box:input').attr('name', "note" + lot + "[]");
        $(this).find('.tool-cost:input').attr('name', "tool_cost" + lot + "[]");
        for ($i = 1; $i <= 25; $i++) {
            $(this).find('.slotCheckbox:input[name^="slot' + $i + '[' + lot + ']"]').attr('name', "slot" + $i + "[" + lot + "][" + $j + "]");
        }
        $j++;
    })
}
function createTables($element){
    //return true;
    var numItems = $('.child_table').length;
    // console.log(numItems);
    var rf = $('.child_table').parents('.lotTableContainer').remove();
    // if(rf > 0) {
    //     alert(rf);
    // }
    
    if(numItems !== undefined) {
      // alert($element);
        //console.log($element);
        for(var n=1; n<=numItems; n++){
            var clickedLotNumber = n+1;
           
            //var value = $('.tableActionBar').length + 1;
           // alert($element.length);
           var value = n + 1;
           //var clickedLotNumber = $element.parents('.tableActionBar').find('.lotNumber').text();
            var $tr = $element.parents('.lotTableContainer');
           /// alert($tr.length);
            //$(this).find('.tableActionBar').find('.uploadcsv').remove();
            //$(this).parents('.tableActionBar').find('.view_splits').remove();
            // console.log($tr);
           // alert(clickedLotNumber+'---'+value);
            var $clone = $tr.clone();
            $clone.find('.lotNumber').text('Lots ' + value);
            $clone.find('.recipe-input-box:input').attr('name', "recipe" + value + "[]");
            $clone.find('.note-input-box:input').attr('name', "note" + value + "[]");
            $clone.find('.tool-cost:input').attr('name', "tool_cost" + value + "[]");
            $clone.find('.tool_euv_time:input').attr('name', "imec_euv_time" + value + "[]");
            $clone.find('.site-input-box').attr('name', "site" + value + "[]");
            for ($i = 1; $i <= 25; $i++) {
                for ($j = 1; $j <= $clone.find('tbody tr').length; $j++) {
                    $clone.find('.slotCheckbox:input[name="slot' + $i + '[1][' + $j + ']"]').attr('name', "slot" + $i + "[" + value + "][" + $j + "]");
                }
            }
            for ($i = 1; $i <= 25; $i++) {
                //sconsole.log('hello');
                $clone.find('.slotEnableDisable:input[name="enabledslots' + $i + '[1]"]').attr('name', "enabledslots" + $i + "[" + value + "]");
            }
           
            
            if ($clone.find('.addLotbtn').length) {
                $clone.find('.addLotbtn').remove();
                
                $clone.find('.copyLotbtn').after(removeButtonHTML);
            }
            var rmvbtn = $clone.find('.removeLotbtn').length;
            //alert(rmvbtn);
            if(rmvbtn === 0){
                $clone.find('.copyLotbtn').after(removeButtonHTML);
            }
            //$("#tbl").find("input,button,textarea,select").attr("disabled", "disabled");
        
            $clone.find('.lotTable').addClass("child_table");
            $clone.find('.lotTable').find(".allactions").addClass("child_table_action");
            $clone.find('.lotTable').find(".addRecipes").addClass("child_table_action");
            $clone.find('.lotTable').find("textarea,select").attr("disabled", "disabled");
            $clone.find('.lotTable').find(".allactions a,i").prop('disabled', true);
        
            //$clone.find('.copyLotbtn').addClass("child_table_action");
           // $clone.find('.custom-check').addClass("child_table_checkbox");
            $clone.find('input[type=checkbox]').addClass("child_table_action");
            $clone.find('.checkUncheckRow').addClass("child_table_action");
            $clone.find('.removeLotRow').addClass("child_table_action");
            $clone.find('.addRecipe').addClass("child_table_action");
            $clone.find('.recipeiconn').remove();
            $clone.find('.drag-icon').addClass("child_table_action");
            $clone.find('.uploadcsv').remove();
            $clone.find('input[name^="tool_cost"]').prop('readonly', true);
            $clone.find('.waferInputBox').addClass("child_table_action");
            $clone.find('.waferInputBox').prop('readonly', true);
            //$tr.after($clone);
            $("#orderGraphicsContainerDiv").append($clone);
            correctLotNumbers();
            changeSlotIndexing(value);
            $(".page_ready").val("");
            updateOrderCost();

        }
    }
}
function changeSlotIndexingOnDragDrop(lot) {
    //alert(lot);
    var $j = 1;
    var $change = '';
    recipeOrderResult = false;
    $(".lotNumber:contains(" + lot + ")").parents('.lotTableContainer').find('table').each(function () {
        $change = lot;
        if ($(this).find('.slotCheckbox:input[name^="slot3"]').attr('name').substring(6, 8).replace(/\]/g, '') != lot) {
            $change = $(this).find('.slotCheckbox:input[name^="slot3"]').attr('name').substring(6, 8).replace(/\]/g, '');
        }
        //alert($change);
        for ($i = 1; $i <= 25; $i++) {
            //console.log('hellhkosss');
            $(this).find('.slotEnableDisable:input[name^="enabledslots' + $i + '[' + $change + ']"]').attr('name', "enabledslots" + $i + "[" + lot + "]");
        }
    });


    $(".lotNumber:contains(" + lot + ")").parents('.lotTableContainer').find('tbody tr').each(function () {
        //console.log($(this).find('.slotCheckbox:input[name^="slot3"]').attr('name').substring(6, 8).replace(/\]/g, ''));
        $change = lot;
        $(this).find('.recipe-input-box:input').attr('name', "recipe" + lot + "[]");
        $(this).find('.note-input-box:input').attr('name', "note" + lot + "[]");
        $(this).find('.tool-cost:input').attr('name', "tool_cost" + lot + "[]");
        if ($(this).find('.slotCheckbox:input[name^="slot3"]').attr('name').substring(6, 8).replace(/\]/g, '') != lot) {
            $change = $(this).find('.slotCheckbox:input[name^="slot3"]').attr('name').substring(6, 8).replace(/\]/g, '');
        }
        for ($i = 1; $i <= 25; $i++) {
            $(this).find('.slotCheckbox:input[name^="slot' + $i + '[' + $change + ']"]').attr('name', "slot" + $i + "[" + lot + "][" + $j + "]");
        }
        //        console.log($change);
        $j++;

    });
    //            .promise().done( function(){  recipeOrderResult = checkRecipeOrder(lot)});
    //    
    //    return recipeOrderResult;
}

function checkRecipeOrder(lot) {
    //    alert("FB of : "+ lot +" "+ $('input[name="recipe' + lot + '[]"').map(function () { return $(this).attr('data');}).get().filter(function (v) {return v !== "BothRecipe"}).join(''));
    if ($('input[name="recipe' + lot + '[]"').map(function () { return $(this).attr('data'); }).get().filter(function (v) { return v !== "BothRecipe" }).join('').indexOf('BeolRecipeFeolRecipe') !== -1) {
        //        alert('do not move');
        return true;
    }
    else {
        //        alert('move');
        return false;
    }
}

function correctLotNumbers() {
    var $i = 1;
    $(".lotNumber").each(function () {
        $(this).text($i);
        $i++;
    });
}

function validateEmail(sEmail) {
    var filter = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;
    if (filter.test(sEmail)) {
        return true;
    } else {
        return false;
    }
}
//BOC multi site 
$(document).on('click', '#transport-btn', function (e) {
    checkReorder();
    if($("input[name='transportSiteId']:checked").length>0){
        var transportSiteId = $("input[name='transportSiteId']:checked").val()
        var transportSiteName = $("input[name='transportSiteId']:checked").attr("data")
        var rowNumber = $("#rowNumber").val() - 1;
        var lotNumber = $("#lotNumber").val();
        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(0)').html('<span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i><input type="hidden" name="site' + $("#lotNumber").val() + '[]" class="site-input-box" value="0"/><input name="recipe' + $("#lotNumber").val() + '[]" class="recipe-input-box" value="transport_site_'+transportSiteId+'" type="hidden"></div>');
        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(1)').html('<div class="class="showDependentClass tran_to_site" rel="' + transportSiteId + '">'+ ' Transport to ' + transportSiteName+'</div><div class="SuggestNote"></div><input name="note' + $("#lotNumber").val() + '[]" autocomplete="off" class="form-control note-input-box" value="" type="hidden">');
        // console.log(lotNumber);
        // console.log(rowNumber);
        var tr = $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ')');
        tr.find('.checkUncheckRow').hide();
        tr.find('.copyLotRow').hide();
        tr.find('.tool-cost').hide();
        tr.find('.tool_hex_id').text("");
        tr.find('.tool_name').text("");
        tr.find('.tool-cost-total').text("");
        tr.find('.logicalRecipe').text("");
        tr.attr('data-site', transportSiteId);
        for(var i=1; i<=25; i++){
            $('input[name="slot'+i+'['+lotNumber+']['+(rowNumber+1)+']"]').addClass("siteCheckbox");
            $('input[name="slot'+i+'['+lotNumber+']['+(rowNumber+1)+']"]').attr('disabled', true).prop('checked', false);
 
        }
        createTables(tr);
        $("#addRecipeModal").modal('hide');
        $("#addRecipeByDes").modal('hide');
    }else{
        swal({
            text: "Please select site.",
            icon: "warning",
        });
    }
    
    
});
//EOD multi site

$(document).on('submit', '[id^="suggestRecipeForm"]', function (e) {

    var type = $(this).attr('class');

    if (type == 'SuggestRecipeNote') {

        var value = $(this).find(".recipeNote").filter(function () {
            return this.value != '';
        });

        if (value.length == 0) {
            swal({
                text: "Please add note.",
                icon: "warning",
            });
            //alert('Please add note.');
            return false;
        }

        e.preventDefault();
        //console.log($(this).serialize());
        var type = 'note';
        $.ajax({
            type: "post",
            url: base_url_admin + "Orders/ajax-suggest-recipe/" + type,
            dataType: 'json',
            data: $(this).serialize(),
            success: function (data) {

                if (data.id != "" && data.receipe_name == "") {
                    //                alert("Rceipe_id: "+data.id+"\nRrecipe name: "+data.receipe_name);
                    var rowNumber = $("#rowNumber").val() - 1;
                    $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(0)').html('<input name="recipe' + $("#lotNumber").val() + '[]" class="recipe-input-box" value="' + data.id + '" type="hidden"><input name="note' + $("#lotNumber").val() + '[]" autocomplete="off" class="note-input-box" value="' + data.userNote + '" type="hidden"><div class="showDependentClass">' + data.userNote + "</div>");
                    $("#addRecipeModal").modal('hide');
                    $("#addRecipeByDes").modal('hide');
                    var lotnumber = $("#lotNumber").val();
                    var elem  = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody');
                    //alert(elem);
                    createTables(elem);
                } else {
                    swal({
                        text: "Something went wrong, Please try again later.",
                        icon: "warning",
                    });
                    //alert('Something went wrong, Please try again later')  
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {

            }
        });

    } else {

        var value = $(this).find(".common_parameter_process").filter(function () {
            return this.value != '';
        });

        if (value.length == 0) {
            swal({
                text: "Please enter your suggest recipe.",
                icon: "warning",
            });
            //alert('Please enter your suggest recipe.');
            return false;
        }

        e.preventDefault();
        //console.log($(this).serialize());
        var type = 'complete';
        $.ajax({
            type: "post",
            url: base_url_admin + "Orders/ajax-suggest-recipe/" + type,
            dataType: 'json',
            data: $(this).serialize(),
            success: function (data) {
                if (data.id != "" && data.receipe_name != "") {
                    //              alert("Rceipe_id: "+data.id+"\nRrecipe name: "+data.receipe_name);
                    var recipetype = data.recipe_type;
                    var flag = '';
                    var recipe_type = '';
                    var recipe_type_data = '';
                    if (recipetype != "") {
                        if (recipetype == "2") {
                            flag = "F/B";
                            recipe_type = 'Feol & Beol Recipe';
                            recipe_type_data = "BothRecipe";
                        } else if (recipetype == "0") {
                            recipe_type_data = "FeolRecipe";
                            flag = "F";
                            recipe_type = 'Feol Recipe';
                        } else {
                            recipe_type_data = "BeolRecipe";
                            flag = "B";
                            recipe_type = 'Beol Recipe';
                        }
                    }
                    var role = $('#user_role_id').val();
                    //var html = (role == 3) ? '' : '<img src="' + base_url + 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion"></img>';
                    var html = '<img src="' + base_url + 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';
                    var rowNumber = $("#rowNumber").val() - 1;
                    $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(0)').html('<span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i>'+ html +'<!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i><span id="textbox" class="boxtext" title="Add Recipe Suggestion"> Add Recipe</span--><input type="hidden" name="site' + $("#lotNumber").val() + '[]" class="site-input-box" value="site' + data.site_id + '"/><input name="recipe' + $("#lotNumber").val() + '[]" class="recipe-input-box" value="' + data.id + '" data="' + recipe_type_data + '" type="hidden"></div>');
                    $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(1)').html('<div class="recipe-help-tip"><span>' + flag + '</span><p>' + recipe_type + '</p></div><div class="showDependentClass">' + data.receipe_name + '</div><div class="SuggestNote"></div><input name="note' + $("#lotNumber").val() + '[]" autocomplete="off" class="form-control note-input-box" value="' + data.userNote + '" type="hidden">');

                    //$(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(0)').html('<div class="recipe-help-tip"><span>'+flag+'</span><p>'+recipe_type+'</p></div><span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i>  <span id="textbox" class="boxtext" title="Add Recipe Suggestion"> Add Recipe</span><input name="recipe' + $("#lotNumber").val() + '[]" class="recipe-input-box" value="' + data.id + '" type="hidden"><input name="note' + $("#lotNumber").val() + '[]" class="note-input-box" value="' + data.userNote + '" type="hidden"><div class="showDependentClass">' + data.receipe_name + "</div><div class='SuggestNote'></div>");

                    if ($(".lotTableContainer").find('.tool-cost').attr('name')) {
                        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(27)').html('<input name="tool_cost' + $("#lotNumber").val() + '[]" class="tool-cost" value="0" size="1">');
                    }
                    $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(28)').html('');
                    if ($(".lotTableContainer").find('#tool-cost-total').attr('class')) {
                        //var checkCount = $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') input[name^="slot"]:checked').length;
                        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(29)').html('');
                        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(30)').html('');
                    }

                    //$(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(28)').html('');
                    //$(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(29)').html('');
                    $("#addRecipeModal").modal('hide');
                    var lotnumber = $("#lotNumber").val();
                    var elem  = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody');
                    createTables(elem);
                } else {
                    swal({
                        text: "Something went wrong, Please try again later.",
                        icon: "warning",
                    });
                    //alert('Something went wrong, Please try again later')  
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {

            }
        });
    }

});
$('.note-input-box').on('keyup', function () {
    checkReorder();
    return true;
    var value = $(this).val();
    if (value.length >= 4) {



        $.ajax({
            type: "post",
            url: base_url_admin + 'recipes/getRecipes',
            data: value,
            success: function (data) {

            }
        });
    } else {
        //console.log('');
    }
});

$(document).on('click', '.orderslist i.extraparams', function (e) {
    var sEmail = $(".stakeemail").val();
    var totalmail = 0;
    if ($.trim(sEmail).length == 0) {
        swal({
            text: "Please enter valid email address.",
            icon: "warning",
        });
        //alert('Please enter valid email address');
        e.preventDefault();
    }
    $(".billback input[type=email]").each(function (index) {
        if ($(this).val() == sEmail) {
            swal({
                text: "You can not use same email for multiple time.",
                icon: "warning",
            });
            //alert('You can not use same email for multiple time.');
            e.preventDefault();
            totalmail = 1;
        }
    });
    if (!validateEmail(sEmail) && ($.trim(sEmail).length > 0)) {
        swal({
            text: "Invalid Email Address.",
            icon: "warning",
        });
        //alert('Invalid Email Address');
        e.preventDefault();
    }
    if (validateEmail(sEmail) && (totalmail == 0)) {
        var valueid = $(this).attr("data-attr");
        $(this).parent().next().append('<div class="billback appendparam orderminus"><input type="email" readonly value="' + sEmail + '" placeholder=" Ex: admin@tel.com" name="stakeholderss[]" class="stakeholdersAdded"><i class="fa fa-times minusrow"  aria-hidden="true" title="Remove Stakeholder"></i></div>');
        $(".stakeemail").val('');
    }


});

$(document).on('click', '.orderslist1 i.extraparams', function (e) {
    var sEmail1 = $(".stakeemail1").val();
    var totalmail = 0;
    if ($.trim(sEmail1).length == 0) {
        swal({
            text: "Please enter valid email address.",
            icon: "warning",
        });
        //alert('Please enter valid email address');
        e.preventDefault();
    }
    $(".nonbillback input[type=email]").each(function (index) {
        if ($(this).val() == sEmail1) {
            swal({
                text: "You can not use same email for multiple time.",
                icon: "warning",
            });
            //alert('You can not use same email for multiple time.');
            e.preventDefault();
            totalmail = 1;
        }
    });
    if (!validateEmail(sEmail1) && ($.trim(sEmail1).length > 0)) {
        swal({
            text: "Invalid Email Address.",
            icon: "warning",
        });
        //alert('Invalid Email Address');
        e.preventDefault();
    }
    if (validateEmail(sEmail1) && (totalmail == 0)) {
        var valueid = $(this).attr("data-attr");
        $(this).parent().next().append('<div class="nonbillback appendparam orderminus"><input type="email" readonly value="' + sEmail1 + '" placeholder=" Ex: admin@tel.com" name="stakeholderss[]" class="stakeholdersAdded"><i class="fa fa-times minusrow"  aria-hidden="true" title="Remove Stakeholder"></i></div>');
        $(".stakeemail1").val('');
    }


});
$(document).on('click', '.orderslist3 i.extraparams', function (e) {
    var sEmail1 = $(".stakeemail3").val();
    var totalmail = 0;
    if ($.trim(sEmail1).length == 0) {
        swal({
            text: "Please enter valid email address.",
            icon: "warning",
        });
        //alert('Please enter valid email address');
        e.preventDefault();
    }
    $(".sitewise input[type=email]").each(function (index) {
        if ($(this).val() == sEmail1) {
            swal({
                text: "You can not use same email for multiple time.",
                icon: "warning",
            });
            //alert('You can not use same email for multiple time.');
            e.preventDefault();
            totalmail = 1;
        }
    });
    if (!validateEmail(sEmail1) && ($.trim(sEmail1).length > 0)) {
        swal({
            text: "Invalid Email Address.",
            icon: "warning",
        });
        //alert('Invalid Email Address');
        e.preventDefault();
    }
    if (validateEmail(sEmail1) && (totalmail == 0)) {
        var valueid = $(this).attr("data-attr");
        $(this).parent().next().append('<div class="sitewise appendparam orderminus"><input type="email" readonly value="' + sEmail1 + '" placeholder=" Ex: admin@tel.com" name="stakeholderss[]" class="stakeholdersAdded"><i class="fa fa-times minusrow"  aria-hidden="true" title="Remove Stakeholder"></i></div>');
        $(".stakeemail3").val('');
    }


});
$(document).on('click', '.orderslist2 i.extraparams', function (e) {
    var sEmail = $(".stakeemail2").val();
    var totalmail = 0;
    var cc_val = $('#to_cc').val();
    var to_data = (cc_val == "0") ? "selected" : "";
    var cc_data = (cc_val == "1") ? "selected" : "";
    //alert(cc_val);
    if ($.trim(sEmail).length == 0) {
        swal({
            text: "Please enter valid email address.",
            icon: "warning",
        });
        //alert('Please enter valid email address');
        e.preventDefault();
    }
    $(".billback input[type=email]").each(function (index) {
        if ($(this).val() == sEmail) {
            swal({
                text: "You can not use same email for multiple time.",
                icon: "warning",
            });
            //alert('You can not use same email for multiple time.');
            e.preventDefault();
            totalmail = 1;
        }
    });
    if (!validateEmail(sEmail) && ($.trim(sEmail).length > 0)) {
        swal({
            text: "Invalid Email Address.",
            icon: "warning",
        });
        //alert('Invalid Email Address');
        e.preventDefault();
    }
    if (validateEmail(sEmail) && (totalmail == 0)) {
        var valueid = $(this).attr("data-attr");
        $('.doc_email_section').append('<div class="row to_cc_row"><div class="col-md-3 to_cc_section"><select name="docemails[type][]" id="to_cc_val" class="form-control to_cc_val"><option value="0"' + to_data + '> To:</option><option value="1" ' + cc_data+'>Cc:</option></select ></div><div class="col-md-9 params_val-main stakes"><div class="billback appendparam orderminus"><input style="text-indent:20px" type="email" readonly value="' + sEmail + '" placeholder=" Ex: admin@tel.com" name="docemails[email][]" class="stakeholdersAdded"><i class="fa fa-times minusrow_doc"  aria-hidden="true" title="Remove Email"></i><input type="hidden" class = "current_to_cc" value="' + cc_val + '"></div></div></div>');
        $(".stakeemail2").val('');
    }
});
/*$(document).on('click', 'i.extraparams1', function () {
    var valueid = $(this).attr("data-attr");
    $(this).parent().parent().append('<div class="appendparam"><input type="email" placeholder=" Ex: admin@tel.com"  name="stakeholderss[]"><i class="fa fa-plus extraparams1"  aria-hidden="true" title="Add New Stakeholder"></i><i class="fa fa-minus minusrow" aria-hidden="true" title="Remove Stakeholder"></i></div>');
<<<<<<< HEAD
});*/
$(document).on('click', '.orderminus i.minusrow_doc', function () {
    $(this).parent().parent().parent().remove();
});
$(document).on('click', '.orderminus i.minusrow', function () {
    $(this).parent().remove();
});

$(document).on('change', '.slotCheckbox:input[type=checkbox]', function () {
    checkReorder();
    var discountIncludeArray = $('.discountIncludeArray').text().split(",");
    var discountWaferCount = $('.discountWaferCountValue').text();
    var discount = 0;
    var wafer_count_discount_case = $('.wafer_count_discount_case').text();
    var discountwafercount = [];
    if(wafer_count_discount_case != ""){
        var discountwafercount = JSON.parse(wafer_count_discount_case);
    }
    var site = $(this).closest('tr').find('.site-input-box').val();
    var siteid = site.split("site");
    var data = $(this).closest('.lotTableContainer').find('input[name^="enabledslots"]:checked').length;
    // console.log(data+'here');
    //var data = $(this).closest('tr').find('input[name^="slot"]:checked').length;
    if(data >= discountWaferCount ) {
        discount = 1;
    }
    if ((jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount ==  1 && discountwafercount[siteid[1]] != 'undefined'){
        var totalval = discountwafercount[siteid[1]] * $(this).closest('tr').find('.tool-cost').val();
    }else{
        var totalval = $(this).closest('tr').find('input[name^="slot"]:checked').length * $(this).closest('tr').find('.tool-cost').val();            
    }
    
    //var totalval = $(this).closest('tr').find('input[name^="slot"]:checked').length * $(this).closest('tr').find('.tool-cost').val();
    var tool_name = $(this).closest('tr').find('.tool_name').text(); 
    var rec_site_id = $(this).closest('tr').find('.rec_site_id').val() 
    var siteid = $('#site-id').val();
    if (siteid != '3') {                  // alert('1')
        $(this).closest('tr').find('#tool-cost-total').html(totalval);
    }
    

    if ($(this).parents('tr').find('.tool-cost').val() > 0) {
        $(".page_ready").val("");
        updateOrderCost();
    }
    createTables($(this));
});

$(document).on('keydown', '.tool-cost:input', function (e) {
    var code = e.key;
    if (code == 'Enter') {
        $(this).blur()
        // console.log($(this).parents('tr').next('tr').find('.tool-cost').val())
        $(this).parents('tr').next('tr').find('.tool-cost').focus()
        //$(this).parents('tr').next('tr').find('.tool-cost').val('0').change();
    }
})

$(document).on('change', '.tool-cost:input', function () {
    var site_id = $(this).closest('tr').find('.rec_site_id').val()
    if (site_id !== '3') {
        checkReorder();
        var changedValue = $(this).val();
        var totalval = $(this).closest('tr').find('input[name^="slot"]:checked').length * changedValue;
        var tool_name = $(this).closest('tr').find('.tool_name').text();
        var rec_site_id = $(this).closest('tr').find('.rec_site_id').val();
        var siteid = $('#site-id').val();
        if (siteid != '3') {                        //alert('2')
            $(this).closest('tr').find('#tool-cost-total').html(totalval);
        }
        $(".page_ready").val("");
        updateOrderCost();
        updateOrderCostTool();
        createTables($(this));
    } else {


    }
});

$(document).on("click", ".dependentRecipeClass", function (e) {
    $(e.target).popover('show');
});

$(document).on("click", "#statuspermit", function (e) {
    e.preventDefault();
    swal({
        text: "There may be empty recipes in this order. Please review and make it correct to move forward.",
        icon: "warning",
    });
    //alert("There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.");   
});

$(document).on("click", ".statuspermit", function (e) {
    //e.preventDefault();
    swal({
        text: "There may be empty recipes in this order. Please review and make it correct to move forward.",
        icon: "warning",
    });
    //alert("There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.");   
});

$(document).on("click", ".chkstatusapprover", function (e) {
    swal({
        text: "You don't have the permission to change order status.",
        icon: "warning",
    });
    //alert("There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.");   
});
$(document).on("click", ".chkstatusapproverpcs", function (e) {
    swal({
        text: "Cannot change status, Order is under processing in PCS.",
        icon: "warning",
    });
    //alert("There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.");   
});

$(document).on("click", "#save_search_filter", function (e) {
    e.preventDefault();
    swal({
        text: "Are you sure you want to save searched data ?",
        icon: "info",
        buttons: true,
    })
        .then(function (willChange) {
            if (willChange) {
                $("#saveSearchModal").modal('show');
                
            }
        });
});

$(document).on("click", "#search_history_filter", function (e) {
    e.preventDefault();
    $("#searchHistoryModal").modal('show');
});

$(document).on("submit", "#savesearchform", function (e) {
    e.preventDefault();
     

    var form_data = $('#savesearchform').serialize();
    $.ajax({
        type: "post",
        url: base_url + "/admin/orders/orderSaveAdvancedSearch",
        dataType: 'json',
        data: form_data,
        success: function (data) {
            if (data.status == 'Success') {
                swal({
                    text: "Advanced Searched Data Saved Successfully.",
                    icon: "success",
                }).then(function (value) {
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/orders/getAjaxAdvancedSearchData",
                        dataType: 'json',
                        success: function (data) {
                            $("#searchHistoryTable tbody").html(data.data);
                        }
                    });
                    $('#search_name').val("");
                    $("#saveSearchModal").modal('hide');
                    $('#search_history_filter').show();
                });
            } else {

            }
        }
    });

});

$(document).on('click', '.redo_info', function (e) {
    e.preventDefault();
    //alert("hii");
    var id = $(this).attr('data-id');
    $.ajax({
        type: "post",
        url: base_url + "/admin/orders/getRedoData",
        data: "id=" + id,
        dataType: 'json',
        async: false,
        success: function (data) {
            //console.log(data);
            $('#redoOrderInfoModal').modal('show');
            $('.view_link').html(data.html);
            $('.request_id').text("Request Id: " + data.request_id);
            $('.site').text("Site: " + data.site.site_name);
            $('.title').text("Title: " + data.program);
            $('.wafer_count').text("Wafer Count: " + data.wafer_count);
            $('.requestor').text("Requestor: " + data.user.first_name + " " + data.user.last_name);
            $('.engineer').text("Engineer In Charge: " + data.engineer.first_name + " " + data.engineer.last_name);
            $("#loading").hide();
        }
    });

});

$(document).on("click", "#chkstatusapprover", function (e) {
    swal({
        text: "You don't have the permission to change order status.",
        icon: "warning",
    });
    //alert("There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.");   
});

$(document).on("click", ".billback_check", function (e) {
            var selected = $("#site-id").val();
            var japan_id = $('#japan_id').val();
            
            var res = japan_id.split(",");
            var checked = $(this).is(':checked');
            if (checked) {
                $('.project_number_id').hide();
                $('#project_code_required').val("1"); // non bill-back
                $('#project-number').removeAttr('required');
                if(jQuery.inArray(selected, res) == -1){
                  //  alert(selected);
                    $(".dept_code").hide();
                    $('#dept-code').removeAttr('required');
                    } 
            }
            else
            {
                $('.project_number_id').show();
                $('#project_code_required').val("0"); // bill-back
                $('#project-number').attr('required', 'required');
                $(".dept_code").show(); 
                $(".billback_div").show(); 
               // $('.billback_check').attr('checked', 'true');
                //$('#dept-code').attr('required', 'required');
            }
});

$(document).on("click", "#bonding_wafer", function (e) {
    var selected = $("#site-id").val();
    var japan_id = $('#japan_id').val();
    var selectedVal = $('.bonding_wafer_provider').val();
    var res = japan_id.split(",");
    var checked = $(this).is(':checked');
    if (checked) {
        $('.bonding_wafer_provided_by').show();
        if (selectedVal == 1) {
            $('.previous_order_wafer').show();
        }
        if (selectedVal == 2) {
            $('.all_wafers').show();
        }
    }
    else {
        $('.bonding_wafer_provided_by').hide();
        $('.previous_order_wafer').hide();
        $('.all_wafers').hide();
    }
});

$(document).on('change', '.bonding_wafer_provider', function () {
    var selected = $("#site-id").val();
    var japan_id = $('#japan_id').val();
    var selectedVal = $(this).val();
    var res = japan_id.split(",");
    if (selectedVal == 1) {
        $('.previous_order_wafer').show();
    }
    else {
        $('.previous_order_wafer').hide();
    }
    if (selectedVal == 2) {
        $('.all_wafers').show();
    }
    else {
        $('.all_wafers').hide();
    }
});

$(document).on('change', '#wafer-provided-by', function () {
    var selectedVal = $(this).val();
    if (selectedVal != 0) {
        $.ajax({
            type: "post",
            url: base_url + "/admin/orders/ajaxGetWaferBySite",
            data: 'id=' + selectedVal,
            dataType: 'json',
            success: function (data) {
                if (data.msg == 'Success') {
                    $("#wafer-type").html(data.html);

                } else {
                    
                }
            }
        });
    }
});

$('html').on('mouseup', function (e) {
    if (!$(e.target).closest('.popover').length) {
        $('.popover').each(function () {
            $(this.previousSibling).popover('hide');
        });
    }
});
$(document).ready(function () {
    $(".page_ready").val("ready");
    updateOrderCost();
    //var ssoSearchFor = '*Rosenthal, David';
    var ssoSearchFor = '950505';
    //checkSso('cn', ssoSearchFor);
})



function updateOrderCost() {
    var toolCostArray = [];
    var siteDiscountVal = [];
    var tia_markup_old = $(".site4markupcost_old").val();
    var siteid = $('#site-id').val();
    if (siteid == '3') {
        lotTableeuvtime()
    }    //var siteCostArray = [];
    var holder = {};
    var discount = 0;
    var discountIncludeArray = $('.discountIncludeArray').text().split(",");
    var discountWaferCount = $('.discountWaferCountValue').text();
    var selected = $("#site-id").val();
    var waferSiteId = $("#wafer-provided-by").val();
  //  var site = $(this).find('.site-input-box').val();
    var wafer_count_discount_case = $('.wafer_count_discount_case').text();
    var pageval = $('#cost_cal_page').val();
    var discountwafercount = [];
    if(wafer_count_discount_case != ""){
        var discountwafercount = JSON.parse(wafer_count_discount_case);
    }
    // console.log(discountwafercount);
    var discountSiteValueArray = $('.discountSiteValueArray').text();
    if(discountSiteValueArray != ""){
    var siteDiscountVal = JSON.parse( discountSiteValueArray);
    }
    $("tbody.sortable > tr").each(function () {
        var discount1 = 0;
        //console.log($(this).find('.site-input-box').val());
        //var waferCount = $(this).find('input[name^="slot"]:checked').length;
        var waferCount = $(document ).find('input[name^="enabledslots"]:checked').length;
        // console.log(waferCount);
         if($(this).find('input[name^="slot"]:checked').length >= discountWaferCount ) {
             discount1 = 1;
         }
        if ($(this).find('.tool-cost').val() > 0) {
            var checkclass = $(this).attr('class');
            if (checkclass != 'readonly') {
                toolCostArray.push($(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val());
                var site = $(this).find('.site-input-box').val();
                if (typeof site !== "undefined") {
                var siteid = site.split("site");
                }
                //console.log(siteid[1]);
                //console.log(siteid);
                //siteCostArray.push([site, $(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val()]);
                //console.log('here'+site+discount);
                //console.log(holder);
                if (typeof siteid !== 'undefined' && siteid.length > 0) {
                if (holder.hasOwnProperty(site)) {
                    //console.log(site);
                    //console.log(discountIncludeArray);
                    //console.log(discountwafercount);
                    // console.log(discountwafercount[siteid[1]]);
                    /** commented as all tia recipes will get discount */
                    //if ((jQuery.inArray(selected, discountIncludeArray) > -1) && (jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount1 ==  1 && discountwafercount[siteid[1]] != 'undefined'){
                    //comment for live imec
                    if(siteid[1] == 3){
                        // console.log(holder[site]);
                        holder[site] = holder[site] + 1 * $(this).find('.tool-cost').val();
                    } 
                    else 
                    //if ((jQuery.inArray(selected, discountIncludeArray) > -1) && (jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount1 == 1 && discountwafercount[siteid[1]] != 'undefined') {
                    if ((jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount1 ==  1 && discountwafercount[siteid[1]] != 'undefined'){
                    //else if ((jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount1 ==  1 && discountwafercount[siteid[1]] != 'undefined'){
                        holder[site] = holder[site] + (((discountwafercount[siteid[1]] * $(this).find('.tool-cost').val()) * siteDiscountVal[siteid[1]]) / 100);
                        //console.log((((discountwafercount[siteid[1]] * $(this).find('.tool-cost').val()) * siteDiscountVal[siteid[1]]) / 100));
                    }else{
                        holder[site] = holder[site] + $(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val();
                        //console.log($(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val());
                    }
                    
                } else {
                    //console.log(site);
                    /** commented as all tia recipes will get discount */
                    //if ((jQuery.inArray(selected, discountIncludeArray) > -1) && (jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount1 ==  1){
                    if ((jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount1 ==  1){

                        //console.log('here');
                        holder[site] =  ((25 * $(this).find('.tool-cost').val() * siteDiscountVal[siteid[1]]) / 100);
                        //console.log(holder[site]);
                    }else{
                        //console.log('hereddd');
                        holder[site] = $(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val();
                    }
                    
                }
                }
            }
        } else {
            var checkclass = $(this).attr('class');
            if (checkclass != 'readonly') {
                toolCostArray.push($(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val());
                var site = $(this).find('.site-input-box').val();
                //var siteid = site.split("site");
                //siteCostArray.push([site, $(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val()]);
                if (holder.hasOwnProperty(site)) {
                    holder[site] = holder[site] + $(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val();
                } else {
                    holder[site] = $(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val();
                }
            }
        }
    });
    // console.log(holder);
    var obj = [];
    
    var markupsites = $('.markupSiteArray').text().split(",");
    var newmarkupSiteArray = $('.newmarkupSiteArray').text().split(",");
    var waferCostNotIncludeArray = $('.waferCostNotIncludeArray').text().split(",");
    var roundUpCostIncludeArray = $('.roundUpCostIncludeArray').text().split(",");
    var roundDownCostIncludeArray = $('.roundDownCostIncludeArray').text().split(",");
    var markupSiteValueArray = $('.markupSiteValueArray').text();
    var tiaSiteArray = $('.tiaSiteArray').text();
    if(markupSiteValueArray != ""){
        var obj = JSON.parse( markupSiteValueArray);
    }
    
    //    $.each(markupsites,function(i){
    //        alert(markupsites[i]);
    //    });

    //console.log(holder);
    //console.log('----------');
    $(document).find('.processingsites').hide();
    //$(document).find('div[class^="site"][class$="class"]').hide();
    //console.log(datas);
    //console.log('---ff-------');
    //console.log(holder);
    /** //BOC - cost calculator calculate the total wafer cost */
    if (pageval == "active") {
        if (waferSiteId !== 0) {
            var waferCount = $(document).find('input[name^="enabledslots"]:checked').length;
            //console.log(waferCount);
            var waferId = $("#wafer-type").val();
            //console.log(waferId);
            $.ajax({
                type: "post",
                url: base_url + "/admin/cost-calculator/ajaxGetWaferCost",
                data: "id=" + waferId + "&str=" + "totalcost",
                dataType: 'json',
                async: false,
                success: function (data) {
                    var totalcost = data.cost * waferCount;

                    $('.site' + data.site_id + 'class').show();
                    $('#orderWaferCost_' + data.site_id).show();
                    $('#orderWaferCost_' + data.site_id).text(data.cost_text + totalcost);
                    $('.orderTotalCostClass .site' + data.site_id + 'class').hide();
                    $('#selected_wafer_cost_calc').val(parseInt(totalcost));
                    $('.waferCostVal').val(parseInt(totalcost));
                    
                    var markUpValue = obj[data.site_id];
                    markUp = parseInt($('#selected_wafer_cost_calc').val());
                    markUp = (markUp * markUpValue) / 100;
                    $('.orderTotalCostClass').show();
                    $('.orderTotal' + data.site_id + 'class .orderTotalCostClass .site' + data.site_id + 'markupcost').show();
                    $('.site' + data.site_id + 'markupcost').text(markUp);
                    var alltotalCost = parseFloat($('.site' + data.site_id + 'markupcost').text()) + parseInt($('.waferCostVal').val());
                    $('#site' + data.site_id +'overallCost').text(alltotalCost);
                //    $('.orderTotal' + prop + 'class').show();
                    // updateOrderCostCalc();

                }
            });
        }
    }
    /** //EOC - cost calculator */
    var flag = 0;
    for (var prop in holder) {
        //console.log(prop+"hi");
        //var siteclass = prop;
        //console.log(prop);
        var selected = $("#site-id").val();
        var res = prop.split("site");
        $('.' + prop + 'class').show();
        $('.orderTotal' + prop + 'class').show();
        //     if ((jQuery.inArray(selected, discountIncludeArray) > -1)) {
        //     if ((jQuery.inArray(res[1], discountIncludeArray) > -1)){ 
        //         var discountValue = eval(holder[prop]);
        //         holder[prop] = (discountValue * siteDiscountVal[res[1]]) / 100;
        //     }

        // }
        //console.log(holder);
        $('.lotTableContainer').each(function(){
            $(this).find('tbody tr').each(function () {
                var site = $(this).find('.site-input-box').val();
                if(site!=undefined){
                    var siteid = site.split("site");
                    var data = $(this).find('input[name^="slot"]:checked').length;
                    var data1 = $('.lotTableContainer').find('input[name^="enabledslots"]:checked').length;
                    // if(data1 >= discountWaferCount ) {
                    //     discount = 1;
                    // }
                    // if ((jQuery.inArray(selected, discountIncludeArray) > -1) && (jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount ==  1 && discountwafercount[siteid[1]] != 'undefined'){
                    //     var totalval = discountwafercount[siteid[1]] * $(this).find('.tool-cost').val();
                    // }else{
                    //     var totalval = data * $(this).find('.tool-cost').val();            
                    // }

                    if(data >= discountWaferCount ) {
                        discount = 1;
                    }else{
                        discount = 0;
                    }
                    /** commented as all tia recipes will get discount */
                    //if ((jQuery.inArray(selected, discountIncludeArray) > -1) && (jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount ==  1 && discountwafercount[siteid[1]] != 'undefined'){
                    if ((jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount ==  1 && discountwafercount[siteid[1]] != 'undefined'){
                    // alert(discount);
                        var totalval = (discountwafercount[siteid[1]] * $(this).find('.tool-cost').val() * siteDiscountVal[siteid[1]]) / 100 ;
                    }else{
                    //  alert('1');
                        var totalval = data * $(this).find('.tool-cost').val();            
                    }
                    
                    var tool_name = $(this).find('.tool_name').text();
                    var rec_site_id = $(this).find('.rec_site_id').val();
                    var siteid = $('#site-id').val();
                    if (siteid != '3') {            
                        $(this).find('#tool-cost-total').html(totalval);
                    }
                }
                
            });
        });

        if (jQuery.inArray(res[1], roundUpCostIncludeArray) > -1) {
            $('#' + prop).text(Math.round(holder[prop]));
        } else {
            if (holder[prop] % 1 != 0) {
                if (jQuery.inArray(res[1], roundDownCostIncludeArray) > -1) {
                    holder[prop] = parseInt(holder[prop]);
                }
                else {
                    holder[prop] = holder[prop].toFixed(2); 
                }
            }
            
            // $('#' + prop).text(holder[prop]); 

            //comment for live imec
            if(prop == 'site3'){
                var lot_turn_value = $(document).find('#lot_turn_value').val();
               
                //$('#' + prop).text((holder[prop]+1) * lot_turn_value); 
            }else{
                $('#' + prop).text(holder[prop]); 
            }
            
        }
        //$('#' + prop).text(holder[prop]);
       
        //console.log(res);
        //console.log(discount);
        
        if (jQuery.inArray(res[1], markupsites) > -1) {
            var markUp = 0;
            flag = 1;
            var markUpValue = obj[res[1]];
            //console.log(markUpValue);
            // if ((jQuery.inArray(res[1], discountIncludeArray) > -1) && discount ==  1) {
            //     console.log('hey');
            //     markUp = eval(holder[prop]);
            //     markUp = (markUp * 50) / 100;
            // }
            // else {
            //     markUp = eval(holder[prop]);
            // }
            
            // if ((jQuery.inArray(res[1], discountIncludeArray) > -1) && discount ==  1) {
            //     markUp = eval(holder[prop]);
            //     markUp = (markUp * 50) / 100;
            //     console.log(discountIncludeArray);
            // } 
            // else {
            //     markUp = eval(holder[prop]);
            // }
            if (jQuery.inArray(res[1], waferCostNotIncludeArray) > -1) {
                markUp = eval(holder[prop]);
                markUp = (markUp * markUpValue) / 100;
            } else {
                //console.log('hey');
                // console.log(res[1]);
                if (waferSiteId == res[1]) {
                    if (pageval == "active") {
                        markUp = eval(holder[prop]) + parseInt($('#selected_wafer_cost_calc').val());
                    }
                    else {
                        if (jQuery.inArray(res[1], newmarkupSiteArray) > -1) {
                            markUp = eval(holder[prop]);
                        }else{
                            markUp = eval(holder[prop]) + parseInt($('#selected_wafer_cost').val());
                        }
                        
                    }
                }
                else {
                    markUp = eval(holder[prop]); 
                }
                
                markUp = (markUp * markUpValue) / 100;
            }
            //console.log(markUp);
            //console.log(markUp +'---'+ prop);
            if (jQuery.inArray(res[1], waferCostNotIncludeArray) > -1) {
                if (jQuery.inArray(res[1], roundUpCostIncludeArray) > -1) {
                    $('.' + prop + 'markupcost').text(Math.round(markUp));
                }
                else {
                    //markUp = markUp.toFixed(0);
                     $('.' + prop + 'markupcost').text(parseInt(markUp));
                    
                }
                
                //$('.' + prop + 'markupcost').text(parseInt(markUp));
                //$('.' + prop + 'markupcost').text(Math.round(markUp));
            } else {
                //$('.' + prop + 'markupcost').text(markUp);
                if (jQuery.inArray(res[1], roundUpCostIncludeArray) > -1) {
                    $('.' + prop + 'markupcost').text(Math.round(markUp));
                }
                else {
                    if (jQuery.inArray(res[1], roundDownCostIncludeArray) > -1) {
                        $('.' + prop + 'markupcost').text(parseInt(markUp));
                    }
                    else {
                        markUp = markUp.toFixed(2);
                        $('.' + prop + 'markupcost').text(markUp);
                    }
                    //markUp = markUp.toFixed(0);
                    //$('.' + prop + 'markupcost').text(parseInt(markUp));

                }
                
            }
            // $('.'+prop+'markupcost').text(markUp);
            // if (jQuery.inArray(res[1], tiaSiteArray) > -1) {
            //     $('#tia_original_markup_cost').val(markUp);
            // }
            // else {
            //     $('#tia_original_markup_cost').val("");
            // }
            $('.' + prop + 'markup').show();
            if (waferSiteId !== res[1]) {
            var alltotalCost = parseFloat($('.' + prop + 'markupcost').text()) + parseInt($('.' + prop+'process').text());
            }
            else{
                if (jQuery.inArray(res[1], newmarkupSiteArray) > -1) {
                   /** chahat - include wafer cost in tia total cost */
                  //var alltotalCost = parseFloat($('.' + prop + 'markupcost').text()) + parseInt($('.' + prop + 'process').text());
                   var alltotalCost = parseFloat($('.' + prop + 'markupcost').text()) + parseInt($('.' + prop+'process').text())+parseInt($('.waferCostVal').val());
                } else {
                    var alltotalCost = parseFloat($('.' + prop + 'markupcost').text()) + parseInt($('.' + prop+'process').text())+parseInt($('.waferCostVal').val());
                }
                
            }
            $('.overallCost').show();
            $('#' + prop+'overallCost').text(alltotalCost);
            //console.log("1st case" + markUp); 
        }
        else {
            if (waferSiteId == selected) {
               if (pageval == "active") {
                    var markUpValue = obj[selected];
                    markUp = parseInt($('#selected_wafer_cost_calc').val());
                    markUp = (markUp * markUpValue) / 100;
                   
                   if(flag === 0) {
                       // $('.site' + selected + 'markupcost').text(markUp);
                       var alltotalCost = parseFloat($('.site' + selected + 'markupcost').text()) + parseInt($('.waferCostVal').val());
                       $('#site' + selected +'overallCost').text(alltotalCost);
                    }
                   
                }
                
            }
            //console.log("2nd case" + markUp); 
        }

        //$('.'+prop).val(holder);
        //console.log(holder[prop]);
        //obj2.push({ name: prop, value: holder[prop] });
    }
    //debugger;
    //    var holder = {};
    //    if(siteCostArray){
    //        $.each(siteCostArray,function(index, value){
    //            if (holder.hasOwnProperty(value[0])) {
    //                holder[value[0]] = holder[value[0]] + value[1];
    //            } else {
    //                holder[value[0]] = value[1];
    //            }
    //        })
    //    }
    //    console.log(holder);
    //console.log(siteCostArray);
    toolCostArray = toolCostArray.filter(Number);
    //console.log(toolCostArray);
    if (typeof eval(toolCostArray.join("+")) == 'number') {
        var markUp = eval(toolCostArray.join("+")) + parseInt($('#selected_wafer_cost').val());
        markUp = (markUp * 5) / 100;
        $("#orderProcessingCost").text(eval(toolCostArray.join("+")));
        $("#orderMarkupCost").text(eval(markUp));
        $("#orderTotalCost").text(eval(toolCostArray.join("+")) + parseInt($('#selected_wafer_cost').val()) + markUp);
    }
    else {
        $("#orderProcessingCost").text(0);
        $("#orderMarkupCost").text(0);
        $("#orderTotalCost").text($('#selected_wafer_cost').val());
    }
    var page_ready = $(".page_ready").val();
    if(page_ready !== "") {
        var tia_markup = $(".site4markupcost").text();
        if(tia_markup !== undefined) {
          $(".site4markupcost_old").text(tia_markup);
            var tia_markup_old = $(".site4markupcost_old").text();
        }
    }
    var tia_markup_new = $(".site4markupcost").text();
    var tia_markup_old = $(".site4markupcost_old").text();
    if((tia_markup_new !== tia_markup_old && page_ready === "")){
        $("#tia_markup_cost").val("");
        $("#tia_markup").val("");
        var waferprovidedby = $('#wafer-provided-by').val();
        if(waferprovidedby == 4){
            var alltotalCost = parseFloat($('.site4markupcost').text()) + parseInt($('.site4process').text())+parseInt($('.waferCostVal').val());
        }
        else {
            var alltotalCost = parseFloat($('.site4markupcost').text()) + parseInt($('.site4process').text());
        }
        $('.overallCost').show();
        $('#site4overallCost').text(alltotalCost);
        //$("#updated_cost").hide();
    }
    if($("#tia_markup").val() !== "0" && $("#tia_markup").val() !== ""){
       $(".site4markupcost").text($("#tia_markup").val());
       var waferprovidedby = $('#wafer-provided-by').val();
        if(waferprovidedby == 4){
            var alltotalCost = parseFloat($('.site4markupcost').text()) + parseInt($('.site4process').text())+parseInt($('.waferCostVal').val());
        }
        else {
            var alltotalCost = parseFloat($('.site4markupcost').text()) + parseInt($('.site4process').text());
        }
        $('.overallCost').show();
        $('#site4overallCost').text(alltotalCost);
    }

    /** hide the processing cost if tool is activated in cost calculator  */
    if (pageval == "active") { 
        if ($("input[name='cost_radio_btn']:checked").val() == "tool") { 
            $('.orderTotalCostClass').hide();
        }
    }
    /** //hide the processing cost if tool is activated in cost calculator  */

}

$(document).on('keydown', '.chosen-container', function () {
    if ($(this).attr('id').indexOf('finite') >= 0) {
        return false;
    }
});

$(document).on('change', '.selectparam', function () {
    var a = $(this).attr("data-attr");
    var measureval = $(this).find('option:selected:last').text();

    var val = $.map($(this).find('option:selected'), function (el, i) {
        var el = $(el).text();
        var el = el.substring(0, el.lastIndexOf(" ") + 1);
        return el;
    });
    if ($("select").hasClass('measure_' + a)) {
        var last = measureval.substring(measureval.lastIndexOf(" ") + 1, measureval.length);
        $('input[name="pv[' + a + ']"]').val(val);
        $(".measure_" + a).val(last);
    }
    else {
        $('input[name="pv[' + a + ']"]').val(val);
    }
});

$(document).on('mouseover', 'td.addRecipes', function (event) {
    if (event.target == event.currentTarget) {
        $(".drag-iconn").remove();
        //event.preventDefault();
        //$(this).prepend("<i class='fa-bars drag-iconn'></i>");
        $(this).find('.drag-icon').append("<i class='fa fa-bars drag-iconn'></i>");
    }
});
$(document).on('mouseleave', 'td.addRecipes', function () {
    $(".drag-iconn").remove();
});

function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            $(".lastimg").hide();
            $('#uploadingimg').attr('src', e.target.result);
            $('#uploadingimg').show();
        }
        reader.readAsDataURL(input.files[0]);
    }
}


var oldExportAction = function (self, e, dt, button, config) {
    if (button[0].className.indexOf('buttons-excel') >= 0) {
        if ($.fn.dataTable.ext.buttons.excelHtml5.available(dt, config)) {
            $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config);
        }
        else {
            $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
        }
    } else if (button[0].className.indexOf('buttons-print') >= 0) {
        $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
    }
};
//$(document).on('change', '#user_session_id', function () {
//    if ($(this).val() != "") {
//        var dInput = $(this).val();
//        $.ajax({
//            type: "post",
//            url: base_url + "/admin/orders/ajaxGetUserBussinessUnit",
//            data: 'id=' + dInput,
//            success: function (data) {
//                $("#bu-id").html(data);
//            }
//        });
//    } else {
//        $(".parameter_section").hide();
//        $(".ptypeajax").hide();
//    }
//})
$(document).on('click', '#proxy_req_check', function () {
    var checked = $(this).is(':checked');
    if (checked) {
        $('.proxy_requestor').show();
        $('#proxy_requestor').attr('required', 'required');
    }
    else {
        $('.proxy_requestor').hide();
        $('#proxy_requestor').removeAttr('required');
    }
})


$(document).on('click', '#duplicate_order', function () {

    if ($(this).is(':checked')) {
        $(".req_id").show();
        $('#duplicate_order_id').attr('required', 'required');

    } else {
        $(".req_id").hide();
        $('#duplicate_order_id').removeAttr('required');

    }
});

var newExportAction = function (e, dt, button, config) {
    var self = this;
    var oldStart = dt.settings()[0]._iDisplayStart;

    dt.one('preXhr', function (e, s, data) {
        //console.log('heyyy');
        //console.log(data);
        // Just this once, load all data from the server...
        data.start = 0;
        data.length = 50000;

        dt.one('preDraw', function (e, settings) {
            // Call the original action function 
            oldExportAction(self, e, dt, button, config);

            dt.one('preXhr', function (e, s, data) {
                // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                // Set the property to what it was before exporting.
                settings._iDisplayStart = oldStart;
                data.start = oldStart;
            });

            // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
            setTimeout(dt.ajax.reload, 0);

            // Prevent rendering of the full data to the DOM
            return false;
        });
    });

    // Requery the server with the new one-time export settings
    dt.ajax.reload();
};



/** SSO DATA START */
var ssoSearchFor = "";
var submitForm = false;
var url = "";
var japan = 0;
var usaRequest = null;
var japanRequest = null;

var UserSsoTest = [
    {
        "Key": "999999",
        "Value": [
            {
                "Key": "objectClass",
                "Value": "System.Object[]"
            },
            {
                "Key": "cn",
                "Value": "999999"
            },
            {
                "Key": "sn",
                "Value": "Kumar"
            },
            {
                "Key": "c",
                "Value": "US"
            },
            {
                "Key": "l",
                "Value": "Albany"
            },
            {
                "Key": "st",
                "Value": "NY"
            },
            {
                "Key": "title",
                "Value": "Process Engineer, Senior"
            },
            {
                "Key": "postalCode",
                "Value": "12203"
            },
            {
                "Key": "physicalDeliveryOfficeName",
                "Value": "Albany"
            },
            {
                "Key": "telephoneNumber",
                "Value": "+1-123-456-7890"
            },
            {
                "Key": "facsimileTelephoneNumber",
                "Value": "+1-123-456-7890"
            },
            {
                "Key": "givenName",
                "Value": "Ram"
            },
            {
                "Key": "distinguishedName",
                "Value": "CN=999999,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "instanceType",
                "Value": "4"
            },
            {
                "Key": "whenCreated",
                "Value": "1\/24\/2007 8:17:53 PM"
            },
            {
                "Key": "whenChanged",
                "Value": "7\/16\/2020 11:01:58 PM"
            },
            {
                "Key": "displayName",
                "Value": "TTCA RD Rosenthal, David"
            },
            {
                "Key": "otherTelephone",
                "Value": "4238"
            },
            {
                "Key": "uSNCreated",
                "Value": "System.__ComObject"
            },
            {
                "Key": "info",
                "Value": "Employee"
            },
            {
                "Key": "memberOf",
                "Value": "System.Object[]"
            },
            {
                "Key": "uSNChanged",
                "Value": "System.__ComObject"
            },
            {
                "Key": "co",
                "Value": "United States"
            },
            {
                "Key": "department",
                "Value": "Technical Support"
            },
            {
                "Key": "company",
                "Value": "TTCA"
            },
            {
                "Key": "proxyAddresses",
                "Value": "System.Object[]"
            },
            {
                "Key": "streetAddress",
                "Value": "NanoFab 300 South 255 Fuller Road, STE 214"
            },
            {
                "Key": "nTSecurityDescriptor",
                "Value": "System.__ComObject"
            },
            {
                "Key": "garbageCollPeriod",
                "Value": "0"
            },
            {
                "Key": "targetAddress",
                "Value": "SMTP:999999@corp4.mail.onmicrosoft.com"
            },
            {
                "Key": "extensionAttribute3",
                "Value": "Employee"
            },
            {
                "Key": "extensionAttribute4",
                "Value": "0012300"
            },
            {
                "Key": "extensionAttribute5",
                "Value": "3400"
            },
            {
                "Key": "extensionAttribute11",
                "Value": "1234567890"
            },
            {
                "Key": "mailNickname",
                "Value": "999999"
            },
            {
                "Key": "protocolSettings",
                "Value": "System.Object[]"
            },
            {
                "Key": "extensionAttribute14",
                "Value": "Technical Support"
            },
            {
                "Key": "name",
                "Value": "999999"
            },
            {
                "Key": "objectGUID",
                "Value": "System.Byte[]"
            },
            {
                "Key": "userAccountControl",
                "Value": "512"
            },
            {
                "Key": "badPwdCount",
                "Value": "0"
            },
            {
                "Key": "codePage",
                "Value": "0"
            },
            {
                "Key": "countryCode",
                "Value": "840"
            },
            {
                "Key": "homeDirectory",
                "Value": "\\\\\\\\tehis6803\\\\public$\\\\071288"
            },
            {
                "Key": "homeDrive",
                "Value": "P:"
            },
            {
                "Key": "badPasswordTime",
                "Value": "System.__ComObject"
            },
            {
                "Key": "lastLogoff",
                "Value": "System.__ComObject"
            },
            {
                "Key": "lastLogon",
                "Value": "System.__ComObject"
            },
            {
                "Key": "logonHours",
                "Value": "System.Byte[]"
            },
            {
                "Key": "pwdLastSet",
                "Value": "System.__ComObject"
            },
            {
                "Key": "primaryGroupID",
                "Value": "513"
            },
            {
                "Key": "objectSid",
                "Value": "System.Byte[]"
            },
            {
                "Key": "accountExpires",
                "Value": "System.__ComObject"
            },
            {
                "Key": "logonCount",
                "Value": "5112"
            },
            {
                "Key": "sAMAccountName",
                "Value": "999999"
            },
            {
                "Key": "division",
                "Value": "9988"
            },
            {
                "Key": "sAMAccountType",
                "Value": "805306368"
            },
            {
                "Key": "showInAddressBook",
                "Value": "System.Object[]"
            },
            {
                "Key": "legacyExchangeDN",
                "Value": "\/o=TEL\/ou=External (FYDIBOHF25SPDLT)\/cn=Recipients\/cn=77f3e8930cb34591a93e37ce5a9ce166"
            },
            {
                "Key": "userPrincipalName",
                "Value": "ramkumar@us.tel.com"
            },
            {
                "Key": "lockoutTime",
                "Value": "System.__ComObject"
            },
            {
                "Key": "otherIpPhone",
                "Value": "83-4238"
            },
            {
                "Key": "objectCategory",
                "Value": "CN=Person,CN=Schema,CN=Configuration,DC=tel,DC=com"
            },
            {
                "Key": "dSCorePropagationData",
                "Value": "System.Object[]"
            },
            {
                "Key": "lastLogonTimestamp",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msTSExpireDate",
                "Value": "5\/1\/2017 10:17:23 PM"
            },
            {
                "Key": "msTSLicenseVersion",
                "Value": "393216"
            },
            {
                "Key": "msTSManagingLS",
                "Value": "55041-266-0192583-84435"
            },
            {
                "Key": "textEncodedORAddress",
                "Value": "X400:C=US;A= ;P=TEL;O=BOSTON;S=Rosenthal;G=David;"
            },
            {
                "Key": "mail",
                "Value": "ramkumar@us.tel.com"
            },
            {
                "Key": "manager",
                "Value": "CN=777777,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "mobile",
                "Value": "+1-518-281-0395"
            },
            {
                "Key": "msRTCSIP-PrimaryUserAddress",
                "Value": "sip:ramkumar@us.tel.com"
            },
            {
                "Key": "msRTCSIP-UserEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-PrimaryHomeServer",
                "Value": "CN=Lc Services,CN=Microsoft,CN=3:7,CN=Pools,CN=RTC Service,CN=Microsoft,CN=System,DC=tel,DC=com"
            },
            {
                "Key": "msRTCSIP-FederationEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-InternetAccessEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-ArchivingEnabled",
                "Value": "0"
            },
            {
                "Key": "msRTCSIP-OptionFlags",
                "Value": "4353"
            },
            {
                "Key": "msExchALObjectVersion",
                "Value": "113"
            },
            {
                "Key": "msExchUserAccountControl",
                "Value": "0"
            },
            {
                "Key": "msExchMailboxGuid",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchPoliciesExcluded",
                "Value": "{26491cfc-9e50-4857-861b-0cb8df22b5d7}"
            },
            {
                "Key": "msExchUMDtmfMap",
                "Value": "System.Object[]"
            },
            {
                "Key": "msExchRecipientDisplayType",
                "Value": "-2147483642"
            },
            {
                "Key": "msExchSafeSendersHash",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchVersion",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchRecipientTypeDetails",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchMobileMailboxFlags",
                "Value": "1"
            },
            {
                "Key": "msExchBlockedSendersHash",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchTextMessagingState",
                "Value": "System.Object[]"
            },
            {
                "Key": "msRTCSIP-DeploymentLocator",
                "Value": "SRV:"
            },
             
        ]
    }
];

var ManagerSSOTest = [
    {
        "Key": "888888",
        "Value": [
            {
                "Key": "objectClass",
                "Value": "System.Object[]"
            },
            {
                "Key": "cn",
                "Value": "888888"
            },
            {
                "Key": "sn",
                "Value": "Kumar"
            },
            {
                "Key": "c",
                "Value": "US"
            },
            {
                "Key": "l",
                "Value": "Albany"
            },
            {
                "Key": "st",
                "Value": "NY"
            },
            {
                "Key": "title",
                "Value": "Dir, Process Integration"
            },
            {
                "Key": "postalCode",
                "Value": "12203"
            },
            {
                "Key": "physicalDeliveryOfficeName",
                "Value": "Albany"
            },
            {
                "Key": "telephoneNumber",
                "Value": "+1-987-654-3210"
            },
            {
                "Key": "facsimileTelephoneNumber",
                "Value": "+1-987-654-3210"
            },
            {
                "Key": "givenName",
                "Value": "sham"
            },
            {
                "Key": "distinguishedName",
                "Value": "CN=888888,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "instanceType",
                "Value": "4"
            },
            {
                "Key": "whenCreated",
                "Value": "5\/21\/2007 2:39:08 PM"
            },
            {
                "Key": "whenChanged",
                "Value": "7\/15\/2020 1:32:08 PM"
            },
            {
                "Key": "displayName",
                "Value": "TTCA RD Maekawa, Kaoru"
            },
            {
                "Key": "otherTelephone",
                "Value": "4257"
            },
            {
                "Key": "uSNCreated",
                "Value": "System.__ComObject"
            },
            {
                "Key": "info",
                "Value": "Employee"
            },
            {
                "Key": "memberOf",
                "Value": "System.Object[]"
            },
            {
                "Key": "uSNChanged",
                "Value": "System.__ComObject"
            },
            {
                "Key": "co",
                "Value": "United States"
            },
            {
                "Key": "department",
                "Value": "Technical Support"
            },
            {
                "Key": "company",
                "Value": "TTCA"
            },
            {
                "Key": "proxyAddresses",
                "Value": "System.Object[]"
            },
            {
                "Key": "publicDelegates",
                "Value": "CN=128437,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "streetAddress",
                "Value": "NanoFab 300 South 255 Fuller Road, STE 214"
            },
            {
                "Key": "nTSecurityDescriptor",
                "Value": "System.__ComObject"
            },
            {
                "Key": "garbageCollPeriod",
                "Value": "0"
            },
            {
                "Key": "targetAddress",
                "Value": "SMTP:888888@corp4.mail.onmicrosoft.com"
            },
            {
                "Key": "extensionAttribute3",
                "Value": "Employee"
            },
            {
                "Key": "extensionAttribute4",
                "Value": "0012300"
            },
            {
                "Key": "extensionAttribute5",
                "Value": "3400"
            },
            {
                "Key": "extensionAttribute11",
                "Value": "1234567890"
            },
            {
                "Key": "directReports",
                "Value": "System.Object[]"
            },
            {
                "Key": "mailNickname",
                "Value": "888888"
            },
            {
                "Key": "protocolSettings",
                "Value": "System.Object[]"
            },
            {
                "Key": "extensionAttribute14",
                "Value": "Technical Support"
            },
            {
                "Key": "name",
                "Value": "888888"
            },
            {
                "Key": "objectGUID",
                "Value": "System.Byte[]"
            },
            {
                "Key": "userAccountControl",
                "Value": "512"
            },
            {
                "Key": "badPwdCount",
                "Value": "0"
            },
            {
                "Key": "codePage",
                "Value": "0"
            },
            {
                "Key": "countryCode",
                "Value": "840"
            },
            {
                "Key": "badPasswordTime",
                "Value": "System.__ComObject"
            },
            {
                "Key": "lastLogoff",
                "Value": "System.__ComObject"
            },
            {
                "Key": "lastLogon",
                "Value": "System.__ComObject"
            },
            {
                "Key": "logonHours",
                "Value": "System.Byte[]"
            },
            {
                "Key": "pwdLastSet",
                "Value": "System.__ComObject"
            },
            {
                "Key": "primaryGroupID",
                "Value": "513"
            },
            {
                "Key": "objectSid",
                "Value": "System.Byte[]"
            },
            {
                "Key": "accountExpires",
                "Value": "System.__ComObject"
            },
            {
                "Key": "logonCount",
                "Value": "9753"
            },
            {
                "Key": "sAMAccountName",
                "Value": "888888"
            },
            {
                "Key": "division",
                "Value": "9988"
            },
            {
                "Key": "sAMAccountType",
                "Value": "805306368"
            },
            {
                "Key": "showInAddressBook",
                "Value": "System.Object[]"
            },
            {
                "Key": "legacyExchangeDN",
                "Value": "\/o=TEL\/ou=External (FYDIBOHF25SPDLT)\/cn=Recipients\/cn=312cf3b87217421dbf122c21752fbb2e"
            },
            {
                "Key": "userPrincipalName",
                "Value": "shamkumar@us.tel.com"
            },
            {
                "Key": "lockoutTime",
                "Value": "System.__ComObject"
            },
            {
                "Key": "otherIpPhone",
                "Value": "83-4257"
            },
            {
                "Key": "objectCategory",
                "Value": "CN=Person,CN=Schema,CN=Configuration,DC=tel,DC=com"
            },
            {
                "Key": "dSCorePropagationData",
                "Value": "System.Object[]"
            },
            {
                "Key": "lastLogonTimestamp",
                "Value": "System.__ComObject"
            },
            {
                "Key": "textEncodedORAddress",
                "Value": "X400:C=US;A= ;P=TEL;O=BOSTON;S=Maekawa;G=Kaoru;"
            },
            {
                "Key": "mail",
                "Value": "shamkumar@us.tel.com"
            },
            {
                "Key": "manager",
                "Value": "CN=081223,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "mobile",
                "Value": "+1-518-391-3425"
            },
            {
                "Key": "thumbnailPhoto",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msRTCSIP-PrimaryUserAddress",
                "Value": "sip:shamkumar@us.tel.com"
            },
            {
                "Key": "msRTCSIP-UserEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-PrimaryHomeServer",
                "Value": "CN=Lc Services,CN=Microsoft,CN=3:7,CN=Pools,CN=RTC Service,CN=Microsoft,CN=System,DC=tel,DC=com"
            },
            {
                "Key": "msRTCSIP-FederationEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-InternetAccessEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-ArchivingEnabled",
                "Value": "0"
            },
            {
                "Key": "msRTCSIP-OptionFlags",
                "Value": "4353"
            },
            {
                "Key": "msExchALObjectVersion",
                "Value": "94"
            },
            {
                "Key": "msExchUserAccountControl",
                "Value": "0"
            },
            {
                "Key": "msExchMailboxGuid",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchPoliciesExcluded",
                "Value": "{26491CFC-9E50-4857-861B-0CB8DF22B5D7}"
            },
            {
                "Key": "msExchUMDtmfMap",
                "Value": "System.Object[]"
            },
            {
                "Key": "msExchRecipientDisplayType",
                "Value": "-2147483642"
            },
            {
                "Key": "msExchVersion",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchRecipientTypeDetails",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchMobileMailboxFlags",
                "Value": "1"
            },
            {
                "Key": "msExchBlockedSendersHash",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchTextMessagingState",
                "Value": "System.Object[]"
            },
            {
                "Key": "msRTCSIP-DeploymentLocator",
                "Value": "SRV:"
            },
            {
                "Key": "msRTCSIP-UserRoutingGroupId",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchWhenMailboxCreated",
                "Value": "4\/11\/2013 4:39:21 AM"
            },
            {
                "Key": "msExchRemoteRecipientType",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchUserHoldPolicies",
                "Value": "98E9BABD09A04bcf8455A58C2AA74182730"
            },
            {
                "Key": "msRTCSIP-UserPolicies",
                "Value": "0=1064882428"
            }
        ]
    }
];

var ManagerSSOTest1 = [
    {
        "Key": "777777",
        "Value": [
            {
                "Key": "objectClass",
                "Value": "System.Object[]"
            },
            {
                "Key": "cn",
                "Value": "777777"
            },
            {
                "Key": "sn",
                "Value": "Kumar"
            },
            {
                "Key": "c",
                "Value": "US"
            },
            {
                "Key": "l",
                "Value": "Albany"
            },
            {
                "Key": "st",
                "Value": "NY"
            },
            {
                "Key": "title",
                "Value": "Dir, Process Integration"
            },
            {
                "Key": "postalCode",
                "Value": "12203"
            },
            {
                "Key": "physicalDeliveryOfficeName",
                "Value": "Albany"
            },
            {
                "Key": "telephoneNumber",
                "Value": "+1-987-654-3210"
            },
            {
                "Key": "facsimileTelephoneNumber",
                "Value": "+1-987-654-3210"
            },
            {
                "Key": "givenName",
                "Value": "prem"
            },
            {
                "Key": "distinguishedName",
                "Value": "CN=777777,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "instanceType",
                "Value": "4"
            },
            {
                "Key": "whenCreated",
                "Value": "5\/21\/2007 2:39:08 PM"
            },
            {
                "Key": "whenChanged",
                "Value": "7\/15\/2020 1:32:08 PM"
            },
            {
                "Key": "displayName",
                "Value": "TTCA RD Maekawa, Kaoru"
            },
            {
                "Key": "otherTelephone",
                "Value": "4257"
            },
            {
                "Key": "uSNCreated",
                "Value": "System.__ComObject"
            },
            {
                "Key": "info",
                "Value": "Employee"
            },
            {
                "Key": "memberOf",
                "Value": "System.Object[]"
            },
            {
                "Key": "uSNChanged",
                "Value": "System.__ComObject"
            },
            {
                "Key": "co",
                "Value": "United States"
            },
            {
                "Key": "department",
                "Value": "Technical Support"
            },
            {
                "Key": "company",
                "Value": "TTCA"
            },
            {
                "Key": "proxyAddresses",
                "Value": "System.Object[]"
            },
            {
                "Key": "publicDelegates",
                "Value": "CN=128437,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "streetAddress",
                "Value": "NanoFab 300 South 255 Fuller Road, STE 214"
            },
            {
                "Key": "nTSecurityDescriptor",
                "Value": "System.__ComObject"
            },
            {
                "Key": "garbageCollPeriod",
                "Value": "0"
            },
            {
                "Key": "targetAddress",
                "Value": "SMTP:777777@corp4.mail.onmicrosoft.com"
            },
            {
                "Key": "extensionAttribute3",
                "Value": "Employee"
            },
            {
                "Key": "extensionAttribute4",
                "Value": "0012300"
            },
            {
                "Key": "extensionAttribute5",
                "Value": "3400"
            },
            {
                "Key": "extensionAttribute11",
                "Value": "1234567890"
            },
            {
                "Key": "directReports",
                "Value": "System.Object[]"
            },
            {
                "Key": "mailNickname",
                "Value": "777777"
            },
            {
                "Key": "protocolSettings",
                "Value": "System.Object[]"
            },
            {
                "Key": "extensionAttribute14",
                "Value": "Technical Support"
            },
            {
                "Key": "name",
                "Value": "777777"
            },
            {
                "Key": "objectGUID",
                "Value": "System.Byte[]"
            },
            {
                "Key": "userAccountControl",
                "Value": "512"
            },
            {
                "Key": "badPwdCount",
                "Value": "0"
            },
            {
                "Key": "codePage",
                "Value": "0"
            },
            {
                "Key": "countryCode",
                "Value": "840"
            },
            {
                "Key": "badPasswordTime",
                "Value": "System.__ComObject"
            },
            {
                "Key": "lastLogoff",
                "Value": "System.__ComObject"
            },
            {
                "Key": "lastLogon",
                "Value": "System.__ComObject"
            },
            {
                "Key": "logonHours",
                "Value": "System.Byte[]"
            },
            {
                "Key": "pwdLastSet",
                "Value": "System.__ComObject"
            },
            {
                "Key": "primaryGroupID",
                "Value": "513"
            },
            {
                "Key": "objectSid",
                "Value": "System.Byte[]"
            },
            {
                "Key": "accountExpires",
                "Value": "System.__ComObject"
            },
            {
                "Key": "logonCount",
                "Value": "9753"
            },
            {
                "Key": "sAMAccountName",
                "Value": "777777"
            },
            {
                "Key": "division",
                "Value": "9988"
            },
            {
                "Key": "sAMAccountType",
                "Value": "805306368"
            },
            {
                "Key": "showInAddressBook",
                "Value": "System.Object[]"
            },
            {
                "Key": "legacyExchangeDN",
                "Value": "\/o=TEL\/ou=External (FYDIBOHF25SPDLT)\/cn=Recipients\/cn=312cf3b87217421dbf122c21752fbb2e"
            },
            {
                "Key": "userPrincipalName",
                "Value": "premkumar@us.tel.com"
            },
            {
                "Key": "lockoutTime",
                "Value": "System.__ComObject"
            },
            {
                "Key": "otherIpPhone",
                "Value": "83-4257"
            },
            {
                "Key": "objectCategory",
                "Value": "CN=Person,CN=Schema,CN=Configuration,DC=tel,DC=com"
            },
            {
                "Key": "dSCorePropagationData",
                "Value": "System.Object[]"
            },
            {
                "Key": "lastLogonTimestamp",
                "Value": "System.__ComObject"
            },
            {
                "Key": "textEncodedORAddress",
                "Value": "X400:C=US;A= ;P=TEL;O=BOSTON;S=Maekawa;G=Kaoru;"
            },
            {
                "Key": "mail",
                "Value": "premkumar@us.tel.com"
            },
            {
                "Key": "manager",
                "Value": "CN=081223,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "mobile",
                "Value": "+1-518-391-3425"
            },
            {
                "Key": "thumbnailPhoto",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msRTCSIP-PrimaryUserAddress",
                "Value": "sip:premkumar@us.tel.com"
            },
            {
                "Key": "msRTCSIP-UserEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-PrimaryHomeServer",
                "Value": "CN=Lc Services,CN=Microsoft,CN=3:7,CN=Pools,CN=RTC Service,CN=Microsoft,CN=System,DC=tel,DC=com"
            },
            {
                "Key": "msRTCSIP-FederationEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-InternetAccessEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-ArchivingEnabled",
                "Value": "0"
            },
            {
                "Key": "msRTCSIP-OptionFlags",
                "Value": "4353"
            },
            {
                "Key": "msExchALObjectVersion",
                "Value": "94"
            },
            {
                "Key": "msExchUserAccountControl",
                "Value": "0"
            },
            {
                "Key": "msExchMailboxGuid",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchPoliciesExcluded",
                "Value": "{26491CFC-9E50-4857-861B-0CB8DF22B5D7}"
            },
            {
                "Key": "msExchUMDtmfMap",
                "Value": "System.Object[]"
            },
            {
                "Key": "msExchRecipientDisplayType",
                "Value": "-2147483642"
            },
            {
                "Key": "msExchVersion",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchRecipientTypeDetails",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchMobileMailboxFlags",
                "Value": "1"
            },
            {
                "Key": "msExchBlockedSendersHash",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchTextMessagingState",
                "Value": "System.Object[]"
            },
            {
                "Key": "msRTCSIP-DeploymentLocator",
                "Value": "SRV:"
            },
            {
                "Key": "msRTCSIP-UserRoutingGroupId",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchWhenMailboxCreated",
                "Value": "4\/11\/2013 4:39:21 AM"
            },
            {
                "Key": "msExchRemoteRecipientType",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchUserHoldPolicies",
                "Value": "98E9BABD09A04bcf8455A58C2AA74182730"
            },
            {
                "Key": "msRTCSIP-UserPolicies",
                "Value": "0=1064882428"
            }
        ]
    }
];

var AutoSubmitForm = 1;

function validateData(data) {
    // console.log('validate data');
    // console.log(data);

    if (data.length != 0) {
        var form = new FormData();

        form.append('resp', JSON.stringify(data));

        var managerData = "";
        $.each(data, function (i1, v1) {
            $.each(v1, function (i2, v2) {
                if (i2 == "Value") {
                    $.each(v2, function (i3, v3) {
                        if (v3.Key == "userPrincipalName") {
                            // console.log('userPrincipalName');
                            form.append('email', v3.Value);
                        } else if (v3.Key == "cn") {
                            // console.log('cn');
                            form.append("employee_id", v3.Value);
                        } else if (v3.Key == "givenName") {
                            // console.log('givenName');
                            form.append("first_name", v3.Value);
                        } else if (v3.Key == "sn") {
                            // console.log('sn');
                            form.append("last_name", v3.Value);
                        } else if (v3.Key == "company") {
                            // console.log('company');
                            form.append("org", v3.Value);
                        } else if (v3.Key == "manager") {
                            // console.log('manager');
                            managerData = v3.Value;
                            form.append("manager", v3.Value);
                        } else if (v3.Key == "department") {
                            // console.log('department');
                            form.append("department", v3.Value);
                        } else if (v3.Key == "telephoneNumber") {
                            // console.log('phone');
                            form.append("phone", v3.Value);
                        } 
                        //else if (v3.Key == "extensionAttribute5") {
                        else if (v3.Key == "extensionAttribute11") {  // previous dept-code extensionAttribute5
                            // console.log('dept_code');
                            $('#dept-code').val(v3.Value);
                            form.append("dept_code", v3.Value);
                        }
                    });
                }
            });
        });

        if (managerData != "") {
            var managerDataArr = managerData.split(',');

            var managerEmpId = "";
            if (managerDataArr.length != 0) {
                $.each(managerDataArr, function ($key, $value) {
                    if ($value.indexOf("CN=") >= 0) {
                        managerEmpId = $value.replace("CN=", '');
                    }
                });
            }
            //var managerEmpId = "";
            if (managerEmpId != "") {
                if (japan == 1) {
                    var managerurl = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey-asia.ashx?filter=cn&value=" + managerEmpId;
                } else {
                    var managerurl = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey.ashx?filter=cn&value=" + managerEmpId;
                }
                if (usaRequest != null) {
                    usaRequest.abort();
                }
                if (japanRequest != null) {
                    japanRequest.abort();
                }
                // console.log('manager request');

                getManagersData(managerurl, form);

            } else {
                // console.log('manger id blank');

                swal({
                    text: "Couldn't get any approver manager from active directory.",
                    icon: "error",
                });
                form.append("manager-resp", "");
                saveEmployedata(form);
                applyLoader(false);
                return false;
            
                }

        } else {
            // console.log('Not found manager data');
            swal({
                text: "Couldn't get any approver manager from active directory.",
                icon: "error",
            });
            form.append("manager", "");
            form.append("manager-resp", "");
            saveEmployedata(form);
            applyLoader(false);
            return false;
            
        }
    } else {
        if (japan == 0){
            japan = 1;
            // console.log('Check for japan sso');
            chkJapanEmployee();
        } else {
            swal({
                text: "Couldn't get any data of requestor from active directory..",
                icon: "error",
            });
            applyLoader(false);
            if (AutoSubmitForm == 1) {
                $('form#create-order-form').submit();
            } else if(AutoSubmitForm == 0) {
                $('#sso_request_completed').val(1);
            }else{
                $('#sso_dept_code_request_completed').val(1);
            }
             
            return false;
        }
    }
}

function chkJapanEmployee() {
    url = url.replace("userdetailbykey", "userdetailbykey-asia");
    // console.log(url);
    japanRequest = $.ajax({
        url: url,
        type: 'GET',
        dataType: 'jsonp',
        crossDomain: true,
        contentType: 'application/json',
        processData: false,
        data: '',
        beforeSend: function () {
            if (usaRequest != null) {
                usaRequest.abort();
            }
            japan = 1;
        },
        success: function (data) {
            // console.log('success japan data');

            validateData(data);
            return false;
        },
        error: function (_xhr, _textStatus, _errorThrown) {
            // console.log('error japan employee Data');
            // console.log(url);
            // console.log(_xhr);
            // console.log(_textStatus);
            // console.log(_errorThrown);

            swal({
                text: "Couldn't get any data of requestor from active directory.",
                icon: "error",
            });
            applyLoader(false);
            if (AutoSubmitForm == 1) {
                $('form#create-order-form').submit();
            } else if(AutoSubmitForm == 0){
                $('#sso_request_completed').val(1);
            }else{
                $('#sso_dept_code_request_completed').val(1);
            }
            return false;
        }
    });
}

function checkSso(feild, value) {
    // console.log('i am here');
    AutoSubmitForm = 1;
    japan = 0;
    url = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey.ashx?filter=" + feild + "&value=" + value;
    // console.log(url);

    usaRequest = $.ajax({
        url: url,
        type: 'GET',
        dataType: 'jsonp',
        crossDomain: true,
        contentType: 'application/json',
        processData: false,
        data: '',
        success: function (data) {
            // console.log('success us data');
            //validateData(data);
            return false;
        },
        error: function (_xhr, _textStatus, _errorThrown) {
            // console.log('error USA employee Data');
            // console.log(url);
            // console.log(_xhr);
            // console.log(_textStatus);
            // console.log(_errorThrown);

            swal({
                text: "Couldn't get any data of requestor from active directory.",
                icon: "error",
            });
            //$('form#create-order-form').submit();
            applyLoader(false);
            return false;
        }
    });
}



function chkJapanEmployeeForDeptCode() {
    url = url.replace("userdetailbykey", "userdetailbykey-asia");
    // console.log(url);
    japanRequest = $.ajax({
        url: url,
        type: 'GET',
        dataType: 'jsonp',
        crossDomain: true,
        contentType: 'application/json',
        processData: false,
        data: '',
        beforeSend: function () {
            if (usaRequest != null) {
                usaRequest.abort();
            }
            japan = 1;
        },
        success: function (data) {
            // console.log('success japan data for dept code');
            validateDataForDeptCode(data);
            return false;
        },
        error: function (_xhr, _textStatus, _errorThrown) {
            // console.log('error japan employee Data');
            // console.log(url);
            // console.log(_xhr);
            // console.log(_textStatus);
            // console.log(_errorThrown);

            swal({
                text: "Couldn't get any data of requestor from active directory.",
                icon: "error",
            });
            applyLoader(false);
            //$('#sso_request_completed').val(1);            
            return false;
        }
    });
}


function validateDataForDeptCode(data) {
    // console.log('validate data for dept code');
    // console.log(data);
    if (data.length != 0) {
        var managerData = "";
        $.each(data, function (i1, v1) {
            $.each(v1, function (i2, v2) {
                if (i2 == "Value") {
                    $.each(v2, function (i3, v3) {
                        //if (v3.Key == "extensionAttribute5") { // previous dept-code extensionAttribute5
                        if (v3.Key == "extensionAttribute11") {
                            // console.log('dept_code-1');
                            $('#dept-code').val(v3.Value);
                        }
                    });
                }
            });
        });
    } else {
        if (japan == 0){
            japan = 1;
            // console.log('Check for japan sso for deptcode');
            chkJapanEmployeeForDeptCode();
        } else {
            swal({
                text: "Couldn't get any data of requestor from active directory..",
                icon: "error",
            });
            applyLoader(false);            
            //$('#sso_request_completed').val(1);
            return false;
        }
    }
}


function checkDeptCode(feild, value) {
    /*console.log('SSO Request Skipped Forcefully'); //delete this line when need to activate the code 
    $('#sso_dept_code_request_completed').val(1); //delete this line when need to activate the code */
    
    AutoSubmitForm = 2;
    japan = 0;
    url = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey.ashx?filter=" + feild + "&value=" + value;
    // console.log(url);

    usaRequest = $.ajax({
        url: url,
        type: 'GET',
        dataType: 'jsonp',
        crossDomain: true,
        contentType: 'application/json',
        processData: false,
        data: '',
        success: function (data) {
            console.log('success us data');
            validateData(data);            
             
        },
        error: function (_xhr, _textStatus, _errorThrown) {
            // console.log('error USA employee Data for dept code');
            // console.log(url);
            // console.log(_xhr);
            // console.log(_textStatus);
            // console.log(_errorThrown);             
            //validateData(UserSsoTest);  // Uncomment for local testing 
            $('#sso_dept_code_request_completed').val(1); //comment for local testing    
             
        }
    }); 
      
}

 
function checkSsoOnStatusChange(feild, value) {
    /* console.log('SSO Request Skipped Forcefully'); //delete this line when need to activate the code 
    $('#sso_request_completed').val(1); //delete this line when need to activate the code */
    
    AutoSubmitForm = 0; 
    japan = 0;
    url = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey.ashx?filter=" + feild + "&value=" + value;
    // console.log(url);

    usaRequest = $.ajax({
        url: url,
        type: 'GET',
        dataType: 'jsonp',
        crossDomain: true,
        contentType: 'application/json',
        processData: false,
        data: '',
        success: function (data) {
            // console.log('success us data');
            validateData(data);
             
        },
        error: function (_xhr, _textStatus, _errorThrown) {
            // console.log('error USA employee Data');
            // console.log(url);
            // console.log(_xhr);
            // console.log(_textStatus);
            // console.log(_errorThrown);             
            //validateData(UserSsoTest);  // Uncomment for local testing 
            $('#sso_request_completed').val(1); //comment for local testing    
             
        }
    });
      
}

function getManagersData(purl, formData,param=null) {
    // console.log('manager request sent');
    // console.log(purl);

    $.ajax({
        url: purl,
        type: 'GET',
        dataType: 'jsonp',
        crossDomain: true,
        contentType: 'application/json',
        processData: false,
        data: '',
        success: function (data) {
            // console.log('success manager data');

            $.each(data, function (i1, v1) {
                $.each(v1, function (i2, v2) {
                    if (i2 == "Value") {
                        $.each(v2, function (i3, v3) {
                            if (v3.Key == "userPrincipalName") {
                                formData.append("manager-email", v3.Value);
                            } else if (v3.Key == "cn") {
                                formData.append("manager-employee-id", v3.Value);
                            } else if (v3.Key == "givenName") {
                                formData.append("manager-first-name", v3.Value);
                            } else if (v3.Key == "sn") {
                                formData.append("manager-last-name", v3.Value);
                            } else if (v3.Key == "company") {
                                formData.append("manager-org", v3.Value);
                            } else if (v3.Key == "department") {
                                formData.append("manager-department", v3.Value);
                            }
                            else if (v3.Key == "telephoneNumber") {
                                formData.append("manager-phone", v3.Value);
                            }
//                            else if (v3.Key == "extensionAttribute5") { // previous dept-code extensionAttribute5
                            else if (v3.Key == "extensionAttribute11") {
                                formData.append("manager-dept_code", v3.Value);
                            }
                        });
                    }
                });
            });

            formData.append("manager-resp", JSON.stringify(data));
            // console.log('request save data to db');
            var empdata = saveEmployedata(formData,param);
            return empdata;
        },
        error: function (_xhr, _textStatus, _errorThrown) {
            /** ********************************* */
            /** Request For Test and Live Server */
            /** ********************************* */

            /** comment afterwards */

            /*$.each(data, function (i1, v1) {
                $.each(v1, function (i2, v2) {
                    if (i2 == "Value") {
                        $.each(v2, function (i3, v3) {
                            if (v3.Key == "userPrincipalName") {
                                formData.append("manager-email", v3.Value);
                            } else if (v3.Key == "cn") {
                                formData.append("manager-employee-id", v3.Value);
                            } else if (v3.Key == "givenName") {
                                formData.append("manager-first-name", v3.Value);
                            } else if (v3.Key == "sn") {
                                formData.append("manager-last-name", v3.Value);
                            } else if (v3.Key == "company") {
                                formData.append("manager-org", v3.Value);
                            } else if (v3.Key == "department") {
                                formData.append("manager-department", v3.Value);
                            }
                            else if (v3.Key == "telephoneNumber") {
                                formData.append("manager-phone", v3.Value);
                            }
//                            else if (v3.Key == "extensionAttribute5") { // previous dept-code extensionAttribute5
                            else if (v3.Key == "extensionAttribute11") {
                                formData.append("manager-dept_code", v3.Value);
                            }
                        });
                    }
                });
            });

            formData.append("manager-resp", JSON.stringify(data));
            *//** //comment afterwards */
            // console.log('error manager Data');
            // console.log(purl);
            // console.log(_xhr);
            // console.log(_textStatus);
            // console.log(_errorThrown);
            swal({
                text: "Couldn't get any data of approver manager from active directory.",
                icon: "error",
            });
            //formData.append("manager-resp", "");
            //var empdata = saveEmployedata(formData,param);
            //console.log(empdata);
            applyLoader(false);
            if(param === null){
                return false;
            }
            else {
                return empdata;
            }
           
            /** ********************************* */
            /** Request For Test and Live Server */
            /** ********************************* */



            /** *************************** */
            /** Request to test sso offline */
            /** *************************** */
//             console.log('manager request local testing');
//             $.each(ManagerSSOTest, function (i1, v1) {
//                 $.each(v1, function (i2, v2) {
//                     if (i2 == "Value") {
//                         $.each(v2, function (i3, v3) {
//                             if (v3.Key == "userPrincipalName") {
//                                 formData.append("manager-email", v3.Value);
//                             } else if (v3.Key == "cn") {
//                                 formData.append("manager-employee-id", v3.Value);
//                             } else if (v3.Key == "givenName") {
//                                 formData.append("manager-first-name", v3.Value);
//                             } else if (v3.Key == "sn") {
//                                 formData.append("manager-last-name", v3.Value);
//                             } else if (v3.Key == "company") {
//                                 formData.append("manager-org", v3.Value);
//                             } else if (v3.Key == "department") {
//                                 formData.append("manager-department", v3.Value);
//                             }
//                             else if (v3.Key == "telephoneNumber") {
//                                 formData.append("manager-phone", v3.Value);
//                             }
//                             //else if (v3.Key == "extensionAttribute5") { // previous dept-code extensionAttribute5
//                             else if (v3.Key == "extensionAttribute11") {
//                                 formData.append("manager-dept_code", v3.Value);
//                             }
//                         });
//                     }
//                 });
//             });

//             formData.append("manager-resp", JSON.stringify(ManagerSSOTest));
//             console.log('request save data to db');
//             saveEmployedata(formData);
//             return false;
            /** *************************** */
            /** Request to test sso offline */
            /** *************************** */

        }
    });
}

function saveEmployedata(formData,param=null) {
     $.ajax({
        url: base_url_admin + 'users/add-user/'+param,
        type: "post",
        data: formData,
        dataType: 'json',
        processData: false,
        contentType: false,
        async: false,
        success: function (response) {
            // console.log('success save employee data');
            $('.api-loading').hide();
                if (AutoSubmitForm == 1) {
                    $('form#create-order-form').submit();
                }else if(AutoSubmitForm == 0){
                    $('#sso_request_completed').val(1);
                }else{
                    $('#sso_dept_code_request_completed').val(1);
                }
        
            },
        error: function (_xhr, _textStatus, _errorThrown) {
            // console.log('error save employee Data');
            // console.log(_xhr);
            // console.log(_textStatus);
            // console.log(_errorThrown);
            
            swal({
                text: "Unable to save / update active directory data.",
                icon: "error",
            });
            applyLoader(false);
            if (AutoSubmitForm==1){                 
                    $('form#create-order-form').submit();
                }else if(AutoSubmitForm == 0){
                    $('#sso_request_completed').val(1);
                }else{
                    $('#sso_dept_code_request_completed').val(1);
                }
            return false;
        }       

    });
    return true;
}

function saveorders() {
    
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
        var str = $(document).find('#edit_page_val').val();
        var dept_code = $.trim($(document).find('#dept-code').val());
        if (str === 'edit') {
            //$('.api-loading').hide();
            // swal({
            //     text: "Do you want to stay on this order?",
            //     icon: "info",
            //     //buttons: true,
            //     buttons: ["No", "Yes"],
            // })
            //     .then(function (willChange) {
            //         if (willChange) {
            //             $(document).find('#redirect_val').val('1');
            //             $('form#create-order-form').submit();
            //         }
            //         else {
            //             $(document).find('#redirect_val').val('0');
            //             $('form#create-order-form').submit();
            //         }
            //     });
            $(document).find('#redirect_val').val('1');
            $('form#create-order-form').submit();
        }
         else {
            // if (dept_code === null || dept_code === '') {
            //     swal({
            //         text: "Department code is blank! Do you want to proceed anyway?",
            //         icon: "info",
            //         //buttons: true,
            //         buttons: ["No", "Yes"],
            //     })
            //         .then(function (willChange) {
            //             if (willChange) {
            //                 $('form#create-order-form').submit();
            //             }
            //             else {
            //                 return false;
            //             }
            //         });
            // }
            // else {
                $('form#create-order-form').submit();
            // }
        }
    }        
    
}
  
function applyLoader(st){
    if (st == true){
        $('.api-loading').show();
    } else {
        $('.api-loading').hide();
    }
}

function checkReorder(){
    //return true;
    if($('#reorder_flag').val() == "reorder") {
        if ($('#duplicate_order').is(':checked')) { 
            swal({
                text: "Change will unset the Previously Ordered checkbox.",
                icon: "info",
               // buttons: true,
            })
                .then(function (willChange) {
                    if (willChange) {
                        var msg = "change";
                        $('#duplicate_order').prop('checked', false);
                        $('.duplicate_order').val('0');
                        $('.duplicate_order_id').val('');
                        $(".req_id").hide();
                        $('#duplicate_order_id').removeAttr('required');
                    }
                    else {
                        var msg = "nochange";
                         
                    }
                });
        }
        else {
            var msg = "change";
        }
    }
    else {
        var msg = "change";
    }
    return msg;
}

$(document).on('click','.fileNotAvailable',function(e){
    e.preventDefault();
    swal({
        text: "File Not Available!",
        icon: "warning",
    });
    
});