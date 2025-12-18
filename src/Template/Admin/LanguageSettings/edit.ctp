<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\LanguageSetting $languageSetting
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Edit Language Settings <small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($languageSetting, ['class' => 'form-horizontal','id' => 'commentForm']) ?>

                    <form method="get" class="form-horizontal">
                    
                    <div class="row">
                    
       <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label">Language Variable<span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('language_variable', ['readonly'=>'readonly','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>

<!--                    <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?>
 <?= $this->Custom->langtextSettings('COMMON_STATUS', $setlanguage) ?>

                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('status', ['options' => array("0" => "Active", "1" => "Inactive"), 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                    </div>-->
                    
                    <div class="clearfix"></div>
                    
                    <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label">English Title<span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('lang_eng', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label">Japanese Title<span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('lang_jap', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>

                      <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label">English HelpText <!-- <span class="star">*</span> --> </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('help_eng', ['class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label">Japanese HelpText <!-- <span class="star">*</span> --> </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('help_japp', ['class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    
                    </div>
                    
                    
                    
                    
                         
                
                            <div class="text-right m-t-sm">
                            <?php echo $this->Html->link($this->Custom->langSettings('EDIT_LANGUAGE_TEXT_CANCEL_BUTTON',$setlanguage), array('controller' => 'language-settings', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('EDIT_LANGUAGE_TEXT_CANCEL_BUTTON', $setlanguage)));?>
                         <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('EDIT_LANGUAGE_TEXT_UPDATE_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('EDIT_LANGUAGE_TEXT_UPDATE_BUTTON', $setlanguage)]); } ?>
           <?php /* echo $this->Html->link('Cancel', array('controller' => 'language-settings', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button('Update', ['class' => 'btn btn-primary']); */ ?>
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
            jQuery.validator.addMethod("nameRegex", function(value, element) {    	       
                return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
    	    }, "Name must contain only letters & space");
            
            // validate signup form on keyup and submit
            $("#commentForm").validate({
                    rules: {
                            language_variable: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                }
                            },
                            lang_eng: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                }
                            },
                            lang_jap: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                }
                            }
                            
                    },
                    messages: {
                            language_variable: "Please enter language variable!",
                            lang_eng: "Please enter english title!",
                            lang_jap: "Please enter japanese title!",
                }
            });
	});
</script>
