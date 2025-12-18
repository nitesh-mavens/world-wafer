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
<style>
.ibox-content{height:250px} 
</style>
    <div class="wrapper-content-inner animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title comp-order">
                        <h5>Process Step Graph</h5>
                        <div class="ibox-tools">
                        </div>
                    </div>
                    <div class="ibox-content">
                        <?= $this->Form->create(null, ['class' => 'form-horizontal', 'id' => 'searchForm', 'type' => 'get']) ?>
                        <div class="row">
                            <!--status -->
                            <!-- <div class="col-lg-3 search-box-height">
                                <div class="form-group search-mar">
                                    <?php $searchstatuses = (isset($searchstatus)) ? $searchstatus : ''; ?> 
                                    <?php echo $this->Form->control('status', ['required'=>false,'options'=>array('0'=>'Billback ', '1'=>'NonBillback','2'=>'Both'),'class' => 'chosen-select' ,'value' => $searchordertypes, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                </div>
                            </div> -->
                            <!-- site -->
                        <div class="col-lg-3 search-box-height">
                                <div class="form-group search-mar">
                                    <?php $searchordersiteids = (isset($searchordersiteid)) ? $searchordersiteid : ''; ?> 
                                    <?php echo $this->Form->control('site_id', ['required'=>false,'options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchordersiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                </div>
                        </div>
                        <div class="col-lg-3 search-box-height">
                                <div class="form-group search-mar">
                                    <?php $select_date = (isset($select_date)) ? $select_date : 'pending_start_date';?> 
                                    <?php echo $this->Form->control('select_date', ['required'=>false,'options'=>array('pending_start_date'=>'Pending Start','created'=>'Created'),'value'=> $select_date,'class' => 'chosen-select sites' , 'label' => false,'data-placeholder'=> "Select Date" ]); ?>
                                </div>
                        </div>
                            <?php
                            // array_push($tag,'Please select');
                           //  print_r($tag); exit; ?>
                            <div class="col-lg-3 search-box-height">
                                <div class="form-group search-mar">
                                    <?php $searchordertag = (isset($searchtags)) ? $searchtags : 0; ?> 
                                    <?php //echo $searchordertag; exit ?>
                                    <?php echo $this->Form->control('searchtags', ['required'=>false,'options'=>$tag,'class' => 'chosen-select-tags searchtags' ,'multiple'=>'multiple','value' => $searchordertag, 'label' => false,'data-placeholder'=> "Select Tags" ]); ?>
                                </div>
                            </div>
                            <!-- date range -->
                            <div class="col-md-3" id="data_1"> <div class="form-group" ><div class="col-lg-12">
                                <div class="input-group ">
                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                        <input type="text" class="form-control" id="search_from" value="<?php echo $search_requestdate_from; ?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_FROM_DATE', $langarray) ?>" id="search_requestdate_from" name="search_requestdate_from">
                                    </div></div>
                                </div>
                            </div> 

                            <div class="col-md-3" id="data_1"> <div class="form-group" ><div class="col-lg-12">
                                <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                        <input type="text" class="form-control" id="search_to" value="<?php echo $search_requestdate_to; ?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_TO_DATE', $langarray) ?>" id="search_requestdate_to" name="search_requestdate_to">
                                    </div></div>
                                </div>
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-4 pull-right text-right top-margin">
                                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SEARCH', $langarray), ['class' => "btn btn-primary", 'id' => "search_filter"]); ?>
                                <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CLEAR', $langarray), array('controller' => 'orders', 'action' => 'process-step-graph'), array('class' => 'btn btn-white')); ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>
                        <div class="table-responsive" >
                        <?php 
                        if($params !== '') {
                        $val = 1;
                        } ?>
                        <input type='hidden' class='paramclass' value='<?php echo $val ?>'>
   
                            <?php 
                           if(isset($orders) && $params !== ''){
                            $searchordertag_str =0;
           if(!empty($searchordertag)){
           $searchordertag_str = implode(',', $searchordertag);
           }
           if(empty($search_requestdate_from)){
           $search_requestdate_from=0;
           }
            if(empty($search_requestdate_to)){
              $search_requestdate_to=0;
           }
            if(empty($searchordersiteids)){
              $searchordersiteids=0;
           } if ($search_requestdate_from != '0' ||  $search_requestdate_to != '0') {
                                echo $this->Html->link('Download Excel', array('controller' => 'orders', 'action' => 'processGraphExport',$search_requestdate_from,$search_requestdate_to,$searchordersiteids,$searchordertag_str,$select_date), array('class' => 'btn btn-primary')); 
           }
                            }
                            else{
                              //  echo $this->Html->link('Download Excel', array('controller' => 'orders', 'action' => 'orderReportExport',$search_requestdate_from,$search_requestdate_to,'Site',$searchordersiteids,$searchordertypes), array('class' => 'btn btn-primary excel_btn','style' => 'display:none')); 
                            }
                            ?>
                            <?php /* ?>
                            <table class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                        <!-- <th scope="col">ID</th> -->
                                        <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('SHIPPED_DATE',$langarray) ?></th>
                                        <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray) ?></th>
                                        <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('ORDER_FIELD_ORDER_FOR',$langarray) ?></th>
                                        <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray) ?></th>
                                        <th scope="col" nowrap="">Company</th>
                                        <th scope="col" nowrap="">BU</th>
                                        <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('PROJECT_NUMBER',$langarray) ?></th>
                                        <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE',$langarray) ?></th>
                                        <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('ORDER_FIELD_IDT_NUMBER',$langarray) ?></th>
                                        <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID',$langarray) ?></th>
                                        <th scope="col" nowrap="">Site</th>
                                        <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('LOT_TYPE',$langarray) ?></th>
                                        <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('RECIPES_COUNT_IN_ORDER',$langarray) ?></th>
                                        <th scope="col" nowrap=""># of wafers</th>
                                        <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('STEPS_WAFERS',$langarray) ?></th>
                                        <th scope="col" nowrap="">Wafer cost (TTCA ALBANY)</th>
                                        <th scope="col" nowrap="">Process cost (TTCA ALBANY)</th>
                                        <th scope="col" nowrap="">Mark up (TTCA ALBANY)</th>
                                        <th scope="col" nowrap="">Total cost (TTCA ALBANY)</th>
                                        <th scope="col" nowrap="">Wafer cost (ITD JAPAN)</th>
                                        <th scope="col" nowrap="">Process cost (ITD JAPAN)</th>
                                        <th scope="col" nowrap="">Mark up (ITD JAPAN)</th>
                                        <th scope="col" nowrap="">Total cost (ITD JAPAN)</th>
                                        <th scope="col" nowrap="">Wafer cost (TIA)</th>
                                        <th scope="col" nowrap="">Process cost (TIA)</th>
                                        <th scope="col" nowrap="">Management cost (TIA)</th>
                                        <th scope="col" nowrap="">Total cost (TIA)</th>
                                    </tr>
                                </thead>
                                <tbody id="data-grid_processing-1">
                                    <?php 
                                    if(count($transportOrders) > 0) {
                                        //exit;
                                        foreach ($transportOrders as $order){ 
                                            $o = "site-". $order['site_id'];
                                            $recipe_array = array();
                                            $ship_array = array();
                                            $rec = 1;
                                            if(!empty($order['order_history'])) {
                                                if($order['transport_level'] != 0) {
                                                    foreach($order['order_history'] as $kk=>$vv) {
                                                        $ship_array[] = date('m/d/Y', strtotime($vv['created']));
                                                    }
                                                    $order_details = $order['order_details'];
                                                    foreach($order_details as $k => $detail) {
                                                        if($rec <= $order['transport_level']) {
                                                            if($detail['order_recipe_type'] == 0){
                                                                $recipe_array[$o][] = $detail; 
                                                            }
                                                            else {
                                                                $o = $rec."site-". $detail['order_site_id'];
                                                                $rec++;
                                                            }
                                                        }
                                                        else {
                                                                if($order['status'] == "shipped" || $order['status'] == "order_received" ) {
                                                                    if($detail['order_recipe_type'] == 0){
                                                                    $recipe_array[$o][] = $detail; 
                                                                }
                                                                else {
                                                                    $o = $rec."site-". $detail['order_site_id'];
                                                                    $rec++;
                                                                }
                                                            }
                                                        }   
                                                    }
                                                    $recipe_array = array_reverse($recipe_array);
                                                    $ship_array = array_reverse($ship_array);
                                                    $t = 0;
                                                    foreach($recipe_array as $kk => $vv) {
                                                        $site = explode('-',$kk);
                                                        $val = $site[1];
                                                        if($searchordersiteids == $val) {
                                                            if(isset($ship_array[$t])) {
                                                                $flag = 1;
                                                                $this->Custom->getReportData($order,"Site",$vv,$val,$ship_array[$t]);
                                                            }
                                                        }
                                                        $t++;
                                                    }
                                                }
                                            }
                                    } 
                                    } 
                                    if(count($orders) > 0) {
                                        foreach ($orders as $order){ 
                                            $this->Custom->getReportData($order,"Site");
                                        }
                                    } 
                                    ?> 
                                </tbody>
                            </table>
                             <?php */ ?>
                             <!-- <input type="hidden" id="excel_btn" value = "<?php echo $flag?>"> -->
                        </div> 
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
 <div class="row">
    <div class="col-lg-8">
        <canvas id="myChart" width="300" height="200"></canvas>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var chartColors = {
  red: 'rgb(255, 99, 132)',
  orange: 'rgb(255, 159, 64)',
  yellow: 'rgb(255, 205, 86)',
  green: 'rgb(75, 192, 192)',
  blue: 'rgb(54, 162, 235)',
  purple: 'rgb(153, 102, 255)',
  grey: 'rgb(231,233,237)'
};
var randomScalingFactor = function() {
  return (Math.random() > 0.5 ? 1.0 : -1.0) * Math.round(Math.random() * 100);
}

var site = $('.sites option:selected').text();
var tag = '';
//var tagss = $('.searchtags option:selected').text();
$(".searchtags option:selected").each(function () {
   var $this = $(this);
   if ($this.length) {
    var selText = $this.text();
    tag += selText+', ';
    
   }
});
tag = tag.replace(/,\s*$/, "");
//alert(tag);
//var tagss = $('.searchtags').val();
//alert(tagss);
var search_to = $('#search_to').val();
var search_from = $('#search_from').val();

var update_time = '<?php echo $graph_data1["steps"]; ?>';
var update_time =  update_time.split(",");
var update_day = '<?php echo $graph_data1["days"]; ?>';
var update_day =  update_day.split(",");
//var chart_title = 'Graph belongs to Site ' + site + ' from ' + search_from + ' to ' + search_to;
var xx =  $('.paramclass').val();
    var chart_title = '';
    if(xx == 1) {
        // chart_title = 'Graph belongs to Site ' + site + ' from ' + search_from + ' to ' + search_to;
        var tag_text = '<?php echo $searchtags ?>';
        if(tag_text == 0) {
            var tagtext = '';
        }
        else {
            var tagtext = ' ,Tags - ' + tag;
        }
        chart_title =site + ' from ' + search_from + ' to ' + search_to + tagtext;
    }
var config = {
  type: 'scatter',
  data: {
    labels: update_time,
    datasets: [ {
      label: "",
      fill: false,
      backgroundColor: chartColors.blue,
      borderColor: chartColors.blue,
      data: 
        update_day
      ,
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
      y: {
            display: true,
            title: {
              display: true,
              text: 'Days to Ship'
            },
            grid: {
                 display: false,
            }
          },
        x: {
            display: true,
            title: {
              display: true,
              text: '# of Process Steps'
            },
            grid: {
                 display: false,
            }
          }
        
        },
    title: {
     display: true,
     text: 'Chart.js Line Chart'
    },
   tooltips: {
     mode: 'label',
   },
    plugins: {
            legend: {
                display: false
            },
            title: {
                display: true,
                text: chart_title
            }
    },
   hover: {
     mode: 'nearest',
     intersect: true
   }

  }
};
var ctx = document.getElementById("myChart").getContext("2d");
window.myLine = new Chart(ctx, config);

</script>      

    <?= $this->Html->css('datatables.min.css') ?>
    <?= $this->Html->script('datatables.min.js') ?>
    <script src="https://cdn.datatables.net/scroller/2.0.0/js/dataTables.scroller.min.js"></script>
    <script>

 $(document).ready(function() {
      $('.chosen-select-tags').chosen({width: "100%",  placeholder_text_single: "Select Tags",search_contains:true});
      $("#target").val($("#target option:first").val());
    if($('#excel_btn').val() == 1)
     {
        $('.excel_btn').show();
     }
     $("#search_from").datepicker({ autoclose: true,todayHighlight: true,format: 'mm-dd-yyyy',changeYear: true }).focus(function() {
 		              $(this).prop("autocomplete", "off");
 		//              return false;
 		          });
    $("#search_to").datepicker({ autoclose: true,todayHighlight: true,format: 'mm-dd-yyyy',changeYear: true }).focus(function() {
 		              $(this).prop("autocomplete", "off");
 		//              return false;
 		          });
    function dateChange(ev) {
        console.log(ev.date);
       $('#search_from').datepicker('setEndDate', ev.date);        
    }
    function dateChanged(ev) {
       $('#search_to').datepicker('setStartDate', ev.date);        
    }
    $('#search_to').on('change', function () { 
        var to_date = $(this).val();
        var from_date = $('#search_from').val();
        var from = toDate(from_date);
        var to = toDate(to_date);
        if(typeof from_date != 'undefined') {
        if(from_date.length !== 0 ) {
            if(from > to) {
                swal({
                    text: "Select date greater than "+ from_date,
                    icon: "warning",
                });
                $('#search_to').val("");
                return false;
            }
        }
    }
    });
     $('#search_from').on('change', function () { 
        var from_date = $(this).val();
        var to_date = $('#search_to').val();
         if(typeof to_date != 'undefined') {
        if(to_date.length !== 0 ) {
            var from = toDate(from_date);
            var to = toDate(to_date);
            if(from > to) {
                 swal({
                    text: "Select date lower than "+ to_date,
                    icon: "warning",
                });
                $('#search_from').val("");
                return false;
            }
        }
    }
    });
    /** convert string into date */
    function toDate(dateStr) {
        var parts = dateStr.split("-")
        return new Date(parts[2], parts[0] - 1, parts[1])
    }
    
    $('.dataTables-list-buttons').DataTable({
        //scrollY:        "300px",
        scrollX:        true,
        scrollCollapse: true,
        pageLength: 25,
        bPaginate: true,
        responsive: true,
        lengthChange: false,
        pagingType: "full_numbers",
        searching: false,
        ordering: false,
        language: {
            paginate: {
                first: "<<",
                last: ">>",
                previous: "<",
                next: ">"
            }
        },
        columnDefs: [
        { width: 120, targets: 2 },
        {
          "targets": 'no-sort',
          "orderable": false,
        }],
            fixedColumns: true,
        dom: '<"html5buttons"B><lf<t>pi>',
        buttons: [
            //{extend: 'csv'},
            //{extend: 'excel', title: 'Downloaded File'},
//            {extend: 'excelHtml5',
//            filename: 'testExcel',
//            title: 'null',
//            exportOptions: {
//                format: {
//                    body: function (data, row, column, node ) {
//                        return column === 3 ? "\0" + data : data;
//                    }
//                  }
//               }
//          }

         /*{extend: 'pdf', title: 'Downloaded File'},
            {extend: 'print',
            customize: function (win){
                     $(win.document.body).addClass('white-bg');
                      $(win.document.body).css('font-size', '10px');
                      $(win.document.body).find('table')
                             .addClass('compact')
                             .css('font-size', 'inherit');
              }
        }*/
        ]

    });
});
$(document).on('change','#site-id',function(){
            var selected = $(this).val();
            console.log(selected);
            $.ajax({ 
                method: "POST",
                data: {'selected': selected},         
                url: base_url + "/admin/orders/GetTagsSearch/graph",         
                success: function(data) {
                    $('.chosen-select-tags').html('').trigger("chosen:updated");
                    $('.chosen-select-tags').html(data).trigger("chosen:updated");
                    
                }
            });
        });
</script>
