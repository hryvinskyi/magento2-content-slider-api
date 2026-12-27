# Content slider contracts for Magento 2

What a slider is, and what a module can ask of the sliders of a shop. A slider holds items, or takes them from a source of content, and is shown by a type such as a slideshow or a grid. The package brings interfaces and exceptions only; `hryvinskyi/magento2-content-slider` implements them.

## Requirements

- PHP 8.1 to 8.5.
- `hryvinskyi/magento2-carousel` 1.0 or later, for the engines that move items and the screens.
- `hryvinskyi/magento2-content-provider` 1.0 or later, for the sources of items and their mapping.
- `hryvinskyi/magento2-ui-form-elements` 1.5 or later, for the position of the words on a picture.

## Installation

If your module only needs the published contracts, require `hryvinskyi/magento2-content-slider-api` in its Composer manifest. To install the API module on its own, run this from the Magento root as the filesystem owner.

```bash
composer require hryvinskyi/magento2-content-slider-api:"^1.0"
bin/magento module:enable Hryvinskyi_Icons Hryvinskyi_AdminUi Hryvinskyi_Base Hryvinskyi_HeadTagManager \
  Hryvinskyi_ThemeAssets Hryvinskyi_UiFormElements Hryvinskyi_Carousel Hryvinskyi_ContentProvider Hryvinskyi_ContentSliderApi
bin/magento setup:upgrade
bin/magento setup:di:compile  # production mode only
bin/magento cache:flush
```

## Contracts

| Interface | What it is for |
|---|---|
| `SliderRepositoryInterface` | reads a slider by its id or code; saves one, and refuses with every problem at once |
| `SliderSavesInterface` | saves a slider under the id of a request, and tells by that id how the save ended |
| `SliderDocumentInterface` | the JSON form of a whole slider, read strictly |
| `SliderListInterface` | every slider of the shop; the order of the sliders in a place |
| `SliderActionsInterface` | duplicates, switches and deletes |
| `SliderPicturesInterface` | which items name a file and which sliders take a folder; gives both a new address |
| `SliderCodesInterface` | the code a name gives |
| `SliderRuleInterface`, `ProblemFactoryInterface` | a rule that a slider has to follow to be saved |
| `TextCleanerInterface`, `AddressRuleInterface` | the HTML a text may have and the addresses a link may lead to |
| `DisplayTypeInterface`, `DisplayTypePoolInterface` | a way to show items, and all of them |
| `TypeSettingsInterface` | the settings of a type for an engine; the values of a slider |
| `LinkTargetInterface`, `LinkTargetsInterface` | a kind of thing an item leads to; where links lead in a store view |
| `CheckInterface`, `SliderChecksInterface` | something to tell a person who edits a slider; all of it, warnings first |
| `PictureFactsInterface` | what the checks need to know of pictures |
| `PlaceInterface`, `PlacePoolInterface` | a place a slider can stand in, and all of them |
| `SliderChoiceInterface`, `ShownItemsInterface` | the slider a visitor sees in a place or by its code, and its items on a day |
| `SliderSourceInterface` | the items of a slider that takes them from a source of content |
| `PlaceStandingsInterface` | whether each slider of a place is shown, or why not |
| `SliderTagsInterface`, `ChangeWatchInterface` | the cache tags of a printed slider, and when they are cleaned |
| `TagCleanerInterface` | cleans cache tags at once, in the block cache and the page cache |
| `VisitorsInterface` | every store view with every customer group, for a job that prepares what each of them sees |
| `SliderUsesInterface` | the CMS pages and blocks that name a slider |
| `SliderRowsInterface`, `SliderLookInterface` | the sliders as a list tells them; what changes when one is deleted |
| `ThemeConnectionInterface`, `ThemeConnectionsInterface` | a way a family of themes loads the script of a slider, and the one that fits a store view |
| `Api/Preview/*` | shows a slider before it is saved, when a module of the shop draws sliders on the storefront |
| `Api/Config/*` | the settings of the shop, a group each |

## Save a slider

```php
$slider = $this->documents->read($json);                    // InvalidDocumentException names the member at fault
try {
    $saved = $this->sliders->save($slider, 'olena');
} catch (SliderRefusedException $refusal) {
    $refusal->getProblems();                                // each with its field, its item and its sentence
} catch (SliderChangedException $refusal) {
    $refusal->getChange();                                  // who saved it meanwhile, and when
}
```

- A slider with the id `0` is new, and gets its code from its name. A later save never changes the code.
- `revision` is the one the person opened. A save with another one is refused.
- A place in `orders` carries the order the person saw and the order they want. `0` stands for a slider that has no id yet.
- The settings of every type and source a slider ever had stay in it, also when the module of one is not installed.

