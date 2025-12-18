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

        }
        //    });
    }).disableSelection();
}

$(document).ready(function () {
    sortableTable();
});

$(function () {
    $(document).on("keyup", ".note-input-box", function (event, ui) {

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
                //$( ".note-input-box-id" ).val( ui.item.value );
                //$( ".note-input-box-description" ).html( ui.item.desc );
                return false;
            }
        });

    });
    
    $(document).on("keyup", ".note-input-box1", function (event, ui) {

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
    var value = $('.tableActionBar').length;
    var order_id = $(this).attr('order_id');
    if (typeof order_id === "undefined") {
        order_id = '';
    }
    $.ajax({
        type: "post",
        url: base_url_admin + "Orders/addLotHtml",
        data: 'input_value=' + value + '&' + 'order_id=' + order_id + '&' + 'page=' + page,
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
                    console.log("Stop lenght: " + $(".lotNumber:contains(" + $(this).parents('.lotTableContainer').find('.lotNumber').text() + ")").parents('.lotTableContainer').find('tbody tr').length);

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
    var value = $('.tableActionBar').length + 1;
    var clickedLotNumber = $(this).parents('.tableActionBar').find('.lotNumber').text();
    var $tr = $(this).closest('.lotTableContainer');
    var $clone = $tr.clone();
    $clone.find('.sortable').sortable({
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
    }).disableSelection();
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
        $clone.find('.copyLotbtn').after(removeButtonHTML);
    }
    //$tr.after($clone);
    $("#orderGraphicsContainerDiv").append($clone);
    correctLotNumbers();
    changeSlotIndexing(value);
    updateOrderCost();

});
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
//$(document).on('click', '.addRecipe,.showDependentClass', function (event) {
$(document).on('click', '.addRecipe', function (event) {
    if (event.target == event.currentTarget) {
        event.preventDefault();
        //console.log('here');
        $(".common_parameter_process").val("");
        $("#selectedRecipe").val($(this).find(".recipe-input-box:input").val());
        $("#lotNumber").val($(this).closest('.lotTableContainer').find('.lotNumber').text());
        $("#rowNumber").val($(this).parents('tr').index() + 1);
        $("#userNote").val('');
        getRecipeTypeFilter($('input[name="recipe' + $(this).closest('.lotTableContainer').find('.lotNumber').text() + '[]"').map(function () {
            return $(this).val();
        }).get().filter(function (v) {
            return v //!== '0'
        }), $(this).parents('tr').index());
    }
    else {
        return true;
        //child element clicked
    }

});

function getRecipeTypeFilter(recipeArray, rowIndex) {
    //console.log(rowIndex);
    //console.log(recipeArray,rowIndex);
    if (!$.isEmptyObject(recipeArray)) {
        //console.log("not empty");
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
                        $('.my-new-tabs a[data="2"]').trigger("click");
                        $('.my-new-tabs a[data="0"]').attr({ 'data-toggle': "disable", href: "#disable" });
                    }
                    if (data == 'BEOL') {
                        $('.my-new-tabs a[data="2"]').trigger("click");
                        //                        $('.my-new-tabs a').attr({'data-toggle': "tab", href: "#subtab"});
                        setHrefForRecipeType();
                    
                    //    $('.my-new-tabs a[data="0"]').trigger("click");
                        $('.my-new-tabs a[data="1"]').attr({ 'data-toggle': "disable", href: "#disable" });
                    } 
                    //                    $(".new-radio-button :radio[data='FeolRecipe']").hide();
                } else {
                    $('.my-new-tabs a[data="2"]').trigger("click");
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
    updateOrderCost();
});

