<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * How the items of a slider stand
 *
 * @api
 */
enum ItemLayout: string
{
    /** One item is in view at a time */
    case One = 'one';

    /** Several items stand in a row that moves */
    case Row = 'row';

    /** Every item is in view, and each turns its own pictures */
    case Grid = 'grid';
}
