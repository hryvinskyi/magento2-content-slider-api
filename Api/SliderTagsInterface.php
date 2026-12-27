<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

/**
 * Names the cache tags under which a slider and a place are printed
 *
 * Whatever a slider can change on a page carries its tag there. That holds for a place with nothing in it, and for a
 * slider that a page names and does not show now: they can come later. Every page with a place or a named slider
 * carries the tag of the settings too.
 *
 * @api
 */
interface SliderTagsInterface
{
    /**
     * Get the tag of a slider
     *
     * @param int $sliderId
     * @return string
     */
    public function ofSlider(int $sliderId): string;

    /**
     * Get the tag of a place
     *
     * @param string $place
     * @return string
     */
    public function ofPlace(string $place): string;

    /**
     * Get the tag of the settings all sliders share
     *
     * A page carries it also while sliders are switched off for its store view.
     *
     * @return string
     */
    public function ofSettings(): string;

    /**
     * Get the tag of a page that names a slider which is not there
     *
     * It is one tag for all names. It is cleaned when a slider is made, whatever its code.
     *
     * @return string
     */
    public function ofMissing(): string;
}
