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
                    <h5><?= $this->Custom->getLangSettings('DOCUMENT_CREATE_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">
                <?= $this->Form->create($orderDocument, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <div class="row">
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_DOCUMENT_NAME',$langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_DOCUMENT_NAME', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('document_name', ['required'=>'false','class' => 'form-control', 'label' => false,'autocomplete' => 'off']); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 user_div">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                            <?= $this->Custom->getLangSettings('USER_FIELD_USER_ROLE',$langarray) ?><span class="star">*</span>
                            <?= $this->Custom->getLangSettings('USER_FIELD_USER_ROLE', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12 user-role-choose">
                                    <?php echo $this->Form->control('user_role', ['required'=>true,'options' => $userRoles, 'class' => 'chosen-select user-role', 'multiple'=>true, 'label' => false, 'value'=>$rolesSelected]); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12 user_div">
                            <div class="form-group height-label"><label class="col-lg-12 control-label">
                            <?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?><span class="star">*</span>
                            <?= $this->Custom->getLangSettings('COMMON_STATUS', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12 order-status-choose" >
                                    <?php echo $this->Form->control('order_status', ['required'=>true,'options' => $status_all, 'class' => 'chosen-select order-status', 'multiple'=>true, 'label' => false]); ?>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class=" text-right m-t-sm">
                         <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_SITE_CANCEL_BUTTON',$langarray), array('controller' => 'order-documents', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_SITE_CANCEL_BUTTON', $helptextlangarray)));?>
                         <?php echo $this->Form->button($this->Custom->getLangSettings('ADD_DOCUMENT_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('UPDATE_SITE_BUTTON', $helptextlangarray)]); ?>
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