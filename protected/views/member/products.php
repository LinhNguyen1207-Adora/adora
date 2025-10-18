<div class="page-item ">
	<div class="page-header">
		<h2><i class="fa fa-angle-double-right"></i> <?php echo $this->pageTitle; ?></h2>
     </div>
    <div class="page-content-item">
 		
    	<div class="page-content-item-inner cateogry_all_product">
       		<?php $this->widget('AtCGridView', array(
	'id'=>'chotot-link-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
    'filterCssClass'=>'hidden-xs',
	'columns'=>array(
    	array(
			'header'=>'STT',
			'value'=>'$row+1',
			'filter'=>false,
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center; width:30px;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),

		 array(
			 'name'=>'title',
			 'type'=>'raw',
			 'value'=>'CHtml::link($data->title,$data->url,array("target"=>"_blank"));',
			 'filter'=>CHtml::activetextField($model,'title',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 
		array(
			 'name'=>'price',
			 'type'=>'raw',
			 'value'=>'Helper::onFormatPrice($data->price,"đ")',
			 'filter'=>CHtml::activetextField($model,'price',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		  array(
			 'header'=>'Link Aff',
			 'type'=>'raw',
			 'value'=>array($this,'inputlinkaffiliate'),
		
			 'htmlOptions'=>array('class'=>'','style'=>'width:200px;'),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'header'=>'Chia sẽ',
			 'type'=>'raw',
			 'value'=>array($this,'sharelinkaffiliate'),
		
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
	
	),
)); ?>
			<div class="clearfix"></div>
        </div>
	</div>
</div>
<script>
function copyToClipboard(text) {
    var aux = document.createElement("input");
	aux.setAttribute("value", text);
	document.body.appendChild(aux);
	aux.select();
	document.execCommand("copy");
  
	document.body.removeChild(aux);

	ohSnap("Đã sao chép liên kết.!","danger");
}
</script>