<?php
class ShopproductController extends Controller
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
	 * Suggests tags based on the current user input.
	 * This is called via AJAX when the user is entering the tags input.
	 */
	public function actionSuggestTags()
	{
		if(isset($_GET['q']) && ($keyword=trim($_GET['q']))!=='')
		{
			$tags=ShopTag::model()->suggestTags($keyword);
			if($tags!==array())
				echo implode("\n",$tags);
		}
	}
	public function actionTest()
	{
		
		$tiers = ShopTierVariation::model()->findAll(array('condition'=>'product_id = 1 ','order'=>'ordering ASC'));
		$tier_variation = array();
		foreach($tiers as $t)
		{
			$tier_variation[$t->gtype]['name'] = $t->title;
			$tier_variation[$t->gtype]['option'][$t->name] = $t->name;
			$tier_variation[$t->gtype]['images'][$t->name] = $t->image;
		}
		
		var_dump($tier_variation);
		
		$model_list= ShopVariantList::model()->findAll(array('condition'=>'product_id = 1','order'=>'ordering ASC'));
		$variants = array();
		
		
		foreach($model_list as $l)
		{
			$a = array(
				'id'=>$l->id,
				'name'=>$l->name,
				'name_sub'=>$l->name_sub,
				'image'=>$l->image,
				'price'=>$l->price,
				'stock'=>$l->stock,
				'sku'=>$l->sku,
				'ordering'=>$l->ordering
			);
			$variants[] = $a;
		}
		
		var_dump($variants);
	}
	
	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{

    	$this->pageTitle = 'Thêm sản phẩm';
        
		$model=new ShopProduct;
		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);
		$variants = array();
		
	
		
	//	$capacitys = '';
		if(isset($_POST['ShopProduct']))
		{
			$images = Yii::app()->request->getPost('details');
			
			$variants = Yii::app()->request->getPost('vars',array());
			$group1 = Yii::app()->request->getPost('group1',array());
			$group2 = Yii::app()->request->getPost('group2',array());
			
			
			$model->attributes=$_POST['ShopProduct'];
			
			if($model->save())
			{	
				
				ShopImage::model()->updateByPk($images,array('product_id'=>$model->id,'state'=>1));
				
				$product_id = $model->id;
				if(!empty($group1['name']) && !empty($group1['options']))
				{
					$options  = array_filter(explode("\r\n",$group1['options']),'trim');
					$dtg1 =  array();
					foreach($options as $k=>$opt)
					{
						$dtg1[$k] = array(
							'product_id'=>$product_id,
							'gtype'=>0,
							'title'=>trim($group1['name']),
							'name'=>$opt,
							'image'=>trim((isset($group1['image'][$k]))?$group1['image'][$k]:''),
							'ordering'=>$k
						);
					}

					$builder = Yii::app()->db->schema->commandBuilder;
					$command=$builder->createMultipleInsertCommand('{{shop_tier_variation}}', $dtg1);
					$command->execute();

				}
				if(!empty($group2['name']) && !empty($group2['options']))
				{
					$options  = array_filter(explode("\r\n",$group2['options']),'trim');
					$dtg2 =  array();
					foreach($options as $k=>$opt)
					{
						$dtg2[$k] = array(
							'product_id'=>$product_id,
							'gtype'=>1,
							'title'=>trim($group2['name']),
							'name'=>$opt,
							'image'=>'',
							'ordering'=>$k
						);
					}

					$builder = Yii::app()->db->schema->commandBuilder;
					$command=$builder->createMultipleInsertCommand('{{shop_tier_variation}}', $dtg2);
					$command->execute();

				}
				$inserts = array();
				foreach($variants as $key=>$items)
				{
					if(isset($items['name']))
					{
						//1 tang
						$a = array(
							'product_id'=>$product_id,
							'name'=>$key,
							'name_sub'=>$items['name_sub'],
							'image'=>trim($items['image']),
							'price'=>(int)Helper::getNumberInString($items['price']),
							'stock'=>$items['stock'],
							'sku'=>$items['sku'],
							'ordering'=>$items['ordering']
						);

						$inserts[] = $a;
					}else{
						//2 tang
						foreach($items as $s=>$sub)
						{
							$a = array(
								'product_id'=>$product_id,
								'name'=>$key,
								'name_sub'=>$sub['name_sub'],
								'image'=>trim($sub['image']),
								'price'=>(int)Helper::getNumberInString($sub['price']),
								'stock'=>$sub['stock'],
								'sku'=>$sub['sku'],
								'ordering'=>$sub['ordering']
							);

							$inserts[] = $a;
						}
					}
				}
				if(count($inserts))
				{
					$builder = Yii::app()->db->schema->commandBuilder;
					$command=$builder->createMultipleInsertCommand('{{shop_variant_list}}', $inserts);
					$command->execute();
				}

				
				Yii::app()->user->setFlash('success',At::lang('Create Product success: :item','ShopProduct',array(':item'=>$model->title)));
            	$this->redirect(array('admin'));
            }
		}
		
		if(empty($model->content))
			$model->content = "&nbsp;";
	
		$this->render('create',array(
			'model'=>$model,
			'variants'=>$variants,
		//	'capacitys'=>$capacitys
		));
	}
	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
    	$this->pageTitle = 'Cập nhật SP #'.$id;
		$model=$this->loadModel($id);
		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);
		if(isset($_POST['ShopProduct']))
		{
			$images = Yii::app()->request->getPost('details');
			
			$variants = Yii::app()->request->getPost('vars',array());
			$group1 = Yii::app()->request->getPost('group1',array());
			$group2 = Yii::app()->request->getPost('group2',array());
			
			
			$model->attributes=$_POST['ShopProduct'];
			
		
			if($model->save())
			{
				ShopImage::model()->updateByPk($images,array('product_id'=>$model->id,'state'=>1));
				
				$product_id = $model->id;
				
				Yii::app()->db->createCommand("DELETE FROM {{shop_tier_variation}} WHERE product_id = $product_id")->execute();
				Yii::app()->db->createCommand("DELETE FROM {{shop_variant_list}} WHERE product_id = $product_id")->execute();
				
				if(!empty($group1['name']) && !empty($group1['options']))
				{
					$options  = array_filter(explode("\r\n",$group1['options']),'trim');
					$dtg1 =  array();
					foreach($options as $k=>$opt)
					{
						$dtg1[$k] = array(
							'product_id'=>$product_id,
							'gtype'=>0,
							'title'=>trim($group1['name']),
							'name'=>$opt,
							'image'=>trim((isset($group1['image'][$k]))?$group1['image'][$k]:''),
							'ordering'=>$k
						);
					}

					$builder = Yii::app()->db->schema->commandBuilder;
					$command=$builder->createMultipleInsertCommand('{{shop_tier_variation}}', $dtg1);
					$command->execute();

				}
				if(!empty($group2['name']) && !empty($group2['options']))
				{
					$options  = array_filter(explode("\r\n",$group2['options']),'trim');
					$dtg2 =  array();
					foreach($options as $k=>$opt)
					{
						$dtg2[$k] = array(
							'product_id'=>$product_id,
							'gtype'=>1,
							'title'=>trim($group2['name']),
							'name'=>$opt,
							'image'=>'',
							'ordering'=>$k
						);
					}

					$builder = Yii::app()->db->schema->commandBuilder;
					$command=$builder->createMultipleInsertCommand('{{shop_tier_variation}}', $dtg2);
					$command->execute();

				}
				$inserts = array();
				foreach($variants as $key=>$items)
				{
					if(isset($items['name']))
					{
						//1 tang
						$a = array(
							'product_id'=>$product_id,
							'name'=>$key,
							'name_sub'=>$items['name_sub'],
							'image'=>trim($items['image']),
							'price'=>(int)Helper::getNumberInString($items['price']),
							'stock'=>$items['stock'],
							'sku'=>$items['sku'],
							'ordering'=>$items['ordering']
						);

						$inserts[] = $a;
					}else{
						//2 tang
						foreach($items as $s=>$sub)
						{
							$a = array(
								'product_id'=>$product_id,
								'name'=>$key,
								'name_sub'=>$sub['name_sub'],
								'image'=>trim($sub['image']),
								'price'=>(int)Helper::getNumberInString($sub['price']),
								'stock'=>$sub['stock'],
								'sku'=>$sub['sku'],
								'ordering'=>$sub['ordering']
							);

							$inserts[] = $a;
						}
					}
				}
				if(count($inserts))
				{
					$builder = Yii::app()->db->schema->commandBuilder;
					$command=$builder->createMultipleInsertCommand('{{shop_variant_list}}', $inserts);
					$command->execute();
				}

				
				
			/*	Yii::app()->db->createCommand("DELETE FROM {{shop_product_category}} WHERE product_id = $model->id")->execute();
				$catidorder = Yii::app()->request->getPost('category');
				if(!empty($catidorder) && count($catidorder)){
					$nodes = array();
					foreach($catidorder as $item){
						$nodes[] = array('product_id'=>$model->id,'category_id'=>$item);
					}
					if(count($nodes)){
						$db=Yii::app()->db;
						$builder = $db->schema->commandBuilder;
						$command = $builder->createMultipleInsertCommand('{{shop_product_category}}',$nodes);
						$command->execute();
					}
				}
				*/
				
				
				Yii::app()->user->setFlash('success',At::lang('Update Product success: :item','ShopProduct',array(':item'=>$model->title)));
				
            	$this->redirect(array('admin'));
            }
		}
		if(empty($model->content))
			$model->content = "&nbsp;";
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
		$this->removeImageProduct($id);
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
		$alls = ShopProduct::model()->findAll($criteria);
		foreach($alls as $model){
			$this->removeImageProduct($model->id);
			$model->delete();
		}
		$this->redirect(array('admin'));
	}
    
	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
    	$this->pageTitle = 'Danh sách sản phẩm';
    
		$model=new ShopProduct('search');
	//	$model->unsetAttributes();  // clear any default values
	//	if(isset($_GET['ShopProduct']))
	//		$model->attributes=$_GET['ShopProduct'];
		$this->render('admin',array(
			'model'=>$model,
		));
	}
	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return ShopProduct the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=ShopProduct::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}
	/**
	 * Performs the AJAX validation.
	 * @param ShopProduct $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='shop-product-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
    
    //function apply ShopProduct    
	public function actionApply($id){
    	$this->pageTitle = At::lang('Apply ShopProduct');
		$model=$this->loadModel($id);
		if(isset($_POST['ShopProduct']))
		{
			$prices = Yii::app()->request->getPost('prices');
			$pricesunit = Yii::app()->request->getPost('pricesunit');
			$model->attributes=$_POST['ShopProduct'];
			if(!empty($prices)){
				$model->prices = CJSON::encode(array_filter($prices,'trim'));
				$model->prices_unit = CJSON::encode(array_filter($pricesunit,'trim'));
			}
			
		//	$model->params = CJSON::encode(Yii::app()->request->getPost('params'));	
		
			if($model->save())
			{
				Yii::app()->db->createCommand("DELETE FROM {{shop_product_category}} WHERE product_id = $model->id")->execute();
				$catidorder = Yii::app()->request->getPost('category');
				if(!empty($catidorder) && count($catidorder)){
					$nodes = array();
					foreach($catidorder as $item){
						$nodes[] = array('product_id'=>$model->id,'category_id'=>$item);
					}
					if(count($nodes)){
						$db=Yii::app()->db;
						$builder = $db->schema->commandBuilder;
						$command = $builder->createMultipleInsertCommand('{{shop_product_category}}',$nodes);
						$command->execute();
					}
				}
				Yii::app()->user->setFlash('success',At::lang('Apply ShopProduct success: :item','ShopProduct',array(':item'=>$model->title)));
            	$this->redirect(array('update','id'=>$model->id));
            }
		}
		
	}
    
    //copy new ShopProduct    
	public function actionCopy()
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		if(count($cid)==1){
			$id = $cid[0];
			$model = ShopProduct::model()->findByPk($id);
			
			$count = ShopProduct::model()->count();
			
			$atts = $model->attributes;
			unset($atts['id']);
			$new = new ShopProduct;
			$new->attributes = $atts;
			$new->title = $model->title .' - Copy '.$count;
			$new->isNewRecord  = true;
			if($new->save())
				Yii::app()->user->setFlash('success',At::lang(':name : copy success.','ShopProduct', array(':name'=>$new->title))); 
				else
				Yii::app()->user->setFlash('error',At::lang('Error copy ShopProduct.','ShopProduct'));
			
		}else{
			Yii::app()->user->setFlash('error',At::lang('Error copy ShopProduct.','ShopProduct'));
		}
		$this->redirect(array('admin'));
	}
	//product category
	public function ProductCategory($data,$row)
	{
		$category = ShopCategories::model()->findByPk($data->catid);
		if($category)
			return $category->title;
		return '<span class="text-danger text-error">'.At::lang('Not Found').'</span>';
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
		 $model = ShopProduct::model()->findByPk($id);
		 if($model->state == 0)
		 {
		 	$model->state = 1;
			$arr['state'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('ShopProduct published success: <span class="text-success">{title}</span>','Content',array('{title}'=>$model->title));
		 }
		else
		{
			$model->state = 0;
			$arr['state'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('ShopProduct Unpublished: <span class="text-danger">{title}</span>','Content',array('{title}'=>$model->title));
		}
		if($model->save()){
			$arr['error'] = 0;
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	 }
	 
	 //getFeatured
	 public function getFeatured($data,$row)
	 {
		 $html = '';
		 $id = 'freatured_'.$data->id;
		 if($data->featured == 1)
			 $html = '<a id="'.$id.'" rel="'.$this->createUrl('setFeatured',array('id'=>$data->id)).'" onClick="ajaxChangeValue(this.id,this.rel);" class="text-muted text-success  cur" title="'.At::lang('ON').'"><i class="fa fa-circle fa-1x"></i></a>';
		else
			$html = '<a id="'.$id.'" rel="'.$this->createUrl('setFeatured',array('id'=>$data->id)).'" onClick="ajaxChangeValue(this.id,this.rel);"  class=" text-muted  cur" title="'.At::lang('OFF').'"><i class="fa fa-circle fa-1x"></i></a>';
			
		 return $html;
	 }
	 public function actionSetFeatured($id)
	 {
		 $model = ShopProduct::model()->findByPk($id);
		 if($model->featured == 0)
		 {
		 	$model->featured = 1;
			$arr['featured'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Product featured success: <span class="text-success">{title}</span>','Content',array('{title}'=>$model->title));
		 }
		else
		{
			$model->featured = 0;
			$arr['featured'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Product Unfeatured: <span class="text-danger">{title}</span>','Content',array('{title}'=>$model->title));
		}
		if($model->save()){
			$arr['error'] = 0;
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	 }
	 //new isnew
	 public function getIsNew($data,$row)
	 {
		 $html = '';
		 $id = 'isnew_'.$data->id;
		 if($data->isnew == 1)
			 $html = '<a id="'.$id.'" rel="'.$this->createUrl('setIsNew',array('id'=>$data->id)).'" onClick="ajaxChangeValue(this.id,this.rel);" class="text-muted text-success  cur" title="'.At::lang('ON').'"><i class="fa fa-circle fa-1x"></i></a>';
		else
			$html = '<a id="'.$id.'" rel="'.$this->createUrl('setIsNew',array('id'=>$data->id)).'" onClick="ajaxChangeValue(this.id,this.rel);"  class=" text-muted  cur" title="'.At::lang('OFF').'"><i class="fa fa-circle fa-1x"></i></a>';
			
		 return $html;
	 }
	 public function actionSetIsNew($id)
	 {
		 $model = ShopProduct::model()->findByPk($id);
		 if($model->isnew == 0)
		 {
		 	$model->isnew = 1;
			$arr['isnew'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Product New success: <span class="text-success">{title}</span>','Content',array('{title}'=>$model->title));
		 }
		else
		{
			$model->isnew = 0;
			$arr['isnew'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Product Old: <span class="text-danger">{title}</span>','Content',array('{title}'=>$model->title));
		}
		if($model->save()){
			$arr['error'] = 0;
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	 }
	 //get isseller
	 public function getIsSeller($data,$row){
		 $html = '';
		 
		 $id = 'isseller_'.$data->id;
		 if($data->isseller == 1)
			 $html = '<a id="'.$id.'" rel="'.$this->createUrl('setIsSeller',array('id'=>$data->id)).'" onClick="ajaxChangeValue(this.id,this.rel);" class="text-muted text-success  cur" title="'.At::lang('ON').'"><i class="fa fa-circle fa-1x"></i></a>';
		else
			$html = '<a id="'.$id.'" rel="'.$this->createUrl('setIsSeller',array('id'=>$data->id)).'" onClick="ajaxChangeValue(this.id,this.rel);"  class=" text-muted  cur" title="'.At::lang('OFF').'"><i class="fa fa-circle fa-1x"></i></a>';
			
		 return $html;
	 }
	 public function actionSetIsSeller($id)
	 {
		 $model = ShopProduct::model()->findByPk($id);
		 if($model->isseller == 0)
		 {
		 	$model->isseller = 1;
			$arr['isseller'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Product Seller success: <span class="text-success">{title}</span>','Content',array('{title}'=>$model->title));
		 }
		else
		{
			$model->isseller = 0;
			$arr['isseller'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Product Seller: <span class="text-danger">{title}</span>','Content',array('{title}'=>$model->title));
		}
		if($model->save()){
			$arr['error'] = 0;
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	 }
	 //get product sale off
	 public function getIsSaleof($data,$row)
	 {
		 $html = '';
		 
		 $id = 'issaleoff_'.$data->id;
		 if($data->issaleof == 1)
			 $html = '<a id="'.$id.'" rel="'.$this->createUrl('setIsSaleOff',array('id'=>$data->id)).'" onClick="ajaxChangeValue(this.id,this.rel);" class="text-muted text-success  cur" title="'.At::lang('ON').'"><i class="fa fa-circle fa-1x"></i></a>';
		else
			$html = '<a id="'.$id.'" rel="'.$this->createUrl('setIsSaleOff',array('id'=>$data->id)).'" onClick="ajaxChangeValue(this.id,this.rel);"  class=" text-muted  cur" title="'.At::lang('OFF').'"><i class="fa fa-circle fa-1x"></i></a>';
			
		 return $html;
	 }
	 public function actionSetIsSaleOff($id){
		 
		 $model = ShopProduct::model()->findByPk($id);
		 if($model->issaleof == 0)
		 {
		 	$model->issaleof = 1;
			$arr['issaleof'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Product Sale OFF success: <span class="text-success">{title}</span>','Content',array('{title}'=>$model->title));
		 }
		else
		{
			$model->issaleof = 0;
			$arr['issaleof'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('Product Sale OFF: <span class="text-danger">{title}</span>','Content',array('{title}'=>$model->title));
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
		$model = ShopProduct::model()->findByPk($id);
		if($model){
			$model->ordering = $val;
		}
		if($model->save())
			echo CJSON::encode(array('error'=>0,'msg'=>'Set ordering ok: '.$model->ordering));
		else
			echo CJSON::encode(array('error'=>1,'msg'=>'Set ordering error: '.$model->ordering));
			
		Yii::app()->end();
	}
	//set weight
	public function weightHtml($data,$row)
	{
		 $html = '';
		 $html .='<input type="text" class="form-control text-center" onChange="Trananh.setOrdering(this.value,\''.$this->createUrl('setweight',array('id'=>$data->id)).'\');" value="'.$data->weight.'" style="width:70px;" />';
		 return $html;
	}
	//set ordering
	public function actionsetweight($id)
	{
		$val= Yii::app()->request->getQuery('val');
		$model = ShopProduct::model()->findByPk($id);
		if($model){
			$model->weight = $val;
		}
		if($model->save())
			echo CJSON::encode(array('error'=>0,'msg'=>'Set Weight ok: '.$model->weight));
		else
			echo CJSON::encode(array('error'=>1,'msg'=>'Set Weight error: '.$model->weight));
			
		Yii::app()->end();
	}
	//upload image multiple
	public function actionUpload()
	{
		$arr['error']  = 0;
		$arr['msg']  = '';
		$arr['imageid']  =0;
		$arr['name'] = '';
		$arr['imagelarge'] = '';
		
		$filename = Yii::app()->request->getPost('title');
		$id  = Yii::app()->request->getQuery('id');
		if(!$id)
			$id = 0;
		$product_watermark  = Yii::app()->config->get('product_watermark');
		$watermark_image  = Yii::app()->config->get('watermark_image');
		
		
		$root= ROOT_PATH.DS.'data';
		$folder = date('Y');
		$path_origin = ROOT_PATH.DS.'data'.DS.'origin'.DS.'images'.DS.$folder;
		$path = ROOT_PATH.DS.'data'.DS.'images'.DS.$folder;
		$path_thumb = ROOT_PATH.DS.'data'.DS.'thumb'.DS.$folder;
		Yii::import('application.vendors.*');
		include  "class.upload.php";
		
		if(isset($_FILES["file"])){
		
		//for($i=0; $i<count($_FILES['uploadfile']['name']); $i++){
			
		
				$img = new Upload($_FILES["file"]);
				if ($img->uploaded) {
					
					$width_origin = $img->image_src_x;
					$height_origin= $img->image_src_y;
				
				
					if(empty($filename))
						$filename = $img->file_src_name_body;
					$filename = substr(Helper::alias($filename,'-'),0,50).'-'.time();
					
				/* 	$img->file_new_name_body = $filename;
					$img->image_resize          = true;
					$img->image_x               = 800;
					$img->image_ratio_y         = true;
					$img->Process($path_origin);
				*/	
					if($width_origin<400){
						$arr['msg'] = 'Lỗi kích thước anh quá nhỏ.';
						$arr['error'] = 'Chiều rộng ảnh nhỏ nhất là 400px.! '; 
						$files['files'][] = $arr;
						echo json_encode($files);
						Yii::app()->end();
						
					}
					
					$img->file_new_name_body = $filename;
					//$img->image_resize          = true;
					//$img->image_ratio_fill      = true;
					//$img->image_x               = 520;
					//$img->image_y               = 520;
					if($width_origin > 1200){
						$img->image_resize = true;
					   $img->image_x = 1000;
					   $img->image_ratio_y = true;
					}
					
					
