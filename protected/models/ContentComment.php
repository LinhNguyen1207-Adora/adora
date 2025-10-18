<?php

/**
 * This is the model class for table "{{content_comment}}".
 *
 * The followings are the available columns in table '{{content_comment}}':
 * @property integer $id
 * @property integer $post_id
 * @property string $content
 * @property integer $status
 * @property integer $create_time
 * @property string $author
 * @property string $email
 * @property string $url
 * @property integer $parent_id
 * @property integer $like_count
 * @property integer $unlike_count
 */
class ContentComment extends CActiveRecord
{
	const STATUS_PENDING=0;
	const STATUS_APPROVED=1;
	
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{content_comment}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('post_id, content, author, email', 'required'),
			array('post_id, status, create_time, parent_id, like_count, unlike_count', 'numerical', 'integerOnly'=>true),
			array('author, email', 'length', 'min'=>5, 'max'=>128),
			array('content', 'length', 'min'=>10, 'max'=>255),
			array('url', 'length', 'max'=>155),
			array('email','email'),
			array('status, create_time, url, parent_id, like_count, unlike_count, user_id','safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, post_id, content, status, create_time, author, email, url, parent_id, like_count, unlike_count', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','ContentComment'),
			'post_id' => At::lang('Post','ContentComment'),
			'content' => At::lang('Content','ContentComment'),
			'status' => At::lang('Status','ContentComment'),
			'create_time' => At::lang('Create Time','ContentComment'),
			'author' => At::lang('Name','ContentComment'),
			'email' => At::lang('Email','ContentComment'),
			'url' => At::lang('Website Url','ContentComment'),
			'parent_id' => At::lang('Parent','ContentComment'),
			'like_count' => At::lang('Like Count','ContentComment'),
			'unlike_count' => At::lang('Unlike Count','ContentComment'),
		);
	}


	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return ContentComment the static model class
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
				$this->create_time=time();

			}
			if(!Yii::app()->user->isGuest)
				$this->user_id = Yii::app()->user->id;
			return true;
		}
		else
			return false;
	}

}
