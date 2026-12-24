#!/bin/bash

parent_path=$( cd "$(dirname "${BASH_SOURCE}")" ; pwd -P )
cd "$parent_path"

npm update
npm shrinkwrap

composer_command="composer"

command -v "$composer_command" >/dev/null 2>&1 || {
    composer_command="composer.phar"
}

$composer_command update

# the tests are not part of the npm package
version=$(node -p "JSON.parse(require('fs').readFileSync('node_modules/ua-parser-js/package.json', 'utf8')).version")

rm -rf data
mkdir -p data
curl -sSfL "https://codeload.github.com/faisalman/ua-parser-js/tar.gz/refs/tags/$version" | tar -xz -C data --strip-components=4 "ua-parser-js-$version/test/data/ua"
