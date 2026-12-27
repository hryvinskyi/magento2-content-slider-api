<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\SliderInterface;
use Hryvinskyi\ContentSliderApi\Api\Exception\InvalidDocumentException;

/**
 * The one JSON form of a whole slider: an editor sends it, a preview keeps it, an import writes through it
 *
 * Every member is always there. A day is `Y-m-d`, a file a path from the media directory without a slash in front.
 *
 *     {"id": 12, "revision": 3, "name": "Home hero", "code": "home-hero", "on": true, "from": null, "until": null,
 *      "stores": null, "groups": null, "heading": TEXT, "label": TEXT,
 *      "source": "custom", "sources": [{"code": "...", "settings": {}, "mapping": null}],
 *      "type": "slideshow", "types": [{"code": "...", "settings": {}}],
 *      "fields": [{"key": "limited", "name": "Limited edition", "kind": "switch"}], "items": [ITEM],
 *      "places": ["..."], "orders": [{"place": "...", "seen": [12, 7], "wanted": [7, 12]}],
 *      "css_class": "", "css": ""}
 *
 * TEXT is `{"shared": "...", "own": [{"store": 2, "text": "..."}]}`; a store view without a row follows the shared one.
 *
 * ITEM is `{"id": 5, "shown": true, "title": TEXT, "text": TEXT, "badge": TEXT, "button": TEXT,
 *     "link": {"kind": "address", "target": "..."}, "new_tab": false, "tags": [],
 *     "picture": {"path": "...", "point": {"x": 50, "y": 50}, "shows": "", "tablet": null, "phone": null},
 *     "pictures": [], "video": {"address": "...", "plays": "press", "still": null},
 *     "look": {"position": null, "colour": null, "shade": null, "strength": null},
 *     "from": null, "until": null, "values": [{"key": "limited", "value": true}]}`;
 * `link`, `picture` and `video` may be null, and `plays` is `press` or `itself`.
 *
 * A new slider and a new item have the id 0. `stores` and `groups` are null for all of them. `mapping` has the form of
 * `FieldMappingFormInterface`, or is null for the usual one. `orders` holds only the places whose order changes, with 0
 * for a new slider in `wanted`.
 *
 * @api
 */
interface SliderDocumentInterface
{
    /**
     * Read a document
     *
     * It is read strictly: a member that is absent, unknown or of another form is refused, since guessing would lose
     * what a person wrote. A slider that breaks a rule is read, for a preview draws it before it can be saved.
     *
     * @param string $document
     * @return SliderInterface
     * @throws InvalidDocumentException
     */
    public function read(string $document): SliderInterface;

    /**
     * Write a document
     *
     * @param SliderInterface $slider
     * @return string
     */
    public function write(SliderInterface $slider): string;
}
