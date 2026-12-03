# Integrating tt_news into a site

These examples assume that the site includes **News Settings**. They use page 101 for the news list, page 102 for article details and folder 100 for records. Substitute your own UIDs. Put TypoScript **constants** and **setup** in their respective sections. Page TSconfig and site YAML have separate examples below. For the editor's workflow and the full settings reference, see the [v14 guide](Guide-v14.md) and [configuration reference](Configuration.md).

## Set the list and detail destinations

Set the following **constants** once for a site with a shared news folder and a dedicated detail page. Put a `LIST` element on page 101 and a `SINGLE` element on page 102.

```typoscript
plugin.tt_news {
    pid_list = 100
    recursive = 0
    singlePid = 102
    backPid = 101
    archiveTypoLink.parameter = 101
}
```

With the default `dontUseBackPid = 1`, links from different lists can share one article URL. The back link on the detail page leads to page 101. The following destinations serve different purposes.

| Link | How the destination is chosen |
| --- | --- |
| Article title, teaser or image inside the marker subpart `LINK_ITEM` | `singlePid` for standard articles. With `useSPidFromCategory = 1`, a detail page on the first category can override it. |
| News record of type “Link to internal page” or “Link to external URL” | The record's `page` or `ext_url` goes through `pageTypoLink`. |
| Category text or image | Mode 2 uses the category shortcut. Mode 3 selects the category on `catSelectorTargetPid` or on the current page. |
| Archive menu period or “go to archive” link | `archiveTypoLink.parameter`. Put a list that accepts the chosen archive period on the target page. |
| Search form | `searchPid`, when set. Put a `SEARCH` element on the results page. |

### Put the latest three headlines in a sidebar

Copy the configured plugin in **setup**, then render that object from the sidebar of your site package's Fluid page template.

```typoscript
lib.newsLatest < plugin.tt_news
lib.newsLatest {
    code = LATEST
    latestLimit = 3
    catImageMode = 0
    catTextMode = 0
}
```

```html
<aside><f:cObject typoscriptObjectPath="lib.newsLatest" /></aside>
```

The main setup enables `excludeAlreadyDisplayedNews`. A list rendered after the sidebar can therefore skip articles already shown there. Set `excludeAlreadyDisplayedNews = 0` on the **later** list if both should include the same articles.

### Offer a category selector

Place a `CATMENU` element above the list or on a separate landing page. In **setup**, point its links to the list and choose the folders that contain category records. Here folder 45 contains the categories, while folder 100 still contains the articles.

```typoscript
plugin.tt_news {
    catSelectorTargetPid = 101
    displayCatMenu {
        mode = nestedWraps
        catPidList = 45
        recursive = 0
    }
}
```

Clicking a category selects it through `tx_ttnews[cat]`. To offer the same action on the category label beneath a teaser, set `plugin.tt_news.catTextMode = 3`. A starting point selected on the menu content element can override the folder in setup.

### Put the list and details on one page

For a page template that renders the news area directly, the plugin's `code` supports `stdWrap`. Use the presence of the article UID to switch views. In this example both generated article links and the back link point to page 101.

```typoscript
lib.newsOnOnePage < plugin.tt_news
lib.newsOnOnePage {
    singlePid = 101
    backPid = 101
    code = LIST
    code.override = SINGLE
    code.override.if.isTrue.data = GP:tx_ttnews|tt_news
}
```

Render `<f:cObject typoscriptObjectPath="lib.newsOnOnePage" />` in the page template. If you also place an editor-configured tt_news element there, it renders a second plugin. On content elements the **What to display** field takes precedence over `code`.

### Open a detail page on the newest article by default

A plain `SINGLE` view needs an article UID. To display the newest standard article when someone opens a particular detail page directly, supply a default plugin parameter in the **setup for that page**. Explicit article links override the default. This independent query uses the folder specified under `pidInList`.

```typoscript
plugin.tt_news._DEFAULT_PI_VARS.tt_news.stdWrap.cObject = CONTENT
plugin.tt_news._DEFAULT_PI_VARS.tt_news.stdWrap.cObject {
    table = tt_news
    select {
        pidInList = 100
        where = type=0
        orderBy = datetime DESC, uid DESC
        max = 1
    }
    renderObj = TEXT
    renderObj.field = uid
}
```

