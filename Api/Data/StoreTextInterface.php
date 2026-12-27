<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * A text that may differ by store view
 *
 * A store view without a text of its own follows the shared one. An own text that is empty is still its own.
 *
 * @api
 */
interface StoreTextInterface
{
    /**
     * Get the text all store views share
     *
     * @return string
     */
    public function getShared(): string;

    /**
     * Get the texts store views have of their own
     *
     * @return array<int,string> by the id of the store view
     */
    public function getOwn(): array;

    /**
     * Get the text a store view shows
     *
     * @param int $storeId 0 for the shared one
     * @return string
     */
    public function forStore(int $storeId): string;

    /**
     * Get the text with each of its versions written anew
     *
     * @param \Closure(string):string $change
     * @return StoreTextInterface
     */
    public function map(\Closure $change): StoreTextInterface;
}
