<?php
/**
 * Omeka
 * 
 * @copyright Copyright 2007-2012 Roy Rosenzweig Center for History and New Media
 * @license http://www.gnu.org/licenses/gpl-3.0.txt GNU GPLv3
 */

/**
 * A Zend_Form subclass that sets up forms to be properly displayed in Omeka.
 * 
 * @package Omeka\Form
 */
class Omeka_Form extends Zend_Form
{
    /**
     * Class name of Omeka DisplayGroup subclass.
     *
     * @var string
     */
    protected $_defaultDisplayGroupClass = 'Omeka_Form_DisplayGroup';

    /**
     * Whether or not to automatically apply Omeka-specific decorators
     * and styling information to form elements prior to rendering.
     *
     * @var bool
     */
    protected $_autoApplyOmekaStyles = true;

    /**
     * Elements whose 'required' attribute was added by
     * applyOmekaStyles(), keyed by object hash. Tracked so a later
     * render can recompute the attribute when the element is no
     * longer required, without removing a 'required' attribute that
     * was set explicitly. The element itself is the value so its
     * hash cannot be reused by a different element while tracked.
     *
     * @var array
     */
    protected $_autoRequiredElements = [];

    /**
     * Set up Omeka-specific form elements and decorators.
     */
    public function init()
    {
        $this->addElementPrefixPath('Omeka_', 'Omeka/');
        $this->addPrefixPath('Omeka_Form_Element', 'Omeka/Form/Element/', 'element');
        // add paths for reCAPTCHA v2
        $this->addElementPrefixPath('Ghost_', 'Ghost/');
        $this->addPrefixPath('Ghost_Form_Decorator', 'Ghost/Form/Decorator', self::DECORATOR);

        // set the default element decorators
        $this->setElementDecorators($this->getDefaultElementDecorators());
    }

    /**
     * Set up base form decorators.
     */
    public function loadDefaultDecorators()
    {
        $this->setDecorators([
            'FormElements',
            'Form'
        ]);
    }

    /**
     * Return default decorators for form elements.
     *
     * Makes form output conform to Omeka conventions.
     *
     * @return array
     */
    public function getDefaultElementDecorators()
    {
        // <div class="field">
        //     <label for="whatever">Label Name</label>
        //
        //     <div class="inputs">
        //         <input name="whatever" type="text" />
        //         <ul class="errors">
        //             <li>Here's your error</li>
        //         </ul>
        //     </div>
        //
        //     <p class="explanation">Here's the explanation</p>
        //
        // </div>
        // <div>
        // <input type="submit" />
        // </div>

        $defaultLabelOptions = ['placement' => 'prepend', 'tag' => 'div', 'tagClass' => 'two columns alpha', 'requiredSuffix' => sprintf('<span class="required-label">%s</span>', __('required field'))];
        $defaultLabel = new Omeka_Form_Decorator_RawAffixLabel($defaultLabelOptions);
        $defaultFieldTagOptions = ['tag' => 'div', 'class' => 'field'];
        $defaultFieldTag = new Omeka_Form_Decorator_HtmlTagAria($defaultFieldTagOptions);

        return [
                        ['Description', ['tag' => 'p', 'class' => 'explanation', 'escape' => false]],
                        'ViewHelper',
                        ['Errors', ['class' => 'error']],
                        [['InputsTag' => 'HtmlTag'], ['tag' => 'div', 'class' => 'inputs five columns omega']],
                        'Label' => $defaultLabel,
                        [['FieldTag' => $defaultFieldTag]]
                    ];
    }

