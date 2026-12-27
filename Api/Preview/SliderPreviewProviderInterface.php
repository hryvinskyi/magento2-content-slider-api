<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Preview;

/**
 * Tells whether this shop can show a slider before it is saved
 *
 * @api
 */
interface SliderPreviewProviderInterface
{
    /**
     * Get the preview
     *
     * @return SliderPreviewInterface|null null when no module of this shop draws sliders on the storefront
     */
    public function get(): ?SliderPreviewInterface;
}
