<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Department $department
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('DEPARTMENT_EDIT_TITLE',$langarray) ?> <small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($department, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <form method="get" class="form-horizontal">
                    <!--<input type="hidden" name="refer_url" value="<?= $refer_url; ?>">-->
                    <input type="hidden" name="existing_abbr_name" id = "existing_abbr_name" value="<?= $oldabbr; ?>">
                    <input type="hidden" name="action" id = "action" value="0">
                    <div class="row">
                        
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORGANIZATION_TITLE_CUSTOMER_ORGANIZATION',$langarray) ?><span class="star">*</span>
                        <?= $this->Custom->getLangSettings('ORGANIZATION_TITLE_CUSTOMER_ORGANIZATION', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('business_unit_id', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>     
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_NAME',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('name', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                         </div>
                        
                          <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ABBREVIATED',$langarray) ?>
                     <span class="star">*</span></label> 
                            <div class="col-lg-12"><?php echo $this->Form->control('abbreviated_name', ['required'=>'false','class' => 'form-control', 'id' => 'abbr_name', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                        <?php /*if (in_array($user_main_role_id, Configure::read('organization_drop_access'))) { ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ORGANIZATION',$langarray) ?></label>
                            <div class="col-lg-12 "><?php echo $this->Form->control('business_unit_id', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        <?php }*/ ?>
                        
                        <!--div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_WAFER_PROVIDED',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('provider_bu', ['options' => array('yes' => 'Yes', 'no' => 'No'), 'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                        <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_APPROVER_EMAIL',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('approver_email_id', ['required'=>'false','type' => 'text', 'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div-->
                      
                        
                        <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SALES_PERSON_EMAIL',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('sales_person_email', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                       
                        
                        <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_PERSON_EMAIL',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('ship_person_email', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                      
                        
                        <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_PURCHASE_PERSON_EMAIL',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('purchase_person_email', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                      
                        
                        <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('status', ['options' => array("0" => "Active", "1" => "Inactive", "3" => "Suggested"), 'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                         <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->getLangSettings('ORDER_SERIAL_LAST_COUNT',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('last_order_count', ['required'=>'false','class' => 'form-control', 'id' => 'last_count' , 'label' => false,'min' => 0]); ?></div>
                        </div>
                        </div>  
                        <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12  control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_FROM',$langarray) ?></label>
                            <div class="col-lg-12"><?php echo $this->Form->control('ship_from_address', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
                        
                         <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_TO',$langarray) ?>
                        <!-- <span class="star">*</span></label> -->
                            <div class="col-lg-12"><?php echo $this->Form->control('ship_to_address', ['required'=>'false','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                        </div>
        
                    
                    </div>
                       
                        
                       

                        
                        
                      
                            <div class=" text-right m-t-sm">
                          <?php echo $this->Html->link($this->Custom->getLangSettings('EDIT_DEPARTMENT_CANCEL_BUTTON',$langarray), ['action' => 'index','?' => $refer_url], array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('EDIT_DEPARTMENT_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_DEPARTMENT_BUTTON',$langarray), ['class' => 'btn btn-primary', 'id' => 'updatedept','title' =>  $this->Custom->getLangSettings('UPDATE_DEPARTMENT_BUTTON', $helptextlangarray)]); ?>
                            </div>
                       
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<!-- Modal -->
<style>
#updateordernumber{
    width:100%;
}
#updateonlyname{
    width:100%;
}
</style>
<div id="updateDepartmentNameModal" class="modal fade" role="dialog">
    
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Update Department Name</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <div class="tab-content col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="addRecipeDiv_btn text-center"><button type="button" id="updateordernumber" class="btn btn-info btn-md"><?= $this->Custom->getLangSettings('UPDATE_ORDER_NUMBER_WITH_NAME', $langarray); ?></button></div>
                            </div>
                            <div class="col-md-6">
                                <div class="addRecipeDiv_btn text-center"><button type="button" id="updateonlyname" class="btn btn-info btn-md"><?= $this->Custom->getLangSettings('UPDATE_ONLY_DEPARTMENT_NAME', $langarray); ?></button></div>
                            </div>
                        </div>
                    </div><!-- tab content --> 
               </div><!-- end of container -->
            </div>
            <!--            <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                        </div>-->
        </div>

    </div>
</div>
<!-- Modal end -->
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
window.deptid = '<?= $department->id ?>';
	$().ready(function() {
       // var form = $("#commentForm");
      //  form.validate();
        jQuery.validator.addMethod("nameRegex", function(value, element) {    	       
                return this.optional(element) || /^[a-z0-9 ]*$/i.test(value);
    	    }, "Only Letters And Numbers Are Allowed");
            
            // validate signup form on keyup and submit
            $("#commentForm").validate({
                    rules: {
                            name: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                }
                            },
                        /*    abbreviated_name: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                },
                                nameRegex:true
                            }, */
                         /*   ship_to_address: {
                                required: true,
                                normalizer: function(value){
                                    return $.trim(value);
                                }
                            }*/

                    },
                    messages: {
                            name: "Department Name must be required!",
                            abbreviated_name:
                            {
                            required: 'Abbreviated Name must be required!',
                            nameRegex: 'Only Letters And Numbers Are Allowed.'
                            }
                     //       ship_to_address: 'Ship to address must be required!',

                    }
            });
            
            var old_abbr_name = $('#existing_abbr_name').val();
            // chahat - code commented for update department name
           $(document).on('click','#updatedept',function(e){
                var abbr_name = $('#abbr_name').val();
              //  $('#commentForm').validate(); 
                 e.preventDefault();
         
                if ($.trim(abbr_name) != old_abbr_name && $('#commentForm').valid())
                {
                    $("#updateDepartmentNameModal").modal('show');    
                }
                else
                {
                    $('#commentForm').submit(); 
                }
            
        });
        
        $(document).on('click','#updateordernumber',function(e){
            var abbr_name = $('#abbr_name').val();
            $('#action').val("1");
            $("#loading").show();
            $('#commentForm').submit(); 
        /*   $.ajax({
                    type: "post",
                    url: base_url + "/admin/departments/ajaxChangeOrderRequestId",
                    data: 'abbr_name=' + abbr_name + '&deptid=' + deptid + '&action= change_number',
                    success: function (data) {
                        if (data != "")
                        {
                            $('#last_count').val(data);
                            $('#action').val("1");
                            $("#updateDepartmentNameModal").modal('hide');   
                            $('#commentForm').submit(); 

                        } else
                        {
                            $("#updateDepartmentNameModal").modal('hide');  
                        }

                    }
                }); */
            
        });
        $(document).on('click','#updateonlyname',function(e){
            $('#action').val("2");
            $("#loading").show();
            $('#commentForm').submit(); 
        /*  var abbr_name = $('#abbr_name').val();
          $.ajax({
                    type: "post",
                    url: base_url + "/admin/departments/ajaxChangeOrderRequestId",
                    data: 'abbr_name=' + abbr_name + '&deptid=' + deptid,
                    success: function (data) {
                        if (data != "")
                        {
                            $('#action').val("2");
                            $("#updateDepartmentNameModal").modal('hide');   
                            $('#commentForm').submit(); 

                        } else
                        {
                            $("#updateDepartmentNameModal").modal('hide');  
                        }

                    }
                }); */
            
        });
	});
</script>
