<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $swSampleRequest
 */
use Cake\Core\Configure;

?>

<style>
    .engineerinchargechk{display:none;}
    .samplestatus{display:none;}
    .control-label{padding-top : 5% !important;}
</style>

<div class="row">
    <div class="col-lg-6 col-sm-12 ui-sortable">
        <div class="view-top-left">
            <div class="row">
            <?php echo $this->Form->control('processingsample_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control sampleid', 'value' => $swSampleRequest['id'], 'label' => false, 'id' => 'processingsample_id']); ?>
                <div class="col-lg-6 col-md-12">
                    <div class="form-group">
                        <h5 class="order-detail-mrgn"><?= $this->Custom->getLangSettings('SW_CHECK_SAMPLE_REQUEST_STATUS', $langarray) ?></h5>
                        <div class="my-pending-order">

                            <span class="label statusorderlabel label-pending chksamplestatus"><i class="fa fa-check"></i>&nbsp; <?= h($this->Custom->modify($samplestatus)) ?></span>

                        </div><!--end of my-pending-order-->
                    </div><!-- end of form-group -->
                </div><!--end of col-lg-6-->

                <div class="col-lg-6 col-md-12">
                    <div class="form-group">
                        <h5 class="order-detail-mrgn"><?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE', $langarray) ?></h5>
                        <div class="my-pending-order">

                            <span class="label statusorderlabel label-pending chkengineerincharge"><i class="fa fa-check"></i>&nbsp; <?= h($this->Custom->modify($enginner_name)) ?></span>

                        </div><!--end of my-pending-order-->
                    </div><!-- end of form-group -->
                </div><!--end of col-lg-6-->

            </div><!--end of row-->
        </div><!--end of view-top-left-->
    </div><!--end of col-lg-6 -->
