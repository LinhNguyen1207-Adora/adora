<?php
class SiteController extends Controller
{
	public $userAgent = "Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/51.0.2704.103 Safari/537.36";
	public $emoji_encode = '{ \ud83d\ude00 | \ud83d\ude03 | \ud83d\ude04 | \ud83d\ude01 | \ud83d\ude06 | \ud83d\ude05 | \ud83d\ude02 | \ud83e\udd23 | \u263a\ufe0f | \ud83d\ude0a | \ud83d\ude07 | \ud83d\ude42 | \ud83d\ude43 | \ud83d\ude09 | \ud83d\ude0c | \ud83d\ude0d | \ud83d\ude18 | \ud83d\ude17 | \ud83d\ude19 | \ud83d\ude1a | \ud83d\ude0b | \ud83d\ude1c | \ud83d\ude1d | \ud83d\ude1b | \ud83e\udd11 | \ud83e\udd17 | \ud83e\udd13 | \ud83d\ude0e | \ud83e\udd21 | \ud83e\udd20 | \ud83d\ude0f | \ud83c\udf4f | \ud83c\udf4e | \ud83c\udf50 | \ud83c\udf4a | \ud83c\udf4b | \ud83c\udf4c | \ud83c\udf49 | \ud83c\udf47 | \ud83c\udf53 | \ud83c\udf48 | \ud83c\udf52 | \ud83c\udf51 | \ud83c\udf4d | \ud83e\udd5d | \ud83e\udd51 | \ud83c\udf45 | \ud83c\udf46 | \ud83e\udd52 | \ud83e\udd55 | \ud83c\udf3d | \ud83c\udf36 | \ud83e\udd54 | \ud83c\udf60 | \ud83c\udf30 | \u26bd\ufe0f | \ud83c\udfc0 | \ud83c\udfc8 | \u26be\ufe0f | \ud83c\udfbe | \ud83c\udfd0 | \ud83c\udfc9 | \ud83c\udfb1 | \ud83c\udfd3 | \ud83c\udff8 | \ud83e\udd45 | \ud83c\udfd2 | \ud83c\udfd1 | \ud83c\udfcf | \u26f3\ufe0f | \ud83c\udff9 | \ud83c\udfa3 | \ud83e\udd4a | \ud83d\ude97 | \ud83d\ude95 | \ud83d\ude99 | \ud83d\ude8c | \ud83d\ude8e | \ud83c\udfce | \ud83d\ude93 | \ud83d\ude91 | \ud83d\ude92 | \ud83d\ude90 | \ud83d\ude9a | \ud83d\ude9b | \ud83d\ude9c | \ud83d\udef4 | \ud83d\udeb2 | \ud83d\udef5 | \ud83c\udfcd | \ud83d\udea8 | \ud83d\ude94 | \ud83d\ude8d | \ud83d\ude98 | \ud83d\ude96 | \ud83d\udea1 | \ud83d\udea0 | \ud83d\ude9f | \ud83d\ude83 | \ud83d\ude8b | \ud83d\ude9e | \u2764\ufe0f | \ud83d\udc9b | \ud83d\udc9a | \ud83d\udc99 | \ud83d\udc9c | \ud83d\udda4 | \ud83d\udc94 | \u2763\ufe0f | \ud83d\udc95 | \ud83d\udc9e | \ud83d\udc93 | \ud83d\udc97 | \ud83d\udc96 }';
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
	
	public function actionIndex(){
		$this->layout = 'column1';
		$this->pageTitle = 'Thiết kế ảnh';
		$this->render('index',array());
	}
	/**
	 * Declares class-based actions.
	 */
	public function actions()
	{
		return array(
			'sitemap'=>array(
				'class'=>'ext.sitemap.ESitemapAction',
				'importListMethod'=>'getBaseSitePageList',
				'classConfig'=>array(
					array(
							'baseModel'=>'Content',
									'route'=>'/content/view',
									'params'=>array('id'=>'id','alias'=>'alias'),
						),         
				),              
			),
			'sitemapxml'=>array(
				'class'=>'ext.sitemap.ESitemapXMLAction',
				'classConfig'=>array(
							 array(
									'baseModel'=>'Content',
									'route'=>'content/view',
									'params'=>array('id'=>'id','alias'=>'alias'),
									'scopeName'=>'sitemap'
								), 
							array(
									'baseModel'=>'ShopProduct',
									'route'=>'shopproduct/view',
									'params'=>array('id'=>'id','alias'=>'alias'),
									'scopeName'=>'sitemap'
								),       
				),
				//'bypassLogs'=>true, // if using yii debug toolbar enable this line
				'importListMethod'=>'getBaseSitePageList',
			),          
		);
	}
	
