<?php use Cake\Core\Configure;
$user = $this->request->session()->read('Auth.User');
 $user_main_role_id = $this->request->session()->read('user_main_role_id');
// $langarray= $this->Custom->newLangSettings($setlanguage);
// $helptextlangarray= $this->Custom->newGetLangHelpTextSettings($setlanguage);
// echo "<pre>";
// print_r($helptextlangarray);
// echo "</pre>";
?>


            
                <div class="modal-container">
                    <div class="row">
                        <div class="col-md-3">
                        <div class="row">
                        <?php 
                        if ($selectedSitesUser != 3) { ?>
                            <div class="col-md-12 form-group custom_ptype">
                            <select  class="selectparam form-control chosen-select select_site" >	
                            <?php	
                                    $imec_ids = Configure::read('imec_id');	
                                    if (!empty($sites)) {	
                                        foreach ($sites as $k => $site) {	
                                            $selected = "";	
                                            if ($selectedSitesUser == $k) {	
                                                $selected = 'selected';	
                                            }	
                                            if(!in_array($k,$imec_ids)){	
                                                echo '<option ' . $selected . ' value="' . $k . '">' . $site . '</option>';	
                                            }	
                                        }	
                                    }	
                                    ?>	
                                </select>	
                            </div>	
                            <?php }else{ ?>
                            <div class="col-md-12 form-group custom_ptype">
                            <select  class="selectparam form-control chosen-select select_site" >	
                            <?php	
                                    $imec_ids = Configure::read('imec_id');	
                                    if (!empty($sites)) {	
                                        foreach ($sites as $k => $site) {	
                                            $selected = "";	
                                            if ($selectedSitesUser == $k) {	
                                                $selected = 'selected';	
                                            }	
                                            if(in_array($k,$imec_ids)){	
                                                echo '<option ' . $selected . ' value="' . $k . '">' . $site . '</option>';	
                                            }	
                                        }	
                                    }	
                                    ?>	
                                </select>	
                            </div>	


                            <?php } ?>

                         <div class="col-md-12">
                        <ul class="nav nav-pills nav-stacked parent-tabs scroller_height">
                        <?php
                        $subtabString = '
                                    <div class="tab-pane @@active@@" id="tab_@@tabContentId@@">
                            <div class="panel with-nav-tabs panel-default my-new-panel">
                                <div class="panel-heading my-new-panel">
                                    <ul class="nav nav-tabs my-new-tabs">
                                        <li class="active"><a href="#subtab" data-toggle="tab" data="2">BOTH (FEOL & BEOL)</a></li>
                                        <li><a href="#subtab" data-toggle="tab" data="0">FEOL</a></li>
                                        <li><a href="#subtab" data-toggle="tab" data="1">BEOL</a></li>';
                                       if (in_array($user_main_role_id, Configure::read('add_suggest_recipe_access'))) {
                                            $subtabString .= (isset($ChangeAddBtnID))?'':'<li><a href="#suggest_subtab" data-toggle="tab" data="3">'.$this->Custom->getLangSettings('ORDER_FIELD_SUGGEST_RECIPE', $langarray).'</a></li>';
                                        }
                        $subtabString .= '</ul>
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
                        $transportTabName = $this->Custom->getLangSettings('TRANSPORT_TO_SITE', $langarray);
                        $transport_to_site_array = array(
                        'id' => 0,
                        'site_id' => 0,
                        'process_type' => $transportTabName,
                        'description' => 0,
                        'status' => 0,
                        'organization' => 0,
                        'created_by' => 0,
                        'modified_by' => 0,
                        'created' => 0,
                        'modified' => 0,
                        'import_log_id' => 0,
                        'process_parameters' =>  array(),
                        'resulthexid' =>  array(),
                        'resulttoolname' =>  array(),
                        'recipesLogicalRecipes' => array(), 
                     );
                     $imec_ids = Configure::read('imec_id');
                     if(in_array($selectedSitesUser,$imec_ids)){
                    }else{
                        array_push($processTypes,$transport_to_site_array);
                    }
                        $ptype = array_column($processTypes, 'process_type');
                        array_multisort($ptype, SORT_ASC, $processTypes);
                      //  echo "<pre>"; print_r($processTypes); exit;
                        foreach ($processTypes as $t => $value):
                            //echo "ddddddd";
                            //echo '<li><a href="#tab-'.$i.'">'.$value['process_type'].'</a></li>';
                            $activeClass = '';
                            if ($i == 1) {
                                $activeClass = 'active';
                            }
                            echo '<li class="' . $activeClass . '"><a href="#tab_' . $value['id'] . '" data-id=' . $value['id'] . ' data-toggle="pill">' . $value['process_type'] . '</a></li>';
                            if($value['id'] != 0) { 
                            $tabContent = str_replace(array('@@tabContentId@@', '@@active@@'), array($value['id'], $activeClass), $subtabString);
                            $suggest = '';
                            if (!empty($value['process_parameters'])) {
                                $str = '';
                                /*$suggest ='<ul class="nav nav-tabs">
                                        <li class="active"><a href="#suggestrecipe'.$j.'" data-toggle="tab" data="2" aria-expanded="false">'.$this->Custom->getLangSettings('SUGGEST_BY_PARAMETER', $langarray).'</a></li>
                                        <li><a href="#suggestrecipenote'.$j.'" data-toggle="tab" data="1">'.$this->Custom->getLangSettings('SUGGEST_BY_DESCRIPTION', $langarray).'</a></li>                                                                   
                                    </ul>';*/
                                $suggest .='<div class="panel-body"><div class="tab-content"><div class="tab-pane fade active in" id="suggestrecipe'.$j.'"><div class="row">';
                                $suggest .= '<form enctype="multipart/form-data" method="post" class="completeSuggestRecipe" id="suggestRecipeForm_' . $value['id'] . '" action="javascript:void()">';
                                $suggest .="<input type='hidden' name='process_parameter' value=" . $value['id'] . ">";
                                $suggest .="<input type='hidden' name='process_type_name' value=" . $value['process_type'] . ">";
                                $suggest .="<input type='hidden' name='site_id' value=" . $selectedSitesUser . ">";
                                // $suggest .= '<div class="row">';
                                // $suggest .= '<div class="col-md-3">';
                                // $suggest .= '<label>'.$this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE', $langarray).'</label>';
                                // $suggest .= '</div>';
                                // $suggest .= '<div class="col-md-9 form-group custom_ptype">';

                                // $suggest .= '<select name="suggest_site" id="suggest_site'.$j.'" class="selectparam form-control chosen-select select_site" disabled="disabled">';


                                    //$suggest .= '<option value="0">Select Site</option>';
                                   $imec_ids = Configure::read('imec_id');
                                   if (!empty($sites)) {
                                        foreach ($sites as $k => $site) {
                                            $selected = "";
                                            if($selectedSitesUser == $k){
                                                $selected  = 'selected';
                                            }
                                            if(!in_array($k,$imec_ids)){
                                                //$suggest .= '<option value="' . $k . '" '.$selected.'>' . $site . '</option>';
                                            }
                                        }
                                    }

                                // $suggest .= '</select>';
                                // $suggest .= '</div>';
                                // $suggest .= '</div>';
                                $i = 0;
                                $str .= '<div class="row">';
                                if(!isset($ChangeAddBtnID)){
 
                                    $str .= '<div class="col-md-3">';
                                    $str .= '<label>'.$this->Custom->getLangSettings('VIRTUAL_RECIPES', $langarray).'</label>';
                                    $str .= '</div>';
                                    $str .= '<div class="col-md-9 form-group custom_ptype">';
                                    $str .= '<select  class="selectparam form-control chosen-select select_recipe_type" >';
                                    $str .= '<option value="0">Non Virtual</option>';
                                    $str .= '<option value="1">Virtual</option>';
                                    $str .= '</select>';
                                    $str .= '</div>';
                                }    

                                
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
                                    $str .= '<div class = "param_container">';
                                    $str .= '<select id="ppv_'.$processPramValue['id'].'" style ="width:100%" data-attr='.$processPramValue['id'].' data-id='.$value['id'].' class="inputPramDropDown selectparam form-control select21" multiple="multiple" ' . $selectId . '>';
                                    /**  show synonyms in bracket */
                                    $svalues = array();
                                    $sval= array();
                                    $synonymsArray = array();
                                    $synonymsArray = $this->Custom->getParamValuesForSynonyms($value['id'],$processPramValue['id']);
                                    if(!empty($processPramValue['process_parameter_values'])) {                                                                               
                                        $svalues = $this->Custom->getParamValuesDropdown($processPramValue['process_parameter_values'],$synonymsArray);
                                        
                                    }
                                   // echo "<pre>"; print_r($svalues); exit;
                                   $checkSortType = 0;
                                    if(!empty($svalues)) {
                                        $prvalues = array_column($svalues, 'value');
                                        foreach($prvalues as $prvalue){
                                            if(is_numeric($prvalue)){
                                              $checkSortType = 1;
                                              break;
                                            };
                                        }
                                        // if($processPramValue['parameter_name'] == 'Ambient'){
                                        //     echo "<pre>";
                                        //     //echo $checkSortType;
                                        //     print_r($svalues);
                                        //     echo "</pre>";
                                        // }
                                        if($checkSortType == 1){
                                            array_multisort($prvalues, SORT_ASC, $svalues);
                                        }                                        
                                        
                                        foreach($svalues as $kk => $vv) {
                                            $str .= '<option  value="' . $vv['key'] . '">' . $vv['value'] . ' ' . $vv['unit'] .'</option>';
                                        }
                                    }
                                    
                                    /** // show synonyms in bracket */

                                    /** show synonyms in dropdown */
                                    // $svalues = array();
                                    // if (!empty($processPramValue['process_parameter_values'])) {
                                    //     foreach ($processPramValue['process_parameter_values'] as $processPramValues) {
                                    //        $svalues[$processPramValues['id']] = array('value' =>$processPramValues['parameter_value'], 'unit' => $processPramValues['measurement_unit']);
                                    //         $sval = array();
                                    //        // print_r($svalues); 
                                    //        if(!empty($processPramValues['synonym_values'])) {
                                    //         foreach($processPramValues['synonym_values'] as $synonym_value){
                                    //             $sval[] = array($processPramValues['id']  => $synonym_value['syn']);
                                    //             $svalues[$processPramValues['id'].'_'.$synonym_value['id']] = array('value' => $synonym_value['syn'].' ('.$processPramValues['parameter_value'].$processPramValues['measurement_unit'].')', 'unit' => ''); //print_r($svalues);
                                    //         }
                                    //     }
                                    //     //$str .= '<option  value="' . $processPramValues['id'] . '">' . $processPramValues['parameter_value'] . ' ' . $processPramValues['measurement_unit'] .'</option>';
                                    //     } 
                                    // }
                                    //  if(!empty($svalues)) {
                                    //     asort($svalues);
                                    //     foreach($svalues as $kk => $vv) {
                                    //         $str .= '<option  value="' . $kk . ' "data-syn="'.$sval.'" >' . $vv['value'] . ' ' . $vv['unit'] .'</option>';
                                    //     }
                                    // }
                                    /** // show synonyms in dropdown */

                                    $str .= '</select>';
                                    
                                    $str .= '</div>';
                                    $str .= '</div>';
                                    $str .= '</div>';
                                    $i++;
                                }
                                    $str .= '<div class="row logicalRecipeShow" style="display:none">';
                                    $str .= '<div class="col-md-3">';
                                    //$str .= '<label><input class="inputParmCheckBox text-left control-label" value="' . $processPramValue['id'] . '" type="checkbox">' . $processPramValue['parameter_name'] . '</label>';
                                    $str .= '<label>Logical Recipe</label>';
                                    $str .= '</div>';
                                    $str .= '<div class="col-md-9 form-group custom_ptype">';
                                          
                                    $str .= '<select data-attr='.$processPramValue['id'].' class="inputrecipeid selectparam form-control chosen-select" ' . $selectId . '>';
                                   
                                        $str .= '<option value="0">Select Some</option>';
                                        if (!empty($value['recipesLogicalRecipes'])) {
                                            foreach ($value['recipesLogicalRecipes'] as $k => $recipesLogicalRecipes) {
                                                $str .= '<option value="' . $k . '">' . $recipesLogicalRecipes . '</option>';
                                            }
                                        }

                                    $str .= '</select>';
                                    $str .= '</div>';
                                    $str .= '</div>';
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
                                    $str .= '<div class="row toolnameshow" style="display:none">';
                                    $str .= '<div class="col-md-3">';
                                    //$str .= '<label><input class="inputParmCheckBox text-left control-label" value="' . $processPramValue['id'] . '" type="checkbox">' . $processPramValue['parameter_name'] . '</label>';
                                    $str .= '<label>Tool Name</label>';
                                    $str .= '</div>';
                                    $str .= '<div class="col-md-9 form-group custom_ptype">';
                                          
                                    $str .= '<select data-attr='.$processPramValue['id'].' class="inputtoolname selectparam form-control chosen-select" ' . $selectId . '>';
                                   
                                        $str .= '<option value="0">Select Some</option>';
                                        if (!empty($value['resulttoolname'])) {
                                            foreach ($value['resulttoolname'] as $k => $resulttoolname) {
                                                $str .= '<option value="' . $k . '">' . $resulttoolname . '</option>';
                                            }
                                        }

                                    $str .= '</select>';
                                    $str .= '</div>';
                                    $str .= '</div>';
                                $suggest .='<div class="recipeUserNoteDiv text-left"><textarea name="userNote" placeholder="Add your note" row="50"></textarea></div><div class="addRecipeDiv_btn text-right"><button type="submit" class="btn btn-info btn-md" title = ' .$this->Custom->getLangSettings('ORDER_RECIPE_ADD_SUGGESTION_BUTTON', $helptextlangarray) .'>' . $this->Custom->getLangSettings('ORDER_RECIPE_ADD_SUGGESTION_BUTTON', $langarray) . '</button></form></div></form></div></div>';
                                $suggest .= '<div class="tab-pane fade" id="suggestrecipenote'.$j.'"><div class="row">'
                                        . '<form enctype="multipart/form-data" method="post" class="SuggestRecipeNote" id="suggestRecipeForm_' . $value['id'] . '" action="javascript:void()">'
                                        . '<input type="hidden" name="process_parameter" value="' . $value['id'] . '">'
                                        . '<input type="hidden" name="process_type_name" value="' . $value['process_type'] . '">'
                                        . '<div class="recipeUserNoteDiv text-left"><input class="form-control common_parameter_process_note" value = "hello"  type="hidden" name="pv[' . $processPramValueForNote . ']" >'
                                        . '<textarea class="recipeNote" name="userNote" placeholder="Add your note" row="50"></textarea>'
                                        . '</div><div class="addRecipeDiv_btn text-right"><button type="submit" class="btn btn-info btn-md suggestNotes">' . $this->Custom->getLangSettings('ORDER_RECIPE_ADD_SUGGESTION_BUTTON', $langarray) . '</button></form></div></div></div></div></div>';
                                        
                                $tabContent = str_replace('@@tabContentValue@@', $str, $tabContent);
                                $tabContent = str_replace('@@suggestTabContentValue@@', $suggest, $tabContent);
                            } else {
                                $tabContent = str_replace('@@tabContentValue@@', '', $tabContent);
                                $tabContent = str_replace('@@suggestTabContentValue@@', $suggest, $tabContent);
                            }
                        }
                            $tabContentArray[] = $tabContent;
                            $i++;
                            $j++;
                        endforeach;
                        ?>
                        <!-- SOC multi site - is_transport_order==1 is multi site order -->
                        <!-- <li class=""><a href="#tab_0" data-id="0" data-toggle="pill"><?php //echo $this->Custom->getLangSettings('TRANSPORT_TO_SITE', $langarray) ?></a></li> -->
                        <!-- EOC multi site -->
                    </ul>
                         </div>
                    </div>
                        </div>
                         
                             <div class="tab-content col-md-9">
                                 <?php
                                 if (!empty($tabContentArray)) {
                                     foreach ($tabContentArray as $value) {
                                         echo $value;
                                     }
                                 }
                                 ?>
                                 <div class="tab-pane" id="tab_0"></div>
         
         
         
                                 <div class="row normalprocess">
                                     <div class="col-md-12">
                                         <div class="well my-well" style="max-height: 300px;overflow: auto;">
                                             <h5 class="radio-title transportAddMainDiv" style="display:none">Select Site</h5>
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
                                     <div class="col-md-12 mar-left recipeAddMainDiv">
                                         <?php if(!isset($ChangeAddBtnID)){?>
                                         <div class="recipeNoteDiv text-left">
                                             <span><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NOTE', $langarray) ?>:</span><p id="recipeNoteId"> </p>
                                         </div>
                                         <div class="recipeUserNoteDiv text-left">
                                             <textarea id="userNote" placeholder="Add your note" row="50"></textarea>
                                         </div>
                                         <?php }?>    
                                         <div class="addRecipeDiv_btn text-right"><button type="button" id="<?=(isset($ChangeAddBtnID))?'selectRecipe_btn_processFlow':'selectRecipe_btn';?>" class="btn btn-info btn-md" title = <?php echo $this->Custom->getLangSettings('ORDER_ADD_RECIPE_BUTTON', $helptextlangarray) ?>><?= $this->Custom->getLangSettings('ORDER_ADD_RECIPE_BUTTON', $langarray); ?></button></div>
                                     </div>
                                     <div class="col-md-12 mar-left transportAddMainDiv" style="display:none">
                                         <div class="text-right"><button type="button" id="transport-btn" class="btn btn-info btn-md" title = "<?= $this->Custom->getLangSettings('ORDER_ADD_RECIPE_BUTTON', $langarray); ?>"><?= $this->Custom->getLangSettings('ORDER_ADD_RECIPE_BUTTON', $langarray); ?></button></div>
                                     </div>
                                 </div>
                                 <!-- For trasport 
                                 <div class="row trasnporthide" style="display:none">
                                     <div class="col-md-12">
                                         <div class="well my-well" style="max-height: 300px;overflow: auto;">
                                             <h5 class="radio-title transportAddMainDiv" style="display:none">Select Site</h5>
                                             <div id="recipe-list-div-trasnsport">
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
                                     <div class="col-md-12 mar-left recipeAddMainDiv">
                                         <?php if(!isset($ChangeAddBtnID)){?>
                                         <div class="recipeNoteDiv text-left">
                                             <span><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_NOTE', $langarray) ?>:</span><p id="recipeNoteId"> </p>
                                         </div>
                                         <div class="recipeUserNoteDiv text-left">
                                             <textarea id="userNote" placeholder="Add your note" row="50"></textarea>
                                         </div>
                                         <?php }?>    
                                         <div class="addRecipeDiv_btn text-right"><button type="button" id="<?=(isset($ChangeAddBtnID))?'selectRecipe_btn_processFlow':'selectRecipe_btn';?>" class="btn btn-info btn-md" title = <?php echo $this->Custom->getLangSettings('ORDER_ADD_RECIPE_BUTTON', $helptextlangarray) ?>><?= $this->Custom->getLangSettings('ORDER_ADD_RECIPE_BUTTON', $langarray); ?></button></div>
                                     </div>
                                     <div class="col-md-12 mar-left transportAddMainDiv" style="display:none">
                                         <div class="text-right"><button type="button" id="transport-btn" class="btn btn-info btn-md" title = "<?= $this->Custom->getLangSettings('ORDER_ADD_RECIPE_BUTTON', $helptextlangarray); ?>"><?= $this->Custom->getLangSettings('ORDER_ADD_RECIPE_BUTTON', $langarray); ?></button></div>
                                     </div>
                                 </div> -->
                             </div><!-- tab content -->


                         
                    </div>     
                    



                </div><!-- end of container -->


            </div>
