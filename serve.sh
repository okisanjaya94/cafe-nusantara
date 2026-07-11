#!/bin/bash
php -d upload_max_filesize=10M -d post_max_size=12M artisan serve
