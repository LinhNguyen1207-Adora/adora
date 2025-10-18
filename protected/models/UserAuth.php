<?php

/**
 * This is the model class for table "{{user_auth}}".
 *
 * The followings are the available columns in table '{{user_auth}}':
 * @property integer $id
 * @property integer $userid
 * @property string $provider
 * @property string $providerid
 * @property string $access_token
 * @property string $link
 * @property string $create_time
 * @property string $params
 * @property string $email
 */
class UserAuth extends CActiveRecord
{
	const GOOGLE_AUTH='google';
	const FACEBOOK_AUTH='facebook';
	const TWITTER_AUTH='twitter';
	const LINKEDIN_AUTH='linkedin';
	const YAHOO_AUTH='yahoo';
	
	
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{user_auth}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('userid, provider, providerid, access_token', 'required'),
			array('userid', 'numerical', 'integerOnly'=>true),
			array('provider, providerid', 'length', 'max'=>50),
			array('access_token, link', 'length', 'max'=>255),
			array('email', 'length', 'max'=>128),
			array('link, create_time, params, email','safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, userid, provider, providerid, access_token, link, create_time, params, email', 'safe', 'on'=>'search'),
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
			'userid' => 'Userid',
			'provider' => 'Provider',
			'providerid' => 'Providerid',
			'access_token' => 'Access Token',
			'link' => 'Link',
			'create_time' => 'Create Time',
			'params' => 'Params',
			'email' => 'Email',
		);
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return UserAuth the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
	
	
}
