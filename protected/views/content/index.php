<div class="page-item ">
	<div class="page-header">
		<h2><?php echo $this->pageTitle;?></h2>
	</div>
    <div class="page-item-contents-inner">
    <?php
     $this->widget('zii.widgets.CListView', array(
        'dataProvider'=>$dataProvider,
        'cssFile'=>false,
        'itemView'=>'_item',
		'viewData'=>array('num_columns'=>2,'num_words'=>20),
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