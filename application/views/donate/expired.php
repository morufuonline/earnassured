	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "Expired Helps"; ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo "Expired Helps"; ?></p>
		<div class="form-group">
		<div class="col-md-12">
                 <div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	   	<th> RECORD ID </th>
	   	<th>HELP PROVIDER</th>
	   	<th>HELP TAKER</th>
	    <th> DONATION AMOUNT</th>
	    <th>START DATE</th>
	    <th>END DATE</th>
	    <th>MATCH DATE</th>
	    <th>EXPIRY DATE</th>
	    <th>STATUS</th>
	    <th>CRED SCORE</th>
	    <th>PAYMENT STATUS</th> 
		<th>ACTION</th>		
	    </tr>
	</thead>
	<tbody>
	    <?php
	    foreach ($result as $row) {
	    	
	    		echo '<tr>';
	    		echo '<td>'.$row->ph_id.'</td>';
	    		foreach($user as $row2)
	    		{
	    			if($row2->id == $row->user_id)
	    			{
	    				echo '<td>'.$row2->username.'</td>';
	    			}
	    		}
	    		foreach($user as $row3)
	    		{
	    		if($row3->id == $row->paired_with)
	    			{
	    				echo '<td>'.$row3->username.'</td>';
	    			}
	    		}
	    		if($row->paired_with=="0"){echo '<td>'.'</td>';}
	    		echo '<td>'.$row->amount_off.'</td>';
	    		echo '<td>'.$row->start_date.'</td>';
	    		echo '<td>'.$row->end_date.'</td>';
	    		echo '<td>'.$row->match_date.'</td>';
	    		echo '<td>'.$row->expire_date.'</td>';
	    		echo '<td>'.$row->status.'</td>';
	    		echo '<td>'.$row->cred_score.'</td>';
	    		echo '<td>'.$row->payment_confirm.'</td>';
				echo '<td><button class="btn btn-default" data-toggle="modal" data-target="#member'.$row->user_id.'">De-Activate Provide Help Account</button></td>';
	    		echo '</tr>';
	    	}
	    ?>
	</tbody>
	    </table>
	   </div>
	    </div>
		<!-- Modal -->
	<?php
	foreach ($result as $row) {
		?>
<div id="member<?php echo $row->user_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">De-Activate Account</h4>
      </div>
      <div class="modal-body">
        <p>Are You Sure You Want To De-Activate This User</p>
       <?php echo form_open(site_url("admin/member/member"), array("class" => "form-horizontal")) ?>
       <input type="hidden" name="id" value="<?php echo $row->user_id; ?>">
         <input type="submit" class="btn btn-success" value="CONFIRM">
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
<!-- Modal End Here -->
	   
	</div>
	
</div>
</div>
</div>