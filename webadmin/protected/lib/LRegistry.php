<?php
/* 
* dev Tran Anh
 */
class LRegistry
{
	protected $data;
	public function __construct($data = null)
	{
	//	$this->data = new stdClass;
		$this->data = $data;
	}
	public function loadJson($json=null){
		$this->data = CJSON::decode($json);
	}
	public function loadArray($array){
		$this->data = $array;
	}
	public function get($index,$default=null)
	{
		if(isset($this->data[$index]))
			return $this->data[$index];
		return $default;
	}
	public function def($index,$default)
	{
		$this->data[$index] = $default;
		return $this->data[$index];
	}
}