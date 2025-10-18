<?php 
Yii::app()->clientScript->registerCssFile(BASE_URL.'/media/magnific-popup/magnific-popup.css');
Yii::app()->clientScript->registerScriptFile(BASE_URL.'/media/magnific-popup/jquery.magnific-popup.min.js',  CClientScript::POS_END );
Yii::app()->clientScript->registerCssFile(BASE_URL.'/media/slick/slick.css');
Yii::app()->clientScript->registerCssFile(BASE_URL.'/media/slick/slick-theme.css');
Yii::app()->clientScript->registerScriptFile(BASE_URL.'/media/slick/slick.min.js',  CClientScript::POS_END );
$breadcrumbs = Yii::app()->controller->breadcrumbs;

$tiers = ShopTierVariation::getOptions((int)$model->id);
$model_list = ShopVariantList::getOptions((int)$model->id);
?>
<script type="text/javascript">
var tiers_variation = <?php echo CJavaScript::encode($tiers); ?>;
var model_list = <?php echo CJavaScript::encode($model_list); ?>;

</script>
<div class="wrap_bread_crumb">
	<div class="bxbreadcrumb">
    <ol itemscope itemtype="https://schema.org/BreadcrumbList" class="breadcrumb">
    <li itemprop="itemListElement" itemscope   itemtype="https://schema.org/ListItem">
        <a itemprop="item" href="<?php echo ROOT_URL; ?>">
            <span itemprop="name">Trang chủ</span></a>
            <meta itemprop="position" content="1" />
    </li>
    <?php $loop = 1; foreach($breadcrumbs as $label=>$url): ?>
    <?php  if(is_string($label) || is_array($url)): ?>
    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a itemprop="item" href="<?php echo $url; ?>">
                <span itemprop="name"><?php echo $label; ?></span></a>
                <meta itemprop="position" content="<?php echo $loop+1; ?>" />
    </li>
    <?php else: ?>
    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
        <span itemprop="name"><?php echo $url; ?></span>
        <meta itemprop="position" content="<?php echo $loop + 1; ?>" />
    </li>
    <?php endif; ?>
    <?php endforeach; ?>
    </ol>
    </div>
</div>
<div id="product_detail" class="page-item" itemscope itemtype="http://schema.org/Product">
	<div class="rowdetail">
	<div class="row bgwhite spacer20">
    	<div class="col-md-5 col-sm-5 col-xs-12">
        	<div class="boxidetslider">               
            <?php /* $icon = 0; if($model->isnew): $icon++; ?>
            <span class="icon-pnew icon<?php echo $icon; ?>"></span>
            <?php endif; ?>
            <?php if($model->issaleof): $icon++; ?>
            <span class="icon-psaleoff icon<?php echo $icon; ?>"></span>
            <?php endif; */ ?>
          <?php $images = ShopImage::model()->findAll(array('condition'=>' product_id = '.$model->id,'order'=>'ordering ASC')); ?>
                    <div id="stickimagegallery" class="imgproductslider">
						<?php if(!empty($model->youtube) && strpos($model->youtube,'shorts') == false): $videoID = Helper::YouTubeVideoID($model->youtube);?>
						<div class="item">
							<a class="videolink" href="https://www.youtube.com/watch?v=<?php echo $videoID; ?>">
                            <img src="https://img.youtube.com/vi/<?php echo $videoID; ?>/hqdefault.jpg" alt="<?php echo $model->title; ?>" title="<?php echo $model->title; ?>" />
							</a>
                        </div> 
						<?php endif;?>
						
						<?php ?>
                        <?php /*if(count($images) == 0): ?>
                        <div class="item">
							<a class="bxgallery" href="<?php echo ROOT_URL.'/data/images/'.$model->image; ?>">
                            <img src="<?php echo ROOT_URL.'/data/images/'.$model->image; ?>" alt="<?php echo $model->title; ?>" title="<?php echo $model->title; ?>" />
							</a>
                        </div> 
                        <?php endif;*/ ?>
                        <?php foreach($images as $i=>$img): ?>
                        <?php //if($img->image != $model->image): ?>
                        <div class="item">
							<a class="bxgallery" href="<?php echo ROOT_URL.'/data/images/'.$img->image; ?>">
                            <img src="<?php echo ROOT_URL.'/data/images/'.$img->image; ?>" alt="<?php echo $model->title; ?>" title="<?php echo $model->title; ?>"  onerror="this.onerror=null;this.src='<?php echo ROOT_URL.'/media/loadimagelogo.gif'; ?>';"/>
							</a>
                        </div>
                        <?php //endif; ?>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="gallery_thumb">
                        <div class="slider-nav">
							<?php if(!empty($model->youtube) && strpos($model->youtube,'shorts') == false): $videoID = Helper::YouTubeVideoID($model->youtube);?>
						<div class="item">
							<a class="videolink" href="<?php echo $model->youtube; ?>">
                            <img src="https://img.youtube.com/vi/<?php echo $videoID; ?>/default.jpg" alt="<?php echo $model->title; ?>" title="<?php echo $model->title; ?>" />
							</a>
                        </div> 
						<?php endif;?>
                            <?php foreach($images as $i=>$img): ?>
                            <div class="item">
								<a>
                                <img src="<?php echo ROOT_URL.'/data/images/'.$img->image; ?>" alt="<?php echo $model->title; ?>" title="<?php echo $model->title; ?>" class="_img"  onerror="this.onerror=null;this.src='<?php echo ROOT_URL.'/media/loadimagelogo.gif'; ?>';"/>
								</a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
			
                
  <script>
