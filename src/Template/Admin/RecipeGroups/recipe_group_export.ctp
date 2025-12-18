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
                    <h5><?= $this->Custom->langSettings('RECIPE_GROUP_LISTING_TITLE',$setlanguage) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                         </h5>
                </div>
                <div class="ibox-content">
                    
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col"><?= $this->Custom->langSettings('RECIPE_GROUP_FIELD_ID',$setlanguage) ?></th>
                                            <th scope="col"><?= $this->Custom->langSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$setlanguage) ?></th>
                                            <th scope="col"><?= $this->Custom->langSettings('RECIPE_INCLUDED',$setlanguage) ?></th>
                                            <th scope="col"><?= $this->Custom->langSettings('TOOL_FIELD_COST',$setlanguage) ?></th>
                                            <th scope="col"><?= $this->Custom->langSettings('RECIPE_GROUP_FIELD_DESCRIPTION',$setlanguage) ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $counter = 0;
                                            if(count($recipeGroups) > 0) {
                                                foreach ($recipeGroups as $recipeGroup){ 
                                                    foreach($recipeGroup['recipe_group_relations'] as $recipeGroupRelation){ ?>
                                                        <tr>
                                                            <td><?php echo $recipeGroup['id'];?></td>
                                                            <td><?php echo $recipeGroup['groupname'];?></td>
                                                            <td><?php echo $recipeGroup['wafer_type']['wafer_type'];?></td>
                                                            <td><?php echo $recipeGroupRelation['recipe']['recipe_name'];?></td>
                                                            <td><?php echo $recipeGroupRelation['cost'];?></td>
                                                            <td><?php echo $recipeGroup['group_description'];?></td>
                                                        </tr>
                                                    <?php }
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
                filename: 'RecipeGroupsExcel',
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