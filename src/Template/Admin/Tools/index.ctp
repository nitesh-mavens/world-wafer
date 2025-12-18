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
          <li class="btn btn-sm btn-white new-button"><i class="icofont icofont-tools-alt-2"></i><?= $this->Html->link($this->Custom->langSettings('TOOL_CREATE_TITLE',$setlanguage), ['action' => 'add']) ?></li>
          </ul>
         </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?php $languageSetting  = $this->viewVars['lang_record']; ?>
                        <?= $this->Custom->langSettings('TOOL_LISTING_TITLE',$setlanguage) ?>
                              </h5>
                </div>
                <div class="ibox-content">
				<div class="table-responsive">
                                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                                   
                                    <div class="row margin-bottom zero-padding">
                                   
                                    <div class="col-md-4"> 
                                        <?php
                                            if(isset($searchtoolsiteid)){
                                                $searchtoolsiteids =  $searchtoolsiteid;
                                            } else {
                                                $searchtoolsiteids =  '';
                                            }
                                        ?> 
                                        <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchtoolsiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                    </div>
                                    <div class="col-md-4"> 
                                    <input type="text" value="<?php if(isset($searchtoolname)){echo $searchtoolname;}?>" placeholder="<?= $this->Custom->langSettings('TOOL_FIELD_TOOL_NAME',$setlanguage) ?>" id="search_toolname" name="search_toolname" class=" form-control"> 
                                    </div>
                                    
                                    <div class="col-md-4">
                                    <input type="text" value="<?php if(isset($searchtoolmanufacturer)){echo $searchtoolmanufacturer;}?>" placeholder="<?= $this->Custom->langSettings('TOOL_FIELD_TOOL_MANUFACTURER',$setlanguage) ?>" id="search_user" name="search_toolmanufacturer" class=" form-control">
                                    </div>
                                    <div class="col-md-4">
                                    <input type="text" value="<?php if(isset($searchhexid)){echo $searchhexid;}?>" placeholder="<?= $this->Custom->langSettings('TOOL_FIELD_HEX_ID',$setlanguage) ?>" id="search_user" name="search_hexid" class=" form-control">
                                    </div>
                                    
                                    <div class="col-lg-2 col-md-3">
                                    <div class="form-arrow">
                                     <?php if(isset($searchtooltype)){
                                       $valtooltype =  $searchtooltype;   
                                                   }else{
                                                       $valtooltype =  '';
                                                   }
                                                       ?> 
                <?php echo $this->Form->control('tooltype', ['required'=>false,'options'=>$gettooltypes,'class' => 'form-control' ,'value' => $valtooltype, 'label' => false,'empty'=>$this->Custom->langSettings('TOOL_FIELD_TOOL_TYPE',$setlanguage)]); ?>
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
                <?php echo $this->Form->control('processtype', ['required'=>false,'options'=>$processTypes,'class' => 'form-control' ,'value' => $valprocesstype, 'label' => false,'empty'=>$this->Custom->langSettings('TOOL_FIELD_PROCESS_TYPE',$setlanguage)]); ?>
                                   </div>
                                   </div>
<!--                                    <div class="col-lg-2 col-md-3">
                                        <div class="form-arrow">
                                            <?php if(isset($searchtoolsiteid)){
                                                    $searchtoolsiteids =  $searchtoolsiteid;

                                                }else{
                                                    $searchtoolsiteids =  '';
                                                }
                                            ?> 
                                            <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchtoolsiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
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
                <?php echo $this->Form->control('businessunit', ['required'=>false,'options'=>$businessUnits,'class' => 'form-control' ,'value' => $valbusinessunit, 'label' => false,'empty'=>$this->Custom->langSettings('TOOL_FIELD_ORGANIZATION',$setlanguage)]); ?>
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
                <?php echo $this->Form->control('toolarea', ['required'=>false,'options'=>$gettoolArea,'class' => 'form-control' ,'value' => $valtoolarea, 'label' => false,'empty'=>$this->Custom->langSettings('TOOL_AREA_FIELD_TOOL_AREA',$setlanguage)]); ?>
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
                <?php echo $this->Form->control('status', ['required'=>false,'options'=>$getstatus,'class' => 'form-control' ,'value' => $valstatus, 'label' => false,'empty'=>$this->Custom->langSettings('COMMON_STATUS',$setlanguage)]); ?>
                                                  </div>
                                                   </div>-->
                                                   
                                  <div class="col-lg-2 col-md-9 text-right top-margin">
                                 
                                  
                                   <?php echo $this->Form->button($this->Custom->langSettings('TOOL_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('TOOL_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                                 <?php echo $this->Html->link($this->Custom->langSettings('TOOL_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), array('controller' => 'tools', 'action' => 'index','?'  => ['site_id' => '']), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('TOOL_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage))); ?>
                                    
                                        <?= $this->Form->end() ?>
                                  </div>
                                    
                                    </div>
                                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col"  data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('COMMON_SR_NO',$setlanguage) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('TOOL_FIELD_TOOL_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" ><?= $this->Custom->langSettings('TOOL_FIELD_TOOL_MANUFACTURER',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('TOOL_FIELD_PROCESS_TYPE',$setlanguage) ?></th>                                
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('TOOL_FIELD_HEX_ID',$setlanguage) ?></th>
                                <!--<th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage) ?></th>-->
                                <!--<th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('TOOL_FIELD_ORGANIZATION',$setlanguage) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('TOOL_AREA_FIELD_TOOL_AREA',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('TOOL_FIELD_TOOL_TYPE',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('TOOL_FIELD_COST',$setlanguage) ?></th>
                               <!-- <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('TOOL_FIELD_PROCESSING_TIME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('TOOL_FIELD_WAIT_TIME',$setlanguage) ?></th> -->
                                <!--<th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('TOOL_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('TOOL_ACTIONS', $setlanguage) ?></th>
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
                               
                                    <td><?= $tool->site->currency_symbol.''.$this->Number->format($tool->cost) ?></td>
                                    <!-- <td><?= h($tool->processing_time." minutes") ?></td>
                                    <td><?= h($tool->wait_time." minutes") ?></td> -->
                                    <!--<td><?= h(($tool->status == 0) ? "Active" : (($tool->status == 1) ? "Inactive" : (($tool->status == 3) ? "Decommissioned" : "Unavailable"))) ?></td>-->
                                    <td class="actions">
                                 
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $tool->id],['escape'=>false]) ?>
    <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $tool->id],['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $tool->tool_name)]) ?>
    <?php // $action_array = explode(',',$action['tools_access']);
   // if (in_array(Configure::read('delete_access'), $action_array))
   // { ?>
    <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'tool_delete','id' => $tool->id]); }?>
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
                         }
                    });
                } 
            });
        }) 
    });

    // $(document).on('change', '#site-id', function () {
    //     var dInput = $(this).val();
    //     $.ajax({
    //         type: "post",
    //         url: base_url + "admin/process-parameters/ajax-get-process-type",
    //         data: 'id=' + dInput,
    //         success: function (data) {
    //             $("#processtype").html(data);
    //             $("#processtype").prepend("<option value = 'select' selected='selected'>Please Select</option>");
                
    //         }
    //     }); 
    // });
   
</script>
