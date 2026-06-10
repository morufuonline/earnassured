	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> Approaved Testimony</div>
   </div>
</div>

	

<p>Approaved Testimony</p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php /*echo lang("ctn_523")*/ ?></p>
		<div class="form-group">
		<div class="col-md-12">
		<div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	    <th> ID </th>
	    <th> USERNAME </th>
	    <th> MESSAGE</th>
		<th>DELETE</th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    foreach ($result as $row) 
	    {
	    	
	    	echo '<tr>';
	    	echo '<td>'.$row->test_id.'</td>';
	    	echo '<td>'.$row->username.'</td>';
	    	echo '<td>'.$row->message.'</td>'; 
			echo '<td><button class="btn btn-success pro-pay" data-toggle="modal" data-target=#decline'.$row->test_id.'>DELETE TESTIMONY</button></td>';
	    	echo '</tr>';
	    }
	    	
	    ?>
	</tbody>
	    </table>
		</div>
	    </div>
	   
	</div>
	
	<!-- Decline Payment Modal Start Here-->
<?php
 foreach ($result as $row) {
 	?>
<div id="decline<?php echo $row->test_id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
      	
      	<?php  echo form_open_multipart(site_url("admin/testimony/testimony/show"), array("class" => "form-horizontal")); ?>
      	<h4> By Confirming It Will Delete The Testimony </h4>
      	<input type="hidden" name="test_id" value="<?php echo $row->test_id; ?>">
      
      	<input type="submit" class="btn btn-danger" value="Delete">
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
<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>