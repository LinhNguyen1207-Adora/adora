<div class="page-item">
	<div class="page-header">
		<h2><?php echo $this->pageTitle;?></h2>
	</div>
    <div class="page_member">
   		<ul class="list-unstyled">
        	<li>Tên: <strong><?php echo $model->name; ?></strong></li>
            <li>Email: <?php echo $model->email; ?></li>
            <li>Điện thoại: <?php echo $model->phone; ?></li>
            <li>Affiliate ID: <?php echo $model->id; ?></li>
        </ul>
    </div>
</div>