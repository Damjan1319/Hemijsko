# Uputstva za migraciju - Hemijsko čišćenje

## Instalacija izmena

### 1. Pokretanje migracije baze podataka

Otvorite phpMyAdmin (http://localhost/phpmyadmin) i uvezite SQL fajl:

```
database/add_receipt_number.sql
```

Ili pokrenite SQL komande direktno:

```sql
USE ratarnik;

ALTER TABLE sales ADD COLUMN receipt_number VARCHAR(50) NULL AFTER id;
ALTER TABLE sales ADD INDEX idx_receipt_number (receipt_number);

ALTER TABLE sales ADD COLUMN is_paid TINYINT(1) NOT NULL DEFAULT 0 AFTER status;
ALTER TABLE sales ADD COLUMN paid_at DATETIME NULL AFTER is_paid;
```

### 2. Funkcionalnosti

#### Broj priznanice
- Automatski se generiše pri dodavanju nove prodaje
- Format: `YYYY-NNNNNN` (npr. `2024-000001`)
- Prikazuje se na stranici kupca

#### Priznanica za izdavanje
- Generiše se kada se donese stvar na hemijsko čišćenje
- Dostupna opcija "Sačuvaj i štampaj priznanicu" pri dodavanju proizvoda
- Prilagođena za POS štampač (80mm format)

#### Priznanica za plaćanje
- Generiše se kada se označi da je kupac platio
- Dostupna opcija "Označi kao plaćeno i štampaj" na stranici kupca
- Prilagođena za POS štampač (80mm format)

#### Označavanje plaćanja
- Dugme "Označi kao plaćeno" na stranici kupca
- Automatski postavlja datum i vreme plaćanja
- Opcija za štampu priznanice

### 3. Korišćenje

1. **Dodavanje nove prodaje:**
   - Otvorite stranicu kupca ili kreirajte novu prodaju
   - Unesite podatke o stvari (naziv, cena)
   - Kliknite "Sačuvaj i štampaj priznanicu" za automatsku štampu

2. **Označavanje plaćanja:**
   - Otvorite stranicu kupca
   - Pronađite proizvod koji je plaćen
   - Kliknite "Označi kao plaćeno i štampaj" za automatsku štampu

3. **Štampa priznanica:**
   - Priznanice su prilagođene za POS štampače (80mm)
   - Kliknite dugme "Štampaj" na stranici priznanice
   - U browseru podešavanja štampe, izaberite odgovarajući štampač

### 4. Napomene

- Broj priznanice se automatski generiše i resetuje svake godine
- Priznanice su optimizovane za termalne štampače (80mm širina)
- Sve priznanice sadrže potrebne informacije za evidenciju
