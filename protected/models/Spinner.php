<?php  

class Spinner
{
	/**
	*	Get Number Word in longtext
	*
	**/
	public static function countWord($longText){
            $ret="";
            if($longText!=""){
                $longText=trim($longText);
                $longText=stripslashes($longText);
                $longText=strip_tags($longText);
                $arrayText=explode(" ",$longText);
				return count($arrayText);
            }
		return 0;
     }
	 
	
	public static function spin($string, $seedPageName = false, $openingConstruct = '{', $closingConstruct = '}', $separator = '|')
	{
		# If we have nothing to spin just exit
		if(strpos($string, $openingConstruct) === false)
		{
			return $string;
		}
	
		# Find all positions of the starting and opening braces
		$startPositions = Spinner::strpos_all($string, $openingConstruct);
		$endPositions   = Spinner::strpos_all($string, $closingConstruct);
	
		# There must be the same number of opening constructs to closing ones
		if($startPositions === false OR count($startPositions) !== count($endPositions))
		{
			return $string;
		}
	
		# Optional, always show a particular combination on the page
		if($seedPageName)
		{
			mt_srand(crc32($_SERVER['REQUEST_URI']));
		}
	
		# Might as well calculate these once
		$openingConstructLength = mb_strlen($openingConstruct);
		$closingConstructLength = mb_strlen($closingConstruct);
	
		# Organise the starting and opening values into a simple array showing orders
		foreach($startPositions as $pos)
		{
			$order[$pos] = 'open';
		}
		foreach($endPositions as $pos)
		{
			$order[$pos] = 'close';
		}
		ksort($order);
	
		# Go through the positions to get the depths
		$depth = 0;
		$chunk = 0;
		foreach($order as $position => $state)
		{
			if($state == 'open')
			{
				$depth++;
				$history[] = $position;
			}
			else
			{
				$lastPosition   = end($history);
				$lastKey        = key($history);
				unset($history[$lastKey]);
	
				$store[$depth][] = mb_substr($string, $lastPosition + $openingConstructLength, $position - $lastPosition - $closingConstructLength);
				$depth--;
			}
		}
		krsort($store);
	
		# Remove the old array and make sure we know what the original state of the top level spin blocks was
		unset($order);
		$original = $store[1];
	
		# Move through all elements and spin them
		foreach($store as $depth => $values)
		{
			foreach($values as $key => $spin)
			{
				# Get the choices
				$choices = explode($separator, $store[$depth][$key]);
				$replace = $choices[mt_rand(0, count($choices) - 1)];
	
				# Move down to the lower levels
				$level = $depth;
				while($level > 0)
				{
					foreach($store[$level] as $k => $v)
					{
						$find = $openingConstruct.$store[$depth][$key].$closingConstruct;
						if($level == 1 AND $depth == 1)
						{
							$find = $store[$depth][$key];
						}
						$store[$level][$k] = Spinner::str_replace_first($find, $replace, $store[$level][$k]);
					}
					$level--;
				}
			}
		}
	
		# Put the very lowest level back into the original string
		foreach($original as $key => $value)
		{
			$string = Spinner::str_replace_first($openingConstruct.$value.$closingConstruct, $store[1][$key], $string);
		}
	
		return $string;
	}
	
	# Similar to str_replace, but only replaces the first instance of the needle
	public static function str_replace_first($find, $replace, $string)
	{
		# Ensure we are dealing with arrays
		if(!is_array($find))
		{
			$find = array($find);
		}
	
		if(!is_array($replace))
		{
			$replace = array($replace);
		}
	
		foreach($find as $key => $value)
		{
			if(($pos = mb_strpos($string, $value)) !== false)
			{
				# If we have no replacement make it empty
				if(!isset($replace[$key]))
				{
					$replace[$key] = '';
				}
	
				$string = mb_substr($string, 0, $pos).$replace[$key].mb_substr($string, $pos + mb_strlen($value));
			}
		}
	
		return $string;
	}
	
	# Finds all instances of a needle in the haystack and returns the array
	public static function strpos_all($haystack, $needle)
	{
		$offset = 0;
		$i      = 0;
		$return = false;
	   
		while(is_integer($i))
		{   
			$i = mb_strpos($haystack, $needle, $offset);
		   
			if(is_integer($i))
			{
				$return[]   = $i;
				$offset     = $i + mb_strlen($needle);
			}
		}
	
		return $return;
	}
	
}
