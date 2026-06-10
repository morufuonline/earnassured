	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo lang("ctn_528") ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo lang("ctn_525") ?></p>
		<div class="form-group">
		<div class="col-md-12">
		<div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> SNO </th>
	    <th> REQUEST ID </th>
	    <th> EXPIRY DATE</th>
	    <th> PAID BY </th>
		<th>STATUS</th>
	    <th>PROOF</th>
	    </tr>
	</thead>
	<tbody>
		<?php
		$count = 1;
			foreach($result as $row)
			{
				echo '<tr>';
				echo '<td>'.$count.'</td>';
				echo '<td>'.$row->ph_id.'</td>';
				echo '<td>'.$row->expire_date.'</td>';
				foreach($user as $row2)
				{
					if($row2->id == $row->user_id)
					{
						echo '<td>'.$row2->username.'</td>';
					}
				}
				echo '<td>'.$row->payment_confirm.'</td>';
				echo '<td><button class=btn btn-success data-toggle=modal data-target=#show'.$row->ph_id.'>VIEW</button></td>';
				echo '</tr>';
			}	
		?>
	</tbody>
	    </table>
		</div>
	    </div>
	   
	</div>
	 <?php
	    foreach ($result as $row) {
	    	?>
	    <div id="show<?php echo $row->ph_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
       
      </div>
      <div class="modal-body">
       <img src="<?php echo base_url(); ?>uploads/<?php echo $row->proof; ?>" class="img-responsive">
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

</div>
</div>
</div>
<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>