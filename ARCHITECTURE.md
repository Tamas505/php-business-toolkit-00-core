# 00-core – Architektúra

## 1. A Core célja

A `00-core` egy újrafelhasználható PHP alkalmazásalap egyéni vállalkozók és
kisvállalkozások weboldalaihoz, adminisztrációs felületeihez és kisebb üzleti
rendszereihez.

A Core feladata, hogy biztosítsa azokat az alapvető technikai elemeket,
amelyekre szinte minden későbbi projektnek szüksége van.

A Core önmagában nem egy kész ügyfélalkalmazás. Nem tartalmaz konkrét üzleti
funkciókat, hanem stabil alapot ad a különálló modulok számára.

## 2. A Core feladatai

A Core később az alábbi közös funkciókat biztosítja:

- az alkalmazás indítása;
- konfigurációk kezelése;
- adatbázis-kapcsolat;
- útvonalkezelés;
- MVC-alapszerkezet;
- sessionkezelés;
- adatvalidáció;
- hibakezelés és naplózás;
- közös segédfüggvények;
- alapvető biztonsági megoldások.

## 3. Mi nem tartozik a Core-ba?

A Core nem tartalmaz konkrét üzleti modulokat, például:

- adminisztrátori bejelentkezést;
- felhasználói jogosultságokat;
- időpontfoglalást;
- ügyfélnyilvántartást;
- termék- vagy szolgáltatáskatalógust;
- rendeléskezelést;
- fizetési vagy szállítási megoldásokat;
- e-mail-küldést;
- ajánlatkészítést.

Ezek különálló, szükség szerint hozzáadható modulok lesznek.

## 4. Modulrendszer

A Core önmagában nem valósít meg üzleti funkciókat.

Minden üzleti funkció külön modulban helyezkedik el.

Egy projekt mindig a Core-ból indul, majd csak azok a modulok kerülnek
hozzáadásra, amelyekre az adott ügyfélnek szüksége van.

Példák:

### Egyszerű vállalkozói weboldal

00-core
+ Kapcsolat modul

### Védett letöltési rendszer

00-core
+ Admin Login
+ Jogosultságok

### Időpontfoglaló rendszer

00-core
+ Admin Login
+ Jogosultságok
+ Admin sablon
+ Időpontfoglalás
+ Email modul

### Webshop

00-core
+ Admin Login
+ Jogosultságok
+ Admin sablon
+ Termékkatalógus
+ Rendeléskezelés
+ Szállítás
+ Fizetés


## 5. Modulok közötti kapcsolat

A modulok nem másolják egymás fájljait és működését.

Minden modul egy meghatározott feladatért felel, és szükség esetén
más modulok szolgáltatásait használja.

Például az időpontfoglaló modul az e-mail modult használja a
visszaigazolások elküldésére, de nem tartalmaz saját e-mail-küldő
megoldást.

Ez csökkenti a kódismétlést, és lehetővé teszi, hogy egy közös modul
javítása vagy továbbfejlesztése több projektben is felhasználható legyen.

A modulok függőségeit minden modul dokumentációjában külön fel kell tüntetni.

## 6. Az alkalmazás működési folyamata

A böngésző minden kérése a `public/index.php` fájlhoz érkezik.

Ez a fájl az alkalmazás belépési pontja. Elindítja a rendszert,
betölti a konfigurációkat, inicializálja a szükséges Core elemeket,
majd átadja a kérést a Routernek.

A működés alapfolyamata:

1. A felhasználó megnyit egy URL-t.
2. A kérés a `public/index.php` fájlhoz érkezik.
3. Az alkalmazás betölti a konfigurációkat.
4. Elindul a session.
5. Létrejön az adatbázis-kapcsolat.
6. A Router megvizsgálja a kért útvonalat.
7. A Router kiválasztja a megfelelő controllert és metódust.
8. A controller szükség esetén modellt vagy más szolgáltatást használ.
9. A controller átadja az adatokat a view-nak.
10. A view elkészíti a HTML-választ.
11. A böngésző megjeleníti az oldalt.

Egyszerűsített folyamat:

Felhasználói kérés
→ public/index.php
→ konfigurációk
→ Router
→ Controller
→ Model vagy szolgáltatás
→ View
→ HTML-válasz

## 7. Fejlesztési alapelvek

A Toolkit minden projektje ugyanazokat az alapelveket követi.

### Egységes mappaszerkezet

Minden projekt azonos könyvtárstruktúrát használ.

### Egységes névkonvenció

Osztályok:
PascalCase

Metódusok:
camelCase

Változók:
camelCase

