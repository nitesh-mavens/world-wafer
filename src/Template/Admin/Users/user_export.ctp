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
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_USERS_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                         </h5>
                </div>
                <div class="ibox-content">
                    
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('USER_FIELD_FIRST',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('USER_FIELD_LAST',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('USER_FIELD_PHONE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('USER_FIELD_EMAIL',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('USER_FIELD_USER_ROLE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('USER_FIELD_SIVIEW',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('USER_FIELD_EMPLOYEE_ID',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('USER_FIELD_APPROVER',$langarray) ?></th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                         <?php
                                          $counter = 0;
                                        if(count($allusers) > 0) {
                                            foreach ($allusers as $user){ ?>
                                                <tr>
                                                    <td><?php echo $user['id'];?></td>
                                                    <td class = "capitalize"><?php echo $user['first_name'];?></td>
                                                    <td><?php echo $user['last_name'];?></td>
                                                    <td><?php echo h($user['phone']);?></td>
                                                    <td><?php echo $user['email'];?></td>
                                                    <td><?php echo str_replace("_", " ", $user['user_role']['role']);?></td>
                                                    <td><?php echo $user['siview_userid'];?></td>
                                                    <td><?= h(($user['status'] == 0) ? "Active" : (($user['status'] == 1) ? "Inactive" : "Unconfirmed")) ?></td>
                                                    <td><?php echo $user['Departments']['name'];?></td>
                                                    <td><?php echo $user['BusinessUnits']['name'];?></td>

                                                    <td><?php echo $user['employee_id'];?></td>
                                                    <td class = "capitalize"><?php echo $user['Managers']['first_name'].''.$user['Managers']['last_name'];?></td>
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
                filename: 'UsersExcel',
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