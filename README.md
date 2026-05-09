# PHP Utility Toolbox: Pavex Utils for High-Performance Applications

[![PHP Version](https://img.shields.io/badge/php-%3E%3D8.1-8892bf.svg)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)
[![Packagist Version](https://img.shields.io/packagist/v/pavex/utils.svg)](https://packagist.org/packages/pavex/utils)

A lightweight, robust, and rigorously tested collection of PHP utility classes designed to streamline common development tasks. From string manipulation and array traversal to HTML generation and secure random numbers, Pavex Utils provides a professional foundation for modern PHP projects.

## Overview

Pavex Utils is a performance-oriented library that fills the gaps in PHP's standard library. It focuses on correctness, type safety, and developer ergonomics. Whether you need to handle complex nested arrays, generate URL-safe keywords, or manage file-based process locks, this package offers a clean and consistent API.

### Key Features

- **String & SEO:** Advanced keyword generation, diacritics removal, and smart truncation.
- **Data Handling:** Safe nested array access (dot/slash notation) and object casting.
- **Validation:** Robust `FilterVar` utilities for dates, emails, and phone numbers.
- **HTML Engineering:** Fluid DOM building and specialized elements like `<picture>`.
- **Security:** Cryptographically secure random strings and deterministic hashes.
- **Formatting:** Human-readable filesizes, time durations, and pluralization.
- **Infrastructure:** Simple file-based process locking and image EXIF retrieval.

## Installation

Install the package via Composer:

```bash
composer require pavex/utils
```

## Requirements

- PHP 8.1 or higher
- **Nette Utils Integration:** This package leverages [Nette Utils](https://doc.nette.org/en/utils) for robust low-level operations. By installing `pavex/utils`, you also gain access to the full suite of Nette's industry-standard utilities (like `Arrays`, `Strings`, `FileSystem`, etc.), which perfectly complement our specialized toolbox.

## License

This project is licensed under the MIT License.
