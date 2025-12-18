<?php 
// $langarray= $this->Custom->newLangSettings($langarray);
?>
<!-- Modal -->
<div id="addRecipeByDes" class="modal fade" role="dialog">
    <input type="hidden" id="recipeIds" value="">
    <input type="hidden" id="lotNumber" value="">
    <input type="hidden" id="rowNumber" value="">

    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Recipe Suggestion</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-12">
                                <form enctype="multipart/form-data" method="post" class="SuggestRecipeNote" id="suggestRecipeForm" action="javascript:void()">
                                <!--div class="recipeNoteDiv text-left">
                                    <span><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NOTE', $langarray) ?>:</span><p id="recipeNoteId"> </p>
                                </div-->
                                <div class="recipeUserNoteDiv text-left">
                                    <input type="hidden" name="process_parameter" value="">
                                    <textarea name="userNote" id="userNote" class="recipeNote" placeholder="Add Recipe Description" row="50"></textarea>
                                </div>
                                <div class="addRecipeDiv_btn text-right"><button type="submit" id="" class="btn btn-info btn-md suggestNotes"><?= $this->Custom->getLangSettings('COMMON_ADD', $langarray); ?></button></div>
                                </form>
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