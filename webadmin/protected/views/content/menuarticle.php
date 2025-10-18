<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border blue">
            <div class="box-title">
                <h4><i class="fa fa-table"></i> <?php echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body">
<?php $this->widget('AtCGridView', array(
	'id'=>'content-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'filterCssClass'=>'hidden-xs',
	'columns'=>array(
		array(
			'name'=>'title',
			'type'=>'raw',
			'value'=>'CHtml::link($data->title,"#",array("onClick"=>"parent.insertSelectArticle($data->id,\'$data->title\');"))',
			'filter'=>CHtml::activetextField($model,'title',array('class'=>'form-control input-sm','placeholder'=>At::lang('Content title'),)),
		),
		array(
			'name'=>'catid',
			'type'=>'raw',
			'value'=>array($this,'loadCategory'),
		//	'filter'=>Categories::getOptions(),
			'filter'=>CHtml::activedropdownList($model,'catid',Categories::getOptions(),array('class'=>'form-control input-sm','empty'=>' --- ')),
		),
		array(
			'name'=>'state',
			'type'=>'raw',
			'value'=>'Helper::Published($data->state);',
		//	'filter'=>Helper::Published(),
			'filter'=>CHtml::activedropdownList($model,'state',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
		array(
			'name'=>'id',
			'type'=>'raw',
			'filter'=>CHtml::activetextField($model,'id',array('class'=>'form-control input-sm','placeholder'=>At::lang('Content ID'),'style'=>'width:90px;')),
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center; width:100px;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
		array(
			'name'=>'created',
			'type'=>'raw',
//			'value'=>'Helper::Published($data->state);',
		//	'filter'=>Helper::Published(),
			'filter'=>false,
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
	),
)); ?>
                
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>