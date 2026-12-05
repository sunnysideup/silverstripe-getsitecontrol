# Get Site Control

[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-getsitecontrol.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-getsitecontrol)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-getsitecontrol/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-getsitecontrol/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-getsitecontrol/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-getsitecontrol?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/getsitecontrol/version)](https://packagist.org/packages/sunnysideup/getsitecontrol)
[![License](https://poser.pugx.org/sunnysideup/getsitecontrol/license)](https://packagist.org/packages/sunnysideup/getsitecontrol)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/getsitecontrol/d/monthly)](https://packagist.org/packages/sunnysideup/getsitecontrol)


## TL;DR

1. Sign up to GetSiteControl: go to https://dash.getsitecontrol.com/

2. Get Link: access through the sites settings.

3. Go to site settings to add it

4. Test that it works. You can test by loading the homepage, by default the site should open the pop up if the link was added correctly in settings.

5. Exclude certain pages types through private static (see /config.yml.example). You can also explicitely include some page types.

6. You can add `IsGetSiteControlEnabledOnPageLevelOverride` to any PageController to control ON / OFF on a view by view level.


## Requirements

See [composer.json](composer.json) for details


### Suggested Modules

See [composer.json](composer.json) for details


## Installation

```
composer require sunnysideup/getsitecontrol
```

### Configuration

In the `_config` folder you will find the `getsitecontrol.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `getsitecontrol.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing

We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author

Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
