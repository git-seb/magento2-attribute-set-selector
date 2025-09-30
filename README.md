# Magento 2 Attribute Set Selector

## Description

This Magento 2 module adds a custom tab to the product attribute edit page, allowing you to assign product attributes to multiple attribute sets via a multiselect field.

**No module enabling required:**  
After installation, the plugin works immediately. Just install and flush Magento caches.

## Features

- Assign product attributes to any attribute set from a simple multiselect in the admin
- Works automatically after installation (no need to manually enable the plugin)
- Version: **1.0.0**

## Installation

### Composer Installation

```
composer require seb/attribute-set-selector
```

Alternatively, install manually by placing the code in `app/code/Seb/AttributeSetSelector/`.

### Enable the module and deploy static content:

```
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush
```

## Usage

- Go to **Stores > Attributes > Product** in Magento Admin.
- Edit a product attribute.
- Use the **Attribute Set Assignment** tab to select which sets the attribute belongs to.
- Save. Changes are instantly applied.

## Support

Open an issue in this repository for bugs or feature requests.