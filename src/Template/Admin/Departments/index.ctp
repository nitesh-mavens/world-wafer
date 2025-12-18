
<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Department[]|\Cake\Collection\CollectionInterface $departments
 */
//echo "<pre>"; print_r($departments); exit;
?>

<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <!--<div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_DEPARTMENT_ADD',$setlanguage)), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('DEPARTMENT_LISTING_TITLE',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                        <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                        <div class="row margin-bottom zero-padding">
                        <!-- Department search filter chahat -->
                        <div class="col-md-3">
                            <div class="form-arrow">
                            <?php if(isset($searchbusinessunit)){
                                $valbusinessunit =  $searchbusinessunit;
                                }else{
                                    $valbusinessunit =  '';
                                    } ?> 
                                    <?php echo $this->Form->control('business_unit', ['required'=>false,'options'=>$businessUnits,'class' => 'form-control' ,'id' => 'search-organization','value' => $valbusinessunit, 'label' => false,'empty'=>$this->Custom->langSettings('DEPARTMENT_FIELD_ORGANIZATION',$setlanguage)]); ?>
                                     </div>    
                                            </div>
                            <?php
                            $style = "none";
                            if(!empty($valbusinessunit) || $valbusinessunit != ''){
                            $style = "";
                             } ?>
                            <div class="col-md-3" id="searchStatus" style="display:<?= $style ?>">
                                <div class="form-arrow">
                                            
                                    <?php if(isset($searchstatus)){
                                        $valstatus =  $searchstatus;
                                    }else{
                                        $valstatus =  '';
                                    }
                                    ?> 
                                    <?php echo $this->Form->control('status', ['required'=>false,'options'=>$getstatus,'class' => 'form-control' ,'id' => 'depstatus','value' => $valstatus, 'label' => false]); ?>
                                </div>
                            </div>
                             <div class="col-md-3" id="searchDepartment" style="display:<?= $style ?>">
                             
                                <div class="form-arrow">
                                    <?php
                                    if(isset($searchdepartment)){
                                        $valdepartment =  $searchdepartment;
                                    }
                                    else {
                                     $valdepartment =  '';
                                    }
                                    ?> 
                                     <?php if(isset($sortedDepartments)){
                                                        $valsortedDepartments =  $sortedDepartments;

                                        }else{
                                            $valsortedDepartments =  array();
                                                    }
                                                        ?> 
                                    <?php echo $this->Form->control('department', ['required'=>false,'options'=>$valsortedDepartments,'class' => 'form-control' ,'id' => 'search-department','value' => $valdepartment, 'label' => false,'empty'=>$this->Custom->langSettings('DEPARTMENT_NAME_FIELD',$setlanguage)]);  ?>
                                </div>     
                            </div>       
                                            <div class="col-md-3 text-right top-margin">
                                            <?php echo $this->Form->button($this->Custom->langSettings('DEPARTMENT_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('DEPARTMENT_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                            <?php echo $this->Html->link($this->Custom->langSettings('DEPARTMENT_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), array('controller' => 'departments', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('DEPARTMENT_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage))); ?>
                                            
                                                <?= $this->Form->end() ?>
                                            
                                            </div>
                                            </div>
                                            
                                          
                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col"><?= $this->Custom->langSettings('COMMON_SR_NO',$setlanguage) ?></th-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_ORGANIZATION',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('DEPARTMENT_FIELD',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('ABBR_DEPARTMENT_FIELD',$setlanguage) ?></th>
                                <!--<th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_WAFER_PROVIDED',$setlanguage) ?></th>-->
                                <!--th scope="col" data-hide="phone,tablet"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_APPROVER_EMAIL',$setlanguage) ?></th>
                                <th scope="col" data-hide="phone,tablet"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_APPROVER_USER',$setlanguage) ?></th-->
                                <!--<th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_SALES_PERSON_EMAIL',$setlanguage) ?></th>-->
                                <!--th scope="col" data-hide="phone,tablet"><?= $this->Custom->langSettings('DEPARTMENT_FIELD_SALES_PERSON_ID',$setlanguage) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('MERGE_INTO',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= __('Status') ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('DEPARTMENT_ACTION',$setlanguage) ?><?= $this->Custom->langtextSettings('DEPARTMENT_ACTION', $setlanguage) ?></th>
                            </tr>
                        </thead>
                        <tbody>
         <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
         $count =  count($departments);
         if(!empty($count >0 )){
            // echo "<pre>";
            // print_r($departments);
            // echo "</pre>";
         foreach ($departments as $department): ?>
            <tr>
                <!---td><?= $this->Html->link($i, ['controller' => 'departments', 'action' => 'view', $department->id]) ?></td-->
                <td><?= h($department->business_unit->abbreviated_name) ?></td>
                <td><?= h($department->name) ?></td>
                <td><?= h($department->abbreviated_name) ?></td>
                <!--<td><?= h($department->provider_bu) ?></td>-->
                <!--td><?= h($department->approver_email_id) ?></td>
                <td><?= h($department->approver_user_id) ?></td-->
                <!--<td><?= h($department->sales_person_email) ?></td>-->
                <!--td><?= h($department->sales_person_id) ?></td-->
                <td>
                    <?php //if(!empty($department->has_merge)) { 
                        echo $department->new_dept_name;                        
                    //} 
                    ?>
                </td>
                <td><?= h(($department->status == 1) ? "Inactive" : (($department->status == 0) ? "Active" : "Suggested")) ?></td>
                <td class="actions">
                    <?php //$this->Html->link(__('View'), ['action' => 'view', $department->id]) ?>
                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $department->id],['escape'=>false]) ?>
                     <?php if($view_only != 2){  echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'department_delete','id' => $department->id]); } ?>
                    <?php if(in_array($department->id, $department_history)){
                            if($valsCount[$department->id] > 1){
                                $latestRecordId = $this->Custom->getLatestHistoryRecordId($department->id,'department_id','DepartmentHistory','','show_history');
                                if($latestRecordId) {
                                    echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$department->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                                }    
                                
                            }   
                        }?>
                     
                    <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-code-fork" aria-hidden="true" title="Merge"></i>'), ['action' => ''],['escape'=>false , 'class' => 'merge_dept','id' => $department->id,'name' => $department->abbreviated_name]); ?>
                    <?php if(!empty($department->has_merge)) { ?>
                    <?= $this->Html->link(__('<i class="fa fa-chain-broken" aria-hidden="true" title="UnMerge"></i>'), ['action' => ''],['escape'=>false , 'class' => 'unmerge_dept','id' => $department->id,'new_dept_id' => $department->new_dept_id,'name' => $department->abbreviated_name]) ?>
                    <?php } }?>

                </td>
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

                </div>
            </div>
        </div>
    </div>
