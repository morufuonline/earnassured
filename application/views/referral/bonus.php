	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> Team Bonus</div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">Team Bonus List</p>
		<div class="form-group">
		<div class="col-md-12">
		<div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> Sno </th>
	    <th> Member </th>
	    <th> Donation Amount</th>
	    <th> My Bonus</th>
	    <th>Status</th>
	    <th> Date Used </th>
	    <th>Payment Channel</th>
	    <?php
	    if($this->user->info->username=='admin')
	    	{
	    		?>
	    		<th>Bonus To</th>
	    	<?php
	    	}
	    ?>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    if($this->user->info->username=='admin')
	    	{
	    		 $count = 1;
	    				foreach ($bonus as $row) 
	    				{
					    	echo '<tr>';
					    	echo '<td>'.$count.'</td>';
					    	foreach($user as $users)
					    	{
					    		if($users->id == $row->bonus_by)
					    		{
					    			echo '<td>'.$users->username.'</td>';
					    		}
					    	}
					    	$amount = "select * from pair where pair_id='".$row->pair_id."'";
					    	$amountresult = $this->db->query($amount);
					    	$amountresult = $amountresult->result();
					    	foreach($amountresult as $row2)
					    	{
					    		echo '<td>'.$row2->amount_off.'</td>';
					    	}
					    	echo '<td>'.$row->amount.'</td>';
					    	if($row->status=='0')
					    	{
					    		echo '<td>Un-Used</td>';

					    	}
					    	else
					    	{	
					    	echo '<td>USED</td>';
					    	}
					    	if($row->status=='1')
					    	{
					    	echo '<td>'.$row->date_used.'</td>';
					    	}
					    	else
					    	{
					    		echo '<td></td>';
					    	}
					    	echo '<td>'.$row->payment_type.'</td>';
					    	foreach($user as $users)
					    	{
					    		if($users->id == $row->user_id)
					    		{
					    			echo '<td>'.$users->username.'</td>';
					    		}
					    	}
					    	$count = $count + 1;
						}
			}
			else
			{

			    $count = 1;
			    foreach ($bonus as $row) {
			    	echo '<tr>';
			    	echo '<td>'.$count.'</td>';
			    	foreach($user as $users)
			    	{
			    		if($users->id == $row->bonus_by)
			    		{
			    			echo '<td>'.$users->username.'</td>';
			    		}
			    	}
			    	$amount = "select * from pair where pair_id='".$row->pair_id."'";
					    	$amountresult = $this->db->query($amount);
					    	$amountresult = $amountresult->result();
			    	foreach($amountresult as $row2)
			    	{
			    		echo '<td>'.$row2->amount_off.'</td>';
			    	}
			    	echo '<td>'.$row->amount.'</td>';
			    	if($row->status == '0')
			    	{
			    		echo '<td>Un-Used</td>';
			    	}
			    	if($row->status == '1')
			    	{
			    		echo '<td>Used</td>';
			    	}
			    	echo '<td>'.$row->payment_type.'</td>';
			    	echo '<td>'.$row->date_used.'</td>';
				    	   
			    	echo '</tr>';
			    	$count = $count + 1;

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
</div>
<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>