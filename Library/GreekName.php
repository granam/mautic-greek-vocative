<?php

declare(strict_types=1);

namespace MauticPlugin\GranamGreekVocativeBundle\Library;

/**
 * Names of men and their family names take the vocative, Γιώργος Παπαδόπουλος → Γιώργο Παπαδόπουλε;
 * names of women stay as they are.
 *
 * An ending is the count of characters to remove and the ending to append, with its accent.
 *
 * @phpstan-type Names array{source: string, masculine: list<string>, feminine: list<string>}
 * @phpstan-type Ending array{int, string}
 */
class GreekName
{
    private const ACCENTS = [
        'ά' => 'α', 'έ' => 'ε', 'ή' => 'η', 'ί' => 'ι', 'ό' => 'ο', 'ύ' => 'υ', 'ώ' => 'ω', 'ΐ' => 'ϊ', 'ΰ' => 'ϋ',
        'Ά' => 'Α', 'Έ' => 'Ε', 'Ή' => 'Η', 'Ί' => 'Ι', 'Ό' => 'Ο', 'Ύ' => 'Υ', 'Ώ' => 'Ω',
    ];

    private const DIAERESES = ['ϊ' => 'ι', 'ϋ' => 'υ', 'Ϊ' => 'Ι', 'Ϋ' => 'Υ'];

    /** Accents written as combining marks, and the polytonic accents without a breathing mark */
    private const COMPOSED_LETTERS = [
        "α\u{0301}" => 'ά', "ε\u{0301}" => 'έ', "η\u{0301}" => 'ή', "ι\u{0301}" => 'ί', "ο\u{0301}" => 'ό',
        "υ\u{0301}" => 'ύ', "ω\u{0301}" => 'ώ', "ι\u{0308}\u{0301}" => 'ΐ', "υ\u{0308}\u{0301}" => 'ΰ',
        "ι\u{0308}" => 'ϊ', "υ\u{0308}" => 'ϋ', "Α\u{0301}" => 'Ά', "Ε\u{0301}" => 'Έ', "Η\u{0301}" => 'Ή',
        "Ι\u{0301}" => 'Ί', "Ο\u{0301}" => 'Ό', "Υ\u{0301}" => 'Ύ', "Ω\u{0301}" => 'Ώ', "Ι\u{0308}" => 'Ϊ', "Υ\u{0308}" => 'Ϋ',
        "\u{1F71}" => 'ά', "\u{1F73}" => 'έ', "\u{1F75}" => 'ή', "\u{1F77}" => 'ί', "\u{1F79}" => 'ό', "\u{1F7B}" => 'ύ',
        "\u{1F7D}" => 'ώ',
        'ᾶ' => 'ά', 'ῆ' => 'ή', 'ῖ' => 'ί', 'ῦ' => 'ύ', 'ῶ' => 'ώ',
        'ὰ' => 'ά', 'ὲ' => 'έ', 'ὴ' => 'ή', 'ὶ' => 'ί', 'ὸ' => 'ό', 'ὺ' => 'ύ', 'ὼ' => 'ώ',
    ];

    /** Two vowels read as one syllable, unless the first is accented or the second has a diaeresis */
    private const DIGRAPHS = ['αι', 'ει', 'οι', 'υι', 'ου', 'αυ', 'ευ', 'ηυ'];

