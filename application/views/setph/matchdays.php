	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> SET MATCH DAYS</div>
   </div>
</div>
<hr>
<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">SET MATCH DAYS(20% Lend Help Matching)</p>
		<div class="form-group">
		<div class="col-md-12">
		
	    <table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> SNO </th>
	    <th>Match Days</th>
	    <th>EDIT</th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    $count = 1;
	    foreach ($result as $row) {
	    
	    	
	    	echo '<tr>';
	    	echo '<td>'.$count.'</td>';
	    	echo '<td>'.$row->days.'</td>';
	    	echo '<td><button class="btn btn-danger" data-toggle="modal" data-target="#edit'.$row->match_id.'">EDIT</button></td>';
	    	$count++;

	   		echo '</tr>';
	   		
	    }
	    ?>
	</tbody>
	    </table>
	    </div>
	   
	</div>
	
</div>
</div>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">SET MATCH DAYS(80% Lend Help Matching)</p>
		<div class="form-group">
		<div class="col-md-12">
		
	    <table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> SNO </th>
	    <th>Match Days</th>
	    <th>EDIT</th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    $count = 1;
	    foreach ($result2 as $row2) {
	    
	    	
	    	echo '<tr>';
	    	echo '<td>'.$count.'</td>';
	    	echo '<td>'.$row2->days.'</td>';
	    	echo '<td><button class="btn btn-danger" data-toggle="modal" data-target="#edit'.$row2->match_id.'">EDIT</button></td>';
	    	$count++;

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
<!-- EDIT MODAL START HERE  -->
							<?php
	    foreach ($result as $row) {
	    	?>
	   
	    <div id="edit<?php echo $row->match_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">
<?php echo form_open(site_url("admin/setph/setph/matchdays"), array("class" => "form-horizontal")) ?>
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
        <label>MATCH DAYS</label>
	    	<input type="text" name="days" class="form-control" placeholder="Enter Days" value="<?php echo $row->days; ?>">
	    	<br>
	    
	    	<input type="hidden" name="match_id" value="<?php echo $row->match_id; ?>">
	    	<input type="hidden" name="edit">
	    	<br>
	    	
	    	<input type="submit" class="btn btn-primary" value="Update Match Days">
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

							<!-- EDIT MODAL START HERE  -->
							<?php
	    foreach ($result2 as $row2) {
	    	?>
	   
	    <div id="edit<?php echo $row2->match_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">
<?php echo form_open(site_url("admin/setph/setph/matchdays"), array("class" => "form-horizontal")) ?>
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
        <label>MATCH DAYS</label>
	    	<input type="text" name="days" class="form-control" placeholder="Enter Days" value="<?php echo $row2->days; ?>">
	    	<br>
	    
	    	<input type="hidden" name="match_id" value="<?php echo $row2->match_id; ?>">
	    	<input type="hidden" name="edit">
	    	<br>
	    	
	    	<input type="submit" class="btn btn-primary" value="Update Match Days">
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
					
<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>
