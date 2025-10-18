<?php 
Yii::app()->clientScript->registerCssFile(BASE_URL.'/media/slick/slick.css');
Yii::app()->clientScript->registerCssFile(BASE_URL.'/media/slick/slick-theme.css');
Yii::app()->clientScript->registerScriptFile(BASE_URL.'/media/slick/slick.min.js',  CClientScript::POS_END );
$dotsshow = (int)$params->get('dotsshow',0);
$arrowsshow = (int)$params->get('arrowsshow',0);
$slideamination = (int)$params->get('slideamination',0);
$showitemtitle = (int)$params->get('showitemtitle',0);
$breakpoint1024 = (int)$params->get('breakpoint1024',3);
$breakpoint600 = (int)$params->get('breakpoint600',2);
$breakpoint480 = (int)$params->get('breakpoint480',1);
$slick_options = array(
	'dots'=>($dotsshow==1)?true:false,
	'infinite'=>true,
	'arrows'=>($arrowsshow==1)?true:false,
	'slidesToShow'=>(int)$params->get('slidesToShow',1),
	'slidesToScroll'=>(int)$params->get('slidesToScroll',1),
	'touchMove'=>true,
	'autoplay'=>true,
	'pauseOnHover'=>false,
	'fade'=>($slideamination==1)?true:false,
	'autoplaySpeed'=>(int)$params->get('autoplaySpeed',2000),
	'speed'=>(int)$params->get('speed',300),
	'responsive'=>array(
		array('breakpoint'=>1024,'settings'=>array('slidesToShow'=>$breakpoint1024)),
		array('breakpoint'=>600,'settings'=>array('slidesToShow'=>$breakpoint600)),
		array('breakpoint'=>480,'settings'=>array('slidesToShow'=>$breakpoint480)),
	)
);

Yii::app()->clientScript->registerScript('stick'.$this->id,'
		$("#producttypeslider'.$this->id.'").slick('.CJavaScript::encode($slick_options).');
	');
 ?>

<div  id="producttypeslider<?php echo $this->id; ?>" class="bxslickslider">
<?php foreach($models as $data): ?>
      <?php $url = $data->url; ?>
<div class="pitemslider">
	<div class="product_item" style="position: relative;">
		<?php if($percent = $data->percent_price): ?>
			<div class="saleoff">
				<div class="bxin"><span class="percent"><?php echo $percent; ?>%</span><span class="_txt">giảm</span></div></div>
		<?php endif;  ?>
	  <div class="img-product relative">
		<a href="<?php echo $url; ?>" class="engoj_find_img" title="<?php echo $data->title; ?>">
		  <img src="<?php echo ROOT_URL.'/data/thumb/'.$data->image; ?>" alt="<?php echo $data->title; ?>" class="img_item img-responsive ls-is-cached lazyloaded" onerror="this.onerror=null;this.src='<?php echo ROOT_URL.'/media/loadimagelogo.gif'; ?>';" />   
		</a>  
	  </div>

		<h2 class="title-product">
		  <a href="<?php echo $url; ?>" title="<?php echo $data->title; ?>"><?php echo $data->title; ?></a>
		</h2>
		<div class="prices">
				<?php if($data->pricemin != 0 && $data->pricemax != 0): ?>
				<div class="price"><?php echo Helper::onFormatPrice($data->pricemin,$data->currency); ?> - <?php echo Helper::onFormatPrice($data->pricemax,$data->currency); ?></div>
				<?php else:?>
				<?php if(!empty($data->price_market)): ?>
					<div class="price_market"><?php echo Helper::onFormatPrice($data->price_market,$data->currency); ?></div>
				<?php endif; ?>
			
				<?php if($data->featured == 1):?>
					<div class="price"><?php echo Helper::onFormatPrice($data->price_flashsale,$data->currency); ?></div>
				<?php else: ?>
					<?php if($data->price): ?>
					<div class="price"><?php echo Helper::onFormatPrice($data->price,$data->currency); ?></div>
					<?php else:?>
					<div class="price_contact">Liên hệ</div>
					<?php endif; ?>
				<?php endif; ?>
			
				<?php endif;?>
			
		  
		</div>
	</div>
</div>
<?php endforeach; ?>
</div>