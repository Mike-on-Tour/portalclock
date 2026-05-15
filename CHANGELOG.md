# Change Log
All changes to `Portal Clock` will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [1.1.0] - 2026-05-15

### Added
-	A `prosilver`CSS colour stylesheet
-	A `Dark Vision` styles directory with a CSS colour stylesheet 

### Changed
-	The colour declarations within `styles/all/template/thirdparty/station-clock.js` to reading CSS root variables defined in the respective style's CSS colour style sheet

### Fixed
  
### Removed
  
  
## [1.0.1] - 2026-05-14

### Added

### Changed

### Fixed
-	Enabled the (so far neglected) display of FA icons instead of a graphical icon in the title of the frontend module `styles/prosilver/template/mot_portalclock_side.html`
	(many thanks to Kirk for pointing in that direction)
  
### Removed
  
  
## [1.0.0] - 2026-05-13

### Added
-	A function to the `ext.php` file to get the minimum and maximum versions and their respective conditions from the `require` section of the `composer.json` file in order to
	prevent errors due to the duplicate entries in those two files
-	A check to `styles/all/template/event/overall_header_head_append.html` whether the Board3 Portal is active to only load the javascript file if this is the case

### Changed
-	Minimum PHP version to 8.1.33 and maximum PHP version to 8.5.x
-	Minimum phpBB version to 3.3.9 and maximum phpBB version to 3.3.x
-	All constructor declarations to [Constructor Property Promotion](https://www.php.net/releases/8.0/de.php#constructor-property-promotion) (a new PHP feature starting with PHP 8.0)
-	Updated `composer.json` to meet the criteria for the updated `ext.php` file

### Fixed
  
### Removed
-	An unnecessary output of the error message in `ext.php` while checking for an existing Board3 Portal
  
  
## [0.1.1] - 2022-10-04

### Added

### Changed

### Fixed
-	Undeclared template variables allocated to Javascript variables in `styles/all/template/event/overall_footer_body_after.html` which led to errors on all
	pages except the Portal page. It is now checked whether these variables are not null before starting this operation.
  
### Removed
