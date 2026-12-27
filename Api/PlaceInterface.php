<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

/**
 * A place on the pages of the shop where a slider can stand
 *
 * A theme or a module that prints a place offers it here. A place shows one slider: the first of its order that fits.
 *
 * @api
 */
interface PlaceInterface
{
    /**
     * Get the code, by which sliders keep where they stand
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the name of the page it is on, translated
     *
     * @return string
     */
    public function getPageName(): string;

    /**
     * Get the name of where on that page it is, translated
     *
     * @return string
     */
    public function getPositionName(): string;

    /**
     * Get where it is, in words for the middle of a sentence such as `It stands %1.`, translated
     *
     * @return string such as `at the top of the home page`
     */
    public function getWhereInSentence(): string;

    /**
     * Get the page it is on, in words for the middle of a sentence such as `%1 stays as it is`, translated
     *
     * @return string such as `the home page`
     */
    public function getPageInSentence(): string;

    /**
     * Get the name of its icon
     *
     * @return string
     */
    public function getIcon(): string;

    /**
     * Get the rank among the places a person chooses from
     *
     * @return int
     */
    public function getSortOrder(): int;
}