$(document).on('click', '.addLotRow', function () {
    var $tr = $(this).closest('tr');
    var $lotNumber = $(this).parents('.lotTableContainer').find('.lotNumber').text();
    //    var $rowCount = $(this).parents('tbody').find('tr').length + 1;
    //    var $clickedRowNubmer = $tr.index() + 1;
    var $clone = $tr.clone();
    //$clone.find('.addRecipe').html('<input name="recipe' + $lotNumber + '[]" class="recipe-input-box" value="0" type="hidden"><input name="note' + $lotNumber + '[]" class="note-input-box" value="0" type="hidden">Add Recipe');
    $clone.find('.addRecipes').html('<span class="drag-icon"></span><input name="recipe' + $lotNumber + '[]" class="recipe-input-box" value="0" type="hidden"><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i><img src="' + base_url + 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion"><!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i><span id="textbox" class="boxtext" title="Add Recipe Suggestion">Add Recipe</span--><input type="hidden" name="site' + $lotNumber + '[]" class="site-input-box" value="0"/>');
    $clone.find('.textbox').html('');

    $clone.find('.siteCheckbox').prop('disabled', false);
    $clone.find('input:enabled:checkbox').prop('checked', true);
    $clone.find('td:eq(1)').html('<span class="emptyrecipe">-------</span><input name="note' + $lotNumber + '[]" autocomplete="off" class="form-control note-input-box" value="0" type="hidden"><div class="SuggestNote"></div>');
    $clone.find('.tool_hex_id').html('');
    $clone.find('.tool_name').html('');
    $clone.find('.logicalRecipe').html('');
    $clone.find('.tool-cost:input[name="tool_cost' + $lotNumber + '[]"]').val('');
    $clone.find('#tool-cost-total').html('');
    $clone.find('.tool-cost').removeAttr("readonly");
    $clone.removeClass("readonly");

    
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
});

$(document).on('click', '.checkUncheckRow', function () {
    if ($(this).closest('tr').hasClass('uncheckAll')) {
        $(this).closest('tr').find('input:enabled:checkbox').prop('checked', true);
        $(this).closest('tr').removeClass('uncheckAll');
        var totalval = $(this).closest('tr').find('input[name^="slot"]:checked').length * $(this).closest('tr').find('.tool-cost').val();
        $(this).closest('tr').find('#tool-cost-total').html(totalval);
    } else {
        $(this).closest('tr').find('input:checkbox').prop('checked', false);
        $(this).closest('tr').addClass('uncheckAll');
        $(this).closest('tr').find('#tool-cost-total').html(0);
    }

});

$(document).on('click', '.checkUncheckWaferRow', function () {
    if ($(this).closest('tr').hasClass('uncheckAll')) {
        $(this).closest('tr').find('input:checkbox').prop('checked', true).trigger('click');
        $(this).closest('tr').removeClass('uncheckAll');
    } else {
        $(this).closest('tr').find('input:checkbox').prop('checked', false).trigger('click');
        $(this).closest('tr').addClass('uncheckAll');
    }

});

$(document).on('click', '.copyLotRow', function () {
    var $tr = $(this).closest('tr');
    var $lotNumber = $(this).parents('.lotTableContainer').find('.lotNumber').text();
    var $clone = $tr.clone();
    $clone.find('.tool-cost').removeAttr("readonly");
    $tr.after($clone);
    changeSlotIndexing($lotNumber);
    updateOrderCost();
});

$(document).on('click', '.removeLotRow', function () {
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
        updateOrderCost();
    } else {
        swal({
            text: "You can not delete last row.",
            icon: "error",
        });
        //alert('You can not delete last row.');
    }
});

$(document).on('click', '#selectRecipe_btn', function () {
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
        if (id != 'undefined' && rowNumber != 'undefined') {
            addToolHexId(id, rowNumber);
        }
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
        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(0)').html('<span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i><img src="' + base_url + 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion"><!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i><span id="textbox" class="boxtext" title="Add Recipe Suggestion"> Add Recipe</span--><input type="hidden" name="site' + $("#lotNumber").val() + '[]" class="site-input-box" value="site' + $('input[name=recipeId]:checked').attr('site_id') + '"/><input name="recipe' + $("#lotNumber").val() + '[]" class="recipe-input-box" value="' + $('input[name=recipeId]:checked').val() + '" data="' + $('input[name=recipeId]:checked').attr('data') + '" type="hidden"></div>');
        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(1)').html('<div class="recipe-help-tip"><span>' + flag + '</span><p>' + recipe_type + '</p></div><div class="showDependentClass">' + recipeHTML.html() + '</div><div class="SuggestNote"></div><input name="note' + $("#lotNumber").val() + '[]" autocomplete="off" class="form-control note-input-box" value="' + $('#userNote').val() + '" type="hidden">');
        //$(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(1)').html("");

        if ($(".lotTableContainer").find('.tool-cost').attr('name')) {
            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(27)').html('<input name="tool_cost' + $("#lotNumber").val() + '[]" class="tool-cost" value="' + $('input[name=recipeId]:checked').attr('toolcost') + '" size="1">');
        }
        if ($(".lotTableContainer").find('#tool-cost-total').attr('class')) {
            var checkCount = $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') input[name^="slot"]:checked').length;
            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(30)').html($('input[name=recipeId]:checked').attr('toolcost') * checkCount);
            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(31)').html(recipeid);
        }

        $("#addRecipeModal").modal('hide');
        updateOrderCost();
    } else {
        swal({
            text: "Please select recipe.",
            icon: "warning",
        });
        //alert('Please select recipe.');
    }
});

