# What changed in tt_news 3.0

The 2009 release of tt_news 3.0.0 let one news list show a lead story, a run of smaller teasers and a compact group at the end. Previously, a site might have used three plugin content elements just to vary the image sizes. Version 3.0 added per-item configuration through TYPO3’s **optionSplit**, new HTML templates, built-in generic markers and internal caching of expensive values. Editors gained a category-aware News Admin module. The plugin form, news record form and TypoScript Constant Editor were reorganized.

This guide explains what the changes in the [original 3.0 supplement](Changes-3.0.md) meant for a **2.5.x → 3.0.0** upgrade. Version 3.0 ran on TYPO3 4.1, 4.2 and 4.3, using the PHP version required by the corresponding core. The release was tested on PHP 5.2.x and 5.3.0. News Admin required TYPO3 4.2 or later.

**Working with v14?** The current tt_news package requires TYPO3 14.3 or later in the 14.x series. Start with the [v14 guide](Guide-v14.md), [integration guide](Integration.md) or [configuration reference](Configuration.md). Use this guide to identify settings and template conventions inherited from an older site.

## What the 3.0 updater changed

The original procedure began with a site backup and a test upgrade on a copy. After updating the extension in Extension Manager, the integrator applied the required database schema changes and opened the **Updater** box. Opening it inspected the database and filesystem. Each repair required its own **DO IT** action.

| What the updater inspected | What its repair did |
| --- | --- |
| Static TypoScript includes in `sys_template` | Rewrote references to the static extension templates, which had moved to `pi/static/`. Includes stored the path, so an old reference could leave a plugin without its setup. |
| HTML template paths in plugin FlexForms | Cleared references to missing files so the site-level TypoScript template could take effect. Existing custom files were kept. A common stale value pointed to `tt_news_v2_template.html`, the 2.5.2 default that had moved to `res/`. |
| **Startingpoint** (`pages`) and **Recursive** (`recursive`) | Moved the two values to the **Other Settings** sheet. |
| **No page browser** (`noPageBrowser`) and **List limit** (`listLimit`) | Moved the two values to the **Template** sheet. |

After each repair, the updater displayed the affected records once. Integrators could copy that report before returning to the overview, then repeat until all six checks reported **Nothing to do**. The final check was the frontend itself. Version 3.0 could report a configuration problem even when the static template was missing. A custom extension could also trigger a false positive. For that case the release documented `plugin.tt_news.enableConfigValidation = 0`.

**In v14**, the base static TypoScript lives in [Configuration/TypoScript](../Configuration/TypoScript/), and the [upgrade wizard](../Classes/Upgrades/PluginListTypeToCTypeUpdate.php) converts the former plugin identifier `list_type = 9` into `CType = tt_news`. The six checks above describe the old Extension Manager updater.

## Plugin forms and display modes

In 3.0, **What to display** became a single-choice selector. A content element could carry its own settings for a list, detail page, archive, category menu or search. Four new choices joined `LIST`, `LATEST`, `SINGLE`, `AMENU`, `CATMENU` and `SEARCH`.

| New display mode | What its template provides |
| --- | --- |
| `LIST2` | Six item layouts, from `###NEWS###` to `###NEWS_5###`. |
| `LIST3` | Three item layouts, from `###NEWS###` to `###NEWS_2###`. |
| `SINGLE2` | A detail page with three positions for images. |
| `HEADER_LIST` | A compact list of titles and dates without images. |

The **Other Settings** tab held overrides for the shared storage-page settings, `pid_list` and `recursive`. The **Template** tab gained the limit and page-browser settings described above. It also accepted optionSplit expressions for settings such as image dimensions. The 3.0 release added support for TYPO3 image crop dimensions such as `200c`.

Administrators could enter TypoScript for one content element under **Other Settings**. Entries are relative to `plugin.tt_news`. For example, `stdWrap.wrap = <div class="featured-news">|</div>` wraps that plugin’s complete output. The current [FlexForm](../Resources/Private/Flexform/flexform_ds.xml) still defines the administrator-only `myTS` field and the four display modes.

