<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Theme;

/**
 * A way to load the script of a slider that the themes of one family have
 *
 * A module that brings such a way registers its connection, so that a person can be told in which store views sliders
 * have their script.
 *
 * @api
 */
interface ThemeConnectionInterface
{
    /**
     * Whether sliders work by this connection in the theme of a store view
     *
     * @param int $storeId
     * @return bool
     */
    public function fits(int $storeId): bool;

    /**
     * Get what it is, for the middle of a sentence, such as "a Luma-based theme, connected with a RequireJS module"
     *
     * @return string translated
     */
    public function getDescription(): string;
}
