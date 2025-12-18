<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ShippingCharge[]|\Cake\Collection\CollectionInterface $shippingCharges
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
             
            <div class="ibox float-e-margins doc-mar-bott">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_SHIPPING_EXPORT',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                   <div class="table-responsive">
                   <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col"><?= $this->Custom->getLangSettings('SHIPPING_CHARGE_FIELD',$langarray) ?></th>                                 
                                <th scope="col"><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?></th>                                 
                            </tr>
                        </thead>
                        <tbody>
      <?php foreach ($shippingCharges as $shippingCharge): ?>
            <tr>
                <td><?= $shippingCharge->id;?></td>
                <td><?php  echo $shippingCharge->charge; ?></td>                
                <td><?php  echo $shippingCharge->organization->abbreviated_name;  ?></td>
                 
            </tr>
            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="12">
                                <ul class="pagination pull-right"></ul>
                            </td>
                        </tr>
                        </tfoot>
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
                filename: 'ShippingChargesExcel',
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