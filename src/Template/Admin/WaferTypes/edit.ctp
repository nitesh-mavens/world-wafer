<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\WaferType $waferType
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');

?>
<?php $organization = $this->Custom->organizations(); ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('WAFER_TYPE_EDIT_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($waferType, ['class' => 'form-horizontal','id' => 'commentForm']) ?>

                    <form method="get" class="form-horizontal">
                    <input type="hidden" name="japan_id" id="japan_id" value="<?= $japanids; ?>">
                    <input type="hidden" name="site_id" id="site_id" value="<?= $selectedSites; ?>">
                    <div class="row">
                    <?php /* if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                            <?= $this->Custom->getLangSettings('COMMON_ORGANIZATION',$langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('COMMON_ORGANIZATION', $textlangarray) ?>
                            </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $organization,'required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div> 
                    <?php } */ ?>
                    <?php /** wafer type - site work chahat */
                    $disabled = "disabled";
                    if(in_array($user_main_role_id, Configure::read('organization_drop_access')))   { 
                        $disabled = "";
                        } 
                        ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                          <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?>
                            </label>
                            
                          <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','disabled'=> $disabled,'options' => $sites,'value'=> $selectedSites,'class' => 'form-control','id' => 'site-id', 'label' => false]); ?></div>
                          
                        </div>
                    </div> 
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$langarray) ?><span class="star">*</span>

                            <?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('wafer_type', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('WAFER_TYPE_PART_NUMBER',$langarray) ?><span class="star">*</span>
                            <?= $this->Custom->getLangSettings('WAFER_TYPE_PART_NUMBER', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('waferid', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_COST',$langarray) ?> <!--<span class="star">*</span> -->
                            <?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_COST', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12">
                                <div class="input-group">
                                    <span class="input-group-addon currency-sign"><?= $currencySymbol ?></span><?php echo $this->Form->control('cost', ['required'=>'false','class' => 'form-control', 'label' => false]); ?>
                                </div>
                            </div>
                        </div>
                    </div>
<!--                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?>
                             <?= $this->Custom->getLangSettings('COMMON_STATUS', $textlangarray) ?>
                        </label>
               <div class="col-lg-12"><?php echo $this->Form->control('status', ['options'=>array("0" => "Active","1" => "Inactive"),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div> -->
                    <!--div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('WAFER_TYPE_PART_NUMBER',$langarray) ?>
                            <?= $this->Custom->getLangSettings('WAFER_TYPE_PART_NUMBER', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('part_number', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div-->
                    <div class="col-lg-8 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_DESCRIPTION',$langarray) ?>
                            <?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_DESCRIPTION', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('description', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                 
                    </div>
                    
                      
                            <div class="text-right m-t-sm">
                     <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_WAFER_TYPE_CANCEL_BUTTON',$langarray), array('controller' => 'wafer-types', 'action' => 'index','?' => $refer_url), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_WAFER_TYPE_CANCEL_BUTTON', $helptextlangarray)));?>
                   <?php // if(in_array($user_main_role_id, Configure::read('wafer_type_add_access'))) { ?>
                 <?php   if((in_array($user_main_role_id, Configure::read('wafer_type_add_access')) && $waferType->site_id == $UserSites) || in_array($user_main_role_id, Configure::read('organization_drop_access')))  { ?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_WAFER_TYPE_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('UPDATE_WAFER_TYPE_BUTTON', $helptextlangarray)]); ?>
                                <?php  } ?>
                   <?php // } ?>
                            </div>
                       
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>

<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript">
 window.wafertypeid = '<?= $waferType->id ?>';
 $(document).on('change','#site-id',function(){
       // alert("test");
        var selected = $(this).val();
        var japan_id = $('#japan_id').val();
        //console.log(japan_id);
        var res = japan_id.split(",");
        $.ajax({
            type: "post",
            url: base_url + "/admin/sites/getSites/"+selected,
            data: {siteid:selected},
            dataType:'json',
            success: function (data) {
                if (data['status'] == 1){
                    $('.currency-sign').text(data['symbol']);
                }else{
                    $('.currency-sign').text(" ");
                }
            }
        });
        
       
    });
	$().ready(function() {
/** wafer type work - chahat */
    jQuery.validator.addMethod("checkName",function(value, element) {
                if(value){
                    var siteid = $("#site-id").val();
                   
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/wafer-types/check-name-exist-or-not/"+value,
                        data: "name="+value +"&site_id="+siteid+ "&id="+wafertypeid,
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
                        wafer_type: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                },
                                checkName: function (element) {
                                return true;
                                }
                            },
                            waferid: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                }
                            }

                    },
                    messages: {
                        wafer_type: {
                            required: "Wafer type must be required!",
                            checkName: "Wafer Type already exists",
                        },
                        waferid:{
                            required: "Wafer type must be required!",
                        },
                    }
            });
	});
</script>