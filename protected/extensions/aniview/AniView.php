<?php
/*
 * AniView widget class file.
 * @author Tran Anh
 * @link http://www.trananhit.com
 * Copyright (c) 2015
 
 
 $this->widget('ext.aniview.AniView');
 $this->widget('ext.aniview.AniView',array('target'=>'.aniview','config'=>array('animateThreshold'=>100,'scrollPollInterval'=>50)));
 
USE HTML Element
<style>
.fast {
    -vendor-animation-duration: 1s;
    -vendor-animation-delay: 0s;
}
.slow {
    -vendor-animation-duration: 3s;
    -vendor-animation-delay: 1s;
}
</style>
<div class="aniview fast" av-animation="fadeIn">
<div class="aniview slow" av-animation="fadeIn">

Default
<div class="aniview" av-animation="fadeIn">

 
 
 */
class AniView extends CWidget
{
	// @ string the id of the widget, since version 1.6
	public $id;
	// @ string the taget element on DOM
	public $target='.aniview';
	// @ array of config settings for AniView
	public $config=array();
	
	// function to init the widget
	public function init()
	{
		// if not informed will generate Yii defaut generated id, since version 1.6
		if(!isset($this->id))
			$this->id=$this->getId();
		// publish the required assets
		$this->publishAssets();
	}
	
	// function to run the widget
    public function run()
    {
		$config = CJavaScript::encode($this->config);
		Yii::app()->clientScript->registerScript($this->getId(), "
			$('$this->target').AniView($config);
		");
		Yii::app()->clientScript->registerCss('animationview','.fast {
				-vendor-animation-duration: 1s;
				-vendor-animation-delay: 0s;
			}
			.slow {
				-vendor-animation-duration: 3s;
				-vendor-animation-delay: 1s;
			}
			.reallyslow {
				-vendor-animation-duration: 6s;
				-vendor-animation-delay: 3s;
			}');
	}
	
	// function to publish and register assets on page 
	public function publishAssets()
	{
		$assets = dirname(__FILE__).'/assets';
		$baseUrl = Yii::app()->assetManager->publish($assets);
		if(is_dir($assets)){
			Yii::app()->clientScript->registerCoreScript('jquery');
			Yii::app()->clientScript->registerScriptFile($baseUrl . '/jquery.aniview.min.js', CClientScript::POS_HEAD);
			Yii::app()->clientScript->registerCssFile($baseUrl . '/animate.min.css');
		} else {
			throw new Exception('AniView - Error: Couldn\'t find assets to publish.');
		}
	}
}