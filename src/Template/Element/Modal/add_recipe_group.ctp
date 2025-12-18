

<!-- Modal -->
<div id="addRecipeModal" class="modal fade" role="dialog">
    
    <input type="hidden" id="orderId" value="">
    
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><span><?= $this->Custom->getLangSettings('RECIPE_GROUPS_CREATE_TITLE', $langarray) ?>:</span></h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">
                    
                    <div class="tab-content col-md-12"> 
                        <div class="row">
                            <div class="col-md-5 mar-left">
                                <div class="recipeNoteDiv text-left">
                                    <span><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_ID', $langarray) ?>:</span><p id="recipeNoteId"> </p>
                                </div>
                                <div class="recipeUserNoteDiv text-left">
                                    <input type="text" name="groupname" id="userNote" placeholder="Add Name">
                                </div>                                
                            </div>
                            <div class="col-md-7 mar-left">
                                <div class="recipeNoteDiv text-left">
                                    <span><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_DESCRIPTION', $langarray) ?>:</span><p id="recipeNoteId"> </p>
                                </div>
                                <div class="recipeUserNoteDiv text-left">
                                    <textarea id="groupDes" name="group_description" placeholder="Add Description" row="50"></textarea>
                                </div>                                
                            </div>
                            <div class="col-md-12 mar-left">
                                <div class="addRecipeDiv_btn text-right"><button type="button" id="addRecipe_group" class="btn btn-info btn-md"><?= $this->Custom->getLangSettings('COMMON_ADD', $langarray); ?></button></div>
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