For a hand-picked article, use just `plugin.tt_news._DEFAULT_PI_VARS.tt_news = 123`. If the newest-article selection must observe a plugin's archive or category rules, configure those criteria in the selection too.

## Change how articles render

### Marker HTML

The default renderer reads [Template.html](../Resources/Private/Templates/Plugin/Template.html). Copy it to your site package and point this **constant** at the copy.

```typoscript
plugin.tt_news.file.templateFile = EXT:my_site/Resources/Private/Templates/News.html
```

In **setup**, the corresponding key is `plugin.tt_news.templateFile`. A template selected on the content element overrides that setting. Each view uses a named HTML subpart. Within `TEMPLATE_LIST`, `CONTENT` holds the repeated items, `NEWS` is one item, and `LINK_ITEM` encloses the parts that should link to the destination. For example, replace the list subpart in the copy with this one.

```html
<!-- ###TEMPLATE_LIST### begin -->
<section class="news-list">
    <!-- ###CONTENT### begin -->
    <!-- ###NEWS### begin -->
    <article>
        <h2><!--###LINK_ITEM###-->###NEWS_TITLE###<!--###LINK_ITEM###--></h2>
        <p>###NEWS_DATE###</p>
        ###NEWS_SUBHEADER###
    </article>
    <!-- ###NEWS### end -->
    <!-- ###CONTENT### end -->
    ###BROWSE_LINKS###
</section>
<!-- ###TEMPLATE_LIST### end -->
```

To restyle a detail headline, edit its heading in `TEMPLATE_SINGLE` and style the resulting HTML in the site stylesheet. The headline stays selectable and screen readers have access to the text. For an alternate marker subpart, the plugin also supports `altMainMarkers`. Define the chosen subpart in the same file.

```typoscript
plugin.tt_news.altMainMarkers.TEMPLATE_LIST = TEMPLATE_HEADLINES
plugin.tt_news.altMainMarkers.TEMPLATE_LIST.wrap = ###|###
```

Use the view's field wraps for small changes. For example, the default list wraps the teaser in a paragraph; the single view wraps its subheader in an `h2`. Change just those settings to keep page-wide rich-text rendering intact.

```typoscript
plugin.tt_news.displayList.subheader_stdWrap.outerWrap = <div class="teaser">|</div>
plugin.tt_news.displaySingle.subheader_stdWrap.wrap = <p class="lead">|</p>
```

Body text has rich-text editing enabled in its [TCA](../Configuration/TCA/tt_news.php). The frontend applies `displaySingle.content_stdWrap` to it. To use the site's RTE parsing rules for article bodies, set `plugin.tt_news.displaySingle.content_stdWrap.parseFunc < lib.parseFunc_RTE` in setup where the site defines that object.

### Fluid templates and partials

Enable Fluid and add site package directories in **setup**. Higher-priority paths allow you to override a single partial and retain the other supplied files.

```typoscript
plugin.tt_news {
    useFluidRendering = 1
    view {
        templateRootPaths.10 = EXT:my_site/Resources/Private/News/Templates/
        partialRootPaths.10 = EXT:my_site/Resources/Private/News/Partials/
    }
}
```

The display code selects the filename. For example, `LIST` uses `List.html`, `SINGLE2` uses `Single2.html`, and `HEADER_LIST` uses `Header_list.html`. The plugin assigns `content`, `conf` (plain TypoScript) and `piVars`. In a list, each entry in `content.news` contains `row`, `markerArray`, `categories`, `images` and `files`. A detail template receives these fields under `content` directly. Marker names in Fluid omit the surrounding hashes. See the [Fluid templates](../Resources/Private/Fluid/Templates) and [partials](../Resources/Private/Fluid/Partials).

For example, copy `NewsItem.html` to the new partial directory. To add an author byline to the list item, insert the following where the byline should appear. Use Fluid's normal escaping for record fields. The supplied partial uses `f:format.raw` on markers that already contain rendered markup, such as a formatted teaser.

