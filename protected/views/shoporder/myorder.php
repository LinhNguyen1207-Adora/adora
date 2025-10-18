
<div class="page-item checkmyorder">
	<div class="page-header">

		<h2><i class="fa fa-shopping-cart"></i> <?php echo $this->pageTitle;?></h2>

	</div>
	<div class="page-content-item">
    <?php if(empty($order)): ?>
    	<?php echo CHtml::beginForm(); ?>
        <div class="alert alert-info">
        Nhập thông tin kiểm tra đơn hàng của bạn. Hãy nhập đủ thông tin Mã đơn hàng và số điện thoại đã đặt hàng.
        </div>
          <div class="form-horizontal">
              <?php /* <div class="form-group">
                  <label class="col-sm-3 control-label">Nhập mã đơn hàng</label>
                  <div class="col-sm-9">
                    <input type="text" name="onumber" class="form-control" placeholder="123" required />
                  </div>
                </div> */ ?>
                <div class="form-group">
                  <label  class="col-sm-3 control-label">Điện thoại đặt hàng</label>
                  <div class="col-sm-9">
                    <input type="text" name="ophone" class="form-control" placeholder="0901234568" required />
                  </div>
                </div>
                <div class="form-group">
                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Kiểm tra đơn hàng</button>
                    </div>
                </div>
            </div>  
        <?php echo CHtml::endForm(); ?>
        <?php else: ?>
        <div class="reportOrer">
        	<div class="form-horizontal">
              <div class="form-group">
                <label class="col-sm-3 control-label">Mã đơn đặt hàng</label>
                <div class="col-sm-9">
                  <p class="form-control-static"><?php echo $order->id; ?></p>
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-3 control-label">Điện thoại đặt hàng</label>
                <div class="col-sm-9">
                  <p class="form-control-static"><?php echo $order->phone; ?></p>
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-3 control-label">Trạng thái đơn hàng</label>
                <div class="col-sm-9">
                  <p class="form-control-static">
                  	<?php if($order->state == 0): ?>
                    <span class="btn btn-danger btn-xs">Chưa duyệt</span>
                    <?php elseif($order->state == 1): ?>
                    <span class="btn btn-success btn-xs">Đã duyệt</span>
                    <?php elseif($order->state == 2): ?>
                    <span class="btn btn-success btn-xs">Giao thành công</span>
                    <?php elseif($order->state == -11): ?>
                    <span class="btn btn-danger btn-xs">Đã hủy đơn hàng</span>
                    <?php endif; ?>
                  </p>
                </div>
              </div>
              <?php $t = strtotime($order->created); ?>
              <div class="form-group">
                <label class="col-sm-3 control-label">Ngày đặt hàng</label>
                <div class="col-sm-9">
                  <p class="form-control-static"><?php echo date('d-m-Y',$t); ?></p> <p>Lúc: <?php echo date('H:i:s',$t); ?></p>
                </div>
              </div>
            </div>
            <?php $details = ShopOrderDetail::model()->findAll(array('condition'=>'order_id = '.$order->id)); ?>
            <table class="table table-bordered">
            	<thead>
                	<tr>
                    	<th>STT</th>
                        <th>Mã SP</th>
                        <th>Tên SP</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <?php $total_price = 0; ?>
                 <tbody>
					<?php foreach($details as $i=>$item): ?>
                    <tr>
                        <td><?php echo $i+1; ?></td>
                        <td><?php echo $item->product_id; ?></td>
                        <td><?php echo $item->title; ?></td>
                        <td><?php echo Helper::onFormatPrice($item->price,'đ'); ?></td>
                        <td><?php echo $item->qty; ?></td>
                         <td><?php echo Helper::onFormatPrice($item->total_price,'đ'); ?></td>
                         <?php $total_price = $total_price + $item->total_price; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                	<tr>
                    	<td colspan="6" class="text-right">
                        <strong>Tổng tiền: </strong> <?php echo  Helper::onFormatPrice($total_price,'đ'); ?>
                        </td>
                    </tr>
                    <tr>
                    	<td colspan="6" class="text-right" style="color:red;">
                        	<strong>Phí giao hàng cập nhật khi xác nhận đơn hàng</strong>
                        </td>
                    </tr>
                </tfoot>
            </table>
           
        </div>
        <?php endif; ?>
    </div>
</div>