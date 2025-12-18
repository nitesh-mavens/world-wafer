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
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_CUSTOMER_DEPARTMENTS_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                         </h5>
                </div>
                <div class="ibox-content">
                    
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_TITLE_CUSTOMER_ORGANIZATION',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ABBREVIATED',$langarray) ?></th> 
                                            <th scope="col"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SALES_PERSON_EMAIL',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_PERSON_EMAIL',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_PURCHASE_PERSON_EMAIL',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORDER_SERIAL_LAST_COUNT',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_FROM',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SHIP_TO',$langarray) ?></th>
                                             
                                        </tr>
                                    </thead>
                                    <tbody>
                                         <?php
                                          $counter = 0;
                                        if(count($allData) > 0) {
                                            foreach ($allData as $data){ ?>
                                                <tr>
                                                    <td><?php echo $data['id'];?></td>
                                                    <td><?php echo $data['business_unit']['name'];?></td>
                                                    <td><?php echo $data['name'];?></td>
                                                    <td><?php echo $data['abbreviated_name'];?></td>
                                                    <td><?php echo $getstatus[$data['status']];?></td>
                                                    <td><?php echo h($data['sales_person_email']);?></td>
                                                    <td><?php echo $data['ship_person_email'];?></td>
                                                    <td><?php echo $data['purchase_person_email'];?></td>
                                                    <td><?php echo $data['last_order_count'];?></td>
                                                    <td><?php echo $data['ship_from_address'];?></td>
                                                    <td><?php echo $data['ship_to_address'];?></td>
                                                    <!--<td><?= h(($data['status'] == 0) ? "Active" : (($data['status'] == 1) ? "Inactive" :  "Suggested")) ?></td>-->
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
            responsive: true,
            lengthChange: false,
            pagingType: "full_numbers",
            searching: false,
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
                filename: 'DepartmentsExcel',
                title: 'null',
                exportOptions: {
                    format: {
                        body: function (data, row, column, node ) {
                            return column === 3 ? "\0" + data : data;
                        }
                      }
                   }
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