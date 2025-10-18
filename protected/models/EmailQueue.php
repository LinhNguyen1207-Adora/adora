<?php

/**
 * This is the model class for table "{{email_queues}}".
 *
 * The followings are the available columns in table '{{email_queues}}':
 * @property integer $id
 * @property string $title
 * @property string $email
 * @property string $content
 * @property integer $state
 * @property string $created
 */
class EmailQueue extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{email_queues}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('title, email, content', 'required'),
			array('state', 'numerical', 'integerOnly'=>true),
			array('title', 'length', 'max'=>255),
			array('email', 'length', 'max'=>50),
			array('state, created','safe'),
		);
	}
   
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
			'id' => At::lang('ID','EmailQueue'),
			'title' => At::lang('Title','EmailQueue'),
			'email' => At::lang('Email','EmailQueue'),
			'content' => At::lang('Content','EmailQueue'),
			'state' => At::lang('State','EmailQueue'),
			'created' => At::lang('Created','EmailQueue'),
		);
	}

	

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return EmailQueue the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
    
  
	public static function addNew($email,$subject,$content)
	{
		$model = new EmailQueue;
		$model->title = $subject;
		$model->email = $email;
		$model->content = $content;
		$model->state = 0;
		$model->created = date('Y-m-d H:i:s');
		return $model->save();
	}
    
    
}
