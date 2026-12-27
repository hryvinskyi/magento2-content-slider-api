<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * The thing a link leads to, as it is in one store view
 *
 * @api
 */
interface LinkedTargetInterface
{
    /**
     * Get what became of it
     *
     * @return LinkState
     */
    public function getState(): LinkState;

    /**
     * Get the address a page prints; it is not escaped
     *
     * @return string '' when nothing may be printed, which is so in every state but `Open`
     */
    public function getAddress(): string;

    /**
     * Get the name of the thing in the store view
     *
     * @return string '' for a thing that is gone
     */
    public function getName(): string;

    /**
     * Get the cache tags that are cleaned when the thing changes
     *
     * A page carries them in every state: a link that is not printed now can come back.
     *
     * @return list<string> none for a target that no change in the shop touches, such as an address
     */
    public function getCacheTags(): array;
}
