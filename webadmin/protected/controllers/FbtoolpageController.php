<?php

class FbtoolpageController extends Controller
{
	public $userAgent ="Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/51.0.2704.103 Safari/537.36"; 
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
    	$this->pageTitle = 'Create FbtoolPageGroup';
        
		$model=new FbtoolPageGroup;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['FbtoolPageGroup']))
		{
			$model->attributes=$_POST['FbtoolPageGroup'];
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
    	$this->pageTitle = 'Update FbtoolPageGroup #'.$id;
		$model=$this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['FbtoolPageGroup']))
		{
			$model->attributes=$_POST['FbtoolPageGroup'];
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
		FbtoolPageGroup::model()->deleteAll($criteria);
		$this->redirect(array('admin'));
	}
    
	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
    	$this->pageTitle = 'Page & Group';
    
		$model=new FbtoolPageGroup('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['FbtoolPageGroup']))
			$model->attributes=$_GET['FbtoolPageGroup'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return FbtoolPageGroup the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=FbtoolPageGroup::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param FbtoolPageGroup $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='fbtool-page-group-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
    
    //function apply FbtoolPageGroup    
	public function actionApply($id){
    	$this->pageTitle = At::lang('Apply FbtoolPageGroup');
		$model=$this->loadModel($id);

		if(isset($_POST['FbtoolPageGroup']))
		{
			$model->attributes=$_POST['FbtoolPageGroup'];
		//	$model->params = CJSON::encode(Yii::app()->request->getPost('params'));	
			if($model->save())
			{
				Yii::app()->user->setFlash('success',At::lang('Apply FbtoolPageGroup success: :item','FbtoolPageGroup',array(':item'=>$model->title)));
            	$this->redirect(array('update','id'=>$model->id));
            }
		}
	}
    
    //copy new FbtoolPageGroup    
	public function actionCopy()
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		if(count($cid)==1){
			$id = $cid[0];
			$model = FbtoolPageGroup::model()->findByPk($id);
			
			$count = FbtoolPageGroup::model()->count();
			
			$atts = $model->attributes;
			unset($atts['id']);
			$new = new FbtoolPageGroup;
			$new->attributes = $atts;
			$new->title = $model->title .' - Copy '.$count;
			$new->isNewRecord  = true;
			if($new->save())
				Yii::app()->user->setFlash('success',At::lang(':name : copy success.','FbtoolPageGroup', array(':name'=>$new->title))); 
				else
				Yii::app()->user->setFlash('error',At::lang('Error copy FbtoolPageGroup.','FbtoolPageGroup'));
			
		}else{
			Yii::app()->user->setFlash('error',At::lang('Error copy FbtoolPageGroup.','FbtoolPageGroup'));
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
		 $model = FbtoolPageGroup::model()->findByPk($id);
		 if($model->state == 0)
		 {
		 	$model->state = 1;
			$arr['state'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('FbtoolPageGroup published success: <span class="text-success">{title}</span>','Content',array('{title}'=>$model->title));
		 }
		else
		{
			$model->state = 0;
			$arr['state'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('FbtoolPageGroup Unpublished: <span class="text-danger">{title}</span>','Content',array('{title}'=>$model->title));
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
		$model = FbtoolPageGroup::model()->findByPk($id);
		if($model){
			$model->ordering = $val;
		}
		if($model->save())
			echo CJSON::encode(array('error'=>0,'msg'=>'Set ordering ok: '.$model->ordering));
		else
			echo CJSON::encode(array('error'=>1,'msg'=>'Set ordering error: '.$model->ordering));
			
		Yii::app()->end();
	}
	
	public function actionConfig()

	{

		

		$this->pageTitle = 'Cấu hình chung';

		

		if(isset($_POST['Configs']))

		{

			$configs = Yii::app()->request->getPost('Configs');

			foreach($configs as $key=>$value){

				Yii::app()->config->set($key,$value);

			}

			Yii::app()->user->setFlash('success',At::lang('Lưu cấu hình thành công.'));

		}

		

		$this->render('config');

		

	}
	
	public function MyAccountName($data,$row)
	{
		$model = FbtoolAccount::model()->findByPk($data->acc_id);
		if($model)
			return '<a href="'.$model->profile_url.'" target="_blank">'.$model->title.'</a>';
		return '';
	}
	
	public function actioncommentliked()
	{
		$arr['error'] = 1;
		$arr['post_id'] = '';
		$arr['msg'] = 'Error check count and comment';
		$arr['comment_count'] = 0;
		$arr['like_count'] = 0;
		
		$catid = Yii::app()->request->getPost('catid');
		$token = Yii::app()->request->getPost('token');
		$pageid = Yii::app()->request->getPost('pageid');
		$post_id = Yii::app()->request->getPost('post_id');
		
		$arr['post_id'] = $post_id;
		//$url = 'https://graph.facebook.com/v2.10/'.$post_id.'/comments?access_token='.$token.'&debug=all&format=json&limit=1000&method=get&pretty=0&suppress_http_code=1';
		if($catid == 1){
			$url = 'https://graph.facebook.com/v2.10/'.$post_id.'/?fields=reactions,likes,comments&access_token='.$token;
						
			$ch = curl_init(); 
	
			curl_setopt($ch,CURLOPT_URL,$url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	//		curl_setopt($ch, CURLOPT_COOKIESESSION, true);
			curl_setopt($ch, CURLOPT_HEADER, false);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);   
			curl_setopt($ch, CURLOPT_USERAGENT,$this->userAgent);
		//	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "OPTIONS");
			curl_setopt($ch, CURLOPT_POST, false);
			$output=curl_exec($ch);
			curl_close($ch);
			
		//	echo $output;
			
			if($output === false)
			{
				$arr['error'] = 1;
				$arr['msg'] = curl_error($ch);
				
			}else{
				$arr['error'] = 0;
				$responser = CJSON::decode($output);
				
				if(isset($responser['error'])){
					$arr['error'] = 1;
					$arr['msg'] = $responser['error']['message'];
				}
				
				
				/* if(isset($responser['likes'])){
					$likes = $responser['likes'];
					$arr['like_count'] = $likes['count'];
				}
				 */
				if(isset($responser['reactions'])){
					$reactions = $responser['reactions'];
					$arr['like_count'] = count($reactions['data']);
				}
				
				if(isset($responser['comments'])){
					$comments = $responser['comments'];
					$arr['comment_count'] = $comments['count'];
				}
				
				if($arr['like_count'] > 0 || $arr['comment_count'] > 0){
					
					$like_count = $arr['like_count'];
					$comment_count = $arr['comment_count'];
					$sql = "UPDATE {{fbtool_page_group_post}} SET like_count = $like_count, comment_count = $comment_count WHERE `post_id` = '".$post_id."'";
					$command = Yii::app()->db->createCommand($sql);
					$command->execute();
				
				}
				
			}
			
		
			
		}else{
			$arr['error'] = 0;
			$arr['msg'] = 'Do not check post in fanpage';
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	
	//auto comment
	public function actionAutocomments()
	{
		$arr['error'] = 1;
		$arr['post_id'] = '';
		$arr['msg'] = 'Error auto comment';
		$arr['comment_count'] = 0;
		$arr['like_count'] = 0;
		
		$catid = Yii::app()->request->getPost('catid');
		$token = Yii::app()->request->getPost('token');
		$pageid = Yii::app()->request->getPost('pageid');
		$post_id = Yii::app()->request->getPost('post_id');
		
		$arr['post_id'] = $post_id;
		$token = Yii::app()->config->get('accessTokenAutocmt');
		if(!empty($token)){
			$fbautocomments = Yii::app()->config->get('fbautocomments');
			
			$token = Spinner::spin($token);
			$comment = Spinner::spin($fbautocomments);
			
			$url  = 'https://graph.fb.me/' . $post_id . '/comments?method=post&message=' . urlencode($comment) . '&access_token=' . $token;
			
			/* $params = array(
					'access_token'  => $token,
					'type'   => $camsuc,
					'method'   => 'post',
			) ;
				 */			  
							  
			$ch = curl_init(); 
	
			curl_setopt($ch,CURLOPT_URL,$url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	//		curl_setopt($ch, CURLOPT_COOKIESESSION, true);
			curl_setopt($ch, CURLOPT_HEADER, false);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);   
			curl_setopt($ch, CURLOPT_USERAGENT,$this->userAgent);
		//	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "OPTIONS");
			curl_setopt($ch, CURLOPT_POST, false);
			$output=curl_exec($ch);
			curl_close($ch);
			
			if(strpos($output,'"id"')){
				$arr['error'] = 0;
				$arr['msg'] = 'ok';
				$arr['comment_count'] = 'ok';
			}else{
				$responser = CJSON::decode($output);
				
				if(isset($responser['error'])){
					$arr['error'] = 1;
					$arr['msg'] = $responser['error']['message'];
				}
			}
			//echo $output;
		}else{
			$arr['comment_count'] = 'Error token';
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	
	//auto Reaction
	public function actionAutoreaction()
	{
		$arr['error'] = 1;
		$arr['post_id'] = '';
		$arr['msg'] = 'Error auto like';
		$arr['comment_count'] = 0;
		$arr['like_count'] = 0;
		
		$catid = Yii::app()->request->getPost('catid');
		$token = Yii::app()->request->getPost('token');
		$pageid = Yii::app()->request->getPost('pageid');
		$post_id = Yii::app()->request->getPost('post_id');
		
		$arr['post_id'] = $post_id;
		$token = Yii::app()->config->get('accessTokenAutocmt');
		if(!empty($token)){
			$reaction = Yii::app()->config->get('fbrelactions');
			
			$token = Spinner::spin($token);
			$camsuc = Spinner::spin($reaction);
			
			$url  = 'https://graph.facebook.com/' . $post_id . '/reactions?type=' . $camsuc . '&method=post&access_token=' . $token;
			
			/* $params = array(
					'access_token'  => $token,
					'type'   => $camsuc,
					'method'   => 'post',
			) ;
				 */			  
							  
			$ch = curl_init(); 
	
			curl_setopt($ch,CURLOPT_URL,$url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	//		curl_setopt($ch, CURLOPT_COOKIESESSION, true);
			curl_setopt($ch, CURLOPT_HEADER, false);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);   
			curl_setopt($ch, CURLOPT_USERAGENT,$this->userAgent);
		//	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "OPTIONS");
			curl_setopt($ch, CURLOPT_POST, false);
			$output=curl_exec($ch);
			curl_close($ch);
			
			if(strpos($output,'success')){
				$arr['error'] = 0;
				$arr['msg'] = 'ok';
				$arr['like_count'] = 'ok';
			}else{
				$responser = CJSON::decode($output);
				
				if(isset($responser['error'])){
					$arr['error'] = 1;
					$arr['msg'] = $responser['error']['message'];
				}
			}
			
		}else{
			$arr['like_count'] = 'Error token';
		}
		
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
}
