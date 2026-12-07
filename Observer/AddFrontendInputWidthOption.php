<?php
/**
 * Copyright © Alekseon sp. z o.o.
 * http://www.alekseon.com/
 */
declare(strict_types=1);

namespace Alekseon\WidgetForms\Observer;

use Alekseon\WidgetForms\Model\Attribute\Source\InputWidth;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class AddFrontendInputWidthOption implements ObserverInterface
{
    /**
     * @var InputWidth
     */
    protected $inputWidthSource;

    /**
     * @param InputWidth $inputWidthSource
     */
    public function __construct(
        InputWidth $inputWidthSource
    ) {
        $this->inputWidthSource = $inputWidthSource;
    }

    /**
     * @param Observer $observer
     */
    public function execute(Observer $observer)
    {
        $form = $observer->getEvent()->getForm();
        $formFieldId = $observer->getEvent()->getFormFieldId();
        $fieldset = $observer->getEvent()->getFieldset();
        $fieldSettings =  $observer->getEvent()->getFieldSettings();
        $attribute = $fieldSettings['attribute'] ?? null;

        if (!$attribute) {
            return;
        }

        $options = $this->inputWidthSource->getOptions();

        /**
        $optionsArray = [];
        foreach ($options as $value => $label) {
            $optionsArray[] = [
                'value' => $value,
                'label' => __($label),
            ];
        }*/

        $inputWidth = $attribute->getAttributeExtraParam('frontend_input_width') ?? '';
        if (!isset($options[$inputWidth])) {
            $inputWidth = InputWidth::DEFAULT_WIDTH;
        }

        $attribute->setFrontendInputWidth($inputWidth);
        $fieldset->addField('form_field_' . $formFieldId . '_frontend_input_width', 'hidden',
            [
                'label' => __('Frontend input Width'),
                'name' => 'form_fields[' . $formFieldId . '][frontend_input_width]',
                //'values' => $optionsArray,
            ]
        )->addCustomAttribute("data-fieldcode", "frontend_input_width");

        $form->addValues([
            'form_field_' . $formFieldId . '_frontend_input_width' => $inputWidth,
        ]);
    }
}
