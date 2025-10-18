<div class="page-item">
	<div class="page-header">
		<h2><i class="fa fa-th"></i> <?php echo $this->pageTitle;?></h2>
	</div>
	<div class="page-content">
	 <?php
     $this->widget('zii.widgets.CListView', array(
        'dataProvider'=>$dataProvider,
        'cssFile'=>false,
        'itemView'=>'_item',
		'viewData'=>array('num_columns'=>1,'num_words'=>50),
		'itemsCssClass'=>'items row',
        'template'=>"{items}\n{pager}",
        'pagerCssClass'=>'paginations',
        'htmlOptions'=>array(
                
            ),
        'pager'=>array(
            'class'=>'AtCLinkPager',
        ),
    )); 
    
    ?>
	</div>
</div>