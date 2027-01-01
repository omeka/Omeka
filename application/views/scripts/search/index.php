<?php
$pageTitle = __('Search') . ' ' . __('(%s total)', $total_results);
echo head(['title' => $pageTitle, 'bodyclass' => 'search']);
$searchRecordTypes = get_search_record_types();
?>
<h1 id="page-title"><?php echo $pageTitle; ?></h1>
<?php echo search_filters(); ?>
<?php if ($total_results): ?>
<?php echo pagination_links(['attributes' => ['aria-label' => __('Pagination')]]); ?>
<table id="search-results" aria-labelledby="page-title">
    <thead>
        <tr>
            <th><?php echo __('Record Type');?></th>
            <th><?php echo __('Title');?></th>
        </tr>
    </thead>
    <tbody>
        <?php $filter = new Zend_Filter_Word_CamelCaseToDash; ?>
        <?php foreach (loop('search_texts') as $searchText): ?>
        <?php $record = get_record_by_id($searchText['record_type'], $searchText['record_id']); ?>
        <?php $recordType = $searchText['record_type']; ?>
        <?php set_current_record($recordType, $record); ?>
        <tr class="<?php echo strtolower($filter->filter($recordType)); ?>">
            <td>
                <?php echo $searchRecordTypes[$recordType]; ?>
            </td>
            <td>
                <?php if ($recordImage = record_image($recordType)): ?>
                    <?php echo link_to($record, 'show', $recordImage, ['class' => 'image']); ?>
                <?php endif; ?>
                <a href="<?php echo record_url($record, 'show'); ?>"><?php echo $searchText['title'] ? $searchText['title'] : '[Unknown]'; ?></a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php echo pagination_links(['attributes' => ['aria-label' => __('Pagination')]]); ?>
<?php else: ?>
<div id="no-results">
    <p><?php echo __('Your query returned no results.');?></p>
</div>
<div id="no-results-status" class="sr-only" role="status"></div>
<script type="text/javascript">
    // The status region starts empty and is filled after the page
    // loads: a live region that arrives already populated in a
    // server-rendered page is not reliably announced.
    jQuery(document).ready(function () {
        document.getElementById('no-results-status').textContent =
            <?php echo js_escape(__('Your query returned no results.')); ?>;
    });
</script>
<?php endif; ?>
<?php echo foot(); ?>