function addToolHexId(id, rownumber) {
    if (id != 'undefined' && id != 0 && rownumber != 'undefined') {
        $.ajax({
            type: "post",
            url: base_url + "/admin/orders/getToolHexId",
            data: 'recipeid=' + id + '&' + 'rouwnumber=' + rownumber,
            dataType: 'json',
            success: function (data) {
                if (data.status != "error") {
                    if ($(".lotTableContainer").find('.tool_hex_id')) {
                        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + data.rownumber + ') td:eq(28)').html(data.status);
                        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + data.rownumber + ') td:eq(29)').html(data.tool_name);
                    }
                } else {
                    if ($(".lotTableContainer").find('.tool_hex_id')) {
                        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + data.rownumber + ') td:eq(28)').html('');
                        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + data.rownumber + ') td:eq(29)').html('');
                    }

                }
            }
        });
    };

}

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

$(document).on('click', '.slotEnableDisable', function () {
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
        var siteid = site.split("site");
        var data = $(this).find('input[name^="slot"]:checked').length;
        var data1 = $(this).closest('.lotTableContainer').find('input[name^="enabledslots"]:checked').length;
        if(data1 >= discountWaferCount ) {
            discount = 1;
        }
        if ((jQuery.inArray(selected, discountIncludeArray) > -1) && (jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount ==  1 && discountwafercount[siteid[1]] != 'undefined'){
            var totalval = discountwafercount[siteid[1]] * $(this).find('.tool-cost').val();
        }else{
            var totalval = data * $(this).find('.tool-cost').val();            
        }
        $(this).find('#tool-cost-total').html(totalval);
        //alert(data);
    });

    updateOrderCost();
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
    var select_recipe_type = $(this).parents('.my-new-panel').find(".select_recipe_type").val();
    var select_process_type = $("ul.parent-tabs li.active").find('a').attr('data-id')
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
            inputrecipeid =  "";
            inputhexid = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputhexid").val();
        }
    }

    //    if(selected == japan_id){
    //        $('.toolshow').hide();
    //    }else{
    //        $('.toolshow').show();
    //    }
    //console.log('.inputPramDropDown'); 
    //console.log($($("ul.parent-tabs li.active").find('a').attr('href'))); 
    inputPramDropDownValues = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    select_site = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_site").val();
    select_recipe_type = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".select_recipe_type").val();
    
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

