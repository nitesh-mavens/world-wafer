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
                    <h5><?= $this->Custom->langSettings('ADD_NEW_TAG',$setlanguage) ?><small></small></h5>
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
                            
                          <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','options' => $sites, 'class' => 'form-control','id' => 'site-id', 'label' => false]); ?></div>
                          
                        </div>
                    </div> 
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('TAG_NAME',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('TAG_NAME', $setlanguage) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('tag_name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                
                    <div class="col-md-12 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('TAG_FIELD_DESCRIPTION',$setlanguage) ?>
                            <?= $this->Custom->langtextSettings('TAG_FIELD_DESCRIPTION', $setlanguage) ?>
                        </label>
                             <div class="col-lg-12"><?php echo $this->Form->control('description', ['class' => 'form-control','type'=>'textarea', 'label' => false]); ?></div>
                        </div>
                    </div>
                       
                    
                    </div>
                    
                       
                    <div class=" text-right m-t-sm">
                        <?php echo $this->Html->link($this->Custom->langSettings('ADD_LANGUAGE_TEXT_CANCEL_BUTTON',$setlanguage), array('controller' => 'tags', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('ADD_LANGUAGE_TEXT_CANCEL_BUTTON', $setlanguage)));?>
                        <?php if($view_only != 2){  echo $this->Form->button($this->Custom->langSettings('ADD_WAFER_TYPE_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('ADD_WAFER_TYPE_BUTTON', $setlanguage)]);} ?>

                    </div>
                
                 <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>

<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
    // $(document).on('change','#site-id',function(){
    //    // alert("test");
    //     var selected = $(this).val();
    //     var japan_id = $('#japan_id').val();
    //     //console.log(japan_id);
    //     var res = japan_id.split(",");
    //     $.ajax({
    //         type: "post",
    //         url: base_url + "/admin/sites/getSites/"+selected,
    //         data: {siteid:selected},
    //         dataType:'json',
    //         success: function (data) {
    //             if (data['status'] == 1){
    //                 $('.currency-sign').text(data['symbol']);
    //             }else{
    //                 $('.currency-sign').text(" ");
    //             }
    //         }
    //     });
        
       
    // });
	$().ready(function() {
        /** wafer type work chahat */

            // jQuery.validator.addMethod("nameRegex", function(value, element) {    	       
            //     return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
    	    // }, "Name must contain only letters & space");
		// validate signup form on keyup and submit
            $("#commentForm").validate({
                    rules: {

                            tag_name: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                }
                            }

                    },
                    messages: {
                        tag_name: {
                            required: "Tag name must be required!",
                        },

                    }
            });
	});
</script>
