	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "Send News Letter"; ?></div>
   </div>
</div>
<hr>
<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo "Send News Letter"; ?></p>
		<div class="form-group">
		<div class="col-md-12">
                <?php
                $message = $this->session->flashdata("globalmsg");
                if(!empty($message))
                {

                    ?>
                    <div class="alert alert-danger">
  <?php
  echo '<p>'.$message.'</p>';
  ?>
</div>
<?php
                }

                $message = $this->session->flashdata("globalmsg2");
                if(!empty($message))
                {

                    ?>
                    <div class="alert alert-success">
  <?php
  echo '<p>'.$message.'</p>';
  ?>
</div>
<?php
                }
              
               

                echo form_open('admin/newsletter');
               
                ?>
                <label>Being Sent To:</label>
                <select class="form-control" name="sentto">
                  <option value="">SELECT OPTION</option>
                  <option value="all">ALL USERS</option>
                  <option value="one">ONE USER(type a username below)</option>
                </select>
                <label>Email</label>
                <input type="text" name="email" class="form-control">
                <label>Subject</label>
                <input type="text" name="subject" class="form-control" >
                <br>
                <label>Text Message</label>
                <textarea name="message" class="form-control" style="height:300px" placeholder="Enter Your Message Or Paste HTML Code Here"></textarea>
                <br>
                <input type="submit" value="SEND NEWSLETTER" class="btn btn-primary">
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