<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * One thing that keeps a slider from being saved, and where it is
 *
 * @api
 */
interface ProblemInterface
{
    /**
     * An item with a button has no title
     */
    public const TITLE_MISSING = 'title_missing';

    /**
     * An item with a button leads nowhere
     */
    public const LINK_MISSING = 'link_missing';

    /**
     * Get what is wrong, as a code
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the field, by its name in the document of the slider or of the item
     *
     * @return string such as `until`, or `sources.products.limit` for a setting
     */
    public function getField(): string;

    /**
     * Get the number of the item
     *
     * @return int|null from 1; null when it is a field of the slider
     */
    public function getItemNumber(): ?int;

    /**
     * Get the store view whose text it is about
     *
     * @return int 0 for what all store views share
     */
    public function getStoreId(): int;

    /**
     * Get the sentence for the person, translated
     *
     * @return string
     */
    public function getSentence(): string;
}
