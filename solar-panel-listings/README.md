# Solar Panel Listings Plugin

A production-ready WordPress plugin to manage and display Solar Panel listings with technical specifications.

## Features

- **Custom Post Type**: `solar-panel` for managing solar panel listings
- **Custom Taxonomy**: `sp_brand` (Panel Brand) for categorization
- **Technical Specifications Meta Box**: Capture detailed panel data including:
  - Serial Number
  - Grade (A, B, C, D)
  - VOC (Open Circuit Voltage)
  - VMP (Max Power Voltage)
  - Output Power
  - IMP (Max Power Current)
  - ISC (Short Circuit Current)
  - FF (Fill Factor)
- **Image Gallery**: Multiple images per panel with lightbox functionality
- **Shortcode**: `[solar_listing view="grid"]` or `[solar_listing view="list"]`
- **Template Overrides**: Theme-compatible templates for single posts and archives
- **Responsive Design**: Mobile-first CSS using Flexbox and Grid
- **Security**: Nonce verification, proper sanitization, and escaping

## Installation

1. Upload the `solar-panel-listings` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Start adding solar panels from the new "Solar Panels" menu item

## Usage

### Adding a Solar Panel

1. Go to **Solar Panels > Add New**
2. Enter the panel title and description
3. Fill in the technical specifications in the meta box
4. Set the featured image
5. Add additional gallery images using the "Add to Gallery" button
6. Assign a brand from the Panel Brands taxonomy
7. Publish

### Displaying Panels

#### Shortcode Usage

Display panels in grid view (default):
```
[solar_listing]
```

Display panels in list view:
```
[solar_listing view="list"]
```

Limit the number of panels:
```
[solar_listing view="grid" posts_per_page="10"]
```

Filter by brand:
```
[solar_listing brand="panasonic"]
```

### Template Overrides

To customize the single panel view, copy:
```
wp-content/plugins/solar-panel-listings/templates/single-solar-panel.php
```
to your theme's root directory:
```
wp-content/themes/your-theme/single-solar-panel.php
```

To customize the archive view, copy:
```
wp-content/plugins/solar-panel-listings/templates/archive-solar-panel.php
```
to your theme's root directory:
```
wp-content/themes/your-theme/archive-solar-panel.php
```

## Directory Structure

```
solar-panel-listings/
├── solar-panel-listings.php    # Main plugin file
├── assets/
│   ├── css/
│   │   └── frontend.css        # Frontend styles
│   └── js/
│       └── admin.js            # Admin scripts (gallery management)
├── templates/
│   ├── single-solar-panel.php  # Single post template
│   └── archive-solar-panel.php # Archive template
├── inc/                        # Additional includes (future use)
└── languages/                  # Translation files (future use)
```

## Meta Keys

| Field | Meta Key | Type |
|-------|----------|------|
| Serial Number | `_sp_serial_number` | Text |
| Grade | `_sp_grade` | Select |
| VOC | `_sp_voc` | Text/Number |
| VMP | `_sp_vmp` | Text/Number |
| Output Power | `_sp_output_power` | Text/Number |
| IMP | `_sp_imp` | Text/Number |
| ISC | `_sp_isc` | Text/Number |
| FF | `_sp_ff` | Text/Number |
| Gallery Images | `_sp_gallery_images` | Array (comma-separated IDs) |

## Security Features

- Nonce verification for all form submissions
- Proper sanitization using `sanitize_text_field()` and `absint()`
- Output escaping with `esc_html()`, `esc_attr()`, and `esc_url()`
- Capability checks for edit permissions
- Direct file access prevention

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher

## Changelog

### 1.0.0
- Initial release
- Custom Post Type registration
- Custom Taxonomy for brands
- Technical specifications meta box
- Image gallery with lightbox
- Grid and list view shortcode
- Responsive CSS
- Template override system

## License

GPL v2 or later

## Support

For support and feature requests, please visit the plugin repository.