</div><!-- end of row-->
<!-- view -->
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                        <h5><?= $this->Custom->getLangSettings('SW_EDIT_TITLE', $langarray) ?><small></small></h5>
                </div><!--end of ibox-title-->
                <div class="ibox-content">
                    <div class="row">
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">

                                <label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('SW_SAMPLE_REQUEST_ID',$langarray) ?><span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('SW_SAMPLE_REQUEST_ID', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?= $this->Form->control('sample_requestid', ['required' => 'true','class' => 'form-control', 'label' => false,'autocomplete' => 'off','readonly' => true, 'value' => $swSampleRequest->sample_requestid]); ?></div>

                            </div>
                    </div>

                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">

                                <label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('SW_PROJECT_NAME',$langarray) ?><span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('SW_PROJECT_NAME', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?= $this->Form->control('project_name', ['required' => 'true','class' => 'form-control', 'label' => false,'autocomplete' => 'off','value' => $swSampleRequest->project_name,'readonly' => true]); ?></div>

                            </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">

                                <label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('SW_GROUP',$langarray) ?>
                                    <?= $this->Custom->getLangSettings('SW_GROUP', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?= $this->Form->control('group_no', ['required' => 'true','class' => 'form-control', 'label' => false,'autocomplete' => 'off','value' => $swSampleRequest->group_no,'readonly' => true]); ?></div>

                            </div>
                        </div>
                        <!--Version minor visible to sample_engineer only-->
                        <?php if(in_array($user_main_role_id, Configure::read('version_minor_access'))){ ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label">

                                <label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('SW_VERSION',$langarray) ?>
                                    <?= $this->Custom->getLangSettings('SW_VERSION', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?= $this->Form->control('version_no', ['required' => 'true','class' => 'form-control', 'label' => false,'autocomplete' => 'off','value' => $swSampleRequest->version_no,'readonly' => true]); ?></div>

                            </div>
                        </div>
                        <?php } ?>
                    <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('SW_SCHEMATIC',$langarray) ?>
                                    <?= $this->Custom->getLangSettings('SW_SCHEMATIC', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12">
                                    <div class="file-up">
                                        <?= $this->Form->control('schematic', ['required' => false,'id' => 'get_image','type' => 'file', 'class' => 'form-control get_image', 'label' => false,'style' => 'display:none;']);?>
                                        <span class="btn btn-default select_image">Select file</span>
                                        <span class="image_name"></span>
                                        <?php
                                            
                                                if (!empty($swSampleRequest->schematic)) {
                                                    $filename = $swSampleRequest->schematic;
                                                    $filename = WWW_ROOT . 'schematic/' . $filename;
                                                    if(file_exists($filename)){
                                                        echo $this->Html->link('<i class="fa fa-download my-icon-download">' . h($swSampleRequest->schematic) . '</i>', ['controller' => 'SwSampleRequests', 'action' => 'download', '?' => array('document' => $swSampleRequest->schematic,'id' => $swSampleRequest->id )], ['escape' => false, 'title' => 'Download']);
                                                    }
                                                    }
                                            

                                        ?>
                                    </div>
                                    <img id="uploadingimg" src="#" width="150" alt="your image" style="display:none;"/>
                                </div>

                            </div>
                        </div> -->
                        <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label">
                                    <?= $this->Custom->getLangSettings('SW_SCHEMATIC',$langarray) ?><span class="star">*</span>
                                    <?= $this->Custom->getLangSettings('SW_SCHEMATIC', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12">
                                    <div class="file-up">
                                        <span class="image_name"><?= $swSampleRequest->schematic; ?></span>
                                    </div>
                                </div>

                            </div>
                        </div> -->

                        <!--Display sample for when user is not internal_registrant(id=13) -->
                        <?php if($user_main_role_id != 13): ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SW_SAMPLE_FOR', $langarray)  ?>
                                <?= $this->Custom->getLangSettings('SW_SAMPLE_FOR', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('sample_for', ['id' => 'sample_for', 'options' => $samplefor, 'class' => 'chosen-select form-control', 'label' => false, 'required' => false, 'value' => $swSampleRequest->sample_for,'disabled' => true]); ?></div>

                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('BUSINESS_UNITE_BU', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('business_unit', ['class' => 'form-control', 'required'=>true, 'label' => false, 'options'=> $bu_unit ,'value' => $swSampleRequest->business_unit,'disabled' => true,'empty'=>$this->Custom->getLangSettings('SELECT_BUSINESS_UNITE_BU', $langarray)]); ?></div>

                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SW_SAMPLE_REQUEST_DESCRIPTION', $langarray) ?>
                            	<?= $this->Custom->getLangSettings('SW_SAMPLE_REQUEST_DESCRIPTION', $textlangarray) ?>
			                    </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('description', ['class' => 'form-control', 'type'=>'textarea', 'label' => false, 'value' => $swSampleRequest->description, 'style'=>'resize: vertical;','readonly' => true]); ?></div>

                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('confidential_level', ['class' => 'form-control', 'required'=>true, 'label' => false, 'options'=>array(0 => 'Private', 1 => 'Public'),'disabled' => true]); ?></div>

                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('expedite_flag', ['options' => array(0 => 'NO', 1 => 'YES'), 'class' => 'form-control', 'label' => false,'disabled' => true]); ?></div>

                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SW_SPECIFICATIONS', $langarray) ?>
                            	<?= $this->Custom->getLangSettings('SW_SPECIFICATIONS', $textlangarray) ?>
			                    </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('specifications', ['class' => 'form-control', 'type'=>'textarea', 'label' => false, 'value' => $swSampleRequest->specifications,'style'=>'resize: vertical;','readonly' => true]); ?></div>

                            </div>
                        </div>

                        <?php if(in_array($user_main_role_id, Configure::read('sw_roles'))): ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_type', ['required' => false,'options' => $wafer_type, 'class' => 'form-control', 'label' => false, 'empty' => 'Please Select','value' => $swSampleRequest->wafer_type , 'disabled' => true]); ?></div>

                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="col-md-4 col-sm-6 col-xs-12 wafer_type_visibility">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('wafer_count', ['required' => false,'class' => 'form-control', 'label' => false,'readonly' => true,'value' => $swSampleRequest->wafer_count ]); ?></div>

                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12 shipping_to">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SW_SHIPPING_ADDRESS', $langarray) ?>
                                <?= $this->Custom->getLangSettings('SW_SHIPPING_ADDRESS', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12"><?php echo $this->Form->control('shipping_address', ['required' => false,'type' => 'textarea', 'value' => $swSampleRequest->shipping_address,'class' => 'form-control', 'label' => false, 'style'=>'resize: vertical;','readonly' => true]); ?></div>

                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <?php
                                $originalDate = $swSampleRequest->desired_delivery_date;
                                if ($originalDate != "") {
                                    $newDate = date('Y-m-d', strtotime($originalDate));
                                } else {
                                    $newDate = "";
                                }
                            ?>
                            <div class="form-group height-label-1" id="data_1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE', $textlangarray) ?>
                                </label>

                                <div class="input-group date more-padd">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value= "<?php echo $newDate; ?>"  placeholder="Please Select" name="desired_delivery_date" disabled></div>

                            </div>
                        </div>
                        <!--Display estimate delivery date when user is not internal_registrant(id=13) -->
                        <?php if($user_main_role_id != 13): ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <?php
                                $originalDate = $swSampleRequest->estimated_delivery_date;
                                if ($originalDate != "") {
                                    $newDate = date('Y-m-d', strtotime($originalDate));
                                } else {
                                    $newDate = "";
                                }
                            ?>
                            <div class="form-group height-label-1" id="data_1">

                                <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SW_ESTIMATED_DELIVERY_DATE', $langarray) ?>
                                <?= $this->Custom->getLangSettings('SW_ESTIMATED_DELIVERY_DATE', $textlangarray) ?>
                                </label>

                                <div class="input-group date more-padd">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value = "<?php echo $newDate; ?>" placeholder="Please Select" name="estimated_delivery_date" disabled></div>

                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label-1">

                                <label class="col-lg-12 control-label"> <?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $langarray) ?>
                                <?= $this->Custom->getLangSettings('ORDER_FIELD_STAKEHOLDERS', $textlangarray) ?>
                                </label>

                                <div class="col-lg-12 orderslist">
                                    <div class="params_val-main stakes">
                                         <input type="email" name="stakeholderss[]" placeholder=" Ex: admin@tel.com" class="stakeemail stakeholders" readonly>
                                    <!-- <div class="paramsnewadd">
                                        <i class="fa fa-plus extraparams" aria-hidden="true" title="Add New Stakeholder"></i>
                                    </div>--><div class="appendtext">
                                            <?php
                                            if(!empty($swSampleRequest->stakeholders)) {
                                                $total_stakes = count(explode(",",$swSampleRequest->stakeholders));
                                                $sholders = explode(",",$swSampleRequest->stakeholders);
                                                for($start=0;$start<$total_stakes;$start++){
                                                ?>
                                                    <div class="appendparam orderminus">
                                                        <input type="email" readonly name="stakeholderss[]" placeholder=" Ex: admin@tel.com" value="<?php echo $sholders[$start]; ?>">
                                                        <!-- <i class="fa fa-times minusrow" aria-hidden="true" title="Remove Stakeholder"></i>-->
                                                    </div>
                                                <?php }
                                            } ?>
                                    </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group height-label-1">
                                <div class="col-lg-12">
                                    <?php
                                        if(!isset($type[1])){
                                            if (!empty($swSampleRequest->schematic)) {
                                                $filename = $site_url . 'schematic/' .$swSampleRequest->schematic;
                                            if(file_exists(WWW_ROOT . 'schematic/' .$swSampleRequest->schematic)){
                                            echo '<img src="'.$filename.'" width="" class="lastimg">';
                                            }
                                            }
                                        }

                                    ?>
                                </div>
                            </div>
                        </div> -->
                    </div><!-- end of row-->
                </div><!-- end of ibox-content -->
            </div><!--end of ibox-->
        </div><!--end of col-lg-12-->
    </div><!--end of row-->
</div><!--end of wrapper-content-inner-->
