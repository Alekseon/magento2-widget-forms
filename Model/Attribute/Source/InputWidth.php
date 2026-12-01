<?php
/**
 * Copyright © Alekseon sp. z o.o.
 * http://www.alekseon.com/
 */
namespace Alekseon\WidgetForms\Model\Attribute\Source;
class InputWidth extends \Alekseon\AlekseonEav\Model\Attribute\Source\AbstractSource
{
    public const DEFAULT_WIDTH = 100;

    public function getOptions()
    {
        return [
            25 => __('25%'),
            50 => __('50%'),
            75 => __('75%'),
            100 => __('100%'),
        ];
    }
}
