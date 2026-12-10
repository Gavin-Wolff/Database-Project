# Database-Project
CS 3600 group project repository

## Database setup

For a new database, import `Database/smartbase.sql` followed by
`Database/mockData.sql`.

For an existing database created before store banners were added, back up the
database and run `Database/add_store_banner_url.sql` once. Existing stores
will use the default banner until their `BannerURL` values are set. Do not
re-import the schema or mock data into an existing database.
