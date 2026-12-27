<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

/**
 * Leaves simple HTML in a text and takes everything else out
 *
 * Paragraphs, lists, emphasis, headings and links stay. Scripts, styles, frames, forms and embedded things go with what
 * is in them, and so do event handlers, inline styles and links of a scheme `AddressRuleInterface` does not allow. A
 * text without markup comes back as it is. Cleaning a clean text changes nothing.
 *
 * @api
 */
interface TextCleanerInterface
{
    /**
     * Clean a text; done on every save, and once more before it is printed
     *
     * @param string $html
     * @return string
     */
    public function clean(string $html): string;

    /**
     * Take all markup out of a text and keep its words
     *
     * @param string $html
     * @return string still to be printed as HTML: a sign that would begin a tag is an entity
     */
    public function withoutMarkup(string $html): string;
}
