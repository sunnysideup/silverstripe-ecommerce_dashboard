# Silverstripe ecommerce dashboard module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-ecommerce_dashboard.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-ecommerce_dashboard)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-ecommerce_dashboard/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-ecommerce_dashboard/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-ecommerce_dashboard/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-ecommerce_dashboard?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/ecommerce_dashboard/version)](https://packagist.org/packages/sunnysideup/ecommerce_dashboard)
[![License](https://poser.pugx.org/sunnysideup/ecommerce_dashboard/license)](https://packagist.org/packages/sunnysideup/ecommerce_dashboard)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/ecommerce_dashboard/d/monthly)](https://packagist.org/packages/sunnysideup/ecommerce_dashboard)


## TL;DR

Adds a dashboard to your Silverstripe e-commerce application.  

### notes

I found that, while I was developing the module, it crashed from time to time.  
For that, I have included a task to reset the dashboard altogether.

It makes the standard dashboard inoperable, but you can add your own panels to this dashboard.

### Credits:

 * google for colours and icons
 * Uncle Cheese and Noami for their base modules


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/ecommerce_dashboard
```

### Configuration



In the `_config` folder you will find the `ecommerce_dashboard.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `ecommerce_dashboard.yml.example` files into your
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
