<?php

class AddressController extends Controller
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
    
	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
    	$this->pageTitle = 'Thêm địa chỉ';
        
		$model=new Address;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Address']))
		{
			$model->attributes=$_POST['Address'];
			if($model->save())
			{	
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
    	
		$model=$this->loadModel($id);
		$oldparent = $model->parent_id;
		
		$this->pageTitle = 'Cập nhật địa chỉ  #'.$model->name;
		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Address']))
		{
			$model->attributes=$_POST['Address'];
			if($model->validate()){
				$model->saveNode();	
				$newparent = $model->parent_id;
				if($oldparent != $newparent)
				{
					$parent=Address::model()->findByPk($newparent);
					$node=Address::model()->findByPk($model->id);
					$node->moveAsLast($parent);
				}
			
				
				$this->redirect(array('admin'));
				
			}
		}

		$this->render('update',array(
			'model'=>$model,
		));
	}

	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		$this->loadModel($id)->deleteNode();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}

	/**  
	* DeleteAll Recor
	* @param $_POST['cid']
	**/
	public function actionDeleteall()
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		foreach($cid as $id){
			$model=Address::model()->findByPk($id);
			if($model){
				$model->deleteNode();
			}
		}
		$this->redirect(array('admin'));
	}


	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
    	$this->pageTitle = 'Danh sách địa chỉ';
    
		$model=new Address('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['Address']))
			$model->attributes=$_GET['Address'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return Address the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=Address::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param Address $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='address-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
	public function nameAddress($data,$row)
	{
		return CHtml::link(str_repeat('|-- ', $data->level - 2).$data->name,array('address/update','id'=>$data->id));
	}
	//get article ordering
	 public function getOrdering($data,$row){
		 $html = '';
		 $html .='<input type="text" class="form-control text-center" onChange="Trananh.setOrdering(this.value,\''.At::url('address/setordering',array('id'=>$data->id)).'\');" value="'.$data->ordering.'" style="width:50px;" />';
		 return $html;
	 }
	 
	//set ordering
	public function actionSetordering($id)
	{
		$val= Yii::app()->request->getQuery('val');
		$model = Address::model()->findByPk($id);
		if($model){
			$model->ordering = $val;
		}
		if($model->saveNode())
			echo CJSON::encode(array('error'=>0,'msg'=>'Set ordering ok: '.$model->ordering));
		else
			echo CJSON::encode(array('error'=>1,'msg'=>'Set ordering error: '.$model->ordering));
			
		Yii::app()->end();
	}
	//get state
	 public function getState($data,$row)
	 {
		 $id='set_ct_state_'.$data->id;
		 $ajax['dataType'] = 'json';
		 $ajax['type'] = 'get';
		 $ajax['url'] = $this->createUrl('address/setstate');
		 $ajax['data']=array('state'=>$data->state,'id'=>$data->id);
		 $ajax['success']='js:function(data){if(data.error==0){var elem = $(\'#'.$id.'\');if(data.state == 1){Trananh.setStateContent(elem,data.state,data.title);}else{Trananh.setStateContent(elem,data.state,data.title);}$.gritter.add({title:data.msg,text:data.html});}else{alert(\''.At::lang('Error!. You do not have permission access.').'\');}}';
		 $html = '';
		 if($data->state == 1)
			 $html = '<a id="'.$id.'" onClick="'.CHtml::ajax($ajax).'" class="text-success tip cur" title="'.At::lang('ON').'"><i class="fa fa-circle fa-1x"></i></a>';
		else
			$html = '<a id="'.$id.'" onClick="'.CHtml::ajax($ajax).'" class="text-danger tip cur" title="'.At::lang('OFF').'"><i class="fa fa-circle-o fa-1x"></i></a>';
			
		 return $html;
	 }
	 //set state width ajax
	 public function actionSetstate(){
		 $arr = array('error'=>1,'title'=>'','state'=>0,'msg'=>'','html'=>'');
		 $state = Yii::app()->request->getQuery('state');
		 $id = Yii::app()->request->getQuery('id');
		 $model = Address::model()->findByPk($id);
		 if($model->state == 0)
		 {
		 	$model->state = 1;
			$arr['state'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Address Enable success: <span class="text-success">{title}</span>','Address',array('{title}'=>$model->name));
		 }
		else
		{
			$model->state = 0;
			$arr['state'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Address Disable: <span class="text-danger">{title}</span>','Address',array('{title}'=>$model->name));
		}
		if($model->saveNode()){
			$arr['error'] = 0;
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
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