    /**
     * Configure element styles / decorators based on the type of element.
     * 
     * This may be called after elements to the form, as the decorator 
     * configuration in init() runs before elements can be added.
     */
    public function applyOmekaStyles()
    {
        foreach ($this->getElements() as $element) {
            if ($element instanceof Zend_Form_Element_Submit) {
                // All submit form elements should be wrapped in a div with
                // no class.
                $element->setDecorators([
                    'ViewHelper',
                    ['HtmlTag', ['tag' => 'div']]]);
            } elseif ($element instanceof Zend_Form_Element_File) {
                // Zend modifies the decorator order so we have to switch it
                // back here. The File decorator is first, we want it second.
                $decorators = $element->getDecorators();
                $decorators = array_slice($decorators, 1, 1, true)
                            + array_slice($decorators, 0, 1, true)
                            + array_slice($decorators, 2, null, true);
                $element->setDecorators($decorators);
            } elseif ($element instanceof Zend_Form_Element_Radio) {
                // Radio buttons must have a 'radio' class on the div wrapper.
                $element->getDecorator('InputsTag')->setOption('class', 'inputs five columns omega radio');
                $element->setSeparator('');
            } elseif ($element instanceof Zend_Form_Element_Hidden
                    || $element instanceof Zend_Form_Element_Hash) {
                $element->setDecorators(['ViewHelper']);
            }
            if ($element->getDescription()) {
                $element->setAttrib('aria-describedby', $element->getName() . '-description');
            }
            // A single checkbox is left out: native required there means
            // the box must be checked, which is stricter than the server
            // check (an unchecked box submits '0', which passes). Its
            // label keeps the visible required suffix instead.
            $wantsRequiredAttrib = $element->isRequired()
                && !$element instanceof Zend_Form_Element_Checkbox
                && !$element instanceof Zend_Form_Element_Hidden
                && !$element instanceof Zend_Form_Element_Hash
                && !$element instanceof Omeka_Form_Element_SessionCsrfToken
                && !$element instanceof Zend_Form_Element_Submit
                && !$element instanceof Zend_Form_Element_Button
                && !$element instanceof Zend_Form_Element_Reset
                && !$element instanceof Zend_Form_Element_Image
                && !$element instanceof Zend_Form_Element_MultiCheckbox
                && !$element instanceof Zend_Form_Element_Captcha
                && !in_array($element->getAttrib('type'), ['hidden', 'submit', 'button', 'reset', 'image', 'checkbox'], true);
            $elementHash = spl_object_hash($element);
            if ($wantsRequiredAttrib) {
                if (null === $element->getAttrib('required')) {
                    $element->setAttrib('required', 'required');
                    $this->_autoRequiredElements[$elementHash] = $element;
                }
                // An attribute that was already there is either explicit
                // or one added here on an earlier render; either way it
                // stays, and explicit ones stay untracked.
            } elseif (isset($this->_autoRequiredElements[$elementHash])) {
                // This form added the attribute on an earlier render and
                // the element no longer qualifies (for example after
                // setRequired(false)), so take it back off. If the value
                // has been changed since, it is explicit now: keep it.
                if ('required' === $element->getAttrib('required')) {
                    $element->setAttrib('required', null);
                }
                unset($this->_autoRequiredElements[$elementHash]);
            }
        }
        foreach ($this->getDisplayGroups() as $group) {
            if ($group->getDescription()) {
                $group->setAttrib('aria-describedby', $group->getName() . '-description');
            }
        }
    }

    /**
     * Retrieve all of the form error messages as a nicely formatted string.  
     * 
     * Useful for displaying all form errors at the top of a form, or for flashing
     * form errors after redirects.
     * 
     * @since 1.2
     * @param string $messageDelimiter The string to display between different
     * error messages for an element.
     * @param string $elementDelimiter The string to display between different
     * elements.
     * @return string
     */
    public function getMessagesAsString($messageDelimiter = '  ', $elementDelimiter = ', ')
    {
        $errors = [];
        foreach ($this->getMessages() as $elementName => $errorArray) {
            $errors[] = Inflector::humanize($elementName) . ': ' . join($messageDelimiter, $errorArray);
        }
        return join($elementDelimiter, $errors);
    }

    /**
     * Specify whether or not to automatically apply Omeka-specific decorators
     * and styles prior to rendering the form.
     *
     * @param mixed $flag A boolean or boolean-equivalent.
     */
    public function setAutoApplyOmekaStyles($flag)
    {
        $this->_autoApplyOmekaStyles = (bool) $flag;
    }

    /**
     * Apply Omeka default styles (if requested) just before rendering.
     *
     * @param Zend_View_Interface $view
     * @return string
     */
    public function render(?Zend_View_Interface $view = null)
    {
        if ($this->_autoApplyOmekaStyles) {
            $this->applyOmekaStyles();
        }
        return parent::render($view);
    }

    /**
     * Add a specific class name to an element.
     *
     * @param Zend_Form_Element $element
     * @param string $className
     */
    private function _addClassNameToElement(Zend_Form_Element $element, $className)
    {
        $existingClassName = $element->getAttrib('class');
        $newClassName = (strpos($existingClassName, $className) !== false) ? $existingClassName : "$existingClassName $className";
        $element->setAttrib('class', $newClassName);
    }
}