```html
<f:if condition="{news.row.author}">
    <p class="byline">{news.row.author}</p>
</f:if>
```

The supplied list partial constructs its own title and image links. If your site uses internal-page news or per-category detail destinations, implement those link choices in the overridden partial too. The marker renderer handles them in `LINK_ITEM`.

### Read values set during rendering

Use `register:` in a `TEXT` object or a `stdWrap` expression to read a value the plugin has just set.

| Register | When it is populated |
| --- | --- |
| `newsMoreLink` | Complete “more” link for the current teaser, including its label. |
| `newsMoreLink_url` | URL produced by the standard article detail-link builder. |
| `newsCategoryUid` | First processed category when category markers are rendered and category text or images are enabled. |
| `newsKeywords`, `newsSubheader` | Raw keywords and short text on the first page of a single article. |
| `newsAddParams`, `newsSinglePid` | Query parameters and destination page for a standard related article during `getRelatedCObject` rendering. |

The default list appends the more link to the teaser when the article has body text. The following **setup** changes its class and keeps that condition. Remove `append` with `plugin.tt_news.displayList.subheader_stdWrap.append >` if you put the link elsewhere in the template.

```typoscript
plugin.tt_news.displayList.subheader_stdWrap {
    append = TEXT
    append.data = register:newsMoreLink
    append.wrap = <span class="read-more">|</span>
    append.if.isTrue.field = bodytext
}
```

For category-specific styling in the standard list template, wrap the headline only when the row has categories. This avoids applying an earlier row's category to an uncategorized article.

```typoscript
plugin.tt_news.displayList.title_stdWrap {
    dataWrap = <span class="category-{register:newsCategoryUid}">|</span>
    dataWrap.if.isTrue.field = category
}
```

On a dedicated, cached detail page the page's metadata can use the article registers after content rendering. Here the subheader supplies the description on the first page of the article.

```typoscript
page.meta.description {
    data = register:newsSubheader
    stripHtml = 1
}
page.meta.keywords.data = register:newsKeywords
```

The extension also registers a TYPO3 page-title provider. `plugin.tt_news.substitutePagetitle = 1` uses the article title on a detail page.

## Languages, labels and dates

Configure the languages and their fallback behaviour in the TYPO3 site. Create the article in its default language, then use the backend localization action in the same folder to translate it. TYPO3 stores the language in `sys_language_uid` and the link to the original in `l18n_parent`. The plugin selects originals and applies the frontend language overlay. Articles marked **All languages** can be shown across languages.

For a section that must contain translated articles only, set `plugin.tt_news.sys_language_mode = strict`. In a translated language the list then selects originals with a translation, plus all-language records. `showNewsWithoutDefaultTranslation = 1` additionally admits records authored directly in the current language without a translation parent. With no plugin override, tt_news takes the selection mode from the site's language context.

Category labels use a different model. Enter translations in **Title language overlays**, separated by pipes in site language ID order. For default title “Culture”, the value `Kultur|Culture française` supplies IDs 1 and 2. Keep empty positions for unused IDs. The ordinary title serves as fallback. Article body text and titles can be translated separately.

Change date or time formatting per view. This **setup** changes the list for site language ID 1 and overrides the plugin's German more-link label. Use the actual language ID and locale from the site.

```typoscript
[siteLanguage("languageId") == 1]
    plugin.tt_news.displayList.date_stdWrap.strftime = %A, %d. %B %Y
    plugin.tt_news.displayList.time_stdWrap.strftime = %H:%M Uhr
[end]
plugin.tt_news._LOCAL_LANG.de.more = Weiterlesen
```

The default formats for single and latest views are configured in `displaySingle` and `displayLatest`. An archive heading uses `archiveTitleCObject`. Look up plugin label keys in the [frontend language file](../Resources/Private/Language/Plugin/locallang_pi.xlf). For a language switcher on the detail page, generate the target-language link with the article parameter and check its slug and fallback for that site language.

## Speaking URLs

The site router maps the plugin's `tx_ttnews` parameters. In `config/sites/<site>/config.yaml`, define a `Plugin` route enhancer for the detail page. This example resolves the article UID using the news record's `slug`. A detail page at `/news/article` can then link to `/news/article/summer-programme` for an article whose slug is `summer-programme`.

