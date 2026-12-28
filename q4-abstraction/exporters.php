<?php
declare(strict_types=1);
// Yajagee Nakoja Samuel - 22483609 - Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = count($rows) > 0 ? array_keys($rows[array_key_first($rows)]) : [];
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        // Quote a value only if it contains a comma, quote or new line
        $values = array_map(function ($value): string {
            $text = (string) $value;
            if (strpbrk($text, ",\"\n") !== false) {
                return '"' . str_replace('"', '""', $text) . '"';
            }
            return $text;
        }, $row);

        return implode(',', $values);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow(array_fill(0, count($columns), '---'));
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';
    if (!is_dir($folder)) {
        mkdir($folder);
    }
    $file = "$basename." . $e->getFileExtension();
    file_put_contents("$folder/$file", $e->export($rows));

    return "output/$file";
}