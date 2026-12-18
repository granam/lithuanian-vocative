<?php

declare(strict_types=1);

namespace Granam\Tests\LithuanianVocative;

use Granam\LithuanianVocative\Gender;
use Granam\LithuanianVocative\LithuanianName;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class LithuanianNameTest extends TestCase
{
    #[Test]
    #[DataProvider('provideNames')]
    public function Name_gets_its_vocative(string $name, string $expectedVocative, ?Gender $expectedGender): void
    {
        $lithuanianName = new LithuanianName();
        self::assertSame($expectedVocative, $lithuanianName->vocative($name));
        self::assertSame($expectedGender, $lithuanianName->gender($name));
    }

    #[Test]
    public function Text_which_is_not_utf_8_is_refused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new LithuanianName())->vocative("Jon\xE0s");
    }

    /**
     * @return array<string|int, array{string, string, Gender|null}>
     */
    public static function provideNames(): array
    {
        return [
            'names in -as' => ['Jonas', 'Jonai', Gender::Masculine],
            ['Gediminas', 'Gediminai', Gender::Masculine],
            'names in -jas' => ['Tobijas', 'Tobijau', Gender::Masculine],
            ['Matėjas', 'Matėjau', Gender::Masculine],
            ['Zacharijas', 'Zacharijau', Gender::Masculine],
            'names in -us and -ius' => ['Darius', 'Dariau', Gender::Masculine],
            ['Mikalojus', 'Mikalojau', Gender::Masculine],
            'names in -is' => ['Kęstutis', 'Kęstuti', Gender::Masculine],
            ['Jurgis', 'Jurgi', Gender::Masculine],
            'names in -ys' => ['Kazys', 'Kazy', Gender::Masculine],
            'names in -a' => ['Ona', 'Ona', Gender::Feminine],
            ['Dalia', 'Dalia', Gender::Feminine],
            ['Liucija', 'Liucija', Gender::Feminine],
            'names in -ė' => ['Eglė', 'Egle', Gender::Feminine],
            ['Jūratė', 'Jūrate', Gender::Feminine],
            'names of men in -a' => ['Jogaila', 'Jogaila', Gender::Masculine],
            ['Nikita', 'Nikita', Gender::Masculine],
            'a name of a man in -ė' => ['Mozė', 'Moze', Gender::Masculine],
            'family names' => ['Jonas Petrauskas', 'Jonai Petrauskai', Gender::Masculine],
            ['Ona Petrauskienė', 'Ona Petrauskiene', Gender::Feminine],
            ['Rūta Jankauskaitė', 'Rūta Jankauskaite', Gender::Feminine],
            ['Antanas Butkus', 'Antanai Butkau', Gender::Masculine],
            ['Antanas Juška', 'Antanai Juška', Gender::Masculine],
            'a family name before the given name' => ['Petrauskas Jonas', 'Petrauskai Jonai', Gender::Masculine],
            'a double name' => ['Jonas-Petras', 'Jonai-Petrai', Gender::Masculine],
            'a diminutive' => ['Jonukas', 'Jonukai', Gender::Masculine],
            'letter case' => ['JONAS', 'JONAI', Gender::Masculine],
            ['EGLĖ', 'EGLE', Gender::Feminine],
            ['jonas', 'jonai', Gender::Masculine],
            'no diacritics' => ['Sarunas', 'Sarunai', Gender::Masculine],
            ['Egle', 'Egle', null],
            ['Ruta', 'Ruta', Gender::Feminine],
            'decomposed letters' => ["Egle\u{0307}", 'Egle', Gender::Feminine],
            ["S\u{030C}arunas", 'Šarunai', Gender::Masculine],
            'spaces' => ['  Jonas  ', '  Jonai  ', Gender::Masculine],
            'titles' => ['ponas', 'pone', Gender::Masculine],
            ['Ponas Jonas', 'Pone Jonai', Gender::Masculine],
            ['ponia', 'ponia', Gender::Feminine],
            ['Ponia Ona', 'Ponia Ona', Gender::Feminine],
            ['panelė Eglė', 'panele Egle', Gender::Feminine],
            'a title before a family name' => ['ponas Petrauskas', 'pone Petrauskai', Gender::Masculine],
            ['ponia Petrauskienė', 'ponia Petrauskiene', Gender::Feminine],
            'the title decides the gender' => ['ponia Egle', 'ponia Egle', Gender::Feminine],
            'salutations' => ['Gerbiamas ponas', 'Gerbiamas pone', Gender::Masculine],
            ['Gerbiama ponia', 'Gerbiama ponia', Gender::Feminine],
            ['Gerbiamasis kliente', 'Gerbiamasis kliente', Gender::Masculine],
            ['Mielas Jonas', 'Mielas Jonai', Gender::Masculine],
            ['Miela Eglė', 'Miela Egle', Gender::Feminine],
            ['Brangus drauge', 'Brangus drauge', Gender::Masculine],
            'words of address' => ['Draugas', 'Drauge', Gender::Masculine],
            ['Draugė', 'Drauge', Gender::Feminine],
            ['Mielas klientas', 'Mielas kliente', Gender::Masculine],
            ['Miela klientė', 'Miela kliente', Gender::Feminine],
            ['Bičiulis', 'Bičiuli', Gender::Masculine],
            ['Kolega', 'Kolega', null],
            'greetings' => ['Labas', 'Labas', null],
            ['Sveikas, Jonas', 'Sveikas, Jonai', Gender::Masculine],
            'a collective greeting' => ['Ponios ir ponai', 'Ponios ir ponai', null],
            ['Mielieji draugai', 'Mielieji draugai', null],
            'names in another script' => ['Олександр', 'Олександр', null],
            ['Jonas Олександр', 'Jonai Олександр', Gender::Masculine],
            'foreign names' => ['John', 'John', null],
            ['Thomas', 'Thomai', Gender::Masculine],
            ['Anna', 'Anna', Gender::Feminine],
            ['Klaus', 'Klaus', null],
            ['Andreas', 'Andreas', null],
            ['Louis', 'Louis', null],
            ['Boris', 'Boris', Gender::Masculine],
            ['Iris', 'Iris', Gender::Feminine],
            ['Joshua', 'Joshua', Gender::Masculine],
            ['Misha', 'Misha', Gender::Masculine],
            'names of both men and women' => ['Saša', 'Saša', null],
            ['Andrea', 'Andrea', null],
            'feminine names in -is' => ['Viltis', 'Viltie', Gender::Feminine],
            'a family name in -a first' => ['Mažeika Jonas', 'Mažeika Jonai', Gender::Masculine],
            ['Kudirka', 'Kudirka', Gender::Masculine],
            'a family name in -a of an unknown man' => ['Butkevičia Jonas', 'Butkevičia Jonai', Gender::Masculine],
            'common nouns after an adjective' => ['Gerbiamas pacientas', 'Gerbiamas paciente', Gender::Masculine],
            ['Mielas kursantas', 'Mielas kursante', Gender::Masculine],
            ['Mielas skaitytojas', 'Mielas skaitytojau', Gender::Masculine],
            ['Gerbiamas partneris', 'Gerbiamas partneri', Gender::Masculine],
            ['Mielas svečias', 'Mielas svety', Gender::Masculine],
            ['Mielas kelias', 'Mielas kely', Gender::Masculine],
            ['Naujas klientas', 'Naujas kliente', Gender::Masculine],
            ['Nuolatinis klientas', 'Nuolatinis kliente', Gender::Masculine],
            ['Šaunus drauge', 'Šaunus drauge', Gender::Masculine],
            'definite adjectives' => ['Gerasis drauge', 'Gerasis drauge', Gender::Masculine],
            ['Gerbiamoji Egle', 'Gerbiamoji Egle', Gender::Feminine],
            ['Laba diena', 'Laba diena', null],
            'stress marks' => ["Jo\u{0303}nas", 'Jonai', Gender::Masculine],
            'an unknown adjective before a word of address' => ['Puikus klientas', 'Puikus kliente', Gender::Masculine],
            ['Malonus kliente', 'Malonus kliente', Gender::Masculine],
            ['Mielas puikus drauge', 'Mielas puikus drauge', Gender::Masculine],
            'a name before a word of address' => ['Mielas Jonas drauge', 'Mielas Jonai drauge', Gender::Masculine],
            ['Jonas, drauge', 'Jonai, drauge', Gender::Masculine],
            'a lowercase common noun after an adjective, not after a greeting' => ['Mielas kunigas', 'Mielas kunige', Gender::Masculine],
            ['Labas jonas', 'Labas jonai', Gender::Masculine],
            'a name of both genders before a family name' => ['Saša Petrauskienė', 'Saša Petrauskiene', Gender::Feminine],
            ['Sasha Petrauskas', 'Sasha Petrauskai', Gender::Masculine],
            'accents of foreign names stay' => ["Jose\u{0301}", "Jose\u{0301}", null],
            ["Pen\u{0303}a", "Pen\u{0303}a", Gender::Feminine],
            'no name' => ['', '', null],
            ['12345', '12345', null],
            ['-', '-', null],
        ];
    }
}
