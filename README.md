# Názov projektu
Webová aplikácia pre prenajímateľa priestorov

Benjamín Pisca

Študijná skupina: 5ZYI33

Navštivované cvičenie: Pondelok 12:00

## Stručný opis projektu
Webová aplikácia bude online rezervačný a prezentačný systém pre prenájom a orgaznizáciu svadieb, firemných akcií a podobne. 
Umožňí správcom efektívne evidovať a spravovať rezervácie termínov, fotogalériu, cenník, balíky a recenzie. 
Návštevníkom poskytne informácie o priestore, prehľad dostupných balíkov, galériu fotografií a možnosť vytvorenia predbežnej rezervácie. 
Registrovaní používatelia budu môcť spravovať svoje rezervácie a zanechať recenziu. 
Systém bude prioritne určený pre zákazníkov, ktorí hľadajú vhodné miesto na usporiadanie svadby.

## Role v projekte
Návštevník – neprihlásený používateľ. Môže prehliadať stránku, galériu, cenník balíkov, čítať recenzie a odoslať predbežnú rezerváciu alebo kontaktný formulár. 

Registrovaný používateľ – po registrácii a prihlásení môže vytvárať a spravovať svoje rezervácie, upravovať osobné údaje a pridávať recenzie. 

Administrátor – má plný prístup k správe rezervácií, galérie, balíkov, recenzií, používateľov a správ z kontaktného formulára. 

## Prípady použitia podľa rolí
Návštevník:

- Prehliada úvodnú stránku a informácie o priestore
- Prezerá fotogalériu a recenzie
- Pozrie si dostupné balíky a cenník
- Odošle predbežnú rezerváciu
- Odošle správu cez kontaktný formulár

Registrovaný používateľ :

- Registruje sa a prihlási sa do systému
- Vytvára, upravuje a sleduje svoje rezervácie
- Pridáva a upravuje svoje recenzie
- Upravuje svoje osobné údaje

Administrátor:

- Prihlási sa do administračnej časti
- Spravuje všetky rezervácie (schvaľovanie, úprava, mazanie)
- Pridáva, upravuje a maže fotografie v galérii
- Spravuje balíky služieb
- Spravuje recenzie (schvaľovanie / mazanie)
- Prezerá a spravuje správy z kontaktného formulára
- Spravuje používateľov

## Plánované entity
- Použivatelia - údaje o použivatelovi(meno a priezvisko osoby, nickname, email, tel. číslo, pridelená rola)
- Rezervácia – obsahuje termín, počet hostí, zvolený balík, stav rezervácie, poznámku na používateľa
- Balík – cenové balíky služieb (názov, popis, cena, maximálny počet hostí)
- Recenzia – používateľ, hodnotenie a textový komentár od klienta, dátum
- Fotoalbum - album fotografii (názov, popis)
- Fotografia – obrázky v galérii (názov, popis, cesta k súboru, poradie)
- Správa – správy z kontaktného formulára (meno a priezvisko, email, telefón, text/správa, dátum, stav(napr. vybavené, odpísane, ukončené))

## Vzťahy medzi entitami
- Používateľ → Rezervácia (1:N)
- Balík → Rezervácia (1:N)
- Používateľ → Recenzia (1:N)
- Používateľ → Správa (1:N) 
- Fotoalbum
- Fotografia → Fotoalbum (1:N)

## Hlavné stránky aplikácie
- Domov – úvodná stránka s predstavením priestoru
- O nás – informácie o priestore a možnostiach, história
- Galéria – fotogaléria priestorov, budú tam fotoalbumy na rozkliknutie
- Cenník / Balíky – prehľad dostupných balíkov
- Rezervácia – formulár na vytvorenie predbežnej rezervácie
- Recenzie – zobrazenie schválených recenzií
- Kontakt – kontaktný formulár
- Prihlásenie / Registrácia
- Môj účet – správa vlastných rezervácií a recenzií
- Administrácia – správa rezervácií, galérie, balíkov, recenzií a správ

## Rozdelenie funkcionality
Základné funkcie:

