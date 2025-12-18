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
                <h5><?= $this->Custom->getLangSettings('IMPORT_HISTORY',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="text-right" style="height:40px;">
                        <a href="javascript:void(0)" id="history_submit" style="display:none;" onclick="validateForm()" class="btn btn-primary"><?= $this->Custom->getLangSettings('ROLLBACK_TO_PREVIOUS',$langarray) ?></a>
                    </div>
                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'dataRollbackForm']) ?>
                    <div class="table-responsive">
                         
                        <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                            <thead>
                            <tr> 
                                <th scope="col" data-sort-ignore="true"><input class="allCheck" type="checkbox" onchange="check_uncheck_checkbox(this.checked)"></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER_EMAIL',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_MANUFACTURER',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_AREA',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_TYPE',$langarray) ?></th>
                                <!--<th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_APPLICATION',$langarray) ?></th>-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                               <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_MEMO',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSES',$langarray) ?></th>-->
                                                               
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('AVAILABLE_NEW_VERSION_FIELD',$langarray) ?></th>                              
                            </tr>
                        </thead>
                        <tbody>
         <?php   
         
         
         if($history_data ){
             $i=0;
            foreach ($history_data as $toolData): 
            $process_type = (!empty($toolData->process_type_id)) ? explode(",",$toolData->process_type_id) : "";
            $ptype = array();
            foreach($process_type as $p_type){
                array_push($ptype,$processTypes[$p_type]);
            }
            $selected_ptypes =  implode(", ",$ptype); ?>
            <tr <?= ($toolData->new_records>0)?'class="newversion"':'' ?>>
                 
                <td><input type="checkbox" name="idds[]" onchange="manage_main_checkbox()" class="historyCheckbox  <?= ($toolData->new_records>0)?'newversioncheck':'' ?>" value="<?= h($toolData->id) ?>"></td>
                <td><?= h($sites[$toolData->site_id]) ?></td>
                <td><?= h($selected_ptypes) ?></td>
                <td><?= h($toolData->tool_owner) ?></td>
                <td><?= h($toolData->tool_name) ?></td>
                <td><?= h($toolData->tool_owner_email) ?></td>
                <td><?= h($toolData->tool_manufacturer) ?></td>
                <td><?= h($toolData->hex_id) ?></td>
                <td><?= h($toolData->area) ?></td>
                <td><?= h($toolData->tool_type) ?></td>
                <td><?= h($toolData->cost) ?></td>
                <td><?= ($toolData->new_records>0)?$toolData->new_records.' latest version(s)':'-' ?></td>                 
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
 

