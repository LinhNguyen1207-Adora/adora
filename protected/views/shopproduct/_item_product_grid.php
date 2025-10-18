<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 productx1">
	<div class="aniview" av-animation="fadeIn">
        <div class="sp-item">
            <div class="sp-item-img">
            <a <?php if($data->isdetail): ?>href="<?php echo $data->url; ?>"<?php endif; ?> title="<?php echo $data->title; ?>">
                <img src="<?php echo ROOT_URL.'/data/thumb/'.$data->image; ?>" alt="<?php echo $data->title; ?>" class="img_item" />
                <div class="_title_h">
                    <span><?php echo Helper::takeShortText($data->introtext,22); ?></span>
                </div>
            </a>
            </div>
            <div class="sp-item-tdes">
                <div class="sp-f-title">
                <h2><a <?php if($data->isdetail): ?>href="<?php echo $data->url; ?>" <?php endif; ?>title="<?php echo $data->title; ?>"><?php echo $data->title; ?></a></h2>
                </div>
                <div class="sp-prices">
                	<div class="sp_price pull-left">
                    	<?php echo Helper::onFormatPrice($data->price,$data->currency); ?>
                    </div>
                    <div class="sp-old-price pull-right">
                    	<?php echo Helper::onFormatPrice($data->price_market,$data->currency); ?>
                    </div>
                    <div class="clear clearfix"></div>
                </div>
                <div class="sp-btn-order-detail">
                <?php if($data->isorder == 1 && $data->amount != 0): ?>
                	<a class="iframepopup btn-order btn-warning pull-left tr_all_hover" title="Đặt mua: <?php echo $data->title; ?>" href="<?php echo Yii::app()->createAbsoluteUrl('shoporder/order',array('id'=>$data->id,'returnurl'=>$returnurl)); ?>"><i class="fa fa-shopping-cart "></i> Mua</a>
                    <?php else: ?>
                    <a class=" btn-warning btn-order empty pull-left tr_all_hover" title="Hết hàng">Hết hàng</a>
                    <?php endif; ?>
                    <?php if($data->isdetail): ?>
                    <a class="btn-detail pull-right tr_all_hover" title="Xem chi tiết: <?php echo $data->title; ?>" href="<?php echo $data->url; ?>"><i class="fa fa-angle-double-right"></i></a>
                    <?php endif; ?>
                    
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
    </div>
</div>