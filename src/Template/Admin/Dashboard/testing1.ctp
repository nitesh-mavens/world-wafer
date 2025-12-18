<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User[]|\Cake\Collection\CollectionInterface $users
 */

?>
<div class="test">



    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Add New User <small></small></h5>
                </div>
                <div class="ibox-content">
<?= $this->Html->link('Excel file', ['_ext' => 'xlsx']);?>
                    <form action="/worldwafer/admin/users/add" id="commentForm" class="form-horizontal" accept-charset="utf-8" method="post" novalidate="novalidate"><div style="display:none;"><input type="hidden" value="POST" name="_method"></div>                    <div class="row">
                    	<div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">First Name</label>
                            <div class="col-lg-12"><div class="input text"><input type="text" id="first-name" maxlength="100" class="form-control" name="first_name"></div></div>
                        </div>
                        
                                              <div class="form-group"><label class="col-lg-12 control-label">&nbsp;</label>
                            <div class="col-lg-12">
							<label s="check-box">
  <input type="checkbox">
  <span class="checkmark"></span>
User Role
</label> 							<label class="check-box">
  <input type="checkbox">
  <span class="checkmark"></span>
User Role
</label>
 							<label class="check-box">
  <input type="checkbox">
  <span class="checkmark"></span>
User Role
</label>


                          <div class="col-lg-12">
                              
                              <select class="inputPramDropDown form-control chosen-select" id="finite" multiple="multiple">
                                  <option>A</option>
                                  <option>AB</option>
                                  <option>ABC</option>
                                  <option>ABCD</option>
                              </select>
                              <select class="form-control chosen-select" multiple="multiple">
                                  <option>A1</option>
                                  <option>AB1</option>
                                  <option>ABC1</option>
                                  <option>ABCD1</option>
                              </select>
 <label class="col-lg-12 control-label">First Name</label>
<input type="checkbox"  />

<input type="checkbox" /> User Role 


							</div>
							

							</div>
                        </div>
                            
                        
                        <div class="form-group"><label class="col-lg-12 control-label">Password</label>
                            <div class="col-lg-12"><div class="input password"><input type="password" id="password" class="form-control" name="password"></div></div>
                        </div>
                        
                        <div class="form-group"><label class="col-lg-12 control-label">User Role</label>

                            <div class="col-lg-12">

                                <div class="input select"><select id="user-role-id" class="form-control m-b" name="user_role_id"><option value="">Please Select</option><option value="1">Admin</option><option value="2">Wafer Service Engineer</option><option value="3">Internal Registrant</option><option value="4">Accountant</option></select></div>                            </div>
                        </div>
                            
                        <div class="form-group"><label class="col-lg-12 control-label">Business Unit</label>

                            <div class="col-lg-12">
														<div class="upload-btn-wrapper form-control">
  <button class="btn">Upload a file</button>
  <input class="form-control" type="file" name="myfile" /> 
</div>
							
							</div>
                        </div>
                            
                        <div class="form-group department_name" style="display: none;"><label class="col-lg-12 control-label">Enter Department Name</label>

                            <div class="col-lg-12"><div class="input text"><input type="text" id="department-name" class="form-control" name="department_name"></div></div>
                        </div>

                                
                       </div>
                        
                        
                        <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Last Name</label>
                            <div class="col-lg-12"><div class="input text"><input type="text" id="last-name" maxlength="100" class="form-control" name="last_name"></div></div>
                        </div>
                        
                        <div class="form-group"><label class="col-lg-12 control-label">Email</label>
                            <div class="col-lg-12"><div class="input email"><input type="email" id="email" maxlength="100" class="form-control" name="email"></div></div>
                        </div>
                        
                        <div class="form-group"><label class="col-lg-12 control-label">Confirm Password</label>
                            <div class="col-lg-12"><div class="input password"><input type="password" id="confirm-password" class="form-control" name="confirm_password"></div></div>
                        </div>
                            
                        <div class="form-group"><label class="col-lg-12 control-label">&nbsp;</label>
                            <div class="col-lg-12">
