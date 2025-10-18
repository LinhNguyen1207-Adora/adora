<?php
/* @var $this AssignmentController */

$this->breadcrumbs=array(
	'Assignment',
);
?>
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border lite">
            <div class="box-title">
                <h4><i class="fa fa-bell"></i> Assignment</h4>
            </div>
            <div class="box-body">
            	<div class="row">
                    <div class="dataTables_header clearfix">
                    <div class="col-md-12">
                        <p class="btn-toolbar ">
                        	<a class="btn btn-primary" href="<?php echo $this->createUrl('assignment/index'); ?>"><i class="fa fa-bell"></i> <?php echo At::lang('Assignment'); ?></a>
                        	<a class="btn btn-pink" href="<?php echo $this->createUrl('authItem/generate'); ?>"><i class="fa fa-key"></i> <?php echo At::lang('Generate'); ?></a>
                            <a class="btn btn-warning" href="<?php echo $this->createUrl('authItem/roles'); ?>"><i class="fa fa-heart"></i> <?php echo At::lang('Roles'); ?></a>
                            <a class="btn btn-success" href="<?php echo $this->createUrl('authItem/tasks'); ?>"><i class="fa fa-tasks"></i> <?php echo At::lang('Tasks'); ?></a>
                            <a class="btn btn-info" href="<?php echo $this->createUrl('authItem/operations'); ?>"><i class="fa fa-plus"></i> <?php echo At::lang('Operations'); ?></a>
                           
                        </p>
                      </div>
                  </div>
              </div>
              <div class="alert alert-success">
              <?php echo At::lang('Here you can view which permissions has been assigned to each user.','permission'); ?>
              </div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
		'id'=>'roles-grid-view',
	    'dataProvider'=>$dataProvider,
	    'template'=>'{items}',
	    'emptyText'=>At::lang('No roles found.'),
	    'itemsCssClass'=>'table table-bordered table-striped with-check',
		'pagerCssClass'=>'row-fluid  control-group mt15',
	    'htmlOptions'=>array('class'=>'grid-view operation-table'),
	    'columns'=>array(
    		array(
    			'name'=>'name',
    			'header'=>At::lang('Name','permission'),
    			'type'=>'raw',
    			'htmlOptions'=>array('class'=>'name-column'),
    			'value'=>array($this,'getAssignmentNameLink'), //'$data->getAssignmentNameLink()',
    		),
    		array(
    			'name'=>'assignments',
    			'header'=>At::lang('Roles','permission'),
    			'type'=>'raw',
    			'htmlOptions'=>array('class'=>'role-column'),
    			'value'=>'Permission::getAssignmentsText(CAuthItem::TYPE_ROLE,$data->id)',
    		),
			array(
    			'name'=>'assignments',
    			'header'=>At::lang('Tasks','permission'),
    			'type'=>'raw',
    			'htmlOptions'=>array('class'=>'task-column'),
				'value'=>'Permission::getAssignmentsText(CAuthItem::TYPE_TASK,$data->id)',
    	//		'value'=>'$data->getAssignmentsText(CAuthItem::TYPE_TASK)',
    		),
			array(
    			'name'=>'assignments',
    			'header'=>At::lang('Operations','permission'),
    			'type'=>'raw',
    			'htmlOptions'=>array('class'=>'operation-column'),
				'value'=>'Permission::getAssignmentsText(CAuthItem::TYPE_OPERATION,$data->id)',
    		//	'value'=>'$data->getAssignmentsText(CAuthItem::TYPE_OPERATION)',
    		),
	    )
	)); ?>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>