Adatbázis táblák:
snake_case

Adatbázis mezők:
snake_case

### Egy osztály – egy feladat

Minden osztálynak egy jól meghatározott felelőssége van.

### Kódismétlés kerülése

Ha ugyanazt a megoldást több projekt használja,
akkor abból külön Core elem vagy külön modul készül.

### Moduláris felépítés

A modulok egymást használhatják,
de nem másolják egymás működését.

### Dokumentálhatóság

Minden modul önálló dokumentációval rendelkezik.


## 8. Egy osztály – egy felelősség

A Toolkit minden osztálya egy jól meghatározott feladatért felel.

Az osztályok nem tartalmazhatnak egymástól független
funkcionalitásokat.

Például:

- a Router útvonalakat kezel;
- a Database adatbázis-kapcsolatot kezel;
- a Session munkamenetet kezel;
- a Validator adatokat ellenőriz;
- a Controller összehangolja az alkalmazás működését.

Az Application feladata kizárólag az alkalmazás életciklusának
irányítása.

## 9. A Core központi elemei

A Core kis és közepes méretű PHP-alkalmazásokhoz készül. Az elsődleges
cél az egyszerűség, az átláthatóság és az újrafelhasználhatóság.

A rendszer csak olyan elemeket tartalmaz, amelyekre ténylegesen szükség van.
Új absztrakció vagy központi osztály csak akkor kerül bevezetésre, ha az
egy valódi problémát old meg.

### Application

Az alkalmazás indulását és fő működési folyamatát irányítja.

Feladatai:

- a szükséges alapkomponensek létrehozása;
- az útvonalak betöltése;
- a beérkező kérés átadása a Routernek.

Az Application nem kezel adatbázis-lekérdezéseket, nézeteket vagy üzleti
logikát.

### Router

A beérkező HTTP-kérés alapján kiválasztja a megfelelő kezelőt.

Feladatai:

- útvonalak regisztrálása;
- HTTP-metódusok kezelése;
- a megfelelő controller és metódus meghívása;
- nem létező útvonal esetén 404-es válasz indítása.

### Controller

Összeköti a beérkező kérést az alkalmazás többi részével.

Feladatai:

- a kérés adatainak fogadása;
- modellek vagy szolgáltatások használata;
- adatok továbbítása a view számára;
- átirányítás vagy JSON-válasz indítása.

A controller nem tartalmaz közvetlen adatbázis-lekérdezéseket.

### View

A felhasználónak megjelenő HTML előállításáért felel.

A view megkapja a controllertől az adatokat, de nem végez adatbázis-kezelést
és nem tartalmaz üzleti logikát.

### Database

A MariaDB-adatbázishoz tartozó PDO-kapcsolat létrehozásáért és biztosításáért
felel.

Az adatbázis-kapcsolat csak akkor jön létre, amikor arra valóban szükség van.

### Model

Az adott alkalmazási terület adatainak kezeléséért felel.

Feladatai lehetnek:

- adatok lekérése;
- új rekord létrehozása;
- meglévő rekord módosítása;
- rekord törlése.

A modellek a Database által biztosított PDO-kapcsolatot használják.

### Config

Az alkalmazás beállításait kezeli, például:

- alkalmazás neve;
- alapútvonal;
- fejlesztői vagy éles környezet;
- adatbázis-kapcsolat adatai.

### Session

A PHP-munkamenet biztonságos elindításáért és kezeléséért felel.

Csak azokban a projektekben vagy kérésekben szükséges, amelyek ténylegesen
használnak munkamenetet.

### Validator

A felhasználótól érkező adatok ellenőrzését támogatja.

Például:

- kötelező mezők;
- minimális és maximális hossz;
- e-mail-formátum;
- numerikus érték;
- pozitív szám.

### ErrorHandler

A hibák és kivételek egységes kezeléséért felel.

Fejlesztői környezetben részletes hibainformációt mutathat, éles környezetben
pedig biztonságos hibaoldalt jelenít meg és naplózza a problémát.

## 10. A Core elemeinek kapcsolata

A rendszer fő kapcsolatai:

Application
→ Config
→ Router

Router
→ Controller

Controller
→ Model vagy szolgáltatás
→ View

Model
→ Database

Az egyes elemek csak azokat a komponenseket használják, amelyekre a saját
feladatuk elvégzéséhez szükségük van.

A View nem használhat közvetlenül Modelt vagy Database-t.

A Router nem tartalmazhat üzleti logikát.

A Model nem jeleníthet meg HTML-t.

Az Application nem veszi át a Router, a Controller vagy a Database feladatát.