The 3.0 Constant Editor grouped settings by purpose and supported translated labels. The TypoScript Object Browser exposed the commented options in `pi/static/ts_new/setup.txt` through **Display comments**. For the settings shipped with v14, read the [constants](../Configuration/TypoScript/constants.typoscript) and [setup](../Configuration/TypoScript/setup.typoscript).

## Changes to frontend defaults

Property names below are relative to `plugin.tt_news`.

| Setting | Change from 2.5.x to 3.0.0 | Effect on an existing site |
| --- | --- | --- |
| `dontUseBackPid` | `0` → `1` | Detail links omitted the referring page and archive parameters. The same article therefore generated fewer URL and cache variants. A fixed `backPid` supplied a predictable return link. The release also mentioned a browser-history link for returning to the previous page. |
| `usePiBasePagebrowser` | `0` → `1` | The default page browser switched its wrapper markup from tables to divs. Existing CSS targeting table cells needed reviewing. |
| `code` | `code.field = select_key` → empty | A site could assign `code = LATEST` directly. Previously it had to clear the inherited field lookup with `code >`. |
| `general_stdWrap` | Inherited `tt_content.text.20.parseFunc` → empty | Rich-text processing moved to the individual text fields. The release also stripped the default `class="bodytext"` attribute. |
| `displayList.subheader_stdWrap` | Appended the “more” link inside the teaser paragraph | The link appeared only for records with body text. An old list template containing `###MORE###` could produce two links. |

The original default list teaser works in four steps. It strips tags and crops the text, falls back to the body if the teaser is empty, appends the prepared link from the register when the body has content, and wraps the result in a paragraph.

```typoscript
plugin.tt_news.displayList.subheader_stdWrap {
    stripHtml = 1
    crop = 230 | ... | 1
    ifEmpty.field = bodytext
    append = TEXT
    append.data = register:newsMoreLink
    append.wrap = <span class="news-list-morelink">|</span>
    append.if.isTrue.field = bodytext
    outerWrap = <p>|</p>
}
```

If upgrading a custom marker template produced duplicate links, the repair was to remove its `###MORE###` marker. Sites that needed the old link placement could instead clear `plugin.tt_news.displayList.subheader_stdWrap.append` with the TypoScript `>` operator.

## HTML templates and markers

The 3.0 default was `res/tt_news_v3_template.html`. The v14 marker renderer uses [Template.html](../Resources/Private/Templates/Plugin/Template.html) by default. Sites that enable `plugin.tt_news.useFluidRendering` have [Fluid templates](../Resources/Private/Fluid/Templates/) for the corresponding display modes.

| Marker subpart introduced in 3.0 | Purpose |
| --- | --- |
| `###TEMPLATE_CAT_RELATED###` | Titles and dates of other news from related categories in a detail view. |
| `###TEMPLATE_SINGLE2###` | Detail layout with `###NEWS_IMAGE_1###`, `###NEWS_IMAGE_2###` and `###NEWS_IMAGE_3###`. |
| `###TEMPLATE_LIST2###` and `###TEMPLATE_LIST3###` | Containers for the six- and three-layout list variants. |

The new `###NEXT_ARTICLE###` and `###PREV_ARTICLE###` markers linked adjacent articles in the detail view. The default list templates dropped `###MORE###` when the list teaser began to supply the link.

Sites could also define their own markers directly in TypoScript. For example, the following configuration fills `###GENERIC_SECTION###` in a marker template. This feature integrated the idea from Georg Ringer’s `ttnewsgenericmarkers` extension.

```typoscript
plugin.tt_news.genericmarkers.section = TEXT
plugin.tt_news.genericmarkers.section.value = Newsroom
```

## TypoScript options introduced in 3.0