<label>
  <input type="checkbox" />
  <span></span> fdgdgdfgd
</label>

<label>
  <input type="checkbox" />
  <span></span> fdgdgdfgd
</label>

<label>
  <input type="checkbox" />
  <span></span> fdgdgdfgd
</label>



							</div>
                        </div>
                        


    
                            
      
                        
                        </div>
                    </div>
                   
                        
                        
                        <div class="form-group">
                            <div class="col-sm-12 text-right mar-top">
                    <a class="btn btn-white" href="/worldwafer/admin/users">Cancel</a>                                <button type="submit" class="btn btn-primary">Add User</button>                            </div>
                        </div>
                        </form>                </div>
            </div>
        </div></div>



		
		
	<div class="row">
	
	<div class="col-lg-12">
        <div class="ibox float-e-margins">
        <div class="ibox-title comp-order">
            <h5>Completed Order </h5>
            <div class="ibox-tools">
          
       
                         <div class="btn-group ">
                            <button class="btn btn-primary dropdown-toggle all-btn" data-toggle="dropdown">Action <span class="caret"></span></button>
                            <ul class="dropdown-menu">
                                <li><a href="#">Action</a></li>
                                <li><a class="font-bold" href="#">Another action</a></li>
                                <li><a href="#">Something else here</a></li>
                                <li class="divider"></li>
                                <li><a href="#">Separated link</a></li>
                            </ul>
                        </div>
                        <button type="button" class="btn btn-success all-btn"><i class="fa fa-upload"></i>&nbsp;&nbsp;<span class="bold">Upload</span></button>
                        <button type="button" class="btn btn-info all-btn"><i class="fa fa-paste"></i> Edit</button>
                        

           
            </div>
        </div>
        <div class="ibox-content">

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>

                        <th>All</th>
                        <th>Order Number  </th>   
						    <th>Date of Order   </th>   
							<th>City     </th>
							<th>Restaurant Name   </th>         
							<th>Delivery Time   </th>                      
							<th>Totel </th>    
							<th>Status  </th>    
							<th>Action </th>
            
                    </tr>
                    </thead>
                    <tbody>


                    <tr>
                        <td><label class="custom-check">
  <input type="checkbox" />
  <span></span> 
</label></td>
                        <td>Gamma project</td>
                        <td>Anna Jordan</td>
                        <td>(016977) 0648</td>
                        <td>Tellus Ltd</td>
                        <td><span class="pie" style="display: none;">4,9</span><svg class="peity" height="16" width="16"><path d="M 8 8 L 8 0 A 8 8 0 0 1 15.48012994148332 10.836839096340286 Z" fill="#1ab394"/><path d="M 8 8 L 15.48012994148332 10.836839096340286 A 8 8 0 1 1 7.999999999999998 0 Z" fill="#d7d7d7"/></svg></td>
                        <td>18%</td>
                       <td><span class="label label-primary"><i class="fa fa-check"></i> Completed</span></td>
                        <td><span class="label label-success"> <i class="fa fa-pencil-square-o"></i> Edit Order</span></td>
                    </tr>
                    <tr>
                        <td><label class="custom-check">
  <input type="checkbox" />
  <span></span> 
</label></td>
                        <td>Project <small>This is example of project</small></td>
                        <td>Patrick Smith</td>
                        <td>0800 051213</td>
                        <td>Inceptos Hymenaeos Ltd</td>
                        <td><span class="pie" style="display: none;">0.52/1.561</span><svg class="peity" height="16" width="16"><path d="M 8 8 L 8 0 A 8 8 0 0 1 14.933563796318165 11.990700825968545 Z" fill="#1ab394"/><path d="M 8 8 L 14.933563796318165 11.990700825968545 A 8 8 0 1 1 7.999999999999998 0 Z" fill="#d7d7d7"/></svg></td>
                        <td>20%</td>
                    <td><span class="label label-primary"><i class="fa fa-check"></i> Completed</span></td>
                        <td><span class="label label-success"> <i class="fa fa-pencil-square-o"></i> Edit Order</span></td>
                    </tr>
                    <tr>
                        <td><label class="custom-check">
  <input type="checkbox" />
  <span></span> 
