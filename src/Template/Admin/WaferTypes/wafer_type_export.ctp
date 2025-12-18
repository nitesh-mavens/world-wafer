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
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_WAFER_TYPE_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                         </h5>
                </div>
                <div class="ibox-content">
                    
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                                    <thead>
                                        <tr>
                                            <?php if($this->request->action!='exportData'){?>
                                                <th scope="col">ID</th>
                                            <?php }?>
                                            <th scope="col"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('WAFER_TYPE_PART_NUMBER',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_COST',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_DESCRIPTION',$langarray) ?></th>
                                            <!--<th scope="col"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>-->
                                        </tr>
                                    </thead>
                                    <tbody>
                                         <?php
                                          $counter = 0;
                                        if(count($waferTypes) > 0) {
                                            foreach ($waferTypes as $waferType){ ?>
                                                <tr>
                                                    <?php if($this->request->action!='exportData'){?>
                                                        <td><?php echo $waferType['id'];?></td>
                                                    <?php }?>
                                                    <td class = "capitalize"><?php echo $waferType['wafer_type'];?></td>
                                                    <td><?php echo $waferType['waferid'];?></td>
                                                    <td><?php echo h($waferType['cost']);?></td>
                                                    <td><?php echo $waferType['site']['site_name'];?></td>
                                                    <td><?php echo $waferType['description'];?></td>
                                                    <!--<td><?= h(($waferType['status'] == 0) ? "Active" :  "Inactive") ?></td>-->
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
                filename: 'WaferTypeExcel',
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