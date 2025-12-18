<?php
    /**
     * @var \App\View\AppView $this
     * @var \App\Model\Entity\Order[]|\Cake\Collection\CollectionInterface $orders
     */
    use Cake\Core\Configure;
     $user = $this->request->session()->read('Auth.User');
     $graphStatus = Configure::read('graph_status');
     $defaultStatus = array('pending_wafer_service_approval','pending_manager_approval','processing');
     $exact_url = parse_url($_SERVER['REQUEST_URI']);
     $val = 0;
    $params = (isset($exact_url['query'])) ? "?".$exact_url['query'] : "";
   
     
?>
<style>
.ibox-content{height:275px} 
#excelbtn{float:right}
</style>
    <div class="wrapper-content-inner animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title comp-order">
                        <h5>Order Status Graph</h5>
                        <div class="ibox-tools">
                        </div>
                    </div>
                    <div class="ibox-content">
                        <?= $this->Form->create(null, ['class' => 'form-horizontal', 'id' => 'searchForm', 'type' => 'get']) ?>
                        <div class="row">
                            <!-- site -->
                            <div class="col-lg-3 search-box-height">
                                <div class="form-group search-mar">
                                    <?php $searchordersiteids = (isset($filterSite)) ? $filterSite : ''; ?> 
                                    <?php echo $this->Form->control('site_id', ['required'=>false,'options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchordersiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                </div>
                            </div>
                            <?php //print_r($tag); exit; ?>
                            <div class="col-lg-3 search-box-height">
                                <div class="form-group search-mar">
                                    <?php $searchordertag = (isset($searchtags)) ? $searchtags : 0; ?> 
                                    <?php echo $this->Form->control('searchtags', ['required'=>false,'options'=>$tag,'multiple'=>'multiple','class' => 'chosen-select-tags searchtags' ,'value' => $searchordertag,'label' => false,'data-placeholder'=> "Select Tags" ]); ?>
                                </div>
                            </div>
                            <!--status -->
                            <div class="col-lg-3 search-box-height">
                                <div class="form-group search-mar">
                                    <?php $searchstatuses = (isset($statuses)) ? implode('-',$statuses) : '';
                                    // print_r($searchstatuses); exit;
                                    ?> 
                                    <?php echo $this->Form->control('status', ['options'=>$graphStatus,'multiple'=>'multiple','class' => 'chosen-select' , 'label' => false,'required' => false,'default' => $defaultStatus,'value' => $statuses]); ?>
                                    <?php //echo $this->Form->control('status', ['required'=>false,'options'=>array('0'=>'Billback ', '1'=>'NonBillback','2'=>'Both'),'class' => 'chosen-select' ,'value' => $searchordertypes, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                </div>
                            </div>
                           
                            <!-- <div class="col-lg-3 search-box-height"></div> -->
                            <div class="col-lg-3 search-box-height">
                                <div class="form-group search-mar">
                                    <?php $searchgraphtypeval = (isset($searchgraphtype)) ? $searchgraphtype : 0; ?> 
                                    <?php echo $this->Form->control('searchtypes', ['required'=>false,'options'=>$graphTypes,'class' => 'chosen-select searchtypes' ,'value' => $searchgraphtypeval, 'label' => false,'data-placeholder'=> "Select Type" ]); ?>
                                </div>
                            </div>
                            <!-- date range -->
                            <div class="col-md-3" id="data_1"> <div class="form-group" ><div class="col-lg-12">
                                <div class="input-group ">
                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                        <input type="text" class="form-control" id="search_from" value="<?php echo $search_requestdate_from; ?>" placeholder="Created From" id="search_requestdate_from" name="search_requestdate_from">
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
                                <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CLEAR', $langarray), array('controller' => 'orders', 'action' => 'status-graph'), array('class' => 'btn btn-white')); ?>
                            </div>
                        </div>
                       <?= $this->Form->end() ?>
                        <div class="table-responsive" >
                            <?php 
                           // echo $searchstatuses; exit;
                           if($params !== '') {
                             //echo $this->Html->link('Download Excel', array('controller' => 'orders', 'action' => 'statusGraphExport',$search_requestdate_from,$search_requestdate_to,$searchordersiteids,$searchstatuses), array('id'=> 'excelbtn','class' => 'btn btn-primary'));
                           } ?>
                            
                            <input type="hidden" id="excel_btn" value = "<?php echo $flag?>">
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>
     <div class = "row">
        <?php 
        if($params !== '') {
            $val = 1;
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
           }
            echo $this->Html->link('Download Excel', array('controller' => 'orders', 'action' => 'statusGraphExport',$search_requestdate_from,$search_requestdate_to,$searchordersiteids,$searchstatuses,$searchordertag_str,$searchgraphtypeval), array('id'=> 'excelbtn','class' => 'btn btn-primary'));
        } ?>
        <input type='hidden' class='paramclass' value='<?php echo $val ?>'>
    </div>
<div class = "row">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item active">
            <a class="nav-link" id="request-tab" data-toggle="tab" href="#request" role="tab" aria-controls="request" aria-selected="true">No Of Requests</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="days-tab" data-toggle="tab" href="#days" role="tab" aria-controls="days" aria-selected="false">No Of Days</a>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane active in" id="request" role="tabpanel" aria-labelledby="request-tab">
            <canvas id="myChart" width="600" height="400"></canvas>

        </div>
        <div class="tab-pane fade" id="days" role="tabpanel" aria-labelledby="days-tab">
            <canvas id="myChart1" width="200" height="200"></canvas>    
    
       
        </div>
    </div> 
</div>
    <!-- <div class="row">
    <div class="col-lg-8">
        <canvas id="myChart" width="600" height="400"></canvas>
    </div>
</div>
<div class="row">
    <div class="col-lg-8">
        <canvas id="myChart1" width="200" height="200"></canvas>
    </div>
</div> -->
<?php  //echo "<pre>"; print_r($dataArray); exit; 
$xAxisLabel = array();

foreach ($statuses as $k2=>$v2) {
      $set[$v2] = array();
      $setDay[$v2] = array();
}
 $i = 0;
foreach($dataArray as $date=>$val){
    array_push($xAxisLabel,$date);
     foreach($statuses as $k2=>$v2){ 
        $j = 1;
        $d1.$j = 0;
        $v1.$j = (isset($val[$v2]['requests'])) ? count($val[$v2]['requests']) : 0;
        array_push($set[$v2],$v1.$j);
        $d1.$j = (isset($val[$v2]['days'])) ? array_sum($val[$v2]['days']) : 0;
       // print_r($val[$v2]['days']); exit;
        $cc = (isset($val[$v2]['days'])) ? count($val[$v2]['days']) : 0;
        $d.$j= ($d1.$j !== 0 && $cc !== 0)  ? $this->Custom->convertSecondsGraph($d1.$j)/$cc: 0;
        $ss = floor($d.$j);
        array_push($setDay[$v2],$ss);
        $j++;
    }
}
// foreach($dataArray as $date=>$val){
//             $dd = explode('-',$date);
//             if(count($dd) == 2) {
//                 $month_no1 =  ltrim($dd[1], "0");
//                 $dateval = $dd[0].'-'.$cal[$month_no1];
//             }
//             else {
//                 $dateval = $date;
//             }
//             $z = 'A';
//             $j = 1;
//             $excel2->getActiveSheet()
//             ->setCellValue($z.$new_c,$dateval);
//             foreach($statuses as $k2=>$v2){ 
//                 $z++;
//                 $d1.$j = 0;
//                 $d1.$j = (isset($val[$v2]['days'])) ? array_sum($val[$v2]['days']) : 0;
//                 $d.$j= ($d1.$j !== 0)  ? $this->convertSeconds($d1.$j)/count($val[$v2]['days']): 0;
//                 $ss = floor($d.$j);
//                 $excel2->getActiveSheet()
//                 ->setCellValue($z.$new_c,$ss);
//                 $j++;
//             }
           
//         } 
// echo "<pre>"; print_r($setDay); exit; 
//foreach($dataArray as $k1=>$v1) {
    //array_push($xAxisLabel,$k1);
    // foreach ($statuses as $k2=>$v2) {
    //     if(isset($v1[$v2])) {
    //         $process = count($v1[$v2]['requests']);
    //         array_push($set, $process);
    //     }
    // }
//}

$data1 =  isset($set['processing']) ? implode(',',$set['processing']) : '';
$data2 =  isset($set['pending_wafer_service_approval']) ? implode(',',$set['pending_wafer_service_approval']): '';
$data3 =  isset($set['shipped']) ? implode(',',$set['shipped']): '';
$data4 =  isset($set['pending_manager_approval']) ? implode(',',$set['pending_manager_approval']): '';
$data5 =  isset($set['order_received']) ? implode(',',$set['order_received']): '';
$data6 =  isset($set['pending_shipping']) ? implode(',',$set['pending_shipping']): '';
$data7 =  isset($set['complete_processing']) ? implode(',',$set['complete_processing']): '';
$data8 =  isset($set['generating_quotation']) ? implode(',',$set['generating_quotation']): '';
$data9 =  isset($set['pending_po']) ? implode(',',$set['pending_po']): '';
$data10 = isset($set['pending_start']) ? implode(',',$set['pending_start']): '';
$data11 = isset($set['customer_hold']) ? implode(',',$set['customer_hold']): '';

$dayData1 =  isset($setDay['processing']) ? implode(',',$setDay['processing']): '';
$dayData2 =  isset($setDay['pending_wafer_service_approval']) ? implode(',',$setDay['pending_wafer_service_approval']): '';
$dayData3 =  isset($setDay['shipped']) ? implode(',',$setDay['shipped']): '';
$dayData4 =  isset($setDay['pending_manager_approval']) ? implode(',',$setDay['pending_manager_approval']): '';
$dayData5 =  isset($setDay['order_received']) ? implode(',',$setDay['order_received']): '';
$dayData6 =  isset($setDay['pending_shipping']) ? implode(',',$setDay['pending_shipping']): '';
$dayData7 =  isset($setDay['complete_processing']) ? implode(',',$setDay['complete_processing']): '';
$dayData8 =  isset($setDay['generating_quotation']) ? implode(',',$setDay['generating_quotation']): '';
$dayData9 =  isset($setDay['pending_po']) ? implode(',',$setDay['pending_po']): '';
$dayData10 =  isset($setDay['pending_start']) ? implode(',',$setDay['pending_start']): '';
$dayData11 =  isset($setDay['customer_hold']) ? implode(',',$setDay['customer_hold']): '';


$count = (!empty($statuses)) ? count($statuses) : 0;

$labels = implode(',',$xAxisLabel);
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
 var count = '<?php echo $count; ?>';
  $(document).ready(function (){
    $('.chosen-select-tags').chosen({width: "100%",  placeholder_text_single: "Select Tags",search_contains:true});
     var site = $('.sites option:selected').text();
    var search_to = $('#search_to').val();
    var search_from = $('#search_from').val();
    var xx =  $('.paramclass').val();
    var tag = '';
    $(".searchtags option:selected").each(function () {
    var $this = $(this);
    if ($this.length) {
        var selText = $this.text();
        tag += selText+', ';
        
    }
    });
    tag = tag.replace(/,\s*$/, "");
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
        chart_title = site + ' from ' + search_from + ' to ' + search_to + tagtext;
    }
    datasetsArray = []; 
    datasetsArrayDay = []; 
    var chartColors = {
      red: 'rgb(255, 99, 132)',
      orange: 'rgb(255, 159, 64)',
      yellow: 'rgb(255, 205, 86)',
      green: 'rgb(75, 192, 192)',
      blue: 'rgb(54, 162, 235)',
      purple: 'rgb(153, 102, 255)',
      grey: 'rgb(231,233,237)',
      pink: 'rgb(255, 200, 220)',
      darkg: 'rgb(7, 26, 0)',
      darkb: 'rgb(0, 0, 102)',
      brown: 'rgb(77, 0, 0)'
    };
//     lineChartData = {}; //declare an object
//     lineChartData.labels = []; //add 'labels' element to object (X axis)
//     lineChartData.datasets = []; //add 'datasets' array element to object
//     for (line = 0; line < count; line++) {
//     y = [];
//     lineChartData.datasets.push({}); //create a new line dataset
//     dataset = lineChartData.datasets[line]
//     dataset.fillColor = "rgba(0,0,0,0)";
//     dataset.strokeColor = "rgba(200,200,200,1)";
//     dataset.data = []; //contains the 'Y; axis data

//     for (x = 0; x < 10; x++) {
//         y.push(line + x); //push some data aka generate 4 distinct separate lines
//         if (line === 0)
//             lineChartData.labels = $xAxisLabel; //adds x axis labels
//     } //for x

//     lineChartData.datasets[line].data = y; //send new line data to dataset
// } //for line

//      ctx = document.getElementById("myChart").getContext("2d");
//    //  myLineChart = new Chart(ctx).Line(lineChartData);
//      myLineChart = new Chart(ctx, {
//      type: 'line',
//      data: lineChartData,
// });
    var dataOne = '<?php echo $data1; ?>';
    var dataOne = dataOne.split(",");
    if(dataOne[0] !== '') {
       console.log('dataEleven');
        console.log(dataOne);
        datasetsArray.push({
        label: "Processing",
        fill: false,
       // backgroundColor: chartColors.blue,
       // borderColor: chartColors.blue,
        data: 
            dataOne
        });
    }
    var dataTwo = '<?php echo $data2; ?>';
    var dataTwo = dataTwo.split(",");
    if(dataTwo[0] !== '') {
        datasetsArray.push({
        label: "Pending Wafer Service Approval",
        fill: false,
        backgroundColor: chartColors.blue,
        borderColor: chartColors.blue,
        data: 
            dataTwo
        });
    }

    var dataThree = '<?php echo $data3; ?>';
    var dataThree = dataThree.split(",");
    if(dataThree[0] !== '') {
        datasetsArray.push({
        label: "Shipped",
        fill: false,
        backgroundColor: chartColors.purple,
        borderColor: chartColors.purple,
        data: 
            dataThree
        });
    }
    var dataFour = '<?php echo $data4; ?>';
    var dataFour = dataFour.split(",");
    if(dataFour[0] !== '') {
        datasetsArray.push({
        label: "Pending Manager Approval",
        fill: false,
        backgroundColor: chartColors.orange,
        borderColor: chartColors.orange,
        data: 
            dataFour
        });
    }

    var dataFive = '<?php echo $data5; ?>';
    var dataFive = dataFive.split(",");
    if(dataFive[0] !== '') {
        datasetsArray.push({
        label: "Order Received",
        fill: false,
        backgroundColor: chartColors.green,
        borderColor: chartColors.green,
        data: 
            dataFive
        });
    }

    var dataSix = '<?php echo $data6; ?>';
    var dataSix = dataSix.split(",");
    if(dataSix[0] !== '') {
        datasetsArray.push({
        label: "Pending Shipping",
        fill: false,
        backgroundColor: chartColors.yellow,
        borderColor: chartColors.yellow,
        data: 
            dataSix
        });
    }

    var dataSeven = '<?php echo $data7; ?>';
    var dataSeven = dataSeven.split(",");
    if(dataSeven[0] !== '') {
        datasetsArray.push({
        label: "Complete Processing",
        fill: false,
        backgroundColor: chartColors.red,
        borderColor: chartColors.red,
        data: 
            dataSeven
        });
    }

    var dataEight = '<?php echo $data8; ?>';
    var dataEight = dataEight.split(",");
    if(dataEight[0] !== '') {
        datasetsArray.push({
        label: "Generating Quotation",
        fill: false,
        backgroundColor: chartColors.pink,
        borderColor: chartColors.pink,
        data: 
            dataEight
        });
    }

    var dataNine = '<?php echo $data9; ?>';
    var dataNine = dataNine.split(",");
    if(dataNine[0] !== '') {
        datasetsArray.push({
        label: "Pending PO",
        fill: false,
        backgroundColor: chartColors.darkg,
        borderColor: chartColors.darkg,
        data: 
            dataNine
        });
    }
    
    var dataTen = '<?php echo $data10; ?>';
    var dataTen = dataTen.split(",");
    if(dataTen[0] !== '') {
        datasetsArray.push({
        label: "Pending Start",
        fill: false,
        backgroundColor: chartColors.darkb,
        borderColor: chartColors.darkb,
        data: 
            dataTen
        });
    }

    var dataEleven = '<?php echo $data11; ?>';
    var dataEleven = dataEleven.split(",");
    if(dataEleven[0] !== '') {
       // console.log('dataEleven');
       // console.log(dataEleven[0]);
        datasetsArray.push({
        label: "Customer Hold",
        fill: false,
        backgroundColor: chartColors.brown,
        borderColor: chartColors.brown,
        data: 
            dataEleven
        });
    }

    var update_time = '<?php echo $labels; ?>';
    var update_time =  update_time.split(",");

    var config = {
      type: 'line',
     // maintainAspectRatio: false,
      data: {
        labels: update_time,
        datasets: datasetsArray
        /*[{
        label: "Processing",
        fill: false,
       // backgroundColor: chartColors.blue,
       // borderColor: chartColors.blue,
        data: 
            dataOne
        ,
        },{
        label: "Pending Wafer Service Approval",
        fill: false,
        backgroundColor: chartColors.blue,
        borderColor: chartColors.blue,
        data: 
            dataTwo
        ,
        },{
        label: "Shipped",
        fill: false,
        backgroundColor: chartColors.purple,
        borderColor: chartColors.purple,
        data: 
            dataThree
        ,
        },{
        label: "Pending Manager Approval",
        fill: false,
        backgroundColor: chartColors.orange,
        borderColor: chartColors.orange,
        data: 
            dataFour
        ,
        },{
        label: "Order Received",
        fill: false,
        backgroundColor: chartColors.green,
        borderColor: chartColors.green,
        data: 
            dataFive
        ,
        },{
        label: "Pending Shipping",
        fill: false,
        backgroundColor: chartColors.yellow,
        borderColor: chartColors.yellow,
        data: 
            dataSix
        ,
        },{
        label: "Shipped",
        fill: false,
        backgroundColor: chartColors.red,
        borderColor: chartColors.red,
        data: 
            dataSeven
        ,
        },{
        label: "Generating Quotation",
        fill: false,
        backgroundColor: chartColors.pink,
        borderColor: chartColors.pink,
        data: 
            dataEight
        ,
        },{
        label: "Pending PO",
        fill: false,
        backgroundColor: chartColors.darkg,
        borderColor: chartColors.darkg,
        data: 
            dataNine
        ,
        },{
        label: "Pending Start",
        fill: false,
        backgroundColor: chartColors.darkb,
        borderColor: chartColors.darkb,
        data: 
            dataTen
        ,
        },{
        label: "Customer Hold",
        fill: false,
        backgroundColor: chartColors.brown,
        borderColor: chartColors.brown,
        data: 
            dataEleven
        ,
        },]*/
    },
   
      options: {
        responsive: true,
        
     scales: {
      y: {
            display: true,
            title: {
              display: true,
              text: 'Number of Requests'
            },
            grid: {
                display:false
            }
          },
          x: {
            display: true,
            title: {
              display: true,
              text: 'Date'
            },
            grid: {
                display:false
            }
          }
        
        },
        plugins: {
            title: {
                display: true,
                text: chart_title
            }
        },
      }
    };
    var ctx = document.getElementById("myChart").getContext("2d");
    window.myLine = new Chart(ctx, config);


/////////////// graph 2

    var dataOneDay = '<?php echo $dayData1; ?>';
    var dataOneDay = dataOneDay.split(",");

    var dataTwoDay = '<?php echo $dayData2; ?>';
    var dataTwoDay = dataTwoDay.split(",");

    var dataThreeDay = '<?php echo $dayData3; ?>';
    var dataThreeDay = dataThreeDay.split(",");

    var dataFourDay = '<?php echo $dayData4; ?>';
    var dataFourDay = dataFourDay.split(",");

    var dataFiveDay = '<?php echo $dayData5; ?>';
    var dataFiveDay = dataFiveDay.split(",");

    var dataSixDay = '<?php echo $dayData6; ?>';
    var dataSixDay = dataSixDay.split(",");

    var dataSevenDay = '<?php echo $dayData7; ?>';
    var dataSevenDay = dataSevenDay.split(",");

    var dataEightDay = '<?php echo $dayData8; ?>';
    var dataEightDay = dataEightDay.split(",");

    var dataNineDay = '<?php echo $dayData9; ?>';
    var dataNineDay = dataNineDay.split(",");
    
    var dataTenDay = '<?php echo $dayData10; ?>';
    var dataTenDay = dataTenDay.split(",");

    var dataElevenDay = '<?php echo $dayData11; ?>';
    var dataElevenDay = dataElevenDay.split(",");
    if(dataOneDay[0] !== '') {
        console.log('dataEleven');
            console.log(dataOneDay);
            datasetsArrayDay.push({
            label: "Processing",
            fill: false,
        // backgroundColor: chartColors.blue,
        // borderColor: chartColors.blue,
            data: 
                dataOneDay
            });
        }
    if(dataTwoDay[0] !== '') {
            datasetsArrayDay.push({
            label: "Pending Wafer Service Approval",
            fill: false,
            backgroundColor: chartColors.blue,
            borderColor: chartColors.blue,
            data: 
                dataTwoDay
            });
        }
    if(dataThreeDay[0] !== '') {
            datasetsArrayDay.push({
            label: "Shipped",
            fill: false,
            backgroundColor: chartColors.purple,
            borderColor: chartColors.purple,
            data: 
                dataThreeDay
            });
        }
    if(dataFourDay[0] !== '') {
            datasetsArrayDay.push({
            label: "Pending Manager Approval",
            fill: false,
            backgroundColor: chartColors.orange,
            borderColor: chartColors.orange,
            data: 
                dataFourDay
            });
        }
    if(dataFiveDay[0] !== '') {
            datasetsArrayDay.push({
            label: "Order Received",
            fill: false,
            backgroundColor: chartColors.green,
            borderColor: chartColors.green,
            data: 
                dataFiveDay
            });
        }
    if(dataSixDay[0] !== '') {
            datasetsArrayDay.push({
            label: "Pending Shipping",
            fill: false,
            backgroundColor: chartColors.yellow,
            borderColor: chartColors.yellow,
            data: 
                dataSixDay
            });
        }
    if(dataSevenDay[0] !== '') {
            datasetsArrayDay.push({
            label: "Complete Processing",
            fill: false,
            backgroundColor: chartColors.red,
            borderColor: chartColors.red,
            data: 
                dataSevenDay
            });
        }
    if(dataEightDay[0] !== '') {
            datasetsArrayDay.push({
            label: "Generating Quotation",
            fill: false,
            backgroundColor: chartColors.pink,
            borderColor: chartColors.pink,
            data: 
                dataEightDay
            });
        }
    if(dataNineDay[0] !== '') {
            datasetsArrayDay.push({
            label: "Pending PO",
            fill: false,
            backgroundColor: chartColors.darkg,
            borderColor: chartColors.darkg,
            data: 
                dataNineDay
            });
        }
    if(dataTenDay[0] !== '') {
            datasetsArrayDay.push({
            label: "Pending Start",
            fill: false,
            backgroundColor: chartColors.darkb,
            borderColor: chartColors.darkb,
            data: 
                dataTenDay
            });
        }
    if(dataElevenDay[0] !== '') {
        // console.log('dataEleven');
        // console.log(dataEleven[0]);
            datasetsArrayDay.push({
            label: "Customer Hold",
            fill: false,
            backgroundColor: chartColors.brown,
            borderColor: chartColors.brown,
            data: 
                dataElevenDay
            });
        }

    var config1 = {
      type: 'line',
     // maintainAspectRatio: false,
      data: {
        labels: update_time,
        datasets: datasetsArrayDay
        /*[ {
        label: "Processing",
        fill: false,
       // backgroundColor: chartColors.blue,
       // borderColor: chartColors.blue,
        data: 
            dataOneDay
        ,
        },{
        label: "Pending Wafer Service Approval",
        fill: false,
        backgroundColor: chartColors.blue,
        borderColor: chartColors.blue,
        data: 
            dataTwoDay
        ,
        },{
        label: "Shipped",
        fill: false,
        backgroundColor: chartColors.purple,
        borderColor: chartColors.purple,
        data: 
            dataThreeDay
        ,
        },{
        label: "Pending Manager Approval",
        fill: false,
        backgroundColor: chartColors.orange,
        borderColor: chartColors.orange,
        data: 
            dataFourDay
        ,
        },{
        label: "Order Received",
        fill: false,
        backgroundColor: chartColors.green,
        borderColor: chartColors.green,
        data: 
            dataFiveDay
        ,
        },{
        label: "Pending Shipping",
        fill: false,
        backgroundColor: chartColors.yellow,
        borderColor: chartColors.yellow,
        data: 
            dataSixDay
        ,
        },{
        label: "Complete Processing",
        fill: false,
        backgroundColor: chartColors.red,
        borderColor: chartColors.red,
        data: 
            dataSevenDay
        ,
        },{
        label: "Generating Quotation",
        fill: false,
        backgroundColor: chartColors.pink,
        borderColor: chartColors.pink,
        data: 
            dataEightDay
        ,
        },{
        label: "Pending PO",
        fill: false,
        backgroundColor: chartColors.darkg,
        borderColor: chartColors.darkg,
        data: 
            dataNineDay
        ,
        },{
        label: "Pending Start",
        fill: false,
        backgroundColor: chartColors.darkb,
        borderColor: chartColors.darkb,
        data: 
            dataTenDay
        ,
        },{
        label: "Customer Hold",
        fill: false,
        backgroundColor: chartColors.brown,
        borderColor: chartColors.brown,
        data: 
            dataElevenDay
        ,
        },]*/
    },
   
      options: {
        responsive: true,
        
     scales: {
      y: {
            display: true,
            title: {
              display: true,
              text: 'Number of days at status'
            },
            grid: {
                 display: false,
            }
          },
        x: {
        display: true,
        title: {
            display: true,
            text: 'Date'
        },
        grid: {
                display: false,
        }
        }
        
        },
        plugins: {
            title: {
                display: true,
                text: chart_title
            }
        },
      }
    };
    var ctx = document.getElementById("myChart1").getContext("2d");
    window.myLine = new Chart(ctx, config1);


   });