</label></td>
                        <td>Alpha project</td>
                        <td>Alice Jackson</td>
                        <td>0500 780909</td>
                        <td>Nec Euismod In Company</td>
                        <td><span class="pie" style="display: none;">6,9</span><svg class="peity" height="16" width="16"><path d="M 8 8 L 8 0 A 8 8 0 0 1 12.702282018339785 14.47213595499958 Z" fill="#1ab394"/><path d="M 8 8 L 12.702282018339785 14.47213595499958 A 8 8 0 1 1 7.999999999999998 0 Z" fill="#d7d7d7"/></svg></td>
                        <td>40%</td>
                       <td><span class="label label-primary"><i class="fa fa-check"></i> Completed</span></td>
                        <td><span class="label label-success"> <i class="fa fa-pencil-square-o"></i> Edit Order</span></td>
                    </tr>


                    <tr>
                        <td><label class="custom-check">
  <input type="checkbox" />
  <span></span> 
</label></td>
                        <td>Alpha project</td>
                        <td>Alice Jackson</td>
                        <td>0500 780909</td>
                        <td>Nec Euismod In Company</td>
                        <td><span class="pie" style="display: none;">6,9</span><svg class="peity" height="16" width="16"><path d="M 8 8 L 8 0 A 8 8 0 0 1 12.702282018339785 14.47213595499958 Z" fill="#1ab394"/><path d="M 8 8 L 12.702282018339785 14.47213595499958 A 8 8 0 1 1 7.999999999999998 0 Z" fill="#d7d7d7"/></svg></td>
                        <td>40%</td>
                       <td><span class="label label-primary"><i class="fa fa-check"></i> Completed</span></td>
                        <td><span class="label label-success"> <i class="fa fa-pencil-square-o"></i> Edit Order</span></td>
                    </tr>


                    </tbody>
                </table>
            </div>

        </div>
		
		
		
        </div>
        </div>
	
	
	</div>	
		
		


	<div class="row">
	
	<div class="col-lg-12">
        <div class="ibox float-e-margins">
        <div class="ibox-title cancel-order">
            <h5>Completed Order </h5>
            <div class="ibox-tools">
          
       
                         <div class="btn-group">
                            <button class="btn btn-primary dropdown-toggle all-btn" data-toggle="dropdown">Action <span class="caret"></span></button>
                            <ul class="dropdown-menu">
                                <li><a href="#">Action</a></li>
                                <li><a class="font-bold" href="#">Another action</a></li>
                                <li><a href="#">Something else here</a></li>
                                <li class="divider"></li>
                                <li><a href="#">Separated link</a></li>
                            </ul>
                        </div>
                        <button type="button" class="btn btn-success all-btn"><i class="fa fa-upload"></i>&nbsp;&nbsp;<span class="bold">Upload</span></button>
                        <button type="button" class="btn btn-info all-btn"><i class="fa fa-paste"></i> Edit</button>
                        

           
            </div>
        </div>
        <div class="ibox-content">

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>

                        <th>All</th>
                        <th>Order Number  </th>   
						    <th>Date of Order   </th>   
							<th>City     </th>
							<th>Restaurant Name   </th>         
							<th>Delivery Time   </th>                      
							<th>Totel </th>    
							<th>Status  </th>    
							<th>Action </th>
            
                    </tr>
                    </thead>
                    <tbody>


                    <tr>
                        <td><label class="custom-check">
  <input type="checkbox" />
  <span></span> 
</label></td>
                        <td>Gamma project</td>
                        <td>Anna Jordan</td>
                        <td>(016977) 0648</td>
                        <td>Tellus Ltd</td>
                        <td><span class="pie" style="display: none;">4,9</span><svg class="peity" height="16" width="16"><path d="M 8 8 L 8 0 A 8 8 0 0 1 15.48012994148332 10.836839096340286 Z" fill="#1ab394"/><path d="M 8 8 L 15.48012994148332 10.836839096340286 A 8 8 0 1 1 7.999999999999998 0 Z" fill="#d7d7d7"/></svg></td>
                        <td>18%</td>
                       <td><span class="label label-primary"><i class="fa fa-check"></i> Completed</span></td>
                        <td><span class="label label-success"> <i class="fa fa-pencil-square-o"></i> Edit Order</span></td>
                    </tr>
                    <tr>
                        <td><label class="custom-check">
  <input type="checkbox" />
  <span></span> 
