<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\BusinessUnit $businessUnit
 */
use Cake\Core\Configure;

?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('BUSINESS_EVU_TOOL_TITLE_ADD',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($businessLotTurn, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group height-label">
                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('LOT_TURN_BUSINESS_NAME',$langarray) ?><span class="star">*</span>
                            <?= $this->Custom->getLangSettings('LOT_TURN_BUSINESS_NAME', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('bu_id', ['required' => 'false','options' => $bu, 'id' => 'bu_id', 'class' => 'form-control', 'label' => false, 'required']); ?></div>
                        </div>
                        </div>


                        <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('LOT_TURN_START_FROM',$langarray) ?><span class="star">*</span>
                        <?= $this->Custom->getLangSettings('LOT_TURN_START_FROM', $textlangarray) ?>
                        <span class="star">*</span>
                    </label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('date_range', ['readonly', 'type'=>'text', 'id' => 'date_range', 'required'=>'false', 'id'=> 'date_range', 'class' => 'form-control', 'label' => false,'autocomplete' => 'off', 'required']); ?>
                              <input type="hidden" name="date_from" id="date_from" value=''>
                              <input type="hidden" name="date_to" id="date_to" value=''>
                            </div>
                        </div>
                        </div>


                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('BUSINESS_EVU_TOOL_TIME_HOURS',$langarray) ?>
                            <?= $this->Custom->getLangSettings('BUSINESS_EVU_TOOL_TIME_HOURS', $textlangarray) ?>
                            <span class="star">*</span>
                        </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('euv_tool_time_hours', 
                                ['type' => 'number','required'=>'false','class' => 'form-control', 'id'=> 'euv_tool_time_hours',  'label' => false,'autocomplete' => 'off' , 'required']); ?>
                            </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('BUSINESS_EVU_TOOL_TIME_COST',$langarray) ?>
                                <?= $this->Custom->getLangSettings('BUSINESS_EVU_TOOL_TIME_COST', $textlangarray) ?>
                            </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('euv_tool_time_cost', ['type' => 'number','required'=>'false','class' => 'form-control', 'id'=> 'euv_tool_time_cost', 'label' => false,'autocomplete' => 'off' ]); ?></div>
                        </div>
                        </div>
                  
              
                        
     <div class="col-md-12 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('BUSINESS_LOT_TURN_NOTES',$langarray) ?>
                        <?= $this->Custom->getLangSettings('BUSINESS_LOT_TURN_NOTES', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('note', ['type' => 'textarea','required'=>'false','class' => 'form-control', 'label' => false,'autocomplete' => 'off']); ?></div>
                        </div>
                        </div>
            
             
                 
                        </div>
                    

                            <div class=" text-right m-t-sm">
            <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_ORGANIZATION_CANCEL_BUTTON',$langarray), array('controller' => 'business-euv-tools', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('ADD_ORGANIZATION_CANCEL_BUTTON', $helptextlangarray)));?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('ADD_ORGANIZATION_BUTTON',$langarray), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangSettings('ADD_ORGANIZATION_BUTTON', $helptextlangarray)]); ?>
                            </div>
                        
                        <?= $this->Form->end() ?>


                </div>
            </div>
        </div></div>
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script>

       $(function(){

      setTimeout(function(){
           var buid = $('#bu_id').val();
            $.ajax({
                type: "post",
                url: base_url + "/admin/business-euv-tools/checkNewDates/"+buid,
                success: function (data) {
                    
                    var enblefrom = '<?php echo date('m-d-Y', strtotime($enabledatefrom)) ?>';
                    $('#date_range').daterangepicker({
                        timePicker: false,
                        autoUpdateInput: false,
                        minDate: data,
                        locale: {
                            cancelLabel: 'Clear',
                            format: 'M-DD-Y'
                        }
                    }).on('apply.daterangepicker', function (e, picker) {
                        var startDate = picker.startDate.format('YYYY-MM-DD');
                        var endDate = picker.endDate.format('YYYY-MM-DD');
                    
                        var rangedate_s = picker.startDate.format('MM-DD-YYYY');
                        var rangedate_e = picker.endDate.format('MM-DD-YYYY');

                        $("#date_range").val(rangedate_s +' - ' +rangedate_e);
                        $('#date_from').val(startDate);
                        $('#date_to').val(endDate);
                    
                    }).on('cancel.daterangepicker', function(ev, picker) {
                            $(this).val('')
                            $('#date_from').val('');
                            $('#date_to').val('');

                    });
                }
            });
        }, 1500);

        $(document).on("change","#bu_id",function (){
            var buid = $(this).val()
            $.ajax({
                type: "post",
                url: base_url + "/admin/business-euv-tools/checkNewDates/"+buid,
                success: function (data) {
                    $(".date_range" ).datepicker( "destroy" )

                    var enblefrom = '<?php echo date('m-d-Y', strtotime($enabledatefrom)) ?>';
                    $('#date_range').daterangepicker({
                        timePicker: false,
                        autoUpdateInput: false,
                        minDate: data,
                        locale: {
                            cancelLabel: 'Clear',
                            format: 'M-DD-Y'
                        }
                    }).on('apply.daterangepicker', function (e, picker) {
                        var startDate = picker.startDate.format('YYYY-MM-DD');
                        var endDate = picker.endDate.format('YYYY-MM-DD');
                    
                        var rangedate_s = picker.startDate.format('MM-DD-YYYY');
                        var rangedate_e = picker.endDate.format('MM-DD-YYYY');

                        $("#date_range").val(rangedate_s +' - ' +rangedate_e);
                        $('#date_from').val(startDate);
                        $('#date_to').val(endDate);
                    
                    }).on('cancel.daterangepicker', function(ev, picker) {
                            $(this).val('')
                            $('#date_from').val('');
                            $('#date_to').val('');

                    });
                }
            });
        })
        // validate signup form on keyup and submit
        $("#commentForm").validate({
            rules: {
				bu_id: {
                    required: true,
                },
				date_range: {
                    required: true,
                },
				euv_tool_time_hours: {
                    required: true,
                },
                                
			},
			messages: {
				bu_id:{
                    required: "Please Select BU.",
                    }, 
				date_range:{
                    required: "Please select a date range",
                    }, 
				euv_tool_time_hours:{
                    required: "Please Enter EUV Tool Time Hours",
                    } 
				
			}
        });
      
            var enblefrom = '<?php echo date('m-d-Y', strtotime($enabledatefrom)) ?>';
            
            $('#date_range').daterangepicker({
                timePicker: false,
                autoUpdateInput: false,
                minDate: enblefrom,
                locale: {
                    cancelLabel: 'Clear',
                    format: 'M-DD-Y'
                }
            }).on('apply.daterangepicker', function (e, picker) {
                var startDate = picker.startDate.format('YYYY-MM-DD');
                var endDate = picker.endDate.format('YYYY-MM-DD');
             
                var rangedate_s = picker.startDate.format('MM-DD-YYYY');
                var rangedate_e = picker.endDate.format('MM-DD-YYYY');

                $("#date_range").val(rangedate_s +' - ' +rangedate_e);
                $('#date_from').val(startDate);
                $('#date_to').val(endDate);
               
            }).on('cancel.daterangepicker', function(ev, picker) {
                    $(this).val('')
                    $('#date_from').val('');
                    $('#date_to').val('');

            });

    });

</script>