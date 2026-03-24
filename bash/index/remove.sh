#!/bin/bash

curl \
  --header "Authorization: Bearer RiPX3lrMUeeDFcoRlzCjMxOnxUPI3KH8" \
  -X DELETE "http://meilisearch:7700/indexes/videos"
