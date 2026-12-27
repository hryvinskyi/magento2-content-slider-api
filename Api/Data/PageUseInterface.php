<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * A CMS page or block whose text names a slider
 *
 * @api
 */
interface PageUseInterface
{
    /**
     * Get whether it is a page or a block
     *
     * @return PageKind
     */
    public function getKind(): PageKind;

    /**
     * Get its id among those of its kind
     *
     * @return int
     */
    public function getEntityId(): int;

    /**
     * Get its title
     *
     * @return string
     */
    public function getTitle(): string;
}
