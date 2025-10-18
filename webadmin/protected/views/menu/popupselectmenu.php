<style>td.actionmenu a{cursor:pointer;}</style>
<div class="row">
    <div class="col-md-12">
        <div class="box border red">
                    <div class="box-title">
                        <h4><i class="fa fa-bars"></i> <?php echo $this->pageTitle; ?></h4>
                    </div>
                    <div class="box-body red">
                        <div class="divide-20"></div>
                       	<table class="table table-bordered table-striped with-check">
                        <thead>
                        	<tr>
                            	<th><?php echo At::lang('Menu Item'); ?></th>
                                <th><?php echo At::lang('Menu item description'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($menus as $menu): ?>
                        <tr>
                        	<td class="actionmenu">
                            <?php echo $menu['link']; ?>
                            </td>
                            <td><?php echo $menu['desc']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                        </table>
                    </div>
                </div>
    </div>
</div>