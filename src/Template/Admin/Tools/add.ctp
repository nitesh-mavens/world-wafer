<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Tool $tool
 */
use Cake\Core\Configure;
$tools_site_change_permission = Configure::read('tools_site_change_permission');
$tool_type_change_permission = Configure::read('tool_type_change_permission');
?>
<style>

input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}
/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}

</style>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?php $languageSetting  = $this->viewVars['lang_record']; ?>
                        <?= $this->Custom->getLangSettings('TOOL_CREATE_TITLE',$langarray) ?>
                        <small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($tool, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'commentForm']) ?>
                    <input type="hidden" name="japan_id" id="japan_id" value="<?= $japanids; ?>">
                    <input type="hidden" name="imec_id" id="imec_id" value="<?= $imec_ids; ?>">                    
                    <input type="hidden" name="site_id" id="site_id" value="<?= $selectedSites; ?>">
                    <?php 
                    $disabled = 'disabled';
                    if(in_array($user_role_id,$tools_site_change_permission)){
                        $disabled = '';
                    }
                    ?>
                    <div class="row">
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?>
                            </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','disabled' => $disabled ,'options' => $sites,'value'=> $selectedSites,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">     
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE',$langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12 custom_ptype"><?php echo $this->Form->control('process_type_id', ['required' => true,'multiple' => 'multiple', 'class' => 'chosen-select', 'options' => $processTypes, 'label' => false]); ?></div>
                            </div>

                        </div>
                        <?php 
                            // $toolowner = "block";
                            // if(in_array($selectedSites, $imec_id) == true){
                            //     $toolowner = "none";
                            // }
                        ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 tool_owner_div" style="display:<?= (!in_array($selectedSites, $imec_id) == true)? "inline-block" : "none"; ?>">
                            <div class="form-group height-label"><label class="col-lg-12 control-label" for="tool_owner">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER',$langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER', $textlangarray) ?>

                           </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('tool_owner', ['required' => false, 'class' => 'form-control', 'label' => false, 'id' => 'tool_owner']); ?></div>
                            </div>

                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?>
                                <span class="star">*</span>

                                <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12 "><?php echo $this->Form->control('tool_name', ['required' => false, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12 tool_owner_email_div" style="display:<?= (!in_array($selectedSites, $imec_id) == true)? "inline-block" : "none"; ?>">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER_EMAIL',$langarray) ?>
                                 <!--<span class="star">*</span>-->

                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER_EMAIL', $textlangarray) ?>
                             </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('tool_owner_email', ['required' => false, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_MANUFACTURER',$langarray) ?>
                                <span class="star remove_required_tM" style="display:<?= (!in_array($selectedSites, $imec_id) == true)? "inline-block" : "none"; ?>">*</span>

                                <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_MANUFACTURER', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('tool_manufacturer', ['required' => false, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>
                        <?php //if(!in_array($selectedSites, $japan_id) == true)
                        //{
                            ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 hexidDiv" style="display:<?= (!in_array($selectedSites, $imec_id) == true)? "inline-block" : "none"; ?>">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?>
                                <span class="star remove_required" style="display:<?= (!in_array($selectedSites, $japan_id) == true)? "inline-block" : "none"; ?>">*</span>

                                <?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('hex_id', ['required' => false, 'type' => 'text', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>
                        <?php //} ?>

                        <div class="col-md-4 organization_tool col-sm-6 col-xs-12 select_business_unit">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_ORGANIZATION',$langarray) ?>
                                <span class="star">*</span>

                                <?= $this->Custom->getLangSettings('TOOL_FIELD_ORGANIZATION', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['required' => false, 'options' => $businessUnits,'value' => 1,'class' => 'form-control select_business', 'empty' => 'Please Select', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-4 department_tool col-sm-6 col-xs-12 select_department">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_DEPARTMENT',$langarray) ?>

                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_DEPARTMENT', $textlangarray) ?>
                                 </label>
                                <div class="col-lg-12 department_drop"><?php echo $this->Form->control('department_id', ['required' => false, 'class' => 'form-control departments', 'empty' => 'Please Select', 'label' => false]); ?></div>
                            </div>

                        </div>
                        
                        
                       <div class="col-md-4 col-sm-6 col-xs-12 business_unit_name">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_ENTER_ORGANIZATION',$langarray) ?>
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_ENTER_DEPARTMENT_NAME', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('business_unit_name', ['required' => false, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                      <div class="col-md-4 col-sm-6 col-xs-12 department_name">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                  <?= $this->Custom->getLangSettings('TOOL_FIELD_ENTER_DEPARTMENT_NAME',$langarray) ?>

                                  <?= $this->Custom->getLangSettings('TOOL_FIELD_ENTER_DEPARTMENT_NAME', $textlangarray) ?>
                               </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('department_name', ['required' => false, 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_APPLICATION',$langarray) ?>
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_APPLICATION', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12">

                                    <?php echo $this->Form->control('application', ['required' => false, 'class' => 'form-control m-b', 'label' => false]); ?>
                                </div>
                            </div>

                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA',$langarray) ?>
                                 <span class="star">*</span>
                                 <?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA', $textlangarray) ?>
                              </label>
                                <div class="col-lg-12 toolArea"><?php echo $this->Form->control('area', ['required' => false, 'options' => $tool_area, 'empty' => 'Please Select' , 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

<!--                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSING_TIME',$langarray) ?>
                               <span class="star">*</span>

                        <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSING_TIME', $textlangarray) ?>
                           </label>
                                <div class="col-lg-12">


                                    <?php echo $this->Form->control('processing_time', ['placeholder' => 'Time estimation in minutes', 'type' => 'number', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>-->

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 tool_type_div" style="display:<?= (!in_array($selectedSites, $imec_id) == true)? "inline-block" : "none"; ?>">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_TYPE',$langarray) ?>

                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_TYPE', $textlangarray) ?>
                                </label>
                                <?php
                                $disabled = "";
                                $value = 1;
                                if(in_array($selectedSites, $japan_id)){
                                    if(!in_array($user_role_id,$tool_type_change_permission)){
                                        $disabled = "disabled";
                                    }                                    
                                    $value = "0";
                                }
                                ?>
                                <div class="col-lg-12 toolType"><?php echo $this->Form->control('tool_type', ['options' => array('1' => 'BEOL' , '2' => 'BOTH','0' => 'FEOL' ), 'class' => 'form-control','value' => $value,'label' => false,'disabled'=>$disabled]); ?></div>
                                <input type="hidden" id="tooTypeNew" name="tool_type" value="<?= ($value) ? $value : 0 ?>">
                            </div>
                        </div>

<!--                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                  <?= $this->Custom->getLangSettings('TOOL_FIELD_EQUIVALENT_TOOL_SELECTION',$langarray) ?>
                                  <?= $this->Custom->getLangSettings('TOOL_FIELD_EQUIVALENT_TOOL_SELECTION', $textlangarray) ?>
                                 </label>


                                <div class="col-lg-12 no-pad">  
                                    <div class="col-lg-12 m-l-n chosen-select-main">
                                        <?php echo $this->Form->control('equivalent_tools', ['options' => $equi_tools, 'multiple' => 'multiple', 'class' => 'chosen-select', 'label' => false]); ?></div></div>

                            </div>

                        </div>-->

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                                <label class="col-lg-12 control-label tool_cost_label" style="display:<?= (!in_array($selectedSites, $imec_id) == true)? "inline-block" : "none"; ?>">
                                    <?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?>
                                    <span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('TOOL_FIELD_COST', $textlangarray) ?>
                                </label>
                                <label class="col-lg-12 control-label lot_turn_label" style="display:<?= (in_array($selectedSites, $imec_id) == true)? "inline-block" : "none"; ?>">
                                    <?= $this->Custom->getLangSettings('LOT_TURN',$langarray) ?>
                                    <span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('LOT_TURN', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <span class="input-group-addon currency-sign"><?= $currencySymbol ?></span>
                                    <?php echo $this->Form->control('cost', ['placeholder' => 'Please enter cost in number.', 'class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                            </div>

                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TAG_NAME',$langarray) ?>
                                <?= $this->Custom->getLangSettings('TAG_NAME', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12 toolType">
                                    <?php echo $this->Form->control('tag_id', ['multiple' => 'multiple', 'class' => 'form-control chosen-select', 'options' => $tags, 'label' => false ]); ?>
                                </div>
                            </div>
                        </div>
<!--                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_WAIT_TIME',$langarray) ?>
                               <span class="star">*</span>
                               <?= $this->Custom->getLangSettings('TOOL_FIELD_WAIT_TIME', $textlangarray) ?>

                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wait_time', ['placeholder' => 'Time estimation in minutes', 'type' => 'number', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>-->
                        
                        
						
                            
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSES',$langarray) ?>

                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSES', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('processes', ['type' => 'textarea', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>

                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_MEMO',$langarray) ?>
                                 <?= $this->Custom->getLangSettings('TOOL_FIELD_MEMO', $textlangarray) ?>
                               </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('Memo', ['type' => 'textarea', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>

                        </div>




                    </div>






                        <div class=" text-right m-t-sm">
                            <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_TOOL_CANCEL_BUTTON',$langarray), array('controller' => 'tools', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('ADD_TOOL_CANCEL_BUTTON', $helptextlangarray))); ?>
                            <?php echo $this->Form->button($this->Custom->getLangSettings('ADD_TOOL_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('ADD_TOOL_BUTTON', $helptextlangarray)]); ?>
                        </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery-3.1.1.min.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';

</script>
<script>
    $(document).on('change','#tool-type',function(){
        $('#tooTypeNew').val($(this).val());
    })
    $(document).on('change', '#process-type-id', function () {
        var process_type = $(this).val();
        var siteid = $('#site-id').val();
        var imec_id = $('#imec_id').val();
        if(jQuery.inArray(siteid, imec_id) !== -1){
            if(process_type){
                $.ajax({
                    type: "post",
                    url: base_url + "admin/process-type/ajax-get-process-cost",
                    data: 'id=' + process_type,
                    success: function (data) {
                        if(data){                        
                            $("#cost").val(data);
                            //$("#area").prepend('<option value="" selected>Please Select Tools Area</option>');                   
                        }
                        
                    }
                });  
            }
        }
        
        
    });

    $(document).on('change', '#site-id', function () {
        var dInput = $(this).val();
        $.ajax({
            type: "post",
            url: base_url + "admin/process-parameters/ajax-get-process-type",
            data: 'id=' + dInput,
            success: function (data) {
                $('#process-type-id').html('').trigger("chosen:updated");
                $('#process-type-id').html(data).trigger("chosen:updated")
                //$("#process-type-id").html(data);
                // $("#processtype").prepend("<option value = 'select' selected='selected'>Please Select</option>");
                
            }
        }); 

        $.ajax({
            type: "get",
            url: base_url + "admin/tags/getTagsBySite/"+dInput,
            success: function (data) {
                $('#tag-id').html('').trigger("chosen:updated");
                $('#tag-id').html(data).trigger("chosen:updated")
                
            }
        }); 
    });

    $(document).on('change', '#site-id', function () {
            var dInput = $(this).val();
             $.ajax({
                type: "post",
                url: base_url + "admin/tools-area/ajax-get-tools-area",
                data: 'id=' + dInput,
                success: function (data) {
                    if(data){                        
                        $("#area").html(data);
                        //$("#area").prepend('<option value="" selected>Please Select Tools Area</option>');                   
                    }
                    
                }
            });  
        });
    $(document).on('change','#site-id',function(){
        
        $(".toolArea select").find(":selected").removeAttr("selected");
        var ress = $(".toolArea select").html();
        $(".toolArea select").html('');
        $(".toolArea select").html(ress);
        //console.log(ress);
        //$(".toolArea select").find("option").each(function () {
            //if ($(this).val() == selectedProduct) {
                //$(this).attr("selected", true);
                //return false;
            //}
        //});
        
        var siteid = $(this).val();
        var selected = $(this).val();
        var japan_id = $('#japan_id').val();
        var imec_id = $('#imec_id').val();
        var resNew = imec_id.split(",");
        //console.log(japan_id);
        var res = japan_id.split(",");
        console.log(res);
        $('#siteactualval').val(selected);
        $.each(res, function( index, value ) {
            //alert( index + ": " + value );
            //console.log(value +'-------'+ selected);
            if(value == selected){
                $('.remove_required').hide();
                $('.remove_required_tM').show();
                $('.tool_type_div').show();
                $('.hexidDiv').show();
                $('.tool_owner_div').show();
                $('.tool_owner_email_div').show();
                $('.tool_cost_label').show();
                $('.lot_turn_label').hide();
                $(".toolType select").find(":selected").removeAttr("selected");
                $('.toolType select option:contains("FEOL")').prop('selected', true);
                $('#tooTypeNew').val($('#tool-type').val());
                //$('.toolType select').attr('disabled', true);
                return false;
            }else{
                $.each(resNew, function( index1, value1 ) {
                    if(value1 == selected){ 
                        
                        $('.remove_required_tM').hide();
                        $('.tool_type_div').hide();
                        $('.hexidDiv').hide();
                        $('.tool_owner_div').hide();
                        $('.tool_owner_email_div').hide();  
                        $('.tool_cost_label').hide();
                        $('.lot_turn_label').show();                                                
                    }else{
                        $('.remove_required').show();
                        $('.remove_required_tM').show();
                        $('.tool_type_div').show();
                        $('.hexidDiv').show();
                        $('.tool_owner_div').show();
                        $('.tool_owner_email_div').show();
                        $('.tool_cost_label').show();
                        $('.lot_turn_label').hide();
                    }
                });             
                //$('.toolType select').attr('disabled', false);
                //$('.toolType select option:eq(0)').prop('selected', true);
               
            }
        });
        //alert(data);
        $.ajax({
            type: "post",
            url: base_url + "/admin/sites/getSites/"+siteid,
            data: {siteid:siteid},
            dataType:'json',
            success: function (data) {
                if (data['status'] == 1){
                    if(jQuery.inArray(siteid, imec_id) !== -1){
                        $('.currency-sign').text(" ");
                    }else{
                        $('.currency-sign').text(data['symbol']);
                    }                    
                }else{
                    $('.currency-sign').text(" ");
                }
            }
        });
    })
    $(document).ready(function () {
      $(".select_business_unit").hide();
      $(".select_department").hide();
      $(".department_name").hide();
      $(".business_unit_name").hide();     
        $(document).on('change', '.select_business', function () {
            if($(this).val() != "")
            {
                if($(this).val() == 0)
                {
                    $(".department_name").show();
                    $(".business_unit_name").show(); 
                    $(".select_department").hide();
  $(".organization_tool").addClass("col-md-4");
						      $(".department_tool").addClass("col-md-4");
                              $(".organization_tool").removeClass("col-md-2");
						      $(".department_tool").removeClass("col-md-2");
                }
                else
                {
                    var dInput = $(this).val();
//                    $.ajax({
//                        type: "post",
//                        url: base_url + "/admin/users/ajax-get-departments",
//                        data: 'id=' + dInput,
//                        success: function (data) {
//                            if(data != "")
//                            {
//                              $(".organization_tool").removeClass("col-md-4");
//						      $(".department_tool").removeClass("col-md-4");
//                              $(".organization_tool").addClass("col-md-2");
//						      $(".department_tool").addClass("col-md-2");
//                              $(".department_name").hide();
//                              $(".business_unit_name").hide(); 
//                              $(".department_drop").show();
//                              $(".department_drop").html(data);
//                              $(".select_department").show();    
//                            }
//                            else
//                            {
//                                $(".department_drop").hide();   
//                                $(".select_department").hide();
//                                $(".organization_tool").addClass("col-md-4");
//                                $(".department_tool").addClass("col-md-4");
//                                $(".organization_tool").removeClass("col-md-2");
//                                $(".department_tool").removeClass("col-md-2");
//                            }
//
//                        }
//                    });  
                }
            }
            else
            {
    						  $(".organization_tool").addClass("col-md-4");
						      $(".department_tool").addClass("col-md-4");
                              $(".organization_tool").removeClass("col-md-2");
						      $(".department_tool").removeClass("col-md-2");
                $(".select_department").hide();
                $(".department_name").hide();
                $(".business_unit_name").hide(); 
            }
        });
    });
</script>

<script>
    $().ready(function () {

        // validate signup form on keyup and submit
        $("#commentForm").validate({
            ignore: "#business-unit-name, #department-name, #business-unit-id",
            rules: {
                "process_type_id[]" : "required",
                tool_owner: {
                    required: function(){
                        var selected = $("#site-id").val();
                        var imec_id = $('#imec_id').val();
                        var resNew = imec_id.split(",");
                        if(jQuery.inArray(selected, resNew) !== -1){
                            //console.log(selected+'----');
                            return false;
                        }
                        return true;
                    },
                    normalizer: function(value){
                        return $.trim(value);
                    }
                },
                area: {
                    required: true,
                    normalizer: function(value){
                        return $.trim(value);
                    }
                },
                tool_name: {
                    required: true,
                    normalizer: function(value){
                        return $.trim(value);
                    }
                },
                hex_id: {
//                    required: function (element) {
//                        return ($("#business-unit-id").val() != "");
//                    },
                    required: function(){
                        var selected = $("#site-id").val();
                        var japan_id = $('#japan_id').val();
                        var res = japan_id.split(",");
                        if(jQuery.inArray(selected, res) !== -1){
                            //console.log(selected+'----');
                            return false;
                        }                        
                        var imec_id = $('#imec_id').val();
                        var resNew = imec_id.split(",");
                        if(jQuery.inArray(selected, resNew) !== -1){
                            //console.log(selected+'----');
                            return false;
                        }
                        return true;                        
                    },
                    normalizer: function(value){
                        return $.trim(value);
                    }
                },
                tool_manufacturer: {
                    required: function(){
                        var selected = $("#site-id").val();
                        var imec_id = $('#imec_id').val();
                        var resNew = imec_id.split(",");
                        if(jQuery.inArray(selected, resNew) !== -1){
                            //console.log(selected+'----');
                            return false;
                        }
                        return true;
                    },
                    normalizer: function(value){
                        return $.trim(value);
                    }
                },
                business_unit_id: "required",
                equivalent_tools: "required",
//                tool_owner_email: {
//                    required: true,
//                    email: true
//                },
//                processing_time: {
//                    required: true,
//                    number: true
//                },
//                wait_time: {
//                    required: true,
//                    number: true
//                },
                cost: {
                    required: true,
                    number: true
                },
                business_unit_name: {
                              required: function (element) {
                                  return ($("#business-unit-name").val() == "");
                              }
                },
                department_name: {
                              required: function (element) {
                                  return ($("#department-name").val() == "");
                              }
                },
                department: {
                              required: function (element) {
                                  return ($(".department_id").val() == "");
                              }
                }
            },
            messages: {
                "process_type_id[]": "Please select a process type",
                tool_owner: "Please enter a tool owner",
                tool_name: "Please enter a tool name",
                hex_id: "Please enter a hex id",
                tool_manufacturer: "Please enter a tool manufacturer",
                business_unit_id: "Please select a organization",
                business_unit_name: "Please enter a organization name", 
                department_name: "Please enter a department name", 
                department: "Please select a department name",
                equivalent_tools: "Please select a equivalent tools",
                //tool_owner_email: "Please enter a valid email address",
                //processing_time: "Please enter a valid number format",
                //wait_time: "Please enter a valid number format",
                cost: "Please enter a valid number format",
                area: "Please select tool area"
            },
//            //errorElement: "em",
            errorPlacement: function(error, element) {
                // Add the `help-block` class to the error element
                //error.addClass("help-block");

                if (element.prop("type") === "checkbox") {
                    //error.insertAfter(element.parent("label"));
                } else if (element.hasClass('chosen-select')) {
                    error.insertAfter(('.chosen-drop'))
                } else {
                    error.insertAfter(element);
                }
            },
////            highlight: function(element, errorClass, validClass) {
////                //$(element).parents(".col-sm-5").addClass("has-error").removeClass("has-success");
////            },
////            unhighlight: function(element, errorClass, validClass) {
////                //$(element).parents(".col-sm-5").addClass("has-success").removeClass("has-error");
////            }
        });
    });
</script>