<?php
class ContentController extends Controller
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
				'users'=>array('@'),
			),
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions'=>array('create','update','SuggestTags'),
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
	} */
	
	/**
	 * Suggests tags based on the current user input.
	 * This is called via AJAX when the user is entering the tags input.
	 */
	public function actionSuggestTags()
	{
		if(isset($_GET['q']) && ($keyword=trim($_GET['q']))!=='')
		{
			$tags=TagContent::model()->suggestTags($keyword);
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
		$model=new Content;
		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);
		
		$category_current = At::user()->getState('category_current');
		if(!empty($category_current) && $category_current!=null){
			$model->catid = $category_current;
		}
		if(isset($_POST['Content']))
		{
			$model->attributes=$_POST['Content'];
			if($model->save()){
				
				$catidorder = Yii::app()->request->getPost('catidorder');
				if(!empty($catidorder) && count($catidorder)){
					$nodes = array();
					foreach($catidorder as $item){
						$nodes[] = array('content_id'=>$model->id,'category_id'=>$item);
					}
					if(count($nodes)){
						$db=Yii::app()->db;
						$builder = $db->schema->commandBuilder;
						$command = $builder->createMultipleInsertCommand('{{content_category}}',$nodes);
						$command->execute();
					}
				}
				Yii::app()->user->setFlash('success',At::lang(':name : saved success.','Content', array(':name'=>$model->title)));
				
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
		$this->pageTitle = At::lang('Update Content','Content');
		
		$model=$this->loadModel($id);
		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);
		if(isset($_POST['Content']))
		{
			$model->attributes=$_POST['Content'];
			$params = Yii::app()->request->getPost('params');
		//	if(!empty($params)){
		//		array_filter($params);
				$model->params = CJSON::encode($params);
		//	}
			if($model->save()){
				
				Yii::app()->db->createCommand("DELETE FROM {{content_category}} WHERE content_id = $model->id")->execute();
				
				$catidorder = Yii::app()->request->getPost('catidorder');
				if(!empty($catidorder) && count($catidorder)){
					$nodes = array();
					foreach($catidorder as $item){
						$nodes[] = array('content_id'=>$model->id,'category_id'=>$item);
					}
					if(count($nodes)){
						$db=Yii::app()->db;
						$builder = $db->schema->commandBuilder;
						$command = $builder->createMultipleInsertCommand('{{content_category}}',$nodes);
						$command->execute();
					}
				}
				
				
				Yii::app()->user->setFlash('success',At::lang(':name : saved success.','Content', array(':name'=>$model->title)));
				$this->redirect(array('admin'));
			}
		}
		$this->render('update',array(
			'model'=>$model,
		));
	}
	
	//apply content
	public function actionApply($id)
	{
		
		$model=$this->loadModel($id);
		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);
		if(isset($_POST['Content']))
		{
			$model->attributes=$_POST['Content'];
			if($model->save()){
				
				Yii::app()->db->createCommand("DELETE FROM {{content_category}} WHERE content_id = $model->id")->execute();
				
				$catidorder = Yii::app()->request->getPost('catidorder');
				if(!empty($catidorder) && count($catidorder)){
					$nodes = array();
					foreach($catidorder as $item){
						$nodes[] = array('content_id'=>$model->id,'category_id'=>$item);
					}
					if(count($nodes)){
						$db=Yii::app()->db;
						$builder = $db->schema->commandBuilder;
						$command = $builder->createMultipleInsertCommand('{{content_category}}',$nodes);
						$command->execute();
					}
				}
				
				Yii::app()->user->setFlash('success',At::lang(':name : update success.','Content', array(':name'=>$model->title)));
				$this->redirect(array('update','id'=>$model->id));
			}
		}
		$this->render('update',array(
			'model'=>$model,
		));
	}
	//copy new article
	public function actionCopy()
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		if(count($cid)==1){
			$id = $cid[0];
			$model = Content::model()->findByPk($id);
			
			$count = Content::model()->count(array('condition'=>' catid = '.$model->catid));
			
			$atts = $model->attributes;
			unset($atts['id']);
			$new = new Content;
			$new->attributes = $atts;
			$new->title = $model->title .' - Copy '.$count;
			$new->alias = $new->title;
			$new->isNewRecord  = true;
			if($new->save())
				Yii::app()->user->setFlash('success',At::lang(':name : copy success.','Content', array(':name'=>$new->title))); 
				else
				Yii::app()->user->setFlash('error',At::lang('Error copy article.','Content'));
			
		}else{
			Yii::app()->user->setFlash('error',At::lang('Error copy article.','Content'));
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
		Yii::app()->db->createCommand("DELETE FROM {{content_category}} WHERE content_id = $id")->execute();
		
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
		foreach($cid as $id){
			Yii::app()->db->createCommand("DELETE FROM {{content_category}} WHERE content_id = $id")->execute();
		}
		$criteria=new CDbCriteria;
		$criteria->addInCondition('id',$cid);
		Content::model()->deleteAll($criteria);
		$this->redirect(array('admin'));
	}
    
	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$this->pageTitle = At::lang('Manage Contents','Content');
		
		$model=new Content('search');
	//	$model->unsetAttributes();  // clear any default values
	//	if(isset($_GET['Content']))
	//		$model->attributes=$_GET['Content'];
		$this->render('admin',array(
			'model'=>$model,
		));
	}
	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return Content the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=Content::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,At::lang('The requested page does not exist.'));
		return $model;
	}
	/**
	 * Performs the AJAX validation.
	 * @param Content $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='adminForm')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
	
	/* 
	* load category 
	 */
	 public function loadCategory($data,$row){
		 $model = Categories::model()->findByPk($data->catid);
		 if($model){
			 if($model->level == 1)
				return At::lang('-- No Parent --');
			 else
				return $model->title;
		 }
		return At::lang('None');
	 }
	 
	 //render list article for menu select
	 public function actionSelectarticlemenu()
	 {
		 $this->pageTitle = At::lang('Select article for menu');
		 $this->layout = '/layouts/component';
		 $model=new Content('search');
			$model->unsetAttributes();  // clear any default values
			if(isset($_GET['Content']))
				$model->attributes=$_GET['Content'];
	
			$this->render('menuarticle',array(
				'model'=>$model,
			));
	 }
	 
	 //add new ajax arrticle
	 public function actionAddnew()
	 {
		 $arr = array('error'=>0,'html'=>'Success');
		 $title = Yii::app()->request->getPost('title');
		 $model = new Content;
		 $model->title = $title;
		 $model->introtext = $title;
		 $model->state = 1;
		 if($model->save()){
			 $arr['id'] = $model->id;
			 $arr['title'] = $model->title;
		 }else{
			 $arr['error'] = 1;
			 $arr['html'] = 'Error create article, may be article exists';
		 }
		 
		 echo CJSON::encode($arr);
		 Yii::app()->end();
	 }
	 
	 //get state
	 public function getState($data,$row)
	 {
		 $id='set_ct_state_'.$data->id;
		 $ajax['dataType'] = 'json';
		 $ajax['type'] = 'get';
		 $ajax['url'] = $this->createUrl('content/setstate');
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
		 $model = Content::model()->findByPk($id);
		 if($model->state == 0)
		 {
		 	$model->state = 1;
			$arr['state'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Article published success: <span class="text-success">{title}</span>','Content',array('{title}'=>$model->title));
		 }
		else
		{
			$model->state = 0;
			$arr['state'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Article Unpublished: <span class="text-danger">{title}</span>','Content',array('{title}'=>$model->title));
		}
		if($model->save()){
			$arr['error'] = 0;
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	 }
	 
	 //get featured state
	 public function getFeatured($data,$row){
		 $id='set_ct_featured_'.$data->id;
		 $ajax['dataType'] = 'json';
		 $ajax['type'] = 'get';
		 $ajax['url'] = $this->createUrl('content/setfeatured');
		 $ajax['data']=array('state'=>$data->featured,'id'=>$data->id);
		 $ajax['success']='js:function(data){if(data.error==0){var elem = $(\'#'.$id.'\');if(data.state == 1){Trananh.setStateContent(elem,data.state,data.title);}else{Trananh.setStateContent(elem,data.state,data.title);}$.gritter.add({title:data.msg,text:data.html});}else{alert(\''.At::lang('Error!. You do not have permission access.').'\');}}';
		 $html = '';
		 if($data->featured == 1)
			 $html = '<a id="'.$id.'" onClick="'.CHtml::ajax($ajax).'" class="text-success tip cur" title="'.At::lang('ON').'"><i class="fa fa-circle fa-1x"></i></a>';
		else
			$html = '<a id="'.$id.'" onClick="'.CHtml::ajax($ajax).'" class="text-danger tip cur" title="'.At::lang('OFF').'"><i class="fa fa-circle-o fa-1x"></i></a>';
			
		 return $html;
	 }
	 
	 //set state width ajax
	 public function actionSetfeatured(){
		 $arr = array('error'=>1,'title'=>'','state'=>0,'msg'=>'','html'=>'');
		 $state = Yii::app()->request->getQuery('state');
		 $id = Yii::app()->request->getQuery('id');
		 $model = Content::model()->findByPk($id);
		 if($model->featured == 0)
		 {
		 	$model->featured = 1;
			$arr['state'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Article Featured success: <span class="text-success">{title}</span>','Content',array('{title}'=>$model->title));
		 }
		else
		{
			$model->featured = 0;
			$arr['state'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Article UnFeatured success: <span class="text-danger">{title}</span>','Content',array('{title}'=>$model->title));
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
		 $html .='<input type="text" class="form-control text-center" onChange="Trananh.setOrdering(this.value,\''.At::url('content/setordering',array('id'=>$data->id)).'\');" value="'.$data->ordering.'" style="width:50px;" />';
		 return $html;
	 }
	 
	//set ordering
	public function actionSetordering($id)
	{
		$val= Yii::app()->request->getQuery('val');
		$model = Content::model()->findByPk($id);
		if($model){
			$model->ordering = $val;
		}
		if($model->save())
			echo CJSON::encode(array('error'=>0,'msg'=>'Set ordering ok: '.$model->ordering));
		else
			echo CJSON::encode(array('error'=>1,'msg'=>'Set ordering error: '.$model->ordering));
			
		Yii::app()->end();
	}
	
		//upload image multiple
	public function actionUpload()
	{
		
		$root= ROOT_PATH.DS.'data';
		$folder = date('Y');
		$path = ROOT_PATH.DS.'data'.DS.'images'.DS.$folder;
	
		Yii::import('application.vendors.*');
		include  "class.upload.php";
		
		
		if(count($_FILES['uploadfile']['name'])==0)
		{
			echo 'Lỗi quá trình tải ảnh';
			Yii::app()->end();
		}
		$html = '';
		for($i=0; $i<count($_FILES['uploadfile']['name']); $i++){
			
				$file_item = array(
					'name' => $_FILES['uploadfile']['name'][$i],
					'type' => $_FILES['uploadfile']['type'][$i],
					'tmp_name' => $_FILES['uploadfile']['tmp_name'][$i],
					'error' => $_FILES['uploadfile']['error'][$i],
					'size' => $_FILES['uploadfile']['size'][$i]
				);
				
				$old_name = $file_item['name'];
				$filename = Helper::alias($old_name).'-'.time();
		
				$img = new Upload($file_item);
				if ($img->uploaded) {
					$img->file_new_name_body = $filename;
					$img->Process($path);
		
					if ($img->processed) {
		
						$filename = 'data/images/'.$folder.'/'.$img->file_dst_name;
						$html .='<p style="text-align: center;"><img src="'.$filename.'" alt="'.$img->file_dst_name.'" /></p>';
					}else{
		
						//$arr['msg'] = 'Lưu ảnh không thành công';
		
					}
		
				}
				
		}
		echo  $html;
	//	echo CJSON::encode($arr);
		Yii::app()->end();	
		
	}
}
