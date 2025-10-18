<div class="bxcurrentweek">
	<div class="_title">
    	Trong tuần
    </div>
    <div class="_cts">
    	 <?php
			 $this->widget('zii.widgets.CListView', array(
				'dataProvider'=>$dataProvider,
				'cssFile'=>false,
				'itemView'=>'_week',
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
