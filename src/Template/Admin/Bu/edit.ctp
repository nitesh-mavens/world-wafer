<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $bU
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('BU_EDIT_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($bU, ['class' => 'form-horizontal','id' => 'commentForm']) ?>

                    <form method="get" class="form-horizontal">
                    <!--<input type="hidden" name="refer_url" value="<?= $refer_url; ?>">-->
                    <div class="row">
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?><span class="star">*</span>
                             <?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['options'=>$bu_abbr,'class' => 'form-control', 'id' => 'bu-id','label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('BU_NAME_FIELD',$langarray) ?><span class="star">*</span>
                        <?= $this->Custom->getLangSettings('BU_NAME_FIELD', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('BU_WIP_LIMIT',$langarray) ?> 
                            <?= $this->Custom->getLangSettings('BU_WIP_LIMIT', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('wip_limit', ['required'=>'false','class' => 'form-control', 'label' => false,'type'=>'number']); ?></div>
                        </div>
                    </div> -->
                    
                   </div>
                    <div class="text-right m-t-sm">
                    <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_BUSINESS_UNIT_CANCEL_BUTTON',$langarray),['action' => 'index','?' => $refer_url], array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_BUSINESS_UNIT_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_BUSINESS_UNIT_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('UPDATE_BUSINESS_UNIT_BUTTON', $helptextlangarray)]); ?>
                            </div>
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>

<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript">
window.buid = '<?= $bU->id ?>';

	$().ready(function() {
        jQuery.validator.addMethod("checkName",function(value, element) {
                if(value){
                    var bu_id = $("#bu-id").val();
                    // alert('value');
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/bu/check-name-exist-or-not/"+value,
                        data: "name="+value +"&buid="+bu_id+ "&id="+buid,
                        dataType:"html",
                        async: false,
                        //data: "name="+value + '&buid=' + bu_id+ "&id="+buid,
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
				name: {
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
				name:{
                        required: "Please insert business unit name.",
                        checkName: "Name already exists",
                        
                } 
				
			}
		});
	});
</script>