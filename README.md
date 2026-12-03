# tt_news

TYPO3 Extension - News

Website news with front page teasers and article handling inside.

## Documentation

**Using TYPO3 v14?** The [v14 guide](Documentation/Guide-v14.md) walks you through installation, publishing your first article, and setting up list and detail pages.

The historical documents are available in full, with their original screenshots and examples.

| [Original tt_news manual](Documentation/Manual.md) | [Original tt_news 3.0 changes](Documentation/Changes-3.0.md) |
| --- | --- |
| [![Open the original tt_news manual](Documentation/Original/manual-images/thumbnail.png)](Documentation/Manual.md) | [![Open the original 3.0 supplement](Documentation/Original/changes-images/thumbnail.png)](Documentation/Changes-3.0.md) |

### AKA: **"the generic record handler"**

#### Version 14.0.0

This tt_news version is only compatible with TYPO3 v14.

See commit history for changes. There are breaking changes! Feel free to test and contribute.

#### Version 13.0.0

This tt_news version is only compatible with TYPO3 v13.

See commit history for changes. There are breaking changes! Feel free to test and contribute.

#### Version 12.0.0

This tt_news version is only compatible with TYPO3 v12.

See commit history for changes. There are breaking changes! Feel free to test and contribute.

#### Version 11.0.0

This tt_news version is compatible with TYPO3 v10 and v11.

The Backend Module "News Admin" has been dropped in TYPO3 v11

#### Version 10.1.0

NEW in 10.1: Added support to use Fluid Templating (example Templates included)

set `plugin.tt_news.useFluidRendering=1` in constants or setup to activate it.


#### Version 10.0.0

This tt_news version is compatible with TYPO3 v9 and v10.

Comes with tons of fixes, slug handling and [Routing Example](https://github.com/rupertgermann/tt_news/blob/master/Configuration/Routing/config.yaml)

Includes several new upgrade wizards:

* migrate news images to FAL (finally ;-) )
* migrate news files to FAL
* migrate news category images to FAL
* populate slug field

Thanks to all contributers for patches, PRs and testing.


## TYPO3 Extension Repository

[https://typo3.org/extensions/repository/view/tt_news](https://typo3.org/extensions/repository/view/tt_news)



## Composer

[https://packagist.org/packages/rupertgermann/tt_news](https://packagist.org/packages/rupertgermann/tt_news)

    composer require rupertgermann/tt_news

## Compatibility

branch master requires TYPO3 14.3 LTS.

For tt_news for older TYPO3 versions take a look at [https://github.com/rupertgermann/tt_news/releases](https://github.com/rupertgermann/tt_news/releases)

