	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> SET ONE TIME REGISTRATION BONUS(Local)</div>
   </div>
</div>
<hr>
<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">SET ONE TIME REGISTRATION BONUS(Local)</p>
		<div class="form-group">
		<div class="col-md-12">
		<table class="table">
	    <?php echo form_open_multipart('admin/setph/setph/setphlocal');?>
	        <label>Starting Amount(‎₦)</label>
	    	<input type="text" name="startamount" class="form-control" placeholder="Enter Starting Amount">
	    	<input type="hidden" name="add" value="12">
	    	<br>
	    	<label>Ending Amount(‎₦)</label>
	    	<input type="text" name="endamount" class="form-control" placeholder="Enter Ending Amount">
	    	<br>
	    	<label>Bonus(‎₦)</label>
	    	<input type="text" name="per" class="form-control" placeholder="Enter Bonus">
	    	<br>
	    	<input type="submit" class="btn btn-primary" value="Add Registration Bonus">
	   <?php echo form_close();?>
	    </table>
		<div class="tbl">
	    <table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> SNO </th>
	    <th> STARTING AMOUNT(‎₦) </th>
	    <th> ENDING AMOUNT(‎₦)</th>
	    <th> BONUS(‎₦)</th>
	    <th>EDIT</th>
	    <th>DELETE</th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    $count = 1;
	    foreach ($result as $row) {
	    
	    	
	    	echo '<tr>';
	    	echo '<td>'.$count.'</td>';
	    	echo '<td>'.$row->from.'</td>';
	    	echo '<td>'.$row->to.'</td>';
	    	echo '<td>'.$row->per.'</td>';
	    	echo '<td><button class="btn btn-danger" data-toggle="modal" data-target="#edit'.$row->reg_bon_id.'">EDIT</button></td>';
	    	echo '<td><button class="btn btn-danger" data-toggle="modal" data-target="#delete'.$row->reg_bon_id.'">DELETE</button></td>';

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
<!-- EDIT MODAL START HERE  -->
							<?php
	    foreach ($result as $row) {
	    	?>
	   
	    <div id="edit<?php echo $row->reg_bon_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">
<?php echo form_open(site_url("admin/setph/setph/setphlocal"), array("class" => "form-horizontal")) ?>
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
        <label>Starting Amount</label>
	    	<input type="text" name="startamount" class="form-control" placeholder="Enter Starting Amount" value="<?php echo $row->from; ?>">
	    	<br>
	    	<label>Ending Amount</label>
	    	<input type="text" name="endamount" class="form-control" placeholder="Enter Ending Amount" value="<?php echo $row->to; ?>">
	    	<input type="hidden" name="id" value="<?php echo $row->reg_bon_id; ?>">
	    	<input type="hidden" name="edit">
	    	<br>
	    	<label>Bonus(%)</label>
	    	<input type="text" name="per" class="form-control" placeholder="Enter Bonus" value="<?php echo $row->per; ?>">
	    	<br>
	    	<input type="submit" class="btn btn-primary" value="Update Registration Bonus">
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

							<!-- EDIT MODAL END HERE  -->
							<!-- DELETE MODAL START HERE  -->
							<?php
	    foreach ($result as $row) {
	    	?>
	   
	    <div id="delete<?php echo $row->reg_bon_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">
<?php echo form_open(site_url("admin/setph/setph/setphlocal"), array("class" => "form-horizontal")) ?>
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
       <p>ARE YOUR SURE TO DELETE THIS BONUS</p>
	    	<input type="hidden" name="deleteid" value="<?php echo $row->reg_bon_id; ?>">
	    	<input type="hidden" name="delete">
	    	<br>
	    	
	    	<br>
	    	<input type="submit" class="btn btn-danger" value="Delete Registration Bonus">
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

							<!-- DELETE MODAL END HERE  -->
<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>
