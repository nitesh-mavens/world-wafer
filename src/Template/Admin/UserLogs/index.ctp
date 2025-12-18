<?php
    /**
     * @var \App\View\AppView $this
     * @var \App\Model\Entity\Order[]|\Cake\Collection\CollectionInterface $orders
     */
    use Cake\Core\Configure;
     $user = $this->request->session()->read('Auth.User');
     $exact_url = parse_url($_SERVER['REQUEST_URI']);
     $val = 0;
    $params = (isset($exact_url['query'])) ? "?".$exact_url['query'] : "";
?>

<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title comp-order">
                    <h5>User Logs</h5>
                    <div class="ibox-tools">
                    </div>
                </div>
                <div class="ibox-content">
                    <?= $this->Form->create(null, ['class' => 'form-horizontal', 'id' => 'search-Form', 'type' => 'get']) ?>
                    <div class="row">

                        <!-- site -->
                        <div class="col-lg-3 search-box-height">
                            <div class="form-group search-mar">                                
                                <?php echo $this->Form->control('portal_id', ['class' => 'form-control',
                                'required'=>false, 'value' => $portal, 'options'=> [1 => 'GWS', 2 =>'Sample Wafer', 3 => 'Production'], 'label' => false]); ?>
                            </div>
                        </div>

                        <div class="col-lg-3 search-box-height">
                            <div class="form-group search-mar">                                
                                <?php echo $this->Form->control('user_id', ['class' => 'form-control chosen-select-users',
                                'required'=>false,'id'=>'userSelect','options'=>$allUsers,'value' => $userID, 'label' => false,'empty'=> "All Users" ]); ?>
                            </div>
                        </div>
                 
                        <!-- date range -->
                        <div class="col-md-4 search-box-height">
                            <div class="form-group">
                                <div class="input-group date more-padd">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i>
                                    </span>
                                    <input type="text" id="search_from_range"autocomplete="false" name="daterange"
                                        readonly class="form-control" placeholder="Select Date Range" required>
                                        <span class="input-group-addon" title="Only One month record can be choose">
                                            <i class="fa fa-info"></i>
                                        </span>
                                            <input type="hidden" id="search_from" name="search_requestdate_from" value="<?php echo $requestDateFrom;?>" required>
                                            <input type="hidden" id="search_to" name="search_requestdate_to" value="<?php echo $requestDateTo ;?>" required>
                                 
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 pull-right text-right top-margin">
                            <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SEARCH', $langarray), ['class' => "btn btn-primary", 'id' => "search_filter"]); ?>
                            <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CLEAR', $langarray), array('controller' => 'user-logs', 'action' => 'index'), array('class' => 'btn btn-white')); ?>
                        </div>
                        <?= $this->Form->end() ?>
                    </div>
                    <?php if($logs) {  ?>
                    <div class="row">
                        <table class="footable table table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                            <thead>
                                <tr>
                                    <th scope="col" data-sort-ignore="true" >User name</th>
                                    <th scope="col" data-sort-ignore="true" >Role</th>
                                    <th scope="col" data-sort-ignore="true" >Accessed Page</th>
                                    <th scope="col" data-sort-ignore="true" >Action</th>
                                    <th scope="col" data-sort-ignore="true" >Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $userLogsArr = Configure::read('userLogsArr'); 
                                    $importSheetMethod = Configure::read('IMPORTSHEETMETHOD');
                                    if(!empty($logs)){

                                        foreach ($logs as $key => $log) { 
                                            $logg = $userLogsArr[$log['controller'].'/'.$log['action']];
                                            if($logg == ''){
                                                continue;
                                            }    
                                            ?>
                                            <tr>
                                                <td><?php echo $allUsers[$log['user_id']]; ?></td>
                                                <td><?php echo  str_replace('_',' ', $allRoles[$log['user_role_id']]); ?></td>

                                                <td>
                                                    <?php
                                                    $urll = '';                                                   
                                                    if($log['action'] == 'index') {
                                                        if($log['query_string'] != ''){
                                                            $urll = ' Search Page  <a  href="'.$log['refer_url'].'"> <i class="fa fa-eye " aria-hidden="true" title="View"></i></a>' ;
                                                        }else{
                                                            $urll = ' Page' ;
                                                        }
                                                    }                                                    
                                                    if($log['action'] == 'edit' || $log['action'] == 'allVersions' || $log['action'] == 'allSubversions' || $log['action'] == 'waferDetail' || $log['action'] == 'redo' || $log['action'] == 'history') {
                                                        $urll = ' <a  href="'.$log['refer_url'].'"> <i class="fa fa-eye " aria-hidden="true" title="View"></i></a>' ;
                                                    }
                                                    if($log['controller'].'/'.$log['action'] == $importSheetMethod) {

                                                        echo $log['description'];
                                                    }else{
                                                        echo $userLogsArr[$log['controller'].'/'.$log['action']] .$urll; 
                                                    }
                                                     
                                                ?>
                                                </td>
                                                <td><?php 
                                                    if($log['method'] == 'get'){
                                                        echo 'View';
                                                    }else{
                                                        echo 'Save';
                                                    }
                                                ?></td>
                                                <td ><?= h($log['created_at']) ?></td>
                                            </tr>    
                                            <?php
                                            }
                                        }else{ ?>
                                            <tr>
                                                <td colspan="12"> No data found </td>
                                            </tr>    
                                        <?php } ?>
                                
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="12">
                                        <ul class="pagination pull-right">
                                        <?= $this->Paginator->prev('«') ?>
                                        <?= $this->Paginator->numbers() ?>
                                        <?= $this->Paginator->next('»') ?>

                                        </ul>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <?php } ?>
                    
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    /*a.btn.blue-bg.cl-btn {
    margin: 19px 0 0 29px;
}*/
</style>


