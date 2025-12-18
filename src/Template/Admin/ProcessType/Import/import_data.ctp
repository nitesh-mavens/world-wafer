<?php
use Cake\Routing\Router;
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */

 /** Sample Template Download Button */
         
    //$TemplateDownloadBtn = '<a href="'.Router::Url('/',true).'import-log-files/sample-files/OrganisationSampleTemplate.xlsx" id="sampleTemplateDownloadBtn" target="_blank" download class="btn btn-primary">'.$this->Custom->getLangSettings('DOWNLOAD_SAMPLE_TEMPLATE',$langarray).'</a>'; 
    $TemplateDownloadBtn = '<a href="'.Router::Url(['controller'=>'ProcessType','action'=>'sampleDataFile'],true).'" id="sampleTemplateDownloadBtn" target="_blank" download class="btn btn-primary">'.$this->Custom->getLangSettings('DOWNLOAD_SAMPLE_TEMPLATE',$langarray).'</a>'; 
    // print_r($sheetData); exit;
/** //Sample Template Download Button */
?>

<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                <h5><?php echo $this->Custom->getLangSettings('IMPORT_PROCESS_TYPE',$langarray); ?></h5>
                <div class="ibox-tools">
                    <div class="btn-group ">
                        <?php if(isset($history) && !empty($history)):
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'import-data-history'],['escape'=>false , 'class' => 'history']); 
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
                                <a href="?u" class="btn btn-primary"><?=($success==0)? $this->Custom->getLangSettings('COMMON_BACK', $langarray): $this->Custom->getLangSettings('IMPORT_NEW_FILE_BUTTON', $langarray);?></a>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12  <?=(!empty($sheetData))?'hidden':'';?>">
                          <div class="form-group height-label"><label class="col-lg-12 control-label">Upload File</label>
                            <div class="col-lg-12">
                            <?php echo $this->Form->input('file_name', ['id' => 'file_name' , 'class' => 'form-control', 'label' => false, 'required' => true, 'type' => 'file' , 'onchange' => "readURL(this)" , "accept"=> ".csv,.xls,.xlsx"]); ?>
                            </div>
                            </div>
                            <div class=" text-left m-t-sm">
                          
                                <?php echo $this->Form->button( $this->Custom->getLangSettings('UPLOAD_BUTTON', $langarray), ['class' => 'btn btn-primary','title' =>  'Upload File']); ?>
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
                                        echo '<th>Errors</th>';
                                        for ($i=0; $i < count($head_data); $i++) { 
                                                echo "<th>".$head_data[$i]."</th>";
                                            }
                                    }
                                ?>
                                
                              <tr>  
                            </thead>
                            <tbody>
                                <?php
                                    
                                    $x=1;
                                       
                                    foreach ($sheetData as $sheet_data1) {
                                         
                                        
                                        echo '<tr id="rowno_'.$x.'">';
                                        $errorkey = end($sheet_data1); // move the internal pointer to the end of the array
                                        array_unshift($sheet_data1, $errorkey);
                                        unset($sheet_data1['errors']);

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

 

