	 <link href="https://cdn.datatables.net/1.10.13/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
	 <script src="https://cdn.datatables.net/1.10.13/js/jquery.dataTables.min.js"></script>

	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "Completed Lend Helps"; ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo "Completed Lend Helps"; ?></p>
		<div class="form-group">
		<div class="col-md-12">
              <div class="tbl"> 
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <?php
	    if($this->user->info->username=='admin')
	    {
	    	?>
	   	<th> PROVIDE ID </th>
	   	<th>LEND HELPER NAME</th>
	   	<th>LEND HELP AMOUNT</th>
	    <th>LEND HELP PENDING</th>
	    <th>ONE TIME BONUS</th>
	    <th>YIELD AMOUNT</th>
	    <th>START DATE</th>
	    <th>END DATE</th>
	    <th>VIEW DETAILS</th>
	    <?php
	    }
	    else
	    {
	    ?>
	    <th>Record Id</th>
	    <th>MATURE DATE</th>
	    <th>DONATION AMOUNT</th>
	    <th>YIELD AMOUNT</th>
	    <th>BONUSES</th>
	    <th>REQUEST AMOUNT</th>
	    <th>STATUS</th>
	    </tr>
	</thead>
	
	    <?php
		}
		if($this->user->info->username=='admin')
	    	{	
	    		?>
	    		<tbody>
	    			<?php
	   			 foreach ($result as $row) 
	   			 {
	   			 	$pair="select * from pair where provide_id='".$row->provide_id."' and payment_confirm='Confirmed'";
	   			 	$pair = $this->db->query($pair);
	   			 	$paircount = $pair->num_rows();
	   			 	if($paircount==2)
	   			 	{
	    	
			    		echo '<tr>';
			    		echo '<td>'.$row->provide_id.'</td>';
						foreach($users as $row2)
							{	if($row2->id == $row->user_id)
								{
									echo '<td>'.$row2->username.'</td>';
								}
							}
						
			    		echo '<td>'.$row->amount_off.'</td>';
			    		echo '<td>'.$row->outstanding.'</td>';
			    		echo '<td>'.$row->one_time_bonus.'</td>';
			    		echo '<td>'.$row->yield_amount.'</td>';
			    		echo '<td>'.$row->start_date.'</td>';
			    		echo '<td>'.$row->end_date.'</td>';
			    		echo '<td><button type="button" class="btn btn-info btn-md" data-toggle="modal" data-target="#proof'.$row->provide_id.'">View Details</button></td>';
			    		echo '</tr>';
			    	}
	    		}
	    		?>
	    	</tbody>
	    </table>
	    	<?php
	    	}
		    	else
		    	{
		    		?>
		    		<tbody>
		    			<?php
		    		foreach ($result as $row) 
	   				 {
				    	$request = $row->amount_off+$row->yield_amount+$row->bonus;
				    	echo '<tr>';
				    	echo '<td>'.$row->provide_id.'</td>';
				    	echo '<td>'.$row->end_date.'</td>';
				    	echo '<td>'.$row->amount_off.'</td>';
				    	echo '<td>'.$row->yield_amount.'</td>';
				    	echo '<td>'.$row->bonus.'</td>';
				    	echo '<td>'.$request.'</td>';
				    	if($row->status == 'inprogress')
				    	{
				    	echo '<td><p style=background-color:green;color:white>'.$row->status.'</td>';
				    	}
				    	if($row->status == 'completed')
				    	{
				    		  echo form_open(site_url("request/request/"), array("class" => "form-horizontal"));
				    		  echo '<input type=hidden value='.$row->provide_id.' name=provide_id>';
				    		  echo '<td><input type=submit value=REQUEST HELP></td>';
				    		  echo form_close();
				    	}
				    	echo '</tr>';
				     }
				     ?>
				 </tbody>
				 </table>
				 <?php

	    	
	    		}
	
	    ?>
	
	</div>

	    
<?php
	    foreach ($result as $row) {
	    	?>
	    <div id="proof<?php echo $row->provide_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Lend Help Mathing Details</h4>
      </div>
      <div class="modal-body">
        <table class="table" id="viewdetails">
			<thead>
	    <tr>
	     	<td>Lend Helper Name</td>
	     	<td>Receive Helper Name</td>
	     	<td>AMOUNT</td>
	     	<td>Match Date</td>
	     	<td>Payment Status</td>
	     	<td>Payment Type</td>
	    </tr>
	    	</thead>
	    	<tbody>
	    		<?php
	    			$pair="select * from pair where provide_id='".$row->provide_id."'";
	   			 	$pair = $this->db->query($pair);
	   			 	$pairresult = $pair->result();
	   			 	foreach($pairresult as $pairrow)
	   			 	{
	   			 		echo '<tr>';
	   			 		foreach($users as $row2)
							{	if($row2->id == $pairrow->user_id)
								{
									echo '<td>'.$row2->username.'</td>';
								}
							}
						foreach($users as $row2)
							{	if($row2->id == $pairrow->paired_with)
								{
									echo '<td>'.$row2->username.'</td>';
								}
							}
							echo '<td>'.$pairrow->amount_off.'</td>';
							echo '<td>'.$pairrow->expire_date.'</td>';
							echo '<td>'.$pairrow->payment_confirm.'</td>';
							echo '<td>'.$pairrow->payment_type.'</td>';
							echo '</tr>';
					}

	   			 ?>
	    	</tbody>
	    </table>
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
	    </div>
	   
	</div>
	
</div>
</div>
</div>
<script>
jQuery(document).ready(function(){
   jQuery('#viewreferal').DataTable();
});
</script>
<script>
jQuery(document).ready(function(){
   jQuery('#viewdetails').DataTable();
});
</script>