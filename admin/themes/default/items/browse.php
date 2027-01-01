<?php
queue_js_file('items-browse');
$itemSearchFilters = item_search_filters();
if ($itemSearchFilters == '') {
    $pageTitle = __('Browse Items') . ' ' . __('(%s total)', $total_results);
} else {
    $pageTitle = __('Browse Items') . ' ' . __('(filtered results: %s total)', $total_results);
}
echo head(
    [
        'title' => $pageTitle,
        'bodyclass' => 'items browse'
    ]
);
echo flash();
echo $itemSearchFilters;
?>
<?php if ($total_results): ?>

    <div class="results-header">
        <?php if (is_allowed('Items', 'add')): ?>
        <a href="<?php echo html_escape(url('items/add')); ?>" class="add full-width-mobile button green"><?php echo __('Add an Item'); ?></a>
        <?php endif; ?>
        <?php echo link_to_item_search(__('Search Items'), ['class' => 'blue full-width-mobile advanced-search-link button']); ?>
        <?php echo common('quick-filters', [], 'items'); ?>
        <?php echo pagination_links(['attributes' => ['aria-label' => __('Pagination')]]); ?>
    </div>

    <form action="<?php echo html_escape(url('items/batch-edit')); ?>" method="post" accept-charset="utf-8">
        <div class="table-actions batch-edit-option">
            <?php if (is_allowed('Items', 'edit') || is_allowed('Items', 'delete')): ?>
                <button class="small button batch-all-toggle" type="button" data-records-count="<?php echo $total_results; ?>"><?php echo __('Select all %s results', $total_results); ?></button>
                <div class="selected" aria-live="polite" aria-atomic="true"><?php echo __('Items selected:'); ?> <span class="count">0</span></div>
                <input type="hidden" name="batch-all" value="1" id="batch-all" disabled>
                <?php echo $this->formHidden('params', json_encode(Zend_Controller_Front::getInstance()->getRequest()->getParams())); ?>
                <?php if (is_allowed('Items', 'edit')): ?>
                <input type="submit" class="edit-items small batch-action button" name="submit-batch-edit" value="<?php echo __('Edit'); ?>" />
                <?php endif; ?>
                <?php if (is_allowed('Items', 'delete')): ?>
                <input type="submit" class="small batch-action button" name="submit-batch-delete" value="<?php echo __('Delete'); ?>">
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div id="details-sr-alerts" class="sr-only" aria-live="polite" aria-atomic="true" data-show-details-success="<?php echo __('All item details have been expanded.'); ?>" data-hide-details-success="<?php echo __('All item details have been hidden.'); ?>">
        </div>
        <div class="table-responsive">
            <table id="items" aria-label="<?php echo __('Items'); ?>">
            <thead>
                <tr>
                    <?php if (is_allowed('Items', 'edit')): ?>
                    <th class="batch-edit-heading"><label for="batch-all-checkbox" class="sr-only"><?php echo __('Select all rows'); ?></label></th>
                    <?php endif; ?>
                    <?php
                    $browseHeadings[__('Title')] = 'Dublin Core,Title';
                    $browseHeadings[__('Creator')] = 'Dublin Core,Creator';
                    $browseHeadings[__('Type')] = null;
                    $browseHeadings[__('Date Added')] = 'added';
                    echo browse_sort_links($browseHeadings, ['link_tag' => 'th scope="col"', 'list_tag' => '']);
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php $key = 0; ?>
                <?php foreach (loop('Item') as $item): ?>
                <tr class="item <?php if(++$key%2==1) echo 'odd'; else echo 'even'; ?>">
                    <?php $id = metadata('item', 'id'); ?>

                    <?php if (is_allowed($item, 'edit') || is_allowed($item, 'tag')): ?>
                    <td class="batch-edit-check">
                        <input type="checkbox" name="items[]" value="<?php echo $id; ?>"
                            aria-label="<?php echo html_escape(
                                __('Select item "%s"',
                                    metadata('item', 'display_title', ['no_escape' => true])
                                )
                            ); ?>"
                        >
                    </td>
                    <?php endif; ?>

                    <td class="record-info">
                        <?php 
                        $itemTitle = metadata($item, 'rich_title', ['no_escape' => true]); 
                        if (metadata('item', 'has files')) {
                            $itemTitle = item_image('square_thumbnail', ['class' => 'item-thumbnail'], 0, $item) . $itemTitle; 
                        }
                        $itemFeatured = $item->featured;
                        $itemPrivate = !$item->public;
                        ?>
                        <span class="title"><?php echo link_to_item($itemTitle); ?></span>
                        <div class="item-meta">
                            <?php if ($itemFeatured || $itemPrivate): ?>
                            <div class="labels">
                                <?php if ($itemFeatured): ?>
                                <span class="featured label"><?php echo __('Featured'); ?></span>
                                <?php endif; ?>
                                <?php if ($itemPrivate): ?>
                                <span class="private label"><?php echo __('Private'); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                            <ul class="action-links group">
                                <?php if (is_allowed($item, 'edit')): ?>
                                <li>
                                    <?php echo link_to_item(__('Edit'), ['class' => 'edit'], 'edit'); ?>
                                </li>
                                <?php endif; ?>

                                <?php if (is_allowed($item, 'delete')): ?>
                                <li>
                                    <?php echo link_to_item(__('Delete'), ['class' => 'delete-confirm'], 'delete-confirm'); ?>
                                </li>
                                <?php endif; ?>
                            </ul>

                            <button type="button" class="details-link" aria-expanded="false"><?php echo __('Details'); ?></button>
                            <div class="details" id="item-<?php echo $item->id; ?>-details">
                                <?php $itemDescription = snippet_by_word_count(metadata('item', ['Dublin Core', 'Description']), 40); ?>
                                <?php if ($itemDescription !== ''): ?>
                                    <p class="description"><?php echo $itemDescription; ?></p>
                                <?php endif; ?>
                                <p>
                                    <strong><?php echo __('Collection'); ?>:</strong>
                                    <?php echo link_to_collection_for_item(); ?>
                                </p>
                                <p>
                                    <strong><?php echo __('Tags'); ?>:</strong>
                                    <?php if ($tags = tag_string('items')) echo $tags; else echo __('No Tags'); ?>
                                </p>
                                <?php fire_plugin_hook('admin_items_browse_detailed_each', ['item' => $item, 'view' => $this]); ?>
                            </div>
                        </div>
                        <?php fire_plugin_hook('admin_items_browse_simple_each', ['item' => $item, 'view' => $this]); ?>
                    </td>
                    <td><?php echo strip_formatting(metadata('item', ['Dublin Core', 'Creator'])); ?></td>
                    <td>
                        <?php
                        echo ($typeName = metadata('item', 'Item Type Name'))
                            ? $typeName
                            : metadata('item', ['Dublin Core', 'Type'], ['snippet' => 35]);
                        ?>
                    </td>
                    <td><?php echo format_date(metadata('item', 'added')); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            </table>
        </div>
        <div class="table-actions batch-edit-option">
            <?php if (is_allowed('Items', 'edit') || is_allowed('Items', 'delete')): ?>
                <button class="batch-all-toggle small button" type="button" data-records-count="<?php echo $total_results; ?>"><?php echo __('Select all %s results', $total_results); ?></button>
                <div class="selected"><?php echo __('Items selected:'); ?> <span class="count">0</span></div>
                <?php if (is_allowed('Items', 'edit')): ?>
                <input type="submit" class="edit-items small batch-action button" name="submit-batch-edit" value="<?php echo __('Edit'); ?>" />
                <?php endif; ?>
                <?php if (is_allowed('Items', 'delete')): ?>
                <input type="submit" class="small batch-action button" name="submit-batch-delete" value="<?php echo __('Delete'); ?>">
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </form>

    <div class="results-footer">
        <?php if (is_allowed('Items', 'add')): ?>
        <a href="<?php echo html_escape(url('items/add')); ?>" class="add full-width-mobile button green"><?php echo __('Add an Item'); ?></a>
        <?php endif; ?>
        <?php echo link_to_item_search(__('Search Items'), ['class' => 'blue full-width-mobile advanced-search-link button']); ?>
        <?php echo common('quick-filters', [], 'items'); ?>
        <?php echo pagination_links(['attributes' => ['aria-label' => __('Pagination')]]); ?>
    </div>


    <div id="outputs">
    <span class="outputs-label"><?php echo __('Output Formats'); ?></span>
    <?php echo output_format_list(false); ?>
    </div>

    <script type="text/javascript">
    Omeka.addReadyCallback(Omeka.ItemsBrowse.setupDetails, [
        <?php echo js_escape(__('Show All Details')); ?>,
        <?php echo js_escape(__('Hide All Details')); ?>
    ]);
    Omeka.addReadyCallback(Omeka.ItemsBrowse.setupBatchEdit);
    Omeka.addReadyCallback(Omeka.quickFilter);
    </script>

