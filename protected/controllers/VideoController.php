<?php

class VideoController extends Controller
{
	public function actionIndex()
	{
		$menuParams = $this->menuParams;
		
		$page_title = $menuParams->get('pagetitle','');
		
	  	if(!empty($page_title)){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
		
		$criteria=new CDbCriteria(array(
			'condition'=>'state=1',
			'order'=>'id DESC',
		));
	
		$dataProvider=new CActiveDataProvider('Video', array(
			'pagination'=>array(
				'pageSize'=>(int)$menuParams->get('limit',Yii::app()->params['pageSize']),
			),
			'criteria'=>$criteria,
		));

		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}
	
	public function actionCategory()
	{
		$menuParams = $this->menuParams;
		
		$page_title = $menuParams->get('pagetitle','');
		
	  	if(!empty($page_title)){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
		$id = (int)$menuParams->get('catid');
		
		$criteria=new CDbCriteria(array(
			'condition'=>'state=1',
			'order'=>'id DESC',
		));
		$criteria->compare('catid',$id,true);
		
		$dataProvider=new CActiveDataProvider('Video', array(
			'pagination'=>array(
				'pageSize'=>(int)$menuParams->get('limit',Yii::app()->params['pageSize']),
			),
			'criteria'=>$criteria,
		));

		$this->render('category',array(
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
}