<?php
/**
 * 
 * @author mark mckelvy
 *
 */

/**
 * Expects a user object in $user or null.
 */

include_once "header.php"; ?>

<?php if (isset($validate_script)) { ?>
<script type="text/javascript" src="<?=$validate_script?>"></script>
<script type="text/javascript">
if (<?=count($selected_colors)?> == <?=$total_colors?> && 
	<?=count($claimed_degrees)?> == <?=$total_degrees?>)
	alert("The test is complete.");
</script>
<?php } ?>

<?=(isset($message))? $message : ""?>

<table>
<form 
	accept-charset="UTF-8" 
	method="POST"
	action="<?=currentScript();?>"
	<?php if (isset($validate_script)) { ?>
	onsubmit="return validate_form (this)"
	<?php } ?>
	>
	<?php foreach ($user as $key => $val) { ?>
	<tr>
		<td>
			<label><?=ucwords(str_replace("_", " ", $key))?>:</label>
		</td>
		<td>
			<?php if (is_array($val) && count($val) > 0 || !is_array($val) && !empty($val)) { ?>
				<?php if (is_array($val)) { ?>
				<label><?php foreach ($val as $v) { echo $v . " "; } ?></label>
				<?php } else { ?>
				<label><?=$val?></label>
				<?php } ?>
			<?php } else { ?>
				<?php 
					$options = $key . "_options";
					if (is_array($val)) { ?>
				<select name="<?=$key?>_[]" multiple>
					<?php foreach ($$options as $opt) { ?>
					<option <?=(isset($opt['Selected']) || $val == $opt['Value'])? "selected=\"selected\"" : "" ?>><?=$opt['Display']?></option>
					<?php } ?>
				</select>
				<?php } else if (isset($$options)) { ?>
				<select name="<?=$key?>_">
					<?php foreach ($$options as $opt) { ?>
					<option <?=(isset($opt['Selected']) || $val == $opt['Value'])? "selected=\"selected\"" : "" ?>><?=$opt['Display']?></option>
					<?php } ?>
				</select>
				<?php } else { ?>
				<input name="<?=$key?>_" maxlength="100" size="30" type="text" value="<?=$val?>"/>
				<?php } ?>
			<?php } ?>
		</td>
	</tr>
	<?php } ?>
	<tr>
		<?php if ($user->valid()) { ?>
		<td colspan=2><input type="submit" value="Reset" name="clear"/></td>
		<?php } else { ?>
		<td colspan=2><input type="submit" value="Submit"/></td>
		<?php } ?>
	</tr>	
</form>
</table>

<p>There are <?=$unliked_colors?> colors not favorited out of <?=$total_colors?> total.</p>
<p>There are <?=$unclaimed_degrees?> degrees not claimed out of <?=$total_degrees?> total.</p>
<p>Across both databases, there are <?=count($selected_colors)?> colors favorited and <?=count($claimed_degrees)?> degrees claimed.</p>

<?php include_once "footer.php"; ?>