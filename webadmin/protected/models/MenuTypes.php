<?php
class MenuTypes extends CFormModel
{
	public $menutype;
	public $title;

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('menutype, title', 'required'),
			array('menutype, title', 'length', 'max'=>128),
			array('menutype','menutype'),
		);
	}
	/**
	 * built alias.
	 */
	public function menutype($attribute,$params)
	{
		$this->menutype=Helper::alias($this->menutype);
		$criteria=new CDbCriteria;
		$criteria->compare('menutype',$this->menutype,true);
		$criteria->compare('alias','menutype-'.$this->menutype,true);
		$menuu = Menu::model()->find($criteria);
		if($menuu)
			$this->addError($attribute, At::lang("This is menu already exists."));
	}
	
	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'menutype' => At::lang('Alias Menu Type'),
			'title' => At::lang('Title Menu Type'),
		);
	}

}