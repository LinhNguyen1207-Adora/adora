<div class="page-item <?php echo $pageclass; ?>">
    <div class="page-content-item">
    	<div class="page-content-item-inner cateogry_all_product">
       		<?php foreach($categories as $category): ?>
            	<div class="groupcat" id="catparent_<?php echo $category->id; ?>" data-group="<?php echo $category->id; ?>">
                	<div class="sec_title">
                    	<h2 class="grouptitle"><a href="<?php echo $category->url; ?>"><?php echo $category->title; ?></a></h2>
						
                    </div>
                    <div class="sec_content">
<?php 
$childrens = $category->descendants(4)->findAll(array('condition'=>'state = 1'));
$idchild = CHtml::listData($childrens,'id','id');
$idchild[$category->id] = $category->id;
$criteria=new CDbCriteria;
$criteria->compare('state',1);
$criteria->compare('status',1);
$criteria->addInCondition('catid',$idchild);
$criteria->limit = 10;
$criteria->order = 'modified DESC';
$products = ShopProduct::model()->findAll($criteria);

 ?>
 <div id="groupload_<?php echo $category->id; ?>" class="catgroup">
<?php 
	foreach($products as $index=>$data)
	{
		$this->renderPartial('_item',array('data'=>$data,'index'=>$index));
	}
?>
 </div>

                    </div>
                </div>
			<div class="catgviewmore">
<a class="viewmorecat" href="<?php echo $category->url; ?>">Xem tất cả <i class="fa fa-angle-double-right"></i></a>
</div>
            <?php endforeach; ?>
        </div>
	</div>
</div>