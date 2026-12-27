<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Config;

/**
 * How pictures are cut and written, for the whole shop
 *
 * @api
 */
interface PicturesInterface
{
    public const XML_PATH_FORMATS = 'hryvinskyi_content_slider/pictures/formats';
    public const XML_PATH_AVIF_QUALITY = 'hryvinskyi_content_slider/pictures/avif_quality';
    public const XML_PATH_WEBP_QUALITY = 'hryvinskyi_content_slider/pictures/webp_quality';
    public const XML_PATH_UNSAVED = 'hryvinskyi_content_slider/pictures/unsaved';

    /** AVIF, WebP and the original format */
    public const FORMATS_AVIF = 'avif';
    /** WebP and the original format */
    public const FORMATS_WEBP = 'webp';
    /** The original format only */
    public const FORMATS_ORIGINAL = 'original';

    /** Pictures of folders and products are cut in the background */
    public const UNSAVED_BACKGROUND = 'background';
    /** Pictures of folders and products are cut when they are first shown */
    public const UNSAVED_SHOWN = 'shown';

    /**
     * Get the formats a cut is written in beside the original's own
     *
     * @return array<string,int> the quality from 1 to 100 by the code of the format, the first choice first
     */
    public function getQualities(): array;

    /**
     * Whether pictures that change without a save, those of folders and products, are cut in the background
     *
     * @return bool false when they are cut the first time a page shows them
     */
    public function areCutInBackground(): bool;
}
