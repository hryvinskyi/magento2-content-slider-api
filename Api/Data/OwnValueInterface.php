<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * The value an item has in a field of the slider's own
 *
 * @api
 */
interface OwnValueInterface extends NamesFilesInterface, HoldsMarkupInterface
{
    /**
     * Get the key of the field
     *
     * @return string
     */
    public function getKey(): string;

    /**
     * Get what the field holds
     *
     * @return OwnFieldKind
     */
    public function getKind(): OwnFieldKind;

    /**
     * Get the value
     *
     * @return string|bool|list<string> as the kind says
     */
    public function getValue(): string|bool|array;
}
