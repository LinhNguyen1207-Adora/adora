<?php
/* @var $this AdminController */
$this->breadcrumbs=array(
	At::cf()->get('sitename'),
);
Yii::app()->counter->refresh();
$online = Yii::app()->counter->getOnline();
$today = Yii::app()->counter->getToday();
$yesterday = Yii::app()->counter->getYesterday();
$total_visit = Yii::app()->counter->getTotal();
?>
<div class="row">
	<div class="col-sm-3">
       <div class="dashbox panel panel-default">
          <div class="panel-body">
             <div class="panel-left blue">
                  <i class="fa fa-laptop fa-3x"></i>
             </div>
             <div class="panel-right">
                  <div class="number"><?php echo $online; ?></div>
                  <div class="title"><?php echo At::lang('Online'); ?></div>
             </div>
          </div>
       </div>
    </div>
    <div class="col-sm-3">
       <div class="dashbox panel panel-default">
          <div class="panel-body">
             <div class="panel-left red tip"  data-original-title="<?php echo At::lang('All today visitors'); ?>">
                  <i class="fa fa-exclamation-circle fa-3x"></i>
             </div>
             <div class="panel-right">
                  <div class="number"><?php echo $today; ?></div>
                  <div class="title "><?php echo At::lang('Today Visitors'); ?></div>
             </div>
          </div>
       </div>
    </div>
    <div class="col-sm-3">
       <div class="dashbox panel panel-default">
          <div class="panel-body">
             <div class="panel-left blue">
                  <i class="fa fa-sun-o fa-3x"></i>
             </div>
             <div class="panel-right">
                  <div class="number"><?php echo $yesterday; ?></div>
                  <div class="title"><?php echo At::lang('Yesterday'); ?></div>
             </div>
          </div>
       </div>
    </div>
    <div class="col-sm-3">
       <div class="dashbox panel panel-default">
          <div class="panel-body">
             <div class="panel-left red">
                  <i class="fa fa-fire fa-3x"></i>
             </div>
             <div class="panel-right">
                  <div class="number"><?php echo $total_visit; ?></div>
                  <div class="title"><?php echo At::lang('All Visitor'); ?></div>
             </div>
          </div>
       </div>
    </div>
</div>
<div class="row">
  <div class="col-sm-12">
  	<div class="box border primary">
    	<div class="box-title">
        	<h4><i class="fa fa-shopping-cart"></i> Danh sách đơn hàng hôm nay</h4>
        </div>
        <div class="box-body">
<?php 
$criteria=new CDbCriteria;
$criteria->condition = 'DATE(created) = CURDATE()';
$criteria->order = 'id DESC';
$orders = ShopOrder::model()->findAll($criteria);
?>        
        	<table class="table table-striped table-bordered table-hover">
                 <thead>
                    <tr>
                       <th>STT</th>
                       <th>Mã ĐH</th>
                       <th>Khách hàng</th>
                       <th>Điện thoại</th>
                       <th>Email</th>
                       <th>Tổng SP</th>
                       <th>Tổng tiền</th>
                       <th>Trạng thái</th>
                       <th>Ghi chú</th>
                       <th>Thời gian</th>
                    </tr>
                 </thead>
                 <tbody>
                <?php foreach($orders as $i=>$order): ?>
                <tr>
                	<td><?php echo $i+1; ?></td>
                    <td><a href="<?php echo At::url('shoporder/view',array('id'=>$order->id)); ?>"><?php echo $order->id; ?></a></td>
                    <td><?php echo $order->fullname; ?></td>
                    <td><?php echo $order->phone; ?></td>
                    <td><?php echo $order->email; ?></td>
                    <td><?php echo $order->total_qty; ?></td>
                    <td><?php echo Helper::onFormatPrice($order->total_price,'đ'); ?></td>
                    <td>
                    <?php if($order->state == 0): ?>
                    <span class="btn btn-danger btn-xs">Chưa Duyệt</span>
                    <?php elseif($order->state == 1): ?>
                    <span class="btn btn-success btn-xs">Đã Duyệt</span>
                    <?php elseif($order->state == 3): ?>
                    <span class="btn btn-info btn-xs">Tạm hoãn</span>
                     <?php elseif($order->state == 7): ?>
                    <span class="btn btn-default btn-xs">Đã hủy</span>
                    <?php else: ?>
                    <?php echo $order->state; ?>
                    <?php endif; ?>
                    </td>
                    <td><?php echo $order->note; ?></td>
                    <td><?php echo $order->created; ?></td>
                </tr>
                <?php endforeach; ?>
                 </tbody>
            </table>
        </div>
    </div>
      
  </div>
