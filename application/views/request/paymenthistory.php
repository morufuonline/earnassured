	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> Payment History(Receive Help)</div>
   </div>
</div>

	

<p></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">Payment History</p>
		<div class="form-group">
		<div class="col-md-12">
		<div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> SNO </th>
	    <th> REQUEST ID </th>
	    <th> AMOUNT </th>
	    <th> EXPIRY DATE</th>
	    <th> PAID BY </th>
		<th>PAYMENT STATUS</th>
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
				echo '<td>'.$row->req_id.'</td>';
				echo '<td>'.$row->amount_off.'</td>';
				echo '<td>'.$row->expire_date.'</td>';
				foreach($user as $row2)
				{
					if($row2->id == $row->user_id)
					{
						echo '<td>'.$row2->username.'</td>';
					}
				}
				if($row->payment_confirm == '')
				{
					echo '<td> NOT PAID YET</td>';
				}
				else
				{
					echo '<td>'.$row->payment_confirm.'</td>';
				}
				if($row->proof != '')
				{
					echo '<td><button class=btn btn-success data-toggle=modal data-target=#show'.$row->pair_id.'>VIEW</button></td>';
				}
				else
				{
					echo '<td>PROOF NOT UPLOADED YET</td>';
				}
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
	    <div id="show<?php echo $row->pair_id; ?>" class="modal fade" role="dialog">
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