<?php
/**
* Auth item assignment form class file.
*
*/
class AssignmentForm extends CFormModel
{
	public $itemname;

	/**
	 * Declares the validation rules.
	 */
	public function rules()
	{
		return array(
			array('itemname', 'safe'),
		);
	}

	/**
	 * Declares attribute labels.
	 */
	public function attributeLabels()
	{
		return array(
			'itemname' => At::lang('Authorization item','permission'),
		);
	}
}
