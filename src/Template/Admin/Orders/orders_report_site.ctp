<?php
    /**
     * @var \App\View\AppView $this
     * @var \App\Model\Entity\Order[]|\Cake\Collection\CollectionInterface $orders
     */
    use Cake\Core\Configure;
     $user = $this->request->session()->read('Auth.User');
     $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
     $markupSiteValue = Configure::read('markup_site_value');
     $discount_included_site_id = Configure::read('discount_included_site_id');
     $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
     $discountWaferCount = Configure::read('discount_wafer_count');
     $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
     $order_reports_tem = Configure::read('order_reports_tem');
     $flag = 0;
   
   // echo $searchordersiteid; exit;
?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title comp-order">
                    <h5><?= $this->Custom->getLangSettings('ORDERS_REPORT_SITE', $langarray) ?></h5>
                    <div class="ibox-tools">

                    </div>
                </div>
                <div class="ibox-content">
                    

                        <?= $this->Form->create(null, ['class' => 'form-horizontal', 'id' => 'searchForm', 'type' => 'get']) ?>
                        <div class="row">
                       <div class="col-lg-3 search-box-height">
                            <div class="form-group search-mar">
                                <?php if(isset($searchordertype)){
                                   // echo $searchordertype; exit;
                                        $searchordertypes =  $searchordertype;
                                    }else{
                                        $searchordertypes =  '';
                                    }
                                ?> 
                                 
                                <?php echo $this->Form->control('order_type', ['required'=>false,'options'=>array('0'=>'Billback ', '1'=>'NonBillback','2'=>'Both'),'class' => 'chosen-select' ,'value' => $searchordertypes, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                            </div>
                        </div>
                       <div class="col-lg-3 search-box-height">
                            <div class="form-group search-mar">
                                <?php if(isset($searchordersiteid)){
                                        $searchordersiteids =  $searchordersiteid;
                                    }else{
                                        $searchordersiteids =  '';
                                    }
                                ?> 
                                <?php echo $this->Form->control('site_id', ['required'=>false,'options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchordersiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                            </div>
                        </div>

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
                       </div><div class="row">
                        <div class="col-md-4 pull-right text-right top-margin">
                            <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SEARCH', $langarray), ['class' => "btn btn-primary", 'id' => "search_filter"]); ?>
                            <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CLEAR', $langarray), array('controller' => 'orders', 'action' => 'orders-report-site'), array('class' => 'btn btn-white')); ?>
                           
                        </div>

                    </div>
                                     <?= $this->Form->end() ?>

                   

                   <div class="table-responsive" >
                        <?php 
                        if(count($orders) > 0) {
                            echo $this->Html->link('Download Excel', array('controller' => 'orders', 'action' => 'orderReportExport',$search_requestdate_from,$search_requestdate_to,'Site',$searchordersiteids,$searchordertypes), array('class' => 'btn btn-primary')); 
                        }
                        else{
                            echo $this->Html->link('Download Excel', array('controller' => 'orders', 'action' => 'orderReportExport',$search_requestdate_from,$search_requestdate_to,'Site',$searchordersiteids,$searchordertypes), array('class' => 'btn btn-primary excel_btn','style' => 'display:none')); 
                        }
                        ?>
                    <table class="table table-striped table-bordered table-hover" >
                        <thead>
                            <tr>
                                <!-- <th scope="col">ID</th> -->
                                <th scope="col" nowrap="">ID</th>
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
                                <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE',$langarray) ?></th>
                                <th scope="col" nowrap=""><?= $this->Custom->getLangSettings('TAG_NAME',$langarray) ?></th>

                                <th scope="col" nowrap="">Wafer cost (TTCA ALBANY)</th>
                                <th scope="col" nowrap="">Process cost (TTCA ALBANY)</th>
                                <th scope="col" nowrap="">Mark up (TTCA ALBANY)</th>
                                <th scope="col" nowrap="">Total cost (TTCA ALBANY)</th>
                                <th scope="col" nowrap="">Wafer cost (CRD JAPAN)</th>
                                <th scope="col" nowrap="">Process cost (CRD JAPAN)</th>
                                <th scope="col" nowrap="">Mark up (CRD JAPAN)</th>
                                <th scope="col" nowrap="">Total cost (CRD JAPAN)</th>
                                <th scope="col" nowrap="">Wafer cost (TIA)</th>
                                <th scope="col" nowrap="">Process cost (TIA)</th>
                                <th scope="col" nowrap="">Management cost (TIA)</th>
                                <th scope="col" nowrap="">Total cost (TIA)</th>
                                <th scope="col" nowrap="">Wafer cost (LT)</th>
                                <th scope="col" nowrap="">Wafer cost (IMEC)</th>
                                <th scope="col" nowrap="">Processing cost (LT)</th>
                                <th scope="col" nowrap="">Processing cost (IMEC)</th>
                                <th scope="col" nowrap="">Imec EUV time Cost (Hour) (IMEC)</th>
                                <th scope="col" nowrap="">Imec EUV time Cost (IMEC)</th>
                                <?php if($order_reports_tem == 0) { ?>
                                <th scope="col" nowrap="">TEM time (LT)</th>
                                <th scope="col" nowrap="">TEM time (IMEC)</th>
                                <?php  } ?>
                                <th scope="col" nowrap="">Imec Total cost (IMEC)</th>  

                                <?php /*<th scope="col"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('ORDER_FIELD_SHIPPING_TO',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE',$langarray) ?></th>
                                <th scope="col"><?= $this->Custom->getLangSettings('ORDER_FIELD_IS_CHARGEABLE',$langarray) ?></th>*/  ?>
                                
                                
                                
                            </tr>
                        </thead>
                        <tbody id="data-grid_processing-1">
                            <?php 
                            //echo "<pre>"; print_r($transportOrders); exit;
                            if(count($transportOrders) > 0) {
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
                    <input type="hidden" id="excel_btn" value = "<?php echo $flag?>">
                  </div> 









                   
                </div>



            </div>
        </div>


    </div>


</div>
<?= $this->Html->css('datatables.min.css') ?>
<?= $this->Html->script('datatables.min.js') ?>
<script src="https://cdn.datatables.net/scroller/2.0.0/js/dataTables.scroller.min.js"></script>

<script>

 $(document).ready(function() {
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
    /*$('#search_from').datepicker('setEndDate', new Date("<?php echo $search_requestdate_to;?>"));
    $('#search_to').datepicker('setStartDate', new Date("<?php echo $search_requestdate_from;?>")); */
     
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
    });
     $('#search_from').on('change', function () { 
        var from_date = $(this).val();
        var to_date = $('#search_to').val();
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

    <?php /*if($search_requestdate_from != "" || $search_requestdate_to != ""){ ?>
        $('.buttons-html5').trigger('click');
    <?php } */ ?>

    /*$("#search_filter").click(function(this){
      alert("The paragraph was clicked.");
      this.form.submit();
      $('.buttons-html5').trigger('click');
    });*/


   


 });
</script>