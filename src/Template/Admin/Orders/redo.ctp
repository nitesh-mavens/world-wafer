<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
use Cake\Core\Configure;
$billback_order_type = Configure::read('billback_order_type');
$billback_display = (in_array($project_code_required,$billback_order_type)) ? "block" : "none";
$bonding_wafer_site = Configure::read('bonding_wafer_site');
//$billback_display = "block";
$user_main_role_id = $this->request->session()->read('user_main_role_id');
$billback_checkbox = (in_array($project_code_required,$billback_order_type)) ? "" : "checked";
$bonding_wafer_check = ($order->bonding_wafer == 1) ? "checked" : "";
$user = $this->request->session()->read('Auth.User'); 
$disabled =  ($user_main_role_id == 3) ? "disabled" : "";
// $textlangarray = $this->Custom->newLangtextSettings($setlanguage);
$imec_setting = Configure::read('IMAC_SETTINGS');
$redo_work_enable = Configure::read('redo_order_email_work_enable');
$euv_wafer_chekbox = Configure::read('EUV_WAFER_CHECKBOX');
// $helptextlangarray = $this->Custom->newGetLangHelpTextSettings($setlanguage);
?>

<style>
    .textbox{display:none;}
    #lotforcsv{display:none;}
    #existingrecipes{display:none;}
    #checkedinputs{display:none;}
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
    .proxy_checkbox {min-height:80px;}
    .bonding_checkbox {min-height:78px;}
    .new-radio-button label{padding-top:2% !important;}

