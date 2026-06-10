	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo lang("ctn_524") ?></div>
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
	    <th> RECORD ID </th>
	    <th> MATCH DATE </th>
	    <th>EXPIRE DATE</th>
	    <th> AMOUNT</th>
	    <th> PAID BY</th>
	    <th>PAYMENT TYPE</th>
		<th>PAYMENT PROOF</th>
	    <th> ACTION </th>
	    <th>STATUS</th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    $count = 1;
	    foreach ($result as $row) {
	    	if($row->user_id!='0')
	    	{
	    	echo '<tr>';
	    	echo '<td>'.$row->ph_id.'</td>';
	    	echo '<td>'.$row->match_date.'</td>';
	    	echo '<td>'.$row->expire_date.'</td>';
	    	echo '<td>'.$row->amount_off.'</td>';
	    	echo '<td>'.$row->username.'</td>';
			echo '<td>'.$row->type.'</td>';
	    	echo '<td><button class=btn btn-success data-toggle=modal data-target=#show'.$row->ph_id.'>VIEW</button></td>';
	    	if($row->payment_confirm=='awaiting')
	    	{
	    	echo form_open(site_url("request/request/payment"), array("class" => "form-horizontal"));
	    	echo '<input type="hidden" name="ph_id" value='.$row->ph_id.'>';
	    	echo '<input type="hidden" name="yes" value=yes>';
	    	echo '<td><input type="submit" class="btn btn-success cnrm" value="Confirm">';
	    	echo form_close();
	    	echo form_open(site_url("request/request/payment"), array("class" => "form-horizontal mn-frm"));
	    	echo '<input type="hidden" name="ph_id" value='.$row->ph_id.'>';
	    	echo '<input type="hidden" name="no" value=no>';
	    	echo '<input type="submit" class="btn btn-success" value="Decline">';
	    	echo form_close();
	    	echo '</td>';
	    	}
	    	else
	    	{
	    		echo '<td>'.$row->payment_confirm.'</td>';
	    	}
	    	$count++;
	    	echo '<td>'.$row->helpstatus.'</td>';
	    	echo '</tr>';
	    	}

	    }
	    ?>
	</tbody>
	    </table>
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
</div>
</div>
<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>