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
	    <th> LEND HELP AMOUNT </th>
	    <th> AMOUNT TO BE MATCHED</th>
	    <th> OUTSTANDING </th>
	    <th>REF BONUS</th>
		<th>ONE TIME BONUS</th>
		<th>YIELD AMOUNT</th>
		
	 	</tr>
	 </thead>
	 <tbody>
	 	<?php
	 	$count = 1;
	 	foreach ($result as $row) {
	 		
	 		echo '<tr>';
	 		echo '<td>'.$count.'</td>';
	 		echo '<td>'.$row->amount_off.'</td>';
	 		echo '<td>'.$row->amount_req.'</td>';
	 		echo '<td>'.$row->outstanding.'</td>';
	 		echo '<td>'.$row->ref_bonus.'</td>';
	 		echo '<td>'.$row->one_time_bonus.'</td>';
	 		echo '<td>'.$row->yield_amount.'</td>';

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