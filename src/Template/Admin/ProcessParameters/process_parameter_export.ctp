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
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                         </h5>
                </div>
                <div class="ibox-content">
                    
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_NAME',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_KEYWORDS',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_DESCRIPTION',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_INCLUDE_IN_RECIPE',$langarray) ?></th>
                                            <!--<th scope="col"><?= $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_HAS_FINITE_SEARCH_OPTION',$langarray) ?></th>-->
                                            <!--<th scope="col"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>-->
                                        </tr>
                                    </thead>
                                    <tbody>
                                         <?php
                                          $counter = 0;
                                        if(count($processParameters) > 0) {
                                            foreach ($processParameters as $processParameter){ ?>
                                                <tr>
                                                    <td><?php echo $processParameter['id'];?></td>
                                                    <td><?php echo $processParameter['process_type']['process_type'];?></td>
                                                    <td><?php echo $processParameter['parameter_name'];?></td>
                                                    <td><?php echo $processParameter['keywords'];?></td>
                                                    <td><?php echo $processParameter['process_type']['site']['site_name'];?></td>
                                                    <td><?php echo $processParameter['measurement_type']['measurement_type_name'];?></td>
                                                    <td><?php echo $processParameter['description'];?></td>
                                                    <td><?= h(($processParameter['include_in_recipe'] == 0) ? "No" :  "Yes") ?></td>
                                                    <!--<td><?= h(($processParameter['finite_options'] == 0) ? "No" :  "Yes") ?></td>-->
                                                    <!--<td><?= h(($processParameter['status'] == 0) ? "Active" :  "Inactive") ?></td>-->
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
<script>
    $(document).ready(function () {
        $('.dataTables-list-buttons').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            responsive: true,
            searching: false,
            pagingType: "full_numbers",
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
                filename: 'ProcessParameterExcel',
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
</script>