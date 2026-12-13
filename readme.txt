=== mkweb Location Score for Property Listings ===
Contributors: markosticdev
Tags: real estate, property, listings, map, location
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.2
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show buyers what is around every listing: a 0–100 location score, the nearest schools, transport, shops and doctors with walking times, and a map.

== Description ==

Buyers ask the same questions about every flat and house: *How far is the school? Is there a bus stop? A shop? A doctor?* mkweb Location Score answers them on the listing page, automatically.

When you save a listing with an address, mkweb Location Score:

1. finds it on the map (OpenStreetMap Nominatim),
2. finds the places around it in ten categories: schools, kindergartens, public transport, shops, pharmacies, doctors and clinics, parks, playgrounds, cafés and restaurants, gyms and sports,
3. calculates walking times to the nearest places,
4. turns this into a **location score from 0 to 100** with a grade A–E.

Everything is shown with three blocks (and shortcodes for page builders):

* **Location score** – the score, the grade and, for every category, the nearest place and how many minutes away it is on foot.
* **Property map** – the listing and the places around it, with a legend to switch categories on and off. Or a map of all your listings.
* **Property search** – filters for city, type, purpose, price and rooms, with results that update without reloading the page (and still work without JavaScript).

= Built for agencies =

* Its own **Properties** post type with price, area, rooms, floor and address fields in the editor sidebar.
* A **Real Estate Agent** role that can manage listings and nothing else.
* **AI descriptions (optional):** write a listing description in Serbian, English or German from the listing's facts, using the AI provider you connected to WordPress (WordPress AI Client). Facts only: the prompt forbids inventing anything.
* **WP-CLI:** `wp nestscore enrich`, `wp nestscore describe`, `wp nestscore stats`.
* **REST API:** `/wp-json/nestscore/v1/properties`.
* Free, open data: no paid map key needed. Walking times are straight-line estimates by default; add a free openrouteservice.org key for real walking routes.

= Privacy first =

Nothing is sent to any outside service, and no map is shown, until you switch **Location services** on in *Properties › Settings*. See "External services" below for exactly what is sent where, when, and the terms and privacy policy of each service.

= Theme listings and more =

mkweb Location Score Pro adds location scores to listings of Houzez, RealHomes, WP Residence and Estatik, profiles for different buyers (family, student, senior, commuter), "how far can I walk in 15 minutes" areas, travel time to work, a 3D view with sun and shadows, listing comparison and e-mail alerts. This free plugin is complete on its own and never locks its features.

== Installation ==

1. Install and activate the plugin.
2. Go to **Properties › Settings**, read what each service receives and tick **Allow mkweb Location Score to use external location services**.
3. Optional: paste a free openrouteservice.org API key for real walking times.
4. Add a property with a street and a city and save it. The location score appears after a few seconds (a background job does the work, so saving stays fast).
5. Add the **Location score** and **Property map** blocks to your listing template, or use `[nestscore_score]` and `[nestscore_map]`.

== Frequently Asked Questions ==

= Do I need a Google Maps key? =

No. Maps, places and geocoding use OpenStreetMap data. You can change the map tile server in the settings.

= How accurate are the walking times? =

Without a routing key, mkweb Location Score multiplies the straight-line distance by 1.3 (streets are rarely straight) and assumes 4.8 km/h. These times are marked with "~". With an openrouteservice.org key, mkweb Location Score uses real footpaths.

= How is the score calculated? =

For each category, a place within an ideal walking time (for example 4 minutes to a stop, 8 minutes to a school) earns full points, falling to zero 15 minutes later. Having several places nearby adds a little more. The total is a weighted average of the ten categories.

= The score is missing. Why? =

Check that location services are on, that the listing has a street and a city, and that WP-Cron runs on your site. You can also click "Refresh location & score" in the editor sidebar, or run `wp nestscore enrich --stale`.

= Can I use it with my real estate theme? =

