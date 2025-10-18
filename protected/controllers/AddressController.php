<?php

class AddressController extends Controller
{
	public function actionIndex()
	{
		$this->redirect(Yii::app()->homeUrl);
	}
	
	//load all district with id province
	public function actionLoaddistrict()
	{
		if( Yii::app()->request->isAjaxRequest && isset($_GET['ajax']) && $_GET['ajax']==1) {
			$provinceid = (int)Yii::app()->request->getQuery('id');
			$districts = Address::getDistricts($provinceid);
			$html = '<option value="0">'.At::lang('[-- Select district --]').'</option>';
			foreach($districts as $key=>$value){
				$html .='<option value="'.$key.'">'.$value.'</option>';
			}
			echo CJSON::encode($html);
			Yii::app()->end();
		}else{
			throw new CHttpException(400,At::lang('Error, Required load district with call XMLHttpRequest AJAX'));
		}
	}
	//load all ward with id district
	public function actionLoadward()
	{
		if( Yii::app()->request->isAjaxRequest && isset($_GET['ajax']) && $_GET['ajax']==1) {
			$districtid = (int)Yii::app()->request->getQuery('id');
			$wards = Address::getChildrens($districtid);
			$html = '<option value="0">'.At::lang('[-- Select ward --]').'</option>';
			foreach($wards as $key=>$value){
				$html .='<option value="'.$key.'">'.$value.'</option>';
			}
			echo CJSON::encode($html);
			Yii::app()->end();
		}else{
			throw new CHttpException(400,At::lang('Error, Required load ward with call XMLHttpRequest AJAX'));
		}
	}

}