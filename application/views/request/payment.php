	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span>Confirm Payment</div>
   </div>
</div>

	

<p></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">Confirm Payment</p>
<div class="alert alert-warning">
  <strong>Warning!</strong>&nbsp;If the proof is not fake. Please do not click 'Report It As Fake Proof' Button.
</div>
		<div class="form-group">
		<div class="col-md-12">
		<div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> RECORD ID </th>
	    <th> MATCH DATE </th>
	    <th>EXPIRE DATE</th>
	    <th> AMOUNT</th>
	    <th> PAID BY</th>
	     <th>Contact Recipient</th>
	    <th>PAYMENT TYPE</th>
		<th>PAYMENT PROOF</th>
	    <th> ACTION </th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    $count = 1;
	    foreach ($result as $row) {
	    	if($row->user_id!='0')
	    	{
	    	echo '<tr>';
	    	echo '<td>'.$row->pair_id.'</td>';
	    	echo '<td>'.$row->match_date.'</td>';
	    	echo '<td>'.$row->expire_date.'</td>';
	    	echo '<td>'.$row->amount_off.'</td>';
	    	echo '<td>'.$row->username.'</td>';
	    	echo '<td><button class="btn btn-success" data-toggle="modal" data-target=#contact'.$row->pair_id.'>Contact Recipient</button></td>';
			echo '<td>'.$row->payment_type.'</td>';
			if($row->proof!='')
			{
	    		echo '<td><button class=btn btn-success data-toggle=modal data-target=#show'.$row->pair_id.'>VIEW</button></td>';
	    		if($row->payment_confirm=='' && $row->ciproblem=='')
		    	{
			    	echo form_open(site_url("request/request/payment"), array("class" => "form-horizontal"));
			    	echo '<input type="hidden" name="pair_id" value='.$row->pair_id.'>';
			    	echo '<input type="hidden" name="yes" value=yes>';
			    	echo '<td><input type="submit" class="btn btn-success cnrm" value="Confirm">';
			    	echo form_close();
			    	echo form_open(site_url("request/request/payment"), array("class" => "form-horizontal mn-frm"));
			    	echo '<input type="hidden" name="pair_id" value='.$row->pair_id.'>';
			    	echo '<input type="hidden" name="no" value=no>';
			    	echo '<input type="submit" class="btn btn-success" value="Report It As Fake Proof">';
			    	echo form_close();
			    	echo '</td>';
		    	}
		    	if($row->payment_confirm=='' && $row->ciproblem!='')
		    	{
		    		echo '<td>FAKE PROOF REPORTED TO ADMIN</td>';
		    	}
		    	if($row->payment_confirm == 'Confirmed' && $row->ciproblem!='')
		    	{
		    		echo '<td>PAYMENT CONFIRMED BY ADMIN</td>';
		    	}
		    	if($row->payment_confirm == 'Confirmed' && $row->ciproblem=='')
		    	{
		    		echo '<td>PAYMENT CONFIRMED</td>';
		    	}
	    	}
	    	else
	    	{
	    		echo '<td>PROOF NOT UPLOADED YET</td>';
	    		echo '<td>PROOF NOT UPLOADED YET</td>';
	    	}
	    	
	    	$count++;
	    	echo '</tr>';
	    	}

	    }
	    ?>
	</tbody>
	    </table>
		</div>
	    <?php
	    foreach ($result as $row) {
	    	?>
	    <div id="show<?php echo $row->pair_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
       
      </div>
      <div class="modal-body">
	   <label>Batch No/Transaction No</label>
	  <p><?php echo $row->batch; ?></p>
      	<label>Proof:</label>
      	<img src="<?php echo base_url(); ?>uploads/<?php echo $row->proof; ?>" class="img-responsive">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

<?php
}
?>
<!-- Recipient Payment -->
<?php
foreach ($result as $row) {
	if($row->user_id!='0')
	    	{
	    		?>
	    		<div id="contact<?php echo $row->pair_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
         <div class="col-md-12">
	              <div class="con-recp">
	               <div class="col-md-6">
					<?php
						foreach($user as $row2)
						{
    						if($row2->id == $row->user_id)
    						{
	    			?>
	    	        <h1> USER DETAILS</h1>
					<h2 class="user-nme"> <?php echo $row2->username; ?> </h2>	
					<h2 class="phn"><label>Phone : </label> <?php echo $row2->phone; ?></h2>
					<h2 class="phn"><label>Email :</label><?php echo $row2->email; ?></h2>
					
				
					<br>
					<input type="hidden" name="userid" value="<?php echo $row2->id; ?>">
					</div>
					<div class="col-md-6">
						<div class="user-img">
						 <?php
						
						if($row2->profile_pic == '')
						{
							?>
							<img src="<?php echo base_url(); ?>uploads/noimage.jpeg" class="img-responsive">
							<?php
						}
						else
						{
						?>
						
						 <img src="<?php echo base_url(); ?>uploads/<?php echo $row2->profile_pic; ?>" class="img-responsive">
						 <?php
						}
						?>
						</div>
					</div>
				
	             <?php
            				}
            			}
		          ?>
		          </div>
		          </div>
		         
		      
		           <div class="con-recp">
	               <div class="col-md-6">
	                   <h1> UPLINE DETAILS</h1>
					<?php
					   foreach($user as $row3)
					   {
					       if($row3->id == $row->user_id)
					       {    
					            foreach($user as $row4)
					           {
					               if($row4->username == $row3->referer)
					               {
					                   ?>
					                   <h1> UPLINE DETAILS</h1>
                    					<h2 class="user-nme"> <?php echo $row4->username; ?> </h2>	
                    					<h2 class="phn"><label>Phone : </label> <?php echo $row4->phone; ?></h2>
                    					
					   </div>
					   <div class="col-md-6">
						<div class="user-img">
						 <?php
						
						if($row4->profile_pic == '')
						{
							?>
							<img src="<?php echo base_url(); ?>uploads/noimage.jpeg" class="img-responsive">
							<?php
						}
						else
						{
						?>
						
						 <img src="<?php echo base_url(); ?>uploads/<?php echo $row4->profile_pic; ?>" class="img-responsive">
						 <?php
						}
						?>
						</div>
					</div>
					<?php
					               }
					               
					           }
					           
					       }
					   }
					   ?>
					   </div>

     
      <div class="modal-footer">
        <button type="button" class="btn btn-default cls" data-dismiss="modal">Close</button>
      </div>
    </div>
</div>
  </div>
</div>
</div>
<?php
}
}
?>
<!-- Recipient Payment End Here-->
	    </div>
	   
	</div>
	
</div>
</div>
</div>

<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>