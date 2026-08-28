# Seminarski rad — Nabavka gramofonskih ploča za muzičku kolekciju

**Predmet:** Veb programiranje  
**Škola:** Tehnički fakultet „Mihajlo Pupin“, Zrenjanin  
**Školska godina:** 2025/26  
**Tema:** Nabavka gramofonskih ploča za muzičku kolekciju

---

## 1. Opis namene aplikacije

Aplikacija podržava poslovni proces **nabavke gramofonskih ploča** za muzičku kolekciju.

Korisnik (administrator) vodi šifarnik ploča (izvođač, naziv albuma, izdavač, godina izdanja), evidentira nabavke od dobavljača, pregleda istoriju nabavki i štampa dokument **NARUDŽBENICA GRAMOFONSKIH PLOČA**.

Glavni poslovni dokument je **nabavka** (celina) sa **stavkama nabavke** (delovi). Svaka stavka referencira ploču iz šifarnika `gramofonska_ploca`. Žanr ploče dolazi iz šifarnika `muzicki_zanr`.

---

## 2. Korisničko uputstvo

### 2.1 Prijava

1. Otvoriti `http://localhost/nabavka_gramofonskih_ploca/` (prijava je prva stranica).
2. Uneti korisničko ime i lozinku (probni nalog: `lkazi` / `lk`).
3. Uspešna prijava otvara početnu stranu sa menijem.

### 2.2 Odjava

Link **Одјава** u zaglavlju briše sesiju i vraća na prijavu.

### 2.3 Šifarnik ploča

| Akcija | Put |
|--------|-----|
| Unos ploče | Meni → Унос плоче |
| Unos preko SP | Meni → Унос плоче (SP) |
| Lista, izmena, brisanje | Meni → Листа и ажурирање |
| Filter | Polje „Назив албума“ + FILTRIRAJ / SVI |

Kataloški broj je obavezan, najviše 13 karaktera, jedinstven. Obavezni su i izvođač, naziv albuma, izdavač i godina izdanja (1880–tekuća godina). Brisanje nije dozvoljeno ako ploča postoji u stavkama nabavke.

### 2.4 Nabavke

| Akcija | Put |
|--------|-----|
| Nova nabavka | Meni → Нова набавка |
| Lista i filter | Meni → Набавке плоча |
| Pregled | Дугме ПРЕГЛЕД |
| Izmena / brisanje | Дугмад ИЗМЕНИ / ОБРИШИ |

Na jednoj formi unose se zaglavlje (datum, dobavljač, napomena) i stavke (ploča, količina, cena). Svako čuvanje kreira **novi** `IDNabavke`.

### 2.5 Štampa

| Akcija | Put |
|--------|-----|
| Spisak svih ploča | Meni → Штампа плоча |
| Filtrirani spisak | Lista ploča → FILTRIRAJ → „Штампа филтрираног списка“ |
| Narudžbenica | Meni → Параметарска штампа, ili дугме ШТАМПА на listi nabavki |

Štampa narudžbenice (`stampaJedneNabavke`) prikazuje zaglavlje (broj, datum, dobavljač, napomena) i tabelu stavki sa kolonama: R.br., naziv albuma, izvođač, izdavač, godina izdanja, količina, cena i vrednost, zatim ukupnu vrednost i korisnika koji je evidentirao dokument.

---

## 3. Analiza dokumenta

### 3.1 Dokument NARUDŽBENICA GRAMOFONSKIH PLOČA (master)

| Polje | Tip | Obavezno | Domen |
|-------|-----|----------|-------|
| IDNabavke | INT, AI, PK | auto | Jedinstven broj dokumenta |
| DatumNabavke | DATE | da | Validan datum |
| Dobavljac | VARCHAR(100) | da | Disksont, Jazz Records Beograd, Vinilica, Gramofon Beograd, Big Bang Music Store |
| Napomena | VARCHAR(255) | ne | Max 255 |

### 3.2 Stavke (detail)

