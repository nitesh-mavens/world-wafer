<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\MeasurementTypeValue $measurementTypeValue
 */
use Cake\Core\Configure;
?>
<?php $organization = $this->Custom->organizations(); ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= __($this->Custom->langSettings('MEASUREMENT_TYPE_VALUES_EDITING', $setlanguage)) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($measurementTypeValue, ['class' => 'form-horizontal','id' => 'commentForm']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">  
                    <?php /* if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group"><label class="col-lg-12 control-label">
                                            <?= $this->Custom->langSettings('COMMON_ORGANIZATION', $setlanguage) ?>
                                            <span class="star">*</span>
                                            <?= $this->Custom->langtextSettings('COMMON_ORGANIZATION', $setlanguage) ?>
                                        </label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $organization, 'required' => 'false', 'class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div> 
                    <?php } */ ?>   
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= __($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $setlanguage)) ?><span class="star">*</span>

                             <?= $this->Custom->langtextSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $setlanguage) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('measurement_type_id', ['options'=>$measurementTypes,'required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= __($this->Custom->langSettings('MEASUREMENT_TYPE_VALUE_HEADING', $setlanguage)) ?><span class="star">*</span>
 <?= $this->Custom->langtextSettings('MEASUREMENT_TYPE_VALUE_HEADING', $setlanguage) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('measurement_unit', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    </div>
                    
                       
                            <div class=" text-right m-t-sm">
                     <?php echo $this->Html->link($this->Custom->langSettings('EDIT_MEASUREMENT_TYPE_UNIT_CANCEL_BUTTON',$setlanguage), array('controller' => 'measurement-type-values', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('EDIT_MEASUREMENT_TYPE_UNIT_CANCEL_BUTTON', $setlanguage)));?>
                                <?php if($view_only != 2){  echo $this->Form->button($this->Custom->langSettings('UPDATE_MEASUREMENT_TYPE_UNIT_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('UPDATE_MEASUREMENT_TYPE_UNIT_BUTTON', $setlanguage)]); } ?>
                            </div>
                        
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>

<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
</script>


<script>
    
    $().ready(function() {
        jQuery.validator.addMethod("nameRegex", function(value, element) {    	       
            return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
        }, "Name must contain only letters & space");
            // validate signup form on keyup and submit
            $("#commentForm").validate({
                    rules: {
                            measurement_unit: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                }
                            }

                    },
                    messages: {
                            measurement_unit: "Please enter measurement type unit!",

                    }
            });
    });
    
    $(document).ready(function () {     
        $(document).on('change', '#organization', function () {
                    var dInput = $(this).val();
                    $.ajax({
                        type: "post",
                        url: base_url + "admin/measurement-type-values/ajax-get-type",
                        data: 'id=' + dInput,
                        success: function (data) {
                            $("#measurement-type-id").html(data);
                        }
                    });  
            });
        });
</script>