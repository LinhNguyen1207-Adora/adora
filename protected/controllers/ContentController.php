<?php
class ContentController extends Controller
{
	
	
	public function actionSingle()
	{
		$menuParams = $this->menuParams;
		
		$id = (int)$menuParams->get('id');
		
		$model = Content::model()->cache(1000)->findByPk($id);
		if(!$model)
			throw new CHttpException(400,At::lang('Error, Not found article'));
			
		$model->incrementHit;
		
		//set meta for social
		$img_share  = '';
		if(!empty($model->images))
		{
			$img_share = ROOT_URL.'/'.$model->images;
		}else{
			$img_share = ROOT_URL.'/'.Yii::app()->config->get('imgdefaultshare');
		}
		
		Yii::app()->clientScript->registerLinkTag('canonical',null,$model->url);
		//FACEBOOK
		Yii::app()->clientScript->registerMetaTag('article', null, null, array('property'=>"og:type"));
		Yii::app()->clientScript->registerMetaTag($model->title, null, null, array('property'=>"og:title"));
		Yii::app()->clientScript->registerMetaTag($model->introtext, null, null, array('property'=>"og:description"));
		Yii::app()->clientScript->registerMetaTag($model->url, null, null, array('property'=>"og:url"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"og:site_name"));
		Yii::app()->clientScript->registerMetaTag($model->url, null, null, array('property'=>"og:see_also"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image", 'itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image"));
		
		//TWITTER
		Yii::app()->clientScript->registerMetaTag($model->introtext, null, null, array('property'=>"twitter:card"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"twitter:site"));
		Yii::app()->clientScript->registerMetaTag($model->title, null, null, array('property'=>"twitter:title"));
		Yii::app()->clientScript->registerMetaTag($model->introtext, null, null, array('property'=>"twitter:description"));		
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"twitter:image:src"));
		Yii::app()->clientScript->registerMetaTag($model->url, null, null, array('property'=>"twitter:domain"));		
		Yii::app()->clientScript->registerMetaTag(strtoupper(Yii::app()->request->serverName), null, null, array('property'=>"twitter:creator"));
		
		//GOOGLE PLUS
		Yii::app()->clientScript->registerMetaTag($model->title, null, null, array('itemprop'=>"name"));
		Yii::app()->clientScript->registerMetaTag($model->introtext, null, null, array('itemprop'=>"description"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"image"));
		
		
		
		$this->render('single',array(
			'model'=>$model,
			'params'=>$menuParams,
		));
	}
	
	public function actionIndex()
	{
		$criteria=new CDbCriteria(array(
			'condition'=>'state=1',
			'order'=>'created DESC',
		));
		if(isset($_GET['tag']))
			$criteria->addSearchCondition('tags',$_GET['tag']);
		$dataProvider=new CActiveDataProvider('Content', array(
			'pagination'=>array(
				'pageSize'=>Yii::app()->params['pageSize'],
			),
			'criteria'=>$criteria,
		));
		
		$img_share = ROOT_URL.'/'.Yii::app()->config->get('imgdefaultshare');
		$curent_url = Yii::app()->request->url;
		
		//FACEBOOK
		Yii::app()->clientScript->registerMetaTag('vi-VN', null, null, array('property'=>"og:locale"));
		Yii::app()->clientScript->registerMetaTag('article', null, null, array('property'=>"og:type"));
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('property'=>"og:title"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"og:description"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"og:url"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"og:site_name"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"og:see_also"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image", 'itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image"));
		
		//TWITTER
		Yii::app()->clientScript->registerMetaTag('summary', null, null, array('property'=>"twitter:card"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"twitter:site"));
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('property'=>"twitter:title"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"twitter:description"));		
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"twitter:image:src"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"twitter:domain"));
		Yii::app()->clientScript->registerMetaTag(strtoupper(Yii::app()->request->serverName), null, null, array('property'=>"twitter:creator"));
		
		//GOOGLE PLUS
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('itemprop'=>"name"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('itemprop'=>"description"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"image"));
		
		
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}
	
	/* get category menu */
	public function actionCategory()
	{
		$menuParams = $this->menuParams;
		$id = (int)$menuParams->get('catid');
		$showchild = (int)$menuParams->get('showchild',0);
		$model = Categories::model()->findByPk($id);
		if(!$model)
			throw new CHttpException(400,At::lang('Error, Not found content category'));
		
		if($menuParams->get('pagetitle')){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
		
		$criteria=new CDbCriteria;
		$criteria->compare('state',1,true);
		
		if($showchild){
			$childs = $model->children()->findAll(array('condition'=>'state = 1'));
			$catid = CHtml::listData($childs,'id','id');
			$catid[$model->id] = $model->id;
			$criteria->addInCondition('catid',$catid);
		}else{
			$criteria->compare('catid',$id,true);
		}
		$criteria->order = $menuParams->get('sortdir','id desc');
		
		$dataProvider=new CActiveDataProvider('Content', array(
			'pagination'=>array(
				'pageSize'=>$menuParams->get('limit',Yii::app()->params['pageSize']),
			),
			'criteria'=>$criteria,
		));
		
		$img_share = ROOT_URL.'/'.Yii::app()->config->get('imgdefaultshare');
		$curent_url = Yii::app()->request->url;		
		Yii::app()->clientScript->registerLinkTag('canonical', null, $curent_url);
		if(empty($this->metadesc))
		{
			$this->metadesc = $this->pageTitle;
		}
		
		
		//FACEBOOK
		Yii::app()->clientScript->registerMetaTag('vi-VN', null, null, array('property'=>"og:locale"));
		Yii::app()->clientScript->registerMetaTag('article', null, null, array('property'=>"og:type"));
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('property'=>"og:title"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"og:description"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"og:url"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"og:site_name"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"og:see_also"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image", 'itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image"));
		
		//TWITTER
		Yii::app()->clientScript->registerMetaTag('summary', null, null, array('property'=>"twitter:card"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"twitter:site"));
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('property'=>"twitter:title"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"twitter:description"));		
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"twitter:image:src"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"twitter:domain"));
		Yii::app()->clientScript->registerMetaTag(strtoupper(Yii::app()->request->serverName), null, null, array('property'=>"twitter:creator"));
		
		//GOOGLE PLUS
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('itemprop'=>"name"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('itemprop'=>"description"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"image"));
		
		
		$this->render('category',array(
			'dataProvider'=>$dataProvider,
			'showpagetitle'=>$menuParams->get('showpagetitle',0),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','content-blog'),
			'num_columns'=>$menuParams->get('num_columns',1),
			'num_words'=>$menuParams->get('num_words',50),
		));
		
	}
	/* get categories */
	public function actionCategories()
	{
	
		$menuParams = $this->menuParams;
		$id = (int)$menuParams->get('catid');
		$showchild = (int)$menuParams->get('showchild',0);
		$model = Categories::model()->findByPk($id);
		if(!$model)
			throw new CHttpException(400,At::lang('Error, Not found content category'));
		
		if($menuParams->get('pagetitle')){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
		
		$childs = $model->children()->findAll(array('condition'=>'state = 1'));
		
	/* 	$criteria=new CDbCriteria;
		$criteria->compare('state',1,true);
		$childs = array();
		if($showchild){
			
			$catid = CHtml::listData($childs,'id','id');
			$catid[$model->id] = $model->id;
			$criteria->addInCondition('catid',$catid);
		}else{
			$criteria->compare('catid',$id,true);
		}
		$criteria->order = $menuParams->get('sortdir','id desc'); */
		
	/* 	$dataProvider=new CActiveDataProvider('Content', array(
			'pagination'=>array(
				'pageSize'=>5, //$menuParams->get('limit',Yii::app()->params['pageSize']),
			),
			'criteria'=>$criteria,
		)); */
		$this->render('categories',array(
			'model'=>$model,
			'childs'=>$childs,
			'showpagetitle'=>$menuParams->get('showpagetitle',0),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','content-blog'),
			'num_columns'=>$menuParams->get('num_columns',1),
			'num_words'=>$menuParams->get('num_words',50),
		));
		
	}
	
	//view content
	public function actionView($id)
	{
		$model = Content::model()->cache(1000)->findByPk($id);
		if(!$model)
		{
			Yii::app()->user->setFlash('error','Sản phẩm đã hết hoặc không tồn tại.');
			$this->redirect(Yii::app()->homeUrl);
			//throw new CHttpException(400,At::lang('Error, Not found article'));
		}
		
		$model->incrementHit;
		
		$this->pageTitle = $model->title;
		if(!empty($model->metakey))
			$this->setMetaKey($model->metakey);
		$metadesc = $model->metadesc;
		if(empty($metadesc))
		{
			$metadesc = Helper::takeShortText($model->introtext.' '.$model->fulltext,100);
			$this->metadesc = html_entity_decode($metadesc, ENT_QUOTES, 'utf-8');
		}
		$this->setMetaDesc($this->metadesc);
		
		$category = Categories::model()->findByPk($model->catid);
		$breadcrumbs=array();
		if($category){
			$breadcrumbs[$category->title] = array('articlecategory','id'=>$category->id,'alias'=>$category->alias);
		}
		
		$breadcrumbs[]  = Helper::takeShortText($model->title,10);
		$this->breadcrumbs=$breadcrumbs;
		
		//set meta for social
		$img_share = $model->images;
		if(empty($img_share))
			$img_share = Helper::getImage($model->fulltext);
		
		if(strpos($img_share,'http') === false){
			$img_share = ROOT_URL.'/'.$img_share;
		}
		
		Yii::app()->clientScript->registerLinkTag('canonical',null,$model->url);
		//FACEBOOK
		Yii::app()->clientScript->registerMetaTag($model->title, null, null, array('property'=>"og:title"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"og:description"));
		Yii::app()->clientScript->registerMetaTag($model->url, null, null, array('property'=>"og:url"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"og:site_name"));
		Yii::app()->clientScript->registerMetaTag($model->url, null, null, array('property'=>"og:see_also"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image", 'itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image"));
		
		//TWITTER
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"twitter:card"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"twitter:site"));
		Yii::app()->clientScript->registerMetaTag($model->title, null, null, array('property'=>"twitter:title"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"twitter:description"));		
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"twitter:image:src"));
		Yii::app()->clientScript->registerMetaTag($model->url, null, null, array('property'=>"twitter:domain"));		
		Yii::app()->clientScript->registerMetaTag(strtoupper(Yii::app()->request->serverName), null, null, array('property'=>"twitter:creator"));
		
		//GOOGLE PLUS
		Yii::app()->clientScript->registerMetaTag($model->title, null, null, array('itemprop'=>"name"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('itemprop'=>"description"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"image"));
		
		
		
		$this->render('view',array(
			'model'=>$model,
		));
	}
	
	//home content
	public function actionHome()
	{
		
		$menuParams = $this->menuParams;
		$id = (int)$menuParams->get('catid');
		$showchild = (int)$menuParams->get('showchild',0);
		
		$model = Categories::model()->findByPk($id);
		if(!$model)
			throw new CHttpException(400,At::lang('Error, Not found content category'));
		
		if($menuParams->get('pagetitle')){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
		
		$criteria=new CDbCriteria;
		$criteria->compare('state',1,true);
		
		if($showchild){
			$childs = $model->children()->findAll(array('condition'=>'state = 1'));
			$catid = CHtml::listData($childs,'id','id');
			$catid[$model->id] = $model->id;
			$criteria->addInCondition('catid',$catid);
		}else{
			$criteria->compare('catid',$id,true);
		}
		
		$criteria->order = 'modified DESC'; $menuParams->get('sortdir','id desc');
		$criteria->limit = (int)$menuParams->get('limit',Yii::app()->params['pageSize']);
		
		$dataProvider = Content::model()->findAll($criteria);
		
		/* $dataProvider=new CActiveDataProvider('Content', array(
			'pagination'=>array(
				'pageSize'=>(int)$menuParams->get('limit',Yii::app()->params['pageSize']),
			),
			'criteria'=>$criteria,
		)); */
		
		if(empty($this->metadesc))
		{
			$this->metadesc  = $this->pageTitle;
		}
		
		$img_share = ROOT_URL.'/'.Yii::app()->config->get('imgdefaultshare');
		$curent_url = Yii::app()->request->url;
		
		//$curent_url = ROOT_URL; //Yii::app()->createAbsoluteUrl(Yii::app()->request->url);
		Yii::app()->clientScript->registerLinkTag('canonical', null, $curent_url);
		
		//FACEBOOK
		Yii::app()->clientScript->registerMetaTag('vi-VN', null, null, array('property'=>"og:locale"));
		Yii::app()->clientScript->registerMetaTag('article', null, null, array('property'=>"og:type"));
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('property'=>"og:title"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"og:description"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"og:url"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"og:site_name"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"og:see_also"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image", 'itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image"));
		
		//TWITTER
		Yii::app()->clientScript->registerMetaTag('summary', null, null, array('property'=>"twitter:card"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"twitter:site"));
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('property'=>"twitter:title"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"twitter:description"));		
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"twitter:image:src"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"twitter:domain"));
		Yii::app()->clientScript->registerMetaTag(strtoupper(Yii::app()->request->serverName), null, null, array('property'=>"twitter:creator"));
		
		//GOOGLE PLUS
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('itemprop'=>"name"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('itemprop'=>"description"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"image"));
		
		
		
		$this->render('home',array(
			'dataProvider'=>$dataProvider,
			'showpagetitle'=>$menuParams->get('showpagetitle',0),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','content-blog'),
			'num_columns'=>$menuParams->get('num_columns',1),
			'num_words'=>$menuParams->get('num_words',50),
		));
		
	}
	
	
	//add comment ajax
	public function actionComment()
	{
		$arr = array('error'=>1,'msg'=>At::lang('Error submit data required.'));
		if(Yii::app()->request->isAjaxRequest ){
			$model = new ContentComment;
			$model->attributes = $_POST['ContentComment'];
			if( $model->validate()===true )
			{
				if(!Yii::app()->config->get('comment_status'))
					$model->status = ContentComment::STATUS_APPROVED;
					
				if($model->save()){
					$arr['error'] = 0;
					$arr['msg'] = '<div class="alert alert-info">'.At::lang('Thank you for your comment.').'</div>';
				}else{
					$arr['msg'] = At::lang('Error connection. Please again.');
				}
			}else{
				$errs = $model->getErrors();
				$msg = At::lang('Error');
				foreach($errs as $attribute=>$errors){
					$msg .="\r\n ".$errors[0];
				}
				$arr['msg'] = $msg;
			}
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	
	//search
	public function actionSearch()
	{
		$criteria=new CDbCriteria(array(
			'condition'=>'state=1',
			'order'=>'created DESC',
		));
		if(isset($_GET['q'])){
			$criteria->addSearchCondition('title',$_GET['q']);
			$this->pageTitle = At::lang('Search key - ').$_GET['q'];
		}
		$dataProvider=new CActiveDataProvider('Content', array(
			'pagination'=>array(
				'pageSize'=>Yii::app()->params['pageSize'],
			),
			'criteria'=>$criteria,
		));
		$this->render('search',array(
			'dataProvider'=>$dataProvider,
		));
	}
	
	//content new for seo
	//don't edit or change
	public function actionNews()
	{
		$sitename = At::cf()->get('sitename');
		$this->pageTitle = 'News | '.$sitename;
		$models = Content::model()->findAll(array('condition'=>'state = 1 ','order'=>'id desc','limit'=>100));
		$this->render('news',array('news'=>$models));
	}
	
}