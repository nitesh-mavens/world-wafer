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
                    <h5><?= $this->Custom->langSettings('TAGS_CREATE_TITLE',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($waferType, ['class' => 'form-horizontal','id' => 'commentForm']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">

                    <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label">
                          <?= $this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->langtextSettings('SITE_NAME_FIELD_TYPE', $setlanguage) ?>
                            </label>
                            
                          <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','options' => $sites, 'class' => 'chosen-select vform-control','id' => 'site-id', 'label' => false]); ?></div>
                          
                        </div>
                    </div> 
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                            <?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$setlanguage) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->langtextSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $setlanguage) ?>
                            </label>
                            
                          <div class="col-lg-12"><?php echo $this->Form->control('order_id[]', 
                          ['id' => "order_id", 'required' => 'false','options' => $orders,
                           'multiple', 'class' => 'chosen-select-orders form-control',
                            'label' => false]); ?></div>
                        </div>
                    </div>
                        
                        
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label">
                            <?= $this->Custom->langSettings('TAG_NAME',$setlanguage) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->langtextSettings('TAG_NAME', $setlanguage) ?>
                            </label>
                            
                          <div class="col-lg-12"><?php echo $this->Form->control('tag_id[]',
                           ['required' => 'false','options' => $tags, 'multiple',
                            'class' => 'chosen-select-tags form-control','id' => 'tag_id', 'label' => false]); ?></div>
                        </div>                       
                    </div>
                       
                    
                    </div>
                    
                       
                    <div class=" text-right m-t-sm">
                        <?php echo $this->Html->link($this->Custom->langSettings('ADD_LANGUAGE_TEXT_CANCEL_BUTTON',$setlanguage), array('controller' => 'tags', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('ADD_LANGUAGE_TEXT_CANCEL_BUTTON', $setlanguage)));?>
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
        
        var selected = $(this).val();
        
        $.ajax({
            type: "post",
            url: base_url + "/admin/tags/getOrdersBySite/"+selected,
            // dataType:'json',
            success: function (data) {
                $('.chosen-select-orders').html('').trigger("chosen:updated");
                $('.chosen-select-orders').html(data).trigger("chosen:updated");
            }
        });
        
        $.ajax({
            type: "post",
            url: base_url + "/admin/tags/getTagsBySite/"+selected,
            //dataType:'json',
            success: function (data) {
                $('.chosen-select-tags').html('').trigger("chosen:updated");
                $('.chosen-select-tags').html(data).trigger("chosen:updated");
            }
        });
        
        
    });
	$(document).ready(function() {
        $('#site-id').change();
        $('.chosen-select').chosen({width: "100%",search_contains:true});
        $('.chosen-select-tags').chosen({width: "100%",search_contains:true});
        $('.chosen-select-orders').chosen({width: "100%",search_contains:true});

        /** wafer type work chahat */

            // jQuery.validator.addMethod("nameRegex", function(value, element) {    	       
            //     return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
    	    // }, "Name must contain only letters & space");
		// validate signup form on keyup and submit
            $("#commentForm").validate({
                    rules: {
                        site_id: {
                            required: true,
                        },
                        order_id: {
                            required: true,
                        },
                        tag_id: {
                            required: true,
                        }

                    },
                    messages: {
                        site_id: {
                            required: "Site must be required!",
                        },
                        order_id: {
                            required: "Please select the orders!",
                        },
                        tag_id: {
                            required: "Tag must be required!",
                        },

                    }
            });
	});
</script>
