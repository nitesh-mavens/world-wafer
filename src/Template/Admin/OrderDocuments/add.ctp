<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\OrderDocument $orderDocument
 */
?>
<?= $this->Html->css('bootstrap-select.css') ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('DOCUMENT_CREATE_TITLE',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">
                <?= $this->Form->create($orderDocument, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <div class="row">
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->langSettings('ORDER_VIEW_TITLE_DOCUMENT_NAME',$setlanguage) ?><span class="star">*</span>
                                <?= $this->Custom->langtextSettings('ORDER_VIEW_TITLE_DOCUMENT_NAME', $setlanguage) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('document_name', ['required'=>'false','class' => 'form-control', 'label' => false,'autocomplete' => 'off']); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 user_div">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                            <?= $this->Custom->langSettings('USER_FIELD_USER_ROLE',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('USER_FIELD_USER_ROLE', $setlanguage) ?>
                            </label>
                                <div class="col-lg-12 user-role-choose">
                                    <?php echo $this->Form->control('user_role', ['required'=>true,'options' => $userRoles, 'class' => 'chosen-select user-role', 'multiple'=>true, 'label' => false, 'value'=>$rolesSelected]); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 user_div">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                            <?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('COMMON_STATUS', $setlanguage) ?>
                            </label>
                                <div class="col-lg-12 order-status-choose" >
                                    <?php echo $this->Form->control('order_status', ['required'=>true,'options' => $status_all, 'class' => 'chosen-select order-status', 'multiple'=>true, 'label' => false]); ?>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class=" text-right m-t-sm">
                         <?php echo $this->Html->link($this->Custom->langSettings('EDIT_SITE_CANCEL_BUTTON',$setlanguage), array('controller' => 'order-documents', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('EDIT_SITE_CANCEL_BUTTON', $setlanguage)));?>
                         <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('ADD_DOCUMENT_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('UPDATE_SITE_BUTTON', $setlanguage)]); } ?>
                    </div>
                    
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery-3.1.1.min.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<?= $this->Html->script('bootstrap-select.js') ?>

<script>
    $().ready(function() {
        
        jQuery.validator.addMethod("uniqueDocName", function(value, element) {
            var data = "";
            $.ajax({
                url: base_url + "/admin/orders/requestuniquedoc",
                async : false,
                type: "post",
                data: {
                    'docname': $(element).val(),
                },
                success: function(response){
                    console.log(response);
                    data = response;
                }
            });

            if(data == 'Already'){
                return false;
            } else if(data == 'New') {
                return true;
            }

        }, "Document already exist.");
        
       // validate signup form on keyup and submit
        $("#commentForm").validate({
            ignore: ":hidden:not(select)" ,
                rules: {
                        'user_role[]': {
                            required: true,                            
                           // minlength: 1
                        }, 
                        'order_status[]': {
                            required: true
                        },
                        //"user_role[]": "required",
                        document_name: {
                            required: true,
                            uniqueDocName: true,
                            normalizer: function(value){
                                return $.trim(value);
                            }
                        },
                       
                    },
                messages: {
                        'user_role[]': 'Please select a user role',
                        'order_status[]' : {
                            required:  'Please select a status'
                        },
                        document_name: {
                            required: "Please insert document name.",
                            uniqueDocName: "Document already exist."
                        },
                        
                    },
                    errorPlacement: function(error, element) {
                // Add the `help-block` class to the error element
                //error.addClass("help-block");

                if (element.prop("type") === "checkbox") {
                    //error.insertAfter(element.parent("label"));
                } else if (element.hasClass('user-role')) {
                    error.appendTo(('.user-role-choose'))
                } 
                else if (element.hasClass('order-status')) {
                    error.appendTo(('.order-status-choose'))
                }else {
                    error.insertAfter(element);
                }
            },
        });
    });
</script>