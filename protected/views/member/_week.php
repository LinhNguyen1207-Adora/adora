<?php if($index == 0): ?>
<thead>
	<tr>
    	<th>STT</th>
        <th>Sản phẩm</th>
        <th>Số lượng</th>
        <th>Lợi nhuận</th>
    </tr>
</thead>
<?php endif; ?>
<tr>
	<td><?php echo $index+1; ?></td>
    <td><?php echo $data->title; ?></td>
    <td><?php echo $data->qty; ?></td>
    <td><?php echo Helper::onFormatPrice($data->commission_price,'đ'); ?></td>
</tr>