<?php

class Notify extends CWidget
{
	/**
	 * @property array the keys for which to get flash messages.
	 */
	public $keys = array('toast','info','success','danger','warning','error');
	/**
	 * @property array the html options.
	 */
	public $htmlOptions=array();

	/**
	 * Runs the widget.
	 */
	public function run()
	{
		$id=$this->getId();

		if (isset($this->htmlOptions['id']))
			$id = $this->htmlOptions['id'];
		else
			$this->htmlOptions['id']=$id;

		if(is_string($this->keys))
			$this->keys=array($this->keys);

		$markup='';
		foreach($this->keys as $key)
		{
			if(Yii::app()->user->hasFlash($key))
			{
				/* $markup.=strtr($this->template,array(
					'{key}'=>($key=='error')?$key.' alert-danger':$key,
					'{message}'=>Yii::app()->user->getFlash($key),
				)); */
				
				$alert = array(
						'type'=>$key,
						'animation'=>true,
						'animationType'=>'drop',
						'delay'=> 30000,
						'close'=>true
				);
				
				$markup .='$.notify('.CJavaScript::encode(Yii::app()->user->getFlash($key)).','.CJavaScript::encode($alert).');';
			}
		}

		if($markup!=='')
		{
			$this->publishAssets();
			/* echo CHtml::openTag('div',$this->htmlOptions);
			echo $markup;
			echo CHtml::closeTag('div'); */
			Yii::app()->clientScript->registerScript(__CLASS__.'#'.$id,$markup,CClientScript::POS_READY);			
			
		}

	}
	
	// function to publish and register assets on page 
	public function publishAssets()
	{
		$assets = dirname(__FILE__).'/assets';
		$baseUrl = Yii::app()->assetManager->publish($assets);
		if(is_dir($assets)){
			Yii::app()->clientScript->registerCoreScript('jquery');
			Yii::app()->clientScript->registerScriptFile($baseUrl . '/js/notify.js', CClientScript::POS_END);
		//	Yii::app()->clientScript->registerScriptFile($baseUrl . '/js/prettify.js', CClientScript::POS_END);
			Yii::app()->clientScript->registerCssFile($baseUrl . '/css/notify.css');
		//	Yii::app()->clientScript->registerCssFile($baseUrl . '/css/prettify.css');
		} else {
			throw new Exception('Scrolla Animation - Error: Couldn\'t find assets to publish.');
		}
	}
}