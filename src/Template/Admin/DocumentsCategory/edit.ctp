<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DocumentsCategory $documentsCategory
 */

use Cake\Core\Configure;
?>
<?php $organization = $this->Custom->organizations();?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?=$this->Custom->langSettings('DOCUMENT_CATEGORY_EDIT_TITLE', $setlanguage)?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?=$this->Form->create($documentsCategory, ['class' => 'form-horizontal', 'id' => 'commentForm', 'enctype' => 'multipart/form-data'])?>

                    <form method="get" class="form-horizontal">

                        <div class="row">

                            <?php if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) {?>
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group"><label class="col-lg-12 control-label">
                                            <?=$this->Custom->langSettings('COMMON_ORGANIZATION', $setlanguage)?>
                                            <span class="star">*</span>

                                            <?=$this->Custom->langtextSettings('COMMON_ORGANIZATION', $setlanguage)?>
                                        </label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('organization', ['options' => $organization, 'required' => 'false', 'class' => 'form-control', 'label' => false]); ?></div>
                                    </div>
                                </div>
                            <?php }?>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group"><label class="col-lg-12 control-label"><?=$this->Custom->langSettings('DOCUMENT_CATEGORY_FIELD_CATEGORY', $setlanguage)?><span class="star">*</span>

                                        <?=$this->Custom->langtextSettings('DOCUMENT_CATEGORY_FIELD_CATEGORY', $setlanguage)?>
                                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('category', ['required' => 'false', 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>
                            <!-- <?php if (in_array($user['user_role_id'], Configure::read('doc_upload_access'))) {?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?=$this->Custom->langSettings('DOCUMENT_FIELD_UPLOAD', $setlanguage)?>
                            <?=$this->Custom->langtextSettings('DOCUMENT_FIELD_UPLOAD', $setlanguage)?>
                            </label>
                            <div class="col-lg-12">
                                <div class="file-up">
                                    <?php echo $this->Form->control('file', ['id' => 'get_image', 'type' => 'file', 'required' => 'false', 'class' => 'form-control get_image', 'label' => false, 'style' => 'display:none;']); ?>
                                    <span class="btn btn-default select_image">Select file</span>
                                    <span class="image_name"></span>
                                    <?php //echo $documentsCategory->document
    ?>
                                    <?php
if (!empty($documentsCategory->document)) {
        $filename = $documentsCategory->document;
        $filename = WWW_ROOT . 'img/uploads/documentcategory/' . $filename;

        if (file_exists($filename)) {
            //   echo $filename; exit;
            echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($documentsCategory->document) . '</i>', ['controller' => 'documents-category', 'action' => 'download', '?' => array('document' => $documentsCategory->document)], ['escape' => false, 'title' => 'Download']);
        }
    }
    ?>
                                </div>
                            </div>
                        </div>

                    <?php }?>  -->

                            <!--                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label"><?=
$this->Custom->langSettings('COMMON_STATUS', $setlanguage)?>

                        <?=$this->Custom->langtextSettings('COMMON_STATUS', $setlanguage)?>
                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('status', ['options' => array("0" => "Active", "1" => "Inactive"), 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                    </div>-->
         

                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group"><label class="col-lg-12 control-label"><?=$this->Custom->langSettings('Document', $setlanguage)?>
                                        <?=$this->Custom->langtextSettings('Document', $setlanguage)?>

                                    </label>
                                    <div class="col-lg-12">
                                        <?php
$document_file = (isset($documentsCategory['document_category_files'])) ?
$documentsCategory['document_category_files'] : "";
if (count($document_file) > 0) {?><?php foreach ($document_file as $filename) {?>
                                        <div class="document_cat_items" id="doc_<?=$filename['id']?>"> <a href="<?= $url?>img/uploads/documentcategory/<?=$filename['document_name']?>" download><?=$filename['document_name']?></a> &nbsp;<a style="text-decoration: none;"> <i class="fa fa-times minusrow remove_document" id="<?=$filename['id']?>" aria-hidden="true" title="Remove document" style="color:#ff8080;"></i></a></div>

                                    <?php }
} else {?>
                                    <div id="no_document"><?php echo  $this->Custom->langSettings('NO_DOCUMENT_ATTACHED', $setlanguage)?>
                                        </div>
                                <?php }?>
                                <div id="js_no_document" style="display:none;"> <?=
                                $this->Custom->langSettings('NO_DOCUMENT_ATTACHED', $setlanguage)?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group"><label class="col-lg-12 control-label"><?=$this->Custom->langSettings('DOCUMENT_CATEGORY_FIELD_DESCRIPTION', $setlanguage)?>
                                        <?=$this->Custom->langtextSettings('DOCUMENT_CATEGORY_FIELD_DESCRIPTION', $setlanguage)?>

                                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('description', ['class' => 'form-control', 'type' => 'textarea', 'label' => false]); ?></div>
                                </div>
                            </div>

                        </div>


              
                    <input type="hidden" name="deleted_documents" value="" id="deleted_documents">


                <div class="text-right m-t-sm">
                    <?php echo $this->Html->link($this->Custom->langSettings('EDIT_DOCUMENT_CATEGORY_CANCEL_BUTTON', $setlanguage), array('controller' => 'documents-category', 'action' => 'index'), array('class' => 'btn btn-white', 'title' => $this->Custom->getLangHelpTextSettings('EDIT_DOCUMENT_CATEGORY_CANCEL_BUTTON', $setlanguage))); ?>
                    <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('UPDATE_DOCUMENT_CATEGORY_BUTTON', $setlanguage), ['class' => 'btn btn-primary', 'title' => $this->Custom->getLangHelpTextSettings('UPDATE_DOCUMENT_CATEGORY_BUTTON', $setlanguage)]);} ?>
                </div>

                <?=$this->Form->end()?>
                </div>

            </div>
        </div>
    </div>
</div>

<?=$this->Html->script('jquery.js')?>
<?=$this->Html->script('jquery.validate.js')?>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    $().ready(function() {
        jQuery.validator.addMethod("nameRegex", function(value, element) {
            return this.optional(element) || /^[a-z\ \s]+$/i.test(value);
        }, "Name must contain only letters & space");

        // validate signup form on keyup and submit
        $("#commentForm").validate({
            rules: {
                category: {
                    required: true,
                    normalizer: function(value) {
                        return $.trim(value);
                    }
                }

            },
            messages: {
                category: "Document category must be required!",
            }
        });
    });
    $(document).on("click", ".select_image", function() {
        $(".get_image").trigger("click");

    });

    $(document).on("change", ".get_image", function() {

        var image = $("#get_image")[0].files[0];
        if (image != null && typeof image != 'undefined') {
            var size = parseFloat(image.size / 1024).toFixed(2);
            var image_name = image.name;
            var image_type = image.type.split("/");
            var extension = image_name.substr((image_name.lastIndexOf('.') + 1));
            var extension = extension.toLowerCase();
            '', '', '', '', '', '', '', ''
            if (extension !== "jpg" && extension !== "jpeg" && extension !== "png" && extension !== "pdf" && extension !== "gif" && extension !== "doc" && extension !== "docx" && extension !== "txt" && extension !== "xls" && extension !== "xlsx" && extension !== "ppt" && extension !== "pptx") {
                //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG, PDF, GIF, DOC, DOCX, TXT, XLS, XLSX");
                swal({
                    text: "Invalid Format. Allowed Format: JPG, JPEG, PNG, PDF, GIF, DOC, DOCX, TXT, XLS, XLSX, PPT, PPTX",
                    icon: "warning",
                });

                return false;
            } else if (size > 970) {
                //alert("Invalid Document Size. Document size must be less than 1 MB");
                swal({
                    text: "Invalid Document Size. Document size must be less than 1 MB",
                    icon: "warning",
                });
                return false;
            } else {
                $(document).find(".image_name").html(image_name + " <span class='remove_image' style='cursor:pointer;'>x</span>");
                $(document).find(".select_image").html("Change");

            }
        }
    });

    $(document).on("click", ".remove_image", function() {
        $(document).find(".image_name").html('');
        $(document).find(".select_image").html("Select file");
        $(document).find("input[type=file]").val('');
    });
    var deleted_images=[];
    $('.remove_document').on('click', function(e) {
        let id = e.target.id;
        swal({
                text: "Are you sure you want to delete ?",
                icon: "info",
                buttons: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                                
                                deleted_images.push(id);
                                $('#doc_' + id).remove();
                                $('#deleted_documents').val(deleted_images);
                                var numItems = $('.document_cat_items').length;
                                if (numItems == 0) {
                                    $('#js_no_document').css("display", "block")
                                }
                            } 
                        })
                    });
     
</script>