	public function getBaseSitePageList(){
 
        $list = array(
                    array(
                        'loc'=>Yii::app()->createAbsoluteUrl('//'),
                        'frequency'=>'weekly',
                        'priority'=>'1.00',
                        ),
                );
	//	$list = CMap::mergeArray($list,self::menuLink());
	$list = self::menuLink();
	
        return $list;
    }
	
	/* sitemap menu */
	public function menuLink()
	{
		$criteria=new CDbCriteria;
		$criteria->compare('published',1);
		$criteria->compare('level','>2');
		$criteria->order = 'home DESC';
		$menus = Menu::model()->cache(1000)->findAll($criteria);
		
		$arr = array();
		foreach($menus as $menu)
		{
			if($menu->home == 1)
				$arr[] =  array(
							'loc'=>Yii::app()->createAbsoluteUrl($menu->ctrl.'/'.$menu->act,array('itemId'=>$menu->id)),
							'frequency'=>'hourly',
							'priority'=>'1.00',
							);
			else
			$arr[] =  array(
                        'loc'=>Yii::app()->createAbsoluteUrl($menu->ctrl.'/'.$menu->act,array('itemId'=>$menu->id)),
                        'frequency'=>'monthly',
                        'priority'=>'0.8',
                        );
		}
		
		return $arr;
	}
	
	/**
	 * This is the action to handle external exceptions.
	 */
	public function actionError()
	{
		$this->layout='column1';
	    if($error=Yii::app()->errorHandler->error)
	    {
	    	if(Yii::app()->request->isAjaxRequest)
	    		echo $error['message'];
	    	else
	        	$this->render('error', $error);
	    }
	}
	
	//render html sitemap
	public function actionSitemaphtml()
	{
		$this->layout='column1';
		//get all menutype		
		$menuTypes = Menu::model()->cache(1000)->findAll(array('condition'=>"type='menutype' "));
		
		$categories = Categories::model()->cache(1000)->findAll(array('condition'=>'state = 1 AND level > 1 '));
		
		
	 	$this->layout = 'sitemaphtml';
		$this->render('sitemaphtml',array(
			'menuTypes'=>$menuTypes,
			'categories'=>$categories,
		
		)); 
	}
	
	//sitemaptree
	public function actionsitemaptree()
	{
		$menuParams = $this->menuParams;
		
		
		
		$menuid  = $menuParams->get('menutype','main-menu');
		$menu = Menu::getItems($menuid);
		
		$this->render('sitemaptree',array(
			'menu'=>$menu,'params'=>$menuParams,
			'showpagetitle'=>$menuParams->get('showpagetitle',0),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','content-blog'),
		)); 
	}
	
	/**
	 * Logs out the current user and redirect to homepage.
	 */
	public function actionLogout()
	{
		Yii::app()->user->logout();
		$this->redirect(Yii::app()->homeUrl);
	}
	