</div>
<div class="row">
  <div class="col-sm-6">
  	<div class="box border primary">
    	<div class="box-title">
        	<h4><i class="fa fa-book"></i> <a style="color:#fff;" href="<?php echo At::url('registerinfo/admin'); ?>">Đăng ký hỏi đáp</a></h4>
        </div>
        <div class="box-body">
        <?php 
		$realsupports = Registerinfos::model()->findAll(array('order'=>'id desc','limit'=>5));
		 ?>
        	<table class="table table-striped table-bordered table-hover">
                     <thead>
                        <tr>
                           <th><i class="fa fa-edit"></i> Tên</th>
                           <th>Nội dung</th>
						   <th>Điện thoại</th>
                           <th>Link</th>
                           <th>TT</th>
                           <th>Ngày</th>
                        </tr>
                     </thead>
                     <tbody>
                     <?php foreach($realsupports as $sp): ?>
                        <tr>
                           <td><a href="<?php echo At::url('registerinfo/update',array('id'=>$sp->id)); ?>"><?php echo $sp->name; ?></a></td>
                           <td><?php echo $sp->content; ?></td>
						   <td><?php echo $sp->phone; ?></td>
                           <td><a target="_blank" href="<?php echo $sp->website; ?>">Web</a></td>
                           <td ><span class="label label-<?php echo ($sp->state==1)?'success':'danger'; ?> label-sm"><?php echo Helper::Published($sp->state); ?></span></td>
                           <td style="white-space:nowrap;"><?php echo $sp->created; ?></td>
                        </tr>
                       <?php endforeach; ?>
                     </tbody>
                </table>
        </div>
    </div>
      
  </div>
  <div class="col-sm-6">
<?php 
$command = Yii::app()->db->createCommand();
$command->select('t2.title, t2.id, COUNT(t.product_id) AS xem');
$command->from('{{shop_product_history}} as t');
$command->leftJoin('{{shop_products}} as t2','t.product_id = t2.id');
$command->where(' YEAR(t.time) = YEAR(NOW()) AND MONTH(t.time) = MONTH(NOW()) AND DAY(t.time) = DAY(NOW())');
$command->group('t.product_id');
$command->order = 'xem DESC';
$all_today = $command->queryAll();
 ?>
  	<div class="box border info">
    	<div class="box-title">
        	<h4><i class="fa fa-eye"></i> Sản phẩm xem trong ngày (<strong><?php echo count($all_today); ?></strong>)</h4>
        </div>
        <div class="box-body" style="    height: 300px;  overflow-y: scroll;">
      
        	<table class="table table-striped table-bordered table-hover">
                     <thead>
                        <tr>
                        	<th>STT</th>
                           <th style="white-space:nowrap">Tên SP</th>
                           <th>Xem</th>
                           <th>ID</th>
                        </tr>
                     </thead>
                     <tbody>
                     <?php foreach($all_today as $i=>$row): ?>
                        <tr>
                        	<td><?php echo $i+1; ?></td>
                           <td><a href="<?php echo At::url('shopproduct/update',array('id'=>$row['id'])); ?>"><?php echo $row['title']; ?></a></td>
                           <td><?php echo $row['xem']; ?></td>
                           <td><?php echo $row['id']; ?></td>
                        </tr>
                       <?php endforeach; ?>
                     </tbody>
                </table>
        </div>
    </div>
      
  </div>
</div>