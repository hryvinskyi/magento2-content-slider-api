<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * What a field of a slider's own holds
 *
 * @api
 */
enum OwnFieldKind: string
{
    /** One line of plain text: a string */
    case Text = 'text';

    /** A text that may hold simple HTML: a string */
    case Long = 'long';

    /** Yes or no: a bool */
    case Switch = 'switch';

    /** A picture: its path from the media directory, '' for none */
    case Picture = 'picture';

    /** Words: a list of strings */
    case Tags = 'tags';
}
