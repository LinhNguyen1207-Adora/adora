<?php

class ShopcategoriesController extends Controller
{

	//public $layout='//layouts/column2';

	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl',
			'postOnly + delete',
            'rights',
		);
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
    	$this->pageTitle = 'Thêm thể loại';
        
		$model=new ShopCategories;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['ShopCategories']))
		{
			$model->attributes=$_POST['ShopCategories'];
			$parent=ShopCategories::model()->findByPk($model->parent_id);
			if($model->appendTo($parent)){
				Yii::app()->user->setFlash('success',At::lang('Create Categories success: :item','ShopCategories',array(':item'=>$model->title)));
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
		$this->pageTitle = 'Cập nhật #'.$model->title;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['ShopCategories']))
		{
			$model->attributes=$_POST['ShopCategories'];
			$model->saveNode();			
			$newparent = $model->parent_id;
			
			if($oldparent != $newparent)
			{
				$parent=ShopCategories::model()->findByPk($newparent);
				$node=ShopCategories::model()->findByPk($model->id);
				$node->moveAsLast($parent);
			}
			Yii::app()->user->setFlash('success',At::lang('Update Categories success: :item','ShopCategories',array(':item'=>$model->title)));
			$this->redirect(array('admin'));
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
    
    //Delete all POST
    
	public function actionDeleteAll()
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		foreach($cid as $id){
			$model = ShopCategories::model()->findByPk($id);
			if($model){
				$model->deleteNode();
			}
		}
		Yii::app()->user->setFlash('success','Đã thực hiện xóa tất cả.');
		$this->redirect(array('admin'));
	}
    
	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
    	$this->pageTitle = 'Danh sách thể loại';
    
		$model=new ShopCategories('search');
	//	$model->unsetAttributes();  // clear any default values
		if(isset($_GET['ShopCategories']))
			$model->attributes=$_GET['ShopCategories'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return ShopCategories the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=ShopCategories::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param ShopCategories $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='shop-categories-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
    
    //function apply ShopCategories    
	public function actionApply($id){
    	$this->pageTitle = At::lang('Apply ShopCategories');
		$model=$this->loadModel($id);
		$oldparent = $model->parent_id;
		$this->pageTitle = 'Cập nhật #'.$model->title;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['ShopCategories']))
		{
			$model->attributes=$_POST['ShopCategories'];
			$model->saveNode();			
			$newparent = $model->parent_id;
			
			if($oldparent != $newparent)
			{
				$parent=ShopCategories::model()->findByPk($newparent);
				$node=ShopCategories::model()->findByPk($model->id);
				$node->moveAsLast($parent);
			}
			Yii::app()->user->setFlash('success',At::lang('Apply Categories success: :item','ShopCategories',array(':item'=>$model->title)));
			$this->redirect(array('update','id'=>$model->id));
		}

	
	}
    
    //copy new ShopCategories    
	public function actionCopy()
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		if(count($cid)==1){
			$id = $cid[0];
			$model = ShopCategories::model()->findByPk($id);
			
			$count = ShopCategories::model()->count();
			
			$atts = $model->attributes;
			unset($atts['id']);
			$new = new ShopCategories;
			$new->attributes = $atts;
			$new->title = $model->title .' - Copy '.$count;
			$new->isNewRecord  = true;
			
			
			$parent=ShopCategories::model()->findByPk($model->parent_id);
			if($new->appendTo($parent)){
				Yii::app()->user->setFlash('success',At::lang('Copy Categories success: :item','ShopCategories',array(':item'=>$model->title)));
			}
			
			/* if($new->save())
				Yii::app()->user->setFlash('success',At::lang(':name : copy success.','ShopCategories', array(':name'=>$new->title))); 
				else
				Yii::app()->user->setFlash('error',At::lang('Error copy ShopCategories.','ShopCategories'));
			 */
		}else{
			Yii::app()->user->setFlash('error',At::lang('Error copy ShopCategories.','ShopCategories'));
		}
		$this->redirect(array('admin'));
	}
    
    //get state
	 public function getState($data,$row)
	 {
		 $id='set_ct_state_'.$data->id;
		 $ajax['dataType'] = 'json';
		 $ajax['type'] = 'get';
		 $ajax['url'] = $this->createUrl('setstate');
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
		 $model = ShopCategories::model()->findByPk($id);
		 if($model->state == 0)
		 {
		 	$model->state = 1;
			$arr['state'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('ShopCategories published success: <span class="text-success">{title}</span>','Content',array('{title}'=>$model->title));
		 }
		else
		{
			$model->state = 0;
			$arr['state'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('ShopCategories Unpublished: <span class="text-danger">{title}</span>','Content',array('{title}'=>$model->title));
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
		 $html .='<input type="text" class="form-control text-center" onChange="Trananh.setOrdering(this.value,\''.$this->createUrl('setordering',array('id'=>$data->id)).'\');" value="'.$data->ordering.'" style="width:50px;" />';
		 return $html;
	 }
     //set ordering
	public function actionSetordering($id)
	{
		$val= Yii::app()->request->getQuery('val');
		$model = ShopCategories::model()->findByPk($id);
		if($model){
			$model->ordering = $val;
		}
		if($model->saveNode())
			echo CJSON::encode(array('error'=>0,'msg'=>'Set ordering ok: '.$model->ordering));
		else
			echo CJSON::encode(array('error'=>1,'msg'=>'Set ordering error: '.$model->ordering));
			
		Yii::app()->end();
	}
	public function CategoryTitle($data,$row){
		$html = CHtml::link(str_repeat("|-- ",$data->level -2).$data->title,array("update","id"=>$data->id));
		$html .='<div style="font-size:10px; color:#777;">'.$data->title_short.'</div>';
		return $html;
	}
	
		//load language
	public function loadLanguage($data,$row)
	{
		$languages = Yii::app()->params['languages'];
		$html  = '';
		foreach($languages as $key=>$lang){
			$find = ShopCategorieLang::model()->find('post_id = :post_id AND language =:language',array(':post_id'=>$data->id,':language'=>$key));
			$class = 'img';
			if(!$find)
				$class = 'img old';
			$html .='<a href="'.$this->createUrl('editlanguage',array('post_id'=>$data->id,'lang'=>$key)).'" title="'.$lang['text'].'"><img src="'.ROOT_URL.'media/flag/'.$key.'.png" style="width:20px;" class="'.$class.'" /></a> ';
		}
		return $html;
	}
	
	//edit language
	public function actioneditlanguage($post_id,$lang)
	{
		$languages = Yii::app()->params['languages'];
		$language_text = $languages[$lang]['text'];
		$this->pageTitle = 'Cập nhật : '.$language_text;
		
		
		$post = ShopCategories::model()->findByPk($post_id);
		
		$model = ShopCategorieLang::model()->find('post_id = :post_id AND language =:language',array(':post_id'=>$post_id,':language'=>$lang));
		if(!$model){
			$model = new ShopCategorieLang;
			$model->post_id = $post_id;
			$model->language = $lang;
		}
		
		 if(isset($_POST['ShopCategorieLang']))
		{
			$model->attributes=$_POST['ShopCategorieLang'];
			if($model->validate() && $model->save())
			{
				Yii::app()->user->setFlash('success',At::lang(':name : saved success.','Product', array(':name'=>$model->title)));
			}else{
				Yii::app()->user->setFlash('error',At::lang(':name : saved Error.','Product', array(':name'=>$model->title)));
			}
		}
		
		
		$this->render('editlanguage',array(
			'post'=>$post,
			'model'=>$model,
			'language_text'=>$language_text,
		));
	}
	
	//remove language
	public function actionRemovelanguage($id)
	{
		$model = ShopCategorieLang::model()->findByPk($id);
		$model->delete();
		
		Yii::app()->user->setFlash('success',At::lang(':name : remove success.','Product', array(':name'=>$model->title)));
		
		$this->redirect(array('admin'));
		
		
	}
	
	public function exportshopbeecat($data,$row)
	{
		return CHtml::link('Xuất Shopee',array('shopproduct/exportshopee','cat'=>$data->id));
	}
	public function GoogleMerchant($data,$row)
	{
		return CHtml::link('Google Merchant',array('shopproduct/googlemerchant','cat'=>$data->id),array('target'=>'_blank'));
	}
	
	
}
