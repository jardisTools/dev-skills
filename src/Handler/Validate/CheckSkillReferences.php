<?php

declare(strict_types=1);

namespace JardisTools\DevSkills\Handler\Validate;

use JardisTools\DevSkills\Data\RenamedSkills;

/**
 * Checks, line by line, that every leaf path and every bundle skill name in the
 * text of a skill's Markdown files resolves inside the skills root
 * (docs/SKILL-FORMAT.md §11). Reads all `.md` files below the skill folder.
 *
 * Returns human-readable violations with file and line relative to the skill
 * folder; an empty list means all references resolve.
 */
final class CheckSkillReferences
{
    /** Area prefixes of the bundle skills, docs/SKILL-FORMAT.md §2. */
    private const BUNDLE_PREFIX =
        '/^(start|packages|design|generated-code|foundation|git|knowledge|process|code-review)-/';

    /** Package skills live in the Jardis packages, not in the bundle. */
    private const PACKAGE_PREFIX = '/^(adapter|core|support|tools)-/';

    /** Words with a bundle prefix that are no skill names: configuration keys and MCP resources. */
    private const OTHER_WORDS = ['git-rules', 'process-docs', 'process-edge-status-catalog', 'process-library'];

    /** A leaf path with the folders in front of it; a leaf name with `*`, `{}` or `<>` never matches. */
    private const LEAF = '~(?<path>([\w.{}<>*-]+/)+|(?<![\w/-]))(?<leaf>reference/[\w./-]*\.md)\b~';

    /** The skill name directly in front of a leaf: `name` §4 "Title" (`reference/a.md`, `reference/b.md`. */
    private const NAME_BEFORE_LEAF =
        '~`(?<name>[a-z][a-z0-9-]*)`(\s+§[\w.]+)?(\s+"[^"]*")?\s*[,(:]?\s*(`reference/[^`]*`\s*(,|and|or)\s*)*`?$~u';

    private const NAME = '/`(?<name>[a-z][a-z0-9]*(-[a-z0-9]+)+)`/';

    /**
     * @return list<string>
     */
    public function __invoke(string $skillMdPath): array
    {
        if (!is_file($skillMdPath)) {
            return [sprintf('file does not exist: %s', $skillMdPath)];
        }

        $skillDir = dirname($skillMdPath);
        $errors   = [];

        foreach ($this->collectMarkdownFiles($skillDir) as $label) {
            $content = @file_get_contents($skillDir . '/' . $label);
            if ($content === false) {
                $errors[] = sprintf('cannot read file: %s', $label);
                continue;
            }
            foreach (preg_split('/\r\n|\n|\r/', $content) ?: [] as $index => $line) {
                $reasons = [...$this->checkLeaves($skillDir, $line), ...$this->checkNames(dirname($skillDir), $line)];
                foreach (array_unique($reasons) as $reason) {
                    $errors[] = sprintf('%s:%d: %s', $label, $index + 1, $reason);
                }
            }
        }

        return $errors;
    }

    /**
     * @return list<string> sorted paths relative to the skill folder
     */
    private function collectMarkdownFiles(string $skillDir): array
    {
        $labels   = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($skillDir, \FilesystemIterator::SKIP_DOTS),
        );
        foreach ($iterator as $item) {
            /** @var \SplFileInfo $item */
            if ($item->isFile() && $item->getExtension() === 'md') {
                $labels[] = substr($item->getPathname(), strlen($skillDir) + 1);
            }
        }
        sort($labels);

        return $labels;
    }

    /**
     * @return list<string>
     */
    private function checkLeaves(string $skillDir, string $line): array
    {
        $skillsRoot = dirname($skillDir);
        $errors     = [];

        preg_match_all(self::LEAF, $line, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        foreach ($matches as $match) {
            $skill = $this->resolveSkill($match['path'][0], substr($line, 0, $match[0][1]), basename($skillDir));
            if ($skill === null) {
                continue;
            }

            $error = $this->checkSkill($skillsRoot, $skill);
            $leaf  = $skill . '/' . $match['leaf'][0];
            if ($error === null && !is_file($skillsRoot . '/' . $leaf)) {
                $error = sprintf("leaf '%s' does not exist", $leaf);
            }
            if ($error !== null) {
                $errors[] = $error;
            }
        }

        return $errors;
    }

    /** The bundle skill a leaf path belongs to; null when the path leads out of the bundle. */
    private function resolveSkill(string $path, string $before, string $ownSkill): ?string
    {
        if (in_array($path, ['', './', '../'], true)) {
            $named = preg_match(self::NAME_BEFORE_LEAF, $before, $match) === 1 ? $match['name'] : '';
            if (preg_match(self::PACKAGE_PREFIX, $named) === 1) {
                return null;
            }

            return $this->isBundleName($named) ? $named : $ownSkill;
        }

        $folder = basename($path);

        return $this->isBundleName($folder) ? $folder : null;
    }

    /**
     * @return list<string>
     */
    private function checkNames(string $skillsRoot, string $line): array
    {
        $aboutRenaming = stripos($line, 'renamed') !== false;
        $errors        = [];

        preg_match_all(self::NAME, $line, $matches);
        foreach ($matches['name'] as $name) {
            if (!$this->isBundleName($name) || ($aboutRenaming && isset(RenamedSkills::MAPPING[$name]))) {
                continue;
            }
            $error = $this->checkSkill($skillsRoot, $name);
            if ($error !== null) {
                $errors[] = $error;
            }
        }

        return $errors;
    }

    private function isBundleName(string $name): bool
    {
        return isset(RenamedSkills::MAPPING[$name])
            || (preg_match(self::BUNDLE_PREFIX, $name) === 1 && !in_array($name, self::OTHER_WORDS, true));
    }

    private function checkSkill(string $skillsRoot, string $name): ?string
    {
        if (isset(RenamedSkills::MAPPING[$name])) {
            return sprintf("'%s' is a retired skill name, use '%s'", $name, RenamedSkills::MAPPING[$name]);
        }

        return is_file($skillsRoot . '/' . $name . '/SKILL.md')
            ? null
            : sprintf("'%s' does not match any skill folder", $name);
    }
}
