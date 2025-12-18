<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Tool[]|\Cake\Collection\CollectionInterface $tools
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
        
      <!--  <div class="top-buttons pull-left">
          <ul class="no-padding">
          <li class="btn btn-sm btn-white new-button"><i class="icofont icofont-tools-alt-2"></i><?= $this->Html->link($this->Custom->getLangSettings('TOOL_CREATE_TITLE',$langarray), ['action' => 'add']) ?></li>
          </ul>
         </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?php $languageSetting  = $this->viewVars['lang_record']; ?>
                        <?= $this->Custom->getLangSettings('TOOL_LISTING_TITLE',$langarray) ?>
                              </h5>
                </div>
                <div class="ibox-content">
				<div class="table-responsive">
                                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                                   
                                    <div class="row margin-bottom zero-padding">
                                   
                                    <div class="col-md-4"> 
                                        <?php
                                            if(isset($searchtoolsiteid)){
                                                $searchtoolsiteids1 =  $searchtoolsiteid;
                                            } else {
                                                $searchtoolsiteids1 =  '';
                                            }
                                        ?> 
                                        <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchtoolsiteids1, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                    </div>
                                    <div class="col-md-4"> 
                                    <input type="text" value="<?php if(isset($searchtoolname)){echo $searchtoolname;}?>" placeholder="<?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?>" id="search_toolname" name="search_toolname" class=" form-control"> 
                                    </div>
                                    
                                    <div class="col-md-4">
                                    <input type="text" value="<?php if(isset($searchtoolmanufacturer)){echo $searchtoolmanufacturer;}?>" placeholder="<?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_MANUFACTURER',$langarray) ?>" id="search_user" name="search_toolmanufacturer" class=" form-control">
                                    </div>
                                    <div class="col-md-4">
                                    <input type="text" value="<?php if(isset($searchhexid)){echo $searchhexid;}?>" placeholder="<?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?>" id="search_user" name="search_hexid" class=" form-control">
                                    </div>
                                    
                                    <div class="col-lg-2 col-md-3">
                                    <div class="form-arrow">
                                     <?php if(isset($searchtooltype)){
                                       $valtooltype =  $searchtooltype;   
                                                   }else{
                                                       $valtooltype =  '';
                                                   }
                                                       ?> 
                <?php echo $this->Form->control('tooltype', ['required'=>false,'options'=>$gettooltypes,'class' => 'form-control' ,'value' => $valtooltype, 'label' => false,'empty'=>$this->Custom->getLangSettings('TOOL_FIELD_TOOL_TYPE',$langarray)]); ?>
                                   </div>
                                   </div>
                                                   
                                                   
                                   <div class="col-lg-2 col-md-3">
                                   <div class="form-arrow">
                                                       <?php if(isset($searchprocesstype)){
                                                       $valprocesstype =  $searchprocesstype;
                                                       
                                                   }else{
                                                       $valprocesstype =  '';
                                                   }
                                                       ?> 
                <?php echo $this->Form->control('processtype', ['required'=>false,'options'=>$processTypes,'class' => 'form-control' ,'value' => $valprocesstype, 'label' => false,'empty'=>$this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE',$langarray)]); ?>
                                   </div>
                                   </div>
<!--                                    <div class="col-lg-2 col-md-3">
                                        <div class="form-arrow">
                                            <?php if(isset($searchtoolsiteid)){
                                                    $searchtoolsiteids2 =  $searchtoolsiteid;

                                                }else{
                                                    $searchtoolsiteids2 =  '';
                                                }
                                            ?> 
                                            <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchtoolsiteids2, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                        </div>
                                   </div>-->
                                   <!-- <div class="col-lg-2 col-md-3">
                                   <div class="form-arrow">
                                                       <?php if(isset($searchbusinessunit)){
                                                       $valbusinessunit =  $searchbusinessunit;
                                                       
                                                   }else{
                                                       $valbusinessunit =  '';
                                                   }
                                                       ?> 
                <?php echo $this->Form->control('businessunit', ['required'=>false,'options'=>$businessUnits,'class' => 'form-control' ,'value' => $valbusinessunit, 'label' => false,'empty'=>$this->Custom->getLangSettings('TOOL_FIELD_ORGANIZATION',$langarray)]); ?>
                                   </div>
                                   </div> -->
                                   
                                   <div class="col-lg-2 col-md-3">
                                   <div class="form-arrow">
                                                       <?php if(isset($searchtoolarea)){
                                                       $valtoolarea =  $searchtoolarea;
                                                       
                                                   }else{
                                                       $valtoolarea =  '';
                                                   }
                                                       ?> 
                <?php echo $this->Form->control('toolarea', ['required'=>false,'options'=>$gettoolArea,'class' => 'form-control' ,'value' => $valtoolarea, 'label' => false,'empty'=>$this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA',$langarray)]); ?>
                                   </div>
                                   </div>
                                   
                                   
<!--                                   <div class="col-lg-2 col-md-3">
                                   <div class="form-arrow">
                                                       <?php if(isset($searchstatus)){
                                                       $valstatus =  $searchstatus;
                                                       
                                                   }else{
                                                       $valstatus =  '';
                                                   }
                                                       ?> 
                <?php echo $this->Form->control('status', ['required'=>false,'options'=>$getstatus,'class' => 'form-control' ,'value' => $valstatus, 'label' => false,'empty'=>$this->Custom->getLangSettings('COMMON_STATUS',$langarray)]); ?>
                                                  </div>
                                                   </div>-->
                                                   
                                  <div class="col-lg-2 col-md-9 text-right top-margin">
                                 
                                  
                                   <?php echo $this->Form->button($this->Custom->getLangSettings('TOOL_LISTING_SEARCH_BUTTON',$langarray), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangSettings('TOOL_LISTING_SEARCH_BUTTON', $helptextlangarray)]); ?>
                                 <?php echo $this->Html->link($this->Custom->getLangSettings('TOOL_LISTING_CLEAR_SEARCH_BUTTON',$langarray), array('controller' => 'tools', 'action' => 'index', '?' => array('clear' => '')), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('TOOL_LISTING_CLEAR_SEARCH_BUTTON', $helptextlangarray))); ?>
                                    
                                        <?= $this->Form->end() ?>
                                  </div>
                                    
                                    </div>
                                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col"  data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_SR_NO',$langarray) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" ><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_MANUFACTURER',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE',$langarray) ?></th>                                
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?></th>
                                <!--<th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>-->
                                <!--<th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('TOOL_FIELD_ORGANIZATION',$langarray) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_TYPE',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet">
                                    <?php 
                                    if(!empty($searchtoolsiteids)){
                                        $mark = 0;
                                        $mark1 = 0;
                                        foreach($searchtoolsiteids as $m => $searchtoolsiteidss){
                                            if(in_array($searchtoolsiteidss,$imec_id)){
                                                if($mark == 0){
                                                    if($m != 0){
                                                        echo ' / ';
                                                    }
                                                    echo $this->Custom->getLangSettings('LOT_TURN',$langarray);
                                                    $mark =1;
                                                }
                                            }else{
                                                if($mark1 == 0){  
                                                    if($m != 0){
                                                        echo ' / ';
                                                    }                                 
                                                    echo $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray);
                                                    $mark1 = 1;
                                                }
                                            }
                                        }
                                    }
                                    ?>
                                    <!-- <?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?> -->
                                </th>
                               <!-- <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSING_TIME',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('TOOL_FIELD_WAIT_TIME',$langarray) ?></th> -->
                                <!--<th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('TOOL_ACTIONS',$langarray) ?><?= $this->Custom->getLangSettings('TOOL_ACTIONS', $textlangarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                            $count =  count($tools);
                            if(!empty($count >0 )){
                                //pr($tools);
                            foreach ($tools as $tool): 
                                ?>
                                <tr>
                                    <!--td><?= $this->Html->link($i, ['controller' => 'tools', 'action' => 'view', $tool->id]) ?></td-->
                                    <td><?= h($tool->tool_name) ?></td>
                                    <td><?= h($tool->tool_manufacturer) ?></td>
                                    <td><?= h($this->Custom->getProcessTypes($tool->process_type_id)) ?></td>                                    
                                    <td><?= h($tool->hex_id) ?></td>
                                    <!--<td><?= h($tool->site->site_name) ?></td>-->
                                    <!--<td><?= h($tool->business_unit->name) ?></td>-->
                                    <td><?= h($tool->tools_area->area) ?></td>
     <td><?= h(($tool->tool_type == 0) ? "FEOL" : ($tool->tool_type == 1 ?  "BEOL" : "BOTH")) ?></td>
                               
                                    <td>
                                    <?= h((!in_array($tool->site_id,$imec_id)) ? $tool->site->currency_symbol.''.$this->Number->format($tool->cost) : $this->Number->format($tool->cost))   ?> 
                                    <!-- <?= $tool->site->currency_symbol.''.$this->Number->format($tool->cost) ?></td> -->
                                    <!-- <td><?= h($tool->processing_time." minutes") ?></td>
                                    <td><?= h($tool->wait_time." minutes") ?></td> -->
                                    <!--<td><?= h(($tool->status == 0) ? "Active" : (($tool->status == 1) ? "Inactive" : (($tool->status == 3) ? "Decommissioned" : "Unavailable"))) ?></td>-->
                                    <td class="actions">
                                 
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $tool->id],['escape'=>false]) ?>
    <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $tool->id],['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $tool->tool_name)]) ?>
    <?php // $action_array = explode(',',$action['tools_access']);
   // if (in_array(Configure::read('delete_access'), $action_array))
   // { ?>
    <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'tool_delete','id' => $tool->id]) ?>
    <?php //}?>
   
  
                                    <?php if(in_array($tool->id, $tool_history)){
                                            if($valsCount[$tool->id] > 1){
                                                $latestRecordId = $this->Custom->getLatestHistoryRecordId($tool->id,'tools_id','ToolHistory');
                                                echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$tool->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                                            }
                                        }?>                      
                                    </td>
                                </tr>
    <?php $i++;