```yaml
routeEnhancers:
  TtNewsDetail:
    type: Plugin
    limitToPages: [102]
    namespace: tx_ttnews
    routePath: '/{tt_news}'
    aspects:
      tt_news:
        type: PersistedAliasMapper
        tableName: tt_news
        routeFieldName: slug
```

The record form can generate the slug from the title. Check that existing imported articles have populated, unique slugs. If you chose the one-page layout, scope the enhancer to page 101 instead. See the [TYPO3 route enhancer reference](https://docs.typo3.org/m/typo3/reference-coreapi/14.3/en-us/ApiOverview/Routing/EnhancementsAspects/Index.html).

The [shipped routing example](../Configuration/Routing/config.yaml) also includes the following routes. Copy the enhancers you need into the site's existing `routeEnhancers` mapping and set their `limitToPages` for the target list or archive pages. For a site that wants the entire example, it can also be loaded through the site's YAML imports.

```yaml
imports:
  - { resource: 'EXT:tt_news/Configuration/Routing/config.yaml' }
```

| Example path below the target page | Plugin arguments |
| --- | --- |
| `/archive/2026/12` | `year` and `month`. `useHRDates = 1` makes the archive menu generate those arguments. |
| `/category/4` | `cat`, mapped to the category UID. |
| `/page/1` | `pointer`. The sample maps pointer values 1–100 and uses `seite` for German locales matching `de_DE.*`. |

On an upgrade from RealURL or SimulateStaticDocuments, compare the previously published paths with links generated by the v14 site. The example handles year/month in **archive** paths. A site with dated **article** URLs needs a matching detail route if it enables `useHRDatesSingle` and optionally `useHRDatesSingleWithoutDay`. Keep redirects for old public paths that the new configuration no longer resolves.

## Publish an XML feed

Include **News Rss Feed** after **News Settings**. It defines a `PAGE` named `xmlnews` at type 100, renders the `XML` display code, and sets the response content type to `application/xml`. Configure the following **constants**, along with the source folder and detail page from the first example.

```typoscript
plugin.tt_news.displayXML {
    xmlFormat = rss2
    xmlTitle = Museum news
    xmlDesc = Exhibitions and events from the museum
    xmlLang = en
    xmlLimit = 10
}
```

The channel link (`###SITE_LINK###`) comes from the site URL of the incoming request. The legacy `xmlLink` constant has no effect on that value.

Open `/news/?type=100` on the site (or `/index.php?id=101&type=100`). Check the channel title, the item count and where a generated item link leads. To advertise this feed in a Fluid page template's head section, generate the URL with the same page UID and page type.

```html
<link rel="alternate" type="application/rss+xml" title="Museum news"
      href="{f:uri.page(pageUid: 101, pageType: 100)}" />
```

The marker renderer ships [feed templates](../Resources/Private/Templates/Rss) for `rss2`, `rss091`, `rdf`, `atom03` and `atom1`. Its template settings are named `rss2_tmplFile`, `rss091_tmplFile`, `rdf_tmplFile`, `atom03_tmplFile` and `atom1_tmplFile` under `displayXML`. The supplied Fluid [Xml.html](../Resources/Private/Fluid/Templates/Xml.html) implements RSS 2.0. To add Atom 1.0 at a second, unused page type even when articles render with Fluid, copy the existing feed object in **setup** after the feed definition.

```typoscript
atomNews < xmlnews
atomNews {
    typeNum = 101
    10.useFluidRendering = 0
    10.displayXML.xmlFormat = atom1
    config.additionalHeaders.10.header = Content-Type: application/atom+xml
}
```

The Atom feed is then available at `/news/?type=101`. If site-wide setup sets a display `code` on all news objects, set `xmlnews.10.code = XML` before making the copy to keep the feed in XML mode.

## Cache updates after editing

The plugin normally renders as a cacheable `USER` object. When editors change a record in folder 100, the affected list and detail pages may be elsewhere in the tree. Place this **Page TSconfig on the storage folder** to clear the page caches for the two destinations after edits. Include another page UID if it also carries a latest-news sidebar. [TYPO3 Page TSconfig reference](https://docs.typo3.org/m/typo3/reference-typoscript/14.3/en-us/PageTsconfig/TceMain.html#clearcachecmd)

```typoscript
TCEMAIN.clearCacheCmd = 101,102
```

For a view whose output must execute on every request, `convertToUserIntObject = 1` on that plugin instance converts it to a `USER_INT` fragment. Setting `allowCaching = 0` tells TYPO3 to disable the page cache for the request. When archive membership changes based on elapsed time, choose a page-cache lifetime short enough to reflect the required publication interval.

The extension also registers `tt_news_cache` in TYPO3's caching framework. It stores data such as category lookups and category counts and belongs to the `pages` and `all` cache groups. Clearing individual frontend page UIDs targets their page output. If category data itself remains stale, clearing the pages cache group also clears the extension cache. The older extension-manager switches for a separate cache table, a static mode or a custom lifetime are historical.

## Extend the plugin

For an extra field, define a database column and a TCA override for `tt_news` in your own extension. For a different presentation of a field already in the row, a Fluid partial can usually read it directly. Marker templates can use a PHP hook. This example exposes an existing author field as a plain byline, without the email link and author prefix that the standard author marker can add.

In your extension's `ext_localconf.php`, register an autoloadable class.

```php
$GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['tt_news']['extraItemMarkerHook'][]
    = \Vendor\MySite\News\BylineMarker::class;
```

In `Classes/News/BylineMarker.php`, return the full array so the other markers remain available.

```php
<?php

declare(strict_types=1);

namespace Vendor\MySite\News;

use RG\TtNews\Plugin\TtNews;

final class BylineMarker
{
    public function extraItemMarkerProcessor(array $markers, array $row, array $config, TtNews $plugin): array
    {
        $markers['###NEWS_BYLINE###'] = htmlspecialchars((string)($row['author'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        return $markers;
    }
}
```

Insert `###NEWS_BYLINE###` inside the article subpart of the site template. Other extension points use the same `$GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['tt_news']` array. The implementation and call signatures are in [TtNews.php](../Classes/Plugin/TtNews.php).

| Registration key | Method called or purpose |
| --- | --- |
| `extraGlobalMarkerHook` | `extraGlobalMarkerProcessor` for list-level markers, such as a header shared by all items. |
| `extraItemArrayHook` | `extraItemArrayProcessor` for the retrieved single-view record. |
| `selectConfHook` / `sViewSelectConfHook` | `processSelectConfHook` for list selections / `processSViewSelectConfHook` for detail selection. |
| `extraCodesHook` | `extraCodesProcessor` for a custom display code. The backend selector also has a `what_to_display` items provider. |
| `userDisplayCatmenuHook` | `userDisplayCatmenu` for an additional category-menu rendering mode. |
| `additionalFormSearchFields` / `searchWhere` | `additionalFormSearchFields` for search form markers / `searchWhere` for search constraints. |
| `getSingleViewLinkHook` | `processSingleViewLink` for the generated detail link and URL. |

There are also TypoScript callbacks. `itemMarkerArrayFunc` processes the completed marker array, `newsAmenuUserFunc` processes archive menu items, `imageMarkerFunc` takes over image-marker generation, and `userPageBrowserFunc` supplies the list page browser. These run through TYPO3's `ContentObjectRenderer::callUserFunction()`. For a method invoked from untrusted TypoScript, mark that public method with `#[\TYPO3\CMS\Core\Attribute\AsAllowedCallable]`. The plugin passes its instance as `parentObj` in the callback configuration.

The original manual listed independent extensions for projects built around tt_news. Their keys can help identify dependencies in an old installation. Examples include `nc_ttnews_mostpopular` for readership counts, `rgsmoothgallery` for galleries, `xml_ttnews_import` and `ttnews_feeder` for imports, `sg_newsplus` for frontend editing, `ah_flashinnews` for embedded Flash, `dam_ttnews` for DAM media, `newscalendar` for calendar views, and `comments` for discussion. Treat that list as historical. Verify the supported core and tt_news versions of each add-on separately before carrying it forward. v14 article images and files use TYPO3's File Abstraction Layer.
