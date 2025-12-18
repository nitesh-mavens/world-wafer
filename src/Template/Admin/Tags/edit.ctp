<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\WaferType $waferType
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<?php $organization = $this->Custom->organizations();?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?=$this->Custom->getLangSettings('EDIT_TAG_NAME', $langarray)?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?=$this->Form->create(null, ['class' => 'form-horizontal', 'id' => 'commentForm'])?>

                    <form method="get" class="form-horizontal">
                    <div class="row">

                    <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="col-lg-12 control-label">
                          <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?>
                        </label>
                            
                          <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','options' => $sites, 'class' => 'form-control',
                          'value'=> $tag->site_id,'id' => 'site-id', 'label' => false]); ?></div>
                          
                        </div>
                    </div> 
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('TAG_NAME',$langarray) ?><span class="star">*</span>
                            <?= $this->Custom->getLangSettings('TAG_NAME', $textlangarray) ?>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('tag_name', ['required'=>'false','value'=> $tag->tag_name, 'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                
                    <div class="col-md-12 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('TAG_FIELD_DESCRIPTION',$langarray) ?>
                            <?= $this->Custom->getLangSettings('TAG_FIELD_DESCRIPTION', $textlangarray) ?>
                        </label>
                             <div class="col-lg-12"><?php echo $this->Form->control('description', ['value'=> $tag->description,'class' => 'form-control','type'=>'textarea', 'label' => false]); ?></div>
                        </div>
                    </div>
                       
                    
                    </div>


                            <div class="text-right m-t-sm">
                     <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_LANGUAGE_TEXT_CANCEL_BUTTON', $langarray), array('controller' => 'tags', 'action' => 'index', '?' => $refer_url), array('class' => 'btn btn-white', 'title' => $this->Custom->getLangSettings('ADD_LANGUAGE_TEXT_CANCEL_BUTTON', $helptextlangarray))); ?>


                     <?php //if ((in_array($user_main_role_id, Configure::read('wafer_type_add_access')) && $waferType->site_id == $UserSites) || in_array($user_main_role_id, Configure::read('organization_drop_access'))) {?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_TAG_BUTTON', $langarray), ['class' => 'btn btn-primary', 'title' => $this->Custom->getLangSettings('UPDATE_TAG_BUTTON', $helptextlangarray)]); ?>
                                <?php // }?>
                   <?php // } ?>
                            </div>

                        <?=$this->Form->end()?>


                </div>
            </div>
        </div></div>
</div>

<?=$this->Html->script('jquery.js')?>
<?=$this->Html->script('jquery.validate.js')?>
<script type="text/javascript">

	$().ready(function() {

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