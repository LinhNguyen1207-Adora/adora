<div class="page-item <?php echo $pageclass; ?> page_products">
	<?php if($showpagetitle): ?>
	<div class="page-header">
		<h2 class="title_heading"><?php echo (!empty($pageheading)?$pageheading:$this->pageTitle);?></h2>
	</div>
    <?php endif; ?>
    <div class="page-content-item">
    	<div class="plists">
		  <?php 
          $this->widget('zii.widgets.CListView', array(
              'dataProvider'=>$dataProvider,
              'cssFile'=>false,
			  'ajaxUpdate'=>false,
              'itemView'=>'_item',
              'viewData'=>array(),
              'itemsCssClass'=>'items row',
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
</div>