	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> SET REFERRAL COMISSION</div>
   </div>
</div>
<hr>
<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">SET REFERRAL COMISSION</p>
		<div class="form-group">
		<div class="col-md-12">
		
		<table class="table">
	    <?php echo form_open_multipart('admin/setph/setph/setreferral');?>
	        <label>Users Range From</label>
	    	<input type="text" name="rangefrom" class="form-control" placeholder="Enter Users Ranges From">
	    	<input type="hidden" name="add" value="12">
	    	<br>
	    	<label>Users Range To</label>
	    	<input type="text" name="rangeto" class="form-control" placeholder="Enter Users Ranges To">
	    	<br>
	    	<label>Referral Percentage(%$)</label>
	    	<input type="text" name="per" class="form-control" placeholder="Enter Referral Percentage">
	    	<br>
	    	<input type="submit" class="btn btn-primary" value="Add Referral Bonus">
	   <?php echo form_close();?>
	    </table>
		<div class="tbl">
	    <table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> SNO </th>
	    <th> USER RANGE FROM </th>
	    <th> USER RANGE TO</th>
	    <th> REFERRAL PERCENTAGE(%)</th>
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
	    	echo '<td>'.$row->rangefrom.'</td>';
	    	echo '<td>'.$row->rangeto.'</td>';
	    	echo '<td>'.$row->per.'</td>';
	    	echo '<td><button class="btn btn-danger" data-toggle="modal" data-target="#edit'.$row->referralbonus_id.'">EDIT</button></td>';
	    	echo '<td><button class="btn btn-danger" data-toggle="modal" data-target="#delete'.$row->referralbonus_id.'">DELETE</button></td>';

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
	   
	    <div id="edit<?php echo $row->referralbonus_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">
<?php echo form_open(site_url("admin/setph/setph/setreferral"), array("class" => "form-horizontal")) ?>
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
        <label>Users Range From</label>
	    	<input type="text" name="rangefrom" class="form-control" placeholder="Enter Users Ranges From" value="<?php echo $row->rangefrom; ?>">
	    	<input type="hidden" name="add" value="12">
	    	<br>
	    	<label>Users Range To</label>
	    	<input type="text" name="rangeto" class="form-control" placeholder="Enter Users Ranges To" value="<?php echo $row->rangeto; ?>">
	    	<br>
	    	<input type="hidden" name="referralbonus_id" value="<?php echo $row->referralbonus_id; ?>">
	    	<label>Referral Percentage(%$)</label>
	    	<input type="text" name="per" class="form-control" placeholder="Enter Referral Percentage" value="<?php echo $row->per; ?>">
	    	<br>
	    	<input type="submit" class="btn btn-primary" value="Update Referral Bonus">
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
	   
	    <div id="delete<?php echo $row->referralbonus_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">
<?php echo form_open(site_url("admin/setph/setph/deletereferral"), array("class" => "form-horizontal")) ?>
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
       <p>ARE YOUR SURE TO DELETE THIS REFERRAL BONUS SETTING</p>
	    	<input type="hidden" name="referralbonus_id" value="<?php echo $row->referralbonus_id; ?>">
	    	<input type="hidden" name="delete">
	    	<br>
	    	
	    	<br>
	    	<input type="submit" class="btn btn-danger" value="Delete Referral Bonus">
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
