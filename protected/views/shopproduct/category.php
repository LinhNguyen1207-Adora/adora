<?php
/* @var $this ShopproductController */
$this->breadcrumbs=array(
	$category->title,
);
?>
<div class="page-item <?php echo $pageclass; ?>">
	<?php if($showpagetitle): ?>
	<div class="page-header">
		<h2><?php echo (!empty($pageheading)?$pageheading:$this->pageTitle);?></h2>
	</div>
    <?php endif; ?>
    <div class="page-content-item">   	
    	<div class="page-content-item-inner cateogry_all_product">
       		<?php
			 $this->widget('zii.widgets.CListView', array(
				'dataProvider'=>$dataProvider,
				'ajaxUpdate'=>false,
				'cssFile'=>false,
				'itemView'=>'_item',
				'ajaxUpdate'=>false,
				'viewData'=>array(),
				'itemsCssClass'=>'items nomargin row',
				
				'template'=>"{items}\n{pager}",
				'pagerCssClass'=>'paginations',
				'htmlOptions'=>array( ),
				'pager'=>array(
					'class'=>'AtCLinkPager',
				),
			)); 
			
			?>
        </div>
	</div>
</div>