</label></td>
                        <td>Project <small>This is example of project</small></td>
                        <td>Patrick Smith</td>
                        <td>0800 051213</td>
                        <td>Inceptos Hymenaeos Ltd</td>
                        <td><span class="pie" style="display: none;">0.52/1.561</span><svg class="peity" height="16" width="16"><path d="M 8 8 L 8 0 A 8 8 0 0 1 14.933563796318165 11.990700825968545 Z" fill="#1ab394"/><path d="M 8 8 L 14.933563796318165 11.990700825968545 A 8 8 0 1 1 7.999999999999998 0 Z" fill="#d7d7d7"/></svg></td>
                        <td>20%</td>
                    <td><span class="label label-primary"><i class="fa fa-check"></i> Completed</span></td>
                        <td><span class="label label-success"> <i class="fa fa-pencil-square-o"></i> Edit Order</span></td>
                    </tr>
                    <tr>
                        <td><label class="custom-check">
  <input type="checkbox" />
  <span></span> 
</label></td>
                        <td>Alpha project</td>
                        <td>Alice Jackson</td>
                        <td>0500 780909</td>
                        <td>Nec Euismod In Company</td>
                        <td><span class="pie" style="display: none;">6,9</span><svg class="peity" height="16" width="16"><path d="M 8 8 L 8 0 A 8 8 0 0 1 12.702282018339785 14.47213595499958 Z" fill="#1ab394"/><path d="M 8 8 L 12.702282018339785 14.47213595499958 A 8 8 0 1 1 7.999999999999998 0 Z" fill="#d7d7d7"/></svg></td>
                        <td>40%</td>
                       <td><span class="label label-primary"><i class="fa fa-check"></i> Completed</span></td>
                        <td><span class="label label-success"> <i class="fa fa-pencil-square-o"></i> Edit Order</span></td>
                    </tr>


                    <tr>
                        <td><label class="custom-check">
  <input type="checkbox" />
  <span></span> 
</label></td>
                        <td>Alpha project</td>
                        <td>Alice Jackson</td>
                        <td>0500 780909</td>
                        <td>Nec Euismod In Company</td>
                        <td><span class="pie" style="display: none;">6,9</span><svg class="peity" height="16" width="16"><path d="M 8 8 L 8 0 A 8 8 0 0 1 12.702282018339785 14.47213595499958 Z" fill="#1ab394"/><path d="M 8 8 L 12.702282018339785 14.47213595499958 A 8 8 0 1 1 7.999999999999998 0 Z" fill="#d7d7d7"/></svg></td>
                        <td>40%</td>
                       <td><span class="label label-primary"><i class="fa fa-check"></i> Completed</span></td>
                        <td><span class="label label-success"> <i class="fa fa-pencil-square-o"></i> Edit Order</span></td>
                    </tr>


                    </tbody>
                </table>
            </div>

        </div>
		
		
		
        </div>
        </div>
	
	
	</div>		
    
  
	<div class="new-radio-button">
    <input type="radio" id="test1" name="radio-group" checked>
    <label for="test1">Apple</label>
	

    <input type="radio" id="test2" name="radio-group">
    <label for="test2">Peach</label>


    <input type="radio" id="test3" name="radio-group">
    <label for="test3">Orange</label>
    
    
    <input type="radio" id="test13" name="radio-group" >
    <label for="test13">Peacsadadh</label>
    
    </div>


		
		
		


</div><!-- end of container -->

<script>
    $(document).on('keydown','.chosen-container',function(){
        if($(this).attr('id').indexOf('finite') >= 0)
        {
           return false;
        }
    });
    </script>
