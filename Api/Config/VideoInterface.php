<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Config;

/**
 * How videos of other hosts are treated
 *
 * @api
 */
interface VideoInterface
{
    public const XML_PATH_ASK = 'hryvinskyi_content_slider/video/ask';
    public const XML_PATH_NO_COOKIE = 'hryvinskyi_content_slider/video/no_cookie';
    public const XML_PATH_YOUTUBE_KEY = 'hryvinskyi_content_slider/video/youtube_key';

    /**
     * Get what the shop chose about asking a visitor before such a video plays; set for a website
     *
     * The choices belong to the package that asks.
     *
     * @param int $storeId
     * @return string '' when nothing was chosen, so the package's own default holds
     */
    public function getAsking(int $storeId): string;

    /**
     * Whether a video of YouTube comes from its address without cookies; set for a website
     *
     * @param int $storeId
     * @return bool
     */
    public function usesNoCookieAddress(int $storeId): bool;

    /**
     * Get the key of YouTube's interface, by which an editor learns how long a video is
     *
     * @return string '' without one
     */
    public function getYouTubeKey(): string;
}
