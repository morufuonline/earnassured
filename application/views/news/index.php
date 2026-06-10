	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "Add News"; ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo "Add News"; ?></p>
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
              
               

                echo form_open('admin/news');
               
                ?>

                <label>Subject</label>
                <input type="text" name="subject" class="form-control" >
                <br>
                <label>News</label>
                <textarea name="message" class="form-control" style="height:300px"></textarea>
                <br>
                <input type="submit" value="SAVE" class="btn btn-primary">
             	<?php echo form_close(); ?>
             	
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