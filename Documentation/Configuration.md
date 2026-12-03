# TypoScript reference

Include **News Settings** before configuring a news plugin. All property paths on this page start at `plugin.tt_news` in **setup**, unless a table names a narrower scope. Defaults refer to the extension's static TypoScript, including its constants. A PID is a TYPO3 page UID. A list of UIDs is comma-separated. A `stdWrap` property accepts TypoScript operations such as `wrap`, `crop` or `ifEmpty`.

For example, set `plugin.tt_news.singlePid` to the page containing the SINGLE plugin. The constant supplies the initial value, a setup assignment replaces it, and an explicitly selected detail page on the content element takes precedence for that instance. Check precedence per field when using zero or an empty value. Some FlexForm fields use those values to inherit setup.

[Default setup](../Configuration/TypoScript/setup.typoscript) · [Default constants](../Configuration/TypoScript/constants.typoscript) · [Content element fields](../Resources/Private/Flexform/flexform_ds.xml) · [Plugin implementation](../Classes/Plugin/TtNews.php)

## Plugin, source folders and rendering

| Property | Meaning |
| --- | --- |
| `code` | View or comma-separated sequence of views. Built-in codes are `LIST`, `LIST2`, `LIST3`, `HEADER_LIST`, `LATEST`, `SINGLE`, `SINGLE2`, `SEARCH`, `AMENU`, `CATMENU` and `XML`. The element's “What to display” field overrides setup. |
| `defaultCode`, `displayCurrentRecord` | Fallback when no view was chosen. An empty selection and fallback produce a configuration error. In current-record mode the plugin takes the UID from its content object and defaults to SINGLE. The marker renderer first looks for `TEMPLATE_SINGLE_RECORDINSERT` when rendering that detail. |
| `pid_list`, `recursive` | Starting folders for news **lists** and number of descendant levels to include. Defaults are `0` (current page) and `2`. Both accept stdWrap. SINGLE selects the requested article by UID and applies record visibility. Category menu folders have a separate setting. |
| `dontUsePidList` | Default `0`. Set to `1` to skip folder expansion and the list's PID restriction. This broadens the source to records across folders and bypasses the visibility check supplied by selecting the source pages. |
| `limit`, `latestLimit` | Records per list page. Defaults are `7` for LIST and `3` for LATEST. Both accept stdWrap. The element's list limit can override either value. The plugin caps the limit at 1,000. |
| `allowCaching`, `convertToUserIntObject` | Caching is enabled by default. Setting `allowCaching = 0` disables the frontend page cache for the request. The separate `convertToUserIntObject` switch converts a USER plugin to USER_INT for uncached rendering of that object. |
| `enableConfigValidation` | Enabled by default. Displays errors collected by the plugin, including missing display code or detail-page configuration. |
| `templateFile` | Marker HTML resource. Defaults to `EXT:tt_news/Resources/Private/Templates/Plugin/Template.html`. Set the path in setup or via the `file.templateFile` constant. The content element can supply its own template. |
| `useFluidRendering`, `view.templateRootPaths`, `view.partialRootPaths`, `view.layoutRootPaths` | Marker rendering is the default (`0`). Enable Fluid with `1`. Override the numbered path arrays for your site package. The corresponding constants use the singular names `templateRootPath`, `partialRootPath` and `layoutRootPath`. |
| `altMainMarkers` | Map a marker subpart to a different complete marker. For example, `altMainMarkers.TEMPLATE_SINGLE = ###MY_DETAIL###`. Available subparts include the list and detail variants, `TEMPLATE_LATEST`, `TEMPLATE_SINGLE_RECORDINSERT`, `TEMPLATE_ARCHIVE`, `TEMPLATE_ARCHIVE_NOITEMS`, `TEMPLATE_SEARCH`, `TEMPLATE_SEARCH_EMPTY` and `TEMPLATE_CAT_RELATED`. Each mapping accepts stdWrap. |
| `alternatingLayouts`, `enableOptionSplit`, `altLayoutsOptionSplit` | The marker renderer looks for `###NEWS###`, then numbered subparts such as `###NEWS_1###`. Its fallback is two layouts. OptionSplit is enabled and varies display properties by item position. The explicit layout sequence takes precedence over alternation. The current reader obtains that sequence from the FlexForm, even though setup declares `altLayoutsOptionSplit`. |
| `genericmarkers` | Define a content object for a custom marker. For example, `genericmarkers.section = TEXT` and `genericmarkers.section.value = News` populate `###GENERIC_SECTION###`. An uppercase view key such as `genericmarkers.SINGLE.section` overrides the shared definition. |

