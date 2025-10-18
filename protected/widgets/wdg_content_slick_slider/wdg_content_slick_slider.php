<?php
class wdg_content_slick_slider extends LightModule
{
	public function init()
	{
		parent::init();
	}
	
	protected function renderContent()
	{
		Yii::app()->clientScript->registerCssFile(BASE_URL.'/media/slick/slick.css');
		Yii::app()->clientScript->registerCssFile(BASE_URL.'/media/slick/slick-theme.css');
		Yii::app()->clientScript->registerScriptFile(BASE_URL.'/media/slick/slick.min.js',  CClientScript::POS_END );
		$catid = (int)$this->params->get('catid',0);
		$wordcount = 	$this->params->get('wordcount',10);
		$width_thumb = 	$this->params->get('width_thumb','100px');
		$height_thumb = 	$this->params->get('height_thumb','100px');
		$models = Content::model()->findAll(array('condition'=>'catid = '.$catid.' AND state = 1','order'=>'id desc','limit'=>$this->params->get('limit',10)));
		
		$params=$this->params;
		$dotsshow = (int)$params->get('dotsshow',0);
		$arrowsshow = (int)$params->get('arrowsshow',0);
		$autoplay = (int)$params->get('autoplay',0);
		$slideamination = (int)$params->get('slideamination',0);
		$showitemtitle = (int)$params->get('showitemtitle',0);
		$breakpoint1024 = (int)$params->get('breakpoint1024',3);
		$breakpoint800 = (int)$params->get('breakpoint800',2);
		$breakpoint600 = (int)$params->get('breakpoint600',2);
		$breakpoint480 = (int)$params->get('breakpoint480',1);
		
		
		$slick_options = array(
			'dots'=>($dotsshow==1)?true:false,
			'infinite'=>true,
			'arrows'=>($arrowsshow==1)?true:false,
			'slidesToShow'=>(int)$params->get('slidesToShow',1),
			'slidesToScroll'=>(int)$params->get('slidesToScroll',1),
			'touchMove'=>true,
			'autoplay'=>($autoplay==1)?true:false,
			'pauseOnHover'=>false,
			'fade'=>($slideamination==1)?true:false,
			'autoplaySpeed'=>(int)$params->get('autoplaySpeed',2000),
			'speed'=>(int)$params->get('speed',300),
			'responsive'=>array(
				array('breakpoint'=>1024,'settings'=>array('slidesToShow'=>$breakpoint1024)),
				array('breakpoint'=>800,'settings'=>array('slidesToShow'=>$breakpoint800)),
				array('breakpoint'=>600,'settings'=>array('slidesToShow'=>$breakpoint600)),
				array('breakpoint'=>480,'settings'=>array('slidesToShow'=>$breakpoint480)),
			)
		);
		
		
		Yii::app()->clientScript->registerScript('stick'.$this->id,'
				$("#contentslider'.$this->id.'").slick('.CJavaScript::encode($slick_options).');
			');
			
			
		$this->render('default',array('models'=>$models,'wordcount'=>$wordcount,'width_thumb'=>$width_thumb,'height_thumb'=>$height_thumb));
	}
}