</div>
<input type = "hidden" id = "prev_department" value = "" name=""/>
<input type = "hidden" id = "new_department" value = "" name=""/>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<?= $this->Html->script('mask.js') ?>
<?= $this->Html->script('custom.js') ?>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
</script>
<script>

    $(document).on('click','.merge_dept',function(e){
        
            e.preventDefault();
            var deptid=$(this).attr('id');
            var dept_name = $(this).attr('name');
            $("#prev_department").val("");
            $("#prev_department").val(deptid);
            $('#prev_department').attr('name', dept_name);
             $.ajax({
                    type: "post",
                    url: base_url + "/admin/departments/ajax-get-departments",
                    data: '&deptid=' + deptid,
                    success: function (data) {
                        if (data != "")
                        {
                            $(".department_drop").show();
                            $(".department_drop").html(data);  
                            $("#mergeDepartmentModal").modal('show');     
                        } else
                        {
                            $("#mergeDepartmentModal").modal('hide');
                        }

                    }
                    
                });
      });

          $(document).on('click','.unmerge_dept',function(e){
        
            e.preventDefault();
            var deptid=$(this).attr('id');
            var dept_name = $(this).attr('name');
            var new_dept_id = $(this).attr('new_dept_id');
            $("#new_department").val("");
            $("#new_department").val(new_dept_id);
            
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/departments/getDepartment/"+ deptid +"/"+ "unmerge",
                    data: '&deptid=' + new_dept_id,
                    async: false,
                    success: function (data) {
                        if (data != "")
                        {
                            $('#new_department').attr('name', data);
                        }

                    }
                    
                });
            var new_dept_name = $('#new_department').attr('name');
            swal({
                text: "Are you sure you want to unmerge department "+ dept_name + " from " + new_dept_name + "?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "admin/departments/ajax-unmerge-departments/",
                        data: 'prev_dept=' + deptid + '&selected_dept=' + new_dept_id,
                        dataType: 'json',
                        success: function (data) {
                            //console.log(data);
                            if(data.status == 'success'){
                                 
                                swal({
                                    text: data.msg,
                                    icon: "success",
                                }).then(function(value){
                                    location.reload();
                                });
                            //    window.location.href = window.location.href.split('?')[0];
                                //location.reload();
                            }else{
                               
                                swal({
                                    text: data.msg,
                                    icon: "warning",
                                }).then(function(value){
                                    location.reload();
                                });
                            //    window.location.href = window.location.href.split('?')[0];
                                //location.reload();
                            } 
                       /*     if(data == 'success'){
                                location.reload();
                                $("#mergeDepartmentModal").modal('hide'); 
                            }else{
                                $("#mergeDepartmentModal").modal('hide');
                            } */
                        }
                    });
                } 
            });
            
      });
    //  $(document).on('change','#departmentid',function(e){ 
    //  $('#departmentid').on('change', function (e) {
        $(document).on('click','.confirm_merge',function(e){
            e.preventDefault();
            var selected_dept = $('#departmentid').val();
            var prev_dept = $('#prev_department').val();
           
            if(selected_dept.length == 0)
            {
            //    alert(selected_dept.length);
                swal({
                text: "Please Select Department",
                icon: "info",
                buttons: true,
            }); 
            }
            else {
            var selected_dept_name = $("#departmentid option:selected").text();
            var prev_dept_name = $('#prev_department').attr('name');
            //$('#departmentid').children("option:selected").val();
          //  alert(selected_dept + ',' + prev_dept);
            swal({
                text: "Are you sure you want to merge department "+ prev_dept_name + " into " + selected_dept_name + "?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "admin/departments/ajax-merge-departments/",
                        data: 'prev_dept=' + prev_dept + '&selected_dept=' + selected_dept,
                        dataType: 'json',
                        success: function (data) {
                            //console.log(data);
                            if(data.status == 'success'){
                                $("#mergeDepartmentModal").modal('hide'); 
                                swal({
                                    text: data.msg,
                                    icon: "success",
                                }).then(function(value){
                                    location.reload();
                                });
                            //    window.location.href = window.location.href.split('?')[0];
                                //location.reload();
                            }else{
                                $("#mergeDepartmentModal").modal('hide');
                                swal({
                                    text: data.msg,
                                    icon: "warning",
                                }).then(function(value){
                                    location.reload();
                                });
                            //    window.location.href = window.location.href.split('?')[0];
                                //location.reload();
                            } 
                       /*     if(data == 'success'){
                                location.reload();
                                $("#mergeDepartmentModal").modal('hide'); 
                            }else{
                                $("#mergeDepartmentModal").modal('hide');
                            } */
                        }
                    });
                } 
            });
        }
        }); 
    $(document).ready(function () {
        $('.footable').footable({'ordering' : false});
        //$('.footable2').footable();
        $(".department_delete").on("click",function(e){
            e.preventDefault();
            var department_id = $(this).attr("id");
        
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
                        url: base_url + "/admin/departments/delete/" + department_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                            location.reload();
                        }
                    });
                } 
            });
        }) 

        $("#search-organization").on("change", function () {
            if ($(this).val() == 0)
            {
                $("#searchDepartment").hide();
                $("#searchStatus").hide();     
            } else
            {
                var organizationid = $(this).val();
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/getDepartmentByOrg/" + organizationid,
                    data: {status: status},
                    dataType: 'json',
                    success: function (data) {
                        if(data.status == 'success'){
                            $("#searchDepartment").show();
                            $("#depstatus").val(0);
                            $("#searchStatus").show();                            
                            $('#search-department').html(data.data);
                        }else{
                            $("#searchDepartment").show();
                            $("#depstatus").val(0);
                            $("#searchStatus").show();
                            $('#search-department').html(data.data);
                            //$("#searchDepartment").hide();
                        }
                    }
                });
                
            }
        });
        $(document).on("change",'#depstatus',function () {            
            var status = $(this).val();
            var organizationid = $('#search-organization').val();            
            $.ajax({
                method: "POST",
                url: base_url + "/admin/orders/getDepartmentByOrg/" + organizationid +"/"+ status,
                data: {status: status},
                dataType: 'json',
                success: function (data) {
                    if(data.status == 'success'){
                        $("#searchDepartment").show();
                        $("#searchStatus").show();
                        $('#search-department').html(data.data);
                    }else{
                        $("#searchDepartment").show();
                        $("#searchStatus").show();
                        $('#search-department').html(data.data);
                        //$("#searchDepartment").hide();
                    }
                }
            });
        });        
    });
</script>
<style>
#mergedepartment{
    width:100%;
}
#updateonlyname{
    width:100%;
}
</style>
<div id="mergeDepartmentModal" class="modal fade" role="dialog">
    
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Merge into Department</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <div class="tab-content col-md-12">
                        <div class="row">
                        <div class="col-md-4 col-sm-6 col-xs-12 department_drop">
                            <div class="form-group height-label">
                                <label class="col-lg-12 control-label"><?= $this->Custom->langSettings('USER_FIELD_DEPARTMENT',$setlanguage) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->langtextSettings('USER_FIELD_DEPARTMENT', $setlanguage) ?>
                                </label>
                            </div>
                        </div>
                        </div>
                        <div class="row text-right">
                            <button type="button" class="btn btn-primary confirm_merge">Submit</button>
                        </div>
                    </div><!-- tab content --> 
               </div><!-- end of container -->
            </div>
                      <!-- <div class="modal-footer">
                            <button type="button" class="btn btn-primary">Submit</button>
                        </div> -->
        </div>

    </div>
</div>