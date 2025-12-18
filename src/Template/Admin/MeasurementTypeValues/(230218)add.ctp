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
                    <h5><?= __($this->Custom->getLangSettings('MEASUREMENT_TYPE_VALUE_CREATE_TITLE', $langarray)) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($measurementTypeValue, ['class' => 'form-horizontal']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">   
                    <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) { ?>
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group"><label class="col-lg-12 control-label">
                                            <?= $this->Custom->getLangSettings('COMMON_ORGANIZATION', $langarray) ?>
                                            <span class="star">*</span></label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $organization, 'required' => 'true', 'class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div> 
                    <?php } ?> 
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= __($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $langarray)) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('measurement_type_id', ['options'=>$measurementTypes,'required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= __($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES', $langarray)) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('measurement_unit', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    </div>
                    
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                     <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL',$langarray), array('controller' => 'measurement-type-values', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_ADD',$langarray), ['class' => 'btn btn-primary']); ?>
                            </div>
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