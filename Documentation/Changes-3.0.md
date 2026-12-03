<a name="original-changes-in-tt_news-3-0-0"></a>

# changes in tt_news 3.0.0

Extension Key: <strong>tt_news</strong>

Copyright 2009, Rupert Germann, &lt;rupi@gmx.li&gt;

This document is published under the Open Content License

available from http://www.opencontent.org/opl.shtml

The content of this document is related to TYPO3

\- a GNU/GPL CMS/Framework available from www.typo3.org

## Table of Contents

- [changes in tt_news 3.0.0](#original-changes-in-tt_news-3-0-0) &emsp; 1
  - [Introduction](#original-introduction) &emsp; 1
    - [Highlights](#original-highlights) &emsp; 1
    - [Compatibility](#original-compatibility) &emsp; 1
  - [Update howto](#original-update-howto) &emsp; 2
  - [Changes](#original-changes) &emsp; 5
    - [Flexform](#original-flexform) &emsp; 5
    - [News admin module](#original-news-admin-module) &emsp; 7
    - [Constant editor](#original-constant-editor) &emsp; 8
    - [TypoScript Object Browser (TSOB)](#original-typoscript-object-browser-tsob) &emsp; 8
    - [Changed TypoScript defaults](#original-changed-typoscript-defaults) &emsp; 9
    - [HTML template changes](#original-html-template-changes) &emsp; 9
    - [New TypoScript properties](#original-new-typoscript-properties) &emsp; 10
  - [TSConfig](#original-tsconfig) &emsp; 11
    - [mod.web_txttnewsM1](#original-mod-web_txttnewsm1) &emsp; 11
    - [-&gt; CATMENU](#original-catmenu) &emsp; 12
    - [-&gt; LIST](#original-list) &emsp; 12
    - [tx_ttnews](#original-tx_ttnews) &emsp; 13
  - [OptionSplit](#original-optionsplit) &emsp; 13

<a name="original-introduction"></a>

## Introduction

This document contains a quick-update howto which you should read at least once before you're updating your working tt_news 2.5.x installation on your production site with tt_news 3.0.0.

Seriously: <strong>There are some changes in tt_news that might result in no output or worser things. It is strongly recommanded that you first test the new version on a copy of your site and that you have a backup at hand in case everything goes wrong.</strong>

The other parts of this document describe the most important new features in detail.

<a name="original-highlights"></a>

### Highlights

- New backEnd module to manage news records and categories: “news admin”
- FE plugin changes:
  - OptionSplit for many parameters (even in flexform)
  - New Display modes (CODEs) and template parts
  - Build-in processing of generic markers (thanks to Ringer Gerorg ;-) )
- Easy update: new updater script which fixes the most common migration problems
- Serious speed improvements: internal caching of processing intensive values
- Improved usability: reorganized constant editor options, plugin flexform and news record form.

<a name="original-compatibility"></a>

### Compatibility

tt_news 3.0 has work with all currently supported TYPO3 versions: 4.1, 4.2, 4.3 (the “news-admin” module is not visible in TYPO3 4.1 because it requires core functions that are only available in TYPO3 4.2 or higher).

The minimum reqired PHP version is the same as the PHP version required by the TYPO3 version. tt_news 3.0 has been tested with PHP 5.2.x and PHP 5.3.0.

<a name="original-update-howto"></a>

## Update howto

Did you really make a backup of your site? If yes, then go ahead and update tt_news with the extension manager. The first screen you'll see will look like this:

![Grafik1](Original/changes-images/10000201000003350000021AAB696603.png)

Note the unobtrusive “Updater Box” in the upper right corner. This box offers a direct link to the new updater script.

But first update all required database tables.

Then open the updater. Only opening the updater does not change anything in your installation, the script only reads data from the database and from the filesystem to check for setting that should be changed.

The updater screen starts with a warning message that you should read at first:

![Grafik2](Original/changes-images/10000201000002D100000297B487CA61.png)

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

![Grafik3](Original/changes-images/10000201000002CC000000F2280CF86B.png)

<strong>Attention:</strong> this information is only shown once. If you need it for later purpose copy it now.

Clicking the “back” link will bring you back to the main screen of the updater which should now show a changed “Search for outdated static TS templates” box:

![Grafik4](Original/changes-images/10000201000002D200000175FE747521.png)

The next function (“Search for non existing HTML templates”) works a bit different from the others because it does not replace a value by a new value – it clears the references to HTML-templates which do not exist in the filesystem from Flexforms in tt_news plugin elements (recommanded way is to set the html template in TS). The main reason for writing this function was to get rid of the old “tt_news_v2_template.html” which was inserted as default in tt_news 2.5.2. This template still existst in tt_news but I moved it to the res/ folder. If the updater finds content-elements with configured HTML templates that actually exist in the filesystem it will not touch this records.

If you click on “DO IT” you'll see which records the updater changed and which templates were missing.

![Grafik5](Original/changes-images/10000201000002CE000000E2ECC6A9C0.png)

Go through the remaining updater functions until the main screen shows only green checkmarks.

Now leave the extension manager and check your websites frontend output. If all works as before – great – I'm registered at paypal with the email address: rg(at)rupert-germann.de ;-)

In case you see only error messages like this one below instead of news there's probably some more work to do.

![Grafik7](Original/changes-images/10000201000001F400000062515F77FC.png)

(New feature: tt_news can now display nicely formatted error messages even when there is no static template included!) These messages should give you some hints why there is no output.

Since there are almost unlimited combinations of different configuration options – especially if you extended tt_news by other extensions – it can happen that the “configuration validation” in tt_news displays false errors. In this case you can disable all config checks in TypoScript:

<pre><code>plugin.tt_news {
  enableConfigValidation = 0&#32;&#32;
}
</code></pre>

<a name="original-changes"></a>

## Changes

<a name="original-flexform"></a>

### Flexform

Content element, type: plugin tt_news

The flexform for the plugin settings changed its look a bit in tt_news 3.0.0:

![Grafik9](Original/changes-images/10000201000003010000021FC9FD69B2.png)

#### what to display (code)

This field is now a normal drop-down selector which allows only to select one “code” at once. I don't think that many people did use the possibility to select more than one code here for a simple reason: doing so will group multiple plugins in one “configuration container” (content elment) disabling the possibility to use different options for each plugin – but in most cases you'd need exactly the opposite: f.i. controlling the options of each single item in a list. This is now possible with OptionSplit (see chapter: “OptionSplit” in this document).

Additionally to the known codes like LIST, LATEST, AMENU, SINGLE, CATMENU, SEARCH... there are some new “what to display” options:

- LIST2: Advanced list view with 6 alternating template parts
- LIST3: Standard list view with 3 alternating template parts
- SINGLE2: Advanced detail view with 3 image markers
- HEADER_LIST: Reduced list view showing only headers and dates, no images

Besides this I moved the following fields to a different sheet (flexform tab)

- "Startingpoint" ("pages") and "recursive" have been moved to “Other Settings” (reason: these settings are only needed for the rare case when a plugin content-element needs other values for “pid_list” and “recursive” than the values set by TS. Setting these values in each and every news plugin – as I saw it in a lot of sites – is not recommanded)
- "no page Browser" and "listLimit" have been moved to the sheet “Template”

The updater script in extension manager takes care of these changed values.

#### Template tab

Some fields in the tab “Template” do now accept also OptionSplit values instead of single values.

![Grafik10](Original/changes-images/1000020100000257000001FB28E4A880.png)

Note the values with “c” after the number: The “crop” feature of the typoscript IMAGE object is now supported, too.

You can find out more about the new possiblities with optionsplit in tt_news 3.0.0 in the chapter “OptionSplit” in this document.

#### Typoscript for a content element

The tab “Other Settings” offers a new field “Typoscript for this content element (plugin.tt_news.\[your TS\])”. Since access to TypoScript for non-admin users is a security risk, this field is only visible for admin users. The Typoscript in this field is merged with the existing TypoScript setup for “plugin.tt_news”. If you f.i. want to add a wrap to the output of a single plugin simply write this to the TypoScript field: “stdWrap.wrap = &lt;div class”myclass”&gt; | &lt;/div&gt;”.

<a name="original-news-admin-module"></a>

### News admin module

tt_news 3.0.0 comes with a new backEnd module offering some features that are missing in the normal list module. Main reason for writing this module was the fact that tt_news allows you to control the editing permissing not only based on pages like the default permission system in TYPO3 – since tt_news 2.x it is possible to control editing permissions by assigned categories. These extended permissions are not visible in the list module so an editor had to open a news record to know if he was allowed to edit it or not.

Key features of the “news admin” module:

- Category tree and news records are shown in the same view
- The list of news can be filtered by category, by page where the news are stored in and by a text search.
- The edit icon beneath each news record shows if the record is editable for the current user or not
- Non editable icons can be filtered out
- The Category tree offers almost all features of the pagetree like: expand/collapse, context menu and drag &amp; drop of single categories or complete branches of the tree.
- New news or categories can be created with one click (even with pre-selected category)
- The module offers many TSConfig options to adapt it to your personal taste (see section. “TSConfig” in this document)

![Grafik11](Original/changes-images/1000020100000547000001BE84D8F31E.png)

<a name="original-constant-editor"></a>

### Constant editor

The constant editor offers much more options than in older tt_news versions. The settings are categorized to make it easier to find a certain option (additionally all texts and labels can be localized).

![Grafik8](Original/changes-images/100002010000023A000001F4A430DD18.png)

<a name="original-typoscript-object-browser-tsob"></a>

### TypoScript Object Browser (TSOB)

By default the TSOB shows much more options than in earlier tt_news versions. The Typoscript file pi/static/ts_new/setup.txt now contains all possible options that can be used to configure tt_news. All options are commented so you should see a short explanation next to each var when you look to the TypoScript setup of plugin.tt_news in the TSOB (click the ckeckbox “Display comments” below the option list if you don't see any comments):

![Grafik12](Original/changes-images/1000020100000314000002230C66C396.png)

<a name="original-changed-typoscript-defaults"></a>

### Changed TypoScript defaults

<table>
<thead>
<tr>
<th><strong>Property:</strong></th>
<th><strong>Data type:</strong></th>
<th><strong>Old value:</strong></th>
<th><strong>New value:</strong></th>
<th><strong>Description:</strong></th>
</tr>
</thead>
<tr>
<td>dontUseBackpid</td>
<td>boolean</td>
<td>0</td>
<td>1</td>
<td><p>The parameters that are needed to generate a link that points back to page from where the detailview was opened will NOT be added to the singleView link.</p>
<p>I strongly recommand to leave this at “1” because those extra parameters caused TYPO3 to cache an enormous amount of versions of the same page, many uneeded realurls are created, indexed search will find multiple version of the same article, google will detect double content .....</p>
<p>Use either a static backPid (see: plugin.tt_news.backPid) or add a javascript (history.back()) link to your HTML template.</p></td>
</tr>
<tr>
<td>usePiBasePagebrowser</td>
<td>boolean</td>
<td>0</td>
<td>1</td>
<td>By default the pagebrowser will use &lt;div&gt; to format its output and not &lt;table&gt;</td>
</tr>
<tr>
<td>code</td>
<td>string/stdWrap</td>
<td>code.field = select_key</td>
<td>code =</td>
<td>Only effect of this change should be that the former required “code &gt;” to unset the stdWrap before overwriting it with a string is not needed anymore.</td>
</tr>
<tr>
<td>general_stdWrap</td>
<td>stdWrap</td>
<td>parseFunc &lt; tt_content.text.20.parseFunc</td>
<td>empty</td>
<td><p>“lib.parseFunc_RTE” is still applied to fileds like subheader and content (bodytext) but it is done seperately for each field giving you more flexibility to control the tt_news output.</p>
<p>The attribute class=”bodytext”  will be stripped by default.</p></td>
</tr>
<tr>
<td>displayList.subheader_stdWrap</td>
<td>stdWrap</td>
<td></td>
<td></td>
<td>Changed the default stdWrap to append the “more” link directly to the subheader and display it only if the field bodytext contains something. -&gt; see example below</td>
</tr>
<tr>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
</tr>
</table>

<a name="original-html-template-changes"></a>

### HTML template changes

tt_news 3.0.0 comes with a new default HTML template (ext/tt_news/res/tt_news_v3_template.html) containing some new tenplate parts and also some new markers.

#### New template parts

<pre><code>
###TEMPLATE_CAT_RELATED###&#32;</code></pre>

Template which is used to display “related news by category” in singleview. This template shows only titles and dates of news records and looks very similar to the output of related news.

```
###TEMPLATE_SINGLE2###
```

Advanced detail view with 3 image markers.

```
###TEMPLATE_LIST2###
```

Advanced list view with 6 alternating template parts.

```
###TEMPLATE_LIST3###
```

Standard list view with 3 alternating template parts

#### Removed the ###MORE### marker from all LIST templates

It was often requested to have a conditional more-link in list views and also to have this link inside the wrap of the subheader. This was already possible by adding the TS snippet below but now this is enabled by default. The current default TS setup for the subheader looks like this:

<pre><code>plugin.tt_news {&#32;&#32;&#32;&#32;&#32;&#32;&#32;&#32;
  displayList.subheader_stdWrap {
    stripHtml = 1
    crop = 230 | ... | 1
    ifEmpty.field = bodytext&#10;
    # the "more" link is directly appended to the subheader
    append = TEXT
    append.data = register:newsMoreLink
    append.wrap = &lt;span class="news-list-morelink"&gt;|&lt;/span&gt;&#10;
    # display the "more" link only if the field bodytext is not empty
    append.if.isTrue.field = bodytext&#10;
    # wrap subheader AND "more" link in &lt;p&gt;
    outerWrap = &lt;p&gt;|&lt;/p&gt;
  }
}</code></pre>

If there are 2 more-links in your output after updating either remove the marker from your html template or comment out the “append...” part of the subheader_stdWrap.

#### New markers

```
###NEXT_ARTICLE###
###PREV_ARTICLE###


```

#### Generic markers

see manual of extension “ttnewsgenericmarkers”: [http://typo3.org/documentation/document-library/extension-manuals/ttnewsgenericmarkers/current/](http://typo3.org/documentation/document-library/extension-manuals/ttnewsgenericmarkers/current/)

<a name="original-new-typoscript-properties"></a>

### New TypoScript properties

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
<td>plugin.tt_news.stdWrap</td>
<td>stdWrap</td>
<td><p>stdWrap for the complete output of the tt_news plugin.</p>
<p><strong>Example:</strong></p>
<pre><code>page {&#32;&#32;
  25 =&lt; plugin.tt_news
  25.code = latest
  25.stdWrap.wrap = &lt;div class="latest"&gt;|&lt;/div&gt;
}</code></pre></td>
<td></td>
</tr>
<tr>
<td></td>
<td></td>
<td></td>
<td></td>
</tr>
<tr>
<td>enableConfigValidation</td>
<td>boolean</td>
<td><p># validate some configuration values and display a message if errors have been found</p>
<p>enableConfigValidation = 1</p></td>
<td>1</td>
</tr>
<tr>
<td>defLangLabel</td>
<td>string</td>
<td><p># label for the default language (language uid = 0)</p>
<p>defLangLabel = English</p></td>
<td></td>
</tr>
<tr>
<td>defLangImage</td>
<td>string</td>
<td><p># flag for the default language (language uid = 0)</p>
<p>defLangImage = uk.gif</p></td>
<td></td>
</tr>
<tr>
<td></td>
<td></td>
<td></td>
<td></td>
</tr>
<tr>
<td>archiveActiveMarkerContent</td>
<td>string</td>
<td><p>content which is filled to the marker ###ARCHIVE_ACTIVE### for the selected archive period</p>
<pre><code>  archiveActiveMarkerContent = class="amenu-act"</code></pre></td>
<td></td>
</tr>
<tr>
<td>archiveYear_stdWrap</td>
<td>string/stdWrap</td>
<td><p>stdWrap for the year in the archive menu</p>
<pre><code>  archiveYear_stdWrap.wrap = &lt;li class="news-amenu-item-year"&gt;|&lt;/li&gt;</code></pre></td>
<td></td>
</tr>
<tr>
<td>showYearHeadersInAmenu</td>
<td>boolean</td>
<td><p>divide the archive menu to yearly periods</p>
<pre><code>  showYearHeadersInAmenu = 1</code></pre></td>
<td>1</td>
</tr>
<tr>
<td>ignoreNewsWithoutDatetimeInAmenu</td>
<td>boolean</td>
<td><p>news with zero datetime will cause the amenu to search all periods starting from 1970. Disabling this is not recommanded.</p>
<pre><code>  ignoreNewsWithoutDatetimeInAmenu = 1</code></pre></td>
<td></td>
</tr>
<tr>
<td>amenuStart</td>
<td>string</td>
<td>start date for the archive menu (php function strtotime() syntax. e.g.: 1.1.2002, -3 months, -10 years, now</td>
<td>-3 years</td>
</tr>
<tr>
<td>amenuEnd</td>
<td>string</td>
<td>end date for the archive menu (php function strtotime() syntax. e.g.: 1.1.2002, -3 months, -10 years, now</td>
<td>now</td>
</tr>
<tr>
<td></td>
<td></td>
<td></td>
<td></td>
</tr>
<tr>
<td>displayCatMenu.mode</td>
<td>string</td>
<td><p>catmenu rendermode:</p>
<p>NEW option:</p>
<p>ajaxtree = expandable menu with ajax (requires TYPO3 &gt;= 4.1)</p></td>
<td></td>
</tr>
<tr>
<td>displayCatMenu.catPidList</td>
<td>string/stdWrap</td>
<td>list of page IDs where the categories for the menu are stored (overrides GRSP if given)</td>
<td></td>
</tr>
<tr>
<td>displayCatMenu.recursive</td>
<td>string/stdWrap</td>
<td>extend "catPidList" by the number of recursive levels</td>
<td></td>
</tr>
<tr>
<td></td>
<td></td>
<td></td>
<td></td>
</tr>
<tr>
<td>nextPrevRecSortingField</td>
<td>string</td>
<td><p>Field for selecting the next and previous article in the singleview</p>
<pre><code>plugin.tt_news.displaySingle {
  nextPrevRecSortingField = datetime
}</code></pre></td>
<td>datetime</td>
</tr>
<tr>
<td>convertToUserIntObject</td>
<td>boolean</td>
<td>If this is enabled a tt_news plugin can be converted to an USER_INT object on the fly.</td>
<td></td>
</tr>
<tr>
<td></td>
<td></td>
<td></td>
<td></td>
</tr>
</table>

\[tsref: plugin.tt_news\]

<a name="original-tsconfig"></a>

## TSConfig

<a name="original-mod-web_txttnewsm1"></a>

### mod.web_txttnewsM1

Default Page-TSConfig options for the “news admin” BackEnd module:

<pre><code>mod.web_txttnewsM1 {
	catmenu {
		expandFirst = 1&#10;
		show {
			cb_showEditIcons = 1
			cb_expandAll = 1
			cb_showHiddenCategories = 1
		}
	}
	list {
		limit = 15
		pidForNewArticles =&#32;
		fList = pid,uid,title,datetime,archivedate,tstamp,category;author
		icon = 1
		noListWithoutCatSelection = 1&#10;
		show {
			cb_showOnlyEditable = 1
			cb_showThumbs = 1
		}
		imageSize = 50
	}
	defaultLanguageLabel =&#32;
}&#9;</code></pre>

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
<td>catmenu</td>
<td>-&gt; CATMENU</td>
<td>Configuration for the category tree section of the tt_news BE-module</td>
<td></td>
</tr>
<tr>
<td>list</td>
<td>-&gt; LIST</td>
<td>Configuration for the list section of the tt_news BE-module</td>
<td></td>
</tr>
<tr>
<td>defaultLanguageLabel</td>
<td>string</td>
<td>Label for the default language (uid=0) shown in the language selector.</td>
<td></td>
</tr>
<tr>
<td></td>
<td></td>
<td></td>
<td></td>
</tr>
</table>

\[page: mod.web_txttnewsM1; beuser: mod.web_txttnewsM1\]

<a name="original-catmenu"></a>

### -&gt; CATMENU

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
<td>expandFirst</td>
<td>boolean</td>
<td>Enable this to keep the first level of the category tree expanded.</td>
<td>1</td>
</tr>
<tr>
<td>show</td>
<td>array</td>
<td><p>Configures which checkboxes should be shown on top of the category tree.</p>
<p>By default all checkboxes are enabled:</p>
<pre><code>mod.web_txttnewsM1 {
  catmenu {
    show {
      cb_showEditIcons = 1
      cb_expandAll = 1
      cb_showHiddenCategories = 1
    }
  }
}&#9;</code></pre></td>
<td></td>
</tr>
<tr>
<td></td>
<td></td>
<td></td>
<td></td>
</tr>
<tr>
<td></td>
<td></td>
<td></td>
<td></td>
</tr>
</table>

\[page: mod.web_txttnewsM1.catmenu; beuser: mod.web_txttnewsM1.catmenu\]

<a name="original-list"></a>

### -&gt; LIST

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
<td>limit</td>
<td>boolean</td>
<td>Enable this to keep the first level of the category tree expanded.</td>
<td>1</td>
</tr>
<tr>
<td>pidForNewArticles</td>
<td>int+</td>
<td><p>Page where the “create new article” button points to. If “pidForNewArticles” is not set (default), the current page is taken.</p>
<p>The “create new article” is only visible when the logged in user is allowed to modify the contents of the “pidForNewArticles” page.</p></td>
<td></td>
</tr>
<tr>
<td>fList</td>
<td>List of fieldnames</td>
<td><p>List of fields to show in the listview. Can be seperated by comma or semicolon.</p>
<p><strong>Example (default):</strong></p>
<pre><code>mod.web_txttnewsM1.list {
  fList (&#32;
    pid,uid,title,datetime,
    archivedate,tstamp,
    category;author
}
</code></pre>
<p>regard the different token which is used for “category;author”. This configures the list to show this fields in one column. Showing 2 or more fields in one column removes “sort by this field” link for this column.</p></td>
<td></td>
</tr>
<tr>
<td>icon</td>
<td>boolean</td>
<td>Configures if the table icon (with context menu) should be shown in the list.</td>
<td>1</td>
</tr>
<tr>
<td>noListWithoutCatSelection</td>
<td>boolean</td>
<td>If this is set, the list shows only a result if a category has been selected from the tree.</td>
<td></td>
</tr>
<tr>
<td>show</td>
<td>array</td>
<td><p>Configures which checkboxes should be shown on top of the news list.</p>
<p>By default all checkboxes are enabled:</p>
<pre><code>mod.web_txttnewsM1 {
  list {
    show {
    &#9; cb_showOnlyEditable = 1
       cb_showThumbs = 1
    }
  }
}</code></pre>
<p><strong>Exception:</strong></p>
<p>The checkbox “cb_showOnlyEditable” is <strong>never</strong> visible for admin users, because an admin can edit everything.</p></td>
<td></td>
</tr>
<tr>
<td>imageSize</td>
<td>int+</td>
<td>Configures the size (in pixel) for the image thumbnails. The value is taken for width and height, the aspect ratio of the image will be preserved.</td>
<td>50</td>
</tr>
</table>

\[page: mod.web_txttnewsM1.list; beuser: mod.web_txttnewsM1.list\]

<a name="original-tx_ttnews"></a>

### tx_ttnews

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
<td>singlePid</td>
<td>int+</td>
<td><p>Target page for the “save&amp;preview” button in editing forms and for the linked record titles in the list view in the tt_news BE module.</p>
<p>The target page must contain a tt_news plugin with code SINGLE.</p>
<p><strong>Example (PageTSConfig):</strong></p>
<pre><code>tx_ttnews.singlePid = 133</code></pre>
<p><strong>Example (UserTSConfig):</strong></p>
<pre><code>page.tx_ttnews.singlePid = 133</code></pre></td>
<td></td>
</tr>
</table>

\[page: tx_ttnews; beuser: page.tx_ttnews\]

<a name="original-optionsplit"></a>

## OptionSplit

OPTIONSPLIT FOR TT_NEWS  Yeah :-)

I wrote this capitalized to emphasize that this is probably the most important new feature in tt_news since nested categories - and IMHO optionSplit is one of the best inventions ever since sliced bread anyway.

(Thanks to Jonas Dübi and cabag.ch for the initial patch using optionSplit for alternating template parts. This inspired me to extend this principle to many more options)

Despite it is mentioned right at the beginning of TSRef Optionsplit is not so famous and widely used as it would deserve it. Optionsplit is part of TYPO3 since "ever" but it is used only a few times until now (mainly for the xMENU objects and inside of “split” objects).

You might ask yourself: For what do I need this?

Did you ever needed to configure a certain option only for one or a few of the news showing in a list? Until now you'd need one plugin for each different option.

Take a look at this page:

![Grafik13](Original/changes-images/100000000000015E0000020AE88A9502.png)

The main column shows a news list which is build of several plugin content elements. Since it was not possible until now to use more than one value for e.g. the image size in one plugin you can easily distinguish the plugins by their image sizes. Means: you would need alt least 3 plugins to create a list like this.

By using optionSplit it is possible to substitute the 3 plugins by one and this one plugin has far more configuration possibilities than the 3 together had before.

Another big advantage of using only one tt_news instance instead of 3 or more is of course that this one plugin will be rendered much faster.

Now let's have a look at some details.

Consider this:

```
plugin.tt_news {
  displayList.image.file.maxW = 300||300|*|200|*|100||80||65
}
```

You see that the values are divided by 2 different tokens: |\*| and ||<br>
|\*| divides the parameters to sections: first |\*| middle |\*| last<br>
|| divides a section to subparts.

The behaviour of the subparts differs depending on the section: in “first” and “last” the values are used in the order as they are listed, in “middle” the values are cycled. How often the middle section is cycling depends on the amount of items which are shown ( = plugin.tt_news.limit).

Assumed the list limit is set to 10 records the displayed news will have the following image sizes:

1. record: 300px (first)
2. record: 300px (first)
3. record: 200px (middle)
4. record: 200px (middle)
5. record: 200px (middle)
6. record: 200px (middle)
7. record: 200px (middle)
8. record: 100px (last)
9. record: 80px (last)
10. record: 65px (last)

But not only image sizes are “optionsplitted” - it's possible to use optionSplit on <strong>all</strong> parameters in lists! Even wraps can be splitted:

<pre><code>plugin.tt_news {
  displayLastest.title_stdWrap.wrap (&#32;
     &lt;h1&gt;|&lt;/h1&gt;|*|
     &lt;h2 class=”even”&gt;|&lt;/h2&gt;||&lt;h2 class=”odd”&gt;|&lt;/h2&gt;|*|
     &lt;h3&gt;|&lt;/h3&gt;||&lt;h3&gt;|&lt;/h3&gt;||&lt;h3&gt;|&lt;/h3&gt;
  )
}</code></pre>

<br>
That will do the following: the title of the first item will we wrapped in &lt;h1&gt;. The titles of the following records will get 2 alternating &lt;h2&gt; wraps and the last 3 items will get h3 headers.

So far so good - but besides articles in lists there are other things in news where the same configuration data is used for multiple items:

Template parts and images in the single view.

#### OptionSplit for template parts

OptionSplit for template parts (altLayoutsOptionSplit) allows you to directly access certain template parts in a template. Contrary to the good old “alternatingLayouts” feature the current template part is not determined by a simple counter but by an optionsplitted value.

Consider this:

```
plugin.tt_news {
  altLayoutsOptionSplit = 0||1|*|2||3||4|*|5||5||5
}
```

Assumed the list limit is set to 11 the template parts will be choosen in the following order:

1. record: tmpl part 0 (###NEWS###)
2. record: tmpl part 1 (###NEWS_1###)
3. record: tmpl part 2 (###NEWS_2###)
4. record: tmpl part 3 (###NEWS_3###)
5. record: tmpl part 4 (###NEWS_4###)
6. record: tmpl part 2 (###NEWS_2###)
7. record: tmpl part 3 (###NEWS_3###)
8. record: tmpl part 4 (###NEWS_4###)
9. record: tmpl part 5 (###NEWS_5###)
10. record: tmpl part 5 (###NEWS_5###)
11. record: tmpl part 5 (###NEWS_5###)

btw: it's also possible not to use all optionsplit sections - something like this:

```
altLayoutsOptionSplit = 3||5||2||1||4||1||5||5
```

will simply output the template parts in the listed order (if limit is greater than the amount of split items to last value will be repeated).

#### OptionSplit for images in single view

With the new parameter "imageMarkerOptionSplit" it's possible to use multiple imagemarkers for images in the single view.

Example:

```
plugin.tt_news.imageMarkerOptionSplit = 1|*|2
```

will render the first image to marker ###NEWS_IMAGE_1### and all others to marker ###NEWS_IMAGE_2###

The other image-related parameters are optionssplitted, too.

Consider this:

<pre><code>page.10.30 =&lt; plugin.tt_news
page.10.30 {
  code = single2
  displaySingle {
    # configures tt_news to use 3 image markers. The first&#32;
    # image is rendered to marker 1, the last 2 images&#32;
    # are renderd to marker 3, the rest will go to marker 2.
    imageMarkerOptionSplit = 1|*|2|*|3||3&#10;
    image.file.maxW = 300|*|90|*|200||200
    image.file.maxH = 300&#10;
    # this configures tt_news to wrap only each "middle" (marker2) image&#32;
    # with &lt;div class="sv-img-small"&gt; (div is closed later)
    image.wrap = | |*|&lt;div class="sv-img-small"&gt;|*| | || |&#10;
    # This wraps all images in the first image marker to&#32;
    # &lt;div class="sv-img-big"&gt;|&lt;/div&gt;.
    # marker 2 and 3 will be wrapped to&#32;
    # &lt;div class="sv-img-small-wrapper"&gt;|&lt;/div&gt;
    imageWrapIfAny (
      &lt;div class="sv-img-big"&gt;|&lt;/div&gt;|*|
      &lt;div class="sv-img-small-wrapper"&gt;|&lt;/div&gt;
    )
    caption_stdWrap.required = 0&#10;
    # This wraps the image caption in a &lt;p&gt; tag. have a look at&#32;
    # the "middle" wrap which closes the div from above to surround&#32;
    # the image and its caption
    caption_stdWrap.dataWrap (
      &lt;p class="news-single-imgcaption"&gt;|&lt;/p&gt;|*|
      &lt;p class="news-single-imgcaption"&gt;|&amp;nbsp;&lt;/p&gt;&lt;/div&gt;|*|
      &lt;p class="news-single-imgcaption"&gt;|&amp;nbsp;&lt;/p&gt;||
      &lt;p class="news-single-imgcaption"&gt;|&amp;nbsp;&lt;/p&gt;
    )
  }
}</code></pre>

weird, isn't it? ;-)

---

<strong>changes in tt_news 3.0.0 - 16</strong>

![graphics1](Original/changes-images/100000000000007B000000225D8EF047.gif)
