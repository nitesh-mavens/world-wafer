<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */
use Cake\Routing\Router;

?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                <h5><?= $this->Custom->getLangSettings('IMPORT_HISTORY',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">   
                        <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                            <thead>
                            <tr>
                               <td>File name</td>
                               <td>Uplaoded by</td>
                               <td>Uplaoded at</td>
                               <td>Actions</td>
                              <tr>  
                            </thead>
                            <tbody>
                                <?php
                                    
                                    $x=1;
                                       
                                    foreach ($history_data as $data) {
                                         
                                        
                                        echo '<tr id="rowno_'.$x.'">';
                                        echo '<td>'.$data['imec_recipe_file_real_name'].'</td>'; 
                                        echo '<td>'. $allUsers[$data['created_by']].'</td>'; 
                                        echo '<td>'. date('d-m-y H:i:s', strtotime($data['created'])).'</td>'; 
                                        echo '<td><a href="'.Router::Url('/',true).'import-temp/imec_orders/'.$data['imec_recipe_file'].'" title="Download import file" ><i class="fa fa-download"></i></a></td>'; 
                                        
                                        echo "</tr>";
                                        $x++;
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

