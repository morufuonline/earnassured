	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "Show News"; ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo "Show News"; ?></p>
		<div class="form-group">
		<div class="col-md-12">
		<?php
		if(!empty($success))
		{
			?>
			 <div class="alert alert-success">
  <?php
  echo '<p>'.$success.'</p>';
  ?>
</div>
<?php
                }
		?>
                 <div class="tbl">
		<table class="table" id="viewreferal">
			<thead>
	    <tr>
	   	<th> SNO </th>
	   	<th>SUBJECT</th>
	   	<th>MESSAGE</th>
	    <th> EDIT</th>
	    <th>DELETE</th>
	    </tr>
	</thead>
	<tbody>
	    <?php
	    $count = 1;
	    foreach ($result as $row) {
	    	
	    		echo '<tr>';
	    		echo '<td>'.$count.'</td>';
	    		echo '<td>'.$row->subject.'</td>';
	    		echo '<td>'.$row->message.'</td>';
				echo '<td><button class="btn btn-default" data-toggle="modal" data-target="#edit'.$row->id.'">EDIT </button></td>';
				echo '<td><button class="btn btn-default" data-toggle="modal" data-target="#delete'.$row->id.'">DELETE</button></td>';
	    		echo '</tr>';
	    		$count++;
	    	}
	    ?>
	</tbody>
	    </table>
	   </div>
	    </div>
		<!-- Edit Modal -->
	<?php
	foreach ($result as $row) {
		?>
<div id="edit<?php echo $row->id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">EDIT NEWS</h4>
      </div>
      <div class="modal-body">
       <?php echo form_open(site_url("admin/news/shownews"), array("class" => "form-horizontal")) ?>
       <label>Subject</label>
                <input type="text" name="subject" class="form-control" value="<?php echo $row->subject; ?>" >
                <br>
                <label>News</label>
                <textarea name="message" class="form-control" style="height:300px;"><?php echo $row->message; ?></textarea>
                <input type="hidden" name="id" value="<?php echo $row->id; ?>">
                <br>
                <input type="submit" value="UPDATE" class="btn btn-primary">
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
<!-- Delete Modal End Here -->
	
	<?php
	foreach ($result as $row) {
		?>
<div id="delete<?php echo $row->id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">DELTE NEWS</h4>
      </div>
      <div class="modal-body">
       <?php echo form_open(site_url("admin/news/deletenews"), array("class" => "form-horizontal")) ?>
       <h4>Are You Sure To Delete This News
                <input type="hidden" name="id" value="<?php echo $row->id; ?>">
                <br>
                <input type="submit" value="DELETE" class="btn btn-danger">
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