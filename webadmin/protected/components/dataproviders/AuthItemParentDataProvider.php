<?php
/**
* Authorization item parent data provider class file.
*
*/
class AuthItemParentDataProvider extends AuthItemDataProvider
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
		$this->items = $this->getAuthItemParents($this->parent->name, $this->type, null, true);
		return parent::fetchData();
	}
	/**
	* Returns the a list of all roles.
	* @param boolean $includeSuperuser whether to include the superuser.
	* @param boolean $sort whether to sort the items by their weights.
	* @return the roles.
	*/
	public function getRoles($includeSuperuser=true, $sort=true)
	{
	//	$exclude = $includeSuperuser===false ? array($this->superuserName) : array();
	 	$roles = $this->getAuthItems(CAuthItem::TYPE_ROLE, null, null);
	// 	$roles = $this->attachAuthItemBehavior($roles);
	 	return $roles;
	}
	/**
	 * Returns the authorization items of the specific type and user.
	 * @param mixed $types the item type (0: operation, 1: task, 2: role). Defaults to null,
	 * meaning returning all items regardless of their type.
	 * @param mixed $userId the user ID. Defaults to null, meaning returning all items even if
	 * they are not assigned to a user.
	 * @param CAuthItem $parent the item for which to get the select options.
	 * @param boolean $sort sort items by to weights.
	 * @param array $exclude the items to be excluded.
	 * @return array the authorization items of the specific type.
	 */
	public function getAuthItems($types=null, $userId=null, CAuthItem $parent=null)
	{
		$authManager = Yii::app()->getAuthManager(); 
		// We have none or a single type.
		if( $types!==(array)$types )
		{
			$items = $authManager->getAuthItems($types, $userId);
		}
		// We have multiple types.
		else
		{
			$typeItemList = array();
			foreach( $types as $type )
				$typeItemList[ $type ] = $authManager->getAuthItems($type, $userId);

			// Merge the authorization items preserving the keys.
			$items = array();
			foreach( $typeItemList as $typeItems )
				$items = $this->mergeAuthItems($items, $typeItems);
		}

	//	$items = $this->excludeInvalidAuthItems($items, $parent);
	//	$items = $this->attachAuthItemBehavior($items, $userId, $parent);

		return $items;
	}
	/**
	* Merges two arrays with authorization items preserving the keys.
	* @param array $array1 the items to merge to.
	* @param array $array2 the items to merge from.
	* @return array the merged items.
	*/
	protected function mergeAuthItems($array1, $array2)
	{
		foreach( $array2 as $itemName=>$item )
			if( isset($array1[ $itemName ])===false )
				$array1[ $itemName ] = $item;

		return $array1;
	}
	/**
	* Excludes invalid authorization items.
	* When an item is provided its parents and children are excluded aswell.
	* @param array $items the authorization items to process.
	* @param CAuthItem $parent the item to check valid authorization items for.
	* @param array $exclude additional items to be excluded.
	* @return array valid authorization items.
	*/
	protected function excludeInvalidAuthItems($items, CAuthItem $parent=null)
	{
		// We are getting authorization items valid for a certain item
		// exclude its parents and children aswell.
		if( $parent!==null )
		{
		 	$exclude[] = $parent->name;
		 	foreach( $parent->getChildren() as $childName=>$child )
		 		$exclude[] = $childName;

		 	// Exclude the parents recursively to avoid inheritance loops.
		 	$parentNames = array_keys($this->getAuthItemParents($parent->name));
		 	$exclude = array_merge($parentNames, $exclude);
		}

		// Unset the items that are supposed to be excluded.
		foreach( $exclude as $itemName )
			if( isset($items[ $itemName ]) )
				unset($items[ $itemName ]);

		return $items;
	}
	/**
	* Returns the parents of the specified authorization item.
	* @param mixed $item the item name for which to get its parents.
	* @param integer $type the item type (0: operation, 1: task, 2: role). Defaults to null,
	* meaning returning all items regardless of their type.
	* @param string $parentName the name of the item in which permissions to search.
	* @param boolean $direct whether we want the specified items parent or all parents.
	* @return array the names of the parent items.
	*/
	public function getAuthItemParents($item, $type=null, $parentName=null, $direct=false)
	{
		$authManager = Yii::app()->getAuthManager(); 
		if( ($item instanceof CAuthItem)===false )
			$item = $authManager->getAuthItem($item);

		$permissions = $this->getPermissions($parentName);
		$parentNames = $this->getAuthItemParentsRecursive($item->name, $permissions, $direct);
		$parents = $authManager->getAuthItemsByNames($parentNames);
	//	$parents = $this->attachAuthItemBehavior($parents, null, $item);

		if( $type!==null )
			foreach( $parents as $parentName=>$parent )
				if( (int)$parent->type!==$type )
					unset($parents[ $parentName ]);

		return $parents;
	}
	/**
	* Returns the parents of the specified authorization item recursively.
	* @param string $itemName the item name for which to get its parents.
	* @param array $items the items to process.
	* @param boolean $direct whether we want the specified items parent or all parents.
	* @return the names of the parents items recursively.
	*/
	private function getAuthItemParentsRecursive($itemName, $items, $direct)
	{
		$parents = array();
		foreach( $items as $childName=>$children )
		{
		 	if( $children!==array() )
		 	{
		 		if( isset($children[ $itemName ]) )
		 		{
		 			if( isset($parents[ $childName ])===false )
		 				$parents[ $childName ] = $childName;
				}
				else
				{
		 			if( ($p = $this->getAuthItemParentsRecursive($itemName, $children, $direct))!==array() )
		 			{
		 				if( $direct===false && isset($parents[ $childName ])===false )
		 					$parents[ $childName ] = $childName;

		 				$parents = array_merge($parents, $p);
					}
				}
			}
		}

		return $parents;
	}
	/**
	* Returns the permissions for a specific authorization item.
	* @param string $itemName the name of the item for which to get permissions. Defaults to null,
	* meaning that the full permission tree is returned.
	* @return the permission tree.
	*/
	public function getPermissions($itemName=null)
	{
		$authManager = Yii::app()->getAuthManager(); 
		$permissions = array();

		if( $itemName!==null )
		{
			$item = $authManager->getAuthItem($itemName);
			$permissions = $this->getPermissionsRecursive($item);
		}
		else
		{
			foreach( $this->getRoles() as $roleName=>$role )
				$permissions[ $roleName ] = $this->getPermissionsRecursive($role);
		}

		return $permissions;
	}
	/**
	* Returns the permissions for a specific authorization item recursively.
	* @param CAuthItem $item the item for which to get permissions.
	* @return array the section of the permissions tree.
	*/
	private function getPermissionsRecursive(CAuthItem $item)
	{
		$permissions = array();
	 	foreach( $item->getChildren() as $childName=>$child )
	 	{
	 		$permissions[ $childName ] = array();
	 		if( ($grandChildren = $this->getPermissionsRecursive($child))!==array() )
				$permissions[ $childName ] = $grandChildren;
		}

		return $permissions;
	}
}
