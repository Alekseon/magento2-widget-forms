<?php
/**
 * Copyright © Alekseon sp. z o.o.
 * http://www.alekseon.com/
 */
declare(strict_types=1);

namespace Alekseon\WidgetForms\Plugin;

use Alekseon\AlekseonEav\Api\Data\AttributeInterface;
use Alekseon\CustomFormsFrontend\Block\Form\Field;
use Alekseon\WidgetForms\Model\Attribute\Source\InputWidth;

class FieldWidthClassPlugin
{
    /**
     * @var InputWidth
     */
    private $inputWidthSource;

    /**
     * @param InputWidth $inputWidthSource
     */
    public function __construct(
        InputWidth $inputWidthSource
    ) {
        $this->inputWidthSource = $inputWidthSource;
    }

    /**
     * @param Field $subject
     * @param string $result
     * @return string
     */
    public function afterGetWidthClass(Field $subject, $result)
    {
        $attribute = $subject->getFormAttribute();
        if (!$attribute instanceof AttributeInterface) {
            return $result;
        }

        $width = (int) $attribute->getAttributeExtraParam('frontend_input_width');
        if (!isset($this->inputWidthSource->getOptions()[$width])) {
            $width = InputWidth::DEFAULT_WIDTH;
        }

        return 'field-width-' . $width;
    }
}
