var lotNumberChange, totalRowLeft, inputPramDropDownValues = [];
$(document).ready(function () {
    $(".sortable").sortable({
        connectWith: ".sortable",
        //items: "tr:not(:last-child)",
        start: function (event, ui) {
            totalRowLeft = $(this).parents('.lotTableContainer').find('tbody tr').length - 1;
            lotNumberChange = $(this).parents('.lotTableContainer').find('.lotNumber').text();
            console.log(totalRowLeft, lotNumberChange);
            if (totalRowLeft == 1 && parseInt(lotNumberChange) == 1)
            {
                console.log($(this).parents('.lotTableContainer').find('.lotNumber').text());
                alert("You can not move last row of first lot.");
                return true;
            }
        },
        stop: function (event, ui) {
            if (totalRowLeft == 1 && lotNumberChange != 1)
            {
                $(".lotNumber:contains(" + lotNumberChange + ")").parents('.lotTableContainer').find('tbody').addClass('emptySpace');
            }
        },
        change: function (event, ui) {
            console.log(totalRowLeft, lotNumberChange);
        },
        update: function (event, ui) {
            if (totalRowLeft == 1 && lotNumberChange != 1)
            {
//                console.log("Remove lot1:", lotNumberChange);
            }
            changeSlotIndexingOnDragDrop($(this).parents('.lotTableContainer').find('.lotNumber').text());
        }
    });
});

$(document).on('click', '.addRecipe,.showDependentClass', function (event) {    
     if(event.target == event.currentTarget) {    
         event.preventDefault();
    console.log('here');
    $(".common_parameter_process").val("");
    $("#selectedRecipe").val($(this).find(".recipe-input-box:input").val());
    $("#lotNumber").val($(this).closest('.lotTableContainer').find('.lotNumber').text());
    $("#rowNumber").val($(this).parents('tr').index() + 1);
    $("#userNote").val('');
    //var recipe_select = "";
    //var term1 = $('input[name="recipe' + $(this).closest('.lotTableContainer').find('.lotNumber').text() + '[]"');
   // recipe_select = $(this).prev(term1).val();
    var lotid = $(this).closest('.lotTableContainer').find('.lotNumber').text();
    var term1 = $(this).parents('tr').prevAll('tr').find('input[name="recipe'+lotid+'[]"]').map(function () {
        return $(this).val();
    }).get().filter(function (v) {
        return v !== '0'
    });
    
    var term2 = $(this).parents('tr').nextAll('tr').find('input[name="recipe'+lotid+'[]"]').map(function () {
        return $(this).val();
    }).get().filter(function (v) {
        return v !== '0'
    });
   // console.log(term1); console.log("fdfd0"); 
   // console.log(term2); console.log("fdfd0"); 
    getRecipeTypeFilter(term1,term2);
    /*getRecipeTypeFilter($('input[name="recipe' + $(this).closest('.lotTableContainer').find('.lotNumber').text() + '[]"').map(function () {
        return $(this).val();
    }).get().filter(function (v) {
        return v !== '0'
    }));*/
        
        
     }
     else
     {         
         return true;
         //child element clicked
     }

});

