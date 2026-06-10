	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> SET RELEASE DAYS</div>
   </div>
</div>
<hr>
<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">SET RELEASE DAYS</p>
		<div class="form-group">
		<div class="col-md-12">
		
	    <table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> SNO </th>
	    <th>Relase Days</th>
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
	    	echo '<td><button class="btn btn-danger" data-toggle="modal" data-target="#edit'.$row->release_id.'">EDIT</button></td>';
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
	   
	    <div id="edit<?php echo $row->release_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">
<?php echo form_open(site_url("admin/setph/setph/releasedays"), array("class" => "form-horizontal")) ?>
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
        <label>RELEASE DAYS</label>
	    	<input type="text" name="days" class="form-control" placeholder="Enter Days" value="<?php echo $row->days; ?>">
	    	<br>
	    
	    	<input type="hidden" name="id" value="<?php echo $row->release_id; ?>">
	    	<input type="hidden" name="edit">
	    	<br>
	    	
	    	<input type="submit" class="btn btn-primary" value="Update Release Days">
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