$(document).ready(function(e) {
	$('a.bxgallery, a.videolink').magnificPopup({
        type: 'image',
        gallery: {
          enabled:true
        },
		callbacks: {
		  elementParse: function(item) {
			 if(item.el.context.className == 'videolink') {
			   item.type = 'iframe';
			 } else {
			   item.type = 'image';
			 }
		  }
		}
    });
	
	$('#stickimagegallery').slick({
	  slidesToShow: 1,
	  slidesToScroll: 1,
	  arrows: true,
	  touchMove:true,
	  infinite:false,
		autoplay:false,
	  asNavFor: '.slider-nav'
	});
	$('.slider-nav').slick({
	  slidesToShow: 4,
	  slidesToScroll: 1,
	  asNavFor: '#stickimagegallery',
	  dots: false,
	  centerMode: false,
	  infinite:false,
	  focusOnSelect: true
	});
});
</script>
        </div>
        <div class="col-md-7 col-sm-7 col-xs-12">
        	<div class="pdetail_infos">
				<?php echo CHtml::beginForm(At::url('shoporder/order',array('id'=>$model->id)),'post',array('id'=>'orderform')); ?>
                            <div class="title_detail_product">
                                <h1 class="nameproduct" itemprop="name"><?php echo $model->title; ?> </h1>
                            </div>
				<input type="hidden" value="<?php echo $model->id; ?>" class="productID" >
				<?php if($model->featured): ?>
				<div class="flashsalenow">
				
				</div>
				<?php endif; ?>
				<?php if($model->featured == 1):?>
				<div class="dtflashsale"></div>
				<?php endif;?>
				
				<div class="dt_prices"  itemprop="offers" itemscope="" itemtype="http://schema.org/Offer">
					<meta itemprop="priceCurrency" content="VND">
					<?php if($model->featured == 1):?>
					<input type="hidden" name="price" value="<?php echo $model->price_flashsale; ?>" class="inprice" >
					<?php else:?>
					<input type="hidden" name="price" value="<?php echo $model->price; ?>" class="inprice" >
					<?php endif;?>
					<?php if($model->price > 0):?>
					<div class="price_items">
						<?php if($model->price_market):?>
						<div class="price_market">
							<?php echo Helper::onFormatPrice($model->price_market,$model->currency); ?>
						</div>
						<?php endif;?>
						<?php if($model->featured == 1):?>
						<div class="cprice"><?php echo Helper::onFormatPrice($model->price_flashsale,$model->currency); ?></div>
						<?php else: ?>
						<div class="cprice"><?php echo Helper::onFormatPrice($model->price,$model->currency); ?></div>
						<?php endif; ?>
						<?php if($percent = $model->percent_price): ?>
							<div class="saleoffbox"><span class="sale-off">-<?php echo $percent; ?>%</span> </div>
						<?php endif;  ?>
					</div>
					<?php else: ?>
					<div class="price_items">
						<div class="pmin_max"><?php echo Helper::onFormatPrice($model->pricemin,$model->currency); ?> - <?php echo Helper::onFormatPrice($model->pricemax,$model->currency); ?></div>
					</div>
					<?php endif;?>
				
				</div>
				
				<div class="dt_variants">
				<?php if(isset($tiers[0])): $group1 = $tiers[0];?>
					<div class="sec_variants">
						<?php 
							$gname = $group1['name']; 
							$goption = $group1['option']; 
							$gimages = $group1['images']; 
						?>
						<div class="sec_var_name"><?php echo $gname; ?></div>
						<div class="sec_var_list">
							<input type="hidden" value="<?php echo $gname; ?>" class="g1_name" >
							<input type="hidden" value="" class="tier_name variant_name" >
							<?php foreach($goption as $k1=>$opt):?>
							<button type="button" class="product-variation" aria-label="<?php echo $k1; ?>" aria-disabled="false" data-image="<?php echo (isset($gimages[$k1]))?$gimages[$k1]:''; ?>"><?php echo $k1; ?></button>
							<?php endforeach;?>
						</div>
					</div>
					
					<?php if(isset($tiers[1])): $group2 = $tiers[1];?>
					<div class="sec_variants">
						<?php //var_dump($group2);
							$gname_sub = $group2['name']; 
							$goption_sub = $group2['option']; 
						?>
						<div class="sec_var_name"><?php echo $gname_sub; ?></div>
						<div class="sec_var_list">
							<input type="hidden" value="<?php echo $gname_sub; ?>" class="g2_name_sub" >
							<input type="hidden" value="" class="tier_name variant_name_sub" >
							<?php foreach($goption_sub as $k2=>$opt):?>
							<button type="button" class="product-variation" aria-label="<?php echo $k2; ?>" aria-disabled="false"><?php echo $k2; ?></button>
							<?php endforeach;?>
						</div>
					</div>
				<?php endif;?>
					
				<?php endif;?>
					
				<?php ?>
				
				</div>
                           
				
                           <div class="bxorderbuy">
						<div class="orderqtyinupdown updown detailbuy" data-id="<?php echo $model->id; ?>">
							<div class="down"><span></span></div>
							<input name="qty" class="number" value="1" maxlength="50" pattern="[0-9]*" type="number" oninput="this.value=this.value>500?500:Math.abs(this.value)">
							<div class="up"><span></span> <span></span></div>
						</div>
						<div class="msgshow"></div>
						<button type="button" class="btnorderbuy choosebuy detailbuy " data-id="<?php echo $model->id; ?>" data-type="" data-podate="">Chọn mua</button>
							   
                          </div>  
				<?php echo CHtml::endForm(); ?>
                        </div>
                        
                        
        </div>
       
    </div>
		</div>
	<div class="rowdetail">
    <div class="row">
    	<div class="col-xs-12">
			<div class="details">
				<h2 class="textinfpro" id="specification">Thông tin sản phẩm</h2>
				<?php if(!empty($model->introtext)): ?>
				<div id="product_excerpt" itemprop="description">
					<?php echo nl2br($model->introtext); ?>
				</div>
				<?php endif; ?>
				<div class="description">
					<?php echo str_replace('dodungdulich.vn','phukiendulich.vn', $model->content); ?>
				</div>
				
			</div>
            <div class="product_comments">
				<div class="fb-comments" data-href="<?php echo $model->url; ?>" data-width="100%"  data-numposts="5"></div>
			</div>
			
        </div>
		
    </div>
