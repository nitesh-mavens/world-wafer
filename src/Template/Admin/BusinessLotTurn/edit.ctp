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
                    <h5><?=$this->Custom->getLangSettings('BUSINESS_LOT_TURN_TITLE_EDIT', $langarray)?><small></small></h5>
                </div>
                <div class="ibox-content">

                    <?=$this->Form->create($businessLotTurn, ['class' => 'form-horizontal', 'id' => 'commentForm'])?>
                    <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group height-label">
                    <label class="col-lg-12 control-label"><?=$this->Custom->getLangSettings('SELECT_BUSINESS_UNITE_BU', $langarray)?><span class="star">*</span>
                            <?=$this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $textlangarray)?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('bu_id', ['required' => 'false', 'options' => $bu, 'value' => $businessUnit->bu_id, 'id' => 'bu_id', 'class' => 'form-control', 'label' => false, 'required']); ?></div>
                        </div>
                        </div>


                        <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?=$this->Custom->getLangSettings('PR_SELECT_DATE', $langarray)?><span class="star">*</span>
                        <?=$this->Custom->getLangSettings('PR_SELECT_DATE', $textlangarray)?>
                    </label>
                            <div class="col-lg-12">
                                <?php echo $this->Form->control('date_range', ['type' => 'text', 'id' => 'date_range', 'required' => 'false', 'id' => 'date_range', 'class' => 'form-control', 'label' => false, 'autocomplete' => 'off',  'readonly', 'required', 'value' => date('m-d-Y',strtotime($businessUnit->date_from)) .' - '.date('m-d-Y',strtotime($businessUnit->date_to))]); ?>
                              <input type="hidden" name="date_from" id="date_from" value='<?php echo date('Y-m-d', strtotime($businessUnit->date_from)); ?>'>
                              <input type="hidden" name="date_to" id="date_to" value='<?php echo date('Y-m-d', strtotime($businessUnit->date_to))?>'>
                              <input type="hidden" name="edit_id" id="edit_id" value='<?php echo $businessUnit->id;  ?>'>
                            </div>
                        </div>
                        </div>


                   <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?=$this->Custom->getLangSettings('LOT_TURN_LOT_TURN', $langarray)?>
                    <span class="star">*</span>
                        <?=$this->Custom->getLangSettings('LOT_TURN_LOT_TURN', $textlangarray)?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('lot_turn', ['required' => 'false', 'class' => 'form-control', 'value' => $businessUnit->lot_turn, 'id' => 'lot_turn', 'label' => false, 'autocomplete' => 'off', 'required']); ?></div>
                        </div>
                        </div>
              <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?=$this->Custom->getLangSettings('LOT_TURN_LOT_TURN_EUR', $langarray)?>
                        <?=$this->Custom->getLangSettings('LOT_TURN_LOT_TURN_EUR', $textlangarray)?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('lot_turn_eur', ['required' => 'false', 'class' => 'form-control', 'value' => $businessUnit->lot_turn_eur, 'id' => 'lot_turn_eur', 'label' => false, 'autocomplete' => 'off']); ?></div>
                        </div>
                        </div>



     <div class="col-md-12 col-sm-6 col-xs-12">
                    <div class="form-group height-label"><label class="col-lg-12 control-label"><?=$this->Custom->getLangSettings('BUSINESS_LOT_TURN_NOTES', $langarray)?>
                        <?=$this->Custom->getLangSettings('BUSINESS_LOT_TURN_NOTES', $textlangarray)?>
                    </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('note', ['type' => 'textarea','required' => 'false', 'class' => 'form-control', 'value' => $businessUnit->note, 'label' => false, 'autocomplete' => 'off']); ?></div>
                        </div>
                        </div>



                        </div>


                            <div class=" text-right m-t-sm">
                                <?php echo $this->Html->link($this->Custom->getLangSettings('ADD_ORGANIZATION_CANCEL_BUTTON', $langarray), array('controller' => 'business-lot-turn', 'action' => 'index'), array('class' => 'btn btn-white', 'title' => $this->Custom->getLangSettings('ADD_ORGANIZATION_CANCEL_BUTTON', $helptextlangarray))); ?>
                                <?php echo $this->Form->button($this->Custom->getLangSettings('UPDATE_ORGANIZATION_BUTTON', $langarray), ['class' => 'btn btn-primary', 'title' => $this->Custom->getLangSettings('UPDATE_ORGANIZATION_BUTTON', $helptextlangarray)]); ?>
                            </div>

                        <?=$this->Form->end()?>


                </div>
            </div>
        </div></div>
</div>
<?=$this->Html->script('jquery.js')?>
<?=$this->Html->script('jquery.validate.js')?>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script>

       $(function(){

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
            $('#date_range').daterangepicker({
                timePicker: false,
                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear',
                    format: 'MM-DD-YYYY'
                }
            }).on('apply.daterangepicker', function (e, picker) {
                var startDate = picker.startDate.format('YYYY-MM-DD');
                var endDate = picker.endDate.format('YYYY-MM-DD');

                var rangedate_s_check = picker.startDate.format('MM/DD/YYYY');
                var rangedate_e_check = picker.endDate.format('MM/DD/YYYY');
                
                var rangedate_s = picker.startDate.format('MM-DD-YYYY');
                var rangedate_e = picker.endDate.format('MM-DD-YYYY');
                    var edit_id = $('#edit_id').val()
                    var buid = $('#bu_id').val()

                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/business-lot-turn/checkDates/"+edit_id,
                        data: {datefrom:rangedate_s_check, buid:buid, dateto: rangedate_e_check },
                        success: function (data) {
                            if(data == ''){
                                $("#date_range").val(rangedate_s +' - ' +rangedate_e);
                                $('#date_from').val(startDate);
                                $('#date_to').val(endDate);
                            }else{
                                var el = document.createElement("a");
                                el.href = "<?php echo Configure::read('site_url') ?>" +"admin/business-lot-turn/edit/"+data;
                                el.target = '_blank';
                                el.innerText = "Click here to view";

                                swal({
                                    icon: "info",
                                    text: 'The date range already assigned',
                                    content: el,
                                    showCancelButton: true,
                                })
                            }
                        }
                    });



            }).on('cancel.daterangepicker', function(ev, picker) {
                    $(this).val('')
                    $('#date_from').val('');
                    $('#date_to').val('');

            });

            <?php
                if ($businessUnit->date_from !== '') {?>

                // var startdate = "<?php echo date('d-m-Y',strtotime($businessUnit->date_from)); ?>"
                // var enddate = "<?php echo date('d-m-Y', strtotime($businessUnit->date_to)); ?>"
                // alert(enddate)
                // $("#date_range").data('daterangepicker').setStartDate(startdate);
                // $("#date_range").data('daterangepicker').setEndDate(enddate);
                // $("#date_range").val(startdate +" - " + enddate );

            <?php }?>

    });

</script>