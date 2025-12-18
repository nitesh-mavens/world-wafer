<style>
    body .modal-dialog { /* Width */
        max-width: 90%;
        width: auto !important;
        display: inline-block;
    }
    .modal.in{
        text-align: center;
    }
    .select2-close-mask{
        z-index: 2099;
    }
    .select2-dropdown{
        z-index: 3051;
    }
    .select2{
        width: 90% !important;
    }
    .dependentRecipeClass{
        display: none;
    }
    
</style>

<!-- Modal -->
<div id="addRecipeModal" class="modal fade" role="dialog">
    <input type="hidden" id="selectedRecipe" value="">
    <input type="hidden" id="lotNumber" value="">
    <input type="hidden" id="rowNumber" value="">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Select Recipe</h4>
            </div>
            <div class="modal-body">
                <div class="container">
                    <ul class="nav nav-pills nav-stacked col-md-2 parent-tabs">
                        <?php
                        $subtabString = '
                                    <div class="tab-pane @@active@@" id="tab_@@tabContentId@@">
                            <div class="panel with-nav-tabs panel-default my-new-panel">
                                <div class="panel-heading my-new-panel">
                                    <ul class="nav nav-tabs my-new-tabs">
                                        <li class="active"><a href="#subtab" data-toggle="tab" data="2">BOTH (FEOL / BEOL)</a></li>
                                        <li><a href="#subtab" data-toggle="tab" data="0">FEOL</a></li>
                                        <li><a href="#subtab" data-toggle="tab" data="1">BEOL</a></li>

                                    </ul>
                                </div>
                                <div class="panel-body">
                                    <div class="tab-content">                                        
                                        <div class="tab-pane fade in active" id="subtab">@@tabContentValue@@</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                ';
                        $i = 1;
                        $tabContentArray = array();
                        foreach ($processTypes as $value):
                            //echo '<li><a href="#tab-'.$i.'">'.$value['process_type'].'</a></li>';
                            $activeClass = '';
                            if ($i == 1) {
                                $activeClass = 'active';
                            }
                            echo '<li class="' . $activeClass . '"><a href="#tab_' . $value['id'] . '" data-id=' . $value['id'] . ' data-toggle="pill">' . $value['process_type'] . '</a></li>';
                            $tabContent = str_replace(array('@@tabContentId@@', '@@active@@'), array($value['id'], $activeClass), $subtabString);
                            if (!empty($value['process_parameters'])) {
                                $str = '';

                                foreach ($value['process_parameters'] as $processPramValue) {
                                    $str .= '<div class="row">';
                                    $str .= '<div class="col-md-3">';
                                    //$str .= '<label><input class="inputParmCheckBox text-left control-label" value="' . $processPramValue['id'] . '" type="checkbox">' . $processPramValue['parameter_name'] . '</label>';
                                    $str .= '<label>' . $processPramValue['parameter_name'] . '</label>';
                                    $str .= '</div>';
                                    $str .= '<div class="col-md-9 form-group">';
                                    $str .= '<select class="inputPramDropDown form-control select2" multiple="multiple">';
                                    if (!empty($processPramValue['process_parameter_values'])) {
                                        foreach ($processPramValue['process_parameter_values'] as $processPramValues) {
                                            $str .= '<option value="' . $processPramValues['id'] . '">' . $processPramValues['parameter_value'] . '</option>';
                                        }
                                    }
                                    $str .= '</select>';
                                    $str .= '</div>';
                                    $str .= '</div>';
                                }
                                $tabContent = str_replace('@@tabContentValue@@', $str, $tabContent);
                            } else {
                                $tabContent = str_replace('@@tabContentValue@@', '', $tabContent);
                            }
                            $tabContentArray[] = $tabContent;
                            $i++;
                        endforeach;
                        ?>

                    </ul>
                    <div class="tab-content col-md-10">
                        <?php
                        if (!empty($tabContentArray)) {
                            foreach ($tabContentArray as $value) {
                                echo $value;
                            }
                        }
                        ?>
                        
                        
                        
                        <div class="row">
                        <div class="col-md-12">
                            <div class="well my-well" style="max-height: 300px;overflow: auto;">
                                <div id="recipe-list-div">

                                    <?php
                                    if (!empty($recipeOptionList)) {
                                        echo $recipeOptionList;
                                    } else {
                                        echo "Recipe not found.";
                                    }
                                    ?>
                                </div>
                            </div>



                        </div>

                        <div class="col-md-12 mar-left">
                            <div class="recipeNoteDiv text-left">
                                <span>Recipe Note:</span><p id="recipeNoteId"> </p>
                            </div>
                            <div class="recipeUserNoteDiv text-left">
                                <textarea id="userNote" placeholder="Add your note" row="50"></textarea>
                            </div>
                            <div class="addRecipeDiv_btn text-right"><button type="button" id="selectRecipe_btn" class="btn btn-info btn-md"><?= $this->Custom->langSettings('COMMON_ADD',$setlanguage);?></button></div>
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