<fieldset id="item-fields">
    <h2><?php echo __('Item Metadata'); ?></h2>

    <?php if ( is_allowed('Items', 'makePublic') ): ?>
    <div class="field" role="group" aria-labelledby="metadata-public-label">
        <?php echo $this->formLabel('metadata-public', __('Public?'), ['class' => 'two columns alpha']); ?>
        <div class="inputs five columns omega">
            <?php
            $publicOptions = [''  => __('Select Below'),
                                   '1' => __('Public'),
                                   '0' => __('Not Public')
                                   ];
            echo $this->formSelect('metadata[public]', null, [], $publicOptions); ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ( is_allowed('Items', 'makeFeatured') ): ?>
    <div class="field" role="group" aria-labelledby="metadata-featured-label">
        <?php echo $this->formLabel('metadata-featured', __('Featured?'), ['class' => 'two columns alpha']); ?>
        <div class="inputs five columns omega">
            <?php
            $featuredOptions = [''  => __('Select Below'),
                                     '1' => __('Featured'),
                                     '0' => __('Not Featured')
                                     ];
            echo $this->formSelect('metadata[featured]', null, [], $featuredOptions); ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="field" role="group" aria-labelledby="metadata-item_type_id-label">
        <?php echo $this->formLabel('metadata-item_type_id', __('Item Type'), ['class' => 'two columns alpha']); ?>
        <div class="inputs five columns omega">
            <?php
            $itemTypeOptions = get_db()->getTable('ItemType')->findPairsForSelectForm();
            $itemTypeOptions = ['' => __('Select Below')] + $itemTypeOptions;
            echo $this->formSelect('metadata[item_type_id]', null, [], $itemTypeOptions);
            ?>
            <?php echo $this->formLabel('removeMetadata-item_type_id', __('Remove?'), ['class' => 'inline-checkbox-label']); ?>
            <?php echo $this->formCheckbox('removeMetadata[item_type_id]'); ?>
        </div>
    </div>

    <div class="field" role="group" aria-labelledby="metadata-collection_id-label">
        <label class="two columns alpha" id="metadata-collection_id-label" for="metadata-collection_id"><?php echo __('Collection'); ?></label>
        <div class="inputs five columns omega">
            <?php
            $collectionOptions = get_db()->getTable('Collection')->findPairsForSelectForm();
            $collectionOptions = ['' => __('Select Below')] + $collectionOptions;
            echo $this->formSelect('metadata[collection_id]', null, [], $collectionOptions);
            ?>
            <?php echo $this->formLabel('removeMetadata-collection_id', __('Remove?'), ['class' => 'inline-checkbox-label']); ?>
            <?php echo $this->formCheckbox('removeMetadata[collection_id]'); ?>
        </div>
    </div>

    <div class="field" role="group" aria-labelledby="metadata-tags-label">
        <?php echo $this->formLabel('metadata-tags', __('Add Tags'), ['class' => 'two columns alpha']); ?>
        <div class="inputs five columns omega">
            <p class="explanation" id="add-tags-explanation"><?php echo __('List of tags to add to all checked items, separated by %s.', option('tag_delimiter')); ?></p>
            <?php echo $this->formText('metadata[tags]', null, ['size' => 32, 'aria-describedby' => 'add-tags-explanation']); ?>
        </div>
    </div>
</fieldset>
