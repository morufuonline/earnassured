	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo lang("ctn_532") ?></div>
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
	    <th> RECORD ID </th>
	    <th> AMOUNT OFFERED</th>
	    <th> (LEND HELP AMOUNT REMAINING)</th>
	    <th>ONE TIME BONUS</th>
	    <th>YIELD AMOUNT</th>
	    <th>START DATE</th>
	    <th>END DATE</th>
	    <th>REQUESTED AMOUNT</th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    foreach ($result as $row) {
	    	
	    		
	    	echo '<tr>';
	    	echo '<td>'.$row->provide_id.'</td>';
	    	echo '<td>'.$row->amount_off.'</td>';
	    	echo '<td>'.$row->outstanding.'</td>';
	    	echo '<td>'.$row->one_time_bonus.'</td>';
	    	echo '<td>'.$row->yield_amount.'</td>';
	    	echo '<td>'.$row->start_date.'</td>';
	    	echo '<td>'.$row->end_date.'</td>';
	    	echo '<td>'.$row->req_amount.'</td>';

	    	//echo '<td><button class="btn btn-danger" data-toggle="modal" data-target="#offer'.$row->ph_id.'">Cancel My Offer</button></td>';
	   		echo '</tr>';
	   		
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
