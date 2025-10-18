<?php
/**
 * This is the model class for table "{{banners_detail}}".
 *
 * The followings are the available columns in table '{{banners_detail}}':
 * @property integer $id
 * @property integer $banner_id
 * @property string $title
 * @property string $alias
 * @property string $link
 * @property string $link_rel
 * @property string $cssstyle
 * @property string $image
 * @property string $image_thumb
 * @property string $video
 * @property string $audio
 * @property string $introtext
 * @property string $content
 * @property string $params
 * @property string $created
 * @property integer $created_by
 * @property string $modified
 * @property integer $modified_by
 */
class BannersDetail extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{banners_detail}}';
	}
	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('banner_id, title, image', 'required'),
			array('banner_id, state, created_by, modified_by', 'numerical', 'integerOnly'=>true),
			array('title, alias, link, cssstyle, image, image_thumb, video, audio', 'length', 'max'=>255),
			array('link_rel', 'length', 'max'=>20),
			array('alias','alias'),
			array('alias, state, link, link_rel, cssstyle, image, image_thumb, video, audio, ordering, introtext, content, params, created, created_by, modified, modified_by','safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, banner_id, title, alias, link, link_rel, cssstyle, image, image_thumb, video, audio, introtext, content, params, created, created_by, modified, modified_by', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','BannersDetail'),
			'banner_id' => 'Nhóm banner',
			'title' => 'Tên tiêu đề',
			'alias' => At::lang('Alias','BannersDetail'),
			'link' => 'Link',
			'link_rel' => 'Rel',
			'cssstyle' => 'Css Style',
			'image' => 'Ảnh',
			'image_thumb' => 'Ảnh nhỏ',
			'video' => 'Video MP4',
			'audio' => 'Audio MP3',
			'ordering'=>'Sắp xếp',
			'state'=>'Trạng thái',
			'introtext' => 'Đoạn giới thiệu',
			'content' => At::lang('Content','BannersDetail'),
			'params' => At::lang('Params','BannersDetail'),
			'created' => At::lang('Created','BannersDetail'),
			'created_by' => At::lang('Created By','BannersDetail'),
			'modified' => At::lang('Modified','BannersDetail'),
			'modified_by' => At::lang('Modified By','BannersDetail'),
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
	At::user()->setState('category_banner',$this->banner_id);
		$criteria=new CDbCriteria;
		$criteria->compare('id',$this->id);
		$criteria->compare('banner_id',$this->banner_id);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('alias',$this->alias,true);
		$criteria->compare('link',$this->link,true);
		$criteria->compare('link_rel',$this->link_rel,true);
		$criteria->compare('cssstyle',$this->cssstyle,true);
		$criteria->compare('image',$this->image,true);
		$criteria->compare('image_thumb',$this->image_thumb,true);
		$criteria->compare('video',$this->video,true);
		$criteria->compare('audio',$this->audio,true);
		$criteria->compare('introtext',$this->introtext,true);
		$criteria->compare('content',$this->content,true);
		$criteria->compare('params',$this->params,true);
		$criteria->compare('created',$this->created,true);
		$criteria->compare('created_by',$this->created_by);
		$criteria->compare('modified',$this->modified,true);
		$criteria->compare('modified_by',$this->modified_by);
		$sort = new CSort;
        $sort->defaultOrder = 'ordering ASC, id DESC';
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
	 * @return BannersDetail the static model class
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
		$models = BannersDetail::model()->findAll();
		$options = array();
		foreach($models as $model)
		{
        	$options[$model->id] = $model->title;
		}
		
		return $options;
	}
    
     */
}
