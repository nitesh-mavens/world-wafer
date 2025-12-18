<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessType $processType
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('PROCESS_TYPE_CREATE_TITLE',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($processType, ['class' => 'form-horizontal','id' => 'processForm']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">
                    <?php /* if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                    
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                          <?= $this->Custom->langSettings('COMMON_ORGANIZATION',$setlanguage) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->langtextSettings('COMMON_ORGANIZATION', $setlanguage) ?>
                            </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $bu_abbr,'required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div> 
                    <?php } */ ?>
                    <?php 
                   /** process area site work- chahat */
                    if(in_array($user['user_role_id'], Configure::read('organization_drop_access')))   { 
                        $disabled = "";
                        }
                        else
                        {
                            $disabled = "disabled";
                            ?><input type="hidden" name="site_id" id="siteactualval" value="<?= $selectedSites ?>"> <?php
                        } 
                        ?>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                          <?= $this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->langtextSettings('SITE_NAME_FIELD_TYPE', $setlanguage) ?>
                            </label>
                            
                          <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','disabled'=> $disabled,'options' => $sites,'value'=> $selectedSites,'class' => 'form-control','id' => 'site-id', 'label' => false]); ?></div>
                          
                        </div>
                    </div> 
                     
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('PROCESS_AREA_FIELD_TYPE',$setlanguage) ?><span class="star">*</span>

                            <?= $this->Custom->langtextSettings('PROCESS_AREA_FIELD_TYPE', $setlanguage) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('process_type', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-8 col-sm-12 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('PROCESS_TYPE_FIELD_DESCRIPTION',$setlanguage) ?>
                        <?= $this->Custom->langtextSettings('PROCESS_TYPE_FIELD_DESCRIPTION', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('description', ['class' => 'form-control','type'=>'textarea', 'label' => false]); ?></div>
                        </div>
                    </div>
                    </div>
                    
                    
                            <div class="text-right m-t-sm">
                     <?php echo $this->Html->link($this->Custom->langSettings('ADD_PROCESS_AREA_CANCEL_BUTTON',$setlanguage), array('controller' => 'process-type', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('ADD_PROCESS_AREA_CANCEL_BUTTON', $setlanguage)));?>
                                <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('ADD_PROCESS_AREA_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('ADD_PROCESS_AREA_BUTTON', $setlanguage)]); } ?>
                            </div>
                       
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
   $().ready(function() {
   /** process area work chahat */
    jQuery.validator.addMethod("checkName",function(value, element) {
                if(value){
                    var siteid = $("#site-id").val();
                    // alert('value');
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/process-type/check-name-exist-or-not/"+value,
                        data: "name="+value + '&site_id=' + siteid,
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