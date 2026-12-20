# Supabase PHP

[![CI](https://github.com/CodeWithSushil/supabase-client/actions/workflows/ci.yml/badge.svg?branch=master)](https://github.com/CodeWithSushil/supabase-client/actions/workflows/ci.yml)
[![Tests](https://img.shields.io/badge/tests-PHPUnit-777bb4.svg)](https://github.com/CodeWithSushil/supabase-client/actions/workflows/ci.yml)
[![Code Quality](https://img.shields.io/badge/code%20quality-PHPStan-blue.svg)](https://github.com/CodeWithSushil/supabase-client/actions/workflows/ci.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/supabase-php/supabase-client.svg)](https://packagist.org/packages/supabase-php/supabase-client)
[![Monthly Downloads](https://img.shields.io/packagist/dm/supabase-php/supabase-client.svg)](https://packagist.org/packages/supabase-php/supabase-client)
[![Latest Version](https://img.shields.io/packagist/v/supabase-php/supabase-client.svg)](https://packagist.org/packages/supabase-php/supabase-client)
[![PHP Version](https://img.shields.io/packagist/php-v/supabase-php/supabase-client.svg)](https://packagist.org/packages/supabase-php/supabase-client)
[![License](https://img.shields.io/packagist/l/supabase-php/supabase-client.svg)](LICENSE)

A lightweight, fluent PHP client for interacting with the [Supabase](https://supabase.com/) PostgreSQL database through its REST API (PostgREST).

Designed for simplicity, performance, and ease of use. Built with native PHP cURL without requiring external HTTP clients or database drivers.

## Features

- Lightweight: Minimal dependencies and simple architecture.
- Fluent Query Builder: Chain database operations using a readable API.
- Native cURL: HTTP communication without Guzzle or other HTTP libraries.
- CRUD Operations: Select, insert, update, and delete records.
- Filtering: Support for equality and comparison operators.
- Pagination: Limit and offset support.
- Sorting: Order query results by columns.
- Authentication: Support for API keys and user access tokens.
- Exception Handling: Dedicated exceptions for connection and query errors.
- PHP 8.4+: Modern PHP syntax with strict typing and PHPDoc support.

### Requirements

- PHP 8.4 or later
- PHP cURL extension
- Composer
- A Supabase project

### Installation

Install through Composer:

```bash
composer require supabase-php/supabase-client
```

---

### Configuration

Create a Supabase project at [supabase.com](https://supabase.com/).

Get your project URL and publishable API key from your project's API settings.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Supabase\Client;

$client = new Client(
    'https://your-project.supabase.co',
    'your-publishable-api-key'
);
```

The client uses the API key as its default bearer token.

---

### Basic Usage

**Select Records**

Retrieve all records from a table:

```php
$result = $client
    ->table('users')
    ->select('*')
    ->get();

var_dump($result->json());
```

**Select specific columns:**

```php
$result = $client
    ->table('users')
    ->select('id', 'name', 'email')
    ->get();

$users = $result->json();
```

**Filtering**

Filter records using comparison operators.

**Equal ("eq")**

```php
$result = $client
    ->table('users')
    ->select('name', 'email')
    ->eq(['id' => 1])
    ->get();
```

**Not Equal ("neq")**

```php
$result = $client
    ->table('users')
    ->neq(['status' => 'inactive'])
    ->get();
```

**Greater Than ("gt")**

```php
$result = $client
    ->table('products')
    ->gt(['price' => 100])
    ->get();
```

**Greater Than or Equal ("gte")**

```php
$result = $client
    ->table('products')
    ->gte(['price' => 100])
    ->get();
```

**Less Than ("lt")**

```php
$result = $client
    ->table('products')
    ->lt(['price' => 500])
    ->get();
```

**Less Than or Equal ("lte")**

```php
$result = $client
    ->table('products')
    ->lte(['price' => 500])
    ->get();
```

**Insert Records**

Insert a new record:

```php
$result = $client
    ->table('users')
    ->insert([
        'name' => 'Rahim',
        'email' => 'rahim@example.com',
    ])
    ->get();

var_dump($result->json());
```

**Update Records**

Update an existing record:

```php
$result = $client
    ->table('users')
    ->update([
        'name' => 'Updated Name',
    ])
    ->eq(['id' => 1])
    ->get();

var_dump($result->json());
```

**Delete Records**

Delete a record using its ID:

```php
$result = $client
    ->table('users')
    ->delete()
    ->eq(['id' => 1])
    ->get();
```

> **⚠️ Warning:** Always apply appropriate filters before executing update or delete operations. An unfiltered mutation can affect every row permitted by the database policies.

**Sorting**

Sort records in ascending or descending order:

```php
$result = $client
    ->table('users')
    ->select('id', 'name')
    ->order('id', 'desc')
    ->get();
```

**Supported directions:**

- "asc" — Ascending order.
- "desc" — Descending order.

**Pagination**

Use **`limit()`** and **`offset()`** to paginate results:

```php
$result = $client
    ->table('users')
    ->select('*')
    ->limit(10)
    ->offset(0)
    ->get();
```

**Retrieve the next page:**

```php
$result = $client
    ->table('users')
    ->select('*')
    ->limit(10)
    ->offset(10)
    ->get();
```

**Single Record**

Retrieve a single object response:

```php
$result = $client
    ->table('users')
    ->select('id', 'name', 'email')
    ->eq(['id' => 1])
    ->single();

var_dump($result->json());
```

PostgREST object responses require exactly one matching record.

---

### Authentication

By default, the API key is used as the bearer token.

To execute queries on behalf of an authenticated Supabase user, set their access token:

```php
$client->setAuth($accessToken);

$result = $client
    ->table('profiles')
    ->select('*')
    ->get();
```

The authenticated user's database permissions and Row Level Security (RLS) policies apply to the request.

**Request Timeout**

Configure the HTTP request timeout:

```php
$client->timeout(60);

$result = $client
    ->table('users')
    ->get();
```

The default timeout is 30 seconds.

**Response Handling**

Every successful query returns a `Supabase\Response` instance.

**Get JSON Data**

```php
$response = $client
    ->table('users')
    ->select('*')
    ->get();

$data = $response->json();
```

**Get HTTP Status**

```php
$status = $response->status();

echo $status;

// Check Request Success

if ($response->successful()) {
    print_r($response->json());
}

// Access Response Headers

$contentType = $response->header('Content-Type');

$headers = $response->headers();

// Get Raw Response Body

$body = $response->body();

echo $body;
```

#### Exception Handling

The library provides dedicated exceptions:

| Exception | Description |
| --- | --- |
| `SupabaseException` | Base exception for Supabase client errors. |
| `QueryException` | Thrown when the Supabase REST API returns an unsuccessful HTTP response. |
| `ConnectionException` | Thrown when cURL cannot connect to or communicate with Supabase. |

**Example:**

```php
use Supabase\Exceptions\QueryException;
use Supabase\Exceptions\ConnectionException;
use Supabase\Exceptions\SupabaseException;

try {
    $result = $client
        ->table('users')
        ->select('*')
        ->get();

    print_r($result->json());

} catch (ConnectionException $e) {
    echo 'Connection error: ' . $e->getMessage();

} catch (QueryException $e) {
    echo 'Query error: ' . $e->getMessage();

    $response = $e->response();

    if ($response !== null) {
        echo $response->status();
    }

} catch (SupabaseException $e) {
    echo 'Supabase error: ' . $e->getMessage();
}
```

## Security

Security is an important part of this library.

- Uses HTTPS for Supabase communication.
- Enables cURL SSL certificate verification.
- Validates table and column identifiers.
- Encodes HTTP query parameters.
- Uses JSON encoding for request bodies.
- Supports authenticated user access tokens.
- Respects Supabase Row Level Security (RLS).

**Important security recommendations:**

1. Never expose secret or service-role API keys in frontend applications.
2. Enable appropriate RLS policies on database tables.
3. Never trust client-provided data without validation.
4. Apply filters to update and delete operations.
5. Keep credentials in environment variables rather than committing them to source control.

This library does not bypass PostgreSQL permissions or RLS policies.

#### Project Structure

```text
supabase-client/
├── src/
│   ├── Client.php
│   ├── Query.php
│   ├── QueryBuilder.php
│   ├── Response.php
│   ├── Contracts/
│   │   └── QueryBuilderInterface.php
│   └── Exceptions/
│       ├── SupabaseException.php
│       ├── QueryException.php
│       └── ConnectionException.php
├── .env.example
├── .editorconfig
├── .gitignore
├── composer.json
├── composer.lock
├── LICENSE
└── README.md
```

#### Limitations

This is a lightweight database client, not a complete Supabase SDK.

**It currently focuses on:**

- PostgreSQL database queries.
- PostgREST HTTP communication.
- Basic CRUD operations.
- Query filtering and pagination.

It does not provide Supabase Auth, Storage, Realtime, Edge Functions, or direct PostgreSQL connections.

## Contributing

Contributions, bug reports, and feature suggestions are welcome.

1. Fork the repository.
2. Create a feature branch.
3. Make your changes.
4. Add or update tests.
5. Submit a pull request.

Please follow the existing coding standards and include tests for new functionality.

## License

This project is licensed under the MIT License. See [LICENSE](LICENSE) for details.

## Author

Sushil Kumar

- GitHub: [Sushil Kumar](https://github.com/CodeWithSushil)
- Website: [https://sushilkumar.onrender.com](https://sushilkumar.onrender.com)

---
