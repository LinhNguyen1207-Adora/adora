<?php  foreach($menuTypes as $menutype): ?>
<?php  
$menus = $menutype->descendants()->findAll(array('condition'=>' published=1 '));
?>
<?php if($menus): ?>
<div class="lhead"><?php  echo $menutype->title; ?></div>
<table cellpadding="0" cellspacing="0" border="0" width="100%">
<?php   foreach($menus as $menu): ?>
<?php  if($menu->type == 'link'): ?>
<tr><td class="lpage"><?php echo str_repeat('|--- ',$menu->level -3); ?><a href="<?php  echo $menu->link; ?>" title="<?php  echo $menu->title; ?>" target="_blank"><?php  echo $menu->title; ?></a></td></tr>
<?php else: ?>
<tr><td class="lpage"><?php echo str_repeat('|--- ',$menu->level -3); ?><a href="<?php  echo At::url($menu->ctrl.'/'.$menu->act,array('itemId'=>$menu->id)); ?>" title="<?php  echo $menu->title; ?>"><?php  echo $menu->title; ?></a></td></tr>
<?php  endif; ?>
<?php  endforeach;  ?>
</table> 
<?php endif; ?>
<?php  endforeach; ?>
<?php   foreach($categories as $category): ?>
<?php  
$contents = Content::model()->cache(1000)->findAll(array('condition'=>'state = 1 AND catid = '.$category->id));
?>
<?php if($contents): ?>
<div class="lhead"><?php  echo $category->title; ?></div>
<table cellpadding="0" cellspacing="0" border="0" width="100%">
<?php  foreach($contents as $content): ?>
<tr><td class="lpage"><a href="<?php echo At::url('content/view',array('id'=>$content->id,'alias'=>$content->alias)); ?>" title="<?php  echo CHtml::encode($content->title); ?>"><?php  echo $content->title; ?></a></td></tr>
<?php  endforeach; ?>
</table>
<?php endif; ?>
<?php  endforeach;  ?>