## Add a rule

Implement `SliderRuleInterface` and register it in the **global** `etc/di.xml`. An area `di.xml` that names `rules` replaces the whole list in that area.

```xml
<type name="Hryvinskyi\ContentSlider\Model\Rule\SliderRules">
    <arguments>
        <argument name="rules" xsi:type="array">
            <item name="vendor_rule" xsi:type="object">Vendor\Module\Model\SliderRule</item>
        </argument>
    </arguments>
</type>
```

## Add a type, a kind of link, a check or a theme connection

They are registered the same way, in the global `etc/di.xml`:

| Implement | Class | Argument |
|---|---|---|
| `DisplayTypeInterface` | `Hryvinskyi\ContentSlider\Model\Type\DisplayTypePool` | `types` |
| `LinkTargetInterface` | `Hryvinskyi\ContentSlider\Model\Link\LinkTargets` | `kinds` |
| `CheckInterface` | `Hryvinskyi\ContentSlider\Model\Check\SliderChecks` | `checks` |
| `ThemeConnectionInterface` | `Hryvinskyi\ContentSlider\Model\Theme\ThemeConnections` | `connections` |

- A kind of link reads many targets at once and answers with one for each, in the same order. `LinkedTargetFactoryInterface` creates the answers. Give each the cache tag of the thing asked for, also when it is hidden or gone: a page without the link learns by it that the link is back.
- A check gives its results through `CheckResultFactoryInterface`, and an empty list when it has nothing to say. It never refuses a save; a `SliderRuleInterface` does.
- The first theme connection that fits a store view is taken. Give the entry of a narrower family of themes a lower `sortOrder` than the wider one has.
- `PictureFactsInterface` has one implementation. A module that knows the pictures gives its own by a `preference`.

## Add a place

A place is an item of the pool in the global `etc/di.xml`. The key of the item is the code of the place.

```xml
<virtualType name="VendorModuleBlogTop" type="Hryvinskyi\ContentSlider\Model\Place\Place">
    <arguments>
        <argument name="code" xsi:type="string">blog_top</argument>
        <argument name="pageName" xsi:type="string">Blog</argument>
        <argument name="positionName" xsi:type="string">At the top</argument>
        <argument name="whereInSentence" xsi:type="string">at the top of the blog</argument>
        <argument name="pageInSentence" xsi:type="string">the blog</argument>
        <argument name="icon" xsi:type="string">article</argument>
        <argument name="sortOrder" xsi:type="number">80</argument>
    </arguments>
</virtualType>
<type name="Hryvinskyi\ContentSlider\Model\Place\PlacePool">
    <arguments>
        <argument name="places" xsi:type="array">
            <item name="blog_top" xsi:type="object">VendorModuleBlogTop</item>
        </argument>
    </arguments>
</type>
```

The two arguments with `InSentence` are the place inside a sentence: “It stands **at the top of the blog**. **The blog** shows nothing there any more.” Without them the names of the page and the position stand there in quotes. All the texts are translated when they are asked for.

The names are translated when they are read, so put them into the `i18n` files of the module.

## Print a slider

```php
$choice = $this->choice->forPlace('blog_top', $storeId, $customerGroupId);
$named = [$this->tags->ofPlace('blog_top')];                 // also when the place is empty
$slider = $choice->getSlider();
if ($slider !== null) {
    $named[] = $this->tags->ofSlider($slider->getId());
    $answer = $this->source->ask($slider, $storeId, $customerGroupId, $choice->getDay());
    $items = $answer === null
        ? $this->items->of($slider, $choice->getDay())       // own items, and none when the source is not installed
        : $answer->getItems();
}
$moments = array_filter([$choice->getNextChange(), ($answer ?? null)?->getFound()->getNextChange()]);
if ($moments !== []) {
    $this->watch->watch($named, min($moments));
}
```

- Give the page every tag in `$named`, `SliderTagsInterface::ofSettings()`, those of `$answer->getFound()->getCacheTags()`, and `getCacheTags()` of every link that was read. An empty place without its tag stays empty until the page cache expires.
- Watch only the tags in `$named`. The others are on pages without this slider too.
- Carry `ofSettings()` also when sliders are switched off for the store view. Carry `ofMissing()` when a page names a code no slider has: it is cleaned when a slider is made.
- `SliderSourceInterface::ask()` throws what the source throws. Whoever prints decides what the page does then. A page that goes on without the slider watches a moment soon, or it stays without it until the page cache expires.
- The choice does not look at the setting that switches sliders off for a website. Whoever prints asks `Api\Config\GeneralInterface`.

## License

MIT
