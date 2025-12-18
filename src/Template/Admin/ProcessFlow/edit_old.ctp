<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProcessFlow $processFlow
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('PROCESS_FLOW_EDIT_TITLE',$langarray) ?> <small></small></h5>
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create($processFlow, ['type' => 'file','class' => 'form-horizontal', 'id' => 'editprocessflow']) ?>
                        <div class="row">
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PROCESS_FLOW_NAME',$langarray) ?><span class="star">*</span>
                                        <?= $this->Custom->getLangSettings('PROCESS_FLOW_NAME', $textlangarray) ?>
                                    </label>
                                    <div class="col-lg-12">
                                        <?php echo $this->Form->control('name', ['required' => 'false','class' => 'form-control', 'label' => false]); ?>
                                    </div>
                                </div>
                            </div>                    
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="col-lg-12 control-label">
                                        <?= $this->Custom->getLangSettings('PROCESS_FLOW_DOCUMENT',$langarray) ?>
                                        <span class="star">*</span>
                                        <?= $this->Custom->getLangSettings('PROCESS_FLOW_DOCUMENT', $textlangarray) ?>
                                    </label>
                                    <div class="col-lg-12">
                                        <div class="file-up">
                                            <span class="btn btn-default select_image" id="select_doc">Select Document</span> 
                                            <span class="document_name"></span>
                                            <?php
                                                if (!empty($processFlow->document)) {
                                                    $filename = $processFlow->document;
                                                    $filename = WWW_ROOT . 'img/uploads/processflow/'.$processFlow->id.'/'.$filename;
                                                    if(file_exists($filename)){
                                                        echo $this->Html->link('<i class="fa fa-download my-icon-download old_document">' . h($processFlow->document) . '</i>', ['controller' => 'ProcessFlow', 'action' => 'download', '?' => array('id'=>$processFlow->id,'document' => $processFlow->document)], ['escape' => false, 'title' => 'Download']);
                                                    } 
                                                } 
                                            ?>
                                            <?php echo $this->Form->control('document', ['required' => 'false','type'=>'file','class' => 'form-control get_document', 'label' => false,'style' => 'display:none;']); ?>
                                        </div> 
                                    </div>
                                </div>
                            </div>                    
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="col-lg-12 control-label">
                                        <?= $this->Custom->getLangSettings('PROCESS_FLOW_IMAGE',$langarray) ?>
                                        <span class="star">*</span>
                                        <?= $this->Custom->getLangSettings('PROCESS_FLOW_IMAGE', $textlangarray) ?>
                                    </label>
                                    <div class="col-lg-12">
                                        <div class="file-up">
                                            <span class="btn btn-default select_image" id="select_img">Select Image</span> 
                                            <span class="image_name"></span>
                                            <?php
                                                if (!empty($processFlow->image)) {
                                                    $filename = $processFlow->image;
                                                    $filename = WWW_ROOT . 'img/uploads/processflow/'.$processFlow->id.'/'.$filename;
                                                    if(file_exists($filename)){
                                                        echo $this->Html->link('<i class="fa fa-download my-icon-download old_image">' . h($processFlow->image) . '</i>', ['controller' => 'ProcessFlow', 'action' => 'download', '?' => array('id'=>$processFlow->id,'document' => $processFlow->image)], ['escape' => false, 'title' => 'Download']);
                                                    } 
                                                }
                                            ?>
                                            <?php echo $this->Form->control('image', ['required' => 'false','type'=>'file','class' => 'form-control get_image', 'label' => false,'style' => 'display:none;']); ?>
                                            <img id="uploadingimg" src="#" width="200" alt="your image" style="display:none;"/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php echo $this->Form->hidden('prev_doc', ['type'=>'file', 'value' => $processFlow->document, 'class' => 'get_document' ]); ?>
                        <?php echo $this->Form->hidden('prev_img', ['type'=>'file','value' => $processFlow->image, 'class' => 'get_image']); ?>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="col-lg-12 control-label">
                                        <?= $this->Custom->getLangSettings('UPLOAD_HTM_FLOW',$langarray) ?>
                                        <?= $this->Custom->getLangSettings('UPLOAD_HTM_FLOW', $textlangarray) ?>
                                    </label>
                                    <div class="col-lg-12">
                                        <div class="file-up">
                                            <span class="btn btn-default select_htm" id="select_htm">Select file</span> 
                                            <span class="htm_name"></span>
                                            <?php echo $this->Form->control('htm', ['required' => 'false','id' => 'get_htm','type'=>'file','class' => 'form-control', 'label' => false,'style' => 'display:none;']); ?>    
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="col-lg-12 control-label">
                                        <?= $this->Custom->getLangSettings('PROCESS_FLOW_INFO',$langarray) ?>
                                        <?= $this->Custom->getLangSettings('PROCESS_FLOW_INFO', $textlangarray) ?>
                                    </label>
                                    <div class="col-lg-12">
                                        <?php echo $this->Form->control('info', ['required' => 'false','class' => 'form-control', 'type'=>'textarea','label' => false]); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1">
                                    <div class="col-lg-12">

                                    <?php
                                    if (!empty($processFlow->image)) {
                                    $filename = $site_url . 'img/uploads/processflow/' .$processFlow->id .'/' . $processFlow->image;
                                    if(file_exists(WWW_ROOT . 'img/uploads/processflow/'.$processFlow->id .'/'.$processFlow->image)){
                                    echo '<img src="'.$filename.'" width="" class="lastimg">';
                                    }
                                    }
                                    ?> </div>

                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <label class="control-label">
                                    
                                    <?= $this->Custom->getLangSettings('RECIPE_INCLUDED',$langarray) ?>
                                        <?= $this->Custom->getLangSettings('RECIPE_INCLUDED', $textlangarray) ?>
                                </label>
                                <table id="detailprocess" class="table table-striped table-bordered table-hover dataTables-example">
                                    <thead>
                                        <th><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?>
                                        <?= $this->Custom->getLangSettings('RECIPE_FIELD_ID', $textlangarray) ?></th>
                                        <th><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?>
                                        <?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME', $textlangarray) ?></th>
                                        <th><?= $this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST',$langarray) ?>
                                        <?= $this->Custom->getLangSettings('ORDER_CREATE_TOOL_COST', $textlangarray) ?></th>
                                        <th><?= $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray) ?>
                                        <?= $this->Custom->getLangSettings('COMMON_ACTIONS', $textlangarray) ?></th>                                        
                                    </thead>
                                    <tbody>
                                        <?php if(isset($processFlowDetailsArray) && !empty($processFlowDetailsArray)):?>
                                            <?php foreach($processFlowDetailsArray as $key=>$value):?>
                                            <?php if($editable == true):?>
                                                <tr>                                            
                                                    <td><div class="showDependentClass"></div><select class="form-control recipes_changes" name="detail[recipeid][]" ><option value="" data-tool=""> Select Recipe</option>
                                                    <?php foreach ($receipes as $rkey => $rvalue) {
                                                    $selected = "";
                                                    if($rvalue['id'] == $value['recipe']['id']){
                                                        $selected = "selected";
                                                    }?>
                                                        <option value="<?=$rvalue['id']?>" <?=$selected?> data-tool="<?=$rvalue['tool_id']?>"><?=$rvalue['recipeid']?></option>
                                                    <?php } ?>
                                                    </select></td>
                                                    <td><div class="showDependentClass"></div>
                                                    <select class="form-control tools_changes" disabled><option value=""></option>
                                                    <?php foreach ($tools as $tkey => $tvalue) {
                                                    $selected = "";
                                                    if($tvalue['id'] == $value['tool']['id']){
                                                        $selected = "selected";
                                                    } ?>
                                                    <option value="<?=$tvalue['id']?>" <?=$selected?>><?=$tvalue['tool_name']?></option>
                                                    <?php } ?>
                                                    </select>
                                                    <input type="hidden" name="detail[toolid][]" autocomplete="off" class="note-input-box" value='<?=$value['tool']['id']?>'></td>
                                                    <td class="cost-block"><input type="text" class="tool-cost" name="detail[toolcost][]" value='<?=$value['tool_cost']?>' step="1" min="0"/></td>
                                                    <td class="actions">
                                                        <a href="javascript:void(0)"><i class="fa fa-plus addprocessflowData" aria-hidden="true" title="Add"></i></a><a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td></tr>
                                            <?php else: ?>
                                            <tr>
                                                <td><div class="showDependentClass"></div><div class="SuggestNote"><?=$value['recipe']['recipeid']?></div><input type="hidden" name="detail[recipeid][]" autocomplete="off" class="note-input-box" value='<?=$value['recipe']['id'] ?>'></td>
                                                <td><div class="showDependentClass"></div><div class="SuggestNote"><?=$value['tool']['tool_name']?></div><input type="hidden" name="detail[toolid][]" autocomplete="off" class="note-input-box" value='<?=$value['tool']['id']?>'></td>
                                                <td class="cost-block"><input type="text" class="tool-cost" name="detail[toolcost][]" value='<?=$value['tool_cost']?>' step="1" min="0"/></td>
                                                <td class="actions"><a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>
                                            </tr>
                                            <?php endif; ?>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="text-right m-t-xs">
                                <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_PROCESS_FLOW_CANCEL_BUTTON',$langarray), array('controller' => 'processFlow', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_PROCESS_FLOW_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_PROCESS_FLOW_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('UPDATE_PROCESS_FLOW_BUTTON', $helptextlangarray)]); ?>
                                    <?php /*echo $this->Html->link('Cancel', array('controller' => 'processFlow', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                    <?php echo $this->Form->button('Update Process Flow', ['class' => 'btn btn-primary']); */ ?>
                                </div>
                            </div>
                        </div>
                        
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript">    
    window.processflowid = '<?= $processFlow->id ?>';

    $(document).on('change', 'select.recipes_changes', function(){
        var tooldId = $(this).find(':selected').data('tool');        
        var nextTd = $(this).closest('td').next('td');
        nextTd.find('select option[value="'+tooldId+'"]').attr("selected","selected");
        nextTd.find('input').val(tooldId);
    });

    $(document).on('click', 'a i.addprocessflowData', function(){
        var parentDiv = $(this).parent().parent().parent();
        var cloneData = parentDiv.clone();
        cloneData.find('select option[value=""]').attr("selected","selected");
        parentDiv.after(cloneData);


    });    

    $(document).on("click","#select_doc",function(){
        $(".get_document").trigger("click");
    });

    $(document).on("click","#select_img",function(){
        $(".get_image").trigger("click");
    });

    $(document).on("change",".get_document",function(){
        var doc = $(".get_document")[0].files[0];
        if (doc != null && typeof doc != 'undefined') {
            var size = parseFloat(document.size / 1024).toFixed(2);
            var document_name = doc.name;
            var document_type = doc.type.split("/");
            var extension = document_name.substr( (document_name.lastIndexOf('.') +1) );
            var extension = extension.toLowerCase();
            
            if (extension !== "pdf" && extension !== "doc" && extension !== "docx" && extension !== "txt" && extension !== "xls" && extension !== "xlsx" && extension !== "ppt" && extension !== "pptx") {
                //alert("Invalid Format. Allowed Format: PDF, DOC, DOCX, TXT, XLS, XLSX");
                swal({
                    text: "Invalid Format. Allowed Format: pdf, doc, docx, txt, xls, xlsx, ppt, pptx",
                    icon: "warning",
                });
                
                return false;
            }
            else if(size > (1024*1024*5) ){
                //alert("Invalid Document Size. Document size must be less than 1 MB");
                swal({
                    text: "Invalid Document Size. Document size must be less than 5 MB",
                    icon: "warning",
                });
                return false;
            }
            else {
                $('.old_document').hide();
                $(document).find(".document_name").html(document_name+" <span class='remove_document' style='cursor:pointer;'>x</span>");
                $(document).find("#select_doc").html("Change");
                
            }
        }
    });
    $(document).on("change",".get_image",function(){
        
        var image = $(".get_image")[0].files[0];
       if (image != null && typeof image != 'undefined') {
        var size = parseFloat(image.size / 1024).toFixed(2);
        var image_name = image.name;
        var image_type = image.type.split("/");
        var extension = image_name.substr( (image_name.lastIndexOf('.') +1) );
        var extension = extension.toLowerCase();
       '','', '', '', '','','',''
        if (extension !== "jpg" && extension !== "jpeg" && extension !== "png") {
            //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG, PDF, GIF, DOC, DOCX, TXT, XLS, XLSX");
            swal({
                text: "Invalid Format. Allowed Format: JPG, JPEG, PNG",
                icon: "warning",
            });
            
            return false;
        }
        else if(size > (1024*1024*5) ){
            //alert("Invalid Document Size. Document size must be less than 1 MB");
            swal({
                text: "Invalid Document Size. Document size must be less than 5 MB",
                icon: "warning",
            });
            return false;
        }
        else {
            $('.old_image').hide();
            $(document).find(".image_name").html(image_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
            $(document).find("#select_img").html("Change");
            readURL(this);
            
        }
    }
    });
    $(document).on("click",".remove_image",function(){
        $(document).find(".image_name").html('');
        $(document).find("#select_img").html("Select file");
        $(document).find("input[type=file]").val('');
    });
    $(document).on("click",".remove_document",function(){
        
        $(document).find(".document_name").html('');
        $(document).find("#select_doc").html("Select file");
        $(document).find("input[type=file]").val('');
    });

    /** Upload Htm */

    var Upload = function (file) {
        this.file = file;
    };

    Upload.prototype.getType = function() {
        return this.file.type;
    };
    Upload.prototype.getSize = function() {
        return this.file.size;
    };
    Upload.prototype.getName = function() {
        return this.file.name;
    };
    Upload.prototype.doUpload = function () {
        var that = this;
        var formData = new FormData();
        $('#loading').show();
        // add assoc key values, this will be posts values
        var image_name = this.getName();
        var file_type = this.getType();
        var csv_type = file_type.split("/");
        var doc_type = csv_type[1];
        formData.append("file", this.file, this.getName());
        formData.append("upload_file", true);

        $.ajax({
            type: "POST",
            url: base_url + "/admin/process-flow/upload-recipe-csv/"+ doc_type,
            data: formData,
            dataType:'json',
            contentType: false,
            cache: false,
            processData: false,
            success: function (data) {
                if(data.status == "success"){
                    $(document).find('.tableclass').show();
                    $(document).find(".htm_name").html(image_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
                    $('table#detailprocess tbody').html(data.recipes);
                    // alert('2');
                } else{
                    // alert('3');
                }
                $('#loading').hide();
            },
            error: function (error) {
                swal({
                    text: "Something wrong with your file. Please try again later!",
                    icon: "warning",
                });
                $('#loading').hide();
                return false;
            }            
        });
    };

    Upload.prototype.progressHandling = function (event) {
        var percent = 0;
        var position = event.loaded || event.position;
        var total = event.total;
        var progress_bar_id = "#progress-wrp";
        if (event.lengthComputable) {
            percent = Math.ceil(position / total * 100);
        }
        // update progressbars classes so it fits your code
        $(progress_bar_id + " .progress-bar").css("width", +percent + "%");
        $(progress_bar_id + " .status").text(percent + "%");
    };

    $(document).on("click","#select_htm",function(){
       $("#get_htm").trigger("click");
    });

    $(document).on('change', '#get_htm', function(){

        var file = $(this)[0].files[0];
        if (file != null && typeof file != 'undefined') {
            var size = parseFloat(file.size);
            var max_size = parseFloat(1024 * 1024 * 10);
            var file_name = file.name;
            var file_type = file.type.split("/");
            var extension = file_name.substr( (file_name.lastIndexOf('.') +1) );
            var extension = extension.toLowerCase();
            if (extension !== "htm" && extension !== "csv") {
                //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG, PDF, GIF, DOC, DOCX, TXT, XLS, XLSX");
                swal({
                    text: "Invalid Format. Allowed Format: htm/csv",
                    icon: "warning",
                });

                return false;
            }
            if (size > max_size) {
               
               swal({
                   text: "Invalid File Size. Maximum Allowed Size: 10MB",
                   icon: "warning",
               });

               return false;
           }
        }
        var upload = new Upload(file);

        // maby check size or type here with upload.getSize() and upload.getType()

        // execute upload
        upload.doUpload();

    });
    /** Upload Htm End */

    $(document).on('click', '.removeRecipeRow', function(){
        $(this).parent().parent().parent().remove();
    });

    /** Validate */
    $(document).ready(function () {
    //    $('#loading').show();
        $.validator.addMethod(
            "checkName", 
            function(value, element) {
                if(value){                    
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/process-flow/check-name-exist-or-not/"+value,
                        data: "name="+value+"&id="+processflowid,
                        dataType:"html",
                        async: false, 
                        success: function(msg){
                            if(msg == 'exist'){
                                response = false;
                            } else {
                                response = true;
                            }
                        }
                    });
                } else {
                    response = true;
                }                
                return response;
            },'Recipe Id already exist.'
        );
        $("#editprocessflow").validate({
            //alert("rr");
            rules: {
              name: {
                    required: function (element) {
                        
                        return true;

                    },
                    checkName: function (element) {
                        
                        return true;

                    }
                },
                htm: "required",
           
            document: "required",
            
            image: "required",
            
            },
            messages: {
                //recipe_name: "Please enter a recipe name",
                name: {
                    required: "Please enter ProcessFlow Name",
                    checkName: "ProcessFlow Name already exist",
                },
                htm : "Please upload Process flow file.",
                document : "Please upload Document.",
                image : "Please upload Image.",  
            }
        });
    });
</script>