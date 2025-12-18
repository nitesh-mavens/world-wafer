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
                    <h5><?= $this->Custom->getLangSettings('RECIPE_LISTING_TITLE',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                         </h5>
                </div>
                <div class="ibox-content">
                    
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">recipe_name</th>
                                            <th scope="col">Logical Recipe</th>
                                            <th scope="col">PDID</th>
                                            <th scope="col">Main PDID</th>
                                            <th scope="col">Customer Organisation Name</th>
                                            <th scope="col">Department Name</th>
                                            <th scope="col">Hex ID</th>
                                            <th scope="col">Tool Name</th>
                                            <th scope="col">recipe_type</th>
                                            <th scope="col">Process Type</th>
<!--                                            <th scope="col">Time (M)</th>
                                            <th scope="col">Temperature ©</th>
                                            <th scope="col">Ambient</th>-->
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                         <?php
                                          $counter = 0;
                                        if(count($csvdata)> 0) {
                                            foreach ($csvdata as $csv){ ?>
                                                <tr>
                                                    <td><?php echo $csv['0'];?></td>
                                                    <td class = "capitalize"><?php echo $csv['1'];?></td>
                                                    <td><?php echo $csv['2'];?></td>
                                                    <td><?php echo $csv['3'];?></td>
                                                    <td><?php echo $csv['4'];?></td>
                                                    <td><?php echo $csv['5'];?></td>
                                                    <td><?php echo $csv['6'];?></td>
                                                    <td><?php echo $csv['7'];?></td>
                                                    <td class = "capitalize"><?php echo $csv['8'];?></td>
                                                    <td><?php echo $csv['9'];?></td>
                                                    <td><?php echo $csv['10'];?></td>
                                                    
                                                    <?php 
//                                                    $html = '';
//                                                    if(!empty($csv['11'])){
//                                                       
//                                                        foreach($csv['11'] as $k => $param){
//                                                            if($param){
//                                                                $data = implode(",",$param);
//                                                                $html .= '<td>'.$data.'</td>';
//                                                            }else{
//                                                                $html .= '<td></td>';
//                                                            }
//                                                            
//                                                            
//                                                        }
//                                                        $html .= '<td></td>';
//                                                    }else{
//                                                        $html .= '<td></td><td></td><td></td>';
//                                                    }
//                                                    echo $html;
                                                    ?>
                                                    
                                                    
                                                    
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
            columnDefs: [{
              "targets": 'no-sort',
              "orderable": false,
            }],
            dom: '<"html5buttons"B>lTfgitp',
            buttons: [
                //{extend: 'csv'},
                {extend: 'excel', title: 'Downloaded File'},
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