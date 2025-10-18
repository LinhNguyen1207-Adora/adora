<?php 
$url = $data->url;

?>
<div class="col5item product_item">       
    <div class="product_item_in">
		<?php if($percent = $data->percent_price): ?>
			<div class="saleoff">
				<div class="bxin"><span class="percent"><?php echo $percent; ?>%</span><span class="_txt">giảm</span></div></div>
		<?php endif;  ?>
        <div class="product mb-30 engoj_grid_parent relative">
          <div class="img-product relative">
            <a href="<?php echo $url; ?>" class="engoj_find_img" title="<?php echo $data->title; ?>">
              <img src="<?php echo ROOT_URL.'/media/loadimagelogo.gif'; ?>" data-src="<?php echo ROOT_URL.'/data/thumb/'.$data->image; ?>" alt="<?php echo $data->title; ?>" class="lazyload img_item" onerror="this.onerror=null;this.src='<?php echo ROOT_URL.'/media/loadimagelogo.gif'; ?>';" />   
            </a>  
          </div>
            <h4 class=" title-product ">
              <a href="<?php echo $url; ?>" title="<?php echo $data->title; ?>"><?php echo $data->title; ?></a>
            </h4>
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
</div>