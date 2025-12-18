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
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_TOOLS_AREA_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                         </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_TOOL_AREA',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('TOOL_AREA_FIELD_DESCRIPTION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $counter = 0;
                                if(count($toolsAreas) > 0) {
                                    //echo '<pre>'; print_r($toolsAreas); exit;
                                    foreach ($toolsAreas as $toolsArea){ ?>
                                        <tr>
                                            <td><?php echo $toolsArea['id'];?></td>
                                            <td class = "capitalize"><?php echo $toolsArea['area'];?></td>
                                            <td><?php echo $toolsArea['description'];?></td>
                                            <td><?php echo $toolsArea['site']['site_name'];?></td>
                                        </tr>
                                    <?php }
                                }?>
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
                filename: 'ToolsAreaExcel',
                title: 'null',}
            ]

        });
    });
</script>