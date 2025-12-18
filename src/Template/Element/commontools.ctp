<?php 
use Cake\Core\Configure;
?>

<div id="commontools1" class="modal fade" role="dialog">
    <div class="modal-dialog modal-xl">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Common Tools</h4>
            </div>
            <div class="modal-body">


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
                                    <th>Tool Name</th>
                                </tr>                                       
                            </thead>
                            <tbody>
                                <?php
                                if (count($order_details) > 0) {
                                    $recipe_number = 1;
                                    $colors = Configure::read('recipe_colours');


                                    $recipes = array_column($order_details , 'Recipes');
                                    $tools = array_column($recipes , 'Tools');
                                    if(empty($tools)){
                                        $tools = array_column($recipes , 'tools');
                                    }
                                    $toolnamees = array_column($tools , 'tool_name');
                                    
                                    $getduplicate = array_unique( array_diff_assoc( $toolnamees, array_unique( $toolnamees ) ) );

                                    foreach ($order_details as $key => $orders) { 
                                        if($key == 0){
                                            $firstlot = $orders['order_lot_details_id'];
                                        }
                                        if($firstlot != $orders['order_lot_details_id']){
                                            continue;
                                        }

                                        if (isset($orders['Recipes']['tool']) && isset($orders['Recipes']['tool']['tool_name'])) {
                                            $tool_namee =  $orders['Recipes']['tool']['tool_name'];
                                        } else if (isset($orders['Recipes']['Tools']) && isset($orders['Recipes']['Tools']['tool_name'])) {
                                            $tool_namee =   $orders['Recipes']['Tools']['tool_name'];
                                        } else {
                                            $tool_namee = '';
                                        }

                                        $rowcolor= '';    
                                        if(in_array($tool_namee, $getduplicate)){
                                            $key = array_search ($tool_namee, $getduplicate);   
                                            $rowcolor = $colors[$key];
                                            
                                        }
                                        ?>
                                        <tr style="background:<?php echo $rowcolor; ?>">
                                            <td class="addRecipe1"><?= $orders['Recipes']['recipe_name']; ?></td>
                                            <?php
                                                for ($i = 1; $i <= 25; $i++) {
                                                    echo '<td class=""></td>';
                                                }
                                                ?>
                                            <td class=""><?= $tool_namee; ?></td>
                                        </tr>
                                        <?php
                                        }
                                    }
                                ?>
                            </tbody>
                        </table>

                    </div>
            </div>
        </div>
    </div>
</div>