### Global wraps and colors

Use `plugin.tt_news.stdWrap.wrap` to wrap the complete plugin output.

`wrap1`, `wrap2` and `wrap3` are stdWrap configurations for paired markers `###GW1B###` / `###GW1E###` and the corresponding pairs numbered 2 and 3. Keep the input intact so the renderer can split it into opening and closing markup. `color1`, `color2`, `color3` and `color4` supply strings to `###GC1###` through `###GC4###`. They affect templates that contain those markers. The shipped setup uses `wrap2.wrap` for related-by-category items.

## Links and destinations

| Property | Meaning |
| --- | --- |
| `singlePid` | Detail page used for normal articles. Default `0` requires configuration. Accepts stdWrap. Override per element or take a category's detail page with `useSPidFromCategory`. |
| `backPid`, `dontUseBackPid` | The marker renderer resolves the return page from the element, setup, incoming `tx_ttnews[backPid]`, then the current page. `dontUseBackPid = 1` (default) omits the originating page from newly generated article links. Set a fixed `backPid` for that arrangement. The supplied Fluid detail template builds its return link from `conf.backPid`. |
| `useHRDates`, `useHRDatesSingle`, `useHRDatesSingleWithoutDay` | Archive links use `year` and `month` by default (`useHRDates = 1`). The legacy form carries period start `pS`, length `pL` and archive flag `arc`. The other switches default to `0`. Enable `useHRDatesSingle` to include article year, month and day in detail links. Enable `useHRDatesSingleWithoutDay` to omit the generated day. Site routing determines their URL form. |
| `pageTypoLink` | Typolink settings for “link to internal page” and “external URL” articles. The plugin sets the page or URL as the current value. The setup uses `pageTypoLink.parameter.current = 1`. |
| `archiveTypoLink` | Destination for the LATEST archive link and AMENU period links. Set `archiveTypoLink.parameter` to the archive list page. AMENU falls back to the current page and reads `archiveTypoLink.addParams`. The LATEST link passes the configuration to typolink. |
| `itemLinkTarget` | Optional target used by category links, such as a category selector linking to another page. |
| `displayList.linkTitleField`, `displayLatest.linkTitleField` | Field supplying the article link title, with optional stdWrap. Both shipped views specify `title`. Generation of the visible link also depends on the selected template. |

The old `hscBackLink` switch has no reader in this port. The shipped setup also declares `linkAltField`, but the list renderer reads only `linkTitleField` for this purpose.

## Filtering, sorting and search

| Property | Meaning |
| --- | --- |
| `excludeAlreadyDisplayedNews` | Enabled by default. Later news lists on the same request skip article UIDs already displayed. SEARCH, CATMENU and AMENU bypass this exclusion. The former `excludeLatestFromList` and `listStartId` options are historical. |
| `listOrderBy` | Order for LIST and LATEST. Default `datetime DESC`. For example, `title ASC` sorts alphabetically and `random` requests random order. A sort field and direction chosen on the element take precedence over setup. |
| `listGroupBy` | Grouping expression for the list query. With no fixed category selection, the special value `category` joins the relation table and groups by category UID. A multiply categorized record can belong to several groups. Grouping alone does not select the newest row of each group. |
| `searchPid` | Form destination for SEARCH. Put a SEARCH element there to process the query. An empty destination uses the current page. The search term travels as `tx_ttnews[swords]`. |
| `emptySearchAtStart`, `searchEmptyMsg_stdWrap` | With the default `1`, the initial SEARCH view waits for a search term. Set to `0` to start with a list. The stdWrap formats the initial and no-results messages. |
| `searchFieldList` | Comma-separated news fields to search. Default `short,bodytext,author,keywords,links,title`. The plugin checks configured names against the record fields. |

