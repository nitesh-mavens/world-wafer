<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessType $processType
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<?php // if($processType->site_id == $UserSites || in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
    <input type="hidden" name="imec_id" id="imec_id" value="<?= $imec_ids; ?>">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('PROCESS_TYPE_EDIT_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($processType, ['class' => 'form-horizontal','id' => 'processForm']) ?>

                    <form method="get" class="form-horizontal">
                    
                    <div class="row">
                    <?php /* if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                            <?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?><span class="star">*</span>
                            <?= $this->Custom->getLangSettings('COMMON_ORGANIZATION', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $bu_abbr,'required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div> 
                    <?php } */?> 
                    <?php /** process area - site work chahat */
                    $disabled = "disabled";
                    if(in_array($user_main_role_id, Configure::read('organization_drop_access')))   { 
                        $disabled = "";
                        } 
                        ?>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                          <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?>
                            </label>
                            
                          <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','disabled'=> $disabled,'options' => $sites,'value'=> $selectedSites,'class' => 'form-control','id' => 'site-id','label' => false]); ?></div>
                          
                        </div>
                    </div>   
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?><span class="star">*</span>
                         <?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('process_type', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 processCost" style="display:<?= (in_array($selectedSites, $imec_id) == true)? "inline-block" : "none"; ?>">
                        <div class="form-group height-label">
                            <label class="col-lg-12 control-label tool_cost_label" style="display:<?= (!in_array($selectedSites, $imec_id) == true)? "inline-block" : "none"; ?>">
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?>
                                <!-- <span class="star">*</span> -->
                                <?= $this->Custom->getLangSettings('TOOL_FIELD_COST', $textlangarray) ?>
                            </label>
                            <label class="col-lg-12 control-label lot_turn_label" style="display:<?= (in_array($selectedSites, $imec_id) == true)? "inline-block" : "none"; ?>">
                                <?= $this->Custom->getLangSettings('LOT_TURN',$langarray) ?>
                                <!-- <span class="star">*</span> -->
                                <?= $this->Custom->getLangSettings('LOT_TURN', $textlangarray) ?>
                            </label>
                            <div class="col-lg-12">
                                <div class="input-group">
                                    <span class="input-group-addon currency-sign"><?= $currencySymbol ?></span>
                                <?php echo $this->Form->control('cost', ['placeholder' => 'Please enter cost in number.', 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                        </div>
                    </div>
<!--                    <div class="col-md-4 col-sm-6 col-xs-12">  
                        <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?>
                            <?= $this->Custom->getLangSettings('COMMON_STATUS', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('status', ['options'=>array("0" => "Active","1" => "Inactive"),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>-->
                    <div class="col-md-8 col-sm-12 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PROCESS_TYPE_FIELD_DESCRIPTION',$langarray) ?>
                         <?= $this->Custom->getLangSettings('PROCESS_TYPE_FIELD_DESCRIPTION', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('description', ['class' => 'form-control','type'=>'textarea', 'label' => false]); ?></div>
                        </div>
                    </div>
                    </div>
                    
                    
                         
                     
                            <div class="m-t-sm text-right">
                              <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_PROCESS_AREA_CANCEL_BUTTON',$langarray), array('controller' => 'process-type', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_PROCESS_AREA_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_PROCESS_AREA_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('UPDATE_PROCESS_AREA_BUTTON', $helptextlangarray)]); ?>
                            </div>
                       
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<?php // } ?>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript">
  window.processtypeid = '<?= $processType->id ?>';
   $().ready(function() {
    $(document).on('change','#site-id',function(){
        var siteid = $(this).val();
        var selected = $(this).val();        
        var imec_id = $('#imec_id').val();
        // var resNew = imec_id.split(",");  
        if(jQuery.inArray(siteid, imec_id) !== -1){
            $('.tool_cost_label').hide();
            $('.lot_turn_label').show();   
            $('.processCost').show();
        }else{
            $('.tool_cost_label').show();
            $('.lot_turn_label').hide();
            $('.processCost').hide();
        }
        // $.each(resNew, function( index, value ) {
        //     if(value == selected){
        //         return false;
        //     }
        // });
    })
       /** process area work - chahat */
    jQuery.validator.addMethod("checkName",function(value, element) {
                if(value){
                    var siteid = $("#site-id").val();
                   
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/process-type/check-name-exist-or-not/"+value,
                        data: "name="+value +"&site_id="+siteid+ "&id="+processtypeid,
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
        jQuery.validator.addMethod("nameRegex", function(value, element) {    	       
            return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
        }, "Name must contain only letters & space");
		// validate signup form on keyup and submit
        $("#processForm").validate({
            rules: {
                        process_type: {
                            required: true,
                            normalizer: function(value){
                                return $.trim(value);
                            },
                            checkName: function (element) {
                                return true;
                        }
                },
                },
                messages: {
                    process_type: 
                        {
                        required: "Please enter process type name!",
                        checkName: "Process type Name already exist",
                        }
                }
        });
    });
</script>