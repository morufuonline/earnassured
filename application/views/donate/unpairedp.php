	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "Unpaired Provide Helps"; ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo "Unpaired Provide Helps"; ?></p>
		<div class="form-group">
		<div class="col-md-12">
                <div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	   	<th> RECORD ID </th>
	   	<th>HELP PROVIDER</th>
	    <th>DONATION AMOUNT</th>
	    <th>START DATE</th>
	    <th>END DATE</th>
	    <th>MATCH DATE</th>
	    <th>EXPIRY DATE</th>
	    <th>STATUS</th>
	    <th>CRED SCORE</th>
	    <th>PAYMENT STATUS</th> 	
	    </tr>
	</thead>
	<tbody>
	    <?php
	    foreach ($result as $row) {
	    	
	    		echo '<tr>';
	    		echo '<td>'.$row->ph_id.'</td>';
	    		foreach($user as $row2)
	    		{
	    			if($row2->id == $row->user_id)
	    			{
	    				echo '<td>'.$row2->username.'</td>';
	    			}
	    			if($row2->id == $row->paired_with)
	    			{
	    				echo '<td>'.$row2->username.'</td>';
	    			}
	    		}
	    		echo '<td>'.$row->amount_off.'</td>';
	    		echo '<td>'.$row->start_date.'</td>';
	    		echo '<td>'.$row->end_date.'</td>';
	    		echo '<td>'.$row->match_date.'</td>';
	    		echo '<td>'.$row->expire_date.'</td>';
	    		echo '<td>'.$row->status.'</td>';
	    		echo '<td>'.$row->cred_score.'</td>';
	    		echo '<td>'.$row->payment_confirm.'</td>';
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