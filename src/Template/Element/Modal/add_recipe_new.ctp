<?php use Cake\Core\Configure;
 $user = $this->request->session()->read('Auth.User');
//  $langarray= $this->Custom->newLangSettings($setlanguage);
// $helptextlangarray= $this->Custom->newGetLangHelpTextSettings($setlanguage);
?>

<!-- Modal -->
<div id="addRecipeModal" class="modal fade" role="dialog" aria-hidden="true">
    <input type="hidden" id="selectedRecipe" value="">
    <input type="hidden" id="lotNumber" value="">
    <input type="hidden" id="rowNumber" value="">
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Select Recipe</h4>
            </div>
            <div class="modal-body recipemodalcontent">
                


            </div>
            <!--            <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                        </div>-->
        </div>

    </div>
</div>