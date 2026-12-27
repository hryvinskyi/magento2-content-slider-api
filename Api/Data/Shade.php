<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * The part of a picture that has a shade over it
 *
 * @api
 */
enum Shade: string
{
    case None = 'none';

    /** Under the text, fading out from it */
    case Gradient = 'gradient';

    /** All of the picture */
    case Full = 'full';
}
