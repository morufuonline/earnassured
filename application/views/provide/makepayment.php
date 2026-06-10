	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo lang("ctn_531") ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo lang("ctn_525") ?></p>
		<div class="form-group">
		<div class="col-md-12">
		<div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> ID </th>
	    <th> LEND HELP AMOUNT </th>
	    <th> MATCH DATE </th>
	    <th> EXPIRE DATE </th>
	    <th> RECIPIENT </th>
	    <th> PAYMENT DETAILS </th>
	    <th> ACTION </th>
	    <th>Contact Recipient</th>
	    <th>GIVE 24HR MORE </th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    foreach ($result as $row) 
	    {
	    	if($row->paired_with!='0') // IF USER IS PAIRED
	    	{

	    	echo '<tr>';
	    	echo '<td>'.$row->pair_id.'</td>';
	    	echo '<td>'.$row->amount_off.'</td>';
	    	echo '<td>'.$row->match_date.'</td>';
	    	echo '<td>'.$row->expire_date.'</td>';
		    	foreach($user as $row2)
		    	{
		    		if($row2->id == $row->paired_with)
		    		{
		    			echo '<td>'.$row2->username.'</td>';
		    			if($row->payment_type=='perfect money')
		    			{
							echo '<td style="width:50px"><p>PERFECT MONEY ACCOUNT:'.$row2->bankname.'</p><br><p>PERFECT MONEY NAME'.$row2->accountno.'</p><br><p>EMAIL:'.$row2->accountname.'</p><br><p>PHONE:'.$row2->ifsccode.'</p></td>';
		    			}
		    			if($row->payment_type=='local')
		    			{
		    				echo '<td style="width:50px"><p>Bank Name:'.$row2->bankname2.'</p><br><p>Account NAME'.$row2->accountno2.'</p><br><p>Account No:'.$row2->accountname2.'</p><br><p>Ifsc Code:'.$row2->ifsccode2.'</p></td>';
		    			}
		    			if($row->payment_type=='bitcoin')
		    			{
							echo '<td>BITCOIN ADDRESS:'.$row2->bitcoin.'</td>';
						}
					}
		    	}
		    	if($row->payment_confirm=='')
		    	{
		    		$date = date("Y-m-d");
		    		if($row->proof == '')
		    		{
		    			echo '<td><button class="btn btn-success pro-pay" data-toggle="modal" data-target=#providepayment'.$row->pair_id.'>Provide Payment Proof</button></td>';
		    		}
		    		else
		    		{
		    			echo '<td><button class="btn btn-success pro-pay" data-toggle="modal" data-target=#attachedproof'.$row->pair_id.'>View Attached Proof</button></td>';
		    		}
		    		echo '<td><button class="btn btn-success con-rec" data-toggle="modal" data-target=#contact'.$row->pair_id.'>Contact Recipient</button></td>';
			    	if($date == $row->expire_date)
			    	{
			    		echo '<td><button class="btn btn-success cnrm" data-toggle="modal" data-target=#extend'.$row->pair_id.'>GIVE 24HR MORE</button>';
			    	}
		    	}
		    	else
		    	{
		    		echo '<td>'.$row->payment_confirm.'</td>';
		    		echo '<td><button class="btn btn-success" data-toggle="modal" data-target=#contact'.$row->pair_id.'>Contact Recipient</button></td>';
			    	$date = date("Y-m-d");
			    	/*if($date > $row->expire_date && $row->payment_confirm=='awaiting')
				    	{
				    		echo '<td><button class="btn btn-success" data-toggle="modal" data-target=#extend'.$row->ph_id.'>Extend</button>';
				    	}*/

		    	}
		    	echo '</tr>';
		    }

		    if($row->paired_with=='0') // IF USER IS NOT YET PAIRED
	    	{

	    	/*echo '<tr>';
	    	echo '<td>'.$row->pair_id.'</td>';
	    	echo '<td>'.$row->amount_off.'</td>';
	    	echo '<td>'.$row->match_date.'</td>';
	    	echo '<td>'.$row->expire_date.'</td>';
		    
		    echo '<td>MATCHING NOT DONE </td>';
		    echo '<td>MATCHING NOT DONE</td>';
		    echo '<td>MATCHING NOT DONE</td>';
		    echo '<td>MATCHING NOT DONE</td>';
		    	
		    	echo '</tr>';*/
		    }




	    }
?>
	    </tbody>
	    </table>
<?php
	    foreach ($result as $row) {
	    	if($row->paired_with!='0')
	    	{
	    		?>
	    		<div id="providepayment<?php echo $row->pair_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
      <?php  echo form_open_multipart(site_url("provide/provide/makepayment"), array("class" => "form-horizontal")); ?>
      	<label>Attach File/Screenshot</label>
      	<input type="file" name="pic" class="form-control">
		<label>Batch No/Transaction No</label>
		<input type="text" name="batch" class="form-control" placeholder="Enter Batch No Or Transaction No">
      	<input type="hidden" name="pair_id" value="<?php echo $row->pair_id; ?>">
      	<br>
      	<input type="submit" class="btn btn-success" value="Upload">
      <?php echo form_close(); ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<?php
	    	}
	    }
	    ?>


	   
		</div>
	    </div>
	   
	</div>
	
</div>
</div>
</div>
<!-- Recipient Payment -->
<?php
foreach ($result as $row) {
	if($row->paired_with!='0')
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
    						if($row2->id == $row->paired_with)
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
						if($row2->profile_pic=='')
						{
							?>
							 <img src="<?php echo base_url(); ?>uploads/noimage.jpeg" class="img-responsive">
						<?php
						}
						else
						{
						?>
						 <img src=<?php echo base_url(); ?>uploads/<?php echo $row2->profile_pic; ?> class="img-responsive">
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
					       if($row3->id == $row->paired_with)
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
<!-- Extend Payment Start Here -->
 
 <?php

foreach ($result as $row) {
	if($row->paired_with!='0')
	    	{
	    		?> 
	    		 <div id="extend<?php echo $row->pair_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
      	<?php
      	$this->db->where(array('pair_id'=>$row->pair_id));
        $this->db->order_by('extend_id','desc');
		$result = $this->db->get("extend");
		if($result->num_rows()>0)
		{
			echo '!! SORRY !! You Have Already Requested For Time Extension';
		}
        else
        {
        echo form_open_multipart(site_url("provide/provide/makepayment"), array("class" => "form-horizontal"));
        echo '<input type=hidden name=userid value='.$row->user_id.'>';
        echo '<input type=hidden name=pair_id value='.$row->pair_id.'>';
        echo '<input type=hidden name=paired_with value='.$row->paired_with.'>';
        echo '<input type=hidden name=extend value=extend>';
      	echo '<p> Are You Sure You Want To Place Extend Expiry Date Request </p>';
      	echo '<input type=submit class=btn btn-primary value=confirm>';
      	echo form_close();
      	}
		?>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
</div>
  </div>
</div>
<!-- View Attached Proof Modal Start Here-->

<div id="attachedproof<?php echo $row->pair_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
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
</div>
<!-- View Attached Proof Modal End Here -->
<?php
}
}
?>
<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>