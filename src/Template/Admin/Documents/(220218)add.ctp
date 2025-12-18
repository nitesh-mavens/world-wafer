<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Document $document
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('DOCUMENT_CREATE_TITLE',$langarray) ?> <small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($document, ['type' => 'file','class' => 'form-horizontal']) ?>

                    <form method="get" class="form-horizontal">
                    <div class="row">
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_TYPE',$langarray) ?> </label>
                            <div class="col-lg-12"><?php echo $this->Form->control('film_type', ['options'=>$doc_cateogry,'class' => 'form-control', 'label' => false]); ?></div>
                        
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_UPLOAD',$langarray) ?><span class="star">*</span></label>
                            <div class="col-lg-12">
                        <?php echo $this->Form->control('file', ['type'=>'file','class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group"><label class="col-lg-12 control-label"><?= $this->Custom->getLangSettings('DOCUMENT_FIELD_ACCESS_LEVEL',$langarray) ?></label>
                            <div class="col-lg-12">
                                <?php 
                                echo $this->Form->control('access_level', ['options'=>$bu_abbr,'class' => 'form-control','empty'=>'Entire TEL', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    </div>
                    
                    
                        
                  
                    
                         
                        
        
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                                <?php echo $this->Html->link('Cancel', array('controller' => 'documents', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button('Add Document', ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>
