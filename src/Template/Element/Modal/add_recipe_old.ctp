

<!-- Modal -->
<div id="addRecipeModal" class="modal fade" role="dialog">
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
            <div class="modal-body">
                <div class="modal-container">
                    <ul class="nav nav-pills nav-stacked col-md-3 parent-tabs">
                        <?php
                        $subtabString = '
                                    <div class="tab-pane @@active@@" id="tab_@@tabContentId@@">
                            <div class="panel with-nav-tabs panel-default my-new-panel">
                                <div class="panel-heading my-new-panel">
                                    <ul class="nav nav-tabs my-new-tabs">
                                        <li class="active"><a href="#subtab" data-toggle="tab" data="2">BOTH (FEOL / BEOL)</a></li>
                                        <li><a href="#subtab" data-toggle="tab" data="0">FEOL</a></li>
                                        <li><a href="#subtab" data-toggle="tab" data="1">BEOL</a></li>
                                        <li><a href="#suggest_subtab" data-toggle="tab" data="3">'.$this->Custom->langSettings('ORDER_FIELD_SUGGEST_RECIPE', $setlanguage).'</a></li>
                                    </ul>
                                </div>
                                <div class="panel-body">
                                    <div class="tab-content">                                        
                                        <div class="tab-pane fade in active" id="subtab">@@tabContentValue@@</div>
                                        <div class="tab-pane fade in" id="suggest_subtab">@@suggestTabContentValue@@</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                ';
                        $i = 1;
                        $j = 1;
                        $tabContentArray = array();
                        foreach ($processTypes as $value):
                            //echo '<li><a href="#tab-'.$i.'">'.$value['process_type'].'</a></li>';
                            $activeClass = '';
                            if ($i == 1) {
                                $activeClass = 'active';
                            }
                            echo '<li class="' . $activeClass . '"><a href="#tab_' . $value['id'] . '" data-id=' . $value['id'] . ' data-toggle="pill">' . $value['process_type'] . '</a></li>';
                            $tabContent = str_replace(array('@@tabContentId@@', '@@active@@'), array($value['id'], $activeClass), $subtabString);
                            $suggest = '';
                            if (!empty($value['process_parameters'])) {
                                $str = '';
                                /*$suggest ='<ul class="nav nav-tabs">
                                        <li class="active"><a href="#suggestrecipe'.$j.'" data-toggle="tab" data="2" aria-expanded="false">'.$this->Custom->langSettings('SUGGEST_BY_PARAMETER', $setlanguage).'</a></li>
                                        <li><a href="#suggestrecipenote'.$j.'" data-toggle="tab" data="1">'.$this->Custom->langSettings('SUGGEST_BY_DESCRIPTION', $setlanguage).'</a></li>                                                                   
                                    </ul>';*/
                                $suggest .='<div class="panel-body"><div class="tab-content"><div class="tab-pane fade active in" id="suggestrecipe'.$j.'"><div class="row">';
                                $suggest .= '<form enctype="multipart/form-data" method="post" class="completeSuggestRecipe" id="suggestRecipeForm_' . $value['id'] . '" action="javascript:void()">';
                                $suggest .="<input type='hidden' name='process_parameter' value=" . $value['id'] . ">";
                                $suggest .="<input type='hidden' name='process_type_name' value=" . $value['process_type'] . ">";
                                $suggest .="<input type='hidden' name='site_id' value=" . $selectedSitesUser . ">";
                                $suggest .= '<div class="row">';
                                $suggest .= '<div class="col-md-3">';
                                $suggest .= '<label>'.$this->Custom->langSettings('SITE_NAME_FIELD_TYPE', $setlanguage).'</label>';
                                $suggest .= '</div>';
                                $suggest .= '<div class="col-md-9 form-group custom_ptype">';

                                $suggest .= '<select name="suggest_site" id="suggest_site'.$j.'" class="selectparam form-control chosen-select select_site" disabled="disabled">';


                                    //$suggest .= '<option value="0">Select Site</option>';
                                    if (!empty($sites)) {
                                        foreach ($sites as $k => $site) {
                                            $selected = "";
                                            if($selectedSitesUser == $k){
                                                $selected  = 'selected';
                                            }
                                            $suggest .= '<option value="' . $k . '" '.$selected.'>' . $site . '</option>';
                                        }
                                    }

                                $suggest .= '</select>';
                                $suggest .= '</div>';
                                $suggest .= '</div>';
                                $i = 0;
                                $str .= '<div class="row">';

                                $str .= '<div class="col-md-3">';
                                $str .= '<label>'.$this->Custom->langSettings('VIRTUAL_RECIPES', $setlanguage).'</label>';
                                $str .= '</div>';
                                $str .= '<div class="col-md-9 form-group custom_ptype">';
                                $str .= '<select  class="selectparam form-control chosen-select select_recipe_type" >';
                                $str .= '<option value="0">Non Virtual</option>';
                                $str .= '<option value="1">Virtual</option>';
                                $str .= '</select>';
                                $str .= '</div>';
                                $str .= '<div class="col-md-3">';
                                $str .= '<label>'.$this->Custom->langSettings('SITE_NAME_FIELD_TYPE', $setlanguage).'</label>';
                                $str .= '</div>';
                                $str .= '<div class="col-md-9 form-group custom_ptype">';

                                $str .= '<select  class="selectparam form-control chosen-select select_site" >';

                                    $str .= '<option value="0">Select Site</option>';
                                    if (!empty($sites)) {
                                        foreach ($sites as $k => $site) {
                                            $str .= '<option value="' . $k . '">' . $site . '</option>';
                                        }
                                    }

                                $str .= '</select>';
                                $str .= '</div>';
                                $str .= '</div>';
                                foreach ($value['process_parameters'] as $processPramValue) {
                                    if($i == 0){
                                        $processPramValueForNote = $processPramValue['id'];
                                    }
                                    $check_measurement = $this->Custom->check_measurement($processPramValue['measurement_type_id']);

                                    $selectId = '';
                                    if ($processPramValue['finite_options']) {
                                        $selectId = 'id="finite' . $processPramValue['id'] . '"';
                                    }
                                    $str .= '<div class="row processPramValue">';
                                    $str .= '<div class="col-md-3">';
                                    //$str .= '<label><input class="inputParmCheckBox text-left control-label" value="' . $processPramValue['id'] . '" type="checkbox">' . $processPramValue['parameter_name'] . '</label>';
                                    $str .= '<label>' . $processPramValue['parameter_name'] . '</label>';
                                    $str .= '</div>';
                                    $str .= '<div class="col-md-9 form-group custom_ptype">';
                                    $suggest .= '<div class="row">'
                                            . '<div class="col-md-3">'
                                            . '<label>' . $processPramValue['parameter_name'] . '</label>'
                                            . '</div>';
                                    if (!empty($check_measurement)) {
                                        $suggest .= '<div class="col-md-7 form-group">'
                                                // . '<input class="form-control" type="text" name="pv_'.$processPramValue['id'].'">'
                                                . '<input class="form-control common_parameter_process" type="text" name="pv[' . $processPramValue['id'] . ']">'
                                                . '</div><div class="col-md-2 form-group">'
                                                . '<select class="col-md-4 measure_'.$processPramValue['id'].' form-control" name="measure_val[' . $processPramValue['id'] . ']" selected="selected">';
                                        foreach ($check_measurement as $measure_val) {
                                            if ($measure_val['measurement_type_id'] == $processPramValue['measurement_type_id']) {
                                                $suggest .= '<option value="' . $measure_val['measurement_unit'] . '">' . $measure_val['measurement_unit'] . '</option>';
                                            }
                                        }
                                        $suggest .='</select></div>';
                                    } else {
                                        $suggest.= '<div class="col-md-9 form-group custom_ptype">'
                                                // . '<input class="form-control" type="text" name="pv_'.$processPramValue['id'].'">'
                                                . '<input class="form-control common_parameter_process" type="text" name="pv[' . $processPramValue['id'] . ']">'
                                                . '</div>';
                                    }
                                    $suggest .= '</div>';
                                    $str .= '<select data-attr='.$processPramValue['id'].' class="inputPramDropDown selectparam form-control chosen-select" multiple="multiple" ' . $selectId . '>';
                                    if (!empty($processPramValue['process_parameter_values'])) {
                                        foreach ($processPramValue['process_parameter_values'] as $processPramValues) {
                                            $str .= '<option value="' . $processPramValues['id'] . '">' . $processPramValues['parameter_value'] . ' ' . $processPramValues['measurement_unit'] . '</option>';
                                        }
                                    }

                                    $str .= '</select>';
                                    $str .= '</div>';
                                    $str .= '</div>';
                                    $i++;
                                }
                                    
                                    $str .= '<div class="row toolshow">';
                                    $str .= '<div class="col-md-3">';
                                    //$str .= '<label><input class="inputParmCheckBox text-left control-label" value="' . $processPramValue['id'] . '" type="checkbox">' . $processPramValue['parameter_name'] . '</label>';
                                    $str .= '<label>Hex ID</label>';
                                    $str .= '</div>';
                                    $str .= '<div class="col-md-9 form-group custom_ptype">';
                                          
                                    $str .= '<select data-attr='.$processPramValue['id'].' class="inputhexid selectparam form-control chosen-select" ' . $selectId . '>';
                                   
                                        $str .= '<option value="0">Select Some</option>';
                                        if (!empty($value['resulthexid'])) {
                                            foreach ($value['resulthexid'] as $k => $toolhexid) {
                                                $str .= '<option value="' . $k . '">' . $toolhexid . '</option>';
                                            }
                                        }

                                    $str .= '</select>';
                                    $str .= '</div>';
                                    $str .= '</div>';
                                $suggest .='<div class="recipeUserNoteDiv text-left"><textarea name="userNote" placeholder="Add your note" row="50"></textarea></div><div class="addRecipeDiv_btn text-right"><button type="submit" class="btn btn-info btn-md" title = ' .$this->Custom->getLangHelpTextSettings('ORDER_RECIPE_ADD_SUGGESTION_BUTTON', $setlanguage) .'>' . $this->Custom->langSettings('ORDER_RECIPE_ADD_SUGGESTION_BUTTON', $setlanguage) . '</button></form></div></form></div></div>';
                                $suggest .= '<div class="tab-pane fade" id="suggestrecipenote'.$j.'"><div class="row">'
                                        . '<form enctype="multipart/form-data" method="post" class="SuggestRecipeNote" id="suggestRecipeForm_' . $value['id'] . '" action="javascript:void()">'
                                        . '<input type="hidden" name="process_parameter" value="' . $value['id'] . '">'
                                        . '<input type="hidden" name="process_type_name" value="' . $value['process_type'] . '">'
                                        . '<div class="recipeUserNoteDiv text-left"><input class="form-control common_parameter_process_note" value = "hello"  type="hidden" name="pv[' . $processPramValueForNote . ']" >'
                                        . '<textarea class="recipeNote" name="userNote" placeholder="Add your note" row="50"></textarea>'
                                        . '</div><div class="addRecipeDiv_btn text-right"><button type="submit" class="btn btn-info btn-md suggestNotes">' . $this->Custom->langSettings('ORDER_RECIPE_ADD_SUGGESTION_BUTTON', $setlanguage) . '</button></form></div></div></div></div></div>';
                                        
                                $tabContent = str_replace('@@tabContentValue@@', $str, $tabContent);
                                $tabContent = str_replace('@@suggestTabContentValue@@', $suggest, $tabContent);
                            } else {
                                $tabContent = str_replace('@@tabContentValue@@', '', $tabContent);
                                $tabContent = str_replace('@@suggestTabContentValue@@', $suggest, $tabContent);
                            }
                            $tabContentArray[] = $tabContent;
                            $i++;
                            $j++;
                        endforeach;
                        ?>

                    </ul>
                    <div class="tab-content col-md-9">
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
                                    <span><?= $this->Custom->langSettings('RECIPE_FIELD_RECIPE_NOTE', $setlanguage) ?>:</span><p id="recipeNoteId"> </p>
                                </div>
                                <div class="recipeUserNoteDiv text-left">
                                    <textarea id="userNote" placeholder="Add your note" row="50"></textarea>
                                </div>
                                <div class="addRecipeDiv_btn text-right"><button type="button" id="<?=(isset($ChangeAddBtnID))?'selectRecipe_btn_processFlow':'selectRecipe_btn';?>" class="btn btn-info btn-md" title = <?php echo $this->Custom->getLangHelpTextSettings('ORDER_ADD_RECIPE_BUTTON', $setlanguage) ?>><?= $this->Custom->langSettings('ORDER_ADD_RECIPE_BUTTON', $setlanguage); ?></button></div>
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