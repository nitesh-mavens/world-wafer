<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Department $department
 */
use Cake\Core\Configure;
$date_for_monthly_report = Configure::read('date_for_monthly_report');
//$i = 28;
$date_for_monthly_report = array();
for($i = 1;$i<= 28;$i++){
    $date_for_monthly_report[$i] = $i;
}
?>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('MONTHLY_BILLBACK_REPORT_MANAGE',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create($report, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <form method="get" class="form-horizontal">
                        <div class="row">
                            <input type="hidden" name="id" id="id" value="<?= $report['id']; ?>">
                            <input type="hidden" name="report_type"  value="0">
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label"><label             class="col-lg-12 control-label"><?= $this->Custom->langSettings('MONTHLY_REPORT_EMAILS',$setlanguage) ?>
                                <!-- <span class="star">*</span> -->
                                <?= $this->Custom->langtextSettings('MONTHLY_REPORT_EMAILS', $setlanguage) ?>
                                </label>
                                    <div class="col-lg-12 orderslist">
                                        <div class="params_val-main stakes">
                                            <input type="email" name="stakeholderss[]" placeholder=" Ex: admin@tel.com" class="stakeemail stakeholders" value="">
                                            <div class="paramsnewadd">
                                                <i class="fa fa-plus extraparams" aria-hidden="true" title="Add New Email Id"></i> 
                                            </div>
                                            <div class="appendtext">
                                                <?php if(!empty($report['email'])) {
                                                $total_stakes = count(explode(",",$report['email']));
                                                $sholders = explode(",",$report['email']);
                                                 for($start=0;$start<$total_stakes;$start++){
                                                ?>  
                                                <div class="billback appendparam orderminus"><input type="email" readonly name="stakeholderss[]" class="stakeholdersAdded" placeholder=" Ex: admin@tel.com" value="<?php echo $sholders[$start]; ?>">
                                                <i class="fa fa-times minusrow" aria-hidden="true" title="Remove Email Id"></i>
                                                </div>
                                                <?php } } ?>
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('MONTHLY_REPORT_DATE',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('MONTHLY_REPORT_DATE', $setlanguage) ?>
                            </label>
                            <div class="input-group date more-padd">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="" placeholder="Please Select" name="desired_date"></div>
                            </div>
                            </div> -->
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <?=$this->Form->control('date',['options' => $date_for_monthly_report,'class'=>'form-control','value'=> $report['date'], 'label'=>$this->Custom->langSettings('MONTHLY_REPORT_MANAGE_DAY',$setlanguage)])?>
                            </div>
                                <?php if($report['auto_send_email'] == 1){
                                 $checked = "checked";
                                 }
                                else {
                                $checked = "";
                                } ?>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('AUTO_SEND_MAIL_FIELD',$setlanguage) ?>
                                <?= $this->Custom->langtextSettings('AUTO_SEND_MAIL_FIELD', $setlanguage) ?>
                                </label>
                                    <div class="col-lg-12"><label class="custom-check"><input type="checkbox" <?php echo $checked ?> name="auto_send" id="auto_send" autocomplete = "false" ><span></span></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class=" text-right m-t-sm">
                         <?php //echo $this->Html->link($this->Custom->langSettings('COMMON_CANCEL',$setlanguage), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                         <?php if($view_only != 2){  echo $this->Form->button($this->Custom->langSettings('COMMON_UPDATE',$setlanguage), ['class' => 'btn btn-primary']); }?>
                        </div>
                       <?= $this->Form->end() ?>
                </div>
            </div>
         </div>
    </div>
    </div>
    <?php  ?>
    <div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('MONTHLY_NON_BILLBACK_REPORT_MANAGE',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create($report1, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <form method="get" class="form-horizontal">
                        <div class="row">
                            <input type="hidden" name="id" id="id" value="<?= $report1['id']; ?>">
                            <input type="hidden" name="report_type"  value="1">
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label"><label             class="col-lg-12 control-label"><?= $this->Custom->langSettings('MONTHLY_REPORT_EMAILS',$setlanguage) ?>
                                <!-- <span class="star">*</span> -->
                                <?= $this->Custom->langtextSettings('MONTHLY_REPORT_EMAILS', $setlanguage) ?>
                                </label>
                                    <div class="col-lg-12 orderslist1">
                                        <div class="params_val-main stakes">
                                            <input type="email" name="stakeholderss[]" placeholder=" Ex: admin@tel.com" class="stakeemail1 stakeholders" value="">
                                            <div class="paramsnewadd">
                                                <i class="fa fa-plus extraparams" aria-hidden="true" title="Add New Email Id"></i> 
                                            </div>
                                            <div class="appendtext">
                                                <?php if(!empty($report1['email'])) {
                                                $total_stakes = count(explode(",",$report1['email']));
                                                $sholders = explode(",",$report1['email']);
                                                 for($start=0;$start<$total_stakes;$start++){
                                                ?>  
                                                <div class="nonbillback appendparam orderminus"><input type="email" readonly name="stakeholderss[]" class="stakeholdersAdded" placeholder=" Ex: admin@tel.com" value="<?php echo $sholders[$start]; ?>">
                                                <i class="fa fa-times minusrow" aria-hidden="true" title="Remove Email Id"></i>
                                                </div>
                                                <?php } } ?>
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('MONTHLY_REPORT_DATE',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('MONTHLY_REPORT_DATE', $setlanguage) ?>
                            </label>
                            <div class="input-group date more-padd">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="" placeholder="Please Select" name="desired_date"></div>
                            </div>
                            </div> -->
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <?=$this->Form->control('date',['options' => $date_for_monthly_report,'class'=>'form-control','value'=> $report1['date'], 'label'=>$this->Custom->langSettings('MONTHLY_REPORT_MANAGE_DAY',$setlanguage)])?>
                            </div>
                                <?php if($report1['auto_send_email'] == 1){
                                 $checked = "checked";
                                 }
                                else {
                                $checked = "";
                                } ?>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('AUTO_SEND_MAIL_FIELD',$setlanguage) ?>
                                <?= $this->Custom->langtextSettings('AUTO_SEND_MAIL_FIELD', $setlanguage) ?>
                                </label>
                                    <div class="col-lg-12"><label class="custom-check"><input type="checkbox" <?php echo $checked ?> name="auto_send" id="auto_send" autocomplete = "false" ><span></span></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class=" text-right m-t-sm">
                         <?php //echo $this->Html->link($this->Custom->langSettings('COMMON_CANCEL',$setlanguage), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                         <?php if($view_only != 2){  echo $this->Form->button($this->Custom->langSettings('COMMON_UPDATE',$setlanguage), ['class' => 'btn btn-primary']); }?>
                        </div>
                       <?= $this->Form->end() ?>
                </div>
            </div>
         </div>
    </div>
    </div> 
 <?php  ?>  
   <?php  ?>
    <div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('MONTHLY_SITE_REPORT_MANAGE',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create($report1, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <form method="get" class="form-horizontal">
                    <div class = "row">
                    <div class="col-lg-3 search-box-height">
                            <div class="form-group height-label">
                                <label class="col-lg-12 control-label"><?= $this->Custom->langSettings('SITE_NAME_FIELD_TYPE',$setlanguage) ?>
                                <?= $this->Custom->langtextSettings('SITE_NAME_FIELD_TYPE', $setlanguage) ?>
                                </label>
                                <div class="col-lg-12 ">
                                 <?php echo $this->Form->control('site_id', ['required'=>false,'options'=>$sites,'class' => 'chosen-select sites', 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                            </div>
                            </div>
                        </div>
                    </div><br>
                        <div class="row reportData">
                           <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('MONTHLY_REPORT_EMAILS',$setlanguage) ?>
                                <!-- <span class="star">*</span> -->
                                <?= $this->Custom->langtextSettings('MONTHLY_REPORT_EMAILS', $setlanguage) ?>
                                </label>
                                    <div class="col-lg-12 orderslist3">
                                        <div class="params_val-main stakes">
                                            <input type="email" name="stakeholderss[]" placeholder=" Ex: admin@tel.com" class="stakeemail3 stakeholders" value="">
                                            <div class="paramsnewadd">
                                                <i class="fa fa-plus extraparams" aria-hidden="true" title="Add New Email Id"></i> 
                                            </div>
                                            <div class="appendtext">
                                                <?php if(!empty($reportSite['email'])) {
                                                $total_stakes = count(explode(",",$reportSite['email']));
                                                $sholders = explode(",",$reportSite['email']);
                                                 for($start=0;$start<$total_stakes;$start++){
                                                ?>  
                                                <div class="sitewise appendparam orderminus"><input type="email" readonly name="stakeholderss[]" class="stakeholdersAdded" placeholder=" Ex: admin@tel.com" value="<?php echo $sholders[$start]; ?>">
                                                <i class="fa fa-times minusrow" aria-hidden="true" title="Remove Email Id"></i>
                                                </div>
                                                <?php } } ?>
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('MONTHLY_REPORT_DATE',$setlanguage) ?><span class="star">*</span>
                            <?= $this->Custom->langtextSettings('MONTHLY_REPORT_DATE', $setlanguage) ?>
                            </label>
                            <div class="input-group date more-padd">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="" placeholder="Please Select" name="desired_date"></div>
                            </div>
                            </div> -->
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('MONTHLY_REPORT_MANAGE_DAY',$setlanguage) ?>
                                    <?= $this->Custom->langtextSettings('MONTHLY_REPORT_MANAGE_DAY', $setlanguage) ?>
                                    </label>
                                    <div class="col-lg-12 date_html">
                                        <select class="form-control" value="<?php $reportSite['date'] ?>" name = "date">
                                        <?php foreach($date_for_monthly_report as $values) { 
                                        $selected = ($values == $reportSite['date']) ? "selected" : ""; ?>
                                        <option <?= $selected ?> value="<?= $values ?>"> <?=$values ?> </option>;
                                        <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                                <?php if($reportSite['auto_send_email'] == 1){
                                 $checked = "checked";
                                 }
                                else {
                                $checked = "";
                                } ?>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->langSettings('AUTO_SEND_MAIL_FIELD',$setlanguage) ?>
                                <?= $this->Custom->langtextSettings('AUTO_SEND_MAIL_FIELD', $setlanguage) ?>
                                </label>
                                    <div class="col-lg-12 auto_send_html"><label class="custom-check"><input type="checkbox" <?php echo $checked ?> name="auto_send" id="auto_send" autocomplete = "false" ><span></span></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class=" text-right m-t-sm">
                         <?php //echo $this->Html->link($this->Custom->langSettings('COMMON_CANCEL',$setlanguage), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                         <?php if($view_only != 2){  echo $this->Form->button($this->Custom->langSettings('COMMON_UPDATE',$setlanguage), ['class' => 'btn btn-primary']); }?>
                        </div>
                       <?= $this->Form->end() ?>
                </div>
            </div>
         </div>
    </div>
    </div> 
 <?php  ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script>
    $(document).on('submit','#commentForm',function(e){
        //$("#commentForm").submit(function(e){
        var data = $(".stakeholdersAdded").val();
        console.log(data);
        if(data === undefined){
            swal({
                text: "Please add email address.",
                icon: "warning",
            });
            return false;
        }
        
    });
    $(function(){
        var array = ["26","28","30"]
        
        
        $('.datepicker').datepicker({
            format : 'dd',
            beforeShowDay: function(date){
                var string = jQuery.datepicker.formatDate('dd', date);
                //console.log(string);
                
                return [$.inArray(string, array) == -1];
            }
            //startDate : new Date()
        })
    });
    
    $("#commentForm").validate({
            rules: {
                date: {
                    required: true,
                }
            },
            messages: {
                date: "Please select date.",               
                              
            }
        });
    $(document).on('change', '#site-id', function () {
    var selected = $(this).val();
    $.ajax({
        type: "post",
        url: base_url + "/admin/orders/ajaxGetMonthlyReportData",
        data: 'id=' + selected,
        dataType: 'json',
        success: function (data) {
            if (data.msg == 'Success') {
                $(".orderslist3").html(data.orderslist3_html);
                $(".auto_send_html").html(data.auto_send_html);
                $(".date_html").html(data.date_html);
            }
        }
    });
    
});
</script>