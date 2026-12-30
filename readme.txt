=== TalkyOwl Site Assistant Embed ===
Contributors: liomilabs
Tags: chat, assistant, chatbot, customer service, widget
Requires at least: 6.3
Requires PHP: 7.4
Tested up to: 7.2
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds your TalkyOwl website assistant to every page of the site from its site key.

== Description ==

Paste the site key from your assistant's install step under Settings, Site assistant. The plugin then adds the
assistant's script tag to the footer of every page of the site, loaded asynchronously, and nothing else. Delete the
key, or the plugin, and the tag goes.

The plugin stores one setting (the site key) and adds no table, no cookie and no tracking of its own.

== External services ==

This plugin loads the assistant from an outside service, TalkyOwl (operated by Liomi Labs, LLC), at
https://widget.talkyowl.com/l.js, on the pages of your site once a site key is saved. The script shows the assistant
to your visitors; a visitor's questions are sent to the service only when they write to the assistant.

* Terms: https://talkyowl.com/legal/terms
* Privacy policy: https://talkyowl.com/legal/privacy

== Installation ==

1. Install and activate the plugin.
2. Open Settings, Site assistant.
3. Paste your site key (it starts with pk_) and save.
4. Clear your page cache so visitors get the pages with the assistant.

== Frequently Asked Questions ==

= Where is my site key? =

In your assistant's install step, inside the script tag: the value after data-assistant-site.

= The assistant does not show =

Clear your page cache and your host's cache. A plugin that delays or combines scripts may hold the tag back: exclude
widget.talkyowl.com from it.

== Screenshots ==

1. An answer with the line it came from. A sentence with no line behind it is not shown to the visitor (sample business).
2. An answer card built from the site's own pages, in the site's look (sample business).
3. The one setting: your site key, under Settings, Site assistant.

== Changelog ==

= 1.0.1 =
* The plugin is named after the service it embeds.

= 1.0.0 =
* The site key setting and the assistant's script tag on every page.