    /** Words of address by their key, with their vocative */
    private const WORDS_OF_ADDRESS = [
        'κυριοσ' => ['κύριε', Gender::Masculine],
        'κυριε' => ['κύριε', Gender::Masculine],
        'κ' => ['κ', Gender::Masculine],
        'κοσ' => ['κε', Gender::Masculine],
        'κε' => ['κε', Gender::Masculine],
        'κυρια' => ['κυρία', Gender::Feminine],
        'κα' => ['κα', Gender::Feminine],
        'δεσποινισ' => ['δεσποινίς', Gender::Feminine],
        'αγαπητοσ' => ['αγαπητέ', Gender::Masculine],
        'αγαπητε' => ['αγαπητέ', Gender::Masculine],
        'αγαπητη' => ['αγαπητή', Gender::Feminine],
        'αγαπημενοσ' => ['αγαπημένε', Gender::Masculine],
        'αγαπημενε' => ['αγαπημένε', Gender::Masculine],
        'αγαπημενη' => ['αγαπημένη', Gender::Feminine],
        'αξιοτιμοσ' => ['αξιότιμε', Gender::Masculine],
        'αξιοτιμε' => ['αξιότιμε', Gender::Masculine],
        'αξιοτιμη' => ['αξιότιμη', Gender::Feminine],
        'σεβαστοσ' => ['σεβαστέ', Gender::Masculine],
        'σεβαστε' => ['σεβαστέ', Gender::Masculine],
        'σεβαστη' => ['σεβαστή', Gender::Feminine],
        'καλοσ' => ['καλέ', Gender::Masculine],
        'καλε' => ['καλέ', Gender::Masculine],
        'καλη' => ['καλή', Gender::Feminine],
        'φιλοσ' => ['φίλε', Gender::Masculine],
        'φιλε' => ['φίλε', Gender::Masculine],
        'φιλη' => ['φίλη', Gender::Feminine],
        'πελατησ' => ['πελάτη', Gender::Masculine],
        'πελατη' => ['πελάτη', Gender::Masculine],
        'πελατισσα' => ['πελάτισσα', Gender::Feminine],
        'συνεργατησ' => ['συνεργάτη', Gender::Masculine],
        'συνεργατη' => ['συνεργάτη', Gender::Masculine],
        'συνεργατιδα' => ['συνεργάτιδα', Gender::Feminine],
        'συναδελφοσ' => ['συνάδελφε', null],
        'συναδελφε' => ['συνάδελφε', null],
        'δασκαλοσ' => ['δάσκαλε', Gender::Masculine],
        'δασκαλα' => ['δασκάλα', Gender::Feminine],
        'γιατροσ' => ['γιατρέ', null],
    ];

    /** Words of address after which the next word is a part of the salutation, Αγαπητέ νέε συνδρομητή, κυρία πρόεδρε */
    private const ADJECTIVES = [
        'αγαπητοσ', 'αγαπητε', 'αγαπητη', 'αγαπημενοσ', 'αγαπημενε', 'αγαπημενη', 'αξιοτιμοσ', 'αξιοτιμε', 'αξιοτιμη',
        'σεβαστοσ', 'σεβαστε', 'σεβαστη', 'καλοσ', 'καλε', 'καλη', 'κυρια', 'κα',
    ];

    /** Words of address after which the next word is a family name, κύριε Παπαδόπουλε */
    private const TITLES_OF_MEN = ['κυριοσ', 'κυριε', 'κ', 'κοσ', 'κε'];

    /** Pronouns which leave the salutation going on, Αγαπητέ μας συνδρομητή */
    private const PRONOUNS = ['μου', 'σου', 'μασ', 'σασ'];

    private const UNCHANGED_WORDS = [
        'γεια', 'χαιρετε', 'χαιρετω', 'καλημερα', 'καλησπερα', 'καλωσ', 'του', 'τησ', 'τουσ',
    ];

    /**
     * Names in -ος of the accent rule's other kind by their key: a foreign or learned name with the accent on
     * the last syllable but one takes -ε, Ροβέρτε; a popular one in -ιος takes -ο, Στέλιο.
     *
     * @var array<string, Ending>
     */
    private const NAME_EXCEPTIONS = [
        'αδολφοσ' => [2, 'ε'], 'αισχυλοσ' => [2, 'ε'], 'αλβερτοσ' => [2, 'ε'], 'αλφονσοσ' => [2, 'ε'],
        'αλφρεδοσ' => [2, 'ε'], 'αρθουροσ' => [2, 'ε'], 'βερναρδοσ' => [2, 'ε'], 'βουκολοσ' => [2, 'ε'],
        'γεραρδοσ' => [2, 'ε'], 'εδουαρδοσ' => [2, 'ε'], 'ερρικοσ' => [2, 'ε'], 'λεοναρδοσ' => [2, 'ε'],
        'λεοπολδοσ' => [2, 'ε'], 'ριχαρδοσ' => [2, 'ε'], 'ροβερτοσ' => [2, 'ε'], 'ρογηροσ' => [2, 'ε'],
        'ροδολφοσ' => [2, 'ε'], 'ρολανδοσ' => [2, 'ε'], 'ρουδολφοσ' => [2, 'ε'], 'φραγκισκοσ' => [2, 'ε'],
        'νικολοσ' => [2, 'ό'], 'στελιοσ' => [2, 'ο'], 'αιασ' => [1, 'ντα'],
    ];

