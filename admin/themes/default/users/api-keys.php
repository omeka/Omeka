<?php
queue_js_file('users');
$userTitle = $user->username;
if ($userTitle != '') {
    $userTitle = ': &quot;' . html_escape($userTitle) . '&quot; ';
} else {
    $userTitle = '';
}
$sectionNav = common('users-nav', ['user' => $user]);
$userTitle = __('Edit User #%s', $user->id) . $userTitle;
echo head(['title' => $userTitle, 'bodyclass' => 'users', 'sectionNav' => $sectionNav]);
echo flash();
?>
<section class="seven columns alpha">
<form id="user-api-keys" method="post" action="" data-no-changes-text="<?php echo __('No changes detected. Enter a new key label or select an existing API key to rescind.'); ?>">
    <fieldset>
        <legend><?php echo __('API Keys'); ?></legend>
        <div class="field">
            <div class="two columns alpha">
                <label for="api_key_label"><?php echo __('New key label'); ?></label>
            </div>
            <div class="inputs five columns omega">
                <p class="explanation" id="api-key-label-description"><?php echo __(
                    'To create a new API key, enter a label for the key below. For example, ' 
                . 'describe for what purpose it will be used. This key will have all your ' 
                . 'permissions; treat it as you would your password.'
                ); ?></p>
                <?php echo $this->formText('api_key_label', null, ['aria-describedby' => 'api-key-label-description']); ?>
            </div>
        </div>
        <?php if (!$this->keys): ?>
        <div class="field">
            <?php if ($this->user->id == $this->currentUser->id): ?>
            <p><?php echo __('You have no API keys. Use the form above to create one.'); ?></p>
            <?php else: ?>
            <p><?php echo __('%s has no API keys. Use the form above to create one.', $this->user->name); ?></p>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <table id="user-api-keys" aria-label="<?php echo __('API Keys'); ?>">
            <thead>
                <tr>
                    <th><?php echo __('Label'); ?></th>
                    <th><?php echo __('Key'); ?></th>
                    <th><?php echo __('Last IP'); ?></th>
                    <th><?php echo __('Last accessed'); ?></th>
                    <th id="rescind"><?php echo __('Rescind'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($this->keys as $key): ?>
                <tr>
                    <td><?php echo html_escape($key->label); ?></td>
                    <td style="font-family: monospace;"><?php echo $key->key; ?></td>
                    <td><?php echo $key->ip ? inet_ntop($key->ip) : ''; ?></td>
                    <td><?php echo $key->accessed; ?></td>
                    <td><?php echo $this->formCheckbox('api_key_rescind[]', $key->id, ['aria-labelledby' => 'rescind', 'id' => 'api_key_rescind-' . $key->id]); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
        <?php echo $csrf; ?>
    </fieldset>
</section>
<section class="three columns omega">
    <div id="save" class="panel">
        <?php echo $this->formSubmit('update_api_keys', __('Update API Keys'), ['class' => 'submit full-width green button']); ?>
    </div>
</section>
</form>

<?php echo foot();?>