	//email queue
	public function actionEmailprocess()
	{
		$model = EmailQueue::model()->find(array('condition'=>'state = 0'));
		if($model){
			$smtp = SmtpAccount::getAccount();
			if($smtp){
				Yii::import('ext.phpmailer.*');
				Yii::import('ext.phpmailer.JPhpMailer');
				//include 'PHPMailerAutoload.php';
				
				$_email = $model->email;
				
				$mail=new JPhpMailer;
				$mail->CharSet = "UTF-8";
				$mail->IsSMTP();
				$mail->SMTPAuth = true;
				$mail->IsHTML(true);
				
				$mail->SMTPSecure 	= $smtp->smtp_secure; //TLS
				$mail->Host     	= $smtp->smtp_host;
				$mail->Port 		= $smtp->smtp_port;
				//$mail->SMTPDebug = 3;
				
				$mail->Username 	= trim($smtp->smtp_username); 
				$mail->Password 	= trim($smtp->smtp_pass);
				
				$mail->From     	= $smtp->from_email;
				$mail->FromName 	= $smtp->from_name;
				
			
				$mail->AddAddress($_email);
				
				$mail->Subject = $model->title;
				$mail->MsgHTML($model->content);
				if(!$mail->Send())
				{
					$smtp->state = 0;
					$model->state = -1;
					$model->save();
				}else{
					$model->delete();
				}
				
				
				$smtp->send_count = $smtp->send_count + 1;
				$smtp->time_send_last = time() + $smtp->time_delay;
				$smtp->save();
				//end send email
			}
		}
		Yii::app()->end();
	}
	
