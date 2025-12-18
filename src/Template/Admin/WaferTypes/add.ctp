<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\WaferType $waferType
 */
use Cake\Core\Configure;
?>
<?php $organization = $this->Custom->organizations(); ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('WAFER_TYPE_CREATE_TITLE',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($waferType, ['class' => 'form-horizontal','id' => 'commentForm']) ?>

                    <form method="get" class="form-horizontal">
                    <input type="hidden" name="japan_id" id="japan_id" value="<?= $japanids; ?>">
                    <input type="hidden" name="site_id" id="site_id" value="<?= $selectedSites; ?>">
                    <div class="row">
                   <?php  /* if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label">
                            <?= $this->Custom->langSettings('COMMON_ORGANIZATION',$setlanguage) ?>
                                <span class="star">*</span>
                                 <?= $this->Custom->langtextSettings('COMMON_ORGANIZATION', $setlanguage) ?>
                            </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $organization,'required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div> 
                    <?php } */  ?> 
                    
                   <?php /** wafer type site work- chahat */
                    if(in_array($user['user_role_id'], Configure::read('organization_drop_access')))   { 
                        $disabled = "";
                        }
                        else
                        {
                            $disabled = "disabled";
                            ?><input type="hidden" name="site_id" id="siteactualval" value="<?= $selectedSites ?>"> <?php
                        } 
                        ?>
                   <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label">
                          <?= $this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->langtextSettings('SITE_NAME_FIELD_TYPE', $setlanguage) ?>
                            </label>
                            
                          <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','disabled'=> $disabled,'options' => $sites,'value'=> $selectedSites,'class' => 'form-control','id' => 'site-id', 'label' => false]); ?></div>
                          
                        </div>
                    </div> 
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('WAFER_TYPE_FIELD_WAFER_TYPE', $setlanguage) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('wafer_type', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('WAFER_TYPE_PART_NUMBER',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('WAFER_TYPE_PART_NUMBER', $setlanguage) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('waferid', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('WAFER_TYPE_FIELD_COST',$setlanguage) ?> <!--<span class="star">*</span> -->
                            <?= $this->Custom->langtextSettings('WAFER_TYPE_FIELD_COST', $setlanguage) ?>
                        </label>
                            <div class="col-lg-12">
                                <div class="input-group">
                                    <span class="input-group-addon currency-sign"><?= $currencySymbol ?></span><?php echo $this->Form->control('cost', ['required'=>'false','class' => 'form-control', 'label' => false]); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('WAFER_TYPE_PART_NUMBER',$setlanguage) ?>
                            <?= $this->Custom->langtextSettings('WAFER_TYPE_PART_NUMBER', $setlanguage) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('part_number', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div-->
                        
                    <div class="col-md-8 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('WAFER_TYPE_FIELD_DESCRIPTION',$setlanguage) ?>
                            <?= $this->Custom->langtextSettings('WAFER_TYPE_FIELD_DESCRIPTION', $setlanguage) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('description', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                       
                    
                    </div>
                    
                       
                            <div class=" text-right m-t-sm">
                                <?php echo $this->Html->link($this->Custom->langSettings('ADD_WAFER_TYPE_CANCEL_BUTTON',$setlanguage), array('controller' => 'wafer-types', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('ADD_WAFER_TYPE_CANCEL_BUTTON', $setlanguage)));?>
                                <?php if($view_only != 2){  echo $this->Form->button($this->Custom->langSettings('ADD_WAFER_TYPE_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('ADD_WAFER_TYPE_BUTTON', $setlanguage)]); } ?>

                            </div>
                        
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>

<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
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
        /** wafer type work chahat */
    jQuery.validator.addMethod("checkName",function(value, element) {
                if(value){
                    var siteid = $("#site-id").val();
                    // alert('value');
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/wafer-types/check-name-exist-or-not/"+value,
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
                        waferid: {
                            required: "Wafer type must be required!",
                        },

                    }
            });
	});
</script>
