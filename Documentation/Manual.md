<a name="original-ext-news"></a>

# EXT: news

Extension Key: <strong>tt_news</strong>

Copyright 2000-2009, <br>
Rupert Germann, &lt;rupi@gmx.li&gt;,<br>

This document is published under the Open Content License

available from http://www.opencontent.org/opl.shtml

The content of this document is related to TYPO3

\- a GNU/GPL CMS/Framework available from www.typo3.com

## Table of Contents

- [EXT: news](#original-ext-news) &emsp; 1
  - [Introduction](#original-introduction) &emsp; 1
    - [What does it do?](#original-what-does-it-do) &emsp; 1
    - [NOTE: This manual does not contain all new features an changes from tt_news 3.0.  See document “tt_news_3.0_changes.sxw” in the extensions doc/ folder for a more detailed description of the changes in tt_news 3.0](#original-note-this-manual-does-not-contain-all-new-features-an-changes-from-tt_news-3-0-see-document-tt_news_3-0_changes-sxw-in-the-extensions-doc-folder-for-a-more-detailed-description-of-the-changes-in-tt_news-3-0) &emsp; 1
    - [Screenshots](#original-screenshots) &emsp; 3
  - [Users manual](#original-users-manual) &emsp; 7
    - [How to update:](#original-how-to-update) &emsp; 7
    - [Installation](#original-installation) &emsp; 10
    - [Quick start:](#original-quick-start) &emsp; 12
    - [The tt_news content element](#original-the-tt_news-content-element) &emsp; 15
    - [The tt_news database-record](#original-the-tt_news-database-record) &emsp; 19
    - [Categories](#original-categories) &emsp; 21
    - [The tt_news_cat database-record](#original-the-tt_news_cat-database-record) &emsp; 24
    - [The category menu (CATMENU)](#original-the-category-menu-catmenu) &emsp; 25
    - [The SINGLE view](#original-the-single-view) &emsp; 27
    - [The Archive](#original-the-archive) &emsp; 28
    - [The Search](#original-the-search) &emsp; 29
    - [Version Preview](#original-version-preview) &emsp; 30
    - [Troubleshooting](#original-troubleshooting) &emsp; 30
  - [Administration](#original-administration) &emsp; 32
    - [Link Configuration](#original-link-configuration) &emsp; 32
    - [User Tsconfig](#original-user-tsconfig) &emsp; 34
    - [Page TSconfig](#original-page-tsconfig) &emsp; 35
    - [The Rich-Text-Editor](#original-the-rich-text-editor) &emsp; 35
    - [Rights &amp; Permissions](#original-rights-permissions) &emsp; 37
    - [Caching](#original-caching) &emsp; 37
  - [Configuration](#original-configuration) &emsp; 39
    - [Files:](#original-files) &emsp; 39
    - [Reference](#original-reference) &emsp; 41
    - [TypoScript Examples:](#original-typoscript-examples) &emsp; 60
    - [Registers](#original-registers) &emsp; 62
    - [RealUrl and SimulateStaticDocuments](#original-realurl-and-simulatestaticdocuments) &emsp; 63
    - [Date and Time formats](#original-date-and-time-formats) &emsp; 65
    - [Multilanguage News](#original-multilanguage-news) &emsp; 66
    - [XML feeds from tt_news](#original-xml-feeds-from-tt_news) &emsp; 69
  - [Extending tt_news](#original-extending-tt_news) &emsp; 72
  - [List of tt_news add-ons](#original-list-of-tt_news-add-ons) &emsp; 72
  - [Sponsoring tt_news development](#original-sponsoring-tt_news-development) &emsp; 73
  - [Known problems](#original-known-problems) &emsp; 73
  - [To-Do](#original-to-do) &emsp; 73
  - [Changelog](#original-changelog) &emsp; 73

<a name="original-introduction"></a>

## Introduction

<a name="original-what-does-it-do"></a>

### What does it do?

<a name="original-note-this-manual-does-not-contain-all-new-features-an-changes-from-tt_news-3-0-see-document-tt_news_3-0_changes-sxw-in-the-extensions-doc-folder-for-a-more-detailed-description-of-the-changes-in-tt_news-3-0"></a>

### NOTE: This manual does not contain all new features an changes from tt_news 3.0.  See document “tt_news_3.0_changes.sxw” in the extensions doc/ folder for a more detailed description of the changes in tt_news 3.0

<br>
Extension for displaying and managing news.

<strong>Features:</strong>

- 3 types of news items: standard news articles, external links and links, pointing to internal pages.
- Full multilanguage support
- News-articles can be related to each other and/or to internal pages. If two news articles are related, the link back to the source article is inserted automatically.
- The view of the complete news article  (single view) can be splitted to multiple pages. Pagebreaks can be inserted manually by a userdefined “pagebreak token” or after a certain amount of words.
- All types of mediafiles can be assigned to news-articles.
- Very flexible news content-element with the following functions: several List views, Latest, Archive-menu, 2 different Single-views, Search, a menu from nested categories (CATMENU) and a special kind of single view: the “version preview”.
- The appearance of the news plugin on the website can easily be changed by editing the html-template.
- 2 different html templates included: A table-based template which is kown from older tt_news versions and a new CSS-based template (see screenshots below).
- News-categories, that can be assigned to news (multiple selections possible). Categories can also be nested to each other. News can be selected (or de-selected) for display by their categories or parent-categories.
- All category trees in BackEnd forms can be expanded and collapsed. If you have a huge category tree this will speed up the rendering of the tree significantly.
- Category-images and category-titles can act as link to a specific page or function as category-selector.
- The Single view of an article can show a list of news, having the same categories assigned as the current article.
- In the BackEnd categories can be used to configure the editing permissions for news records. A list of allowed categories can be configured for a BackEnd usergroup. If a member of this group tries to edit a news record that does have at least one category assigned that is not in this list saving of the record will be disabled.
- Internal search function with configurable “search fields” (can be combined with the category-selector function to filter results by categories).
- “Editlock”: By activating the checkbox “Restrict editing by non-Admins” a news record can be locked for editing by non-admin users.
- “Automatic archiving”: After a given number of days has passed, news are automatically in the archive, no need to set an archivedate manually for each item.
- Supports caching and Indexing: If caching is enabled news-articles are indexed by the extension “indexed search”.
- Supports “direct preview”: When the “save &amp; view” button in a news record (in the BackEnd) has been pressed the “single view” of this record will be opened on the website. (see section “Page TSconfig”)
- Several possibilities to add user-defined scripts to process the output of the extension f.e. to add your own markers and templateparts. (-&gt; see sections “Configuration/files” and “Extending tt_news” for some examples)
- Supports export to the following XML-feed formats: RSS 0.91, RSS 2, RDF Atom 0.3 and Atom 1.0.
- Supports versioning and workspaces. “Versioning preview” is supported with a special mode of the tt_news content element (VERSION_PREVIEW) which will be available if the extension “version” is installed.
- “Context sensitive help” (CSH) for all fields in the tt_news and tt_news_cat BackEnd forms.

#### New in tt_news 3.0

- New backEnd module to manage news records and categories: “news admin”
- FE plugin changes:<br>
  \- OptionSplit for many parameters (even in flexform)<br>
  \- New Display modes (CODEs) and template parts<br>
  \- Build-in processing of generic markers (thanks to Ringer Gerorg ;-) )
- Easy update: new updater script which fixes the most common migration problems
- Serious speed improvements: internal caching of processing intensive values
- Improved usability: reorganized constant editor options, plugin flexform and news record form.

See document “tt_news_3.0_changes.sxw” in the extensions doc/ folder for a more detailed description of the changes in tt_news 3.0

#### Compatibility

This version of tt_rews requires at least TYPO3 4.1.0 to run, some features require TYPO 4.2 or 4.3 (which is recommanded to use).

<strong>WARNING !! Do not install this tt_news version on TYPO3 prior to version 4.1.0 because it requires features that are not present in older TYPO3 versions. Don't even try it, because it might break your TYPO3 installation!</strong>

<strong>PHP version:</strong> tt_news should work on all PHP versions that are also supported by TYPO3 (from 5.2.x to 5.3.0).

<strong>MySQL version:</strong> 5.x.

<a name="original-screenshots"></a>

### Screenshots

- <strong>List View &amp; Archive-menu:</strong> <br>
  News extension in a two column design, showing the Archive-menu (AMENU) in the left column and the “LIST” view in the normal column.

![Grafik1](Original/manual-images/1000000000000321000002A0CBE9F3F6.png)

- <strong>Latest news:</strong> <br>

![Grafik5](Original/manual-images/10000000000000C500000155C0BF7EA6.png)

- <strong>Search-Form:</strong> <br>

![Grafik6](Original/manual-images/1000000000000230000000364D186439.png)

- <strong>Single View:</strong><br>
  For news with type “normal news” the single view shows the full article with related news, links and - not in this image - attached files and “related news by category”.

![Grafik7](Original/manual-images/100000000000023100000187CBC20121.png)

- <strong>The category menu (CATMENU)</strong><br>
  The catmenu offers 3 different render modes. The left image shows the catmenu in mode “nestedWraps”, the middle and right catmenu are working in mode “tree” or “ajaxtree”. The right one uses userdefined icons (See section “The category menu”) <br>

![Grafik62](Original/manual-images/1000020100000234000000A856F170AC.png)

- <strong>News Database record in BackEnd:</strong> <br>
  The editing form is divided in sections (Tabs) grouping fields by their purpose. Here you see all possible fields, including the secondary options. Of course it is possible to hide some fields. So the editors see only e.g. “datetime”, "title" and  "bodytext".<br>
  <br>

![Grafik21](Original/manual-images/10000201000002FF00000205FF2D414C.png)

- <strong>Tab “Relations” in the tt_news database record</strong> <br>
  The field “related news” supports the new “suggest” wizard from TYPO3 4.3

![Grafik25](Original/manual-images/10000201000003010000020B03603479.png)

- <strong>The “news-admin” Backend module</strong> <br>
  Since version 3.0 tt_news comes with a BackEnd module for managing news and news categories.

<br>

![Grafik67](Original/manual-images/1000020100000547000001BE84D8F31E.png)

<br>

<a name="original-users-manual"></a>

## Users manual

<a name="original-how-to-update"></a>

### How to update:

Did you really make a backup of your site? If yes, then go ahead and update tt_news with the extension manager. The first screen you'll see will look like this:

![Grafik9](Original/manual-images/10000201000003350000021AAB696603.png)

Note the unobtrusive “Updater Box” in the upper right corner. This box offers a direct link to the new updater script.

But first update all required database tables.

Then open the updater. Only opening the updater does not change anything in your installation, the script only reads data from the database and from the filesystem to check for setting that should be changed.

The updater screen starts with a warning message that you should read at first:

![Grafik10](Original/manual-images/10000201000002D100000297B487CA61.png)

The boxes below the warning message inform you about what checks have been done and what the results are.

The following checks are executed:

- Search for outdated static TS templates
- Search for non existing HTML templates
- Search "Startingpoint" ("pages") in FF (flexform settings)
- Search "recursive" in FF
- Search "no page Browser" in FF
- Search "listLimit" in FF

If you see only green checkmarks and “Nothing to do” messages you can stop here and quit the updater (this happens f.e. on a fresh install).

In case the updater has found something that needs to be fixed you'll see yellow exclamation marks and “DO IT” buttons.

Let's have a closer look on the “Search for outdated static TS templates” function. This function searches the database for template records (table: sys_template) with outdated references to the static TS templates from tt_news. The references to static extension templates in field “Include static (from extensions)” are stored with the path and since I moved the folder for the static templates to pi/static/ the old paths will not fit anymore. To fix those references you could edit all your TS templates, but since there could be quite a lot of these template records (depending on your sites configuration) I thought it'd be a good idea to let a script do this work. If you also think like this, click on the “DO IT” button.

The next screen tells you what the updater did:

![Grafik11](Original/manual-images/10000201000002CC000000F2280CF86B.png)

<strong>Attention:</strong> this information is only shown once. If you need it for later purpose copy it now.

Clicking the “back” link will bring you back to the main screen of the updater which should now show a changed “Search for outdated static TS templates” box:

![Grafik70](Original/manual-images/10000201000002D200000175FE747521.png)

The next function (“Search for non existing HTML templates”) works a bit different from the others because it does not replace a value by a new value – it clears the references to HTML-templates which do not exist in the filesystem from Flexforms in tt_news plugin elements (recommanded way is to set the html template in TS). The main reason for writing this function was to get rid of the old “tt_news_v2_template.html” which was inserted as default in tt_news 2.5.2. This template still existst in tt_news but I moved it to the res/ folder. If the updater finds content-elements with configured HTML templates that actually exist in the filesystem it will not touch this records.

If you click on “DO IT” you'll see which records the updater changed and which templates were missing.

![Grafik71](Original/manual-images/10000201000002CE000000E2ECC6A9C0.png)

Now go through the remaining updater functions until the main screen shows only green checkmarks.

<a name="original-installation"></a>

### Installation

<br>
Install the extension with the extension manager. If you already use an older version of tt_news that's installed in the “global” location (typo3/ext/), it's recommended to install the new extension in the “local” folder (typo3conf/ext/) without overwriting the old one. In case something fails you'll have thereby a possibility to re-establish the original installation state from where you started the update.

For further information about upgrading an existing tt_news installation to a newer one, see section “update howto”.

After the extension manager created the new database tables and fields for tt_news you should see a page with the main configuration options. Here you can configure some basic options (mostly BackEnd related).

#### Handling of Categories

#### Use "General record storage page"

You can configure the handling of news-categories  with a checkbox in the extension manager:<br>

![Grafik29](Original/manual-images/100000000000025D0000008BE07238B8.png)

<br>
The default is, to display categories only from the “General record storage page”.  For more Information about categories and the “General record storage page” have a look at the “FAQ” in section “Quickstart”.

<strong>Require categories</strong>

Check if categories are required for every news item. Note that you can require categories also through page TSConfig using "TCEFORM.tt_news.category.config.minitems=1"

#### Caching

<strong>Internal caching</strong>

If enabled tt_news caches some processing intensive information (archive period count, category count, categories) in an internal cache.

<strong>Caching Mode</strong>

Determines the cache entries lifetime and when the internal cache from tt_news will be cleared. "normal": (default) the cache entries will get the same lifetime as normal pages. The tt_news cache will be cleared when the "clear all caches" button is pressed. "lifetime": will set the livetime of cache entries to the given amount of seconds in field "cacheLifetime". The cache table is not cleared when "clear all caches" is clicked. "static": means: the lifetime of cache entries is set to zero (= unlimited). TYPO3 does not clear the tt_news cache (useful if you clear the cache with an external script or for debugging).

<strong>Cache lifetime</strong>

Lifetime in seconds of the internal cache entries (if "cachingMode" is set to "lifetime"). example: 86400 (a day), 604800 (a week)

<strong>Caching engine</strong>

Where should the cache entries from tt_news be stored. "internal": store cache records directly in the database using internal methods. "cachingFramework" Requires at least TYPO3 4.3: store cache records in the TYPO3 caching framework (in the default configuration tt_news uses the DB backend of the caching framework).

#### Labels in List Module

You can configure which field is taken as label in the web/list module. Default is to display the title as label but you can  change it f.e. to the date field (datetime) if you want to see the datetime as title.

The other options configure the alternative labels which will be shown if the title is empty. If the first alternative label is also empty, “Alternative label 2” will be displayed instead. If “Force alternative label” is activated the alternative labels will be shown always, even if the label field is not empty.

![Grafik54](Original/manual-images/1000000000000264000001399AEECDEF.png)

<strong>Example:</strong>

The author field is configured as “News label”, the title field is the “Alternative Label” and the datetime field is “Alternative Label 2”. Now the titles in lists will look like this:<br>

![Grafik55](Original/manual-images/10000000000001B9000000303C6D145C.png)

#### Localization settings

<strong>Localization mode for text fields</strong><br>
By default, all text fields (text, subheader, imagecaption ...) from a new localized news article will be prepended with "\[translate to ...\]". If this is not wanted you can disable it here.

<strong>Localization mode for images</strong><br>
The image field of a localized news article is excluded by default (images are alwas taken from the record in the default language). If you need localized images (f.e. if the images show texts) you can enable the "image" field in translated news by setting "l10n_mode_imageExclude" to 0.

<strong>Hide new localizations</strong><br>
By default, all text fields (text, subheader, imagecaption ...) from a new localized news article will be prepended with "\[translate to ...\]". If this is not wanted you can disable it here. If "l10n_mode_prefixLangTitle" is disabled the text "(copy \[#\])" will be added to the titles of this records unless "prependAtCopy" is disabled (see "prependAtCopy").

#### Prepend at copy

Here you can disable adding of the text "(copy \[#\])" to titles of copied records.

#### Category form fields

<strong>Category ordering in BackEnd trees</strong><br>
Here you can configure the the ordering of categories in the category tree in BackEnd forms.

<strong>Width of the left category field</strong><br>
This field shows the selected categories in the tt_news db-record (or parent categories in the category db-record). If "categorySelectedWidth" is set to 0 (zero) the default width (=180px) will be taken.

<strong>Width of the right category field</strong><br>
This field shows the category tree in the tt_news db-record (or in the category db-record). If "categoryTreeWidth" is set to 0 (zero) the default width will depend on the browser which displays the TYPO3 BackEnd. The default width for all browsers except IE is 280px, for IE the default width is 320px to suppress the unneeded horizontal scrollbar below the category tree.

#### Debugging

<strong>Debug caching info</strong>

Which information about internal caching should be written to devlog (extension "devlog" required)."disabled": don't write any information about caching to devlog. "cache misses": log only cache misses. "all": log cache misses and cache hits to devlog.

<strong>Debug parsetimes</strong>

Write parsetimes to devlog (extension "devlog" required).

<strong>Parsetime threshold</strong>

Execution time in seconds after which a function is logged to devlog. Default is 0.1 sec = 100ms. Means any function in tt_news which needs more time to be executed will be logged. The execution time indicates the severity of the log entry: 0-0.2 sec = 0 (info), 0.2-0.5 sec = 1 (notice), 0.5-1 sec = 2 (warning) and everything above 1 second get severerity 3 = error.

<a name="original-quick-start"></a>

### Quick start:

This section will give you a short overview about the basic setup requirements for tt_news to work. For more detailed informations you can have a look in the sections “Configuration” and “Administration” in this manual.

#### Include static extension templates

<br>
The TS-settings are splitted in 3 different parts which should be included with the “Include static (from extensions)” feature.

For the first test, open your main TS-template (in list view), scroll down to the “Include static (from extensions)”-section and include one of the “base” templates from tt_news, f.e. the “table-based tmpl”. If you dont't know how to do this -&gt; see section “Templates” in the “Getting Started” document: [http://typo3.org/documentation/document-library/tutorials/doc_tut_quickstart/0.1.0/view/1/9/](http://typo3.org/documentation/document-library/tutorials/doc_tut_quickstart/0.1.0/view/1/9/) <br>

![Grafik48](Original/manual-images/100000000000020B0000006BC9165CB0.png)

If you want to use the CSS-based HTML-template you you should include the “default CSS-styles” template too, because it contains all the formating information.

![Grafik45](Original/manual-images/100000000000020D0000006FBD700645.png)

The 4 static ext-templates offer you the following settings:

- CSS-based tmpl: includes all tt_news TS settings for the new css-based template (but no ccs default styles)

- default CSS-styles: This are the CSS-style definitions for the CSS-based template.

- News-feed (RSS 0.91, RSS 2 , RDF, Atom 0.3, Atom 1.0): Include these settings if you want to enable XML feeds from your page.

Save your TS-template and open or create a page, where you want the news to appear.

#### Creating a “news” content-element:

Click on the "create new record" link, to add a new content-element. In the next screen click on the wizard link under “Pagecontent”.

![Grafik3](Original/manual-images/100000000000016A0000007DAE46141F.png)

The page that now openingis called the “new Content Element Wizard”. At the bottom of this page you'll find an icon called “News”':

![Grafik37](Original/manual-images/10000000000001D500000090DE58A508.png)

Select it and choose the position (column): eg NORMAL:

![Grafik4](Original/manual-images/10000000000001990000006DAB7B0037.png)

A form will show up looking almost like this:

![Grafik2](Original/manual-images/10000000000002C1000003BA39657DE8.png)

It is required, to select at least one item from the "What to display" field. If you don't do this, an error message will appear instead of the news content-element. To select an item, click on its name in the right list. (For the first test choose “LIST” or  “LATEST” and leave the other settings at their defaults)

The “Startingpoint” is the page/sysfolder, where the extension looks for news-records. It is not required to set this value in this field, you can also define it with TypoScript for the whole page.  <br>
See: section “Configuration/Reference” in this manual (-&gt; pid_list)

If you don't insert a page as “Startingpoint” and no value for “pid_list” is defined by TS, the current page is used. That means the news-extension looks for news-records in the same page where the content-element is.

#### Creating a news database record:

To test the functionality of the extension you'll also need at least one news-record. Save &amp; Close the form for the News content-element and click again on the "create new record" link. <br>
Choose the "News" item from the list. <br>

![Grafik12](Original/manual-images/100000000000009B0000004DC81EE1D9.png)

A form opens, showing a news database record:

![Grafik13](Original/manual-images/100000000000027A0000011B3B225D2A.png)

Fill in some dummy information, uncheck the "Hide" checkbox and save &amp; close the form.

Assuming that you did not set a "Startingpoint" in the news content-element, and that the newly created news-record is located in the same page as the news content-element - click on the preview icon and you should see your news article in your browser.

If this is not the case, repeat the steps above. If still no news appear on your website, have a look in the section "Troubleshooting" of this document.

<a name="original-the-tt_news-content-element"></a>

### The tt_news content element

There are many ways to configure this extension. This will just get you started. For detailed configuration options take a look at the parts “[Administration](http://typo3.org/documentation/document-library/tt_news/Adminstration-90/)” and “[Configuration](http://typo3.org/documentation/document-library/tt_news/Configuration-63/)” in this manual.<br>

There are currently 4 option-sheets in the tt_news content element ("General Settings", "Template", "Category Settings" and "other settings"). First we will concentrate on General Settings because all of the required options are located in this sheet.

<strong>Notice:</strong> Most of these options can also be controlled by TS, but the settings made directly in the content element will override TS settings.

#### Sheet: General Settings

<strong>What to display:</strong>

Currently there are 7 different options in the “What to display” field (this list can be extended by other extensions). These are the function of this options:

<table>
<thead>
<tr>
<th><strong>FIELD: What to display</strong></th>
<th><strong>Description:</strong></th>
</tr>
</thead>
<tr>
<td><strong>LIST</strong></td>
<td>Displays a list of news.</td>
</tr>
<tr>
<td><strong>LIST2</strong></td>
<td>Advanced list view with 6 alternating template parts.</td>
</tr>
<tr>
<td><strong>LIST3</strong></td>
<td>Standard list view with 3 alternating template parts</td>
</tr>
<tr>
<td><strong>HEADER_LIST</strong></td>
<td>A minimalistic list view showing only the header and the date of news records</td>
</tr>
<tr>
<td><strong>CAT_RELATED</strong></td>
<td><p>Template which is used to display “related news by category” in singleview. This template shows only titles and dates of news records and looks very similar to the output of related news.</p>
<p>###TEMPLATE_SINGLE2###</p>
<p>Advanced detail view with 3 image markers.</p>
<p>###TEMPLATE_LIST2###</p>
<p>Advanced list view with 6 alternating template parts.</p>
<p>###TEMPLATE_LIST3###</p>
<p>Standard list view with 3 alternating template parts</p></td>
</tr>
<tr>
<td></td>
<td></td>
</tr>
<tr>
<td><strong>LATEST</strong></td>
<td>List the latest news. By default this is not just another “LIST” template. It lists only non-archived new-records, and it is not influenced by the archive menu selection. (This behaviour can be changed by setting “displayArchivedInLatest” to 1 -&gt; then LATEST will act like a normal LIST)</td>
</tr>
<tr>
<td><strong>AMENU</strong></td>
<td>Displays a menu of the archive divided into time periods.  See section “The Archive”.</td>
</tr>
<tr>
<td><strong>SINGLE</strong></td>
<td>Displays a single news item. See section “The SINGLE view”.</td>
</tr>
<tr>
<td><strong>SINGLE2</strong></td>
<td>Advanced detail view with 3 image markers.</td>
</tr>
<tr>
<td><strong>SEARCH</strong></td>
<td>Displays a search box and result listing for searching news. See section “The Search”.</td>
</tr>
<tr>
<td><strong>CATMENU</strong></td>
<td>Displays a category selector which shows nested categories in a hierarchical menu.  See section “The category selector”.</td>
</tr>
<tr>
<td><strong>VERSION_PREVIEW</strong></td>
<td>Displays the version preview for news articles. Basically it does the same as the SINGLE view but it displays only something when a version preview was requested.This option appears only when the extension “version” is installed. see section “version preview” for mor information.</td>
</tr>
</table>

<strong>"Order by" this field (LIST &amp; LATEST):</strong>

In this selectbox you can choose the field by which the listed news-records should be ordered. Possible options are: datetime, archivedate, author, title, type and “randomise order”.

default (= nothing selected) is to order lists by the “datetime” field and display newest items first.

With the selectbox <strong>“Ascending or Descending”</strong> you can choose the sorting order.

If you want to order or group your news by fields, not listed here, you can do this by setting those fields by TypoScript. See section “Reference“ -&gt; “listOrderBy” and “listGroupBy”

The special case “randomise order” orders the news by random.

<strong>Hint:</strong>

If you use randomly ordered news, it is required that tt_news works as USER_INT object or caching disabled.

Add this to the TS setup of the page where you want to display rendom news:

```
plugin.tt_news = USER_INT
```

<br>
f this page is on the first level of the pagetree all pages below this page will also display tt_news as USER_INT object which consumes much more processing power than a USER object which can be cached.

This can be prevented by using the 'template on next level' feature to set tt_news again to USER.

```
plugin.tt_news = USER
```

<strong>Category selection:</strong>

The display of categories in the right field of the part “Category Selection” depends on two settings: <br>
<br>
If you didn't change the default value of the “use StoragePid” switch in the plugin-configuration in the extension manager, it is <strong>required</strong> to define a "General Record Storage page" in the page-properties of the rootpage (the page with the “is root of the website” flag).

![Grafik30](Original/manual-images/10000000000001B800000052E7B0E211.png)

The "General Record Storage page" points to the folder where the tt_news  categories are stored. See “FAQ” for more information.

If you set the “use StoragePid” value to “0” in the extension manager, you should see all categories from the whole pagetree in the select box.

It's possible to select newsitems for display by their assigned categories or subcategories. A newsitem can be member of multiple categories. It's also possible to de-select news by their assigned categories of to display only non-categorized items. The “Category mode” selector offers the following options:

<table>
<thead>
<tr>
<th><strong>FIELD: Category mode</strong></th>
<th><strong>Description:</strong></th>
</tr>
</thead>
<tr>
<td><strong>Show all (don't care about selection below)</strong></td>
<td>Displays all news no matter which categories are assigned. (Don't care about the field: Category selection)</td>
</tr>
<tr>
<td><strong>Show items with selected categories (OR)</strong></td>
<td>Only news are displayed, which have at least one of the selected categories or subcategories assigned (FIELD: Category selection). If there are more than the selected categories assigned to the news record it will be shown also.</td>
</tr>
<tr>
<td><strong>Show items with selected categories (AND)</strong></td>
<td>Only news are displayed, which have <strong>all</strong> of the selected categories or subcategories assigned (FIELD: Category selection)</td>
</tr>
<tr>
<td><strong>Do NOT show items with selected categories (AND)</strong></td>
<td>News which are members of <strong>all</strong> of the selected categories or subcategories (FIELD: Category selection) will <strong>not</strong> be displayed.</td>
</tr>
<tr>
<td><strong>Do NOT show items with selected categories (OR)</strong></td>
<td>News which are members of at least one of the selected categories or subcategories (FIELD: Category selection) will <strong>not</strong> be displayed.</td>
</tr>
</table>

<strong>Use subcategories</strong>

With this switch you can configure if news items are also selected by their subcategories.

<strong>Archive setting (for LIST):</strong>

It is possible to give each news record an “archive date”. It is also possible to handle news-items automatically as archived, if they are older than a certain number of days. -&gt; see: Section "The Archive” and the part “Archive Settings” in section “Reference”.<br>
(“for LIST” means, that the archive mode is only selectable for the “LIST” view. “LATEST” is by default never showing archived items -&gt; can be changed with “displayArchivedInLatest”)

“Archive setting” gives you these options:

<table>
<thead>
<tr>
<th><strong>FIELD: Archive setting</strong></th>
<th><strong>Description:</strong></th>
</tr>
</thead>
<tr>
<td><strong>Don't Care</strong></td>
<td>Show all newsi no matter if they are archived or not.</td>
</tr>
<tr>
<td><strong>SHOW ARCHIVED</strong></td>
<td>Show only news which have reached their archive date</td>
</tr>
<tr>
<td><strong>SHOW NONARCHIVED</strong></td>
<td>Show only news which have <strong>not</strong> reached their archive date.</td>
</tr>
</table>

#### Sheet: Template

In the sheet Template, you can overwrite the html-template defined globally by TypoScript with another one.

It is not required to define a template in this place, because in most cases several news content-elements under one pagetree use the same html-template. This can be defined directly in the TS-setup or in the Constant-Editor of your main-(TS)template.

<strong>Hint</strong><br>
The best way to include your own html-template is to link it directly in TS. Add the following line by hand to your TypoScript setup or edit the default value in the [“TypoScript Object Browser”](http://typo3.org/documentation/document-library/tutorials/doc_tut_quickstart/0.1.0/view/1/9/#id2855181):

```
plugin.tt_news.templateFile = fileadmin/templates/tt_news_template.html
```

<br>
<strong>Do not edit and save the html-template in the extension directory -&gt; it will be overwritten if you update tt_news.</strong>

You can change the news display, by simply creating a new template-file for the display of news. There are 2 default template-files included in tt_news (in the folder EXT:tt_news/pi/):

- tt_news_v3_template.html: the new css-based html-template.
- news_template.tmpl: the table-based template.

The main differences between the new css based template and the “traditional” template are:

- In the new template, the visual formating is moved from TypoScript to css-styles. GlobalWraps, GlobalColors and many of the Wraps (like “title_stdWrap”) are not used anymore.
- TypoScript still plays a big role in configuration for processing parts of the output (f.e.:”age_stdWrap”) or for inserting all kinds of conditional wraps (see: “getRelatedCobj” for an example)

if you want to change the template, take a look at that file, make a copy of it and modify it to your own design. Observe the comments in the file - they are markers that define where content is inserted and which parts are used for this and that. Self explanatory to a certain degree...

<strong>Max Width/Height for images</strong>

These 2 fields offer you the possibility to set the image sizes for a certain content element different from the image sizes defined globally by TypoScript. The setting here will be applied to all images, displayed by this content element (works with: LIST, LATEST, SINGLE and SEARCH)

#### Sheet: Category settings

The sheet “Category settings” offers a range of options regarding how to display category-texts (titles) and category-images.

The default setting is “Use the settings from TS” which is “Display but no link” for images and texts.

<table>
<thead>
<tr>
<th><p><strong>FIELD: Category Image Link Mode,</strong></p>
<p><strong>Category Text Link Mode</strong></p></th>
<th><strong>Description:</strong></th>
</tr>
</thead>
<tr>
<td><strong>Use the settings  from TypoScript</strong></td>
<td>You can set the options for displaying category images and texts also by TS but this values are only recognized if this option is selected. See “catImageMode” and “catTextMode” in the Constant editor.</td>
</tr>
<tr>
<td><strong>Don't display at all</strong></td>
<td>No category images/texts will be displayed</td>
</tr>
<tr>
<td><strong>Display but no link</strong></td>
<td>Category images/texts will be displayed but not linked</td>
</tr>
<tr>
<td><strong>Act as link to category shortcut</strong></td>
<td>Category images/texts will be displayed and function as a link to the page given as category shortcut.</td>
</tr>
<tr>
<td><strong>Act as category selector</strong></td>
<td><p>Category images/texts will be displayed and function as category selector.</p>
<p>-&gt; useful for filtering search results</p></td>
</tr>
</table>

Other Category settings:

<table>
<thead>
<tr>
<th><strong>FIELD:</strong></th>
<th><strong>Description:</strong></th>
</tr>
</thead>
<tr>
<td><strong>Max width of category image</strong></td>
<td>Maximum width of category images. If one dimension of the image is larger than the given width or height, the image is downscaled.</td>
</tr>
<tr>
<td><strong>Max height of category image</strong></td>
<td>See above</td>
</tr>
<tr>
<td><strong>Max number of category images</strong></td>
<td>here you can limit the number of displayed category images</td>
</tr>
<tr>
<td><strong>Max number of categorys texts</strong></td>
<td>Same for category texts</td>
</tr>
</table>

#### Sheet: Other settings

<strong>PageId for single news display:</strong>

This tells the extension on which page the single view is located. It's not required to set a value here, cause it's more efficient to set a global value for the single view (singlePid) in the constant-Editor of your root template. See: “[Configuration](http://typo3.org/documentation/document-library/tt_news/Configuration-63/)”

<strong>PageId to Return to:</strong><br>
Here you can set an alternative page for the "back to list" link in the single view. Works of course only if the current content element is SINGLE. By default the “back to List” Link in the SINGLE view points to the page where you came from. The setting here will override a globally given “backPid”.<br>

<strong>Don't display first image in single view</strong> (firstImageIsPreview):

If you set this checkbox, the SINGLE view will not display the first image atached to the news article. The first image will only appear in LIST and LATEST view and is handled as "preview image" of the news item.<br>
(works only if more than one image is atached to the news article).

You can force this behavior even when only one image is assigned to the news record by checking the next checkbox (forceFirstImageIsPreview)

<strong>Limit: max items in LIST and LATEST</strong>

here you can set a limit only for this content-element. A value from this field will override the limits configured by TypoScript.

<strong>Don't display Pagebrowser</strong>

as the name says.

<strong>Insert pagebreak in SINGLE after this number of words</strong>

If you want to override the globally configured value for “maxWordsInSingleVIew” in the current content-element, you can insert the new value here. For more information see section “Pagebreaks” in this manual.

<strong>Starting point and Recursive level selection:</strong>

"Starting point" is used to tell the extension where the news records are stored. It is possible to select multiple ”Starting points”. This way, you are able to collect news from several folders to display them in one content-element.

If you don't insert a page as "Starting point", tt_news will look for a value for “pid_list” from TypoScript. This is the recommended way to configure many news content-elements from one central point, e.g. from the constants field in your main TS-template. -&gt; see files EXT:tt_news/static/ts_new/constants.txt &amp; EXT:tt_news/static/ts_new/setup.txt for examples. The “Starting Point” can also be set in the Constant editor.

If no value for “Starting Point” is present at all, the current page is used. (the page where you inserted the tt_news content-element).

<strong>Recursive level selection:</strong>

This tells the extension how many levels of subpages to include below the page(s) given in the "Starting point" field.

<strong>Hint</strong><br>
If you have your news not stored in a few dedicated sysfolders but scattered around in a huge pagetree it might be helpful to disable the pid_list/recursive functionality completely (see: “dontUsePidList”). Reason: TYPO3 checks each page in the pid_list for visibility and if the current FE user is allowed to see this page. When you have a very long pid_list which is generated from a whole pagetree this will take quite a lot processing power.

<strong>Typoscript for this content element</strong>

The tab “Other Settings” offers a new field “Typoscript for this content element (plugin.tt_news.\[your TS\])”. Since access to TypoScript for non-admin users is a security risk, this field is only visible for admin users. The Typoscript in this field is merged with the existing TypoScript setup for “plugin.tt_news”. If you f.i. want to add a wrap to the output of a single plugin simply write this to the TypoScript field:

```
stdWrap.wrap = <div class”myclass”> | </div>
```

<a name="original-the-tt_news-database-record"></a>

### The tt_news database-record

<strong>Field descriptions:</strong>

#### Title

The value inserted here will subsitute the marker ###NEWS_TITLE### in the html template.

#### Type

Here you can define the type of the newsitem. The different types are shown with different icons in the BackEnd. Possible types are:

<table>
<thead>
<tr>
<th><img src="Original/manual-images/100002000000001200000010B91541F7.gif" alt="Grafik58"></th>
<th><strong>News</strong></th>
<th>This type is used for normal news articles. Only these news will have a link to a single view.</th>
</tr>
</thead>
<tr>
<td><img src="Original/manual-images/1000020000000012000000101E45E45D.gif" alt="Grafik39"></td>
<td><strong>Link External page</strong></td>
<td>These news records are only showing in list views (= LIST and LATEST). The links from these news records will point directly to the URL which is configured in the field “External URL”.</td>
</tr>
<tr>
<td><img src="Original/manual-images/100002000000001200000010E0F7D798.gif" alt="Grafik60"></td>
<td>L<strong>ink internal page</strong></td>
<td>These news records are also showing only in list views. The target for these links is configured globally in the Constant editor (advanced-&gt;target for internal links)</td>
</tr>
</table>

#### Restrict editing by non-Admins

If this “editlock” is enabled non-admin users can't open this record. All other actions (hide,copy,delete,....) are also disabled.

#### Hide, Start, Stop and Access

With the fields “Hide”, “Start”, “Stop” and “Access” you can configure the visibility of the current newsitem. The settings made here will override visibility settings from categories that are assigned to this news record.

#### Date/Time

The value of this field affects several things:

- The news in lists and in the archivemenu (amenu) are ordered by this field if no other filed is selected (-&gt; see "Order by" this field in section “The tt_news content element”)
- If a value for “datetimeDaysToArchive”, “datetimeHoursToArchive” or “datetimeMinutesToArchive” is set, these value is added to the value of the datetime field and handled as archivedate. (see section “The archive” in this manual)
- The value of these field is taken for the html-template markers ###NEWS_DATE###, ###NEWS_TIME### and ###NEWS_AGE###. (all parsed through the stdWrap functions “strftime” or “age”)

For new created records the current time is inserted atomatically.

#### Archivedate

If archivedate shows a value in the past, the news record will be shown in lists showing only archived news. Of course it will disappear from lists showing only non-archived news.

#### Transl.Orig

This field appears only in translated news records and points to the translation Original. (The translation original has to be in the default language)

#### Language

This field shows the language of the newsitem. This field should be not edited by hand because its value is handled by the translation system of TYPO3.

#### Author and Email

The values of this fields will substitute the html-template markers ###NEWS_AUTHOR### and ###NEWS_EMAIL###. By default only the author will be displayed and linked to the author's email address.

<strong>Hint:</strong>

If you need an author field which is a relation to another table where the authors are stored (f.e. fe_users), install the extension “News author relations” (extkey: news_author_rel) [http://typo3.org/extensions/repository//news_author_rel/](http://typo3.org/extensions/repository//news_author_rel/) which extends tt_news by this feature.

#### Versioning Label:

The versioning label of this record. This field is only visible when the extension "versioning" (extkey version) is installed.

#### Subheader

The value of this field will substitute the html-template marker ###NEWS_SUBHEADER###. If this field is empty the value of the field “Text” is taken instead.

#### Text

This is the main text of the news article and will substite the html-template marker ###NEWS_CONTENT###.

#### No automatic pagebreaks for this record

this will disable automatic pagebreaks after a certain amount of words for this record.

#### Keywords

The content of this field is written to a TypoScript register ("newsKeywords") which can be used to insert the keywords as "&lt;meta&gt; keywords" to the page header (plugin "metatags" required). If you don't need this field for "&lt;meta&gt; keywords" you can use it as a second "subheader" field (it will substitute the template marker ###NEWS_KEYWORDS###).

#### Category

Here you can assign categories to the current news record (if this record is no translation of another record).The available categories will be displayed in a tree. The titles of the assigned categories will substite the html-template marker ###NEWS_CATEGORY###, the category images will be written to the marker ###NEWS_CATEGORY_IMAGE###. Tt's possible to control editing permissons of news articles with the assigned categories. See section “Categories” for more information.

#### Images

Here you can define images that will be shown in the news item. All images will be rendered to the marker ###NEWS_IMAGE###.

#### Caption

Field for the imagecaption which will be displayed under the image. If more than one image is assigned the value of this field can be splitted by linebreaks.

#### Image altText and Image titleText

In these fields you can define two texts that will be inserted as alt and title texts in the image html tag. If more than one image is assigned the values of these fields can be splitted by linebreaks.

#### Links

The links that are inserted here will be displayed under the "bodytext" in the news single view. They will substite the marker ###NEWS_LINKS###. This field is parsed through the stdWrap function "parseFunc" so it will be possible to enter links as typolink. F.e.: &lt;LINK http://typo3.org \_blank&gt;open typo3.org&lt;/LINK&gt;

#### Related News

In this field you can select news records or pages that will be displayed as related news. Related news with type “news” will point to the single view of the related news record. Related news with type “External URL” or “internal Link” will point to the url or page id that is inserted in the news record. Related pages will be handled as news with type “internal link”.

Related news will substite the marker ###NEWS_RELATED###.

#### Files

Here you can attach files to a newsitem. Files will substite the marker ###FILE_LINK###.

<a name="original-categories"></a>

### Categories

You can assign categories to news. That allows you to display f.e. only news with a certain category in a “LIST” content-element.

Categories can have parent categories. The category “FrontEnd plugins” in the screenshot below does have category “Extensions” selected as “parent category”, so “FrontEnd plugins” is a subcategory of  “Extensions”. If the use of subcategories for the FrontEnd is enabled the result is, that the news record with category “FrontEnd plugins” from the screenshot will also appear in a LIST that shows only the category “Extensions”.

The use of subcategories in the FrontEnd of the website has to be enabled by setting “useSubCategories=1” in the constant editor or directly in TS setup. The display of subcategories can be configured seperatly with the TS var “displaySubCategories”. Subcategories can be wrapped with another wrap than normal categories.

<strong>Example:</strong><br>
This configures tt_news to use and display subcategories. Only news with the selected categories (23,34) will be displayed. Subcategories will be wrapped with a red border.

```
plugin.tt_news {
  useSubCategories = 1
  displaySubCategories = 1
  categoryMode = 1
  categorySelection = 23,34

  displayList {
    subCategoryImgItem_stdWrap.wrap = <span style="border:1px solid red;">|</span>
    subCategoryTitleItem_stdWrap.wrap = <span style="border:1px solid red;">|</span>
  }
}
```

In the BackEnd the categories are shown in a tree view. Since tt_news 2.5.0 the category tree is expandable and collapsible.

Categories can be created with the “create new record” link like shown in the section “Quickstart”, or with the “+”(add) icon directly from the news db record.

<strong>Hint:</strong> <br>
Editing of categories directly from a news record works only for categories which are assigned to this record record. To edit a category select it in the left category field and click on the edit button (the pencil). <br>

![Grafik8](Original/manual-images/10000201000002BF000000EFF72148D0.png)

The page where new categories from the “add” wizard will be created depends on the setting of “use General Record storage page” in the extension setup. If you use the “General Record storage page” for categories, all categories will be created in this page. If you disabled  “use General Record storage page” all categories from wizards will be created in the current page.

#### Controlling editing permissions with assigned categories:

It's possible to control the editing permissions for news records with the assigned categories. This is either possible by editing the Tsconfig field of the be_user/group or – since tt_news 2.5.0 – by selecting the allowed/visible categories from a category tree in the be_user/group record. The category tree in be_user records appears only if the user is not admin. In the sreenshot below you see a be_user record where the user is only allowed to edit or assign the category “Commitees” and its subcategories.

![Grafik68](Original/manual-images/100000000000022F000002457183622E.png)

If thís user opens a news record he will only see the category “Commitees” and its subcategories.

![Grafik69](Original/manual-images/100000000000022400000092F0745A67.png)<br>
If a BE-user is restricted to certain categories he can only change news records that have these categories assigned. If he performs any action (move, delete, hide, localize, copy, version, modify) with a record that has non-allowed categories assigned an error message will be displayed and the action will be ignored.

![Grafik66](Original/manual-images/1000000000000141000000945C7FD01F.png)

Another message will be displayed in the news record above the fields "Type" and "Category". Non-selectable categories will be displayed in grey text and not linked. See screenshot below. Defining allowed categories is also possible by inserting their uids in the Tsconfig field of a be_user or be_group record.<br>

<strong>Example:</strong>

(user/group TSconfig)

```
# this enables the use of the list below
options.useListOfAllowedItems = 1
# users of this group are only allowed to save news records with the following categories:
tt_newsPerms.tt_news_cat.allowedItems = 35,36,37
```

If the BE-user with this configuration opens a record that has at least one category assigned that is not in the list of allowed items he will see the error message below. <br>

![Grafik61](Original/manual-images/10000000000002520000012261DC11FA.png)

#### The category rootline

The tt_news html template contains a marker ###NEWS_CATEGORY_ROOTLINE###. This marker will be filled with the titles of the parent categories of the first assigned category in SINGLE view or with the parents of the selected category in LIST view. It doesn't work in LIST view if more than one category is selected.

The category titles can be linked to the category shortcut page which is configured in the category db-record.

```
plugin.tt_news {
  # settings for the category rootline
  catRootline {
    showCatRootline = 1
    catRootline_stdWrap.wrap = <div class="news-catRootline">|</div>
    # if titles are linked the link points to the page which is configured as category shortcut
    linkTitles = 1
    title_stdWrap.wrap =
    divider = &nbsp;&gt;&nbsp;
  }
}
```

<a name="original-the-tt_news_cat-database-record"></a>

### The tt_news_cat database-record

The category db-record looks like this:

![Grafik18](Original/manual-images/10000000000002040000023D139094D2.png)

<strong>Field descriptions:</strong>

#### Title and Title language overlays

In the field “title language overlays” you can define titles for other languages. If you have more than one additional language, you can split the titles with the “|” symbol. <br>
<br>
<strong>Example:</strong> <br>
if you have a website with 3 languages (en,de,fr) you write the category title for the default language in the field “Title”. The titles for german an french are stored in the field “title language overlays” like this: <br>

![Grafik19](Original/manual-images/100000000000019C0000003F9A405B4F.png)

the order of the overlay titles has to be the same as the order of your system languages. <br>
In this example: en=0, german=1, french=2

#### Parent category

In the Field “Parent category” you can define the current category as a subcategory of the category which is selected in this field. That will include the current category and the newsitems which have this category assigned when the parent category is selected. This works recursive.

#### Hide, Start, Stop and Access

With the fields “Hide”, “Start”, “Stop” and “Access” you can f.e make this category and the newsitems  that have this category assigned only visible for a certain usergroup. Works recursive for subcategories.

#### Category Image

You can upload or assign an image for each news category which is shown in the CATMENU element (“catmenuIconMode = -1”) and as category images (f.e. instead of the category title). The behavour of the category titles/images can be configured in the sheet “Category settings” in the news content element.

The category titles/images can act as shortcut to a page or as “category selector” which means: the contents of a news-list ist filtered by category. Filtering by category works recursive for subcategories.

#### Category shortcut

Category titles or images can also act as shortcut to an internal page. If this is enabled and a visible page is defined as shortcut, the link from the category title or image points to this page.

#### Target for news category shortcut

With the field “Target ...” you can configure a target for the category shortcut (this setting will have priority over a global setting for link targets in your website)

#### Single-view page for news from this category

The field "Single-view page for news from this category" gives you the possibility to define a single-view page for each category. If you want to use this feature it is <strong>required</strong> to add "useSPidFromCategory = 1" to the TypoScript setup.

If a news-record has 2 or more categories assigned the SinglePid will be taken from the first category which is assigned to the news record.

#### Description

Here you can enter a description for the current category which will be shown as tooltip in the category tree in BE and in the CATMENU content element in FE. If you have long description texts (&gt;70 chars) Firefox and Mozilla will not display the tooltips correctly. Solution: There are some Firefox extensions which correct this problem. I tried "Popup Alt Attribute" which works flawless for me (see screenshot).

<strong>Example:</strong><br>
<strong>C</strong>ategory description as tooltip in the category select field:

![Grafik56](Original/manual-images/100000000000020200000063C4595A55.png)

<a name="original-the-category-menu-catmenu"></a>

### The category menu (CATMENU)

By choosing the code CATMENU in the tt_news content element or by TS a category selector will be displayed which shows nested categories in a hierarchical menu.

The catmenu can work in 2 different modes:

- <strong>tree (default):</strong> The category menu will be rendered like the categories in BE fields. The shown “tree” is build by images and can show userdefinded icons.
- <strong>nestedWraps:</strong> This mode will render a category menu where each level has its onwn wrap.

in both modes the content of the field “description” will be filled to the “alt” and “title” attributes of the catselector link so it appears as tooltip when the mouse pointer is over it. If this is not wanted it can be disabled by setting “displayCatMenu.insertDescrAsTitle” to 1.

The wraps for the complete catmenu, for the menu states (NO and ACT) and for the header of the catmenu are also used in both modes.

The CSS styles for all category menus are included in the static TS template  “default CSS styles (tt_news)”. If you're using the “table based” template for tt_news you'll have to include the CSS styles manually.

#### mode “tree”

The tree mode has some special options for configuring the icons. The option  “catmenuIconMode” configures the behaviour of the icons showing left to the category titles.  “catmenuIconMode” offers the following options:

- -1 = display no icons at all
- 0 = display the default icon (tt_news_cat.gif)
- 1 = display image from category record as icon
- 2 = display the icon which is configured as  “catmenuIconFile”  (default: EXT:tt_news/res/arrow.gif)

The icon for the “root” item of the tree (the catmenu header) can be configured separately (“catmenuRootIconFile”) or completely disabled by seetting “catmenuNoRootIcon” to 1.

The sizes for the normal icons in catmenuIconMode “1” and “2” and for the root icon can be configured separately.

##### Example:

TypoScript setup for a “catmenu” content element that looks like this:<br>

![Grafik63](Original/manual-images/10000000000000C10000008E40094F2D.png)

```
plugin.tt_news {
  displayCatMenu {
    # select root icon file
    catmenuRootIconFile = EXT:tt_news/res/tt_news_cat.gif
    # enable root icon
    catmenuNoRootIcon = 0
    # disable other icons
    catmenuIconMode = -1
  }
}
```

All other settings are included in the default TS templates (see Section “Reference” for details)

#### mode “nestedWraps”

In this mode each level of the "catmenu" has its own wrap. 1 is the first level.

##### Example:

TypoScript setup for a “catmenu” in mode “nestedWraps”:

```

plugin.tt_news {
  displayCatMenu {
    mode = nestedWraps
    # wrap for the complete "catmenu"
    catmenu_stdWrap.wrap = <div class="news-catmenu">|</div>
    # wraps for active or inactive category links in the tree
    catmenuItem_ACT_stdWrap.wrap = <img src="tslib/media/bullets/bullet1_h.gif" />|
    catmenuItem_NO_stdWrap.wrap = <img src="tslib/media/bullets/bullet1_n.gif" />|

    # wrap for level "n"
    catmenuLevel1_stdWrap.wrap = <div class="level1">|</div>
    catmenuLevel2_stdWrap.wrap = <div class="level2">|</div>
    catmenuLevel3_stdWrap.wrap = <div class="level3">|</div>
    catmenuLevel4_stdWrap.wrap = <div class="level4">|</div>
  }
}
```

After adding the CSS styles below to your website the catmenu could look like this:<br>

![Grafik64](Original/manual-images/10000000000000BF000000A781BDF10B.png)

<strong>CSS Styles:</strong>

```
.news-catmenu  {
   padding:5px 0px 0px 5px;
   margin:10px;
   border:1px solid #666;
   background-color:#F9FFE5;
}
.news-catmenu DIV IMG {
   margin:0px;
   padding: 0px 3px 3px 0px;
   vertical-align: middle;
}
```

<strong>Hint:</strong> With a function hook in the tt_news class (“userDisplayCatmenuHook”) It's possible to add a userdefined script that renders the “catmenu”.

<a name="original-the-single-view"></a>

### The SINGLE view

The complete view of a news article (single view) has some special features that are not available in LIST or LATEST.

#### Pagebreaks

When you have long articles in SINGLE view, you might want to split them into multiple pages and have a page navigation inserted to navigate between these split pages.

This can be done automatically by specifying the amount of words after that a pagebreak is inserted. When the amount of words is reached, the extension looks for the next dot (.) and inserts a pagebreak after it (default). Alternatively you can configure tt_news to insert pagebreaks only after paragraphs (an empty line in the bodytext field) by setting “useParagraphAsPagebreak=1”.<br>
You can disable this feature for each news record (“No automatic pagebreaks for this record”).

You can also add a manual pagebreak at a specific position in the text. At the desired position, enter the text: <br>
“&lt;---newpage---&gt;” (default) or the string that you configured as “pagebreakToken”. This will trigger a pagebreak at this position. On the new page, the wordcounter starts again for automatic pagebreaking. However, manual pagebreaks work even when the automatic pagebreak feature is disabled.

The subheader is by default only displayed on the first page of a single view with multiple pages. If this is not wanted the subheader can be configured to appear on all those pages by setting “subheaderOnAllSViewPages=1”.

One thing to note is the way images are handled on multiple pages. The images for the additional pages in single view are asssigned by their position in the Image-list of the news record.

Example: If you have 6 images assigned and “imageCount” for the single view set to “2”, then the first 2 images will appear on the first page, the second two images at the second page and so on.

There is a seperate marker for the pagebrowser in single view:

\###NEWS_SINGLE_PAGEBROWSER###

Alternatively it is possible to simply append the pagebrowser to the bodytext without a special marker by setting “appendSViewPBtoContent=1” (this is the default).

<strong>Example:</strong>

```
# TS setup
plugin.tt_news {
  useMultiPageSingleView = 1
  pageBreakToken = <break>
  maxWordsInSingleView = 300
  useParagraphAsPagebreak = 1
  subheaderOnAllSViewPages = 0
  appendSViewPBtoContent = 0
}
```

This will enable the pagebrowser for the Single view. The string “&lt;break&gt;” will trigger a manually pagebreak. If the text is longer than 300 words, a pagebreak will be inserted automatically after the next paragraph (an empty line in the field bodytext). The subheader will be displayed only on the first page and the pagebrowser will be rendered to its own marker (###NEWS_SINGLE_PAGEBROWSER###).

For a detailed description of the TypoScript options that are mentioned here, take a look at the section “Reference”.

#### Related news or related pages

The news records that are inserted in the field “Related news” in the tt_news db-record are shown in the single view. If those records are “normal news”, their links point to the single view of the related news article. Related news with type “link external URL” or “link internal page” will link directly to the url or page id that is configured in the news record.

Additionally to news records, relations can also point directly to internal pages. Related pages will be handled as news that link to internal pages.

tt_news can be configured to insert the link that points back from the related record to the current one automatically. This feature can be enabled by setting “useBidirectionalRelations” to 1.

The display of related news and pages is configured by TypoScript. For more information search for “getRelatedCObject” in the section reference of this manual.  The details of the link configuration can be found in the section “Link Configuration”.

#### Related news by category

The single view can also be configured to show a list of news articles with the same category as the current article. The feature is disabled by default and can be enabled by setting “showRelatedNewsByCategory=1”.

If news with the same category are found, they will be rendered as news LIST to the marker “###NEWS_RELATEDBYCATEGORY###”. The header will be rendered to the marker “###TEXT_RELATEDBYCATEGORY###”.

![Grafik65](Original/manual-images/100000000000022400000052B871CE38.png)

By default the code LIST causes tt_news to render the content to the template  ###TEMPLATE_LIST### This can be changed with “altMainMarkers” to take an userdefined template instead which f.e contains only the news titles. The template for “related news by category” is included in the file tt_news_v2_template.html -&gt; part: “###TEMPLATE_CAT_RELATED###”

##### Example:

Add the following lines to the setup field of an +ext (TS) template which is located in the page with the SINGLE view content element. Then “related news by category” should look like the screenshot above.

```
plugin.tt_news {
  # wrap for all related news by category
  relatedByCategory_stdWrap.wrap =  <dl class="news-single-related">|</dl>
  # wrap for the header
  relatedByCategoryHeader_stdWrap.wrap = <dt>|</dt>
  # globalwrap 3 is used to wrap the list items
  wrap3.wrap = <dd>|</dd>

  # change the name for template LIST to TEMPLATE_CAT_RELATED
  altMainMarkers.TEMPLATE_LIST = TEMPLATE_CAT_RELATED
  altMainMarkers.TEMPLATE_LIST.wrap = ### | ###
}
```

<strong>Hint:</strong>

If you have more than one SINGLE view in your website you can use the TypoScript condition below for changing the template part with “altMainMarkers” - It's not needed to add an +ext template to each SINGLE view page.

```
# this changes the template part for list only if a SINGLE view was requested
[globalVar = GP:tx_ttnews|tt_news > 0]
plugin.tt_news {
  altMainMarkers.TEMPLATE_LIST = TEMPLATE_CAT_RELATED
  altMainMarkers.TEMPLATE_LIST.wrap = ### | ###
}
[global]
```

<a name="original-the-archive"></a>

### The Archive

The “news Archive” is always build by two content-elements: An archive-menu (“AMENU”) element and a “LIST” element that shows only archived news-records. The links from the “AMENU” point to that “LIST” element. You can configure the pid (page ID) of the “LIST” in the Constant-editor or directly in TypoScript with “archiveTypoLink.parameter”. The “AMENU” and the (archive)-”LIST” can be on different pages or frames.

The “AMENU” content-element can be considered as a small calender that shows news by their “datetime” field. The value of the field “archivedate” has no influence on the archive-menu.

<strong>Note:</strong> Unless you're not using “Human readyble Archivedates” it is required to configure this “LIST” to show only archived items. If the LIST is set to “don't care”, it really does't care about archive settings and other archive-related parameters set from the links in the AMENU element -&gt; it will always show all news-records.

tt_news offers a nice feature called “automated archiving” (see -&gt; datetimeDaysToArchive, datetimeHoursToArchive or datetimeMinutesToArchive). If this is enabled, news records with a “datetime” field, that is older than the number of days, given in “datetimeDaysToArchive” will appear in lists showing only archived news (same works for hours and minutes).<br>
This means also, that these news records disappear from “LIST” elements showing only non-archived news and they will also disappear from “LATEST” elements.

The displaying behaviour of news content-elements showing archived news is influenced by the TS-variables “enableArchiveDate” and “datetimeDaysToArchive”, “datetimeHoursToArchive” or “datetimeMinutesToArchive”.<br>
The following example tries to give you an overview which TypoScript settings will have which effect on different news content elements.

Environment:

Today = 03.10.04<br>
datetimeDaysToArchive = 30

news-records will be handled as archived, if their datetime field is older than datetimeDaysToArchive Start (DDTAStart) =  03.09.04

Let's say, you have these news-records:

<table>
<tr>
<td><strong>News 1</strong></td>
<td>DateTime: 01.11.04 (Future)</td>
<td>ArchiveDate: 0 (empty)</td>
</tr>
<tr>
<td><strong>News 2</strong></td>
<td>DateTime: 01.10.04 (Past, after DDTAStart)</td>
<td>ArchiveDate: 0 (empty)</td>
</tr>
<tr>
<td><strong>News 3</strong></td>
<td>DateTime: 15.09.04 (Past, after DDTAStart)</td>
<td>ArchiveDate: 30.09.04 (Past)</td>
</tr>
<tr>
<td><strong>News 4</strong></td>
<td>DateTime: 01.08.04 (Past, before DDTAStart)</td>
<td>ArchiveDate: 30.08.04 (Past)</td>
</tr>
<tr>
<td><strong>News 4a</strong></td>
<td>DateTime: 01.08.04 (Past, before DDTAStart)</td>
<td>ArchiveDate: 0 (empty)</td>
</tr>
<tr>
<td><strong>News 5</strong></td>
<td>DateTime: 01.07.04 (Past, before DDTAStart)</td>
<td>ArchiveDate: 01.12.04 (Future)</td>
</tr>
</table>

<table>
<thead>
<tr>
<th colspan="8"><strong>Archive Settings</strong></th>
</tr>
</thead>
<tr>
<td><p>enable</p>
<p>Archive</p>
<p>Date</p></td>
<td><p>datetime</p>
<p>DaysTo</p>
<p>Archive</p></td>
<td></td>
<td><strong>AMENU</strong></td>
<td><p><strong>LIST</strong></p>
<p>show  archived</p></td>
<td><strong>LATEST</strong></td>
<td><p><strong>LIST</strong></p>
<p>show NON archived</p></td>
<td><p><strong>LIST</strong></p>
<p>don't care</p></td>
</tr>
<tr>
<td>0</td>
<td>0</td>
<td></td>
<td><pre><code>- 2 3 4 4a 5</code></pre></td>
<td><pre><code>1 2 3 4 4a 5</code></pre></td>
<td><pre><code>1 2 3 4 4a 5</code></pre></td>
<td><pre><code>1 2 3 4 4a 5</code></pre></td>
<td><pre><code>1 2 3 4 4a 5</code></pre></td>
</tr>
<tr>
<td>0</td>
<td>30</td>
<td></td>
<td><pre><code>- - - 4 4a 5</code></pre></td>
<td><pre><code>- - - 4 4a 5</code></pre></td>
<td><pre><code>1 2 3 - -  -</code></pre></td>
<td><pre><code>1 2 3 - -  -</code></pre></td>
<td><pre><code>1 2 3 4 4a 5</code></pre></td>
</tr>
<tr>
<td>1</td>
<td>0</td>
<td></td>
<td><pre><code>- 2 3 4 4a -</code></pre></td>
<td><pre><code>1 2 3 4 4a -</code></pre></td>
<td><pre><code>1 2 - - 4a 5</code></pre></td>
<td><pre><code>1 2 - - 4a 5</code></pre></td>
<td><pre><code>1 2 3 4 4a 5</code></pre></td>
</tr>
<tr>
<td>1</td>
<td>30</td>
<td></td>
<td><pre><code>- - 3 4 4a -</code></pre></td>
<td><pre><code>- - 3 4 4a 5</code></pre></td>
<td><pre><code>1 2 - - -  -</code></pre></td>
<td><pre><code>1 2 - - -  -</code></pre></td>
<td><pre><code>1 2 3 4 4a 5</code></pre></td>
</tr>
</table>

<del>Note that newsitems with an empty archivedate will appear in all lists.</del> Starting from version 2.5.2 newsitems without archivedate will not be displayed in the list of archived items if item is archived according to other criterias (see bugs 3930, 3714). To enable old behavior, set “compatVersion” to “2.5.0” in TypoScript setup.

<a name="original-the-search"></a>

### The Search

The tt_news search is a simple text-search that searches in a configurable list of fields (by default this fields will be searched: title, short (subheader), bodytext, author, keywords, links, and imagecaption). The default list of searchfields can be overwritten with the TS parameter “searchFieldList”.

<strong>Example:</strong>

<pre><code># this will configure tt_news to search only in the fields “title” and “short”.&#32;&#32;
plugin.tt_news.searchFieldList = title,short</code></pre>

The fieldnames in “searchFieldList” will be validated before writing them to a database query.

The search can be configured to display its results on another page (see -&gt;searchPid).

<strong>Note:</strong> The “SEARCH” element does not need a “LIST” element to display its results (if no “searchPid” is defined)

You can choose between displaying all items in the result list when opening the searchpage, or showing only the input form (see -&gt; emptySearchAtStart)

If no global “Starting point” (pid_list) is configured the “Starting Point” of the news “SEARCH” element must point to the folder where your news records are stored.

<a name="original-version-preview"></a>

### Version Preview

If the extension "version" is enabled on the system, a new "code" (VERSION_PREVIEW) will be added to the "what to display" selector in the tt_news content element. If a content element with this code exists on a page, it does nothing until the GET var "ADMCMD_vPrev" is set which indentifies a version preview. Unfortenutely the id of the page for the version preview is not configurable, so the VERSION_PREVIEW element has to be on the next displayable page above the news sysfolder in the pagetree. This doesn't work if the news folder is in the first level of the pagetree without a normal page above it.

The version preview is triggered by clicking on the red marked preview symbol in the versioning view in the BackEnd.

![Grafik57](Original/manual-images/10000000000001DC00000064C0033C9F.png)

If a version preview is displayed a message with a link to the original version of the article will be inserted above it. see “versionPreviewMessage_stdWrap” and “versionPreviewMessageLinkToOriginal_stdWrap”.<br>

![Grafik59](Original/manual-images/100000000000023F00000085AEB00557.png)

“direct preview” with the save&amp;preview button doesn't work in editforms of non-public versions of news articles -&gt; use  “version preview” instead.

<a name="original-troubleshooting"></a>

### Troubleshooting

If the news extension doesn't display anything (not even an error message) check the following:

- did you set a “static template (from Extensions)” in your TS-template?
- is the header of the content element displayed on the website? If this is the case then the news content element seems to be configured correctly
- Are there any news records in the folder where the "Starting point" field points to?
- Did you unhide the news records before saving them.
- If you typed the path to the html-template directly in the TS setup-field:  is the html-template located in the correct path? (path is case sensitive)
- Enable the admin panel (config.adminPanel=1) in your TS setup and look for error messages in the “TypoScript” section: (to see the possible TS errors set the checkboxes as shown in the screen shot below)<br>

![Grafik221](Original/manual-images/10000000000001B70000007E3890B644.png)

- clear all TYPO3 caches, clear your Browser cache.

#### FAQ

- <strong>Q:</strong> Is the singlePid required?<br>
  <strong>A:</strong> yes, since tt_news 1.3.0 it is not possible to see the single view on the f.e. LIST page when no singlePid was defined.
- <strong>Q:</strong> What means this error message: "Attempt to insert record on page '\[root-level\]' (0) where this table, tt_news_cat, is not allowed"?<br>
  <strong>A:</strong> That means, that you didn't define a "General Records Storage page"  (-&gt; see next question) and so TYPO3 tries to create the new news-category in the rootpage (page id=0).
- <strong>Q:</strong> what is the "General Records Storage page" (GRSP) and where do I have to set it?<br>
  <strong>A:</strong> If you set “use StoragePid” in the extension manager, the "GRSP" points to the page, where to look for categories that are displayed in forms in the BackEnd. The “GRSP” has to be set in the page properties of your websites rootpage (the page with “is root of the website” flag) <br>
  <br>
  Remember: The "General Records Storage page" (or “StoragePid”) is <strong>not</strong> the “Starting Point”

##### Example:

if you have a pagetree like shown in the screenshot below (and “useStoragePid” is enabled), the only page, where you have to set the "General Record Storage page", is the one named "tt_news example 1". All pages below this page will take this setting if it is not overwritten by setting this value in another page.<br>

![Grafik53](Original/manual-images/1000000000000286000000C801D548B7.png)

If your page structure requires, that the news folder(s) are not located under one pagetree, you have to set the "General Records Storage page"  for each news sysfolder <strong>and</strong> the rootpage of your site:

![Grafik16](Original/manual-images/100000000000027C0000009A8EF33BE1.png)

<a name="original-administration"></a>

## Administration

<a name="original-link-configuration"></a>

### Link Configuration

There are several kinds of links in a news record. The table below gives you an overview which parameters will affect which link. In the graphic you see the possible links in a news “LATEST” element. The links in the “LIST” elements work exactly like those in “LATEST” elements. The links in the “AMENU” are configured with the same parameters as the “Archive Link” (4). The Links in the “SINGLE” view are explained after this.

![Grafik27](Original/manual-images/1000000000000282000001945910F14B.png)

<table>
<thead>
<tr>
<th><strong>Link Description:</strong></th>
<th><strong>Link-Configuration:</strong></th>
<th><strong>Link-Configuration in Framesets:</strong></th>
</tr>
</thead>
<tr>
<td><img src="Original/manual-images/100000000000005B00000013F0D30E23.png" alt="Grafik28"></td>
<td colspan="2"><p>No special settings required</p>
<p><br>External links will use the target, given in the link-field in the news-record. If there is no target given they will use the global target for external links.<br><strong>Example:</strong></p>
<p>This will open typo3.org in the same window:<br></p>
<p><img src="Original/manual-images/10000000000000A1000000215612843C.png" alt="Grafik38"></p></td>
</tr>
<tr>
<td><img src="Original/manual-images/100000000000005B0000001391872804.png" alt="Grafik31"></td>
<td>No special settings required</td>
<td><p><strong>Required Settings:</strong></p>
<p>The global target for all links has to be defined in your main template (e.g.: PAGE_TARGET = page).</p>
<p><strong>Optional:</strong></p>
<p>If you want the news links to internal pages point to another frame, you can override the global target with this setting.</p>
<pre><code>plugin.tt_news {
  pageTypoLink.target = _top
}</code></pre></td>
</tr>
<tr>
<td><p><img src="Original/manual-images/100000000000001300000014E496C0B4.png" alt="Grafik32">Links in “normal” newsitems that points to the single-view.</p>
<p>These links are inserted to the HTML template by the ###LINK_ITEM### markers.</p>
<p><strong>Example:</strong></p>
<pre><code>&lt;!--###LINK_ITEM###--&gt;
###NEWS_IMAGE###
&lt;!--###LINK_ITEM###--&gt;&#32;</code></pre></td>
<td><p><strong>Required Settings:</strong><br>All (red-marked) links will point to the page id=132. This is the page which contains the news “SINGLE” content element (also known as: singlePid).<br></p>
<pre><code>plugin.tt_news {
  singlePid = 132
}</code></pre></td>
<td><p><strong>Required Settings:</strong><br>All (red-marked) links will point to the page id=465 and will open it in the frame that is configured as target for internal links from constants (e.g.: PAGE_TARGET = page). <br></p>
<pre><code>plugin.tt_news {
  singlePid = 465
}</code></pre></td>
</tr>
<tr>
<td><p><img src="Original/manual-images/100000000000001300000014D32AAD9D.png" alt="Grafik33"><strong>Category Shortcut</strong></p>
<p>Category link: Type “shortcut”</p>
<p>This link points to a page in the same pagetree.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  catImageMode = 2
}</code></pre></td>
<td>No special settings required</td>
<td><p><strong>Required Settings:</strong><br>For category shortcuts that point <strong>not</strong> to the same frame in which they are displayed, it is required to define the target in the “news category” db record:<br></p>
<p><img src="Original/manual-images/10000000000000C0000000226F0E48A1.png" alt="Grafik36"></p></td>
</tr>
<tr>
<td><p><img src="Original/manual-images/10000000000000130000001490CD5D32.png" alt="Grafik34"><strong>Catselector</strong></p>
<p>Category link: Type “category-selector”<br>This link will filter the displayed news or archivemenu-items by category.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  catTextMode = 3
}</code></pre></td>
<td>No special settings required</td>
<td><p><strong>Required Settings:</strong></p>
<p>If the catselector links should point to the current frame, there is no special setting required.</p>
<p>If the catselector links should point to another  frame, add this to your TS setup:<br></p>
<pre><code>plugin.tt_news {
  itemLinkTarget = page
  catSelectorTargetPid = 78
}</code></pre>
<p>with this setting the catselector links point to page id=78 in the frame named “page”.</p></td>
</tr>
<tr>
<td><p><img src="Original/manual-images/1000000000000013000000146CB1C4F9.png" alt="Grafik35"><strong>Archive Link</strong></p>
<p>- used in the “LATEST” element (example html-template) for the link that points to the page with the archive listing (marker: ###GOTOARCHIVE###)<br><br>- and used for links in the “AMENU” element (archive menu). If you want the links in the archive menu point to another page, you can enter the PID of this page here.</p></td>
<td colspan="2"><p><strong>Required Settings:</strong></p>
<pre><code>plugin.tt_news {
  archiveTypoLink.parameter = 34
}</code></pre>
<p>In the example the “Archive Link” in the LATEST element points to the page with id=34. This page contains an “AMENU” content-element. The links in the “AMENU” element are configured with the same settings, but those links expect a page with a “LIST” element as target. That page is configured to list only archived newsitems. <br>If you set this value from the Contstant-Editor for all news content-elements, this “LIST” has to be on the same page as the “AMENU”. The target for this link is configured as the global PAGE_TARGET in constants.</p>
<p>See section “The Archive” for more information about linking the “AMENU” to other news content elements or pages.</p></td>
</tr>
<tr>
<td><p><strong>Pagebrowser links</strong></p>
<p>(not in the graphic)</p></td>
<td colspan="2"><p>No special settings required.</p>
<p>The pagebrowser links in “LIST” view will point to the global “PAGE_TARGET” if one is defined in the constants.</p></td>
</tr>
</table>

<strong>Links in the “SINGLE” view</strong>

Some of the link-types in the single view are configured with the same parameters as shown in the table above:

- Links to internal pages (see -&gt; getRelatedCObject)
- Links to external URLs (see -&gt; getRelatedCObject)
- Category-links that point to category-shortcuts (2) (the catselector mode will not work - and does not make sense - in single view)

<table>
<thead>
<tr>
<th><strong>Link Description:</strong></th>
<th><strong>Link-Configuration:</strong></th>
<th><strong>Link-Configuration in Framesets:</strong></th>
</tr>
</thead>
<tr>
<td><img src="Original/manual-images/100000000000001300000014DA0B52B1.png" alt="Grafik40"><strong>Links to “related news”</strong></td>
<td colspan="2"><p>No special settings required</p>
<p>(see -&gt; getRelatedCObject )</p></td>
</tr>
<tr>
<td><img src="Original/manual-images/1000000000000013000000135D5FAEF6.png" alt="Grafik41"><strong>Links to Files</strong></td>
<td colspan="2"><p>The links to files are configured with the “filelink” object.</p>
<p>(see -&gt; newsFiles)</p></td>
</tr>
<tr>
<td><img src="Original/manual-images/100000000000001300000013D99D5B82.png" alt="Grafik42"><strong>News Links</strong></td>
<td colspan="2"><p>The news “Links” are parsed through the “general_stdWrap”.</p>
<p>(see -&gt; general_stdWrap)</p>
<p><strong>Hint:</strong></p>
<p>you can add “typolinks” to this field:<br></p>
<pre><code>&lt;LINK <a href="http://mysite.com/">http://mysite.com</a> _blank&gt;open mysite&lt;/LINK&gt;</code></pre>
<p><br>This will open the linked site in a new browser window. The link will appear as “open mysite” in SINGLE view.</p></td>
</tr>
<tr>
<td><img src="Original/manual-images/1000000000000013000000132A0238BA.png" alt="Grafik43"><strong>Back-Link</strong></td>
<td colspan="2"><p>This links points to the last “LIST” or “LATEST” view. Usually the page that linked to the “SINGLE” view.</p>
<p>(see -&gt; backPid)</p></td>
</tr>
<tr>
<td><img src="Original/manual-images/100000000000001300000013B79831EC.png" alt="Grafik44"><strong>Image Link in Single view</strong></td>
<td colspan="2"><p>No special settings required, in the default configuration these links point to a javascript that opens the image in a pop-up window.</p>
<p>(see -&gt; imageWrapIfAny )</p></td>
</tr>
<tr>
<td><p>Email link</p>
<p>Text Links in news bodytext</p></td>
<td colspan="2"><p>No special settings required</p>
<p>This links use the global settings for links</p></td>
</tr>
<tr>
<td><p><strong>Search page id</strong></p>
<p>(not in the graphic)</p></td>
<td colspan="2">If you want the search button in the “SEARCH” content element point to another page than the current you can define this page as “searchPid”. (see -&gt; searchPid )</td>
</tr>
</table>

![Grafik17](Original/manual-images/1000000000000202000001C9CBBFC698.png)

<a name="original-user-tsconfig"></a>

### User Tsconfig

You can configure many options of the tt_news BE-form by editing the TSconfig field of the BE-user or the  BE-Group this user is a member of.

![Grafik141](Original/manual-images/10000000000001BD0000004480F09C47.png)

##### Examples:

- This will enable the use of “allowed categories” and adds the categories with uids 23,43,12 to this list (see section “Categories” for mre information)

```
options.useListOfAllowedItems = 1
tt_newsPerms.tt_news_cat.allowedItems = 35,36,37

```

- This will exclude the categories with uids 1,2,3 from showing in the category tree in BE-forms:

```
tt_newsPerms.tt_news_cat.excludeList = 1,2,3

```

- This will show only the categories with uids 4,5,6 in the category tree in BE-forms:

```
tt_newsPerms.tt_news_cat.includeList = 4,5,6
```

- This will add a "Save &amp; New" button to news and news-categories BE-forms

```
options.saveDocNew.tt_news = 1
options.saveDocNew.tt_news_cat = 1
```

- This will remove the "Delete" button from the news categories form.

```
options.disableDelete.tt_news_cat = 1
```

- This will set the field “hidden” in new created news articles to 0 (=visible)

```
TCAdefaults.tt_news.hidden = 0

```

If you click on the "TS" button in the right of the textarea you'll see all possible options in a pop-up window.

More information about “User TSconfig” can be found here: [http://typo3.org/documentation/document-library/references/doc_core_tsconfig/4.0.0/view/1/2/](http://typo3.org/documentation/document-library/references/doc_core_tsconfig/4.0.0/view/1/2/)

<a name="original-page-tsconfig"></a>

### Page TSconfig

Since tt_news 2.2.0 it's possible to open a news article in the SINGLE view when clicking the “save &amp; preview” button in the news record in the BackEnd (works only in the “Live” workspace). The “singlePid” for the page who should open the SINGLE view has to be configured in the Page TSconfig of the folder with the news records. This page can be the normal SINGLE view page for your website it could also point to another page which contains a tt_news content element with code SINGLE.

##### Example

This will open the page with id 37 when clicking on the “save &amp; preview” button in a news record:

```
tx_ttnews.singlePid = 37
```

If you, e.g. want to hide only certain options of some fields for BE-Users, you can do this by editing the Page-TSconfig of the folder where your tt_news db-records are stored. (these settings will affect all BE users including those with admin rights)

##### Example

This will remove the option "external Url" (type=2) from the "type" field in the tt_news db-record:

```
TCEFORM.tt_news.type.removeItems = 2

```

<a name="original-the-rich-text-editor"></a>

### The Rich-Text-Editor

I recommend to use the extension “[htmlarea RTE](http://typo3.org/extensions/repository/search/rtehtmlarea/)” (extkey: rtehtmlarea) instead of the RTE (extkey: rte) which is included in your TYPO3 package. One big advantage of rtehtmlarea is, that it works on almost all browsers and operating systems. The classic RTE works only in Internet Explorer because it depends on some ActiveX-controls which are (fortenutely) not available in other browsers.

Since tt_news v1.4.2 the RichText-Editor for news is configured like the RTE for normal content (e.g. Text, Text w/image). This is done at three places:

<strong>1.</strong> By this line in tca.php:

```
[line: 405]
'0' => Array('showitem' => 'title,type;;1;;,datetime;;2;;1-1-1,author;;3;;,short,bodytext;;4;
richtext[paste|bold|italic|underline|formatblock|class|left|center|right|orderedlist|unorderedlist|
outdent|indent|link|table|image]:rte_transform[flag=rte_enabled|mode=ts];4-4-4,no_auto_pb,
--div--;Relations,category,image;;;;1-1-1,imagecaption;;5;;,links;;;;2-2-2,related;;;;3-3-3,
news_files;;;;4-4-4'),
```

which confgures which buttons or features will be available in the RTE-interface and it sets also the basic “transformation mode” (mode=ts). The transformation mode defines how the content of the field is changed while storing it in the database and while getting it back from the database. A nice graphic that shows how and where transformations work, can be found on this page: [http://typo3.org/documentation/document-library/core-documentation/doc_core_api/4.0.0/view/5/2/](http://typo3.org/documentation/document-library/core-documentation/doc_core_api/4.0.0/view/5/2/)

<strong>2.</strong> If the extension “css_styled_content” is enabled, the transformation mode is changed to “ts_css” by adding this lines as “default pageTSconfig”:

```
# RTE mode in table "tt_news"
RTE.config.tt_news.bodytext.proc.overruleMode=ts_css
```

This mode enables the use of CSS-classes for formatting the contents of the news record (e.g. HTML-lists will be generated with tags like &lt;ul&gt;,&lt;li&gt; and &lt;ol&gt;, headers will be rendered as &lt;h1&gt; - &lt;h6&gt;... for a detailed view on the changes between the different transformation modes take a look at this page: [http://typo3.org/documentation/document-library/core-documentation/doc_core_api/4.0.0/view/5/2/#id2828212](http://typo3.org/documentation/document-library/core-documentation/doc_core_api/4.0.0/view/5/2/#id2828212)

<strong>3.</strong> The third part of the RTE configuration is done by this line in the file static/ts_new/setup.txt or static/ts_old/setup.txt in the extension dir (the settings in these files will be enabled by adding one of them as “static templates from extensions” to your TS template):

```
plugin.tt_news.general_stdWrap {
    parseFunc < tt_content.text.20.parseFunc
}
```

The “general_stdWrap” is used additionally to the normal standardWraps (f.e. subheader_stdWrap) for the following fields: “author”, “subheader”, “text” and “links”. That means, the processing of these fields can be changed by modifying one line of TypoScript. If this behaviour is not wanted for a certain site, it can be disabled by clearing the “parseFunc”:

```
plugin.tt_news.general_stdWrap {
    parseFunc >
}
```

But then you'll have to add a “parseFunc” to every field which contents should be processed (f.e. to find mailadresses in the text and add &lt;a href=”mailto:...” to them).

“&lt; tt_content.text.20.parseFunc” means, that the parseFunc-configuration from the field “text” from tt_content is also taken  for the tt_news-fields which are processed by the “general_stdWrap”. If you want to change the configuration of “tt_content.text.20.parseFunc”, open this value in the “TypoScript Object Browser” (see screenshot at the begínning of the section “Reference”).

If you want to change the appearance of the RTE in BE forms, you can overwrite the default settings in “page TSconfig”. To see the current TSconfig settings for your site, you can use the tool: “View TS config fields content” from “Web&gt;Info, page TSconfig”. <br>

![Grafik14](Original/manual-images/100000000000035F0000013A79C92A08.png)

The RTE configuration can also be changed by  “RTE.default” settings added by other extensions. If you have the extension “CSS_styled_content” installed, and you did not change the default setting: “Set PageTSconfig by default=on”, this value will overwrite the transform settings for tt_news given in tca.php (the codeline above).

The following table shows the pageTSconfig settings for the site, from the screenshot above (“RTE.default” means that in this site the RTE processing for tt_news is configured like the processing for tt_content). All settings are done in the page “tt_news example 1” (is root-page). The sysfolder for news is located under this page, so the settings from the “root-page” will also affect this folder.

<table>
<thead>
<tr>
<th><strong>Template settings</strong></th>
<th><strong>EXT:css_styled_content</strong></th>
<th><strong>Add to Page TS-config:</strong></th>
</tr>
</thead>
<tr>
<td>content(default)</td>
<td>Installed</td>
<td><pre><code>RTE.default {&#32;
  proc {&#32;
    preserveTables = 1
    overruleMode = ts
  }
}</code></pre></td>
</tr>
<tr>
<td>content(default)</td>
<td>Not installed, or pageTS config not added by default.</td>
<td><pre><code>RTE.default {&#32;
  proc {&#32;
    preserveTables = 1
    overruleMode = ts
  }
  showButtons = table
}</code></pre></td>
</tr>
<tr>
<td>css_styled_content</td>
<td>Installed</td>
<td>no special settings needed. The “overrule mode” is added to the default pageTSconfig.</td>
</tr>
</table>

<strong>Notice:</strong> <br>
If your news sysfolders are not located under your website's “root-page” you'll have to add the settings from the table above to the PageTSconfig of your news sysfolders.

##### Example:

The settings that start with “RTE.default” will affect the RTE for tt_news and tt_content (and all RTEs from other extensions). If you want to configure the RTE for tt_news different from the RTE for tt_content, the syntax looks like this (pageTSconfig):

<pre><code>RTE.config.tt_news.bodytext {&#32;
  proc {&#32;
    preserveTables = 1
    overruleMode = ts_css
  }
  showButtons = textcolor,bgcolor
}</code></pre>

for further details see:

[http://typo3.org/documentation/document-library/rtehtmlarea/](http://typo3.org/documentation/document-library/rtehtmlarea/)

[http://typo3.org/documentation/document-library/extension-manuals/rtehtmlarea/current/](http://typo3.org/documentation/document-library/extension-manuals/rtehtmlarea/current/)

[http://typo3.org/documentation/tips-tricks/customizing-the-rich-text-editor/](http://typo3.org/documentation/tips-tricks/customizing-the-rich-text-editor/)

[http://typo3.org/documentation/document-library/core-documentation/doc_core_api/4.0.0/view/5/1/](http://typo3.org/documentation/document-library/core-documentation/doc_core_api/4.0.0/view/5/1/) <br>

<a name="original-rights-permissions"></a>

### Rights &amp; Permissions

The basics about the Rights &amp; Permissions concepts of TYPO3 can be found in the "getting started" document: [http://typo3.org/documentation/document-library/tutorials/doc_tut_quickstart/0.1.0/view/1/12/#id2856932](http://typo3.org/documentation/document-library/tutorials/doc_tut_quickstart/0.1.0/view/1/12/#id2856932)

for some advanced options see section “MOD” in “doc_core_tsconfig”: [http://typo3.org/documentation/document-library/references/doc_core_tsconfig/4.0.0/view/1/3/#id2798076](http://typo3.org/documentation/document-library/references/doc_core_tsconfig/4.0.0/view/1/3/#id2798076)

<a name="original-caching"></a>

### Caching

Since version 1.4.0 tt_news supports caching and thus indexing by the indexed_search extension. Now the problem appears that you'll have to clear the cache for the e.g. “Homepage” to see the changes you made in a news article that is located in the news sysfolder.

This can be done automatically.

##### Example:

in the small pagetree below, the news articles are located in the sysfolder "News db Records". The page "Home"(647) shows a news LATEST content element in the left column and the page "News"(637) and its subpages show other news content elements.

If a user changes an item in the news sysfolder, the pages "Home" and "News" will still show the same content (assuming that caching is enabled).

If you add the following parameters to the PageTSconfig of the news sysfolder, the cache for the pages configured in the “clearCacheCmd” is automatically cleared by saving a news record in this folder.

<pre><code>TCEMAIN.clearCacheCmd = 647,637&#32;&#10;
</code></pre>

![Grafik15](Original/manual-images/10000000000002AF0000008593A13A81.png)

for more options see: [http://typo3.org/documentation/document-library/references/doc_core_tsconfig/4.0.0/view/1/3/#id2798076](http://typo3.org/documentation/document-library/references/doc_core_tsconfig/4.0.0/view/1/3/#id2798076)

<a name="original-configuration"></a>

## Configuration

If you want to modify some global values of the TypoScript configuration, used for the news display, take a look at the "Constant Editor". To open it, click on "Web/Template" in the left-frame menu, choose the page with the root-template in the pagetree and select "Constant Editor" from the menu in the upper right corner.

![Grafik81](Original/manual-images/10000000000001900000007EBB8F3D7B.png)<br>
To change any options you don't find there, take a look at the "TypoScript Object Browser" (TSOB):

![Grafik201](Original/manual-images/10000000000002890000016A3F9DB3F4.png)

More information about the TSOB can be found here: [http://typo3.org/documentation/document-library/tutorials/doc_tut_quickstart/0.1.0/view/1/9/#id2855181](http://typo3.org/documentation/document-library/tutorials/doc_tut_quickstart/0.1.0/view/1/9/#id2855181)

The default values for the tt_news TypoScript configuration are stored in the file setup.txt in one of the “static” folders in the extension directory. For a list of all possible (tt_news specific) options see the table "Reference" below.

Some options e.g. for "stdWrap" or "typolink" are explained in the Typo-Script Reference (TSref) which can be found here: [http://typo3.org/documentation/document-library/references/doc_core_tsref/current/](http://typo3.org/documentation/document-library/references/doc_core_tsref/current/)

<a name="original-files"></a>

### Files:

<table>
<thead>
<tr>
<th><strong>File:</strong></th>
<th><strong>Description:</strong></th>
</tr>
</thead>
<tr>
<td>pi/class.tx_ttnews.php</td>
<td>Main PHP-class used to display news. Called from a USER cObject with "userFunc = user_news-&gt;main_news"</td>
</tr>
<tr>
<td>class.ext_update.php</td>
<td>This is the tt_news updater</td>
</tr>
<tr>
<td>class.tx_ttnews_catmenu.php</td>
<td>This class renders the CATMENU in “tree” mode.</td>
</tr>
<tr>
<td>class.tx_ttnews_tcemain.php</td>
<td>Class with that uses two hooks from class.t3lib_tcemain.php to prevent saving of news or category records which have categories assigned that are not allowed for the current BE user.</td>
</tr>
<tr>
<td>class.tx_ttnews_treeview.php</td>
<td>This class builds the “category tree” in BE forms and checks for recursive categories</td>
</tr>
<tr>
<td>class.tx_ttnews_itemsProcFunc.php</td>
<td>Contains the function, that adds “extra codes” to the “What to display” selector</td>
</tr>
<tr>
<td>pi/news_template.tmpl</td>
<td>The table-based tt_news template file.</td>
</tr>
<tr>
<td>pi/news_help.tmpl</td>
<td>Template, which is displayed when using the news extension without setting a value for "code"</td>
</tr>
<tr>
<td>res/tt_news_languageMenu.php</td>
<td>Changed version of the example_languageMenu.php. This script keeps the link-variables from tt_news.</td>
</tr>
<tr>
<td>res/example_itemMarkerArrayFunc.php</td>
<td>Example for processing user-defined Markers with the userfunction: “itemMarkerArrayFunc”. (See file for description and needed TS setup)</td>
</tr>
<tr>
<td>res/example_amenuUserFunc.php</td>
<td>Example for processing the archive menu items by a user function (“amenuUserFunc”). The scripts divides the Archive menu to years. See file for description and needed TS setup.</td>
</tr>
<tr>
<td>res/example_imageMarkerFunc.php</td>
<td>Example for processing the image(s) by a userfunction (“imageMarkerFunc”): adds different wraps to the images in single view (see comments in file for needed TS-settings)</td>
</tr>
<tr>
<td>res/example_userPageBrowserFunc.php</td>
<td>Example for the pagebrowser userfunction (“userPageBrowserFunc”): this file includes two alternative pagebrowser-functions. With both pagebrowsers it is possible, to use html-code like images for the “next” and “previous” links. (See file for description and needed TS setup)</td>
</tr>
<tr>
<td><p>folders:<br>static/ts_new</p>
<p>static/css</p>
<p>static/ts_old</p>
<p>static/rss_feed</p></td>
<td>these are the static extension templates: “CSS-based tmpl”,”default CSS-styles”,”table-based tmpl” and “RSS-feed (type=100)”</td>
</tr>
<tr>
<td>pi/tt_news_v2_template.html</td>
<td>The new CSS based html-template</td>
</tr>
<tr>
<td>res/tt_news_v2_styles.css</td>
<td>CSS styles for the new HTML template.(this file contains the same style information as the static ext-template “default CSS-styles”)</td>
</tr>
<tr>
<td><p>res/rss_0_91.tmpl</p>
<p>res/rss_2.tmpl</p>
<p>res/atom_0_3.tmpl</p>
<p>res/atom_1_0.tmpl</p>
<p>res/rdf.tmpl</p></td>
<td>The xml templates for web feeds as RSS 0.91, RSS 2, RDF, Atom 0.3 and Atom 1.0.</td>
</tr>
<tr>
<td>res/realurl_localconf.txt</td>
<td>Example Configuration for tt_news with RealUrl</td>
</tr>
</table>

<a name="original-reference"></a>

### Reference

<strong>plugin.tt_news properties: TS configuration.</strong>

#### General Settings

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>templateFile</td>
<td>resource</td>
<td><p>The HTML-template. (See examples: "pi/news_template.tmpl" and “pi/tt_news_v2_template.html” in the ext/tt_news folder). You can define a template for a complete pagetree, a certain page or even a single content element in your TS setup, in the Constant Editor or in the content.element.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  templateFile = fileadmin/my_templates/tt_news.html
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>pid_list</td>
<td>string / stdWrap</td>
<td><p>The page id (pid), or list of pids of the folder(s), where your news are stored in (also known as “Starting point”). If this value is not set, and the “Starting point” field in the news content-element is also empty, the current page is used. <br>Accepts multiple pids comma separated!</p>
<p><strong>Example:</strong></p>
<pre><code># clear the value
plugin.tt_news.pid_list &gt;
# display news records located in page 582 &amp; 584
plugin.tt_news.pid_list = 582,584</code></pre>
<p><strong>Note:</strong> <br>“Starting Point / pid_list” has nothing to do with the “Storage Pid” (General Record Storage page), which is used for news-categories).</p></td>
<td></td>
</tr>
<tr>
<td>dontUsePidList</td>
<td>boolean</td>
<td><p>In sites with huge pagetrees where it is needed to have the news not in a few sysfolders but in the complete pagetree the check for the pid_list in tt_news can be a big performance eater because thousands of pages have to be checked for visibility and added to the sql query. With “dontUsePidList” enabled it is possible to disable the use of the parameters "pid_list" and "recursive" for tt_news related queries.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.dontUsePidList = 1</code></pre></td>
<td></td>
</tr>
<tr>
<td>recursive</td>
<td>Int / stdWrap</td>
<td><p>If this is given, the “pid_list” is extended by the number of recursive levels.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.recursive = 3</code></pre></td>
<td></td>
</tr>
<tr>
<td>code</td>
<td>string / stdWrap</td>
<td><p>Code to define, what the script does.</p>
<p><br><strong>Example:</strong></p>
<pre><code>plugin.tt_news.code = LATEST</code></pre></td>
<td></td>
</tr>
<tr>
<td>singlePid</td>
<td>int+ / stdWrap</td>
<td><p>Page id of the page where single news are displayed (name changed in tt_news 1.6.0).</p>
<p>Here you can define a page to be used for display of a news item with the “SINGLE” template-part. This setting can also be done in the constant editor or directly in the content element. (the settings done directly in the content element will override settings you made by TS, but they will only affect these certain content element.)</p>
<p><br><strong>Example:</strong></p>
<pre><code># singlePid for a news element inserted by TS
plugin.tt_news.singlePid = 590</code></pre>
<p><strong>Notice:</strong> setting at least one page with a SINGLE news content element as “singlePid” is <strong>required</strong> (since tt_news 1.3.0)</p>
<p>-&gt; if there's no “singlePid” defined the links that should point to the single view don't work.</p>
<p>The old var-name “PIDitemDisplay” does not work for links to related news anymore (since tt_news 1.6.3)</p></td>
<td></td>
</tr>
<tr>
<td>allowCaching</td>
<td>boolean</td>
<td>Allow caching of news.</td>
<td>1</td>
</tr>
<tr>
<td>limit</td>
<td>int+ / stdWrap</td>
<td>The maximum number of news-records showing in “LIST” view.</td>
<td>7</td>
</tr>
<tr>
<td>latestLimit</td>
<td>int+ / stdWrap</td>
<td>The maximum number of news-records showing in “LATEST” view.</td>
<td>3</td>
</tr>
<tr>
<td>alternatingLayouts</td>
<td>Int+</td>
<td><p>Indicates how many alternating designs the news-script should expect in the html-template.</p>
<p><strong>Example:</strong></p>
<p>If you define a subpart like: <br>"&lt;!--###NEWS###--&gt; ... &lt;!--###NEWS###--&gt;"<br>this is used all the time.</p>
<p>If you define a similar subpart:</p>
<p>"&lt;!--###NEWS_1###--&gt; ... &lt;!--###NEWS_1###--&gt;"</p>
<p>which might show another set of colors, this is used every second time instead of the default! This is because "alternateLayouts" is set to 2.</p>
<p>If you define a similar subpart</p>
<p>"&lt;!--###NEWS_2###--&gt; ... &lt;!--###NEWS_2###--&gt;" ...</p>
<p>this will be used every third time IF (!) "alternateLayouts" is set to 3. If you do not set it to 3, the first two aternating designs will be used only.</p></td>
<td>2</td>
</tr>
<tr>
<td>altMainMarkers</td>
<td><em>(array of strings)</em></td>
<td><p>Lets you specify alternative subpart markers for the various main template designs in the news template</p>
<p>This is the list of main subparts you can override:</p>
<p><strong>Properties:</strong></p>
<pre><code>TEMPLATE_LATEST
TEMPLATE_LIST
TEMPLATE_SINGLE
TEMPLATE_SINGLE_RECORDINSERT
TEMPLATE_ARCHIVE
TEMPLATE_SEARCH
TEMPLATE_ARCHIVE_NOITEMS
TEMPLATE_HEADER_LIST
TEMPLATE_CAT_RELATED
/+ stdWrap</code></pre>
<p><strong>Example:</strong></p>
<p>This example changes the main subpart marker for the regular news single item display from the default ###TEMPLATE_SINGLE### to the custom supplied design ###SINGLE_CUSTOM### (found in the same template HTML-file)</p>
<pre><code>
plugin.tt_news {
  altMainMarkers.TEMPLATE_SINGLE =   SINGLE_CUSTOM
  altMainMarkers.TEMPLATE_SINGLE.wrap = ### | ###
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>compatVersion</td>
<td>version</td>
<td><p>Alters behavior of tt_news to be compatible with certain previous version. The value is not set by default, which means “current version”. Value must be a valid version string (i.e. include three numbers separated by period). Currently the following values are checked by extension:</p>
<ul>
<li><p>2.5.0 or below</p></li>
<li><p>LIST view in archive mode will show not only archived items but also any item without archivedate set</p></li>
</ul></td>
<td></td>
</tr>
</table>

#### Settings for Links:

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>useHRDates</td>
<td>boolean</td>
<td><p>Use human readable dates: This enables the use of the GETvars “year” and “month” for archive links instead of the non-readable vars “pS”, “pL” and “arc”. Now it's possible to have realUrls like this:<br></p>
<p><a href="http://www.example.com/news/archive/2005/04/">http://www.example.com/news/archive/2005/04/</a></p>
<p><strong>Hint:</strong> If you use realUrl, don't forget to adds these new vars to your localconf.php</p>
<p>See section "RealUrl and SimulateStaticDocuments" in this manual for more information.</p></td>
<td>0</td>
</tr>
<tr>
<td>useHRDatesSingle</td>
<td>boolean</td>
<td><p>Use “human readable dates” even for links pointing to the SINGLE view. Additionaly to “year” and “month” the links to the SINGLE view will show the “day”, so realUrls can look like this:</p>
<p><a href="http://www.example.com/news/2005/04/11/this-is-awesome/">http://www.example.com/news/2005/04/11/this-is-awesome/</a></p></td>
<td>0</td>
</tr>
<tr>
<td>useHRDatesSingleWithoutDay</td>
<td>boolean</td>
<td><p>Use “human readable Dates” for links to the SINGLE view without “day”, so realUrls can look like this:</p>
<p><a href="http://www.example.com/news/2005/04/this-is-awesome-too/">http://www.example.com/news/2005/04/this-is-awesome-too/</a></p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  useHRDates = 1
  useHRDatesSingle = 1
  useHRDatesSingleWithoutDay = 1
}</code></pre></td>
<td>0</td>
</tr>
<tr>
<td>backPid</td>
<td>int+</td>
<td><p>Here you can set the page id of the news list to which to return after looking at a single item.</p>
<p>If you don't set a “backPid” the “Back” link in SINGLE view points to the last LIST or LATEST view. Usually the page that linked to the “SINGLE” view.</p>
<p>If you have clicked to another related item, the “Back” link will still point to the last LIST page.</p>
<p>You can override this behaviour by setting the parameter “backPid” in TS. This lets all “Back” links point to the page you configured there.</p></td>
<td></td>
</tr>
<tr>
<td>dontUseBackPid</td>
<td>boolean</td>
<td><p>If you enable this, you can prevent the use of the variables for dynamic “back-links” in links that point to the single-view. The advantage is, that all those links will look the same, what will f.e. prevent multiple indexing by the indexed search. (RealUrl Links will also look nicer without a “backPid”). The “back-link” in the SINGLE view will still work, but it will only point to a global “backPid” (f.e. the list view).</p>
<p>See section "RealUrl and SimulateStaticDocuments" in this manual for more information.</p></td>
<td>0</td>
</tr>
<tr>
<td>hscBackLink</td>
<td>boolean</td>
<td>If this is enabled the “Back to list” link in the SINGLE view will be parsed through the PHP function htmlspecialchars().</td>
<td>1</td>
</tr>
<tr>
<td>pageTypoLink</td>
<td>-&gt;typolink</td>
<td><p>Additional typolink configuration for the links to news which are of type “links to internal pages” or type “external link”. With this setting you can override the global settings for targets in your page. Page id/external url parameter is loaded into “current” (TS data array).</p>
<p>This option has no influence on links pointing to normal news records. The target of these links ist configured globally for the whole page.</p>
<p><strong>Example:</strong></p>
<p>if you have a page with frames and you want to open links to pages &amp; external urls in a new browser window, use this setting: <br></p>
<pre><code>plugin.tt_news {
  pageTypoLink.target &gt;
  pageTypoLink.target = _blank
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>itemLinkTarget</td>
<td>string</td>
<td>Target for the links on category images that choose a certain category. This is only needed if you want to overwrite the global settings for “PAGET_TARGET” from constants. <br>If you, f.e. use a LATEST element to control a LIST in another frame, set this to the frame name.</td>
<td></td>
</tr>
<tr>
<td>archiveTypoLink</td>
<td>-&gt;typolink</td>
<td><p>Typolink configuration for links that point to the news archive. This is not a full featured “typolink config array” – only the attributes “parameter” and “addParams” are processed.</p>
<ul>
<li><p>used in the “LATEST” element (example html-template) for the link that points to the page with the archive listing (marker: ###GOTOARCHIVE###)</p></li>
<li><p>used for links in the “AMENU” element (archive menu). If you want the links in the archive menu point to another page, you can enter the PID of this page here.<br></p></li>
</ul>
<p><strong>Example:</strong></p>
<pre><code># points to the page with id=34 and adds '&amp;myvar=foo' to all links.
plugin.tt_news {
  archiveTypoLink.parameter = 34
  archiveTypoLink.addParams = &amp;myvar=foo
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>linkTitleField</td>
<td>string /stdWrap</td>
<td><p>Here you can define a field whose content will be inserted as “title” attribute in links pointing to the SINGLE view.</p>
<p><strong>Example:</strong></p>
<p>This will insert the content of the field “title” from the tt_news db-record as attribute “title” prepended with “go to ”.</p>
<pre><code>
plugin.tt_news.displayList {
  linkTitleField = title
  linkTitleField.wrap = go to&amp;nbsp; |
}</code></pre>
<p>The final link should look like this:</p>
<pre><code>&lt;a href=”news/single/title.html” title=”go to title”&gt;the title&lt;/a&gt;</code></pre></td>
<td></td>
</tr>
</table>

#### Global Wraps

<strong>I</strong>f you use the new css-based html-template you don't need to define “Global Wraps” and “Global Colors” because the complete visual formating is done with CSS-tyless. But of course those wraps and markers can be used for other purposes.

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>wrap1</td>
<td>-&gt; stdWrap</td>
<td><p>Global Wrap 1. This will be splitted into the markers ###GW1B### and ###GW1E###. Don't changes the input value, only wrap it in something.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.wrap1.wrap = &lt;strong&gt; | &lt;/strong&gt;</code></pre></td>
<td></td>
</tr>
<tr>
<td>wrap2</td>
<td>-&gt; stdWrap</td>
<td><p>Global Wrap 2 (see above)</p>
<p><strong>Note:</strong> the “Global Wraps” and the “Global colors” are not used in the TS setup for the css based template.</p></td>
<td></td>
</tr>
<tr>
<td>wrap3</td>
<td>-&gt; stdWrap</td>
<td>Global Wrap 3 (see above)</td>
<td></td>
</tr>
<tr>
<td>color1</td>
<td>string /stdWrap</td>
<td>Value for ###GC1### marker (Global color 1)</td>
<td></td>
</tr>
<tr>
<td>color2</td>
<td>string /stdWrap</td>
<td>Value for ###GC2### marker (Global color 2)</td>
<td></td>
</tr>
<tr>
<td>color3</td>
<td>string /stdWrap</td>
<td>Value for ###GC3### marker (Global color 3)</td>
<td></td>
</tr>
<tr>
<td>color4</td>
<td>string /stdWrap</td>
<td>Value for ###GC4### marker (Global color 4)</td>
<td></td>
</tr>
</table>

#### Search Settings

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>searchPid</td>
<td>int+</td>
<td><p>Page id where searchresults are displayed.</p>
<p>If you want all news searches to go to a specific page, enter the PID here! NOTE: If you set this PID, all searchqueries will (must) be handled with a list content element with the code "SEARCH" on that page.</p></td>
<td></td>
</tr>
<tr>
<td>emptySearchAtStart</td>
<td>boolean</td>
<td>If this is set the “SEARCH” content element will show an empty list at start. Otherwise the full list of items is shown.</td>
<td>1</td>
</tr>
<tr>
<td>searchEmptyMsg_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for the messages from the news-search: “no results” &amp; “no searchword given”.</td>
<td></td>
</tr>
</table>

#### Pagebrowser Settings

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>noPageBrowser</td>
<td>boolean</td>
<td><p>Set this to “1” to completely disable the pagebrowser for all tt_news content elements in a page (can also be set directly in a content element to disable the pagebrowser only for this content element).</p>
<p>Useful in combination with “excludeLatestFromList” or “listStartId”, set from the content element.</p></td>
<td>0</td>
</tr>
<tr>
<td>latestWithPagebrowser</td>
<td>boolean</td>
<td><p>If this is set, the LATEST template can also contain a pagebrowser (you'll have to add one to your template first).</p>
<p>If this is not set (default) the contents of LATEST are not influenced by the pagebrowser.</p></td>
<td>0</td>
</tr>
<tr>
<td>usePiBasePagebrowser</td>
<td>boolean</td>
<td><p>Here you can configure if the pagebrowser for LIST and LATEST should be rendered by the TYPO3 core class “tslib_pibase” or if the internal pagebrowser from tt_news should be used (the pagebowser can also be renderd by a userfunction -&gt; see “userPageBrowserFunc”).</p>
<p>All pagebrowsers will be configured with the configuration array “pagebrowser.”.</p>
<p>Since TYPO3 3.8.0 the internal pagebrowser from class.tslib_pibase offers some very nice features and its output is completely configurable (see below).</p>
<p>If you use a TYPO3 version below 3.8.0 I recommend to use the pagebrowser from tt_news because it supports caching and it's also possible to use HTML (e.g. images) as “previous” and “more” links.</p></td>
<td>0</td>
</tr>
<tr>
<td>pageBrowser</td>
<td>pageBrowser configuration array</td>
<td>Configuration array for the pagebrowser. All properties of the pagebrowser are configured in this array.</td>
<td></td>
</tr>
</table>

#### -&gt; pageBrowser.\[options\]

This is the configuration array for the pagebrowser. All settings here start with “pageBrowser.”. The formating of the pagebrowser is done by CSS. See \_CSS_DEFAULT_STYLE at the end of this list for an example.

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>maxPages</td>
<td>int+</td>
<td>The maximum number of pages that are shown in the pagebrowser</td>
<td>7</td>
</tr>
<tr>
<td>showPBrowserText</td>
<td>boolean</td>
<td>Here you can choose if the pagebrowser should show texts like “page 1, page...” in the pagelinks or if it should show only numbers.</td>
<td>1</td>
</tr>
<tr>
<td>dontLinkActivePage</td>
<td>boolean</td>
<td>If this is set to 1 the current page is not linked linked in the pagebowser</td>
<td>1</td>
</tr>
<tr>
<td>tableParams</td>
<td>string</td>
<td><p>If you didn't set a “browseLinksWrap” you can add parameters for the table that wraps the pagebrowser here.</p>
<p><br><strong>Example:</strong> (default setting)</p>
<pre><code>plugin.tt_news {
  pageBrowser {
    maxPages = 10
    showPBrowserText = 1
    tableParams = cellpadding=2
    showResultCount = 1
  }
}</code></pre>
<p><strong>Hint:</strong> If you want to change the default texts like “previous” to something else, you can do this with the TS var “_LOCAL_LANG” (see example at the end of this table). For the names of the language markers see: pi/locallang.xml but don't change the values in this file – they will be overwriiten when you update tt_news. You can change the language labels with the extension “llxmltranslate”.</p></td>
<td></td>
</tr>
<tr>
<td>showResultCount</td>
<td>0,1,2</td>
<td><p>In TYPO3 below 3.8.0 this configures if the result count (e.g.: “Displaying results 1 to 4 out of 22”) should be shown above the pagebrowser.</p>
<p>In TYPO3 version 3.8.0 this var can have 3 values:</p>
<ul>
<li><p>0: only the result-browser will be shown</p></li>
<li><p>1: (default) the text "Displaying results..." and the result-browser will be shown.</p></li>
<li><p>2: only the text "Displaying results..." will be shown</p></li>
</ul></td>
<td>1</td>
</tr>
<tr>
<td>alwaysPrev</td>
<td>boolean</td>
<td>If this is enabled the “previous” link will always be visible even when the first page is displayed.</td>
<td>0</td>
</tr>
<tr>
<td>showFirstLast</td>
<td>boolean</td>
<td>This is used as switch if the two links named "&lt;&lt; First" and "Last &gt;&gt;" will be shown and point to the first or last page. If “showFirstLast” is enabled “alwaysPrev” will be overwritten (set to 1).</td>
<td>0</td>
</tr>
<tr>
<td>hscText</td>
<td>boolean</td>
<td>Here you can choose if the texts for the pagebrowser (eg: “next”, “Displaying reaults...”) will be parsed through the PHP function htmlspecialchars() or not. Disable this if you want to use HTML in the texts f.e. for graphical “next” and “previous” links.</td>
<td>1</td>
</tr>
<tr>
<td>pagefloat</td>
<td>int / keyword</td>
<td><p>This defines were the current page is shown in the list of pages in the pagebrowser.</p>
<p>If this var is an integer it will be interpreted as position in the list of pages. If its value is the keyword <strong>"center"</strong> the current page will be shown in the middle of the browse links.</p></td>
<td>0</td>
</tr>
<tr>
<td>showRange</td>
<td>boolean</td>
<td>This var switches the display of the pagelinks from numbers to ranges f.e.: 1-5  6-10  11-15... instead of 1  2  3...</td>
<td>0</td>
</tr>
<tr>
<td>browseBoxWrap</td>
<td>stdWrap</td>
<td><p>This is the wrap for the complete pagebowser (results and browse links). This wrap and the following ones are only available in TYPO3 3.8.0 or higher.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.pageBrowser {
  browseBoxWrap.wrap = &lt;div class="browseBoxWrap"&gt;|&lt;/div&gt;
  showResultsWrap.wrap = &lt;div class="showResultsWrap"&gt;|&lt;/div&gt;
  browseLinksWrap.wrap = &lt;div class="browseLinksWrap"&gt;|&lt;/div&gt;
  showResultsNumbersWrap.wrap = &lt;span class="showResultsNumbersWrap"&gt;|&lt;/span&gt;
  disabledLinkWrap.wrap = &lt;span class="disabledLinkWrap"&gt;|&lt;/span&gt;
  inactiveLinkWrap.wrap = &lt;span class="inactiveLinkWrap"&gt;|&lt;/span&gt;
  activeLinkWrap.wrap = &lt;span class="activeLinkWrap"&gt;|&lt;/span&gt;
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>showResultsWrap</td>
<td>stdWrap</td>
<td>This wraps the text “Displaying results...”.</td>
<td></td>
</tr>
<tr>
<td>browseLinksWrap</td>
<td>stdWrap</td>
<td>Wrap for the browse links.</td>
<td></td>
</tr>
<tr>
<td>showResultsNumbersWrap</td>
<td>stdWrap</td>
<td>wrap for the numbers in the text: “Displaying results 1 to 4 out of 22 ”.</td>
<td></td>
</tr>
<tr>
<td>disabledLinkWrap</td>
<td>stdWrap</td>
<td>wrap for disabled links (f.e the “Last &gt;&gt;” link on the last page).</td>
<td></td>
</tr>
<tr>
<td>inactiveLinkWrap</td>
<td>stdWrap</td>
<td>wrap for inactive links (normal links).</td>
<td></td>
</tr>
<tr>
<td>activeLinkWrap</td>
<td>stdWrap</td>
<td>wrap for active links.</td>
<td></td>
</tr>
</table>

#### Archive Settings

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>archive</td>
<td>int</td>
<td><p>Use this if you want to configure a news LIST element inserted by TS to show only archived or non-archives items (this values will be overwritten by values set directly in the tt_news content element)  <br></p>
<ul>
<li><p>-1 = show only non-archived</p></li>
<li><p>0 = don't care</p></li>
<li><p>1 = show only archived</p></li>
</ul>
<p><strong>Example:</strong></p>
<p>This will setup a news content-element to display only archived items</p>
<pre><code>
plugin.tt_news.archive = 1</code></pre>
<p><strong>Note:</strong></p>
<p>The LATEST and the AMENU elements are <strong>not</strong> affected by archive settings. Neither by the settings from TS nor from the Flexforms settings.</p></td>
<td></td>
</tr>
<tr>
<td>datetimeDaysToArchive</td>
<td>int (days)</td>
<td><p>If this is set, news are automatically in the archive after the given number of days has passed according to their initial datetime value.</p>
<p><strong>Note:</strong></p>
<p>this setting will have priority over a possibly given archivedate. For more information, see section “The Archive” in this manual</p>
<p><strong>Example:</strong></p>
<p>This handles all news records older than 30 days as archived.</p>
<pre><code>plugin.tt_news.datetimeDaysToArchive = 30&#32;</code></pre></td>
<td>0</td>
</tr>
<tr>
<td>datetimeHoursToArchive</td>
<td>int (hours)</td>
<td>Same as datetimeDaysToArchive but for hours (can't be combined with datetimeDaysToArchive and datetimeMinutesToArchive).</td>
<td>0</td>
</tr>
<tr>
<td>datetimeMinutesToArchive</td>
<td>int (minutes)</td>
<td><p>Same as datetimeDaysToArchive but for minutes (can't be combined with datetimeDaysToArchive and datetimeHoursToArchive).</p>
<p><strong>Note:</strong></p>
<p>If you are using datetimeHoursToArchive or datetimeMinutesToArchive son't forget to set the lifetime of the pagecache to a value that actually allows such short archiving periods</p></td>
<td>0</td>
</tr>
<tr>
<td>enableArchiveDate</td>
<td>boolean</td>
<td>If set, the field "archivedate" is activated for selecting of news records.</td>
<td>1</td>
</tr>
<tr>
<td>emptyArchListAtStart</td>
<td>boolean</td>
<td><p>If this is set, a news LIST element showing only archived items will show nothing at first view, without any given "periodStart"(pS)  or "Lenght"(pL) from GET vars.</p>
<p>The default is to show all archived items, starting from the first item in the archive.</p></td>
<td></td>
</tr>
<tr>
<td>reverseAMenu</td>
<td>boolean</td>
<td>If set, newer archive menu items are displayed first</td>
<td>1</td>
</tr>
<tr>
<td>archiveMode</td>
<td>string</td>
<td><p>Determines which archive mode is used</p>
<p>possible values: “month”, “year” or “quarter” (see “archiveTitleCObject”)</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.archiveMode = month</code></pre></td>
<td>month</td>
</tr>
<tr>
<td>archiveTitleCObject</td>
<td>cObject</td>
<td><p>cObject that renders the title of the archive periods. Note that the data array (current) of the cObject is loaded with an array with the keys:</p>
<p>“start” - starting time of period</p>
<p>“stop” - ending time of period</p>
<p>“quarter” - the quarter of the period (1-2-3-4)</p>
<p>“count” - number of news items in this period</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.archiveTitleCObject {
    10 = TEXT
    10.field = start
    10.strftime = %B - %Y
}</code></pre>
<p><strong>More advanced Example:</strong></p>
<p>This will display an AMENU in quarter periods like this: “Jan - Mar 2005: 3 items”. The selected archive period is displayed in bold text.</p>
<pre><code>plugin.tt_news {
  reverseAMenu = 0
  archiveMode = quarter
  archiveTitleCObject &gt;
  archiveTitleCObject = COA
  archiveTitleCObject {
    10 = COA
    10 {
      10= TEXT
      10 {
        field = start
        strftime = %b -&amp;nbsp;
        wrap = &lt;strong&gt;|
      }
      11 = TEXT
      11 {
        field = stop
        strftime = %b %Y
        wrap = |&lt;/strong&gt;
      }
      if {
        value.field = start
        equals.data = GPvar:tx_ttnews|pS
      }
    }&#10;
    20 = COA
    20 {
      10= TEXT
      10 {
        field = start
        strftime = %b -&amp;nbsp;
        wrap =&#32;
      }
      11 = TEXT
      11 {
        field = stop
        strftime = %b %Y
        wrap =&#32;
      }
      if {
        value.field = start
        equals.data = GPvar:tx_ttnews|pS
        negate = 1
      }
    }
  }
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>archiveMenuNoEmpty</td>
<td>boolean</td>
<td>If set, there will be no empty elements in the archive menu</td>
<td>1</td>
</tr>
<tr>
<td>archiveHeader_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for the archive header.</td>
<td></td>
</tr>
<tr>
<td>archiveEmptyMsg_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for the message, that is displayed if no archived items are found at all</td>
<td></td>
</tr>
</table>

#### Display Settings for  “SINGLE”,”LIST” and “LATEST”

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>general_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>The fields “bodytext”, “short” (subheader) and “links” will be processed by this stdWrap settings.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  general_stdWrap &gt;
  general_stdWrap {
    parseFunc &lt; tt_content.text.20.parseFunc
  }
}</code></pre>
<p>This will clear any given “general_stdWrap” from default setup, and parse the content from tt_news through the same parseFunc as normal content like “text” or “text with image”.<br>The handling of the content from RTE depends also on the global settings for the RTE and the RTE-transformations. See section “The Rich-Text-Editor” in this manual.</p></td>
<td></td>
</tr>
<tr>
<td>excludeLatestFromList</td>
<td>boolean</td>
<td><p><strong>[deprecated]</strong> use "excludeAlreadyDisplayedNews"</p>
<p>Set this to exclude news records shown in “LATEST” from appearing again in a “LIST” on the same page.</p>
<p><strong>Note:</strong> set this only for the page showing the “LIST” element. Otherwise it will affect all lists in your site.</p></td>
<td>0</td>
</tr>
<tr>
<td>listStartId</td>
<td>int+</td>
<td><p><strong>[deprecated]</strong> use "excludeAlreadyDisplayedNews"</p>
<p>Here you can set the number of the news item which will be displayed as first item in lists. This works also with the LATEST template.</p>
<p>In combination with “limit” you can create complex combinations of several tt_news content elements on one page without displaying double news articles.</p>
<p><strong>Example:</strong></p>
<p>This will display a list of 3 news-articles starting from the 5<sup>th</sup>  record, found in the db. (counting starts at zero)</p>
<pre><code>plugin.tt_news {
  listStartId = 4
  limit = 3
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>excludeAlreadyDisplayedNews</td>
<td>boolean</td>
<td>This option allows you to place multiple news plugins on one page where each plugin itself takes care that no newsarticle is displayed twice. This feature makes the options "excludeLatestFromList" and "listStartId" obsolete. If "excludeAlreadyDisplayedNews" is enabled "excludeLatestFromList" and "listStartId" will be ignored.</td>
<td>0</td>
</tr>
<tr>
<td>displayArchivedInLatest</td>
<td>boolean</td>
<td>By setting this to “1” you can display archived news in the “LATEST” template</td>
<td>0</td>
</tr>
<tr>
<td>listOrderBy</td>
<td>string</td>
<td><p>Here you can set the “ORDER BY” part of the query for LIST and LATEST view. <br>The special keyword <strong>”random”</strong> will trigger randomized ordering of news in lists.</p>
<p><strong>Use this with care:</strong> The query parts, given from TS are only trimmed and not further validated -&gt; if the field don't exist, you'll get a mysql-error</p>
<p><strong>Example:</strong></p>
<p>this will order the records by title, beginning with Z:<br></p>
<pre><code>plugin.tt_news.listOrderBy = title desc</code></pre>
<p>This will order the news by random:<br></p>
<pre><code>plugin.tt_news.listOrderBy = random</code></pre>
<p><strong>Hint:</strong></p>
<p>if you set “asc” or ”desc” from the tt_news content-element (flexform) then the “asc/desc” part of listOrderBy will be ignored to prevent a mysql error.</p></td>
<td>datetime desc</td>
</tr>
<tr>
<td>listGroupBy</td>
<td>string</td>
<td><p>The “GROUP BY” part of the query: if you set “listGroupBy = category” <br>the string “category” is processed in a special way, because the tt_news_cat_mm table is not joined by default. This simulates the “group by category” functionality by joining the mm table to the tt_news table. (see line 745 in class.tx_ttnews.php).<br></p>
<p><strong>Restriction:</strong> This works only correct, if the news records have only one category assigned. <br></p>
<p><strong>Example:</strong></p>
<p>This will fill the object “lib.newsLatest” with a news content-element that displays only the newest item of each category<br></p>
<pre><code>lib.newsLatest &lt; plugin.tt_news
lib.newsLatest {
  code &gt;
  code = LATEST
  catImageMode = 0
  catTextMode = 1
  listOrderBy = title asc
  listGroupBy = category
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>title_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for display of the title field.</td>
<td></td>
</tr>
<tr>
<td>author_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for display of the author field.</td>
<td></td>
</tr>
<tr>
<td>email_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for display of the email field.</td>
<td></td>
</tr>
<tr>
<td>subheader_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>stdWrap for display of the news subheader (short).</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.displayList.subheader_stdWrap {
  crop = 300 | ... | 1
  ifEmpty.field = bodytext
}</code></pre>
<p>This will crop the subheader after 300 characters and add “...” at the end of the text. (the third parameter for cropping only at the end of a word, works only with TYPO3 &gt;=3.7.0). <br>If the subheader field (short) is empty, the content of the bodytext field is taken instead.</p>
<p>subheader_stdWrap is only active if the subheader is filled to the template marker ###NEWS_SUBHEADER### and not for the register “newsSubheader”. see section “Registers” in this manual for more information.</p></td>
<td></td>
</tr>
<tr>
<td>content_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for display of the news content (field: bodytext).</td>
<td></td>
</tr>
<tr>
<td>keywords_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for display of the news keywords. This wrap Is only active if the content of the field “keywords” is filled to the Template marker ###NEWS_KEYWORDS### and not for the register “newsKeywords”. see section “Registers” in this manual for more information.</td>
<td></td>
</tr>
<tr>
<td>links_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for the complete links section in the SINGLE view</td>
<td></td>
</tr>
<tr>
<td>linksHeader_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for header of the links section.</td>
<td></td>
</tr>
<tr>
<td>linksItem_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for a single link.</td>
<td></td>
</tr>
<tr>
<td>addInfo_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>This stdWrap wraps the complete list of additional data. It is inserted if there is at least one of the following items present: related news, files, links or “related news by category”.</td>
<td></td>
</tr>
<tr>
<td>useBidirectionalRelations</td>
<td>boolean</td>
<td><p>If you set a relation between two news-records and you enable this feature you'll see the relation in both records on the website. The relation back from the target-record to the source is inserted automatically. In the BE you won't see the relation.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.useBidirectionalRelations = 1</code></pre></td>
<td></td>
</tr>
<tr>
<td>usePagesRelations</td>
<td>boolean</td>
<td>If you enable this feature you can assign pages as related news. Those “related pages” are handled as news with type set to “link to internal page” so no changes to the TS of the getRelatedCObject are needed.</td>
<td></td>
</tr>
<tr>
<td>related_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for the list of related news.</td>
<td></td>
</tr>
<tr>
<td>relatedHeader_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for the header of the “related news” section.</td>
<td></td>
</tr>
<tr>
<td>alwaysShowRelated</td>
<td>boolean</td>
<td>Enable this if you want to show related news in LIST or LATEST, too. In the default setup this option is disabled to make the listview render faster. To see the related news in LIST or LATEST you have to add the markers ###TEXT_RELATED### and ###NEWS_RELATED### to your template for the listview.</td>
<td></td>
</tr>
<tr>
<td>getRelatedCObject</td>
<td><p>COA /</p>
<p>-&gt;stdWrap</p></td>
<td><p>Configuration for the related links in “SINGLE” view.</p>
<p>The first case (10.default) configures the links to other news. The cases 10.1 and 10.2 configure the links to internal pages and external URLs (news types: article &amp; external URL).<br>You can set an individal wrap for each type of related news.</p>
<p>The tmp object “tmp.5” is used to add an icon for each type of link<br>the “tmp.20” object is the datetime of the related item which is appended after the link. <br></p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
### Settings for Related News:
  related_stdWrap.wrap = &lt;dl class="news-single-related"&gt;|&lt;/dl&gt;
  relatedHeader_stdWrap.wrap = &lt;dt&gt;|&lt;/dt&gt;&#10;
  # icon for related news
  tmp.5 = IMAGE
  tmp.5 {
    file = EXT:tt_news/ext_icon.gif
    file.width = 11
    file.height = 12
    wrap = | &amp;nbsp;
  }&#10;
  # end-wrap for the getRelated objects
  tmp.20 = TEXT
  tmp.20 {
    field = datetime
    strftime = %d-%m-%y %H:%M
    wrap = &amp;nbsp;-&amp;nbsp; |
  }&#10;
  # Build the list of related news:
  getRelatedCObject = COA
  getRelatedCObject {
    # groupBy =
    orderBy = datetime desc
&#32;&#32;
    10 = CASE
    10.key.field = type
    # settings for 'normal' related news
    10.default = COA
    10.default {
      wrap = &lt;dd&gt; | &lt;/dd&gt;
      5 &lt; plugin.tt_news.tmp.5
      10 = TEXT
      10.field = title
      10.typolink.parameter = {$plugin.tt_news.singlePid}
      10.typolink.additionalParams.data = register:newsAddParams
      10.typolink.useCacheHash = 1
      20 &lt; plugin.tt_news.tmp.20
    }
        # settings for related news, that point to internal pages
    10.1 = COA
    10.1 {
      wrap = &lt;dd&gt; | &lt;/dd&gt;
      5 &lt; plugin.tt_news.tmp.5
      5.file = EXT:tt_news/res/tt_news_article.gif
      10 = TEXT
      10.field = title
      10.typolink.parameter.field = page
      20 &lt; plugin.tt_news.tmp.20
    }
    # settings for related news, that point to external URLs&#32;&#32;
    10.2 = COA
    10.2 {
      wrap = &lt;dd&gt; | &lt;/dd&gt;
      5 &lt; plugin.tt_news.tmp.5
      5.file = EXT:tt_news/res/tt_news_exturl.gif
      10 = TEXT
      10.field = title
      10.typolink.parameter.field = ext_url
      20 &lt; plugin.tt_news.tmp.20
    }
  }
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>getRelatedCObject.orderBy</td>
<td>string</td>
<td><p>Add an “ORDER BY”-clause to the query that finds the related news.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.getRelatedCObject.orderBy = title</code></pre></td>
<td></td>
</tr>
<tr>
<td>getRelatedCObject.groupBy</td>
<td>string</td>
<td><p>Add an “GROUP BY”-clause to the query that finds the related news.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.getRelatedCObject.groupBy = type</code></pre></td>
<td></td>
</tr>
<tr>
<td>noNewsIdMsg_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for the error message that is diplayed when a user enters the single-view page without the GET var &amp;tx_ttnews[tt_news].</td>
<td></td>
</tr>
<tr>
<td>noNewsToListMsg_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>stdWrap for the error message that appears if there are no new found to display in the list view.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.noNewsToListMsg_stdWrap.wrap = &lt;p&gt;|&lt;/p&gt;</code></pre></td>
<td></td>
</tr>
<tr>
<td>substitutePagetitle</td>
<td>boolean</td>
<td><p>if this is set, the pagetitle and the title for the page that is indexed by the indexed_search are substituted with the title of the news article. (works only in the “SINGLE”-view).</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.substitutePagetitle = 1</code></pre></td>
<td></td>
</tr>
<tr>
<td>showRelatedNewsByCategory</td>
<td>boolean</td>
<td><p>Enable this if you want that the SINGLE view shows a list of news articles with the same category as the current article.</p>
<p>If news with the same category are found, they will be rendered as LIST to the marker “###NEWS_RELATED_BY_CATEGORY###”. By default the code LIST causes tt_news to render the content to the template  ###TEMPLATE_LIST### This can be changed to a userdefined template part which f.e contains only the titles of the records.</p>
<p>See section “Related news by category” for an example.</p></td>
<td></td>
</tr>
</table>

#### SINGLE view with pagebreaks

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>useMultiPageSingleView</td>
<td>boolean</td>
<td><p>This enables pagebreaks for the SINGLE view or is enabled automaticly when “maxWordsInSingleView” has a value. Pagebreaks are inserted after a certain amount of words or with the manually inserted “pageBreakToken”'.</p>
<p><strong>Example:</strong></p>
<p>This will enable pagebreaks for the single view if no value for “maxWordsInSingleView” exists.</p>
<pre><code>plugin.tt_news {
  useMultiPageSingleView = 1
}</code></pre></td>
<td>0</td>
</tr>
<tr>
<td>pageBreakToken</td>
<td>string</td>
<td><p>This will overwrite the default pagebreak token (&lt;---newpage---&gt;) with a different string.</p>
<p><strong>Example:</strong></p>
<p>This sets the pagebreak token to &lt;break&gt;.</p>
<pre><code>plugin.tt_news {
  pageBreakToken = &lt;break&gt;
}</code></pre></td>
<td>&lt;---newpage---&gt;</td>
</tr>
<tr>
<td>maxWordsInSingleView</td>
<td>int+</td>
<td><p>Insert pagebreaks automatically after a given amount of words. Can be configured globally or for a single content element.</p>
<p>This can be disabled for news records individually by setting “no automatic pagebreaks for this record” .</p></td>
<td>0</td>
</tr>
<tr>
<td>useParagraphAsPagebreak</td>
<td>boolean</td>
<td><p>Here you can configure that pagebreaks will be inserted after a paragraph (an empty line in the bodytext field after pressing enter) instead of inserting them after the first dot after “maxWordsInSingleView” was reached.</p>
<p><strong>Hint:</strong> If you enable this and set “maxWordsInSingleView” to a small value (e.g. 3) a paragraph will function as pagebreak token.</p></td>
<td>0</td>
</tr>
<tr>
<td>singleViewPointerName</td>
<td>string</td>
<td><p>If you want to change the name of the GETvar that is used for the pointer of the pagebrowser in SINGLE view, it's possible to set this name here.</p>
<p><strong>Example:</strong></p>
<p>this will set the pointer in single view to 'page'.</p>
<pre><code>plugin.tt_news {
  singleViewPointerName = page
}</code></pre></td>
<td>sViewPointer</td>
</tr>
<tr>
<td>subheaderOnAllSViewPages</td>
<td>boolean</td>
<td>By default the subheader is only displayed on the first page of a multipage SINGLE  view. If this is not wanted the subheader can be configured to appear on all those pages by setting “subheaderOnAllSViewPages” to 1.</td>
<td>0</td>
</tr>
<tr>
<td>appendSViewPBtoContent</td>
<td>boolean</td>
<td><p>The pagebrowser for the SINGLE view can be inserted into the content in two different ways:</p>
<p>1. There is a separate marker for the pagebrowser in SINGLE view:</p>
<p>###NEWS_SINGLE_PAGEBROWSER###</p>
<p>2. Alternatively it is possible to simply append the pagebrowser to the bodytext (###NEWS_CONTENT###) without using a special marker by setting “appendSViewPBtoContent” to 1.</p>
<p><strong>Example:</strong></p>
<p>This will append the pagebrowser to the end of the bodytext</p>
<pre><code>plugin.tt_news {
  appendSViewPBtoContent = 1
}</code></pre></td>
<td>0</td>
</tr>
</table>

#### News Images

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>imageCount</td>
<td>int+</td>
<td><p>Number of images from the list of images to display.</p>
<p><strong>Example:</strong></p>
<p>This will supress images in list view.</p>
<pre><code>plugin.tt_news.displayList.imageCount = 0&#32;</code></pre></td>
<td>1</td>
</tr>
<tr>
<td>imageWrapIfAny</td>
<td>wrap</td>
<td>If there is any image code returned, this wraps those images</td>
<td></td>
</tr>
<tr>
<td>image</td>
<td><p>-&gt;imgResource</p>
<p>-&gt;stdWrap</p></td>
<td><p>Configurates the image(s) in news items.<br></p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.displayList.image {
    file.maxW = 120
    file.maxH = 90
    imageLinkWrap = 1
    stdWrap.spaceAfter = 5
}</code></pre>
<p>see: <a href="http://typo3.org/documentation/document-library/references/doc_core_tsref/4.0.0/view/5/2/">TSref-&gt;imgResource</a></p></td>
<td></td>
</tr>
<tr>
<td>image.noImage_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>This allows you to set an image which is shown if no image is attached to the news article.</p>
<p><strong>Example:</strong></p>
<p>This will render an image with the text “No image” on it in the LIST view:</p>
<pre><code>plugin.tt_news.displayList.image.noImage_stdWrap {
  cObject = IMAGE
  cObject {
    wrap =&#32;
    file = GIFBUILDER
    file {
      XY = {$plugin.tt_news.listMaxW},{$plugin.tt_news.listMaxH}
      backColor = #ffffff&#10;
      10 = TEXT
      10 {
        text = No image
        fontSize = 14
        niceText = 1
        fontColor = #000000
        offset = {$plugin.tt_news.listMaxW}/2-30, {$plugin.tt_news.listMaxH}/2+4
      }
    }
  }
}
</code></pre></td>
<td></td>
</tr>
<tr>
<td>caption_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for display of the image caption(s).</td>
<td></td>
</tr>
<tr>
<td>firstImageIsPreview</td>
<td>boolean</td>
<td><p>If this is set to 1, the first image of a news article is handled as "preview image". This means this image is only displayed in LIST &amp; LATEST view and not in SINGLE view. (if only one image is atached to the news item this parameter does not have any effect).</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.firstImageIsPreview = 1</code></pre></td>
<td></td>
</tr>
<tr>
<td>forceFirstImageIsPreview</td>
<td>boolean</td>
<td>Works like firstImageIsPreview but always removes the first image from SINGLE view, even if only one image is attached.</td>
<td></td>
</tr>
</table>

#### News Files

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>newsFiles</td>
<td>-&gt; filelink</td>
<td><p>Here you can specify the options for the displaying and linking of files, attached to news items.</p>
<p>See: <a href="http://typo3.org/documentation/document-library/references/doc_core_tsref/4.0.0/view/5/13/">TSref-&gt;filelink</a></p>
<p><strong>Example:</strong> (default configuration)</p>
<pre><code>plugin.tt_news {
  newsFiles_stdWrap.wrap = &lt;dl class="news-single-files"&gt;|&lt;/dl&gt;
  newsFilesHeader_stdWrap.wrap = &lt;dt&gt;|&lt;/dt&gt;
  newsFiles {
    path = uploads/media/
    icon = 1
    stdWrap.wrap = &lt;dd&gt;|&lt;/dd&gt;
  }
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>newsFilesHeader_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for the header of the “attached files” section in your template.</td>
<td></td>
</tr>
<tr>
<td>newsFiles_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for the list of attached files</td>
<td></td>
</tr>
</table>

#### Date &amp; Time wraps

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>date_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>Here you can set the date formating for the template-marker: ###NEWS_DATE###.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.displayList {
    date_stdWrap.strftime= %A %d. of %B %Y
}</code></pre>
<p>This will display the date in news LIST content elements like this: “Sunday 15. of August 2004”.</p></td>
<td></td>
</tr>
<tr>
<td>time_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>Here you can set the time formating for the template-marker: ###NEWS_TIME###.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.displaySingle {
    time_stdWrap.strftime = %H:%M
}</code></pre>
<p>This will display the time in news SINGLE content elements like this: “12:03”.</p></td>
<td></td>
</tr>
<tr>
<td>age_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>stdWrap for display of ages. Instead of the value “1” ( = display default strings for ages) you can also add your own names for minutes, hours, days and years:</p>
<p><strong>Example:</strong></p>
<p>This will change the output of the age in the SINGLE view to german names:<br></p>
<pre><code>plugin.tt_news.displaySingle {
  age_stdWrap.age =  Minuten | Stunden | Tage | Jahre
}
</code></pre>
<p><strong>Note:</strong> More about the stdWrap properties “strftime” and “age” can be found here:  <a href="http://typo3.org/documentation/document-library/references/doc_core_tsref/4.0.0/view/5/1/">TSref-&gt;stdWrap</a></p></td>
<td>1</td>
</tr>
<tr>
<td>textNewsAge_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for the age text: ( “age:”)</td>
<td></td>
</tr>
</table>

#### Category Settings

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>useSubCategories</td>
<td>boolean</td>
<td>This enables the use of subcategories for selecting news for display in the FrontEnd.</td>
<td></td>
</tr>
<tr>
<td>displaySubCategories</td>
<td>boolean</td>
<td><p>This enables the display of subcategories in the FrontEnd.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  useSubCategories = 1
  displaySubCategories = 1
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>catExcludeList</td>
<td>string</td>
<td>List of categories that should not be displayed in news articles in LIST, LATEST and SINGLE.</td>
<td></td>
</tr>
<tr>
<td>categoryMode</td>
<td>int</td>
<td><p>Use this, if you want to configure a news conetnt element, inserted by TS to display news by their categories (this value will be overwritten by values set directly in the news content-element).<br></p>
<ul>
<li><p>2 = Show news which have all selected categories assigned (AND)</p></li>
<li><p>1 = Show news which have at least one of the selected categories assigned (OR)</p></li>
<li><p>0 = Show all. Don't care about category selections</p></li>
<li><p>-1 = Show news which not have all of the selected categories assigned (AND)</p></li>
<li><p>-2 = Show news which have none of the selected categories assigned (OR)</p></li>
</ul>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.categoryMode = -1&#32;&#32;
</code></pre>
<p>This will only display news with categories NOT selected in "categorySelection"</p>
<p><strong>Note:</strong> If the GETvar “&amp;tx_ttnews[cat]=” is present, the selection from GETvars will have priority over the selection made in the content-element or by TS.</p></td>
<td></td>
</tr>
<tr>
<td>categorySelection</td>
<td><p>Int+ / list /</p>
<p>-&gt;stdWrap</p></td>
<td><p>If you want to display only new with certain categories in a news content element that is inserted by TS, set the selection with “categorySelection”.</p>
<p><strong>Note:</strong> To make this work you'll also have to set the categoryMode to 1 (=show selected)</p>
<p><strong>Example:</strong></p>
<pre><code># this will only show items with category 2 or 3
plugin.tt_news {
  categorySelection = 2,3
  # show only selected categories
  categoryMode = 1
}</code></pre>
<p>“categorySelection” has also stdWrap properties.If you want to get the selected categories f.e. from the “getText” object something like this should work:</p>
<pre><code>
plugin.tt_news {
  categorySelection.data = register:whatever
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>catImageMode</td>
<td>int</td>
<td><p>Display mode for category images.</p>
<ul>
<li><p>0 – No category images will be displayed</p></li>
<li><p>1 – Category images will be displayed but not linked</p></li>
<li><p>2 – Category images will be displayed and function as shortcut link.</p></li>
<li><p>3 – Category images will be displayed and function as category selector</p></li>
</ul>
<p><strong>Example:</strong></p>
<pre><code># don't display any category images
plugin.tt_news.catImageMode = 0&#32;&#32;</code></pre></td>
<td>2</td>
</tr>
<tr>
<td>catTextMode</td>
<td>int</td>
<td><p>Display mode for category texts (titles).</p>
<ul>
<li><p>0 – No category texts will be displayed</p></li>
<li><p>1 – Category texts will be displayed but not linked</p></li>
<li><p>2 – Category texts will be displayed and function as shortcut link.</p></li>
<li><p>3 – Category texts will be displayed and function as category selector</p></li>
</ul>
<p><strong>Example:</strong></p>
<pre><code># don't display any category titles
plugin.tt_news.catTextMode = 0</code></pre></td>
<td>1</td>
</tr>
<tr>
<td>catSelectorTargetPid</td>
<td>Int+</td>
<td>Set this value to let the links from categories in “catSelector” mode point to another page than the current page (catImageMode or catTextMode = 3).</td>
<td></td>
</tr>
<tr>
<td>latestWithCatSelector</td>
<td>boolean</td>
<td><p>By default, the “LATEST” element is not influenced by the selection made with the catselector. If you want to allow this, set this var to 1.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.latestWithCatSelector=1</code></pre></td>
<td></td>
</tr>
<tr>
<td>amenuWithCatSelector</td>
<td>boolean</td>
<td>The same as above for the “AMENU” element.</td>
<td></td>
</tr>
<tr>
<td>category_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for the complete category section.</td>
<td></td>
</tr>
<tr>
<td>categoryTitles_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for all category titles.</td>
<td></td>
</tr>
<tr>
<td>categoryImages_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for all category images.</td>
<td></td>
</tr>
<tr>
<td>categoryTitleItem_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for a single category title.</td>
<td></td>
</tr>
<tr>
<td>subCategoryTitleItem_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>stdWrap for a single subcategory title.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  displayList {
    subCategoryImgItem_stdWrap.wrap = &lt;span class="scat-img"&gt;|&lt;/span&gt;
    subCategoryTitleItem_stdWrap.wrap = &lt;span class="scat-title"&gt;|&lt;/span&gt;
  }
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>categoryImgItem_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for a single category image.</td>
<td></td>
</tr>
<tr>
<td>subCategoryImgItem_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for a single subcategory image.</td>
<td></td>
</tr>
<tr>
<td>catImageMaxWidth</td>
<td>int+</td>
<td>Maximum width of category images.</td>
<td>20</td>
</tr>
<tr>
<td>catImageMaxHeight</td>
<td>int+</td>
<td>Maximum height of category images.</td>
<td>20</td>
</tr>
<tr>
<td>catTextLength</td>
<td>int+</td>
<td><p>Maximum length in characters of all category titles.</p>
<p><strong>Note:</strong></p>
<p>This var makes only sense, when using the catTextMode 1 (= display but don't link). If the category title is linked, the chars of the html code are counted also and the cropping causes broken HTML.</p></td>
<td></td>
</tr>
<tr>
<td>maxCatImages</td>
<td>int+</td>
<td>Maximum number of displayed category images.</td>
<td></td>
</tr>
<tr>
<td>maxCatTexts</td>
<td>int+</td>
<td>Maximum number of displayed category texts.</td>
<td></td>
</tr>
<tr>
<td>catOrderBy</td>
<td>string</td>
<td><p>By default categories that are assigned to a news-record are displayed on the website in the same order as they are ordered in the category field in the tt_news db-record. If you want to change this, you can set “catOrderBy”  to f.e. “title” to order the categories alphabetically.</p>
<p>The ordering of categories in the CATMENU content element is influenced by this parameter, too, but it's of course (who wonders? ;-)) possible to set the ordering of categories in the catmenu different from the ordering in LIST, LATEST or SINGLE (see Example 2).</p>
<p><strong>Example:</strong></p>
<pre><code># this will order the categories in news articles and in the CATMENU alphabetically
plugin.tt_news {
  catOrderBy = title
}</code></pre>
<p><strong>Example 2:</strong></p>
<pre><code>plugin.tt_news {
  # order categories in LIST by uid
  displayList.catOrderBy = uid
  # order categories in SINGLE and CATMENU by title
  displaySingle.catOrderBy = title
  displayCatMenu.catOrderBy = title
}</code></pre>
<p><strong>Note:</strong></p>
<p>The value you insert here is only trimmed and not further validated. If you enter a field that does not exist in the tt_news table, you'll get a MySQL error.</p></td>
<td></td>
</tr>
<tr>
<td>useSPidFromCategory</td>
<td>boolean</td>
<td>Here you can enable the use of the singlePid which is configured in the category record.</td>
<td>0</td>
</tr>
<tr>
<td>categoryDivider</td>
<td>string</td>
<td>The value inserted here appears between the category titles which are shown in news records.</td>
<td>,</td>
</tr>
<tr>
<td>categoryDivider_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>This is the stdWrap for the categoryDivider. Since it is not possible to insert a space with a string value in TypoScript this wrap is used to insert the space after the comma in the default setup.</p>
<p><strong>Example:</strong></p>
<pre><code># This is the default setup
plugin.tt_news {&#32;
  categoryDivider = ,
  categoryDivider_stdWrap.noTrimWrap = || |
}</code></pre></td>
<td></td>
</tr>
</table>

#### Settings for the CATMENU -&gt; displayCatMenu.\[options\]

This is the configuration array for the content element “CATMENU”. All settings here start with “displayCatMenu.”

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>mode</td>
<td>string</td>
<td><p>The “render mode” for the catmenu. Currently the following modes are supported:<br></p>
<ul>
<li><p><strong>tree</strong> (default): The category menu will be rendered like the categories in BE fields. The shown “tree” is build by images and can show userdefinded icons.</p></li>
<li><p><strong>nestedWraps</strong> : This mode will render a category menu where each level has its onwn wrap.</p></li>
</ul>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  displayCatMenu {
    mode = nestedWraps
  }
}</code></pre></td>
<td>tree</td>
</tr>
<tr>
<td>excludeList</td>
<td>string</td>
<td>Uid (or comma seperated list of uids) of the categories which should not appear in the category menu</td>
<td></td>
</tr>
<tr>
<td>includeList</td>
<td>string</td>
<td><p>Uid (or comma seperated list of uids) of the categories which should be shown in the category menu.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  displayCatMenu.excludeList =
  displayCatMenu.includeList =</code></pre>
<p><strong>}</strong></p></td>
<td></td>
</tr>
<tr>
<td>catmenuIconMode</td>
<td>int</td>
<td><p>The “catmenuIconMode” defines how icons in the catmenu will be displayed:</p>
<ul>
<li><p>-1 = display no icons at all</p></li>
<li><p>0 = display the default icon (tt_news_cat.gif)</p></li>
<li><p>1 = display image from category record as icon</p></li>
<li><p>2 = display  the icon which is configured as  “catmenuIconFile”  (default: EXT:tt_news/res/arrow.gif)</p></li>
</ul></td>
<td>0</td>
</tr>
<tr>
<td>catmenuIconPath</td>
<td>string</td>
<td>The icon files will be prepended by this path</td>
<td></td>
</tr>
<tr>
<td>catmenuIconFile</td>
<td>imgResource</td>
<td><p>This configures the userdefined icons in “catmenuIconMode” set to 1 or 2</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  displayCatMenu {
    catmenuIconMode = 2
    catmenuIconFile = EXT:tt_news/res/arrow.gif
    catmenuIconFile {
      width = 18
      height = 16
    }
  }
}</code></pre>
<p>For “catmenuIconMode” 1 no file is needed only width and height</p></td>
<td></td>
</tr>
<tr>
<td>insertDescrAsTitle</td>
<td>boolean</td>
<td>If this is enabled the content of the field “description” from the category db-record will be inserted as “alt” and “title” attributes to the catselector links.</td>
<td>1</td>
</tr>
<tr>
<td>catmenuNoRootIcon</td>
<td>boolean</td>
<td>disables the “root” icon in mode “tree”.</td>
<td>1</td>
</tr>
<tr>
<td>catmenuRootIconFile</td>
<td>imgResource</td>
<td>Imagefile for the root icon (see “catmenuIconFile”)</td>
<td></td>
</tr>
<tr>
<td>catmenu_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>stdWrap for the complete CATMENU.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  displayCatMenu {
    catmenu_stdWrap.wrap = &lt;div class="news-catmenu"&gt;|&lt;/div&gt;
  }
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>catmenuHeader_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>stdWrap for the header of the CATMENU.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  displayCatMenu {
    catmenuHeader_stdWrap.wrap = &lt;p class="news-catmenu-header"&gt;|&lt;/p&gt;
  }
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>catmenuItem_ACT_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>stdWrap for an active link in the CATMENU.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  displayCatMenu {
    catmenuItem_ACT_stdWrap.wrap = &lt;strong&gt;|&lt;/strong&gt;
    catmenuItem_NO_stdWrap.wrap = |
  }
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>catmenuItem_NO_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for a normal link in the CATMENU.</td>
<td></td>
</tr>
<tr>
<td>catmenuLevel[#]_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>stdWrap for a certain level in the CATMENU in mode “nestedWraps”. Substitute “[#]” with the number of the level (1 is first level).</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  displayCatMenu {
    catmenuLevel1_stdWrap.wrap = &lt;div class="level1"&gt;|&lt;/div&gt;
    catmenuLevel2_stdWrap.wrap = &lt;div class="level2"&gt;|&lt;/div&gt;
    catmenuLevel3_stdWrap.wrap = &lt;div class="level3"&gt;|&lt;/div&gt;
    catmenuLevel4_stdWrap.wrap = &lt;div class="level4"&gt;|&lt;/div&gt;
    catmenuLevel5_stdWrap.wrap = &lt;div class="level5"&gt;|&lt;/div&gt;
  }
}</code></pre></td>
<td></td>
</tr>
</table>

#### Settings for the catRootline -&gt; catRootline.\[options\]

The category rootline is rendered to the template marker ###NEWS_CATEGORY_ROOTLINE###. All settings here start with “catRootline.”

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>showCatRootline</td>
<td>boolean</td>
<td>If this is enabled tt_news will show the category rootline</td>
<td>0</td>
</tr>
<tr>
<td>catRootline_stdWrap</td>
<td>-&gt;stdWrap</td>
<td><p>StdWrap for the complete category rootline.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  # settings for the category rootline
  catRootline {
    showCatRootline = 1
    catRootline_stdWrap.wrap = &lt;div class="news-catRootline"&gt;|&lt;/div&gt;
    # if titles are linked the link points to the page which is configured as category shortcut
    linkTitles = 1
    title_stdWrap.wrap =
    divider = &amp;nbsp;&amp;gt;&amp;nbsp;
  }
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>linkTitles</td>
<td>boolean</td>
<td>Switch which configures if categories are linked or not.</td>
<td>1</td>
</tr>
<tr>
<td>title_stdWrap</td>
<td>-&gt;stdWrap</td>
<td>stdWrap for a single category title in the category rootline</td>
<td></td>
</tr>
<tr>
<td>divider</td>
<td>string</td>
<td>This string is inserted between the category titles in the category rootline</td>
<td></td>
</tr>
</table>

#### Display Settings for  “XML”

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>rss091_tmplFile</td>
<td>resource</td>
<td>XML template for RSS 0.91 feed</td>
<td></td>
</tr>
<tr>
<td>rss2_tmplFile</td>
<td>resource</td>
<td>XML template for RSS 2.0 feed</td>
<td></td>
</tr>
<tr>
<td>atom03_tmplFile</td>
<td>resource</td>
<td>XML template for Atom 0.3 feed</td>
<td></td>
</tr>
<tr>
<td>atom1_tmplFile</td>
<td>resource</td>
<td>XML template for Atom 1.0 feed</td>
<td></td>
</tr>
<tr>
<td>rdf_tmplFile</td>
<td>resource</td>
<td>XML template for RDF feed</td>
<td></td>
</tr>
<tr>
<td>xmlFormat</td>
<td>string</td>
<td><p>Defines the format of the news feed. Possible values are:</p>
<p>rss091, rss2, rdf, atom03 and atom1</p></td>
<td>rss2</td>
</tr>
<tr>
<td>xmlTitle</td>
<td>string</td>
<td><p>The title of your news feed.</p>
<p>(required for rss091, rss2, rdf, atom03, atom1)</p></td>
<td></td>
</tr>
<tr>
<td>xmlLink</td>
<td>string</td>
<td><p>The link to your hompage.</p>
<p>(required for rss091, rss2, rdf, atom03, recommended for atom1)</p></td>
<td></td>
</tr>
<tr>
<td>xmlDesc</td>
<td>string</td>
<td><p>The description of your news feed.</p>
<p>(required for rss091, rss2, rdf, optional for atom03, optional for atom1)</p></td>
<td></td>
</tr>
<tr>
<td>xmlLang</td>
<td>string</td>
<td><p>Your site's language. A list of allowable is available at <a href="http://backend.userland.com/stories/storyReader$16">http://backend.userland.com/stories/storyReader$16</a></p>
<p>(required for rss091, optional for rss2, recommended for atom03, not available for rdf and atom1)</p></td>
<td>en</td>
</tr>
<tr>
<td>xmlIcon</td>
<td>string</td>
<td><p>Provide an icon for your news feed with preferred size of 16x16 px, can be gif, jpeg or png. (required for rss091, optional for rss2 and rdf, not available for atom03 and atom1)</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.displayXML {
  xmlIcon = fileadmin/images/feedicon.gif
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>xmlCopyright</td>
<td>string</td>
<td><p>Copyright notice for content in the channel. Maximum length is 100</p>
<p>(optional for rss091, rss2, atom03, atom1, not available for rdf)</p></td>
<td></td>
</tr>
<tr>
<td>xmlManagingEditor</td>
<td>string</td>
<td><p>The email address of the managing editor of the channel, the person to contact for editorial inquiries. Maximum length is 100.</p>
<p>(optional for rss091, rss2, not available for rdf, atom03 and atom1)</p></td>
<td></td>
</tr>
<tr>
<td>xmlWebMaster</td>
<td>string</td>
<td><p>The email address of the webmaster for the channel, the person to contact if there are technical problems. Maximum length is 100.</p>
<p>(optional for rss091, rss2, not available for rdf, atom03 and atom1)</p></td>
<td></td>
</tr>
<tr>
<td>xmlLastBuildDate</td>
<td>boolean</td>
<td><p>The last time the content of the channel changed. (when the latest news was added)</p>
<p>(optional for rss091, rss2, required for atom03 and atom1, not available for rdf)</p></td>
<td>1</td>
</tr>
<tr>
<td>xmlLimit</td>
<td>int+</td>
<td><p>Limit for news records in the RSS/XML feed</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.displayXML {
  xmlLimit = 10
}</code></pre></td>
<td>10</td>
</tr>
<tr>
<td>xmlCaching</td>
<td>boolean</td>
<td>Allow caching for the RSS/XML feed</td>
<td>1</td>
</tr>
<tr>
<td>dontInsertSiteUrl</td>
<td>boolean</td>
<td>If set, the links in the XML feeds are not preprended with the siteUrl.</td>
<td>0</td>
</tr>
<tr>
<td>xmlDeclaration</td>
<td>string</td>
<td><p>In XML-feeds from tt_news the template marker ###XML_DECLARATION### will be substituted with this string:</p>
<pre><code>&lt;?xml version="1.0" encoding="iso-8859-1"?&gt;</code></pre>
<p>The “encoding” attribue will be substituted with the globally configured charset (config.metaCharset).</p>
<p>If you if you want to override the default xml-declaration with a given string, you can do this by setting an own xmlDeclaration.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.displayXML {
  xmlDeclaration = &lt;?xml version="1.0" encoding="utf-8"?&gt;
}</code></pre></td>
<td></td>
</tr>
</table>

#### Language settings

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>sys_language_mode</td>
<td>string</td>
<td><p>This configures how not-translated new-records are handled.</p>
<p>possible values: “strict”.</p>
<p>(if a value for “page.config.sys_language_mode” is given and “plugin.tt_news.sys_language_mode” is empty, tt_news will take this value)</p>
<p>Default is to display the record in the default language (sys_language_uid=0) if there is no translation available. Setting the “sys_language_mode” to “strict” will only display records in the choosen language.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news.sys_language_mode = strict</code></pre>
<p>see: <a href="http://typo3.org/documentation/document-library/references/doc_core_tsref/4.0.0/view/7/3/">TSref-&gt;CONFIG</a> -&gt; search: “sys_language_mode”</p></td>
<td></td>
</tr>
<tr>
<td>showNewsWithoutDefaultTranslation</td>
<td>boolean</td>
<td>If you have a website with two languages (english = default, german = 1) than the default is not to show news in the german translation that have no parent in the default language. With the the option “showNewsWithoutDefaultTranslation” it is possible to disable this behaviour.</td>
<td>0</td>
</tr>
<tr>
<td>showLangLabels</td>
<td></td>
<td><p>Display language labels and/or flags in news articles.</p>
<p>The language labels are inserted in the html-template with the marker ###NEWS_LANGUAGE### .</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  showLangLabels = 0
  showFlags = 1
  flagImage {
    file.maxW = 16
  }
}</code></pre></td>
<td>0</td>
</tr>
<tr>
<td>showFlags</td>
<td>boolean</td>
<td>Display flag Image.</td>
<td>0</td>
</tr>
<tr>
<td>flagPath</td>
<td>string</td>
<td><p>Path to the flag-images.</p>
<p>If this is empty, the flags from “typo3/gfx/flags/” are taken</p></td>
<td></td>
</tr>
<tr>
<td>flagImage</td>
<td>-&gt; IMAGE</td>
<td>Flag image configuration array.</td>
<td></td>
</tr>
</table>

#### Other Settings

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Description:</strong></th>
<th><strong>Default:</strong></th>
</tr>
</thead>
<tr>
<td>defaultCode</td>
<td>string</td>
<td><p>If “code” (see above) is empty the value of defaultCode is taken instead. By default it's not set and a help screen will appear if “code” is also empty.</p>
<p>By setting this parameter you can also define a different template part for displaying news-records with the “insert records” content element.</p>
<p><strong>Example:</strong></p>
<p>This will render records in the “insert records” content element with the LIST template (default is: SINGLE_RECORD_INSERT).<br></p>
<pre><code>plugin.tt_news.defaultCode = LIST</code></pre></td>
<td></td>
</tr>
<tr>
<td>displayCurrentRecord</td>
<td>boolean</td>
<td><p>If set, certain settings are manipulated in order to let the script render one or more single items as an "insert records" content-element.</p>
<p>You can change between the SINGLE and the LIST view to display the items by setting the "defaultCode". The default template for this is a slightly changed version of the SINGLE template called "TEMPLATE_SINGLE_RECORDINSERT".</p></td>
<td></td>
</tr>
<tr>
<td>itemMarkerArrayFunc</td>
<td>string</td>
<td>If this is set to a valid function name, the marker array from class tx_ttnews is processed by a user-defined function. <br>See file: “res/example_itemMarkerArrayFunc.php”  for description and needed TS setup.</td>
<td></td>
</tr>
<tr>
<td>newsAmenuUserFunc</td>
<td>string</td>
<td>If this is set to a valid function name, the archive menu items are processed by a user function. <br>See file: “res/example_amenuUserFunc.php”  for an example of how to divide the Archive menu to years by a user function.</td>
<td></td>
</tr>
<tr>
<td>imageMarkerFunc</td>
<td>string</td>
<td>Use this to process the image markers with your own userfunction. See file: “res/example_imageMarkerFunc.php”  for an example, that wraps the images for the news single view in different wraps. -&gt; useful for positioning the images by CSS.</td>
<td></td>
</tr>
<tr>
<td>userPageBrowserFunc</td>
<td>string</td>
<td>With this userfunction you can substitute the build-in pagebrowser from tt_news with your own script. See file: “res/example_userPageBrowserFunc.php”  for examples.</td>
<td></td>
</tr>
<tr>
<td>_LOCAL_LANG</td>
<td>string</td>
<td><p>Here you can overwrite values from the language file. See ext/tt_news/pi/locallang.xml for a list of all translated words.<br><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
 _LOCAL_LANG.de {
  latestHeader = Das Allerneuste vom Neuen!
  more = [weiterlesen...]
  pi_list_browseresults_displays = Sie sehen Artikel
 ###SPAN_BEGIN###%s bis %s&lt;/span&gt; von ###SPAN_BEGIN###
%s&lt;/span&gt;
 }
}</code></pre></td>
<td></td>
</tr>
<tr>
<td>_CSS_DEFAULT_STYLE</td>
<td>string</td>
<td><p>Default CSS-styles for tt_news.</p>
<p><strong>Example:</strong></p>
<pre><code>plugin.tt_news {
  _CSS_DEFAULT_STYLE (
  /* example styles for the pagebrowser*/
   .tx-ttnews-browsebox TD { font-size: 10px; }
   .tx-ttnews-browsebox-strong,&#32;
   .tx-ttnews-browsebox-SCell { font-weight: bold; }
   .tx-ttnews-browsebox-SCell { background-color: #EEE; }
  )
}</code></pre></td>
<td></td>
</tr>
</table>

#### FAQ

- <strong>Q:</strong> There are 3 ways (constants, setup and flexforms) to set a value for the e.g. “SINGLE view” page. If I set all 3, which will win?<br>
  <strong>A:</strong> The flexform value from the tt_news content element will override values from TypoScript. In TS values set directly in the setup field will override values from the constant editor. <br>
  To see the current TS settings for a page, click on “Template” in the “Web” menu, choose this page in the pagetree, and open the “TypoScript Object Browser” on this page. (See screenshot at the beginning of this chapter).

<a name="original-typoscript-examples"></a>

### TypoScript Examples:

##### Insert a news LATEST element in the left column, so that it is visible on all pages:

```

### News LATEST in left column
lib.newsLatest < plugin.tt_news
lib.newsLatest {
  code >
  code = LATEST
  pid_list >
  pid_list = 2,3 # the pids of the pages where your news are stored
  catImageMode = 0
  catTextMode = 0
}
# add tmp to page Object
page.subparts.NEWSLATEST < lib.newsLatest
```

If you don't use subparts in your TS, you can use something like this to insert "tmp.newsLatest" to your page object:

```
page.10.43 < lib.newsLatest
```

##### Render news-articles with graphical header in SINGLE view:

<pre><code>
### SINGLE news with graphical header
plugin.tt_news {
  displaySingle {&#32;
    title_stdWrap.cObject = IMAGE
    title_stdWrap.cObject.file = GIFBUILDER
    title_stdWrap.cObject.file {&#32;
      XY = [10.w]+2,30
      backColor = #FFFFFF
      10 = TEXT
      10.text.field = title
      10.text.case = upper
      10.fontSize = 18
      10.fontFile = t3lib/fonts/verdana.ttf
      10.fontColor = #769400
      10.offset = 1,20
      10.antiAlias = 0
      10.niceText = 1
    }
  }
}</code></pre>

##### The Category-Selector

<strong>\[depreciated\]</strong> Since tt_news 2.2.0 the category selector is a normal content element: CATMENU. So take this as a general TS example – maybe useful for other purposes.

This will insert a simple list of all tt_news categories from configurable folders to the left content-column. Clicking on a category link will display only news with the selected category. (highlights the current category)

```
### news Category Selector
page.10.subparts.left_content >
page.10.subparts.left_content = CONTENT
page.10.subparts.left_content {
    table = tt_news_cat
    select {
        # the category folder(s)
        pidInList = 124
    }
    renderObj = COA
    renderObj.wrap = <div class="news-archive-item">|</div>
    renderObj {
        10 = TEXT
        10.field = uid
        10.dataWrap = <a href=index.php?id={TSFE:id}&tx_ttnews[cat]= | >
        10.insertData = 1
        20 = TEXT
        20 {
            field = title
            wrap = <strong>|</strong>
            if {
                value.field = uid
                equals.data = GPvar:tx_ttnews|cat
            }
        }
        21 = TEXT
        21 {
            field = title
            wrap = |
            if {
                value.field = uid
                equals.data = GPvar:tx_ttnews|cat
                negate = 1
            }
        }
        30 = TEXT
        30.value = </a><br />
    }
}
```

##### Default news id

Insert the following lines to the setup field of an ext-template at the page where you want to display the latest news item in SINGLE view if no SINGLE view for another record was requested:

<pre><code># hide the "no news id" message
plugin.tt_news._LOCAL_LANG.default.noNewsIdMsg = &amp;nbsp;
# set the tt_news singlePid to the current page
plugin.tt_news.singlePid = 977&#10;
# fill the content of the main-column to a tmp.object&#32;
tmp.pagecontent &lt; page.10.subparts.contentarea&#10;
# clear the content of the main column&#32;
page.10.subparts.contentarea &gt;&#10;
# build a new object for this column as content-object-array
page.10.subparts.contentarea = COA
page.10.subparts.contentarea {
  10 = CONTENT
  10.table = tt_news
  10.select {
# insert the pids of all pages from where you want to fetch news.&#32;
# the recursive-field has no influence on this selection
    pidInList = 1078,1079,1080,1081,1082,1083,1084
    orderBy = datetime desc
    max = 1
  }
# insert the object “10.” only if there is no SINGLE news selected
  10.stdWrap.if.isFalse.data = GPvar:tx_ttnews|tt_news
# re-insert the normal pagecontent to the page&#32;&#32;
  20 &lt; tmp.pagecontent
}</code></pre>

The page in this example contains 2 columns. The news LIST is located in the left column. the main column (page.10.subparts.contentarea) contains a SINGLE news content-element.

##### LIST and SINGLE at the same page

With a small TypoScript condition it's possible to show the news SINGLE view at the same page where the LIST is. This has some advantages for realUrl links:

Insert this to the setup field:

```
# clear the code field
plugin.tt_news.code >
plugin.tt_news.code = LIST

# prevent indexing of the LIST view
config.index_enable = 0

[globalVar = GP:tx_ttnews|tt_news > 0]

  # set code to SINGLE if the GETvar tx_ttnews[tt_news] exists
  plugin.tt_news.code = SINGLE

  # enable indexing of the SINGLE view
  config.index_enable = 1

[global]

# clear main content in page object
page.10.subparts.content >

# load tt_news as content to the page object
page.10.subparts.content < plugin.tt_news
```

##### How to get rid of the &lt;p class="bodytext"&gt;  wrap ?

Add one of the following lines to your TS-Setup field:

```
# this will remove the complete <p> tag from all news content elements
plugin.tt_news {
  general_stdWrap {
    parseFunc.nonTypoTagStdWrap.encapsLines.nonWrappedTag >
  }
}
# this will remove the complete <p> tag from ALL content elements
lib.parseFunc_RTE.nonTypoTagStdWrap.encapsLines.nonWrappedTag >
# This will remove the <p class="bodytext"> wrap from subheader, author and links
plugin.tt_news {
  # unset general_stdWrap
  general_stdWrap >

  displayList {
    # add a wrap to the subheader
    subheader_stdWrap.wrap = <p>|</p>
  }

  displaySingle {
    # add parseFunc to the subheader
    subheader_stdWrap.parseFunc < lib.parseFunc_RTE
    # prevent adding of <p> tags
    subheader_stdWrap.parseFunc.nonTypoTagStdWrap.encapsLines.nonWrappedTag >
    # add parseFunc to the bodytext
    content_stdWrap.parseFunc < lib.parseFunc_RTE
    # add parseFunc to the links field
    linksItem_stdWrap.parseFunc < lib.parseFunc_RTE
    # prevent adding of <p> tags
    linksItem_stdWrap.parseFunc.nonTypoTagStdWrap.encapsLines.nonWrappedTag >
  }
}
```

<a name="original-registers"></a>

### Registers

Registers can be considered as a clipboard which is in this case used to traverse values from the tt_news class to the TypoScript setup.

<table>
<thead>
<tr>
<th><strong>Name:</strong></th>
<th><strong>Description:</strong></th>
</tr>
</thead>
<tr>
<td>newsMoreLink</td>
<td><p>This register is filled with the html-string for the more-link</p>
<p>example:</p>
<pre><code>&lt;a href="single/article/roeta-aula-dum/"&gt;more&lt;/a&gt;</code></pre></td>
</tr>
<tr>
<td>newsCategoryUid</td>
<td>This register holds the Uid of the category of the current news record. if there is more than on category assigned, the uid of that one is choosen that is first in the list of categories of the news record.</td>
</tr>
<tr>
<td>newsKeywords</td>
<td>This register is filled with the value of the field “Keywords”.</td>
</tr>
<tr>
<td>newsSubheader</td>
<td>This register is filled with the value of the field “Subheader” (short).</td>
</tr>
</table>

##### Alternative ”more”-Link

If you want the “more”-link to appear inside the wrap of the subheader, you can use the stdWrap-function “append” to wrap the content of the register “newsMoreLink” to the subheader. Now the “more”-link should appear in the same line (and the same &lt;p&gt; tag) as the subheader.  <br>
<br>
<strong>Example:</strong>

```
plugin.tt_news.displayList.subheader_stdWrap {
  append = TEXT
  append.data = register:newsMoreLink
  append.wrap = <span class=”myclass”>|</span>
}
```

##### Conditional ”more”-Link

With one more line of Typoscript the alternative “more” link can be made conditional – means: it will show up when the field “bodytext” contains something.

<strong>Example:</strong>

```
plugin.tt_news.displayList.subheader_stdWrap {
  append = TEXT
  append.data = register:newsMoreLink
  append.wrap = <span class=”myclass”>|</span>
  append.if.isTrue.field = bodytext
}
```

##### Different wraps by category

A register named “newsCategoryUid” is filled from the script with the uid of the first assigned category. You can access this register by TS to generate different wraps for different categories.<br>
<br>
<strong>Example:</strong>

<pre><code>plugin.tt_news.displayList {&#32;
 title_stdWrap.wrap = &lt;div class="news-list-title-{register:newsCategoryUid}"&gt;|&lt;/div&gt;
 title_stdWrap.insertData=1
}
</code></pre>

You need a css-class for each category that contains the uid of the category in its name. for example:

```
.news-list-title-4 { background-color: #090;}
```

##### Adding dynamic Metatags in SINGLE view

The registers “newsKeywords” and “newsSubheader” can be used to fill values from the news record to the &lt;meta&gt; tags of the page with the SINGLE view on it. They are not filled in LIST and LATEST view.<br>
<br>
<strong>Example:</strong>

This example assumes, that you've installed the extension “Meta tags extended” (extKey: metatags). The output of the extension is added to the “page” object as “headerData.999” (extension default).

```
page.headerData.999 {
local >
  local {
    description.data = register:newsSubheader
    keywords.data = register:newsKeywords
  }
}
```

<a name="original-realurl-and-simulatestaticdocuments"></a>

### RealUrl and SimulateStaticDocuments

Since tt_news only uses standard "typolink" functions to build its links, it works with “simulateStaticDocuments” and “RealUrl”.

A RealUrl configuration example is included. See file: EXT:tt_news/res/realUrl_example_setup.txt <br>
Copy the contents of this file to your /typo3conf/localconf.php. See comments in file for needed changes. The only thing which is needed change should be the id of the rootpage. For detailed information about the configuration of this extension see the “[realUrl manual](http://typo3.org/documentation/document-library/extension-manuals/realurl/current/)”.

tt_news offers several ways to optimize RealUrls that include tt_news parameters. By default all links to a news single view will contain all GETvars that are needed to build the “back to List”-link. In case a link points from a LIST showing an archive period to the SINGLE view its realUrl would look like this:

http://www.example.com/news/archive/period/1112313600/2681999/archived/article/newstitle/

Which means: \[domain name\]/\[pagetitle\]/\[pagetitle\]/\[label for archive vars\]/\[period start in unixtime\]/\[period length in seconds\]/\[tx_ttnews\[arc\]\]/\[label for news title\]/\[title of the news record\]

This shows two problems at once:

a) Something like “1112313600” can not be considered as “speaking Url”. For almost all humans it is not obvious that this means: April 1<sup>st</sup> 2005.

b) If the news article is shown in more than one list, there will be different SINGLE views with different backPid parameters. There will be multiple instances of the article in the page cache too, which will f.e. produce multiple search results for the same article in indexed search. RealUrl will detect these duplicates and will disable caching what will slow down the site.

Both problems can be solved by adding this to your TS setup:

```
plugin.tt_news {
  dontUseBackPid = 1
  useHRDates = 1
}
```

“dontUseBackPid” will prevent the backPid and all other backPid-related parameters in links from tt_news. The disadvantage of this feature is, that now the backPids from all SINGLE views will point to the same page – the one that is configured as “plugin.tt_news.backPid”.

“useHRDates” will enable tt_news to use “year” and “month” instead of “pS”. “pL” and “arc”.

Now the URL from above should look like this:

http://www.example.com/news/article/newstitle/

With the monthnames and numbers as key-value pairs in the realUrl configuration, Urls with “speaking archive dates” are possible (see example realUrl configuration file). Links, pointing to archive periods would look like this:

[http://www.example.com/news/2005/april/](http://www.example.com/news/2005/april/)

With two additional parameters tt_news can be configured to add the values for “year”, “month” and even the “day” to the links pointing to the SINGLE view. “useHRDatesSingle” will enable the use of all three vars, “useHRDatesSingleWithoutDay” will add only “year” and “month” to this links.

Example:

```
plugin.tt_news {
  useHRDates = 1
  useHRDatesSingle = 1
  useHRDatesSingleWithoutDay = 1
}
```

The table shows with which configuration links would look how:

<table>
<thead>
<tr>
<th><strong>code</strong></th>
<th><strong>useHRDatesSingle</strong></th>
<th><strong>useHRDatesSingleWithoutDay</strong></th>
</tr>
</thead>
<tr>
<td>LIST/LATEST</td>
<td>http://www.example.com/news/</td>
<td>http://www.example.com/news/</td>
</tr>
<tr>
<td>AMENU</td>
<td>http://www.example.com/news/view/2005/04/</td>
<td>http://www.example.com/news/view/2005/04/</td>
</tr>
<tr>
<td>SINGLE</td>
<td>http://www.example.com/news/view/2005/04/12/this-is-awesome/</td>
<td>http://www.example.com/news/view/2005/04/this-is-awesome/</td>
</tr>
</table>

<br>
("view" is the name of the realUrl postVarSet for tt_news)

The table shows all views at the same page (news/). This is possible with a bit TypoScript which is explained in the section “TypoScript Examples” in this manual.

<strong>SimulateStaticDocuments</strong>

This feature is not so sophisticated as realUrl and therefore a bit easier to configure - you'll only have to add the lines below to your TS setup. With SimulateStaticDocuments the URLs of your site will look like this:

http://server.com/news/newstitle+M5aj89345.0.html

To get rid of the GET parameters from tt_news showing in the adressbar of your browser, you can add them to the pEnc_onlyP list (see example):

##### Example:

<pre><code>
config {
  simulateStaticDocuments=1
  simulateStaticDocuments_pEnc=md5
  # displays 22 chars of the page title
  simulateStaticDocuments_addTitle=22&#10;
  # include the GET parameters from tt_news to the encoded vars (all in one line)
  simulateStaticDocuments_pEnc_onlyP = cHash, L, print, tx_ttnews[backPid],&#32;
tx_ttnews[tt_news], tx_ttnews[pS], tx_ttnews[pL], tx_ttnews[arc], tx_ttnews[cat],&#32;
tx_ttnews[pointer], tx_ttnews[swords]
}</code></pre>

More information:  [Tsref-&gt;CONFIG](http://typo3.org/documentation/document-library/references/doc_core_tsref/4.0.0/view/7/3/)

<a name="original-date-and-time-formats"></a>

### Date and Time formats

The display of date and time values in the FrontEnd depends on the environment where TYPO3 is installed. tt_news uses the global language-settings from PHP and then it formats the date and time values with the stdWrap function "strftime". (see: [http://www.php.net/manual/en/function.strftime.php](http://www.php.net/manual/en/function.strftime.php) )

The defaults for formating of the date and time strings are configured in the TS-setup of tt_news.

<strong>Notice:</strong> if you have one of the <strong>ts_language_xx</strong> extensions installed and configured as default language, these extension will override the default settings for the tt_news time formating. The language specific TS settings for several extensions can be found in the file "ext_typoscript_setup.txt" in the (ts_language-) extensions install directory (e.g. "typo3/ext/ts_language_de/ext_typoscript_setup.txt" for the german settings).

![Grafik181](Original/manual-images/10000000000001B8000000546FEBD100.png)

These settings are again overridden by settings you make in your main TS template or in some "+ext" templates located in  pages below the main template. If you look in the "template analyzer" you see the loading order of the TS-settings. The values in the template at the end of the list will override previous settings):

![Grafik191](Original/manual-images/10000000000001B00000003EBDF8BDB8.png)

To view or change the settings for a page, click on “Template” in the “Web” menu, choose this page in the pagetree, and open the “TypoScript Object Browser” on this page. (See screenshot at the beginning of the section “Configuration”).

##### Examples:

- Your site is a "one-language-site"  and you configured the site-language as default language of TYPO3. If you have a ts_language_xx extension installed, to set some country specific settings for other extensions, I suggest to copy the part which refers to tt_news in your main template or an ext template which is included. Here an example for german settings:

```
# set the TYPO3 language to german
config.language = de
# set the PHP locale to german
config.locale_all = de_DE

# tt_news date & time formats
plugin.tt_news {
  archiveTitleCObject {
    10.strftime = %B - %Y
  }
  getRelatedCObject {
      20.strftime = %d.%m.%Y %H:%M
  }
  displaySingle {
    date_stdWrap.strftime= %d.%m.%y
    time_stdWrap.strftime= %H:%M
  }
  displayLatest {
    date_stdWrap.strftime= %d.%m.%y
    time_stdWrap.strftime= %H:%M
  }
  displayList {
    date_stdWrap.strftime= %A %d. %B %Y
    time_stdWrap.strftime= %d.%m.%y %H:%M
  }
}
```

<strong>Hint:</strong> If the locale_all setting "de_DE" don't work on your WAMP installation, try to set it to "german". There are some differences in the handling of the php-locale on windows and linux.

- If your site is a multilanguage site like the "one-tree-fits-all-languages" example from the "testsite" package (see: [http://typo3.org/documentation/tips-tricks/multi-language-sites-in-typo3/](http://typo3.org/documentation/tips-tricks/multi-language-sites-in-typo3/) ) you can add the country specific settings to the language condition in your TS-setup:

```
# Setting up the language variable "L" to be passed along with links
config.linkVars = L

# German language, sys_language.uid = 2
[globalVar = GP:L = 2]
config.sys_language_uid = 2
config.language = de
config.locale_all = de_DE

# set german date & time formats
plugin.tt_news {
  archiveTitleCObject {
    10.strftime = %B - %Y
  }
  getRelatedCObject {
      20.strftime = %d.%m.%Y %H:%M
  }
  displaySingle {
    date_stdWrap.strftime= %d.%m.%y
    time_stdWrap.strftime= %H:%M
    age_stdWrap.age =  Minuten | Stunden | Tage | Jahre
  }
  displayLatest {
    date_stdWrap.strftime= %d.%m.%y
    time_stdWrap.strftime= %H:%M
  }
  displayList {
    date_stdWrap.strftime= %A %d. %B %Y
    time_stdWrap.strftime= %d.%m.%y %H:%M
  }
}
[global]

# Danish language, sys_language.uid = 1
[globalVar = GP:L = 1]
config.sys_language_uid = 1
config.language = dk
config.locale_all = danish

# set danish date & time formats
plugin.tt_news {
  # sorry, don't know the danish date & time settings ;-)
}
[global]

```

<a name="original-multilanguage-news"></a>

### Multilanguage News

Since version 2.0.0 tt_news supports the localization features introduced with TYPO3 3.7.0. Now you can build a true “one-tree-fits-all-languages” site without breaking this concept by using a news-sysfolder for each language.

<strong>Note:</strong> <br>
If you use TYPO3 3.6.2, tt_news will work as known, because the localization features will be disabled if no TYPO3 3.7.0 or higher is found.

To integrate tt_news in a multilanguage site, follow the steps described below.

Environment for this example: a working multilanguage site for normal content with tt_news 2.0.0 installed and some news articles.

Open the sysfolder where your news are located (in web/list view) and create an “Alternative Page Language” for each desired translation. <br>
<br>

![Grafik20](Original/manual-images/100000000000011B0000005D77509864.png)

Now activate the “localization view”:<br>

![Grafik22](Original/manual-images/10000000000000970000004129788298.png)

If you assigned flag-images to your website languages you should see something like this in your browser:<br>

![Grafik23](Original/manual-images/10000000000002150000005E2A38A59C.png)

<br>
Click on a flag icon (or the language label) to “localize” a news db-record in a certain language. Now the flag-icon is moved to the “localization” column to show that this news record is translated.

<strong>Hint:</strong> <br>
If you don't want the localized news records to be immediately visible on the website you can enable “Hide new translations” in the extension configuration (see section “Installation”).

![Grafik24](Original/manual-images/10000000000001B600000060B59BAF22.png)

The titles of the news records had been prepended with “\[Translate to {language_label}\]”.

<strong>Hint:</strong> <br>
Prepending titles with “\[Translate to {language_label}\]” can be disabled in the extension configuration. If this is disabled “(copy \[#\])” will be added to the titles of localized records. This can be disabled, too by setting “Prepend at copy” to” 0” (see “Localization mode for text fields” and “Prepend at Copy” in section “Installation”). <br>

<strong>Language = all</strong>

if you set the language in a news record to “all” ths record will be displayed in all available languages.<br>

![Grafik52](Original/manual-images/10000000000002310000001E54B55FF4.png)

Now let's see what else changed in a “localized” news article:

![Grafik50](Original/manual-images/10000000000002030000030E447DD6EA.png)

![Grafik51](Original/manual-images/10000000000001EA00000158D8A6A666.png)

You see, that some fields are “missing” in the translated version. Those fields are taken from to the original-language (f.e.: type, related news). Categories are always copied from the record in the default language. The localized article shows only which categories are assigned they are not editable in translations. If the record has categories assigned that are not in the list of allowsed categories for the current BE user a warning message will be displayed and saving of the article will be disabled (see section “Categories” for more information).

<strong>Hint:</strong>  <br>
The image field of a localized news article is excluded by default (images are alwas taken from the record in the default language). If you need localized images (f.e. if the images show texts) you can enable the "image" field for translated news by setting "l10n_mode_imageExclude" to “0” in the extension configuration.

All fields are showing the value of their original-language below the input field.

#### Sys_language_mode

With the TS-var “sys_language_mode”, you can configure the handling of not translated news-articles. The default is to display the article in the default language if there is no translation was found. If you don't want this behaviour you can set “sys_language_mode” to strict

##### Example:

```
plugin.tt_news.sys_language_mode = strict
```

Let's say you have 10 news articles in your site (in the default  language) and 5 of them are translated to the selected language. In the default “sys_language_mode” a news list will display 10 items. With “sys_language_mode=strict” the same list will show only 5 news articles.

#### The Language Menu

The example language-menu (/media/scripts/example_languageMenu.php) coming with older TYPO3 packages (“testsite” package) does not support the tt_news GETvars (the parameters in the Adressbar). The HMENU type=language (new in TYPO3 3.7.0) does exactly the same.

I included a new version of this script in the tt_news distribution. See file: EXT:tt_news/res/tt_news_languageMenu.php<br>
This version keeps the link vars from tt_news (and other extensions) and it also works with simulateStaticDocuments and RealUrl.

You can also use the extension: “sr_language_menu” to switch your website's languages. This extension keeps also the linkVars from tt_news.

<a name="original-xml-feeds-from-tt_news"></a>

### XML feeds from tt_news

To enable your site for serving news as XML-feed, add the static ext-template “News-feed (RSS 0.91, RSS 2 , RDF, Atom 0.3, Atom 1.0)” to your TypoScript setup. This adds a new page-type (100) and configures tt_news with the code “XML”, if a page with type=100 is requested.

![Grafik47](Original/manual-images/100000000000020C0000006A17F0F45E.png)

the other settings for XML feeds can be configured in the constant editor or directly in your TypoScript setup.

![Grafik46](Original/manual-images/10000000000001DD000000D9C1FB22AE.png)

Here's a comparison chart of the required (r), optional (o) and not available (n/a) settings for the different feed formats:

<table>
<tr>
<td></td>
<td><strong>rss091</strong></td>
<td><strong>rss2</strong></td>
<td><strong>rdf</strong></td>
<td><strong>atom03</strong></td>
<td><strong>atom1</strong></td>
</tr>
<tr>
<td><strong>xmlTitle</strong></td>
<td>r</td>
<td>r</td>
<td>r</td>
<td>r</td>
<td>r</td>
</tr>
<tr>
<td><strong>xmlLink</strong></td>
<td>r</td>
<td>r</td>
<td>r</td>
<td>r</td>
<td>o</td>
</tr>
<tr>
<td><strong>xmlDesc</strong></td>
<td>r</td>
<td>r</td>
<td>r</td>
<td>o</td>
<td>o</td>
</tr>
<tr>
<td><strong>xmlLang</strong></td>
<td>r</td>
<td>o</td>
<td>n/a</td>
<td>o (recommended)</td>
<td>n/a</td>
</tr>
<tr>
<td><strong>xmlIcon</strong></td>
<td>r</td>
<td>o</td>
<td>o (must be 88x31px)</td>
<td>n/a</td>
<td>n/a</td>
</tr>
</table>

If you want to include the settings by TS – Here's the code:

<pre><code># Configure tt_news to display the xml template&#32;
plugin.tt_news {
  displayXML {
    # rss091_tmplFile = EXT:tt_news/res/rss_0_91.tmpl
    # rdf_tmplFile = EXT:tt_news/res/rdf.tmpl
    # atom03_tmplFile = EXT:tt_news/res/atom_0_3.tmpl
    # atom1_tmplFile = EXT:tt_news/res/atom_1_0.tmpl
    rss2_tmplFile = EXT:tt_news/res/rss_2.tmpl&#10;
    # possibile values: rss091 / rss2 / rdf / atom03 / atom1&#32;&#32;
    xmlFormat = rss2&#10;
    xmlTitle = example.com: Latest News
    xmlLink = http://example.com/
    xmlDesc = Latest News
    xmlLang = en
    xmlIcon = fileadmin/tt_news_article.gif
    title_stdWrap.htmlSpecialChars = 1
    title_stdWrap.htmlSpecialChars.preserveEntities = 1
    subheader_stdWrap.stripHtml = 1
    subheader_stdWrap.htmlSpecialChars = 1
    subheader_stdWrap.htmlSpecialChars.preserveEntities = 1
    subheader_stdWrap.crop = 100 | ... | 1
    subheader_stdWrap.ifEmpty.field = bodytext
    xmlLastBuildDate = 1
  }
}&#10;&#10;
## This enables the xml news feed
xmlnews = PAGE
xmlnews {
  typeNum = 100&#10;
  10 &gt;
  10 &lt; plugin.tt_news
  10.pid_list &gt;
  10.pid_list = {$plugin.tt_news.pid_list}
  10.singlePid = {$plugin.tt_news.singlePid}
  10.defaultCode = XML&#10;
  config {
    disableAllHeaderCode = 1
    additionalHeaders = Content-type:text/xml
    no_cache = 1
    xhtml_cleaning = 0
  }
}
## To get an additional RDF feed add the following
rdffeed = PAGE
rdffeed &lt; xmlnews
rdffeed {
 10.displayXML.xmlFormat = rdf
 10.displayXML.xmlIcon = fileadmin/feed_icon_88x31.gif
 typeNum = 101
}&#10;
## To get an additional Atom 0.3 feed add the following
atom03feed = PAGE
atom03feed &lt; xmlnews
atom03feed {
 10.displayXML.xmlFormat = atom03
 typeNum = 102
}
## To get an additional Atom 1.0 feed add the following
atom1feed = PAGE
atom1feed &lt; xmlnews
atom1feed {
  10.displayXML.xmlFormat = atom1
  typeNum = 103
}
</code></pre>

<strong>Hint:</strong> <br>
if you add the line below to the header of your site, browsers will detect this site as a RSS-source. (f.e. Firefox 1 with the nice “Add life bookmarks” feature)

<pre><code>&lt;link rel="alternate" type="application/rss+xml" title="RSS-Feed"&#32;
href="http://my-server.org/index.php?id=5&amp;type=100"&gt;</code></pre>

<strong>More information:</strong>

RSS 0.91 specification: [http://my.netscape.com/publish/formats/rss-spec-0.91.html](http://my.netscape.com/publish/formats/rss-spec-0.91.html)

RSS 2.0 specification: [http://blogs.law.harvard.edu/tech/rss](http://blogs.law.harvard.edu/tech/rss)

RDF specification: [http://web.resource.org/rss/1.0/spec](http://web.resource.org/rss/1.0/spec) / [http://www.w3.org/TR/rdf-syntax-grammar/](http://www.w3.org/TR/rdf-syntax-grammar/)

Atom 0.3 specification: [http://www.atomenabled.org/developers/syndication/atom-format-spec.php](http://www.atomenabled.org/developers/syndication/atom-format-spec.php)

Atom 1.0 specification: [http://www.atomenabled.org/developers/syndication/](http://www.atomenabled.org/developers/syndication/)

<a name="original-extending-tt_news"></a>

## Extending tt_news

There are several possibilities to extend/change the functionality of tt_news without building a new extension (see list below). If you need additional fields in the BE-Form, you can create an extension with the kickstarter, that adds the new fields to the tt_news database-table. After this, take a look to the file EXT:tt_news/res/example_itemMarkerArrayFunc.php for an example, how to display the contents of an additional field with a userdefined marker.

You can also have a look at the extensions [“news_author_rel”](http://typo3.org/extensions/repository/search/news_author_rel/) and [“news_dam_con”](http://typo3.org/extensions/repository/search/news_dam_con/) which show how to extend tt_news by a field. “news_author_rel” offers also a single view for related records.

Another code example for using the hook in function getItemMarkerArray() can be found in the extension [chcnewscon](http://typo3.org/extensions/repository/search/chcnewscon/). So there should be enough “sources” to copy &amp; paste your own “news_special_extended” extension.

Good Luck ;-)<br>
<br>
Here the list of the userfunctions:

- “newsAmenuUserFunc”: for processing the archive menu -&gt; see example in folder res/
- “itemMarkerArrayFunc”: for processing the complete marker array  -&gt; see example in folder res/
- “imageMarkerFunc”: gives you the possibility to process the image markers by a user function. This userfunction works a bit different from the others: if it is enabled, the images are only processed by the userfunction not by both functions. (this could already be done by the “itemMarkerArrayFunc” but this would process the same images two times) Added an new example script: “res/example_imageMarkerFunc.php” that uses the new userfunction to add different wraps to the images in single view (see comments in file for needed TS-settings)   -&gt; see example in folder res/
- “userPageBrowserFunc”: With this userfunction you can substitute the build-in pagebrowser from tt_news with your own script. See file: “res/example_userPageBrowserFunc.php”. <br>
  With the two example-pagebrowsers from this file it is possible, to use html-code like images for the “next” and “previous” links.
- you can define different template parts with: “altMainMarkers” -&gt; see example in “Reference”.

There are many function-“hooks” in the tt_news extension:

- you can add extra-codes to the FF sheets with the function from “class.tx_ttnews_itemsProcFunc.php”: This function is called from the flexform xml files by using “tx_ttnews_itemsProcFunc-&gt;user_insertExtraCodes” <br>
  this adds the “codes” to the “What to display” selectbox, that are found in the array: $GLOBALS\['TYPO3_CONF_VARS'\]\['EXTCONF'\]\['tt_news'\]\['what_to_display'\].
- Hook for processing the extra codes in function main_news() (extraCodesProcessor).
- Hook for processing extra markers for each news record in function getItemMarkerArray() (extraItemMarkerProcessor) .
- Hook for processing the selectConf-array in function getSelectConf() (processSelectConfHook).
- Hook for processing extra markers for the complete output in function displayList() (extraGlobalMarkerHook) .
- Hook for adding a userdefined category menu (catmenu) in function displayCatmenu() (userDisplayCatmenuHook) .
- Hook to add fields to search form in function displayList() (additionalFormSearchFields)
- Hook to post-process search condition in function searchWhere() (searchWhere)

For more information about hooks see: [TYPO3 Core APIs / The concept of "hooks"](http://typo3.org/documentation/document-library/core-documentation/doc_core_api/4.0.0/view/3/4/)<br>
and: [http://typo3.org/development/articles/how-to-use-existing-hooks/](http://typo3.org/development/articles/how-to-use-existing-hooks/)

<a name="original-list-of-tt_news-add-ons"></a>

## List of tt_news add-ons

Disclaimer: this chapter provides a list of extensions that contribute additional functionality to tt_news. This list is not guarantied to be complete but best efforts are made to keep it up to date. Inclusion to this list does not mean any preference, quality assessment or recommendation. This list is only for your information and convenience. tt_news developers generally have no relation to these plugins and cannot answer questions about these plugins. The information in this list is compiled from TER.

<table>
<thead>
<tr>
<th><strong>Extension title</strong></th>
<th><strong>Extension key</strong></th>
<th><strong>Author</strong></th>
<th><strong>Description</strong></th>
</tr>
</thead>
<tr>
<td>tt_news most popular</td>
<td>nc_ttnews_mostpopular</td>
<td>Dmitry Dulepov / Netcreators BV</td>
<td>Adds an option to tt_news to display most read news</td>
</tr>
<tr>
<td>SmoothGallery for TYPO3</td>
<td>rgsmoothgallery</td>
<td>Georg Ringer</td>
<td>Display tt_news images in a nice photogallery</td>
</tr>
<tr>
<td>Import an RSS feed into tt_news</td>
<td>xml_ttnews_import</td>
<td>Schopfer Olivier</td>
<td>This extension imports contents from an RSS feed into distinct tt_news records. Auto import is also possible.</td>
</tr>
<tr>
<td>ttnews_feeder</td>
<td>ttnews_feeder</td>
<td>Alex Tuveri</td>
<td>Fill tt_news with news from other web sites, which do not support RSS export</td>
</tr>
<tr>
<td>NewsPlus</td>
<td>sg_newsplus</td>
<td>Stefan Geith</td>
<td>Extends tt_news with FE-User-Editing and Layout-Selection</td>
</tr>
<tr>
<td>Flash files in News articles</td>
<td>ah_flashinnews</td>
<td>Andreas Hupfau</td>
<td>Insert Flash files into tt_news articles</td>
</tr>
<tr>
<td>DAM News</td>
<td>dam_ttnews</td>
<td>Erich Bircher</td>
<td>Adds DAM support to tt_news</td>
</tr>
<tr>
<td>News Calendar</td>
<td>newscalendar</td>
<td>Philip Almeida</td>
<td>News Calendar for EXT:tt_news. This extension provides a calendar view for tt_news extension. It also provides a list view that works together with the calendar.</td>
</tr>
<tr>
<td>Commenting system</td>
<td>comments</td>
<td>Dmitry Dulepov / Netcreators BV</td>
<td>Can be used to comment on tt_news items in FE</td>
</tr>
</table>

<a name="original-sponsoring-tt_news-development"></a>

## Sponsoring tt_news development

If you want to donate money, sponsor the development of tt_news or want to hire me as freelancer for a TYPO3 project, feel free to contact me: (Rupert Germann, rupi(at)gmx.li).

Donations can also be made [directly at sourceforge.net](http://sourceforge.net/donate/index.php?user_id=1067864) (http://sourceforge.net/donate/index.php?user_id=1067864) where tt_news CVS project is hosted.

Or take a look at my amazon wishlist: [http://www.amazon.de/gp/registry/1JS3I9WKKEG31](http://www.amazon.de/gp/registry/1JS3I9WKKEG31)

<a name="original-known-problems"></a>

## Known problems

- “direct preview” with the save&amp;preview button doesn't work in editforms of non-public versions of news articles -&gt; use normal “version preview” instead.
- “direct preview” works only in the “Live” workspace.

If you find problems, that are not listed here, please post them at the bugtracker ([http://bugs.typo3.org](http://bugs.typo3.org/)) project tx_ttnews or in the tt_news newsgroup (news://news.netfielders.de/typo3.projects.tt-news )

<a name="original-to-do"></a>

## To-Do

If you have a feature request. please post it at the bugtracker ([http://bugs.typo3.org](http://bugs.typo3.org/)).

<a name="original-changelog"></a>

## Changelog

See:  [http://forge.typo3.org/repositories/entry/extension-tt_news/trunk/ChangeLog](http://forge.typo3.org/repositories/entry/extension-tt_news/trunk/ChangeLog)

---

![Graphic1](Original/manual-images/100000000000007B000000223C9C2593.png)<strong>EXT: news - 73</strong>
