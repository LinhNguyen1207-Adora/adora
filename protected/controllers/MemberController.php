<?php

class MemberController extends Controller
{
	public $layout = 'member';
	public function actionIndex()
	{
		Helper::checkLogin();
		$this->pageTitle = 'Quản lý trang cá nhân';
		
		
		$criteria=new CDbCriteria;
		$criteria->alias = 't';
		$criteria->select = 't.*';
		//$criteria->compare('t.affid',Yii::app()->user->id);
		$criteria->condition = 'WEEKOFYEAR(t.created) = WEEKOFYEAR(NOW()) AND t.affid = '.Yii::app()->user->id;
		$criteria->order = 't.created DESC';
		
		$dataProvider=new CActiveDataProvider('ShopOrderDetail', array(
			'pagination'=>array(
				'pageSize'=>20,
			),
			'criteria'=>$criteria,
		));
		
		
		
		
		$this->render('index',array(
        	'dataProvider'=>$dataProvider,
        ));
	}
	
	//profile
	public function actionprofile()
	{
		Helper::checkLogin();
		$this->pageTitle = 'Thông tin';
		
		if (Yii::app()->user->isGuest) {
			  $this->redirect(Yii::app()->homeUrl);
		 }
		$model = User::model()->findByPk(Yii::app()->user->id);
		if(!$model)
			$this->redirect(Yii::app()->homeUrl);
			
		$this->render('profile',array('model'=>$model));
	}
	
	//bankinfo
	public function actionbankinfo()
	{
		Helper::checkLogin();
		$this->pageTitle = 'Thông tin thanh toán';
		
		
			
		$this->render('bankinfo',array());
	}
	
	//conversion
	public function actionConversion()
	{
		Helper::checkLogin();
		$this->pageTitle = 'Lợi nhuận';
		
		
		$criteria=new CDbCriteria;
		$criteria->alias = 't';
		$criteria->select = 't.*,t2.state AS order_status';
		$criteria->compare('t.affid',Yii::app()->user->id);
		$criteria->order = 't.created DESC';
		$criteria->join = 'LEFT JOIN {{shop_order}} as t2 ON t.order_id = t2.id';
		
		$dataProvider=new CActiveDataProvider('ShopOrderDetail', array(
			'pagination'=>array(
				'pageSize'=>20,
			),
			'criteria'=>$criteria,
		));
		
		
    
		$this->render('conversion',array(
        	'dataProvider'=>$dataProvider,
        ));
		
		
	}
	// Uncomment the following methods and override them if needed
	/*
	public function filters()
	{
		// return the filter configuration for this controller, e.g.:
		return array(
			'inlineFilterName',
			array(
				'class'=>'path.to.FilterClass',
				'propertyName'=>'propertyValue',
			),
		);
	}

	public function actions()
	{
		// return external action classes, e.g.:
		return array(
			'action1'=>'path.to.ActionClass',
			'action2'=>array(
				'class'=>'path.to.AnotherActionClass',
				'propertyName'=>'propertyValue',
			),
		);
	}
	*/
	
	public function actionProducts()
	{
		Helper::checkLogin();
		
		$this->pageTitle = 'Sản phẩm đang bán';
		
		$model=new ShopProduct('search');
	//	$model->unsetAttributes();  // clear any default values
		if(isset($_GET['ShopProduct']))
			$model->attributes=$_GET['ShopProduct'];

		$this->render('products',array(
			'model'=>$model,
		));
		
	}
	
	//link share for affiliate
	public function sharelinkaffiliate($data,$row)
	{
		$html = '<div class="affshare">';
		$url = $data->url_affiliate;
		$html .='<a href="https://www.facebook.com/sharer/sharer.php?u='.$url.'&amp;t='.$data->title.'" target="_blank"><img src="'.ROOT_URL.'/media/sharefb.png" /></a>';
	//	$html .='<a><img src="'.ROOT_URL.'/media/icons/icon-gplus-64.png" /></a>';
	//	$html .='<a><img src="'.ROOT_URL.'/media/icons/icon-linked-64.png" /></a>';
		$html .= '</div>';
		return $html;
	}
	
	public function inputlinkaffiliate($data,$row)
	{
		$html = '<div class="mbinputlink">';
		$url = $data->url_affiliate;
		$html .='<div class="input-group"><input type="text" value="'.$url.'" class="form-control" /><div onClick="copyToClipboard(\''.$url.'\');" class="input-group-addon"><i class="fa fa-copy"></i></div></div>';
		$html .= '</div>';
		return $html;
	}
}