function getRecipeTypeFilter(recipeArray,recipeArray1)
{
    if (!$.isEmptyObject(recipeArray) || !$.isEmptyObject(recipeArray1))
    {
        console.log("not empty");
        $.ajax({
            type: "post",
            url: base_url_admin + "Orders/ajax-recipe-type-filter",
            data: {recipeArray: recipeArray,recipeArray1: recipeArray1},
            beforeSend: function () {
//                $('#loading').show();
            },
            success: function (data) {
                if (data)
                {
                    data = JSON.parse(data);
                    console.log("BEOL exit");
                    $('.my-new-tabs a[data="1"]').trigger("click");
                    $(".check_feol").val(data.feol);
                    $(".check_beol").val(data.beol);
                    //$('.my-new-tabs a[data="0"]').attr({'data-toggle': "disable", href: "#disable"});
//                    $(".new-radio-button :radio[data='FeolRecipe']").hide();
                } else
                {
                    console.log(data);
                    console.log("BEOL not exit");
                    $(".check_feol").val(0);
                    $(".check_beol").val(0);
                    $('.my-new-tabs a').attr({'data-toggle': "tab", href: "#subtab"});
                    $('.my-new-tabs a[data="3"]').attr({'data-toggle': "tab", href: "#suggest_subtab"});
                }
                $("#addRecipeModal").modal('show');
//                $('#loading').hide();
            },
            error: function (jqXHR, textStatus, errorThrown) {
//                $('#loading').hide();
            }
        });
    } else
    {
        $(".check_feol").val(0);
        $(".check_beol").val(0);
        console.log("empty");
        $('.my-new-tabs a').attr({'data-toggle': "tab", href: "#subtab"});
        $("#addRecipeModal").modal('show');
    }
    $('.my-new-tabs a[data="3"]').attr({'data-toggle': "tab", href: "#suggest_subtab"});
}

  $(document).on("hidden.bs.modal",'#addRecipeModal',function() {      
    //$($($("ul.parent-tabs li.active").find('a').attr('href'))).find("select").val('').change();
//    $($($("ul.parent-tabs li.active").find('a').attr('href'))).find("select").val('').trigger('chosen:updated');
    $("ul.parent-tabs li").each(function () {
        $($($(this).find('a').attr('href'))).find("select").val('').trigger('chosen:updated');
    })
  });

$(document).on('click', '.addLotbtn', function () {
    var value = $('.tableActionBar').length;

    $.ajax({
        type: "post",
        url: base_url_admin + "Orders/addLotHtml",
        data: 'input_value=' + value,
        success: function (data) {
            object = $('<div/>').html(data).contents();
            object.find('.sortable').sortable({connectWith: ".sortable",
                start: function (event, ui) {
                    totalRowLeft = $(this).parents('.lotTableContainer').find('tbody tr').length - 1;
                    lotNumberChange = $(this).parents('.lotTableContainer').find('.lotNumber').text();
                    console.log(totalRowLeft, lotNumberChange, "--2nd");
                    if (totalRowLeft == 1 && parseInt(lotNumberChange) == 1)
                    {
                        console.log($(this).parents('.lotTableContainer').find('.lotNumber').text());
                        alert("You can not move last row of first lot.");
                        return true;
                    }
                },
                stop: function (event, ui) {
                    if (totalRowLeft == 1 && lotNumberChange != 1)
                    {
                        console.log("Remove lot2:", lotNumberChange);
                        $(".lotNumber:contains(" + lotNumberChange + ")").parents('.lotTableContainer').find('tbody').addClass('emptySpace');
                    }
                },
                change: function (event, ui) {
                    console.log(totalRowLeft, lotNumberChange);
                },
                update: function (event, ui) {

                    changeSlotIndexingOnDragDrop($(this).parents('.lotTableContainer').find('.lotNumber').text());
                }});
            $("#orderGraphicsContainerDiv").append(object);
        },
        error: function (jqXHR, textStatus, errorThrown) {

        }
    });

});

