	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> Write Testimony</div>
   </div>
</div>
<hr>
<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">Write Testimony</p>
		<div class="form-group">
		<div class="col-md-12">
		 <?php echo form_open(site_url("request/request/writetestimony"), array("class" => "form-horizontal")); ?>
	    	<h5>  </h5>
	    	<label>Testimony Message</label>
	    	<textarea class="form-control" placeholder="Write Your Testimony" name="message" required></textarea>
	    	<br>
	    	<label>Requested Amount</label>
	    	<input type="text" name="amount" placeholder="Enter Requested Amount" class="form-control">
	    	<br>
			<input type="hidden" name="username" value="<?php echo $this->user->info->username; ?>">
	    	<br>
			<input type="submit" class="btn btn-primary" value="SAVE">
			  <?php echo form_close(); ?>
	    </div>
		<div class="tbl">
	    <table class="table" id="viewreferal">
	    	<br>
			<thead>
	    <tr>
	   	<th> RECORD ID </th>
	   	<th>NAME</th>
	    <th> YOUR MESSAGE</th>
	    <th>REQUESTED AMOUNT</th>
	    <th>STATUS</th>
	    </tr>
	</thead>
	<tbody>
		<?php
		foreach ($result as $row) {
			echo '<tr>';
			echo '<td>'.$row->test_id.'</td>';
			echo '<td>'.$row->username.'</td>';
			echo '<td>'.$row->message.'</td>';
			echo '<td>'.$row->amount.'</td>';
			if($row->status == 'NO')
			{
				echo '<td>Not-Approaved</td>';
			}
			else
			{
				echo '<td>Approaved</td>';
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
<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>