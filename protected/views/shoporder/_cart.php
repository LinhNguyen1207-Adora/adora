<?php 
$carts = Yii::app()->session->get('lightcart',array());
//print_r($carts);
 ?><div class="carts">
	<div class="cart_header">
    	<i class="fa fa-shopping-cart"></i> <?php echo At::lang('Cart','ShopProduct'); ?>
    </div>
    <div class="cart_content">
    	<div class="bx_carts">
        	<div class="bx_carts_header">
            	<div class="col_product_image hcol">
                <?php echo At::lang('Image','ShopProduct'); ?>
                </div>
                <div class="col_product_title hcol">
                <?php echo At::lang('Item','ShopProduct'); ?>
                </div>
                <div class="col_product_price hcol hidden-xs">
                <?php echo At::lang('Price','ShopProduct'); ?>
                </div>
                <div class="col_product_qty hcol hidden-xs">
                <?php echo At::lang('Quantity','ShopProduct'); ?>
                </div>
                <div class="col_product_total hcol hidden-xs">
				<?php echo At::lang('Total','ShopProduct'); ?>
                </div>
                <div class="col_product_action hcol last">
                </div>
                <div class="clear clearfix"></div>
            </div>
           <div class="bx_cart_content">
<?php 
$total_price  = 0;
$total_qty = count($carts);
 ?>
           <?php if(count($carts)==0): ?>
           		<div class="cart_empty">
                Chưa có sản phẩm đặt mua trong giỏ hàng của bạn. <a class="btn btn-success" href="<?php echo Yii::app()->homeUrl; ?>"><i class="fa fa-hand-o-right"></i> Tiếp tục mua hàng</a>
                </div>
           <?php else: ?>
           		<?php foreach($carts as $order): ?>
                <div class="cart_item">
                	<div class="col_product_image hcol text-center">
                       <a href="<?php echo $order->link; ?>" target="_blank"><img src="<?php echo ROOT_URL.'/data/thumb/'.$order->image; ?>" class="_img" /></a>
                    </div>
                    <div class="col_product_title hcol">
                       <a href="<?php echo $order->link; ?>" target="_blank">
                       <?php echo $order->title; ?>
                       </a>
                       <div class="listpriceproduct">
						   <?php if(!empty($order->color)):?>
						   <div><?php echo $order->color; ?></div>
						   <?php endif; ?>
						   <?php if(!empty($order->size)):?>
						   <div><?php echo $order->size; ?></div>
						   <?php endif; ?>
                       </div>
                       <div class="visible-xs">
                       		<div class="qty_m" style="padding:5px 0px;"> 
                           <strong> Số lượng:</strong> <input type="number" name="qty" value="<?php echo $order->qty; ?>" class="cartqty" data-product="<?php echo $order->id; ?>" style="width:40px;" />
                          
                            </div>
                            <div class="total_price_m">
                            		<?php echo Helper::onFormatPrice($order->price*$order->qty,$order->currency); ?>
                            </div>
                       </div>
                    </div>
                    <div class="col_product_price hcol hidden-xs">
                       <div class="cart_item_price">
                       	<?php echo Helper::onFormatPrice($order->price,$order->currency); ?>
                       </div>
                    </div>
                    <div class="col_product_qty hcol hidden-xs">
                       <input type="number" name="qty" value="<?php echo $order->qty; ?>" class="cartqty" data-product="<?php echo $order->id; ?>" data-keyitem="<?php echo (empty($order->keyitem))?$order->id:$order->keyitem; ?>" />
                    </div>
                    <div class="col_product_total hcol hidden-xs">
                        <div class="cart_item_total_price">
                       	<?php 
						$total_price = $total_price + ($order->price*$order->qty);
						echo Helper::onFormatPrice($order->price*$order->qty,$order->currency); ?>
                       </div>
                    </div>
                    <div class="col_product_action hcol last">
                    	<a data-product="<?php echo $order->id; ?>" data-keyitem="<?php echo (empty($order->keyitem))?$order->id:$order->keyitem; ?>" class="removeproduct btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a>
                    </div>
                    <div class="clear clearfix"></div>
                </div>
                <?php endforeach; ?>
                <div class="cart_total_prices">
                	<div class="pull-left">
                    	Tổng sản phẩm: <strong><?php echo $total_qty; ?></strong>
                    </div>
                    <div class="pull-right">
	                	Tổng tiền: <strong><?php echo Helper::onFormatPrice($total_price,'đ');  ?></strong>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="cart_total_prices">
                	<div class="pull-right">Phí giao hàng: <strong style="color:#f00;">Nhân viên sẽ gọi xác nhận sau khi nhận đơn hàng</strong></div>
                    <div class="clearfix"></div>
                </div>
                <div class="cart_button">
                	<div class="cart_btn_actions text-center">
                    	<a class="btn btn-info" onClick="history.go(-1);"><i class="fa fa-angle-double-left"></i> <?php echo At::lang('Back to Shopping','ShopProduct'); ?></a> <a onClick="window.top.location.href = '<?php echo Yii::app()->createAbsoluteUrl('shoporder/checkout'); ?>';" class="btn btn-warning"><?php echo At::lang('Checkout','ShopProduct'); ?> <i class="fa fa-angle-double-right"></i> </a>
                    </div>
                	<div class="clear clearfix"></div>
                </div>
             <?php endif; ?>
           </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function(e) {
    $('.cartqty').change(function(e) {
        var pid = $(this).data('product');
		var keyitem = $(this).data('keyitem');
		var val = $(this).val();
		$.ajax({
			url:"<?php echo Yii::app()->createAbsoluteUrl('shoporder/update'); ?>", 
			type:"GET", 
			data:{pid:pid,keyitem:keyitem,val:val,tmpl:'_cart'},
			success: function(data){
				$("#boxcarts").html(data);
			}
		});
    });
	$('.removeproduct').bind('click',function(e){
		var pid = $(this).data('product');
		var keyitem = $(this).data('keyitem');
		if(confirm("Sản phẩm của bạn sẽ được xóa khỏi giỏ hàng")){
			$.ajax({
			url:"<?php echo Yii::app()->createAbsoluteUrl('shoporder/remove'); ?>", 
			type:"GET", 
			data:{pid:pid,keyitem:keyitem,tmpl:'_cart'},
			success: function(data){
				$("#boxcarts").html(data);
			}
		});
		}
	});
});
function changeOrderPrice(pid,val){
	$.ajax({
			url:"<?php echo Yii::app()->createAbsoluteUrl('shoporder/updatechangeprice'); ?>", 
			type:"GET", 
			data:{pid:pid,val:val,tmpl:'_cart'},
			success: function(data){
				$("#boxcarts").html(data);
			}
		});
}
</script>