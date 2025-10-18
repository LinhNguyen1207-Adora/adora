<?php
/**
 * This is the template for generating an action view file.
 * The following variables are available in this template:
 * - $this: the ControllerCode object
 * - $action: the action ID
 */
?>
<?php echo "<?php\n"; ?>
/* @var $this <?php echo $this->getControllerClass(); ?> */

<?php
$label=ucwords(trim(strtolower(str_replace(array('-','_','.'),' ',preg_replace('/(?<![A-Z])[A-Z]/', ' \0', basename($this->getControllerID()))))));
if($action==='index')
{
	echo "\$this->breadcrumbs=array(
	'$label',
);";
}
else
{
	$action=ucfirst($action);
	echo "\$this->breadcrumbs=array(
	'$label'=>array('/{$this->uniqueControllerID}'),
	'$action',
);";
}
?>

?>
<div class="page-item <?php echo '<?php'; ?> echo $pageclass; ?>">
	<?php echo '<?php'; ?> if($showpagetitle): ?>
	<div class="page-header">
		<h2><?php echo '<?php'; ?> echo (!empty($pageheading)?$pageheading:$this->pageTitle);?></h2>
	</div>
    <?php echo '<?php'; ?> endif; ?>
    <div class="page-content-item">
    	<div class="page-content-item-inner">
        <p>
            You may change the content of this page by modifying
            the file <tt><?php echo '<?php'; ?> echo __FILE__; ?></tt>.
        </p>
        </div>
	</div>
</div>
