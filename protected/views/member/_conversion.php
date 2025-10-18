<?php if($index == 0): ?>
<thead>
	<tr>
    	<th>STT</th>
        <th>Ngày</th>
        <th>Mã ĐH</th>
        <th>Mã SP</th>
        <th>Trạng thái</th>
        <th>Số lượng</th>
        <th>Lợi nhuận</th>
    </tr>
</thead>
<?php endif; ?>
<tr>
	<td><?php echo $index+1; ?></td>
    <td><?php echo $data->created; ?></td>
    <td><?php echo $data->order_id; ?></td>
    <td><?php echo $data->product_id; ?></td>
    <td>
    <?php if($data->order_status == 0): ?>
    <span class="text-danger">Chờ duyệt</span>
    <?php elseif($data->order_status == 1): ?>
    <span class="text-success">Đã duyệt</span>
    <?php endif; ?>
    </td>
    <td><?php echo $data->qty; ?></td>
    <td><?php echo Helper::onFormatPrice($data->commission_price,'đ'); ?></td>
</tr>