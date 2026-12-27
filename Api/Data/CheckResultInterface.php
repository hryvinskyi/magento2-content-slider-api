<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * What a check says about a slider
 *
 * @api
 */
interface CheckResultInterface
{
    /**
     * Get the name of what was found, by which a program tells results apart
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get how it ended
     *
     * @return CheckTone
     */
    public function getTone(): CheckTone;

    /**
     * Get the few words above, translated
     *
     * @return string
     */
    public function getTitle(): string;

    /**
     * Get the sentences below them, translated
     *
     * @return string
     */
    public function getText(): string;

    /**
     * Get the field it is about, by its name in the document of the slider or of the item
     *
     * @return string such as `link.target`, or `types.slideshow.autoplay` for a setting; '' for no field
     */
    public function getField(): string;

    /**
     * Get the number of the item it is about
     *
     * @return int|null from 1; null when it is about no one item
     */
    public function getItemNumber(): ?int;

    /**
     * Get what a person can do about it at once
     *
     * @return CheckAction|null
     */
    public function getAction(): ?CheckAction;

    /**
     * Get the words of the link that does it, translated
     *
     * @return string '' without an action
     */
    public function getActionLabel(): string;
}
