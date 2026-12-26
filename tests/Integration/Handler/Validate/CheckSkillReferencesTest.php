<?php

declare(strict_types=1);

namespace JardisTools\DevSkills\Tests\Integration\Handler\Validate;

use JardisTools\DevSkills\Handler\Validate\CheckSkillReferences;
use JardisTools\DevSkills\Tests\Support\TempProject;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CheckSkillReferencesTest extends TestCase
{
    private TempProject $project;

    protected function setUp(): void
    {
        $this->project = new TempProject();
        $this->project->writeFile('skills/design-own/SKILL.md', "# Own\n");
        $this->project->writeFile('skills/design-own/reference/own.md', "# Own leaf\n");
        $this->project->writeFile('skills/generated-code-other/SKILL.md', "# Other\n");
        $this->project->writeFile('skills/generated-code-other/reference/foreign.md', "# Foreign leaf\n");
        $this->project->writeFile('skills/generated-code-other/reference/second.md', "# Second leaf\n");
    }

    protected function tearDown(): void
    {
        $this->project->cleanup();
    }

    #[DataProvider('resolvingLines')]
    public function testResolvingLinePasses(string $line): void
    {
        self::assertSame([], $this->check($line));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function resolvingLines(): array
    {
        return [
            'own leaf' => ['See `reference/own.md`.'],
            'own leaf at the end of a sentence' => ['See reference/own.md.'],
            'own leaf as a relative link' => ['See [own](../reference/own.md).'],
            'own leaf after a word that is no skill' => ['The key `access` (`reference/own.md`).'],
            'own leaf after a skill name further away' => ['Load `generated-code-other` first, then read `reference/own.md`.'],
            'own leaf after a named other word' => ['Switch `process-docs`, `reference/own.md`.'],
            'qualified leaf' => ['See `generated-code-other/reference/foreign.md`.'],
            'qualified leaf with a relative path' => ['See `../generated-code-other/reference/foreign.md`.'],
            'skill name, comma, leaf' => ['(`generated-code-other`, `reference/foreign.md`)'],
            'skill name, bracket, leaf' => ['`generated-code-other` (`reference/foreign.md`)'],
            'skill name, section, title, leaf' => ['`generated-code-other` §4 "Some title" (`reference/foreign.md`)'],
            'skill name, two leaves' => ['`generated-code-other` (`reference/foreign.md`, `reference/second.md`)'],
            'bundle skill name' => ['See `generated-code-other`.'],
            'package skill name' => ['See `support-auth`, `adapter-cache`, `core-kernel`, `tools-builder-engine`.'],
            'leaf of a package skill' => ['`support-auth/reference/x.md` and `support-auth` (`reference/x.md`)'],
            'pattern and placeholder names' => ['`generated-code-*`, `process-{name}`, `git-<name>`, `do-git-*`'],
            'pattern and placeholder leaves' => ['`reference/*.md`, `reference/{topic}.md`, `<skill>/reference/x.md`'],
            'file name with a bundle prefix' => ['`design-notes.md`, `process-docs: local`'],
            'words that are no skill names' => ['`process-docs`, `git-rules`, `process-library`'],
            'path of another project folder' => ['`docs/reference/x.md`, `my-reference/x.md`'],
            'retired name in a renaming note' => ['The skill `platform-usage` was renamed to `generated-code-other`.'],
        ];
    }

    #[DataProvider('brokenLines')]
    public function testBrokenLineIsReportedWithFileLineAndTarget(string $line, string $expected): void
    {
        self::assertSame(['SKILL.md:3: ' . $expected], $this->check($line));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function brokenLines(): array
    {
        $noFile = "leaf '%s' does not exist";

        return [
            'own leaf' => ['See `reference/gone.md`.', sprintf($noFile, 'design-own/reference/gone.md')],
            'own leaf, link text and target reported once' => [
                '[`reference/gone.md`](reference/gone.md)',
                sprintf($noFile, 'design-own/reference/gone.md'),
            ],
            'own leaf directly after bold marks or a dash' => [
                'Leaf —reference/gone.md, **reference/gone.md**',
                sprintf($noFile, 'design-own/reference/gone.md'),
            ],
            'leaf of another skill without its name' => [
                'See `reference/foreign.md`.',
                sprintf($noFile, 'design-own/reference/foreign.md'),
            ],
            'qualified leaf' => [
                'See `generated-code-other/reference/gone.md`.',
                sprintf($noFile, 'generated-code-other/reference/gone.md'),
            ],
            'qualified leaf of an unknown skill' => [
                'See `generated-code-gone/reference/x.md`.',
                "'generated-code-gone' does not match any skill folder",
            ],
            'skill name, comma, leaf' => [
                '(`generated-code-other`, `reference/own.md`)',
                sprintf($noFile, 'generated-code-other/reference/own.md'),
            ],
            'skill name, section, title, leaf' => [
                '`generated-code-other` §4 "Some title" (`reference/gone.md`)',
                sprintf($noFile, 'generated-code-other/reference/gone.md'),
            ],
            'skill name, second of two leaves' => [
                '`generated-code-other` (`reference/foreign.md`, `reference/gone.md`)',
                sprintf($noFile, 'generated-code-other/reference/gone.md'),
            ],
            'unknown bundle name' => ['See `design-gone`.', "'design-gone' does not match any skill folder"],
            'retired name' => [
                'See `platform-usage`.',
                "'platform-usage' is a retired skill name, use 'generated-code-wire-transport'",
            ],
        ];
    }

    public function testEveryMarkdownFileOfTheSkillIsCheckedAndNoOther(): void
    {
        foreach (['reference/own.md', 'templates/t.md', 'reviewers/r.md', 'examples/a/e.md', 'delta.md'] as $name) {
            $this->project->writeFile('skills/design-own/' . $name, "`design-gone`\n");
        }
        $this->project->writeFile('skills/design-own/examples/data.json', "`design-gone`\n");

        self::assertSame(
            [
                "delta.md:1: 'design-gone' does not match any skill folder",
                "examples/a/e.md:1: 'design-gone' does not match any skill folder",
                "reference/own.md:1: 'design-gone' does not match any skill folder",
                "reviewers/r.md:1: 'design-gone' does not match any skill folder",
                "templates/t.md:1: 'design-gone' does not match any skill folder",
            ],
            $this->check('Body.'),
        );
    }

    public function testMissingFileIsReported(): void
    {
        $path = $this->project->path('skills/none/SKILL.md');

        self::assertSame(['file does not exist: ' . $path], (new CheckSkillReferences())($path));
    }

    /**
     * @return list<string>
     */
    private function check(string $line): array
    {
        $path = $this->project->writeFile('skills/design-own/SKILL.md', "# Own\n\n" . $line . "\n");

        return (new CheckSkillReferences())($path);
    }
}
