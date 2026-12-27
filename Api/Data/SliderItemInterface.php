<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * One of a slider's own items
 *
 * Title, text, badge and button may differ by store view; everything else is shared. The text may hold simple HTML,
 * which `TextCleanerInterface` cleans once more before it is printed. The other three are plain text and are escaped.
 * A directive (`{{...}}`) in any of them is printed as text and never run.
 *
 * @api
 */
interface SliderItemInterface extends NamesFilesInterface, HoldsMarkupInterface
{
    /**
     * Get the id
     *
     * @return int 0 for an item that was never saved
     */
    public function getId(): int;

    /**
     * Whether the item is shown at all
     *
     * @return bool
     */
    public function isShown(): bool;

    /**
     * Get the title
     *
     * @return StoreTextInterface
     */
    public function getTitle(): StoreTextInterface;

    /**
     * Get the text
     *
     * @return StoreTextInterface
     */
    public function getText(): StoreTextInterface;

    /**
     * Get the badge
     *
     * @return StoreTextInterface
     */
    public function getBadge(): StoreTextInterface;

    /**
     * Get the words of the button; an item without them has none
     *
     * @return StoreTextInterface
     */
    public function getButton(): StoreTextInterface;

    /**
     * Get where the item leads
     *
     * @return ItemLinkInterface|null null when it leads nowhere
     */
    public function getLink(): ?ItemLinkInterface;

    /**
     * Whether the link opens in a new tab
     *
     * @return bool
     */
    public function opensNewTab(): bool;

    /**
     * Get the words a visitor can filter by
     *
     * @return list<string>
     */
    public function getTags(): array;

    /**
     * Get the picture
     *
     * @return ItemPictureInterface|null
     */
    public function getPicture(): ?ItemPictureInterface;

    /**
     * Get more pictures, which turn inside the item where a type shows them
     *
     * @return list<string> paths from the media directory
     */
    public function getMorePictures(): array;

    /**
     * Get the video
     *
     * @return ItemVideoInterface|null
     */
    public function getVideo(): ?ItemVideoInterface;

    /**
     * Get what the item has of a look of its own
     *
     * @return ItemLookInterface
     */
    public function getLook(): ItemLookInterface;

    /**
     * Get the days the item is shown on
     *
     * @return PeriodInterface
     */
    public function getPeriod(): PeriodInterface;

    /**
     * Get the values of the fields the slider added
     *
     * @return list<OwnValueInterface> a field without a value is absent
     */
    public function getOwnValues(): array;

    /**
     * Get the same item as one that was never saved
     *
     * @return SliderItemInterface
     */
    public function copy(): SliderItemInterface;
}