    private const GREEK_WORD = '~^\p{Greek}+$~u';

    private const NAME = 'name';

    private const SALUTATION = 'salutation';

    /** @var Names|null */
    private ?array $names = null;

    /** @var array<string, array{string, Gender|null}>|null form with its accents and gender, by key */
    private ?array $knownNames = null;

    /**
     * @throws \InvalidArgumentException
     */
    public function vocative(string $name): string
    {
        $words = $this->words($name);
        $vocative = '';
        $end = 0;
        $previousRole = null;
        foreach ($words['matches'] as $index => [$word, $offset]) {
            $next = $words['matches'][$index + 1] ?? null;
            $isBeforeWordOfAddress = $next !== null
                && \preg_match('~^\s+$~u', \substr($words['text'], $offset + \strlen($word), $next[1] - $offset - \strlen($word))) === 1
                && isset(self::WORDS_OF_ADDRESS[$this->key($next[0])]);
            $separator = \substr($words['text'], $end, $offset - $end);
            if ($end > 0 && \preg_match('~^(?:\s+|-)$~u', $separator) !== 1) {
                $previousRole = null;
            }
            [$wordVocative, $previousRole] = $this->wordVocative($word, $isBeforeWordOfAddress, $previousRole);
            $vocative .= $separator . $wordVocative;
            $end = $offset + \strlen($word);
        }

        return $vocative . \substr($words['text'], $end);
    }

    /**
     * A word of address tells the gender best, then the first known name, then the first name by its ending.
     *
     * @throws \InvalidArgumentException
     */
    public function gender(string $name): ?Gender
    {
        $genderByEnding = null;
        foreach ($this->words($name)['matches'] as [$word]) {
            $key = $this->key($word);
            if (isset(self::WORDS_OF_ADDRESS[$key])) {
                if (self::WORDS_OF_ADDRESS[$key][1] !== null) {
                    return self::WORDS_OF_ADDRESS[$key][1];
                }
                continue;
            }
            if (\in_array($key, self::UNCHANGED_WORDS, true) || \in_array($key, self::PRONOUNS, true) || !$this->isName($word)) {
                continue;
            }
            $key = $this->key($word);
            if (isset($this->knownNames()[$key])) {
                if ($this->knownNames()[$key][1] !== null) {
                    return $this->knownNames()[$key][1];
                }
                continue;
            }
            $genderByEnding ??= $this->nameGender($word);
        }

        return $genderByEnding;
    }

    /**
     * @return array{text: string, matches: list<array{string, int}>}
     * @throws \InvalidArgumentException
     */
    private function words(string $name): array
    {
        if (!\mb_check_encoding($name, 'UTF-8')) {
            throw new \InvalidArgumentException('The name is not valid UTF-8: ' . \bin2hex($name));
        }
        $text = \strtr($name, self::COMPOSED_LETTERS);
        \preg_match_all('~[\p{L}\p{M}]+~u', $text, $matches, \PREG_OFFSET_CAPTURE);

        return ['text' => $text, 'matches' => $matches[0]];
    }

    /** Lower case without accents and with σ for ς, which PHP 8.2 does not tell apart in capitals */
    private function key(string $word): string
    {
        return \str_replace('ς', 'σ', \strtr(\mb_strtolower(\strtr($word, self::ACCENTS)), self::DIAERESES));
    }

