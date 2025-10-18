<?php
//google client:plusone login
class auth_google extends CWidget{

    public $status = true;
    public $cookie = true;
    public $xfbml  = true;
    public $oauth  = true;
    public $userSession;
    public $googleButtonTitle = "Đăng nhập bằng Google Plus";
    public $googleLoginButtonId     = "gplus_login_button_id";
    public $googlelogoutButtonId      = "gplus_logout_button_id";
    public $googleLoginUrl    = "user/googlelogin";
    public $plusPermissions = "https://www.googleapis.com/auth/plus.login https://www.googleapis.com/auth/plus.me https://www.googleapis.com/auth/userinfo.email https://www.googleapis.com/auth/userinfo.profile";
    public $path = '';
	
    /**
    * Run Widget
    */
    public function run()
    {
		$assetsPath = dirname(__FILE__). '/assets';
		$assetsUrl = Yii::app()->assetManager->publish($assetsPath, false, -1, YII_DEBUG);
		$this->path = $assetsUrl;
		
        $this->googleLoginUrl     = Yii::app()->createAbsoluteUrl($this->googleLoginUrl);
        $this->userSession          = Yii::app()->session->sessionID;
		$this->renderJavascript();
        $this->render('login');
    }
	/**
    * Render necessary google plus  javascript
    */
    private function renderJavascript()
    {
$script=<<<EOL
(function(){var a=document.createElement("script");a.type="text/javascript";a.async=!0;a.src="https://apis.google.com/js/client:plusone.js";var b=document.getElementsByTagName("script")[0];b.parentNode.insertBefore(a,b)})();
function signinPlusCallback(authResult) {
	if(authResult['access_token'] && authResult['code']) {
		$.ajax({
		  type: 'GET',
		  url: '{$this->googleLoginUrl}',
		  dataType:'json',
		  data:{'code':authResult['code'],'session':'{$this->userSession}'},
		  success: function(result) {
			 if(result.error==0){
				 location.reload();
			 }else{
				 alert(result.message);
			 }
		  }
		});
	} else if (authResult['error']) {
		console.log('There was an error: ' + authResult['error']);
	}
}
EOL;
        Yii::app()->clientScript->registerScript('gogleplusone_callback',$script,  CClientScript::POS_END );
	}
    
}
