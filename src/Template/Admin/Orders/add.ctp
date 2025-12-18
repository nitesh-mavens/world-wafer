<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */

use Cake\Core\Configure;
$billback_order_type = Configure::read('billback_order_type');
$user_main_role_id = $this->request->session()->read('user_main_role_id');
$billback_display = (in_array($project_code_required,$billback_order_type)) ? "block" : "none";
//$billback_display = "block";
$billback_checkbox = (in_array($project_code_required,$billback_order_type)) ? "" : "checked";
$user = $this->request->session()->read('Auth.User');
$disabled =  ($user_main_role_id == 3) ? "disabled" : "";
$wafer_count_discount_case = Configure::read('wafer_count_discount_case');
$wafer_count_discount_case = json_encode($wafer_count_discount_case);
$discount_included_site_id = Configure::read('discount_included_site_id');
$discount_included_site_id_string = implode(",",$discount_included_site_id);
$discountWaferCount = Configure::read('discount_wafer_count');
$discountSiteValue = Configure::read('discount_site_value');
$discountSiteValueString = json_encode($discountSiteValue);
$bonding_wafer_site = Configure::read('bonding_wafer_site');
$euv_wafer_chekbox = Configure::read('EUV_WAFER_CHECKBOX');

//print_r($sampleRequest); exit;
//$langarray= $this->Custom->newLangSettings($langarray);
$imec_setting = Configure::read('IMAC_SETTINGS');

?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<style>
    .textbox{display:none;}
    .textboxx{display:none;}
    #lotforcsv{display:none;}
    #existingrecipes{display:none;}
    #checkedinputs{display:none;}
    .select_existing{float:right;}
    img.api-loading {
        margin: 10%;
    }
    .api-loading {
        display: block;
        position: fixed;
        z-index: 9999;
        opacity: 0.4;
        background-repeat: no-repeat;
        background-position: center;
        left: 45%;
        bottom: 0;
        right: 0;
        top: 0;
        width: 100%;
        margin: 0 auto;
        left: 0;
        text-align: center;
        background: #fff;
        height: 100%;
    }
    img#loading-image {
        margin: 10%;
    }
    #loading {
        display: block;
        position: fixed;
        z-index: 9999;
        opacity: 0.4;
        background-repeat: no-repeat;
        background-position: center;
        left: 45%;
        bottom: 0;
        right: 0;
        top: 0;
        width: 100%;
        margin: 0 auto;
        left: 0;
        text-align: center;
        background: #fff;
        height: 100%;
    }
    .proxy_checkbox {min-height:78px;}
    .bonding_checkbox {min-height:78px;}
    .new-radio-button label{padding-top:2% !important;}

    .highlight-error {
        border-color: red;
    }
    .ibox-title {
        margin-top: 7px;
    }
    a:focus, a:hover {
        color: #00A9E0;
        text-decoration: none;
    }
    #program-error {
    display: none;
    }
    .panel-heading.active {
        background-color: #00a9e0;
        color: #ffffff;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 10px 15px -3px, rgba(0, 0, 0, 0.05) 0px 4px 6px -2px;
    }
    .panel-heading.active a {
        color: #fff !important;
    }
    #proxy-requestor-error {
        top: 40px;
        left: 14px;
    }
    #req_id-error {
        top: 40px;
        left: 14px;
    }
    .fa-chevron-down {
        float: right;
        display: inherit;
        text-align: center;
    }
</style>

<script>
    $(document).ready(function() {
        // When a panel is shown (i.e., accordion is opened)
        $('.panel-collapse').on('show.bs.collapse', function () {
            $(this).prev('.panel-heading').addClass('active');
                // Get the offset top of the active panel heading
                var offsetTop = $(this).prev('.panel-heading').offset().top;
                // Calculate the center of the window
                var windowHeight = $(window).height();
                var scrollTop = offsetTop - (windowHeight / 2);
                // Scroll to the calculated position
                $('html, body').animate({
                    scrollTop: scrollTop
                }, 500);
        });
        // When a panel is hidden (i.e., accordion is closed)
        $('.panel-collapse').on('hide.bs.collapse', function () {
            $(this).prev('.panel-heading').removeClass('active');
        });
    });
</script>  
<input type="hidden" id="sso_dept_code_request_completed" value="0">
<input type="hidden" id="user_role_id" value=<?php echo $user_main_role_id;?>>

<div>
    <div id="successMessage"></div>
    <div id="errorMessage"></div>
</div>