<?php else: ?>
    <?php $total_items = total_records('Item'); ?>
    <?php if ($total_items === 0): ?>
        <h2><?php echo __('You have no items.'); ?></h2>
        <?php if(is_allowed('Items', 'add')): ?>
            <p><?php echo __('Get started by adding your first item.'); ?></p>
            <a href="<?php echo html_escape(url('items/add')); ?>" class="add big green button"><?php echo __('Add an Item'); ?></a>
        <?php endif; ?>
    <?php else: ?>
        <p>
            <?php echo __(plural('The query searched 1 item and returned no results.', 'The query searched %s items and returned no results.', $total_items), $total_items); ?>
            <?php echo __('Would you like to %s?', link_to_item_search(__('refine your search'))); ?>
        </p>
        <div id="no-results-status" class="sr-only" role="status"></div>
        <script type="text/javascript">
            // The status region starts empty and is filled after the
            // page loads: a live region that arrives already populated
            // in a server-rendered page is not reliably announced.
            Omeka.addReadyCallback(function () {
                document.getElementById('no-results-status').textContent =
                    <?php echo js_escape(__(plural('The query searched 1 item and returned no results.', 'The query searched %s items and returned no results.', $total_items), $total_items)); ?>;
            });
        </script>
    <?php endif; ?>
<?php endif; ?>

<?php fire_plugin_hook('admin_items_browse', ['items' => $items, 'view' => $this]); ?>

<?php echo foot(); ?>