//					if($product_watermark){
//						$path_mark = ROOT_PATH.DS. str_replace('/',DS,$watermark_image);
//						if(file_exists($path_mark)){
//							$img->image_watermark       = $path_mark;
//							$img->image_watermark_position = 'TR';
//						}
//					}
					
					$img->Process($path);
 
					
					$img->file_new_name_body = $filename;
					$img->image_resize          = true;
					//$img->image_ratio_fill      = true;
					$img->image_ratio_crop      = true;
					$img->image_x               = 260;
					$img->image_y               = 260;
		
					$img->Process($path_thumb);
		
					if ($img->processed) {
					
						$ext = $img->file_dst_name_ext;
						
						$filename = $img->file_dst_name;
		
						$detail = new ShopImage;
		
						$detail->product_id = $id;
		
						$detail->image = $folder.'/'.$filename;
		
						$detail->created = date('Y-m-d H:i:s');
		
						$detail->state = 1;
						$detail->name = $filename;
						$detail->ordering = 0;
						$sql = 'SELECT COUNT(*) FROM {{shop_images}} WHERE product_id = '.$detail->product_id;
						$command = Yii::app()->db->createCommand($sql);
						$detail->ordering = $command->queryScalar();
						
						if($detail->save()){
						
							$arr['imagelarge'] = $detail->image;
							$arr['msg'] = 'Tải ảnh thành công.';
							$arr['image'] = ROOT_URL.'data/thumb/'.$arr['imagelarge'];
							$arr['imageid'] = $detail->id;
							$arr['url'] = $arr['image'];
							$arr['deleteType'] = "DELETE";
							$arr['deleteUrl'] = null;
					
						}
		
					}else{
		
						$arr['msg'] = 'Lưu ảnh không thành công';
		
					}
		
			//	}
				
		}
		
		}
		$files['files'][] = $arr;
		echo json_encode($files);
		Yii::app()->end();	
	}
	public function actionSortimage()
	{
		$items = Yii::app()->request->getPost('item',array());
		foreach($items as $i=>$id)
		{
			$sql = "UPDATE {{shop_images}} SET ordering = $i WHERE id = ".$id;
			$command = Yii::app()->db->createCommand($sql);
			$command->execute();
		}
	}
	//upload image single
	public function actionUpload_old()
	{
		$arr['error'] = 1;
		$arr['msg'] = 'Tải ảnh không thành công';
		$arr['image'] = '';
		$id  = Yii::app()->request->getQuery('id');
		if(!$id)
			$id = 0;
		$root= ROOT_PATH.DS.'data';
		$folder = date('Y_m');
		
		$path_origin = ROOT_PATH.DS.'data'.DS.'origin'.DS.'images'.DS.$folder;
		$path = ROOT_PATH.DS.'data'.DS.'images'.DS.$folder;
		$path_thumb = ROOT_PATH.DS.'data'.DS.'thumb'.DS.$folder;
		
		Yii::import('application.vendors.*');
		include  "class.upload.php";
		
		
		$file = $_FILES['uploadfile'];
		
		
		$old_name = $file['name'];
		$filename = ATFile::getFileName($old_name);
		$filename = Helper::filename($filename);
		$filename .='_'.time();
		
		$img = new Upload($file);
		if ($img->uploaded) {
			$img->file_new_name_body = $filename;
			$img->Process($path_origin);
			
			$img->Process($path);
			$img->file_new_name_body = $filename;
			$img->image_resize          = true;
			$img->image_x               = 400;
			$img->image_y               = 236;
			$img->Process($path_thumb);
			if ($img->processed) {
				$filename = $img->file_dst_name;
				$detail = new ShopImage;
				$detail->product_id = $id;
				$detail->image = $folder.'/'.$filename;
				$detail->created = time();
				$detail->state = 1;
				if($detail->save()){
					$arr['id'] = $detail->id;
					$arr['error'] = 0;
					$arr['image'] = $folder.'/'.$filename;
				}
			}else{
				$arr['msg'] = 'Lưu ảnh không thành công';
			}
		}
		
		
		echo CJSON::encode($arr);
		Yii::app()->end();	
	}
	
	//remove image product attach
	public function actionRemoveimage()
	{
		$id = (int)Yii::app()->request->getPost('id');
		$model = ShopImage::model()->findByPk($id);
		
		$arr['error'] = 1;
		$arr['msg'] = 'Xóa không thành công';
		$arr['id'] = $id;
		if($model){
			
			$path = ROOT_PATH.DS.'data'.DS.'images'.DS.$model->image;
			$path = str_replace('/',DS,$path);
			$path_thumb = ROOT_PATH.DS.'data'.DS.'thumb'.DS.$model->image;
			$path_thumb = str_replace('/',DS,$path_thumb);
			if(file_exists($path_thumb))
				unlink($path_thumb);
			if(file_exists($path))
				unlink($path);
				
			$model->delete();
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	
	public function removeImageProduct($id){
		$images = ShopImage::model()->findAll(array('condition'=>'product_id = '.$id));
		foreach($images as $model){
			$path = ROOT_PATH.DS.'data'.DS.'images'.DS.$model->image;
			$path = str_replace('/',DS,$path);
			$path_thumb = ROOT_PATH.DS.'data'.DS.'thumb'.DS.$model->image;
			$path_thumb = str_replace('/',DS,$path_thumb);
			if(file_exists($path_thumb))
				unlink($path_thumb);
			if(file_exists($path))
				unlink($path);
				
			$model->delete();
		}
		
	}
	//config
	//add id code
	public function actionConfig()
	{
		
		$this->pageTitle = 'Cấu hình quản lý sản phẩm';
		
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
		//load language
	public function loadLanguage($data,$row)
	{
		$languages = Yii::app()->params['languages'];
		$html  = '';
		foreach($languages as $key=>$lang){
			$find = ShopProductLang::model()->find('post_id = :post_id AND language =:language',array(':post_id'=>$data->id,':language'=>$key));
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
		
		
		$post = ShopProduct::model()->findByPk($post_id);
		
		$model = ShopProductLang::model()->find('post_id = :post_id AND language =:language',array(':post_id'=>$post_id,':language'=>$lang));
		if(!$model){
			$model = new ShopProductLang;
			$model->post_id = $post_id;
			$model->language = $lang;
		}
		
		 if(isset($_POST['ShopProductLang']))
		{
			$model->attributes=$_POST['ShopProductLang'];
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
		$model = ShopProductLang::model()->findByPk($id);
		$model->delete();
		
		Yii::app()->user->setFlash('success',At::lang(':name : remove success.','Content', array(':name'=>$model->title)));
		
		$this->redirect(array('admin'));
		
	}
	
	public function priceOrigin($data,$row)
	{
		$html = '';
		$html = '<input type="text" value="'.Helper::onFormatPrice($data->price_origin,'').'" onChange="changeUpdatePriceOrigin('.$data->id.',this.value);" class="form-control" disabled />';
		return $html;
	}
	
	
	public function actionexportshopee($cat)
	{
		$this->pageTitle = 'Xuất danh sách file Excel Shopee';
		
		$total = ShopProduct::model()->count(array('condition'=>'state = 1 AND status = 1 AND catid= '.$cat));
		$this->render('exportshopee',array('total'=>$total,'catid'=>$cat));
	}
	
	//export page email
	public function actionExportshopeeexcel($catid,$offset,$limit,$page)
	{
		$this->pageTitle = 'Xuất danh sách file Excel';
		Yii::import('application.vendors.*');
		include  "excel/Classes/PHPExcel/IOFactory.php";
		
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->getProperties()->setCreator("Tran Anh")
							 ->setLastModifiedBy("Tran Anh")
							 ->setTitle("Product Upload Shopee")
							 ->setSubject("Product Upload Shopee")
							 ->setDescription("Product Upload Shopee Auto")
							 ->setKeywords("shopee")
							 ->setCategory("Upload Product");
							 
							 
		$criteria = new CDbCriteria(array(
			'order' => 'id ASC',
			'limit' => $limit,
			'offset' => $offset
	    )); 
		$criteria->compare('state',1);
		$criteria->compare('status',1);
		$criteria->compare('catid',$catid);
		
		$products = ShopProduct::model()->findAll($criteria);
		foreach($products as $i=>$product){
			$category = ShopCategories::model()->findByPk($product->catid);
			$images =  ShopImage::model()->findAll(array('condition'=>' product_id = '.$product->id));
			$i = $i + 1;
			$name = Yii::app()->config->get('shopeetitlehead').' '.$product->title.' '.Yii::app()->config->get('shopeetitlefooter');
			$description =  $product->introtext."\n".strip_tags($product->content)."\n";
			$description = Yii::app()->config->get('shopeehead')."\n".$description;
			$description .= 'Xem chi tiết trên website: http://thichlambanh.com/go/'.$product->id.'.htm';
			$description = $description."\n".Yii::app()->config->get('shopeefooter');
			$description = Helper::decodeHtmlEnt($description);
			
			$price = $product->price;
			$_plus_price = Yii::app()->config->get('shopeepriceplus');
			if($_plus_price != 0){
				$plus_price = ($_plus_price/100) * $price;
				$price = $price + $plus_price;
			}
			$stock = 10;
			$image1 = ROOT_URL.'data/images/'.$product->image;
			$image2 = $image3 = $image4 = $image5 = $image6 = $image7 = $image8 = '';
			foreach($images as $k=>$m){
				if($k==0){
					$image2 = ROOT_URL.'data/images/'.$m->image;
				}
				if($k==1){
					$image3 = ROOT_URL.'data/images/'.$m->image;
				}
				if($k==2){
					$image4 = ROOT_URL.'data/images/'.$m->image;
				}
				if($k==3){
					$image5 = ROOT_URL.'data/images/'.$m->image;
				}
				if($k==4){
					$image6 = ROOT_URL.'data/images/'.$m->image;
				}
			}
			$objPHPExcel->getActiveSheet()->setCellValue('A'.$i,$category->shopee_cat_id)
                              ->setCellValue('B'.$i, $name)
                              ->setCellValue('C'.$i, $description)
                              ->setCellValue('D'.$i, $price)
							  ->setCellValue('E'.$i, $stock)
							  ->setCellValue('F'.$i, $product->weight)
							  ->setCellValue('G'.$i, 2)
							  ->setCellValue('CL'.$i, $image1)
							  ->setCellValue('CM'.$i, $image2)
							  ->setCellValue('CN'.$i, $image3)
							  ->setCellValue('CO'.$i, $image4)
							  ->setCellValue('CP'.$i, $image5)
							  ->setCellValue('CQ'.$i, $image6)
							  ->setCellValue('CR'.$i, $image7)
							  ->setCellValue('CS'.$i, $image8);
			
		}
		
		$filename = Helper::alias(ROOT_URL).'-Page-'.$page.'-offset-'.$offset.'-limit-'.$limit.'-';
		
		$objPHPExcel->getActiveSheet()->setTitle('Product Shopee');
		$objPHPExcel->setActiveSheetIndex(0);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="'.$filename.'Product_shopee_upload.xlsx"');
		header('Cache-Control: max-age=0');
		// If you're serving to IE 9, then the following may be needed
		header('Cache-Control: max-age=1');
		
		// If you're serving to IE over SSL, then the following may be needed
		header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
		header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
		header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
		header ('Pragma: public'); // HTTP/1.0
		
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');
		exit;
		
		Yii::app()->end();
		
	}
	
	public function actiongooglemerchant($cat)
	{
		$criteria = new CDbCriteria(array(
			'order' => 'id ASC'
	    )); 
		$criteria->compare('state',1);
		$criteria->compare('status',1);
		$criteria->compare('catid',$cat);
		
		$products = ShopProduct::model()->findAll($criteria);
		
		$this->pageTitle = 'Xuất danh sách file Excel Google Merchant Center feed';
		Yii::import('application.vendors.*');
		include  "excel/Classes/PHPExcel/IOFactory.php";
		
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->getProperties()->setCreator("Tran Anh")
							 ->setLastModifiedBy("Tran Anh")
							 ->setTitle("Google Merchant Center feed")
							 ->setSubject("Google Merchant Center feed")
							 ->setDescription("Google Merchant Center feed")
							 ->setKeywords("Google Merchant Center feed")
							 ->setCategory("Google Merchant Center feed");
							 
		$objPHPExcel->getActiveSheet()->setCellValue('A1','id')
                              ->setCellValue('B1', 'tiêu đề')
                              ->setCellValue('C1', 'mô tả̉')
                              ->setCellValue('D1', 'liên kết')
							  ->setCellValue('E1', 'tình trạng')
							  ->setCellValue('F1', 'giá')
							  ->setCellValue('G1', 'còn hàng')
							  ->setCellValue('H1', 'liên kết hình ảnh')
							  ->setCellValue('I1', 'gtin')
							  ->setCellValue('J1', 'mpn')
							  ->setCellValue('K1', 'nhãn hiệu')
							  ->setCellValue('L1', 'danh mục sản phẩm của Google');
			
		foreach($products as $i=>$product)
		{
			$i = $i + 2;
			$objPHPExcel->getActiveSheet()->setCellValue('A'.$i,$product->id)
                              ->setCellValue('B'.$i, $product->title)
                              ->setCellValue('C'.$i, strip_tags($product->introtext.' '.$product->content))
                              ->setCellValue('D'.$i, 'http://thichlambanh.com/'.$product->alias.'-'.$product->id.'.html')
							  ->setCellValue('E'.$i, 'new')
							  ->setCellValue('F'.$i, $product->price.' VND')
							  ->setCellValue('G'.$i, 'in stock')
							  ->setCellValue('H'.$i, 'http://thichlambanh.com/data/images/'.$product->image)
							  ->setCellValue('I'.$i, '')
							  ->setCellValue('J'.$i, '')
							  ->setCellValue('K'.$i, '')
							  ->setCellValue('L'.$i, '');
			
		}
							 
		
		$filename = 'Google Merchant Center feed - '.date('Y-m-d');
		
		$objPHPExcel->getActiveSheet()->setTitle('Product Shopee');
		$objPHPExcel->setActiveSheetIndex(0);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="'.$filename.'-thichlambanh-shopping.xlsx"');
		header('Cache-Control: max-age=0');
		// If you're serving to IE 9, then the following may be needed
		header('Cache-Control: max-age=1');
		
		// If you're serving to IE over SSL, then the following may be needed
		header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
		header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
		header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
		header ('Pragma: public'); // HTTP/1.0
		
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');
		exit;
		
		Yii::app()->end();				 
		
	}
	
	public function actionFolderimage()
	{
		$this->pageTitle = 'Tải danh sách ảnh chia sẻ';
		
		$this->render('folderimage');
	}
	
	//upload file image share
	public function actionUpfileshareimg()
	{
		$arr['error']  = 0;
		$arr['msg']  = '';
		$arr['imageid']  =0;
		$arr['name'] = '';
		$arr['imagelarge'] = '';
		
		Yii::import('application.vendors.*');
		include  "class.upload.php";
		
		//$command = Yii::app()->db->createCommand("SELECT MAX(id) FROM {{shop_products}} ");
		//$max = $command->queryScalar();
						
						
		if(isset($_FILES["file"])){
			
			$img = new Upload($_FILES["file"]);
			if ($img->uploaded) {
				
				$arr['size'] = $img->file_src_size;
				$arr['name'] = $img->file_src_name;
				
				$width_origin = $img->image_src_x;
				$height_origin= $img->image_src_y;
				
				$file_src_name_body = $img->file_src_name_body;
				$filename = Helper::alias($file_src_name_body,'-');
				
				
				$path = ROOT_PATH.DS.'data'.DS.'images'.DS.'spmoi'.DS;
				
				
				if($width_origin<400){
					$arr['msg'] = 'Lỗi kích thước anh quá nhỏ.';
					$arr['error'] = 'Chiều rộng ảnh nhỏ nhất là 400px.! '; 
					$files['files'][] = $arr;
					echo json_encode($files);
					Yii::app()->end();
				}
				$img->file_new_name_body = $filename;
				$img->Process($path);
				
				/*if($noresize == 0)
				{
					if($width_origin>1280)
					{
						$img->image_ratio_fill  = true;
						$img->image_resize 		= true;
						$img->image_x = 1280;
						$img->image_y = 960;
					}
				}
				 else if($width_origin>960)
				{
					$img->image_ratio_fill  = true;
					$img->image_resize 		= true;
					$img->image_x = 960;
					$img->image_y = 720;
				}else if($width_origin>640)
				{
					$img->image_ratio_fill  = true;
					$img->image_resize 		= true;
					$img->image_x = 640;
					$img->image_y = 480;
				} */
				
			
				/* $img->file_new_name_body = $filename;
				//$img->image_ratio_fill  = true;
				$img->image_resize 		= true;
				$img->image_ratio_crop  = true;
				$img->image_x = 320;
				$img->image_y = 240;
				$img->Process($path_thumb); */
				
				if($img->processed) {
					
					$filename = $img->file_dst_name;
					$image = 'images/spmoi/'.$filename;
					
					$arr['msg'] = 'Tải ảnh thành công.';
					$arr['image'] = $image;
					$arr['url'] = $arr['image'];
					$arr['deleteType'] = "DELETE";
					$arr['deleteUrl'] = null;
					
				}
				
				
			}
			
			
		}
		
		$files['files'][] = $arr;
		echo json_encode($files);
		Yii::app()->end();
	}
	
	//export list image
	public function actionexportimage()
	{
		$images = CFileHelper::findFiles(ROOT_PATH.DS.'data'.DS.'images'.DS.'spmoi',array('fileTypes' => array('jpg','jpeg','bmp','gif'), 'level'=> 1));
		$filename = 'Danh-sach-anh-san-pham';
		 header("Content-type: text/plain");
  		 header("Content-Disposition: attachment; filename=".$filename.".txt");
		 
		foreach($images as $img)
		{
			echo str_replace(ROOT_PATH.DS.'data'.DS.'images'.DS.'spmoi'.DS,ROOT_URL.'data/images/spmoi/',$img)."\n";
		}
		Yii::app()->end();
	}
	
	//export list image
	public function actionDanhsachanh()
	{
		$images =  ShopImage::model()->findAll(array('order'=>' id DESC'));
		
		$filename = 'Danh-sach-anh-san-pham-'.date('Y-m-d');
		 header("Content-type: text/plain");
  		 header("Content-Disposition: attachment; filename=".$filename.".txt");
		 
		foreach($images as $img)
		{
			echo ROOT_URL.'data/images/'.$img->image."\n";
		}
		Yii::app()->end();
	}
	
	
	public function actionUploadimagechild()
	{
		//echo '2023/vn-11134201-23030-8q319q4krwov74-1694679380.jpg';
		//Yii::app()->end();
		if (isset($_FILES["image"])) {
			  
			  $fileName = $_FILES["image"]["name"];
			//  $fileTmpName = $_FILES["image"]["tmp_name"];
			$folder = date('Y');
		
			$path = ROOT_PATH.DS.'data'.DS.'images'.DS.$folder;
			$path_thumb = ROOT_PATH.DS.'data'.DS.'thumb'.DS.$folder;
			Yii::import('application.vendors.*');
			include  "class.upload.php";
			$img = new Upload($_FILES["image"]);
			if ($img->uploaded){
				
				$width_origin = $img->image_src_x;
				
				$height_origin= $img->image_src_y;
				
						$filename = $img->file_src_name_body;
					$filename = substr(Helper::alias($filename,'-'),0,50).'-'.time();
				
					$img->file_new_name_body = $filename;
					$img->image_resize          = true;
					$img->image_x               = 800;
					$img->image_ratio_y         = true;
					$img->Process($path);
				
					$img->file_new_name_body = $filename;
					$img->image_resize          = true;
					//$img->image_ratio_fill      = true;
					$img->image_ratio_crop      = true;
					$img->image_x               = 320;
					$img->image_y               = 320;
		
					$img->Process($path_thumb);
					if ($img->processed) {
						$filename = $img->file_dst_name;
						
						echo $folder.'/'.$filename;
					}
				
			}
		}
	}
}
