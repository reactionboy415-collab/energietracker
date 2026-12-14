<?php
declare(strict_types=1);

namespace Energietracker\Tests;

use PHPUnit\Framework\TestCase;

class TerminologyTest extends TestCase
{
    /**
     * Ensures that the term 'Snapshot' is no longer used in translation strings.
     */
    public function testNoSnapshotTermInTranslations(): void
    {
        $langDir = dirname(__DIR__) . '/src/Lang';
        $languages = ['de.php', 'en.php'];

        foreach ($languages as $langFile) {
            $path = $langDir . '/' . $langFile;
            if (!file_exists($path)) {
                continue;
            }

            $translations = require $path;
            foreach ($translations as $key => $text) {
                $this->assertStringNotContainsStringIgnoringCase(
                    'Snapshot',
                    (string)$text,
                    "Forbidden term 'Snapshot' found in translation file '$langFile' for key '$key'"
                );
            }
        }
    }
}
