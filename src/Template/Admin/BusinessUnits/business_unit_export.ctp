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
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                         </h5>
                </div>
                <div class="ibox-content">
                    
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_NAME',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_ABBR_NAME',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_TELEPHONE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_FAX',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_ADDRESS',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_POSTAL_CODE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_STATE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_CITY',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_PHYSICAL_TOWN',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_POSTAL_CODE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_STATE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_CITY',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_TOWN',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('ORGANIZATION_FIELD_SHIPPING_STREET',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('PROJECT_CODE',$langarray) ?></th>
                                            <!--<th scope="col"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>-->
                                        </tr>
                                    </thead>
                                    <tbody>
                                         <?php
                                          $counter = 0;
                                        if(count($alldata) > 0) {
                                            foreach ($alldata as $data){                                                 
                                                ?>
                                                <tr>
                                                    <td><?php echo $data['id'];?></td>
                                                    <td class = "capitalize"><?php echo $data['name'];?></td>
                                                    <td><?php echo $data['abbreviated_name'];?></td>
                                                    <td><?php echo $data['site']['site_name'];?></td>
                                                    <td><?php echo h($data['telephone_number']);?></td>
                                                    <td><?php echo $data['fax_number'];?></td>
                                                    <td><?php echo h($data['physical_street_address']);?></td>
                                                    <td><?php echo $data['physical_postal_code'];?></td>
                                                    <td><?php echo $data['physical_state'];?></td>
                                                    <td class = "capitalize"><?php echo $data['physical_city'];?></td>
                                                    <td><?php echo $data['physical_town'];?></td>
                                                    <td><?php echo $data['shipping_postal_code'];?></td>
                                                    <td><?php echo $data['shipping_state'];?></td>
                                                    <td class = "capitalize"><?php echo $data['shipping_city'];?></td>
                                                    <td><?php echo $data['shipping_town'];?></td>
                                                    <td><?php echo h($data['shipping_street_address']);?></td>
                                                    <td><?php echo h(($data['project_code_required'] == 0) ? "Yes" :  "No") ?></td>
                                                    <!--<td><?= h(($data['status'] == 0) ? "Active" :  "Inactive") ?></td>-->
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
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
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
                filename: 'OrganizationsExcel',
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