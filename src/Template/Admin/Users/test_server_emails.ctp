<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Department $department
 */
use Cake\Core\Configure;
 
?>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('TEST_SERVER_EMAILS_TITLE',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create($report, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <form method="get" class="form-horizontal">
                        <div class="row">
                            <input type="hidden" name="id" id="id" value="<?= $report['id']; ?>">
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group height-label"><label             class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('MONTHLY_REPORT_EMAILS',$langarray) ?><span class="star">*</span>
                                <?= $this->Custom->getLangSettings('MONTHLY_REPORT_EMAILS', $textlangarray) ?>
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
                                                <div class="appendparam orderminus"><input type="email" readonly name="stakeholderss[]" class="stakeholdersAdded" placeholder=" Ex: admin@tel.com" value="<?php echo $sholders[$start]; ?>">
                                                <i class="fa fa-times minusrow" aria-hidden="true" title="Remove Email Id"></i>
                                                </div>
                                                <?php } } ?>
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                             
                             
                              
                        </div>
                        <div class=" text-left m-t-sm">
                         <?php //echo $this->Html->link($this->Custom->getLangSettings('COMMON_CANCEL',$langarray), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                         <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_UPDATE',$langarray), ['class' => 'btn btn-primary']); ?>
                        </div>
                       <?= $this->Form->end() ?>
                </div>
            </div>
         </div>
    </div>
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
</script>