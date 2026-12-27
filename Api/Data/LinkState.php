<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * What became of the thing a link leads to, in one store view
 *
 * @api
 */
enum LinkState: string
{
    /** A visitor can open it */
    case Open = 'open';

    /** It is there, and a visitor of the store view cannot open it: it is switched off, or belongs elsewhere */
    case Hidden = 'hidden';

    /** It is not there any more, or it is nothing a link may lead to */
    case Gone = 'gone';
}
