	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "Completed Receive Helps"; ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo "Completed Receive Helps"; ?></p>
		<div class="form-group">
		<div class="col-md-12">
                <div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	   	<th> SNO </th>
	   	<th>RECEIVE HELPER NAME</th>
	   	<th>RECEIVE HELP AMOUNT</th>
	    <th>VIEW DETAILS</th>	
	    </tr>
	</thead>
	<tbody>
	    <?php
	    foreach ($result as $row) 
	    {
	    	$pair = "select * from pair where req_id='".$row->request_id."'and payment_confirm='Confirmed'";
	    	$pair = $this->db->query($pair);
	    	$paircount = $pair->num_rows();
	    	$count = 1;
			if($paircount>0)
	    	{

	    		$pairresult = $pair->result();
	    		foreach($pairresult as $pairrow)
	    		{
		    		echo '<tr>';
		    		echo '<td>'.$count.'</td>';
		    		foreach($users as $row2)
		    		{
		    			if($row2->id == $row->user_id)
		    			{
		    				echo '<td>'.$row2->username.'</td>';
		    			}
		    			
		    		}
		    		echo '<td>'.$row->amount_req.'</td>';
		    		echo '<td><button type="button" class="btn btn-info btn-md" data-toggle="modal" data-target="#proof'.$pairrow->pair_id.'">View Details</button></td>';
		    		echo '</tr>';
					$count++;
		    	}
	    	}
	    }
	    ?>
	<!-- FOR GH GENERATOR HELPS  -->
		 <?php
		$count = 1;
	    foreach ($result3 as $row3) 
	    {
	    			echo '<tr>';
		    		echo '<td>'.$count.'</td>';
		    		foreach($users as $row2)
		    		{
		    			if($row2->id == $row3->paired_with)
		    			{
		    				echo '<td>'.$row2->username.'</td>';
		    			}
		    			
		    		}
		    		echo '<td>'.$row3->amount_off.'</td>';
		    		echo '<td><button type="button" class="btn btn-info btn-md" data-toggle="modal" data-target="#proof2'.$row3->pair_id.'">View Details</button></td>';
		    		echo '</tr>';
					$count++;
		    	
	    }
	    ?>
	</tbody>
	    </table>
	    </div>
	    </div>
		</div>
<?php
	    foreach ($result as $row) 
	    {
	    	$pair = "select * from pair where req_id='".$row->request_id."'and payment_confirm='Confirmed'";
	    	$pair = $this->db->query($pair);
	    	$paircount = $pair->num_rows();
	    	if($paircount>0)
	    	{

	    		$pairresult = $pair->result();
	    		foreach($pairresult as $pairrow)
	    		{
	    	?>
	    <div id="proof<?php echo $pairrow->pair_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Receive Help Mathing Details</h4>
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


<?php
	    foreach ($result3 as $row3) 
	    {
	    	$pair = "select * from pair where pair_id='".$row3->pair_id."'and payment_confirm='Confirmed'";
	    	$pair = $this->db->query($pair);
	    	$paircount = $pair->num_rows();
	    	if($paircount>0)
	    	{

	    		$pairresult = $pair->result();
	    		foreach($pairresult as $pairrow)
	    		{
	    	?>
	    <div id="proof2<?php echo $row3->pair_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Receive Help Mathing Details</h4>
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
<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>