CHANGELOG
=========

1.0
---

 * [BC BREAK] Return `SourcedResult` from `Firecrawl::search()` instead of implementing `HasSourcesInterface`
 * Add `firecrawl_search` tool backed by the v2 search endpoint and make `Firecrawl` implement `HasSourcesInterface`
 * Add `limit` argument to `Firecrawl::crawl()` to cap the number of crawled pages
 * Add `$formats` argument to the `Firecrawl` constructor to choose between the `markdown` and `html` of scraped and crawled pages

0.1
---

 * Add the bridge
