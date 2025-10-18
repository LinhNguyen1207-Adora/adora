<?php

/**
 * This is the model class for table "{{youtube}}".
 *
 * The followings are the available columns in table '{{youtube}}':
 * @property string $id
 * @property string $title
 * @property string $alias
 * @property integer $category_id
 * @property string $url
 * @property integer $state
 * @property integer $ordering
 * @property string $content
 * @property string $image
 * @property integer $hits
 * @property integer $autoplay
 * @property string $created
 * @property integer $created_by
 * @property string $modified
 * @property integer $modified_by
 */
class Youtube extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{youtube}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('title, url', 'required'),
			array('category_id, state, ordering, hits, autoplay, created_by, modified_by', 'numerical', 'integerOnly'=>true),
			array('title, alias, url, image', 'length', 'max'=>255),
			array('alias, category_id, url, state, ordering, content, image, hits, autoplay, created, created_by, modified, modified_by','safe'),
			array('alias','alias'),
			array('category_id, hits, autoplay, modified_by','default','value'=>0),
			array('image','default','value'=>''),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, title, alias, category_id, url, state, ordering, content, image, hits, autoplay, created, created_by, modified, modified_by', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','Youtube'),
			'title' => 'Tiêu đề',
			'alias' => At::lang('Alias','Youtube'),
			'category_id' => At::lang('Category','Youtube'),
			'url' => 'Url youtube',
			'state' => 'Trạng thái',
			'ordering' => 'Sắp xếp',
			'content' => 'Mô tả',
			'image' => 'Ảnh thumb',
			'hits' => 'Lượt xem',
			'autoplay' => 'Auto Play',
			'created' => At::lang('Created','Youtube'),
			'created_by' => At::lang('Created By','Youtube'),
			'modified' => At::lang('Modified','Youtube'),
			'modified_by' => At::lang('Modified By','Youtube'),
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

		$criteria->compare('id',$this->id,true);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('alias',$this->alias,true);
		$criteria->compare('category_id',$this->category_id);
		$criteria->compare('url',$this->url,true);
		$criteria->compare('state',$this->state);
		$criteria->compare('ordering',$this->ordering);
		$criteria->compare('content',$this->content,true);
		$criteria->compare('image',$this->image,true);
		$criteria->compare('hits',$this->hits);
		$criteria->compare('autoplay',$this->autoplay);
		$criteria->compare('created',$this->created,true);
		$criteria->compare('created_by',$this->created_by);
		$criteria->compare('modified',$this->modified,true);
		$criteria->compare('modified_by',$this->modified_by);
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
	 * @return Youtube the static model class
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
				$this->created=$this->modified=date('Y-m-d H:i:s');
				$this->created_by=Yii::app()->user->id;
			}
			else
			{
				$this->modified=date('Y-m-d H:i:s');
				$this->modified_by=Yii::app()->user->id;
			}
			return true;
		}
		else
			return false;
	}
    
    
    /* 
    
    //options
	public static function getOptions()
	{

		$models = Youtube::model()->findAll();
		$options = array();
		foreach($models as $model)
		{
        	$options[$model->id] = $model->title;
		}
		
		return $options;
	}
    
     */
}
