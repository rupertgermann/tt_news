# tt_news guide for TYPO3 v14

Editors store articles in **News** records. A **News** content element displays those records on a page. One article can appear in the front-page teasers, a category listing and the archive, with all three linking to the same detail page.

- [Publish your first article](#publish-your-first-article) walks through the list and detail pages.
- [TypoScript configuration](Configuration.md) covers settings, defaults and examples.
- [Integration](Integration.md) covers templates, routing, languages, feeds and extension points.
- Read the [original tt_news manual](Manual.md) for the historical workflows, screenshots and TypoScript examples.
- [What changed in tt_news 3.0](Changes-3.0-explained.md) explains the changes in the [original 3.0 supplement](Changes-3.0.md) and their relevance to existing installations.

## Install and configure the extension

The v14 package requires TYPO3 CMS `^14.3`. From the Composer project root, install the extension and run TYPO3's extension setup against the intended development installation.

```sh
composer require "rupertgermann/tt_news:^14.0"
vendor/bin/typo3 extension:setup --extension=tt_news
```

Enable the site's normal content rendering. The extension's default `tt_content.tt_news` definition uses `lib.contentElement` and the **Generic** template from Fluid Styled Content. In a site using static TypoScript templates, include **News Settings**. **News Styles** supplies optional CSS. **News Rss Feed** adds the feed configuration.

For a site package that imports TypoScript from files, load the **News Settings** constants in your site's constants file.

```typoscript
@import 'EXT:tt_news/Configuration/TypoScript/constants.typoscript'
```

Load the matching setup in your site's setup file.

```typoscript
@import 'EXT:tt_news/Configuration/TypoScript/setup.typoscript'
```

For an existing installation, take a backup and test the upgrade on a copy. Sites still using the old News plugin (`tt_content.list_type = 9`) can use the upgrade wizard **Migrate tt_news plugins from list_type to CType**. It converts the content elements to `CType = tt_news`. Older releases supplied their own FAL and slug migrations. Check those steps on the appropriate intermediate release if the site still stores filenames in legacy fields or lacks slugs. The historical Extension Manager updater for tt_news 3.0 belongs to that release.

## Publish your first article

1. In the page tree, create two visible standard pages, **News** and **Article**, plus a folder called **News records**. Note their page IDs. **Article** can be hidden from menus while remaining accessible.
2. Set these constants after the News constants. Replace the three example IDs with the IDs of your own folder and pages. This makes the same records and link destinations available to both content elements.

   ```typoscript
   plugin.tt_news.pid_list = 100
   plugin.tt_news.singlePid = 102
   plugin.tt_news.backPid = 101
   plugin.tt_news.recursive = 0
   ```

   Here `100` is **News records**, `101` is the **News** list and `102` is **Article**. An editor configuring individual elements can set the same values under **Other Settings**.
3. In **Content → Layout**, add a **News** content element on **News**. In the plugin's **General Settings**, set **What to display** to **Standard list view (LIST)** and save. On **Article**, add a second **News** content element and select **Detail view (SINGLE)**.
4. In **Content → Records**, select **News records** and create a **News** record. Keep the type **News**. Enter a recognizable title, a short **Subheader** for the list and a different sentence in **Text** for the detail view. Check the **Date/Time** under **Special**, clear **Hidden**, and save. If your installation requires a category, create a **News category** in the folder and assign it to the article.
5. Open **News** on the frontend as a visitor. The article title and teaser should appear. Follow the title, check that **Article** displays the full text, then follow the return link back to **News**. Follow the generated link for this check because the detail page needs an article ID.

## Edit news

Select the storage folder in **Content → Records** to create, translate or reopen a record. The **Type** determines which fields the editor sees.

| Type | Editorial use | List link destination in the default marker renderer |
| --- | --- | --- |
| **News** (`0`) | Write a headline, subheader and full article. The slug is generated from the title and is available to site routing. | The configured detail page with this article's ID. |
| **Link internal Page** (`1`) | Write a teaser and select a TYPO3 **Page**. | The selected page. |
| **Link external URL** (`2`) | Write a teaser and enter the full **External URL**, including its scheme. | The external address. |

With the supplied Fluid list and latest-news partials, titles and images for **Link internal Page** point to the configured detail page. An integrator can override the partials to link directly to the selected page. [Fluid templates and partials](Integration.md#fluid-templates-and-partials)

| Tab | Fields and behavior |
| --- | --- |
| First tab | **Hidden** controls publication. **Title** and **Subheader** supply the headline and teaser. A normal article also has a slug and **Text**, a rich-text field. |
| **Special** | **Date/Time** is the article date, initially set to the current time. **Archive date** determines when an article enters a date-based archive. Author, author email, keywords and language information also live here. |
| **Media** | Add images from TYPO3's file list. An image reference can store a title, alternative text, description and crop. Normal articles also have **Links** and file attachments. The template controls which appear in each view. |
| **Categories & Relations** | Assign one or more **News category** records. **Related news** accepts other news records and TYPO3 pages. The link record types have a **Categories** tab. |
| **Access** | Start/end time schedule visibility. Frontend groups restrict the audience. The edit lock restricts backend editing to administrators. |

The archive date changes which lists include the article. Set an end time when the article should become unavailable to visitors. For translations, localize the original News record in the same folder and edit its translated texts. Categories and related records are assigned on the original. [Language and rendering details](Integration.md)

## Organize categories

Create a **News category** (`tt_news_cat`) in **Content → Records**. Give it a title. Leave **Parent category** empty for a top-level category, or select an existing category to form a branch. For example, put *Concerts* under *Culture*. Assign *Concerts* to an article, then filter a list to *Culture* with **Use subcategories** enabled to include it.

- **Title language overlays** holds translated titles separated by `|`. The first entry belongs to language ID 1, the second to ID 2. Keep empty positions for gaps. The plugin falls back to the main title when the requested translation is empty.
- Under **Special**, the category can carry one image, a description and a **News category shortcut** to a page. The shortcut target controls where that link opens. **Single-view page for news from this category** supplies a detail-page override when the integrator enables `useSPidFromCategory`.
- Under **Access**, set category visibility, dates and frontend groups. Configure the News record's own **Access** fields if access to its full text should be restricted.

## Configure a News content element

### General Settings

**What to display** selects one mode for the element. **Defined by TypoScript** uses the site's `plugin.tt_news.code` or `defaultCode`. Select a mode explicitly when creating the element in the backend.

| Mode | Output |
| --- | --- |
| `LIST` | A list of article teasers with links to their destinations. |
| `LIST2`, `LIST3` | List variants. The supplied marker template has six alternating item layouts for `LIST2` and three for `LIST3`. |
| `HEADER_LIST` | A compact list of headlines and dates without images. |
| `LATEST` | A short teaser list. The shipped limit is three and archived items are normally excluded. |
| `SINGLE`, `SINGLE2` | One full article selected by its link. The supplied `SINGLE2` marker template has three image positions. |
| `AMENU` | Links to archive periods. Add an archive list to display the articles for the selected period. |
| `SEARCH` | A news search form and results. The default searchable fields are title, subheader, text, author, keywords and links. |
| `CATMENU` | A hierarchy of categories that visitors can use to filter a list. |

**Order by** and **Ascending or Descending** set list ordering. The available fields are article date, archive date, author, title and type. Random order is also available. **Archive setting (for LIST)** accepts all, archived only or non-archived only.

**Category mode** controls whether the list shows all records, includes matches or excludes matches. For inclusion, **OR** accepts any selected category. **AND** checks for a matching category and compares the article's total category count with the selection count. With *Culture* and *Concerts* selected, an article tagged *Culture* and *Sport* can therefore appear. **Use subcategories** extends a selection down the tree. [Category selection rules](Configuration.md#choosing-articles)

### Template

Set a local marker template file, image dimensions, alternating layout count or layout sequence, the maximum number of items, page-browser visibility and teaser crop. A layout sequence uses TypoScript *optionSplit* to choose different layouts by item position. Leave the template field empty to use the site's template. The extension also includes Fluid templates, which the integrator can enable with `plugin.tt_news.useFluidRendering`. [Template configuration](Configuration.md)

### Category Settings

Set the display for category titles and images independently. Each can inherit TypoScript, be hidden, appear without a link, link to the category shortcut, or filter the list when clicked. Set image width and height and the maximum number of category images and titles here.

### Other Settings

| Field | What to select |
| --- | --- |
| **PageId for single news display** | The page containing `SINGLE` or `SINGLE2` (`singlePid`). |
| **PageId to return to** | The destination of the return link in the detail view (`backPid`). |
| **Page(s) with tt_news records** | The source folder or folders (`pid_list`). If both local and site settings are empty, the plugin starts at the current page. |
| **Recursive level selection** | How many levels below the source to search. Select **0 levels** for the folder alone. |
| **First image as preview** | Reserve the first image for list display when there are multiple images. Enable both preview checkboxes to apply this even to a single image. |
| **Insert pagebreak in SINGLE** | A word limit for sites using multi-page articles. The integrator enables this with `useMultiPageSingleView` and can configure a manual `pageBreakToken`. |
| **TypoScript for this content element** | Administrators can override plugin settings on this element. Keep shared settings in the site package. |

### Add an archive, category menu or search

**Archive.** Add an `AMENU` and a `LIST` to an archive page. Set the list's **Archive setting** to **SHOW ARCHIVED**. Give a visible article a past archive date, then follow a period link and check the article in the list. If the menu is on another page, set `plugin.tt_news.archiveTypoLink.parameter` to the archive list's page ID. The menu groups periods by month by default. Sites can choose quarter or year and can archive by age with `datetimeDaysToArchive`.

**Category menu.** Put a `CATMENU` above a `LIST` and assign distinct categories to two articles. Follow a category link and check which articles appear. A separate results page can be set with `plugin.tt_news.catSelectorTargetPid`. The shipped menu uses `nestedWraps`. The alternative modes are `tree` and `ajaxtree`.

**Search.** Place `SEARCH` on a page with the same record source and detail-page destination as the list. Search for a distinctive word from an article's title. To put the form and results on different pages, set `plugin.tt_news.searchPid` to a page containing another `SEARCH` element.

The feed uses the additional `XML` code through TypoScript. `CAT_RELATED` is a template section for related news by category. The 3.x `VERSION_PREVIEW` mode is absent from the v14 selector and dispatcher. [Feed and integration examples](Integration.md)

## Administration

**Editor access.** Grant the backend group access to **Records**, a database mount covering the news folder, the appropriate page permissions, and permission to read or modify `tt_news` and `tt_news_cat` as its role requires. Allow the excluded fields editors need, such as **Hidden**, **Category** and **Images**. Editors who place plugins also need access to **Layout**, `tt_content`, the **News** content type and the relevant pages. File mounts and file permissions control which media they can use.

**Category permissions.** Set **tt_news: allowed/visible categories** on a non-admin user or group to grant category branches, including descendants. The category tree uses the combined user and group mounts. Without mounts, `tt_newsPerms.tt_news_cat.includeList` can limit the selection. `excludeList` removes specific category IDs. A nonempty `allowedItems` explicitly replaces the calculated list for the tree and record checks. These are **User TSconfig** settings, separate from frontend category filters. When a non-admin cannot save an existing article, check all categories already assigned to it as well as newly selected ones and its edit lock.

**Installation-wide editor defaults.** Extension configuration exposes `requireCategories`, backend list labels (`label`, `label_alt`, `label_alt2`, `label_alt_force`), copy labeling and localization settings. The historical manual's **News Admin** module was dropped in v11. Use **Content → Records**. The historical General Record Storage Page switch is absent from the shipped extension settings. Configure the frontend article source through `pid_list` or the element's **Other Settings**.

**Rich text.** The article's `bodytext` field enables TYPO3's configured rich-text editor. In the supplied detail view, `displaySingle.content_stdWrap.parseFunc` copies `lib.parseFunc` for the body. The subheader and additional links use `lib.parseFunc_RTE`. Configure the site's RTE preset to change the editor and its TypoScript to change frontend output. The htmlArea transformations in the 3.x manual predate this setup.

**Record preview.** Configure TYPO3's record preview in Page TSconfig inherited by both the news folder and the detail page. For the example above, a normal article can use the following mapping. It sends its UID to the same request parameter as a list link.

```typoscript
TCEMAIN.preview.tt_news {
    previewPageId = 102
    fieldToParameterMap.uid = tx_ttnews[tt_news]
}
```

**Page caching.** A list page can depend on records in a different folder. If edits leave the list or detail page stale, add the relevant page IDs to the record folder's Page TSconfig. For the example above, `TCEMAIN.clearCacheCmd = 101,102` invalidates those pages when records are saved. The extension also registers `tt_news_cache` in TYPO3's caching framework for internal data.

## Troubleshooting

| Symptom | First check |
| --- | --- |
| The News content element is missing or an old plugin stopped rendering. | Check the package and schema setup, the backend group's allowed content types, and the `list_type` upgrade wizard for older records. |
| The plugin reports **No code given** or renders no content. | Set **What to display** explicitly. Check that the page renders its content column, that Fluid Styled Content or an equivalent wrapper is active, and that **News Settings** supplies the plugin configuration. |
| The list shows no articles. | Compare **Page(s) with tt_news records** and its recursive depth with the actual record location. Check **Hidden**, start/end time, frontend groups, language, category filters and archive settings. Two list elements on one page can also suppress duplicates through `excludeAlreadyDisplayedNews`. |
| A headline takes visitors to an unexpected page. | With marker rendering, check the destination for the record type above, including local and category-specific detail page settings. With Fluid rendering, inspect the link in the active list partial. |
| The detail page shows no article or returns to itself. | Follow a link from the list so the request identifies the record. Check the destination contains `SINGLE` and set `backPid` to the list page. For routed URLs, verify the site route and the article slug. |
| A category or an image is missing. | Check the category's visibility and the element's category display mode. For images, inspect the file reference, template, dimensions and first-image preview options. |
| The archive is empty or an edit is visible only in preview. | Use a visible, published article with a past archive date inside the menu's configured period. For a stale frontend page, check the page-cache invalidation on the record folder. |

## Original manual

Adapted from *EXT: news*, copyright 2000–2009 Rupert Germann, originally distributed as `Documentation/manual.sxw` under the Open Content License. This manual retains that documentation license. The extension code is licensed under GPL-2.0-or-later. [Original manual in Git](https://github.com/rupertgermann/tt_news/blob/26fba23c243d04e269bc6d40416db5465ee1a362/Documentation/manual.sxw) · [Open Content License](http://www.opencontent.org/opl.shtml)
