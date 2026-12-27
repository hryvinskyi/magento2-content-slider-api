<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * A field a person added to every item of a slider
 *
 * @api
 */
interface OwnFieldInterface
{
    /**
     * Get the key a template prints the field by: lower-case letters, digits and `_`
     *
     * @return string
     */
    public function getKey(): string;

    /**
     * Get the name a person gave the field
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get what the field holds
     *
     * @return OwnFieldKind
     */
    public function getKind(): OwnFieldKind;
}
