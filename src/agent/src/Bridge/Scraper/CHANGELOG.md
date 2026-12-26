CHANGELOG
=========

1.0
---

 * [BC BREAK] Return `SourcedResult` from `Scraper::__invoke()` instead of implementing `HasSourcesInterface`
 * Make the HTTP client of `Scraper` optional, defaulting to a client that cannot reach private networks and stops a request after 30 seconds
 * Add the `$maxReadSize` argument to `Scraper`, rejecting pages larger than 10 MiB by default

0.1
---

 * Add the bridge
