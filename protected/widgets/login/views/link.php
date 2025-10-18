<div class="modlogin_user">
	<?php  if($isguest): ?>
    <ul class="list-inline list-unstyled mb-0">
		<li class="list-inline-item mr-0 visible-xs">
            <a href="<?php echo At::url('shoporder/managers'); ?>" class="act_member">KT đơn hàng</a>
        </li>
        <li class="list-inline-item mr-0">
            <a href="<?php echo At::url('user/login'); ?>" class="act_member">Đăng Nhập</a>
        </li> 
        <li class="list-inline-item mr-0">
            <a href="<?php echo At::url('user/register'); ?>" class="act_member">Đăng Ký</a>
        </li>
		 
    </ul>
	<?php else: ?>
	<ul class="list-inline user-list-action">
		<li class="list-inline-item mr-0 visible-xs">
            <a href="<?php echo At::url('shoporder/managers'); ?>" class="act_member">KT đơn hàng</a>
        </li>
    	<li><a><span>Xin chào: </span><strong><?php echo Yii::app()->user->name; ?></strong></a></li>
    	<?php /* <li class="user-profile">
        	<i class="fa fa-user"></i> <a href="<?php echo At::url('user/profile'); ?>"><?php echo At::lang('My profile','User'); ?></a>
        </li> */ ?>
        <li class="user-logout-act">
        	<a href="<?php echo At::url('user/logout'); ?>">Thoát</a>
        </li>
    </ul>
<?php endif; ?>
</div>