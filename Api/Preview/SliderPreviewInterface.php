<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Preview;

use Hryvinskyi\ContentSliderApi\Api\Data\SliderInterface;

/**
 * Shows a slider as the storefront would, to the person who edits it
 *
 * The address of a preview is signed and works for the editor alone. A draft is kept beside it for a while, is never
 * saved as the slider, and is named by a token.
 *
 * @api
 */
interface SliderPreviewInterface
{
    /**
     * Keep a draft
     *
     * @param SliderInterface $slider one without an id is not saved yet
     * @param string|null $replacing the token of the draft this one takes the place of
     * @return string the token of the draft
     * @throws \RuntimeException when the draft is not kept
     */
    public function keep(SliderInterface $slider, ?string $replacing = null): string;

    /**
     * Get the address of the page that draws a slider, without a draft
     *
     * It draws the slider as it is saved, also when it is switched off.
     *
     * @param int $sliderId 0 is one that is not saved yet, and shows something only with a draft
     * @param int $storeId
     * @param string $editorOrigin the only origin that may show the page in a frame
     * @param int $customerGroupId 0 for a guest
     * @param string $day `Y-m-d`, in the calendar of the store view
     * @param int $startsAt the shown item to begin with, counted from 1
     * @param bool $withExamples whether example items stand in when own items are the source and there are none; such
     *     an address is for choosing a type, so it draws the slider alone, without the header of the shop
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException when the store view is unknown
     * @throws \InvalidArgumentException when no visit can have such a group or day
     */
    public function addressOf(
        int $sliderId,
        int $storeId,
        string $editorOrigin,
        int $customerGroupId,
        string $day,
        int $startsAt = 1,
        bool $withExamples = false
    ): string;

    /**
     * Get the same address with a draft in it
     *
     * @param string $address what `addressOf()` answered
     * @param string $token what `keep()` answered
     * @return string
     */
    public function withDraft(string $address, string $token): string;
}
