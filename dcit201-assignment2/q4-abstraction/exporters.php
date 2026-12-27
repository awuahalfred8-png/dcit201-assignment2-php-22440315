<?php
// Name: Alfred Kwame Awuah | Student ID: 22440315 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string { return "Generated on $date"; }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        // With no rows there are no column names, so only the footer is written.
        $lines = $rows === [] ? [] : [$this->formatHeader(array_keys($rows[array_key_first($rows)]))];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string { return $this->formatRow($columns); }

    // Quote a value only if it contains a comma, quote or line break.
    protected function formatRow(array $row): string
    {
        $values = array_map(function ($value) {
            $value = (string) $value;
            return strpbrk($value, ",\"\r\n") === false ? $value : '"' . str_replace('"', '""', $value) . '"';
        }, $row);
        return implode(',', $values);
    }

    public function getFileExtension(): string { return 'csv'; }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n"
            . $this->formatRow(array_fill(0, count($columns), '---'));
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(fn($value) => str_replace('|', '\|', (string) $value), $row);
        return '| ' . implode(' | ', $values) . ' |';
    }

    // The blank line ends the table.
    protected function formatFooter(int $count): string { return "\n" . parent::formatFooter($count); }

    public function getFileExtension(): string { return 'md'; }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = 'output';
    if (!is_dir($folder)) {
        mkdir($folder);
    }
    $path = "$folder/$basename.{$e->getFileExtension()}";
    file_put_contents($path, $e->export($rows));
    return $path;
}
