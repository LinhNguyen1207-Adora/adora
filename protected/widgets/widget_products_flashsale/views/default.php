<?php foreach($models as $data): $url = $data->url; 
		$product_options = $data->optionproduct; ?>
  <div class="product_item">
        	<div class="product-item-v9">
                <div class="product mb-30 engoj_grid_parent relative">
                  <div class="img-product relative">
                    <a href="<?php echo $url; ?>" class="engoj_find_img" title="<?php echo $data->title; ?>">
                      <img src="<?php echo ROOT_URL.'/data/thumb/'.$data->image; ?>" alt="<?php echo $data->title; ?>" class="img_item img-responsive ls-is-cached lazyloaded" onerror="this.onerror=null;this.src='<?php echo ROOT_URL.'/media/loading-thichlambanh.gif'; ?>';" />   
                    </a>  
                    <ul class="product-icon-action list-unstyled mb-0 text-center px-0">     
                      <li class="add-to-cart mr-0">
                        <?php if(count($product_options)): ?>
                  <a href="<?php echo $data->url; ?>" data-toggle="tooltip" data-placement="top" data-original-title="Mua Ngay" class="enj-add-to-cart-btn "><i class="fa fa-arrow-right"></i></a>
                  <?php else: ?>
                 <a onClick="ShopAPI.addToCart(<?php echo $data->id; ?>);" data-toggle="tooltip" data-placement="top" data-original-title="Thêm vào Giỏ Hàng" class="enj-add-to-cart-btn btn-link "><i class="fa fa-shopping-cart"></i></a>
                 <?php endif; ?>
                      </li>  
                      <li class="quick-view mr-0">
                        <a href="javascript:void(0)" class="engoj_btn_quickview icon-quickview inline-block box-shadow" data-id="oven-mitt" data-toggle="tooltip" data-placement="top" data-original-title="Xem nhanh"><i class="fa fa-search"></i></a>
                      </li>
                      <li class="add-wishlist mr-0">
                <a href="#" class="box-shadow  inline-block maxus-product__wishlist wish text-center" data-toggle="tooltip" data-placement="top" data-original-title="Yêu thích"><i class="fa fa-heart"></i></a>
                      </li>
                    </ul>
                  </div>
                  
                    <h4 class="des-font capital title-product mb-0">
                      <a href="<?php echo $url; ?>" title="<?php echo $data->title; ?>"><?php echo $data->title; ?></a>
                    </h4>
                    <p class="price-product mb-0">
                      <span class="price"><?php echo Helper::onFormatPrice($data->price,''); ?></span>
                    </p>
                    <nav class="engoj_select_color variant-product"></nav>
                </div>
            </div>
        </div>
  <?php endforeach; ?>