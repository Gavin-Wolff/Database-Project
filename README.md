# Database-Project
CS 3600 group project repository

## Database setup

For a new database, import `Database/smartbase.sql` followed by
`Database/mockData.sql`.

For an existing database created before store banners were added, back up the
database and run `Database/add_store_banner_url.sql` once. Existing stores
will use the default banner until their `BannerURL` values are set. Do not
re-import the schema or mock data into an existing database.

## Related product search

Related products appear alongside search results using the item category tree.
Common grocery terms in `grocery_categories.php` also map missing items to
categories; other unknown terms cannot be categorized. Store, location,
price-rating, and stock filters apply to related products too. Related listings
show each matching store's availability, or "Availability unknown" when no
store listing exists.
