<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ToolsArea $toolsArea
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('TOOL_AREA_EDIT_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($toolsArea, ['class' => 'form-horizontal','id' => 'commentForm']) ?>

                    <form method="get" class="form-horizontal">
                    
                    <div class="row">
                    <?php /** Tool area site work- chahat */
                    if(in_array($user_main_role_id, Configure::read('organization_drop_access')))   { 
                        $disabled = "";
                        }
                        else
                        {
                            $disabled = "disabled";
                            ?><input type="hidden" name="site_id" id="siteactualval" value="<?= $selectedSites ?>"> <?php
                        }
                        ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?><span class="star">*</span>
                        <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?>
                    </label>
                    <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','disabled'=> $disabled,'options' => $sites,'value'=> $selectedSites,'class' => 'form-control','id' => 'site-id', 'label' => false]); ?></div>
                        </div>
                    </div> 
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA',$langarray) ?><span class="star">*</span>
                        <?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('area', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <?php  if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                    <div class="col-md-4 col-sm-6 col-xs-12" style="display:none">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?><span class="star">*</span>
                             <?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit', ['options'=>$bu_abbr,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <?php }  ?>
<!--                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?>
                        <?= $this->Custom->getLangSettings('COMMON_STATUS', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('status', ['options'=>array("0" => "Active","1" => "Inactive"),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>-->
                    
                    <div class="col-md-8 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_DESCRIPTION',$langarray) ?>
                        <?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_DESCRIPTION', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('description', ['class' => 'form-control','type'=>'textarea', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    </div>
                    
                    
                    
                    
                         
                      
                            <div class="text-right m-t-sm">
                              <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_TOOL_AREA_CANCEL_BUTTON',$langarray), array('controller' => 'tools-area', 'action' => 'index','?' => $refer_url), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_TOOL_AREA_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_TOOL_AREA_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('UPDATE_TOOL_AREA_BUTTON', $helptextlangarray)]); ?>
                            </div>
                        
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>

<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript">
 window.toolsareaid = '<?= $toolsArea->id ?>';
	$().ready(function() {
        /** tool area work - chahat */
    jQuery.validator.addMethod("checkName",function(value, element) {
                if(value){
                    var siteid = $("#site-id").val();
                   
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/tools-area/check-name-exist-or-not/"+value,
                        data: "name="+value +"&site_id="+siteid+ "&id="+toolsareaid,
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
		$("#commentForm").validate({
			rules: {
				area: {
                    required: true,
                            normalizer: function(value){
                                return $.trim(value);
                            },
                            checkName: function (element) {
                                return true;
                        }
                }
                                
			},
			messages: {
				area:{
                        required: "Tool Area must be required!",
                        checkName: "Tool Area already exists",
                } 
				
			}
		});
	});
</script>