

<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function fileExtension(): string
    {
        return 'md';
    }

    public function format(array $rows): string
    {
        if ($rows === []) {
            return "# {$this->title}\n\nNo records.\n";
        }

        $headers = array_keys($rows[0]);
        $lines = [
            "# {$this->title}",
            '',
            '| ' . implode(' | ', $headers) . ' |',
            '| ' . implode(' | ', array_fill(0, count($headers), '---')) . ' |',
        ];

        foreach ($rows as $row) {
            $cells = [];
            foreach ($headers as $key) {
                $cells[] = str_replace('|', '\\|', (string) ($row[$key] ?? ''));
            }
            $lines[] = '| ' . implode(' | ', $cells) . ' |';
        }

        return implode("\n", $lines) . "\n";
    }
}