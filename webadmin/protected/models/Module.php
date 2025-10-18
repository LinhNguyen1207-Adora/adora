<?php

/**
 * This is the model class for table "{{modules}}".
 *
 * The followings are the available columns in table '{{modules}}':
 * @property integer $id
 * @property string $title
 * @property string $content
 * @property integer $ordering
 * @property string $position
 * @property string $create_time
 * @property string $update_time
 * @property integer $published
 * @property string $module
 * @property integer $showtitle
 * @property string $params
 * @property string $language
 */
class Module extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{modules}}';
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
			array('ordering, published, showtitle', 'numerical', 'integerOnly'=>true),
			array('title', 'length', 'max'=>100),
			array('position, module', 'length', 'max'=>50),
			array('language', 'length', 'max'=>7),
			array('title, content, ordering, position, create_time, update_time, published, module, showtitle, params, language', 'safe'),
			array('content, language','default','value'=>''),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, title, content, ordering, position, create_time, update_time, published, module, showtitle, params, language', 'safe', 'on'=>'search'),
		);
	}

	public function behaviors() {
       return array(
           'ERememberFiltersBehavior' => array(
               'class' => 'application.components.ERememberFiltersBehavior',
               'defaults'=>array(),           /* optional line */
               'defaultStickOnClear'=>false   /* optional line */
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
			'id' => At::lang('ID','Module'),
			'title' => At::lang('Title','Module'),
			'content' => At::lang('Content','Module'),
			'ordering' => At::lang('Ordering','Module'),
			'position' => At::lang('Position','Module'),
			'create_time' => At::lang('Create Time','Module'),
			'update_time' => At::lang('Update Time','Module'),
			'published' => At::lang('Published','Module'),
			'module' => At::lang('Module','Module'),
			'showtitle' => At::lang('Showtitle','Module'),
			'params' => At::lang('Params','Module'),
			'language' => At::lang('Language','Module'),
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
		$criteria->compare('title',$this->title,true);
		$criteria->compare('content',$this->content,true);
		$criteria->compare('ordering',$this->ordering);
		$criteria->compare('position',$this->position);
		$criteria->compare('create_time',$this->create_time,true);
		$criteria->compare('update_time',$this->update_time,true);
		$criteria->compare('published',$this->published);
		$criteria->compare('module',$this->module,true);
		$criteria->compare('showtitle',$this->showtitle);
		$criteria->compare('params',$this->params,true);
		$criteria->compare('language',$this->language,true);
		$sort = new CSort;
        $sort->defaultOrder = 'id DESC';
        /* $sort->attributes = array(
            'id' => 'id',
			'state' => 'state',
            'title' => 'title',
        ); */
        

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
	 * @return Module the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
    
    /**
	 * This is invoked before the record is saved.
	 * @return boolean whether the record should be saved.
	 */
     
	
    protected function beforeSave()
	{
		if(parent::beforeSave())
		{
			if($this->isNewRecord)
			{
				$this->create_time=$this->update_time=date('Y-m-d H:i:s');
				//$this->created_by=Yii::app()->user->id;
			}
			else
			{
				$this->create_time=$this->update_time=date('Y-m-d H:i:s');
				//$this->modified_by=Yii::app()->user->id;
			}
			return true;
		}
		else
			return false;
	}
   
}
