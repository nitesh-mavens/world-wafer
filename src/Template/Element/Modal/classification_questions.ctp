

<!-- Modal -->
<div id="classificationQuestions" class="modal fade" role="dialog">
    
    <input type="hidden" id="orderId" value="">
    
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><span><?= $this->Custom->getLangSettings('ORDER_BUTTON_CLASSIFICATION_SHEET', $langarray) ?>:</span></h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <?= $this->Form->create(null, ['url' => ['controller' => 'Orders', 'action' => 'downloadClassification',$order['id'],$varToElement]]); ?>
                    <div class="tab-content"> 
                        <div class="row">
                            <div class="col-md-12">
                                <div class="recipeNoteDiv text-left">
                                    <span><b>Is the wafer made of Hetero-epitaxial material consisting of a “substrate” having stacked epitaxially grown multiple layers of ANY of the following? </b></span><p id="recipeNoteId"> </p>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="silicon"><input type="hidden" name="" value="0"><input type="checkbox" name="made_of[]" value="1" id="silicon"><span></span>
                                            <p class="ans-block"> Silicon (Si)</p></label></div>
                                        </div>                                                          
                                    </div>
                                    <div class="col-md-4">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="germanium"><input type="hidden" name="" value="0"><input type="checkbox" name="made_of[]" value="2" id="germanium"><span></span><p class="ans-block">  Germanium (Ge)</p> </label></div>
                                        </div>                                                          
                                    </div>
                                    <div class="col-md-4">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="carbide"><input type="hidden" name="" value="0"><input type="checkbox" name="made_of[]" value="3" id="carbide"><span></span><p class="ans-block">  Silicon Carbide (SiC)</p></label></div>
                                        </div>                                                          
                                    </div>
                                       <div class="col-md-4">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="indium"><input type="hidden" name="" value="0"><input type="checkbox" name="made_of[]" value="4" id="indium"><span></span><p class="ans-block"> “III/V compounds” of gallium or indium</p></label></div>                                       
                                        </div>                                                          
                                    </div>
                                </div>
                               
                                 
                                                                                        
                            </div>                                                     
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="recipeNoteDiv text-left">
                                    <span><b>Are the wafer substrates coated with ANY of the following resist materials?</b></span><p id="recipeNoteId"> </p>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="positive_resists"><input type="hidden" name="" value="0"><input type="checkbox" name="coated[]" value="1" id="positive_resists"><span></span> <p class="ans-block"> Positive resists adjusted (optimized) for use at wavelengths less than 245 nm but equal to or greater than 15 nm (designed for semiconductor lithography) </p></label></div>
                                        </div>                                                          
                                    </div>
                                    <div class="col-md-12">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="resists"><input type="hidden" name="" value="0"><input type="checkbox" name="coated[]" value="2" id="resists"><span></span><p class="ans-block"> Resists adjusted (optimized) for use at wavelengths less than 15 nm but greater than 1 nm (designed for semiconductor lithography)</p></label></div>
                                        </div>                                                          
                                    </div>
                                    <div class="col-md-12">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="all_resists"><input type="hidden" name="" value="0"><input type="checkbox" name="coated[]" value="3" id="all_resists"><span></span><p class="ans-block"> All resists designed for use with electron beams or ion beams, with a sensitivity of 0.01 µcoulomb/mm2 or better</p></label></div>
                                        </div>                                                          
                                    </div>                                
                                    <div class="col-md-12">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="optimized"><input type="hidden" name="" value="0"><input type="checkbox" name="coated[]" value="4" id="optimized"><span></span><p class="ans-block"> All resists optimized for surface imaging technologies</p></label></div>                                       
                                        </div>                                                          
                                    </div>
                                    <div class="col-md-12">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="lithography"><input type="hidden" name="" value="0"><input type="checkbox" name="coated[]" value="5" id="lithography"><span></span> <p class="ans-block">  All resists designed or optimized for use with imprint lithography equipment specified by 3B001.f.2 that use either a thermal or photo-curable process (see NOTE below) </p> </label></div>                                       
                                        </div>                                                          
                                    </div>
                                </div>                                                          
                            </div>                                                     
                        </div>
                                 <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="recipeNoteDiv text-left">
                                    <span><b>Are the wafers used in or for optical sensors, using ANY of the following materials?</b></span><p id="recipeNoteId"> </p>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="tellurium"><input type="hidden" name="" value="0"><input type="checkbox" name="sensors[]" value="1" id="tellurium"><span></span><p class="ans-block">  Elemental tellurium (Te) of purity levels of 99.9995% or more</p></label></div>
                                        </div>                                                          
                                    </div>
                                    <div class="col-md-12">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="zinc"><input type="hidden" name="" value="0"><input type="checkbox" name="sensors[]" value="2" id="zinc"><span></span><p class="ans-block"> Cadmium zinc telluride (CdZnTe), with zinc content less than 6% by ‘mole fraction'</p></label></div>
                                        </div>                                                          
                                    </div>
                                    <div class="col-md-12">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="telluride"><input type="hidden" name="" value="0"><input type="checkbox" name="sensors[]" value="3" id="telluride"><span></span><p class="ans-block"> Cadmium telluride (CdTe) of any purity level</p></label></div>
                                        </div>                                                          
                                    </div>                                
                                    <div class="col-md-12">
                                        <div class="recipeNoteDiv text-left">
                                            <div class="input checkbox"><label class="custom-check" for="mercury"><input type="hidden" name="" value="0"><input type="checkbox" name="sensors[]" value="4" id="mercury"><span></span><p class="ans-block">  Mercury cadmium telluride (HgCdTe) of any purity level</p></label></div>                                       
                                        </div>                                                          
                                    </div>                                    
                                </div>                                                          
                            </div>                                                     
                        </div>
                        <div class="row">
                        <div class="col-md-12">

                            <?= 
                            $this->Form->button($this->Custom->getLangSettings('ORDER_BUTTON_CLASSIFICATION_SHEET', $langarray), ['class' => 'btn btn-primary btn-md no-mrgn classificationright classification_sheet submit_classified','id' => 'classified_imgss','data-id'=>$order['id']]);



                            //$this->Html->link(__($this->Custom->getLangSettings('ORDER_BUTTON_CLASSIFICATION_SHEET', $langarray)), ['action' => 'downloadClassification', $order['id']], array('class' => 'btn btn-primary btn-md no-mrgn classificationright classification_sheet submit_classified','id' => 'classified_imgss','data-id'=>$order['id'])) ?>
                        </div>
                    </div>
                    </div><!-- tab content -->                    
                </div><!-- end of container -->
<?= $this->Form->end() ?>

            </div>
            <!--            <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                        </div>-->
        </div>

    </div>
</div>