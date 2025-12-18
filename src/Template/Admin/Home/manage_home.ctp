<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $bU
 */
use Cake\Core\Configure;
//echo "<pre>"; print_r($home_links ); exit;
$site_url = Configure::read('site_url');
//$site_url = substr_replace($site_url ,"",-1);
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Home Listing</h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                        
                        <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'commentForm',"enctype" => "multipart/form-data"]) ?>
                        <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <th>Heading</th>
                            <!-- <th>Link</th> -->
                            <th>Logo</th>
                        </thead>
                        <tbody>
                            <tr>
                            <td><input type = "text" name = "heading_text" value = "<?php echo $heading['heading_text']; ?>" class = "form-control"></td>
                            <!-- <td><input type = "text" name = "heading_link" value = "<?php echo $heading['heading_link']; ?>" class = "form-control"></td> -->
                            <td><?php echo $this->Form->control('file', ['id' => 'get_image','type'=>'file','class' => 'form-control get_image', 'label' => false]); ?>
                            <?php if(!empty($heading['logo_image'])){
                                $filename = $site_url . 'img/' .$heading['logo_image'];
                                    if(file_exists(WWW_ROOT . 'img/' .$heading['logo_image'])){
                                            echo '<img src="'.$filename.'" width="" class="lastimg">';}}?>
                            <img id="uploadingimg" src="#" width="150" alt="your image" style="display:none;"/></td>
                            <!-- <td><input type = "file" name = "home_logo" value = "<?php $heading['logo_image'] ?>"></td></tr> -->
                        </tbody>
                        </table>
</br>
                        <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                            <th></th>
                            <th scope="col" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_SR_NO', $langarray) ?></th>
                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('MAIN_TITLE',$langarray) ?></th>
                            <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('AVAILABLE_LINKS',$langarray) ?></th> -->
                            <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('BUSINESS_UNIT_ACTIONS',$langarray) ?><?= $this->Custom->getLangSettings('BUSINESS_UNIT_ACTIONS', $textlangarray) ?></th>
                            </tr>
                        </thead>
                        <tbody class = "home_body">
                            <?php $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                                $count =  count($home_links);
                                if(!empty($home_links >0 )){
                                    $doc = 1;
                                    foreach ($home_links as $home_link): ?>
                                    <tr class = "draggable_tr" data-id = <?=$home_link['id']?> >
                                        <td class = "addList"><span class="drag-icon"></span></td>
                                        <td><?= $doc; ?>
                                        
                                    </td>
                                        <td><?= h($this->Custom->modify($home_link['heading_text'])) ?>
                                        <input type="hidden" name="linklist[<?php echo $home_link['heading_text']?>]" value="<?php echo ($home_link['is_inculded'] == 0) ? 'yes' : 'no' ?>" class="">
                                    </td>
                                            <!-- <td><?= h($home_link['links']) ?></td> -->
                                            <td><input type="checkbox" <?php echo ($home_link['is_inculded'] == 0)?'checked':'' ?> name="<?php echo $home_link['heading_text']?>" value="<?php $home_link['heading_text']?>" class="">
                                           
                                        </td>
                                    </tr>
                                    <?php $doc++; ?>
                            <?php endforeach; } else { ?><tr><td colspan="11">No record found</td></tr><?php } ?>
                        </tbody>
                       <tfoot>
                       </tfoot>
                        </table>
                        <div class="text-right m-t-sm">
                        <?php echo $this->Html->link($this->Custom->getLangSettings('MANAGE_PERMISSION_CANCEL_BUTTON',$langarray), array('action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('MANAGE_PERMISSION_CANCEL_BUTTON', $helptextlangarray)));?>
                        <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_MANAGE_PERMISSION_BUTTON',$langarray), ['class' => 'btn btn-primary','id' => 'updatehome','title' =>  $this->Custom->getLangSettings('UPDATE_MANAGE_PERMISSION_BUTTON', $helptextlangarray)]); ?>
                    </div>
                    <?= $this->Form->end() ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).on('mouseleave', 'td.addList', function () {
    $(".drag-iconn").remove();
});
$(document).on('mouseover', 'td.addList', function (event) {
    if (event.target == event.currentTarget) {
        $(".drag-iconn").remove();
        //event.preventDefault();
        //$(this).prepend("<i class='fa-bars drag-iconn'></i>");
        $(this).find('.drag-icon').append("<i class='fa fa-bars drag-iconn'></i>");
    }});
$(document).on("change",".get_image",function(){
        var image = $("#get_image")[0].files[0];
       if (image != null && typeof image != 'undefined') {
        var size = parseFloat(image.size / 1024).toFixed(2);
        var image_name = image.name;
        var image_type = image.type.split("/");
        // alert(image.name);

        if (image_type[1] !== "jpg" && image_type[1] !== "jpeg" && image_type[1] !== "png") {
            
            //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG");
            swal({
                text: "Invalid Format. Allowed Format: JPG, JPEG, PNG",
                icon: "warning",
            });
            return false;
        }
        if(size > 970 ){
            swal({
                text: "Invalid Image Size. Image size must be less than 1 MB",
                icon: "warning",
            });
            //alert("Invalid Image Size. Image size must be less than 1 MB");
            return false;
        }
       
        readURL(this);
    }
    });
 

</script>
