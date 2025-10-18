<?php
/**
* Permission helper class file.
*/
class Permission
{
	const PERM_NONE = 0;
	const PERM_DIRECT = 1;
	const PERM_INHERITED = 2;

	private static $_m;
	private static $_a;
	/**
	* Returns the list of authorization item types.
	* @return array the list of types.
	*/
	public static function getAuthItemOptions()
	{
		return array(
			CAuthItem::TYPE_OPERATION=>At::lang('Operation','permission'),
			CAuthItem::TYPE_TASK=>At::lang('Task','permission'),
			CAuthItem::TYPE_ROLE=>At::lang('Role','permission'),
		);
	}

	/**
	* Returns the name of a specific authorization item.
	* @param integer $type the item type (0: operation, 1: task, 2: role).
	* @return string the authorization item type name.
	*/
	public static function getAuthItemTypeName($type)
	{
		$options = self::getAuthItemOptions();
		if( isset($options[ $type ])===true )
			return $options[ $type ];
		else
			throw new CException(At::lang('Invalid authorization item type.','permission'));
	}

	/**
	* Returns the name of a specific authorization item in plural.
	* @param integer $type the item type (0: operation, 1: task, 2: role).
	* @return string the authorization item type name.
	*/
	public static function getAuthItemTypeNamePlural($type)
	{
		switch( (int)$type )
		{
			case CAuthItem::TYPE_OPERATION: return At::lang('Operations','permission');
			case CAuthItem::TYPE_TASK: return At::lang('Tasks','permission');
			case CAuthItem::TYPE_ROLE: return At::lang('Roles','permission');
			default: throw new CException(At::lang('Invalid authorization item type.','permission'));
		}
	}
	
	/**
	* Returns the valid child item types for a specific type.
	* @param string $type the item type (0: operation, 1: task, 2: role).
	* @return array the valid types.
	*/
	public static function getValidChildTypes($type)
	{
	 	switch( (int)$type )
		{
			// Roles can consist of any type of authorization items
			case CAuthItem::TYPE_ROLE: return null;
			// Tasks can consist of other tasks and operations
			case CAuthItem::TYPE_TASK: return array(CAuthItem::TYPE_TASK, CAuthItem::TYPE_OPERATION);
			// Operations can consist of other operations
			case CAuthItem::TYPE_OPERATION: return array(CAuthItem::TYPE_OPERATION);
			// Invalid type
			default: throw new CException(At::lang('Invalid authorization item type.','permission'));
		}
	}
	
	/**
	* Returns the authorization item select options.
	* @param mixed $type the item type (0: operation, 1: task, 2: role). Defaults to null,
	* meaning returning all items regardless of their type.
	* @param array $exclude the items to be excluded.
	* @return array the select options.
	*/
	public static function getAuthItemSelectOptions($type=null, $exclude=array())
	{
		$authorizer = self::getAuthorizer();
		$items = $authorizer->getAuthItems($type, null);

		return self::generateAuthItemSelectOptions($items, $type,$exclude);
	}

	/**
	* Returns the valid authorization item select options for a model.
	* @param mixed $parent the item type (0: operation, 1: task, 2: role). Defaults to null,
	* meaning returning all items regardless of their type.
	* @param CAuthItem $type the item for which to get the select options.
	* @param array $exclude the items to be excluded.
	* @return array the select options.
	*/
	public static function getParentAuthItemSelectOptions(CAuthItem $parent, $type=null)
	{
		$exclude = array($parent->getName());
		
		$authorizer = self::getAuthorizer();
		if(is_array($type)){
			$items = array();
			foreach($type as $t){
				$items = CMap::mergeArray($items,$authorizer->getAuthItems($t, null));
			}
		}else{
			$items = $authorizer->getAuthItems($type, null);
		}
		
		
		$items = self::excludeInvalidAuthItems($items,$parent,$exclude);
		/* if(!empty($parent)){
			$typeName = self::getAuthItemTypeNamePlural($parent->type);
			$name = $parent->getName();
			if(isset($items[$name])){
				unset($items[$name]);
			}
		} */
		return self::generateAuthItemSelectOptions($items, $type);
	}
	
