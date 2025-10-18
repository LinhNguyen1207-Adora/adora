
<div class="cat_line_item">
	<div class="_img">
    	<a>
        <img src="<?php echo ROOT_URL.'/data/thumb/'.$data->image; ?>" class="_img_thumb" />
        </a>
    </div>
    <div class="_title">
    <?php if($data->isdetail): ?>
    	<a href="<?php echo $data->url; ?>" title="<?php echo $data->title; ?>"><?php echo $data->title; ?></a>
    <?php else: ?>
    	<span><?php echo $data->title; ?></span>
    <?php endif; ?>
    </div>
    <div class="_prices">
    	<div class="bx-line-prices">
        	<div class="_price_market">
            	<?php echo Helper::onFormatPrice($data->price_market,$data->currency); ?>
            </div>
            <div class="_price">
            	<?php echo Helper::onFormatPrice($data->price,$data->currency); ?>
            </div>
        </div>
    </div>
    <div class="_order">
    	<?php if($data->isorder == 1 && $data->amount != 0): ?>
    	<a class="iframepopup _btn_orcer" href="<?php echo Yii::app()->createAbsoluteUrl('shoporder/order',array('id'=>$data->id,'returnurl'=>$returnurl)); ?>"><i class="fa fa-plus"></i> Đặt hàng</a>
        <?php else: ?>
        <a class=" btn btn-danger btn-empty"><i class="fa fa-minus"></i> Hết hàng</a>
        <?php endif; ?>
    </div>
    <div class="clear clearfix"></div>
</div>