## List and single-view page browsers

`noPageBrowser = 1` suppresses the list browser. `latestWithPagebrowser = 1` allows the list page pointer to move LATEST results. Include `###BROWSE_LINKS###` in the marker template where the controls should appear. With `usePiBasePagebrowser = 1` (default), the current extension calls its own extended paginator in [AbstractPlugin](../Classes/Plugin/AbstractPlugin.php). Setting it to `0` selects the simpler built-in renderer. `userPageBrowserFunc` can replace list pagination.

The following properties are under `pageBrowser`. The article-page controls use `singleViewPageBrowser`. The [single-view helper](../Classes/Helper/Helpers.php) still takes `maxPages` and `showPBrowserText` from the list's `pageBrowser` settings.

| Property | Meaning and shipped values |
| --- | --- |
| `maxPages`, `pagefloat` | Maximum links and position of the active page. List default `7`. `pagefloat = center` centers the active page within the link window. An integer sets its position. |
| `showPBrowserText`, `showRange` | The former controls the “page” label (default `0`). The latter displays result ranges such as 1–7 instead of page numbers. Defaults are list `1`, single `0`. |
| `showResultCount` | `0` shows navigation only, `1` shows count and navigation, `2` shows only the count. Defaults are list `1`, single `0`. |
| `dontLinkActivePage`, `showFirstLast`, `alwaysPrev`, `hscText` | Leave the current page unlinked, show first/last links, keep the previous control visible on page one, and HTML-escape labels. The shipped extended browser sets the first two and `hscText` to `1`. Showing first/last also enables the previous control at the boundary. |
| `browseBoxWrap`, `browseLinksWrap`, `tableParams` | Wrap the whole browser and its navigation links. The extended renderer reads plain wrap strings with a vertical bar as the insertion point. `tableParams` applies to its fallback table when no link wrap is supplied. |
| `showResultsWrap`, `showResultsNumbersWrap` | Wrap the count sentence and its individual numbers. |
| `disabledLinkWrap`, `inactiveLinkWrap`, `activeLinkWrap` | Wrap disabled boundary controls, normal links and the current page respectively. |

## Archive selection and menu

`archive` applies to the list selection. AMENU builds its own list of archived periods. An article can qualify for the archive by its archive date. Its **publication date** determines which month contains it.

