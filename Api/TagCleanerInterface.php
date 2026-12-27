<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

/**
 * Drops what the shop keeps ready: cached blocks and cached pages
 *
 * @api
 */
interface TagCleanerInterface
{
    /**
     * Drop every block and page that has one of the tags; without a tag nothing is dropped
     *
     * @param list<string> $tags
     * @return void
     */
    public function clean(array $tags): void;
}
