<?php

class MenuController extends Controller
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
	public function actionCreate($menutype,$ctrl,$act)
	{
		if(!$menutype)
			$this->redirect(array('menutype'));
			
    	$this->pageTitle = At::lang('Create Menu','Menu');
        
		$model=new Menu;
		$model->menutype = trim($menutype);
		$model->ctrl = trim($ctrl);
		$model->act = trim($act);
		
		if($model->ctrl == 'externallink' && $model->act =='externallink')
			$model->type = 'link';
		else
			$model->type = '';
			
		
		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Menu']))
		{
			$model->attributes=$_POST['Menu'];
			$model->params = CJSON::encode(Yii::app()->request->getPost('params'));	
			$parent = Menu::model()->findByPk($model->parent_id);
			
			if($model->appendTo($parent))
			{	
			
            	$this->redirect(array('admin','menutype'=>$menutype));
            }
		}

		$this->render('create',array(
			'model'=>$model,
			'menutype'=>$menutype,
		));
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
    	$this->pageTitle = At::lang('Edit menu item');
		
		$model=$this->loadModel($id);
		$oldparent = $model->parent_id;
		

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Menu']))
		{
			$model->attributes=$_POST['Menu'];
			$model->params = CJSON::encode(Yii::app()->request->getPost('params'));
			
			if($model->ctrl == 'externallink' && $model->act =='externallink')
				$model->type = 'link';
			else
				$model->type = '';
			
			$model->saveNode();			
			$newparent = $model->parent_id;
			if($oldparent != $newparent)
			{
				$parent=Menu::model()->findByPk($newparent);
				$node=Menu::model()->findByPk($model->id);
				$node->moveAsLast($parent);
			}

            	$this->redirect(array('admin','menutype'=>$model->menutype));

		}

		$this->render('update',array(
			'model'=>$model,
		));
	}

	//apply menu
	public function actionApply($id){
		$this->pageTitle = At::lang('Edit menu item');
		
		$model=$this->loadModel($id);
		$oldparent = $model->parent_id;
		

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Menu']))
		{
			$model->attributes=$_POST['Menu'];
			$model->params = CJSON::encode(Yii::app()->request->getPost('params'));
			
			if($model->ctrl == 'externallink' && $model->act =='externallink')
				$model->type = 'link';
			else
				$model->type = '';
			
			$model->saveNode();			
			$newparent = $model->parent_id;
			if($oldparent != $newparent)
			{
				$parent=Menu::model()->findByPk($newparent);
				$node=Menu::model()->findByPk($model->id);
				$node->moveAsLast($parent);
			}

            	$this->redirect(array('update','id'=>$model->id));

		}
	}
	//copy menu
	public function actionCopy($menutype = null)
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		if(!$menutype ||empty($cid))
			$this->redirect(array('menutype'));
		$id = (int)$cid[0];
		$count = Menu::model()->count(array('condition'=>" menutype = '$menutype' "));
		$copy = Menu::model()->findByPk($id);
		$parent=Menu::model()->findByPk($copy->parent_id);
		
		$new = new Menu;
		$new->menutype = $copy->menutype;
		$new->title = $copy->title.' ('.$count.')';
		$new->published = $copy->published;
		$new->ordering = $copy->ordering + 1;
		$new->ctrl = $copy->ctrl;
		$new->act = $copy->act;
		$new->link = $copy->link;
		$new->type = $copy->type;
		$new->img = $copy->img;
		$new->parent_id = $copy->parent_id;
		$new->language = $copy->language;
		$new->browserNav = $copy->browserNav;
		$new->params = $copy->params;
		$new->metadesc = $copy->metadesc;
		$new->metakey = $copy->metakey;
		$new->appendTo($parent);
		$this->redirect(array('admin','menutype'=>$menutype));	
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
	
	//public function action deleteAll
	public function actionDeleteall($menutype)
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		foreach($cid as $id){
			if($model = Menu::model()->findByPk($id)){
				$model->deleteNode();
			}
		}
		
		$this->redirect(array('admin','menutype'=>$menutype));
	}
	
	/**
	 * Manages all models.
	 */
	public function actionAdmin($menutype=null)
	{
		if(!$menutype)
			$this->redirect(array('menutype'));
			
			
    	$this->pageTitle = At::lang('Manager Menu');
    
		$model=new Menu('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['Menu']))
			$model->attributes=$_GET['Menu'];
			
		$model->menutype = $menutype;

		$this->render('admin',array(
			'model'=>$model,
			'menutype'=>$menutype,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return Menu the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=Menu::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param Menu $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='menu-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
	//get title menu title
	public function getTitleMenu($data,$row)
	{
		$html = '';
		$html .='<div>';
		$html .='<a href="'.$this->createUrl('update',array('id'=>$data->id)).'">'.str_repeat('|--- ',$data->level -3).' '.$data->title.'</a>';
		$html .='</div>';
		$html .='<div>';
		$html .='<span style="font-size: 10px;">';
		$html .='Alias: '.$data->alias;
		$html .='</span>';
		$html .='</div>';
		return $html;
	}
	
	//get parent menu title
	public function getParentMenu($data,$row)
	{
		$menu = Menu::model()->findByPk($data->parent_id);
		if(!$menu)
			return '<span class="text-danger">'.At::lang('Not Found').'</span>';
		return $menu->title;
	}
	
	//create menutype
	public function actionAddmenutype()
	{
		$this->pageTitle = At::lang('Add new MenuType');
		
		$menutype = new MenuTypes;
		if(isset($_POST['MenuTypes']))
		{
			$menutype->attributes=$_POST['MenuTypes'];
			if($menutype->validate()){
				$root = Menu::model()->roots()->find();
				$model = new Menu;
				$model->menutype = $menutype->menutype;
				$model->title = $menutype->title;
				$model->alias = 'menutype-'.$menutype->menutype;
				$model->type = 'menutype';
				$model->parent_id = $root->id;
				$model->published = 1;
				if($model->appendTo($root))
					$this->redirect(array('menutype'));
			}
		}
		
		$this->render('addmenutype',array(
			'model'=>$menutype,
		));
	}
	
	//edit menutype
	public function actionEditmenutype($id)
	{
		$menutype = new MenuTypes;
		$model = $this->loadModel($id);
		$menutype->title = $model->title;
		$menutype->menutype = $model->menutype;
		
		$old_menutype = $model->menutype;
		if(isset($_POST['MenuTypes']))
		{	
			$menutype->attributes=$_POST['MenuTypes'];
			if($menutype->validate()){
				$model->menutype = $menutype->menutype;
				$model->title = $menutype->title;
				$model->alias = $menutype->menutype;
				$model->type = 'menutype';
				if($model->saveNode()){
					if($model->menutype != $old_menutype){					
						Menu::model()->updateAll(array('menutype'=>$model->menutype),"lft >= $model->lft AND rgt <= $model->rgt");
					}
					$this->redirect(array('menutype'));
				}
			}
		}
		$this->render('editmenutype',array(
			'model'=>$menutype,
		));
	}
	
	//all MenuType
	public function actionMenutype()
	{
		
    	$this->pageTitle = At::lang('Manager MenuType');
    
		$model=new Menu('search_menutype');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['Menu']))
			$model->attributes=$_GET['Menu'];

		$this->render('admin_menutype',array(
			'model'=>$model,
		));
	}
	
	//delete all menutype
	public function actionDeletemenutype()
	{
		
		$cid = (array)Yii::app()->request->getPost('cid');
		$criteria=new CDbCriteria;
		$criteria->addInCondition('id',$cid);
		$menutypes = Menu::model()->findAll($criteria);
		foreach($menutypes as $menu){
			$menu->deleteNode();
		}
		
		$this->redirect(array('menutype'));
	}
	
	public function countMenuChild($data,$row){
		$model = Menu::model()->findByPk($data->id);
		
		$count = Menu::model()->count(array('condition'=>"lft > $model->lft AND rgt < $model->rgt"));
		return $count;
	}
	
	//select menuitem
	public function actionSelectmenuitem($menutype)
	{
		$this->pageTitle = At::lang('Select menu item');
		$pathmenus  = ROOT_PATH.DS.'protected'.DS.'views';
		$arr_menus = array();
		$menus = CFileHelper::findFiles($pathmenus,array('fileTypes' => array('xml'), 'level'=> 1));
		foreach($menus as $file){
			$menu = simplexml_load_file($file);
			$arr_menus[] = array(
				'link'=>$this->createUrl('create',array('menutype'=>$menutype,'ctrl'=>$menu->controller,'act'=>$menu->action)),
				'name'=>(string)$menu->name,
				'desc'=>(string)$menu->description,
			);
		}
		$arr_menus[] = array(
				'link'=>$this->createUrl('create',array('menutype'=>$menutype,'ctrl'=>'externallink','act'=>'externallink')),
				'name'=>At::lang('Using External Link'),
				'desc'=>At::lang('Using External link example http://domain.com from another site'),
			);
			
	
		$this->render('selectmenu',array(
			'menus'=>$arr_menus,
			'menutype'=>$menutype,
			));
	}
	
	//load change menu item
	public function actionLoadmenuitem()
	{
		$this->layout = '/layouts/component';
		$this->pageTitle = At::lang('Select menu item');
		$pathmenus  = ROOT_PATH.DS.'protected'.DS.'views';
		$arr_menus = array();
		$menus = CFileHelper::findFiles($pathmenus,array('fileTypes' => array('xml'), 'level'=> 1));
		foreach($menus as $file){
			$menu = simplexml_load_file($file);
			$arr_menus[] = array(
				'link'=>'<a onClick="parent.addChangeMenu(\''.$menu->controller.'\',\''.$menu->action.'\');">'.(string)$menu->name.'</a>',
				'desc'=>(string)$menu->description,
			);
		}
		
		$arr_menus[] = array(
				'link'=>'<a onClick="parent.addChangeMenu(\'externallink\',\'externallink\');">'.At::lang('Using External Link').'</a>',
				'desc'=>At::lang('Using External link example http://domain.com from another site'),
			);
			
		$this->render('popupselectmenu',array(
			'menus'=>$arr_menus,
			));
	}
	
	//get published
	public function getPublished($data,$row)
	{
		 $id='set_public_state_'.$data->id;
		 $ajax['dataType'] = 'json';
		 $ajax['type'] = 'get';
		 $ajax['url'] = $this->createUrl('menu/setpublished');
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
		 $model = Menu::model()->findByPk($id);
		 if($model->published == 0)
		 {
		 	$model->published = 1;
			$arr['state'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Menu published success: <span class="text-success">{title}</span>','Menu',array('{title}'=>$model->title));
		 }
		else
		{
			$model->published = 0;
			$arr['state'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Menu Unpublished: <span class="text-danger">{title}</span>','Menu',array('{title}'=>$model->title));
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
		 $html .='<input type="text" class="form-control text-center" onChange="Trananh.setOrdering(this.value,\''.At::url('menu/setordering',array('id'=>$data->id)).'\');" value="'.$data->ordering.'" style="width:50px;" />';
		 return $html;
	 }
	 
	//set ordering
	public function actionSetordering($id)
	{
		$val= Yii::app()->request->getQuery('val');
		$model = Menu::model()->findByPk($id);
		if($model){
			$model->ordering = $val;
		}
		if($model->saveNode())
			echo CJSON::encode(array('error'=>0,'msg'=>'Set ordering ok: '.$model->ordering));
		else
			echo CJSON::encode(array('error'=>1,'msg'=>'Set ordering error: '.$model->ordering));
			
		Yii::app()->end();
	}
	
	//get home menu
	public function getHomeMenu($data,$row)
	{
		 $id='set_home_state_'.$data->id;
		 $ajax['dataType'] = 'json';
		 $ajax['type'] = 'get';
		 $ajax['url'] = $this->createUrl('menu/sethome');
		 $ajax['data']=array('state'=>$data->home,'id'=>$data->id);
		 $ajax['success']='js:function(data){if(data.error==0){var elem = $(\'#'.$id.'\');if(data.state == 1){Trananh.setStateContent(elem,data.state,data.title);}else{Trananh.setStateContent(elem,data.state,data.title);}$.gritter.add({title:data.msg,text:data.html});}else{alert(\''.At::lang('Error!. You do not have permission access.').'\');}}';
		 $html = '';
		 if($data->home == 1)
			 $html = '<a id="'.$id.'" class="text-yellow tip cur" title="'.At::lang('ON').'"><i class="fa fa-star fa-1x"></i></a>';
		else
			$html = '<a id="'.$id.'" class="text-muted tip cur" title="'.At::lang('OFF').'"><i class="fa fa-star-o fa-1x"></i></a>';
			
		 return $html;
	}
}
