<?php if( $items['controllers']!==array() ): ?>

	<?php foreach( $items['controllers'] as $key=>$item ): ?>

		<?php if( isset($item['actions'])===true && $item['actions']!==array() ): ?>

			<?php $controllerKey = $item['name']; ?>
			<?php $controllerExists = isset($existingItems[ $controllerKey.'.*' ]); ?>

			<tr class="controller-row <?php echo $controllerExists===true ? 'exists' : ''; ?>">
				<td class="checkbox-column"><?php echo $controllerExists===false ? $form->checkBox($model, 'items['.$controllerKey.'.*]') : ''; ?></td>
				<td class="name-column"><?php echo ucfirst($item['name']).'.*'; ?></td>
				<td class="path-column"><?php echo substr($item['path'], $basePathLength+1); ?></td>
			</tr>

			<?php $i=0; foreach( $item['actions'] as $action ): ?>

				<?php $actionKey = $controllerKey.'.'.ucfirst($action['name']); ?>
				<?php $actionExists = isset($existingItems[ $actionKey ]); ?>

				<tr class="action-row<?php echo $actionExists===true ? ' exists' : ''; ?><?php echo ($i++ % 2)===0 ? ' odd' : ' even'; ?>">
					<td class="checkbox-column"><?php echo $actionExists===false ? $form->checkBox($model, 'items['.$actionKey.']') : ''; ?></td>
					<td class="name-column"><?php echo $action['name']; ?></td>
					<td class="path-column"><?php echo substr($item['path'], $basePathLength+1).(isset($action['line'])===true?':'.$action['line']:''); ?></td>
				</tr>

			<?php endforeach; ?>

		<?php endif; ?>

	<?php endforeach; ?>

<?php else: ?>

	<tr><th  class="no-items-row" colspan="3">No actions found</th></tr>

<?php endif; ?>