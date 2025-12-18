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
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_LANGUAGE_SETTINGS_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                         </h5>
                </div>
                <div class="ibox-content">
                    
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Language Variable</th>
                                            <th scope="col">English Title</th>
                                            <th scope="col">Japanese Title</th>
                                            <th scope="col">English HelpText</th>
                                            <th scope="col">Japanese HelpText</th>
                                            <!-- <th scope="col">Status</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                         <?php
                                          $counter = 0;
                                        if(count($languageSettings) > 0) {
                                            foreach ($languageSettings as $languageSetting){ ?>
                                                <tr>
                                                <td><?php echo $languageSetting['id'];?></td>
                                                <td><?php echo $languageSetting['language_variable'];?></td>
                                                <td><?php echo $languageSetting['lang_eng'];?></td>
                                                <td><?php echo $languageSetting['lang_jap'];?></td>
                                                <td><?php echo $languageSetting['help_eng'];?></td>
                                                <td><?php echo $languageSetting['help_japp'];?></td>
                                                <!-- <td><?php echo (($languageSetting['status'] == 0 ) ? "active" : "inactive") ?></td> -->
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
                filename: 'LanguageSettingsExcel',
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