The free plugin works with its own Properties post type. mkweb Location Score Pro reads listings of Houzez, RealHomes, WP Residence and Estatik directly.

= Is the location data kept up to date? =

Yes. Scores older than the number of days set in the settings (30 by default) are refreshed in small daily batches.

== External services ==

This plugin uses the external services below **only after the site owner enables "Location services" in Properties › Settings**. While that setting is off, nothing is sent anywhere and maps are not displayed. Results are cached in your database, so each listing is looked up again only when its address changes or its data is older than your refresh setting (30 days by default).

= OpenStreetMap Nominatim (geocoding) =

What it is used for: finding the map position (latitude and longitude) of a listing's address.
What is sent and when: when a listing is saved or refreshed, its street, city and the country code from the settings, plus a User-Agent containing your site URL and the contact e-mail from the settings (the service's usage policy requires a way to contact you).
Provider: OpenStreetMap Foundation, https://nominatim.openstreetmap.org
Terms of use: https://osmfoundation.org/wiki/Terms_of_Use and usage policy: https://operations.osmfoundation.org/policies/nominatim/
Privacy policy: https://osmfoundation.org/wiki/Privacy_Policy

= Overpass API (places nearby) =

What it is used for: finding schools, public transport stops, shops, pharmacies, doctors, parks and other places around a listing.
What is sent and when: when a listing is saved or refreshed, the listing's coordinates and the search radius from the settings, plus the same User-Agent as above.
Provider: FOSSGIS e.V. (main Overpass API instance), https://overpass-api.de
Terms of use: https://www.fossgis.de/arbeitsgruppen/osm-server/nutzungsbedingungen/
Privacy policy: https://www.fossgis.de/datenschutzerkl%C3%A4rung

= openrouteservice (walking times, optional) =

What it is used for: calculating real walking times along footpaths. Used only if you enter your own API key in the settings; without a key, walking times are estimated on your server and nothing is sent.
What is sent and when: when a listing is saved or refreshed, the coordinates of the listing and of the nearest places found, and your API key.
Provider: HeiGIT gGmbH, https://openrouteservice.org
Terms of service: https://openrouteservice.org/?p=940
Privacy policy: https://heigit.org/?p=21687

= Map tiles (OpenStreetMap tile server by default) =

What it is used for: the background images of the property map. The tile server can be changed in the settings.
What is sent and when: only while location services are on and a page with a map is viewed, the visitor's browser requests the map images for the area shown. Like any image request, the tile server receives the visitor's IP address and browser User-Agent.
Provider (default): OpenStreetMap Foundation, https://tile.openstreetmap.org
Terms of use: https://osmfoundation.org/wiki/Terms_of_Use and tile usage policy: https://operations.osmfoundation.org/policies/tiles/
Privacy policy: https://osmfoundation.org/wiki/Privacy_Policy
If you set a different tile server, its own terms and privacy policy apply.

= AI provider connected to WordPress (optional) =

What it is used for: writing a listing description or image alt text when an editor clicks "Generate". The plugin does not contact any AI service itself: it uses the WordPress AI Client and the provider the site owner connected in WordPress (Settings › Connectors). Nothing is sent unless an editor clicks the button.
What is sent and when: on that click, the listing's facts (type, size, price, city, features, nearby places) and, for alt text, the featured image.
Terms and privacy policy: those of the AI provider you connected (for example Anthropic, OpenAI or Google), shown when you connect it.

== Screenshots ==

1. Location score: grade, total and the nearest place of every category with walking time.
2. Property map with nearby places and a category legend.

== Changelog ==

= 1.0.0 =
* First public release.
* Location score with ten categories, nearest places and walking times.
* Built-in map engine (no third-party scripts), nearby places layer with legend.
* Optional real walking times with openrouteservice.
* Shortcodes `[nestscore_score]` and `[nestscore_map]`.
* Maps and all external services are off until the site owner opts in.
* Explicit opt-in for all external services.

== Upgrade Notice ==

= 1.0.0 =
First public release.
