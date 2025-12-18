<div class="new-radio-button">
<?php foreach($sites as $value){ ?>
  <div class="radio-list">  <input site_id = "<?php echo $value['id'] ?>" toolcost="0" data="<?php echo $value['site_name'] ?>" name="transportSiteId" id="<?php echo $value['id'] ?>" value="<?php echo $value['id'] ?>" type="radio" siteId="<?php echo $value['id'] ?>"><label for="<?php echo $value['id'] ?>"><?php echo $value['site_name'] ?></label> </div> 
<?php } ?>
<?php if(empty($sites)){ ?>
  <p>No more site available.</p>
<?php } ?>
</div>
