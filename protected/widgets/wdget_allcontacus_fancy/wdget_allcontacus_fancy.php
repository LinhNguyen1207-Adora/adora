<?php
class wdget_allcontacus_fancy extends LightModule
{
	public function init()
	{
		parent::init();
	}
	
	protected function renderContent()
	{
		
		$params = $this->params;
		$typesupport = (int)$params->get('typesupport',0);
		if($typesupport==0)
		{
			$assets = dirname(__FILE__).'/assets';
			$baseUrl = Yii::app()->assetManager->publish($assets);
			if(is_dir($assets)){
				Yii::app()->clientScript->registerScriptFile($baseUrl . '/arcontactus.js', CClientScript::POS_END);
				Yii::app()->clientScript->registerCssFile($baseUrl . '/arcontactus.css');
			}
		}
		$arCuMessages       = array_filter(explode("\r\n",$params->get('arCuMessages','')),'trim');
		$fbmessenger       = array_filter(explode("\r\n",$params->get('fbmessenger','')),'trim');
		$chatzalo       = array_filter(explode("\r\n",$params->get('chatzalo','')),'trim');
		$chatviber       = array_filter(explode("\r\n",$params->get('chatviber','')),'trim');
		$callhotline       = array_filter(explode("\r\n",$params->get('callhotline','')),'trim');
		$sendemail       = array_filter(explode("\r\n",$params->get('sendemail','')),'trim');
		$skypechat       = array_filter(explode("\r\n",$params->get('skypechat','')),'trim');
		
		$themecolor       = $params->get('themecolor','#3EB891');
		$allctalign       = $params->get('allctalign','right');
		
		$arrData = array('arCuMessages'=>$arCuMessages,'fbmessenger'=>$fbmessenger, 'chatzalo'=>$chatzalo,'callhotline'=>$callhotline,'sendemail'=>$sendemail,'skypechat'=>$skypechat,'chatviber'=>$chatviber,'themecolor'=>$themecolor,'allctalign'=>$allctalign);
		if($typesupport == 1){
			$this->render('vertical',$arrData);
		}else{
			$this->render('default',$arrData);
		}
	
	}
}