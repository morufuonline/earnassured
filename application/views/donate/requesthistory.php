	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo lang("ctn_526") ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo lang("ctn_527") ?></p>
		<div class="form-group">
		<div class="col-md-12">
		<div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> SNO </th>
	    <th> REQUEST DATE </th>
	    <th> TOTAL AMOUNT</th>
	    <th> AMOUNT PAID</th>
	    <th>AMOUNT OUTSTANDING</th>
		<th>Payment Status</th>
	 	</tr>
	 </thead>
	 <tbody>
	 	<?php
	 	$count = 1;
	 	foreach ($result as $row) {
	 		$amountout = $row->amount_off - $row->amount_paid;
	 		echo '<tr>';
	 		echo '<td>'.$count.'</td>';
	 		echo '<td>'.$row->request_date.'</td>';
	 		echo '<td>'.$row->amount_off.'</td>';
	 		echo '<td>'.$row->amount_paid.'</td>';
	 		echo '<td>'.$amountout.'</td>';
			if($row->payment_confirm == '')
			{
				echo '<td><span style="background-color:red;color:white">NOT PAIRED YET</span></td>';
			}
			else
			{
				echo '<td><span style="background-color:green;color:white">'.$row->payment_confirm.'</span></td>';
			}
	 		echo '</tr>';
	 		$count++;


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