</script>
    <?= $this->Html->css('datatables.min.css') ?>
    <?= $this->Html->script('datatables.min.js') ?>
    <script src="https://cdn.datatables.net/scroller/2.0.0/js/dataTables.scroller.min.js"></script>
    <script>
// $(document).ready(function(){
//   var cc =   $('#excelbtn').attr('href');
//   if(cc !== undefined){
//     window.location.href = cc;
//   }
 
//   //alert(cc);
// });
 $(document).ready(function() {
   // $('#excelbtn').hide();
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
    function func(search_to,search_from){
        date1 =   new Date(search_to);
        date2 =   new Date(search_from);
        //alert(date1);
           // date1 = new Date(date1.value);
            //date2 = new Date(date2.value);
            var milli_secs = date1.getTime() - date2.getTime();
             
            // Convert the milli seconds to Days 
            var days = milli_secs / (1000 * 3600 * 24);
            return days;
           // document.getElementById("ans").innerHTML =
           // Math.round(Math.abs(days));
        }
             $(document).on('change','#searchtypes',function(){ 
                var type = $(this).val();
                var search_to = $('#search_to').val();
                 var search_from = $('#search_from').val();
                if(search_to !== '' && search_from != '') {
                    var dayss = func(search_to,search_from);
                    if(dayss <= 7 && (type == 2 || type == 3)){
                       swal({
                            text: "Please select date range more than a week.",
                            icon: "warning",
                        })
                        .then(function(willChange){
                            if (willChange) {
                                $('#searchtypes').val(0);
                                $('#searchtypes').trigger("chosen:updated");
                            } 
                        }); 
                        return false;    
                    }
                    if(dayss <= 30 && (type == 2)){
                       swal({
                            text: "Please select date range more than a month.",
                            icon: "warning",
                        })
                        .then(function(willChange){
                            if (willChange) {
                                $('#searchtypes').val(0);
                                $('#searchtypes').trigger("chosen:updated");
                            } 
                        }); 
                        return false;    
                    }
                }
             });

//    // $('.searchtypes').on('change', function () { 
//         var type = $(this).val();
//         alert(type);
//         var search_to = $('#search_to').val();
//         var search_from = $('#search_from').val();
//         if(search_to !== '' && search_from != '') {
//             var dayss = func(search_to,search_from);
//             if(dayss <= 7 && (type == 2 || type == 3) {
//  alert(dayss);
//             }
           
//         }
//     });
    $('#search_to').on('change', function () { 
        var to_date = $(this).val();
        var from_date = $('#search_from').val();
        var from = toDate(from_date);
        var to = toDate(to_date);
        var type = $('#searchtypes').val();
        if(from_date.length !== 0 ) {
            if(from > to) {
                swal({
                    text: "Select date greater than "+ from_date,
                    icon: "warning",
                });
                $('#search_to').val("");
                return false;
            }
            var dayss = func(to_date,from_date);
                    if(dayss <= 7 && (type == 2 || type == 3)){
                       swal({
                            text: "Please select date range more than a week.",
                            icon: "warning",
                        });
                        $('#search_to').val("");
                        return false;   
                    }
                    if(dayss <= 30 && (type == 2)){
                       swal({
                            text: "Please select date range more than a month.",
                            icon: "warning",
                        });
                        $('#search_to').val("");
                        return false;  
                    }
        }
    });
     $('#search_from').on('change', function () { 
        var from_date = $(this).val();
        var to_date = $('#search_to').val();
        var type = $('#searchtypes').val();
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
            var dayss = func(to_date,from_date);
                if(dayss <= 7 && (type == 2 || type == 3)){
                    swal({
                        text: "Please select date range more than a week.",
                        icon: "warning",
                    });
                    $('#search_from').val("");
                    return false;   
                }
                if(dayss <= 30 && (type == 2)){
                    swal({
                        text: "Please select date range more than a month.",
                        icon: "warning",
                    });
                    $('#search_from').val("");
                    return false;  
                }
            }
        });
    /** convert string into date */
    function toDate(dateStr) {
        var parts = dateStr.split("-")
        return new Date(parts[2], parts[0] - 1, parts[1])
    }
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
</script>