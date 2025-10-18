<?php

class ModuleController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	//public $layout='//layouts/column2';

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
    /*  
	public function accessRules()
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
	}
	*/

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate($module)
	{
    	$this->pageTitle = At::lang('Create Module');
        
		$model=new Module;
		$model->module = $module;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Module']))
		{
			$model->attributes=$_POST['Module'];
			$model->params = CJSON::encode(Yii::app()->request->getPost('params'));	
			
			if($model->save())
			{	
					$sql = "($model->id,0)";
					$sql="INSERT INTO {{modules_menu}}  VALUES $sql";
					$command=Yii::app()->db->createCommand($sql);
					$command->execute();
					
            	$this->redirect(array('admin'));
            }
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
    	$this->pageTitle = At::lang('Update Module');
		$model=$this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Module']))
		{
			$model->attributes=$_POST['Module'];
			$model->params = CJSON::encode(Yii::app()->request->getPost('params'));	
			if($model->save())
			{
				Yii::app()->user->setFlash('success',At::lang('Update module success: :module','Module',array(':module'=>$model->title)));
            	$this->redirect(array('admin'));
            }
		}

		$this->render('update',array(
			'model'=>$model,
		));
	}
	
	//function apply module
	public function actionApply($id){
    	$this->pageTitle = At::lang('Apply Module');
		$model=$this->loadModel($id);

		if(isset($_POST['Module']))
		{
			$model->attributes=$_POST['Module'];
			$model->params = CJSON::encode(Yii::app()->request->getPost('params'));	
			if($model->save())
			{
				Yii::app()->user->setFlash('success',At::lang('Apply module success: :module','Module',array(':module'=>$model->title)));
            	$this->redirect(array('update','id'=>$model->id));
            }
		}
	}
	
	//Copy module
	public function actionCopy(){
		$cid = (array)Yii::app()->request->getPost('cid');
		$count = count($cid);
		if($count == 0 || $count >1)
			$this->redirect(array('admin'));
		
		$model = Module::model()->findByPk($cid[0]);
		$new = new Module;
		$new->attributes = $model->attributes;
		$new->id = null;
		$new->title = $model->title.' ( copy '.$cid[0].' )';
		$new->published = 0;
		$new->isNewRecord  = true;
		if($new->save()){
			$sql = "($new->id,0)";
			$sql="INSERT INTO {{modules_menu}}  VALUES $sql";
			$command=Yii::app()->db->createCommand($sql);
			$command->execute();
			Yii::app()->user->setFlash('success',At::lang('Copy module success: :module','Module',array(':module'=>$new->title)));
		}else{
			Yii::app()->user->setFlash('error',At::lang('Error!. copy module :module','Module',array(':module'=>$new->title)));
		}
			
		$this->redirect(array('admin'));
	}
	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		$model = $this->loadModel($id);
		ModulesMenu::model()->deleteAll(array('condition'=>' moduleid = '.$model->id));
		$model->delete();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}
	
	//deleteall
	public function actionDeleteAll()
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		$criteria_mmenu=new CDbCriteria;
		$criteria_mmenu->addInCondition('moduleid',$cid);
		ModulesMenu::model()->deleteAll($criteria_mmenu);
		$criteria=new CDbCriteria;
		$criteria->addInCondition('id',$cid);
		Module::model()->deleteAll($criteria);
		$this->redirect(array('admin'));
	}


	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
    	$this->pageTitle = At::lang('Manager Module');
    
		$model=new Module('search');
//		$model->unsetAttributes();  // clear any default values
//		if(isset($_GET['Module']))
//			$model->attributes=$_GET['Module'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return Module the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=Module::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param Module $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='module-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
	
	//select module from widget
	public function actionSelectmodule()
	{
		
		$this->pageTitle = At::lang('Select module display');
		$path_modules  = ROOT_PATH.DS.'protected'.DS.'widgets';
		$arr_module = array();
		$modules = CFileHelper::findFiles($path_modules,array('fileTypes' => array('xml'), 'level'=> 1));
		foreach($modules as $file){
			$widget = simplexml_load_file($file);
			$arr_module[] = array(
				'link'=>$this->createUrl('create',array('module'=>trim($widget->name))),
				'title'=>(string)$widget->title,
				'desc'=>(string)$widget->description,
			);
		}
		$this->render('selectmodule',array('modules'=>$arr_module));
	}
	//get published
	public function getPublished($data,$row)
	{
		 $id='set_public_state_'.$data->id;
		 $ajax['dataType'] = 'json';
		 $ajax['type'] = 'get';
		 $ajax['url'] = $this->createUrl('module/setpublished');
		 $ajax['data']=array('state'=>$data->published,'id'=>$data->id);
		 $ajax['success']='js:function(data){if(data.error==0){var elem = $(\'#'.$id.'\');if(data.state == 1){Trananh.setStateContent(elem,data.state,data.title);}else{Trananh.setStateContent(elem,data.state,data.title);}$.gritter.add({title:data.msg,text:data.html});}else{alert(\''.At::lang('Error!. You do not have permission access.').'\');}}';
		 $html = '';
		 if($data->published == 1)
			 $html = '<a id="'.$id.'" onClick="'.CHtml::ajax($ajax).'" class="text-success tip cur" title="'.At::lang('ON').'"><i class="fa fa-circle fa-1x"></i></a>';
		else
			$html = '<a id="'.$id.'" onClick="'.CHtml::ajax($ajax).'" class="text-danger tip cur" title="'.At::lang('OFF').'"><i class="fa fa-circle-o fa-1x"></i></a>';
			
		 return $html;
	}
	//set published menu
	public function actionSetpublished()
	{
		 $arr = array('error'=>1,'title'=>'','state'=>0,'msg'=>'','html'=>'');
		 $state = Yii::app()->request->getQuery('state');
		 $id = Yii::app()->request->getQuery('id');
		 $model = Module::model()->findByPk($id);
		 if($model->published == 0)
		 {
		 	$model->published = 1;
			$arr['state'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Module published success: <span class="text-success">{title}</span>','Module',array('{title}'=>$model->title));
		 }
		else
		{
			$model->published = 0;
			$arr['state'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Module Unpublished: <span class="text-danger">{title}</span>','Module',array('{title}'=>$model->title));
		}
		if($model->save()){
			$arr['error'] = 0;
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	
	//get article ordering
	 public function getOrdering($data,$row){
		 $html = '';
		 $html .='<input type="text" class="form-control text-center" onChange="Trananh.setOrdering(this.value,\''.At::url('module/setordering',array('id'=>$data->id)).'\');" value="'.$data->ordering.'" style="width:50px;" />';
		 return $html;
	 }
	 
	//set ordering
	public function actionSetordering($id)
	{
		$val= Yii::app()->request->getQuery('val');
		$model = Module::model()->findByPk($id);
		if($model){
			$model->ordering = $val;
		}
		if($model->save())
			echo CJSON::encode(array('error'=>0,'msg'=>'Set ordering ok: '.$model->ordering));
		else
			echo CJSON::encode(array('error'=>1,'msg'=>'Set ordering error: '.$model->ordering));
			
		Yii::app()->end();
	}
}
