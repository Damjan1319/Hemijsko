# Informacije o pristupu aplikaciji

## Tačne putanje za pristup:

### 1. Glavna aplikacija:
```
http://localhost/ratarnik/public/index.php?r=dashboard
```

### 2. Test stranica:
```
http://localhost/ratarnik/public/test_access.php
```

### 3. Login stranica:
```
http://localhost/ratarnik/public/index.php?r=login
```

### 4. Preko root index.php (alternativa):
```
http://localhost/ratarnik/index.php?r=dashboard
```

## Važno:

- **MORATE** uključiti `/public/` u putanji kada pristupate direktno fajlovima
- **MORATE** uključiti `index.php?r=` za rutiranje aplikacije
- XAMPP DocumentRoot je `C:\xampp\htdocs`, tako da je putanja: `localhost/ratarnik/public/...`

## Ako dobijate 404:

1. Proverite da li je Apache pokrenut u XAMPP Control Panel-u
2. Proverite da li je putanja tačna (mora biti `/ratarnik/public/...`)
3. Proverite da li fajl postoji u `C:\xampp\htdocs\ratarnik\public\`

## Testiranje:

Otvorite u browseru:
```
http://localhost/ratarnik/public/test_access.php
```

Ako ovo radi, onda aplikacija radi i možete pristupiti:
```
http://localhost/ratarnik/public/index.php?r=dashboard
```
