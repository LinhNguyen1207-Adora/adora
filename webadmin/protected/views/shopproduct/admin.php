<?php
/* @var $this ShopproductController */
/* @var $model ShopProduct */
$this->breadcrumbs=array(
	'Shop Products'=>array('admin'),
	'Manage',
);
$this->menu=array(
	array('label'=>'List ShopProduct', 'url'=>array('index')),
	array('label'=>'Create ShopProduct', 'url'=>array('create')),
);
?>
<!-- EXPORT TABLES -->
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border">
            <div class="box-title">
                <h4><i class="fa fa-table"></i> <?php echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="dataTables_header clearfix">
                    <div class="col-md-12">
                        <p class="btn-toolbar ">
                            <a class="btncreate btn btn-info" href="<?php echo $this->createUrl('create'); ?>"><i class="fa fa-plus"></i> <?php echo At::lang('Add new'); ?></a>
                            <a class="btncopy disabled btn btn-warning" onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitaction('<?php echo $this->createUrl('copy'); ?>')}"><i class="fa fa-copy"></i> <?php echo At::lang('Copy'); ?></a>
                          <a class="btndelete disabled btn btn-danger " onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitconfirm('<?php echo $this->createUrl('deleteall'); ?>','<?php echo At::lang('Are you sure? Delete selection from list.'); ?>')}"><i class="fa fa-trash-o"></i> <?php echo At::lang('Delete'); ?></a> 
                          
                          
                         
                        </p>
                      </div>
                  </div>
              </div>
