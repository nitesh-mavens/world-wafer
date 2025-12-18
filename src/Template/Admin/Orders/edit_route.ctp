<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $bU
 */

use Cake\Core\Configure;
use Cake\Routing\Router;
?>

<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ROUTE_EDIT_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create($route, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'commentForm']) ?>
                    <form method="get" class="form-horizontal">
                    <input type = 'hidden' id = 'id_val' value = "<?php echo $route->id?>">
                    <div class="row">
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                                <label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('SW_PROJECT_NAME',$langarray) ?><span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('SW_PROJECT_NAME', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?= $this->Form->control('project_name', ['required' => false,'class' => 'form-control', 'label' => false,'autocomplete' => 'off']); ?></div>

                            </div>
                        </div>
                         <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SW_ROUTE_ID',$langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('SW_ROUTE_ID', $textlangarray) ?>
                                </label>
                                <input type = "text" id = "route_id" name = "route_id" value = "<?php echo $route->route_id;?>" class = "route_id_val form-control">
                                </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_UPLOAD',$langarray) ?><span class="star">*</span>

                        <?= $this->Custom->getLangSettings('DOCUMENT_FIELD_UPLOAD', $textlangarray) ?>

                    </label>
                            <div class="col-lg-12">
                                 <div class="file-up">
                        <?php echo $this->Form->control('htm', ['required' => true,'id' => 'swcsvupload','type'=>'file','class' => 'form-control swcsvupload', 'label' => false,'style' => 'display:none;']); ?>
                            <span class="btn btn-default select_image">Select file</span> 
                                <span class="image_name"></span>
                                <?php
                                    if (!empty($route->document)) {
                                        $filename = $route->document;
                                        $filename = WWW_ROOT . 'img/uploads/sw_documents/'.$filename;
                                        if(file_exists($filename)){
                                            echo h($route->document);
                                        } 
                                    } 
                                ?>
                                 </div> 
                                 <?php echo $this->Form->hidden('prev_document', ['value' => $route->document]); ?>
                        </div>
                        </div>
                    </div>
                        <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">
                            <label class="col-lg-12 control-label">
                                    Upload (.htm,.csv)
                            </label>
                            <div class="col-lg-6 show_image" style="text-align: left">
                                <img id="blah" src="" alt="your image" style="display:none; padding: 5px;" width="150" height="100" />
                                <?php echo $this->Form->control('file', ['required' => true,'type' => 'file','class' => 'form-control swcsvupload', 'label' => false, "id" => "swcsvupload"]); ?>
                                <span class="btn btn-default select_image">Select file</span> 
                                <span class="image_name"></span>
                                <input type = 'text' id="document_name" class="form-control document_name" value="" readonly="readonly" style="display:none;"/>
                                <label id="image_type_error" class="error" style="display:none;"></label>
                            </div>
                          </div>
                        </div> -->
                        
                        <!--Display sample for when user is not internal_registrant(id=3) -->
                        <!-- <?php if(in_array($user_main_role_id, Configure::read('sw_roles'))): ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SW_SAMPLE_FOR', $langarray)  ?>
                                <?= $this->Custom->getLangSettings('SW_SAMPLE_FOR', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12 sample_for_section"><?php echo $this->Form->control('sample_for', ['id' => 'sample_for', 'options' => $samplefor, 'class' => 'chosen-select form-control', 'value'=> $sampleforUserId ,'label' => false, 'required' => false]); ?></div>

                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('business_unit', ['class' => 'form-control', 'required'=> false, 'label' => false, 'options'=> $bu_unit ,'empty'=>$this->Custom->getLangSettings('SELECT_BUSINESS_UNITE_BU', $langarray)]); ?></div>

                            </div>
                        </div> -->
                     </div> <!-- end row-->

                    <div class="form-group">
                        <div class="col-sm-12 text-right">
                            <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_TOOL_BUTTON',$langarray), ['class' => 'btn btn-primary', '  title' => $this->Custom->getLangSettings('UPDATE_TOOL_BUTTON', $helptextlangarray), 'type'=>'submit' ]); ?>
                            <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_ORDER_CANCEL_BUTTON',$langarray), array('controller' => 'SwSampleRequests', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('ADD_ORDER_CANCEL_BUTTON', $helptextlangarray))); ?>

                        </div>
                        <?= $this->Form->end() ?>
                    </div>
                </div> <!-- end of ibox-content-->
            </div> <!--end of ibox float-e-margins-->
        </div> <!--end of col-lg-12 -->
    </div> <!-- end of row-->
</div><!--end of wrapper-content-inner-->
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
$(document).on("click",".select_image",function(){
    $(".swcsvupload").trigger("click");

});

$(document).on("change",".swcsvupload",function(){
    var image = $("#swcsvupload")[0].files[0];
    if (image != null && typeof image != 'undefined') {
        var size = parseFloat(image.size / 1024).toFixed(2);
        var image_name = image.name;
        var image_type = image.type.split("/");
        var extension = image_name.substr( (image_name.lastIndexOf('.') +1) );
        var extension = extension.toLowerCase();
        '','', '', '', '','','',''
        if (extension !== "csv" && extension !== "htm" && extension !== "html" ) {
            //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG, PDF, GIF, DOC, DOCX, TXT, XLS, XLSX");
            swal({
                text: "Invalid Format. Allowed Format: CSV,HTM",
                icon: "warning",
            });
            
            return false;
        }
        else if(size > 10000 ){
            //alert("Invalid Document Size. Document size must be less than 1 MB");
            swal({
                text: "Invalid Document Size. Document size must be less than 10 MB",
                icon: "warning",
            });
            return false;
        }
        else {
            $(document).find(".image_name").html(image_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
            $(document).find(".select_image").html("Change");
            
        }
    }
});
    $().ready(function() {
        var id = $('#id_val').val();
        //alert(id);
        jQuery.validator.addMethod("checkProject",function(value, element) {
                if(value){
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/orders/check-sample-exist-or-not/"+id,
                        data: "name="+value,
                        dataType:"html",
                        async: false, 
                        success: function(msg)
                        {
                            if(msg == 'exist')
                            {
                                response = false;
                            }else
                            {
                                 // alert(response);
                                response = true;
                            }
                        },
                        error:function()
                        {
                            alert("fail");
                        }
                    });
                }else
                {
                    response = true;
                }
                
                return response;
            }
        );
        jQuery.validator.addMethod("checkRoute",function(value, element) {
                if(value){
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/orders/check-route-exist-or-not/"+id,
                        data: "route="+value + '&id=' + id,
                        dataType:"html",
                        async: false, 
                        success: function(msg)
                        {
                            if(msg == 'exist')
                            {
                                response = false;
                            }else
                            {
                                 // alert(response);
                                response = true;
                            }
                        },
                        error:function()
                        {
                            alert("fail");
                        }
                    });
                }else
                {
                    response = true;
                }
                
                return response;
            }
        );
        // validate signup form on keyup and submit
        $("#commentForm").validate({
                rules: {
                        project_name: {
                            required: true,
                            normalizer: function(value){
                                return $.trim(value);
                            },
                            checkProject: function (element) {
                                return true;
                            }
                        },
                        route_id: {
                            required: true,
                            normalizer: function(value){
                                return $.trim(value);
                            },
                            checkRoute: function (element) {
                                return true;
                            },
                            },
                        htm:"required",

                },
                messages: {
                        project_name: 
                            {   
                            required:  "Please enter Project Name!",
                            checkProject: "Project Name already exists"
                            },
                        route_id:
                            {
                            required: 'Please enter Route ID!',
                            checkRoute: "Route Id already exists",
                            },
                            htm:"Please add Document!",

                }
        });
    });
</script>