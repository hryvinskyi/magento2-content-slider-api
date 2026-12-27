<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Theme;

/**
 * The connections the installed modules registered
 *
 * @api
 */
interface ThemeConnectionsInterface
{
    /**
     * Get the description of the connection that fits the theme of a store view
     *
     * The first one that fits is taken, in the order the connections are registered in.
     *
     * @param int $storeId
     * @return string|null translated; null when none fits, and a slider there is a row that scrolls without a script
     */
    public function describe(int $storeId): ?string;
}