</style>
<input type="hidden" id="sso_dept_code_request_completed" value="0">
<input type="hidden" id="user_role_id" value=<?php echo $user_main_role_id;?>>
<div class="wrapper-content-inner animated fadeInRight">  
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_REDO_TITLE', $langarray) ?><small></small></h5>
                    
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create($orders, ['type' => 'file', 'class' => 'form-horizontal', 'id' => 'create-order-form']) ?>
                    <input type="hidden" name="order_type" id="project_code_required" value="<?= $project_code_required; ?>">
                    <input type="hidden" name="japan_id" id="japan_id" value="<?= $japanids ?>">
                    <input type="hidden" name="imec_id" id="imec_id" value="<?= $imec_ids; ?>">
                    <input type="hidden" id="reorder_flag" value="redo">

                                        <?php
                    //    if(!empty($order->lot_turn_value)){
                    //        $lot_turn_value = $order->lot_turn_value;
                    //     } 
                        
                       
                    //     if(!empty($order->wafer_count_value)){
                    //         $wafer_counter_value = $order->wafer_count_value;
                    //     } 
                    //     // dd($lot_turn_tem);
                    //     if(!empty($order->lot_turn_tem)){
                    //         $lot_turn_tem = $order->lot_turn_tem;
                    //     } 
                    //     if(!empty($order->euv_time)){
                    //         $euv_time = $order->euv_time;
                    //     } 
                        ?>

                    <input type="hidden" id="lot_turn_tem" name="imec_lot_turn_tem" value="<?= $lot_turn_tem; ?>">
                    <input type="hidden" name="lot_turn_value" id="lot_turn_value" value="<?= $lot_turn_value; ?>">
                    <input type="hidden" name="wafer_count_value" id="wafer_count_value" value="<?= $wafer_counter_value; ?>">
                    <input type="hidden" name="euv_time" id="euv_time" value="<?= $euv_time; ?>">

                    <div class="row">                  

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?><span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('site_id', ['required' => 'false','id' => 'site-id','options' => $sites,'value' => $selectedSites,'class' => 'form-control', 'label' => false]); ?></div>
                                <input type="hidden" name="site_id" id="siteactualval" value="<?= $selectedSites ?>">
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT', $langarray) ?>

                                <?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_count', ['readonly' => 'readonly', 'class' => 'form-control', 'label' => false, 'value' => $order->wafer_count]); ?></div>
                            </div>
                        </div>

                        <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PREVIOUS_REQUEST_ID', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('PREVIOUS_REQUEST_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('prev_req_id', ['type'=>'text','class' => 'form-control', 'label' => false,'readonly' => 'readonly','value' => $order->prev_req_id]); ?></div>
                            </div>
                        </div> -->
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM', $langarray) ?>

                                <?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('program', ['required' => 'false','class' => 'form-control', 'label' => false, 'value' => $order->program]); ?></div>
                            </div>
                        </div> 
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_REDO_REASON', $langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_REDO_REASON', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('redo_reason', ['required' => 'false','class' => 'form-control', 'label' => false,'type'=>'textarea', 'style'=>'resize: vertical;']); ?></div>
                            </div>
                        </div>                        
                        <?php if($redo_work_enable == 1){ ?>
                        <div class="col-md-4 col-sm-12 col-xs-12" style="display: none;">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_REDO_REQUEST', $langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_REDO_REQUEST', $textlangarray) ?>
                            </label>
                             <div class="col-lg-12"><?php echo $this->Form->control('redo_request_id', ['required' => 'false','class' => 'form-control', 'label' => false,'readonly' => 'readonly','value' => $order->request_id,'type' => 'text']); ?></div>
                                <!-- <div class="col-lg-12"><?php echo $this->Form->control('redo_request_id', ['required' => 'false','class' => 'form-control', 'label' => false, 'value' => '']); ?></div> -->
                            </div>
                        </div> 
                        <?php }else { ?>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_REDO_REQUEST', $langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_REDO_REQUEST', $textlangarray) ?>
                            </label>
                             <div class="col-lg-12"><?php echo $this->Form->control('redo_request_id', ['required' => 'false','class' => 'form-control', 'label' => false,'readonly' => 'readonly','value' => $order->request_id,'type' => 'text']); ?></div>
                                <!-- <div class="col-lg-12"><?php echo $this->Form->control('redo_request_id', ['required' => 'false','class' => 'form-control', 'label' => false, 'value' => '']); ?></div> -->
                            </div>
                        </div>
                        <?php }?> 
                        </div>
                        <div class = "row">
                        <?php  $reqDisplay = ($order->proxy_req_check == 1) ? "block" : 'none';
                        $reqCheck = ($order->proxy_req_check == 1) ? "checked" : '';
                        $reqCheckRequired = ($order->proxy_req_check == 1) ? true : false;
                        ?> 
                        <div class="col-md-4 col-sm-12 col-xs-12 proxy_checkbox">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_PROXY_REQUEST_CHECK', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_PROXY_REQUEST_CHECK', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox"  <?= $reqCheck ?>  name="proxy_req_check" id="proxy_req_check" ><span></span>Proxy Order</label></div></div>
                            </div>
                        </div> 
                        <div class="col-md-4 col-sm-6 col-xs-12 proxy_requestor" style="display:<?= $reqDisplay ?>">
                            <div class="form-group height-label-1">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROXY_REQUESTOR', $langarray)  ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_PROXY_REQUESTOR', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('proxy_requestor', ['options' => $orderfor, 'class' => 'chosen-select form-control', 'empty'=>"Please Select",'label' => false, 'value' => $order->proxy_requestor, 'required' => $reqCheckRequired]); ?>
                                </div>
                            </div>
                        </div>
                        <?php if ($user_main_role_id != 3): ?>            
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_ORDER_FOR', $langarray)  ?>
                            <?= $this->Custom->getLangSettings('ORDER_FIELD_ORDER_FOR', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('user_session_id', ['id' => 'user_session_id', 'options' => $orderfor, 'class' => 'chosen-select form-control', 'label' => false, 'required' => false,'value' => $order->created_by]); ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php 
                        if(Configure::read('lot_route_id_enable') == 0){
                            if($order->lot_route_id !== null){ ?>                         
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1">
                                        <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_ROUTE_ID', $langarray)  ?>
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_ROUTE_ID', $textlangarray) ?>
                                        </label>
                                        <div class="col-lg-12">
                                            <?php echo $this->Form->control('lot_route_id', ['type'=>'text','class' => 'form-control', 'label' => false, 'required' => false,'readonly'=>'readonly', 'value' => $order->lot_route_id]); ?>
                                        </div>
                                    </div>
                                </div>
                        <?php } } ?>
                        <?php $tagDisp = (in_array($user_main_role_id, Configure::read('order_tag_access'))) ? 'block' : 'none'; ?>
                        <?php if(Configure::read('tag_enable') == 0){ ?>
                         <div class="col-md-4 col-sm-6 col-xs-12" style="display:<?php echo $tagDisp; ?>;">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('TAG_NAME', $langarray)  ?>
                                     <?= $this->Custom->getLangSettings('TAG_NAME', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12">
                                         <?php echo $this->Form->control('tag_id[]', ['id' => 'tag_id', 'options' => $tags_arr, 'class' => 'form-control chosen-select-tags', 'label' => false, 'multiple','value'=> $order_tags, 'required' => false]);
                                            
                                         ?>
                                    </div>
                                </div>
                         </div>
                         <?php } ?>

                        </div>
                        <div class = "row">
                            <?php /*
                        <input type="hidden" class = "duplicate_order" name = "duplicate_order" value="1">
                        <input type="hidden" name="duplicate_order_id" class = "duplicate_order_id" value="<?php echo $order->id ?>">

                        <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_DUPLICATE_ORDER', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_DUPLICATE_ORDER', $textlangarray) ?>
                                    </label>
                                    <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" checked disabled name="duplicate_order" id="duplicate_order" ><span></span>Yes</label></div></div>
                                </div>
                            </div> 
                         <div class="col-md-4 col-sm-6 col-xs-12 req_id">
                            <div class="form-group height-label-1">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_PREVIOUS_REQUEST_ID', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_PREVIOUS_REQUEST_ID', $textlangarray) ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('duplicate_order_id', ['options'=>$reqIds,'class' => 'form-control chosen-select', 'id'=>'req_id','label' => false,'disabled' => 'disabled','value' => $order->id]); ?></div>
                            </div>
                        </div>   */ ?> 
                        <div class="project_number_id" style="display:<?=($projectCode == true)?'block':'none'?>">
                        <?php /* ?>
                        <div class="col-md-4 col-sm-6 col-xs-12"> 
                                <div class="form-group height-label-1">
                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PROJECT_NUMBER', $langarray) ?><span class="star">*</span>
                                        <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                    </label>
                                    <!---label class="control-label tooltips"><span class="tooltiptext">
                                    <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?></span></label-->
                                    <div class="col-lg-12"><?php echo $this->Form->control('project_number', ['class' => 'form-control', 'label' => false, 'required'=>$projectCode]); ?></div>
                                </div>
                            </div>
                             <?php */ ?>
                            <?php  ?>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1">
                                        <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PROJECT_NUMBER', $langarray) ?><span class="star">*</span>
                                            <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                        </label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('project_number_type', ['options' => array(0 => 'Project Number', 1 => 'WBS'), 'class' => 'form-control project_number_type', 'label' => false]); ?></div>
                                    </div>
                                </div>
                                 <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1">
                                        
                                        <label class="col-lg-12 control-label pn_label" style = "display:<?=($order->project_number_type == 0)?'block':'none'?>">Project Number<span class="star">*</span>
                                            <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                        </label>
                                        <label class="col-lg-12 control-label wbs_label" style = "display:<?=($order->project_number_type == 1)?'block':'none'?>">WBS<span class="star">*</span>
                                            <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?>
                                        </label>
                                        <!---label class="control-label tooltips"><span class="tooltiptext">
                                        <?= $this->Custom->getLangSettings('PROJECT_NUMBER', $textlangarray) ?></span></label-->
                                        <div class="col-lg-12"><?php echo $this->Form->control('project_number', ['class' => 'form-control', 'value' =>$order->project_number ,'label' => false, 'required'=>$projectCode]); ?></div>
                                    </div>
                                </div>
                                 <?php  ?>
                           <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1">
                                    <label class="col-lg-12 control-label">
                                        <?= $this->Custom->getLangSettings('ORDER_PHONE_NUMBER', $langarray) ?>
                                        <?= $this->Custom->getLangSettings('ORDER_PHONE_NUMBER', $textlangarray) ?>
                                    </label>
                                    <div class="col-lg-12">
                                            <input type="text" class="form-control" id="orderPageUserPhoneText" value="<?php echo $userPhone; ?>" readonly>
                                        </div>
                                </div>
                            </div> 
                        </div> 
                        <?php /** dept code work chahat */
                    
                            if (in_array($selectedSites, $japan_id) == true || in_array($project_code_required , $billback_order_type) ) {
                                $dept_display = "block";
                                $required = true;
                            }
                            else{
                                $dept_display = "none";
                                $required = false;
                            } 
                            // $dept_display = "none";
                            // $required = false;
                            ?>                         
                            <div class="col-md-4 col-sm-6 col-xs-12 dept_code" style="display:<?= $dept_display ?>">
                                    <div class="form-group height-label-1">
                                        <label class="col-lg-12 control-label">
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE', $langarray) ?>
                                            <!-- <span class="star">*</span> -->
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE', $textlangarray) ?><span class="star">*</span>
                                        </label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('dept_code', ['class' => 'form-control','value' => $userdept_code,'label' => false,'required'=>$required]); ?></div>
                                    </div>
                            </div> 

                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT', $langarray) ?>

                                <?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('project', ['class' => 'form-control', 'label' => false, 'type'=>'textarea', 'value' => $order->project,'style'=>'resize: vertical;']); ?></div>
                                <!--<div class="col-lg-12 control-label" id="charNum"> <?=(160 - strlen($order['project']))?> characters Remaning.</div>-->
                            </div>
                        </div>

                        <!--div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">   
                                    <?php
                                    if ($user_main_role_id != 3): echo $this->Custom->getLangSettings('ORDER_FIELD_EXTERNAL_PRIORITY', $langarray);
                                    endif;
                                    ?>
                                    <?php
                                    if ($user_main_role_id == 3): echo $this->Custom->getLangSettings('ORDER_FIELD_PRIORITY', $langarray);
                                    endif;
                                    ?>
                                </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('external_priority', ['options' => array(0 => 'Normal ', 1 => 'Medium', 2 => 'High'), 'class' => 'form-control', 'label' => false, 'value' => $order->external_priority]); ?></div>
                            </div>
                        </div--> 


                        <?php if ($user_main_role_id != 3): ?>   
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('engineer_in_charge', ['options' => $users, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select', 'value' => $order->engineer_in_charge]); ?></div>
                                </div>
                            </div>     

                        <?php endif; ?>
                        <?php 
                        //if(!empty($bu_unit)):?>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1">
                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $langarray) ?><span class="star">*</span>
                                        <?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $textlangarray) ?>
                                    </label>
                                    <!---label class="control-label tooltips"><span class="tooltiptext">
                                    <?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $textlangarray) ?></span></label-->
                                    <div class="col-lg-12"><?php echo $this->Form->control('bu_id', ['class' => 'form-control', 'required'=>true, 'label' => false, 'options'=>$bu_unit, 'value' => $order->bu_id,'empty'=>$this->Custom->getLangSettings('SELECT_BUSINESS_UNITE_BU', $langarray)]); ?></div>
                                </div>
                            </div>
                        <?php //endif; ?>
                        <?php if ($user_main_role_id != 3): ?>            
                       <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group height-label-1">
                                        <label class="col-lg-12 control-label">
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_APPROVER_MANAGER', $langarray) ?>
                                            <?= $this->Custom->getLangSettings('ORDER_FIELD_APPROVER_MANAGER', $textlangarray) ?>
                                        </label>
                                        <div class="col-lg-12"><?php echo $this->Form->control('approver_manager', ['class' => 'form-control', 'label' => false,'readonly' => 'readonly','value' => $approver_manager]); ?></div>
                                    </div>
                            </div> 
                          <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label-1">
                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID', $langarray) ?>
                                        <?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID', $textlangarray) ?>
                                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('employee_id', ['type'=>'text','class' => 'form-control', 'label' => false,'readonly' => 'readonly','value' => $order['user']['employee_id']]); ?></div>
                                </div>
                            </div>

                        <!--div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROFIT_ASSET', $langarray) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('profit_asset_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false, 'value' => $order->profit_asset_flag]); ?></div>
                                </div>
                            </div--> 

                        <?php endif; ?>
                        <?php if ($user_main_role_id != 3): ?>        
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $langarray) ?>

                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('expidite_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false, 'value' => $order->expidite_flag]); ?></div>
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $langarray) ?>

                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('confidential_level', ['options' => $confidential, 'class' => 'form-control', 'label' => false, 'value' => $order->confidential_level]); ?></div>
                                </div>
                            </div>  

                        <?php endif; ?>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                           <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_UPLOAD_DOCUMENT', $langarray) ?>
                               
                               <?= $this->Custom->getLangSettings('ORDER_FIELD_UPLOAD_DOCUMENT', $textlangarray) ?>
                           </label>
                                <div class="col-lg-12">
                                <div class="file-up">
                                    <?php echo $this->Form->control('file', ['id' => 'get_image','type' => 'file', 'class' => 'form-control get_image', 'label' => false,'style' => 'display:none;']); ?>
                                    <span class="btn btn-default select_image">Select file</span> 
                                            <span class="image_name"></span>
                                    <?php
                                    if (!empty($order->document)) {
                                    $filename = $order->document;
                                    $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
                                    if(file_exists($filename)){
                                        echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($order->document) . '</i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $order->document)], ['escape' => false, 'title' => 'Download']);
                                    }else{
                                        echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($order->document) . '</i>', ['controller' => 'Orders', 'action' => 'reorder',$order->id], ['escape' => false, 'title' => 'Download','class' => 'fileNotAvailable']);
                                    }
                                    }
                                    ?>
                                   
                                </div>   <?php
                                if (!empty($order->document)) {
                                    $filename = $site_url . 'img/uploads/orders/' . $order->document;
                                    if(file_exists(WWW_ROOT . 'img/uploads/orders/' .$order->document)){
                                        echo '<img src="'.$filename.'" width="150" class="lastimg">';
                                    }
                                }
                                ?><img id="uploadingimg" src="#" width="150" alt="your image" style="display:none;"/></div>

                            </div>
                            <!--div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_UPLOAD_DOCUMENT', $langarray) ?></label>
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('file', ['type' => 'file', 'class' => 'form-control', 'label' => false]); ?>
                                    <?php
                                    if (!empty($order->document)) {
                                        echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($order->document) . '</i>', ['controller' => 'Orders', 'action' => 'download', '?' => array('document' => $order->document)], ['escape' => false, 'title' => 'Download']);
                                    }
                                    ?>

                                </div>

                            </div-->
                        </div>   


                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <?php
                            // $originalDate = $order->desired_date;
                            // if ($originalDate != "") {
                            //     $newDate = date('Y-m-d', strtotime($originalDate));
                            // } else {
                            //     $newDate = "";
                            // }
                            $newDate = "";
                            ?>
                            <div class="form-group height-label-1" id="data_1">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $langarray) ?>

                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $textlangarray) ?>
                                </label>
                                <div class="input-group date more-padd">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?php echo $newDate; ?>" placeholder="Please Select" name="desired_date">
                                </div>
                            </div>
                        </div> 


                        <?php /*if ($user_main_role_id == 2 && $order->status == 'pending_wafer_service_approval'){ ?>
                        <?php $committed_delivery_date = ($order->committed_delivery_date != "") ? date('Y-m-d', strtotime($order->committed_delivery_date)) : "" ;?>
                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1" id="data_1">
                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE', $langarray) ?>
                                     <?= $this->Custom->getLangSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE', $textlangarray) ?></label>
                                <div class="input-group date more-padd">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?php echo $committed_delivery_date; ?>"  placeholder="Please Select" name="committed_delivery_date" id="committed_delivery_date">
                                </div>
                            </div>
                        </div>
                        <?php } */ ?>


                        <?php if ($user_main_role_id != 3): ?>
                            <div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('internal_priority', ['options' => array(2 => 'High',1 => 'Medium',0 => 'Normal'), 'class' => 'form-control', 'label' => false, 'default' => 0, 'value' => $order->internal_priority]); ?></div>
                                </div>
                            </div>

                        <?php endif; ?>
                        <?php 
                            $style = "none";
                            if($show_wafer_type){
                                $style = "block";
                        } ?>
                        <div class="col-md-4 col-sm-12 col-xs-12  wafer_provided_by_visibility" style="display:<?= $style ?>">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_provided_by', ['options' => $siteForWafers, 'class' => 'form-control', 'label' => false, 'value' => $order->wafer_provided_by]); ?></div>
                            </div>
                        </div> 
                        <?php 
                            $style = "none";
                            if($show_wafer_type){
                                $style = "block";
                            }
                            if($order->wafer_provided_by != 0){
                                $style = "none";
                            }
                            // ($order->wafer_provided_by != 0) ? "none" : "block"; 
                        ?>
                     <div class="col-md-4 col-sm-6 col-xs-12 shipping_from" style="display:<?= $style ?>">
                                <div class="form-group height-label-1">


                                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM', $langarray) ?>

                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM', $textlangarray) ?>

                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('coming_from', ['type' => 'textarea','value' => $order->coming_from, 'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                            </div>
                            
                            
                        <?php if ($user_main_role_id != 3): ?>                 
                            <!--div class="col-md-4 col-sm-12 col-xs-12">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_CREATE_FIELD_LOTID', $langarray) ?></label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('lotid', ['class' => 'form-control', 'label' => false, 'value' => $order->lotid]); ?></div>
                                </div>
                            </div-->
                        <?php endif; ?> 

                        <?php /*if ($user_main_role_id != 3): ?>          
                            <div class="col-md-4 col-sm-12 col-xs-12 coatcheck" style="display:<?php
                            if ($order->wafer_provided_by != 0) {
                                echo 'none';
                            }
                            ?>">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK', $langarray) ?>
                                    <?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK', $textlangarray) ?>
                                </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('coat_check', ['class' => 'form-control', 'label' => false, 'value' => $order->coat_check]); ?></div>
                                </div>
                            </div>

                        <?php endif; */  ?>

                        
                        <div class="col-md-4 col-sm-6 col-xs-12 itdnumber" style="display:<?= (in_array($selectedSites, $japan_id) == true)?"block":"none"; ?>">
                                <div class="form-group height-label-1">
                                    <label class="col-lg-12 control-label">
                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_IDT_NUMBER', $langarray) ?>
                                        <?= $this->Custom->getLangSettings('ORDER_FIELD_IDT_NUMBER', $textlangarray) ?>
                                    </label>
                                    <div class="col-lg-12"><?php echo $this->Form->control('itd_number', ['class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                        </div>
                        
                        <?php 
                            $style = "none";
                            if($show_wafer_type){
                                $style = "block";
                            }
                            if($order->wafer_provided_by == 0){
                                $style = "none";
                            }
                            ?>
                        <div class="col-md-4 col-sm-12 col-xs-12 wafer_type_visibility" style="display:<?= $style ?>">

                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $langarray) ?>
                                <span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_type', ['options' => $site_wafer_type, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select', 'value' => $order->wafer_type]); ?></div>
                            </div>
                        </div>
                        </div>
                        <div class = "row">
                        <div class="col-md-4 col-sm-12 col-xs-12 bonding_checkbox">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label">
                            <?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER', $langarray) ?>
                            <?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12"><div class="input checkbox"><label class="custom-check"><input type="checkbox" <?= $bonding_wafer_check ?> name="bonding_wafer" id="bonding_wafer" ><span></span>Yes</label></div></div>
                            </div>
                        </div> 
                        
                        <?php $bonding_disp = ($bonding_wafer_check == "checked") ?  "block" : "none"; ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 bonding_wafer_provided_by" style="display:<?= $bonding_disp ?>">
                            <div class="form-group height-label-1">
                            <label class="col-lg-12 control-label"><?=     $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER_PROVIDED_BY', $langarray) ?>
                            <?= $this->Custom->getLangSettings('ORDER_FIELD_BONDING_WAFER_PROVIDED_BY', $textlangarray) ?></label>
                                <div class="col-lg-12">
                                <?php //echo $this->Form->control('bonding_wafer_provided_by', ['options' => array('0' => 'Customer' , '1' => 'Previous Order') ,'class' => 'form-control bonding_wafer_provider', 'label' => false, 'value' => $order->bonding_wafer_provided_by]); ?>
                                <?php echo $this->Form->control('bonding_wafer_provided_by', ['options' => array('0' => 'Customer' , '1' => 'Previous Order','2' => $bonding_wafer_site) ,'class' => 'form-control bonding_wafer_provider', 'label' => false]); ?>
                                </div>
                            </div>
                        </div>

                        <?php $prev_order_disp = ($order->bonding_wafer_provided_by == 1) ?  "block" : "none"; ?>
                        <?php $bond_wafer_disp = ($order->bonding_wafer_provided_by == 2) ?  "block" : "none"; ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 previous_order_wafer" style="display:<?= $prev_order_disp ?>">

                            <div class="form-group height-label-1">
                            <label class="col-lg-12 control-label"><?=     $this->Custom->getLangSettings('ORDER_FIELD_PREVIOUS_ORDER', $langarray) ?>
                            <?= $this->Custom->getLangSettings('ORDER_FIELD_PREVIOUS_ORDER', $textlangarray) ?></label>
                                 <div class="col-lg-12"><?php echo $this->Form->control('bonding_wafer_order', ['class' => 'form-control chosen-select', 'options' => $ordersArray ,'label' => false, 'value' => $order->bonding_wafer_order]); ?></div>
                            </div>
                        </div>
                       
                        <div class="col-md-4 col-sm-6 col-xs-12 all_wafers" style="display:<?= $bond_wafer_disp ?>">

                            <div class="form-group height-label-1">
                            <label class="col-lg-12 control-label"><?=     $this->Custom->getLangSettings('BONDING_WAFER_TYPE', $langarray) ?>
                            <?= $this->Custom->getLangSettings('BONDING_WAFER_TYPE', $textlangarray) ?></label>
                                 <div class="col-lg-12"><?php echo $this->Form->control('bonding_wafer_type', ['class' => 'form-control chosen-select', 'options' => $wafer_types ,'label' => false]); ?></div>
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
                                <?php   if(Configure::read('shiiping_if_outsider') == 0){ ?>    
                                <div class="form-group height-label-1">
                                    <label class="col-lg-12 control-label"> Do you want to ship to outside? </label>
                                    <div class="col-lg-12">
                                        <?php
                                        $optt = ['No','Yes'];    
                                        echo $this->Form->control('is_addentent_outsider', ['id' => 'attendent_outsider', 'class' => 'form-control', 'options' => $optt, 'value'=>  $order->is_addentent_outsider, 'label' => false]); ?>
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
                                        <?php echo $this->Form->control('address_department', ['required'=> 'false','class' => 'form-control', 'options' => $departments_ad, 'empty' => 'Select Company/Department', 'label' => false]); ?>
                                    </div>
                                </div>
                                <div class="form-group height-label-1">
                                    <div class="col-lg-12">
                                        <?php echo $this->Form->control('address_country', ['required'=> 'false','class' => 'form-control', 'options' => Configure::read('countriess'), 'empty' => 'Ship to Country', 'label' => false]); ?>
                                    </div>
                                </div>
                                <?php } ?>                         
                                
                                <div class="form-group height-label-1">
                                    <div class="col-lg-12">
                                    <?php echo $this->Form->control('shipping_to', ['required' => 'false','type' => 'textarea', 'value' => $order->shipping_to,'class' => 'form-control', 'label' => false, 'style'=>'resize: vertical;']); ?>

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-6 col-xs-12 shipping_to_outseider" style="display:none">
                                <div class="form-group height-label-1">
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('outsider_attendent_name', ['required'=> 'false','class' => 'form-control', 'label' => false, 'value' => $order->outsider_attendent_name, 'placeholder' => 'Attendent Name' ]); ?>
                                </div>
                                </div>

                                <div class="form-group height-label-1">
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('outsider_attendent_phone', ['required'=> 'false','class' => 'form-control', 'label' => false, 'value' => $order->outsider_attendent_phone, 'placeholder' => 'Attendent Phone' ]); ?>
                                </div>
                                </div>

                                <div class="form-group height-label-1">
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('address_department', ['required'=> 'false','class' => 'form-control', 'options' => $departments_ad, 'value'=> $order->address_department, 'empty' => 'Select Company/Department', 'label' => false]); ?>
                                </div>
                                </div>
                                <div class="form-group height-label-1">
                                <div class="col-lg-12">
                                    <?php echo $this->Form->control('address_country', ['required'=> 'false','class' => 'form-control', 'options' => Configure::read('countriess'), 'empty' => 'Ship to Country', 'value' => $order->address_country, 'label' => false]); ?>
                                </div>
                                </div>
                                <div class="form-group height-label-1">
                                    <div class="col-lg-12">
                                    <?php echo $this->Form->control('outsider_shipping_to', ['required' => 'false','type' => 'textarea', 'value' => $order->outsider_shipping_to,'class' => 'form-control', 'placeholder' => 'Ship to address', 'label' => false, 'style'=>'resize: vertical;']); ?>
                               
                                    </div>
                                </div>

                            </div>
                        
                        

<!--                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDER_USERS', $langarray) ?>

                                 <?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDER_USERS', $textlangarray) ?>
                            </label>
                                <div class="col-lg-12 custom_ptype">
                                    <?php echo $this->Form->control('stakeholder_users', ['options' => $stakeholders, 'multiple' => 'multiple', 'class' => 'chosen-select', 'label' => false, 'required' => false, 'value' => $stake_users]); ?></div></div>
                        </div>-->

                        <div class="col-md-4 col-sm-12 col-xs-12">
                           <!--div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $langarray) ?> (Comma Separated)</label>
                                  <div class="col-lg-12">
                            <?php echo $this->Form->control('stakeholders', ['type' => 'textarea', 'class' => 'form-control', 'placeholder' => 'Ex: admin@us.tel.com,admin@tel.com', 'label' => false]); ?></div>
                              </div-->
                            <div class="form-group height-label-1"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $langarray) ?>

                                <?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $textlangarray) ?>
                            </label>
 <div class="col-lg-12 orderslist">
                                            <div class="params_val-main stakes">
                                <?php 
                                //$holdername = ""; if(!empty($order->stakeholders)) { $stkholdr = explode(",",$order->stakeholders); 
                                //$holdername = $stkholdr[0]; } else { $holdername = ""; } ?>
                                                <input type="email" name="stakeholderss[]" placeholder=" Ex: admin@tel.com" class="stakeemail stakeholders" value="">
                                                <div class="paramsnewadd">
                                                    <i class="fa fa-plus extraparams" aria-hidden="true" title="Add New Stakeholder">

                                                        
                                                    </i></div><div class="appendtext">
                                 <?php if(!empty($order->stakeholders)) {
                                  $total_stakes = count(explode(",",$order->stakeholders));
                                  $sholders = explode(",",$order->stakeholders);
                                  for($start=0;$start<$total_stakes;$start++){
                                 ?>  
                                 <div class="appendparam orderminus"><input type="email" readonly name="stakeholderss[]" placeholder=" Ex: admin@tel.com" value="<?php echo $sholders[$start]; ?>">
                                     <i class="fa fa-times minusrow" aria-hidden="true" title="Remove Stakeholder"></i></div>
                                  <?php } } ?>
                                               
                                                    
                                                    </div></div> </div>

                            </div>
                        </div> </div>
                        <!--is order new or repeat (visiable for wafer_service_engineer only) -->
                        <?php /*if(in_array($user_main_role_id, Configure::read('new_repeat_order_access'))){ ?>
                            <?php $rchecked = ($order->is_new_or_repeat == 0) ? "checked" : ""; 
                            $tchecked = ($order->is_new_or_repeat == 1) ? "checked" : ""; ?>
                             <div class="col-md-4 col-sm-6 col-xs-12 shipping_to">
                                <div class="form-group height-label-1"><label class="col-lg-12 control-label">Is Order</label>
                                <div class="new-radio-button">
                                    <input  id="new_btn" class = "new_repeat_btn"  value='0' <?php echo $rchecked; ?> name = "is_new_or_repeat" type="radio" checked ><label for="new_btn" id = "new_btn_label">New</label>
                                   
                                    <input id="repeat_btn" class = "new_repeat_btn" value='1' <?php echo $tchecked; ?> name = "is_new_or_repeat"  type="radio"><label for="repeat_btn" id = "repeat_btn_label">Repeat</label> 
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
                                        <div class="input checkbox"><label class="custom-check"><input type="checkbox"<?= $disabled ?> name="billback_check" value="0" <?= $billback_checkbox ?>    class="billback_check"><span></span>Yes</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                          <?php endif; ?>
                           <div id="order-placement">

                        <div class="order-fixblock" id="orderGraphicsContainerDiv">

                            <?= $this->element('edit_lot_html') ?>

                        </div>

                    </div>


                    <div class="form-group">
                        <div class="col-sm-12 text-right">
                            <?php echo $this->Html->link($this->Custom->getLangSettings('REORDER_CANCEL_BUTTON', $langarray), array('controller' => 'orders', 'action' => 'index','?' => $refer_url), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('REORDER_CANCEL_BUTTON', $helptextlangarray))); ?>
                            <?php echo $this->Form->button($this->Custom->getLangSettings('ORDER_REDO_TITLE', $langarray), ['class' => 'btn btn-primary', 'onclick'=>'saveorders()', 'type'=>'button', 'title' =>  $this->Custom->getLangSettings('ORDER_REDO_TITLE', $helptextlangarray)]); ?>
                            <!--<div class="orderTotalCostClass"><?php echo $this->Custom->getLangSettings('ORDERS_LABEL_PROCESSING_COST', $langarray) . ": $"; ?><span id="orderProcessingCost"><?= ($order->wafer_processing_cost) ? $order->wafer_processing_cost : 0 ?></span></div>-->        
                            <!--<div class="orderTotalCostClass"><?php echo $this->Custom->getLangSettings('ORDER_TOTAL_COST', $langarray) . ": $"; ?><span id="orderTotalCost"><?= $order->wafer_processing_cost + $waferCost;?></span></div>-->        
                         
                        </div>
                        <div class="col-sm-12 text-right">
                            <div class="row">
                                <?php
                                    $tiaSite = Configure::read('tia_site_id');
                                    $markupSite = Configure::read('markup_site_id');
                                    $markupSite = Configure::read('markup_site_id');$markupSiteValue = Configure::read('markup_site_value');
                                    $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
                                    $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
                                    $round_down_cost_included_site_id = Configure::read('round_down_cost_included_site_id');
                                    $discount_included_site_id = Configure::read('discount_included_site_id');
                                    $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
                                    $wafer_count_discount_case = json_encode($wafer_count_discount_case);
                                    $wafer_cost_not_included_site_id_string = implode(",",$wafer_cost_not_included_site_id);
                                    $round_up_cost_included_site_id_string = implode(",",$round_up_cost_included_site_id);
                                    $round_down_cost_included_site_id_string = implode(",",$round_down_cost_included_site_id);
                                    $markupSiteValueString = json_encode($markupSiteValue);
                                    $discountWaferCount = Configure::read('discount_wafer_count');
                                    $discountSiteValue = Configure::read('discount_site_value');
                                    $discountSiteValueString = json_encode($discountSiteValue);
                                    $discount_included_site_id_string = implode(",",$discount_included_site_id);
                                    $tia_site_id_string = implode(",",$tiaSite);
                                    $markupSiteString = implode(",",$markupSite);
                                    $countable_mark_up_cost = 0;
                                    
                                    $waferCost = 0;
                                    //pr($site_processingcost);
                                    if(!empty($site_processingcost)){
                                        foreach($site_processingcost as $cost){
                                            if(isset($cost['processingcost'])){
                                                if(in_array($cost['site_id'],$markupSite)){
                                                    $countable_mark_up_cost += $cost['processingcost'];
                                                }
                                                $markupLabel = in_array($cost['site_id'],$tiaSite) ? $this->Custom->getLangSettings('MANAGEMENT_COST', $langarray) : $this->Custom->getLangSettings('MARK_UP', $langarray);
                                                ?>
                                                <div class="col-sm-3 text-right pull-right processingsites <?= 'site'.$cost['site_id'].'class';?>">
                                                <div class="orderWaferCost" style = "display:<?=($cost['site_id'] == $order->wafer_provided_by)?'block':'none'?>"><?php
                                                    $waferCost = 0;
                                                        if ($order->wafer_type) {
                                                            echo $this->Custom->getLangSettings('ORDER_WAFER_COST_FIELD', $langarray) . ":". $this->Custom->getSiteCurrencySymbol($order->wafer_provided_by);
                                                            echo $waferCost = $order->wafer_count * $order->wafer_cost;
                                                        }
                                                    ?>
                                                    </div>
                                                    <div class="orderTotalCostClass">
                                                  <?php  if ($imec_setting == 0 && $cost['site_id'] == 3) {
                                                $thclass='th_imec';
                                                //$lot_turn_text = ' (Lot Turn: ' . $lot_turn_value . ' )';
                                                ?>
                                                <div class="th_imec"><?=$this->Custom->getLangSettings('WAFER_COUNT_LABEL', $langarray)?> ( <span class="wafer_counter"> </span> LT): €<span class=" th_imec wafer_counter_value"></span></div>
                                                <!-- <div class=""><?=$this->Custom->getLangSettings('WAFER_COST_LT', $langarray)?>: <span class="wafer_cost_lt"></span></div> -->
                                                <div class="th_imec euvtime_total_div"></div>
                                                <div class="th_imec euvtime_tem_div"></div>
                                                <?php
                                                    $total_lt = ' (<span class="totalcost_wf"> </span> LT )';
                                                } ?>

                                                <div class="processingsites <?= 'site'.$cost['site_id'].'class ' . $thclass;?>">
                                                <?= $cost['site_name'].' '.$this->Custom->getLangSettings('ORDERS_LABEL_PROCESSING_COST', $langarray). $total_lt.": ".$cost['currency_symbol'];?>
                                                <span id="<?= 'site'.$cost['site_id'];?>" class= "<?= 'site'.$cost['site_id'].'process';?>">
                                                <?= ($cost['processingcost']) ? $cost['processingcost'] : 0;?></span></div>
                                                 <?php if ($imec_setting == 0 && $cost['site_id'] == 3) { ?>
                                                        <div class="th_imec imec_total"> </div>

                                                <?php } ?>


                                                <?php
                                                    if(in_array($cost['site_id'],$markupSite)){
                                                        $countable_mark_up_cost += $cost['processingcost']; 
                                                        $new_mark_up = $cost['processingcost'] + $waferCost;
                                                        $markupValue = $markupSiteValue[$cost['site_id']];
                                                  ////  if($cost){
                                                      //  $new_mark_up = ($new_mark_up * $m///arkupValue)/100;
                                                    //} else
                                                      //  {    
                                                        $new_mark_up = ($new_mark_up * $markupValue)/100;
                                                    //}
                                                        //echo $new_mark_up;
                                                        ?>
                                                                
                                                                <div class="orderTotalCostClass"><?php echo $markupLabel ." ". $markupValue."%: ".$cost['currency_symbol']; ?><span id="orderMarkupCost_old" class="<?= 'site'.$cost['site_id'].'markupcost';?>"><?= ($new_mark_up) ? $new_mark_up : 0;?></span></div>
                                                            <?php }
                                                        ?>

                                                    </div>
                                                </div>
                                                <?php
                                            }else{
                                            ?>
                                                <div style="display:none" class="col-sm-3 text-right pull-right processingsites <?= 'site'.$cost['site_id'].'class';?>">
                                                <?php
                                            $lot_turn_text = $thclass ='';
                                            if ($imec_setting == 0 && $cost['site_id'] == 3) {
                                                $thclass='th_imec';
                                                //$lot_turn_text = ' (Lot Turn: ' . $lot_turn_value . ' )';
                                                ?>
                                                <div class="th_imec"><?=$this->Custom->getLangSettings('WAFER_COUNT_LABEL', $langarray)?> ( <span class="wafer_counter"> </span> LT): €<span class=" th_imec wafer_counter_value"></span></div>
                                                <!-- <div class=""><?=$this->Custom->getLangSettings('WAFER_COST_LT', $langarray)?>: <span class="wafer_cost_lt"></span></div> -->
                                                <div class="th_imec euvtime_total_div"></div>
                                                <div class="th_imec euvtime_tem_div"></div>
                                                <?php
                                                    $total_lt = ' (<span class="totalcost_wf"> </span> LT )';
                                                } ?>
                                                    <div class="orderTotalCostClass">

                                                        <div class="processingsites <?= 'site'.$cost['site_id'].'class';?>"><?= $cost['site_name'].' '.$this->Custom->getLangSettings('ORDERS_LABEL_PROCESSING_COST', $langarray). ": ".$cost['currency_symbol'];?><span id="<?= 'site'.$cost['site_id'];?>"><?= (isset($cost['processingcost'])) ? $cost['processingcost'] : 0;?></span></div>
                                                    </div>
                                                    <?php if ($imec_setting == 0 && $cost['site_id'] == 3) { 
                                               
                                               ?>
                                                       <div class="th_imec imec_total"> </div>

                                               <?php } ?>
                                                </div>
                                            <?php
                                            }
                                        }
                                    }
                                    $new_mark_up = $countable_mark_up_cost + $waferCost;
                                    $new_mark_up = ($new_mark_up * 5)/100;
                                ?>
                                <div class="markupSiteArray" style="display:none"><?= $markupSiteString ?></div>
                                <div class="waferCostNotIncludeArray" style="display:none"><?= $wafer_cost_not_included_site_id_string ?></div>
                                <div class="roundUpCostIncludeArray" style="display:none"><?= $round_up_cost_included_site_id_string ?></div>
                                <div class="roundDownCostIncludeArray" style="display:none"><?= $round_down_cost_included_site_id_string ?></div>
                                <div class="markupSiteValueArray" style="display:none"><?=  $markupSiteValueString ?></div>
                                <div class="wafer_count_discount_case" style="display:none"><?=  $wafer_count_discount_case ?></div>
                                <div class="discountSiteValueArray" style="display:none"><?=  $discountSiteValueString ?></div>
                                <div class="discountWaferCountValue" style="display:none"><?=  $discountWaferCount ?></div>
                                <div class="tiaSiteArray" style="display:none"><?= $tia_site_id_string ?></div>
                           <div class="discountIncludeArray" style="display:none"><?= $discount_included_site_id_string ?></div>
                        
                            </div>
                        </div>
                        <div class="col-sm-12 text-right">
                            <?php 
                           $suggest_recp = 0;
                           foreach($order_details as $details){
                                if($details['Recipes']['status'] == 3 && isset($details['Recipes']['status']))
                                {
                                    $suggest_recp = 1;
                                   
                                }
                            }
                            if($suggest_recp == 1)
                            {
                                 echo "<p>*Price does not include unconfirmed recipe requests</p>";
                            }
                            ?>
                        </div>
                    </div>
                    <?php
                    /* echo $this->Form->control('status', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->status]);
                      echo $this->Form->control('completed_flag', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->completed_flag]);
                      echo $this->Form->control('shipping_flag', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->shipping_flag]);
                      echo $this->Form->control('route', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->route]);
                      echo $this->Form->control('processing_start_date', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->processing_start_date]);
                      echo $this->Form->control('processing_complete_date', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->processing_complete_date]);
                      echo $this->Form->control('po_recived', ['type' => 'hidden', 'class' => 'form-control', 'label' => false, 'value' => $order->po_recived]); */
                    ?>
                    <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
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
                        <div></div>
                    </div>
                </div>
                <div class="form-group" id="overwrite_mark" style="<?php echo $style?>">
                    <label class="col-lg-4 control-label">Overwrite Existing Lot Recipes</label>
                    <div class="col-lg-6 show_image" style="text-align: left">
                        <label class="custom-check">   <input type="checkbox" name="overwrited" id="overwrite" checked><span></span></label>
                        <label id="image_type_error" class="error" style="display:none;"></label>
                        <div></div>
                    </div>
                </div>
                 <?php echo $this->Form->control('regenrate', ['required' => false, 'type' => 'hidden', 'value' => 0, 'label' => false, 'id' => 'regenrate_classified']); ?>
                <?php echo $this->Form->control('orderidval', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'orderidval']); ?>
            </div>
            <div class="modal-footer">
                <span id="lotforcsv"></span>
                <span id="existingrecipes"></span>
                <span id="checkedinputs"></span>
                <?php echo $this->Form->button($this->Custom->getLangSettings('REORDER_SUBMIT_CSV_BUTTON', $langarray), ['class' => 'btn btn-primary submit_csv', 'id' => 'submit','page'=>'edit','onclick' => "uploadcsv(this);",'title' =>  $this->Custom->getLangSettings('REORDER_SUBMIT_CSV_BUTTON', $helptextlangarray)]); ?>

            </div>
            <?= $this->Form->end() ?>
        </div>

    </div>

