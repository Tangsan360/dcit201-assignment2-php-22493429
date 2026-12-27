
<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 4

abstract class ReportExporter
{
    public function __construct(
        protected string $title,
        protected string $outputDir = __DIR__ . '/output'
    ) {
        if (trim($this->title) === '') {
            throw new InvalidArgumentException('Report title cannot be empty.');
        }
    }

    abstract public function format(array $rows): string;

    abstract protected function fileExtension(): string;

    final public function export(array $rows, string $baseName): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('Cannot export an empty dataset.');
        }

        if (!is_dir($this->outputDir) && !mkdir($this->outputDir, 0777, true) && !is_dir($this->outputDir)) {
            throw new RuntimeException("Failed to create output directory: {$this->outputDir}");
        }

        $safeName = preg_replace('/[^A-Za-z0-9_-]/', '_', $baseName) ?? 'report';
        $filePath = rtrim($this->outputDir, '/\\') . DIRECTORY_SEPARATOR . $safeName . '.' . $this->fileExtension();
        $content = $this->format($rows);

        if (file_put_contents($filePath, $content) === false) {
            throw new RuntimeException("Failed to write report file: {$filePath}");
        }

        return $filePath;
    }
}