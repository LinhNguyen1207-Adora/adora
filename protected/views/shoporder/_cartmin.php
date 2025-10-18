<?php $carts = Yii::app()->session->get('lightcart',array()); ?>
<?php if(count($carts)): ?>
<table class="table">
	<tbody>
    	<?php foreach($carts as $order): ?>
        <tr>
        	<td>
            	<div class="citem_min_img">
                   <img src="<?php echo ROOT_URL.'/data/thumb/'.$order->image; ?>" class="_img" />
                </div>
            </td>
            <td>
            	<a href="<?php echo $order->link_order; ?>" target="_blank"><?php echo $order->title; ?></a>
                <div class="citem_min_qty">Số lượng: <?php echo $order->qty; ?></div>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
    	<tr>
        	<td></td>
            <td class="text-right">
            <a class="btn btn-warning" href="<?php echo At::url('shoporder/carts'); ?>">Xem giỏ hàng</a>
            </td>
        </tr>
    </tfoot>
</table>
<?php else: ?>
<div class="text-center">
Không có sản phẩm trong giỏ hàng.
</div>
<?php endif; ?>