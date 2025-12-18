<div class="container">	




    <div class="row">

        <div class="col-lg-12">


            <div class="ibox-content">
        <div class="row">
           <div class="col-lg-2"><img class="print-logo" src="<?php echo $site_url.'img/print-logo.png'; ?>" /></div>
           <div class="col-lg-3"><h3 class="new-title-font">TEL Technology Center,America,LLC</h3> <span class="font-size-small">NanoFab 300 South, 255 Fuller Road, Sute 244 Albany, New York, 12203</span></div>
           <div class="col-lg-7"><h2 class="text-right print-heading material">Material Transfer Authorization Form (MTA)</h2></div>
        </div>
               
                <!--div class="row">
                    <div class="col-lg-6"><img class="print-logo" src="<?php echo $site_url.'img/print-logo.png'; ?>" width="50%"/><!--h3>TEL Technology Center,America,LLC</h3><span>NanoFab 300 South, 255 Fuller Road, Sute 244</span><br><span>Albany, New York, 12203</span></div>
                    <div class="col-lg-6"><h2 class="text-right print-heading">Material Transfer Authorization Form (MTA)</h2></div>

                </div-->
                <div class="table-responsive">
                    <table class="table table-bordered print-table">
                        <thead>
                            <tr>

                                <th colspan="4">Requestor</th>
                                <th width="84">Date</th>  
                                <th width="163">Employee Number</th>    
                                <th colspan="6">Transaction Codes (TC)</th>   


                            </tr>
                        </thead>
                        <tbody>


                            <tr>

                                <td colspan="4"><?php echo $username ?></td>
                                <td><?php echo $todaydate ?></td>
                                <td><?php echo $employeeid ?></td>
                                <td colspan="6">
                                    <div class="col-lg-6">
                                        <p>A= Issue to engineer</p>
                                        <p>B= Warehouse to warehouse transfer</p>
                                        <p>C= Return to stock</p>
                                        <p>D= Adjustment</p>
                                    </div>

                                    <div class="col-lg-6">
                                        <p>E= Rework (ship to business partner)</p>
                                        <p>F= Project to project transfer</p>
                                        <!--p>G= Issue to engineer</p-->

                                    </div>
                                </td>

                            </tr>

                            <tr>

                                <td width="8" rowspan="2"><div align="center"><strong>#</strong></div></td>
                                <td width="21" rowspan="2"><div align="center"><strong>TC</strong></div></td>
                                <td width="57" rowspan="2"><div align="center"><strong>Req Qty</strong></div></td>
                                <td width="39" rowspan="2"><div align="center"><strong>UOM</strong></div></td>
                                <td width="35"><div align="center"><strong>From</strong></div></td>
                                <td><div align="center"><strong>To</strong></div></td>
                                <td rowspan="2"><strong>Tel Part Number</strong></td>
                                <td width="73" rowspan="2"><strong>Baan Description</strong></td>
                                <td width="71" rowspan="2"><strong>Unit Value ($)</strong></td>
                                <td width="73" rowspan="2"><strong>Line Value</strong></td>
                                <td width="33" rowspan="2"><strong>LOC</strong></td>
                                <td width="58" rowspan="2"><strong>Pick Qty</strong></td>

                            </tr>
                            <tr>
                                <td width="35"><div align="center"><strong>Warehouse/Project</strong></div></td>
                                <td><div align="center"><strong>Warehouse/Project</strong></div></td>
                            </tr>

                            <tr>
                                <td>1</td>
                                <td>A</td>
                                <td><?php echo $wafercount ?></td>
                                <td>EA</td>
                                <td><?= $warehouse; ?></td>
                                <td><?= $warehouse; ?></td>
                                <!--td><?php echo $depart ?></td-->
                                <td width="60"><?php echo $waferid ?></td>
                                <td width="120"><?php echo $wafer_name ?></td>
                                <td><?php echo $cost ?></td>
                                <td><?php echo $totalcost ?></td>
                                <td bgcolor="#f5f5f5">&nbsp;</td>
                                <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr>

                            <!--tr>
                                <td>2</td>
                                <td>G</td>
                                <td>13</td>
                                <td>EA</td>
                                <td>ABC</td>
                                <td>WSAL02</td>
                                <td>Tel Part Number</td>
                                <td>Mechnical Grade</td>
                                <td>0</td>
                                <td>0</td>
                                <td bgcolor="#f5f5f5">&nbsp;</td>
                                <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>G</td>
                                <td>13</td>
                                <td>EA</td>
                                <td>ABC</td>
                                <td>WSAL02</td>
                                <td>Tel Part Number</td>
                                <td>Mechnical Grade</td>
                                <td>0</td>
                                <td>0</td>
                                <td bgcolor="#f5f5f5">&nbsp;</td>
                                <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr-->
                            <tr>
                                <td colspan="10"><div align="right"><strong>Total</strong></div></td>
                                <td colspan="2" bgcolor="#f5f5f5"><?php echo $totalcost ?></td>
                            </tr>



                            <tr>

                                <td colspan="6"><strong>Approvals: (Signature and Date)</strong></td>
                                <td colspan="6"><strong>Notes / Special Instructions</strong></td>
                            </tr>

                            <tr>
                                <td colspan="5"><strong>BU Manager</strong></td>
                                <td>&nbsp;</td>
                                <td colspan="6" rowspan="5">Request ID : <?php echo $orderRequestId.'<br>'; echo $note; ?></td>
                            </tr>

                            <tr>
                                <td colspan="5"><strong>Director</strong></td>
                                <td>&nbsp;</td>
                            </tr>

                            <tr>
                                <td colspan="5"><strong>Senior VP</strong></td>
                                <td>&nbsp;</td>
                            </tr>

                            <tr>
                                <td colspan="5"><strong>Issued by / Date:</strong></td>
                                <td>&nbsp;</td>
                            </tr>


                            <tr>
                                <td colspan="5"><strong>Released To / Date:</strong></td>
                                <td>&nbsp;</td>
                            </tr>




                        </tbody>
                    </table>
                   
           <div class="col-lg-6 paddingzero">
                    Form No.: FFM-1521-001,Rev.B
           </div>
                        
           <div class="col-lg-6 text-right paddingzero">
                    M
           </div>
              

            </div>




        </div>


    </div>
</div>