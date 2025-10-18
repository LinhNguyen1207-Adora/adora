<?php

class ProductbootController extends CController
{
	public $layout = '//layouts/component';
	public function init()
	{
		parent::init();
		Yii::import('application.domit.*');
		include "simple_html_dom.php";
		
	}
	
	function decodeHtmlEnt($str) {
		$ret = html_entity_decode($str, ENT_COMPAT, 'UTF-8');
		$p2 = -1;
		for(;;) {
			$p = strpos($ret, '&#', $p2+1);
			if ($p === FALSE)
				break;
			$p2 = strpos($ret, ';', $p);
			if ($p2 === FALSE)
				break;
				
			if (substr($ret, $p+2, 1) == 'x')
				$char = hexdec(substr($ret, $p+3, $p2-$p-3));
			else
				$char = intval(substr($ret, $p+2, $p2-$p-2));
				
			//echo "$char\n";
			$newchar = iconv(
				'UCS-4', 'UTF-8',
				chr(($char>>24)&0xFF).chr(($char>>16)&0xFF).chr(($char>>8)&0xFF).chr($char&0xFF) 
			);
			//echo "$newchar<$p<$p2<<\n";
			$ret = substr_replace($ret, $newchar, $p, 1+$p2-$p);
			$p2 = $p + strlen($newchar);
		}
		return $ret;
	}


	public function actionIndex()
	{
    	$this->pageTitle = 'Product Boot Auto';
    
		$this->render('index',array(
        	
        ));
	}
	
	public function actionloadproduct($d='')
	{
		$folder = date('Y_m');
		$path_origin = ROOT_PATH.DS.'data'.DS.'origin'.DS.'images'.DS.$folder;
		$path = ROOT_PATH.DS.'data'.DS.'images'.DS.$folder;
		$path_thumb = ROOT_PATH.DS.'data'.DS.'thumb'.DS.$folder;
		Yii::import('application.vendors.*');
		include  "class.upload.php";
		
		
		$arr['error']  = 1;
		$arr['msg'] = '';
		
		if(empty($d))
			$d = date('Y-m-d');
			
		$url = 'http://kupkace.com/mypartner/index.html?evachef=1&d='.$d;
		
		$ch = curl_init();  
		curl_setopt($ch, CURLOPT_URL,$url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	//	curl_setopt($ch, CURLOPT_COOKIESESSION, true);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);   
		curl_setopt($ch, CURLOPT_POST, false);  

 		$output=curl_exec($ch);
		
		
		if($output === false){
			$str = "Error: ".curl_error($ch);
			$arr['msg']  = $str;
			
		}else{
			$arr['error']  = 0;
			$arr['msg']  = '';
			
			$products = CJSON::decode($output);
			if(count($products) == 0){
				echo 'none';
			}
			
			foreach($products as $key=>$row){
				//if($key==0){
					
					$add_product = new ShopProduct;
					$add_product->title = $row['title'];
					$add_product->alias = $row['alias'];
					$add_product->price_market = $row['price_market'];
					$add_product->price = $row['price'];
					$add_product->currency = $row['currency'];
					$add_product->state = $row['state'];
					$add_product->status = $row['status'];
					$add_product->introtext = $row['introtext'];
					$add_product->catid = $row['catid'];
					$add_product->isseller = $row['isseller'];
					$add_product->issaleof = $row['issaleof'];
					$add_product->isnew = $row['isnew'];
					$add_product->tags = $row['tags'];
					$add_product->content = $row['content'];
					$add_product->metakey = $row['metakey'];
					$add_product->metadesc = $row['metadesc'];
					$add_product->color = $row['color'];
					$add_product->amount = $row['amount'];
					$add_product->warranty = $row['warranty'];
					$add_product->tuychonsp = $row['tuychonsp'];
				//	$add_product->title = $row['title'];
				//	$add_product->title = $row['title'];
					
					
					if($add_product->validate() && $add_product->save()){ // 
					
						$title =  $row['title'];
						$filename = Helper::filename($title);
						$filename .='_'.time();
						
						$images = $row['images'];
						foreach($images as $i=>$img){
							$img_url = 'http://kupkace.com/data/origin/images/'.$img['image'];
							$rawContentImage = file_get_contents($img_url);
							//echo $rawContentImage;
							$upload = new Upload('data:'.$rawContentImage);
							
							
							if ($upload->uploaded) {
								
								$upload->file_new_name_body = $filename;
								$upload->image_resize          = true;
								$upload->image_x               = 800;
								$upload->image_ratio_y         = true;
								$upload->Process($path_origin);
								
								$upload->file_new_name_body = $filename;
								$upload->image_resize          = true;
								$upload->image_ratio_fill      = true;
								$upload->image_x               = 255;
								$upload->image_y               = 255;
					
								$upload->Process($path_thumb);
						
						
								if ($upload->processed) {
									$filename = $upload->file_dst_name;
									
									$detail = new ShopImage;
									$detail->product_id = $add_product->id;
									$detail->image = $folder.'/'.$filename;
									$detail->created = time();
									$detail->state = 1;
									$detail->save();
									
									if($i==0){
										$add_product->image = $detail->image;
										$add_product->save();
									}
								}
								
							}
							
						}
						
						echo 'ok:'.$add_product->id;
					}else{
						echo ';ton tai:'.$add_product->alias;
					}
						
			//	}
			}
			
		}
		curl_close($ch);
		
		Yii::app()->end();
	}

}