<?php
/**
 * This is the model class for table "{{menu}}".
 *
 * The followings are the available columns in table '{{menu}}':
 * @property integer $id
 * @property string $menutype
 * @property string $title
 * @property string $alias
 * @property string $ctrl
 * @property string $act
 * @property string $link
 * @property string $type
 * @property integer $published
 * @property string $parent_id
 * @property string $level
 * @property integer $ordering
 * @property string $browserNav
 * @property string $img
 * @property string $params
 * @property integer $lft
 * @property integer $rgt
 * @property integer $home
 * @property string $language
 * @property string $create_time
 * @property string $update_time
 * @property string $metakey
 * @property string $metadesc
 */
class Menu extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{menu}}';
	}
	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('id, menutype, title, alias, ctrl, act, link, type, published, parent_id, level, ordering, browserNav, img, params, lft, rgt, home, language, create_time, update_time, metakey, metadesc', 'safe', 'on'=>'search'),
		);
	}
	
	/* 
	* default tree load
	*/
	public function behaviors()
	{
		return array(
			'nestedSetBehavior'=>array(
				'class'=>'application.commands.behaviors.NestedSetBehavior',
				'leftAttribute'=>'lft',
				'rightAttribute'=>'rgt',
				'levelAttribute'=>'level',
			),
		);
	}
	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return array(
		);
	}
	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Menu the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
	
	public static function getItems($menuid){
		$current_url = Yii::app()->request->url;
		$hostinfo = Yii::app()->request->hostInfo;
		$model = Menu::model()->findByPk($menuid);
		if(!$model)
			return array();
			
		$results = $model->children()->findAll(array('condition'=>'published = 1','order'=>'ordering asc, lft asc'));
		$items = array();
		if(empty($results))
			return $items;
		foreach($results AS $result)
		{
			$childItems= Menu::getItems($result->id);
			$class = '';
			if($childItems)
				$class = ' parent_menu ';
			
			if($result->type != 'link')
				$url = array($result->ctrl.'/'.$result->act,'itemId'=>$result->id);
			else
				$url = $result->link; 
		
		$lRegister = new LRegistry;
		$lRegister->loadJson($result->params);	
		$itemclass = ' '.$lRegister->get('itemclass');
		$icon = $lRegister->get('icon');
				
				$items[$result->id] = array(	
					
				   'label'         => $result->title,
				   'url'           => $url,
				   'itemOptions'   =>  array('class'=>' level-'.($result->level-2).$class.' item-'.$result->id),
				   'linkOptions'   =>  array('class'=>' item-'.$result->id.$itemclass, 'title'=>$result->title, 'target'=>$result->browserNav),
				   'submenuOptions'=> array('class'=>'sub_menu '),
				   'items'         => $childItems, 
				 );
				 if(!empty($icon))
					$items[$result->id]['linkOptions']['icon'] = $icon; 
				 
				 if(!is_array($items[$result->id]['url'])){
					 
					 $menu_url = trim($items[$result->id]['url'],'/');
					 $menu_url = str_replace($hostinfo,'',$menu_url);
					 
					 if(strpos($current_url,$menu_url) !== false){
						 $items[$result->id]['active'] = true;
					 }
					 
				 }
				
		}
				
		return $items;
				
	}
    
}