endforeach; }else{ ?><tr><td colspan="13">No record found</td></tr>
                           <?php } ?>
                        </tbody>
                           <tfoot>
                        <tr>
                            <td colspan="12">
                                <ul class="pagination pull-right"></ul>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                                    
                                    </div>
                                    
                                    
                                    
                    
                    </div>
                </div>
            </div>
        </div>
  

<script>
    $(document).ready(function () {
        jQuery(document).ready(function(){
                jQuery(".chosen").data("placeholder","Select Frameworks...").chosen();
        });
        $('.footable').footable({'ordering' : false});
        //$('.footable2').footable();
        $(".tool_delete").on("click",function(e){
            e.preventDefault();
            var tool_id = $(this).attr("id");
            
            swal({
                text: "Are you sure you want to delete ?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $(this).parents("tr").remove();
                    $.ajax({
                         type: "post",
                         url: base_url + "/admin/tools/delete/" + tool_id,
                         //data: 'recipeArray=' + recipeArray,
                         success: function (data) {
                            location.reload();
                         }
                    });
                } 
            });
        }) 
    });

    $(document).on('change', '#site-id', function () {
        var dInput = $(this).val();
        $.ajax({
            type: "post",
            url: base_url + "admin/process-parameters/ajax-get-process-type",
            data: 'id=' + dInput,
            success: function (data) {
                $("#processtype").html(data);
                $("#processtype").prepend("<option value = 'select' selected='selected'>Please Select</option>");
                
            }
        }); 
    });

    $(document).on('change', '#site-id', function () {
        var dInput = $(this).val();
            $.ajax({
            type: "post",
            url: base_url + "admin/tools-area/ajax-get-tools-area",
            data: 'id=' + dInput,
            success: function (data) {
                if(data){                        
                    $("#toolarea").html(data);
                    //$("#area").prepend('<option value="" selected>Please Select Tools Area</option>');                   
                }
                
            }
        });  
    });
   
</script>