	//for SEO
	public function actionBuzz()
	{
		
		$arr['success'] = true;
		$arr['time'] = time();
		$p = ShopProduct::model()->find(array('condition'=>'state = 1 AND mystep < 3','order'=>'RAND()'));
		if($p)
		{
			$mystep = $p->mystep;
			$product_id = $p->id;
			$sql = "UPDATE {{shop_products}} SET mystep = mystep + 1 WHERE `id` = '".$product_id."'";
			$command = Yii::app()->db->createCommand($sql);
			$command->execute();
			
			$arr['t'] = $mystep; 
			switch($mystep){
				case 0:
					$smtp = SmtpAccount::getAccount();
					$blog = Bloggers::getBlogger();
					if($smtp && $blog){
						$subject = $p->title;
						$content = '<div class="evitemps">';
						$content .='<p><img src="'.ROOT_URL.'/data/images/'.$p->image.'" alt="'.$p->title.'" title="'.$p->title.'" /></p>';
						if(!empty($p->introtext)){
							$content .='<p>'.nl2br($p->introtext).'</p>';
						}else{
							$content .='<p>'.$p->title.'</p>';
						}
						if(!empty($p->content)){
							$content .='<p>'.strip_tags($p->content).'</p>';
						}
						
						$content .='<p><div class="price"><strong>'.Helper::onFormatPrice($p->price,'đ').'</strong></div></p>';
						$content .='<p><a class="viewdirect" target="_blank" href="'.$p->url.'" style="display: inline-block;padding: 5px 10px;margin: 3px;border: 1px solid #0aafd4;background: #0aafd4;color: #fff;text-decoration: none;"> ĐẶT MUA </a> <a class="viewmore" href="'.$p->url.'" style="    display: inline-block;padding: 5px 10px;margin: 3px;border: 1px solid #ce7f09;background: #ce7f09;color: #fff;text-decoration: none;"> XEM CHI TIẾT >> </a></p>';
						$content .= '</div>';
						
						Yii::import('ext.phpmailer.*');
								Yii::import('ext.phpmailer.JPhpMailer');
								//include 'PHPMailerAutoload.php';
								
								$_email = $blog->email;
								
								$mail=new JPhpMailer;
								$mail->CharSet = "UTF-8";
								$mail->IsSMTP();
								$mail->SMTPAuth = true;
								$mail->IsHTML(true);
								
								$mail->SMTPSecure 	= $smtp->smtp_secure; //TLS
								$mail->Host     	= $smtp->smtp_host;
								$mail->Port 		= $smtp->smtp_port;
								//$mail->SMTPDebug = 3;
								
								$mail->Username 	= trim($smtp->smtp_username); 
								$mail->Password 	= trim($smtp->smtp_pass);
								
								$mail->From     	= $smtp->from_email;
								$mail->FromName 	= $smtp->from_name;
								
							
								$mail->AddAddress($_email);
								
								$mail->Subject = $subject;
								$mail->MsgHTML($content);
								if(!$mail->Send())
								{
									$smtp->state = 0;
									$blog->state = 0;
								}else{
									//echo 'ok';
								}
								
								
								$blog->timepost = time() + 10;
								$blog->save();
								
								$smtp->send_count = $smtp->send_count + 1;
								$smtp->time_send_last = time() + $smtp->time_delay;
								$smtp->save();
								//End send email	
								
					}
				
				break;
				case 1:
					$page = FbtoolPageGroup::model()->find(array('condition'=>' state = 1 ','order'=>'timepost ASC'));
					  if($page){
						  
						  $page_id = $page->page_id;
						  $accessToken = $page->access_token;
					  
						  $text1 = Emoji::Decode(Spinner::spin($this->emoji_encode));
						  $text2 = Emoji::Decode(Spinner::spin($this->emoji_encode));
						  $text3 = Emoji::Decode(Spinner::spin($this->emoji_encode));
						  
						  $picture = $p->image_default;
						  $url_short = $p->url;
						  $caption = $text1.' '.$p->title."\r\n";
							$caption .='Giá: '.Helper::onFormatPrice($p->price,'đ')."\r\n ";
							$caption .=$text2.' '.$this->decodeHtmlEnt(strip_tags($p->introtext." ".$p->content,50));
							$caption .="\r\n".$text3;
							$caption .="\r\n Chi tiết: ".$url_short;
							$caption .="\r\n";
						
							if($page->catid == 0){
								
									$link = 'https://graph.facebook.com/'.$page_id.'/photos';
									 $params = array(
											  'access_token'  => $accessToken,
											  'caption'   =>$caption,
											  'url'   => $picture,
									  ) ;
									  
										  
										  $ch = curl_init();
										  curl_setopt($ch,CURLOPT_URL,$link);
										  curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
										  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
										  //curl_setopt($ch, CURLOPT_COOKIESESSION, false);
										  curl_setopt($ch, CURLOPT_HEADER, false);
											//curl_setopt($ch,CURLOPT_CONNECTTIMEOUT,$timeout);
										 // curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);   
										  curl_setopt($ch,CURLOPT_USERAGENT,$this->userAgent);
										  curl_setopt($ch, CURLOPT_POST, true);
										  curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
										  
										   $output = curl_exec($ch);
										   curl_close($ch);
								}else{
									$url = 'https://graph.facebook.com/v2.10/'.$page_id.'/feed?access_token='.$accessToken;
									$ch = curl_init(); 
								
									$params = array(
										'format'=>'json',
										'message'=>$caption,
										//'link'=>'http:.....',
									);
									
					
									curl_setopt($ch,CURLOPT_URL,$url);
									curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
									curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
							//		curl_setopt($ch, CURLOPT_COOKIESESSION, true);
									curl_setopt($ch, CURLOPT_HEADER, false);
									//curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);   
									curl_setopt($ch, CURLOPT_USERAGENT,$this->userAgent);
								//	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "OPTIONS");
									curl_setopt($ch, CURLOPT_POST, true);
									curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
									$output=curl_exec($ch);
									curl_close($ch);
								}
								
								if(strpos($output,'error')){
									$error = CJSON::decode($output);
									$message = $error['error']['message'];
									
									$page->keyword = $message;
									$page->state = 0;
								}else{
									$page->keyword = $output;
									
									/* $rp = CJSON::decode($output);
									
									$page_group_id = $page->id;
									$date = date('Y-m-d H:i:s');
									$catid = $page->catid;
					
									if(isset($rp['post_id'])){
										$post_id = 	$rp['post_id'];
									}else{
										$post_id = 	$rp['id'];
									} */
									
									/* $sql = 'INSERT INTO {{fbtool_page_group_post}} VALUES (:page_group_id, :post_id, :catid, :created, 0 , 0 )';
			
									$command = Yii::app()->db->createCommand($sql);
									$command->bindParam(':page_group_id', $page_group_id, PDO::PARAM_INT);
									$command->bindParam(':post_id', $post_id , PDO::PARAM_STR);
									$command->bindParam(':catid', $catid); //, PDO::PARAM_INT
									$command->bindParam(':created', $date , PDO::PARAM_STR);
							
									$command->execute(); */
									
								}
								
								$page->timepost = time() + 10;
								$page->save();
						  
					  }
				break;
				case 2:
					$url = $p->url;
					
					$ch = curl_init(); 
					curl_setopt($ch,CURLOPT_URL,'http://blogsearch.google.com.vn/ping?url='.$url.'&btnG=Submit+Blog&hl=vi');
					curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
					curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
					curl_setopt($ch, CURLOPT_HEADER, true); 
					curl_setopt($ch, CURLOPT_USERAGENT,$this->userAgent);
					curl_setopt($ch, CURLOPT_POST, false);
					$output = curl_exec($ch);
					curl_close($ch);
				break;
				default:
					
					
				break;
			}
			
		}
		
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	
	public function actionPostblogger()
	{
		$p = ShopProduct::model()->find(array('condition'=>'state = 1 AND mystep = 0','order'=>'id ASC'));
		if($p)
		{
			$product_id = $p->id;
			
			$sql = "UPDATE {{shop_products}} SET mystep = mystep + 1 WHERE `id` = '".$product_id."'";
			$command = Yii::app()->db->createCommand($sql);
			$command->execute();
			
			 $smtp = SmtpAccount::getAccount();
			$blog = Bloggers::getBlogger();
			if($smtp && $blog){
				$subject = $p->title;
				$content = '<div class="evitemps">';
				$content .='<p><img src="'.ROOT_URL.'/data/images/'.$p->image.'" alt="'.$p->title.'" title="'.$p->title.'" /></p>';
				if(!empty($p->introtext)){
					$content .='<p>'.nl2br($p->introtext).'</p>';
				}else{
					$content .='<p>'.$p->title.'</p>';
				}
				if(!empty($p->content)){
					$content .='<p>'.strip_tags($p->content).'</p>';
				}
				
				$content .='<p><div class="price"><strong>'.Helper::onFormatPrice($p->price,'đ').'</strong></div></p>';
				$content .='<p><a class="viewdirect" target="_blank" href="'.$p->url.'" style="display: inline-block;padding: 5px 10px;margin: 3px;border: 1px solid #0aafd4;background: #0aafd4;color: #fff;text-decoration: none;"> ĐẶT MUA </a> <a class="viewmore" href="'.$p->url.'" style="    display: inline-block;padding: 5px 10px;margin: 3px;border: 1px solid #ce7f09;background: #ce7f09;color: #fff;text-decoration: none;"> XEM CHI TIẾT >> </a></p>';
				$content .= '</div>';
				
				Yii::import('ext.phpmailer.*');
						Yii::import('ext.phpmailer.JPhpMailer');
						//include 'PHPMailerAutoload.php';
						
						$_email = $blog->email;
						
						$mail=new JPhpMailer;
						$mail->CharSet = "UTF-8";
						$mail->IsSMTP();
						$mail->SMTPAuth = true;
						$mail->IsHTML(true);
						
						$mail->SMTPSecure 	= $smtp->smtp_secure; //TLS
						$mail->Host     	= $smtp->smtp_host;
						$mail->Port 		= $smtp->smtp_port;
						//$mail->SMTPDebug = 3;
						
						$mail->Username 	= trim($smtp->smtp_username); 
						$mail->Password 	= trim($smtp->smtp_pass);
						
						$mail->From     	= $smtp->from_email;
						$mail->FromName 	= $smtp->from_name;
						
					
						$mail->AddAddress($_email);
						
						$mail->Subject = $subject;
						$mail->MsgHTML($content);
						if(!$mail->Send())
						{
							$smtp->state = 0;
							$blog->state = 0;
						}else{
							//echo 'ok';
						}
						
						
						$blog->timepost = time() + 10;
						$blog->save();
						
						$smtp->send_count = $smtp->send_count + 1;
						$smtp->time_send_last = time() + $smtp->time_delay;
						$smtp->save();
						//End send email	
						
			}
		}
		Yii::app()->end(); 
	}
	
	//post fanpage
	public function actionPostfanpage()
	{
		
		
		$p = ShopProduct::model()->find(array('condition'=>'state = 1 AND mystep = 0','order'=>'id ASC'));
		if($p)
		{
			$product_id = $p->id;
			/* 
			$sql = "UPDATE {{shop_products}} SET mystep = mystep + 1 WHERE `id` = '".$product_id."'";
			$command = Yii::app()->db->createCommand($sql);
			$command->execute();
			 */
			 
			 $page = FbtoolPageGroup::model()->find(array('condition'=>' state = 1 ','order'=>'timepost ASC'));
			  if($page){
				  
				  $page_id = $page->page_id;
				  $accessToken = $page->access_token;
			  
				  $text1 = Emoji::Decode(Spinner::spin($this->emoji_encode));
				  $text2 = Emoji::Decode(Spinner::spin($this->emoji_encode));
				  $text3 = Emoji::Decode(Spinner::spin($this->emoji_encode));
				  
				  $picture = $p->image_default;
				  $url_short = $p->url;
				  $caption = $text1.' '.$p->title."\r\n";
					$caption .='Giá: '.Helper::onFormatPrice($p->price,'đ')."\r\n ";
					$caption .=$text2.' '.$this->decodeHtmlEnt(strip_tags($p->introtext." ".$p->content,50));
					$caption .="\r\n".$text3;
					$caption .="\r\n Chi tiết: ".$url_short;
					$caption .="\r\n";
				
					if($page->catid == 0){
						
							$link = 'https://graph.facebook.com/'.$page_id.'/photos';
							 $params = array(
									  'access_token'  => $accessToken,
									  'caption'   =>$caption,
								  	  'url'   => $picture,
							  ) ;
							  
								  
								  $ch = curl_init();
								  curl_setopt($ch,CURLOPT_URL,$link);
								  curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
								  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
								  //curl_setopt($ch, CURLOPT_COOKIESESSION, false);
								  curl_setopt($ch, CURLOPT_HEADER, false);
									//curl_setopt($ch,CURLOPT_CONNECTTIMEOUT,$timeout);
								 // curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);   
								  curl_setopt($ch,CURLOPT_USERAGENT,$this->userAgent);
								  curl_setopt($ch, CURLOPT_POST, true);
								  curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
								  
								   $output = curl_exec($ch);
								   curl_close($ch);
						}else{
							$url = 'https://graph.facebook.com/v2.10/'.$page_id.'/feed?access_token='.$accessToken;
							$ch = curl_init(); 
						
							$params = array(
								'format'=>'json',
								'message'=>$caption,
								//'link'=>'http:.....',
							);
							
			
							curl_setopt($ch,CURLOPT_URL,$url);
							curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
					//		curl_setopt($ch, CURLOPT_COOKIESESSION, true);
							curl_setopt($ch, CURLOPT_HEADER, false);
							//curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);   
							curl_setopt($ch, CURLOPT_USERAGENT,$this->userAgent);
						//	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "OPTIONS");
							curl_setopt($ch, CURLOPT_POST, true);
							curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
							$output=curl_exec($ch);
							curl_close($ch);
						}
						
						if(strpos($output,'error')){
							$error = CJSON::decode($output);
							$message = $error['error']['message'];
							
							$page->keyword = $message;
							$page->state = 0;
						}else{
							$page->keyword = $output;
							
							/* $rp = CJSON::decode($output);
							
							$page_group_id = $page->id;
							$date = date('Y-m-d H:i:s');
							$catid = $page->catid;
			
							if(isset($rp['post_id'])){
								$post_id = 	$rp['post_id'];
							}else{
								$post_id = 	$rp['id'];
							} */
							
							/* $sql = 'INSERT INTO {{fbtool_page_group_post}} VALUES (:page_group_id, :post_id, :catid, :created, 0 , 0 )';
	
							$command = Yii::app()->db->createCommand($sql);
							$command->bindParam(':page_group_id', $page_group_id, PDO::PARAM_INT);
							$command->bindParam(':post_id', $post_id , PDO::PARAM_STR);
							$command->bindParam(':catid', $catid); //, PDO::PARAM_INT
							$command->bindParam(':created', $date , PDO::PARAM_STR);
					
							$command->execute(); */
							
						}
						
						$page->timepost = time() + 10;
						$page->save();
				  
			  }
			  echo $output;
			 Yii::app()->end();
			
					
		}
		echo time();
		Yii::app()->end();
	}
	
	public function actionsaveimage()
	{
		$b64 = Yii::app()->request->getPost('b64');
		
		Yii::import('application.vendors.*');
		include  "class.upload.php";
		$filename = md5(User::createRandomUsername(10).time());
		$path = ROOT_PATH.DS.'data'.DS.'images'.DS.'avatars'.DS;
		
		$b64 = str_replace('data:image/png;base64,','',$b64);
		
		
		$img = new Upload('base64:'.$b64);
		if ($img->uploaded){
			$img->file_new_name_body = $filename;
			$img->image_convert = 'png';
			$img->Process($path);
				
			if ($img->processed) {
				//print_r($img);
				
				$avata_file_dst_pathname = $img->file_dst_pathname;
				
				$bgound = new Upload(ROOT_PATH.DS.'data'.DS.'bgwhite.jpg');
				$bgound->file_new_name_body = $filename;
				$bgound->image_resize     = true;
			 	$bgound->image_x          = 960;
			  	$bgound->image_y       = 960;
				$bgound->image_watermark = $avata_file_dst_pathname;
				$bgound->image_watermark_x     = 303;
				$bgound->image_watermark_y     = 14;

				$bgound->Process($path);
			  	if($bgound->processed) {
					$complete_file_dst_pathname = $bgound->file_dst_pathname;
					$hander = new Upload($complete_file_dst_pathname);
					$hander->file_new_name_body = $filename;
					$hander->file_overwrite = true;
					$hander->image_watermark = ROOT_PATH.DS.'data'.DS.'images'.DS.'1.png';
					$hander->image_watermark_position = 'TL';
					$hander->Process($path);
				  	if($hander->processed) {
						unlink($avata_file_dst_pathname);
						$file_dst_name = $hander->file_dst_name;
						$source_image = ROOT_URL.'/data/images/avatars/'.$file_dst_name;
						$html =  '<div class="row">';
						$html .=  '<div class="col-sm-6">';
						$html .=	'<img src="'.$source_image.'" />';
						$html .=  '</div>';
						$html .=  '<div class="col-sm-6">';
						$html .=	'<a class="btn btn-success btn-lg" href="'.$source_image.'" target="_blank">Tải Về</a> ';
						$html .=	'<a class="btn btn-info btn-lg" href="'.At::url('site/index').'">Làm lại</a>';
						$html .=  '</div>';
						$html .=  '<div class="col-sm-12">';
						
						$html .=  '</div>';
						$html .=  '</div>';
						echo $html;
					}else{
						$html =  '<div class="row">';
						$html .=  '<div class="col-sm-12">';
						$html .=	'<p class="alert alert-danger">Thực thiện không thành công. Vui lòng click tạo lại ảnh.</p>';
						$html .=	'<a class="btn btn-info" href="'.At::url('site/index').'">Thực hiện lại</a>';
						$html .=  '</div>';
						$html .=  '</div>';
						echo $html;
					}
				}else{
						$html =  '<div class="row">';
						$html .=  '<div class="col-sm-12">';
						$html .=	'<p class="alert alert-danger">Thực thiện không thành công. Vui lòng click tạo lại ảnh.</p>';
						$html .=	'<a class="btn btn-info" href="'.At::url('site/index').'">Thực hiện lại</a>';
						$html .=  '</div>';
						$html .=  '</div>';
						echo $html;
					}
				
			}
			else{
				$html =  '<div class="row">';
				$html .=  '<div class="col-sm-12">';
				$html .=	'<p class="alert alert-danger">Thực thiện không thành công. Vui lòng click tạo lại ảnh.</p>';
				$html .=	'<a class="btn btn-info" href="'.At::url('site/index').'">Thực hiện lại</a>';
				$html .=  '</div>';
				$html .=  '</div>';
				echo $html;
			}
		}else{
			$html =  '<div class="row">';
			$html .=  '<div class="col-sm-12">';
			$html .=	'<p class="alert alert-danger">Thực thiện không thành công. Vui lòng click tạo lại ảnh.</p>';
			$html .=	'<a class="btn btn-info" href="'.At::url('site/index').'">Thực hiện lại</a>';
			$html .=  '</div>';
			$html .=  '</div>';
			echo $html;
		}
			
		
		
	}
	
}
