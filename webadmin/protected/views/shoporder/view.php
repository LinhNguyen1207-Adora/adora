<?php 
$this->breadcrumbs=array(
	'Shop Orders'=>array('admin'),
	'Manage',
);
?>
<!--  FORM -->
<?php echo CHtml::beginForm(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="box border">
                    <div class="box-title">
                        <h4><i class="fa fa-bars"></i> <?php echo $this->pageTitle; ?></h4>
                    </div>
                    <div class="box-body">
                        <div class="row">
                              <div class="dataTables_header clearfix">
                              <div class="col-md-12">
                                  <p class="btn-toolbar">
                                      <a class="btn btn-danger" href="<?php echo $this->createUrl('admin'); ?>"><i class="fa fa-reply"></i> DS đơn hàng</a>
                                  </p>
                                </div>
                            </div>
                        </div>
                        <div class="content">
                        	<table class="table table-hover">
                            	<thead>
                                	<tr>
                                    	<th width="80">
                                       	 Hình ảnh
                                        </th>
                                        <th>
                                       	 Sản phẩm
                                        </th>
                                        <th>
                                         Đơn giá
                                        </th>
                                        <th>
                                        Số lượng
                                        </th>
                                        <th>
                                        Tổng giá
                                        </th>
                                        <th>
                                        	
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php 
								$total_price = 0;
								foreach($details as $detail): ?>
                                	<tr>
                                    	<td>
                                       	 <img src="<?php echo ROOT_URL.'data/thumb/'.$detail->image; ?>" style="width:60px; height:60px;" />
                                        </td>
                                        <td>
                                       	 <a href="<?php echo $detail->link ?>" target="_blank"><?php echo $detail->title; ?></a>
											<div class="listpriceproduct">
											   <?php if(!empty($detail->color)):?>
											   <div><?php echo $detail->color; ?></div>
											   <?php endif; ?>
											   <?php if(!empty($detail->size)):?>
											   <div><?php echo $detail->size; ?></div>
											   <?php endif; ?>
										   </div>
                                        </td>
                                        <td>
                                         <?php echo Helper::onFormatPrice($detail->price,''); ?>
                                        </td>
                                        <td>
                                        	<input type="text" name="detail[<?php echo $detail->id; ?>]" value="<?php echo $detail->qty; ?>" size="5" />
                                        </td>
                                        <td>
                                        <?php echo Helper::onFormatPrice($detail->total_price,''); 
										$total_price +=$detail->total_price;
										?>
                                        </td>
                                        <td>
                                         <a class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                	<tr>
                                    	<td colspan="6" class="text-right">
                                        	<strong>Tổng tiền:</strong> <?php echo Helper::onFormatPrice($total_price,''); ?>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                	<tr>
                                    	<td colspan="7" class="text-right">
                                        	<button type="submit" class="btn btn-warning">Cập nhật lại số lượng</button>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        	
                        </div>
                    </div>
                </div>
    </div>
</div>
<?php echo CHtml::endForm(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="box border">
                    <div class="box-body">
<?php $this->renderPartial('_form', array('model'=>$model)); ?>
                    </div>
                </div>
    </div>
</div>
<!-- / FORM -->   