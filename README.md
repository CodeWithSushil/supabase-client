# supabase-client
Supabase client for PHP.

```bash
composer require supabase-php/supabase-client
```

## Docs
Example:
```php
$client = new Supabase('url', 'api key');
$data = $client->getAllPost();
var_dump($data);
```

### Setup ENV
```
SUPABASE_URL=
SUPABASE_PUBLISHABLE_KEY=sb_publishab
SUPABASE_SECRET_KEY=sb_secret_
SUPABASE_JWKS_URL=https://projectId.supabase.co/auth/v1/.well-known/jwks.json
```

Now Supabase client for PHP move to `supabasephp/supabase` it is still development.

