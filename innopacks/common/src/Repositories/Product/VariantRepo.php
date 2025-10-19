<?php
/**
 * Copyright (c) Since 2025 CodeNish Technology Pvt Ltd - All Rights Reserved
 *
 * @link       https://www.codenish.com
 * @author     CodeNish Techology <info@codenish.com>
 * @license    https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */

namespace InnoShop\Common\Repositories\Product;

class VariantRepo
{
    /**
     * @return static
     */
    public static function getInstance(): static
    {
        return new static;
    }

    /**
     * @param  $originData
     * @param  $newData
     * @return mixed
     */
    public function mergeVariant($originData, $newData): mixed
    {
        if (empty($originData)) {
            return $newData;
        }

        if (empty($newData)) {
            return $originData;
        }

        // Create an index of the original variant
        $variantIndex = [];
        foreach ($originData as $index => &$variant) {
            $variantName                = $variant['name']['en'] ?? '';
            $variantIndex[$variantName] = $index;
        }

        $result = $originData;
        foreach ($newData as $newVariant) {
            $newVariantName = $newVariant['name']['en'] ?? '';

            // Use the index to directly locate the variant
            if (isset($variantIndex[$newVariantName])) {
                $index = $variantIndex[$newVariantName];

                // Update basic information
                $result[$index]['name'] = $newVariant['name'];

                // Create an index for values
                $valueIndex = [];
                foreach ($result[$index]['values'] as $vIndex => &$value) {
                    $valueName              = $value['name']['en'] ?? '';
                    $valueIndex[$valueName] = $vIndex;
                }

                // Update or add new values
                foreach ($newVariant['values'] as $newValue) {
                    $newValueName = $newValue['name']['en'] ?? '';
                    if (isset($valueIndex[$newValueName])) {
                        $result[$index]['values'][$valueIndex[$newValueName]] = array_replace_recursive(
                            $result[$index]['values'][$valueIndex[$newValueName]],
                            $newValue
                        );
                    } else {
                        $result[$index]['values'][] = $newValue;
                    }
                }
            } else {
                $result[]                      = $newVariant;
                $variantIndex[$newVariantName] = count($result) - 1;
            }
        }

        return $result;
    }
}
