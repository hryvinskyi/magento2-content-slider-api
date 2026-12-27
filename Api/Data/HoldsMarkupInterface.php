<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * Something with texts that may hold simple HTML: the text of an item and its own fields of the kind `long`
 *
 * Every other text of a slider is plain and is escaped where it is printed.
 *
 * @api
 */
interface HoldsMarkupInterface
{
    /**
     * Get these texts
     *
     * @return list<string> those of every store view, none empty
     */
    public function getMarkupTexts(): array;

    /**
     * Get the same with each of these texts written anew
     *
     * @param \Closure(string):string $change
     * @return static
     */
    public function withMarkupTexts(\Closure $change): static;
}