- Registrácia, prihlásenie a autorizácia podľa rolí
- CRUD nad rezerváciami, balíkmi, recenziami
- Upload a správa fotografií v galérii
- Kontaktný formulár + správa správ
- Použitie AJAX volania napr. pri:
    - odoslaní rezervácii, 
    - filtrovany recenzii alebo galérie 
    - zmena stavu rezervácie
    - načítanie ďalšej fotky pri scrollovaní
    - prihlasení

Rozširujúce funkcie:
- Kalendár dostupnosti termínov
- Pokročile filtrovanie a stránkovanie recenzií na zakláde určených kritérii
- Pokročilá validácia formulárov(napr. validácia emailu, tel. čísla, textu bez nadávok) na strane klienta
- Notifikácie pri novej rezervácii alebo správe pre administrátora a registrovaného použivatela
- Použitie externých API 
    - použitie Google mapy
    - odosielanie emailov cez Gmail SMTP
    - Facebook / Instagram API/ Google API pre zobrazovanie recenzií
    - Drag and Drop API - Umožňuje jednoducho chytiť prvok myšou a presunúť ho na iné miesto na stránke.

## Spustenie aplikácie

Framework Vaííčko je umiestnený v koreňovom priečinku repozitára. Verejným koreňom aplikácie je `public`.
Dokumentácia frameworku: [Vaííčko Wiki](https://github.com/thevajko/vaiicko/wiki/).

Pri nainštalovanom PHP spustite v koreňovom priečinku:

```powershell
php -S 127.0.0.1:8000 -t public
```

Potom otvorte [http://127.0.0.1:8000/](http://127.0.0.1:8000/). Stránky Domov a O nás sú obsluhované akciami `HomeController::index` a `HomeController::about`; spoločná navigácia a päta sú v `App/Views/Layouts/root.layout.view.php`.

Položka **Rezervácie** v navigácii otvorí evidenciu predbežných rezervácií a zobrazuje k nim priradené doplnkové služby. Doplnková služba patrí jednej rezervácii, rezervácia môže mať viacero služieb; prepojenie používa cudzí kľúč `reservation_services.reservation_id`. V časti **Správa** a cez položku **Doplnkové služby** sú dostupné CRUD operácie nad službami vrátane výberu rezervácie pri vytváraní a úprave. CRUD evidencie používateľov, balíkov, recenzií, fotoalbumov, fotografií, doplnkových služieb a kontaktných správ zdieľajú `ManagerController`; rezervácie obsluhuje `ReservationController`. Všetky modely používajú vstavané ORM frameworku. SQL skripty na vytvorenie tabuliek a vzťahov sú v `docker/sql`.

Alternatívne možno spustiť aplikáciu cez Docker Compose. Webový kontajner sa zostaví lokálne z `docker/Dockerfile` a používa framework Vaííčko z priečinka `Framework/`, ktorý sa doň pripája ako lokálny volume:

```powershell
docker compose -f docker\docker-compose.yml up --build
```

Pri prvom spustení Docker stiahne základný oficiálny PHP/Apache image a obrazy MariaDB a Adminer, ak ich ešte nemáte lokálne. Image webového servera Vaííčka z GHCR sa už nepoužíva. Aplikácia je dostupná na [http://localhost/](http://localhost/).

Databázové SQL skripty v `docker/sql` sa pri prvom vytvorení databázy vykonávajú v číselnom poradí. Skript `007_authentication_test_accounts.sql` pridáva hashované heslá a testovacie účty; samostatný aktuálny snapshot schémy a účtov je v `008_current_database_dump.sql`:

| Rola | Používateľské meno | Heslo |
|---|---|---|
| Administrátor | `admin` | `VillaAdmin2026!` |
| Zákazník | `zakaznik` | `VillaGuest2026!` |

Administrátorské stránky a operácie rezervácií sú dostupné len administrátorovi; zákaznícky účet sa môže prihlásiť a verejné stránky zostávajú prístupné bez prihlásenia. Nový zákaznícky účet možno vytvoriť cez odkaz **Registrácia**. Heslá sa ukladajú pomocou `password_hash()` a autentifikácia používa databázu a session mechanizmus frameworku Vaííčko.

Na administračnom prehľade rezervácií možno rezervácie priebežne vyhľadávať podľa obsahu tabuľky a zoradiť ich podľa mena, e-mailu, termínu, počtu hostí alebo balíka.