| Property under `plugin.tt_news` | Use in 3.0 |
| --- | --- |
| `stdWrap` | Applies TYPO3’s standard content processing to the complete plugin output. The per-element wrapper above is one example. |
| `enableConfigValidation` | Enabled configuration checks and displayed detected errors. Default `1`. |
| `defLangLabel`, `defLangImage` | Label and flag filename for default language UID 0. The examples were `English` and `uk.gif`. |
| `archiveActiveMarkerContent` | Fills `###ARCHIVE_ACTIVE###` for the selected period, for example with `class="amenu-act"`. |
| `archiveYear_stdWrap` | Formats the year heading in an archive menu. The default wrapped the year in a list item with the CSS class `news-amenu-item-year`. |
| `showYearHeadersInAmenu` | Groups archive periods beneath year headings. Default `1`. |
| `ignoreNewsWithoutDatetimeInAmenu` | Excludes records with a zero date when finding the archive range. A zero timestamp could otherwise extend the menu back to 1970. |
| `amenuStart`, `amenuEnd` | Archive date range in PHP `strtotime()` syntax, including relative dates. The documented 3.0 defaults were `-3 years` and `now`. The v14 constants use `-4 years` and `now`. |
| `displayCatMenu.mode` | Gained `ajaxtree` for an expandable frontend category tree. |
| `displayCatMenu.catPidList`, `displayCatMenu.recursive` | Source page IDs for category records and the number of descendant page levels to include. In 3.0 an explicit list overrode the general record storage page. Both settings accepted `stdWrap`. |
| `displaySingle.nextPrevRecSortingField` | Selects the field for finding adjacent articles. Default `datetime`. |
| `convertToUserIntObject` | Lets the plugin convert a cached TYPO3 `USER` content object into an uncached `USER_INT` object at render time. |

## News Admin and its TSconfig

**Historical backend module.** News Admin put the category tree and record list side by side. Editors could filter by category, storage page or text. The edit icon showed whether the user had permission to edit each record under the category rules. A filter could hide records they could only read. The tree supported expansion, context menus and moving a category or a whole branch by drag and drop. Editors could create a category or article in one action, including an article with a category preselected.

The module was removed in the TYPO3 v11 generation of tt_news. In v14, use the standard backend record list for articles and categories. The following defaults document the old module for anyone tracing inherited Page or User TSconfig.

```typoscript
mod.web_txttnewsM1 {
    catmenu {
        expandFirst = 1
        show {
            cb_showEditIcons = 1
            cb_expandAll = 1
            cb_showHiddenCategories = 1
        }
    }
    list {
        limit = 15
        pidForNewArticles =
        fList = pid,uid,title,datetime,archivedate,tstamp,category;author
        icon = 1
        noListWithoutCatSelection = 1
        show {
            cb_showOnlyEditable = 1
            cb_showThumbs = 1
        }
        imageSize = 50
    }
    defaultLanguageLabel =
}
```

* **Category tree.** `expandFirst` kept the first level open. The three `show` entries exposed checkboxes for edit icons, expanding the whole tree and displaying hidden categories.
* **Record creation.** `pidForNewArticles` set the destination for new records. An empty value selected the current page. The create action required permission to modify that page.
* **List and columns.** `limit` set the number of rows. `noListWithoutCatSelection` required a tree selection before showing records. In `fList`, commas separated columns and a semicolon grouped fields into one column. The default grouped category and author, which disabled column sorting for that pair.
* **List controls.** `icon` displayed the record icon with its context menu. The two checkboxes exposed the editable-only filter and thumbnail display. Administrators could edit all records, so the editable-only checkbox was hidden for them. `imageSize` set the thumbnail bounds to 50 × 50 pixels while preserving proportions.
* **Languages.** `defaultLanguageLabel` supplied the name of language UID 0 in the module selector.

Separately, `tx_ttnews.singlePid = 133` in Page TSconfig pointed **Save & Preview** and the module’s linked record titles to a page containing a `SINGLE` plugin. The User TSconfig spelling was `page.tx_ttnews.singlePid = 133`. The frontend detail-link target is a separate TypoScript setup property, `plugin.tt_news.singlePid`.

