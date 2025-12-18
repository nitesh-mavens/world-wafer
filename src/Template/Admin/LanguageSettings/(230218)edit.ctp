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

                    <?= $this->Form->create($languageSetting, ['class' => 'form-horizontal']) ?>

                    <form method="get" class="form-horizontal">
                    
                    <div class="row">
                    
       <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label">Language Variable<span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('language_variable', ['readonly'=>'readonly','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label">English Title<span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('lang_eng', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label">Japanese Title<span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('lang_jap', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    </div>
                    
                    
                    
                    
                         
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
           <?php echo $this->Html->link('Cancel', array('controller' => 'language-settings', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button('Update Language Text', ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>

