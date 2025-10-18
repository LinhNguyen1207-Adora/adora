<div class="page-item">
	<div class="page-header">
		<h2><?php echo $this->pageTitle;?></h2>
	</div>
    <div class="page_member">
   		 <?php
			 $this->widget('zii.widgets.CListView', array(
				'dataProvider'=>$dataProvider,
				'cssFile'=>false,
				'itemView'=>'_conversion',
				'viewData'=>array(),
				'itemsTagName'=>'table',
				'itemsCssClass'=>'table table-hover table-bordered',
				'template'=>"{items}\n{pager}",
				'pagerCssClass'=>'paginations',
				'htmlOptions'=>array(),
				'pager'=>array(
					'class'=>'AtCLinkPager',
				),
			)); 
			?>
    </div>
</div>