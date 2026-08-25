# Nabavka gramofonskih ploča

Veb aplikacija za evidenciju muzičke kolekcije i nabavke gramofonskih ploča, realizovana u okviru predmeta **Veb programiranje** (TF „Mihajlo Pupin“ Zrenjanin).

## Namena

Aplikacija omogućava administratoru kolekcije da:

- vodi šifarnik gramofonskih ploča (kataloški broj, izvođač, naziv albuma, izdavač, godina izdanja, žanr)
- filtrira katalog po nazivu albuma
- evidentira nabavke (narudžbenice) sa stavkama na jednoj formi
- pregleda, menja i briše nabavke
- štampa spisak ploča (ceo ili filtrirani) i parametarsku štampu narudžbenice
- koristi REST servis za čitanje podataka o pločama
- unosi ploču i preko stored procedure

## Tehnologije

- PHP (bez frameworka)
- MySQL
- HTML, CSS, JavaScript
- XAMPP
- phpMyAdmin

## Pokretanje

1. Baza: uvezite `bazapodataka/BazaPodataka.txt` i `bazapodataka/Pogledi i Stored procedure.txt` u MySQL bazu `GramofonskePloce_VP_2026`. Ako baza već postoji, primenite i `bazapodataka/IzmenaPloceIzdavacGodina.txt`, pa ponovo VIEW/SP skriptu.
2. Konekcija: `tehnoloskeKlase/BaznaParametriKonekcije.xml`.
3. Aplikacija: `http://localhost/nabavka_gramofonskih_ploca/` (prva stranica je prijava)
4. Prijava: korisnik `lkazi`, lozinka `lk`

## REST

- Sve ploče: `api/router.php?akcija=ploce`
- Jedna ploča: `api/router.php?akcija=ploca&kataloskiBroj=<broj>`

## Dokumentacija

Seminarski rad: `docs/SEMINARSKI_RAD.md`