</div>
    <?php $tags = $model->tagLinks; ?>
    <?php if(count($tags)): ?>
    <ul class="tag-links list-inline">
        <?php foreach($tags as $tag): ?>
        <li>
        <?php echo $tag; ?>
        </li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <div class="moreproducts">
		<h3 class="_title">SẢN PHẨM KHÁC</h3>
		<div class="_content">
			
			<?php
			 $this->widget('zii.widgets.CListView', array(
				'dataProvider'=>$dataProviderPopular,
				'ajaxUpdate'=>false,
				'cssFile'=>false,
				'itemView'=>'_item',
				'ajaxUpdate'=>false,
				'viewData'=>array(),
				'itemsCssClass'=>'items nomargin row',
				'template'=>"{items}\n{pager}",
				'pagerCssClass'=>'paginations',
				'htmlOptions'=>array( ),
				'pager'=>array(
					'class'=>'AtCLinkPager',
				),
			)); 
			
			?>
		</div>
	</div>
</div>
<script>
var price = <?php echo $model->price; ?>;
function changePriceCurrent(qty)
{
	
	var selectprice = price*qty;
	$('#priceselect span').text(selectprice);
}
function changePlusQty(act){
	var input = $('#qtyproductchange');
	var vlcurrent = parseInt(input.val());
	
	if(act==1){
		vlcurrent = vlcurrent + 1;
	}else{
		vlcurrent = vlcurrent - 1;
	}
	if(vlcurrent<1){
		alert('Sản phẩm đặt mua ít nhất là 1');
		return false;
	}
	$('#qtyproductchange').val(vlcurrent);
	var selectprice = price*vlcurrent;
	$('#priceselect span').text(selectprice);
	
}
function changeproductselectop(ops){
	if(ops != ''){
		var a = ops.split(":");
		price = a[1];
		$('#qtyproductchange').val(1);
		var selectprice = price;
		$('#priceselect span').text(selectprice);
	}else{
		alert("Vui lòng chọn Size.");
		return;
	}
}
</script>