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
			 <!--<div class="alert alert-success">
  <?php
  //echo '<p>'.$success.'</p>';
  ?>
</div>-->
<?php
                }
		?>
                
		<div class="show-result">
		
	  
	    <?php
	    $count = 1;
	    foreach ($result as $row) {
			    
			    echo '<div class="con-result">';
				echo '<div class="sub">'.$row->subject.'</div>';
	    		echo '<div class="mess">'.$row->message.'</div>';
				echo '</div>';
	    		$count++;
	    	}
	    ?>
	   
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
<style>
.con-result {
    width: 100%;
    float: left;
    /* background: #f7f7f7; */
    margin-bottom: 15px;
}

.con-result .sub {
    width: 100%;
    float: left;
    padding: 10px;
    background: #f7f7f7;
    margin: 0;
    font-weight: bold;
    font-size: 17px;
    /* border-bottom: 1px dotted #ddd; */
}

.con-result .mess {
    float: left;
    width: 100%;
    padding: 15px 10px;
    border: 1px solid #f2f2f2;
    margin: 0;
}

p.panel-subheading {
    background: #555;
    padding: 10px 25px;
    margin-bottom: 25px;
    color: #fff;
    text-transform: uppercase;
    font-weight: 600;
}
</style>