$(document).on('click', '.copyLotbtn', function () {
    var value = $('.tableActionBar').length + 1;
    var clickedLotNumber = $(this).parents('.tableActionBar').find('.lotNumber').text();
    var $tr = $(this).closest('.lotTableContainer');
    var $clone = $tr.clone();
    $clone.find('.sortable').sortable({connectWith: ".sortable",
        start: function (event, ui) {
            totalRowLeft = $(this).parents('.lotTableContainer').find('tbody tr').length - 1;
            lotNumberChange = $(this).parents('.lotTableContainer').find('.lotNumber').text();
            console.log(totalRowLeft, lotNumberChange, '3rd');
            if (totalRowLeft == 1 && parseInt(lotNumberChange) == 1)
            {
                console.log($(this).parents('.lotTableContainer').find('.lotNumber').text());
                alert("You can not move last row of first lot.");
                return true;
            }
        },
        change: function (event, ui) {
            console.log(totalRowLeft, lotNumberChange);
        },
        stop: function (event, ui) {
            if (totalRowLeft == 1 && lotNumberChange != 1)
            {
                console.log("Remove lot3:", lotNumberChange);
                $(".lotNumber:contains(" + lotNumberChange + ")").parents('.lotTableContainer').find('tbody').addClass('emptySpace');
            }
        },
        update: function (event, ui) {
            changeSlotIndexingOnDragDrop($(this).parents('.lotTableContainer').find('.lotNumber').text());
        }});
    $clone.find('.lotNumber').text('Lots ' + value);
    $clone.find('.recipe-input-box:input').attr('name', "recipe" + value + "[]");
    $clone.find('.note-input-box:input').attr('name', "note" + value + "[]");
    $clone.find('.tool-cost:input').attr('name', "tool_cost" + value + "[]");
    for ($i = 1; $i <= 25; $i++)
    {
        for ($j = 1; $j <= $clone.find('tbody tr').length; $j++)
        {
            $clone.find('.slotCheckbox:input[name="slot' + $i + '[' + clickedLotNumber + '][' + $j + ']"]').attr('name', "slot" + $i + "[" + value + "][" + $j + "]");
        }
    }
    if ($clone.find('.addLotbtn').length)
    {
        $clone.find('.addLotbtn').remove();
        $clone.find('.copyLotbtn').after(removeButtonHTML);
    }
    //$tr.after($clone);
    $("#orderGraphicsContainerDiv").append($clone);
    correctLotNumbers();
    changeSlotIndexing(value);
    updateOrderCost();

});