function searchRecipe(inputPramDropDownValues, method, parameterId, similar, inputhexid, site, recipe_type,inputrecipeid) {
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
    siteIDs = [];
    transport_site = 0;
    lastsiteID = [];
    if(parameterId == 0){
        $(".transportAddMainDiv").show();
        $(".recipeAddMainDiv").hide();
        defaultsiteid = $("#site-id").val();
        var i= 0
        let rownumber = $("#rowNumber").val();
        let lotNumber = $("#lotNumber").val();
        $("input[name='recipe"+lotNumber+"[]']").each(function(){
            let recipeVal = $(this).val();
            if(recipeVal.indexOf("transport_site") != -1){
                siteVal = recipeVal.split("_");
                siteIDs[i] = siteVal[2];
                
            }
            i++;
        });
        
        
        lastsiteID[0] = siteIDs[rownumber-2];
        
        
        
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
    $.ajax({
        type: "post",
        url: url,
        data: { inputPramDropDownValues: inputPramDropDownValues, method: method, parameterId: parameterId, recipeType: $(".my-new-tabs a[data-toggle='disable']").text(), inputhexid: inputhexid, site: site, recipe_type: recipe_type,recipeid : inputrecipeid ,defaultsiteid : defaultsiteid,siteIDs : lastsiteID},
        success: function (data) {
            var current_urlll = window.location.href;
            if (data) {
                $("#recipe-list-div").empty().html(data);
            } else {
                var msg_to_show = (current_urlll.includes('admin/process-flow/edit') || current_urlll.includes('admin/process-flow/add')) ?'':', please use <b>Suggest Recipe Tab</b> to request new recipe';
                $("#recipe-list-div").empty().html('<p>Recipe not found' + msg_to_show+'.</p>');
            }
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
    
    if($("input[name='transportSiteId']:checked").length>0){
        var transportSiteId = $("input[name='transportSiteId']:checked").val()
        var transportSiteName = $("input[name='transportSiteId']:checked").attr("data")
        var rowNumber = $("#rowNumber").val() - 1;
        var lotNumber = $("#lotNumber").val();
        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(0)').html('<span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i><input type="hidden" name="site' + $("#lotNumber").val() + '[]" class="site-input-box" value="0"/><input name="recipe' + $("#lotNumber").val() + '[]" class="recipe-input-box" value="transport_site_'+transportSiteId+'" type="hidden"></div>');
        $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(1)').html('<div class="showDependentClass">'+transportSiteName+'</div><div class="SuggestNote"></div><input name="note' + $("#lotNumber").val() + '[]" autocomplete="off" class="form-control note-input-box" value="" type="hidden">');
        console.log(lotNumber);
        console.log(rowNumber);
        var tr = $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ')');
        tr.find('.checkUncheckRow').hide();
        tr.find('.copyLotRow').hide();
        tr.find('.tool-cost').hide();
        tr.find('.tool_hex_id').text("");
        tr.find('.tool_name').text("");
        tr.find('.tool-cost-total').text("");
        tr.find('.logicalRecipe').text("");
        for(var i=1; i<=25; i++){
            $('input[name="slot'+i+'['+lotNumber+']['+(rowNumber+1)+']"]').addClass("siteCheckbox");
            $('input[name="slot'+i+'['+lotNumber+']['+(rowNumber+1)+']"]').attr('disabled', true).prop('checked', false);
 
        }
        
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
                    var rowNumber = $("#rowNumber").val() - 1;
                    $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(0)').html('<span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i><img src="' + base_url + 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion"><!--i class="fa fa-random boxtext" aria-hidden="true" title="Add Recipe Suggestion"></i><span id="textbox" class="boxtext" title="Add Recipe Suggestion"> Add Recipe</span--><input type="hidden" name="site' + $("#lotNumber").val() + '[]" class="site-input-box" value="site' + data.site_id + '"/><input name="recipe' + $("#lotNumber").val() + '[]" class="recipe-input-box" value="' + data.id + '" data="' + recipe_type_data + '" type="hidden"></div>');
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

/*$(document).on('click', 'i.extraparams1', function () {
    var valueid = $(this).attr("data-attr");
    $(this).parent().parent().append('<div class="appendparam"><input type="email" placeholder=" Ex: admin@tel.com"  name="stakeholderss[]"><i class="fa fa-plus extraparams1"  aria-hidden="true" title="Add New Stakeholder"></i><i class="fa fa-minus minusrow" aria-hidden="true" title="Remove Stakeholder"></i></div>');
<<<<<<< HEAD
});*/
$(document).on('click', '.orderminus i.minusrow', function () {
    $(this).parent().remove();
});

$(document).on('change', '.slotCheckbox:input[type=checkbox]', function () {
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
    console.log(data+'here');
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
    $(this).closest('tr').find('#tool-cost-total').html(totalval);
    if ($(this).parents('tr').find('.tool-cost').val() > 0) {
        updateOrderCost();
    }

});

$(document).on('change', '.tool-cost:input', function () {
    var changedValue = $(this).val();
    var totalval = $(this).closest('tr').find('input[name^="slot"]:checked').length * changedValue;
    $(this).closest('tr').find('#tool-cost-total').html(totalval);

    updateOrderCost();
});

$(document).on("click", ".dependentRecipeClass", function (e) {
    $(e.target).popover('show');
});

$(document).on("click", "#statuspermit", function (e) {
    e.preventDefault();
    swal({
        text: "There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.",
        icon: "warning",
    });
    //alert("There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.");   
});

$(document).on("click", ".statuspermit", function (e) {
    //e.preventDefault();
    swal({
        text: "There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.",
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
                $('#dept-code').attr('required', 'required');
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
    updateOrderCost();
})

function updateOrderCost() {
    var toolCostArray = [];
    //var siteCostArray = [];
    var holder = {};
    var discount = 0;
    var discountIncludeArray = $('.discountIncludeArray').text().split(",");
    var discountWaferCount = $('.discountWaferCountValue').text();
    var selected = $("#site-id").val();
  //  var site = $(this).find('.site-input-box').val();
    var wafer_count_discount_case = $('.wafer_count_discount_case').text();
    var discountwafercount = [];
    if(wafer_count_discount_case != ""){
        var discountwafercount = JSON.parse(wafer_count_discount_case);
    }
    
    $("tbody.sortable > tr").each(function () {
        //console.log($(this).find('.site-input-box').val());
        //var waferCount = $(this).find('input[name^="slot"]:checked').length;
        var waferCount = $(document ).find('input[name^="enabledslots"]:checked').length;
        console.log(waferCount);
        if(waferCount >= discountWaferCount ) {
            discount = 1;
        }
        if ($(this).find('.tool-cost').val() > 0) {
            var checkclass = $(this).attr('class');
            if (checkclass != 'readonly') {
                toolCostArray.push($(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val());
                var site = $(this).find('.site-input-box').val();
                var siteid = site.split("site");
                //console.log(siteid[1]);
                //console.log(siteid);
                //siteCostArray.push([site, $(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val()]);
                //console.log('here'+site+discount);
                if (holder.hasOwnProperty(site)) {
                    if ((jQuery.inArray(selected, discountIncludeArray) > -1) && (jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount ==  1 && discountwafercount[siteid[1]] != 'undefined'){
                        holder[site] = holder[site] + discountwafercount[siteid[1]] * $(this).find('.tool-cost').val();
                    }else{
                        holder[site] = holder[site] + $(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val();
                    }
                    
                } else {
                    if ((jQuery.inArray(selected, discountIncludeArray) > -1) && (jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount ==  1){
                        holder[site] = 25 * $(this).find('.tool-cost').val();
                    }else{
                        holder[site] = $(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val();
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
    var obj = [];
    var siteDiscountVal = [];
    var markupsites = $('.markupSiteArray').text().split(",");
    var waferCostNotIncludeArray = $('.waferCostNotIncludeArray').text().split(",");
    var roundUpCostIncludeArray = $('.roundUpCostIncludeArray').text().split(",");
    var markupSiteValueArray = $('.markupSiteValueArray').text();
    var tiaSiteArray = $('.tiaSiteArray').text();
    if(markupSiteValueArray != ""){
        var obj = JSON.parse( markupSiteValueArray);
    }
    var discountSiteValueArray = $('.discountSiteValueArray').text();
    if(discountSiteValueArray != ""){
    var siteDiscountVal = JSON.parse( discountSiteValueArray);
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

    for (var prop in holder) {
        //var siteclass = prop;
        //console.log(prop);
        var selected = $("#site-id").val();
        var res = prop.split("site");
        $('.' + prop + 'class').show();
        if ((jQuery.inArray(selected, discountIncludeArray) > -1) && discount ==  1) {
        if ((jQuery.inArray(res[1], discountIncludeArray) > -1)){ 
            var discountValue = eval(holder[prop]);
            holder[prop] = (discountValue * siteDiscountVal[res[1]]) / 100;
        }

    }
    //console.log(holder);
    $('.lotTableContainer').each(function(){
        $(this).find('tbody tr').each(function () {
            var site = $(this).find('.site-input-box').val();
            var siteid = site.split("site");
            var data = $(this).find('input[name^="slot"]:checked').length;
            var data1 = $('.lotTableContainer').find('input[name^="enabledslots"]:checked').length;
            if(data1 >= discountWaferCount ) {
                discount = 1;
            }
            if ((jQuery.inArray(selected, discountIncludeArray) > -1) && (jQuery.inArray(siteid[1], discountIncludeArray) > -1) && discount ==  1 && discountwafercount[siteid[1]] != 'undefined'){
                var totalval = discountwafercount[siteid[1]] * $(this).find('.tool-cost').val();
            }else{
                var totalval = data * $(this).find('.tool-cost').val();            
            }
            $(this).find('#tool-cost-total').html(totalval);
            //alert(data);
        });
    });

    if (jQuery.inArray(res[1], roundUpCostIncludeArray) > -1) {
       $('#' + prop).text(Math.round(holder[prop]));
    }
    else {
        if (holder[prop] % 1 != 0) {
            if (jQuery.inArray(res[1], tiaSiteArray) > -1) {
                holder[prop] = parseInt(holder[prop]);
            }
            else {
                holder[prop] = holder[prop].toFixed(2); 
            }
        }
        $('#' + prop).text(holder[prop]); 
    }
        //$('#' + prop).text(holder[prop]);
       
        //console.log(res);
        //console.log(discount);

        if (jQuery.inArray(res[1], markupsites) > -1) {
            var markUp = 0;
            var markUpValue = obj[res[1]];
        //    console.log(markUpValue);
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
                markUp = eval(holder[prop]) + parseInt($('#selected_wafer_cost').val());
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
                markUp = markUp.toFixed(2);
                $('.' + prop + 'markupcost').text(markUp);
            }
            //$('.'+prop+'markupcost').text(markUp);
            $('.' + prop + 'markup').show();
        }

        //$('.'+prop).val(holder);
        //console.log(holder[prop]);
        //obj2.push({ name: prop, value: holder[prop] });
    }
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
    console.log('validate data');
    console.log(data);

    if (data.length != 0) {
        var form = new FormData();

        form.append('resp', JSON.stringify(data));

        var managerData = "";
        $.each(data, function (i1, v1) {
            $.each(v1, function (i2, v2) {
                if (i2 == "Value") {
                    $.each(v2, function (i3, v3) {
                        if (v3.Key == "userPrincipalName") {
                            console.log('userPrincipalName');
                            form.append('email', v3.Value);
                        } else if (v3.Key == "cn") {
                            console.log('cn');
                            form.append("employee_id", v3.Value);
                        } else if (v3.Key == "givenName") {
                            console.log('givenName');
                            form.append("first_name", v3.Value);
                        } else if (v3.Key == "sn") {
                            console.log('sn');
                            form.append("last_name", v3.Value);
                        } else if (v3.Key == "company") {
                            console.log('company');
                            form.append("org", v3.Value);
                        } else if (v3.Key == "manager") {
                            console.log('manager');
                            managerData = v3.Value;
                            form.append("manager", v3.Value);
                        } else if (v3.Key == "department") {
                            console.log('department');
                            form.append("department", v3.Value);
                        } else if (v3.Key == "telephoneNumber") {
                            console.log('phone');
                            form.append("phone", v3.Value);
                        } 
                        else if (v3.Key == "extensionAttribute5") {
                            console.log('dept_code');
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
                console.log('manager request');

                getManagersData(managerurl, form);

            } else {
                console.log('manger id blank');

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
            console.log('Not found manager data');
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
            console.log('Check for japan sso');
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
    console.log(url);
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
            console.log('success japan data');

            validateData(data);
            return false;
        },
        error: function (_xhr, _textStatus, _errorThrown) {
            console.log('error japan employee Data');
            console.log(url);
            console.log(_xhr);
            console.log(_textStatus);
            console.log(_errorThrown);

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
    AutoSubmitForm = 1;
    japan = 0;
    url = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey.ashx?filter=" + feild + "&value=" + value;
    console.log(url);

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
            return false;
        },
        error: function (_xhr, _textStatus, _errorThrown) {
            console.log('error USA employee Data');
            console.log(url);
            console.log(_xhr);
            console.log(_textStatus);
            console.log(_errorThrown);

            swal({
                text: "Couldn't get any data of requestor from active directory.",
                icon: "error",
            });
            $('form#create-order-form').submit();
            applyLoader(false);
            return false;
        }
    });
}



function chkJapanEmployeeForDeptCode() {
    url = url.replace("userdetailbykey", "userdetailbykey-asia");
    console.log(url);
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
            console.log('success japan data for dept code');
            validateDataForDeptCode(data);
            return false;
        },
        error: function (_xhr, _textStatus, _errorThrown) {
            console.log('error japan employee Data');
            console.log(url);
            console.log(_xhr);
            console.log(_textStatus);
            console.log(_errorThrown);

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
    console.log('validate data for dept code');
    console.log(data);
    if (data.length != 0) {
        var managerData = "";
        $.each(data, function (i1, v1) {
            $.each(v1, function (i2, v2) {
                if (i2 == "Value") {
                    $.each(v2, function (i3, v3) {
                        if (v3.Key == "extensionAttribute5") {
                            console.log('dept_code-1');
                            $('#dept-code').val(v3.Value);
                        }
                    });
                }
            });
        });
    } else {
        if (japan == 0){
            japan = 1;
            console.log('Check for japan sso for deptcode');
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
    console.log(url);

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
            console.log('error USA employee Data for dept code');
            console.log(url);
            console.log(_xhr);
            console.log(_textStatus);
            console.log(_errorThrown);             
            //validateData(UserSsoTest);  // Uncomment for local testing 
            $('#sso_dept_code_request_completed').val(1); //comment for local testing    
             
        }
    }); 
      
}

 
function checkSsoOnStatusChange(feild, value) {
    console.log('SSO Request Skipped Forcefully'); //delete this line when need to activate the code 
    $('#sso_request_completed').val(1); //delete this line when need to activate the code */
    /*
    AutoSubmitForm = 0; 
    japan = 0;
    url = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey.ashx?filter=" + feild + "&value=" + value;
    console.log(url);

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
            console.log('error USA employee Data');
            console.log(url);
            console.log(_xhr);
            console.log(_textStatus);
            console.log(_errorThrown);             
            //validateData(UserSsoTest);  // Uncomment for local testing 
            $('#sso_request_completed').val(1); //comment for local testing    
             
        }
    });*/
      
}

function getManagersData(purl, formData) {
    console.log('manager request sent');
    console.log(purl);

    $.ajax({
        url: purl,
        type: 'GET',
        dataType: 'jsonp',
        crossDomain: true,
        contentType: 'application/json',
        processData: false,
        data: '',
        success: function (data) {
            console.log('success manager data');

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
                            else if (v3.Key == "extensionAttribute5") {
                                formData.append("manager-dept_code", v3.Value);
                            }
                        });
                    }
                });
            });

            formData.append("manager-resp", JSON.stringify(data));
            console.log('request save data to db');
            saveEmployedata(formData);
            return false;
        },
        error: function (_xhr, _textStatus, _errorThrown) {
            /** ********************************* */
            /** Request For Test and Live Server */
            /** ********************************* */

            console.log('error manager Data');
            console.log(purl);
            console.log(_xhr);
            console.log(_textStatus);
            console.log(_errorThrown);
            swal({
                text: "Couldn't get any data of approver manager from active directory.",
                icon: "error",
            });
            form.append("manager-resp", "");
            saveEmployedata(formData);
            applyLoader(false);
            return false;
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
//                             else if (v3.Key == "extensionAttribute5") {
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

function saveEmployedata(formData) {
    $.ajax({
        url: base_url_admin + 'users/add-user',
        type: "post",
        data: formData,
        dataType: 'json',
        processData: false,
        contentType: false,
        success: function (response) {
            console.log('success save employee data');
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
            console.log('error save employee Data');
            console.log(_xhr);
            console.log(_textStatus);
            console.log(_errorThrown);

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
}

function saveorders() {
    //applyLoader(true);
    console.log('save order');
    //if (ssoSearchFor != "") {
        //checkSso('displayName', ssoSearchFor);
    //} else {
        console.log('search data not set');
        //$('.api-loading').hide();
        $('form#create-order-form').submit();
    //}
}

function applyLoader(st){
    if (st == true){
        $('.api-loading').show();
    } else {
        $('.api-loading').hide();
    }
}