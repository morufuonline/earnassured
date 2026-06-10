	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> SET PH PROFIT</div>
   </div>
</div>
<hr>
<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">SET PH PROFIT</p>
		<div class="form-group">
		<div class="col-md-12">
		<div class="tbl">
	    <table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> SNO </th>
	    <th> PERCENTAGE </th>
	    <th> PAYMENT TYPE</th>
	    <th> IMAGE(YES/NO)</th>
	    <th>EDIT</th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    $count = 1;
	    foreach ($result as $row) {
	    
	    	
	    	echo '<tr>';
	    	echo '<td>'.$count.'</td>';
	    	echo '<td>'.$row->per.'</td>';
	    	echo '<td>'.$row->payment_type.'</td>';
	    	echo '<td>'.$row->image.'</td>';
	    	echo '<td><button class="btn btn-danger" data-toggle="modal" data-target="#edit'.$row->ph_profit_id.'">EDIT</button></td>';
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
</div>
<!-- EDIT MODAL START HERE  -->
							<?php
	    foreach ($result as $row) {
	    	?>
	   
	    <div id="edit<?php echo $row->ph_profit_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">
<?php echo form_open(site_url("admin/setph/setph/profit"), array("class" => "form-horizontal")) ?>
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
        <label>PERCENTAGE</label>
	    	<input type="text" name="per" class="form-control" placeholder="Enter PERCENTAGE" value="<?php echo $row->per; ?>">
	    	<br>
	    
	    	<input type="hidden" name="id" value="<?php echo $row->ph_profit_id; ?>">
	    	<input type="hidden" name="edit">
	    	<br>
	    	
	    	<input type="submit" class="btn btn-primary" value="Update PH Profit">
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
