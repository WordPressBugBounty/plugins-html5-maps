=== HTML5 Maps ===
Contributors: html5maps
Donate link: https://www.fla-shop.com/
Tags: interactive map, clickable map, geo map, world map, us map
Requires at least: 3.3
Tested up to: 7.1
Stable tag: 1.7.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add interactive maps to WordPress with clickable regions, custom colors, links and tooltips. Embed world, country and regional maps with a shortcode.

== Description ==

HTML5 Maps lets you add interactive maps to your WordPress pages and posts. Choose a ready-made map of the world, a country or a region, then customize its colors, links and tooltip content in the WordPress dashboard.

Use clickable regions to guide visitors to location-specific pages, show information about the areas you serve, or organize content by country, state or province. Available maps include the World, USA, UK, Canada, France, Germany, Italy and more.

Create and manage multiple maps, give each map its own settings, and embed it with a shortcode. No coding is needed to configure a map or add it to your content.

https://www.youtube.com/watch?v=VhptiME_UHA

= Features =

* Ready-made world, country and regional maps
* Multiple maps with individual settings and shortcodes
* Responsive layout for desktop, tablet and mobile screens
* Custom colors for regions and borders
* Clickable regions with links to pages on your site or external websites
* Tooltips with custom text and images
* Additional region information displayed beside or below the map
* Map preview in the WordPress dashboard

= How to add a map =

1. Open HTML5 Maps in your WordPress dashboard and add a new map.
2. Choose a map and customize its appearance and region settings.
3. Copy the shortcode from the Maps list and paste it into a Shortcode block on a page or post.

= Free version and map libraries =

HTML5 Maps loads map libraries from the HTML5 Maps CDN at cdn.html5maps.com. An internet connection is required to load these libraries.

