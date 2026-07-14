# WEBPUBLIC

The public framework correspoding to the admin one. 

# Basics

This framework will visualize a site (or sites) as configured in the admin component. It follows the same architecture as the admin code - with public/index.php being the entry point. There are multiple middlewares which end in invoking App::core().

App::core() will try to detect the domain and URL and match them to a page instance. Each page has e template and optionally widgets organized in zones. Each template or widget defined in the admin panel has a correspoding class and/or views.

This framework has no DB migrations, as they all come from the webadmin component.

A static copy of the site is created when running ```composer runner index``` (or ```./scripts/run.php index```). Provided you enabled FULLTEXT in admin you will also have a fulltext-searchable index in the search_index table (which is used by the Search template).

It is possible to add weights to the search_index table (instead of the default):
```sql
ALTER TABLE search_index
    DROP tsindex;
ALTER TABLE search_index
    ADD tsindex tsvector GENERATED ALWAYS AS (
        setweight(
            to_tsvector(
                (CASE lang
                    WHEN 1 THEN 'bulgarian'::regconfig
                    WHEN 2 THEN 'english'::regconfig
                    ELSE 'simple'::regconfig END),
                title
            ),
            'A'
        ) ||
        setweight(
            to_tsvector(
                (CASE lang
                    WHEN 1 THEN 'bulgarian'::regconfig
                    WHEN 2 THEN 'english'::regconfig
                    ELSE 'simple'::regconfig END),
                meta
            ),
            'B'
        ) ||
        setweight(
            to_tsvector(
                (CASE lang
                    WHEN 1 THEN 'bulgarian'::regconfig
                    WHEN 2 THEN 'english'::regconfig
                    ELSE 'simple'::regconfig END),
                data
            ),
            'C'
        )
    ) STORED;
CREATE INDEX tsindex_search_index_idx ON search_index USING GIN(tsindex);
```