<?php $this->widget('AtCGridView', array(
	'id'=>'shop-product-grid',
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
			  'class'=>'AtCheckBoxColumn',   
			  'selectableRows'=>2,
			  'id'=>'cid',
         ),
		/* 
		 array(
			 'name'=>'page_title',
			 'type'=>'raw',
			 'value'=>'$data->page_title',
			 'filter'=>CHtml::activetextField($model,'page_title',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ), 
		 array(
			 'name'=>'code',
			 'type'=>'raw',
			 'value'=>'$data->code',
			 'filter'=>CHtml::activetextField($model,'code',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),*/
		 array(
			 'name'=>'title',
			 'type'=>'raw',
			 'value'=>'CHtml::link($data->title,array("update","id"=>$data->id))',
			 'filter'=>CHtml::activetextField($model,'title',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'price',
			 'type'=>'raw',
			 'value'=>'Helper::onFormatPrice($data->price,$data->currency)',
			 'filter'=>CHtml::activetextField($model,'price',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		/* array(
			 'name'=>'amount',
			 'type'=>'raw',
			 'value'=>'$data->amount',
			 'filter'=>CHtml::activetextField($model,'amount',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),*/
		/*   array(
			 'name'=>'price_origin',
			 'type'=>'raw',
			 'value'=>array($this,'priceOrigin'),
			 'filter'=>CHtml::activetextField($model,'price_origin',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ), 
		 array(
			 'name'=>'weight',
			 'type'=>'raw',
			 'value'=>array($this,'weightHtml'),
			 'filter'=>CHtml::activetextField($model,'weight',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),  */
		 array(
			 'name'=>'state',
			 'type'=>'raw',
			 'value'=>array($this,'getState'),
			 'filter'=>CHtml::activedropdownList($model,'state',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),
			 'htmlOptions'=>array('class'=>'text-center'),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		  array(
			 'name'=>'featured',
			 'type'=>'raw',
			// 'value'=>'$data->featured',
			 'value'=>array($this,'getFeatured'),
			 'filter'=>CHtml::activedropdownList($model,'featured',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),
			 'htmlOptions'=>array('class'=>'text-center'),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'isnew',
			 'type'=>'raw',
			// 'value'=>'$data->isnew',
			 'value'=>array($this,'getIsNew'),
			 'filter'=>CHtml::activedropdownList($model,'isnew',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),
			 'htmlOptions'=>array('class'=>'text-center'),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'catid',
			 'type'=>'raw',
			 'value'=>array($this,'ProductCategory'),
			 'filter'=>CHtml::activedropdownList($model,'catid',ShopCategories::getOptions(),array('class'=>'form-control input-sm','empty'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		/*  
		 array(
			 'name'=>'isseller',
			 'type'=>'raw',
			// 'value'=>'$data->isseller',
			'value'=>array($this,'getIsSeller'),
			 'filter'=>CHtml::activedropdownList($model,'isseller',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),
			 'htmlOptions'=>array('class'=>'text-center'),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'issaleof',
			 'type'=>'raw',
			// 'value'=>'$data->issaleof',
			'value'=>array($this,'getIsSaleof'),
			 'filter'=>CHtml::activedropdownList($model,'issaleof',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),
			 'htmlOptions'=>array('class'=>'text-center'),
			 'headerHtmlOptions'=>array('class'=>''),
		 ), */
		 array(
			 'name'=>'image',
			 'type'=>'raw',
			 'value'=>'CHtml::image(ROOT_URL."data/thumb/".$data->image,$data->title,array("style"=>"width:60px;height:60px;"))',
			 'filter'=>false,
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
	/*	  array(
			 'name'=>'id',
			 'type'=>'raw',
			 'value'=>'$data->id',
			 'filter'=>CHtml::activetextField($model,'id',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			'header'=>At::lang('Language'),
			'type'=>'raw',
			'value'=>array($this,'loadLanguage'),
			'filter'=>false,
			'headerHtmlOptions'=>array('class'=>'text-center'),
			'htmlOptions'=>array('style'=>'text-align:center;',),
		),
		
		
		
		 array(
			 'name'=>'color',
			 'type'=>'raw',
			 'value'=>'$data->color',
			 'filter'=>CHtml::activetextField($model,'color',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 
		 array(
			 'name'=>'warranty',
			 'type'=>'raw',
			 'value'=>'$data->warranty',
			 'filter'=>CHtml::activetextField($model,'warranty',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'status',
			 'type'=>'raw',
			 'value'=>'$data->status',
			 'filter'=>CHtml::activetextField($model,'status',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'introtext',
			 'type'=>'raw',
			 'value'=>'$data->introtext',
			 'filter'=>CHtml::activetextField($model,'introtext',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'content',
			 'type'=>'raw',
			 'value'=>'$data->content',
			 'filter'=>CHtml::activetextField($model,'content',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'ordering',
			 'type'=>'raw',
			 'value'=>array($this,'getOrdering'),
			 'filter'=>CHtml::activetextField($model,'ordering',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'image',
			 'type'=>'raw',
			 'value'=>'$data->image',
			 'filter'=>CHtml::activetextField($model,'image',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'image_home',
			 'type'=>'raw',
			 'value'=>'$data->image_home',
			 'filter'=>CHtml::activetextField($model,'image_home',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'image_slider',
			 'type'=>'raw',
			 'value'=>'$data->image_slider',
			 'filter'=>CHtml::activetextField($model,'image_slider',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'youtube',
			 'type'=>'raw',
			 'value'=>'$data->youtube',
			 'filter'=>CHtml::activetextField($model,'youtube',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 
		 array(
			 'name'=>'isorder',
			 'type'=>'raw',
			 'value'=>'$data->isorder',
			 'filter'=>CHtml::activetextField($model,'isorder',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'isdetail',
			 'type'=>'raw',
			 'value'=>'$data->isdetail',
			 'filter'=>CHtml::activetextField($model,'isdetail',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'hits',
			 'type'=>'raw',
			 'value'=>'$data->hits',
			 'filter'=>CHtml::activetextField($model,'hits',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'created',
			 'type'=>'raw',
			 'value'=>'$data->created',
			 'filter'=>CHtml::activetextField($model,'created',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'tags',
			 'type'=>'raw',
			 'value'=>'$data->tags',
			 'filter'=>CHtml::activetextField($model,'tags',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'metakey',
			 'type'=>'raw',
			 'value'=>'$data->metakey',
			 'filter'=>CHtml::activetextField($model,'metakey',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'metadesc',
			 'type'=>'raw',
			 'value'=>'$data->metadesc',
			 'filter'=>CHtml::activetextField($model,'metadesc',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'created_by',
			 'type'=>'raw',
			 'value'=>'$data->created_by',
			 'filter'=>CHtml::activetextField($model,'created_by',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'modified',
			 'type'=>'raw',
			 'value'=>'$data->modified',
			 'filter'=>CHtml::activetextField($model,'modified',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'modified_by',
			 'type'=>'raw',
			 'value'=>'$data->modified_by',
			 'filter'=>CHtml::activetextField($model,'modified_by',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		*/
		array(
			'class'=>'AtCButtonColumn',
			'template'=>'{update}{delete}',
		),
	),
)); ?>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /EXPORT TABLES -->
<script>
function ajaxChangeValue(id,rel){
	$.ajax({url:rel,type:'GET', dataType:"json", success: function(data){
		$('#'+id).toggleClass('text-success');
		$.gritter.add({title:"Information",text:data.msg});
	}
	});
}
</script>
