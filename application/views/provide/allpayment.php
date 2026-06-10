	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo lang("ctn_533") ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php /*echo lang("ctn_523")*/ ?></p>
		<div class="form-group">
		<div class="col-md-12">
		<div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> ID </th>
	    <th> MATCH DATE </th>
	    <th> AMOUNT</th>
	    <th> RECIPIENT</th>
	    <th>PAYMENT DETAILS</th>
	    <th> CONFIRMATION </th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    foreach ($result as $row) {
	    	if($row->paired_with!='0')
	    	{
	    	echo '<tr>';
	    	echo '<td>'.$row->pair_id.'</td>';
	    	echo '<td>'.$row->match_date.'</td>';
	    	echo '<td>'.$row->amount_off.'</td>';
	    	foreach($user as $row2)
	    	{
	    		if($row->paired_with == $row2->id)
	    		{
	    			echo '<td>'.$row2->username.'</td>';
	    			echo '<td>'.$row2->bitcoin.'</td>'; 
	    		}
	    	}
	    	echo '<td>'.$row->payment_confirm.'</td>';
	    	}
	    }
	    ?>
	</tbody>
	    </table>
		<div>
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