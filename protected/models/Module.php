<?php

/**
 * This is the model class for table "{{modules}}".
 *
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
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, title, content, ordering, position, create_time, update_time, published, module, showtitle, params, language', 'safe', 'on'=>'search'),
		);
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
			if(!$this->isNewRecord)
			{
				$this->update_time = date('Y-m-d H:i:s');
			}
			
			return true;
		}
		else
			return false;
	}
  
}
