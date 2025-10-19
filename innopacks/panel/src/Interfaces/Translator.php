<?php
/**
 * Copyright (c) Since 2025 CodeNish Technology Pvt Ltd - All Rights Reserved
 *
 * @link       https://www.codenish.com
 * @author     CodeNish Techology <info@codenish.com>
 * @license    https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */

namespace InnoShop\Panel\Interfaces;

interface Translator
{
    public function translate($from, $to, $text): string;

    public function batchTranslate($from, $to, $texts): array;

    public function mapCode($code): string;
}