## optionSplit by example

An optionSplit value describes positions in a sequence. The separator `|*|` divides **first**, **middle** and **last** sections. Within a section, `||` separates individual values. The first and last sections assign values in the listed order. The middle repeats to fill the available space. This lets one content element give each article its own image size, title formatting or marker layout.

### Vary image sizes and title formatting in a list

```typoscript
plugin.tt_news.displayList.image.file.maxW = 300||300|*|200|*|100||80||65
```

With ten articles, the first two images have a maximum width of 300 pixels, the next five use 200, and the final three use 100, 80 and 65. With fewer articles, the ending values take priority where the sections overlap.

The same syntax can split markup. In this example the first title gets an `h1`, middle titles alternate between two `h2` classes, and the final three get `h3`. The single bar in each HTML wrapper marks where TYPO3 inserts the title.

```typoscript
plugin.tt_news.displayLatest.title_stdWrap.wrap (
    <h1>|</h1>|*|
    <h2 class="even">|</h2>||<h2 class="odd">|</h2>|*|
    <h3>|</h3>||<h3>|</h3>||<h3>|</h3>
)
```

### Choose individual marker layouts

The earlier `alternatingLayouts` setting simply counted through consecutive subparts. The 3.0 supplement used this expression to select individual ones.

```typoscript
plugin.tt_news.altLayoutsOptionSplit = 0||1|*|2||3||4|*|5||5||5
```

For eleven records the sequence is **0, 1, 2, 3, 4, 2, 3, 4, 5, 5, 5**. Zero selects `###NEWS###`, one selects `###NEWS_1###`, and so on. The template must supply the referenced subparts. A first-section-only expression such as `3||5||2||1||4||1||5||5` follows that sequence, then keeps its final value for further items.

**In v14**, enter this expression in the plugin’s **Template** tab in the `altLayoutsOptionSplit` field. The shipped TypoScript declares a property with that name, but the [plugin implementation](../Classes/Plugin/TtNews.php) takes the layout sequence from the FlexForm. The shipped `LIST2` marker template includes all six subparts in this example.

### Send detail images to different positions

For a `SINGLE2` marker template, `displaySingle.imageMarkerOptionSplit = 1|*|2` sends the first image to `###NEWS_IMAGE_1###` and the rest to `###NEWS_IMAGE_2###`. The following variant uses all three positions. With six images, the first goes to marker 1, the next three to marker 2, and the final two to marker 3.

```typoscript
plugin.tt_news.displaySingle {
    imageMarkerOptionSplit = 1|*|2|*|3||3
    image.file.maxW = 300|*|90|*|200||200
    image.file.maxH = 300
    imageWrapIfAny (
        <div class="lead-image">|</div>|*|
        <div class="supporting-images">|</div>
    )
}
```

This gives the lead image up to 300 pixels of width, middle images up to 90 and trailing images up to 200. `imageWrapIfAny` wraps each populated marker’s group. The original demonstration also used `image.wrap` to open a wrapper around each middle image and `caption_stdWrap.dataWrap` to close it after the caption. Setting `caption_stdWrap.required = 0` allowed that closing markup to appear even for an empty caption.

## Source and credits

Rupert Germann wrote the original *Changes in tt_news 3.0.0*, copyright 2009, and published it under the [Open Content License](https://opencontent.org/opl.shtml). Jonas Dübi and cabag.ch contributed the initial patch for optionSplit in alternating template parts. Georg Ringer contributed the generic-marker feature. TYPO3 is a GNU GPL CMS. The original formatting, screenshots and release-era instructions are preserved in the [OpenOffice supplement](https://github.com/rupertgermann/tt_news/blob/26fba23c243d04e269bc6d40416db5465ee1a362/Documentation/tt_news_3.0_changes.sxw).
