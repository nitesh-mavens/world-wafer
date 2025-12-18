<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */
?>



<?= $this->Html->css('bootstrap-select.css') ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                <h5><?= $this->Custom->getLangSettings('IMPORT_HISTORY',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item active">
                            <a class="nav-link" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">New Records</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Deleted Records</a>
                        </li>
                     
                    </ul>
                    <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade active in" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <div class="table-responsive">
                         
                        <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                            <thead>
                            <tr> 
                                 
                                            
                                            <th scope="col"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('WAFER_TYPE_PART_NUMBER',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_COST',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_DESCRIPTION',$langarray) ?></th>
                                            
                            </tr>
                        </thead>
                        <tbody id="data-grid_processing">
                                         <?php 
                                          $counter = 0;
                                           
                                        if(count($new_values) > 0) {
                                            
                                            foreach ($new_values as $v){  ?>
                                                <tr>
                                                     
                                                    <td><?php echo $v['wafer_type'];?></td>
                                                    <td><?php echo $v['part_number'];?></td>
                                                    <td><?php echo $v['cost'];?></td>
                                                    <td><?php echo $v['Sites']['site_name'];?></td>
                                                    
                                                    <td><?php echo $v['description'];?></td>
                                                     
                                                </tr>
                                                
                                        <?php }   }                                           

                                            ?> 
                                            
                                      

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
                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                                    <div class="table-responsive">
                         
                        <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                            <thead>
                            <tr> 
                                 
                                            
                                            <th scope="col"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('WAFER_TYPE_PART_NUMBER',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_COST',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                            <th scope="col"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_DESCRIPTION',$langarray) ?></th>
                                             
                            </tr>
                        </thead>
                        <tbody id="data-grid_processing">
                                         <?php 
                                          $counter = 0;
                                           
                                        if(count($old_values) > 0) {
                                            foreach ($old_values as $v){ ?>
                                                <tr>
                                                    
                                                    <td><?php echo $v['wafer_type'];?></td>
                                                    <td><?php echo $v['part_number'];?></td>
                                                    <td><?php echo $v['cost'];?></td>
                                                    <td><?php echo $v['Sites']['site_name'];?></td>
                                                    
                                                    <td><?php echo $v['description'];?></td>
                                                     
                                                </tr>
                                                
                                        <?php }   }                                           

                                            ?> 
                                            
                                      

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
    </div>
</div>
 
 

