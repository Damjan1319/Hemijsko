# Ratarnik (PHP + MySQL)

Minimalna aplikacija za evidenciju prodaje na rate: korisnici, proizvodi, rate, uplate, priznanice i statistika (vlasnik).

## Instalacija (XAMPP, Windows)

1. Kopiraj ceo folder `ratarnik` u `C:\xampp\htdocs\ratarnik`.
2. U phpMyAdmin (http://localhost/phpmyadmin) napravi bazu `ratarnik` (utf8mb4) i uvezi `database/migrations.sql`.
3. Ako ne uvoziš seed iz SQL fajla, poseti `http://localhost/ratarnik/public/index.php?r=seed` da se automatski kreiraju nalozi.
4. Podesi kredencijale u `app/config.php` ako nisu default (`root` bez lozinke).
5. Otvori `http://localhost/ratarnik/public/` u browseru.

## Nalozi
- Vlasnik: korisničko ime `vlasnik`, lozinka `owner123`
- Prodavac: korisničko ime `prodavac`, lozinka `seller123`

## Stranice (r param)
- `dashboard` (početna)
- `login`, `logout`
- `sale_new`, `sale_store` (POST)
- `customers`, `customer_show&id=...`
- `products`, `paid_off`
- `installments_pending`
- `payment_store` (POST)
- `receipt&id=...`
- `stats` (samo vlasnik)

## Beleške
- Raspored rata se generiše po mesecima na isti dan u mesecu (ako dan ne postoji, uzima se poslednji u mesecu).
- Uplate se automatski alociraju redom: prvo najstarije neizmirene rate (moguće delimične i preplata preko jedne rate).
- Priznanica je spremna za štampu iz browsera. 