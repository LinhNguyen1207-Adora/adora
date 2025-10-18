<?php 
$this->breadcrumbs=array(
	At::lang('Roles','permission')=>array('roles'),
	At::lang('Tasks','permission')=>array('tasks'),
	At::lang('Operations','permission')=>array('operations'),
);
 ?>
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border lite">
            <div class="box-title">
                <h4><i class="fa fa-heart"></i> Manager Roles</h4>
            </div>
            <div class="box-body">
            	<div class="row">
                    <div class="dataTables_header clearfix">
                    <div class="col-md-12">
                        <p class="btn-toolbar ">
                        <a class="btn btn-primary" href="<?php echo $this->createUrl('assignment/index'); ?>"><i class="fa fa-bell"></i> <?php echo At::lang('Assignment'); ?></a>
                        	<a class="btn btn-pink" href="<?php echo $this->createUrl('generate'); ?>"><i class="fa fa-key"></i> <?php echo At::lang('Generate'); ?></a>
                            <a class="btn btn-grey" href="<?php echo $this->createUrl('roles'); ?>"><i class="fa fa-heart"></i> <?php echo At::lang('Roles'); ?></a>
                            <a class="btn btn-success" href="<?php echo $this->createUrl('tasks'); ?>"><i class="fa fa-tasks"></i> <?php echo At::lang('Tasks'); ?></a>
                            <a class="btn btn-info" href="<?php echo $this->createUrl('operations'); ?>"><i class="fa fa-plus"></i> <?php echo At::lang('Operations'); ?></a>
                            <a class="btn btn-danger" href="<?php echo $this->createUrl('create',array('type'=>CAuthItem::TYPE_ROLE)); ?>"><?php echo At::lang('Create new Roles'); ?> <i class="fa fa-arrow-right"></i></a>
                        </p>
                      </div>
                  </div>
              </div>
              <div class="alert alert-success">
              <?php echo At::lang('A role is group of permissions to perform a variety of tasks and operations, for example the authenticated user. Roles exist at the top of the authorization hierarchy and can therefore inherit from other roles, tasks and/or operations.','permission'); ?>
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
    			'header'=>At::lang( 'Name'),
    			'type'=>'raw',
    			'htmlOptions'=>array('class'=>'name-column'),
    			'value'=>array($this,'getGridNameLink'),
    		),
    		array(
    			'name'=>'description',
    			'header'=>At::lang( 'Description'),
    			'type'=>'raw',
    			'htmlOptions'=>array('class'=>'description-column'),
    		),
    		array(
    			'name'=>'bizRule',
    			'header'=>At::lang( 'Business rule'),
    			'type'=>'raw',
    			'htmlOptions'=>array('class'=>'bizrule-column'),
    //			'visible'=>Rights::module()->enableBizRule===true,
    		),
    		array(
    			'name'=>'data',
    			'header'=>At::lang( 'Data'),
    			'type'=>'raw',
    			'htmlOptions'=>array('class'=>'data-column'),
    //		'visible'=>Rights::module()->enableBizRuleData===true,
    		),
    		array(
    			'header'=>'&nbsp;',
    			'type'=>'raw',
    			'htmlOptions'=>array('class'=>'actions-column'),
				'value'=>'34',
    			'value'=>array($this,'getDeleteRoleLink'),
    		),
	    )
	)); ?>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /EXPORT TABLES -->