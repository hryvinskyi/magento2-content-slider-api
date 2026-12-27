# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-27

### Added
- `Api\Data\SliderInterface` with its items, texts by store view, kept settings, own fields, places and dates.
- `SliderRepositoryInterface`, `SliderDocumentInterface`, `SliderListInterface`, `SliderActionsInterface` and
  `SliderPicturesInterface`.
- `SliderSavesInterface`: a save under the id of a request, whose end can be asked for when the answer was lost.
- `SliderRuleInterface`: what has to be so for a slider to be saved. A module adds its own.
- `DisplayTypeInterface`, `LinkTargetInterface` and `CheckInterface`: what a module adds a type, a kind of link and a
  check with. `TypeSettingsInterface`, `LinkTargetsInterface` and `SliderChecksInterface` read them.
- `PictureFactsInterface`: what the checks need to know of pictures.
- `TextCleanerInterface` and `AddressRuleInterface`, for a save and for a page.
- `PlaceInterface` and `PlacePoolInterface`: the places a slider can stand in, with their names by themselves and
  inside a sentence. A module adds its own.
- `SliderChoiceInterface`, `ShownItemsInterface` and `PlaceStandingsInterface`: what a visitor sees, and why not.
- `SliderSourceInterface`: the items of a slider that takes them from a source, for a visitor or for a preview.
- `SliderTagsInterface` and `ChangeWatchInterface`: the cache of a page with a slider, with a place, or with the name
  of a slider that is not there.
- `TagCleanerInterface` and `VisitorsInterface`: clean cache tags at once, and go over everybody a page is built for.
- `SliderUsesInterface`, `SliderRowsInterface` and `SliderLookInterface`: where sliders are used, and what is told of
  them.
- `Api\Preview`: a slider as the storefront would draw it, before it is saved. The module that draws sliders brings it.
- `Api\Theme`: how a family of themes loads the script of a slider, and which way fits a store view. A module adds its
  own.
- `Api\Config`: the settings of the shop, an interface for each group.
- `SliderCutsInterface`: cut the pictures of a slider after a save. The module that draws sliders brings it.
- `frontend/preview-protocol`: what the preview of a slider and its editor say to each other.