| Polje | Tip | Obavezno | Domen |
|-------|-----|----------|-------|
| IDStavke | INT, AI, PK | auto | |
| IDNabavke | INT, FK | da | Postoji u `nabavka` |
| KataloskiBroj | VARCHAR(13), FK | da | Postoji u `gramofonska_ploca`; jedinstven u okviru iste nabavke |
| Kolicina | INT | da | > 0 |
| Cena | DECIMAL | da | > 0 |

### 3.3 Šifarnik ploče

| Polje | Tip | Obavezno | Domen |
|-------|-----|----------|-------|
| KataloskiBroj | VARCHAR(13), PK | da | Jedinstven, max 13 |
| NazivAlbuma | VARCHAR(100) | da | Max 100 |
| Izvodjac | VARCHAR(100) | da | Max 100 |
| Izdavac | VARCHAR(100) | da | Max 100 |
| GodinaIzdanja | SMALLINT | da | 1880–tekuća godina |
| OznakaZanra | CHAR(2), FK | da | RK, JA, PO, KL, SO |
| NazivFajlaSlike | VARCHAR(100) | ne | jpg/jpeg/png |
| Cena | DECIMAL | ne | Referentna cena za formu nabavke |

U štampi narudžbenice se gramofonska ploča **ne** prikazuje kao jedan spojen tekst, već kroz četiri jasna podatka: **naziv albuma**, **izvođač**, **izdavač** i **godina izdanja**.

### 3.4 Izgled štampe narudžbenice

Zaglavlje: broj narudžbenice, datum nabavke, dobavljač, napomena.

Stavke:

| Kolona na štampi | Izvor |
|------------------|--------|
| R.br. | redni broj u dokumentu |
| Gramofonska ploča / naziv albuma | `NazivAlbuma` |
| Izvođač | `Izvodjac` |
| Izdavač | `Izdavac` |
| Godina izdanja | `GodinaIzdanja` |
| Količina | `Kolicina` |
| Cena | `Cena` stavke |
| Vrednost | količina × cena |

Podnožje: ukupna vrednost nabavke; korisnik koji je evidentirao narudžbenicu.

---

## 4. Opis alata

| Alat | Namena |
|------|--------|
| PHP | Serverska logika, MVC bez frameworka |
| MySQL | Relaciona baza `GramofonskePloce_VP_2026` |
| HTML/CSS/JS | Prikaz, klijentske validacije |
| XAMPP (Apache + MySQL) | Lokalni rad |
| phpMyAdmin | Administracija baze |
| Git | Verzionisanje |

---

## 5. Dijagram slučajeva korišćenja

```mermaid
flowchart LR
    Admin[Administrator kolekcije]
    Admin --> Prijava
    Admin --> Odjava
    Admin --> CRUDPloce[CRUD ploče]
    Admin --> UnosSP[Unos ploče preko SP]
    Admin --> Katalog[Pregled i filter kataloga]
    Admin --> CRUDNabavke[CRUD nabavke]
    Admin --> PregledNabavke[Pregled nabavke sa stavkama]
    Admin --> StampaPloce[Štampa spiska ploča]
    Admin --> StampaNarudzbenice[Parametarska štampa narudžbenice]
    Admin --> REST[REST čitanje ploča]
```

---

## 6. Relacioni model

```mermaid
erDiagram
    KORISNIK {
        int IDKorisnika PK
        varchar KorisnickoIme
        varchar Sifra
    }
    MUZICKI_ZANR {
        char Oznaka PK
        varchar Naziv
        int UkupanBrojPloca
    }
    GRAMOFONSKA_PLOCA {
        varchar KataloskiBroj PK
        varchar NazivAlbuma
        varchar Izvodjac
        varchar Izdavac
        smallint GodinaIzdanja
        char OznakaZanra FK
        varchar NazivFajlaSlike
        decimal Cena
    }
    NABAVKA {
        int IDNabavke PK
        date DatumNabavke
        varchar Dobavljac
        varchar Napomena
    }
    STAVKA_NABAVKE {
        int IDStavke PK
        int IDNabavke FK
        varchar KataloskiBroj FK
        int Kolicina
        decimal Cena
    }
    MUZICKI_ZANR ||--o{ GRAMOFONSKA_PLOCA : klasifikuje
    NABAVKA ||--|{ STAVKA_NABAVKE : sadrzi
    GRAMOFONSKA_PLOCA ||--o{ STAVKA_NABAVKE : referencira
```

