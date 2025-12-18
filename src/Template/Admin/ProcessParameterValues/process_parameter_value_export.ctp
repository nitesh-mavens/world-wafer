<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe[]|\Cake\Collection\CollectionInterface $recipes
 */
use Cake\Core\Configure;
?>
<style>
    .none{display: none;}
</style>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_VALUES_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                         </h5>
                </div>
                <div class="ibox-content">
                    
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                                    <thead>
                                        <tr>
                                           <?php /*  <th scope="col">ID</th> */?>
                                            
                                            <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_NAME',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_VALUE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_TYPE_FIELD_TYPE',$langarray) ?></th>
                                            <!--<th scope="col"><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE',$langarray) ?></th>-->
                                            <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_VALUE_FIELD_DESCRIPTION',$langarray) ?></th>
                                            <!--<th scope="col"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>-->
                                        </tr>
                                    </thead>
                                    <tbody id="data-grid_processing">
                                         <?php 
                                          $counter = 0;
                                        if(count($processParameterValues) > 0) {
                                            foreach ($processParameterValues as $processParameterValue){ ?>
                                                <tr>
                                                    <?php /* <td><?php echo $processParameterValue['id'];?></td> */?>
                                                    <td><?php echo $processParameterValue['process_parameter']['parameter_name'];?></td>
                                                    <td><?php echo $processParameterValue['parameter_value'];?></td>
                                                    <td><?php echo $processParameterValue['process_parameter']['process_type']['site']['site_name'];?></td>
                                                    <td><?php echo $processParameterValue['process_parameter']['process_type']['process_type'];?></td>
                                                   <!-- <td><?php echo $processParameterValue['measurement_unit'];?></td>-->
                                                    <td><?php echo $processParameterValue['description'];?></td>
                                                    <!--<td><?= h(($processParameterValue['status'] == 0) ? "Active" :  "Inactive") ?></td>-->
                                                </tr>
                                                
                                        <?php }   }                                           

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
//    lTfgitp
    $(document).ready(function () {
        $('.dataTables-list-buttons').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            searching: false,
            responsive: true,
            //searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "targets": 'no-sort',
              "orderable": false,
            }],
            dom: '<"html5buttons"B><lf<t>pi>',
            buttons: [
                //{extend: 'csv'},
                //{extend: 'excel', title: 'Downloaded File'},
                {extend: 'excelHtml5',
                filename: 'ProcessParameterValueExcel',
                title: 'null',
              }
                //{extend: 'pdf', title: 'Downloaded File'},
//                {extend: 'print',
//                customize: function (win){
//                          $(win.document.body).addClass('white-bg');
//                          $(win.document.body).css('font-size', '10px');
//                          $(win.document.body).find('table')
//                                  .addClass('compact')
//                                  .css('font-size', 'inherit');
//                  }
//                }
            ]

        });
    });
    

    
//    $(document).ready(function() {
//        var dataTable =  $('.dataTables-list-buttons').DataTable( {
//            pageLength: 25,
//            bPaginate: true,
//            lengthChange: false,
//            pagingType: "full_numbers",
//            responsive: true,
//            serverSide: true,
//            searching: false,
//            ordering: false,
//            language: {
//                paginate: {
//                    first: "<<",
//                    last: ">>",
//                    previous: "<",
//                    next: ">"
//                }
//            },
//            columnDefs: [{
//              "targets": 'no-sort',
//              "orderable": false,
//            }],
//            dom: 'lBfrti',
//            buttons: [
//                {
//                extend: 'excel',
//                action: newExportAction
//                },
//            ],
//            ajax:{
//                url : base_url + "admin/process-parameter-values/value-export", // json datasource
//                type: "post",  // method  , by default get
//                error: function(){  // error handling
//                    $(".data-grid-error").html("");
//                    $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                    $("#data-grid_processing").css("display","none");
//                }
//            },
//            //dom: "frtiS",
//            scrollY: 600,
//            deferRender: true,
//            language: {
//                 "infoFiltered": " "
//            },
//            scroller: {
//                loadingIndicator: true
//            }
//        });
//    });
    
//    $(document).ready(function() {
//        $('.dataTables-list-buttons').DataTable( {
//            serverSide: true,
//            pageLength: 25,
//            //bPaginate: false,
//            lengthMenu: [[25, 100, 50000], [25, 100, "All"]],
//            ordering: false,
//            searching: false,
//            dom: 'lBfrtip',
//            
//            buttons: [
//                {
//                extend: 'excel',
//                action: newExportAction
//                },
//            ],
//            
//            //sAjaxSource: base_url + "admin/process-parameter-values/value-export",
//            ajax: function ( data, callback, settings ) {
//                console.log(callback);
//                var out = [];
//
//                for ( var i=data.start, ien=data.start+data.length ; i<ien ; i++ ) {
//                    out.push( [ i+'-1', i+'-2', i+'-3', i+'-4', i+'-5', i+'-6', i+'-7' ] );
//                }
//                setTimeout( function () {
//                    callback( {
//                        draw: data.draw,
//                        data: out,
//                        recordsTotal: 50000,
//                        recordsFiltered: 50000
//                    } );
//                }, 50 );
//            },
//            scrollY: 800,
//            scroller: {
//                loadingIndicator: true
//            },
//        } );
//    } );
</script>