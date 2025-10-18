<?php
/* @var $this UserController */
/* @var $model User */

$this->breadcrumbs=array(
	'Excel Shopee'=>array('exportshopee'),
	'Export',
);

$this->menu=array(
	array('label'=>'List User', 'url'=>array('index')),
	array('label'=>'Manage User', 'url'=>array('admin')),
);
?>

<!--  FORM -->
<div class="row">
    <div class="col-md-12">
        <div class="box border">
                    <div class="box-title">
                        <h4><i class="fa fa-bars"></i> <?php echo $this->pageTitle; ?></h4>
                    </div>
                    <div class="box-body"> 
                    <?php  $page_row = 100; ?>                       
                    	<h2>Tất cả : <?php echo $total; ?></h2>
                        <div>Xuất danh sách với mỗi file <?php echo $page_row; ?> sản phẩm</div>
                        <div class="divide-20"></div>
                        
                        <?php 
						
						$page = ceil($total/$page_row);
						?>
                        <?php for($i=0;$i<$page;$i++): ?>
                        <a href="<?php echo $this->createUrl('exportshopeeexcel',array('catid'=>$catid,'offset'=>($i*$page_row),'limit'=>$page_row,'page'=>($i+1))); ?>" class="btn btn-info" style="margin:5px;">Page Shopee <?php echo $i+1; ?></a> 
                        <?php endfor; ?>
                    </div>
                </div>
    </div>
</div>
<!-- / FORM -->   
