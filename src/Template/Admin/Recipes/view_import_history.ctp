<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */
?>



<?= $this->Html->css('bootstrap-select.css') ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                <h5><?= $this->Custom->langSettings('IMPORT_HISTORY',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="text-right" style="height:40px;">
                        <a href="javascript:void(0)" id="history_submit" style="display:none;" onclick="validateForm()" class="btn btn-primary"><?= $this->Custom->langSettings('ROLLBACK_TO_PREVIOUS',$setlanguage) ?></a>
                    </div>
                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'dataRollbackForm']) ?>
                    <div class="table-responsive">
                         
                        <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                            <thead>
                            <tr> 
                                <th scope="col" data-sort-ignore="true"><input class="allCheck" type="checkbox" onchange="check_uncheck_checkbox(this.checked)"></th>
                                <th scope="col"><?= $this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('RECIPE_FIELD_NAME',$setlanguage) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('RECIPE_FIELD_ID',$setlanguage) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('RECIPE_FIELD_ROUTE_ID',$setlanguage) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('RECIPE_FIELD_TOOL_HEX_ID',$setlanguage) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_TYPE',$setlanguage) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('VIRTUAL_RECIPES',$setlanguage) ?></th>
                                    <th scope="col" data-sort-ignore="true">Main PDID</th>
                                   <!-- <th scope="col"><?= $this->Custom->langSettings('RECIPE_FIELD_ORGANIZATION',$setlanguage) ?></th>
                                    <th scope="col"><?= $this->Custom->langSettings('RECIPE_FIELD_DEPARTMENT',$setlanguage) ?></th> -->
                                    
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('RECIPE_FIELD_PROCESS_STEP',$setlanguage) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('RECIPE_FIELD_WORK_ORDER',$setlanguage) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('TOOL_FIELD_COST',$setlanguage) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('PROCESS_AREA_FIELD_TYPE',$setlanguage) ?></th>
                                    <?php // print_r($pType); exit; ?>
                                    <?php $datas = $this->Custom->processParams($pType->recipe_process_type); 
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col" data-sort-ignore="true">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
                                                               
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('AVAILABLE_NEW_VERSION_FIELD',$setlanguage) ?></th>                              
                            </tr>
                        </thead>
                        <tbody>
         <?php   
         
         
         if($history_data ){
             $i=0;
             
          foreach ($history_data as $recipe): 
          //  print_r($recipe); exit;
          ?>
           
            <tr <?= ($recipe->new_records>0)?'class="newversion"':'' ?>>
                 
                <td><input type="checkbox" name="idds[]" onchange="manage_main_checkbox()" class="historyCheckbox  <?= ($recipe->new_records>0)?'newversioncheck':'' ?>" value="<?= h($recipe->id) ?>"></td>
                <td><?= h($recipe->Sites->site_name) ?></td>
                <td><?= h($recipe->recipe_name) ?></td>
               
                 <td><?= h($recipe->recipeid) ?></td>
                 <td><?= h($recipe->routeid) ?></td>
                 <td><?= h($recipe->Tools->hex_id) ?></td>
                 <td><?= h($recipe->Tools->tool_name) ?></td>
                 <td><?= h(($recipe->recipe_type == 0) ? "FEOL" : ($recipe->recipe_type == 1 ?  "BEOL" : "BOTH")) ?></td>
                 <td><?= h(($recipe->virtual_recipe == 0) ? "No" : "Yes") ?></td>
                <td><?= h($recipe->pd_id) ?></td>
                <td><?= h($recipe->process_step) ?></td>
                <td><?= h($recipe->work_order) ?></td> 
                <td><?= h($recipe->virtual_cost) ?></td>                                 
                <td><?= h($recipe->ProcessType->process_type) ?></td>
                <?php $paramDatas = $this->Custom->processParams($recipe->ProcessType->id); 
                $html = '';
                if(array_key_exists($recipe->id,$parameters)){
                 foreach($parameters[$recipe->id][0] as $param){
                     $nestedData = "";
                        if(!empty($param)){
                            $nestedData = implode(", ",$param);
                        }else{
                            $nestedData = $param;
                        }
                       $html .= '<td>' . h($nestedData) .'</td>'; 
                      }
                      echo $html;
                    }  
                                   
                                    ?>                                 
                <td><?= ($recipe->new_records>0)?$recipe->new_records.' latest version(s)':'-' ?></td>                 
            </tr>
            <?php $i++; 
            endforeach; }else{?><tr><td colspan="11">No record found</td></tr><?php } ?>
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
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function check_uncheck_checkbox(isChecked) {
	if(isChecked) {
		$('.historyCheckbox').prop('checked',true);
        $('#history_submit').css('display','inline-block');
	} else {
		$('.historyCheckbox').prop('checked',false);
        $('#history_submit').css('display','none');
	}
}

function manage_main_checkbox(){
    var totCheckbox = $('.historyCheckbox').length;
    var Totalchecked = $('.historyCheckbox').filter(':checked').length;
    $('#history_submit').css('display','none');
    if(Totalchecked>0){              
        $('#history_submit').css('display','inline-block');
    }
    if(totCheckbox==Totalchecked){
        $('.allCheck').prop('checked',true);
    }else{
        $('.allCheck').prop('checked',false);
    }

     
    
}

function validateForm(){
    var Totalchecked = $('.newversioncheck').filter(':checked').length;
    
    // if(Totalchecked>0){
    //     proceed_rollback('Some of selected records have newer verison of data. These will also be rolled back into previous version. Please click OK to proceed or cancel to verify the data.'); 
    //     $('.newversioncheck').filter(':checked').parents('tr').css('background','#ffcccb');
    // }else{
    //     proceed_rollback('Are you sure you want to rollback selected data?');        
    // }
    proceed_rollback('Are you sure you want to rollback selected data?');
}

function proceed_rollback(msg){
    swal({
                text: msg,
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $('#dataRollbackForm').submit(); 
                } 
            });
}
</script>
 

