# Change Log
All changes to `Portal Clock` will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [0.1.1] - 2022-10-04

### Added

### Changed

### Fixed
-	Undeclared template variables allocated to Javascript variables in `styles/all/template/event/overall_footer_body_after.html` which led to errors on all
	pages except the Portal page. It is now checked whether these variables are not null before starting this operation.
  
### Removed
