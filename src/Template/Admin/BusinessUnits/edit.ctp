<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\BusinessUnit $businessUnit
 */
use Cake\Core\Configure;
$checked = ($businessUnit->project_code_required == 0) ? "checked" : "";
//$checked_outside_jpn = ($businessUnit->is_outside_japan == 0) ? "checked" : "";
$checked_outside_jpn = "";
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORGANIZATION_TITLE_EDIT_UNIT',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($businessUnit, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <div class="row">
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                                <label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?><span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('site_id', ['required' => 'false','options' => $sites, 'class' => 'form-control', 'label' => false,]); ?>
                                </div>
                            </div>
                        </div>
<!--                        <div class="col-md-4 col-sm-6 col-xs-12">	
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('STATUS_TYPE_CUSTOMER_ORGANIZATION',$langarray) ?>	
                                <?= $this->Custom->getLangSettings('STATUS_TYPE_CUSTOMER_ORGANIZATION', $textlangarray) ?>	
                            </label>	
                                <div class="col-lg-12"><?php echo $this->Form->control('status_type', ['required'=>'false','options' => array(0 => 'PO ', 1 => 'Bill-back'),'class' => 'form-control', 'label' => false]); ?></div>	
                                </div>	
                        </div>-->
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_NAME',$langarray) ?><span class="star">*</span>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_NAME', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
              <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_ABBR_NAME',$langarray) ?>
                    <span class="star">*</span>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_ABBR_NAME', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('abbreviated_name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                   <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_ADDRESS',$langarray) ?>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_ADDRESS', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('physical_street_address', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
              <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_POSTAL_CODE',$langarray) ?>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_POSTAL_CODE', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('physical_postal_code', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                 <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_STATE',$langarray) ?>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_STATE', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('physical_state', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
              <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_CITY',$langarray) ?>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_CITY', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('physical_city', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
        <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_TOWN',$langarray) ?>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_TOWN', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('physical_town', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
     <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_POSTAL_CODE',$langarray) ?>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_POSTAL_CODE', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('shipping_postal_code', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
              <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_STATE',$langarray) ?>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_STATE', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('shipping_state', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
     <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_CITY',$langarray) ?>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_CITY', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('shipping_city', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
              <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_TOWN',$langarray) ?>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_TOWN', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('shipping_town', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
     <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_TELEPHONE',$langarray) ?>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_TELEPHONE', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('telephone_number', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
              <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_FAX',$langarray) ?>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_FAX', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('fax_number', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div> 
              <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_STREET',$langarray) ?>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_STREET', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('shipping_street_address', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                    <?php  $pclass = (Configure::read('default_billback_enable') == 0) ? '': 'pclass'; 
                    $disp = (Configure::read('default_billback_enable') == 0 || $businessUnit->site_id != 1) ? 'block': 'none';
                    ?>
                    <div class="col-md-4 col-sm-6 col-xs-12 custom-checkbox <?php echo $pclass ?>" style = "display:<?php echo $disp; ?>">
                        <div class="form-group height-label checkbox-height">
                            <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $checked ?> name="project_code_required" value="0" class=""><span></span><?= $this->Custom->getLangSettings('PROJECT_CODE',$langarray) ?></label></div></div>
                        </div>
                    </div>

                    <!-- <div class="col-md-4 col-sm-6 col-xs-12 custom-checkbox">
                        <div class="form-group height-label checkbox-height">
                            <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $checked_outside_jpn ?> name="is_outside_japan" value="0" class=""><span></span>Outside JPN Shipping allowed</label></div></div>
                        </div>
                    </div> -->
                        
<!--                <div class="col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?>
                         <?= $this->Custom->getLangSettings('COMMON_STATUS', $textlangarray) ?>

                     </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('status', ['required'=>false,'options'=>array("0" => "Active","1" => "Inactive", "3" => "Suggested"),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>  
                    </div>-->
                        </div>
                    

                            <div class=" text-right m-t-sm">
                                <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_ORGANIZATION_CANCEL_BUTTON',$langarray), array('controller' => 'business-units', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_ORGANIZATION_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_ORGANIZATION_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('UPDATE_ORGANIZATION_BUTTON', $helptextlangarray)]); ?>
                            </div>
                        
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>

<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
    $(document).on('change', '#site-id', function () {
            //$("#wafer-type").html("");
            var selected = $(this).val();
            if(selected == 1) {
                $('.pclass').hide();
            }
            else {
            $('.pclass').show(); 
            }
    });
window.businessunitid = '<?= $businessUnit->id ?>';
    $().ready(function() {
        var selected = $('#site-id').val();
        //alert(selected);
            if(selected == 1) {
                $('.pclass').hide();
            }
        jQuery.validator.addMethod("nameRegex", function(value, element) {    	       
            return this.optional(element) || /^[a-z0-9 ]*$/i.test(value);
        }, "Only Letters And Numbers Are Allowed");
        jQuery.validator.addMethod("checkName",function(value, element) {
                if(value){
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/business-units/check-name-exist-or-not/"+value,
                        data: "name="+value + "&id="+businessunitid,
                        dataType:"html",
                        async: false, 
                        success: function(msg)
                        {
                            if(msg == 'exist')
                            {
                                response = false;
                            }else
                            {
                                 // alert(response);
                                response = true;
                            }
                        },
                        error:function()
                        {
                            alert("fail");
                        }
                    });
                }else
                {
                    response = true;
                }
                
                return response;
            }
        );
        // validate signup form on keyup and submit
        $("#commentForm").validate({
                rules: {
                        name: {
                            required: true,
                            normalizer: function(value){
                                return $.trim(value);
                            },
                            checkName: function (element) {
                            return true;
                        }
                        },
                        abbreviated_name: {
                            required: true,
                            normalizer: function(value){
                            return $.trim(value);
                            },
                            checkName: function (element) {
                            return true;
                        },
                            nameRegex:true
                            },

                },
                messages: {
                        name: 
                        {
                        required:  "Please enter Name!",
                        checkName: "Name already exists"
                        },
                        abbreviated_name:
                            {
                            required: 'Please enter Abbreviated Name!',
                            nameRegex: 'Only Letters And Numbers Are Allowed.',
                            checkName: "Abbreviated Name already exists",
                            }

                }
        });
    });
</script>