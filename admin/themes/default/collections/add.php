<?php 
ob_start();
include 'form-tabs.php';
$sectionNav = ob_get_contents();
ob_end_clean();
echo head(['title' => __('Add a Collection'), 'bodyclass'=>'collections', 'sectionNav' => $sectionNav]);
echo flash();
?>

<form method="post" enctype="multipart/form-data" id="collection-form" action="">
    <?php include 'form.php'; ?>
    <section class="three columns omega">
        <div id="save" class="panel">
            <input type="submit" class="green full-width button" name="submit" value="<?php echo __('Add Collection'); ?>" />

            <?php fire_plugin_hook("admin_collections_panel_buttons", ['view'=>$this, 'record'=>$collection]); ?>

            <div id="public-featured">
                <div class="public">
                    <?php echo $this->formLabel('public', __('Public')); ?>
                    <?php echo $this->formCheckbox('public', $collection->public, [], ['1', '0']); ?>
                </div>
                <div class="featured">
                    <?php echo $this->formLabel('featured', __('Featured')); ?>
                    <?php echo $this->formCheckbox('featured', $collection->featured, [], ['1', '0']); ?>
                </div>
            </div>
            <?php fire_plugin_hook("admin_collections_panel_fields", ['view'=>$this, 'record'=>$collection]); ?>
        </div>
    </section>
</form>
<?php echo foot(); ?>
