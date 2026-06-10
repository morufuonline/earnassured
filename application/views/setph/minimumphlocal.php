	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> SET MIN PH AMOUNT(Local)</div>
   </div>
</div>
<hr>
<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">SET MIN PH AMOUNT(Local)</p>
		<div class="form-group">
		<div class="col-md-12">
		
	    <table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> SNO </th>
	    <th>MIN PH AMOUNT(‎₦)</th>
	    <th>EDIT</th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    $count = 1;
	    foreach ($result as $row) {
	    
	    	
	    	echo '<tr>';
	    	echo '<td>'.$count.'</td>';
	    	echo '<td>'.$row->ph_amount.'</td>';
	    	echo '<td><button class="btn btn-danger" data-toggle="modal" data-target="#edit'.$row->minimum_ph_id.'">EDIT</button></td>';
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
	   
	    <div id="edit<?php echo $row->minimum_ph_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">
<?php echo form_open(site_url("admin/setph/setph/minimumphlocal"), array("class" => "form-horizontal")) ?>
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
        <label>MINIMUM PH AMOUNT</label>
	    	<input type="text" name="amount" class="form-control" placeholder="Enter Minimum PH Amount" value="<?php echo $row->ph_amount; ?>">
	    	<br>
	    	<input type="hidden" name="id" value="<?php echo $row->minimum_ph_id; ?>">
	    	<input type="hidden" name="edit">
	    	<br>
	    	
	    	<input type="submit" class="btn btn-primary" value="Update Minimum PH Amount">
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