</div>
<?= $this->Html->script('jquery.validate.js') ?>
<script>

        $(document).ready(function(){
            $('.chosen-select-tags').chosen({width: "100%",search_contains:true});
            // $('#site-id').change();
        })
    $(document).on('keyup','textarea',function(){
        var key = window.event.keyCode;
        if (key === 13) {
            $(this).val($(this).val() + "\n");
        }
        

//        var maxLen = parseInt($(this).attr('maxlength'));
//
//        if(isNaN(maxLen)){
//            return false;
//        } else {
//            var enterChar = $(this).val().length;
//
//            if(enterChar < maxLen){
//                if (key === 13) {
//                    $(this).val($(this).val() + "\n");
//                }
//            }
//
//            $('#charNum').html((maxLen - enterChar)+' characters Remaning.');
//            return false;
//        }
    });
    var previous_siteid;
    $(document).on('focus','#site-id',function(){
        previous_siteid = this.value;
    })

    $(document).on('change','#site-id',function(){
        var lotCount = $('.tableActionBar').length;
        var order_id = "<?php echo $order['id'];?>";
        var selected = $(this).val();
        var japan_id = $('#japan_id').val();
        var imec_id = $('#imec_id').val();
        var project_code_required = $('#project_code_required').val();
        var res = japan_id.split(",");
        var res_imec = imec_id.split(",");
        $('#siteactualval').val(selected);

        $.ajax({ 
            method: "POST",
            dataType:'json',
            url: base_url + "/admin/orders/GetTags/"+selected +"/"+ order_id,         
            success: function(data) {
                $('.chosen-select-tags').html('').trigger("chosen:updated");
                $('.chosen-select-tags').html(data.html).trigger("chosen:updated");
                $('.duplicate_order_id').html('').trigger("chosen:updated");
                $('.duplicate_order_id').html(data.htmll).trigger("chosen:updated");
                //$('#existing_flow').html('').trigger("chosen:updated");
                //$('#existing_flow').html(data.htmll).trigger("chosen:updated");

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
                            $('.api-loading').show();
                            var layout = $('#calc_layout').val();
                            var page = 'redo';
                            $.ajax({
                            type: "post",
                            url:  base_url + "/admin/orders/addLotHtmlUndo",
                            data: 'order_id=' + order_id + '&page='+page + '&layout=' + layout  +'&' + 'selectedSites=' + selected,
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
               
                $('.th_imec').show()
                $('.th_not_imec').hide()
                $('#slotEnableDisable_1').prop('disabled', true);
                $('#slotEnableDisable_25').prop('disabled', true);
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
                                $('.api-loading').show();
                                 var page = $('#pagetype').val();
                                var layout = $('#calc_layout').val();
                                $.ajax({
                                type: "post",
                                url:  base_url + "/admin/orders/addLotHtmlUndo",
                                data: 'order_id=' + order_id +'&page='+page + '&layout=' + layout  +'&' + 'selectedSites=' + selected,
                                    success: function (data) {
                                        $('#orderGraphicsContainerDiv').html('');
                                        $('#orderGraphicsContainerDiv').html(data);
                                        $('.api-loading').hide();
                                        $('.th_imec').hide()
                                        $('.th_not_imec').show()
                                        $('.reset_euv_time').hide()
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
            if(value == selected){
                //$('.wafer_type_visibility').hide();
                //$('.wafer_provided_by_visibility').hide();
                $(".shipping_from").hide();
                $(".itdnumber").show();
                $(".dept_code").show();
                var status = $('.order_status').val();
                // order seq work commented for live
                if(!(status == "draft_order" || status == "pending_wafer_service_approval")) {
                 //   alert("test");
                $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/updateOrderSequence/" + order_id,
                        data: {str: "get_order_sequence"},
                        success: function (data) {
                            if(data){
                                $(".order_sequence").show();
                                $("#order_seq").val(data);
                            }
                        }
                    });
                } 
                //$('#dept-code').attr('required', 'required');
                
                //$('.project_number_id').hide();
                //$('#project-number').removeAttr('required');
                
                //  if(project_code_required == 0){
                // $('.project_number_id').show();
                // $('#project-number').attr('required', 'required');
                // }
                
                
                return false;
            }else{
                //$('.project_number_id').hide();
                //$('#project-number').removeAttr('required');
                $(".itdnumber").hide();
                $(".order_sequence").hide(); 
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
    }).trigger('change');
    window.confirm = function(message) {

        //console.log(message);
        //console.log(this.document.activeElement.href);
        //console.log(this.document.activeElement.outerHTML);
        var html = this.document.activeElement.outerHTML;
        var link = this.document.activeElement.href;
        var finale = false;
        var returnVal = false;

        swal({
            text: message,
            icon: 'info',
            type: 'warning',
            buttons: true,
        })
        .then(function(willChange){
            if(willChange){
                window.location.assign(link);
            }
        });
    };
    $(document).ready(function() {
        $(window).keydown(function(event){
            if(event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
    //    $('#user_session_id').trigger('change')
    });
    $('#existing_flow').on('change',function(){
            var order_id = $(this).val();
            var siteid = $('#site-id').val();
            var imec_id = $('#imec_id').val();
            var res_imec = imec_id.split(",");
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
                            url: base_url + "/admin/orders/existingflow/" + order_id+"/<?=$order->id;?>",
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
        
        $('#req_id').on('change',function(){
            var order_id = $(this).val();
            var orderclass = "<?php echo $orderclass; ?>";
            var siteid = $('#site-id').val();
            var imec_id = $('#imec_id').val();
            var res_imec = imec_id.split(",");
            if($('#checkstatuscurrent').val() == 'pending_wafer_service_approval'){
            if(order_id){
                swal({
                    text: "Are you sure to change the existing flow of order?",
                    icon: "info",
                    buttons: true,
                })
                .then(function(willChange){
                    if (willChange) {
                        $('.api-loading').show();
                        $.ajax({
                            method: "POST",
                            url: base_url + "/admin/orders/previousexistingflow/" + order_id+"/<?=$order->id;?>",
                         //   url: base_url + "/admin/orders/existingflow/" + order_id+"/",
                            data: '',
                            async: false,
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

                                    
                                    //alert('Order Flow Assigned Successfully!');
                                }else{
                                    
                                    //alert('Unable To Process Your Request!');
                                } 
                                $.ajax({
                                    type: "post",
                                    url: base_url + "/admin/orders/ajax-get-prev-order-info",
                                    data: { order_id: order_id,orderclass: orderclass },
                                    dataType: 'json',
                                    success: function (data1) {
                                       if (data1) {
                                           $('.api-loading').hide();
                                          // alert('ho');
                                           console.log(data1.engghtml);
                                         //  alert(data1.engghtml);
                                           $('.engineer_class').html(data1.engghtml);
                                           $(".chosen-select-tags").val(data1.tagshtml).trigger("chosen:updated");
                                           swal({
                                                text: "Previous Order Flow Assigned Successfully!",
                                                icon: "success",
                                            });

                                        } else {
                                          swal({
                                                text: "Unable To Process Your Request!",
                                                icon: "warning",
                                            });
                                        }
                                    },
                                    error: function (jqXHR, textStatus, errorThrown) {

                                    }
                                });
                            }

                        });
                    } 
                });
            }
        }
        else {
              swal({
                text: "You can only change on Pending Wafer Service Approval status",
                icon: "info",
                });
                return false;
            }            
        });
    function uploadcsv(e){
        var selectedsite = $("#site-id").val();
        var overwrite = $('#overwrite').is(':checked'); 
        var page = $(e).attr('page');
        var imec_id = $('#imec_id').val();
        var res_imec = imec_id.split(",");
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
            if(typeoffile == 0){
                // if (csv_type[1] !== "csv" && csv_type[1] !== "vnd.ms-excel" && csv_type[1] !== "html") {
                if (csv_type[1] !== "csv" && csv_type[1] !== "html") {
                    swal({
                        text: "Invalid Format. Allowed Format: CSV",
                        icon: "warning",
                    });
                    return false;
                }
                else if(size > 10000  ){
                    swal({
                        text: "Invalid CSV Size. CSV size must be less than 10 MB",
                        icon: "warning",
                    });
                    return false;
                }
                else {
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
                            if (data['status'] == "error")
                            {
                                swal({
                                    text: "Unable to find Recipe, Check line " + data['line'] +".",
                                    icon: "warning",
                                });
                                return false;
                            } else
                            {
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
                            if (data['status'] == "error")
                            {
                                swal({
                                    text: "Unable to find Recipe, Check line " + data['line'] +".",
                                    icon: "warning",
                                });
                                return false;
                            } else
                            {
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
    $().ready(function () {
        
        jQuery.validator.addMethod("nameRegex", function(value, element) {            
            if($("#wafer-provided-by").val() != "0"){                
                return value;  
            }
            return true; 
        }, "Please select wafer typesssss.");
        jQuery.validator.addMethod("alphanumeric", function(value, element) {
            //   /^[\w.]+$/i
            return this.optional(element) || /^[a-z0-9 ]*$/i.test(value);
        }, "Please insert only Letters and numbers.");
        jQuery.validator.addMethod("nameRegex1", function(value, element) {    
            var checked = $('#proxy_req_check').is(':checked');        
            if(checked){                
                return value;  
            }
            return true; 
        }, "Please select proxy requestor.");
         jQuery.validator.addMethod("regexMatch", function(value, element) {
            //   /^[\w.]+$/i
            var selected = $(".project_number_type").val();
            console.log(selected);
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
                        //return ($("#site-id").val() != "2");
                    }
                },
                project_number:{
                    normalizer: function(value){
                        return $.trim(value);
                    },
                    regexMatch: function (element) {
                        var selected = $(".project_number_type").val();
                        console.log(selected);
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
                    //alphanumeric: true
                },
                proxy_requestor: {  
                    nameRegex1:function (element) {
                       return true;
//                       
                    }

                },
//                wafer_type: {
//                    //required: true,
//                    nameRegex: true,                    
//                },
                //shipping_to: "required",
                shipping_to: {
                    required: true,                    
                    normalizer: function(value) {  
                        return $.trim(value);
                    }
                },
                redo_reason: {
                    required: true,                    
                    normalizer: function(value) {  
                        return $.trim(value);
                    }
                },
                redo_request_id: {
                    required: true,                    
                    normalizer: function(value) {  
                        return $.trim(value);
                    }
                },
                //file: "required",
                /*committed_delivery_date: {
                   required: true
                },*/

            },
            messages: {
                program: "Please insert order title.",
                project_number: {
                    required: "Please insert project number.",
                    alphanumeric: "Please insert only Letters and numbers."
                },
                wafer_type: "Please select wafer type.",
                shipping_to: "Please insert shipping address.",
                redo_request_id: "Please insert redo request id.",
                redo_reason: "Please insert redo reason.",
                file: "Please upload structure image.",
                dept_code: {
                    required: "Please insert department code.",
                    //alphanumeric: "Please insert only Letters and numbers."
                },
                proxy_requestor: "Please insert proxy requestor.",
                //committed_delivery_date: "Please select committed date",
                              
            },
            errorPlacement: function(error, element) {
                // Add the `help-block` class to the error element
                //error.addClass("help-block");
                 if (element.attr("name") === "proxy_requestor") {
                    error.insertAfter(('#proxy_requestor_chosen'))
                } else {
                    error.insertAfter(element);
                }
            },
        });
    });
    
    
    var removeButtonHTML = '&nbsp;<button type="button" class="btn btn-info btn-xs removeLotbtn" ><?= $this->Custom->getLangSettings('ORDER_REMOVE_LOT_TEXT', $langarray) ?></button></div></div>';
    $(document).ready(function () {
        $(document).on('click','.uploadcsv',function(){
            var lotnumber = $(this).parent().parent().find('.lotNumber').html();
            var unchecked = [];
            for ($i = 1; $i <= 25; $i++)
            {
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
        
        $("#wafer-provided-by").on("change", function () {
            if ($(this).val() == 0)
            {
                $(".wafer_type_visibility").hide();
                //$(".coatcheck").show();
                $(".shipping_from").show();
                $(".shipping_to").show();
            } else
            {
                $(".wafer_type_visibility").show();
                //$(".coatcheck").hide();
                 $(".shipping_from").hide();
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
        // alert(image.name);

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

    $(document).on("click",".remove_image",function(){
         $(document).find(".image_name").html('');
        $(document).find(".select_image").html("Select file");
        $(document).find("input[type=file]").val('');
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
    $(document).on("click",".boxtext",function(event){        
        //console.log('hey');
        $main = $(this);
        $(this).hide(500);
        //$(this).prop('disabled', true);
        $data = $(this).closest('td').next('td').find('.note-input-box').val();
        $(this).closest('td').next('td').find('.recipe-help-tip').hide(500);
        if($data == 0){
            $data = '';
        }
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
    
    $(document).on('change','.note-input-box:input',function(){
        $data = $(this).val();       
        $(this).closest('tr').find('.recipe-input-box').val('');
        $(this).closest('td').find('.showDependentClass').text('');
        $(this).closest('td').find('.showDependentClass').show();
        $(this).prop("type", "hidden");
        $(this).siblings('.emptyrecipe').remove('');
        $(this).siblings('.recipe-help-tip').remove('');
        //$(this).closest('tr').find('td:eq(1)').html($data);
        $text = $(this).closest('tr').find('.SuggestNote').text();
        $(this).closest('tr').find('.SuggestNote').show();
        $(this).closest('tr').find('.SuggestNote').text($data);
        $(this).closest('tr').find('.tool-cost').val(00);
        $(this).closest('tr').find('.tool_hex_id').html('');
        $(this).closest('tr').find('#tool-cost-total').html('');
        $(this).closest('tr').find('.logicalRecipe').html('');
        createTables($(this));
    });
    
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
                
    });
    $(document).on('change','#user_session_id',function(){
        return false;
    // alert(userid);
    if ($(this).val() != ""){
        var dInput = $(this).val();
        var selected = $("#site-id").val();
        var japan_id = $('#japan_id').val();
        var res = japan_id.split(",");
     //   if(userid != dInput)
       // alert(dInput);
        $.ajax({
            type: "post",
            url: base_url + "/admin/orders/ajaxGetUserOrg",
            data: 'id=' + dInput,
            dataType: 'json',
            success: function (data) {
                if (data.response.approver_manager)  
                {
                    $('#approver-manager').val(data.response.approver_manager);
                } 
                else
                {
                    $('#approver-manager').val(""); 
                }
                if (data.response.project_code == "0") // project code required
                {
                   // alert(data);
                    $(".billback_div").show(); 
                    $('.billback_check').attr('checked', 'true');
                    $('.project_number_id').show();
                    $('#project_code_required').val(data.response.project_code);
                    $('#project-number').attr('required', 'required');
                    $(".dept_code").show(); 
                    //$('#dept-code').attr('required', 'required');
                }
                if (data.response.project_code == "1") // project code not required
                {
                    $(".billback_div").hide(); 
                    // $('.billback_check').removeAttr('checked');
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


var current_attent = '<?php echo $order->is_addentent_outsider; ?>'
    if(current_attent == '1'){
        $('.shipping_to_outseider').show();
        $('.shipping_to').hide();
    }else{
        $('.shipping_to_outseider').hide();
        $('.shipping_to').show();
    }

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


    $(document).on('click','.reset_euv_time',function(e){
        e.preventDefault();
        var order_id = '<?php echo $order->id; ?>';

        $.ajax({
            type: "post",
            url: base_url + "/admin/orders/getEuvTime/"+order_id,
            success: function (data) {
                $.each($.parseJSON(data), function(idx, obj) {
                    if(obj.imec_euv_time !== '' && obj.imec_euv_time != '0'){
                        $('#rec_'+obj.id).val(obj.imec_euv_time)
                    }
                    if(obj.imec_tem !== '' && obj.imec_tem != '0'){
                        $('#rec_'+obj.id).val(obj.imec_tem)
                    }
                });
                $('.tool_euv_time').change()
                $('.reset_euv_time').hide()
            }
        });
    });

    $(document).on('change','.tool_euv_time , .imec_tem_val',function(){
        $('.reset_euv_time').css('display','block')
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
                $('.lotTableContainer').find('tr').each(function() {
                    var count = 0;
                    var tool_name = $(this).find('.tool_name').text();
                    var process_duration_wafer = $(this).find('.process_duration_wafer').val();
                    if(tool_name == 'TR3400'){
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
                // if(count == 0){
                //     $('.lotTableContainer').find('tr').each(function() {
                //         var text= $(this).find('.showDependentClass').text();
                //         if(text === 'ComposeLot'){
                //             yesComposeLot = 1
                //             //var tr_parent  = $(this).parents('tr')
                //             $(this).find('.slotCheckbox').each(function() {
                //                 if($(this).is(":checked")){
                //                     count++
                //                 }
                //             })
                //         }
                //     })
                // }
           
                
                var wafer_counter_value_count = parseInt(count) * parseInt(wafer_counter_value)
                $('.wafer_counter_value').text(wafer_counter_value_count)
                var wafer_coute = wafer_counter_value_count / lot_turn_value
                $('.wafer_counter').text(wafer_coute.toFixed(3))
                
                if(yesComposeLot == 0){
                    var tr_parent  = $('.enable_disable').parents('tr')
                    tr_parent.find('.slotEnableDisable').each(function() {
                        if($(this).is(":checked")){
                            counts++
                        }
                    })
                    var dwafer_counter_value_count = parseInt(counts) * parseInt(wafer_counter_value)
                     $('.wafer_counter_value').text(dwafer_counter_value_count)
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
            var euv_time_static = '<?php echo $euv_time ?>';
            var static_val =  parseInt(euv_wafer_chekbox_static) * parseInt(euv_time_static) * parseFloat(process_duration_static);
            var tatol_tr = static_val;
            var l_t_value = 0;
            var total_recipe_euv_time = 0;  // new declaration
            var toolcostn = 0;          // set toolcostn to 0 as in add file
            var toolcost = 1;
            var imec_tem_tr = 0;
            var imec_tem_tr_total = 0;
            var lot_turn_value = $('#lot_turn_value').val()
            var euv_time = $('#euv_time').val()
            $('.orderWaferCost').hide();
            $('.lotTableContainer').find('tr').each(function() { //iteration over rows
                var tr_euv_checkbox = tr_lt_checkbox = 0;
                $(this).find('.slotCheckbox').each(function() { //iteration over checkboxes
                    if ($(this).is(':checked')) {
                           tr_euv_checkbox++;
                    }
                })
                // Fetch data from current row
                var tool_name = $(this).find('.tool_name').text();
                var recipe_name = $(this).find('.showDependentClass').text();
                var tool_cost = $(this).find('.tool-cost').val();
                var rec_site_id = $(this).find('.rec_site_id').val();


              //  if(rec_site_id == '3'){
                    if(tool_name == 'TR3400'){
                        if(tool_cost == 0){
                            $(this).find('.tool-cost').val('1'); // Setting tool cost to 1 if it is 0
                        }                  
                        $(this).find('.slotCheckbox').each(function() {
                            if ($(this).is(':checked')) {
                                    tr_lt_checkbox++; 
                            }
                        })
    
                        var tool_euv_time = $(this).find('.tool_euv_time').val();
                        if(tool_euv_time == ''){
                              // Calculating lot turn value if tool_euv_time is empty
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

                        }
                        var euv_time = $('#euv_time').val();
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
                    

                        $(this).find('.tool-cost-total').text(parseFloat(toolcost) + parseInt(total_lotturn1));

                        var imec_euv_time = $(this).find('.tool_euv_time').val()
                        var process_duration_wafer = $(this).find('.process_duration_wafer').val()
                        if(tool_euv_time){
                            tatol_tr += parseFloat(toolcost);
                            total_recipe_euv_time += recipe_euv_time;

                            // var imec_Text = parseFloat(tatol_tr.toFixed(2)) /  parseInt(euv_time);
                            tatol_tr = parseFloat(total_recipe_euv_time) * parseInt(euv_time);
                            $('.euvtime_total_div').html('EUV Time(<span>'+ total_recipe_euv_time.toFixed(2) +'</span>): €<span class="euvtime_total"> '+tatol_tr.toFixed(2)+'</span>')


                            // tatol_tr += parseFloat(toolcost) + parseInt(total_lotturn1)
                            // var imec_Text = parseFloat(tatol_tr.toFixed(2)) /  parseInt(euv_time);
                            // $('.euvtime_total_div').html('EUV Time(<span>'+ imec_Text.toFixed(2) +'</span>): €<span class="euvtime_total"> '+tatol_tr.toFixed(2)+'</span>')
                        }   

                    }else if(recipe_name == 'Manual TEM Sample Preparation' || recipe_name == 'ETM TEM Measurement GridLot'){
                        var imec_tem = $(this).find('.imec_tem_val').val()
                        if(imec_tem == ''){
                            $(this).find('.imec_tem_val').val('1.8')
                            imec_tem = '1.8';
                        }
                        var lot_turn_tem = $('#lot_turn_tem').val()
                       
                        var euv_time = $('#euv_time').val();
                        var toolcost = parseFloat(imec_tem) * parseInt(lot_turn_tem);

                        var tool_cost = $(this).find('.tool-cost').val();
                        var total_lotturn1 =  parseInt(tool_cost) * parseInt(lot_turn_value);
                        $(this).find('.tool-cost-total').text(parseFloat(toolcost) + parseInt(total_lotturn1));
                        imec_tem_tr += parseFloat(imec_tem);
                        var toolcosttotal = $(this).find('.tool-cost-total').text();
                        imec_tem_tr_total += parseInt(toolcosttotal);

                    }else{
                        if(tool_cost !== ''){ 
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
                        $('#site3').text(parseInt(toolcostn) * parseInt(lot_turn_value))
                    }

                })


                
                setTimeout(function(){
                      $('.euvtime_tem_div').html('TEM (<span>'+ imec_tem_tr.toFixed(2) +' LT</span>): €<span class="total_tem"> '+imec_tem_tr_total.toFixed(2)+'</span>')                                               

                    wafer_cost_lt = parseInt(($('.wafer_counter_value').text()) ? $('.wafer_counter_value').text() : 0) + parseInt(($('.euvtime_total').text()) ? $('.euvtime_total').text() : 0) +  parseInt(($('#site3').text()) ? $('#site3').text() : 0) +  parseInt(($('.total_tem').text()) ? $('.total_tem').text() : 0);  
                    $('.imec_total').html('IMEC Total: €<span>'+ wafer_cost_lt +'</span>');
                }, 1500); 
                lotTableContainerCount();

            });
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
            
            
                // $(document).ready(function (){
                //     setTimeout(function(){
                //         lotTableContainerCount()
                //         lotTableeuvtime()
                //       }, 500);    
                // })
            }else{
                $('.th_imec').hide()
                $('.th_not_imec').show()
            }
        })

    }
</script>
<?php //$this->element('Modal/add_recipe') ?>
<?= $this->element('Modal/add_recipe_new') ?>
