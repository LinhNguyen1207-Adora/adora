<style>
body{background:#FFF;}
h1{margin:0px;}
@media print
{    
    .no-print, .no-print *
    {
        display: none !important;
    }
}
</style>
<a class="no-print btn btn-warning" onclick="window.print();return false;">In Đơn Hàng</a>
<div style="max-width:480px; margin:0px auto;">
<?php
/*
<div style="text-align:center;">
    	<img src="<?php echo ROOT_URL; ?>media/logo_print_order.png" alt="logo" height="80" style="height:80px;" />
    </div>
    <div style="text-align: center;font-size: 25px;padding: 10px 0px;">
    	<strong>Thích Làm Bánh</strong>
    </div>
    <div style="text-align:center;">
    	<div>
        Chuyên Nguyên Liệu Và Dụng Cụ Làm Bánh
        </div>
        <div>
        92A Ngô Quyền, F5 Quận 10 Tp Hồ Chí Minh
        </div>
    </div>
    <div style="text-align:center; padding:15px 0px;">
    	Điện Thoại: 0932 151 911 - 0938 834 775
    </div>
    <div style="text-align:center; padding:20px 0px;">
    	<div>
        Hoạt động: 08h30 - 21h T2-CN
        </div>
        <div>
        	www.Thichlambanh.com
        </div>
        <div>
        	www.fb.com/thichlambanhchamcom
        </div>
    </div>
    <div style="text-align:center; padding:10px 0px;">
    	--------------------------
    </div>
*/	
?>
    <div class="text-center">      
        <div>Ngày bán: <?php echo date('d / m / Y',strtotime($model->created)); ?></div>
        <h1 style="font-size:24px; padding:10px 0px;"><strong>Hóa Đơn Bán Hàng</strong></h1>
        <div>HD:<?php echo $model->id; ?></div><br>
    </div>
    <div style="padding:20px 0px;">
    	<div>
        	<strong>KH:</strong> <?php echo $model->fullname; ?>
        </div>
        <div>
        	<strong>ĐC:</strong> <?php echo $this->customerAddress($model,1); ?>
        </div>
        <div>
        	<strong>SĐT:</strong> <?php echo $model->phone; ?>
        </div>
    </div>
<table border="0" style="border-collapse:collapse; width:100%; font-size:12px;" bordercolor="#999999">
	<thead>
    	<tr>
            <th align="center">Đơn giá</th>
            <th align="center">Số lượng</th>
            <th align="center">Thành tiền</th>
        </tr>
    </thead>
	<tbody>
    	<?php 
		$total_qty = 0;
		$total_price = 0;
		foreach($details as $key=>$detail): ?>
        <tr>
        	 <td colspan="3"><?php echo $detail->title; ?>
				 <?php if(!empty($detail->color) || !empty($detail->size)){
						$l = array();
						if(!empty($detail->color)){$l[$detail->color]=$detail->color; }
						if(!empty($detail->size)){$l[$detail->size]=$detail->size; }
						echo '<p>'.implode($l,', ').'</p>';
					} ?>
			</td>
        </tr>
    	<tr style="border-bottom:1px dashed #000;">
            <td align="right"><?php echo Helper::onFormatPrice($detail->price,''); ?></td>
            <td align="center"><?php echo $detail->qty;  $total_qty +=$detail->qty; ?></td>
            <td align="right"><?php echo Helper::onFormatPrice($detail->price*$detail->qty,''); $total_price +=$detail->price*$detail->qty; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
    	<tr bgcolor="#E4E4E4">
        	<td colspan="2" class="text-right"><strong>Tổng tiền hàng:</strong></td>
            <td align="right"><?php echo Helper::onFormatPrice($total_price,''); ?></td>
        </tr>
        <tr bgcolor="#E4E4E4">
        	<td colspan="2" class="text-right"><strong>Phí vận chuyển:</strong></td>
            <td align="right"><?php echo Helper::onFormatPrice($model->shipping_price,''); ?></td>
        </tr>
        <tr bgcolor="#E4E4E4">
        	<td colspan="2" class="text-right"><strong>Tổng thanh toán:</strong></td>
            <td align="right"><?php echo Helper::onFormatPrice($total_price+$model->shipping_price,''); ?></td>
        </tr>
    </tfoot>
</table>
</div>
