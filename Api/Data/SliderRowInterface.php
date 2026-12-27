<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * What a list of sliders says of one of them, on a day
 *
 * @api
 */
interface SliderRowInterface
{
    /**
     * Get the slider
     *
     * @return SliderInterface
     */
    public function getSlider(): SliderInterface;

    /**
     * Get how it stands by itself, wherever it is
     *
     * @return StandingState `Shown`, `Off`, `Waits` or `Over`
     */
    public function getState(): StandingState;

    /**
     * Get the day the state speaks of
     *
     * @return string|null `Y-m-d`: the first day of one that waits, the first day without one that is over; else null
     */
    public function getStateDay(): ?string;

    /**
     * Whether it counts as shown to visitors: on, in its days, and in a place or named in a page
     *
     * @return bool
     */
    public function isShownToVisitors(): bool;

    /**
     * Get the pictures that stand for it
     *
     * @return list<ItemPictureInterface> two at most
     */
    public function getPictures(): array;

    /**
     * Get how many items it has: all of its own ones, or those its source gives now
     *
     * @return int|null null when the source could not be asked
     */
    public function getItemCount(): ?int;

    /**
     * Get the first days of its own items that wait for them
     *
     * @return list<string> `Y-m-d`, one for each such item, the soonest first
     */
    public function getWaitingDays(): array;

    /**
     * Get the places it stands in
     *
     * @return list<PlacedInterface> in the order of the places; those nobody offers any more come last
     */
    public function getPlaces(): array;

    /**
     * Get the CMS pages and blocks that name it
     *
     * @return list<PageUseInterface>
     */
    public function getPages(): array;
}
