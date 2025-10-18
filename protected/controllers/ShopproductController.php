<?php
class ShopproductController extends Controller
{
//	public $layout = 'column1';
	/* public function init()
	{
		parent::init();
		Yii::app()->user->setReturnUrl(Yii::app()->request->requestUri);
	} */
	
	public function actionHome()
	{
		$menuParams = $this->menuParams;
        if($menuParams->get('pagetitle')){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
		$catid = (array)$menuParams->get('catid');
		$limit = $menuParams->get('limit',20);
		
		$criteria=new CDbCriteria;
		$criteria->addInCondition('id',$catid);
		$criteria->compare('state',1);
	//	$criteria->compare('isnew',1);
		
		$criteria->order = 'ordering ASC'; //isnew DESC, 
		
		$categories = ShopCategories::model()->findAll($criteria);
			
		/*$dataProvider=new CActiveDataProvider('ShopProduct', array(
			'pagination'=>array(
				'pageSize'=>$limit,
				'pageVar'=>'trang',
			),
			'criteria'=>$criteria,
		));
		
		if(isset($_GET['trang']) && $_GET['trang']>1)
		{
			$this->pageTitle =  $this->pageTitle.' - Trang '.(int)$_GET['trang'];
		}*/
		
		if(empty($this->metadesc))
			$this->metadesc = At::cf()->get('sitename').' | '.$this->pageTitle;
		
		$img_share = ROOT_URL.'/'.Yii::app()->config->get('imgdefaultshare');
		$curent_url = Yii::app()->request->url;
		Yii::app()->clientScript->registerLinkTag('canonical', null, $curent_url);
		
		//FACEBOOK
		Yii::app()->clientScript->registerMetaTag('vi-VN', null, null, array('property'=>"og:locale"));
		Yii::app()->clientScript->registerMetaTag('website', null, null, array('property'=>"og:type"));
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
        	'showpagetitle'=>$menuParams->get('showpagetitle',1),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','Shopproduct-home'),
			'num_columns'=>$menuParams->get('num_columns',1),
			'num_words'=>$menuParams->get('num_words',50),
			'categories'=>$categories,
        )); 
		
	}
	
	public function actionHome_old()
	{
		$menuParams = $this->menuParams;
        if($menuParams->get('pagetitle')){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
		
		$catid = (array)$menuParams->get('catid');
		$criteria=new CDbCriteria;
		$criteria->compare('state',1);
		$criteria->addInCondition('id',$catid);
		$criteria->order = 'ordering ASC, id DESC';
		$categories = ShopCategories::model()->findAll($criteria);
		/* 
		if(!$category)
			throw new CHttpException(400,'Thể loại không tồn tại');
		$childrens = $category->descendants(4)->findAll(array('condition'=>'state = 1'));
		
		$criteria=new CDbCriteria(array(
		'condition'=>'state=1',
			'order'=>'ordering ASC, id DESC',
		));
		$criteria->alias = 't';
		$criteria->distinct = true;
		if(count($childrens)){
			$children_category[] = $category->id;
			foreach($childrens as $item){
				$children_category[] = $item->id;
			}
			
			$criteria->addInCondition('catid',$children_category);
			
		}else{
			$criteria->compare('catid',$category->id);
		}
		
		
		$product_another = Yii::app()->db->createCommand()
    ->select('product_id')
    ->from('{{shop_product_category}}')
    ->where('category_id=:id', array(':id'=>$category->id))
    ->queryAll();
	
	
		$product_id_another = array();
		foreach($product_another as $i=>$item){
			$product_id_another[$item['product_id']] = $item['product_id'];
		}
		 if(count($product_id_another)){
			$criteria->addInCondition('id',$product_id_another,'OR');
			$criteria->addInCondition('state',array(1));
		 }
		
		$criteria->order = 'ordering asc, id desc';
		$dataProvider=new CActiveDataProvider('ShopProduct', array(
			'pagination'=>array(
				'pageSize'=>200, //$menuParams->get('limit',Yii::app()->params['pageSize']),
			),
			'criteria'=>$criteria,
		));
		
		$tmpl = $category->tmpl;
		 */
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
		
		
		
		
		$returnurl = base64_encode(Yii::app()->request->hostInfo . Yii::app()->request->url);
		$this->render('home',array(
        	'showpagetitle'=>$menuParams->get('showpagetitle',1),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','Shopproduct-page-categories'),
			'num_columns'=>$menuParams->get('num_columns',1),
			'num_words'=>$menuParams->get('num_words',50),
			'categories'=>$categories,
			'returnurl'=>$returnurl,
        ));
		
	}
	
	//hien thi danh sach the loai
	public function actionCategories()
	{
    	$menuParams = $this->menuParams;
        if($menuParams->get('pagetitle')){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
    
		$catid = $menuParams->get('catid');
		if(empty($catid))
		{
			throw new CHttpException(400,'Thể loại sản phẩm chưa được cài đặt.');
		}
		
		$criteria=new CDbCriteria;
		$criteria->addInCondition('id',$catid);
	//	$criteria->compare('state',1);
		$criteria->order = 'ordering ASC';
		$categories = ShopCategories::model()->findAll($criteria);
		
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
		
		
		
		$this->render('categories',array(
        	'showpagetitle'=>$menuParams->get('showpagetitle',1),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','Shopproduct-page-categories'),
			'num_columns'=>$menuParams->get('num_columns',1),
			'num_words'=>$menuParams->get('num_words',50),
			'categories'=>$categories,
        ));
	}
	
	//list all categories details 
	public function actionList()
	{
		$menuParams = $this->menuParams;
        if($menuParams->get('pagetitle')){
			$this->pageTitle = $menuParams->get('pagetitle');
		}
    
		$catid = $menuParams->get('catid');
		$limit = $menuParams->get('limit',20);
		$ptype = $menuParams->get('ptype','all');
		
		
		$criteria=new CDbCriteria;
	//	$criteria->addInCondition('id',$catid);
		$criteria->compare('state',1);
		
		if($ptype == 'flashsale')
		{
			$criteria->compare('featured',1);
		}else if($ptype == 'isnew')
		{
			$criteria->compare('isnew',1);
		}
		
		$criteria->order = 'modified DESC';
		
		$dataProvider=new CActiveDataProvider('ShopProduct', array(
			'pagination'=>array(
				'pageSize'=>$limit,
				'pageVar'=>'trang',
			),
			'criteria'=>$criteria,
		));
		
		if(isset($_GET['trang']) && $_GET['trang']>1)
		{
			$this->pageTitle =  $this->pageTitle.' - Trang '.(int)$_GET['trang'];
		}
		
		if(empty($this->metadesc))
			$this->metadesc = At::cf()->get('sitename').' | '.$this->pageTitle;
		
		$img_share = ROOT_URL.'/'.Yii::app()->config->get('imgdefaultshare');
		$curent_url = Yii::app()->request->url;
		Yii::app()->clientScript->registerLinkTag('canonical', null, $curent_url);
		
		//FACEBOOK
		Yii::app()->clientScript->registerMetaTag('vi-VN', null, null, array('property'=>"og:locale"));
		Yii::app()->clientScript->registerMetaTag('product', null, null, array('property'=>"og:type"));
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
		
		
		 $this->render('list',array(
        	'showpagetitle'=>$menuParams->get('showpagetitle',1),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','Shopproduct-list'),
			'num_columns'=>$menuParams->get('num_columns',1),
			'num_words'=>$menuParams->get('num_words',50),
			'dataProvider'=>$dataProvider,
        )); 
		
		
	}
	
	// hien thi danh sach san pham theo the loai
	public function actionCategory()
	{
		
	//	$this->layout = 'column1';
    	$menuParams = $this->menuParams;
        if($menuParams->get('pagetitle')){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
		
		/*$new_layout = $menuParams->get('layout');
		if(!empty($new_layout))
			$this->layout = $new_layout;
		*/
		
		
		$limit = $menuParams->get('limit',32);
		$catid = $menuParams->get('catid');
		$showchild = $menuParams->get('showchild',0);
		
		if(empty($catid))
		{
			throw new CHttpException(400,'Thể loại sản phẩm chưa được cài đặt.');
		}
		
		$category = ShopCategories::model()->findByPk((int)$catid);
		if(!$category)
			throw new CHttpException(400,'Thể loại không tồn tại');
		
		$criteria=new CDbCriteria;;
	//	$criteria->order = 'title ASC, id DESC';
		$criteria->alias = 't';
		$criteria->distinct = true;
	
		$criteria->compare('state',1);
		
		if($showchild){
			$childs = $category->children()->findAll(array('condition'=>'state = 1'));
			$catid = CHtml::listData($childs,'id','id');
			$catid[$category->id] = $category->id;
			$criteria->addInCondition('catid',$catid);
		}else{
			$criteria->compare('catid',$category->id);
		}
		
		
		/*$product_another = Yii::app()->db->createCommand()
    ->select('product_id')
    ->from('{{shop_product_category}}')
    ->where('category_id=:id', array(':id'=>$category->id))
    ->queryAll();
	
		$product_id_another = array();
		foreach($product_another as $i=>$item){
			$product_id_another[$item['product_id']] = $item['product_id'];
		}
		
		
		 if(count($product_id_another)){
			$criteria->addInCondition('id',$product_id_another,'OR');
			$criteria->addInCondition('state',array(1));
		 }*/
			
		$criteria->order = 'modified desc';
		
		$dataProvider=new CActiveDataProvider('ShopProduct', array(
			'pagination'=>array(
				'pageSize'=>$limit, //Yii::app()->params['pageSize'],
				'pageVar'=>'trang'
			),
			'criteria'=>$criteria,
		));
		
	//	$tmpl = $category->tmpl;
	//	$returnurl = base64_encode(Yii::app()->request->hostInfo . Yii::app()->request->url);
    	
		$img_share  = '';
		if(!empty($category->image))
		{
			$img_share = ROOT_URL.'/'.$category->image;
		}else{
			$img_share = ROOT_URL.'/'.Yii::app()->config->get('imgdefaultshare');
		}
		$curent_url = Yii::app()->request->url;
		
		Yii::app()->clientScript->registerLinkTag('canonical', null, $curent_url);
		if(empty($this->metadesc))
		{
			$this->metadesc = $this->pageTitle;
		}
		
		//FACEBOOK
		Yii::app()->clientScript->registerMetaTag('vi-VN', null, null, array('property'=>"og:locale"));
		Yii::app()->clientScript->registerMetaTag('product', null, null, array('property'=>"og:type"));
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
        	'showpagetitle'=>$menuParams->get('showpagetitle',1),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','Shopproduct-page-categories'),
			'num_columns'=>$menuParams->get('num_columns',1),
			'num_words'=>$menuParams->get('num_words',50),
			'category'=>$category,
			'dataProvider'=>$dataProvider,
			//'returnurl'=>$returnurl,
        ));
	}
	//get all product with alias category
	public function actionCategoryalias($id)
	{
		
		$this->layout = 'column2';
		$criteria=new CDbCriteria;
		$criteria->alias = 't';
		$criteria->compare('id',$id,true);
		$criteria->compare('state',1);
		
		$category = ShopCategories::model()->find($criteria);
		
		if(!$category)
			throw new CHttpException(400,'Thể loại không tồn tại');
			
			
		$this->pageTitle = $category->title;
		$tmpl = $category->tmpl;
		
		//get meta element
		$this->setMetaKey($category->metakey);	
		$this->setMetaDesc($category->metadesc);
		
		
		
		$criteria=new CDbCriteria;
		//$criteria->alias = 't';
		//$criteria->distinct = true;
		$criteria->compare('state',1);
		//$criteria->compare('catid',$category->id);
		
		$childs = $category->children()->findAll(array('condition'=>'state = 1'));
		$catid = CHtml::listData($childs,'id','id');
		$catid[$category->id] = $category->id;
		$criteria->addInCondition('catid',$catid);
		
	//	$criteria->join='LEFT JOIN {{shop_product_category}} as panother ON panother.product_id = t.id AND panother.category_id = '.$category->id;
	//	$criteria->addCondition(' panother.category_id = '.$category->id, 'OR');
	
	/*	
		$product_another = Yii::app()->db->createCommand()
    ->select('product_id')
    ->from('{{shop_product_category}}')
    ->where('category_id=:id', array(':id'=>$category->id))
    ->queryAll();
	
		$product_id_another = array();
		foreach($product_another as $i=>$item){
			$product_id_another[$item['product_id']] = $item['product_id'];
		}
		
	
		
		 if(count($product_id_another)){
			$criteria->addInCondition('id',$product_id_another,'OR');
			$criteria->addInCondition('state',array(1));
		 }
			*/
	
		
	//	$products = ShopProduct::model()->findAll($criteria);
		
		
		
		$criteria->order = 'modified DESC';
		
		
		$dataProvider=new CActiveDataProvider('ShopProduct', array(
			'pagination'=>array(
				'pageSize'=>32, //Yii::app()->params['pageSize']
			),
			'criteria'=>$criteria,
		));
		
		$returnurl = base64_encode(Yii::app()->request->hostInfo . Yii::app()->request->url);
			
			$img_share  = '';
		if(!empty($category->image))
		{
			$img_share = ROOT_URL.'/'.$category->image;
		}else{
			$img_share = ROOT_URL.'/'.Yii::app()->config->get('imgdefaultshare');
		}
		$curent_url = Yii::app()->request->url;
		
		Yii::app()->clientScript->registerLinkTag('canonical', null, $curent_url);
		if(empty($this->metadesc))
		{
			$this->metadesc = $this->pageTitle;
		}
		
		//FACEBOOK
		Yii::app()->clientScript->registerMetaTag('vi-VN', null, null, array('property'=>"og:locale"));
		Yii::app()->clientScript->registerMetaTag('product', null, null, array('property'=>"og:type"));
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
			'showpagetitle'=>$category->title,
			'pageheading'=>$category->title,
			'pageclass'=>'page-category',
			'num_columns'=>3,
			'num_words'=>50,
			'category'=>$category,
			'dataProvider'=>$dataProvider,
			'returnurl'=>$returnurl,
		));
		
		
	}
	
	public function actionView($id){
		
	//	$this->layout = 'detail';
		$this->layout = 'column1';
		$model = ShopProduct::model()->findByPk($id);
		if(!$model)
		{
			Yii::app()->user->setFlash('error','Sản phẩm đã hết hoặc không tồn tại.');
			$this->redirect(Yii::app()->homeUrl);
			//throw new CHttpException(400,At::lang('Error, Not found article'));
		}
		
		$model->incrementHit;
		
	//	$viewrecented = Yii::app()->session->get('viewrecented',array());
	//	$viewrecented[$model->id] = $model->id;
	//	Yii::app()->session->add('viewrecented',$viewrecented);
		
		$category = ShopCategories::model()->findByPk($model->catid);
		
		$this->pageTitle = $model->title;
		if($category)
		{
			$this->breadcrumbs=array(
					$category->title=>$category->url,
					$model->title,
				);
		}
		
		$criteria_popular=new CDbCriteria;
		$criteria_popular->compare('state',1);
		$criteria_popular->order = 'modified DESC';
		$criteria_popular->addNotInCondition('id',array($model->id));
		$criteria_popular->compare('catid',$model->catid);
		
		$dataProviderPopular=new CActiveDataProvider('ShopProduct', array(
			'pagination'=>array(
				'pageSize'=>8,
			),
			'criteria'=>$criteria_popular,
		));
		
		
		
		
		$img_share = ROOT_URL.'/data/images/'.$model->image;
		$curent_url = $model->url;
		$returnurl = base64_encode($curent_url);
		$desc = Helper::takeShortText($model->introtext.' '.$model->content,155);
		
		 Yii::app()->clientScript->registerLinkTag('canonical',null,$curent_url);
		// Yii::app()->clientScript->registerLinkTag('shortlink',null,At::url('shopproduct/shortlink',array('id'=>$model->id)));
		// Yii::app()->clientScript->registerLinkTag('amphtml',null,At::url('shopproduct/viewamp',array('alias'=>$model->alias,'id'=>$model->id)));
		 
		//FACEBOOK
		Yii::app()->clientScript->registerMetaTag('vi-VN', null, null, array('property'=>"og:locale"));
		Yii::app()->clientScript->registerMetaTag('product', null, null, array('property'=>"og:type"));
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('property'=>"og:title"));
		Yii::app()->clientScript->registerMetaTag($desc, null, null, array('property'=>"og:description"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"og:url"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"og:site_name"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"og:see_also"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image", 'itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image"));
		
		//TWITTER
		Yii::app()->clientScript->registerMetaTag('summary', null, null, array('property'=>"twitter:card"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"twitter:site"));
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('property'=>"twitter:title"));
		Yii::app()->clientScript->registerMetaTag($desc, null, null, array('property'=>"twitter:description"));		
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"twitter:image:src"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"twitter:domain"));
		Yii::app()->clientScript->registerMetaTag(strtoupper(Yii::app()->request->serverName), null, null, array('property'=>"twitter:creator"));
		
		//GOOGLE PLUS
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('itemprop'=>"name"));
		Yii::app()->clientScript->registerMetaTag($desc, null, null, array('itemprop'=>"description"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"image"));
		
		
	/*	$criteria_recented=new CDbCriteria(array(
			'condition'=>'state=1',
			'order'=>'rand()',
		));
		$criteria_recented->addInCondition('id',$viewrecented);
		$recenteds = ShopProduct::model()->findAll($criteria_recented);*/
	/* 	
		//demo aff
		$affiliate_id = Yii::app()->request->getQuery('affiliate_id',null);
		if(!empty($affiliate_id)){
			Yii::app()->session->add('affiliate_id',$affiliate_id);
	
		$cookie = new CHttpCookie('affiliate_id', $affiliate_id);
		$cookie->expire = time()+2592000; //30 day
		Yii::app()->request->cookies['affiliate_id'] = $cookie;
		
			if(!Yii::app()->browser->isRobot()){
				$refer = '';
				if(isset($_SERVER['HTTP_REFERER'])){
					$refer = substr(strip_tags($_SERVER['HTTP_REFERER']),0,120);
				}
				$product_id = $model->id;
				$date = date('Y-m-d H:i:s');
				$sql = 'INSERT INTO {{aff_product_click}} VALUES (:product_id, :affiliate_id, :time, :trafficsource)';
				$command = Yii::app()->db->createCommand($sql);
				$command->bindParam(':product_id', $product_id, PDO::PARAM_INT);
				$command->bindParam(':affiliate_id', $affiliate_id, PDO::PARAM_INT);
				$command->bindParam(':time', $date , PDO::PARAM_STR);
				$command->bindParam(':trafficsource', $refer , PDO::PARAM_STR);
				$command->execute();
				
			} 
		}
*/
		$topsales = ShopProduct::model()->findAll(array('condition'=>'state = 1 ','order'=>'id desc','limit'=>5));

		$this->render('view',array(
			'returnurl'=>$returnurl,
			'model'=>$model,
			'dataProviderPopular'=>$dataProviderPopular,
		//	'viewrecented'=>$recenteds,
		//	'topsales'=>$topsales
		));
	}
	
	//redirect short link
	public function actionShortlink($id)
	{
		$model = ShopProduct::model()->findByPk($id);
		if(!$model)
			$this->redirect(Yii::app()->homeUrl);
		$this->redirect($model->url);
	}
	//index tag
	public function actionIndex()
	{
		$this->pageTitle = 'Tìm với từ khóa';
		$criteria=new CDbCriteria(array(
			'condition'=>'state=1',
			'order'=>'created DESC',
		));
		if(isset($_GET['tag'])){
			$criteria->addSearchCondition('tags',$_GET['tag']);
			$this->pageTitle = 'Tìm với từ khóa : '.strip_tags($_GET['tag']);
		}
		$dataProvider=new CActiveDataProvider('ShopProduct', array(
			'pagination'=>array(
				'pageSize'=>Yii::app()->params['pageSize'],
			),
			'criteria'=>$criteria,
		));
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}
	public function actionSearch()
	{
		$this->pageTitle = 'Tìm với từ khóa';
		$q = Yii::app()->request->getQuery('q');
		$q = strtolower($q);
		if(strpos($q,'0x') || strpos($q,'or') || strpos($q,'select') || strpos($q,'count') || strpos($q,'concat') ){
			$this->redirect(Yii::app()->homeUrl);
		}
		
		$criteria = new CDbCriteria();
		$criteria->alias = 't';
		$criteria->compare('state','1');
		$criteria->order = 'id desc, ordering asc';
		if(!empty($q)){
			$q = str_replace('+',' ',$q);
			if(is_numeric($q))
				$criteria->compare('id',$q);
			else{
				
			//	$criteria->addSearchCondition('title',$q);
				//$q = Yii::app()->request->getQuery('q');
				$q_arr = explode(' ',$q);
				$searchResults = '%'.implode('%',$q_arr).'%';
			//	$RsearchResults = '[[:<:]]'.implode('[[:>:]].*[[:<:]]',$q_arr).'[[:>:]]';
		//	echo $searchResults;
				$criteria->addCondition(" t.title LIKE '{$searchResults}' OR t.alias LIKE '{$searchResults}'  ");
//				$criteria->addCondition(" t.title LIKE '{$searchResults}' OR t.fulltext LIKE '{$searchResults}' ");
			}
		}
	//	print_r($criteria);
		
		
		$this->pageTitle = 'Tìm với từ khóa : '.strip_tags($q);
		
		$dataProvider=new CActiveDataProvider('ShopProduct', array(
			'pagination'=>array(
				'pageSize'=>Yii::app()->params['pageSize'],
			),
			'criteria'=>$criteria,
		));
		
		//update key filter
		if(!strpos($q,'0x')){
			
			$currentTimestamp = date('Y-m-d H:i:s');
			$sql = 'INSERT INTO {{shop_filter}} VALUES ("", :name, 1, :modified) ON DUPLICATE KEY UPDATE frequency = frequency + 1, modified = :modified';
			$command = Yii::app()->db->createCommand($sql);
			$command->bindParam(':name', $q, PDO::PARAM_STR);
			$command->bindParam(':modified', $currentTimestamp, PDO::PARAM_STR);
			$command->execute();
		
			}
		
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}
	
	//san pham tieu bieu
	public function actionFeatured()
	{
		//$this->layout = 'detail';
		
    	$menuParams = $this->menuParams;
        if($menuParams->get('pagetitle')){
			$this->pageTitle = $menuParams->get('pagetitle');
		}else{
			$this->pageTitle = 'Sản phẩm tiêu biểu';
		}
		
		$ptype  = $menuParams->get('ptype','issaleof');
		$limit  = $menuParams->get('limit',20);
		
		$criteria=new CDbCriteria;
		$criteria->compare('state',1);
		
		if($ptype == 'isnew')
		{
			$criteria->compare('isnew',1);
		}else if($ptype == 'isseller'){
			$criteria->compare('isseller',1);
		}else if($ptype == 'issaleof'){
			$criteria->compare('issaleof',1);
		}
		
		$criteria->order = 'ordering asc, id desc';
		
		$dataProvider=new CActiveDataProvider('ShopProduct', array(
			'pagination'=>array(
				'pageSize'=>$limit,
				'pageVar'=>'trang'
			),
			'criteria'=>$criteria,
		));
		
		if(Yii::app()->request->getQuery('trang')>1){
			$this->pageTitle =  $this->pageTitle.' | Trang '.Yii::app()->request->getQuery('trang');
		}
    
		$this->render('featured',array(
        	'showpagetitle'=>$menuParams->get('showpagetitle',1),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','Shopproduct-page-categories'),
			'num_columns'=>$menuParams->get('num_columns',1),
			'num_words'=>$menuParams->get('num_words',50),
			'dataProvider'=>$dataProvider,
        ));
	}
	
	//export mylink
	public function actionmylink()
	{
		$products = ShopProduct::model()->findAll(array('condition'=>'state = 1','order'=>' id DESC '));
		
		$filename = 'Danh-sach-link-'.date('Y-m-d');
		 header("Content-type: text/plain");
  		 header("Content-Disposition: attachment; filename=".$filename.".txt");
		
		foreach($products as $p){
				echo $p->url."\n";
		}
   
		Yii::app()->end();
	}
	
	public function actionSuggest()
	{
		$this->pageTitle = 'Tìm với từ khóa';
		
		$arr['data'] = '';
		$arr['html'] = '';
		$html = '';
		if(isset($_GET['q'])){
			$q = Yii::app()->request->getQuery('q');
			$criteria=new CDbCriteria;
			$criteria->distinct = true;
			$criteria->compare('state',1);
			$criteria->order = 'modified DESC';
			$criteria->addSearchCondition('title',$q);
			$criteria->limit = 6;
			$items = ShopProduct::model()->findAll($criteria);
			$html = "<div class='suggest'>";
			foreach($items as $data){
				$html .='<a class="clearfix" href="'.$data->url.'"><img src="'.ROOT_URL.'/data/thumb/'.$data->image.'">'.$data->title.' <span>'.Helper::onFormatPrice($data->price,'đ').'</span></a>';
			}
			$html .= "</div>";
			$arr['html'] = $html;
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	
	public function actionChildcat()
	{
		$limit = 8; 
		$id = Yii::app()->request->getQuery('id');
		$category = ShopCategories::model()->findByPk($id);
		$data = array();
		$arr['groupid'] = $category->id;
		$child = $category->descendants(1)->findAll(array('condition'=>'state = 1'));
		foreach($child as $item)
		{
			$a['id'] = $item->id;
			$a['title'] = $item->title;
			$a['url'] = $item->url;
			$data[]  = $a;
		}
		$arr['data'] = $data;
		echo CJSON::encode($arr);
	}
	
	public function actionLoadproductcat()
	{
		$limit = 8; 
		$id = Yii::app()->request->getQuery('id');
		$gid = Yii::app()->request->getQuery('gid');
		$offset = (int)Yii::app()->request->getQuery('offset',0);
		$limit = (int)Yii::app()->request->getQuery('limit',$limit);
		$category = ShopCategories::model()->findByPk($id);
		
		$arr['error'] = 0;
		$arr['html'] = '';
		$arr['groupid'] = $gid;
		$arr['catid'] = $category->id;
		$arr['limit'] = $limit;
		$arr['offset'] = $offset + 1;
		
		
		$child = $category->descendants(3)->findAll(array('condition'=>'state = 1'));
		$idchild = CHtml::listData($child,'id','id');
		$idchild[$category->id] = $category->id;
		$criteria=new CDbCriteria;
		$criteria->compare('state',1);
		$criteria->compare('status',1);
		$criteria->addInCondition('catid',$idchild);
		$criteria->limit = $limit;
		
		$criteria->offset = $offset*$limit;
		
		$criteria->order = 'id DESC';
		$products = ShopProduct::model()->findAll($criteria);
		
		$total = 0;
		$criteria_count=new CDbCriteria;
		$criteria_count->compare('state',1);
		$criteria_count->compare('status',1);
		$criteria_count->addInCondition('catid',$idchild);
		
		$total = ShopProduct::model()->count($criteria_count);
		
		$k = $total - ($offset*$limit + $limit);
		$arr['total'] = ($k>0)?$k:0;
		
		$html = '';
		foreach($products as $index=>$data)
		{
			$html .= $this->renderPartial('_item',array('data'=>$data,'index'=>$index),true);
		}
		$arr['html'] = $html;
		
		echo CJSON::encode($arr);
	}
}