<?= $this->Html->css('datatables.min.css') ?>
<?= $this->Html->script('datatables.min.js') ?>
<script src="https://cdn.datatables.net/scroller/2.0.0/js/dataTables.scroller.min.js"></script>
<?= $this->Html->script('jquery.validate.js') ?>
<script>

    $(function () {

        $('.chosen-select-users').chosen({width: "100%",  placeholder_text_single: "Select Users",search_contains:true});


        $('#search_from_range').daterangepicker({
            timePicker: true,
            autoUpdateInput: false,
            timePicker24Hour:true,
            dateLimit: {
                'months': 1,
                'days': -1
            },
            locale: {
                cancelLabel: 'Clear',
                format: 'M-DD-Y'
            }
        }).on('apply.daterangepicker', function (e, picker) {
            console.log(picker);
            var startDate = picker.startDate.format('DD-MM-YYYY HH:mm');
            console.log(startDate);
            var endDate = picker.endDate.format('DD-MM-YYYY HH:mm');
            console.log(endDate);
            $('#search_from').val(startDate);
            $('#search_to').val(endDate);

            // $("#search_from_range").data('daterangepicker').setStartDate(startDate);
            // $("#search_from_range").data('daterangepicker').setEndDate(endDate);

            $("#search_from_range").val(startDate + ' - ' + endDate);



        }).on('cancel.daterangepicker', function (ev, picker) {
            $(this).val('')
            picker.setStartDate({})
            picker.setEndDate({});
            $("#search_from_range").val('');
            $('#search_from').val('');
            $('#search_to').val('');

        });

        <?php if($requestDateFrom !== ''){ ?>

            var startdate = "<?php echo date ( $requestDateFrom) ;?>"
            var enddate = "<?php echo $requestDateTo ;?>"
            $("#search_from_range").val(startdate +" - " + enddate );

            var startDate = startdate.format('DD-MM-YYYY HH:mm');
            var enddate = enddate.format('DD-MM-YYYY HH:mm');

            $("#search_from_range").data('daterangepicker').setStartDate(startdate);
            $("#search_from_range").data('daterangepicker').setEndDate(enddate);


        <?php } ?>


    });

$(document).ready(function() {
  $("#search-Form").validate({
    rules: {
      daterange: {
        required: true,
         // Validates the email format
      }
    },
    messages: {
        daterange: {
        required: "Please enter your daterange",
        
      }
    }
    });
});

</script>