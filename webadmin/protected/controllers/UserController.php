<?php

class UserController extends Controller
{
	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl', // perform access control for CRUD operations
			'postOnly + delete', // we only allow deletion via POST request
			'rights',
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	/* public function accessRules()
	{
		return array(
			array('allow',  // allow all users to perform 'index' and 'view' actions
				'actions'=>array('index','view'),
				'users'=>array('*'),
			),
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions'=>array('create','update'),
				'users'=>array('@'),
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions'=>array('admin','delete'),
				'users'=>array('admin'),
			),
			array('deny',  // deny all users
				'users'=>array('*'),
			),
		);
	} */

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
		$this->pageTitle = At::lang('Create User','User');
		$model=new User;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['User']))
		{
			$model->attributes=$_POST['User'];
			if($model->save())
				$this->redirect(array('admin'));
		}

		$this->render('create',array(
			'model'=>$model,
		));
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
		$model=$this->loadModel($id);
		$old_pass = $model->password;
		$this->pageTitle = At::lang('Update user').' : '.$model->name;
		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['User']))
		{
			$model->attributes=$_POST['User'];
			if($model->password != $old_pass)
				$model->password = $model->hashPassword($model->password);
				
			if($model->save())
				$this->redirect(array('admin'));
		}

		$this->render('update',array(
			'model'=>$model,
		));
	}
	
	//apply user
	public function actionApply($id)
	{
		$model=$this->loadModel($id);
		$old_pass = $model->password;
		if(isset($_POST['User']))
		{
			$model->attributes=$_POST['User'];
			if($model->password != $old_pass)
				$model->password = $model->hashPassword($model->password);
				
			$model->save();
		}

		$this->redirect(array('update','id'=>$id));
	}
	

	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		$this->loadModel($id)->delete();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}
	
	/**  
	* DeleteAll Recor
	* @param $_POST['cid']
	**/
	public function actionDeleteAll()
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		$criteria=new CDbCriteria;
		$criteria->addInCondition('id',$cid);
		User::model()->deleteAll($criteria);
		$this->redirect(array('admin'));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$this->pageTitle = At::lang('Manage Users');
		$model=new User('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['User']))
			$model->attributes=$_GET['User'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return User the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=User::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param User $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='user-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
	//load profile
	public function actionProfile()
	{
		if(Yii::app()->user->isGuest)
			$this->redirect(Yii::app()->homeUrl);
		$model=$this->loadModel(Yii::app()->user->id);
		
		$this->pageTitle = $model->name;
		$this->render('profile',array('model'=>$model));
	}
	
	//render action userblock
	public function getBlock($data,$row){
		 $id='set_user_state_'.$data->id;
		 $ajax['dataType'] = 'json';
		 $ajax['type'] = 'get';
		 $ajax['url'] = $this->createUrl('user/setactive');
		 $ajax['data']=array('state'=>$data->block,'id'=>$data->id);
		 $ajax['success']='js:function(data){if(data.error==0){var elem = $(\'#'.$id.'\');if(data.state == 1){Trananh.setStateContent(elem,data.state,data.title);}else{Trananh.setStateContent(elem,data.state,data.title);}$.gritter.add({title:data.msg,text:data.html});}else{alert(\''.At::lang('Error!. You do not have permission access.').'\');}}';
		 $html = '';
		 if($data->block == 0)
			 $html = '<a id="'.$id.'" onClick="'.CHtml::ajax($ajax).'" class="text-success tip cur" title="'.At::lang('Actived').'"><i class="fa fa-circle fa-1x"></i></a>';
		else
			$html = '<a id="'.$id.'" onClick="'.CHtml::ajax($ajax).'" class="text-danger tip cur" title="'.At::lang('No Active').'"><i class="fa fa-circle-o fa-1x"></i></a>';
			
		 return $html;
	}
	//set active user ajax
	public function actionSetactive()
	{
		$arr = array('error'=>1,'title'=>'','state'=>0,'msg'=>'','html'=>'');
		 $state = Yii::app()->request->getQuery('state');
		 $id = Yii::app()->request->getQuery('id');
		 $model = User::model()->findByPk($id);
		 if($model->block == 0)
		 {
		 	$model->block = 1;
			$arr['state'] = 0;
			$arr['title'] = At::lang('No Active');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('User Blocked success: <span class="text-danger">{title}</span>','User',array('{title}'=>$model->name));
		 }
		else
		{
			$model->block = 0;
			$arr['state'] = 1;
			$arr['title'] = At::lang('Actived');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('User Actived: <span class="text-success">{title}</span>','Content',array('{title}'=>$model->name));
		}
		if($model->save()){
			$arr['error'] = 0;
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	//public function download all user
	public function actionDownloaduser()
	{
		$models = User::model()->findAll();
		$data = array();
		$data[1] = array(At::lang('Name','User'),At::lang('Email','User'),At::lang('Phone','User'),At::lang('Gender','User'));
		foreach($models as $model){
			$data[] = array($model->name,$model->email,$model->phone,$model->gender);
		}

		
		Yii::import('application.extensions.phpexcel.JPhpExcel');
		$xls = new JPhpExcel('UTF-8', false, 'Donload Users');
		$xls->addArray($data);
		$xls->generateXML('List-user-'.date('dmYHis'));
	}
}
