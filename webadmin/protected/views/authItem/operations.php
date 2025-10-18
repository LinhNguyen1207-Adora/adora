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
                <h4><i class="fa fa-plus"></i> Manager Operations</h4>
            </div>
            <div class="box-body">
            	<div class="row">
                    <div class="dataTables_header clearfix">
                    <div class="col-md-12">
                        <p class="btn-toolbar ">
                        	<a class="btn btn-primary" href="<?php echo $this->createUrl('assignment/index'); ?>"><i class="fa fa-bell"></i> <?php echo At::lang('Assignment'); ?></a>
                        	<a class="btn btn-pink" href="<?php echo $this->createUrl('generate'); ?>"><i class="fa fa-key"></i> <?php echo At::lang('Generate'); ?></a>
                            <a class="btn btn-warning" href="<?php echo $this->createUrl('roles'); ?>"><i class="fa fa-heart"></i> <?php echo At::lang('Roles'); ?></a>
                            <a class="btn btn-success" href="<?php echo $this->createUrl('tasks'); ?>"><i class="fa fa-tasks"></i> <?php echo At::lang('Tasks'); ?></a>
                            <a class="btn btn-grey" href="<?php echo $this->createUrl('operations'); ?>"><i class="fa fa-plus"></i> <?php echo At::lang('Operations'); ?></a>
                            <a class="btn btn-danger" href="<?php echo $this->createUrl('create',array('type'=>CAuthItem::TYPE_OPERATION)); ?>"><?php echo At::lang('Create new Operation'); ?> <i class="fa fa-arrow-right"></i></a>
                        </p>
                      </div>
                  </div>
              </div>
              <div class="alert alert-success">
              <?php echo At::lang('An operation is a permission to perform a single operation, for example accessing a certain controller action. Operations exist below tasks in the authorization hierarchy and can therefore only inherit from other operations.','permission'); ?>
              </div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
		'id'=>'operations-grid-view',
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
    			'value'=>array($this,'getDeleteOperationLink'),
    		),
	    )
	)); ?>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /EXPORT TABLES -->