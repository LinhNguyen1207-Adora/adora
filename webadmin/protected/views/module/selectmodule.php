<div class="row">
    <div class="col-md-12">
        <div class="box border pink">
                    <div class="box-title">
                        <h4><i class="fa fa-bars"></i> <?php echo $this->pageTitle; ?></h4>
                    </div>
                    <div class="box-body">
                        <div class="row">
                              <div class="dataTables_header clearfix">
                              <div class="col-md-12">
                                  <p class="btn-toolbar">
                                      <a class="btn btn-danger" href="<?php echo $this->createUrl('admin'); ?>"><i class="fa fa-reply"></i> <?php echo At::lang('Back'); ?></a>
                                  </p>
                                </div>
                            </div>
                        </div>
                        <div class="divide-20"></div>
                       	<table class="table table-bordered table-striped with-check">
                        <thead>
                        	<tr>
                            	<th><?php echo At::lang('Module title'); ?></th>
                                <th><?php echo At::lang('Module description'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($modules as $module): ?>
                        <tr>
                        	<td>
                            <a href="<?php echo $module['link']; ?>"><?php echo $module['title']; ?></a>
                            </td>
                            <td><?php echo $module['desc']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                        </table>
                    </div>
                </div>
    </div>
</div>