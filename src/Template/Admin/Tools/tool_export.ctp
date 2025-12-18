<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe[]|\Cake\Collection\CollectionInterface $recipes
 */
use Cake\Core\Configure;
$tools_site_change_permission = Configure::read('tools_site_change_permission');
?>
<style>
    .none{display: none;}
</style>
<?php $action = ($this->request->action!='exportData') ? "export_with_id" : "export_without_id"; ?>
<input type="hidden" id="action_value" value="<?=$action?>">
    <div class="row">
        <?php $disabled = 'disabled';
        if(in_array($user_role_id,$tools_site_change_permission)){
            $disabled = '';
        }
        else { ?>
        <input type ="hidden" name = "site_id" value ="<?=$selectedSites?>">
        <?php }  ?>
        
        <div class="col-md-4 col-sm-6 col-xs-12  <?=(!empty($sheetData))?'hidden':'';?>">
            <div class="form-group height-label"><label class="col-lg-12 control-label">Select Site</label>
                <div class="col-lg-12">
                    <select name = "site_id" id = "site_id" class="form-control" <?=$disabled?>>
                    <option value = "all" >All</option>;
                        <?php foreach($sites as $key => $val) { ?>
                            <?php $sel = ($key == $selectedSites) ? "selected" : ""?>
                        <option <?php echo $sel; ?> value = <?=$key?> > <?=$val?> </option>;
                        <?php } ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <br>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('SIDEBAR_MENU_TOOl_EXPORT',$langarray) ?>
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
                                            <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESS_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_NAME',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_OWNER_EMAIL',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_MANUFACTURER',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_HEX_ID',$langarray) ?></th>
                                         <!--<th scope="col"><?= $this->Custom->langSettings   ('TOOL_FIELD_ORGANIZATION',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_DEPARTMENT',$langarray) ?></th> -->
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_AREA',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_TOOL_TYPE',$langarray) ?></th>
                                        <!-- <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSING_TIME',$langarray) ?></th> -->
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_APPLICATION',$langarray) ?></th>
                                        <!-- <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_WAIT_TIME',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_EQUIVALENT_TOOL_SELECTION',$langarray) ?></th> -->
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_MEMO',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('TOOL_FIELD_PROCESSES',$langarray) ?></th>
                                            <!--<th scope="col"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>-->
                                        </tr>
                                    </thead>
                                    <tbody id="data-grid_processing-tools">
                                         <?php
                                         $counter = 0;
                                        if(count($alltools) > 0) {
                                            foreach ($alltools as $tool){ 
                                                $equivalent_ids = '';
                                                if(!empty($tool['tool_equivalent_ids'])){
                                                    foreach($tool['tool_equivalent_ids'] as $tool_equivalent_ids){
                                                        $equivalent_ids .= $tool_equivalent_ids['tool']['tool_name'].' , ';
                                                    }
                                                }
                                             
                                             $process_type = (!empty($tool['process_type_id'])) ? explode(",",$tool['process_type_id']) : "";
                                                $ptype = array();
                                                foreach($process_type as $p_type){
                                                    array_push($ptype,$processTypes[$p_type]);
                                                }
                                                $selected_ptypes =  implode(", ",$ptype); ?>
                                                <tr>
                                                    <?php if($this->request->action!='exportData'){?>
                                                         <td><?php echo $tool['id'];?></td>
                                                    <?php }?>
                                                    <td><?php echo $tool['site']['site_name'];?></td>
                                                     <td><?php echo $selected_ptypes;?></td>
                                                    <td><?php echo $tool['tool_owner'];?></td>
                                                    <td><?php echo h($tool['tool_name']);?></td>
                                                    <td><?php echo $tool['tool_owner_email'];?></td>
                                                    <td><?php echo $tool['tool_manufacturer'];?></td>
                                                    <td><?php echo $tool['hex_id'];?></td>
                                                <!-- <td><?php echo $tool['business_unit']['name'];?></td>
                                                    <td><?php echo $tool['Departments']['name'];?></td> -->
                                                    <td><?php echo $tool['tools_area']['area'];?></td>
                                                    <td><?= h(($tool['tool_type'] == 0) ? "FEOL" : (($tool['tool_type'] == 1) ? "BEOL" : "BOTH")) ?></td>
                                                <!--    <td><?php echo $tool['processing_time'];?></td> -->
                                                    <td><?php echo $tool['application'];?></td>
                                                <!-- <td><?php echo $tool['wait_time'];?></td> 
                                                    <td><?php echo $equivalent_ids;?></td> -->
                                                    <td><?php echo $tool['cost'];?></td>
                                                    <td><?php echo $tool['Memo'];?></td>
                                                    <td><?php echo $tool['processes'];?></td>
                                                    <!--<td><?= h(($tool['status'] == 0) ? "Active" : (($tool['status'] == 1) ? "Inactive" : (($tool['status'] == 3) ? "Decommissioned" : "Unavailable"))) ?></td>-->
                                                    
                                               </tr>
                                                
                                        <?php }  }                                       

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
        var site_name = $("#site_id option:selected" ).text();
         site_name = $.trim(site_name);
         if(site_name !== "All"){
            site_name = site_name.replace(/ /g,"_"); 
            site_name = '_'+site_name;
         }
         
         else {
            site_name = "";
         }
        var dataTable = $('.dataTables-list-buttons').DataTable({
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
                filename: 'ToolsExcel'+site_name,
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

$(document).on('change', '#site_id', function () {
        $('.dataTables-list-buttons').DataTable().clear().destroy();
//         //$('.api-loading').show();
         var selected_site = $('#site_id').val();
         var site_name = $("#site_id option:selected" ).text();
         site_name = $.trim(site_name);
         if(site_name !== "All"){
            site_name = site_name.replace(/ /g,"_"); 
            site_name = '_'+site_name;
         }
         else {
            site_name = "";
         }
         var actionvalue = $('#action_value').val();
         var dataTable =  $('.dataTables-list-buttons').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            searching: false,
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
                "defaultContent": "---",
                "targets": '_all',
              "orderable": false,
            }],
            dom: '<"html5buttons"B><lf<t>pi>',
            buttons: [
                {
                extend: 'excel',
                filename: 'ToolsExcel'+site_name,
                },
            ],
            ajax:{
                url : base_url + "admin/tools/toolExportData/"+actionvalue+"/"+selected_site, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                        $("#data-grid_processing-tools").css("display","none");
                },

            },
        });
    });
</script>