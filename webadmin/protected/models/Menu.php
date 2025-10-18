<?php
/**
 * This is the model class for table "{{menu}}".
 *
 * The followings are the available columns in table '{{menu}}':
 * @property integer $id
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
			array('title', 'required'),
			array('published, ordering, lft, rgt, home', 'numerical', 'integerOnly'=>true),
			array('title, alias, img', 'length', 'max'=>255),
			array('ctrl, act', 'length', 'max'=>50),
			array('link', 'length', 'max'=>1024),
			array('type', 'length', 'max'=>16),
			array('parent_id, level, browserNav', 'length', 'max'=>10),
			array('language', 'length', 'max'=>7),
			array('alias, menutype, ctrl, act, link, type, img, params, create_time, update_time, metakey, metadesc','safe'),
			array('alias','alias'),
			array('alias', 'unique', 'message' => At::lang("This alias name already exists.")),
			array('ctrl, act, link, type, img, params, metakey, metadesc','default','value'=>''),
			array('create_time, update_time','default','value'=>date('Y-m-d H:i:s')),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, menutype, title, alias, ctrl, act, link, type, published, parent_id, level, ordering, browserNav, img, params, lft, rgt, home, language, create_time, update_time, metakey, metadesc', 'safe', 'on'=>'search'),
		);
	}
	
	/**
	 * built alias.
	 */
	public function alias($attribute,$params)
	{
		if($this->alias == null)
		$this->alias=Helper::alias($this->title);
		else
		$this->alias=Helper::alias($this->alias);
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
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'title' => At::lang('Title','Menu'),
			'alias' => At::lang('Alias','Menu'),
			'ctrl' => 'Ctrl',
			'act' => 'Act',
			'link' => 'Link',
			'type' => 'Type',
			'published' => At::lang('Published','Menu'),
			'parent_id' => At::lang('Parent','Menu'),
			'level' => 'Level',
			'ordering' => At::lang('Ordering'),
			'browserNav' => At::lang('Browser Nav','Menu'),
			'img' => At::lang('Img','Menu'),
			'params' => 'Params',
			'lft' => 'Lft',
			'rgt' => 'Rgt',
			'home' => At::lang('Home','Menu'),
			'language' => At::lang('Language'),
			'create_time' => 'Create Time',
			'update_time' => 'Update Time',
			'metakey' => At::lang('Metakey'),
			'metadesc' => At::lang('Metadesc'),
		);
	}
	/**
	 * Retrieves a list of models based on the current search/filter conditions.
	 *
	 * Typical usecase:
	 * - Initialize the model fields with values from filter form.
	 * - Execute this method to get CActiveDataProvider instance which will filter
	 * models according to data in model fields.
	 * - Pass data provider to CGridView, CListView or any similar widget.
	 *
	 * @return CActiveDataProvider the data provider that can return the models
	 * based on the search/filter conditions.
	 */
	public function search()
	{
		// @todo Please modify the following code to remove attributes that should not be searched.
		$criteria=new CDbCriteria;
		$criteria->compare('id',$this->id);
		$criteria->compare('menutype',$this->menutype,true);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('alias',$this->alias,true);
		$criteria->compare('ctrl',$this->ctrl,true);
		$criteria->compare('act',$this->act,true);
		$criteria->compare('link',$this->link,true);
		$criteria->compare('type',$this->type,true);
		$criteria->compare('published',$this->published);
		$criteria->compare('parent_id',$this->parent_id,true);
		$criteria->compare('level','>2',true);
		$criteria->compare('ordering',$this->ordering);
		$criteria->compare('browserNav',$this->browserNav,true);
		$criteria->compare('img',$this->img,true);
		$criteria->compare('params',$this->params,true);
		$criteria->compare('lft',$this->lft);
		$criteria->compare('rgt',$this->rgt);
		$criteria->compare('home',$this->home);
		$criteria->compare('language',$this->language,true);
		$criteria->compare('create_time',$this->create_time,true);
		$criteria->compare('update_time',$this->update_time,true);
		$criteria->compare('metakey',$this->metakey,true);
		$criteria->compare('metadesc',$this->metadesc,true);
		$sort = new CSort;
        $sort->defaultOrder = 'lft ASC';
		/* $sort->attributes = array(
            'id' => 'id',
			'state' => 'state',
            'title' => 'title',
        ); */
		$sort->applyOrder($criteria);
		
		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
			'sort' => $sort,
			'pagination'=>array(
                    'pageSize'=>Yii::app()->user->getState('pageSize',Yii::app()->params['pageSize']),
             ),
		));
	}
	
	//search all menutype
	public function search_menutype()
	{
		$criteria=new CDbCriteria;
		$criteria->compare('id',$this->id);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('alias',$this->alias,true);
		$criteria->compare('published',$this->published);
		$criteria->compare('parent_id',$this->parent_id,true);
		$criteria->compare('level',2,true);
		$criteria->compare('ordering',$this->ordering);
		$criteria->compare('language',$this->language,true);
		$sort = new CSort;
        $sort->defaultOrder = 'lft ASC';
		/* $sort->attributes = array(
            'id' => 'id',
			'state' => 'state',
            'title' => 'title',
        ); */
		$sort->applyOrder($criteria);
		
		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
			'sort' => $sort,
			'pagination'=>array(
                    'pageSize'=>Yii::app()->user->getState('pageSize',Yii::app()->params['pageSize']),
             ),
		));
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
	protected function beforeSave()
	{
		if(parent::beforeSave())
		{
			if($this->isNewRecord)
			{
				$this->create_time=$this->update_time=date('Y-m-d H:i:s');
				
			}
			else
			{
				
				$this->update_time=date('Y-m-d H:i:s');
				
			}
			return true;
		}
		else
			return false;
	}
	
	public static function getOptions($menutype,$current_menu = null){
		
		
		$criteria=new CDbCriteria;
		$criteria->compare('menutype',$menutype);
		$criteria->compare('level','>=2',true);
		
		if($current_menu){
			$menu_current = Menu::model()->findByPk($current_menu);
			if($menu_current){
				$findAllMenu = Menu::model()->findAll(array('condition'=>" lft >= $menu_current->lft AND rgt <= $menu_current->rgt "));
				$find_arr = CHtml::listData($findAllMenu,'id','id');
				$criteria->addNotInCondition('id',$find_arr);
			}
		}
		
		
		$criteria->order = 'lft ASC';
		$menus = Menu::model()->findAll($criteria);
		
		
		$options = array();
		foreach($menus as $menu){
			if($menu->level == 2)
				$options[$menu->id] = At::lang('-- No Parent --');
			else
				$options[$menu->id] = str_repeat('|--- ',$menu->level-2).' '.$menu->title;
		}
		return $options;
	}
	
	public static function menuTypeOptions(){
		$findAllMenu = Menu::model()->findAll(array('condition'=>" type='menutype' "));
		return CHtml::listData($findAllMenu,'id','title');
	}
	
	//load form Params
	public static function loadFormParams($pathfile, $params)
	{
		$pathfile = ROOT_PATH.DS.$pathfile;
		if(!file_exists($pathfile))
		{
			Yii::app()->user->setFlash('error',At::lang('Error load file config params for menu'));
			return true;
			//	throw new CHttpException(404,At::lang('Error load file config params for menu'));
		}
		$xml = simplexml_load_file($pathfile);
		if(!isset($xml->config))
			return true;
		
		$lRegister = new LRegistry;
		$lRegister->loadJson($params);
		foreach($xml->config->fields->field as $field)
		{
			$name = (string)$field->attributes()->name;
			$label = (string)$field->attributes()->label;
			$description = (string)$field->attributes()->description;
			$default = (string)$field->attributes()->default;
			
			switch($field->attributes()->type)
			{
				
				case 'text':
					echo '<div class="form-group">';
					echo '<label class="col-lg-12">'.$label.'</label>';
					echo '<div class="col-lg-12">';
					echo '<input type="text" name="params['.$name.']" class="form-control" value="'.$lRegister->get($name,$default).'">';
         			echo '</div></div>';
				break;
				case 'textarea':
					$_rows = 3;
					if($field->attributes()->rows){
						$_rows = (int)$field->attributes()->rows;
					}
					$_cols = 40;
					if($field->attributes()->cols){
						$_cols = (int)$field->attributes()->cols;
					}
					echo '<div class="form-group">';
					echo '<label class="col-lg-12">'.$label.'</label>';
					echo '<div class="col-lg-12">';
					echo '<textarea cols="'.$_cols.'" rows="'.$_rows.'" class="form-control" name="params['.$name.']">'.$lRegister->get($name,$default).'</textarea>';
         			echo '</div></div>';
				break;
				case 'radio':
					$arr = array();
					foreach($field->option as $k){
						$arr[(string)$k->attributes()->value] = (string)$k;
					}
					echo '<div class="form-group">';
					echo '<label class="col-lg-12">'.$label.'</label>';
					echo '<div class="col-lg-12">';
					echo CHtml::dropDownList("params[$name]",$lRegister->get($name,$default),$arr, array('class'=>'form-control'));	
         			echo '</div></div>';
				break;
				case 'dropdown':
					$multiple = (string)$field->attributes()->multiple;
					$size = 5;
					if($field->attributes()->size){
						$size = (int)$field->attributes()->size;
					}
					$arr = array();
					foreach($field->option as $k){
						$arr[(string)$k->attributes()->value] = (string)$k;
					}
					echo '<div class="form-group">';
					echo '<label class="col-lg-12">'.$label.'</label>';
					echo '<div class="col-lg-12">';
					if($multiple == "true" || $multiple == "multiple"){
						echo CHtml::dropDownList("params[$name]",$lRegister->get($name,$default),$arr, array('class'=>'form-control','multiple'=>true));	
					}else{
						echo CHtml::dropDownList("params[$name]",$lRegister->get($name,$default),$arr, array('class'=>'form-control'));	
					}
         			echo '</div></div>';
					
				break;
				case "model":
					echo '<div class="form-group">';
					echo '<label class="col-lg-12">'.$label.'</label>';
					echo '<div class="col-lg-12">';
					$plugin = (string)$field->attributes()->plugin;
					if(!$plugin)
						throw new CHttpException(404,'Lỗi Plugin cấu hình cho menu.');
					$plugin_arr = explode('/',$plugin);
					if(count($plugin_arr) != 2)
						throw new CHttpException(404,'Lỗi Plugin menu phải bao gồm tham số Model/ và function phải tồn tại.');
					$model = $plugin_arr[0];
					$func = $plugin_arr[1];
					$option['class']='form-control';
					$multiple = false;
					$size = 10;
					if($field->attributes()->size){
						$size = (int)$field->attributes()->size;
					}
					if($field->attributes()->multiple == 'multiple' || $field->attributes()->multiple == "true")
					{
						$option['multiple']=true;
						$option['size']=$size;
					}
					if($field->attributes()->filter=='html'){
						echo $model::$func("params[$name]",$lRegister->get($name,$default),$option);
					}else{
						echo CHtml::dropDownList("params[$name]",$lRegister->get($name,$default),$model::$func(), $option);	
					}
					echo '</div></div>';
				break;
				case 'filemedia':
					Yii::app()->clientScript->registerScriptFile(BASE_URL.'/ckfinder/ckfinder.js');
					Yii::app()->clientScript->registerScript('loadaddfilemedia',"function SetFileField( field, fileUrl ){ document.getElementById( field ).value = fileUrl ;}function BrowseServer(field){ CKFinder.popup( '../../', null, null, function(url) {SetFileField(field, url)} ) ;}",CClientScript::POS_END);
$field_data = $lRegister->get($name,$default);
$id = 'params_'.trim($name);
				echo '<div class="form-group">';
					echo '<label class="col-lg-12" data-original-title="'.$description.'">'.$label.'</label>';
					echo '<div class="col-lg-12">';
					echo '<div class="col-md-8" style="padding: 0px;">';
					echo CHtml::textField("params[$name]",$field_data,array('class'=>'form-control','id'=>$id,'placeholder'=>'đường dẫn ảnh'));
					echo '</div>';
					echo '<div class="col-md-3">';
					echo '<a onClick="BrowseServer(\''.$id.'\');" class="btn btn-info">Chọn Ảnh</a>';
					echo '</div>';
				echo '</div></div>';
				break;
				case 'article':
					$option = array();
					echo '<div class="form-group">';
					echo '<label class="col-lg-12">'.$label.'</label>';
					echo '<div class="col-lg-12">';
					echo Content::loadMenuContent("params[$name]",$lRegister->get($name,$default),$option);
					echo '</div></div>';
				break;
				default:
					echo '<div class="form-group">';
					echo '<label class="col-lg-12">'.$label.'</label>';
					echo '<div class="col-lg-12">';
					echo '<input type="text" name="params['.$name.']" class="form-control" value="'.$lRegister->get($name,$default).'">';
         			echo '</div></div>';
				break;
			}
			
		}
			
	}
}
