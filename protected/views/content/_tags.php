<div class="nav-tags">
        <ul class="list-unstyled list-inline">
        	<li><i class="fa fa-tags"></i> <?php echo At::lang('Tags'); ?>:</li>
        	<?php foreach($tags as $tag):?>
            <li><?php echo $tag; ?></li>
            <?php endforeach;?>
        </ul>
</div>
