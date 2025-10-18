<?php
/*
 * scrolla_animation widget class file.
 * @author Tran Anh
 * @link http://www.trananhit.com
 * Copyright (c) 2015
 
 
 $this->widget('ext.scrolla_animation.ScrollaAnimation');
 $this->widget('ext.scrolla_animation.ScrollaAnimation',array('target'=>'.animate','config'=>array('mobile'=>false,'once'=>false)));
 
USE HTML Element

$('.animate').scrolla();
Example:

<div class="animate" data-animate="bounceIn" data-duration="1.0s" data-delay="0.2s" data-offset="100">
Params:
$('.animate').scrolla({
	mobile: false
});
 
 */
class ScrollaAnimation extends CWidget
{
	// @ string the id of the widget, since version 1.6
	public $id;
	// @ string the taget element on DOM
	public $target='.animate';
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
			$('$this->target').scrolla($config);
		");
		Yii::app()->clientScript->registerCss('scrolla_animationview','');
	}
	
	// function to publish and register assets on page 
	public function publishAssets()
	{
		$assets = dirname(__FILE__).'/assets';
		$baseUrl = Yii::app()->assetManager->publish($assets);
		if(is_dir($assets)){
			Yii::app()->clientScript->registerCoreScript('jquery');
			Yii::app()->clientScript->registerScriptFile($baseUrl . '/scrolla.jquery.min.js', CClientScript::POS_END);
			Yii::app()->clientScript->registerCssFile($baseUrl . '/animate.min.css');
		} else {
			throw new Exception('Scrolla Animation - Error: Couldn\'t find assets to publish.');
		}
	}
}