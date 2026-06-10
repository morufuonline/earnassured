	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "Paired Lend Helps"; ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo "Paired Lend Helps"; ?></p>
		<div class="form-group">
		<div class="col-md-12">
                 <div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	   	<th> PROVIDE ID </th>
	   	<th>LEND HELPER NAME</th>
	   	<th>LEND HELP AMOUNT</th>
		<th>RECEIVE HELPER NAME</th>
	   
	    </tr>
	</thead>
	<tbody>
	    <?php
	    foreach ($result as $row) 
	    {
	    	$pair = "select * from pair where provide_id='".$row->provide_id."'and paired_with!='0'";
	    	$pair = $this->db->query($pair);
	    	$paircount = $pair->num_rows();
	    	if($paircount>0)
	    	{
	    		$pairresult = $pair->result();
	    		foreach($pairresult as $pairrow)
	    		{
		    		echo '<tr>';
		    		echo '<td>'.$row->provide_id.'</td>';
		    		foreach($user as $row2)
		    		{
		    			if($row2->id == $row->user_id)
		    			{
		    				echo '<td>'.$row2->username.'</td>';
		    			}
		    		}
		    		echo '<td>'.$pairrow->amount_off.'</td>';
					foreach($user as $row2)
		    		{
		    			if($row2->id == $pairrow->paired_with)
		    			{
		    				echo '<td>'.$row2->username.'</td>';
		    			}
		    		}
		    		echo '</tr>';
	    		}
	    	}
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