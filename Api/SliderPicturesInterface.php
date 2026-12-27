<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\FolderUseInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\PictureUseInterface;
use Hryvinskyi\ContentSliderApi\Api\Exception\SliderChangedException;

/**
 * Which sliders name a file of the media directory or take a folder of it, and how they follow a new address
 *
 * A change raises the revision of a slider, so an editor that is open does not write the old address back. It joins a
 * transaction that is open. Which setting of a source is a folder is known only while the source is installed.
 *
 * @api
 */
interface SliderPicturesInterface
{
    /**
     * Get the items that name a file
     *
     * @param list<string>|null $paths from the media directory; null for every file an item names
     * @return list<PictureUseInterface>
     */
    public function getUses(?array $paths = null): array;

    /**
     * Get the sliders that take a folder, or a folder inside it
     *
     * @param string $folder path from the media directory
     * @return list<FolderUseInterface> those whose source is only kept among them
     */
    public function getTakers(string $folder): array;

    /**
     * Give files their new addresses wherever an item names them
     *
     * @param array<string,string> $addresses the new path by the old one
     * @param string $person who does it
     * @return list<int> the ids of the sliders that changed
     * @throws SliderChangedException when a slider was changed at the same moment
     */
    public function changeAddresses(array $addresses, string $person): array;

    /**
     * Give a folder its new address wherever a source takes it or a folder inside it, also a source that is only kept
     *
     * @param string $from
     * @param string $to
     * @param string $person
     * @return list<int> the ids of the sliders that changed
     * @throws SliderChangedException when a slider was changed at the same moment
     */
    public function changeFolder(string $from, string $to, string $person): array;
}
