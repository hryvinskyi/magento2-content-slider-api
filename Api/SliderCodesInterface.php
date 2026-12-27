<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

/**
 * The codes sliders are named by
 *
 * @api
 */
interface SliderCodesInterface
{
    /**
     * Make the code of a name: Latin lower-case letters and digits with single dashes between them
     *
     * @param string $name
     * @return string '' when the name holds nothing a code can be made of
     */
    public function fromName(string $name): string;

    /**
     * Whether no slider has a code
     *
     * @param string $code
     * @return bool
     */
    public function isFree(string $code): bool;
}
