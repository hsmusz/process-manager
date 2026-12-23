# Changelog

Wszystkie istotne zmiany w projekcie. Najnowsze na górze.

Format: [Keep a Changelog](https://keepachangelog.com/pl/1.1.0/), wersjonowanie:
[SemVer](https://semver.org/lang/pl/). Typy wpisów: **hotfix** (patch z gałęzi master),
**poprawka** (patch z review), **wydanie** (minor/major - zbiera wszystkie patche od
poprzedniego wydania), **kandydat** (`X.Y.Z-rc.N`, wersja testowa; po wydaniu produkcyjnym
jej wpis zostaje włączony do wpisu wersji).

Każdy wpis ma sekcję **Wdrożenie** z krokami ręcznymi albo informacją, że ich nie ma.

## [1.6.0] — 2026-12-23 · wydanie

Zakres: `1.5.0..1.6.0` · 3 commity

### Dodane
- Tytuły i nagłówki maili paczki (proces ponawiany, blokada procesu, soft lock komendy,
  przerwana komenda) pochodzą z tłumaczeń `process-manager::mails.*`. Aplikacja nadpisuje je
  w `lang/vendor/process-manager/<locale>/mails.php` (także częściowo; publikacja:
  `vendor:publish --tag=lang`). Klucz bez tłumaczenia w locale aplikacji dostaje domyślny
  tekst angielski paczki. Domyślne teksty są takie jak dotąd.
- Typ maila `Lockdown::LOCKDOWN_TYPE_WARNING` z nagłówkiem `Warning` - dla ostrzeżeń
  aplikacji, które nie są soft lockiem ani blokadą.

### Zmienione
- Mail o procesie, który wciąż się ponawia (po `notify_on_retry_attempts` nieudanych próbach),
  trafia do `app.notify_on_error` zamiast do `notify_on_lockdown`. — _w 1.5.1_
- Ten mail ma własny nagłówek `Process retrying` i tytuł
  `<app> - process <id> [<kanał>] retrying, channel waiting`; treść podaje kanał czekający
  na proces, czas następnej próby, limit prób do `ERROR` i ostatni błąd. — _w 1.5.2_

### Wdrożenie
- Bez kroków ręcznych.

## [1.5.2] — 2026-12-23 · hotfix

Zakres: `1.5.1..1.5.2` · 1 commit

### Zmienione
- Mail o procesie, który wciąż się ponawia (po `notify_on_retry_attempts` nieudanych próbach),
  ma własny nagłówek `Process retrying` i tytuł
  `<app> - process <id> [<kanał>] retrying, channel waiting`. Treść podaje kanał czekający
  na ten proces, czas następnej próby, limit prób, po którym proces kończy się `ERROR`,
  i ostatni błąd. Nagłówek `Soft Lockdown` zostaje tylko dla soft locka komend.

### Wdrożenie
- Bez kroków ręcznych.

## [1.5.1] — 2026-11-19 · hotfix

Zakres: `1.5.0..1.5.1` · 1 commit

### Zmienione
- Mail o procesie, który wciąż się ponawia (po `notify_on_retry_attempts` nieudanych próbach),
  trafia do `app.notify_on_error` zamiast do `notify_on_lockdown`. Mail o ostatecznym `ERROR`
  nadal idzie do `notify_on_lockdown`.

### Wdrożenie
- Bez kroków ręcznych. Odbiorców wyznacza `notify_on_error` w `config/app.php` aplikacji;
  pusta lista wyłącza mail.
