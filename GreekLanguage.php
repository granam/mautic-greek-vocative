<?php
namespace MauticPlugin\GranamGreekVocativeBundle;

use MauticPlugin\GranamGreekVocativeBundle\Core\Language\Gender;
use MauticPlugin\GranamGreekVocativeBundle\Core\Language\Language;
use MauticPlugin\GranamGreekVocativeBundle\Library\Gender as GreekGender;
use MauticPlugin\GranamGreekVocativeBundle\Library\GreekName;

class GreekLanguage implements Language
{
    private readonly GreekName $greekName;

    public function __construct()
    {
        $this->greekName = new GreekName();
    }

    public function toVocative(string $name): string
    {
        return \preg_match('~\p{L}~u', $name) === 1 ? $this->greekName->vocative($name) : '';
    }

    public function getGender(string $name): ?Gender
    {
        return match ($this->greekName->gender($name)) {
            GreekGender::Masculine => Gender::Male,
            GreekGender::Feminine => Gender::Female,
            null => null,
        };
    }
}
