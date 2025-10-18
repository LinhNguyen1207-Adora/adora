<?php

/**
 * FormSendEmail class.
 * FormSendEmail is the data structure for keeping
 */
class FormSendEmail extends CFormModel
{
	public $toemail;
	public $subject;
	public $content;

	/**
	 * Declares the validation rules.
	 * The rules state that username and password are required,
	 * and password needs to be authenticated.
	 */
	public function rules()
	{
		return array(
			// username and password are required
			array('toemail, subject, content', 'required'),
			// rememberMe needs to be a boolean
			array('toemail', 'email'),
			// password needs to be authenticated
			array('subject, content', 'safe'),
		);
	}

	/**
	 * Declares attribute labels.
	 */
	public function attributeLabels()
	{
		return array(
			'toemail'=>At::lang('To Email'),
			'subject'=>At::lang('Subject'),
			'content'=>At::lang('Content'),
		);
	}

	
}
