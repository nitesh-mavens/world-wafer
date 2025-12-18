<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */
?>


<?= $this->Html->css('bootstrap-select.css') ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('SITE_TITLE_EDIT_UNIT',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($site, ['class' => 'form-horizontal','id' => 'commentForm']) ?>

                    
                    <div class="row">


                        <div class="col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group height-label"><label class="col-lg-12 control-label">
                            <?= $this->Custom->langSettings('SITE_FIELD_NAME',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('SITE_FIELD_NAME', $setlanguage) ?>
                             </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('site_name', ['required'=>'false','class' => 'form-control', 'label' => false,'autocomplete' => 'off']); ?></div>
                            </div>
                        </div>


                        <?php /*<div class="col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SITE_FIELD_FLAG',$setlanguage) ?>
                            <?= $this->Custom->langtextSettings('SITE_FIELD_FLAG', $setlanguage) ?>
                             </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('flag', ['required'=>'false','class' => 'form-control', 'label' => false,'autocomplete' => 'off']); ?></div>
                            </div>
                        </div>


                        <div class="col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SITE_FIELD_CURRENCY',$setlanguage) ?>
                            <?= $this->Custom->langtextSettings('SITE_FIELD_CURRENCY', $setlanguage) ?>
                             </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('currency', ['options' => array('USD'=>'US dollar', 'EUR'=>'Euro', 'JPY'=>'Japanese yen'),'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div>*/ 
                        ?>

                         <?php  $flagvalue = $site->flag."#".$site->country."#".$site->currency."#".$site->currency_symbol;  ?>
                         <div class="col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SITE_FIELD_CURRENCY',$setlanguage) ?>
                            <?= $this->Custom->langtextSettings('SITE_FIELD_CURRENCY', $setlanguage) ?>
                             </label>
                            <div class="col-lg-12">
                                <select title="Select your surfboard" class="selectpicker select-country form-control" name="flag">
                                <option data-thumbnail="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/europe_flag.png" value="europe_flag.png#Europe#Euro#€" <?php if($flagvalue == 'europe_flag.png#Europe#Euro#€'){ ?> selected <?php } ?> >Europe  Euro (€)</option>
                                <option data-thumbnail="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/japan_flag.jpg" value="japan_flag.jpg#JPN#YEN#¥" <?php if($flagvalue == 'japan_flag.jpg#JPN#YEN#¥'){ ?> selected <?php } ?>>JPN  Japanese yen (¥)</option>
                                <option data-thumbnail="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/usa_flag.png" value="usa_flag.png#USA#USD#$" <?php if($flagvalue == 'usa_flag.png#USA#USD#$'){ ?> selected <?php } ?>>USA  US dollar ($)</option>
                                <option data-thumbnail="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/tia_flag.png" value="tia_flag.png#JPN#YEN#¥" <?php if($flagvalue == 'tia_flag.png#JPN#YEN#¥'){ ?> selected <?php } ?>>TIA  Japanese yen (¥)</option>
                                </select>
                             </div>
                           </div>
                         </div>
                         <?php /* if($show_is_outside_japan==1){ */?>  
                            
                            
                    <div class="col-md-4 col-sm-6 col-xs-12 custom-checkbox">
                        <div class="form-group height-label checkbox-height">
                            <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox"  name="is_outside_japan_shipping" value="1" <?php echo $site->is_outside_japan_shipping==1?'checked="checked"':'';?> class=""><span></span><?= $this->Custom->langSettings('OUTSIDE_JAPAN_CHECK',$setlanguage) ?></label></div></div>
                        </div>
                    </div>



                           
                         <?php /* }else{?>
                         <input type="hidden" name="is_outside_japan_shipping" value="1">
                         <?php } */?> 

                        

                    </div>
                    

                    <div class=" text-right m-t-sm">
                         <?php echo $this->Html->link($this->Custom->langSettings('EDIT_SITE_CANCEL_BUTTON',$setlanguage), array('controller' => 'sites', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('EDIT_SITE_CANCEL_BUTTON', $setlanguage)));?>
                         <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('UPDATE_SITE_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('UPDATE_SITE_BUTTON', $setlanguage)]); }?>
                    </div>
                    
                    <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<?= $this->Html->script('bootstrap-select.js') ?>


<script>
    $().ready(function() {
        jQuery.validator.addMethod("nameRegex", function(value, element) {             
            return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
        }, "Name must contain only letters & space");

        // validate signup form on keyup and submit
        $("#commentForm").validate({
                rules: {
                        site_name: {
                            required: true,
                            normalizer: function(value){
                                return $.trim(value);
                            }
                        },
                       
                },
                messages: {
                        name: "Please enter a name!",
                        

                }
        });
    });
</script>







<?php /*


<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $site->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $site->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Sites'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="sites form large-9 medium-8 columns content">
    <?= $this->Form->create($site) ?>
    <fieldset>
        <legend><?= __('Edit Site') ?></legend>
        <?php
            echo $this->Form->control('site_name');
            echo $this->Form->control('flag');
            echo $this->Form->control('currency');
            echo $this->Form->control('status');
            echo $this->Form->control('created_by');
            echo $this->Form->control('modified_by');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>

*/ ?>

