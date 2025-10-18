<?php 
$this->breadcrumbs=array(
	At::lang('Roles','permission')=>array('roles'),
	At::lang('Tasks','permission')=>array('tasks'),
	At::lang('Operations','permission')=>array('operations'),
);
 ?>
<div class="row">
    <div class="col-md-8">
        <div class="box border">
                    <div class="box-title">
                        <h4><i class="fa fa-bars"></i> <?php echo At::lang('Update :type','permission', array(':type'=>Permission::getAuthItemTypeName($model->type),	)); ?></h4>
                    </div>
                    <div class="box-body">
                        <div class="row">
                              <div class="dataTables_header clearfix">
                              <div class="col-md-12">
                                  <p class="btn-toolbar">
                                      <a class="btn btn-danger" href="<?php echo Yii::app()->user->returnUrl; ?>"><i class="fa fa-reply"></i> <?php echo At::lang('Back'); ?></a>
                                      <a class="btn btn-primary" onClick="Trananh.submitbutton();"><i class="fa fa-save"></i> <?php echo At::lang('Save'); ?></a>
                                  </p>
                                </div>
                            </div>
                        </div>
                        <div class="divide-20"></div>
                       <?php $this->renderPartial('_form', array('model'=>$formModel)); ?>
                    </div>
                </div>
    </div>
    <div class="col-md-4">
            <!-- BOX -->
          <div class="box border red">
              <div class="box-title">
                  <h4><i class="fa fa-bars"></i> <?php echo At::lang('Add Child','permission'); ?></h4>
                  <div class="tools">
                      
                  </div>
              </div>
              <div class="box-body">
                  <?php if( $childFormModel!==null ): ?>

					<?php $this->renderPartial('_childForm', array(
						'model'=>$childFormModel,
						'itemnameSelectOptions'=>$childSelectOptions,
					)); ?>

				<?php else: ?>

					<p class="info"><?php echo At::lang('No children available to be added to this item.','permission'); ?>

				<?php endif; ?>
              </div>
          </div>
          <!-- /BOX -->
    </div>
</div>
<div class="separator"></div>
<div class="row">
  <div class="col-md-6">
      <!-- BOX -->
      <div class="box border red">
          <div class="box-title">
              <h4><i class="fa fa-bars"></i> <?php echo At::lang('Parents','permission'); ?></h4>
              <div class="tools">
                  
              </div>
          </div>
          <div class="box-body">
              <?php $this->widget('zii.widgets.grid.CGridView', array(
					'dataProvider'=>$parentDataProvider,
					'template'=>'{items}',
					'hideHeader'=>true,
					'emptyText'=>At::lang('This item has no parents.'),
					'itemsCssClass'=>'table table-bordered table-striped with-check',
					'pagerCssClass'=>'row-fluid  control-group mt15',
					'htmlOptions'=>array('class'=>'grid-view parent-table mini'),
					'columns'=>array(
    					array(
    						'name'=>'name',
    						'header'=>At::lang('Name'),
    						'type'=>'raw',
    						'htmlOptions'=>array('class'=>'name-column'),
							'value'=>array($this,'getNameLink'),
    					),
    					array(
    						'name'=>'type',
    						'header'=>At::lang('Type'),
    						'type'=>'raw',
    						'htmlOptions'=>array('class'=>'type-column'),
							'value'=>'Permission::getAuthItemTypeName($data->type);',
    					),
    					array(
    						'header'=>'&nbsp;',
    						'type'=>'raw',
    						'htmlOptions'=>array('class'=>'actions-column'),
    						'value'=>'',
    					),
					)
				)); ?>
          </div>
      </div>
      <!-- /BOX -->
  </div>
  <div class="col-md-6">
  <!-- BOX -->
  <div class="box border blue">
      <div class="box-title">
          <h4><i class="fa fa-bars"></i> <?php echo At::lang('Children','permission'); ?></h4>
          <div class="tools">
          </div>
      </div>
      <div class="box-body">
          <?php $this->widget('zii.widgets.grid.CGridView', array(
					'dataProvider'=>$childDataProvider,
					'template'=>'{items}',
					'hideHeader'=>true,
					'emptyText'=>At::lang('This item has no children.','permission'),
					'itemsCssClass'=>'table table-bordered table-striped with-check',
					'pagerCssClass'=>'row-fluid  control-group mt15',
					'htmlOptions'=>array('class'=>'grid-view parent-table mini'),
					'columns'=>array(
    					array(
    						'name'=>'name',
    						'header'=>At::lang('Name','permission'),
    						'type'=>'raw',
    						'htmlOptions'=>array('class'=>'name-column'),
							'value'=>array($this,'getNameLink'),
    					),
    					array(
    						'name'=>'type',
    						'header'=>At::lang('Type','permission'),
    						'type'=>'raw',
    						'htmlOptions'=>array('class'=>'type-column'),
    						'value'=>'Permission::getAuthItemTypeName($data->type);',
    					),
    					array(
    						'header'=>'&nbsp;',
    						'type'=>'raw',
    						'htmlOptions'=>array('class'=>'actions-column'),
							'value'=>array($this,'getRemoveChildLink'),
    					),
					)
				)); ?>
      </div>
  </div>
  <!-- /BOX -->
</div>
</div>