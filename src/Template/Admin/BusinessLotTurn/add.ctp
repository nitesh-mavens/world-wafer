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
                    <h5><?= $this->Custom->getLangSettings('ADD_BUSINESS_LOT_TURN',$langarray) ?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($businessLotTurn, ['class' => 'form-horizontal','id' => 'commentForm']) ?>
                    <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group height-label">
                    <label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('SELECT_BUSINESS_UNITE_BU',$langarray) ?><span class="star">*</span>
                            <?= $this->Custom->getLangSettings('SELECT_BUSINESS_UNITE_BU', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('bu_id', ['required' => 'false','options' => $bu, 'id' => 'bu_id', 'class' => 'form-control', 'label' => false, 'required']); ?></div>
                        </div>
                        </div>


                        <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('PR_SELECT_DATE',$langarray) ?><span class="star">*</span>
                        <?= $this->Custom->getLangSettings('PR_SELECT_DATE', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('date_range', ['readonly','type'=>'text', 'id' => 'date_range', 'required'=>'false', 'id'=> 'date_range', 'class' => 'form-control', 'label' => false,'autocomplete' => 'off', 'required']); ?>
                              <input type="hidden" name="date_from" id="date_from" value=''>
                              <input type="hidden" name="date_to" id="date_to" value=''>
                            </div>
                        </div>
                        </div>


                   <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('LOT_TURN_LOT_TURN',$langarray) ?>
                    <span class="star">*</span>
                        <?= $this->Custom->getLangSettings('LOT_TURN_LOT_TURN', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('lot_turn', ['required'=>'false','class' => 'form-control', 'id'=> 'lot_turn', 'label' => false,'autocomplete' => 'off' , 'required']); ?></div>
                        </div>
                        </div>
              <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('LOT_TURN_LOT_TURN_EUR',$langarray) ?>
                        <?= $this->Custom->getLangSettings('LOT_TURN_LOT_TURN_EUR', $textlangarray) ?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('lot_turn_eur', ['required'=>'false','class' => 'form-control', 'id'=> 'lot_turn_eur',  'label' => false,'autocomplete' => 'off']); ?></div>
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
                                <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_ORGANIZATION_CANCEL_BUTTON',$langarray), array('controller' => 'business-lot-turn', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('ADD_ORGANIZATION_CANCEL_BUTTON', $helptextlangarray)));?>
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
                url: base_url + "/admin/business-lot-turn/checkNewDates/"+buid,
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
                url: base_url + "/admin/business-lot-turn/checkNewDates/"+buid,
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
				lot_turn: {
                    required: true,
                },
                                
			},
			messages: {
				bu_id:{
                    required: "Please select BU.",
                    }, 
				date_range:{
                    required: "Please select a date range",
                    }, 
				lot_turn:{
                    required: "Please enter lot turn",
                    } 
				
			}
        });
      


    });

</script>