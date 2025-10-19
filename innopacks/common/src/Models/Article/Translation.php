<?php
/**
 * Copyright (c) Since 2025 CodeNish Technology Pvt Ltd - All Rights Reserved
 *
 * @link       https://www.codenish.com
 * @author     CodeNish Techology <info@codenish.com>
 * @license    https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */

namespace InnoShop\Common\Models\Article;

use InnoShop\Common\Models\BaseModel;

class Translation extends BaseModel
{
    protected $table = 'article_translations';

    protected $fillable = [
        'title', 'summary', 'content', 'locale', 'image', 'meta_title', 'meta_description', 'meta_keywords',
    ];
}
