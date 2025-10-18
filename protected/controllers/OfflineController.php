<?php

class OfflineController extends CController
{
	public $layout='//layouts/offline';
	public function init()
	{
		Yii::app()->theme = 'offline';
	}
	public function actionIndex()
	{
		
		$this->render('offline');
	}
	
	public function actionNosupport(){
		$this->render('nosupport');
	}
}