<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Document $document
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('SMTP_FIELD_SETTINGS', $setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create("/", ['type' => 'file','class' => 'form-horizontal', 'id' => 'smtp_setting']) ?>
                   
                    <form method="get" class="form-horizontal">
                    <div class="row">
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SMTP_FIELD_USERNAME', $setlanguage) ?><span class="star">*</span> </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('username', ['class' => 'form-control', 'label' => false,'placeholder' => 'example@gmail.com','value' => !empty($row[0])?$row[0]:""]); ?></div>
                        
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SMTP_FIELD_PASSWORD', $setlanguage) ?><span class="star">*</span></label>
                            <div class="col-lg-12">
                        <?php echo $this->Form->control('password', ['type' => 'text','class' => 'form-control', 'label' => false,'placeholder' => 'Email password','value' => !empty($row[1])?$row[1]:""]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SMTP_FIELD_HOST', $setlanguage) ?><span class="star">*</span></label>
                            <div class="col-lg-12">
                                <?php 
                                echo $this->Form->control('host', ['class' => 'form-control','label' => false,'placeholder' => 'smtp.gmail.com','value' => !empty($row[2])?$row[2]:""]); ?></div>
                        </div>
                    </div>

                      <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SMTP_FIELD_PORT', $setlanguage) ?><span class="star">*</span></label>
                            <div class="col-lg-12">
                                <?php 
                                echo $this->Form->control('port', ['class' => 'form-control','label' => false,'placeholder' => '465','value' => !empty($row[3])?$row[3]:""]); ?></div>
                        </div>
                    </div>
                    
                    </div>
                    
                    
                        
                  
                    
                         
                        
        
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                                <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('RESET_SMTP_SETTING_BUTTON', $setlanguage),array('class' => 'btn btn-warning','type' => 'reset','title' =>  $this->Custom->getLangHelpTextSettings('RESET_SMTP_SETTING_BUTTON', $setlanguage))); } ?>
                                <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('UPDATE_SMTP_SETTING_BUTTON', $setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('UPDATE_SMTP_SETTING_BUTTON', $setlanguage)]); } ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<?= $this->Html->script('custom.js') ?>
<script>

$(document).ready(function () {
    $(document).on("keypress","#port",function(evt){
        if (evt.which > 57)
        {
          evt.preventDefault();
        }
      });
   jQuery("#smtp_setting").validate({
        // Specify the validation rules
        rules: {
        "username": {
                required: true,    
            },
            "password": {
                required: true,           
            },
            "host": {
                required: true, 
                validate_hostname: true

            },
           "port": {
                required: true,                             
                number: true
            }, 
           
           
                  
        },
        // Specify the validation error messages
        messages: {
            "username": {
                required: "Please enter username"
            },
            "password": {
                required: "Please enter password"

            },
            "host": {
                required: "Please enter host",              
            },
            
            "port": {
                required: "Please enter port number",              
            },           
                   
        }
    });
});
</script>