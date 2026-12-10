# Laravel Efficient UUIDs

[![Build Status](https://github.com/edipoelwes/laravel-efficient-uuid/workflows/run-tests/badge.svg)](https://github.com/edipoelwes/laravel-efficient-uuid/actions?query=workflow%3Arun-tests)
[![Latest Stable Version](https://poser.pugx.org/edipoelwes/laravel-efficient-uuid/v/stable)](https://packagist.org/packages/edipoelwes/laravel-efficient-uuid)
[![Total Downloads](https://poser.pugx.org/edipoelwes/laravel-efficient-uuid/downloads)](https://packagist.org/packages/edipoelwes/laravel-efficient-uuid)
[![License](https://poser.pugx.org/edipoelwes/laravel-efficient-uuid/license)](https://packagist.org/packages/edipoelwes/laravel-efficient-uuid)

> [!NOTE]
> This is a maintained fork of `dyrynda/laravel-efficient-uuid` with support for Laravel 12.x and 13.x (PHP 8.2+; Laravel 13 requires PHP 8.3+). Behaviour is unchanged, but the namespace is now `EdipoElwes\Database` (it was `Dyrynda\Database`). After installing, replace the imports of this package in your code (`GeneratesUuid` still comes from `dyrynda/laravel-model-uuid` and keeps its `Dyrynda\Database\Support` namespace):
>
> ```bash
> composer remove dyrynda/laravel-efficient-uuid
> composer require edipoelwes/laravel-efficient-uuid
> ```
>
> The package declares `replace` for `dyrynda/laravel-efficient-uuid`, so both cannot be installed together.

## Introduction

This package extends the default grammar file for the given MySQL connection adding an `efficientUuid` blueprint method that creates a `binary(16)` field.

As of 3.0, this package _no longer overrides_ Laravel's default `uuid` method, but rather adds a separate `efficientUuid` field, due to compatibility issues with Laravel Telescope ([#11][i11]).

As of 4.0, this package uses a [custom cast](https://laravel.com/docs/7.x/eloquent-mutators#custom-casts) to provide casting functionality into your models.

> **Note**: This package purposely does not use [package discovery](https://laravel.com/docs/5.8/packages#package-discovery), as it makes changes to the MySQL schema file, which is something you should explicitly enable.

MySQL, SQLite, and PostgreSQL are the only supported connection types, although I welcome any pull requests to implement this functionality for other database drivers.

Note that `doctrine/dbal` does not appear to support changing existing `uuid` fields, and doing so would cause your existing values to be truncated in any event.

For more information, check out [this post](https://www.percona.com/blog/2014/12/19/store-uuid-optimized-way/) on storing and working with UUID in an optimised manner.

Using UUIDs in Laravel is made super simple in combination with [laravel-model-uuid](https://github.com/michaeldyrynda/laravel-model-uuid). Note that when using `laravel-model-uuid`, if you are not casting your UUIDs or calling the query builder directly, you'll need to use the `getBytes` method when setting the UUID on the database, otherwise your values will be truncated. Depending on your MySQL/MariaDB configuration, this may lead to application errors due to strict settings. See ([#1][i1]) for more information.

This package is installed via [Composer](https://getcomposer.org/). To install, run the following command.

```bash
composer require edipoelwes/laravel-efficient-uuid
```

Register the service provider in your `config/app.php` configuration file:

```php
'providers' => [
    ...
    EdipoElwes\Database\LaravelEfficientUuidServiceProvider::class,
],
```

### Migrations

There is nothing special needed for this to function, simply declare a `uuid` column type in your migration files. If you plan on querying against the UUID column, it is recommended that you index the column, but avoid making it the primary key.

```php
Schema::create('posts', function (Blueprint $table) {
    $table->increments('id');
    $table->efficientUuid('uuid')->unique();
    $table->string('title');
    $table->text('body');
    $table->timestamps();
});
```

### Casting

You will need to add a cast to your model when using [laravel-model-uuid](https://github.com/michaeldyrynda/laravel-model-uuid) in order to correctly set and retrieve UUID from your MySQL database with binary fields.

```php
<?php

namespace App;

use EdipoElwes\Database\Casts\EfficientUuid;
use Dyrynda\Database\Support\GeneratesUuid;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use GeneratesUuid;

    protected $casts = [
        'uuid' => EfficientUuid::class,
    ];
}
```

### Querying by UUID

If you want to find a record by a string UUID, you need to use scope:

```php
Post::whereUuid('25b112a9-499a-4627-9ea0-72cd8694aee3')->first();

```

### Validation

Should you wish to use the efficient UUID column as part of your validation strategy, you may use the `EfficientUuidExists` rule as normal.

```php
use EdipoElwes\Database\Rules\EfficientUuidExists;

public function update(Request $request, User $user)
{
    $request->validate([
        // Using the default column name
        'uuid' => [new EfficientUuidExists(Post::class)],

        // Using a custom column name
        'custom_uuid' => [new EfficientUuidExists(Post::class, 'custom_uuid')],
    ]);
}
```

## Support

If you are having general issues with this package, feel free to contact me on [Twitter](https://twitter.com/michaeldyrynda).

If you believe you have found an issue, please report it using the [GitHub issue tracker](https://github.com/edipoelwes/laravel-efficient-uuid/issues), or better yet, fork the repository and submit a pull request.

If you're using this package, I'd love to hear your thoughts. Thanks!

## Treeware

You're free to use this package, but if it makes it to your production environment you are required to buy the world a tree.

It’s now common knowledge that one of the best tools to tackle the climate crisis and keep our temperatures from rising above 1.5C is to plant trees. If you support this package and contribute to the Treeware forest you’ll be creating employment for local families and restoring wildlife habitats.

You can buy trees [here](https://plant.treeware.earth/michaeldyrynda/laravel-efficient-uuid)

Read more about Treeware at [treeware.earth](https://treeware.earth)



[i1]: https://github.com/user/repo/issues/1
[i11]: https://github.com/user/repo/issues/11
