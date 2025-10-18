<div class="page-item order-success">
	<div class="page-header-order">
		<h2> <?php echo At::lang('Order completed!','ShopOrder'); ?></h2>
	</div>
    <div class="page-content-item">
    	<div class="page-content-order-success">
           <div class="msg-success-order">
           <p>
           <?php 
		   $msg =  Yii::app()->config->get('msgordersuccess'); 
		   echo nl2br($msg);
		   ?>
           </p>
            <hr />
			  <?php  Template::loadModule('qrcodeshow',false); ?>
           	<p class="back-home-order" style="color: #000;">
            Quý khách có thể kiểm tra đơn hàng theo số điện thoại đặt hàng tại đỉa chỉ sau: <strong><a href="<?php echo At::url('shoporder/managers'); ?>">KIỂM TRA ĐƠN HÀNG</a></strong>
            </p>
           	<p class="back-home-order">
            <a href="<?php echo Yii::app()->homeUrl; ?>" class="btn btn-success"><i class="fa fa-home"></i> Về trang chủ</a>
            </p>
           </div>
        </div>
	</div>
</div>
