<?php
$sectionNav = common('settings-nav');
echo head(['title' => __('Settings'), 'bodyclass'=>'settings edit-search', 'sectionNav' => $sectionNav]);
echo flash();
?>
<form method="post" class="search-record-types">
    <section class="seven columns alpha">
        <div class="field">
            <div class="two columns alpha">
                <label for="search_query_type"><?php echo __('Search Query Type') ?></label>
            </div>
            <div class="inputs five columns omega">
                <p class="explanation" id="query-type-description"><?php echo __('Select the default query type used for simple search in Omeka.'); ?></p>
                <?php echo $this->formRadio('search_query_type', $this->defaultQueryType, ['aria-describedby' => 'query-type-description'], $this->validQueryTypes); ?>
            </div>
        </div>
        <div class="field">
            <div class="two columns alpha">
                <label><?php echo __('Search Record Types'); ?></label>
            </div>
            <div class="inputs five columns omega">
                <fieldset>
                <legend class="explanation" id="record-types-description"><?php echo __('Customize which types of records '
                . 'will be searchable in Omeka.'); ?></legend>
                <?php foreach ($this->searchRecordTypes as $key => $value): ?>
                <label class="checkbox-label"><?php echo $this->formCheckbox("search_record_types[$key]", $key,
                ['checked' => array_key_exists($key, $this->customSearchRecordTypes), 'aria-describedby' => 'record-types-description']); ?> <?php echo $value; ?></label>
                <?php endforeach; ?>
                </fieldset>
            </div>
        </div>
        <div class="field">
            <div class="two columns alpha">
                <label for="search_include_file_texts"><?php echo __('Include Files with Items'); ?></label>
            </div>
            <div class="inputs five columns omega">
                <p class="explanation"><?php echo __('Check this to include the text '
                . 'of an item\'s files with the item itself, so a search matching a '
                . 'file will also find the item.'); ?></p>
                <?php echo $this->formCheckbox('search_include_file_texts', null, ['checked' => $this->searchIncludeFileTexts]); ?>
            </div>
        </div>
        <div class="field">
            <div class="two columns alpha">
                <label><?php echo __('Index Records'); ?></label>
            </div>
            <div class="inputs five columns omega">
                <p class="explanation"><?php echo __('Click on the "Index Records" '
                . 'button to re-index your records.'); ?></p>
                <p class="explanation" id="indexing-description"><?php echo __('Indexing means to collect, parse, '
                . 'and store data to facilitate fast and accurate searches. Omeka will '
                . 'automatically index individual records as they are saved, but there '
                . 'are circumstances when your records are not indexed; for instance, '
                . 'when updating from an earlier version of Omeka or after you customize '
                . 'which records will be searchable.'); ?></p>
            </div>
        </div>
        <?php fire_plugin_hook('admin_settings_search_form', ['view' => $this]); ?>
    </section>
    <?php echo $csrf; ?>
    <section class="three columns omega">
        <div id="save" class="panel">
            <?php echo $this->formSubmit('submit_save_changes', __('Save Changes'), ['class'=>'submit full-width green button']); ?>
            <?php echo $this->formSubmit('submit_index_records', __('Index Records'), ['class'=>'submit full-width blue button', 'aria-describedby' => 'indexing-description']); ?>
        </div>
    </section>
</form>
<?php echo foot(); ?>
