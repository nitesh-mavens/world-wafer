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
                    <h5><?= $this->Custom->getLangSettings('SITE_TITLE_ADD_UNIT',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($site, ['class' => 'form-horizontal','id' => 'commentForm']) ?>

                    
                    <div class="row">


                        <div class="col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_FIELD_NAME',$langarray) ?><span class="star">*</span>
                            <?= $this->Custom->getLangSettings('SITE_FIELD_NAME', $textlangarray) ?>
                             </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('site_name', ['required'=>'false','class' => 'form-control', 'label' => false,'autocomplete' => 'off']); ?></div>
                            </div>
                        </div>


                        <?php /*<div class="col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_FIELD_FLAG',$langarray) ?>
                            <?= $this->Custom->getLangSettings('SITE_FIELD_FLAG', $textlangarray) ?>
                             </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('flag', ['required'=>'false','class' => 'form-control', 'label' => false,'autocomplete' => 'off']); ?></div>
                            </div>
                        </div>


                        <div class="col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_FIELD_CURRENCY',$langarray) ?>
                            <?= $this->Custom->getLangSettings('SITE_FIELD_CURRENCY', $textlangarray) ?>
                             </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('currency', ['options' => array('USD'=>'US dollar', 'EUR'=>'Euro', 'JPY'=>'Japanese yen'),'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div>*/ ?>

                         <div class="col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_FIELD_FLAG',$langarray) ?>/<?= $this->Custom->getLangSettings('SITE_FIELD_CURRENCY',$langarray) ?>
                            <?= $this->Custom->getLangSettings('SITE_FIELD_CURRENCY', $textlangarray) ?>
                             </label>
                            <div class="col-lg-12">
                                <select title="Select your surfboard" class="selectpicker select-country form-control" name="flag">
                                    <option data-thumbnail="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/europe_flag.png" value="europe_flag.png#Europe#Euro#€">Europe  Euro (€)</option>
                                    <option data-thumbnail="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/japan_flag.jpg" value="japan_flag.jpg#JPN#YEN#¥">JPN  Japanese yen (¥)</option>
                                    <option data-thumbnail="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/usa_flag.png" value="usa_flag.png#USA#USD#$">USA  US dollar ($)</option>
                                    <option data-thumbnail="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/tia_flag.png" value="tia_flag.png#JPN#YEN#¥">TIA  Japanese yen (¥)</option>
                                </select>
                             </div>
                           </div>
                         </div>

                        <div class="col-md-4 col-sm-6 col-xs-12 custom-checkbox">
                            <div class="form-group height-label checkbox-height">
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox"  name="is_outside_japan_shipping" value="1" checked="checked"><span></span><?= $this->Custom->getLangSettings('OUTSIDE_JAPAN_CHECK',$langarray) ?></label></div></div>
                            </div>
                        </div>
                    
                    </div>

                    <div class=" text-right m-t-sm">
                         <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_SITE_CANCEL_BUTTON',$langarray), array('controller' => 'sites', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('ADD_SITE_CANCEL_BUTTON', $helptextlangarray)));?>
                         <?php echo $this->Form->button($this->Custom->getLangSettings('ADD_SITE_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('ADD_SITE_BUTTON', $helptextlangarray)]); ?>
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
                        flag: {
                            required: true,
                            normalizer: function(value){
                                return $.trim(value);
                            }
                        },
                       
                },
                messages: {
                        site_name: "Please enter a name!",
                        flag: "Please select a country!",

                        

                }
        });


         



    });
</script>








<?php /*


<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Sites'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="sites form large-9 medium-8 columns content">
    <?= $this->Form->create($site) ?>
    <fieldset>
        <legend><?= __('Add Site') ?></legend>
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