Free maps display a "Map by Fla-shop.com" attribution link, as required by the [free map license terms](https://www.fla-shop.com/freebies/#terms).

[Premium map plugins](https://www.fla-shop.com/wordpressmaps.php) are available separately from Fla-shop.com. They remove the attribution link and include map libraries that you can host on your own server.

= Translations =

* English - default, always included
* German
* Spanish (quierochat.com)
* French (Josette Ragni)
* Polish (jedstudio.me)
* Portuguese (Portugal)
* Brazilian Portuguese
* Russian

== Installation ==

1. In your WordPress dashboard, go to Plugins > Add New Plugin and search for "HTML5 Maps" by Fla-shop.com.
2. Click Install Now, then Activate.
3. Open HTML5 Maps > Maps, enter a map name, choose a map and click Add a new map.
4. Configure the map in Main settings and Detailed settings, then save your changes.
5. Copy the map's shortcode from the Maps list and add it to a Shortcode block on a page or post.

To install from a ZIP file, go to Plugins > Add New Plugin > Upload Plugin, select the HTML5 Maps ZIP file, click Install Now and activate the plugin.

For manual installation, upload the `html5-maps` folder to `/wp-content/plugins/`, then activate HTML5 Maps on the Plugins screen and follow steps 3-5 above.

== Screenshots ==

1. Maps list: create and manage maps and copy their shortcodes.
2. Main settings: configure map dimensions, responsive layout and border colors.
3. Detailed settings: customize region colors, links, tooltips and additional information.
4. Map preview showing a region tooltip.
5. Map preview showing additional region information.

== Frequently Asked Questions ==

= How do I add a map to a page or post? =

Copy the shortcode from HTML5 Maps > Maps and paste it into a Shortcode block in the WordPress editor. For example, `[freehtml5map id="0"]` displays the map with ID 0. Use the exact shortcode shown for your map. In the Classic Editor, paste the shortcode directly into the page or post content.

= Can I customize a map without coding? =

Yes. Use Main settings to adjust the map layout and borders. In Detailed settings, select a region to change its name, colors, link, tooltip content and additional information. Save your changes and use Map Preview to check the result.

= Can I create more than one map? =

Yes. Each map has its own settings and shortcode. Create and manage your maps on the Maps screen, then use the corresponding shortcode wherever you want to display each map.

= How do I show information beside or below the map? =

In Detailed settings, select a region, choose Show more info and enter the content in the Description editor. In Main settings, use Additional Info Area to position the content at the right or at the bottom of the map. The content appears when a visitor clicks that region.

= What content can I add to the region information panel? =

Use the Description editor to add formatted text, links and images from the WordPress Media Library. Supported media embeds and shortcodes depend on WordPress and any other plugins installed on your site.

= Can I run JavaScript from a region's URL field? =

No. The URL field is intended for web links. JavaScript URLs are filtered and are not supported as a way to run custom code. Use Open a URL for links or Show more info to display region content.

= Can I export and import map settings in the free version? =

You can export settings by selecting one or more maps in the Maps list and clicking Export. Import is not available in this free plugin; the Import button is disabled.

= Why does a map display a "Map by Fla-shop.com" link? =

This attribution link is required by the free map license. Premium map plugins are available separately without this link. See the free map license terms and Premium plugin link in the Description section.

= Do the maps need an internet connection? =

Yes. The default setup loads map libraries from cdn.html5maps.com. Visitors need access to that CDN for the maps to load. If a map does not appear, check that its shortcode is correct and that the CDN scripts are not blocked by your browser, security settings or optimization plugins.

== Changelog ==
= 1.7.2.1 =
* Fixed the "Container is not specified" alert when a theme or page builder processes a map shortcode without displaying its output.

= 1.7.2 =
* Bug fixes

= 1.7.1.9 =
* Fixed region names and tooltips mixing between different maps displayed on the same page.
* Improved input validation, output escaping, permission checks and request verification in map administration and export.
* Fixed settings export and handling of HTML entities in saved region data.
* Improved the Maps screen layout, map selector and button alignment.
* Updated the plugin description, installation instructions, FAQ and Premium feature information.

= 1.7.1.8 =
* Halloween Sale

= 1.7.1.7 =
* Minor bug fixes

= 1.7.1.5 =
* Cross Site Request Forgery (CSRF) vulnerability has been fixed.

= 1.7.1.4 =
* Added maps of Canadian provinces - Prince Edward Island, Quebec, Saskatchewan, Yukon

= 1.7.1.3 =
* Added maps of Canadian provinces - Northwest Territories, Nunavut, Ontario

= 1.7.1.2 =
* Added maps of Canadian provinces - New Brunswick, Newfoundland and Labrador, Nova Scotia

= 1.7.1.1 =
* Added maps of Canadian provinces - Alberta, British Columbia, Manitoba

= 1.7.1 =
* Bug fix with number formatting for different server locales

= 1.7.0.8 =
* Added map of American Samoa

= 1.7.0.7 =
* Fixed map width issue with Avada theme

= 1.7.0.6 =
* Added map of Solomon Islands

= 1.7.0.5 =
* Added map of Papua New Guinea

= 1.7.0.4 =
* Added map of Palau

= 1.7.0.3 =
* Added map of Fiji

= 1.7.0.2 =
* Added map of Samoa

= 1.7.0.1 =
* Minor bug fixes

= 1.7.0.0 =
* Added map of Saint Lucia

= 1.6.9 =
* New maps added - Puerto Rico, Guam, Belarus, Trinidad and Tobago, Guadeloupe, Grenada, Dominica, Saint Kitts and Nevis
* Fixing the problem with the SAVE button for WordPress 5.6
* Updated maps - Romania, India, Chile

= 1.6.8 =
* New maps added - South West England, South East England, East Midlands, East of England, North West England, West Midlands, Yorkshire and the Humber, North East England

= 1.6.7 =
* New York City, Zurich, Tokyo and Osaka maps are added
* Added maps of the lands of Germany (Baden-Württemberg, Bavaria, Berlin, Brandenburg, Bremen, Hamburg, Hesse, Lower Saxony, Mecklenburg-Vorpommern, North Rhine-Westphalia, Rhineland-Palatinate, Saarland, Saxony, Saxony-Anhalt, Schleswig-Holstein, Thuringia)

= 1.6.6 =
* Added new maps - Taiwan, Turkmenistan, Tajikistan, Yemen, Monaco and San Marino
* Added maps of the regions of France - Auvergne-Rhône-Alpes, Bourgogne-Franche-Comté, Bretagne, Center-Val de Loire, Corse, Grand Est, Hauts-de-France, Île-de-France, Normandie, Nouvelle-Aquitaine, Occitanie, Pays de la Loire, Provence-Alpes-Côte d'Azur

= 1.6.5 =
* Added new maps - Switzerland, Turkey, Canada, Hong Kong, Brunei, Jordan, Kazakhstan, Kuwait, Laos, Lebanon, Malaysia, Nepal, Oman, Pakistan, Philippines, Qatar, Saudi Arabia, United Arab Emirates

= 1.6.4 =
* Added new maps - Uganda, Zambia, Zimbabwe, Slovakia, Slovenia, Cyprus, Finland, Liechtenstein, Lithuania, Bosnia and Herzegovina, Georgia, Indonesia, Iran, Iraq, Israel, Malta, North Macedonia, Montenegro, Norway

= 1.6.3 =
* Mali, Mauritania

= 1.6.2 =
* Central African Republic, Chad
* Added integration with our new plugin [Tabs Maker](https://wordpress.org/plugins/tabs-maker/)

= 1.6.1 =
* Fix a bug when exporting settings
* Protect settings from accidental deletion

= 1.6.0 =
* General improvements
* Added new maps - Singapore, South Korea, Vietnam, Japan, Jamaica, Nicaragua, Panama, Guatemala, Haiti, Honduras, Cuba, Dominican Republic, El Salvador, Mexico, Belize, Costa Rica

= 1.5.9 =
* Added South America country maps including Argentina, Bolivia, Brazil, Chile, Colombia, Ecuador, Guyana, Paraguay, Peru, Suriname, Uruguay, Venezuela
* Minor bugfixes

= 1.5.8 =
* Added map of New Zealand.

= 1.5.7 =
* Added new maps - India, Poland, Portugal, Romania, Sweden

= 1.5.6 =
* Now the plugin supports the work on HTTPS:// websites.

= 1.5.5 =
* Revamped and enhanced interface. In particular, we have added tabs on the top for easier navigation and the map list is now linked to the button of the same name.
* Fix compatibility with some JS minifiers

= 1.5.4 =
* Fixed HTML processing in the popup balloon and add-on content.

= 1.5.3 =
* Minor bug fixes.

= 1.5.2 =
* Added German, Spanish, French, Polish, Portuguese, Russian translations and also the .pot file for all translators!
* Added new maps - Czech Republic, Denmark, Estonia, Greece, Hungary, Iceland, Republic of Ireland

= 1.5.1 =
* We added internationalization to our plugin.

= 1.5 =
* Added new maps - Alabama, Alaska, Arizona, Arkansas, California, Colorado, Connecticut, Delaware, District of Columbia, Florida, Georgia, Hawaii, Idaho, Illinois, Indiana, Iowa, Kansas, Kentucky, Louisiana, Maine, Maryland, Massachusetts, Michigan, Minnesota, Mississippi, Missouri, Montana, Nebraska, Nevada, New Hampshire, New Jersey, New Mexico, New York, North Carolina, North Dakota, Ohio, Oklahoma, Oregon, Pennsylvania, Rhode Island, South Carolina, South Dakota, Tennessee, Texas, Utah, Vermont, Virginia, Washington, West Virginia, Wisconsin, Wyoming
* It is now possible to use shortcode from some third-party plugins to display content inside the tooltip
* Minor bug fixes

= 1.4 =
* Added new countries - Albania, Andorra, Armenia, Austria, Azerbaijan, Bulgaria, Croatia. Now drop-down list of countries has a search bar to quickly find desired map.

= 1.3 =
* It is now possible to use shortcodes to display content from third-party plugins. Thanks to the plugin settings you can choose where the content will be displayed. You can choose right side of the map or place content below the map.
