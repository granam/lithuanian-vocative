[![Tests](https://github.com/granam/lithuanian-vocative/actions/workflows/run-tests.yml/badge.svg)](https://github.com/granam/lithuanian-vocative/actions/workflows/run-tests.yml)
[![License](https://poser.pugx.org/granam/lithuanian-vocative/license)](https://packagist.org/packages/granam/lithuanian-vocative)

# Lithuanian vocative

The vocative (šauksmininkas) of Lithuanian names, for a salutation in an email for example.

```bash
composer require granam/lithuanian-vocative
```

It needs PHP 8.2 or newer.

```php
<?php
use Granam\LithuanianVocative\Gender;
use Granam\LithuanianVocative\LithuanianName;

$name = new LithuanianName();
$name->vocative('Jonas'); // 'Jonai'
$name->vocative('Eglė'); // 'Egle'
$name->vocative('Darius Petrauskas'); // 'Dariau Petrauskai'
$name->vocative('Gerbiamas ponas'); // 'Gerbiamas pone'
$name->vocative('Mielas draugas'); // 'Mielas drauge'
$name->gender('Ona Petrauskienė'); // Gender::Feminine
```

- Given names and family names alike take the vocative: -as → -ai, -jas → -jau, -us → -au, -is → -i, -ys → -y,
-ė → -e, and names in -a stay as they are.
- *ponas*, *ponia*, *panelė*, *draugas*, *klientas* and a few more take the vocative of nouns, *pone*, not *ponai*.
So does a word in lower case after an adjective, `Mielas kunigas` gives `Mielas kunige`, but after a greeting such as
*Labas* it stays a name. Write such nouns in lower case, `Gerbiamas Kunigas` is taken for a name. A word before a word
of address stays as it is, so an adjective which is not known keeps its form too, `Puikus kliente`.
Adjectives such as *Gerbiamas*, *Miela* or *Gerbiamasis* and greetings such as *Labas* stay as they are.
- The gender comes from such a title or adjective, else from the first name with a clear ending, and only then from
a name in -a, which may as well be a family name of a man, *Juška*. Some names the ending does not tell are known:
*Jogaila* or *Nikita* of men, *Viltis* or *Iris* of women, *Saša* of both, which then gets no gender.
- Letter case is kept, `JONAS` gives `JONAI`, and a name without diacritics works too, `Sarunas` gives `Sarunai`.
But *Egle* without its dot may as well be English, so it gets no gender.
- A name in another script, *Олександр*, is left as it is, and so is a foreign name with a vowel before the ending,
*Andreas* or *Klaus*. Other foreign names ending like Lithuanian ones are converted as those, *Thomas* gives *Thomai*,
apart from some known ones, *Boris* or *Chris*.

Proper names in -as, family names included, take -ai, common nouns -e. Names in -jas take -jau as nouns in -jas do,
*Tobijau*, as the Lithuanian Bible addresses Zacharijas: *Nebijok, Zacharijau* (Lk 1, 13).

## How it was checked
Against the vocatives in [Wiktionary](https://en.wiktionary.org/wiki/Category:Lithuanian_given_names), taken from
[kaikki.org](https://kaikki.org/dictionary/Lithuanian/) on 18 December 2026:
- of 345 names of men, 314 get the same vocative, most of the rest have the -e of common nouns there, and 325 get
the right gender; the other 20 are rare names of men in -a
- all 36 names of women get the same vocative and the right gender

Wiktionary is under CC BY-SA, so it is not part of the tests.

## Development
You need only Docker and `make`. `make ci` runs ECS, PHPStan and Rector on PHP 8.5 and the tests on PHP 8.2 to 8.5.
