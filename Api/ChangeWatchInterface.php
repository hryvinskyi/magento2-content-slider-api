<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

/**
 * Has what is cached dropped at a moment that is known beforehand
 *
 * A page in the page cache does not live by the life of its blocks. So whoever prints something that changes by a date
 * says so here, and a job of every minute drops the blocks and pages with the tags when the moment has come.
 *
 * @api
 */
interface ChangeWatchInterface
{
    /**
     * Drop what has one of the tags when a moment has come
     *
     * The same tags and moment can be told any number of times. It never fails: what could not be kept is logged.
     *
     * @param list<string> $tags
     * @param int $moment in seconds of Unix time
     * @return void
     */
    public function watch(array $tags, int $moment): void;
}
