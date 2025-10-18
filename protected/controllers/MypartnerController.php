<?php

class MypartnerController extends CController
{
	public $layout='//layouts/component';
	
	public function actionIndex()
	{
		
		$this->redirect(Yii::app()->homeUrl);
		Yii::app()->end();
	}
	
	public function actionLoad($id)
	{
		
		if(isset($_GET['gp']))
		{
				
			$command = Yii::app()->db->createCommand();
			$command->select('t.*, t2.id cat_id, t2.title cat_title');
			$command->from('{{shop_products}} as t');
			$command->leftjoin('{{shop_categories}} as t2','t.catid = t2.id');
			//$command->leftjoin('{{shop_images}} t3','t3.product_id = t.id ');
			$command->where("t.state = 1 AND t.id = '".$id."'");
			$all = $command->queryRow();
			$item_id = $all['id'];
			$images = ShopImage::model()->findAll(array('condition'=>'product_id = '.$item_id,'order'=>'ordering asc, id desc'));
			$all['images'] = $images;
		
			echo CJSON::encode($all);
		}
		
		Yii::app()->end();
	}
	
	
}