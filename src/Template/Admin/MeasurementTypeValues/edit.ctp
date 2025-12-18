<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\MeasurementTypeValue $measurementTypeValue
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
                    <h5><?= __($this->Custom->getLangSettings('MEASUREMENT_TYPE_VALUES_EDITING', $langarray)) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($measurementTypeValue, ['class' => 'form-horizontal','id' => 'commentForm']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">  
                    <?php /* if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group"><label class="col-lg-12 control-label">
                                            <?= $this->Custom->getLangSettings('COMMON_ORGANIZATION', $langarray) ?>
                                            <span class="star">*</span>
                                            <?= $this->Custom->getLangSettings('COMMON_ORGANIZATION', $textlangarray) ?>
                                        </label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $organization, 'required' => 'false', 'class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div> 
                    <?php } */ ?>   
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= __($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $langarray)) ?><span class="star">*</span>

                             <?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('measurement_type_id', ['options'=>$measurementTypes,'required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= __($this->Custom->getLangSettings('MEASUREMENT_TYPE_VALUE_HEADING', $langarray)) ?><span class="star">*</span>
 <?= $this->Custom->getLangSettings('MEASUREMENT_TYPE_VALUE_HEADING', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('measurement_unit', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    </div>
                    
                       
                            <div class=" text-right m-t-sm">
                     <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_MEASUREMENT_TYPE_UNIT_CANCEL_BUTTON',$langarray), array('controller' => 'measurement-type-values', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_MEASUREMENT_TYPE_UNIT_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_MEASUREMENT_TYPE_UNIT_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('UPDATE_MEASUREMENT_TYPE_UNIT_BUTTON', $helptextlangarray)]); ?>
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