| Property | Meaning and shipped values |
| --- | --- |
| `archive`, `displayArchivedInLatest` | `-1` selects current articles, `0` ignores archive status (default), `1` selects archived articles. LATEST forces current articles unless `displayArchivedInLatest = 1`, in which case the list's archive setting applies. |
| `enableArchiveDate`, `datetimeDaysToArchive`, `datetimeHoursToArchive`, `datetimeMinutesToArchive` | Manual archive dates are enabled by default. For pure age-based selection disable `enableArchiveDate` and set one age threshold, measured from publication. Thresholds default to zero. With manual dates and a day threshold together, an article qualifies for the archive when either its archive date has passed or it is old enough. The hour/minute branches combine differently with manual dates. |
| `compatVersion` | Shipped value `3.0.0`. A value at or below `2.5.0` also treats an unset archive date as past when filtering archived items by date. |
| `emptyArchListAtStart` | Default `0` initializes a starting timestamp on the first archive-list visit. With `1` the plugin skips that initialization. The historical manual promised an empty list until a period is selected. The current list query has no corresponding empty-result condition. |
| `archiveMode`, `amenuStart`, `amenuEnd` | Menu periods are `month` (default), `quarter` or `year`. Range defaults to `-4 years` through `now`, interpreted by PHP's `strtotime`. Leave both ends empty to derive them from record dates. |
| `reverseAMenu`, `archiveMenuNoEmpty`, `ignoreNewsWithoutDatetimeInAmenu` | All default to `1`. Put newer periods first, omit periods containing no matching records, and skip zero publication timestamps when deriving the earliest date. |
| `archiveTitleCObject`, `archiveActiveMarkerContent` | Content object for a period label. Its data includes `start`, `stop`, `count`, `quarter` and `active`. The default formats month and year. The active period supplies `class="amenu-act"` to `###ARCHIVE_ACTIVE###`. |
| `showYearHeadersInAmenu`, `archiveYear_stdWrap`, `archiveHeader_stdWrap`, `archiveEmptyMsg_stdWrap` | Show year headings for month/quarter menus (default `1`), format a year heading, format the menu heading, and format the empty archive message respectively. |
| `amenuWithCatSelector`, `disableCategoriesInAmenuLinks`, `catmenuWithArchiveParams` | AMENU responds to a selected category by default. `disableCategoriesInAmenuLinks = 1` removes category parameters from period links. `catmenuWithArchiveParams = 1` carries a selected year/month into tree menu links when human-readable dates are enabled. |

## Article fields, dates and detail navigation

Use `displayList` for LIST, LIST2, LIST3, HEADER_LIST and SEARCH results, `displayLatest` for LATEST, and `displaySingle` for SINGLE and SINGLE2. A field wrap changes the value sent to its marker. A Fluid template can also output raw record fields directly.

| Property within the display block | Meaning |
| --- | --- |
| `title_stdWrap`, `keywords_stdWrap` | Format `title` and `keywords` for their article markers. |
| `author_stdWrap`, `preAuthor_stdWrap`, `email_stdWrap` | Format the byline, its translated prefix, and the separate email marker. The standard detail setup links the byline to the author's email. |
| `subheader_stdWrap`, `content_stdWrap` | Format the teaser (`short`) and body (`bodytext`). The shipped LIST teaser falls back to the body and crops at 230 characters. LATEST uses 100. In detail the teaser is trimmed and the body uses a parse function. |
| `date_stdWrap`, `time_stdWrap`, `age_stdWrap`, `textNewsAge_stdWrap` | Format publication date, time, elapsed age and the translated age label separately. The standard display blocks use `strftime = %d.%m.%Y`, `strftime = %H:%M` and `age = 1`. |
| `linksItem_stdWrap`, `linksHeader_stdWrap`, `links_stdWrap.wrap` | In SINGLE, format the links field, its heading and the containing section. Teaser and links formatting can be adjusted independently. |
| `addInfo_stdWrap.wrap` | Opening and closing markup for the additional-information block when an article has links, files or related articles. |
| `nextPrevRecSortingField`, `reversePrevNextOrder`, `showTitleAsPrevNextLink` | SINGLE previous/next article navigation. Defaults are `datetime`, `0` and `1`. The last switch uses the destination title as the label. |
| `prevLinkTitle_stdWrap`, `prevLinkLabel_stdWrap`, `prevLink_stdWrap`, `nextLinkTitle_stdWrap`, `nextLinkLabel_stdWrap`, `nextLink_stdWrap` | Format the title attribute, visible label and complete link for each direction in SINGLE. |

At plugin scope, `general_stdWrap` runs through the shared string formatter for fields including teaser, body and links. `substitutePagetitle = 1` passes the detail article's title to the TYPO3 page-title provider. `noNewsIdMsg_stdWrap` formats the missing article message and `noNewsToListMsg_stdWrap` formats an empty list. `nonPlublicVersionMsg_stdWrap` is the spelling used by the non-public-version branch.

### Related articles and pages