	/**
	* Excludes invalid authorization items.
	* When an item is provided its parents and children are excluded aswell.
	* @param array $items the authorization items to process.
	* @param CAuthItem $parent the item to check valid authorization items for.
	* @param array $exclude additional items to be excluded.
	* @return array valid authorization items.
	*/
	public static function excludeInvalidAuthItems($items, CAuthItem $parent=null, $exclude=array())
	{
		// We are getting authorization items valid for a certain item
		// exclude its parents and children aswell.
		if( $parent!==null )
		{
		 	$exclude[] = $parent->name;
		 	foreach( $parent->getChildren() as $childName=>$child )
		 		$exclude[] = $childName;
//print_r($parent->name);
		 	// Exclude the parents recursively to avoid inheritance loops.
	//	 	$parentNames = array_keys($this->getAuthItemParents($parent->name));
	//	 	$exclude = array_merge($parentNames, $exclude);
		}

		// Unset the items that are supposed to be excluded.
		foreach( $exclude as $itemName )
			if( isset($items[ $itemName ]) )
				unset($items[ $itemName ]);

		return $items;
	}

	/**
	* Generates the authorization item select options.
	* @param array $items the authorization items.
	* @param mixed $type the item type (0: operation, 1: task, 2: role).
	* @return array the select options.
	*/
	protected static function generateAuthItemSelectOptions($items, $type,$exclude=array())
	{
		$selectOptions = array();
		$items = self::excludeInvalidAuthItems($items,null,$exclude);
		// We have multiple types, nest the items under their types
       	if( $type!==(int)$type )
       	{
       		foreach( $items as $itemName=>$item )
				$selectOptions[ self::getAuthItemTypeNamePlural($item->type) ][ $itemName ] = $item->name;
		}
		// We have only one type
		else
		{
			foreach( $items as $itemName=>$item )
        		$selectOptions[ $itemName ] = $item->name;
		}
		
		return $selectOptions;
	}
	
	/**
	* @return RAuthorizer the authorizer component.
	*/
	public static function getAuthorizer()
	{
		if( isset(self::$_a)===false )
			self::$_a = Yii::app()->getAuthManager();

		return self::$_a;
	}
	
	/**
	 * Returns a string with names of the authorization items
	 * of the given type that are assigned to this user.
	 * @param integer $type the item type (0: operation, 1: task, 2: role).
	 * @return mixed the assigned items. 
	 */
	public static function getAssignmentsText($type,$uid)
	{
		$authorizer = self::getAuthorizer();
		
		$assignedItems = self::getAssignments($uid); //$authorizer->getAuthAssignments($uid);
	//$ass = array_keys($assignedItems);
//	$assignedItems = $this->getAssignments();
//$ass = $authorizer->getAuthItemsByNames(array_keys($assignedItems), true);
//	print_r(self::getAssignments($uid));
		
		if( isset($assignedItems[ $type ])===true )
		{
			$items = $assignedItems[ $type ];
			$names = array();
			foreach( $items as $itemname=>$item )
				$names[] = $item->name;
			
			return implode('<br />', $names);
		}
	}
	
	/**
	* Returns the authorization items assigned to the user.
	* @return string the assignments markup.
	*/
	public static function getAssignments($uid)
	{
		$authorizer = self::getAuthorizer();
		
		
		  $authAssignments = $authorizer->getAuthAssignments($uid);
		  $nestedItems = $authorizer->getAuthItemsByNames(array_keys($authAssignments), true);

		  $assignments = array();
		  foreach( $nestedItems as $type=>$items )
		  {
//			  $items = $authorizer->attachAuthItemBehavior($items);
			  $assignments[ $type ] = array();
			  foreach( $items as $itemName=>$item )
				  $assignments[ $type ][ $itemName ] = $item;
		  }

		  return $assignments;
	}

}