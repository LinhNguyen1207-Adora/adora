

<div class="page-item checkmyorder">

	<div class="page-header">

		<h2><i class="fa fa-shopping-cart"></i> <?php echo $this->pageTitle;?> </h2>

	</div>

	<div class="page-content-item">

    <?php if(count($orders)==0): ?>

    	<?php echo CHtml::beginForm(); ?>

        <div class="alert alert-danger">

        Hãy nhập số <strong>điện thoại</strong> đã đặt hàng để kiểm tra <strong>trạng thái đơn hàng</strong> của bạn.

        </div>

          <div class="form-horizontal">

                <div class="form-group">

                  <label  class="col-sm-3 control-label">Điện thoại đặt hàng</label>

                  <div class="col-sm-9">

                    <input type="text" name="ophone" class="form-control" placeholder="0901234568" required />

                  </div>

                </div>

                <div class="form-group">

                    <div class="text-center">

                      <button type="submit" class="btn btn-primary btn-lg">Kiểm tra đơn hàng</button>

                    </div>

                </div>

            </div>  

        <?php echo CHtml::endForm(); ?>

        <?php else: ?>



        <div class="reportOrer">

        	<?php foreach($orders as $i=>$order): ?>

            <table class="table table-hover table-bordered">

            	<thead>

                	<tr>

                    	<th>Mã ĐH</th>

                        <th>Trạng Thái</th>

                        <th>Liên hệ</th>

                        <th>Ngày Mua</th>

                    </tr>

                    <tr>

                    	<td><?php echo $order->id; ?></td>

                        <td><?php if($order->state == 0): ?>

                    <span class="btn btn-danger btn-xs">Chưa duyệt</span>

                    <?php elseif($order->state == 1): ?>

                    <span class="btn btn-success btn-xs">Đã duyệt</span>

                    <?php elseif($order->state == 2): ?>

                    <span class="btn btn-success btn-xs">Giao thành công</span>

                    <?php elseif($order->state == -11): ?>

                    <span class="btn btn-danger btn-xs">Đã hủy đơn hàng</span>

                    <?php endif; ?></td>

                        <td>

						<p><?php echo $order->fullname; ?></p>

						<?php echo $order->phone; ?></td>

                        <td><?php $t = strtotime($order->created); ?> <p><?php echo date('d-m-Y',$t); ?></p> <p>Lúc: <?php echo date('H:i:s',$t); ?></p></td>

                    </tr>

                </thead>

                <tbody>

                	<tr>

                    	<td colspan="4">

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

                                        <td><a href="<?php echo $item->link; ?>" target="_blank"><?php echo $item->title; ?></a>
										<div class="listpriceproduct">
						   <?php if(!empty($item->color)):?>
						   <div><?php echo $item->color; ?></div>
						   <?php endif; ?>
						   <?php if(!empty($item->size)):?>
						   <div><?php echo $item->size; ?></div>
						   <?php endif; ?>
                       </div>
										</td>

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

                                        <strong>Tổng tiền hàng: </strong> <?php echo  Helper::onFormatPrice($total_price,'đ'); ?>

                                        </td>

                                    </tr>

                                    <tr>

                                        <td colspan="6" class="text-right" style="color:red;">

                                            <strong>Phí giao hàng cập nhật khi xác nhận đơn hàng</strong>

                                        </td>

                                    </tr>

                                </tfoot>

                            </table>

                        

                        </td>

                    </tr>

                </tbody>

            </table>

            <hr>

            <?php endforeach; ?>

        </div>

        <?php endif; ?>

    </div>

	 <?php  Template::loadModule('qrcodeshow',false); ?>

</div>