| Property at plugin scope | Meaning |
| --- | --- |
| `useBidirectionalRelations`, `usePagesRelations` | Both default to `1`. The first includes incoming news relations in frontend output without writing a reverse relation. The second includes related pages in the related-link renderer. |
| `getRelatedCObject`, `getRelatedCObject.orderBy`, `getRelatedCObject.groupBy` | Content object for each explicit relation and query order/grouping for related news. Default order is `datetime desc`. The shipped CASE handles normal articles, internal pages and external URLs separately. The `noIconsInRelatedNews` constant removes its icons. |
| `related_stdWrap.wrap`, `relatedHeader_stdWrap` | Wrap the whole related-links section and format its heading. Marker templates request the output with `###TEXT_RELATED###` and `###NEWS_RELATED###`. The historical `alwaysShowRelated` switch has no reader. |
| `checkCategoriesOfRelatedNews` | In the related-link renderer, show categorized articles only when at least one assigned category is visible. Uncategorized articles are retained. |
| `renderRelatedNewsAsList`, `displayRelated` | Use the related-news list layout for explicit news relations. The nested configuration sets e.g. `displayRelated.limit` (default `15`), `noPageBrowser` and `displayList` field formatting. |
| `showRelatedNewsByCategory`, `relNewsByCategory` | Discover other news in the detail article's categories. Off by default. The nested configuration selects list items, omits the current UID and uses `TEMPLATE_CAT_RELATED` by default, with a limit of 15. |
| `relatedByCategory_stdWrap.wrap`, `relatedByCategoryHeader_stdWrap` | Wrap the discovered articles and their heading. Current marker names are `###NEWS_RELATEDBYCATEGORY###` and `###TEXT_RELATEDBYCATEGORY###`. |

### Page breaks within an article

| Property at plugin scope | Meaning |
| --- | --- |
| `useMultiPageSingleView`, `pageBreakToken` | Enable article pagination (off by default). For manual breaks, insert the token between sections of body text. The default literal is `<---newpage--->`. |
| `maxWordsInSingleView`, `useParagraphAsPagebreak` | With pagination enabled, a threshold greater than one inserts automatic breaks near sentence ends. Set `useParagraphAsPagebreak = 1` to break at paragraph boundaries. Both options default to zero. The article's “no automatic pagebreaks” field suppresses automatic breaks. |
| `singleViewPointerName`, `subheaderOnAllSViewPages` | Page parameter name, default `sViewPointer`. By default the teaser appears on the first page. Set the second option to `1` to repeat it. |
| `appendSViewPBtoContent` | Default `0` exposes the controls separately as `###NEWS_SINGLE_PAGEBROWSER###`. Set `1` to append them to `###NEWS_CONTENT###`. |

### Images and attachments

| Property | Meaning |
| --- | --- |
| `imageCount`, `imageWrapIfAny`, `caption_stdWrap` (display block) | Maximum images, wrap around rendered images, and caption formatting. Defaults are one image in LIST/LATEST and ten in SINGLE. Set count to zero to suppress attached images. |
| `image`, `image.noImage_stdWrap` (display block) | TYPO3 IMAGE settings and fallback when no image is rendered. The current article renderer passes FAL file references to IMAGE and reads title, alternative text and description from those references. Standard maximum dimensions are LIST 120 × 90, LATEST 60 × 40 and SINGLE 240 × 180 pixels. Configure `image.file.maxW` / `maxH` per view. |
| `displayList.listImageMode`, `displayLatest.latestImageMode` | Shipped mode `resize2max` fits within the dimensions. `crop` requests cropping. `resize` leaves the supplied image sizing in effect. |
| `displaySingle.imageMarkerOptionSplit` | Split detail images across numbered markers, e.g. `###NEWS_IMAGE_1###` and `###NEWS_IMAGE_2###`. Use a matching detail template and enable optionSplit. |
| `firstImageIsPreview`, `forceFirstImageIsPreview` (plugin) | Omit the first image from SINGLE when another image follows. The force variant also omits a lone preview. Both default to off. |
| `newsFiles.path`, `newsFiles.stdWrap` | Base for legacy filenames (default `uploads/media/`) and formatting of each generated link. FAL attachments use the reference's public URL, with its title or filename as the label. The current renderer builds typolinks. The former filelink controls `icon`, `size` and `jumpurl` still occur in setup but are unused there. |
| `newsFilesHeader_stdWrap`, `newsFiles_stdWrap.wrap` | Format the heading and wrap the complete attachment section. The marker template uses `###TEXT_FILES###` and `###FILE_LINK###`. |