<div id="accordion" role="tablist" aria-multiselectable="true">
    <?= $this->Form->create($order, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'create-order-form']) ?>
    <div class="row">
        <div class="col-lg-6 col-sm-6 ui-sortable select_existing">    
            <div class="view-top-left">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SELECT_FLOW_FROM_EXISTING_ORDER', $langarray) ?>
                                <?= $this->Custom->getLangSettings('SELECT_FLOW_FROM_EXISTING_ORDER', $textlangarray) ?>
                            </label>
                            <div class="col-lg-12 custom_ptype">
                                <?php echo $this->Form->control('existing_flow', ['id' => 'existing_flow','required' => false,'class' => 'chosen-select', 'options' => $allOrder, 'label' => false ,'empty' => 'Choose From Existing Flow']); ?>
                            </div>                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
        <div class=" panel-default">
            <div class="ibox-title panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        Add New Order
                        <i class="fas fa-chevron-down"></i>
                    </a>
                </h4>
            </div>
            <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                <div class="">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="ibox float-e-margins">
                                <!-- <div class="ibox-title">
                                    <h5><?= $this->Custom->getLangSettings('ORDER_CREATE_TITLE', $langarray) ?><small></small></h5>
                                </div> -->
                                <div class="ibox-content">
                                    <?= $this->Form->create($order, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'create-order-form']) ?>
                                    <form method="get" class="form-horizontal">
                                        <input type="hidden" name="japan_id" id="japan_id" value="<?= $japanids; ?>">
                                        <input type="hidden" name="imec_id" id="imec_id" value="<?= $imec_ids; ?>">
                                        <input type="hidden" name="order_type" id="project_code_required" value="<?= $project_code_required; ?>">
                                        <input type="hidden" name="lot_turn_value" id="lot_turn_value" value="<?= $lot_turn_value; ?>">
                                        <input type="hidden" id="pagetype" value="add">
                                        <input type="hidden" id="lot_turn_tem" name="imec_lot_turn_tem" value="<?php echo  $lot_turn_tem; ?>">
                                        <input type="hidden" name="lot_turn_value" id="lot_turn_value" value="<?= $lot_turn_value; ?>">
                                        <input type="hidden" id="process_duration_wafer" name="imec_process_duration_wafer" value="<?= $process_duration_wafer; ?>">
                                        <input type="hidden" name="wafer_count_value" id="wafer_count_value" value="<?= $wafer_counter_value; ?>">
                                        <input type="hidden" name="euv_time" id="euv_time" value="<?= $euv_time; ?>">

                                        <div class="row">
                                            <div class="col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group height-label">
                                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?><span class="star">*</span>
                                                        <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?>
                                                    </label>
                                                    <?php 
                                                        $disabled = "";
                                                    /* if($user_main_role_id == 3){
                                                            $disabled = "disabled";
                                                        }*/
                                                    ?>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('site_id', ['required' => 'false','id' => 'site-id','options' => $sites,'value' => $selectedSites,'class' => 'form-control', 'label' => false,'disabled'=>$disabled]); ?>
                                                    </div>
                                                    <input type="hidden" name="site_id" id="siteactualval" value="<?= $selectedSites ?>">
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM', $langarray) ?>
                                                        <span class="star">*</span>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM', $textlangarray) ?>
                                                        <?php $project_name = isset($sampleRequest->project_name) ? $sampleRequest->project_name : '';?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('program', ['required' => 'false','class' => 'form-control', 'label' => false, 'value' => $project_name ,'autocomplete' => 'off']); ?>
                                                    </div>
                                                </div>
                                            </div> 
                                            <div class="col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group height-label-1">
                                                    <?php $description = isset($sampleRequest->description) ? $sampleRequest->description : ''; ?>
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('project', ['class' => 'form-control', 'type'=>'textarea', 'label' => false, 'value' => $description,'style'=>'resize: vertical;']); ?>
                                                    </div>
                                                    <!--<div class="col-lg-12 control-label" id="charNum"> 160 characters Remaning</div>-->
                                                </div>
                                            </div>
                            
                                        </div>            

                                        <div class= "row">
                                            <div class="col-md-4 col-sm-12 col-xs-12 proxy_checkbox">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_PROXY_REQUEST_CHECK', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_PROXY_REQUEST_CHECK', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <div class="input checkbox">
                                                            <label class="custom-check">
                                                                <input type="checkbox" name="proxy_req_check" id="proxy_req_check" >
                                                                <span></span>Proxy Order
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> 

                                            <div class="col-md-4 col-sm-6 col-xs-12 proxy_requestor" style="display:none;">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_PROXY_REQUESTOR', $langarray)  ?>
                                                        <span class="star">*</span>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_PROXY_REQUESTOR', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('proxy_requestor', ['options' => $orderfor, 'class' => 'chosen-select form-control', 'empty'=>"Please Select",'label' => false, 'required' => false]); ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_DUPLICATE_ORDER', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_DUPLICATE_ORDER', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <div class="input checkbox">
                                                            <label class="custom-check">
                                                                <input type="checkbox" name="duplicate_order" id="duplicate_order" >
                                                                <span></span>Yes
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-sm-6 col-xs-12 req_id" style="display:none;">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_PREVIOUS_REQUEST_ID', $langarray) ?>
                                                        <span class="star">*</span>
                                                        <?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_PREVIOUS_REQUEST_ID', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('duplicate_order_id', ['options'=>$reqIds,'class' => 'form-control chosen-select duplicate_order_id', 'empty'=> 'Please Select', 'id'=>'req_id','label' => false]); ?>
                                                    </div>
                                                </div>
                                            </div>            
                                   
                                            <div class="project_number_id" style="display:<?=($projectCode == true)?'block':'none'?>"> 
                                                <?php /* ?>
                                                        <div class="col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group height-label-1">
                                                                <label class="col-lg-12 control-label">
                                                                    <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $langarray) ?>
                                                                    <span class="star">*</span>
                                                                    <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                                                </label>
                                                                <!---label class="control-label tooltips">
                                                                    <span class="tooltiptext">
                                                                        <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                                                    </span>
                                                                </label-->
                                                                <div class="col-lg-12">
                                                                    <?php echo $this->Form->control('project_number', ['class' => 'form-control', 'label' => false, 'required'=>$projectCode]); ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                <?php  */ ?>                                                
                                                <div class="col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group height-label-1">
                                                        <label class="col-lg-12 control-label">
                                                            <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $langarray) ?>
                                                            <span class="star">*</span>
                                                            <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                                        </label>
                                                        <div class="col-lg-12">
                                                            <?php echo $this->Form->control('project_number_type', ['options' => array(0 => 'Project Number', 1 => 'WBS'), 'class' => 'form-control project_number_type', 'label' => false]); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group height-label-1">
                                                        <label class="col-lg-12 control-label pn_label">Project Number
                                                            <span class="star">*</span>
                                                            <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                                        </label>
                                                        <label class="col-lg-12 control-label wbs_label" style = "display:none">WBS
                                                            <span class="star">*</span>
                                                            <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                                        </label>
                                                        <!---label class="control-label tooltips"><span class="tooltiptext">
                                                        <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?></span></label-->
                                                        <div class="col-lg-12">
                                                            <?php echo $this->Form->control('project_number', ['class' => 'form-control', 'label' => false, 'required'=>$projectCode,'style' => "text-transform:uppercase"]); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                 
                                                <div class="col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group height-label-1">
                                                        <label class="col-lg-12 control-label">
                                                            <?= $this->Custom->getLangSettings('ORDER_PHONE_NUMBER', $langarray) ?>
                                                            <?= $this->Custom->getLangSettings('ORDER_PHONE_NUMBER', $textlangarray) ?>
                                                        </label>
                                                        <div class="col-lg-12">
                                                            <input type="text" class="form-control" id="orderPageUserPhoneText" value="<?php echo $loggedInUserPhone; ?>" readonly>
                                                        </div>
                                                    </div>
                                                </div> 
                                            </div> 
                                            <?php 
                                                /** Dept code work - chahat */
                                                if (in_array($selectedSites, $japan_id) == true || in_array($project_code_required,$billback_order_type )) {
                                                    $dept_display = "block";
                                                    $required = true;
                                                } else {
                                                    $dept_display = "none";
                                                    $required = false;
                                                } 
                                                // $required = false;
                                            ?>                         
                                            <div class="col-md-4 col-sm-6 col-xs-12 dept_code" style="display:<?= $dept_display ?>">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE', $langarray) ?>
                                                        <!-- <span class="star">*</span> -->
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE', $textlangarray) ?><span class="star">*</span>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('dept_code', ['class' => 'form-control','value' => $userdept_code,'label' => false,'required'=>$required]); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php if ($user_main_role_id != 3):
                                                $enginnerId = isset($enginner_id) ? $enginner_id : '';?>
                                                <div class="col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group height-label-1">
                                                        <label class="col-lg-12 control-label">
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray) ?>
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $textlangarray) ?>
                                                        </label>
                                                        <div class="col-lg-12">
                                                            <?php echo $this->Form->control('engineer_in_charge', ['options' => $users, 'default' => $enginnerId,'class' => 'form-control', 'label' => false, 'empty' => 'Please Select']); ?>
                                                        </div>
                                                    </div>
                                                </div>  
                                            <?php endif; 

                                            if ($user_main_role_id != 3): ?>                 
                                                <div class="col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group height-label-1">
                                                        <label class="col-lg-12 control-label">
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_ORDER_FOR', $langarray)  ?>
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_ORDER_FOR', $textlangarray) ?>
                                                        </label>
                                                        <div class="col-lg-12">
                                                            <?php if(isset($sampleRequest->sample_for)){
                                                                $order_for = $sampleRequest->sample_for;
                                                            } else {
                                                                $order_for = $user['id'];
                                                            }
                                                            echo $this->Form->control('user_session_id', ['id' => 'user_session_id', 'options' => $orderfor, 'class' => 'chosen-select form-control', 'label' => false, 'required' => false, 'value' => $order_for]); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            <!-- Commented for live -->
                                            <?php if(Configure::read('tag_enable') == 0){ 
                                                if (in_array($user_main_role_id, Configure::read('order_tag_access'))){ ?>
                                                    <div class="col-md-4 col-sm-6 col-xs-12 wafer_provided_by_visibility">
                                                        <div class="form-group height-label-1">
                                                            <label class="col-lg-12 control-label">
                                                                <?= $this->Custom->getLangSettings('TAG_NAME', $langarray) ?>
                                                                <?= $this->Custom->getLangSettings('TAG_NAME', $textlangarray) ?>
                                                            </label>
                                                            <div class="col-lg-12">
                                                                <?php echo $this->Form->control('tag_id[]', ['options' => $tags_arr,'class' => 'form-control chosen-select-tags',  'multiple', 'label' => false, 'value' => $get_ots->id]); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } 
                                            } 

                                            if ($user_main_role_id != 3): ?>                 
                                                <div class="col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group height-label-1">
                                                        <label class="col-lg-12 control-label">
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_APPROVER_MANAGER', $langarray) ?>
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_APPROVER_MANAGER', $textlangarray) ?>
                                                        </label>
                                                        <div class="col-lg-12">
                                                            <?php echo $this->Form->control('approver_manager', ['class' => 'form-control', 'label' => false,'readonly' => 'readonly','value' => $approver_manager]); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                  
                                            <?php /*div class="col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROFIT_ASSET', $langarray) ?></label>
                                                    <div class="col-lg-12"><?php echo $this->Form->control('profit_asset_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false]); ?></div>
                                                </div>
                                            </div*/ ?>   
                                            <div class="col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group height-label-1">
                                                    <?php
                                                        $businessUnit = isset($sampleRequest->business_unit) ? $sampleRequest->business_unit : '';
                                                    ?>
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $langarray) ?>
                                                        <span class="star">*</span>
                                                        <?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $textlangarray) ?>
                                                    </label>
                                                    <!---label class="control-label tooltips"><span class="tooltiptext">
                                                    <?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $langarray) ?></span></label-->
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('bu_id', ['class' => 'form-control', 'required'=>true, 'label' => false, 'options'=>$bu_unit, 'value' => $businessUnit,'empty'=>$this->Custom->getLangSettings('SELECT_BUSINESS_UNITE_BU', $langarray)]); ?>
                                                    </div>
                                                </div>
                                            </div>
                            
                                            <div class="col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('employee_id', ['type'=>'text','class' => 'form-control', 'label' => false,'readonly' => 'readonly','value' => $userEmployeeId]); ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <?php if ($user_main_role_id != 3): ?>                 
                                                <div class="col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group height-label-1">
                                                        <label class="col-lg-12 control-label">
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $langarray) ?>
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $textlangarray) ?>
                                                        </label>
                                                        <div class="col-lg-12">
                                                            <?php echo $this->Form->control('expidite_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false]); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group height-label-1">
                                                        <label class="col-lg-12 control-label">
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $langarray) ?>
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $textlangarray) ?>
                                                        </label>
                                                        <div class="col-lg-12">
                                                            <?php echo $this->Form->control('confidential_level', ['options' => $confidential, 'class' => 'form-control', 'label' => false]); ?>
                                                        </div>
                                                    </div>
                                                </div>   
                                            <?php endif; ?>

                                            <div class="col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_UPLOAD_DOCUMENT', $langarray) ?><span class="star">*</span>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_UPLOAD_DOCUMENT', $textlangarray) ?>
                                                    </label>
                                                    <?php 
                                                        //$filename = $site_url . 'img/uploads/processflow/24/5e8c3417a20ef.png';
                                                    ?>
                                                    <div class="col-lg-12">
                                                        <div class="file-up">
                                                            <?php
                                                                if ($id && $module == 'processflow'){ ?>
                                                                    <span class="btn btn-default select_image">Change</span> 
                                                                    <span class="image_name"> <?php echo $img; ?></span>
                                                                <?php } else if ($id && $module == 'sampleWafer'){ ?>
                                                                    <span class="btn btn-default select_image">Change</span>
                                                                    <span class="image_name"> <?php echo $Sampleimg; ?></span>
                                                                <?php } else { ?>
                                                                    <span class="btn btn-default select_image">Select file</span> 
                                                                    <span class="image_name"></span>
                                                                <?php } 
                                                                
                                                                echo $this->Form->control('file', ['required' => 'false','id' => 'get_image','type' => 'file', 'class' => 'form-control get_image', 'label' => false,'style' => 'display:none;']); 
                                                            ?>
                                                        </div>
                                                        <?php 
                                                            if ($id && $module == 'processflow'){
                                                                if (file_exists(WWW_ROOT.'img/uploads/processflow/'.$id.'/'.$img)) {
                                                                    $url = $site_url . 'img/uploads/processflow/'.$id.'/'.$img;
                                                                    echo '<img src="'.$url.'" width="100" class="lastimg">';
                                                                }
                                                            }
                                                        ?>
                                                        <img id="uploadingimg" src="#" width="100" alt="your image" style="display:none;"/>
                                                    </div>
                                                </div>
                                            </div>

                                            <?php
                                                if ($id && $module == 'processflow'){
                                                    if (file_exists(WWW_ROOT.'img/uploads/processflow/'.$id.'/'.$img)) {
                                                        echo $this->Form->hidden('processflow_img', ['value' => $img, 'class' => 'processflow_img']);
                                                    }
                                                }
                                                //else - when create order for sample request
                                                if ($id && $module == 'sampleWafer'){
                                                    if (file_exists(WWW_ROOT.'schematic/'.$Sampleimg)) {
                                                        echo $this->Form->hidden('sampleRequest_img', ['value' => $Sampleimg, 'class' => 'processflow_img']);
                                                    }
                                                }
                                            ?>

                                            <!--div class="col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                                        <?php if ($user_main_role_id != 3): echo $this->Custom->getLangSettings('ORDER_FIELD_EXTERNAL_PRIORITY', $langarray);
                                                        endif; ?>
                                                        <?php if ($user_main_role_id == 3): echo $this->Custom->getLangSettings('ORDER_FIELD_PRIORITY', $langarray);
                                                        endif; ?>
                                                    </label>
                                                    <div class="col-lg-12"><?php echo $this->Form->control('external_priority', ['options' => array(0 => 'Normal ', 1 => 'Medium', 2 => 'High'), 'class' => 'form-control', 'label' => false]); ?></div>
                                                </div>
                                            </div-->

                                            <div class="col-md-4 col-sm-6 col-xs-12">
                                                <?php
                                                    if(isset($sampleRequest->desired_delivery_date)){
                                                        $originalDate = $sampleRequest->desired_delivery_date;
                                                        if ($originalDate != "") {
                                                            $newDate = date('m/d/y', strtotime($originalDate));
                                                        }
                                                    } else {
                                                        $newDate = "";
                                                    }
                                                ?>
                                                <div class="form-group height-label-1" id="data_1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $textlangarray) ?>
                                                    </label>
                                                    <div class="input-group date more-padd">
                                                        <span class="input-group-addon">
                                                            <i class="fa fa-calendar"></i>
                                                        </span>
                                                        <input type="text" class="form-control" value= "<?php echo $newDate; ?>" placeholder="Please Select" name="desired_date" id="desired_date">
                                                    </div>
                                                </div>
                                            </div>

                                            <?php if ($user_main_role_id != 3): ?>
                                                <div class="col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group height-label-1">
                                                        <label class="col-lg-12 control-label">
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY', $langarray) ?>
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY', $textlangarray) ?>
                                                        </label>
                                                        <div class="col-lg-12">
                                                            <?php echo $this->Form->control('internal_priority', ['options' => array(2 => 'High',1 => 'Medium',0 => 'Normal'), 'class' => 'form-control','default' => 0, 'label' => false]); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; 

                                                $style = "none";
                                                if($show_wafer_type){
                                                    $style = "block";
                                                } 
                                            ?>
                                            <div class="col-md-4 col-sm-6 col-xs-12 wafer_provided_by_visibility" style="display:<?= $style ?>">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('wafer_provided_by', ['options' => $siteForWafers,'value' => $selectedSites,'class' => 'form-control', 'label' => false]); ?>
                                                    </div>
                                                </div>
                                            </div>
                            
                                            <div class="wafer_count_discount_case" style="display:none">
                                                <?=  $wafer_count_discount_case ?>
                                            </div>
                                            <div class="discountIncludeArray" style="display:none">
                                                <?= $discount_included_site_id_string ?>
                                            </div>
                                            <div class="discountWaferCountValue" style="display:none">
                                                <?=  $discountWaferCount ?>
                                            </div>
                                            <div class="discountSiteValueArray" style="display:none">
                                                <?=  $discountSiteValueString ?>
                                            </div>
                                            <div class="col-md-4 col-sm-6 col-xs-12 shipping_from" style="display:none;">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('coming_from', ['type' => 'textarea', 'class' => 'form-control', 'label' => false, 'style'=>'resize: vertical;']); ?>
                                                    </div>
                                                </div>
                                            </div>                            
                            
                                            <?php if ($user_main_role_id != 3): ?>                 
                                                <!--div class="col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_CREATE_FIELD_LOTID', $langarray) ?></label>
                                                        <div class="col-lg-12"><?php echo $this->Form->control('lotid', ['class' => 'form-control', 'label' => false]); ?></div>
                                                    </div>
                                                </div-->
                                            <?php endif; ?>

                                            <?php /*if ($user_main_role_id != 3): ?>                 
                                                <div class="col-md-4 col-sm-6 col-xs-12 coatcheck" style="display:none;">
                                                    <div class="form-group height-label-1">

                                                        <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK', $langarray) ?>
                                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK', $textlangarray) ?>

                                                        </label>
                                                        <div class="col-lg-12"><?php echo $this->Form->control('coat_check', ['class' => 'form-control', 'label' => false]); ?></div>
                                                    </div>
                                                </div>
                                            <?php endif; */ ?>                          

                                            <div class="col-md-4 col-sm-6 col-xs-12 itdnumber" style="display:<?= (in_array($selectedSites, $japan_id) == true)?"block":"none"; ?>">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_IDT_NUMBER', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_IDT_NUMBER', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('itd_number', ['class' => 'form-control', 'label' => false]); ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <?php 
                                                $style = "none";
                                                if($show_wafer_type){
                                                    $style = "block";
                                                } 
                                            ?>
                                            <div class="col-md-4 col-sm-6 col-xs-12 wafer_type_visibility" style="display:<?= $style ?>">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $langarray) ?>
                                                        <span class="star">*</span>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('wafer_type', ['required' => 'false','options' => $site_wafer_type, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select','default' => $wafer_type_id]); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">    
                                            <div class="col-md-4 col-sm-12 col-xs-12 bonding_checkbox">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <div class="input checkbox">
                                                            <label class="custom-check">
                                                                <input type="checkbox" name="bonding_wafer" id="bonding_wafer" >
                                                                <span></span>Yes
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-sm-6 col-xs-12 bonding_wafer_provided_by" style="display:none">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER_PROVIDED_BY', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER_PROVIDED_BY', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php //echo $this->Form->control('bonding_wafer_provided_by', ['options' => array('0' => 'Customer' , '1' => 'Previous Order') ,'class' => 'form-control bonding_wafer_provider', 'label' => false]); ?>
                                                        <?php echo $this->Form->control('bonding_wafer_provided_by', ['options' => array('0' => 'Customer' , '1' => 'Previous Order','2' => $bonding_wafer_site) ,'class' => 'form-control bonding_wafer_provider', 'label' => false]); ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-sm-6 col-xs-12 previous_order_wafer" style="display:none">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_PREVIOUS_ORDER', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_PREVIOUS_ORDER', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('bonding_wafer_order', ['class' => 'form-control chosen-select', 'options' => $ordersArray ,'label' => false]); ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-sm-6 col-xs-12 all_wafers" style="display:none">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('BONDING_WAFER_TYPE', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('BONDING_WAFER_TYPE', $textlangarray) ?>
                                                    </label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('bonding_wafer_type', ['class' => 'form-control chosen-select', 'options' => $wafer_types ,'label' => false]); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class = "row">
                                            <div class="col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_SHIPPING_TO', $langarray) ?><span class="star">*</span>
                                                    </label>
                                                </div>
                                                <?php if(Configure::read('shiiping_if_outsider') == 0){ ?>               
                                                    <div class="form-group height-label-1">
                                                        <label class="col-lg-12 control-label"> Do you want to ship to outside ? </label>
                                                        <div class="col-lg-12">
                                                            <?php
                                                                $optt = ['No','Yes'];    
                                                                echo $this->Form->control('is_addentent_outsider', ['id' => 'attendent_outsider', 'class' => 'form-control', 'options' => $optt, 'value'=>  $order->is_addentent_outsider, 'label' => false]); 
                                                            ?>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>

                                        <div class = "row">
                                            <div class="col-md-4 col-sm-6 col-xs-12 shipping_to">
                                                <?php   if(Configure::read('order_shipping_address') == 0){?>               
                            
                                                <div class="form-group height-label-1">
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('address_attendent', ['required'=> 'false','options' => $orderfor,'class' => 'form-control', 'empty' => 'Select Attendent', 'label' => false]); ?>
                                                    </div>
                                                </div>

                                                <div class="form-group height-label-1">
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('address_department', ['required'=> 'false','class' => 'form-control', 'options' => $departments, 'empty' => 'Select Company/Department', 'label' => false]); ?>
                                                    </div>
                                                </div>
                                                <div class="form-group height-label-1">
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('address_country', ['required'=> 'false','class' => 'form-control', 'options' => Configure::read('countriess'), 'empty' => 'Ship to Country', 'label' => false]); ?>
                                                    </div>
                                                </div>
                                                <?php } ?>                        
                                                
                                                


                                                <?php
                                                if(isset($sampleRequest->shipping_address) && trim($sampleRequest->shipping_address) != ""){
                                                    $shippingTo = $sampleRequest->shipping_address;
                                                }
                                                else{
                                                    $shippingTo = $address;
                                                }
                                                ?>
                                            
                                                <div class="form-group height-label-1">
                                                    <div class="col-lg-12">
                                                    <?php echo $this->Form->control('shipping_to', ['required' => 'false','type' => 'textarea', 'value' => $shippingTo,'class' => 'form-control', 'label' => false, 'style'=>'resize: vertical;']); ?>
                                            
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-sm-6 col-xs-12 shipping_to_outseider" style="display:none">
                                                <div class="form-group height-label-1">
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('outsider_attendent_name', ['required'=> 'false','class' => 'form-control', 'label' => false, 'placeholder' => 'Attendent Name' ]); ?>
                                                    </div>
                                                </div>
                                                <div class="form-group height-label-1">
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('outsider_attendent_phone', ['required'=> 'false','class' => 'form-control', 'label' => false, 'placeholder' => 'Attendent Phone' ]); ?>
                                                    </div>
                                                </div>
                                                <div class="form-group height-label-1">
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('address_department', ['required'=> 'false','class' => 'form-control', 'options' => $departments, 'empty' => 'Select Company/Department', 'label' => false]); ?>
                                                    </div>
                                                </div>
                                                <div class="form-group height-label-1">
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('address_country', ['required'=> 'false','class' => 'form-control', 'options' => Configure::read('countriess'), 'empty' => 'Ship to Country', 'label' => false]); ?>
                                                    </div>
                                                </div>
                                                <div class="form-group height-label-1">
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('outsider_shipping_to', ['required' => 'false','type' => 'textarea', 'value' => $order->outsider_shipping_to,'class' => 'form-control', 'label' => false, 'style'=>'resize: vertical;']); ?>                               
                                                    </div>
                                                </div>

                                            </div>
                                            <!--<div class="col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group height-label-1">

                                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDER_USERS', $langarray) ?>
                                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDER_USERS', $textlangarray) ?>
                                                </label>
                                                <div class="col-lg-12 custom_ptype">
                                                    <?php echo $this->Form->control('stakeholder_users', ['options' => $stakeholders, 'multiple' => 'multiple', 'class' => 'chosen-select', 'label' => false]); ?></div>
                                            </div>
                                            </div>-->
                                        
                                            <div class="col-md-4 col-sm-6 col-xs-12">
                                                <!--div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $langarray) ?> (Comma Separated)</label>
                                                    <div class="col-lg-12">
                                                        <?php echo $this->Form->control('stakeholders', ['type' => 'textarea','class' => 'form-control','placeholder'=>'Ex: admin@us.tel.com,admin@tel.com', 'label' => false, 'style'=>'resize: vertical;']); ?>
                                                    </div>
                                                </div-->
                                                <div class="form-group height-label-1">
                                                    <label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $langarray) ?>
                                                    </label>

                                                    <div class="col-lg-12 orderslist">
                                                        <div class="params_val-main stakes">
                                                            <input type="email" name="stakeholderss[]" placeholder=" Ex: admin@tel.com" class="stakeemail stakeholders">
                                                            <div class="paramsnewadd">
                                                                <i class="fa fa-plus extraparams" aria-hidden="true" title="Add New Stakeholder"></i>
                                                            </div>
                                                            <div class="appendtext">
                                                                <?php if(!empty($sampleRequest->stakeholders)) {
                                                                    $total_stakes = count(explode(",",$sampleRequest->stakeholders));
                                                                    $sholders = explode(",",$sampleRequest->stakeholders);
                                                                    for($start=0;$start<$total_stakes;$start++){ ?>
                                                                        <div class="appendparam orderminus">
                                                                            <input type="email" readonly name="stakeholderss[]" placeholder=" Ex: admin@tel.com" value="<?php echo $sholders[$start]; ?>">
                                                                            <i class="fa fa-times minusrow" aria-hidden="true" title="Remove Stakeholder"></i>
                                                                        </div>
                                                                    <?php }
                                                                } ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                        
                                                <div class="col-md-12 col-sm-12 col-xs-12">
                                                    <div class="form-group height-label-1">
                                                        <div class="col-lg-12">
                                                            <?php
                                                                if (!empty($sampleRequest->schematic)) {
                                                                    $filename = $site_url . 'schematic/' .$sampleRequest->schematic;
                                                                    if(file_exists(WWW_ROOT . 'schematic/' .$sampleRequest->schematic)){
                                                                        echo '<img src="'.$filename.'" width="" class="lastimg">';
                                                                    }
                                                                }
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>  
                                            </div>
                                            <!--is order new or repeat (visiable for wafer_service_engineer only) -->
                                            <?php /*if(in_array($user_main_role_id, Configure::read('new_repeat_order_access'))){ ?>
                                            
                                            <div class= "row">
                                                <div class="col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group height-label-1"><label class="col-lg-12 control-label">Is Order?</label>
                                                        <div class="new-radio-button">
                                                            <input  id="new_btn" class = "new_repeat_btn"  value='0' name = "is_new_or_repeat" type="radio" checked ><label for="new_btn" id = "new_btn_label" >New</label>
                                                        
                                                            <input id="repeat_btn" class = "new_repeat_btn" value='1'  name = "is_new_or_repeat"  type="radio"><label for="repeat_btn" id = "repeat_btn_label" >Repeat</label> 
                                                        </div>  
                                                    </div>
                                                </div>
                                            </div>
                                            <?php }*/ ?>
                                        
                                            <?php  if (in_array($user_main_role_id, Configure::read('billback_checkbox_access'))): ?>
                                                <!-- hide non bill checkbox
                                                <div class = "row">
                                                    <div class="col-md-4 col-sm-12 col-xs-12 billback_div" style="display:<?= $billback_display ?>">
                                                        <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_BILLBACK', $langarray) ?>
                                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_BILLBACK', $textlangarray) ?>
                                                        </label>
                                                            <div class="col-lg-12">
                                                                <div class="input checkbox"><label class="custom-check"><input type="checkbox"<?= $disabled ?> name="billback_check" <?= $billback_checkbox ?> value="0" class="billback_check"><span></span>Yes</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> -->
                                            <?php endif; ?>
                                    
                                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class=" panel-default">
            <div class="ibox-title panel-heading" role="tab" id="headingTwo">
                <h4 class="panel-title">
                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        Lot Section
                        <i class="fas fa-chevron-down"></i>
                    </a>
                </h4>
            </div>
            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                <div style="float:unset;" class="ibox-content">
                    <div id="add_order_ajax_lot_section" class="">
                        <div id="order-placement">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?= $this->Form->end() ?>
        
        <!-- Add more accordion items as needed -->
    </div>

    <div id="classified_csv" class="modal fade in" role="dialog">
        <div class="modal-dialog modal-lg modal-width">
            <div class="modal-content">
                <?= $this->Form->create(null, ['url' => ['controller' => '', 'action' => ''], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'type' => 'post', 'id' => 'csv_form']) ?>
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">×</button>
                    <h4 class="modal-title new">Upload Flow</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <?php 
                        if(in_array($selectedSites,$imec_id)){
                            $html = '<label class="col-lg-4 control-label upload_file_lable">Upload (.xlsx)</label>';
                            $style = 'display:none';

                        }else{
                            $html = '<label class="col-lg-4 control-label upload_file_lable">Upload (.htm,.csv)</label>';
                            $style = '';

                        }
                        echo $html;
                        ?>                        
                        <div class="col-lg-6 show_image" style="text-align: left">
                            <img id="blah" src="" alt="your image" style="display:none; padding: 5px;" width="150" height="100" />
                            <?php echo $this->Form->control('file', ['required' => true,'type' => 'file','class' => 'form-control csvupload', 'label' => false, "id" => "csvupload"]); ?>
                            <label id="image_type_error" class="error" style="display:none;"></label>
                        <div>
                    </div>
                </div>
            </div>
            <div class="form-group" id="overwrite_mark" style="<?php echo $style?>">
                <label class="col-lg-4 control-label">Overwrite Existing Lot Recipes</label>
                <div class="col-lg-6 show_image" style="text-align: left">
                    <label class="custom-check">   
                        <input type="checkbox" name="overwrited" id="overwrite" checked><span></span>
                    </label>
                    <label id="image_type_error" class="error" style="display:none;"></label>
                <div>
            </div>
        </div>
    </div>
    <?php echo $this->Form->control('regenrate', ['required' => false, 'type' => 'hidden', 'value' => 0, 'label' => false, 'id' => 'regenrate_classified']); ?>
    <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
</div>

<div class="modal-footer">
    <span id="lotforcsv"></span>
    <span id="existingrecipes"></span>
    <span id="checkedinputs"></span>
    <?php echo $this->Form->button($this->Custom->getLangSettings('ADD_ORDER_SUBMIT_CSV_BUTTON', $langarray), ['class' => 'btn btn-primary submit_csv', 'page' => "add",'id' => 'submit','onclick' => "uploadcsv(this);",'title' =>  $this->Custom->getLangSettings('ADD_ORDER_SUBMIT_CSV_BUTTON', $helptextlangarray)]); ?>
</div>
<?= $this->Form->end() ?>
</div>
</div>
</div>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
    $(document).on('keyup','textarea',function(){
        var key = window.event.keyCode;
        //var maxLen = parseInt($(this).attr('maxlength'));

        // if(isNaN(maxLen)){
        //     return false;
        // } else {
            var enterChar = $(this).val().length;

            //if(enterChar < maxLen){
                if (key === 13) {
                    $(this).val($(this).val() + "\n");
                }
            //}
            //$('#charNum').html((maxLen - enterChar)+' characters Remaning.');
            //return false;
        //}
    });

    $(document).ready(function(){
        $('.chosen-select-tags').chosen({width: "100%",search_contains:true});
        // $('#site-id').change();
        $(document).on("change",".lotTableContainer,  [type='checkbox']",function(){
            lotTableContainerCount()
            lotTableeuvtime()
            lot_and_wafer_cost()
        })
        $(document).on("change",".tool_euv_time, .tool-cost",function(){
            lotTableeuvtime()
            updateOrderCost();
        })
    })

    var previous_siteid;
    $(document).on('focus','#site-id',function(){
        previous_siteid = this.value;
    })

    $(document).on('change','#site-id',function(){
        var lotCount = $('.tableActionBar').length;        
        var selected = $(this).val();
        var japan_id = $('#japan_id').val();
        var imec_id = $('#imec_id').val();
        var project_code_required = $('#project_code_required').val();
        // console.log(project_code_required);
        //console.log(japan_id);
        var res = japan_id.split(",");
        var res_imec = imec_id.split(",");
        //console.log(res);
        $('#siteactualval').val(selected);
        var mod = '<?php echo  $module ?>';
        if(mod == 'sampleWafer'){
            modd =  'sampleWafer';
        }else{
            modd =  '';
        }
        $.ajax({
            method: "POST",
            url: base_url + "/admin/orders/GetTags/"+ selected+"/0/"+modd,     
            dataType:'json',    
            success: function(data) {
                $('.chosen-select-tags').html('').trigger("chosen:updated");
                $('.chosen-select-tags').html(data.html).trigger("chosen:updated");
                $('.duplicate_order_id').html('').trigger("chosen:updated");
                $('.duplicate_order_id').html(data.htmll).trigger("chosen:updated");
                $('.chosen-select-tags').val(data.get_ots).trigger("chosen:updated");
            }
        });

        $.ajax({
            method: "POST",
            url: base_url + "/admin/orders/getDepartments/"+ selected,     
            success: function(data) {
                $('#address-department').html('');
                $('#address-department').html(data).trigger("chosen:updated");
            }
        });

        $(".processingsites").each(function() {
            if($(this).hasClass('site'+selected+'class')){
                $(this).css('display','block')                
            }else{
                $(this).css('display','none')                
            }
        });

        $.each(res_imec, function( index, value ) {
            //upload_file_lable
            if(value == selected){
                if(previous_siteid !== '3'){
                    swal({
                        text: "All recipes will removed from lot's.  Are you Sure ??",
                        icon: 'info',
                        type: 'warning',
                        buttons: true,
                    })
                    .then(function(willChange){
                        if(willChange){
                            var page = $('#pagetype').val();
                            var layout = $('#calc_layout').val();
                            $.ajax({
                                type: "post",
                                url:  base_url + "/admin/orders/addLotHtmlUndo",
                                data: 'page='+page + '&layout=' + layout  +'&' + 'selectedSites=' + selected,
                                success: function (data) {
                                    $('.api-loading').hide();
                                    $('#orderGraphicsContainerDiv').html('');
                                    $('#orderGraphicsContainerDiv').html(data);
                                    $('.th_imec').show()
                                    $('.th_not_imec').hide()
                                }
                            })                        
                        }else{
                            $('#site-id').val(previous_siteid).change();
                            return false;
                        }
                    });
                }

                $('#slotEnableDisable_1').prop('disabled', true);
                $('#slotEnableDisable_25').prop('disabled', true);
                $('.th_imec').show()
                $('.th_not_imec').hide()               

                $('.upload_file_lable').text('Upload (.xlsx)');
                $('#overwrite_mark').hide(); 
                for ($i = 1; $i <= lotCount; $i++) {
                    var ddd = $(document).find('.slotEnableDisable:input[name="enabledslots1['+$i+']"]').attr("checked", false);
                    ddd.closest('.lotTableContainer').find('input[name^="slot1["]').each(function () {            
                        $(this).attr('checked', false).attr("disabled", true);
                    });
                    $(document).find('.slotEnableDisable:input[name="enabledslots1['+$i+']"]').attr("disabled", true);
                    var ddd = $(document).find('.slotEnableDisable:input[name="enabledslots25['+$i+']"]').attr("checked", false);
                    ddd.closest('.lotTableContainer').find('input[name^="slot25["]').each(function () {            
                        $(this).attr('checked', false).attr("disabled", true);
                    });
                    $(document).find('.slotEnableDisable:input[name="enabledslots25['+$i+']"]').attr("disabled", true);
                }
                $('.th_imec').show()
                $('.th_not_imec').hide()                
                //$('.save_progress_order').attr('disabled','disabled');
                return false;
            }else{
                if(previous_siteid == '3'){
                    swal({
                        text: "All recipes will removed from lot's.  Are you Sure ??",
                        icon: 'info',
                        type: 'warning',
                        buttons: true,
                    })
                    .then(function(willChange){
                        if(willChange){
                            var layout = $('#calc_layout').val();
                                var page = $('#pagetype').val();
                            $.ajax({
                                type: "post",
                                url:  base_url + "/admin/orders/addLotHtmlUndo",
                                data: 'page='+page +'&layout=' + layout  +'&' + 'selectedSites=' + selected,
                                success: function (data) {
                                    $('#orderGraphicsContainerDiv').html('');
                                    $('#orderGraphicsContainerDiv').html(data);
                                    $('.api-loading').hide();
                                    $('.th_imec').hide()
                                    $('.th_not_imec').show()
                                }
                            })
                        }else{
                            $('#site-id').val(previous_siteid).change();
                            return false;
                        }
                    });
                }  
                $('.th_imec').hide()
                $('.th_not_imec').show()
                for ($i = 1; $i <= lotCount; $i++) {
                    var ddd = $(document).find('.slotEnableDisable:input[name="enabledslots1['+$i+']"]');
                    ddd.closest('.lotTableContainer').find('input[name^="slot1["]').each(function () {            
                        $(this).attr("disabled", false);
                    });
                    $(document).find('.slotEnableDisable:input[name="enabledslots1['+$i+']"]').attr("disabled", false);
                    var ddd = $(document).find('.slotEnableDisable:input[name="enabledslots25['+$i+']"]');
                    ddd.closest('.lotTableContainer').find('input[name^="slot25["]').each(function () {            
                        $(this).attr("disabled", false);
                    });
                    $(document).find('.slotEnableDisable:input[name="enabledslots25['+$i+']"]').attr("disabled", false);
                }         
                $('.upload_file_lable').text('Upload (.htm,.csv)'); 
                $('#overwrite_mark').show();
                $('.save_progress_order').removeAttr('disabled');
            }
        });

        $.each(res, function( index, value ) {
            //alert( index + ": " + value );
            //console.log(value +'-------'+ selected);
            // if(project_code_required == 0){
            //     $('.project_number_id').show();
            //     $('#project-number').attr('required', 'required');
            // }else{
            //     $('.project_number_id').hide();
            //     $('#project-number').removeAttr('required');
            // }
            if(value == selected){
                //$('.wafer_provided_by_visibility').hide();
                //$(".wafer_type_visibility").hide(); // chahat code added
                $(".shipping_from").hide();
                $(".itdnumber").show();
                $(".dept_code").show(); 
                //$('#dept-code').attr('required', 'required');
                //$('.project_number_id').hide();                
                //$('.project_number_id').hide();
                //$('#project-number').removeAttr('required');                
                return false;
            }else{                
                $(".itdnumber").hide();
                $("#itd-number").val("");
                var waferprovidedby = $('#wafer-provided-by').val();
                if(waferprovidedby != 0){
                    $(".wafer_type_visibility").show();
                }
                $('.wafer_provided_by_visibility').show();
                if(waferprovidedby == 0){
                    $(".shipping_from").show();
                }
                if( project_code_required == 1)
                {
                    $(".dept_code").hide(); 
                    $('#dept-code').removeAttr('required');
                }
            }
        });
    });
  
    $(document).ready(function() {
       $(window).keydown(function(event){
            if(event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
    });

    $().ready(function () {
        jQuery.validator.addMethod("nameRegex", function(value, element) {            
            if($("#wafer-provided-by").val() != "0"){                
                return value;  
            }
            return true; 
        }, "Please select wafer type.");

        jQuery.validator.addMethod("nameRegex1", function(value, element) {    
            var checked = $('#proxy_req_check').is(':checked');        
            if(checked){                
                return value;  
            }
            return true; 
        }, "Please select proxy requestor.");
        
        jQuery.validator.addMethod("nameRegex2", function(value, element) {    
            var checked = $('#duplicate_order').is(':checked');        
            if(checked){                
                return value;  
            }
            return true; 
        }, "Please select Request Id.");
        
        jQuery.validator.addMethod("alphanumeric", function(value, element) {
            //   /^[\w.]+$/i
            return this.optional(element) || /^[a-z0-9 ]*$/i.test(value);
        }, "Please insert only Letters and numbers.");
        jQuery.validator.addMethod("regexMatch", function(value, element) {
            //   /^[\w.]+$/i
            var selected = $(".project_number_type").val();
            // console.log(selected);
            if(selected == 0){ 
                return true;
            }
            else {
                return this.optional(element) || /^[a-zA-Z]-\d\d\d\d\d\d-\d\d-[a-zA-Z]\d\d$/.test(value);
            }            
        }, "Please insert format X-000001-11-X01.");
        $.validator.setDefaults({ ignore: '.ignore' });
        $("#create-order-form").validate({
            rules: {
                program: {
                    required: true,
                    normalizer: function(value){
                        return $.trim(value);
                    }
                },
                wafer_type: {
                    nameRegex:function (element) {
                        var selected = $("#site-id").val();
                        var japan_id = $('#japan_id').val();
                        var res = japan_id.split(",");
                        // if(jQuery.inArray(selected, res) !== -1){
                        //     //console.log(selected+'----');
                        //     return false;
                        // }
                        return true;
                        // $.each(res, function( index, value ){
                        //     console.log(value +'-------'+ selected);
                        //     if(value == selected){
                        //         return (selected != value);
                        //     }else{
                                
                        //     }
                        // });                       
                        //return ($("#site-id").val() != "2");
                    }
                },
                proxy_requestor: {
                    nameRegex1:function (element) {
                       return true;
                    }
                },
                duplicate_order_id: {
                    nameRegex2:function (element) {
                       return true;
                    }
                },
                project_number:{
                    normalizer: function(value){
                        return $.trim(value);
                    },
                    regexMatch: function (element) {
                        var selected = $(".project_number_type").val();
                        // console.log(selected);
                        if(selected == 0){
                          return true;
                        }
                        else{
                            return true;
                        }                       
                    }
                },
                dept_code:{
                    normalizer: function(value){
                        return $.trim(value);
                    },
                    // alphanumeric: true
                },
                // wafer_type: {
                //     //required: true,
                //     nameRegex: true,                    
                // },
                //shipping_to: "required",
                shipping_to: {
                    required: true,                    
                    normalizer: function(value) {  
                        return $.trim(value);
                    }
                },
                // file: {
                //     nameRegex:function (element) {
                //         var processflow_img = $(".processflow_img").val();
                //         if(processflow_img){
                //             return false;
                //         }
                //         return true;
                //     }
                // },
                file: "required",
            },
            messages: {
                program: "Please insert order title.",
                project_number: {
                    required: "Please insert project number.",
                    alphanumeric: "Please insert only Letters and numbers."
                },
                dept_code: {
                    required: "Please insert department code.",
                    // alphanumeric: "Please insert only Letters and numbers."
                },
                proxy_requestor: "Please insert proxy requestor.",
                duplicate_order_id: "Please insert Request Id.",
                bu_id: {
                    required: "Please select business unit.",
                },
                wafer_type: "Please select wafer type.",
                shipping_to: "Please insert shipping address.",
                // file: {
                //     nameRegex: "Please upload structure image.",
                // }
                file: "Please upload structure image.",                              
            },
            errorPlacement: function(error, element) {
                // Add the `help-block` class to the error element
                //error.addClass("help-block");
                 if (element.attr("name") === "proxy_requestor") {
                    error.insertAfter(('#proxy_requestor_chosen'))
                } else {
                    if (element.attr("name") === "duplicate_order_id") {
                    error.insertAfter(('#req_id_chosen'))
                    }
                    else {
                        error.insertAfter(element);
                    }                    
                }
            },
        });
    });
   
    let isCodeTriggered = false;
    $('#existing_flow').on('change',function(){
        var order_id = $(this).val();
        var siteid = $('#site-id').val();
        var imec_id = $('#imec_id').val();
        var res_imec = imec_id.split(",");
        if (order_id !== "") {
            if (!$('#collapseTwo').hasClass('in')) {
                // Trigger a click on the accordion trigger element to open the accordion                
                isCodeTriggered = true;
                $('[data-toggle="collapse"][href="#collapseTwo"]').trigger('click');            
            }
        }  
        if(order_id){
            swal({
                text: "Are you sure to change the existing flow of order?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/existingFlowAddOrder/" + order_id+"/<?=$order->id;?>",
                        //   url: base_url + "/admin/orders/existingflow/" + order_id+"/",
                        data: '',
                        dataType: 'html',
                        success: function (data){
                            if(data){
                                $('#orderGraphicsContainerDiv').html('');
                                $('#orderGraphicsContainerDiv').html(data);
                                $('.orderWaferCost').hide();
                                $.each(res_imec, function( index, value ) {
                                    if(value !== siteid){
                                        $('.th_imec').hide()
                                        $('.th_not_imec').show()
                                    }
                                })
                                updateOrderCost();
                                sortableTable();
                                swal({
                                    text: "Order Flow Assigned Successfully!",
                                    icon: "success",
                                });
                                //alert('Order Flow Assigned Successfully!');
                            }else{
                                swal({
                                    text: "Unable To Process Your Request!",
                                    icon: "warning",
                                });
                                //alert('Unable To Process Your Request!');
                            } 
                        }
                    });
                } 
            });
        }            
    }); 

    $(document).on('click','.uploadcsv',function(){
        var lotnumber = $(this).parent().parent().find('.lotNumber').html();
        var unchecked = [];
        for ($i = 1; $i <= 25; $i++){
            var prop = $(this).parent().parent().parent().find('#slotEnableDisable_'+$i).prop('checked');
            if(prop == false){
                unchecked.push($i);
            }
        }
        var recipelength = $(this).parent().parent().parent().find('input[name="recipe'+lotnumber+'[]"]').length;
        $("#classified_csv").modal('show');
        $('#lotforcsv').html(lotnumber);
        $('#existingrecipes').html(recipelength+1);
        $('#checkedinputs').text(unchecked);

    });
    
    var removeButtonHTML = '&nbsp;<button type="button" class="btn btn-info btn-xs removeLotbtn" ><?= $this->Custom->getLangSettings('ORDER_REMOVE_LOT_TEXT',$langarray) ?></button></div></div>';

    $(document).ready(function () {
        $("#wafer-provided-by").on("change", function () {
            if ($(this).val() == 0){
                $(".wafer_type_visibility").hide();
                //$(".coatcheck").show();
                // $("#order-field-shipping-to").text('');
                $(".shipping_from").show();
                $(".shipping_to").show();
            } else {
                //$(".coatcheck").hide();
                $(".wafer_type_visibility").show();
                $(".shipping_from").hide();
                //$("#order-field-shipping-to").text(address);
                $(".shipping_to").show();
            }
        });
    });

    $(document).on("click",".select_image",function(){
       $(".get_image").trigger("click");    
    });

    $(document).on("change",".get_image",function(){
        var image = $("#get_image")[0].files[0];
        if (image != null && typeof image != 'undefined') {
            var size = parseFloat(image.size / 1024).toFixed(2);
            var image_name = image.name;
            var image_type = image.type.split("/");        
            if (image_type[1] !== "jpg" && image_type[1] !== "jpeg" && image_type[1] !== "png") {
                //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG");
                swal({
                    text: "Invalid Format. Allowed Format: JPG, JPEG, PNG",
                    icon: "warning",
                });
                return false;
            }
            else if(size > 970 ){
                //alert("Invalid Image Size. Image size must be less than 1 MB");
                swal({
                    text: "Invalid Image Size. Image size must be less than 1 MB",
                    icon: "warning",
                });
                return false;
            }
            else {
                $(document).find(".image_name").html(image_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
                $(document).find(".select_image").html("Change");                
            }
            readURL(this);
        }
    });
    
    $(document).on("change",".project_number_type",function(){
        var pn_val = $(this).val();
        if(pn_val == 1) {
            $('.pn_label').hide();
            $('.wbs_label').show();
        }
        else {
            $('.pn_label').show();
            $('.wbs_label').hide();
        }
    });    
    
    function uploadcsv(e){
        var selectedsite = $("#site-id").val();
        var imec_id = $('#imec_id').val();
        var res_imec = imec_id.split(",");
        var overwrite = $('#overwrite').is(':checked'); 
        var page = $(e).attr('page');
        var lotnumber = $(e).parent().find('#lotforcsv').html();
        var checkedinputs = $(e).parent().find('#checkedinputs').html();
        if(!checkedinputs){
            checkedinputs = "empty";
        }
        var existingrecipes = $(e).parent().find('#existingrecipes').html();
        if(overwrite == true){
            existingrecipes = '';
        }
        event.preventDefault();
        var csv = $("#csvupload")[0].files[0];        
        if (csv != null && typeof csv != 'undefined') {
            var size = parseFloat(csv.size / 1024).toFixed(2);
            var csv_name = csv.name;
            var csv_type = csv.type.split("/");
            // console.log(csv_type[1]);
            var doc_type = csv_type[1];
            var typeoffile = 0;
            $.each(res_imec, function( index, value ) {  
                //upload_file_lable
                if(value == selectedsite){
                    typeoffile = 1;
                    return false;
                }else{   
                    typeoffile = 0;
                    return false;
                }
            });
            //alert(typeoffile);
            if(typeoffile == 0){
                // if (csv_type[1] !== "csv" && csv_type[1] !== "vnd.ms-excel" && csv_type[1] !== "html") {
                if (csv_type[1] !== "csv" && csv_type[1] !== "html") {
                    swal({
                        text: "Invalid Format. Allowed Format: CSV/HTM",
                        icon: "warning",
                    });
                    return false;
                }
                else if(size > 10000 ){
                    swal({
                        text: "Invalid File Size.Size must be less than 10 MB",
                        icon: "warning",
                    });
                    return false;
                }
                else {
                    //doc_type = 'xlsx';
                    var formData = new FormData($("#csv_form")[0]);
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/orders/upload-recipe-csv/"+lotnumber+"/"+page+"/"+checkedinputs+"/"+doc_type+"/"+existingrecipes,
                        data: formData,
                        dataType:'json',
                        contentType: false,
                        cache: false,
                        processData: false,
                        success: function (data) {
                            //console.log(data);
                            if (data['status'] == "error"){
                                swal({
                                    text: "Unable to find Recipe, Check line " + data['line'] +".",
                                    icon: "warning",
                                });
                                return false;
                            } else {
                                if($.isEmptyObject(data['recipes'])){
                                    swal({
                                        text: "No recipe to upload or Somethin wrong with your file.",
                                        icon: "warning",
                                    });
                                }else{
                                    if(overwrite){
                                        var recipe = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').html(' ');
                                        //console.log(recipe);   
                                    }
                                    $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').append(data['recipes']);
                                    $("#classified_csv").modal('hide');
                                    var elem  = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody');
                                    updateOrderCost();
                                    createTables(elem);
                                }
                            }
                        }
                    });
                    //$(document).find(".image_name").html(csv_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
                    $(document).find(".select_csv").html("Change");

                }
            } else {
                if (csv_type[1] !== "vnd.ms-excel" && csv_type[1] !== "application/vnd.ms-excel" && csv_type[1] !== "vnd.openxmlformats-officedocument.spreadsheetml.sheet" && csv_type[1] !== "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet") {                
                    swal({
                        text: "Invalid Format. Allowed Format: XLSX",
                        icon: "warning",
                    });
                    return false;
                }
                else if(size > 10000 ){
                    swal({
                        text: "Invalid File Size.Size must be less than 10 MB",
                        icon: "warning",
                    });
                    return false;
                }
                else {
                    var formData = new FormData($("#csv_form")[0]);
                    doc_type = 'xlsx';
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/orders/upload-recipe-csv/"+lotnumber+"/"+page+"/"+checkedinputs+"/"+doc_type+"/"+existingrecipes,
                        data: formData,
                        dataType:'json',
                        contentType: false,
                        cache: false,
                        processData: false,
                        success: function (data) {
                            //console.log(data);
                            if (data['status'] == "error"){
                                if(typeof data['msg'] != 'undefined') {
                                    swal({
                                        text: data['msg'],
                                        icon: "warning",
                                    });
                                }
                                else {
                                    swal({
                                        text: "Unable to find Recipe, Check line " + data['line'] +".",
                                        icon: "warning",
                                    });
                                }
                                return false;
                            } else {
                                if($.isEmptyObject(data['recipes'])){
                                    swal({
                                        text: "No recipe to upload or Somethin wrong with your file.",
                                        icon: "warning",
                                    });
                                }else{
                                    if(overwrite){
                                        var recipe = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').html(' ');
                                        //console.log(recipe);   
                                    }
                                    $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody').append(data['recipes']);
                                    $("#classified_csv").modal('hide');
                                    var elem  = $(".lotNumber:contains(" + lotnumber + ")").parents('.lotTableContainer').find('tbody');
                                    updateOrderCost();
                                    createTables(elem);
                                    lot_and_wafer_cost(); 
                                    // lotTableeuvtime();
                                    // lotTableContainerCount();
                                }
                            }

                            var imec_wafer_checkbox = '<?php  echo Configure::read('IMEC_WAFER_CHECKBOX'); ?>';
                            if(imec_wafer_checkbox == 0){                                
                                $('.slotEnableDisable').prop('checked', false); // Unchecks it
                                $(".slotCheckbox").each(function() { 
                                    var attrr = $(this).attr('data-number');
                                    var checkkk = 0;    
                                    for (let i = 1; i < 25; i++) {
                                        if(attrr == i){
                                            if($(this).prop("checked") == true){
                                                var checkkk = 1;
                                            }
                                        }
                                    }                                     
                                    if(checkkk == 1){
                                        $('#slotEnableDisable_'+attrr).prop('checked', true); // Unchecks it
                                    }
                                });
                            }
                        }
                    });
                    //$(document).find(".image_name").html(csv_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
                    $(document).find(".select_csv").html("Change");
                }
            }            
            readURL(this);
        }else{
            swal({
                text: "Please select file.",
                icon: "warning",
            });
            return false;
        }
    }
    
    $(document).on("focusout",".note-input-box:input",function(e){
        $main = $(this);
        $('.boxtext').show(500);
        $(this).siblings('.emptyrecipe').show('');
        $(this).prop("type", "hidden");
        $(this).siblings('.recipe-help-tip').show(500);
        $(this).closest('tr').find('.boxtext').attr('active','');
        $(this).closest('td').find('.showDependentClass').show();
        $(this).closest('td').find('.SuggestNote').show();
        setTimeout(function(){
           $main.closest('tr').find('.boxtext').prop('disabled', false);
        },500)
        //$(this).closest('tr').find('.tool_hex_id').html('');        
    });    
    
    $(document).on('change','.note-input-box:input',function(){        
        $data = $(this).val();       
        $(this).closest('tr').find('.recipe-input-box').val('');
        $(this).closest('td').find('.showDependentClass').text('');
        $(this).closest('td').find('.showDependentClass').show();
        $(this).prop("type", "hidden");
        $(this).siblings('.emptyrecipe').remove('');
        $(this).siblings('.recipe-help-tip').remove('');
        $text = $(this).closest('tr').find('.SuggestNote').text();
        $(this).closest('tr').find('.SuggestNote').show();
        $(this).closest('tr').find('.SuggestNote').text($data);
        //$(this).closest('tr').find('td:eq(1)').html($data);
        $(this).closest('tr').find('.tool-cost').val(00);
        $(this).closest('tr').find('.tool_hex_id').html('');
        createTables($(this));        
    })

    $(document).on("click",".boxtext",function(event){   
        $main = $(this);
        $(this).hide(500);
        //$(this).prop('disabled', true);
        $data = $(this).closest('td').next('td').find('.note-input-box').val();       
        $(this).closest('td').next('td').find('.recipe-help-tip').hide(500);
        if($data == 0){
            $data = '';
        }
        //$main.closest('tr').find('.emptyrecipe').attr('active','active');
        $main.closest('tr').find('.emptyrecipe').hide();
        var active = $(this).attr('active');
        $(".common_parameter_process").val("");
        $recipe = $(this).find(".recipe-input-box:input").val();
        $lot =  $(this).closest('.lotTableContainer').find('.lotNumber').text();
        $row = $(this).parents('tr').index() + 1;

        $("#userNote").val('');
        //console.log($(this).parents('tr').index());
        if(active){
            $(this).attr('active','');
            //$(this).closest('.addRecipes').find('.desc').remove();
            $(this).closest('td').next('td').find('.note-input-box').prop("type", "hidden");
            //$(this).closest('.addRecipes').find('.recipe-input-box').val('');
            //$(this).closest('.addRecipes').find('.note-input-box').val('');
            //$(this).closest('.addRecipes').find('.showDependentClass').val('');           
        }else{  
            //console.log('hey');
            //$(this).closest('.addRecipes').find('.recipe-input-box').val('');
            //$(this).closest('.addRecipes').find('.note-input-box').val('');
            setTimeout(function(){ 
                $main.closest('td').next('td').find('.showDependentClass').hide();
                $main.attr('active','active');
                $("#password").prop("type", "text");
                $main.closest('td').next('td').find('.note-input-box').prop("type", "text");
                $main.closest('td').next('td').find('.note-input-box').val($data);
                $main.closest('td').next('td').find('.SuggestNote').hide();
                $main.closest('td').next('td').find('.note-input-box').focus();
            },500);
            //$(this).closest('td').append('<input type="text" class="form-control desc" name="wafer" size="1"/>');
        }       
    });

    $(document).on("click",".remove_image",function(){
        $(document).find(".image_name").html('');
        $(document).find(".select_image").html("Select file");
        $(document).find("input[type=file]").val('');
    });
    
    $(document).on('change','#user_session_id',function(){
        return false;
        if ($(this).val() != ""){
            var dInput = $(this).val();
            var selected = $("#site-id").val();
            var japan_id = $('#japan_id').val();
            var res = japan_id.split(",");                       
            $.ajax({
                type: "post",
                url: base_url + "/admin/orders/ajaxGetUserOrg",
                data: 'id=' + dInput,
                dataType: 'json',
                success: function (data) {
                    if (data.response.approver_manager){
                        $('#approver-manager').val(data.response.approver_manager);
                    } else {
                        $('#approver-manager').val(""); 
                    }
                    if (data.response.project_code == "0"){ // project code required
                        // alert(data);
                        $('.project_number_id').show();
                        $('#project_code_required').val(data.response.project_code);
                        $('#project-number').attr('required', 'required');
                        $(".dept_code").show(); 
                        $(".billback_div").show(); 
                        $('.billback_check').attr('checked', 'true');
                        //$('#dept-code').attr('required', 'required');
                    }
                    if (data.response.project_code == "1"){ // project code not required
                        // $('.billback_check').removeAttr('checked');
                        $(".billback_div").hide(); 
                        $('.project_number_id').hide();
                        $('#project_code_required').val(data.response.project_code);
                        $('#project-number').removeAttr('required');
                        if(jQuery.inArray(selected, res) == -1){
                            $(".dept_code").hide();
                            $('#dept-code').removeAttr('required');
                        }
                    }
                }
            }); 
        }
    })

    // Calculate Extra LT for TR3400 Tools
    // function lot_and_wafer_cost() {

    //     $('.lotTableContainer').find('tr').each(function () {
    //         var imec_count = 0;
    //         var process_duration_wafer = $(this).find('.process_duration_wafer').val()
    //         $(this).find('.slotCheckbox').each(function () {
    //             if ($(this).is(':checked')) {
    //                 imec_count++
    //             }
    //         })
    //         var lotturn_value = imec_count * process_duration_wafer
    //         $(this).find('.tool_euv_time').val(lotturn_value.toFixed(3))

    //     })
    // }

    $(document).ready(function() {     
        // Define a flag to keep track of whether the AJAX request has been made
        var ajaxRequestMade = false;
        // Attach click event listener to accordion element
        $('#collapseTwo').on('shown.bs.collapse', function() {
            // Check if the AJAX request has already been made
            if (!ajaxRequestMade) {
                if (isCodeTriggered) {
                    $('.api-loading').hide();
                } else {
                    $('.api-loading').show();
                }                            

                // Get the ID of the clicked accordion element
                var accordionId = "add_order_lot_section";

                // Get the current URL
                var currentURL = window.location.href;

                // Split the URL by '/' to get individual parts
                var urlParts = currentURL.split('/');

                // Find the index of 'addnew' in the URL
                var addNewIndex = urlParts.indexOf('add');

                // If 'addnew' is found in the URL and there is an item after it
                if (addNewIndex !== -1 && addNewIndex < urlParts.length - 1) {
                    // Get the id which is the next part in the URL
                    var id = urlParts[addNewIndex + 1];
                    // console.log('id:', id);
                } else {
                    id = '';
                    // console.log('id not found in URL');
                }
                if (currentURL.includes("processflow")) {
                    // console.log("The URL contains 'processflow'");
                    var module = "processflow";
                    var modules = "processflow";
                } else if (currentURL.includes("sampleWafer")) {
                    // console.log("The URL contains 'sampleWafer'");
                    var module = "sampleWafer";  
                    var modules = "sampleWafer";  
                } else if (currentURL.includes("cost_calculator")) {
                    // console.log("The URL contains 'cost_calculator'");
                    var module = "cost_calculator";    
                    var modules = "cost_calculator";    
                } else {  
                    // console.log("The URL does not contain 'processflow'");
                    var modules = '';
                }
                // alert('hey');
                // Make an AJAX request
                $.ajax({
                    url: base_url + 'admin/orders/add/'+id+'/'+modules, // Replace with your CakePHP controller URL
                    type: 'POST',
                    data: {
                    accordionId: accordionId,
                    },
                    success: function(response) {
                    // Handle the AJAX response
                    // console.log(response);
                    // Do something with the response data

                    // Assuming you have a container element in your view with the ID "responseContainer"
                    $('.api-loading').hide();  
                    $('#add_order_ajax_lot_section').html(response);

                    if(modules == "sampleWafer" || modules == "cost_calculator"){

                    updateOrderCost();

                    }

                    var siteid = $('#site-id').val(); 
                    if(siteid === '3'){
                        var layout = $('#calc_layout').val();
                        var page = $('#pagetype').val();
                        $.ajax({
                            type: "post",
                            url:  base_url + "/admin/orders/addLotHtmlUndo",
                            data: 'page='+page +'&layout=' + layout  +'&' + 'selectedSites=' + siteid,
                            success: function (data) {
                                $('#orderGraphicsContainerDiv').html('');
                                $('#orderGraphicsContainerDiv').html(data);
                                $('.api-loading').hide();
                                $('.th_not_imec').hide()
                                $('.th_imec').show()
                            }
                        });
                    }

                    sortableTable();
                    // Set the flag to true to indicate that the AJAX request has been made
                    ajaxRequestMade = true;
                    },
                    error: function(xhr, status, error) {
                    // Handle the AJAX error
                    console.error(error);
                    }
                });
            }

            isCodeTriggered = false;
        });
    });

    $(document).ready(function() {
        $('#site-id').on('change', function() {
            var selectedSiteId = $(this).val();
            $.ajax({
                type: 'POST',
                url: base_url + 'admin/orders/changeFlowPreviousOrder',
                data: { site_id: selectedSiteId },
                success: function(data) {
                    $('.custom_ptype').html(data);
                    $('#existing_flow').chosen();
                    let isCodeTriggered = false;
                    $('#existing_flow').on('change',function(){
                        var order_id = $(this).val();
                        var siteid = $('#site-id').val();
                        var imec_id = $('#imec_id').val();
                        var res_imec = imec_id.split(",");
                        if (order_id !== "") {
                            if (!$('#collapseTwo').hasClass('in')) {
                                // Trigger a click on the accordion trigger element to open the accordion                            
                                isCodeTriggered = true;
                                $('[data-toggle="collapse"][href="#collapseTwo"]').trigger('click');                        
                            }
                        }
                        if(order_id){
                            swal({
                                text: "Are you sure to change the existing flow of order?",
                                icon: "info",
                                buttons: true,
                            })
                            .then(function(willChange){
                                if (willChange) {
                                    $.ajax({
                                        method: "POST",
                                        url: base_url + "/admin/orders/existingFlowAddOrder/" + order_id+"/<?=$order->id;?>",
                                    //   url: base_url + "/admin/orders/existingflow/" + order_id+"/",
                                        data: '',
                                        dataType: 'html',
                                        success: function (data){  
                                            if(data){
                                                $('#orderGraphicsContainerDiv').html('');
                                                $('#orderGraphicsContainerDiv').html(data);
                                                $('.orderWaferCost').hide();
                                                $.each(res_imec, function( index, value ) {
                                                    if(value !== siteid){
                                                        $('.th_imec').hide()
                                                        $('.th_not_imec').show()
                                                    }
                                                })
                                                updateOrderCost();
                                                sortableTable();
                                                swal({
                                                    text: "Order Flow Assigned Successfully!",
                                                    icon: "success",
                                                });
                                                //alert('Order Flow Assigned Successfully!');
                                            }else{
                                                swal({
                                                    text: "Unable To Process Your Request!",
                                                    icon: "warning",
                                                });
                                                //alert('Unable To Process Your Request!');
                                            } 

                                            // function lot_and_wafer_cost() {
                                            //     $('.lotTableContainer').find('tr').each(function () {
                                            //         var imec_count = 0;
                                            //         var process_duration_wafer = $(this).find('.process_duration_wafer').val()
                                            //         $(this).find('.slotCheckbox').each(function () {
                                            //             if ($(this).is(':checked')) {
                                            //                 imec_count++
                                            //             }
                                            //         })
                                            //         var lotturn_value = imec_count * process_duration_wafer
                                            //         $(this).find('.tool_euv_time').val(lotturn_value.toFixed(3))

                                            //     })
                                            // }
                                        }
                                    });
                                } 
                            });
                        }            
                    });
                }
            });
        });
    });

    $(document).on("change","#attendent_outsider",function(e){
        e.preventDefault();
        var atten = $(this).val();
        if(atten == '1'){
            $('.shipping_to_outseider').show();
            $('.shipping_to').hide();
        }else{
            $('.shipping_to_outseider').hide();
            $('.shipping_to').show();
        }
    });

    var imec_settingss = '<?php echo $imec_setting; ?>';
    
    if(imec_settingss == 0){
        function lotTableContainerCount(){
            setTimeout(function(){
                var count = 0;
                var counts = 0;
                var maxx = 0;    
                var yesComposeLot = 0
                var wafer_counter_value = $('#wafer_count_value').val();
                var lot_turn_value = $('#lot_turn_tem').val();
                var euv_time_open_nr_from = '<?php echo $euv_time_open_nr_from ?>';
                // console.log(euv_time_open_nr_from);
                var euv_time_open_nr_to = '<?php echo $euv_time_open_nr_to ?>';
                $('.lotTableContainer').find('tr').each(function() {
                    var count = 0;
                    var tool_name = $(this).find('.tool_name').text();
                    var process_duration_wafer = $(this).find('.process_duration_wafer').val();
                    var openNr = $(this).find('.imec_tem_val').attr("openNr");  
                    if(openNr >= euv_time_open_nr_from && openNr <= euv_time_open_nr_to){
                        var tool_cost = $(this).find('.tool-cost').val();
                        if(tool_cost == 0){
                            $(this).find('.tool-cost').val('1');
                        }
                        yesComposeLot = 1
                        $(this).find('.slotCheckbox').each(function() {
                            if ($(this).is(':checked')) {
                                count++ 
                            }
                        })
                        if(count > maxx){
                            maxx = count; 
                        }
                    }
                })
                count = maxx;
                if(count == 0){
                    $('.lotTableContainer').find('tr').each(function() {
                        var text= $(this).find('.showDependentClass').text();
                        if(text === 'ComposeLot'){
                            yesComposeLot = 1
                            //var tr_parent  = $(this).parents('tr')
                            $(this).find('.slotCheckbox').each(function() {
                                if($(this).is(":checked")){
                                    count++
                                }
                            })                            
                            var wafer_counter_value_count = parseInt(count) * parseInt(wafer_counter_value)                            
                            var wafer_coute = wafer_counter_value_count / lot_turn_value
                            $(this).find('.tool-cost').val(wafer_coute.toFixed(3));                            
                            $(this).find('.tool-cost-total').text(wafer_counter_value_count);
                        }
                    })
                }        
                // console.log('count ' , count)
                // console.log('wafer_counter_value ' , wafer_counter_value)
                // console.log(count+'count');
                // console.log(wafer_counter_value+'wafer_counter_value');
                var wafer_counter_value_count = parseInt(count) * parseInt(wafer_counter_value)
                // console.log(wafer_counter_value_count+'wafer_counter_value_count');
                $('.wafer_counter_value').text(wafer_counter_value_count.toFixed(2))
                var wafer_coute = wafer_counter_value_count / lot_turn_value
                // console.log(wafer_coute+'wafer_coute');
                $('.wafer_counter').text(wafer_coute.toFixed(3))
                
                if(yesComposeLot == 0){
                    var tr_parent  = $('.enable_disable').parents('tr')
                    tr_parent.find('.slotEnableDisable').each(function() {
                        if($(this).is(":checked")){
                            counts++
                        }
                    })
                    var dwafer_counter_value_count = parseInt(counts) * parseInt(wafer_counter_value)
                    $('.wafer_counter_value').text(dwafer_counter_value_count.toFixed(2))
                }
            }, 1000);
        }
    
        function lot_and_wafer_cost(){
            $('.lotTableContainer').find('tr').each(function() {
                var imec_count = 0;
                var process_duration_wafer = $(this).find('.process_duration_wafer').val()
                $(this).find('.slotCheckbox').each(function() {
                    if ($(this).is(':checked')) {
                        imec_count++ 
                    }
                })
                var lotturn_value =  imec_count * process_duration_wafer
                if(isNaN(lotturn_value)){
                }else{
                    $(this).find('.tool_euv_time').val(lotturn_value.toFixed(3))
                }
            })
        }

        function lotTableeuvtime(){
            var euv_wafer_chekbox_static = '<?php echo $euv_wafer_chekbox ?>';
            var process_duration_static = '<?php echo $process_duration_wafer ?>';

            var euv_time_open_nr_from = '<?php echo $euv_time_open_nr_from ?>';
            var euv_time_open_nr_to = '<?php echo $euv_time_open_nr_to ?>';
            var tem_operation_range_from = '<?php echo $tem_operation_range_from ?>';
            var tem_operation_range_to = '<?php echo $tem_operation_range_to ?>';
            var tem_extra_lt = '<?php echo $tem_extra_lt ?>';
            
            var euv_time_static = '<?php echo $euv_time ?>';
            var static_val =  parseInt(euv_wafer_chekbox_static) * parseInt(euv_time_static) * parseFloat(process_duration_static);
            var tatol_tr = static_val;
            var l_t_value = 0;
            var total_recipe_euv_time = 0;
            var toolcostn = 0;
            var toolcost = 1;
            var imec_tem_tr = 0;
            var imec_tem_tr_total = 0;
            var lot_turn_value = $('#lot_turn_value').val()
            var lot_turn_tem = $('#lot_turn_tem').val()
            var euv_time = $('#euv_time').val()
            $('.orderWaferCost').hide();
            $('.lotTableContainer').find('tr').each(function() {
                var tr_euv_checkbox = tr_lt_checkbox = 0;
                $(this).find('.slotCheckbox').each(function() {
                    if ($(this).is(':checked')) {
                            tr_euv_checkbox++; 
                    }
                })
                
                var tool_name = $(this).find('.tool_name').text();
                var recipe_name = $(this).find('.showDependentClass').text();
                var openNr = $(this).find('.imec_tem_val').attr("openNr");
                var tool_cost = $(this).find('.tool-cost').val();
                var rec_site_id = $(this).find('.rec_site_id').val();

                // if(rec_site_id == '3'){
                    if(openNr >= euv_time_open_nr_from && openNr <= euv_time_open_nr_to){
                        if(tool_cost == 0){
                            $(this).find('.tool-cost').val('1');
                        }                    
                        $(this).find('.slotCheckbox').each(function() {
                            if ($(this).is(':checked')) {
                                    tr_lt_checkbox++; 
                            }
                        })
                        // alert(tr_lt_checkbox);
                        var tool_euv_time = $(this).find('.tool_euv_time').val();  //Extra LT
                        if(tool_euv_time == ''){
                            var imec_count = 0;
                            var process_duration_wafer = $(this).find('.process_duration_wafer').val()
                            $(this).find('.slotCheckbox').each(function() {
                                if ($(this).is(':checked')) {
                                    imec_count++ 
                                }
                            })
                            var lotturn_value =  imec_count * process_duration_wafer
                            if(isNaN(lotturn_value)){
                            }else{
                                $(this).find('.tool_euv_time').val(lotturn_value.toFixed(3))
                                tool_euv_time = lotturn_value.toFixed(3);
                            }
                        }
                        var euv_time = $('#euv_time').val(); //EUV time per hour 
                        //alert(euv_time + 'euv_time')
                        var toolcost = parseFloat(tool_euv_time) * parseInt(euv_time);
                        var recipe_euv_time = parseFloat(tool_euv_time);
                        let regexPattern = /^-?[0-9]+$/;
                        let result = regexPattern.test(toolcost);
                        if(result){
                            toolcost = toolcost
                        }else{
                            toolcost = toolcost.toFixed(2)
                        }
                        var tool_cost = $(this).find('.tool-cost').val();
                        var total_lotturn1 =  parseInt(tool_cost) * parseInt(lot_turn_value);
                        // alert(tool_cost  + 'tool_cost')
                        // alert(total_lotturn1  + 'total_lotturn1')

                        $(this).find('.tool-cost-total').text(parseFloat(toolcost) + parseInt(total_lotturn1));
                        
                        var imec_euv_time = $(this).find('.tool_euv_time').val()
                        var process_duration_wafer = $(this).find('.process_duration_wafer').val()                        
                        
                        // alert(imec_euv_time  + 'imec_euv_time')
                        // alert(process_duration_wafer  + 'process_duration_wafer')
                        if(tool_euv_time){
                            tatol_tr += parseFloat(toolcost);
                            total_recipe_euv_time += recipe_euv_time;
                            var imec_Text = parseFloat(tatol_tr.toFixed(2)) /  parseInt(euv_time);
                            // console.log(total_recipe_euv_time+'--here---'+euv_time);
                            tatol_tr = parseFloat(total_recipe_euv_time) * parseInt(euv_time);
                           $('.euvtime_total_div').html('EUV Time(<span>' + total_recipe_euv_time.toFixed(2) + '</span> hr.): € <span class="euvtime_total"> ' + tatol_tr.toFixed(2) + '</span>');

                        }
                    } else if(openNr >= tem_operation_range_from && openNr <= tem_operation_range_to){
                        var imec_tem = $(this).find('.imec_tem_val').val()
                        if(imec_tem == ''){
                            $(this).find('.imec_tem_val').val(tem_extra_lt)
                            imec_tem = tem_extra_lt;
                        }
                        var euv_time = $('#euv_time').val();
                        var toolcost = parseFloat(imec_tem) * parseInt(lot_turn_tem);

                        var tool_cost = $(this).find('.tool-cost').val();
                        var total_lotturn1 =  parseInt(tool_cost) * parseInt(lot_turn_value);
                        $(this).find('.tool-cost-total').text(parseFloat(toolcost) + parseInt(total_lotturn1));
                        imec_tem_tr += parseFloat(imec_tem);
                        var toolcosttotal = $(this).find('.tool-cost-total').text();
                        // imec_tem_tr_total += parseInt(toolcosttotal);
                    } else {
                        if(tool_cost !== ''){ 
                            // console.log('tool_cost ' +tool_cost)
                            // console.log('lot_turn_value ' +lot_turn_value)
                            var toolcost = parseFloat(tool_cost) * parseInt(lot_turn_value)
                            let regexPattern = /^-?[0-9]+$/;
                            let result = regexPattern.test(toolcost);
                            if(result){
                                toolcost = toolcost
                            }else{
                                toolcost = toolcost.toFixed(2)
                            }
                            $(this).find('.tool-cost-total').text(toolcost);
                        }
                    }
                // }    

                $(this).find('.tool-cost').each(function(){
                    if($(this).val() !== 0 && $(this).val() !== '') {
                        toolcostn += parseInt($(this).val()) 
                        $('.totalcost_wf').text(toolcostn)
                        // console.log(toolcostn+'----toolcostn');
                        $('#site3').text((parseInt(toolcostn) * parseInt(lot_turn_value)).toFixed(2))
                    }
                })
            });
            imec_tem_tr_total =  imec_tem_tr.toFixed(2) * parseInt(lot_turn_tem);
            setTimeout(function(){
                $('.euvtime_tem_div').html('TEM (<span>'+ imec_tem_tr.toFixed(2) +' LT</span>): € <span class="total_tem"> '+imec_tem_tr_total.toFixed(2)+'</span>')                     

                wafer_cost_lt = parseInt(($('.wafer_counter_value').text()) ? $('.wafer_counter_value').text() : 0) + parseInt(($('.euvtime_total').text()) ? $('.euvtime_total').text() : 0) +  parseInt(($('#site3').text()) ? $('#site3').text() : 0) +  parseInt(($('.total_tem').text()) ? $('.total_tem').text() : 0);  
                $('.imec_total').html('IMEC Total: € <span>'+ wafer_cost_lt.toFixed(2) +'</span>');
            }, 1500); 

            lotTableContainerCount()
        }

        var siteid = $('#site-id').val();
        var imec_id = $('#imec_id').val();
        var res_imec = imec_id.split(",");

        $.each(res_imec, function( index, value ) {
            if(value == siteid){
                $('#slotEnableDisable_1').prop('disabled', true);
                $('#slotEnableDisable_25').prop('disabled', true);
                $('.th_imec').show()
                $('.th_not_imec').hide()
                $(document).on("change",".lotTableContainer  [type='checkbox']",function(e){
                    e.preventDefault()
                    lot_and_wafer_cost()
                    lotTableContainerCount()
                    lotTableeuvtime()
                })
                $(document).on("change",".tool_euv_time, .tool-cost, .imec_tem_val",function(e){
                    e.preventDefault()
                    updateOrderCost();
                    lotTableeuvtime()
                })
            }else{
                $('.th_imec').hide()
                $('.th_not_imec').show()
            }
        })
    }

</script>

<?php //$this->element('Modal/add_recipe') ?>
<?= $this->element('Modal/add_recipe_new') ?>
<?= $this->element('Modal/add_recipe_options') ?>
<?= $this->element('Modal/add_recipe_by_des') ?>

