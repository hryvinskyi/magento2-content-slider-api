<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

use Hryvinskyi\ContentProvider\Api\Data\ItemListInterface;
use Hryvinskyi\ContentProvider\Api\Data\MappedItemInterface;

/**
 * What the source of a slider answered
 *
 * @api
 */
interface SourceAnswerInterface
{
    /**
     * Get the items with their fields filled as the slider says
     *
     * @return list<MappedItemInterface>
     */
    public function getItems(): array;

    /**
     * Get the list as the source gave it, with its cache tags, its next change and what it left out
     *
     * @return ItemListInterface
     */
    public function getFound(): ItemListInterface;
}
