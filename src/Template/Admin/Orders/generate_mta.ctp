<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <style type="text/css">table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
  font-weight: bold;
}
td{
    height: 30px;
}
p {
    margin: 3px;
}


</style>

</head>
<body>
 <div class="container"> 
    <div class="row">
      <div class="col-lg-12">
            <div class="ibox-content">
                                <!--    <div class="row">
                                    <div class="col-lg-2"><img class="print-logo" src="<?php echo $site_url.'img/print-logo.png'; ?>" /></div>
                                    <div class="col-lg-3"><h3 class="new-title-font">TEL Technology Center,America,LLC</h3> <span class="font-size-small">NanoFab 300 South, 255 Fuller Road, Sute 244 Albany, New York, 12203</span></div>
                                    <div class="col-lg-7"><h2 class="text-right print-heading material">Material Transfer Authorization Form (MTA)</h2></div>
                                    </div>
                            -->


                <!--div class="row">
                    <div class="col-lg-6"><img class="print-logo" src="<?php echo $site_url.'img/print-logo.png'; ?>" width="50%"/><h3>TEL Technology Center,America,LLC</h3><span>NanoFab 300 South, 255 Fuller Road, Sute 244</span><br><span>Albany, New York, 12203</span></div>
                    <div class="col-lg-6"><h2 class="text-right print-heading">Material Transfer Authorization Form (MTA)</h2></div>
                </div-->
                <!-- <div class="table-responsive"> -->
                    <!-- <table width="100%"> 
                        <tr>
                            <td><img class="print-logo" src="<?php echo $site_url.'img/print-logo.png'; ?>" /></td>
                            <td><h3 style="font-size: 34px; font-weight: bold; margin: 0px 0px;" class="new-title-font">TEL Technology Center,America,LLC</h3> <span style="font-size: 14px; font-weight: bold;" class="font-size-small">NanoFab 300 South, 255 Fuller Road, Sute 244 Albany, New York, 12203</span></td>


                            <td align="right"><h2 style="font-size: 54px; font-weight: bold; text-align: right; margin: 0px;" class="text-left print-heading material">MTA</h2>
                                <span style="font-size: 30px; font-weight: bold; text-align: right;" >Material Transfer Authorization Form (MTA)</span></td>
                        </tr>

                    </table> -->


                        <div class="row"> 
                            <div class="col-lg-2"><img class="print-logo" src="<?php echo $site_url.'img/print-logo.png'; ?>" /></div>
                            <div class="col-lg-5"><h3 style="font-size: 26px; font-weight: bold; margin: 0px 0px;" class="new-title-font">TEL Technology Center,America,LLC</h3> <span style="font-size: 12px; font-weight: bold;" class="font-size-small">NanoFab 300 South, 255 Fuller Road, Sute 244 Albany, <br> New York, 12203</span></div>
                            <div class="col-lg-5" align="right"><h2 style="font-size:45px; font-weight: bold; text-align: right; margin: 0px; padding-top:0px " class="text-left print-heading material">MTA</h2>
                                <span style="font-size: 18px; font-weight: bold; text-align: right;" >Material Transfer Authorization Form</span></div>
                        </div>




                    <table width="100%" class="table table-bordered print-table">
                        <thead>
                            <tr style="text-align: left;">
                                <th colspan="5">Requestor:</th>
                                <th width="84">Date:</th>  
                                <th width="163">Employee Number:</th>    
                                <th  colspan="6">Transaction Codes (TC):</th>   
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5"><?php echo $username ?></td>
                                <td><?php echo $todaydate ?></td>
                                <td><?php echo $employeeid ?></td>
                                <td  colspan="6">

                                        <table style="border:none" > <tr  style="border:none">
                                            <td  style="border:none ; border-right: 1px solid #cdd0d4;">
                                                <p>A= Issue to engineer</p>
                                                <p>B= Warehouse to warehouse transfer</p>
                                                <p>C= Return to stock</p>
                                                <p>D= Adjustment</p>
                                            </td>
                                            <td style="border:none">
                                                <p>E= Rework (ship to business partner)</p>
                                                <p>F= Cost center to cost center transfer</p>
                                            </td>
                                
                                        

                                        <!--   <div class="col-lg-6">
                                                <p>A= Issue to engineer</p>
                                                <p>B= Warehouse to warehouse transfer</p>
                                                <p>C= Return to stock</p>
                                                <p>D= Adjustment</p>
                                            </div>
                                            <div class="col-lg-6">
                                                <p>E= Rework (ship to business partner)</p>
                                                <p>F= Project to project transfer</p> -->
                                                <!--p>G= Issue to engineer</p-->
                                        <!--  </div> -->
                                            </tr>
                                        </table>
                                    </td>
                                    </tr>
                                       
                            <tr style="text-align:center;">
                                <td width="8" rowspan="2"><div align="center"><strong>#</strong></div></td>
                                <td width="21" rowspan="2"><div align="center"><strong>TC</strong></div></td>
                                <td width="57" rowspan="2"><div align="center"><strong>Req Qty</strong></div></td>
                                <td width="39" rowspan="2"><div align="center"><strong>UOM</strong></div></td>
                                <td width="35"><div align="center"><strong>From</strong></div></td>
                                <td> <div align="center"><strong>To</strong></div></td>
                                <td width="73" rowspan="2"><strong>TEL Part Number</strong></td>
                                <td width="73" rowspan="2"><strong>ERP Description</strong></td>
                                <td width="71" rowspan="2"><strong>Unit Value ($) </strong></td>
                                <td width="73" rowspan="2"><strong>Line Value</strong></td>
                                <td width="33" rowspan="2"><strong>LOC</strong></td>
                                <td width="58" rowspan="2"><strong>Pick Qty</strong></td>
                            </tr>
                            <tr>
                                <td width="35"><div align="center"><strong>Warehouse / Cost Center</strong></div></td>
                                <td><div align="center"><strong>Warehouse / Cost Center</strong></div></td>
                            </tr>
                            <tr>
                                <td>1</td>
                                <td>A</td>
                                <td><?php echo $wafercount ?></td>
                                <td></td>
                                <td>1333613206</td>
                                <td></td>
                                <td width="120"><?php echo $wafer_name ?></td>
                                <td><?php echo $currency_symbol.' '.$cost ?> </td>
                                <td width="120"><?php echo $currency_symbol.' '.$totalcost ?></td>
                                <!-- <td align="right" bgcolor="#f5f5f5">$ &nbsp;</td> -->
                                <td align="right" bgcolor="#f5f5f5"></td>
                                <td bgcolor="#f5f5f5">&nbsp;</td> <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                
                                <td width="120"></td>
                                <td></td>
                                <td></td>
                                <td align="right" bgcolor="#f5f5f5"></td>
                                <td bgcolor="#f5f5f5">&nbsp;</td> <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                
                                <td width="120"></td>
                                <td></td>
                                <td></td>
                                <td align="right" bgcolor="#f5f5f5"></td>
                                <td bgcolor="#f5f5f5">&nbsp;</td> <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                
                                <td width="120"></td>
                                <td></td>
                                <td></td>
                                <td align="right" bgcolor="#f5f5f5"></td>
                                <td bgcolor="#f5f5f5">&nbsp;</td> <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                
                                <td width="120"></td>
                                <td></td>
                                <td></td>
                                <td align="right" bgcolor="#f5f5f5"></td>
                                <td bgcolor="#f5f5f5">&nbsp;</td> <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr>
                             
                            <!-- <tr>
                                <td>6</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                
                                <td width="120"></td>
                                <td></td>
                                <td></td>
                                <td align="right" bgcolor="#f5f5f5"></td>
                                <td bgcolor="#f5f5f5">&nbsp;</td> <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                
                                <td width="120"></td>
                                <td></td>
                                <td></td>
                                <td align="right" bgcolor="#f5f5f5"></td>
                                <td bgcolor="#f5f5f5">&nbsp;</td> <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                
                                <td width="120"></td>
                                <td></td>
                                <td></td>
                                <td align="right" bgcolor="#f5f5f5"></td>
                                <td bgcolor="#f5f5f5">&nbsp;</td> <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                
                                <td width="120"></td>
                                <td></td>
                                <td></td>
                                <td align="right" bgcolor="#f5f5f5"></td>
                                <td bgcolor="#f5f5f5">&nbsp;</td> <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                
                                <td width="120"></td>
                                <td></td>
                                <td></td>
                                <td align="right" bgcolor="#f5f5f5"></td>
                                <td bgcolor="#f5f5f5">&nbsp;</td> <td bgcolor="#f5f5f5">&nbsp;</td>
                            </tr> -->
                            <tr>
                                <td colspan="7"><div align="right"><strong>PO# parts purchased on (when storing parts in the warehouse):</strong></div></td>
                                <td colspan="1"><div align="right"><strong></strong></div></td>
                                <td colspan="1"><div align="left"><strong>Total Value:</strong></div></td>
                                <td colspan="2" bgcolor="#f5f5f5"><?php echo $currency_symbol.' '.$totalcost ?></td>
                            </tr>
                            <tr>
                                <td colspan="6"><strong>Approvals: (Signature and Date)</strong></td>
                                <td colspan="6"><strong>Notes / Special Instructions:</strong></td>
                            </tr>
                            <tr>
                                <td colspan="5"><strong>Group Manager</strong></td>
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
                                <td colspan="5"><strong>Materials Handler Signature / Date: </strong></td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="5"><strong>Requestor Signature / Date: </strong></td>
                                <td>&nbsp;</td>
                            </tr>

                        </tbody>
                    </table>

                    <div class="row">
                        <div class="col-lg-6 ">
                        Form No.: FFM-1521-001,Rev.B
                        </div>
                            
                        <div class="col-lg-6 text-right ">
                        Note: If the total value is under $100, approval is not required, as long as the "From" and "To" cost centers are owned by the same manager.
                        </div>
                    </div>
                    
                <!-- </div> -->
            </div>
        </div>
    </div>
</div> 
</body>
</html>