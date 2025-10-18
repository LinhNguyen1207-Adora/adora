<?php

class BannerdetailController extends Controller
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
    	$this->pageTitle = 'Thêm banner';
        
		$model=new BannersDetail;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['BannersDetail']))
		{
			$model->attributes=$_POST['BannersDetail'];
			if($model->save())
			{	
            	$this->redirect(array('admin'));
            }
		}
		
		$category_current = At::user()->getState('category_banner');
		if(!empty($category_current) && $category_current!=null){
			$model->banner_id = $category_current;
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
    	$this->pageTitle = 'Cập nhật Banner #'.$id;
		$model=$this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['BannersDetail']))
		{
			$model->attributes=$_POST['BannersDetail'];
			if($model->save())
			{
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
		$this->loadModel($id)->delete();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}
    
    //Delete all POST
    
	public function actionDeleteAll()
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		$criteria=new CDbCriteria;
		$criteria->addInCondition('id',$cid);
		BannersDetail::model()->deleteAll($criteria);
		$this->redirect(array('admin'));
	}
    
	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
    	$this->pageTitle = 'Danh sách Banner';
    
		$model=new BannersDetail('search');
	//	$model->unsetAttributes();  // clear any default values
	//	if(isset($_GET['BannersDetail']))
	//		$model->attributes=$_GET['BannersDetail'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return BannersDetail the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=BannersDetail::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param BannersDetail $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='banners-detail-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
    
    //function apply BannersDetail    
	public function actionApply($id){
    	$this->pageTitle = At::lang('Apply BannersDetail');
		$model=$this->loadModel($id);

		if(isset($_POST['BannersDetail']))
		{
			$model->attributes=$_POST['BannersDetail'];
		//	$model->params = CJSON::encode(Yii::app()->request->getPost('params'));	
			if($model->save())
			{
				Yii::app()->user->setFlash('success',At::lang('Apply BannersDetail success: :item','BannersDetail',array(':item'=>$model->title)));
            	$this->redirect(array('update','id'=>$model->id));
            }
		}
	}
    
    //copy new BannersDetail    
	public function actionCopy()
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		if(count($cid)==1){
			$id = $cid[0];
			$model = BannersDetail::model()->findByPk($id);
			
			$count = BannersDetail::model()->count();
			
			$atts = $model->attributes;
			unset($atts['id']);
			$new = new BannersDetail;
			$new->attributes = $atts;
			$new->title = $model->title .' - Copy '.$count;
			$new->isNewRecord  = true;
			if($new->save())
				Yii::app()->user->setFlash('success',At::lang(':name : copy success.','BannersDetail', array(':name'=>$new->title))); 
				else
				Yii::app()->user->setFlash('error',At::lang('Error copy BannersDetail.','BannersDetail'));
			
		}else{
			Yii::app()->user->setFlash('error',At::lang('Error copy BannersDetail.','BannersDetail'));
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
		 $model = BannersDetail::model()->findByPk($id);
		 if($model->state == 0)
		 {
		 	$model->state = 1;
			$arr['state'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('BannersDetail published success: <span class="text-success">{title}</span>','Content',array('{title}'=>$model->title));
		 }
		else
		{
			$model->state = 0;
			$arr['state'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('BannersDetail Unpublished: <span class="text-danger">{title}</span>','Content',array('{title}'=>$model->title));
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
		 $html .='<input type="text" class="form-control text-center" onChange="Trananh.setOrdering(this.value,\''.$this->createUrl('setordering',array('id'=>$data->id)).'\');" value="'.$data->ordering.'" style="width:50px;" />';
		 return $html;
	 }
     //set ordering
	public function actionSetordering($id)
	{
		$val= Yii::app()->request->getQuery('val');
		$model = BannersDetail::model()->findByPk($id);
		if($model){
			$model->ordering = $val;
		}
		if($model->save())
			echo CJSON::encode(array('error'=>0,'msg'=>'Set ordering ok: '.$model->ordering));
		else
			echo CJSON::encode(array('error'=>1,'msg'=>'Set ordering error: '.$model->ordering));
			
		Yii::app()->end();
	}
	
	public function getCategoryTitle($data,$row)
	{
		$model = Banners::model()->findByPk($data->banner_id);
		if(!$model)
			return '';
		return CHtml::link($model->title,array('bannerdetail/update','id'=>$data->id));
	}
	
	public function loadimagefile($data,$row)
	{
		$image = $data->image_thumb;
		if(empty($image))
			$image = $data->image;
		if(empty($image))
			return '';
		return '<img src="'.ROOT_URL.$image.'" alt="'.$data->id.'" style="width:60px; height:60px;" />';
	}
}