$(document).on('click', '.removeLotbtn', function () {
    var $totalLots = $(".lotTableContainer").length;
    var $removeLotNumber = $(this).parents(".tableActionBar").find('.lotNumber').text();
    if ($totalLots == $removeLotNumber)
    {
        console.log("Last lot");
        $(this).closest(".lotTableContainer").remove();
        correctLotNumbers();
    } else
    {
        $(this).closest(".lotTableContainer").remove();
        correctLotNumbers();
        for (var $i = parseInt($removeLotNumber); $i < parseInt($totalLots); $i++)
        {
            console.log("Loop:-", $i);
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
    $clone.find('.addRecipe').html('<input name="recipe' + $lotNumber + '[]" class="recipe-input-box" value="0" type="hidden"><input name="note' + $lotNumber + '[]" class="note-input-box" value="0" type="hidden">Add Recipe');
    $clone.find('input:enabled:checkbox').prop('checked', true);
    $clone.find('.tool-cost:input[name="tool_cost' + $lotNumber + '[]"]').val('');
//    for ($i = 1; $i <= 25; $i++)
//    {
//        $clone.find('.slotCheckbox:input[name="slot' + $i + '[' + $lotNumber + '][' + $clickedRowNubmer + ']"]').attr('name', "slot" + $i + "[" + $lotNumber + "][" + $rowCount + "]");
//    }
    $tr.after($clone);
    changeSlotIndexing($lotNumber);
});

$(document).on('click', '.checkUncheckRow', function () {
    if ($(this).closest('tr').hasClass('uncheckAll'))
    {
        $(this).closest('tr').find('input:enabled:checkbox').prop('checked', true);
        $(this).closest('tr').removeClass('uncheckAll');
    } else
    {
        $(this).closest('tr').find('input:checkbox').prop('checked', false);
        $(this).closest('tr').addClass('uncheckAll');
    }

});

$(document).on('click', '.checkUncheckWaferRow', function () {
    if ($(this).closest('tr').hasClass('uncheckAll'))
    {
        $(this).closest('tr').find('input:checkbox').prop('checked', true).trigger('click');
        $(this).closest('tr').removeClass('uncheckAll');
    } else
    {
        $(this).closest('tr').find('input:checkbox').prop('checked', false).trigger('click');
        $(this).closest('tr').addClass('uncheckAll');
    }

});

$(document).on('click', '.copyLotRow', function () {
    var $tr = $(this).closest('tr');
    var $lotNumber = $(this).parents('.lotTableContainer').find('.lotNumber').text();
    var $clone = $tr.clone();
    $tr.after($clone);
    changeSlotIndexing($lotNumber);
    updateOrderCost();
});

$(document).on('click', '.removeLotRow', function () {
    if ($(this).parents('tbody').find('tr').length > 1)
    {
        if ($(this).parents('tr').index() + 1 == $(this).parents('tbody').find('tr').length)
        {
            console.log("index change not required");
            $(this).parents('tr').remove();
        } else
        {
            console.log("index change required");
            var $lotNumber = $(this).parents('.lotTableContainer').find('.lotNumber').text();
            $(this).parents('tr').remove();
            changeSlotIndexing($lotNumber);
        }
        updateOrderCost();
    } else
    {
        alert('You can not delete last row.');
    }
});

$(document).on('click', '#selectRecipe_btn', function () {
//    console.log($('input[name=recipeId]:checked').val());
//    console.log($('input[name=recipeId]:checked').closest("label").text());
//    console.log($("#lotNumber").val());
     var beol_exist = $(".check_beol").val();
     var feol_exist =  $(".check_feol").val();
    if ($('input[name=recipeId]:checked').length > 0)
    {
        var recipe_type =  $('input[name=recipeId]:checked').attr('data');
        if((recipe_type == 'FeolRecipe') && (feol_exist == 1))
        {
             alert('You can not able to select FEOL recipe.');
        }
        else if((recipe_type == 'BeolRecipe') && (beol_exist == 1))
        {
             alert('You can not able to select BEOL recipe.');
        }
        else
        {
            var rowNumber = $("#rowNumber").val() - 1;
            $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(0)').html('<input name="recipe' + $("#lotNumber").val() + '[]" class="recipe-input-box" value="' + $('input[name=recipeId]:checked').val() + '" type="hidden"><input name="note' + $("#lotNumber").val() + '[]" class="note-input-box" value="' + $('#userNote').val() + '" type="hidden"><div class="showDependentClass">' + $('input[name=recipeId]:checked').next("label").html() + "</div>");

            if ($(".lotTableContainer").find('.tool-cost').attr('name'))
            {
                $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(26)').html('<input name="tool_cost' + $("#lotNumber").val() + '[]" class="tool-cost" value="' + $('input[name=recipeId]:checked').attr('toolcost') + '" size="1">');
            }
            $("#addRecipeModal").modal('hide');
            updateOrderCost();
        }
    } else
    {
        alert('Please select recipe.');
    }
});

$(document).on('click', '.slotEnableDisable', function () {
//    var lotNumber  = $(this).closest('.lotTableContainer').find('.lotNumber').text();
//    var tableBody = $(this).parents('.lotTable').find('tbody');

    var thisIndex = $(this).attr('id').split('_');
//    var tableObject = $('<div/>').html($(this).closest('.lotTableContainer').html()).contents();
    console.log(thisIndex);
    //console.log(tableObject.find('input[name="slot' + thisIndex[1] + '[]"]').val());

    if ($(this).is(":checked"))
    {
        $(this).closest('.lotTableContainer').find('input[name="wafer' + thisIndex[1] + '[]"]').attr('disabled', false);
        $(this).closest('.lotTableContainer').find('input[name^="slot' + thisIndex[1] + '["]').each(function () {
//            $(this).prop('checked', false);
            $(this).attr('disabled', false);
        });
    } else
    {
        $(this).closest('.lotTableContainer').find('input[name^="slot' + thisIndex[1] + '["]').each(function () {
            //$(this).prop('checked', true);
            $(this).attr('disabled', true).prop('checked', false);
        });
        $(this).closest('.lotTableContainer').find('input[name="wafer' + thisIndex[1] + '[]"]').attr('disabled', true);
    }
    updateOrderCost();
});

$(document).on('change', '.inputPramDropDown', function (event) {
    event.preventDefault();
    console.log('.inputPramDropDown'); 
    console.log($($("ul.parent-tabs li.active").find('a').attr('href'))); 
    inputPramDropDownValues = $($($("ul.parent-tabs li.active").find('a').attr('href'))).find(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'));
});

$(document).on('click', 'a[href="#subtab"]', function (event) {
    event.preventDefault();
    $(this).parents('.my-new-panel').find("#subtab").addClass('active');
    $(this).parents('.my-new-panel').find("#suggest_subtab").removeClass('active');
    $(".mar-left").show();
    $(".my-well").show();
    var inputPramDropDownValues = $(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'));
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
    var activeProcessTypeId = $(this).find('a').attr('href');
    console.log(activeProcessTypeId);
    inputPramDropDownValues = $(activeProcessTypeId).find(".inputPramDropDown").map(function () {
        return $(this).val();
    }).get();
    
    searchRecipe(inputPramDropDownValues, $($("ul.parent-tabs li.active").find('a').attr('href')).find('li.active a').attr('data'), $("ul.parent-tabs li.active").find('a').attr('data-id'));
});

$(document).on('click', 'input[name="recipeId"]', function () {
    getRecipeNote($(this).val());
});

function getRecipeNote(recipeId)
{
    if (recipeId != 0)
    {
        $.ajax({
            type: "post",
            url: base_url_admin + "Orders/ajax-get-recipe-note",
            data: {recipeId: recipeId},
            success: function (data) {
                if (data)
                {
                    $("#recipeNoteId").empty().html(data);
                } else
                {
                    $("#recipeNoteId").empty();
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {

            }
        });
    }
}

function searchRecipe(inputPramDropDownValues, method, parameterId)
{
    console.log(inputPramDropDownValues, method, parameterId);
    if(method == 3)
    {
        $(".mar-left").hide();
        $(".my-well").hide();
    }
    else
    {
        $(".mar-left").show();
        $(".my-well").show();
    }
    $.ajax({
        type: "post",
        url: base_url_admin + "Orders/ajax-search-recipe",
        data: {inputPramDropDownValues: inputPramDropDownValues, method: method, parameterId: parameterId, recipeType: $(".my-new-tabs a[data-toggle='disable']").text()},
        success: function (data) {
            if (data)
            {
                $("#recipe-list-div").empty().html(data);
            } else
            {
                $("#recipe-list-div").empty().html('Result Not Found.');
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

function changeSlotIndexing(lot)
{
    var $j = 1;
    $(".lotNumber:contains(" + lot + ")").parents('.lotTableContainer').find('tbody tr').each(function () {
        $(this).find('.recipe-input-box:input').attr('name', "recipe" + lot + "[]");
        $(this).find('.note-input-box:input').attr('name', "note" + lot + "[]");
        $(this).find('.tool-cost:input').attr('name', "tool_cost" + lot + "[]");
        for ($i = 1; $i <= 25; $i++)
        {
            $(this).find('.slotCheckbox:input[name^="slot' + $i + '[' + lot + ']"]').attr('name', "slot" + $i + "[" + lot + "][" + $j + "]");
        }
        $j++;
    })
}

function changeSlotIndexingOnDragDrop(lot)
{
    var $j = 1;
    var $change = '';
    $(".lotNumber:contains(" + lot + ")").parents('.lotTableContainer').find('tbody tr').each(function () {
        console.log($(this).find('.slotCheckbox:input[name^="slot3"]').attr('name').substring(6, 8).replace(/\]/g, ''));
        $change = lot;
        $(this).find('.recipe-input-box:input').attr('name', "recipe" + lot + "[]");
        $(this).find('.note-input-box:input').attr('name', "note" + lot + "[]");
        $(this).find('.tool-cost:input').attr('name', "tool_cost" + lot + "[]");
        if ($(this).find('.slotCheckbox:input[name^="slot3"]').attr('name').substring(6, 8).replace(/\]/g, '') != lot)
        {
            $change = $(this).find('.slotCheckbox:input[name^="slot3"]').attr('name').substring(6, 8).replace(/\]/g, '');
        }
        for ($i = 1; $i <= 25; $i++)
        {
            $(this).find('.slotCheckbox:input[name^="slot' + $i + '[' + $change + ']"]').attr('name', "slot" + $i + "[" + lot + "][" + $j + "]");
        }
        console.log($change);
        $j++;
    })
}

function correctLotNumbers()
{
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

$(document).on('submit','[id^="suggestRecipeForm"]', function (e) {
    // alert(1);
    var value = $(this).find(".common_parameter_process").filter(function () {
        return this.value != '';
    });

    if (value.length == 0) {
        alert('Please enter your suggest recipe.');
        return false;
    } 

    e.preventDefault();    
    console.log($(this).serialize());
    $.ajax({
        type: "post",
        url: base_url_admin + "Orders/ajax-suggest-recipe",
        dataType: 'json',
        data: $(this).serialize(),
        success: function (data) {
            if (data.id !="" && data.receipe_name !="")
            {
//                alert("Rceipe_id: "+data.id+"\nRrecipe name: "+data.receipe_name);
                var rowNumber = $("#rowNumber").val() - 1;
                $(".lotTableContainer").eq($("#lotNumber").val() - 1).find('tbody tr:eq(' + rowNumber + ') td:eq(0)').html('<input name="recipe' + $("#lotNumber").val() + '[]" class="recipe-input-box" value="' + data.id + '" type="hidden"><input name="note' + $("#lotNumber").val() + '[]" class="note-input-box" value="' + data.userNote + '" type="hidden"><div class="showDependentClass">' + data.receipe_name + "</div>");
                $("#addRecipeModal").modal('hide');
            } else
            {
              alert('Something went wrong, Please try again later')  
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {

        }
    });
});

$(document).on('click', '.orderslist i.extraparams', function (e) {
    var sEmail = $(".stakeemail").val();
    var totalmail = 0;
    if ($.trim(sEmail).length == 0) {
        alert('Please enter valid email address');
        e.preventDefault();
    }
    $(".appendparam input[type=email]").each(function (index) {
        if ($(this).val() == sEmail)
        {
            alert('You can not use same email for multiple time.');
            e.preventDefault();
            totalmail = 1;
        }
    });
    if (!validateEmail(sEmail) && ($.trim(sEmail).length > 0))
    {
        alert('Invalid Email Address');
        e.preventDefault();
    }
    if (validateEmail(sEmail) && (totalmail == 0)) {
        var valueid = $(this).attr("data-attr");
        $(this).parent().next().append('<div class="appendparam orderminus"><input type="email" readonly value="' + sEmail + '" placeholder=" Ex: admin@tel.com" name="stakeholderss[]"><i class="fa fa-times minusrow"  aria-hidden="true" title="Remove Stakeholder"></i></div>');
        $(".stakeemail").val('');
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
    if ($(this).parents('tr').find('.tool-cost').val() > 0)
    {
        updateOrderCost();
    }

});

$(document).on('change', '.tool-cost:input', function () {
    updateOrderCost();
});

$(document).on("click", ".dependentRecipeClass", function(e) {
    $(e.target).popover('show');    
});

$(document).on("click", ".statuspermit", function(e) {
   alert("There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.");   
});

$('html').on('mouseup', function(e) {
    if(!$(e.target).closest('.popover').length) {
        $('.popover').each(function(){
            $(this.previousSibling).popover('hide');
        });
    }
});

function updateOrderCost()
{
    var toolCostArray = [];
    $("tr.ui-sortable-handle").each(function () {
        if ($(this).find('.tool-cost').val() > 0)
        {
            toolCostArray.push($(this).find('input[name^="slot"]:checked').length * $(this).find('.tool-cost').val());
        }
    });
    $("#orderProcessingCost").text(eval(toolCostArray.join("+")));
    $("#orderTotalCost").text(eval(toolCostArray.join("+")) + parseInt($('#selected_wafer_cost').val()));
}

$(document).on('keydown','.chosen-container',function(){
        if($(this).attr('id').indexOf('finite') >= 0)
        {
           return false;
        }
    });

$(document).on('change','.selectparam',function()
    {  
    var a = $(this).attr("data-attr"); 
    var measureval = $(this).find('option:selected:last').text();
    
    var val = $.map($(this).find('option:selected'), function (el, i) {
         var el = $(el).text();
         var el = el.substring(0, el.lastIndexOf(" ") + 1);
         return el;
     });
    if($( "select" ).hasClass( 'measure_'+a ))
    {
            var last = measureval.substring(measureval.lastIndexOf(" ") + 1, measureval.length);
            $('input[name="pv['+a+']"]').val(val);
            $(".measure_"+a).val(last);
    }
    else
    {
      $('input[name="pv['+a+']"]').val(val);
    }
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
