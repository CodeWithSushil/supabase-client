# supabase-client
Supabase client for PHP.

```bash
composer require supabase-php/supabase-client
```

---

## Docs
**Example:**

```php
<?php                                             
require __DIR__ . '/vendor/autoload.php';

use Supabase\Client\Functions as Supabase;

$client = new Supabase([
  'url' => 'https://supabase.co',
  'apikey' => 'xue828xn2zie'
]);

$result = $client->getAllData('users');

var_dump($result);
```

---

### Setup ENV
```
SUPABASE_URL=
SUPABASE_PUBLISHABLE_KEY=sb_publishab
SUPABASE_SECRET_KEY=sb_secret_
SUPABASE_JWKS_URL=https://projectId.supabase.co/auth/v1/.well-known/jwks.json
```

---

|> Now Supabase client for PHP move to `supabasephp/supabase` it is still development.

