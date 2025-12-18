<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DocumentsCategory $documentsCategory
 */
use Cake\Core\Configure;
?>
<?php $organization = $this->Custom->organizations(); ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Upload Document Category File<small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id'=> 'commentForm','enctype' => 'multipart/form-data','method'=>'POST']) ?>
                    <div class="row">

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group"><label class="col-lg-12 control-label">
                                    <!-- <?= $this->Custom->langSettings('CATEGORY', $setlanguage) ?> -->
                                    Category
                                    <span class="star">*</span>

                                    <?= $this->Custom->langtextSettings('CATEGORY', $setlanguage) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('category', ['options' => $dropdownCategory, 'required' => 'false', 'class' => 'form-control', 'label' => false]); ?></div>
                            </div>
                        </div> 
                       
           
                    
                   
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('DOCUMENT_FIELD_UPLOAD',$setlanguage) ?>
                            <?= $this->Custom->langtextSettings('DOCUMENT_FIELD_UPLOAD', $setlanguage) ?>
                            </label>
                            <div class="col-lg-12">
                                <div class="file-up" >
                                    <?php echo $this->Form->control('document_name[]', ['id' => 'document_name','type' => 'file', 'required' => 'false','class' => 'form-control get_image ', 'label' => false,'id'=>'get_image','multiple'=>'true','style' => 'display:none;']); ?>
                                    <span class="btn btn-default select_image">Select file</span> 
                                  
                                    <?php //echo $documentsCategory->document  ?>
                                    <?php
                                    if (!empty($documentsCategory->document)) {
                                    $filename = $documentsCategory->document;
                                    $filename = WWW_ROOT . 'img/uploads/documentcategory/' . $filename;
                                    
                                    if(file_exists($filename)){
                                     //   echo $filename; exit;
                                        echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($documentsCategory->document) . '</i>', ['controller' => 'documents-category', 'action' => 'download', '?' => array('document' => $documentsCategory->document)], ['escape' => false, 'title' => 'Download']);
                                    } 
                                    }
                                    ?>
                                </div>
                                <div class="image_name" ></div>
                            </div>
                        </div>
                    </div>

<!--                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?>

                        <?= $this->Custom->langtextSettings('COMMON_STATUS', $setlanguage) ?>
                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('status', ['options' => array("0" => "Active", "1" => "Inactive"), 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                    </div>-->
                    
               
                    </div>
                            <div class="text-right m-t-sm">
                                <?php echo $this->Html->link($this->Custom->langSettings('Cancel',$setlanguage), array('controller' => 'documents-category', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('Cancel', $setlanguage))); ?>
                                <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('Submit',$setlanguage), ['id'=>'submit','class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('UPDATE_DOCUMENT_CATEGORY_BUTTON', $setlanguage)]);} ?>
                            </div>
                        
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
$(document).on("click",".select_image",function(){
       $(".get_image").trigger("click");
    
    });
   $("#submit").on('click',function(){
       var image = $("#get_image")[0].files[0];
       var image_names = $("#get_image")[0].files;
    if(image_names.length==0 ){
        $(document).find(".image_name").html("<div class='text-danger '>Please select file</div>" );
        return false;
    }
   })
    $(document).on("change", ".get_image", function() {
    var image = $("#get_image")[0].files[0];
    var image_names = $("#get_image")[0].files;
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
        $(document).find(".image_name").html('');
            for(let i=0;i<image_names.length;i++){
            $(document).find(".image_name").append("<div>"+image_names[i].name+"</div>" );
        $(document).find(".select_image").html("Change");
        }
    }
}

});


$(document).on("click", ".remove_image", function() {       
            let str=$(document).find(this).parent().text();
            $(this).parent().remove();
            if(str.length>0 && str!=null){
                str = str.substring(0, str.length - 1);
            }
            var fileNames =  $('#get_image').get(0).files;
            let fileList = new DataTransfer();
                fileNames=[...fileNames].filter((a)=>{if(a.name!=str){
                    fileList.items.add(a);
                }});
                document.getElementById('get_image').files=fileList.files;
                return;
         });
    </script>