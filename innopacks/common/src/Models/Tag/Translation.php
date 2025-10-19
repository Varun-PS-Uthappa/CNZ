<?php
/**
 * Copyright (c) Since 2025 CodeNish Technology Pvt Ltd - All Rights Reserved
 *
 * @link       https://www.codenish.com
 * @author     CodeNish Techology <info@codenish.com>
 * @license    https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */

namespace InnoShop\Common\Models\Tag;

use InnoShop\Common\Models\BaseModel;

class Translation extends BaseModel
{
    protected $table = 'tag_translations';

    protected $fillable = [
        'tag_id', 'locale', 'name',
    ];
}
