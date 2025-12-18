<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\OrderDocument[]|\Cake\Collection\CollectionInterface $orderDocuments
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
           <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_DOCUMENT_NAME_EXPORT',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                    <table class="footable table table-striped table-bordered table-hover m-t-md dataTables-list-buttons" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_VIEW_TITLE_DOCUMENT_NAME',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('USER_FIELD_USER_ROLE',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>
                              
                            </tr>
                        </thead>
                        <tbody>
                        <?php $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                        $count =  count($orderDocuments);
                        if(!empty($count >0 )){
                        foreach ($orderDocuments as $doc): ?>
                            <tr>
                                <td><?= h($doc->document_name) ?></td>
                                <td><?= h($this->Custom->getUserRoles($doc->user_role)) ?></td>
                                <td><?= h($this->Custom->modify($doc->order_status)) ?></td>
                                
                            </tr>
                            <?php $i++; 
                        endforeach; 
                        }else{ ?>
                        <tr><td colspan="11">No record found</td></tr><?php } ?>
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
                filename: 'DocumentNamesExcel',
                title: 'null',
              }
 
            ]

        });
    });
</script>
