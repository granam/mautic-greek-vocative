<?php
namespace MauticPlugin\GranamGreekVocativeBundle\Tests;

use MauticPlugin\GranamGreekVocativeBundle\Core\Language\Gender;
use MauticPlugin\GranamGreekVocativeBundle\GreekLanguage;
use PHPUnit\Framework\TestCase;

class GreekLanguageTest extends TestCase
{
    /**
     * @test
     * @dataProvider provideName
     */
    public function Name_is_converted(string $name, string $vocative, ?Gender $gender): void
    {
        $language = new GreekLanguage();
        self::assertSame($vocative, $language->toVocative($name));
        self::assertSame($gender, $language->getGender($name));
    }

    /** @return array<array{string, string, Gender|null}> */
    public static function provideName(): array
    {
        return [
            ['Γιώργος', 'Γιώργο', Gender::Male],
            ['Αλέξανδρος', 'Αλέξανδρε', Gender::Male],
            ['Μαρία', 'Μαρία', Gender::Female],
            ['Γιάννης Παπαδόπουλος', 'Γιάννη Παπαδόπουλε', Gender::Male],
            ['Ελένη Παπαδοπούλου', 'Ελένη Παπαδοπούλου', Gender::Female],
            ['ΓΙΩΡΓΟΣ', 'ΓΙΩΡΓΟ', Gender::Male],
            ['Αγαπητός κύριος', 'Αγαπητέ κύριε', Gender::Male],
            ['Αγαπητός φίλος', 'Αγαπητέ φίλε', Gender::Male],
            ['Giorgos', 'Giorgos', null],
            'no letter, so the alias for an empty name is used' => ['123', '', null],
            ['-', '', null],
        ];
    }
}