SQL skripta: `bazapodataka/BazaPodataka.txt`. VIEW-ovi i SP: `bazapodataka/Pogledi i Stored procedure.txt`.

---

## 7. Dijagram klasa

```mermaid
classDiagram
    class Konekcija
    class Tabela
    class Transakcija
    Tabela <|-- DBPloca
    Tabela <|-- DBPlocaV
    Tabela <|-- DBPlocaSP
    Tabela <|-- DBZanr
    Tabela <|-- DBNabavka
    Tabela <|-- DBStavkaNabavke
    Tabela <|-- DBKorisnik
    class PloceController
    class NabavkeController
    class NabavkaEntitet {
        ListaStavki
    }
    class StavkaNabavkeEntitet {
        PlocaEntitet Ploca
        Kolicina
        Cena
    }
    class PlocaEntitet {
        KataloskiBroj
        NazivAlbuma
        Izvodjac
    }
    NabavkaEntitet "1" *-- "*" StavkaNabavkeEntitet : ListaStavki
    StavkaNabavkeEntitet --> PlocaEntitet : Ploca
    PloceController --> DBPloca
    PloceController --> DBPlocaV
    PloceController --> DBZanr
    NabavkeController --> DBNabavka
    NabavkeController --> DBStavkaNabavke
    NabavkeController --> DBPloca
```

Nasleđivanje: klase `DB*` nasleđuju `Tabela`.  
Kompozicija: `NabavkaEntitet` sadrži `ListaStavki[]` objekata `StavkaNabavkeEntitet`.  
Asocijacija: `StavkaNabavkeEntitet` ima atribut `$Ploca` tipa `PlocaEntitet` (u bazi FK `stavka_nabavke.KataloskiBroj`).  
Entitetske klase sadrže samo atribute/reference; mapiranje iz baze je u `DB*` klasama.

---

## 8. Ključni delovi koda

### 8.1 Ruter

`Ruter.php` bira stranicu preko `$_GET['stranica']`. Zaštićene rute pozivaju `proveriSesiju()`. CRUD ploča: `ploce`, `unos`, `unosSP`, `izmenaForm`, `obrisiPlocu`. CRUD nabavke: `nabavke`, `novaNabavka`, `nabavkaDetalj`, `nabavkaIzmenaForm`, `obrisiNabavku`. Štampa: `stampa`, `parametarskaStampa`, `stampaJedneNabavke`.

### 8.2 Transakcija nabavke

`kontroler/akcije/nabavkaSnimi.php` i `nabavkaIzmeni.php` koriste `BaznaTransakcija`: snimanje zaglavlja i stavki u jednoj transakciji. Pri grešci se radi rollback.

### 8.3 Validacije

- Klijent: `proveriUnosPloce()` na formama unosa/izmene/SP; `proveriNabavku()` na formama nabavke.
- Server: `nabavkaValidacija.php` (datum, dobavljač, količina, cena, postojanje ploče, jedinstvenost u dokumentu); `plocaSnimi.php` (popunjenost, dužina, izdavač, godina izdanja, domen žanra, jedinstvenost kataloškog broja).

### 8.4 Stored procedure

`DBPlocaSP::DodajNovuPlocu()` poziva `CALL DodajPlocu(...)`. Forma: `ruter.php?stranica=unosSP`.

### 8.5 VIEW

Lista i štampa ploča čitaju VIEW `svipodacioplocamasaslikom` preko `DBPlocaV`.

### 8.6 REST

`api/router.php?akcija=ploce` vraća JSON niz ploča. `akcija=ploca&kataloskiBroj=` vraća jedan zapis ili poruku da ploča nije pronađena.
