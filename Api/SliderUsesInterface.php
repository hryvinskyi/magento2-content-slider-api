<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\PageUseInterface;

/**
 * Tells which CMS pages and blocks name a slider
 *
 * A text names a slider by the directive `{{content_slider id="…"}}`, or by a widget of any type that has the
 * parameter of this name.
 *
 * @api
 */
interface SliderUsesInterface
{
    /**
     * The parameter by which a widget is given the code of a slider
     */
    public const WIDGET_PARAMETER = 'content_slider';

    /**
     * Get the pages and blocks of every slider that some name
     *
     * @return array<string,list<PageUseInterface>> by the code of the slider, each by the title
     */
    public function getAll(): array;

    /**
     * Get the pages and blocks that name a slider
     *
     * @param string $code
     * @return list<PageUseInterface> by the title
     */
    public function ofSlider(string $code): array;
}
