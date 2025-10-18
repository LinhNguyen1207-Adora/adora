<div class="page-item <?php echo $pageclass; ?>">
	<?php if($showpagetitle): ?>
	<div class="page-header">
		<h2><?php echo (!empty($pageheading)?$pageheading:$this->pageTitle);?></h2>
	</div>
    <?php endif; ?>
    <div class="page-item-contents-inner">
    <?php
     $this->widget('zii.widgets.CListView', array(
        'dataProvider'=>$dataProvider,
        'cssFile'=>false,
        'itemView'=>'_item',
		'viewData'=>array('num_columns'=>$num_columns,'num_words'=>$num_words),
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