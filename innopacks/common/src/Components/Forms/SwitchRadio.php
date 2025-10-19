<?php
/**
 * Copyright (c) Since 2025 CodeNish Technology Pvt Ltd - All Rights Reserved
 *
 * @link       https://www.codenish.com
 * @author     CodeNish Techology <info@codenish.com>
 * @license    https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */

namespace InnoShop\Common\Components\Forms;

use Illuminate\View\Component;

class SwitchRadio extends Component
{
    public string $name;

    public bool $value;

    public string $title;

    public function __construct(string $name, ?bool $value, string $title)
    {
        $this->name  = $name;
        $this->title = $title;
        $this->value = (bool) $value;
    }

    /**
     * @return mixed
     */
    public function render(): mixed
    {
        return view('common::components.form.switch-radio');
    }
}
