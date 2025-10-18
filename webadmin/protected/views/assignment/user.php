<?php 

$this->breadcrumbs=array(
	'Assignments'=>array('assignment/index'),
	'User',
);
?>
<div class="row">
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
<div class="separator"></div>
<div class="row">
    <div class="col-md-6">
        <!-- BOX -->
        <div class="box border orange">
            <div class="box-title">
                <h4><i class="fa fa-signal"></i> <?php echo At::lang('Assignments for :username','permission',array(':username'=>$model->name)) ?></h4>
            </div>
            <div class="box-body" >
<?php $this->widget('zii.widgets.grid.CGridView', array(
			'dataProvider'=>$dataProvider,
			'template'=>'{items}',
			'hideHeader'=>true,
			'emptyText'=>At::lang('This user has not been assigned any items.','permission'),
			'itemsCssClass'=>'table table-bordered table-striped with-check',
			'htmlOptions'=>array('class'=>'grid-view user-assignment-table mini'),
			'columns'=>array(
    			array(
    				'name'=>'name',
    				'header'=>At::lang('Name','permission'),
    				'type'=>'raw',
    				'htmlOptions'=>array('class'=>'name-column'),
    	//			'value'=>'$data->getNameText()',
    			),
    			array(
    				'name'=>'type',
    				'header'=>At::lang('Type','permission'),
    				'type'=>'raw',
    				'htmlOptions'=>array('class'=>'type-column'),
    				'value'=>'Permission::getAuthItemTypeNamePlural($data->type)',
    			),
    			array(
    				'header'=>'&nbsp;',
    				'type'=>'raw',
    				'htmlOptions'=>array('class'=>'actions-column'),
    				'value'=>array($this,'getRevokeAssignmentLink'),
    			),
			)
		)); ?>
            </div>
        </div>
        <!-- /BOX -->
    </div>
    <div class="col-md-6">
        <!-- BOX -->
        <div class="box border inverse">
            <div class="box-title">
                <h4><i class="fa fa-bar-chart-o"></i> <?php echo At::lang('Assign item','permission'); ?></h4>
            </div>
            <div class="box-body">
               <?php if( $formModel!==null ): ?>

                    <div class="form">
        
                        <?php $this->renderPartial('_form', array(
                            'model'=>$formModel,
                            'itemnameSelectOptions'=>$assignSelectOptions,
                        )); ?>
        
                    </div>
        
                <?php else: ?>
        
                    <p class="info"><?php echo At::lang('No assignments available to be assigned to this user.','permission'); ?>
        
                <?php endif; ?>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /ROW 2 -->