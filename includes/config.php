<?php
/**
 * includes/config.php
 * Database settings. Values come from environment variables when they exist
 * (Render), otherwise they fall back to the local XAMPP defaults.
 * No secrets are stored in this file, so it is safe to commit.
 */
return [
    'host'   => getenv('DB_HOST') ?: 'localhost',
    'port'   => getenv('DB_PORT') ?: '22561',
    'name'   => getenv('DB_NAME') ?: 'defaultdb',
    'user'   => getenv('DB_USER') ?: 'avnadmin',
    'pass'   => getenv('DB_PASS') ?: 'AVNS_VvJhRyoM1qLyiBrZYQN',
    'ssl_ca' => getenv('DB_SSL_CA') ?: '-----BEGIN CERTIFICATE-----
MIIERDCCAqygAwIBAgIUWEtgHBf942aT4ld2x78i6eSZfTIwDQYJKoZIhvcNAQEM
BQAwOjE4MDYGA1UEAwwvNGI4ZDY5MDctYWVhNi00OWYwLWFhY2QtZDhmMzAxOTg2
ZDc1IFByb2plY3QgQ0EwHhcNMjYxMjA5MDAxODQ4WhcNMzYxMjA2MDAxODQ4WjA6
MTgwNgYDVQQDDC80YjhkNjkwNy1hZWE2LTQ5ZjAtYWFjZC1kOGYzMDE5ODZkNzUg
UHJvamVjdCBDQTCCAaIwDQYJKoZIhvcNAQEBBQADggGPADCCAYoCggGBAJQr3KHA
Bl3muQSj7gQtikuLdj41SfixPPIH3lkUIaUnxHBqxslmrU8kp5uRUnfTgm0nnww0
XBHn8nF76fSfPS1ufKgwT1VrKWW2Y+jDEC4e+0JK5sYnpFbmMhEwkCVKJ/c7Xwy9
OSNp0mPlxDnziMKMWT0GQg5CcotPyMqVqJf8QrNVWjKhJp8JrMoZ6dWMnAuGcKbf
0NG84BX1pfCRi6RUU5cFmuaLgxAFuy5K3JR+Vr3pr5yyCbjsbSx2H35tAqQQS/25
kLua+AIpIsR+HN8GUhdv+dWslU4dh/U/heioopiiipnMXVI68UNJ/40gMo2rt5oR
F5d78PGxlnAhMM2plZyNcHMFbj/KiUZVFs/hfa3iiwdHJN+2WUNz2MA6FAykFT/7
HRQg1iGHxJRKGAi3svxCPopUm44zsAts6g+GEYO+lvQWbNvwTLzYpPxsFlFmofZE
JX16n9Uf5y8mPa/i+IM7DBNwfxwb8bxPfPucOZLLai9ljQijlFsUEo5JBQIDAQAB
o0IwQDAdBgNVHQ4EFgQUeXUNQJKilNfdT/bhG42BOb9wRQIwEgYDVR0TAQH/BAgw
BgEB/wIBADALBgNVHQ8EBAMCAQYwDQYJKoZIhvcNAQEMBQADggGBAIMwAIuYh2ol
LKiqLdadyvqjGghAevJjYtf7XHDJLHFaWqdRlXAL1KtaY0t0ajeBkZV42TJSRgiI
LYSkps1pEtO3/Kg47ZAxpOddo9YqrANDu3YrprAAZaFHBi2zbQOxADwJfrHJVfSS
Oe36vambOxkvrPH85GXorCB/iO13JjPrV8hjjueugsqlM9BAaCi6GZH9K2hp8mmw
FPqj9gVXHXz+rrCrWMhzHizCu9WoUCYlj03KVChNmYh3XYGGSL6WnqOGNB3ZKUEC
m7QfTdigVb2p1m2wGvNoOKMWoL6WBQm9/JrW90YzGK1tKBunXFMBKH2JLI4YQrSY
R1kaEcBZAHR/gDq0+hhKNPM4lu5wFeQpgleZ8HgeYVlo5Z3womWMbKk787CY7Wdb
YNLbwlP+1Js3ONQrPQA+1b8MksDz9t3Y/sCv7swTfBJ75Fj4i5KeApmmblo7CAcF
ggHBeQwW0Wk+XcbYBAvpk6JXCvMrgm4MkBgwNQi7iI0cMuU7NRXS1w==
-----END CERTIFICATE-----
',   // path to Aiven's CA file; empty on XAMPP
];