    /** Written with a capital letter and not in capitals only */
    private function isCapitalised(string $word): bool
    {
        $firstLetter = \mb_substr($word, 0, 1);

        return \mb_strtolower($firstLetter) !== $firstLetter && \mb_strtoupper($word) !== \str_replace('ς', 'Σ', $word);
    }

    /** A name is known or written with a capital letter */
    private function isName(string $word): bool
    {
        if (\preg_match(self::GREEK_WORD, $word) !== 1) {
            return false;
        }
        $firstLetter = \mb_substr($word, 0, 1);

        return isset($this->knownNames()[$this->key($word)]) || \mb_strtolower($firstLetter) !== $firstLetter;
    }

    /**
     * A word in lower case changes only as a part of a salutation, Αγαπητέ συνδρομητή, or of a man's name,
     * νίκο παπαδόπουλε.
     *
     * @param self::NAME|self::SALUTATION|null $previousRole
     * @return array{string, self::NAME|self::SALUTATION|null} the vocative and the role of the word
     */
    private function wordVocative(string $word, bool $isBeforeWordOfAddress, ?string $previousRole): array
    {
        if (\preg_match(self::GREEK_WORD, $word) !== 1) {
            return [$word, null];
        }
        $key = $this->key($word);
        if (isset(self::WORDS_OF_ADDRESS[$key])) {
            $role = match (true) {
                \in_array($key, self::ADJECTIVES, true) => self::SALUTATION,
                \in_array($key, self::TITLES_OF_MEN, true) => self::NAME,
                default => null,
            };

            return [$this->withEnding($word, [\mb_strlen($word), self::WORDS_OF_ADDRESS[$key][0]]), $role];
        }
        if (\in_array($key, self::PRONOUNS, true)) {
            return [$word, $previousRole];
        }
        if (\in_array($key, self::UNCHANGED_WORDS, true)) {
            return [$word, null];
        }
        $isKnownName = isset($this->knownNames()[$key]);
        if (!$isKnownName && ($isBeforeWordOfAddress || ($previousRole === self::SALUTATION && !$this->isCapitalised($word)))) {
            $ending = $this->salutationEnding($key);

            return [$ending === null ? $word : $this->withEnding($word, $ending), $ending === [2, 'έ'] ? self::SALUTATION : null];
        }
        if (!$this->isName($word) && $previousRole !== self::NAME) {
            return [$word, null];
        }
        $ending = $this->nameEnding($word);

        return [
            $ending === null ? $word : $this->withEnding($word, $ending),
            $this->nameGender($word) === Gender::Masculine ? self::NAME : null,
        ];
    }

    /**
     * @return Ending|null
     */
    private function nameEnding(string $word): ?array
    {
        $key = $this->key($word);
        if (isset(self::NAME_EXCEPTIONS[$key])) {
            return self::NAME_EXCEPTIONS[$key];
        }
        $gender = $this->nameGender($word);
        if ($gender === Gender::Feminine) {
            return null;
        }
        $form = \strtr($word, self::ACCENTS) === $word
            ? $this->knownNames()[$key][0] ?? \mb_strtolower($word)
            : \mb_strtolower($word);
        if (\str_ends_with($key, 'οσ')) {
            if (\preg_match('~(?:αιοσ|τινοσ|φοροσ|πουλοσ)$~u', $key) === 1) {
                return [2, 'ε'];
            }

            return match ($this->accentedSyllableFromEnd($form)) {
                0 => [2, 'έ'],
                1 => [2, 'ο'],
                null => \count($this->syllables($form)) <= 2 ? [2, 'ο'] : null,
                default => [2, 'ε'],
            };
        }
        if (\preg_match('~(?:[ηαυ]σ|ουσ|ευσ)$~u', $key) === 1 || ($gender !== null && \str_ends_with($key, 'ισ'))) {
            return [1, ''];
        }

        return \str_ends_with($key, 'ωρ') ? [2, 'ορ'] : null;
    }

