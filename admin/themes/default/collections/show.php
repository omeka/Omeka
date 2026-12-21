<?php
$collectionTitle = metadata('collection', 'display_title');
if ($collectionTitle != '' && $collectionTitle != __('[Untitled]')) {
    $collectionTitle = ': &quot;' . $collectionTitle . '&quot; ';
} else {
    $collectionTitle = '';
}
$collectionTitle = __('Collection #%s', metadata('collection', 'id')) . $collectionTitle;
?>
<?php echo head(['title'=> $collectionTitle, 'bodyclass'=>'collections show']); ?>

<section class="seven columns alpha">
    <?php echo flash(); ?>

    <?php echo all_element_texts('collection'); ?>

    <?php if(metadata('collection', 'Total Items') > 0): ?>
    <h2><?php echo __('Recently Added Items'); ?></h2>
    <ul class="recent-items">
    <?php foreach (loop('items') as $item): ?>
        <li><span class="date"><?php echo format_date(metadata('item', 'Added')); ?></span><span class="title"> <?php echo link_to_item(); ?></span></li>
    <?php endforeach;?>
    </ul>
    <?php endif; ?>

    <?php fire_plugin_hook('admin_collections_show', ['collection' => $collection, 'view' => $this]); ?>
</section>

<section class="three columns omega">
    <div id="edit" class="panel">
        <?php if (is_allowed(get_current_record('collection'), 'edit')): ?>    
            <?php echo link_to_collection(__('Edit'), ['class'=>'full-width green button'], 'edit'); ?>
        <?php endif; ?>
        <a href="<?php echo html_escape(public_url('collections/show/'.metadata('collection', 'id'))); ?>" class="full-width blue button" target="_blank"><?php echo __('View Public Page'); ?> <span class="sr-only"><?php echo __('(external link)'); ?></span></a>
        <?php if (is_allowed(get_current_record('collection'), 'delete')): ?>    
            <?php echo link_to_collection(__('Delete'), ['class'=>'full-width red button delete-confirm'], 'delete-confirm'); ?>
        <?php endif; ?>
    </div>       
    
    <div class="public-featured panel">
        <p><span class="label"><?php echo __('Public'); ?>:</span> <?php echo ($collection->public) ? __('Yes') : __('No'); ?></p>
        <p><span class="label"><?php echo __('Featured'); ?>:</span> <?php echo ($collection->featured) ? __('Yes') : __('No'); ?></p>
    </div>

    <?php if (metadata('collection', 'has tags')): ?>
    <div class="tags panel">
        <h4><?php echo __('Tags'); ?></h4>
        <div id="tag-cloud">
            <?php echo common('tag-list', compact('collection'), 'collections'); ?>
        </div>
     </div>
    <?php endif; ?>

    <div class="total-items panel">
        <h4><?php echo __('Total Number of Items'); ?></h4>
        <p><?php echo link_to_items_in_collection(); ?></p>
    </div>

    <div class="contributors panel">
        <h4><?php echo __('Contributors'); ?></h4>
        <ul id="contributor-list">
            <?php if ($collection->hasContributor()): ?> 
            <li><?php echo metadata('collection', ['Dublin Core', 'Contributor'], ['all'=>true, 'delimiter'=>'</li><li>']); ?></li>
            <?php else: ?>
            <li><?php echo __('No contributors.'); ?></li>
            <?php endif; ?> 
        </ul>
    </div>

    <div class="panel">
        <h4><?php echo __('Output Formats'); ?></h4>
        <div><?php echo output_format_list(); ?></div>
    </div>
    <?php fire_plugin_hook('admin_collections_show_sidebar', ['view'=>$this, 'collection'=>$collection]); ?>
</section>

<?php echo foot(); ?>
