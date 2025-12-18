<?php 
// $langarray= $this->Custom->newLangSettings($langarray);
?>
<style>
#suggest_btn_param{
    width:100%;
}
#suggest_btn_des{
    width:100%;
}
</style>
<!-- Modal -->
<div id="recipeOptionsModal" class="modal fade" role="dialog">
    <input type="hidden" id="recipeIds" value="">
    <input type="hidden" id="lotNumber" value="">
    <input type="hidden" id="rowNumber" value="">
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Recipe</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <div class="tab-content col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="addRecipeDiv_btn text-center"><button type="button" id="suggest_btn_param" class="btn btn-info btn-md"><?= $this->Custom->getLangSettings('SUGGEST_BY_PARAMETER', $langarray); ?></button></div>
                            </div>
                            <div class="col-md-6">
                                <div class="addRecipeDiv_btn text-center"><button type="button" id="suggest_btn_des" class="btn btn-info btn-md"><?= $this->Custom->getLangSettings('SUGGEST_BY_DESCRIPTION', $langarray); ?></button></div>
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