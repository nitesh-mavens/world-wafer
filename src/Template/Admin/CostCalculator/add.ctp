<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\CostCalculator $costCalculator
 */
use Cake\Core\Configure;
$user = $this->request->session()->read('Auth.User');
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<style>
    .textbox{display:none;}
    .new-radio-button [type="radio"]:checked + label, [type="radio"]:not(:checked) + label {padding-top: 8px;}
    .tool_site{width:100%;}
img.loading-cost-image {
    margin: 10%;
}
.loadingCost {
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
</style>
<input type="hidden" id="user_role_id" value=<?php echo $user_main_role_id;?>>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('COST_CALCULATOR_ADD',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($costCalculator, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <div class="row">
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('COST_CALCULATOR_TITLE',$langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('COST_CALCULATOR_TITLE', $textlangarray) ?></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('title', ['required'=>'false','class' => 'form-control', 'label' => false,'autocomplete' => 'off']); ?></div>
                                <?php $imec_id = Configure::read('imec_id'); ?>
                                <input type="hidden" name="imec_id" id="imec_id" value="<?= $imec_id; ?>">

                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','options' => $sitesData, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY',$langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY', $textlangarray) ?></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_provided_by', ['required'=>'false','options' => $siteForWafers,'value' => $selectedSites,'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 wafer_type_visibility">
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE',$langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $textlangarray) ?></label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_type', ['required'=>'false','options' => $site_wafer_type,'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 upload_recipe">
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('UPLOAD_RECIPE_FLOW',$langarray) ?>
                                <?= $this->Custom->getLangSettings('UPLOAD_RECIPE_FLOW', $textlangarray) ?></label>
                                <div class="col-lg-12">
                                    <div class="file-up">
                                        <span class="btn btn-default select_htm" id="select_htm">Select file</span> 
                                        <span class="htm_name"></span>
                                        <?php echo $this->Form->control('file', ['required' => 'false','id' => 'csvupload','type'=>'file','class' => 'form-control csvupload', 'label' => false,'style' => 'display:none;']); ?>    
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type = "hidden" id = "cost_cal_page" value = "inactive">
                        <input type = "hidden" id = "cost_cal_add_page" value = "add">
                        <input type = "hidden" name ="uploaded_files" id = "uploaded_files" value = "">
                        <div class="col-md-4 col-sm-6 col-xs-12 choose_existing">
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SELECT_FLOW_FROM_EXISTING_ORDER',$langarray) ?>
                                <?= $this->Custom->getLangSettings('SELECT_FLOW_FROM_EXISTING_ORDER', $textlangarray) ?></label>
                                <div class="col-lg-12 custom_ptype">
                                <?php echo $this->Form->control('existing_flow', ['id' => 'existing_flow','required' => false,'class' => 'chosen-select', 'options' => $allOrder, 'label' => false ,'empty' => 'Choose From Existing Flow']); ?></div> 
                            </div>
                        </div>
                        </div>
                        <div class= "row">
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="new-radio-button">
                                <input  id="recipe_btn" class = "cost_radio_btn" value="recipe" checked name = "cost_radio_btn" type="radio" ><label for="recipe_btn">Recipes</label>
                                <input id="tool_btn" class = "cost_radio_btn"  value="tool" name = "cost_radio_btn"  type="radio"><label id ="tool_btn_label" for="tool_btn">HEX ID(Tools)</label> 
                            </div>
                        </div>
                    </div>
                    <div class= "row">  
                    <div class=" text-right m-t-sm">
                        <?php echo $this->Form->button($this->Custom->getLangSettings('SAVE_COST_BUTTON',$langarray), ['name'=>'save_cost','class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('SAVE_COST_BUTTON', $helptextlangarray)]); ?>
                    </div>
                    <input type = "hidden" id = "selected_file" value = "">
                    <span style = 'display:none' id="lotforcsv"></span>
                    <span style = 'display:none' id="existingrecipes"></span>
                    <span style = 'display:none' id="checkedinputs"></span>
                    <div id="order-placement">
                        <div class="order-scroll">
                            <div class="order-fixblock" id="orderGraphicsContainerDiv">
                                <?php /*if($id){
                                    echo $this->element('add_existing_lot_html');
                                }else{*/
                                    echo $this->element('add_lot_html');
                                    echo $this->element('tool_cost_html');
                                //}
                                ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class=" text-right m-t-sm">
                        <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_ORGANIZATION_CANCEL_BUTTON',$langarray), array('controller' => 'cost-calculator', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('ADD_ORGANIZATION_CANCEL_BUTTON', $helptextlangarray)));?>

                        <?php echo $this->Form->button($this->Custom->getLangSettings('SIDEBAR_MENU_CREATE_ORDER',$langarray), ['name'=>'create_order','class' => 'btn btn-primary create_order_btn','title' =>  $this->Custom->getLangSettings('SIDEBAR_MENU_CREATE_ORDER', $helptextlangarray)]); ?>

                        <?php echo $this->Form->button($this->Custom->getLangSettings('SAVE_COST_BUTTON',$langarray), ['name'=>'save_cost','class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('SAVE_COST_BUTTON', $helptextlangarray)]); ?>
                    </div>
                    <div class="col-sm-12 text-right">
                    <?php 
                    $tiaSite = Configure::read('tia_site_id');
                            $markupSite = Configure::read('markup_site_id');$markupSiteValue = Configure::read('markup_site_value');
                            $desc_sign = "";
                            $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
                            $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
                            $discount_included_site_id = Configure::read('discount_included_site_id');
                            $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
                            $round_down_cost_included_site_id = Configure::read('round_down_cost_included_site_id');
                            $round_down_cost_included_site_id_string = implode(",",$round_down_cost_included_site_id);
                            $wafer_cost_not_included_site_id_string = implode(",",$wafer_cost_not_included_site_id);
                            $round_up_cost_included_site_id_string = implode(",",$round_up_cost_included_site_id);
                            $markupSiteValueString = json_encode($markupSiteValue);
                            $wafer_count_discount_case = json_encode($wafer_count_discount_case);
                            $discountWaferCount = Configure::read('discount_wafer_count');
                            $discountSiteValue = Configure::read('discount_site_value');
                            $discountSiteValueString = json_encode($discountSiteValue);
                            $discount_included_site_id_string = implode(",",$discount_included_site_id);
                            $tia_site_id_string = implode(",",$tiaSite);

                        //    echo $markupSiteValueString; die();
                            $markupSiteString = implode(",",$markupSite);
                            $countable_mark_up_cost = 0;
                            $tia_markup_desc = 0;
                            $desc_sign = "";
                            $waferCost = 0;
                    ?>
                   <?php if(!empty($allSites)){
                            
                                foreach($allSites as $k => $site){ 
                                    $markupValue = (in_array($site['site_id'],$markupSite)) ? $markupSiteValue[$site['site_id']] : 0;
                                    $markupLabel = in_array($site['site_id'],$tiaSite) ? $this->Custom->getLangSettings('MANAGEMENT_COST', $langarray) : $this->Custom->getLangSettings('MARK_UP', $langarray);
                                    if(in_array($site['site_id'],$tiaSite)) {
                                            //$tia_markup_desc = 1;
                                            //$desc_sign = "*";
                                        } 
                                    ?>
                            <div style="display:none" class="col-sm-3 text-right pull-right processingsites <?= 'site'.$site['site_id'].'class';?>">
                                            <div class="orderWaferCost" id = "orderWaferCost<?='_'.$site['site_id'];?>" style="display:none"><?php
                                            $waferCost = 0;
                                                /*if ($costCalculator->wafer_type) {
                                                    echo $this->Custom->getLangSettings('ORDER_WAFER_COST_FIELD', $langarray) . ":". $this->Custom->getSiteCurrencySymbol($costCalculator->wafer_provided_by);
                                                    echo $waferCost = $costCalculator->wafer_count * $costCalculator->wafer_cost;
                                                }*/
                                            // $mark_up = $costCalculator->wafer_processing_cost + $waferCost;
                                            // $markup = ($mark_up * 5)/100; ?>
                                            </div>
                                        <div class="orderTotalCostClass">
                                            <div class="processingsites <?= 'site'.$site['site_id'].'class';?>"><?= $site['site_name'].' '.$this->Custom->getLangSettings('ORDERS_LABEL_PROCESSING_COST', $langarray). ": ".$site['currency_symbol'];?><span id="<?= 'site'.$site['site_id'];?>"><?= (isset($site['processingcost'])) ? $site['processingcost'] : 0;?></span>
                                            </div> 
                                            <?php if(in_array($site['site_id'],$markupSite)) { ?>
                                            <div class="orderTotalCostClass"><?php echo $markupLabel." ". $markupValue."%".$desc_sign.": ".$site['currency_symbol']; ?><span id="orderMarkupCost_old" class="<?= 'site'.$site['site_id'].'markupcost';?>"></span></div> 
                                            <?php } ?>
                                        </div>
                                        <?php if ($tia_markup_desc == 1) {
                                            ?>  <div class="col-sm-12">
                                            <?php echo "<p class='suggestednote'>* TIA amount not rounded up </p>"; ?> </div> 
                                            <?php } ?>

                                    </div> 
                                <?php }
                            } ?>
                            <!--<div class="col-sm-12 text-right">
                            <div class="orderTotalCostClass">
                                <?php echo $this->Custom->getLangSettings('ORDER_TOTAL_COST',$langarray)." $"; ?><span id="orderProcessingCost">0</span>
                            </div> 
                            </div>-->
                              
                            </div>
                          <div class = "col-sm-12">
                            <?php foreach($allSites as $site){ ?>
                                <div class = "col-sm-3 text-right pull-right toolCostDiv <?= 'toolCostsite'.$site['site_id']?>"> 
                                    <div class="totalToolCost <?= 'toolsite'.$site['site_id'].'class';?>" style="display:none"  ><?php echo $site['site_name']." Tool Cost : ".$site['currency_symbol']?><span id="toolcostvalue" class="<?= 'site'.$site['site_id'].'toolcost';?>"></span></div> 
                            </div> 
                            <?php }?>
                        </div>
                            <div class="markupSiteArray" style="display:none"><?= $markupSiteString ?></div>
                            <div class="waferCostNotIncludeArray" style="display:none"><?= $wafer_cost_not_included_site_id_string ?></div>
                           
                           <div class="roundUpCostIncludeArray" style="display:none"><?= $round_up_cost_included_site_id_string ?></div>
                           <div class="roundDownCostIncludeArray" style="display:none"><?= $round_down_cost_included_site_id_string ?></div>
                           <div class="markupSiteValueArray" style="display:none"><?=  $markupSiteValueString ?></div>
                           <div class="wafer_count_discount_case" style="display:none"><?=  $wafer_count_discount_case ?></div>
                           <div class="discountSiteValueArray" style="display:none"><?=  $discountSiteValueString ?></div>
                           <div class="discountWaferCountValue" style="display:none"><?=  $discountWaferCount ?></div>
                           <div class="discountIncludeArray" style="display:none"><?= $discount_included_site_id_string ?></div>
                           <div class="tiaSiteArray" style="display:none"><?= $tia_site_id_string ?></div>
                    </div>
                     
                    <?= $this->Form->end() ?>
                    <?= $this->Form->create(null, [
                                'url' => [
                                    'controller' => 'Recipes',
                                    'action' => 'recipesExportCsv'
                                ],
                                'id' => 'costcalcrecipes',
                                'style' => 'display:none'
                            ]); 
                            
                            echo $this->Form->control('recipeids', ['type' => 'textarea', 'style' => 'display:none']);
                            //echo $this->Form->textarea('recipe_ids'); ?>
                       
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->Html->script('jquery.validate.js') ?>
<script>
     $(document).ready(function () {
         updateOrderCostTool();
        $('#cost_cal_page').val("active");
        $('#costCalcToolHtml').hide();
        /*if($('#wafer-provided-by').val() != 0) {
            var waferId = $('#wafer-type').val(); 
            if(waferId != 0)
            {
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
                    // updateOrderCostCalc();

                }
            }); 
            }
        }*/
         updateOrderCost();
    })
    var removeButtonHTML = '&nbsp;<button type="button" class="btn btn-info btn-xs removeLotbtn" ><?= $this->Custom->getLangSettings('ORDER_REMOVE_LOT_TEXT',$langarray) ?></button></div></div>';
    $(document).ready(function () {
        $(document).on('change', '#wafer-provided-by', function () {
            if ($(this).val() == 0)
            {
                $(".wafer_type_visibility").hide();
                $('.orderWaferCost').hide();
                $('#selected_wafer_cost_calc').val(0);
                $('#wafer-type').val(0);
                if ($("input[name='cost_radio_btn']:checked").val() != "tool"){
                updateOrderCost();
                }
               
              } else
            {
                $('.orderWaferCost').hide();
                $('#selected_wafer_cost_calc').val(0);
                $('#wafer-type').val(0);
                $(".wafer_type_visibility").show();
                updateOrderCost();
            }
        });

        $(document).on('change', '#wafer-type', function () {
            if ($("input[name='cost_radio_btn']:checked").val() != "tool"){
                    updateOrderCost();
            }
            else {
               updateOrderCostTool(); 
            }
        });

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
        //$(this).closest('tr').find('.tool_hex_id').html('');        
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
        $(this).closest('tr').find('.SuggestNote').text($data);
        //$(this).closest('tr').find('td:eq(1)').html($data);
        $(this).closest('tr').find('.tool-cost').val(00);
        $(this).closest('tr').find('.tool_hex_id').html('');
        
    })

    $(document).on("click",".boxtext",function(event){   
        $main = $(this);
        $(this).hide(500);
        //$(this).prop('disabled', true);
        $data = $(this).closest('td').next('td').find('.note-input-box').val();       
        $(this).closest('td').next('td').find('.recipe-help-tip').hide(500);
        if($data == 0){
            $data = '';
        }
        //$main.closest('tr').find('.emptyrecipe').attr('active','active');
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
    
    $(document).on("click","#select_htm",function(){
        var selected = $('#selected_file').val();
        //if(selected != "") {
           swal({
                text: "Do you want to add new file ?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $("#csvupload").trigger("click");
                } 
            });   
        // }
        // else {
        //     $("#csvupload").trigger("click");
        // }
    });

     /**  upload recipe file */
    $(document).on('change', '#csvupload', function(){
        var lotnumber = $('.uploadcsv').parent().parent().find('.lotNumber').html();
        //console.log(lotnumber);
        var unchecked = [];
        var recipelength = $('.uploadcsv').parent().parent().parent().find('input[name="recipe'+lotnumber+'[]"]').length;
        for ($i = 1; $i <= 25; $i++)
        {
            if($i != 1) {
                $('#slotEnableDisable_'+$i).prop('checked', false);
                prop = false;
            }
            else {
                var prop = $('.uploadcsv').parent().parent().parent().find('#slotEnableDisable_'+$i).prop('checked');
            }
            
            if(prop == false){
                unchecked.push($i);
            }

        }
        for ($i = 1; $i <= 25; $i++) {
            if($i != 1) {
                for ($j = 1; $j <= recipelength; $j++) {
                    $('.slotCheckbox:input[name="slot' + $i + '[' + lotnumber + '][' + $j + ']"]').attr('disabled', true).prop('checked', false);
                }
            }
        }
        $('#lotforcsv').html(lotnumber);
        $('#existingrecipes').html(recipelength+1);
        $('#checkedinputs').text(unchecked);

        var file = $(this)[0].files[0];
        if (file != null && typeof file != 'undefined') {
            var size = parseFloat(file.size);
            var max_size = parseFloat(1024 * 1024 * 10);
            // alert(size);
            var file_name = file.name;
            var file_type = file.type.split("/");
            var extension = file_name.substr( (file_name.lastIndexOf('.') +1) );
            var extension = extension.toLowerCase();
            if (extension !== "htm" && extension !== "csv") {
                //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG, PDF, GIF, DOC, DOCX, TXT, XLS, XLSX");
                swal({
                    text: "Invalid Format. Allowed Format: htm/csv",
                    icon: "warning",
                });

                return false;
            }
            if (size > max_size) {
               
                swal({
                    text: "Invalid File Size. Maximum Allowed Size: 10MB",
                    icon: "warning",
                });

                return false;
            }
        }
        var upload = new Upload(file);
        // maby check size or type here with upload.getSize() and upload.getType()

        // execute upload
        upload.doUpload();

    });

    /** // upload recipe file */
     $(document).on('change', '.tool_site', function () {
         var selected_site = $(this).val();
         var tr = $(this).closest("tr");

           // alert(selected_site);
            $.ajax({
            type: "post",
            url: base_url + "/admin/cost-calculator/ajaxGetToolBySite",
            data: 'id=' + selected_site + '&page=add',
            dataType: 'json',
            async: false,
            success: function (data) {
                $('#tool_btn_label').text("");
                $('#tool_btn_label').text(data.text);
                    $('.tool_heading').text("");
                $('.tool_heading').text(data.text);
                if (data.msg == 'Success') {
                    
                        tr.html("");
                        tr.html(data.html);
                    
                    $('.chosen-select').chosen({width: "100%",search_contains:true});
                    updateOrderCostTool();
                }
                else {
                    tr.html("");
                        tr.html(data.html);
                    $('.chosen-select').chosen({width: "100%",search_contains:true});
                    updateOrderCostTool();
                }
            }
        });

    });

    $(document).on('change', '#site-id', function () {
        //$("#wafer-type").html("");
        var selected = $(this).val();
        $('#siteactualval').val(selected);
        var option_selected = $('.tool_hexid option:selected').val();
        
        /* $.ajax({
            type: "post",
            url: base_url + "/admin/orders/ajaxGetWaferProvidedBySite",
            data: 'id=' + selected,
            dataType: 'json',
            success: function (data) {
                if (data.msg == 'Success') {
                
                    $("#wafer-provided-by").html(data.html);
                    $(".wafer_type_visibility").hide();
                    $('#selected_wafer_cost_calc').val(0);
                    $('.orderWaferCost').hide();
                    $("#wafer-provided-by").val(0);
                    $("#wafer-type").val(0);
                   if ($("input[name='cost_radio_btn']:checked").val() != "tool"){
                    updateOrderCost();
                    }
                }
            }
        });*/
    });

        var Upload = function (file) {
            this.file = file;
        };

        Upload.prototype.getName = function() {
        return this.file.name;
        };

        Upload.prototype.doUpload = function () {
            var select_type = $('#selected_file').val();
            var image_name = this.getName();
            var that = this;
            var overwrite_recipe = true;
            if(select_type == '') {
            var overwrite_recipe = true;
            uploadFile(overwrite_recipe,that);
            } 
            else{
                swal({
                text: "Are you sure you want to overwrite ?",
                icon: "info",
                buttons: ["No", "Yes"],
            })
            .then(function(willChange){
                if (willChange) {
                     overwrite_recipe = true;
                     $('#uploaded_files').val(image_name);
                } 
                else {
                    //alert("hii");
                    if($('#uploaded_files').val() != "")
                    {
                       var vv = $('#uploaded_files').val(); 
                       $('#uploaded_files').val(vv +','+ image_name);
                    }
                    overwrite_recipe = false; 
                }
                uploadFile(overwrite_recipe,that);
                });
            }        

           
               
             
           
        //var overwrite = $('#overwrite').is(':checked'); 
        // console.log("--------" + overwrite + "--------");
        
    };

    function uploadFile(overwrite_recipe,that) {
        var page = 'add';
        var lotnumber = $('#order-placement').parent().find('#lotforcsv').html();
        var checkedinputs = $('#order-placement').parent().find('#checkedinputs').html();
        if(!checkedinputs){
            checkedinputs = "empty";
        }
        var existingrecipes = $('#order-placement').parent().find('#existingrecipes').html();
        if(overwrite_recipe == true){
            existingrecipes = '';
        }
        //console.log(overwrite_recipe);
         var csv = $("#csvupload")[0].files[0];
        if (csv != null && typeof csv != 'undefined') {
                var size = parseFloat(csv.size / 1024).toFixed(2);
                var csv_name = csv.name;
                var csv_type = csv.type.split("/");
                console.log(csv_type[1]);
                var doc_type = csv_type[1];
                
                var formData = new FormData();
                formData.append("file", csv, csv_name);
                formData.append("upload_file", true);
                formData.append('layout', 'cost_calculator');
                console.log(formData);
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/orders/upload-recipe-csv/"+lotnumber+"/"+page+"/"+checkedinputs+"/"+doc_type+"/"+existingrecipes,
                    data: formData,
                    dataType:'json',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function (data) {
                        //console.log(data);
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
                                    text: "No recipe to upload or Something wrong with your file.",
                                    icon: "warning",
                                });
                            }else{
                                if(overwrite_recipe){
                                    var recipe = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').html(' ');
                                    //console.log(recipe);   
                                }
                                $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').append(data['recipes']);
                                $("#classified_csv").modal('hide');
                                updateOrderCost();
                                $('#selected_file').val("exist");
                            }
                        }

                    }
                });

                //$(document).find(".image_name").html(csv_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
                $(document).find(".select_csv").html("Change");

            
            readURL(that);
            }else{
                swal({
                    text: "Please select file.",
                    icon: "warning",
                });
                return false;
            }

                
             
    }
    $(document).on("change","#existing_flow",function(e){

        var order_id = $(this).val();
        if(order_id){
            swal({
                text: "Are you sure to change the existing flow of cost calculator?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/existingFlowAddOrder/" + order_id,
                        //   url: base_url + "/admin/orders/existingflow/" + order_id+"/",
                        data: 'layout=cost_calculator',
                        dataType: 'html',
                        success: function (data){
                            
                            if(data){
                                $('#orderGraphicsContainerDiv').html('');
                                $('#orderGraphicsContainerDiv').html(data);
                                $('.orderWaferCost').hide();
                                $('#costCalcToolHtml').hide();
                                $('#selected_file').val("exist");
                                updateOrderCost();
                                sortableTable();
                                swal({
                                    text: "Cost Calculator Flow Assigned Successfully!",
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


    $(document).on('click', '.exportrecipes', function () {
        var str = [];
        var attr = $(this).attr('rel');
        //alert(attr);
        $("#" + attr + " .recipe-input-box").each(function(){
        if($(this).val() != ""){
        str.push($(this).val());
        }
        });
        //console.log(str);
        if(str == 0) {
            swal({
                    text: "No Recipe To Export!",
                    icon: "warning",
                });
        }
        else {
        //    console.log(str);
        htmlC = str.join(',');
        $('#recipeids').text(htmlC);
        $('#costcalcrecipes').submit();
        }
    });
    
    $(document).on('click', '.cost_radio_btn', function () { 
        $(".loadingCost").show();
        updateOrderCost();
    if($(this).val() == "tool"){
        updateOrderCostTool();
        $('.create_order_btn').hide();
        $('.choose_existing').hide();
        $('.upload_recipe').hide();
        $('.costCalcRecipeHtml').hide();
        $('#costCalcToolHtml').show();
    }
    else {
        $('.toolCostDiv').hide();
        $('.create_order_btn').show();
        $('.choose_existing').show();
        $('.upload_recipe').show();
        $('.costCalcRecipeHtml').show();
        $('#costCalcToolHtml').hide();
    }
      setTimeout(function(){
           $(".loadingCost").hide();
        },500)
      
    });
    /** name validation */
    $(document).ready(function() {
        jQuery.validator.addMethod("nameRegex", function(value, element) {             
            return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
        }, "Name must contain only letters & space");
        jQuery.validator.addMethod("nameRegex11", function(value, element) { 
            if($("#wafer-provided-by").val() != "0"){                
                return value;  
            }
            return true; 
        }, "Please select wafer type.");

        // validate signup form on keyup and submit
        $("#commentForm").validate({
                rules: {
                        title: {
                            required: true,
                            normalizer: function(value){
                                return $.trim(value);
                            }
                        },
                        wafer_type: {
                        nameRegex11:function (element) {
                             return true;
                        
                        }
                    },
                },
                messages: {
                        title: "Please enter a name!",
                        wafer_type: "Please select wafer type."
                }
        });
    });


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

</script>
<input type="hidden" name="japan_id" id="japan_id" value="<?= $japanids ?>">
<?= $this->element('Modal/add_recipe') ?>
