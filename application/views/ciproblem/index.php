	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> Cash-In/Cash-Out Problem</div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading">PH Problem</p>
		<div class="form-group">
		<div class="col-md-12">
		<div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <?php
	    $date = date("Y-m-d");
	   
	    	?>
	   	<th> RECORD ID </th>
	   	<th>HELP PROVIDER</th>
	   	<th>HELP TAKER</th>
	    <th> LEND HELP AMOUNT</th>
	    <th>MATCH DATE</th>
	    <th>EXPIRE DATE</th>
	    <th>PAYMENT STATUS</th>
	    <th>PAYMENT PROOF</th>
	    <th>Confirm Payment</th> 	
	    <th>Decline Payment & Suspend Lend Help User Account</th>
	   
	    
	    </tr>
	</thead>
	<tbody>
	    <?php
		
	    foreach ($result as $row) 
	    {
	    		
		echo '<tr>';
		echo '<td>'.$row->pair_id.'</td>';
			foreach($result2 as $row2)
			{
				if($row2->id == $row->user_id)
				{	
					echo '<td>'.$row2->username.'</td>';
				}
				if($row2->id == $row->paired_with)
				{
					echo '<td>'.$row2->username.'</td>';
				}
			}
		echo '<td>'.$row->amount_off.'</td>';
		echo '<td>'.$row->match_date.'</td>';
		echo '<td>'.$row->expire_date.'</td>';
		if($row->payment_confirm == '')
		{
			echo '<td>PAYMENT NOT CONFIRMED';
		}
		if($row->payment_confirm == 'Confirmed')
		{
			echo '<td>PAYMENT CONFIRMED';
		}
		echo '<td><button class="btn btn-success pro-pay" data-toggle="modal" data-target=#attachedproof'.$row->pair_id.'>View Attached Proof</button></td>';
		echo '<td><button class="btn btn-success pro-pay" data-toggle="modal" data-target=#confirm'.$row->pair_id.'>Confirm Payment</button></td>';
		echo '<td><button class="btn btn-success pro-pay" data-toggle="modal" data-target=#decline'.$row->pair_id.'>Make It As Fake Payment & Suspend Lend Help User Account</button></td>';
		echo '</tr>';
    	
	    }

	   ?> 	
	</tbody>
	    </table>

	    <!-- View Attached Proof Modal Start Here-->
<?php
 foreach ($result as $row) {
 	?>
<div id="attachedproof<?php echo $row->pair_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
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
</div>
<?php
}
?>
<!-- View Attached Proof Modal End Here -->

 <!-- Confirm Payment Modal Start Here-->
<?php
 foreach ($result as $row) {
 	?>
<div id="confirm<?php echo $row->pair_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
      	<?php  echo form_open_multipart(site_url("admin/ciproblem/confirm"), array("class" => "form-horizontal")); ?>
      	<h4> By Confirming It Will Confirm The Payment Of Lend Help User </h4>
      	<input type="hidden" name="pair_id" value="<?php echo $row->pair_id; ?>">
      	<input type="hidden" name="user_id" value="<?php echo $row->user_id; ?>">
      	<input type="hidden" name="paired_with" value="<?php echo $row->paired_with; ?>">
      	<input type="submit" class="btn btn-success" value="Confirm">
      	<?php echo form_close(); ?>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
</div>
  </div>
</div>
<?php
}
?>

<!-- Confirm Payment Modal End Here -->

 <!-- Decline Payment Modal Start Here-->
<?php
 foreach ($result as $row) {
 	?>
<div id="decline<?php echo $row->pair_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
      	
      	<?php  echo form_open_multipart(site_url("admin/ciproblem/decline"), array("class" => "form-horizontal")); ?>
      	<h4> By Confirming It Will Decline The Payment Of Lend Help User And Suspend The Account Of Lend Help User </h4>
      	<input type="hidden" name="pair_id" value="<?php echo $row->pair_id; ?>">
      	<input type="hidden" name="user_id" value="<?php echo $row->user_id; ?>">
      	<input type="hidden" name="paired_with" value="<?php echo $row->paired_with; ?>">
      	<input type="submit" class="btn btn-danger" value="Decline">
      	<?php echo form_close(); ?>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
</div>
  </div>
</div>
<?php
}
?>
<!-- Decline Payment Modal End Here -->


		</div>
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