## Categories

### Choosing articles

`categorySelection` accepts category UIDs or stdWrap, e.g. `categorySelection = 2,3`. Set `categoryMode` to apply the selection. On ordinary list views a valid incoming `tx_ttnews[cat]` overrides the element's selection and sets mode `1`. `latestWithCatSelector` defaults to `0` and `amenuWithCatSelector` to `1`.

| `categoryMode` | Current selection behavior |
| --- | --- |
| `0` (default) | Ignore the configured category list. |
| `1` | Match an article with at least one selected category. |
| `2` | The editor labels this “AND”. The query requires a matching category relation **and** an article category count equal to the selection count. It does not test each selected UID individually. Extra assigned categories affect the result. |
| `-1` | Retain articles with at least one category outside the selection. |
| `-2` | Retain categorized articles with none of the selected categories. |

When the selection is empty, a positive mode returns uncategorized records and a negative mode requires a category relation. `useSubCategories = 1` expands selected categories to descendants. `ignoreUseSubcategoriesForAndSelection` (default `1`) controls the UID list used by the mode-2 join. The count comparison still uses the expanded selection. `catExcludeList` excludes category UIDs from category lookups.

### Display on an article

| Property | Meaning |
| --- | --- |
| `displaySubCategories` | Include descendants when displaying assigned categories. Default `0`. This is independent of expanding the article filter. |
| `catTextMode`, `catImageMode` | Separate switches for titles and images, both default `1`. Values are `0` hidden, `1` visible without link, `2` link to the category's shortcut, `3` link to filtered news. |
| `catSelectorTargetPid` | Destination for category-selector links. Defaults to the current page. Put a news list at the destination. |
| `useSPidFromCategory`, `useSPidFromCategoryRecusive` | The first switch (default `0`) uses the first category's detail page for article links. The second (default `1`) searches parent categories if needed. The setup and reader both spell it `Recusive`. |
| `catOrderBy` | Default is the relation's sorting order for categories on an article. A category field such as `title` supplies an alternative. Override within `displayList`, `displayLatest`, `displaySingle` or `displayCatMenu`. |
| `maxCatTexts`, `maxCatImages`, `catImageMaxWidth`, `catImageMaxHeight` | Defaults are ten titles, ten images, and 25 × 25 pixels. `catTextLength` crops the assembled category-title string by bytes. Use it with plain text because cropping can cut through a link. |
| `categoryDivider`, `categoryDivider_stdWrap` | Separator between titles. The default comma receives a trailing space through `noTrimWrap`. |
| `category_stdWrap.wrap`, `categoryTitles_stdWrap`, `categoryImages_stdWrap` (display block) | Wrap the category section, the combined titles or the combined images. |
| `categoryTitleItem_stdWrap`, `subCategoryTitleItem_stdWrap`, `categoryImgItem_stdWrap`, `subCategoryImgItem_stdWrap` (display block) | Format one title or image, with separate settings for root categories and children. |

### Category selector and tree

Set the following under `displayCatMenu`. The selector lists category records from its own source folders. It links to the list configured by `catSelectorTargetPid`.

