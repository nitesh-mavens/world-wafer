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
?>
<div class="wrapper-content-inner animated fadeInRight">
    
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title comp-order">
                    <h5><?= $this->Custom->langSettings('ORDERS_REPORT', $setlanguage) ?></h5>
                    <div class="ibox-tools">

                    </div>
                </div>
                <div class="ibox-content">
                    <div class="row">

                        <?= $this->Form->create(null, ['class' => 'form-horizontal', 'id' => 'searchForm', 'type' => 'get']) ?>

                       

                        <div class="col-md-3" id="data_1"> <div class="form-group" ><div class="col-lg-12">
                            <div class="input-group ">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    <input type="text" class="form-control" id="search_from" value="<?php echo $search_requestdate_from; ?>" placeholder="<?= $this->Custom->langSettings('SEARCH_FROM_DATE', $setlanguage) ?>" id="search_requestdate_from" name="search_requestdate_from">
                                </div></div>
                            </div>
                        </div> 

                        <div class="col-md-3" id="data_1"> <div class="form-group" ><div class="col-lg-12">
                            <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    <input type="text" class="form-control" id="search_to" value="<?php echo $search_requestdate_to; ?>" placeholder="<?= $this->Custom->langSettings('SEARCH_TO_DATE', $setlanguage) ?>" id="search_requestdate_to" name="search_requestdate_to">
                                </div></div>
                            </div>
                        </div> 
                       
                        


                        <div class="col-md-6 text-right top-margin">
                            <?php echo $this->Form->button($this->Custom->langSettings('COMMON_SEARCH', $setlanguage), ['class' => "btn btn-primary", 'id' => "search_filter"]); ?>
                            <?php echo $this->Html->link($this->Custom->langSettings('COMMON_CLEAR', $setlanguage), array('controller' => 'orders', 'action' => 'orders-report'), array('class' => 'btn btn-white')); ?>
                            <?= $this->Form->end() ?>
                        </div>

                    </div>


                   

                   <div class="table-responsive" >
                        <?php 
                        if(count($orders) > 0) {
                            echo $this->Html->link('Download Excel', array('controller' => 'orders', 'action' => 'orderReportExport',$search_requestdate_from,$search_requestdate_to), array('class' => 'btn btn-primary')); 
                        }
                        ?>
                    <table class="table table-striped table-bordered table-hover" >
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col"><?= $this->Custom->langSettings('SHIPPED_DATE',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_ORDER_FOR',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM',$setlanguage) ?></th>
                                <th scope="col">Company</th>
                                <th scope="col">BU</th>
                                <th scope="col">Project #</th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_DEPT_CODE',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_IDT_NUMBER',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_ASSIGN_LOT_ID',$setlanguage) ?></th>
                                <th scope="col">Site</th> 
                                <th scope="col" nowrap=""># of wafers</th>
                                <th scope="col" nowrap="">Wafer cost (TTCA ALBANY)</th>
                                <th scope="col" nowrap="">Process cost (TTCA ALBANY)</th>
                                <th scope="col" nowrap="">Mark up (TTCA ALBANY)</th>
                                <th scope="col">Total cost (TTCA ALBANY)</th>
                                <th scope="col" nowrap="">Wafer cost (ITD JAPAN)</th>
                                <th scope="col" nowrap="">Process cost (ITD JAPAN)</th>
                                <th scope="col" nowrap="">Mark up (ITD JAPAN)</th>
                                <th scope="col">Total cost (ITD JAPAN)</th>
                                <th scope="col" nowrap="">Wafer cost (TIA)</th>
                                <th scope="col" nowrap="">Process cost (TIA)</th>
                                <th scope="col" nowrap="">Management cost (TIA)</th>
                                <th scope="col">Total cost (TIA)</th>
                                <?php /*<th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_ENGINEER_IN_CHARGE',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_EXPIDITE_FLAG',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_INTERNAL_PRIORITY',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_SHIPPING_TO',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_WAFER_PROVIDED_BY',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_COMING_FROM',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_COAT_CHECK',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_WAFER_TYPE',$setlanguage) ?></th>
                                <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_IS_CHARGEABLE',$setlanguage) ?></th>*/  ?>
                                
                                
                                
                            </tr>
                        </thead>
                        <tbody id="data-grid_processing-1">
                            <?php 
                                $markupSite = Configure::read('markup_site_id');
                                $discountSiteValue = Configure::read('discount_site_value');
                                $counter = 0;
                                if(count($orders) > 0) {
                                          
                                    foreach ($orders as $order){ 
                                        $discount = (in_array($order['site_id'], $discount_included_site_id) &&  $order['wafer_count'] >= 17 ) ? "yes":"no";
                                          //echo $slotCount; die();
                                            
                                        if($order['shipped_date']){
                                            $parts = explode('-',$order['shipped_date']->i18nFormat('MM-dd-yyyy'));
                                            $order['shipped_date'] = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
                                       }
                                        $bu = 'None';

                                        if($order['Bu'] && !empty($order['Bu'])){
                                            $bu = $order['Bu']['name'];
                                        }
                                        if($order['wafer_provided_by'] == 0){
                                            $wafer_cost = "";
                                            $total_wafer_cost = 0;
                                            $markup_wafer_cost = 0;

                                        }else{
                                           $wafer_cost =  $order['wafer_cost'];
                                           $total_wafer_cost = $order['wafer_cost']*$order['wafer_count'];
                                           $markup_wafer_cost = ($total_wafer_cost * $markupSiteValue[$order['site_id']])/100;
                                           $markup_wafer_cost = number_format($markup_wafer_cost,2,".","");
//                                           if(is_float($markup_wafer_cost)){
//                                               $markup_wafer_cost = number_format($markup_wafer_cost,2);
//                                           }
                                        }

                                         $final = array(); $pre_cost = 0;
                                         foreach($order['order_details'] as $orderdetail){
                                            //pr($orderdetail);
                                            $pre_cost =  $final[$orderdetail['site_id']]['totalProcesCost']??0;
                                            if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                                                $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0;
                                            }else{
                                                $pre_markup = $final[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost;
                                            }
                                            //$pre_markup = $final[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost;
                                           
                                            if($order['wafer_count'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                                                $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']));            
                                            } 
                                            else{
                                                 $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+$orderdetail['total_slots_cost']);
                                            }
                                           $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];
                                           $markupValue = $markupSiteValue[$orderdetail['site_id']];
                                            if (in_array($orderdetail['site_id'], $markupSite)) {
                                                if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                                                    //$final[$orderdetail['site_id']]['mark_up'] = (intval($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100)));
                                                    $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(($orderdetail['total_slots_cost'] * $markupValue)/100);
                                                }else{
                                                    $result = ($pre_markup+(($orderdetail['total_slots_cost'] * $markupValue)/100));
                                                    //$result = number_format($result,2);
//                                                    if(is_float($result)){
//                                                        $result = number_format($result,2);
//                                                    }
                                                    $final[$orderdetail['site_id']]['mark_up'] = $result;
                                                }
                                                //$final[$orderdetail['site_id']]['mark_up'] = ($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100));
                                            }else{
                                              $final[$orderdetail['site_id']]['mark_up'] = 0;
                                            }
                                            $final[$orderdetail['site_id']]['tool_cost'] = $orderdetail['tool_cost'];   
                                         }
                                         $i = 1; $total_process_cost = array(); $total_markup = array(); $total_cost = array();
                                            
                                         foreach ($final as  $k => $value) {
                                                if($i != 1){ 
                                                    //$total_process_cost .=  ", ";  
                                                } 
                                                //$total_process_cost[$k] = $value['currency_symbol'].$value['totalProcesCost'];
                                                
                                                $total_cost[$k] = $value['totalProcesCost'];
                                                if(in_array($k,$discount_included_site_id) && $discount == "yes"){
                                                    $total_cost[$k] = (($total_cost[$k] * $discountSiteValue[$k] )/100);
                                                    $value['totalProcesCost'] =  $total_cost[$k];
                                                    $value['mark_up'] = (($total_cost[$k] * $markupSiteValue[$k]) /100);
                                                }
                                                if($value['mark_up'] > 0){
                                                    if($i != 1){
                                                        //$total_markup .=  ", "; 
                                                    }
                                                    if(!in_array($k,$wafer_cost_not_included_site_id)){
                                                        $total_markup[$k] = $value['currency_symbol'].number_format($value['mark_up'],2,".","");
                                                        //$total_process_cost[$k] = $value['currency_symbol'].number_format($value['totalProcesCost'],2);
                                                    }else{
                                                        $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['currency_symbol'].round($value['mark_up']) : $value['currency_symbol'].(int)$value['mark_up'];
                                                        //$total_markup[$k] = $value['currency_symbol'].round($value['mark_up']);
                                                    }
                                                    //$total_markup[$k] = $value['currency_symbol'].$value['mark_up'];
                                                    if(isset($total_cost[$k])){
                                                        $total_cost[$k] = $total_cost[$k] + $value['mark_up'];
                                                    }else{
                                                        $total_cost[$k] = $total_markup[$k];
                                                    }
                                                }
                                                if(!in_array($k,$wafer_cost_not_included_site_id)){
                                                    $total_cost[$k] += $total_wafer_cost;
                                                    $total_process_cost[$k] = $value['currency_symbol'].number_format($value['totalProcesCost'],2,".","");
                                                }else{
                                                    //$total_process_cost[$k] = $value['currency_symbol'].$value['totalProcesCost'];
                                                    $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['currency_symbol'].$value['totalProcesCost'] : $value['currency_symbol'].(int)$value['totalProcesCost'];
                                                }

                                                $i++;
                                            }
                                            if(isset($total_cost[1])){
                                                $albany_cost = $this->Custom->getSiteCurrencySymbol(1).number_format($total_cost[1],2,".","");
                                            }else{
                                                if($total_wafer_cost){
                                                    $albany_cost = $this->Custom->getSiteCurrencySymbol(1).number_format($total_wafer_cost,2,".","");
                                                }else{
                                                    $albany_cost = $this->Custom->getSiteCurrencySymbol(1).'0.00';
                                                }
                                                
                                            }

                                        ?>
                                            <tr>
                                                <td><?php echo $order['id'];?></td>
                                                <td><?php echo $order['shipped_date'];?></td>
                                                <td><?php echo $order['request_id'];?></td>
                                                <td><?php echo $order['user']['first_name'] . ' ' . $order['user']['last_name']; ?></td>
                                                <td><?php echo $order['program'];?></td>
                                                <td><?php echo $order['user']['BusinessUnits']['name'];?></td>
                                                <td><?php echo $bu;?></td>
                                                <td><?php echo $order['project_number'];?></td>
                                                <td><?php echo $order['dept_code'];?></td>
                                                <td><?php echo $order['itd_number'];?></td>
                                                <td><?php echo $order['lotid'];?></td>
                                                <td><?php echo $sites[$order['site_id']];?></td> 
                                                <td><?php echo $order['wafer_count'];?></td>
                                                <td><?= ($total_wafer_cost) ? $this->Custom->getSiteCurrencySymbol(1).number_format($total_wafer_cost,2,".","") : $this->Custom->getSiteCurrencySymbol(1).'0.00' ?></td>
                                                <td><?= (isset($total_process_cost[1]) ? $total_process_cost[1] : $this->Custom->getSiteCurrencySymbol(1).'0.00')?></td>
                                                <td><?= (isset($total_markup[1]) ? $total_markup[1] : $this->Custom->getSiteCurrencySymbol(1).'0.00')?></td>
                                                <td><?= $albany_cost ?></td>
                                                <td><?= $this->Custom->getSiteCurrencySymbol(2).'0'?></td>
                                                <td><?= (isset($total_process_cost[2]) ? $total_process_cost[2] : $this->Custom->getSiteCurrencySymbol(2).'0')?></td>
                                                <td><?= (isset($total_markup[2]) ? $total_markup[2] : $this->Custom->getSiteCurrencySymbol(2).'0')?></td>
                                                <td><?= (isset($total_cost[2]) ? $this->Custom->getSiteCurrencySymbol(2).round($total_cost[2]) : $this->Custom->getSiteCurrencySymbol(2).'0')?></td>
                                                <!-- TIA Site Work-->
                                                <td><?= $this->Custom->getSiteCurrencySymbol(4).'0'?></td>
                                                <td><?= (isset($total_process_cost[4]) ? $total_process_cost[4] : $this->Custom->getSiteCurrencySymbol(4).'0')?></td>
                                                <td><?= (isset($total_markup[4]) ? $total_markup[4] : $this->Custom->getSiteCurrencySymbol(4).'0')?></td>
                                                <td><?= (isset($total_cost[4]) ? $this->Custom->getSiteCurrencySymbol(4).(int)$total_cost[4] : $this->Custom->getSiteCurrencySymbol(4).'0')?></td>
                                                <?php /*<td><?php echo $order['program'];?></td>
                                                <td><?php echo $order['engineer']['first_name'] . ' ' . $order['engineer']['last_name']; ?></td>
                                                <td><?= ($order['expidite_flag'] == 0 ) ? "No" : "YES";?></td>
                                                <td><?php echo $order['confidential_level'];?></td>
                                                <td><?= ($order['internal_priority'] == 0) ? "Normal" : ($order['internal_priority'] == 1 ? "Medium" : "High"); ?></td>
                                                <td><?= $order['shipping_to']; ?></td>
                                                <td><?= ($order['wafer_provided_by'] == 0) ? "Customer" : "TTCA Albany"; ?></td>
                                                <td><?= $order['coming_from']; ?></td>
                                                <td><?= $order['coat_check']; ?></td>
                                                <td><?= $order['WaferTypes']['wafer_type']; ?></td>
                                                <td><?= ($order['order_chargeable'] == 0) ? "No" : "Yes"; ?></td>*/ ?>
                                                                                               
                                            </tr>
                                        <?php 
                                    }
                                }  
                            ?> 


                        </tbody>
                    </table>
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
     
    $("#search_from").datepicker({ autoclose: true,todayHighlight: true,format: 'mm-dd-yyyy',changeYear: true }).on('changeDate', dateChanged);
    $("#search_to").datepicker({ autoclose: true,todayHighlight: true,format: 'mm-dd-yyyy',minDate: "<?php //echo $min_date;?>"}).on('changeDate', dateChange);
    $('#search_from').datepicker('setEndDate', new Date("<?php echo $search_requestdate_to;?>"));
    $('#search_to').datepicker('setStartDate', new Date("<?php echo $search_requestdate_from;?>")); 
     
    function dateChange(ev) {
        console.log(ev.date);
       $('#search_from').datepicker('setEndDate', ev.date);        
    }
    function dateChanged(ev) {
       $('#search_to').datepicker('setStartDate', ev.date);        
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