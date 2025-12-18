

<!-- Modal -->
<div id="viewRecipeModal" class="modal fade" role="dialog">
    
    <input type="hidden" id="orderId" value="">
    
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><span><?= $this->Custom->getLangSettings('RECIPE_GROUP', $langarray) ?>:</span></h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">
                    
                    <div class="tab-content col-md-12"> 
                        <div class="row">
                            <div class="col-md-3 mar-left">
                                <div class="recipeNoteDiv text-left">
                                    <span><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_ID', $langarray) ?>:</span><p id="recipeNoteId"> </p>
                                </div>
                                                          
                            </div>
                            <div class="col-md-9 mar-left">
                                <div class="recipeNoteDiv text-left">
                                    <span id="groupName"></span>
                                </div>
                                                           
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-md-3 mar-left">
                                <div class="recipeNoteDiv text-left">
                                    <span><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_DESCRIPTION', $langarray) ?>:</span><p id="recipeNoteId"> </p>
                                </div>
                                                          
                            </div>
                            <div class="col-md-9 mar-left">
                                <div class="recipeNoteDiv text-left">
                                    <span id="groupDesc"></span>
                                </div>
                                                           
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-md-3 mar-left">
                                <div class="recipeNoteDiv text-left">
                                    <span><?= $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE', $langarray) ?>:</span><p id="recipeNoteId"> </p>
                                </div>
                                                          
                            </div>
                            <div class="col-md-9 mar-left">
                                <div class="recipeNoteDiv text-left">
                                    <span id="waferType"></span>
                                </div>
                                                           
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-md-3 mar-left">
                                <div class="recipeNoteDiv text-left">
                                    <span><?= $this->Custom->getLangSettings('RECIPE_INCLUDED', $langarray) ?>:</span><p id="recipeNoteId"> </p>
                                </div>
                                                          
                            </div>
                            <div class="col-md-9 mar-left">
                                <div class="recipeNoteDiv text-left">
                                    <span id="groupRespies"></span>
                                </div>
                                                           
                            </div>
                            
                        </div>
                    </div><!-- tab content -->




                </div><!-- end of container -->


            </div>
            <!--            <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                        </div>-->
        </div>

    </div>
</div>