| Property | Meaning |
| --- | --- |
| `mode` | Default `nestedWraps` renders a hierarchy with per-level wraps. `tree` renders an expandable tree. `ajaxtree` loads branches on demand and includes `NewsCatmenu.js`. The historical `includePrototypeJS` flag has no reader. |
| `catPidList`, `recursive`, `includeList`, `excludeList` | Source page IDs, recursion depth, and category UIDs to include or exclude. A fixed category selection on the plugin takes precedence over these include/exclude UID lists. |
| `expandable`, `expandAll`, `expandFirst`, `showNewsCountForCategories` | Tree switches. Defaults enable expansion and open the first level, leave the entire tree collapsed below that, and omit article counts from labels. |
| `catmenuIconMode`, `catmenuIconPath`, `catmenuIconFile` | Tree icons. Mode `-1` omits icons, `0` (default) uses the record icon, `1` looks for the category image under the legacy uploads path, and `2` uses the configured file. The default custom icon is `arrow.gif` at 18 × 16. The path prefixes the custom filename. |
| `catmenuNoRootIcon`, `catmenuRootIconFile` | Hide the root icon or supply a custom root image. Root icon suppression defaults to `0`. |
| `insertDescrAsTitle`, `hideCatmenuHeader`, `catmenu_stdWrap`, `catmenuHeader_stdWrap` | Use the description for the link title (default `1`), suppress the nested-menu heading (default `0`), or format the menu and heading. |
| `catmenuItem_ACT_stdWrap`, `catmenuItem_NO_stdWrap`, `catmenuLevel1_stdWrap` | For nested wraps, style the selected link, normal links and each numbered level. Change the digit for deeper levels. The shipped setup provides levels 1–4. |

### Category rootline

Set `catRootline.showCatRootline = 1` to produce the category breadcrumb in `###NEWS_CATEGORY_ROOTLINE###`. It defaults to off. An article uses the parent chain of its first assigned category. A list can show the chain for one selected category. Within `catRootline`, `title_stdWrap` formats each title, `divider` separates titles (default is a greater-than sign with nonbreaking spaces), and `catRootline_stdWrap` wraps the chain. `linkTitles = 1` permits links when `catTextMode` is `2` or `3`.

## XML feeds

Include **News Rss Feed** after **News Settings**. It copies `plugin.tt_news` into `xmlnews.10` on a PAGE with `typeNum = 100`. Set the feed constants before the copy, or override the copied object in setup as `xmlnews.10.displayXML.…`. Open the desired news page with `?type=100`. Its source folders and detail-page destination matter just as they do for a list. [Feed constants](../Configuration/TypoScript/Rss/constants.typoscript) · [Feed setup](../Configuration/TypoScript/Rss/setup.typoscript)

| Property under `displayXML` | Meaning |
| --- | --- |
| `xmlFormat` | Default `rss2`. The marker renderer also accepts `rss091`, `rdf`, `atom03` and `atom1`. The bundled Fluid XML template implements RSS 2 only. |
| `rss091_tmplFile`, `rss2_tmplFile`, `rdf_tmplFile`, `atom03_tmplFile`, `atom1_tmplFile` | Marker template resource for the matching format, under `Resources/Private/Templates/Rss/`. Format-specific templates determine which optional elements appear. |
| `xmlTitle`, `xmlDesc`, `xmlLang`, `xmlIcon` | Channel title, description, language and image resource. Replace the example title/description. The shipped language is `en`. RSS templates use the channel image, and Atom templates use the format's description element. |
| `xmlLink`, `dontInsertSiteUrl` | The old manual used `xmlLink` for the channel home page. The current header builder sources `###SITE_LINK###` from the request site URL, although the static constants still declare `xmlLink`. `dontInsertSiteUrl = 1` suppresses that base and its use as a prefix for relative item links. |
| `xmlLimit`, `xmlCaching` | Default item count `10` and feed caching flag `1`. The XML branch uses its own limit and link caching setting. |
| `xmlCopyright`, `xmlManagingEditor`, `xmlWebMaster` | Optional rights text and editorial/technical contact emails. Both RSS templates include markers for the contact addresses. |
| `xmlLastBuildDate`, `xmlDeclaration` | The build-date switch defaults to `1`. The header derives the time from the maximum publication timestamp. Atom receives an update time regardless of this switch. The default marker XML declaration uses UTF-8. Override the complete declaration for a custom marker feed. The supplied Fluid partial declares UTF-8 itself. |
| `title_stdWrap`, `subheader_stdWrap` | Format item title and summary. The shipped feed setup escapes both, strips HTML from the summary for RSS, falls back to the body and crops the summary at 100 characters. |

