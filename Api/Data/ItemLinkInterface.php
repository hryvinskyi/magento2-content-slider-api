<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * Where an item leads
 *
 * @api
 */
interface ItemLinkInterface
{
    /**
     * The kind whose target is an address a person typed
     */
    public const KIND_ADDRESS = 'address';

    /**
     * Get the code of the kind of target
     *
     * @return string
     */
    public function getKind(): string;

    /**
     * Get the target in the form its kind reads: an address, or the id of what is linked
     *
     * @return string
     */
    public function getTarget(): string;

    /**
     * Whether nothing is chosen yet; an address of which only the beginning is there (`https://`) counts as nothing
     *
     * @return bool
     */
    public function isEmpty(): bool;
}
