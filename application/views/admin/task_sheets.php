<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-user"></span> <?php echo lang("ctn_1") ?></div>
    <div class="db-header-extra"><input id="add_sheet" type="button" class="btn btn-primary btn-sm" value="<?php echo lang("ctn_350") ?>" data-toggle="modal" data-target="#memberModal" />
</div>
</div>

<ol class="breadcrumb">
  <li><a href="<?php echo site_url() ?>"><?php echo lang("ctn_2") ?></a></li>
  <li><a href="<?php echo site_url("admin") ?>"><?php echo lang("ctn_1") ?></a></li>
  <li class="active"><?php echo lang("ctn_342") ?></li>
</ol>

<p><?php echo lang("ctn_344") ?></p>

<hr>
<?php echo form_open(site_url("admin/search_member/"), array("class" => "form-inline")) ?>
  <div class="form-group">
    <label class="sr-only" for="exampleInputEmail3"><?php echo lang("ctn_342") ?></label>
    <input type="text" class="form-control" id="exampleInputEmail3" placeholder="<?php echo lang("ctn_342") ?>" name="search">
  </div>
  <div class="form-group">
    <label class="sr-only" for="exampleInputPassword3"><?php echo lang("ctn_342") ?></label>
    <select name="option" class="form-control">
    <option value="0"><?php echo lang("ctn_345") ?></option>
    <!-- <option value="1"><?php echo lang("ctn_78") ?></option>
    <option value="2"><?php echo lang("ctn_79") ?></option>
    <option value="3"><?php echo lang("ctn_80") ?></option> -->
    </select>
  </div>
  <input type="submit" class="btn btn-primary" value="<?php echo lang("ctn_342") ?>" />
<?php echo form_close() ?>

<hr>


    <div class="align-center">
      <?php echo $this->pagination->create_links(); ?>
    </div>

<table class="table table-bordered">
<tr class="table-header">
    <td>
        <?php echo lang("ctn_346") ?>
        <?php if($col === 1) : ?>
            <?php if($sort == 1) : ?>
                <a href="<?php echo site_url("admin/task_sheets/1/0/" . $page) ?>"><span class="glyphicon glyphicon-chevron-up icon-nolink"></span></a>
            <?php else : ?>
                <a href="<?php echo site_url("admin/task_sheets/1/1/" . $page) ?>"><span class="glyphicon glyphicon-chevron-down icon-nolink"></span></a>
            <?php endif; ?>
        <?php else : ?>
            <a href="<?php echo site_url("admin/task_sheets/1/0/" . $page) ?>"><span class="glyphicon glyphicon-chevron-down icon-nolink faded"></span></a>
        <?php endif; ?>
    </td>
    <td>
        <?php echo lang("ctn_347") ?>
        <?php if($col === 2) : ?>
            <?php if($sort == 1) : ?>
                <a href="<?php echo site_url("admin/task_sheets/2/0/" . $page) ?>"><span class="glyphicon glyphicon-chevron-up icon-nolink"></span></a>
            <?php else : ?>
                <a href="<?php echo site_url("admin/task_sheets/2/1/" . $page) ?>"><span class="glyphicon glyphicon-chevron-down icon-nolink"></span></a>
            <?php endif; ?>
        <?php else : ?>
            <a href="<?php echo site_url("admin/task_sheets/2/0/" . $page) ?>"><span class="glyphicon glyphicon-chevron-down icon-nolink faded"></span></a>
        <?php endif; ?>
    </td>
    <td>
        <?php echo lang("ctn_348") ?>
        <?php if($col === 3) : ?>
            <?php if($sort == 1) : ?>
                <a href="<?php echo site_url("admin/task_sheets/3/0/" . $page) ?>"><span class="glyphicon glyphicon-chevron-up icon-nolink"></span></a>
            <?php else : ?>
                <a href="<?php echo site_url("admin/task_sheets/3/1/" . $page) ?>"><span class="glyphicon glyphicon-chevron-down icon-nolink"></span></a>
            <?php endif; ?>
        <?php else : ?>
            <a href="<?php echo site_url("admin/task_sheets/3/0/" . $page) ?>"><span class="glyphicon glyphicon-chevron-down icon-nolink faded"></span></a>
        <?php endif; ?>
    </td>
    <td>
        <?php echo lang("ctn_349") ?>
        <?php if($col === 4) : ?>
            <?php if($sort == 1) : ?>
                <a href="<?php echo site_url("admin/task_sheets/4/0/" . $page) ?>"><span class="glyphicon glyphicon-chevron-up icon-nolink"></span></a>
            <?php else : ?>
                <a href="<?php echo site_url("admin/task_sheets/4/1/" . $page) ?>"><span class="glyphicon glyphicon-chevron-down icon-nolink"></span></a>
            <?php endif; ?>
        <?php else : ?>
            <a href="<?php echo site_url("admin/task_sheets/4/0/" . $page) ?>"><span class="glyphicon glyphicon-chevron-down icon-nolink faded"></span></a>
        <?php endif; ?>
    </td>
    <td>Options</td>
