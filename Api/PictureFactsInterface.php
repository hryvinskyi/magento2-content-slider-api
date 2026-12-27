<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\CheckSubjectInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\SliderItemInterface;

/**
 * What is measured on pictures for the checks
 *
 * The module that draws sliders knows how it cuts pictures, so it puts its own implementation in place of this
 * preference. Without one nothing is known, and the checks that need a number are not there.
 *
 * @api
 */
interface PictureFactsInterface
{
    /**
     * Get the width of a picture as it was uploaded
     *
     * @param string $path from the media directory
     * @return int|null in pixels; null when it is not known
     */
    public function getWidth(string $path): ?int;

    /**
     * Get the light of the part of an item's picture that stands under its text, without the shade
     *
     * @param CheckSubjectInterface $subject
     * @param SliderItemInterface $item
     * @return array{darkest: float, brightest: float}|null the relative luminance, from 0 to 1, of the darkest and of
     *     the brightest tenth of the part; null when it is not known
     */
    public function getLightUnderText(CheckSubjectInterface $subject, SliderItemInterface $item): ?array;

    /**
     * Get how much a visitor loads for some of the pictures, as the slider shows them on the screen
     *
     * @param CheckSubjectInterface $subject
     * @param non-empty-list<string> $paths from the media directory
     * @return int|null in bytes, an estimate while the pictures are not cut yet; null when it is not known
     */
    public function getWeight(CheckSubjectInterface $subject, array $paths): ?int;
}
