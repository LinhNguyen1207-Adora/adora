<?php
/**
* Authorization item child data provider class file.
*
*/
class AuthItemChildDataProvider extends AuthItemDataProvider
{
	/**
	* Constructs the data provider.
	* @param string $parent the data provider identifier.
	* @param array $config configuration (name=>value) to be applied as the initial property values of this class.
	* @return RightsAuthItemDataProvider
	*/
	public function __construct($parent, $config=array())
	{
		$this->parent = $parent;
		$this->setId($parent->name);

		foreach($config as $key=>$value)
			$this->$key = $value;
	}

	/**
	* Fetches the data from the persistent data storage.
	* @return array list of data items
	*/
	public function fetchData()
	{
		$this->items = $this->getAuthItemChildren($this->parent->name, $this->type);
		return parent::fetchData();
	}
	
	/**
	* Returns the children for the specified authorization item recursively.
	* @param mixed $item the item for which to get its children.
	* @param integer $type the item type (0: operation, 1: task, 2: role). Defaults to null,
	* meaning returning all items regardless of their type.
	* @return array the names of the item's children.
	*/
	public function getAuthItemChildren($item, $type=null)
	{
		$authManager = Yii::app()->getAuthManager(); 
		if( ($item instanceof CAuthItem)===false )
			$item = $authManager->getAuthItem($item);

		$childrenNames = array();
		foreach( $item->getChildren() as $childName=>$child )
			if( $type===null || (int)$child->type===$type )
				$childrenNames[] = $childName;

		$children = $authManager->getAuthItemsByNames($childrenNames);
	//	$children = $this->attachAuthItemBehavior($children, null, $item);

		return $children;
	}
}
