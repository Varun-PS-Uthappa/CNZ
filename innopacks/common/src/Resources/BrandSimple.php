<?php
/**
 * Copyright (c) Since 2025 CodeNish Technology Pvt Ltd - All Rights Reserved
 *
 * @link       https://www.codenish.com
 * @author     CodeNish Techology <info@codenish.com>
 * @license    https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */

namespace InnoShop\Common\Resources;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BrandSimple extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     * @throws Exception
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id'            => $this->id,
            'first'         => $this->first,
            'name'          => $this->name,
            'slug'          => $this->slug,
            'logo_url'      => image_resize($this->logo),
            'logo_original' => $this->logo, // Original image
            'logo_large' => image_resize($this->logo, 300, 150), // Large image, suitable for landscape logos (2:1 ratio)
            'logo_medium' => image_resize($this->logo, 200, 100), // Medium size (2:1 ratio)
            'logo_small' => image_resize($this->logo, 120, 60), // Small size (2:1 ratio)
            'active'        => (bool) $this->active,
        ];

        return fire_hook_filter('resource.brand.simple', $data);
    }
}
