<?php

/* @var $this ShopproductController */



$this->breadcrumbs=array(

	

);

?>

<div class="page-item ">
	<div class="page-header">
		<h2><i class="fa fa-angle-double-right"></i> <?php echo $this->pageTitle; ?>		</h2>
     </div>
    <div class="page-content-item">
 		
    	<div class="page-content-item-inner cateogry_all_product">

       		<?php
			 $this->widget('zii.widgets.CListView', array(
			 	'id'=>'producthomepage',
				'dataProvider'=>$dataProvider,
				'cssFile'=>false,
				'itemView'=>'_item',
				'viewData'=>array(),
				'itemsCssClass'=>'items',
				'template'=>"{items}\n{pager}",
			//	'pagerCssClass'=>'paginations',
				'htmlOptions'=>array(
					),
				/* 'pager'=>array(
					'class'=>'AtCLinkPager',
				), */
				'pager' => array(
			 		'htmlOptions'=>array('class'=>'ipaper'),
                    'class' => 'ext.infiniteScroll.IasPager', 
                    'rowSelector'=>'.pitemcontainer', 
                    'listViewId' => 'producthomepage', 
					'nextSelector'=>'.next:not(.disabled):not(.hidden)>a',
                    'header' => '',
                    'loaderText'=>'Đang tải dữ liệu ...',
                    'options' => array('history' => false, 'triggerPageTreshold' => 100, 'trigger'=>'Load more'),
                  )
		
			)); 

    

    ?>

        </div>

	</div>

</div>

