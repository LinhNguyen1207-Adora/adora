<?php 
$params = At::param();
$atauth_provider = $params['atauth'];
?>
<?php if(empty($atauth_provider['google_oauth']['client_id'])): ?>
<div class="no-client-id-provider">
	<span><?php echo At::lang('You must provider client_id for google auth 2.0','User'); ?><br /><?php echo At::lang('Register your app here','User'); ?>: https://code.google.com/apis/console/</span>
</div>
<?php else: ?>
	<?php if(Yii::app()->user->isGuest): ?>
    <span id="<?php echo $this->googleLoginButtonId; ?>">
      <span class="g-signin"
		data-width="wide"
        data-height="tall"
        data-callback="signinPlusCallback"
        data-clientid="<?php echo $atauth_provider['google_oauth']['client_id'];  ?>"
        data-cookiepolicy="single_host_origin"
        data-requestvisibleactions="http://schema.org/AddAction"
        data-scope="<?php echo $this->plusPermissions; ?>">
      </span>
    </span>
    <?php endif; ?>
<?php endif; ?>