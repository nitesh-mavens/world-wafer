<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */
?>


<?php //echo "<pre>"; print_r($new_values); 
                //                 exit; ?> 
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
                             <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                   <!-- <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->
                                    
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php // print_r($pType); exit; ?>
                                    <?php $datas = $this->Custom->processParams($pType->recipe_process_type); 
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col" data-sort-ignore="true">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
                                            
                            </tr>
                        </thead>
                        <tbody id="data-grid_processing">
                         <?php  $counter = 0;
                          if(count($new_values) > 0) {
                              foreach ($new_values as $v){
                                 //echo "<pre>"; print_r($v); 
                                // echo "<pre>"; print_r($parameters); 
                               //  exit; 
                                  ?>
                             <tr>
                                <td><?= h($v['Sites']['site_name']) ?></td>
                                <td><?= h($v['recipe_name']) ?></td>
                                <td><?= h($v['recipeid']) ?></td>
                                <td><?= h($v['routeid']) ?></td>
                                <td><?= h($v['Tools']['hex_id']) ?></td>
                                <td><?= h($v['Tools']['tool_name']) ?></td>
                                <td><?= h(($v['recipe_type'] == 0) ? "FEOL" : ($v['recipe_type'] == 1 ?  "BEOL" : "BOTH")) ?></td>
                                <td><?= h(($v['virtual_recipe'] == 0) ? "No" : "Yes") ?></td>
                                <td><?= h($v['pd_id']) ?></td>
                                <td><?= h($v['process_step']) ?></td>
                                <td><?= h($v['work_order']) ?></td> 
                                <td><?= h($v['virtual_cost']) ?></td>                                 
                                <td><?= h($v['ProcessType']['process_type']) ?></td>
                                <?php $paramDatas = $this->Custom->processParams($v['ProcessType']['id']); 
                                $html = '';
                                if(array_key_exists($v['id'],$parameters)){

                                foreach($parameters[$v['id']][0] as $param){
                                //     echo "<pre>";  
                                //  exit; 
                                    $nestedData = "";
                                        if(!empty($param)){
                                            $nestedData = implode(", ",$param);
                                        }else{
                                            $nestedData = $param;
                                        }
                                    $html .= '<td>' . h($nestedData) .'</td>'; 
                                    }
                                    echo $html;
                                } ?> 
                             </tr>
                             <?php }   }   ?> 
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
                             <th scope="col"><?= $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PD_ID',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID',$langarray) ?></th>
                                    <th scope="col">Tool Name</th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('VIRTUAL_RECIPES',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
                                   <!-- <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ORGANIZATION',$langarray) ?></th>
                                    <th scope="col"><?= $this->Custom->getLangSettings('RECIPE_FIELD_DEPARTMENT',$langarray) ?></th> -->
                                    
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_PROCESS_STEP',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_FIELD_WORK_ORDER',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('TOOL_FIELD_COST',$langarray) ?></th>
                                    <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('PROCESS_AREA_FIELD_TYPE',$langarray) ?></th>
                                    <?php // print_r($pType); exit; ?>
                                    <?php $datas = $this->Custom->processParams($pType->recipe_process_type); 
                                    $html = '';
                                    if(!empty($datas)){
                                        foreach($datas as $data){
                                            $html .= '<th scope="col" data-sort-ignore="true">'.$data['parameter_name'].'</th>';
                                        }
                                    }
                                    echo $html;
                                    ?>
                                            
                            </tr>
                        </thead>
                        <tbody id="data-grid_processing">
                        <?php  $counter = 0;
                        if(count($old_values) > 0) {
                            foreach ($old_values as $v){ ?>
                        <tr>
                                <td><?= h($v['Sites']['site_name']) ?></td>
                                <td><?= h($v['recipe_name']) ?></td>
                                <td><?= h($v['recipeid']) ?></td>
                                <td><?= h($v['routeid']) ?></td>
                                <td><?= h($v['Tools']['hex_id']) ?></td>
                                <td><?= h($v['Tools']['tool_name']) ?></td>
                                <td><?= h(($v['recipe_type'] == 0) ? "FEOL" : ($v['recipe_type'] == 1 ?  "BEOL" : "BOTH")) ?></td>
                                <td><?= h(($v['virtual_recipe'] == 0) ? "No" : "Yes") ?></td>
                                <td><?= h($v['pd_id']) ?></td>
                                <td><?= h($v['process_step']) ?></td>
                                <td><?= h($v['work_order']) ?></td> 
                                <td><?= h($v['virtual_cost']) ?></td>                                 
                                <td><?= h($v['ProcessType']['process_type']) ?></td>
                                <?php $paramDatas = $this->Custom->processParams($v['ProcessType']['id']); 
                                $html = '';
                                if(array_key_exists($v['id'],$parameters_del)){

                                foreach($parameters_del[$v['id']][0] as $param){
                                //     echo "<pre>";  
                                //  exit; 
                                    $nestedData = "";
                                        if(!empty($param)){
                                            $nestedData = implode(", ",$param);
                                        }else{
                                            $nestedData = $param;
                                        }
                                    $html .= '<td>' . h($nestedData) .'</td>'; 
                                    }
                                    echo $html;
                                } ?> 
                             </tr>
                        <?php }  }   ?> 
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
 
 

