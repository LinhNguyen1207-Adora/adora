<?php

class CategoriesController extends Controller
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
				'actions'=>array('index','view','SuggestTags'),
				'users'=>array('@'),
			),
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions'=>array('create','update'),
				'users'=>array('@'),
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions'=>array('admin','delete','deleteAll'),
				'users'=>array('@'),
			),
			array('deny',  // deny all users
				'users'=>array('*'),
			),
		);
	}
 */
 
	/**
	 * Suggests tags based on the current user input.
	 * This is called via AJAX when the user is entering the tags input.
	 */
	public function actionSuggestTags()
	{
		if(isset($_GET['q']) && ($keyword=trim($_GET['q']))!=='')
		{
			$tags=Tag::model()->suggestTags($keyword);
			if($tags!==array())
				echo implode("\n",$tags);
		}
	}
	
	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
		$model=new Categories;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Categories']))
		{
			/* $model->attributes=$_POST['Categories'];
			if($model->save())
				$this->redirect(array('admin')); */
			$model->attributes=$_POST['Categories'];
			$model->params = CJSON::encode(Yii::app()->request->getPost('params'));
			$parent=Categories::model()->findByPk($model->parent_id);
			if($model->appendTo($parent))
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
		$this->pageTitle = At::lang('Update Categories','Categories');
		$model=$this->loadModel($id);
		$oldparent = $model->parent_id;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Categories']))
		{
			$model->attributes=$_POST['Categories'];
			$model->params = CJSON::encode(Yii::app()->request->getPost('params'));
			$model->saveNode();			
			$newparent = $model->parent_id;
			if($oldparent != $newparent)
			{
				$parent=Categories::model()->findByPk($newparent);
				$node=Categories::model()->findByPk($model->id);
				$node->moveAsLast($parent);
			}
			$this->redirect(array('admin'));
		}

		$this->render('update',array(
			'model'=>$model,
		));
	}
	
	//apply category
	public function actionApply($id)
	{

		$model=$this->loadModel($id);
		$oldparent = $model->parent_id;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Categories']))
		{
			$model->attributes=$_POST['Categories'];
			$model->params = CJSON::encode(Yii::app()->request->getPost('params'));
			$model->saveNode();			
			$newparent = $model->parent_id;
			if($oldparent != $newparent)
			{
				$parent=Categories::model()->findByPk($newparent);
				$node=Categories::model()->findByPk($model->id);
				$node->moveAsLast($parent);
			}
			$this->redirect(array('update','id'=>$id));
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
			$model=Categories::model()->findByPk($id);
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
		$this->pageTitle = At::lang('Manage Categories','Categories');
		
		$model=new Categories('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['Categories']))
			$model->attributes=$_GET['Categories'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return Categories the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=Categories::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param Categories $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='categories-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
	
	/* get parent category */
	public function parentCategory($data,$row)
	{
		$model = Categories::model()->findByPk($data->parent_id);
		if(!$model)
			return At::lang('No found');
		
		if($model->level==1)
			return At::lang('-- No Parent --');
		
		return $model->title;
	}
	
	//get title category
	public function getCategoryTitle($data,$row)
	{
		$html = '';
		$html .='<p><a href="'.Yii::app()->createUrl('categories/update',array('id'=>$data->id)).'">'.str_repeat('|--- ',$data->level-2).$data->title.'</a></p>';
		$html .='<div style="font-size: 10px;">Alias: '.$data->alias.'</div>';
		return $html;
	}
	
	//add new category width ajax
	public function actionAddnew()
	{
		$arr = array('error'=>0,'html'=>'Success');
		$name = Yii::app()->request->getPost('category_name');
		
		$check=Categories::model()->findByAttributes(array('title'=>$name));
		if($check){
			
			$arr['error']=1;
			$arr['html']=At::lang('This category name already exists.');
			echo CJSON::encode($arr);
			Yii::app()->end();
		}
		
		if($name){
			$root = Categories::model()->roots()->find();
			$new = new Categories;
			$new->title = $name;
			$new->state = 1;
			$new->parent_id = $root->id;
			$new->language = '*';
			$new->appendTo($root);
			
			$criteria=new CDbCriteria;
			$criteria->compare('level','>1');
			$criteria->order = 'lft';
			$models = Categories::model()->findAll($criteria);
			$html = '';
			foreach($models as $model){
				$sele ='';
				if($model->title == $name)
					$sele = 'selected="selected"';
				
				$html .='<option value="'.$model->id.'" '.$sele.'>'.str_repeat('|--- ',$model->level-1).' '.$model->title.'</option>';
			}
			$html .='<option value="addnew">'.At::lang('=> Add new category').'</option>';
			
			$arr['error']=0;
			$arr['html'] = $html;
			
			
		}else{
			$arr['error']=1;
			$arr['html']=At::lang('Error add new category name. Please check input.');
		}
		echo CJSON::encode($arr);
	}
	
	//get state categories
	public function getState($data,$row){
		 $id='set_ctid_state_'.$data->id;
		 $ajax['dataType'] = 'json';
		 $ajax['type'] = 'get';
		 $ajax['url'] = $this->createUrl('categories/setstate');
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
		 $model = Categories::model()->findByPk($id);
		 if($model->state == 0)
		 {
		 	$model->state = 1;
			$arr['state'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Category published success: <span class="text-success">{title}</span>','Categories',array('{title}'=>$model->title));
		 }
		else
		{
			$model->state = 0;
			$arr['state'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Category Unpublished: <span class="text-danger">{title}</span>','Categories',array('{title}'=>$model->title));
		}
		if($model->saveNode()){
			$arr['error'] = 0;
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	 }
	 
	 //get article ordering
	 public function getOrdering($data,$row){
		 $html = '';
		 $html .='<input type="text" class="form-control text-center" onChange="Trananh.setOrdering(this.value,\''.At::url('categories/setordering',array('id'=>$data->id)).'\');" value="'.$data->ordering.'" style="width:50px;" />';
		 return $html;
	 }
	 
	//set ordering
	public function actionSetordering($id)
	{
		$val= Yii::app()->request->getQuery('val');
		$model = Categories::model()->findByPk($id);
		if($model){
			$model->ordering = $val;
		}
		if($model->saveNode())
			echo CJSON::encode(array('error'=>0,'msg'=>'Set ordering ok: '.$model->ordering));
		else
			echo CJSON::encode(array('error'=>1,'msg'=>'Set ordering error: '.$model->ordering));
			
		Yii::app()->end();
	}
}
