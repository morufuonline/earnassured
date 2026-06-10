<div class="white-area-content">

<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-user"></span> <?php echo lang("ctn_189") ?></div>
    <div class="db-header-extra"> 
</div>
</div>

<ol class="breadcrumb">
  <li><a href="<?php echo site_url() ?>"><?php echo lang("ctn_2") ?></a></li>
  <li class="active"><?php echo lang("ctn_189") ?></li>
</ol>
<div class="tbl">
<table class="table" id="admin_member">
<thead >
	<tr>
		<th>Userid</th>
		<th>Profile Pic</th>
		<th>Username</th>
		<th>Date Of Joining</th>
		<th>Email</th>
		<th>Bitcoin Address</th>
		<th>Phone No.</th>
		<th>Status</th>
		<th>Edit Profile</th>
		<th>Actions</th>
		<th>Delete</th>
	</tr>
	</thead>
	<tbody>
	<?php
	foreach ($result as $row) {
		?>
		<tr>
		<td><?php echo $row->id; ?></td>
		<td>
		<?php if($row->profile_pic == ""){
			?>
			<img src="<?php echo base_url(); ?>uploads/noimage.jpeg" class="img-responsive">
		<?php
		}
		else{?>
		<img src="<?php echo site_url();?>/uploads/<?php echo $row->profile_pic; ?>" style="width:50px;height:50px"><?php } ?> </td>
		<td><?php echo $row->username; ?></td>
		<td><?php echo $row->date; ?></td>
		<td><?php echo $row->email; ?></td>
		<td><?php echo $row->bitcoin; ?></td>
		<td><?php echo $row->phone; ?></td>
		<td><?php
			if($row->status=='1')
			{
				echo '<span class="right label label-success">Active</span>';
			}
			?>
		</td>
		<td><button class="btn btn-default" data-toggle="modal" data-target="#edit<?php echo $row->id; ?>">Edit Profile</button></td>
		<td><button class="btn btn-default" data-toggle="modal" data-target="#member<?php echo $row->id; ?>">De-Activate</button></td>
		<td><button class="btn btn-default" data-toggle="modal" data-target="#delete<?php echo $row->id; ?>">DELETE ACCOUNT</button></td>
	</tr>
   <?php
	}
	?>

</tbody>
</table>
</div>

<!-- Modal -->
	<?php
	foreach ($result as $row) {
		?>
<div id="member<?php echo $row->id; ?>" class="modal fade" role="dialog">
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
       <input type="hidden" name="id" value="<?php echo $row->id; ?>">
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
<!-- Modal Edit Profile-->
	<?php
	foreach ($result as $row) {
		?>
<div id="edit<?php echo $row->id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><?php echo $row->username; ?></h4>
      </div>
      <div class="modal-body">
       <?php echo form_open(site_url("admin/member/member"), array("class" => "form-horizontal")) ?>
    <label>User Email</label>
    	<input type="email" class="form-control" name="email" required value="<?php echo $row->email; ?>">
    	<label>User Password</label>
    	<input type="text" class="form-control" name="password" required value="<?php echo $row->password; ?>">
     <label>Phone</label>
	<input type="text" class="form-control" name="phone" required value="<?php echo $row->phone; ?>">
	<br>	
	<input type="hidden" name="userid" value="<?php echo $row->id; ?>">
	<br>
	<label>My BitCoin Address</label>    	
	    	<input type="text" class="form-control" name="bitcoin"  value="<?php echo $row->bitcoin; ?>">
	<br>
	<label>My Perfect Money Account</label>
		<input type="text" class="form-control" name="bankname"  value="<?php echo $row->bankname; ?>">
	<br>
	<label>My Perfect Money Name</label>
		<input type="text" class="form-control" name="accountname" value="<?php echo $row->accountname; ?>">
		<br>
	<!--<label>Perfect Money Email</label>
		<input type="text" class="form-control" name="accountno" value="<?php echo $row->accountno; ?>">
		<br>
		<label>Perfect Money Phone</label>
		<input type="text" class="form-control" name="ifsccode" value="<?php echo $row->ifsccode; ?>">
		<br>-->
		<label>My Bank Name</label>
                    <input type="text" class="form-control" name="bankname2" value="<?php echo $row->bankname2; ?>" required>
        <br>
        <label>Your Account Name</label>
                    <input type="text" class="form-control" name="accountname2" value="<?php echo $row->accountname2; ?>" required>
        <br>
         <label>Your Account No</label>
                    <input type="text" class="form-control" name="accountno2" value="<?php echo $row->accountno2; ?>" required>
		  <input type="submit" class="btn btn-success" value="UPDATE">
       <?php echo form_close(); ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal End Here -->
<?php
}
?>


<!-- Modal Edit Profile-->
	<?php
	foreach ($result as $row) {
		?>
<div id="delete<?php echo $row->id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><?php echo $row->username; ?></h4>
      </div>
      <div class="modal-body">
       <?php echo form_open(site_url("admin/member/member/deletemember"), array("class" => "form-horizontal")) ?>
    	<p>Are You Sure To Delete This User</p>
    	<input type="hidden" name="id" value="<?php echo $row->id; ?>">
		  <input type="submit" class="btn btn-danger" value="DELETE">
       <?php echo form_close(); ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal End Here -->
<?php
}
?>


</div>
  <script src="<?php echo base_url();?>assets/js/jquery-2.1.4.min.js"></script>
<script type="text/javascript" charset="utf8" src="//cdn.datatables.net/1.10.15/js/jquery.dataTables.js"></script>
<script>
$(document).ready(function(){
    $('#admin_member').DataTable();
});
</script>