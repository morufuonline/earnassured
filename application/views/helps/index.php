	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> Pending Lend Helps</div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">Pending Lend Helps</p>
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
	    <th>PAYMENT TYPE</th>
	    <th>DELETE</th>
	     	
	    <?php
	    }
	    else
	    {
	    ?>
	    <th> Record Id </th>
	    <th> MATURE DATE </th>
	    <th> DONATION AMOUNT</th>
	    <th> YIELD AMOUNT</th>
	    <th>BONUSES</th>
	    <th> REQUEST AMOUNT </th>
	    <th>STATUS</th>
	   
	    <?php
		}
		?>
		</tr>
		</thead>
		<tbody>
			<?php
	    foreach ($result as $row) {
	    	if($this->user->info->username=='admin')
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
	    		echo '<td>'.$row->payment_type.'</td>';
	    		echo '<td><button class="btn btn-default" data-toggle="modal" data-target=#delete'.$row->provide_id.'>Delete</button></td>';
	    		echo '</tr>';
	    	}
	    	else
	    	{
	    	$request = $row->amount_off+$row->yield_amount+$row->bonus;
	    	echo '<tr>';
	    	echo '<td>'.$row->ph_id.'</td>';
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
	    		  echo '<input type=hidden value='.$row->ph_id.' name=ph_id>';
	    		  echo '<td><input type=submit value=REQUEST HELP></td>';
	    		  echo form_close();
	    	}
	    	echo '</tr>';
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

<!-- Modal -->
	<?php
	foreach ($result as $row) {
		?>
<div id="delete<?php echo $row->provide_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Delete Lend Help</h4>
      </div>
      <div class="modal-body">
        <p>Are You Sure You To Delete Lend Help</p>
       <?php echo form_open(site_url("admin/request/request/"), array("class" => "form-horizontal")) ?>
       <input type="hidden" name="provide_id" value="<?php echo $row->provide_id; ?>">
         <input type="submit" class="btn btn-success" value="CONFIRM">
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
?>
<!-- Modal End Here -->


<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>