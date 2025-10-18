<?php

class AssignmentDataProvider extends CActiveDataProvider
{
	/**
	* @property Authorizer 
	*/
	private $_authorizer;
	
	/**
	 * Constructor.
	 * (e.g. <code>Post::model()</code>, <code>Post::model()->published()</code>).
	 * @param array $config configuration (name=>value) to be applied as the initial property values of this class.
	 */
	public function __construct($userClass, $config=array())
	{
		parent::__construct($userClass, $config);
		
		$this->_authorizer = Yii::app()->getAuthManager();
	}
	
	/**
	 * Fetches the data from the persistent data storage.
	 * @return array list of data items
	 */
	protected function fetchData()
	{
		$data = parent::fetchData();
		
	//	foreach( $data as $model )
	//		$this->_authorizer->attachUserBehavior($model);

		return $data;
	}
}