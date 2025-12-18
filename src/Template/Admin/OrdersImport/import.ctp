<?php
use Cake\Routing\Router;
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */
?>
<style>
.dropdown-menu {
    max-height: 300px;
    margin-bottom: 10px;
    /*overflow: scroll;*/
}

</style>
<?php

 /** Sample Template Download Button */
    //$TemplateDownloadBtn = '<a href="'.Router::Url('/',true).'import-log-files/sample-files/BusinessUnitSampleTemplate.xlsx" id="sampleTemplateDownloadBtn" target="_blank" download class="btn btn-primary">'.$this->Custom->langSettings('DOWNLOAD_SAMPLE_TEMPLATE',$setlanguage).'</a>'; 
    $TemplateDownloadBtn = '<div class="btn-group">
    <button type="button" class="btn btn-primary" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">'.$this->Custom->langSettings('DOWNLOAD_SAMPLE_TEMPLATE',$setlanguage).'
    <span class="caret"></span></button>
    <ul class="dropdown-menu">';
    $TemplateDownloadBtn .= 
    '<li><a href="'.Router::Url(['controller'=>'OrdersImport','action'=>'sampleFile/1'],true).'">Old Template</a></li>
    <li><a href="'.Router::Url(['controller'=>'OrdersImport','action'=>'sampleFile/0'],true).'">Single Line Template</a></li>';
    $TemplateDownloadBtn .= '</ul>
    </div>';
         
/** //Sample Template Download Button */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                <h5> <?php  echo $this->Custom->langSettings('IMPORT_ORDERS',$setlanguage); ?></h5>
                <div class="ibox-tools">
                    <div class="btn-group ">
                        <?php if(isset($history) && !empty($history)):
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'import-history'],['escape'=>false , 'class' => 'history']); 
                        endif; ?>
                    </div>
                </div>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'commentForm',"enctype" => "multipart/form-data"]) ?>
                         
                    
                    <div class="row">
                        <div class="col-md-4 col-sm-6 col-xs-12 pull-right">
                            <div class=" pull-right m-t-sm  <?=(empty($sheetData))?'':'hidden';?>"><?php echo $TemplateDownloadBtn;?></div>
                            <div class=" pull-right m-t-sm  <?=(empty($sheetData))?'hidden':'';?>">                          
                                <a href="?u" class="btn btn-primary"><?=($success==0)? $this->Custom->langSettings('COMMON_BACK', $setlanguage): $this->Custom->langSettings('IMPORT_NEW_FILE_BUTTON', $setlanguage);?></a>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12  <?=(!empty($sheetData))?'hidden':'';?>">
                          <div class="form-group height-label"><label class="col-lg-12 control-label">Upload File</label>
                            <div class="col-lg-12">
                            <?php echo $this->Form->input('file_name', ['id' => 'file_name' , 'class' => 'form-control', 'label' => false, 'required' => true, 'type' => 'file' , 'onchange' => "readURL(this)" , "accept"=> ".csv,.xls,.xlsx"]); ?>
                            </div>
                            </div>
                            <div class=" text-left m-t-sm">
                          
                                <?php if($view_only != 2){ echo $this->Form->button( $this->Custom->langSettings('UPLOAD_BUTTON', $setlanguage), ['class' => 'btn btn-primary','title' =>  'Upload File']);} ?>
                            </div>
                        </div>


                         
                    
                    </div>
                    
                    
                    
                    
                    <?= $this->Form->end() ?>
                    
                    <div class="table-responsive <?=(empty($sheetData))?'hidden':'';?>">   
                        <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                            <thead>
                            <tr>
                                <?php
                                    if(!empty($head_data)){
                                        for ($i=0; $i < count($head_data); $i++) { 
                                                echo "<th>".$head_data[$i]."</th>";
                                            }
                                    }
                                    echo '<th>Errors</th>';
                                ?>
                                
                              <tr>  
                            </thead>
                            <tbody>
                                <?php
                                    
                                    $x=1;
                                       
                                    foreach ($sheetData as $sheet_data1) {
                                         
                                        
                                        echo '<tr id="rowno_'.$x.'">';

                                        foreach($sheet_data1 as $k=>$v){
                                            $e = (trim($sheet_data1['errors'])!='')?'color:red':'';
                                            echo '<td id="'.$k.'_'.$x.'" style="'.$e.'">'.$v.'</td>'; 
                                                
                                             
                                        }
                                                                                        
                                            
                                        echo "</tr>";
                                        $x++;
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div></div>



</div>
 