    /**
     * @return Ending|null
     */
    private function salutationEnding(string $key): ?array
    {
        if (\str_ends_with($key, 'οσ')) {
            return [2, 'έ'];
        }

        return \preg_match('~(?:[ηα]σ|ουσ)$~u', $key) === 1 ? [1, ''] : null;
    }

    private function nameGender(string $word): ?Gender
    {
        $key = $this->key($word);
        if (isset($this->knownNames()[$key])) {
            return $this->knownNames()[$key][1];
        }
        if (\preg_match('~(?:οσ|ησ|ασ|ουσ|ευσ|ωρ|ων)$~u', $key) === 1) {
            return Gender::Masculine;
        }

        return \preg_match('~[αηωυ]$|ου$~u', $key) === 1 ? Gender::Feminine : null;
    }

    /**
     * The accent of the ending appended stays only where the removed ending had one: Νικολός → Νικολό,
     * Νικολος → Νικολο, κυριος → κυριε. In capitals it never stays, as Greek capitals have no accents.
     *
     * @param Ending $ending
     */
    private function withEnding(string $word, array $ending): string
    {
        [$removedLength, $appended] = $ending;
        $stem = \mb_substr($word, 0, \max(0, \mb_strlen($word) - $removedLength));
        $removed = \mb_substr($word, \mb_strlen($stem));
        if (\strtr($removed, self::ACCENTS) === $removed) {
            $appended = \strtr($appended, self::ACCENTS);
        }
        if (\mb_strlen($word) > 1 && \mb_strtoupper($word) === \str_replace('ς', 'Σ', $word)) {
            return \strtr($stem, self::ACCENTS) . \strtr(\mb_strtoupper($appended), self::ACCENTS);
        }
        if ($stem === '' && \mb_strtolower(\mb_substr($word, 0, 1)) !== \mb_substr($word, 0, 1)) {
            return \mb_strtoupper(\mb_substr($appended, 0, 1)) . \mb_substr($appended, 1);
        }

        return $stem . $appended;
    }

    /**
     * @return list<string>
     */
    private function syllables(string $form): array
    {
        $characters = \mb_str_split(\mb_strtolower($form));
        $syllables = [];
        $count = \count($characters);
        for ($index = 0; $index < $count; $index++) {
            $character = $characters[$index];
            if (\preg_match('~[αεηιουωάέήίόύώϊϋΐΰ]~u', $character) !== 1) {
                continue;
            }
            $next = $characters[$index + 1] ?? '';
            if ($next !== '' && \in_array($character . \strtr($next, self::ACCENTS), self::DIGRAPHS, true)) {
                $syllables[] = $character . $next;
                $index++;
                continue;
            }
            $syllables[] = $character;
        }

        return $syllables;
    }

    /** 0 for the last syllable, 1 for the one before it…, null without an accent */
    private function accentedSyllableFromEnd(string $form): ?int
    {
        foreach (\array_reverse($this->syllables($form)) as $position => $syllable) {
            if (\strtr($syllable, self::ACCENTS) !== $syllable) {
                return $position;
            }
        }

        return null;
    }

    /**
     * @return array<string, array{string, Gender|null}>
     */
    private function knownNames(): array
    {
        if ($this->knownNames === null) {
            $this->knownNames = [];
            foreach ([Gender::Masculine, Gender::Feminine] as $gender) {
                foreach ($this->names()[$gender->value] as $name) {
                    $key = $this->key($name);
                    $known = $this->knownNames[$key] ?? null;
                    $form = \mb_strtolower($name);
                    $this->knownNames[$key] = [
                        $known === null || \strtr($known[0], self::ACCENTS) === $known[0] ? $form : $known[0],
                        $known === null || $known[1] === $gender ? $gender : null,
                    ];
                }
            }
        }

        return $this->knownNames;
    }

    /**
     * @return Names
     */
    private function names(): array
    {
        if ($this->names === null) {
            /** @var Names $names */
            $names = require __DIR__ . '/data/names.php';
            $this->names = $names;
        }

        return $this->names;
    }
}
