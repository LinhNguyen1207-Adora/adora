<?php

class JobForm extends CFormModel
{
	public $name;
	public $email;
	public $phone;
	public $dob;
	public $gender;
	public $permanent_addess;
	public $education;
	public $current_addess;
	public $shop_address;
	public $sourcefind;
	public $positionapp;

	/**
	 * Declares the validation rules.
	 */
	public function rules()
	{
		return array(
			// name, email, subject and body are required
			array('name, phone', 'required'),
			array('email, gender, dob, permanent_addess, education, current_addess, shop_address, sourcefind, positionapp','safe'),
			
			array('email', 'email'),
		
		);
	}

	/**
	 * Declares customized attribute labels.
	 * If not declared here, an attribute would have a label that is
	 * the same as its name with the first letter in upper case.
	 */
	public function attributeLabels()
	{
		return array(
			'name'=>'Họ tên',
			'email'=>'Email',
			'phone'=>'Điện thoại',
			'dob'=>'Năm Sinh',
			'gender'=>'Giới tính',
			'permanent_addess'=>'Địa chỉ thường trú',
			'education'=>'Trình độ học vấn',
			'current_addess'=>'Địa chỉ hiện tại',
			'shop_address'=>'Địa chỉ cửa hàng muốn làm',
			'sourcefind'=>'Bạn biết được thông tin tuyển dụng qua NGUỒN KÊNH nào đó?',
			'positionapp'=>'Vị trí ứng tuyển',
			
		);
	}
}