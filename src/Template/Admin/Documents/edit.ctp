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
                    <h5><?= $this->Custom->getLangSettings('DOCUMENT_EDITING_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($document, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'editDocumentForm']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_TYPE',$langarray) ?>
                         <?= $this->Custom->getLangSettings('DOCUMENT_FIELD_TYPE', $textlangarray) ?>

                    </label>
                                    <div class="col-lg-12"><?php
                                        echo $this->Form->control('film_type', ['options' =>$doc_cateogry, 'class' => 'form-control', 'label' => false]);
                                        ?></div>

                                </div>
                    </div>
                    
<!--                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?>

                         <?= $this->Custom->getLangSettings('COMMON_STATUS', $textlangarray) ?>
                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('status', ['options' => array("0" => "Active", "1" => "Inactive"), 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                    </div>-->
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_ACCESS_LEVEL',$langarray) ?>

                         <?= $this->Custom->getLangSettings('DOCUMENT_FIELD_ACCESS_LEVEL', $textlangarray) ?>
                    </label>
                                    <div class="col-lg-12">
<?php
echo $this->Form->control('access_level', ['options' => $bu_abbr,'empty'=>'Entire TEL', 'class' => 'form-control', 'label' => false]);
?></div></div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_UPLOAD',$langarray) ?>
                    <span class="star">*</span>
                         <?= $this->Custom->getLangSettings('DOCUMENT_FIELD_UPLOAD', $textlangarray) ?>
                    </label>
                                    <div class="col-lg-12">
                                        <div class="file-up">
                        <?php echo $this->Form->control('file', ['id' => 'get_image','type' => 'file', 'required' => 'false','class' => 'form-control get_image', 'label' => false,'style' => 'display:none;']); ?>
                                 <span class="btn btn-default select_image">Select file</span> 
                                            <span class="image_name"></span>
                                                <?php //$document->document  ?></div></div>
                                </div>
                    </div>
                    </div>
                        


                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                            <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_DOCUMENT_CANCEL_BUTTON',$langarray), array('controller' => 'documents', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_DOCUMENT_CANCEL_BUTTON', $helptextlangarray)));?>
                         <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_DOCUMENT_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('UPDATE_DOCUMENT_BUTTON', $helptextlangarray)]); ?>
                        <?php /* echo $this->Html->link('Cancel', array('controller' => 'documents', 'action' => 'index'), array('class' => 'btn btn-white doc_cancel')); ?>
                        <?php echo $this->Form->button('Update Document', ['class' => 'btn btn-primary']); */ ?>
                            </div>
                        </div>

                        <?php echo $this->Form->hidden('prev_document', ['value' => $document->document]); ?>
                        <?php echo $this->Form->hidden('prev_category', ['value' => $document->film_type]); ?>
                        <?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript">
// chahat - validation
 $(document).ready(function () {
   // $.validator.setDefaults({ ignore: '.ignore' });  
      $("#editDocumentForm").validate({ 
          rules: {
            file: "required",
            },
          messages: {
            file: "Please upload document.",
            }
      });
    }); 
    $(document).on("click",".select_image",function(){
       $(".get_image").trigger("click");
    
    });

    $(document).on("change",".get_image",function(){
        
        var image = $("#get_image")[0].files[0];
       if (image != null && typeof image != 'undefined') {
        var size = parseFloat(image.size / 1024).toFixed(2);
        var image_name = image.name;
        var image_type = image.type.split("/");
       '','', '', '', '','','',''
        if (image_type[1] !== "jpg" && image_type[1] !== "jpeg" && image_type[1] !== "png" && image_type[1] !== "pdf" && image_type[1] !== "gif" && image_type[1] !== "doc" && image_type[1] !== "docx" && image_type[1] !== "txt" && image_type[1] !== "xls" && image_type[1] !== "xlsx") {
            //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG, PDF, GIF, DOC, DOCX, TXT, XLS, XLSX");
            swal({
                text: "Invalid Format. Allowed Format: JPG, JPEG, PNG, PDF, GIF, DOC, DOCX, TXT, XLS, XLSX",
                icon: "warning",
            });
            return false;
        }
        else if(size > 970 ){
            //alert("Invalid Document Size. Document size must be less than 1 MB");
            swal({
                text: "Invalid Document Size. Document size must be less than 1 MB",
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

    $(document).on("click",".remove_image",function(){
         $(document).find(".image_name").html('');
        $(document).find(".select_image").html("Select file");
        $(document).find("input[type=file]").val('');
    });
</script>