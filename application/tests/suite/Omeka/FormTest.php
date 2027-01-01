<?php
/**
 * @copyright Roy Rosenzweig Center for History and New Media, 2007-2010
 * @license http://www.gnu.org/licenses/gpl-3.0.txt
 * @package Omeka
 */

/**
 * Required fields: the required attribute, and the label suffix that is
 * hidden from assistive technology only when the element itself carries
 * the required state.
 *
 * @package Omeka
 */
class Omeka_FormTest extends Omeka_Test_AppTestCase
{
    private function _formWith($type, $name, $options = [])
    {
        $form = new Omeka_Form();
        $form->addElement($type, $name, array_merge(
            ['label' => 'Field', 'required' => true],
            $options
        ));
        return $form;
    }

    private function _render($form)
    {
        return $form->render(new Zend_View());
    }

    public function testRequiredTextGetsRequiredAttributeAndHiddenSuffix()
    {
        $html = $this->_render($this->_formWith('text', 'title'));
        $this->assertStringContainsString('required="required"', $html);
        $this->assertStringContainsString(
            '<span class="required-label" aria-hidden="true">', $html);
    }

    public function testRequiredSelectGetsRequiredAttributeAndHiddenSuffix()
    {
        $html = $this->_render($this->_formWith('select', 'choice', [
            'multiOptions' => ['a' => 'A', 'b' => 'B'],
        ]));
        $this->assertStringContainsString('required="required"', $html);
        $this->assertStringContainsString(
            '<span class="required-label" aria-hidden="true">', $html);
    }

    public function testRequiredRadioGetsRequiredAttributeAndHiddenSuffix()
    {
        $html = $this->_render($this->_formWith('radio', 'choice', [
            'multiOptions' => ['a' => 'A', 'b' => 'B'],
        ]));
        $this->assertStringContainsString('required="required"', $html);
        $this->assertStringContainsString(
            '<span class="required-label" aria-hidden="true">', $html);
    }

    public function testRequiredMultiCheckboxKeepsExposedSuffix()
    {
        // Required on each box would mean every box must be checked, so
        // multi-checkbox gets no attribute and the suffix stays exposed.
        $html = $this->_render($this->_formWith('multiCheckbox', 'choice', [
            'multiOptions' => ['a' => 'A', 'b' => 'B'],
        ]));
        $this->assertStringNotContainsString('required="required"', $html);
        $this->assertStringContainsString(
            '<span class="required-label">', $html);
        $this->assertStringNotContainsString('aria-hidden', $html);
    }

    public function testRequiredCheckboxKeepsExposedSuffix()
    {
        // Native required on a single checkbox means it must be checked,
        // which is stricter than the server-side check, so it is left
        // out and the suffix stays exposed.
        $html = $this->_render($this->_formWith('checkbox', 'agree'));
        $this->assertStringNotContainsString('required="required"', $html);
        $this->assertStringContainsString(
            '<span class="required-label">', $html);
        $this->assertStringNotContainsString('aria-hidden', $html);
    }

    public function testRequiredCaptchaKeepsExposedSuffix()
    {
        $form = new Omeka_Form();
        $captcha = new Zend_Form_Element_Captcha('captcha', [
            'label' => 'Field',
            'required' => true,
            'captcha' => ['captcha' => 'Dumb'],
        ]);
        $form->addElement($captcha);
        $form->applyOmekaStyles();

        $this->assertNull($captcha->getAttrib('required'));

        $decorator = new Omeka_Form_Decorator_RawAffixLabel([
            'requiredSuffix' => '<span class="required-label">required field</span>',
        ]);
        $label = $decorator->handleRequired('Field', $captcha);
        $this->assertStringContainsString(
            '<span class="required-label">', $label);
        $this->assertStringNotContainsString('aria-hidden', $label);
    }

    public function testOptOutOfOmekaStylesKeepsExposedSuffix()
    {
        // Without applyOmekaStyles() nothing adds the required
        // attribute, so hiding the suffix would remove the only
        // required indication.
        $form = $this->_formWith('text', 'title');
        $form->setAutoApplyOmekaStyles(false);
        $html = $this->_render($form);
        $this->assertStringNotContainsString('required="required"', $html);
        $this->assertStringContainsString(
            '<span class="required-label">', $html);
        $this->assertStringNotContainsString('aria-hidden', $html);
    }

    public function testAutoRequiredAttributeRemovedOnRerenderWhenNoLongerRequired()
    {
        $form = $this->_formWith('text', 'title');
        $html = $this->_render($form);
        $this->assertStringContainsString('required="required"', $html);
        $this->assertStringContainsString(
            '<span class="required-label" aria-hidden="true">', $html);

        $form->getElement('title')->setRequired(false);
        $html = $this->_render($form);
        $this->assertStringNotContainsString('required="required"', $html);
        $this->assertStringNotContainsString('required-label', $html);
        $this->assertNull($form->getElement('title')->getAttrib('required'));

        // And it comes back if the element is required again.
        $form->getElement('title')->setRequired(true);
        $html = $this->_render($form);
        $this->assertStringContainsString('required="required"', $html);
    }

    public function testExplicitRequiredAttributeKeptOnRerenderWhenNoLongerRequired()
    {
        // A required attribute set explicitly was not added by
        // applyOmekaStyles(), so re-rendering after setRequired(false)
        // must not remove it.
        $form = $this->_formWith('text', 'title', [
            'attribs' => ['required' => 'required'],
        ]);
        $html = $this->_render($form);
        $this->assertStringContainsString('required="required"', $html);

        $form->getElement('title')->setRequired(false);
        $html = $this->_render($form);
        $this->assertStringContainsString('required="required"', $html);
        $this->assertSame(
            'required', $form->getElement('title')->getAttrib('required'));
    }

    public function testSuffixHiddenWhenAriaRequiredSetManually()
    {
        $form = $this->_formWith('text', 'title', [
            'attribs' => ['aria-required' => 'true'],
        ]);
        $form->setAutoApplyOmekaStyles(false);
        $html = $this->_render($form);
        $this->assertStringContainsString(
            '<span class="required-label" aria-hidden="true">', $html);
    }
}
