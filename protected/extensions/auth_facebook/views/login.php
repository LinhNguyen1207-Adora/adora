<?php 
$params = At::param();
$atauth_provider = $params['atauth'];
?>
<?php if(empty($atauth_provider['facebook']['client_id'])): ?>
<div class="no-app-id-provider">
	<span><?php echo At::lang('You must provider app_id for facebook auth','User'); ?><br /><?php echo At::lang('Register your app here','User'); ?>: https://developers.facebook.com/apps/</span>
</div>
<?php else: ?>
<?php if(Yii::app()->user->isGuest): ?>
<a id="<?php echo $this->fbLoginButtonId; ?>" style="cursor:pointer;">
    <img src="<?php echo $this->path; ?>/btn_fb_login.png" title="<?php echo $this->facebookButtonTitle; ?>" alt="<?php echo $this->facebookButtonTitle; ?>" />
    </a>
<?php endif; ?>
<?php endif; ?>
