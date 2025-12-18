<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_EDIT_PROFILE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($user, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <div class="row">
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                            <label class="col-lg-12 control-label">     
                             <?= $this->Custom->getLangSettings('USER_FIELD_FIRST',$langarray) ?><span class="star">*</span>
                            </label>
                            <div class="col-lg-12">
							<?php echo $this->Form->control('first_name', ['required'=>false,'class' => 'form-control', 'label' => false]); ?>
                            </div>
                            </div>
                    </div>
                    
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                            <label class="col-lg-12 control-label">     
                             <?= $this->Custom->getLangSettings('USER_FIELD_LAST',$langarray) ?><span class="star">*</span>
                            </label>
                            <div class="col-lg-12">
							<?php echo $this->Form->control('last_name', ['required'=>false,'class' => 'form-control', 'label' => false]); ?>
                            </div>
                            </div>
                    </div>
                    
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                            <label class="col-lg-12 control-label">     
                             <?= $this->Custom->getLangSettings('USER_FIELD_PHONE',$langarray) ?><span class="star">*</span>
                            </label>
                            <div class="col-lg-12">
							<?php echo $this->Form->control('phone', ['required'=>false,'class' => 'form-control', 'label' => false]); ?>
                            </div>
                            </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                            <label class="col-lg-12 control-label">     
                            <?= $this->Custom->getLangSettings('USER_FIELD_SIVIEW',$langarray) ?>
                            </label>
                            <div class="col-lg-12">
							<?php echo $this->Form->control('siview_userid', ['required'=>false,'class' => 'form-control', 'label' => false]); ?>
                            </div>
                            </div>
                    </div>
                    </div>
                    
                        
                        
                        
                      
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                 			 <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL',$langarray) , array('controller' => 'dashboard', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                             <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE',$langarray) , ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>

<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<?= $this->Html->script('mask.js') ?>
<?= $this->Html->script('custom.js') ?>


<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';

</script>
<script>
	$().ready(function() {
		$("#commentForm").validate({
			rules: {
				first_name: "required",
				last_name: "required",
                             	phone: {
                                        required: true,
                                        phoneno: true
				}
                                
			},
			messages: {
				first_name: "Please enter a first name",
				last_name: "Please enter a last name",
                                phone: {
					required: "Please enter a phone number",
					phoneno: "Please enter a valid phone number."
				}
			}
		});
	});
</script>