[Marker feed templates](../Resources/Private/Templates/Rss) · [Fluid feed template](../Resources/Private/Fluid/Templates/Xml.html)

## Languages, labels and extension points

| Property | Meaning |
| --- | --- |
| `sys_language_mode` | By default the plugin uses the request's language aspect. In a translated list, `strict` selects default-language articles that have a translation plus all-language records. Otherwise default-language records can appear before the overlay is applied. |
| `showNewsWithoutDefaultTranslation` | Off by default. Also select records authored in the current language that have no default-language parent. |
| `redirectNoTranslToList` | Default `0`. In the strict missing-translation branch of SINGLE, the alternative is a redirect to the configured `backPid`. |
| `_LOCAL_LANG` | Override individual plugin labels per language, e.g. `plugin.tt_news._LOCAL_LANG.de.more = Weiterlesen`. Use the IDs in the [plugin language file](../Resources/Private/Language/Plugin/locallang_pi.xlf). |
| `showLangLabels`, `showFlags`, `flagPath`, `flagImage` | Historical controls for the article's `###NEWS_LANGUAGE###` marker. The static setup retains them, along with `defLangLabel` and `defLangImage`, but the current item renderer does not populate that marker. |
| `_CSS_DEFAULT_STYLE` | CSS supplied by the optional **News Styles** static include. The site can use its own stylesheet for news class names. |
| `itemMarkerArrayFunc`, `imageMarkerFunc`, `newsAmenuUserFunc`, `userPageBrowserFunc` | User functions for the final item marker array, replacement image markers, archive menu items, and list page-browser markers respectively. The plugin passes the relevant data and its own instance through `userProcess()`. |

## TypoScript examples

### Count articles in each archive month

The menu exposes the publication period and record count to its title content object. Preserve the month/year already rendered at position 10 and append the number of matching articles.

```typoscript
plugin.tt_news.archiveTitleCObject.20 = TEXT
plugin.tt_news.archiveTitleCObject.20 {
    field = count
    noTrimWrap = | (|)|
}
```

### Break a long article into pages

This example allows both explicit breaks and automatic breaks after about 450 words. The publisher can disable automatic breaks on an individual article. The pager is appended to the body, which also works in a template containing only the body marker.

```typoscript
plugin.tt_news {
    useMultiPageSingleView = 1
    maxWordsInSingleView = 450
    useParagraphAsPagebreak = 1
    appendSViewPBtoContent = 1
}
```

### More worked examples

- Render the latest articles in a shared page area. [LATEST sidebar](Integration.md#put-the-latest-three-headlines-in-a-sidebar)
- Build a category menu pointing to a list. For a fixed starting filter on the list, set `categoryMode = 1` and `categorySelection = 2,3`. These numbers identify categories. The menu's `catPidList` identifies storage pages. [Category selector](Integration.md#offer-a-category-selector)
- Switch a single plugin between list and detail when an article UID is present. [List and detail on one page](Integration.md#put-the-list-and-details-on-one-page)
- Choose the most recent article on a detail page's first visit, or supply a fixed default article. [Default article UID](Integration.md#open-a-detail-page-on-the-newest-article-by-default)
- Change the headline markup, use an alternate detail subpart, or adjust only the teaser and body wrappers. [Restyling articles](Integration.md#marker-html)

The [v14 guide](Guide-v14.md) explains the corresponding content element fields. For historical configuration examples, see the [original tt_news 3.0 supplement](Changes-3.0.md) and the [guide to the 3.0 changes](Changes-3.0-explained.md).
