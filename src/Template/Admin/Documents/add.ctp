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
                    <h5><?= $this->Custom->langSettings('DOCUMENT_CREATE_TITLE',$setlanguage) ?> <small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($document, ['type' => 'file','class' => 'form-horizontal','id' => 'documentForm']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DOCUMENT_FIELD_TYPE',$setlanguage) ?> 

                <?= $this->Custom->langtextSettings('DOCUMENT_FIELD_TYPE', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('film_type', ['options'=>$doc_cateogry,'class' => 'form-control', 'label' => false]); ?></div>
                        
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DOCUMENT_FIELD_UPLOAD',$setlanguage) ?><span class="star">*</span>

                        <?= $this->Custom->langtextSettings('DOCUMENT_FIELD_UPLOAD', $setlanguage) ?>

                    </label>
                            <div class="col-lg-12">
                                 <div class="file-up">
                        <?php echo $this->Form->control('file', ['id' => 'get_image','type'=>'file','class' => 'form-control get_image', 'label' => false,'style' => 'display:none;']); ?>
                            <span class="btn btn-default select_image">Select file</span> 
                                            <span class="image_name"></span>
                                 </div> 
                        </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DOCUMENT_FIELD_ACCESS_LEVEL',$setlanguage) ?>

                        <?= $this->Custom->langtextSettings('DOCUMENT_FIELD_ACCESS_LEVEL', $setlanguage) ?>
                    </label>
                            <div class="col-lg-12">
                                <?php 
                                echo $this->Form->control('access_level', ['options'=>$bu_abbr,'class' => 'form-control','empty'=>'Entire TEL', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    </div>
                     <div class="text-right m-t-xs">
                     <?php echo $this->Html->link($this->Custom->langSettings('ADD_DOCUMENT_CANCEL_BUTTON',$setlanguage), array('controller' => 'documents', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('ADD_DOCUMENT_CANCEL_BUTTON', $setlanguage)));?>
                         <?php if($view_only != 2){  echo $this->Form->button($this->Custom->langSettings('ADD_DOCUMENT_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('ADD_DOCUMENT_BUTTON', $setlanguage)]); }?>
                        <?php /* echo $this->Html->link('Cancel', array('controller' => 'documents', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button('Add Document', ['class' => 'btn btn-primary']); */ ?>
                            </div>
                        <?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript">

 /*$(document).ready(function () {   // chahat - validation
    $.validator.setDefaults({ ignore: '.ignore' });  
      $("#documentForm").validate({
          rules: {
            file: "required",
            },
          messages: {
            file: "Please upload document.",
            }
      });
    });*/  
    $(document).on("click",".select_image",function(){
       $(".get_image").trigger("click");
    
    });

    $(document).on("change",".get_image",function(){
        
        var image = $("#get_image")[0].files[0];
       if (image != null && typeof image != 'undefined') {
        var size = parseFloat(image.size / 1024).toFixed(2);
        var image_name = image.name;
        var image_type = image.type.split("/");
        var extension = image_name.substr( (image_name.lastIndexOf('.') +1) );
        var extension = extension.toLowerCase();
       '','', '', '', '','','',''
        if (extension !== "jpg" && extension !== "jpeg" && extension !== "png" && extension !== "pdf" && extension !== "gif" && extension !== "doc" && extension !== "docx" && extension !== "txt" && extension !== "xls" && extension !== "xlsx") {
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