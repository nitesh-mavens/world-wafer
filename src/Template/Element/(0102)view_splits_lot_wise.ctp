<style>
    body .modal-dialog { /* Width */
        max-width: 90%;
        width: auto !important;
        display: inline-block;
    }
    .modal.in{
        text-align: center;
    }
</style>


<div id="splitLot1" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"></h4>
            </div>
            <div class="modal-body">


                <div class="container">
                    <?php
                    $lotCount = 1;
                    foreach ($splitByLot as $splitByOrder) :?>
                    <div class="text-left" >Lot <?php echo $lotCount; $lotCount++; ?></div>
                        
                        <div class="table-responsive lotTableContainer1">
                            <table class="table table-striped table-bordered table-hover dataTables-example lotTable1">
                                <thead>
                                    <tr>
                                        <th>Recipe/Slot</th>
                                        <?php
                                        for ($i = 1; $i <= 25; $i++) {
                                            echo '<th>' . $i . '</th>';
                                        }
                                        ?>
                                    </tr>                                       
                                </thead>
                                <tbody>
                                    <?php
                                    $splitByOrderArrayKeys = array_keys($splitByOrder);
                                    array_unshift($splitByOrderArrayKeys, "");
                                    unset($splitByOrderArrayKeys[0]);
                                    foreach ($recipe_list as $key => $values):
                                        ?>
                                        <tr>
                                            <td class="addRecipe1"><?= $values; ?></td>
                                            <?php
                                            for ($i = 1; $i <= 25; $i++) {
                                                $checked = "";
                                                $recipeFound = 0;
                                                foreach ($splitByOrder as $recipeArray => $slotValues) {
                                                    $selectedRecipe = @explode('.', $recipeArray);
                                                    if (in_array($key, $selectedRecipe) && in_array($i, $slotValues)) {
                                                        $splitIndex = array_search("$recipeArray", $splitByOrderArrayKeys);
                                                        if ($splitIndex >= 1) {
//                                                        echo $recipeArray.'key-'.$key.'Inc-'.$i.'split-'.$splitIndex.'</br>';
                                                            $recipeFound = $splitIndex;
                                                            break;
                                                        }
                                                    }
                                                }
                                                if ($recipeFound) {
                                                    echo '<td class="split' . $recipeFound . '">' . $recipeFound . '</td>';
                                                } else {
                                                    echo '<td class="split0"></td>';
                                                }
                                            }
                                            ?>
                                        </tr>
                                        <?php
                                    endforeach;
                                    ?>
                                </tbody>
                            </table>

                        </div>
                        <table class="table table-striped table-bordered table-hover dataTables-example lotTable1">
                            <tbody>
                                <?php
                                $splitCount = 1;
                                foreach ($splitByOrder as $recipeArray => $slotValues):
                                    ?>
                                    <tr class="split0">
                                        <td class="split<?= $splitCount; ?>"><?= 'Split ' . $splitCount; ?></td>
                                        <?php
                                        $recipes = explode('.', $recipeArray);
                                        foreach ($recipe_list as $key => $value) {
                                            if (in_array($key, $recipes)) {
                                                ?>
                                                <td class="split<?= $splitCount; ?>"><?= $value; ?></td>
                                                <?php
                                            } else {
                                                ?>
                                                <td class="split0"><?= $value; ?></td>
                                                <?php
                                            }
                                        }
                                        $splitCount ++;
                                        ?>
                                    </tr>
                                    <?php
                                endforeach;
                                ?>
                            </tbody>
                        </table>
                    <?php endforeach; ?>
                </div>




            </div>

        </div>
    </div>
</div>