</tr>
<?php foreach($task_sheets->result() as $r) : ?>
<tr>
    <td><?php echo $r->id ?></td>
    <td><?php echo $r->task_name; ?></td>
    <td><?php echo $r->created ?></td>
    <td><?php echo $r->modified; ?></td>
    <td>
        <!-- <a href="<?php echo site_url("admin/edit_member/" . $r->id) ?>" class="btn btn-warning btn-xs"><?php echo lang("ctn_55") ?></a> -->
        <a href="javascript:void(0)" data-sheetid = "<?php echo $r->id;?>" class="edit_sheet btn btn-warning btn-xs"><?php echo lang("ctn_55") ?></a>
        <a href="<?php echo site_url("admin/delete_tasksheet/" . $r->id . "/" . $this->security->get_csrf_hash()) ?>" onclick="return confirm('<?php echo lang("ctn_86") ?>')" class="btn btn-danger btn-xs"><?php echo lang("ctn_57") ?></a>
    </td>
</tr>
<?php endforeach; ?>

</table>

    <div class="align-center">
      <?php echo $this->pagination->create_links(); ?>
    </div>


<div class="modal fade" id="memberModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><?php echo lang("ctn_73") ?></h4>
      </div>
      <?php echo form_open(site_url("admin/add_tasksheet"), array("class" => "form-horizontal")) ?>
      <div class="modal-body">
        
            <div class="form-group">
                <label for="task_name" class="col-md-3 label-heading"><?php echo lang("ctn_351") ?></label>
                <div class="col-md-9">
                    <input type="text" class="form-control" id="task_name" name="task_name">
                </div>
            </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang("ctn_60") ?></button>
        <input type="hidden" name="sheet_id" id="sheet_id" value="" />
        <input type="submit" class="btn btn-primary" value="<?php echo lang("ctn_61") ?>" />
      </div>
      <?php echo form_close() ?>
    </div>
  </div>
</div>

</div>
<input type="button" class="btn btn-primary btn-sm" value="<?php echo lang("ctn_350") ?>" data-toggle="modal" data-target="#memberModal" />
<script type="text/javascript">
    jQuery('.edit_sheet').on('click', function(){
        //alert('ggjhghj');
        jQuery('form.form-horizontal').attr('action', '<?php echo site_url("admin/edit_tasksheet");?>')
        //alert($(this).data('sheetid'));

        var task_name = $(this).closest('tr').find('td:eq(1)').text();
        //alert(task_name);
        jQuery('#task_name').val($.trim(task_name));
        jQuery('#sheet_id').val($(this).data('sheetid'));
        jQuery('#memberModal').modal(); 
    })
    jQuery('#add_sheet').on('click', function(){
        jQuery('form.form-horizontal').attr('action', '<?php echo site_url("admin/add_tasksheet");?>')
        var task_name = $(this).closest('tr').find('td:eq(1)').text();
        jQuery('#task_name').val('');
        jQuery('#sheet_id').val('');
    })

</script>